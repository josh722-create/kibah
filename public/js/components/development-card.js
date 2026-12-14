/**
 * Tarjeta de preventa (D-01: producto que se compra, distinto de los servicios B2B).
 * Entrada: desarrollo del servicio de catálogo. Destino: /preventas/{slug}/.
 * Contenido (RF-30, RF-31): foto, nombre, precio «Desde», estatus · zona, entrega y rangos.
 */
import { html, raw } from '../utils/dom.js';
import { formatPrice, formatRange } from '../utils/format.js';
import { renderImage } from './media.js';

export function renderDevelopmentCard(d) {
  return html`<article class="development-card">
  <div class="development-card__media">${raw(renderImage(d.image, { sizes: '(min-width: 48em) 33vw, 100vw' }))}</div>
  <div class="development-card__head">
    <h3 class="development-card__title"><a class="development-card__link" href="${d.url ?? `/preventas/${d.slug}`}">${d.name}</a></h3>
    <p class="development-card__price numeric">Desde ${formatPrice(d.priceFrom)}</p>
  </div>
  <p class="development-card__data"><span>En preventa · ${d.zone?.name ?? ''}</span></p>
  <dl class="development-card__facts numeric">
    ${d.delivery ? raw(html`<div><dt>Entrega</dt><dd>${d.delivery}</dd></div>`) : ''}
    ${d.bedroomsRange ? raw(html`<div><dt>Recámaras</dt><dd>${formatRange(d.bedroomsRange)}</dd></div>`) : ''}
    ${d.areaRange ? raw(html`<div><dt>Superficie</dt><dd>${formatRange(d.areaRange, 'm²')}</dd></div>`) : ''}
  </dl>
</article>`;
}
