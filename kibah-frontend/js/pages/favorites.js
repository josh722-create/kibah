/**
 * Página /destacados/: propiedades y preventas guardadas con el corazón (RF-32, RF-63).
 * Sin perfil: invita a crearlo o a iniciar sesión (components/favorite.js). Con perfil: saludo, cerrar sesión
 * y la retícula de destacados (o un estado vacío que lleva al catálogo).
 * Datos: js/services/account.js, js/services/favorites.js y getListingsByIds (js/services/catalog.js).
 * Integración con backend: página privada (noindex); el servidor puede pintarla con la sesión del usuario.
 */
import { html, raw } from '../utils/dom.js';
import { getProfile, signOut } from '../services/account.js';
import { getFavorites } from '../services/favorites.js';
import { getListingsByIds } from '../services/catalog.js';
import { renderPropertyCard } from '../components/property-card.js';
import { openProfileDialog } from '../components/favorite.js';

const HEART = '<svg class="favorites-page__heart" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg>';

function renderGuest(root) {
  root.innerHTML = html`<div class="favorites-page__empty">
    <p>Toca el ${raw(HEART)} en cualquier propiedad para guardarla. Tus destacados se quedan en tu perfil para que los veas cuando quieras.</p>
    <div class="favorites-page__actions">
      <button class="button" type="button" data-open-profile="create">Crear mi perfil</button>
      <button class="button button--outline" type="button" data-open-profile="signin">Ya tengo perfil</button>
    </div>
  </div>`;
}

let renderId = 0;
async function renderSigned(root, profile) {
  const id = ++renderId;
  const ids = getFavorites();
  const head = html`<div class="favorites-page__profile">
    <p>Hola, <strong>${profile.name}</strong> · ${profile.email}</p>
    <button class="favorites-page__signout" type="button" data-sign-out>Cerrar sesión</button>
  </div>`;
  if (!ids.length) {
    root.innerHTML = head + html`<div class="favorites-page__empty">
      <p>Aún no tienes destacados. Toca el ${raw(HEART)} en cualquier propiedad o preventa para guardarla aquí.</p>
      <div class="favorites-page__actions"><a class="button" href="/propiedades/">Ver propiedades</a></div>
    </div>`;
    return;
  }
  if (!root.querySelector('.property-grid')) root.innerHTML = `${head}<p class="favorites-page__count">Cargando tus destacados…</p>`;
  const items = await getListingsByIds(ids);
  if (id !== renderId) return;   // llegó otro cambio mientras cargaba
  const count = items.length === 1 ? '1 propiedad guardada' : `${items.length} propiedades guardadas`;
  root.innerHTML = head + html`<p class="favorites-page__count">${count}</p>
    <ul class="property-grid">${items.map((p) => raw(`<li>${renderPropertyCard(p, { badge: true })}</li>`))}</ul>`;
}

export function initFavoritesPage() {
  const root = document.querySelector('[data-favorites-root]');
  if (!root) return;
  const render = () => {
    const profile = getProfile();
    if (profile) renderSigned(root, profile);
    else renderGuest(root);
  };
  root.addEventListener('click', async (e) => {
    const open = e.target.closest('[data-open-profile]');
    if (open) openProfileDialog({ mode: open.dataset.openProfile, trigger: open });
    if (e.target.closest('[data-sign-out]')) {
      await signOut();
      root.querySelector('[data-open-profile]')?.focus();
    }
  });
  window.addEventListener('profile:change', render);
  window.addEventListener('favorites:change', render);
  render();
}
