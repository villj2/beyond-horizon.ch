import { test, expect } from '@playwright/test';

const baseURL = process.env.SITE_URL || 'http://beyond-horizon.local';
test.use({ baseURL, channel: process.env.BROWSER_CHANNEL || 'msedge' });

test.beforeEach(async ({ page }) => {
  // Keep automated runs local and independent of analytics and Google credentials.
  await page.route('**/*', route => {
    const url = new URL(route.request().url());
    return url.origin === new URL(baseURL).origin ? route.continue() : route.abort();
  });
});

test.afterEach(async ({ page }) => {
  expect((await page.pageErrors()).map(error => error.message)).toEqual([]);
});

test('phone layouts fit the screen', async ({ page }) => {
  await page.setViewportSize({ width: 390, height: 844 });
  for (const path of ['/', '/about', '/journey', '/posts', '/gallery', '/posts/europe/denmark/daenemark']) {
    const response = await page.goto(path);
    expect(response.ok(), path).toBe(true);
    await page.evaluate(() => document.fonts.ready);
    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
    expect(overflow, path).toBe(0);
  }
});

test('mobile navigation and home slides', async ({ page }) => {
  await page.setViewportSize({ width: 390, height: 844 });
  await page.goto('/');
  const menu = page.locator('#navbar');
  await expect(menu).toBeHidden();
  await page.locator('.navbar-toggler').click();
  await expect(menu).toHaveClass(/\bshow\b/);
  await expect(menu.locator('a').first()).toBeVisible();
  await page.locator('.navbar-toggler').click();
  await expect(menu).toBeHidden();
  const active = page.locator('#carousel-home .carousel-item.active');
  await expect(active).toBeVisible();
  // The current home page has a single slide. Exercise a second one in memory.
  await active.evaluate(slide => {
    const next = slide.cloneNode(true);
    next.classList.remove('active');
    next.id = 'test-slide';
    slide.after(next);
  });
  await page.locator('#carousel-home').press('ArrowRight');
  await expect(active).toHaveId('test-slide');
});

for (const path of ['/gallery?continents=oceania&countries=au', '/posts/europe/denmark/daenemark']) {
  test('gallery layout and photo navigation on ' + path, async ({ page }) => {
    await page.goto(path);
    const links = page.locator('.grid-item a[data-pswp-width]');
    await expect(links.first()).toBeVisible();
    await expect(links.first().locator('img')).toHaveJSProperty('complete', true);
    expect(await links.first().locator('img').evaluate(img => img.naturalWidth)).toBeGreaterThan(0);
    await expect(page.locator('.grid-item').first()).toHaveCSS('position', 'absolute');
    await links.first().press('Enter');
    // PhotoSwipe binds keyboard events when the opening animation finishes.
    await expect(page.locator('.pswp')).toBeFocused();
    await expect(page.locator('.pswp__caption')).toHaveText(await links.first().locator('img').getAttribute('alt'));
    await page.keyboard.press('ArrowRight');
    await expect(page.locator('.pswp__counter')).toHaveText(/^2\s*\//);
    await page.keyboard.press('Escape');
    await expect(page.locator('.pswp')).toHaveCount(0);
    await links.first().click();
    await page.locator('.pswp__button--arrow--next').click();
    await expect(page.locator('.pswp__counter')).toHaveText(/^2\s*\//);
  });
}

for (const path of ['/gallery', '/posts']) {
  test('continent and country filters on ' + path, async ({ page }) => {
    await page.goto(path);
    const region = page.locator('#continent-map #oceania');
    await region.scrollIntoViewIfNeeded();
    // A path's bounding box may have open water at its centre.
    const point = await region.evaluate(el => {
      const box = el.getBBox();
      for (let y = box.y; y < box.y + box.height; y += 5) {
        for (let x = box.x; x < box.x + box.width; x += 5) {
          if ([[-5,0],[5,0],[0,-5],[0,5],[0,0]].every(([dx,dy]) => el.isPointInFill(new DOMPoint(x+dx,y+dy)))) {
            const pos = new DOMPoint(x,y).matrixTransform(el.getScreenCTM());
            return { x: pos.x, y: pos.y };
          }
        }
      }
      throw new Error('No clickable land found');
    });
    await page.mouse.click(point.x, point.y);
    await expect(region).toHaveClass(/active/);
    await page.locator('#list-countries a[href*="countries=au"]').click();
    await expect(page.locator(path === '/gallery' ? '.grid-item' : '#filtered-content .teaser').first()).toBeVisible();
  });
}

test('map fills the space between navigation and a fully visible footer on resize', async ({ page }) => {
  await page.goto('/map');
  for (const [width, height] of [[2557, 1294], [1366, 768], [1366, 400], [1024, 768], [820, 390], [390, 844], [667, 320]]) {
    await page.setViewportSize({ width, height });
    await expect(page.locator('nav')).toHaveCSS('overflow-y', 'visible');
    const gaps = await page.locator('#map-overview').evaluate(map => {
      const rect = map.getBoundingClientRect();
      const nav = document.querySelector('nav').getBoundingClientRect();
      const footer = document.querySelector('footer').getBoundingClientRect();
      return [rect.left, innerWidth - rect.right, rect.top - nav.bottom,
        footer.top - rect.bottom, innerHeight - footer.bottom, document.documentElement.scrollHeight - innerHeight];
    });
    expect(gaps, `Map and footer gaps at ${width}x${height}`).toEqual([0, 0, 0, 0, 0, 0]);
  }
  await page.locator('.navbar-toggler').click();
  await expect(page.locator('#navbar')).toHaveClass(/\bshow\b/);
  await expect(page.locator('#navbar a').last()).toBeInViewport({ ratio: 1 });
  await expect(page.locator('footer')).toBeInViewport({ ratio: 1 });
});

test('map callback renders the latest pin and responds to marker clicks', async ({ page }) => {
  await page.route('https://maps.googleapis.com/maps/api/js**', route => route.fulfill({
    contentType: 'application/javascript',
    body: `
      window.google = { maps: {
        Map: class {
          setCenter(position) { window.initialCenter = position; }
          panBy(x, y) { window.pans = (window.pans || 0) + 1; }
        }, Size: class {},
        event: {
          addListenerOnce(target, name, callback) { target[name] = callback; }
        },
        Marker: class {
          constructor(options) { this.options = options; }
          addListener(name, callback) {
            const button = document.createElement('button');
            button.textContent = this.options.title;
            button.dataset.position = JSON.stringify(this.options.position);
            button.addEventListener(name, callback);
            document.querySelector('#map-overview').append(button);
          }
        },
        InfoWindow: class {
          setOptions(options) { window.autoPanDisabled = options.disableAutoPan; }
          setContent(content) { this.content = content; }
          open() {
            document.querySelector('.infobubble')?.remove();
            document.querySelector('#map-overview').append(this.content);
            this.visible?.();
            delete this.visible;
          }
        }
      }};
      window.initMap();`
  }));
  await page.goto('/map');
  const markers = page.locator('#map-overview button');
  await expect(markers.first()).toBeVisible();
  const title = page.locator('.infobubble h2');
  await expect(title).toHaveText(await markers.last().innerText());
  expect(await page.evaluate(() => window.initialCenter)).toEqual(JSON.parse(await markers.last().getAttribute('data-position')));
  await expect.poll(() => page.evaluate(() => [window.pans, window.autoPanDisabled])).toEqual([1, true]);
  await markers.first().click();
  await expect(title).toHaveText(await markers.first().innerText());
  expect(await page.evaluate(() => [window.pans, window.autoPanDisabled])).toEqual([1, false]);
});
