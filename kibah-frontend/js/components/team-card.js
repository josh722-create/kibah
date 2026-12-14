/**
 * Tarjeta de integrante del equipo: retrato vertical 3:4 y, debajo, cargo, nombre, teléfono y correo.
 * Entrada: persona de services/team.js. Salida: HTML de un <article>.
 * Sin foto muestra las iniciales sobre un fondo neutro (marcador provisional, no una silueta genérica).
 * Teléfono y correo solo se pintan si existen y siempre como enlaces funcionales (D-05).
 */
import { html, raw } from '../utils/dom.js';

export function renderTeamCard(p) {
  const media = p.photo
    ? html`<img src="${p.photo.src}" alt="${p.photo.alt ?? `Retrato de ${p.name}`}" width="${p.photo.width ?? 900}" height="${p.photo.height ?? 1200}" loading="lazy" decoding="async">`
    : html`<span class="team-card__initials" aria-hidden="true">${p.initials}</span>`;
  return html`<article class="team-card">
  <div class="team-card__media">${raw(media)}</div>
  <div class="team-card__body">
    <p class="team-card__role">${p.role}</p>
    <h3 class="team-card__name">${p.name}</h3>
    ${p.phone ? raw(html`<p class="team-card__line"><a href="${p.phone.href}">${p.phone.label}</a></p>`) : ''}
    ${p.email ? raw(html`<p class="team-card__line"><a href="mailto:${p.email}">${p.email}</a></p>`) : ''}
  </div>
</article>`;
}
