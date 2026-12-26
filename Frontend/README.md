# Beyond Horizon frontend

Use Node.js 22 or newer and npm. Run these commands from the repository root.

```sh
cd Frontend
npm ci
npm run build
npm test
```

`npm ci` installs the locked dependencies. Run `npm run build` to regenerate assets.
For development, run `npm run watch` after installation. It builds once,
then rebuilds on changes under `scss/` and `static/`. Refresh the
page in your browser to see changes. Stop the watcher with Ctrl+C.

## Where to edit

| Source | Output or use |
| --- | --- |
| `scss/bootstrap.scss` and its imports | Main stylesheet loaded by Kirby |
| `scss/_variables.scss` | Site colors including `$body-bg` and breakpoints |
| `static/js/site.js` | esbuild entry point for `dist/js/site.js` |
| `static/js/map.js` | Google Maps callback and marker popups |
| `fonts/` and `img/` | Custom fonts and images also served directly from these directories |

Sass compiles Bootstrap 5 and site styles into readable CSS, minified CSS and source maps
in `dist/css/`. The JavaScript bundle includes Bootstrap 5 Collapse and
Carousel, Masonry, imagesLoaded and PhotoSwipe. The public site no longer
uses jQuery. The PHP map template loads the Google Maps API only on that
page. Kirby Panel maintains its own separate assets.

## Browser checks

With Laragon running, run `npm run test:browser`. The suite uses installed
Edge and `http://beyond-horizon.local` by default. Override `SITE_URL` or
`BROWSER_CHANNEL` for another local setup. External requests are blocked.
Tests click the continent links on Posts and Gallery.
The separate Google Maps test uses a simulated Google Maps API to check marker interactions.

## Deployment

Commit source changes together with the rebuilt `dist/` files. Run
`npm test` to check that every expected output exists and matches its
source without writing anything. The build never clears `dist/`. When
removing or renaming a source asset, remove its obsolete output manually.

Keep the existing URL paths on the server. Deploy `Frontend/dist/`,
`Frontend/img/` and `Frontend/fonts/` with the PHP site. The host does
not need Node.js, Grunt or `node_modules/`.

Deploy the updated PHP templates and snippets alongside the bundle.
The old HTML mockups under `_templates/` are archival and outside the build.
