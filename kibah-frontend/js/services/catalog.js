/**
 * Servicio de catálogo: propiedades en venta, preventas (desarrollos) y zonas.
 * Entradas: opciones de filtrado sencillas. Salidas: objetos del contrato de datos de la interfaz (no un esquema de BD, D-03).
 * Integración con backend: mismas firmas `async`; la API debería devolver estos campos ya resueltos (p. ej. `zone`).
 */
import { getMock } from './http.js';

/** Une cada elemento con su zona (nombre y alcaldía) para no repetir datos en la interfaz. */
async function withZones(items) {
  const zones = await getMock('zones');
  const byId = new Map(zones.map((z) => [z.id, z]));
  return items.map((item) => ({ ...item, zone: byId.get(item.zoneId) ?? null }));
}

/**
 * Propiedades destacadas para el inicio.
 * @param {{ limit?: number }} [options]
 */
export async function getFeaturedProperties({ limit = 6 } = {}) {
  const items = await getMock('properties');
  return withZones(items.filter((p) => p.featured && p.status === 'disponible').slice(0, limit));
}

/**
 * Preventas destacadas.
 * @param {{ limit?: number }} [options]
 */
export async function getFeaturedDevelopments({ limit = 3 } = {}) {
  const items = await getMock('developments');
  return withZones(items.filter((d) => d.featured).slice(0, limit));
}

/**
 * Zonas con el número de propiedades y preventas disponibles en cada una.
 * @returns {Promise<Array<{ id: string, name: string, borough: string, image: object, propertyCount: number, developmentCount: number }>>}
 */
export async function getZones() {
  const [zones, properties, developments] = await Promise.all([getMock('zones'), getMock('properties'), getMock('developments')]);
  return zones.map((zone) => ({
    ...zone,
    propertyCount: properties.filter((p) => p.zoneId === zone.id && p.status === 'disponible').length,
    developmentCount: developments.filter((d) => d.zoneId === zone.id).length,
  }));
}

/* ---------------------------------------------------------------------------------------------
 * Catálogo: búsqueda con filtros, orden y paginación (RF-20 a RF-27).
 * Une propiedades en venta y preventas en un solo listado con el mismo contrato que usa la tarjeta.
 * Integración con backend: `searchListings` equivale a GET /api/listings?zona=&precio=&tipo=&superficie=
 * &recamaras=&banos=&estatus=&orden=&pagina= y debe devolver la misma forma { items, total, page, pageCount }.
 * ------------------------------------------------------------------------------------------- */

/** Rangos de presupuesto en millones de MXN (mismo vocabulario que el buscador del inicio). */
export const PRICE_RANGES = {
  '8-15': [8, 15],
  '15-30': [15, 30],
  '30-60': [30, 60],
  '60-': [60, Infinity],
};

export const SORTS = ['relevancia', 'precio-asc', 'precio-desc', 'superficie-desc'];
export const PAGE_SIZE = 12;

/** Latencia simulada para que el estado de carga sea visible con datos locales. Quitar al integrar la API. */
const MOCK_LATENCY = 280;
const wait = (ms) => new Promise((resolve) => { setTimeout(resolve, ms); });

/** Preventa (desarrollo) → elemento del listado, con rangos "desde/hasta". */
function developmentToListing(d) {
  return {
    id: d.id,
    slug: d.slug,
    url: `/preventas/${d.slug}/`,
    operation: 'preventa',
    status: 'disponible',
    featured: d.featured,
    type: d.type ?? 'departamento',
    title: d.name,
    summary: d.delivery ? `Entrega: ${d.delivery}.` : null,
    zoneId: d.zoneId,
    price: d.priceFrom,
    priceFrom: true,
    bedrooms: d.bedroomsRange?.[0],
    bedroomsMax: d.bedroomsRange?.[1],
    bathrooms: d.bathroomsRange?.[0],
    bathroomsMax: d.bathroomsRange?.[1],
    builtArea: d.areaRange?.[0],
    builtAreaMax: d.areaRange?.[1],
    image: d.image,
  };
}

/** Propiedad en venta → elemento del listado (baños totales con medios baños). */
function propertyToListing(p) {
  return { ...p, url: `/propiedades/${p.slug}/`, bathroomsTotal: p.bathrooms + 0.5 * (p.halfBathrooms ?? 0) };
}

/** Valor máximo de un campo con rango (las preventas cumplen un mínimo si alguna tipología lo cumple). */
const maxOf = (item, field) => item[`${field}Max`] ?? item[field];

function matches(item, q) {
  if (q.zona && item.zoneId !== q.zona) return false;
  if (q.estatus && item.operation !== q.estatus) return false;
  if (q.tipo && item.type !== q.tipo) return false;
  if (q.precio && PRICE_RANGES[q.precio]) {
    const [min, max] = PRICE_RANGES[q.precio];
    const millions = item.price.amount / 1e6;
    if (millions < min || millions > max) return false;
  }
  if (q.superficie && maxOf(item, 'builtArea') < Number(q.superficie)) return false;
  if (q.recamaras && maxOf(item, 'bedrooms') < Number(q.recamaras)) return false;
  if (q.banos && (item.bathroomsMax ?? item.bathroomsTotal ?? item.bathrooms) < Number(q.banos)) return false;
  return true;
}

const SORTERS = {
  relevancia: (a, b) => Number(b.featured) - Number(a.featured),
  'precio-asc': (a, b) => a.price.amount - b.price.amount,
  'precio-desc': (a, b) => b.price.amount - a.price.amount,
  'superficie-desc': (a, b) => maxOf(b, 'builtArea') - maxOf(a, 'builtArea'),
};

async function allListings() {
  const [properties, developments] = await Promise.all([getMock('properties'), getMock('developments')]);
  const listings = [
    ...properties.filter((p) => p.status === 'disponible').map(propertyToListing),
    ...developments.map(developmentToListing),
  ];
  return withZones(listings);
}

/**
 * Ficha: una propiedad por su slug, con su zona. Devuelve null si no existe (la página real responde 404).
 * Integración con backend: GET /propiedades/{slug}; en producción la ficha llega con los datos en el HTML
 * (generación estática o SSR) y en #initial-data (ver docs/seo-rendering.md).
 * @param {string} slug
 */
export async function getProperty(slug) {
  const items = await getMock('properties');
  const found = items.find((p) => p.slug === slug);
  if (!found) return null;
  const [withZone] = await withZones([found]);
  return withZone;
}

/**
 * Ficha de preventa (RF-56): un desarrollo por su slug, con su zona, tipologías, avance y esquema de pago.
 * Devuelve null si no existe. Integración con backend: GET /preventas/{slug}; igual que getProperty().
 * @param {string} slug
 */
export async function getDevelopment(slug) {
  const items = await getMock('developments');
  const found = items.find((d) => d.slug === slug);
  if (!found) return null;
  const [withZone] = await withZones([found]);
  return withZone;
}

/**
 * Otras preventas para la ficha de preventa, en el formato del listado: misma zona primero, luego precio cercano.
 * @param {{ id: string, zoneId: string, priceFrom: { amount: number } }} development
 * @param {{ limit?: number }} [options]
 */
export async function getSimilarDevelopments(development, { limit = 3 } = {}) {
  const items = (await getMock('developments')).filter((d) => d.id !== development.id);
  const base = development.priceFrom.amount;
  const score = (d) => (d.zoneId === development.zoneId ? 2 : 0) - Math.abs(d.priceFrom.amount - base) / base;
  return withZones([...items].sort((a, b) => score(b) - score(a)).slice(0, limit).map(developmentToListing));
}

/**
 * Propiedades similares (RF-54): misma zona primero, luego mismo tipo, luego precio cercano. Sin la propia.
 * @param {{ id: string, zoneId: string, type: string, price: { amount: number } }} property
 * @param {{ limit?: number }} [options]
 */
export async function getSimilarProperties(property, { limit = 3 } = {}) {
  const items = (await getMock('properties')).filter((p) => p.status === 'disponible' && p.id !== property.id);
  const score = (p) => (p.zoneId === property.zoneId ? 2 : 0) + (p.type === property.type ? 1 : 0)
    - Math.abs(p.price.amount - property.price.amount) / property.price.amount;
  const picked = [...items].sort((a, b) => score(b) - score(a)).slice(0, limit).map(propertyToListing);
  return withZones(picked);
}

/**
 * «Una selección de KIBAH» (inicio): propiedades en venta destacadas y algunas preventas, en el formato
 * del listado (`operation`: 'venta' | 'preventa'), intercaladas: venta, venta, preventa, venta, venta, preventa.
 * Las preventas priorizan las que no aparecen en la sección Preventas (no destacadas) para no repetir.
 * Integración con backend: misma firma; la selección podrá curarse desde el CMS.
 * @param {{ limit?: number, preventas?: number }} [options]
 */
export async function getSelection({ limit = 6, preventas = 2 } = {}) {
  const [properties, developments] = await Promise.all([getMock('properties'), getMock('developments')]);
  const sale = properties.filter((p) => p.featured && p.status === 'disponible').map(propertyToListing);
  const pre = [...developments].sort((a, b) => Number(a.featured) - Number(b.featured)).slice(0, preventas).map(developmentToListing);
  const out = [];
  const every = Math.max(1, Math.floor(limit / Math.max(1, pre.length)));
  while (out.length < limit && (sale.length || pre.length)) {
    const takePre = pre.length && ((out.length + 1) % every === 0 || !sale.length);
    out.push(takePre ? pre.shift() : sale.shift());
  }
  return withZones(out);
}

/**
 * Destacados: elementos del listado (venta y preventa) por sus IDs, en el orden recibido; omite los que ya
 * no están disponibles. Integración con backend: GET /api/listings?ids=KB-1024,PV-201
 * @param {string[]} ids
 */
export async function getListingsByIds(ids = []) {
  const [listings] = await Promise.all([allListings(), wait(MOCK_LATENCY)]);
  const byId = new Map(listings.map((item) => [item.id, item]));
  return ids.map((id) => byId.get(id)).filter(Boolean);
}

/**
 * Busca en el catálogo.
 * @param {{ zona?: string, precio?: string, tipo?: string, superficie?: string, recamaras?: string, banos?: string,
 *   estatus?: 'venta'|'preventa', orden?: string, pagina?: string|number }} query Parámetros ya normalizados.
 * @returns {Promise<{ items: object[], total: number, page: number, pageCount: number, pageSize: number }>}
 */
export async function searchListings(query = {}) {
  const [listings] = await Promise.all([allListings(), wait(MOCK_LATENCY)]);
  const sorter = SORTERS[query.orden] ?? SORTERS.relevancia;
  const found = listings.filter((item) => matches(item, query)).sort(sorter);
  const pageCount = Math.max(1, Math.ceil(found.length / PAGE_SIZE));
  const page = Math.min(Math.max(1, Number(query.pagina) || 1), pageCount);
  return {
    items: found.slice((page - 1) * PAGE_SIZE, page * PAGE_SIZE),
    total: found.length,
    page,
    pageCount,
    pageSize: PAGE_SIZE,
  };
}

/**
 * Solo el número de resultados (para el botón "Ver N propiedades" del panel de filtros), sin latencia.
 * Integración: GET /api/listings/count con los mismos parámetros.
 */
export async function countListings(query = {}) {
  const listings = await allListings();
  return listings.filter((item) => matches(item, query)).length;
}
