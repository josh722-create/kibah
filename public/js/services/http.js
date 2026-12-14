/**
 * Cliente de datos simulados.
 * Propósito: centralizar la lectura de js/data/mock/*.json para que ningún componente lea JSON directamente (D-03).
 * Integración con backend: sustituir `getMock()` por llamadas a la API real conservando las firmas de los servicios.
 */

const MOCK_BASE = new URL('../data/mock/', import.meta.url);
const cache = new Map();

/**
 * Lee un archivo de datos simulados (con caché en memoria).
 * @param {string} name Nombre del archivo sin extensión (p. ej. "properties").
 * @returns {Promise<any[]>} Arreglo `items` del archivo.
 */
export async function getMock(name) {
  if (!cache.has(name)) {
    const request = fetch(new URL(`${name}.json`, MOCK_BASE))
      .then((res) => {
        if (!res.ok) throw new Error(`No se pudo cargar ${name}.json (${res.status})`);
        return res.json();
      })
      .then((data) => data.items ?? []);
    cache.set(name, request);
  }
  return cache.get(name);
}
