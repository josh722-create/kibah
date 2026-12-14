/**
 * Índice de zonas: lista tipográfica + imagen que cambia con el puntero o el foco (escritorio).
 * Entrada: contenedor con [data-zone-list] y [data-zone-frame]; zonas del servicio de catálogo.
 * Destino de cada zona: /propiedades/?zona={id} (resultados filtrados, Fase 7+).
 * Con data-zone-style="minimal" en el contenedor (homepage C) cada fila muestra solo el nombre,
 * una flecha y la foto, sin alcaldía ni inventario.
 */
import { html, raw } from '../utils/dom.js';
import { plural } from '../utils/format.js';

export function renderZoneIndex(root, zones) {
  const list = root.querySelector('[data-zone-list]');
  const frame = root.querySelector('[data-zone-frame]');
  const caption = root.querySelector('[data-zone-caption]');

  const ARROW = '<svg class="zone-index__arrow" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M4.5 11.5l7-7M5.5 4.5h6v6"/></svg>';
  const minimal = root.dataset.zoneStyle === 'minimal';

  list.innerHTML = minimal
    ? zones.map((z, i) => html`<li class="zone-index__item${i === 0 ? ' is-active' : ''}" data-zone="${z.id}">
  <a href="/propiedades/?zona=${z.id}">
    <span class="zone-index__name">${z.name.split(' ').slice(0, -1).join(' ')} <span class="zone-index__last">${z.name.split(' ').at(-1)}${raw(ARROW)}</span></span>
    <img class="zone-index__thumb" src="${z.image.src}" alt="" loading="lazy">
  </a>
</li>`).join('')
    : zones
    .map((z, i) => html`<li class="zone-index__item${i === 0 ? ' is-active' : ''}" data-zone="${z.id}">
  <a href="/propiedades/?zona=${z.id}">
    <img class="zone-index__thumb" src="${z.image.src}" alt="" loading="lazy">
    <span class="zone-index__name">${z.name}<small>${z.borough}</small></span>
    <span class="zone-index__count">${plural(z.propertyCount, 'propiedad', 'propiedades')}${z.developmentCount ? raw(html` · ${plural(z.developmentCount, 'preventa')}`) : ''}</span>
  </a>
</li>`)
    .join('');

  frame.innerHTML = zones
    .map((z, i) => html`<img src="${z.image.src}" alt="${z.image.alt}" loading="${i === 0 ? 'eager' : 'lazy'}"${raw(i === 0 ? ' class="is-visible"' : '')} data-zone-img="${z.id}">`)
    .join('');

  const activate = (id) => {
    const zone = zones.find((z) => z.id === id);
    if (!zone) return;
    list.querySelectorAll('.zone-index__item').forEach((li) => li.classList.toggle('is-active', li.dataset.zone === id));
    frame.querySelectorAll('img').forEach((img) => img.classList.toggle('is-visible', img.dataset.zoneImg === id));
    if (caption) caption.textContent = `${zone.name}, ${zone.borough}`;
  };

  const onEnter = (event) => {
    const item = event.target.closest('.zone-index__item');
    if (item) activate(item.dataset.zone);
  };
  list.addEventListener('pointerover', onEnter);
  list.addEventListener('focusin', onEnter);
  if (zones[0]) activate(zones[0].id);
}
