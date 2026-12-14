/**
 * Tarjeta de propiedad como pie de fotografía editorial (variante 1, ref. Fantastic Frank).
 * Entrada: objeto del servicio de catálogo (con `zone`). Salida: HTML de un <article>.
 * Contenido mínimo, como pie de foto editorial: foto; nombre y zona; una línea con recámaras, baños,
 * superficie y precio. Sin descripción ni estatus (decisión del usuario, 7 dic 2026): en preventas el
 * precio "Desde" y los rangos ya distinguen el producto. RF-30 queda cubierto en la ficha.
 * Corazón de «Destacados» (RF-32) sobre la foto: js/components/favorite.js (pide crear perfil si no hay uno).
 * Sirve también para preventas del catálogo: precio "Desde" y rangos (p. ej. "3 a 4 recámaras") cuando
 * el elemento trae `priceFrom` y campos `*Max` (ver searchListings en js/services/catalog.js).
 * Destino: `url` del elemento o /propiedades/{slug}/ (ficha). Toda la tarjeta enlaza con un solo enlace (RF-34).
 * Opciones: `favorite` (corazón, por omisión sí) y `badge` (etiqueta «En venta» / «En preventa» sobre la foto,
 * por omisión no; la usa «Una selección de KIBAH», que mezcla ambos productos).
 */
import { html, raw } from '../utils/dom.js';
import { formatPrice, formatArea, formatBathrooms, formatRange, plural } from '../utils/format.js';
import { renderImage } from './media.js';
import { renderFavoriteButton } from './favorite.js';

export function renderPropertyCard(p, { badge = false, favorite = true } = {}) {
  const ranged = (min, max) => max != null && max !== min;
  // Los datos que faltan en la base de datos (null) no se muestran.
  const specs = [
    p.bedrooms == null ? null : ranged(p.bedrooms, p.bedroomsMax) ? formatRange([p.bedrooms, p.bedroomsMax], 'recámaras') : plural(p.bedrooms, 'recámara'),
    p.bathrooms == null ? null : ranged(p.bathrooms, p.bathroomsMax) ? formatRange([p.bathrooms, p.bathroomsMax], 'baños') : formatBathrooms(p.bathrooms, p.halfBathrooms),
    p.builtArea == null ? null : ranged(p.builtArea, p.builtAreaMax) ? `${formatRange([p.builtArea, p.builtAreaMax])} m²` : formatArea(p.builtArea),
  ].filter(Boolean);
  const href = p.url ?? `/propiedades/${p.slug}`;
  const price = `${p.priceFrom ? 'Desde ' : ''}${formatPrice(p.price)}`;

  return html`<article class="property-card">
  <div class="property-card__media">
    ${raw(renderImage(p.image, { sizes: '(min-width: 64em) 33vw, (min-width: 48em) 50vw, 100vw' }))}
    ${badge ? raw(html`<span class="property-card__badge">${p.operation === 'preventa' ? 'En preventa' : 'En venta'}</span>`) : ''}
    ${favorite ? raw(renderFavoriteButton(p)) : ''}
  </div>
  <h3 class="property-card__title"><a class="property-card__link" href="${href}">${p.title}</a><span class="property-card__place">, ${p.zone?.name ?? ''}</span></h3>
  <p class="property-card__data numeric">${specs.map((s) => raw(html`<span>${s}</span>`))}<span class="property-card__price">${price}</span></p>
</article>`;
}
