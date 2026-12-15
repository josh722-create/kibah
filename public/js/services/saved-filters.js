/**
 * Filtros guardados del catálogo («Guardar filtro»).
 * Se guardan en este dispositivo (localStorage). Cada filtro es la búsqueda
 * normalizada de /propiedades (p. ej. "?zona=polanco,condesa&precio=15-30") con un nombre legible.
 */
const KEY = 'kibah:filtros-guardados:v1';
const MAX = 12;

function read() {
  try {
    const list = JSON.parse(localStorage.getItem(KEY) || '[]');
    return Array.isArray(list) ? list.filter((f) => f && typeof f.query === 'string') : [];
  } catch {
    return [];
  }
}

function write(list) {
  try {
    localStorage.setItem(KEY, JSON.stringify(list));
    return true;
  } catch {
    return false; // navegación privada o almacenamiento lleno
  }
}

/** Lista de filtros guardados, del más reciente al más antiguo. */
export function getSavedFilters() {
  return read();
}

export function findSavedFilter(query) {
  return read().find((f) => f.query === query) ?? null;
}

/** Guarda la búsqueda (si ya existía, la sube al principio). Devuelve false si no se pudo guardar. */
export function saveFilter({ query, name }) {
  const list = read().filter((f) => f.query !== query);
  list.unshift({ id: `f${Date.now().toString(36)}`, query, name, savedAt: new Date().toISOString() });
  return write(list.slice(0, MAX));
}

export function removeSavedFilter(id) {
  return write(read().filter((f) => f.id !== id));
}
