/**
 * Servicio de High End Selection (recorridos en video, D-02).
 * Salida: videos con su zona y su `youtubeId` (canal de Iñaki Inmuebles; permiso de imagen por confirmar, Q-20).
 * Integración con backend: misma firma; los videos podrán venir de un CMS o de la API de YouTube del canal.
 */
import { getMock } from './http.js';

export async function getFeaturedVideos({ limit = 3 } = {}) {
  const videos = await getMock('videos');
  // La tarjeta muestra `location`; no necesita la zona resuelta.
  return videos.filter((v) => v.featured).slice(0, limit);
}
