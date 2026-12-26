import 'bootstrap/js/dist/collapse.js';
import 'bootstrap/js/dist/carousel.js';
import Masonry from 'masonry-layout';
import imagesLoaded from 'imagesloaded';
import PhotoSwipeLightbox from 'photoswipe/lightbox';
import PhotoSwipe from 'photoswipe';
import { initMap } from './map.js';

if (document.getElementById('map-overview')) window.initMap = initMap;

const scrollButton = document.querySelector('.scrollToTop');
if (scrollButton) {
  const update = () => scrollButton.classList.toggle('show', window.scrollY > 500);
  window.addEventListener('scroll', update, { passive: true });
  update();
  scrollButton.addEventListener('click', event => {
    event.preventDefault();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

const destination = new URLSearchParams(location.search).get('scrollto');
if (destination) {
  window.addEventListener('load', () => {
    const target = document.getElementById(destination);
    if (target) window.scrollTo({ top: target.getBoundingClientRect().top + scrollY - 140, behavior: 'smooth' });
  });
}

for (const grid of document.querySelectorAll('.grid')) {
  const layout = new Masonry(grid, {
    itemSelector: '.grid-item',
    columnWidth: '.grid-sizer',
    percentPosition: true,
    gutter: '.gutter-sizer'
  });
  imagesLoaded(grid).on('progress', () => layout.layout());
}

if (document.querySelector('.grid-item a[data-pswp-width]')) {
  // Keep all selected countries in a single navigable gallery.
  const lightbox = new PhotoSwipeLightbox({
    gallery: document.body,
    children: '.grid-item a[data-pswp-width]',
    pswpModule: PhotoSwipe,
    closeTitle: 'Schließen',
    zoomTitle: 'Zoom',
    arrowPrevTitle: 'Vorheriges Bild',
    arrowNextTitle: 'Nächstes Bild'
  });
  lightbox.on('uiRegister', () => {
    const viewer = lightbox.pswp;
    // Adjacent slides only exist once PhotoSwipe finishes opening.
    viewer.on('bindEvents', () => viewer.element.classList.add('gallery-ready'));
    viewer.ui.registerElement({
      name: 'caption',
      appendTo: 'root',
      isButton: false,
      onInit(element) {
        viewer.on('change', () => {
          element.textContent = viewer.currSlide?.data.alt || '';
        });
      }
    });
  });
  lightbox.init();
}
