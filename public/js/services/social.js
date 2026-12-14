/**
 * Servicio de redes sociales (Iñaki Inmuebles y KIBAH).
 * Salida: perfiles con sus enlaces publicables. Los enlaces sin URL se descartan (D-05).
 * Integración con backend: misma firma; las URLs podrán venir de la configuración del sitio (Q-30).
 */
import { getMock } from './http.js';

/**
 * @param {{ exclude?: string[], ids?: string[] }} [options] `exclude`: redes que no se listan; `ids`: solo esos perfiles
 *   (p. ej. ['inaki'] en High End Selection, ['kibah'] en el pie).
 * @returns {Promise<Array<{ id: string, name: string, links: Array<{ network: string, url: string }> }>>}
 */
export async function getSocialProfiles({ exclude = [], ids } = {}) {
  const profiles = await getMock('social');
  return profiles
    .filter((p) => !ids || ids.includes(p.id))
    .map((p) => ({ ...p, links: p.links.filter((l) => l.url && !exclude.includes(l.network)) }))
    .filter((p) => p.links.length);
}
