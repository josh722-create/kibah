/** Punto de entrada común a todas las páginas. */
import { initSiteHeader } from './components/site-header.js';
import { initSearchForms } from './components/search-form.js';
import { initContactForm } from './components/contact-form.js';
import { initSiteFooter } from './components/site-footer.js';
import { initFavorites } from './components/favorite.js';

initSiteHeader(document.querySelector('.site-header'));
initSearchForms([...document.querySelectorAll('[data-search-form]')]);
initContactForm(document.querySelector('[data-contact-form]'));
initSiteFooter(document.querySelector('.site-footer'));
initFavorites();

if (document.body.dataset.page === 'home') {
  import('./pages/home.js').then((m) => m.initHome());
}

// Ficha de propiedad (/propiedades/{slug}/)
if (document.body.dataset.page === 'property') {
  import('./pages/property.js').then((m) => m.initProperty());
}

// Destacados (/destacados/)
if (document.body.dataset.page === 'favorites') {
  import('./pages/favorites.js').then((m) => m.initFavoritesPage());
}

// Video de fondo de portada (exploración C)
const heroVideo = document.querySelector('[data-hero-video]');
if (heroVideo) {
  import('./components/hero-video.js').then((m) => m.initHeroVideo(heroVideo));
}

// Catálogo (/propiedades/ y, más adelante, /preventas/ y /zonas/{slug}/ con data-fixed)
const catalog = document.querySelector('[data-catalog]');
if (catalog) {
  import('./components/catalog.js').then((m) => m.initCatalog(catalog));
}
