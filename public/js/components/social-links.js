/**
 * Enlaces a redes sociales con icono (High End Selection y pie de página).
 * Entrada: un perfil de services/social.js ({ name, links: [{ network, url }] }), ya sin enlaces vacíos (D-05).
 * Salida: HTML de la lista <ul class="social-links__list">. Cada enlace abre una pestaña nueva y anuncia
 * la red y el perfil a lectores de pantalla. Opción `iconOnly` (pie): el nombre de la red queda solo para
 * lectores de pantalla. Sin integración con backend.
 */
import { html, raw } from '../utils/dom.js';

const ICONS = {
  YouTube: '<path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8ZM10 15V9l5.2 3Z" fill="currentColor"/>',
  Instagram: '<rect x="3.5" y="3.5" width="17" height="17" rx="4.5" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="3.8" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="17.2" cy="6.8" r="1.1" fill="currentColor"/>',
  TikTok: '<path d="M16.6 3c.3 2.2 1.6 3.6 3.9 3.8v3a7 7 0 0 1-3.8-1.2v6.2A5.8 5.8 0 1 1 10.9 9v3.1a2.8 2.8 0 1 0 2 2.7V3Z" fill="currentColor"/>',
  LinkedIn: '<path d="M20.45 20.45h-3.55v-5.57c0-1.33-.03-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28ZM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13Zm1.78 13.02H3.56V9h3.56v11.45Z" fill="currentColor"/>',
  Facebook: '<path d="M13.5 21v-7.5h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4A21 21 0 0 0 14.3 4c-2.3 0-3.8 1.4-3.8 3.9v2.6H8v3h2.5V21Z" fill="currentColor"/>',
};

export function renderSocialLinks(profile, { iconOnly = false } = {}) {
  const label = (network) => (iconOnly ? html`<span class="visually-hidden">${network}</span>` : html`<span>${network}</span>`);
  return html`<ul class="social-links__list${iconOnly ? ' social-links__list--icons' : ''}">${profile.links.map((l) => raw(html`<li><a class="social-links__link" href="${l.url}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">${raw(ICONS[l.network] ?? '')}</svg>${raw(label(l.network))}<span class="visually-hidden"> de ${profile.name} (se abre en una pestaña nueva)</span></a></li>`))}</ul>`;
}
