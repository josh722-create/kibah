/**
 * Fragmento de imagen compartido por las tarjetas.
 * Entrada: { src, alt, provisional }. La marca visible "Imagen provisional" se retiró a petición del usuario;
 * el campo `provisional` sigue en los datos y las fuentes se registran en assets/img/provisional/CREDITOS.md.
 */
import { html, raw } from '../utils/dom.js';

export function renderImage(image, { sizes = '100vw', loading = 'lazy', className = '' } = {}) {
  if (!image) return '';
  return html`<img src="${image.src}" alt="${image.alt ?? ''}" sizes="${sizes}" loading="${loading}" decoding="async"${raw(className ? ` class="${className}"` : '')}>`;
}
