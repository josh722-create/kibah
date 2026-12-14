/**
 * Tarjeta de recorrido en video (High End Selection, D-02).
 * Con `youtubeId` enlaza al video en YouTube (pestaña nueva); con JS, video-dialog.js intercepta el clic
 * y lo reproduce dentro de la página (fachada, RF-81). Sin él, enlaza a la ficha de la propiedad recorrida.
 * Portada: la del video, guardada en assets/img/videos/ (16:9, como en YouTube).
 * Título breve (sin repetir la ubicación) y debajo la ubicación; el título completo de YouTube va al reproductor.
 * Entrada: video del servicio videos.js. Salida: HTML de la tarjeta.
 */
import { html, raw } from '../utils/dom.js';
import { renderImage } from './media.js';

const PLAY_ICON = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 5.5v13l10.5-6.5z" fill="currentColor"/></svg>';

export function renderVideoCard(v, { sizes = '(min-width: 48em) 33vw, 100vw' } = {}) {
  const href = v.youtubeId ? `https://www.youtube.com/watch?v=${v.youtubeId}` : `/propiedades/${v.propertySlug}/`;
  const external = v.youtubeId
    ? raw(` target="_blank" rel="noopener" data-video-id="${v.youtubeId}"`)
    : raw('');
  return html`<article class="video-card">
  <div class="video-card__media">
    ${raw(renderImage(v.image, { sizes }))}
    <span class="video-card__play" aria-hidden="true">${raw(PLAY_ICON)}<span class="video-card__cta">Ver recorrido</span><span class="video-card__time">${v.duration}</span></span>
  </div>
  <div class="video-card__body">
    <h3 class="video-card__title"><a class="video-card__link" href="${href}"${external}${raw(v.youtubeTitle ? html` data-video-title="${v.youtubeTitle}"` : '')}>${v.title}${raw(v.youtubeId ? '<span class="visually-hidden"> (video de ' + (v.duration ?? '') + ', se abre en YouTube)</span>' : '')}</a></h3>
    <p class="video-card__meta">${v.location ?? v.zone?.name ?? ''}</p>
  </div>
</article>`;
}
