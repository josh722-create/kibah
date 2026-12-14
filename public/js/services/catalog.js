/**
 * Servicio de catálogo: propiedades en venta, preventas y zonas.
 * Datos reales desde Laravel (routes/web.php → App\Http\Controllers\Api\CatalogoController), que traduce la
 * tabla pagina_web_kibah al contrato de la interfaz (App\Services\Catalogo). Mismas firmas que la versión simulada.
 */

/** Rangos de presupuesto en millones de MXN (mismo vocabulario que el buscador del inicio). */
export const PRICE_RANGES = {
  '8-15': [8, 15],
  '15-30': [15, 30],
  '30-60': [30, 60],
  '60-': [60, Infinity],
};

export const SORTS = ['relevancia', 'precio-asc', 'precio-desc', 'superficie-desc'];
export const PAGE_SIZE = 12;

const cache = new Map();

/** GET a la API con caché en memoria por URL. */
function api(path, params = {}) {
  const query = new URLSearchParams(Object.entries(params).filter(([, v]) => v !== undefined && v !== null && v !== ''));
  const qs = query.toString();
  const url = `/api/${path}${qs ? `?${qs}` : ''}`;
  if (!cache.has(url)) {
    const request = fetch(url, { headers: { Accept: 'application/json' } }).then((res) => {
      if (!res.ok) throw new Error(`No se pudo cargar ${url} (${res.status})`);
      return res.json();
    });
    request.catch(() => cache.delete(url));   // un error no se queda en caché
    cache.set(url, request);
  }
  return cache.get(url);
}

/** Propiedades destacadas para el inicio. */
export async function getFeaturedProperties({ limit = 6 } = {}) {
  return api('listings/seleccion', { limit });
}

/** Preventas destacadas (forma de la tarjeta de desarrollo: name, priceFrom, delivery, rangos). */
export async function getFeaturedDevelopments({ limit = 3 } = {}) {
  return api('preventas/destacadas', { limit });
}

/**
 * Zonas (colonias) con inventario.
 * @param {{ featured?: boolean }} [options] `featured`: solo las del índice del inicio (hasta 6).
 */
export async function getZones({ featured = false } = {}) {
  return api('zonas', featured ? { destacadas: 1 } : {});
}

/** «Una selección de KIBAH» (inicio). */
export async function getSelection({ limit = 6 } = {}) {
  return api('listings/seleccion', { limit });
}

/** Ficha: en Laravel siempre llega en #initial-data; esto solo cubre el caso sin ella. */
export async function getProperty(slug) {
  const id = slug.match(/(\d+)$/)?.[1];
  return id ? (await getListingsByIds([`KB-${id}`]))[0] ?? null : null;
}

export async function getDevelopment(slug) {
  const id = slug.match(/(\d+)$/)?.[1];
  return id ? (await getListingsByIds([`PV-${id}`]))[0] ?? null : null;
}

export async function getSimilarDevelopments(development, { limit = 3 } = {}) {
  return api(`listings/${encodeURIComponent(development.id)}/similares`, { limit });
}

export async function getSimilarProperties(property, { limit = 3 } = {}) {
  return api(`listings/${encodeURIComponent(property.id)}/similares`, { limit });
}

/** Destacados del perfil: elementos por sus claves (KB-…, PV-…), en el orden recibido. */
export async function getListingsByIds(ids = []) {
  if (!ids.length) return [];
  return api('listings', { ids: ids.join(',') });
}

/**
 * Busca en el catálogo.
 * @returns {Promise<{ items: object[], total: number, page: number, pageCount: number, pageSize: number }>}
 */
export async function searchListings(query = {}) {
  return api('listings', query);
}

/** Solo el número de resultados (botón "Ver N propiedades" del panel de filtros). */
export async function countListings(query = {}) {
  return (await api('listings/count', query)).count;
}
