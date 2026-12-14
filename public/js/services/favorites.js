/**
 * Destacados (corazón): propiedades y preventas guardadas por el perfil activo (RF-32, RF-63).
 * Requiere perfil (js/services/account.js): sin perfil no hay destacados y el corazón pide crearlo.
 * Salida: lista de IDs (`KB-…` venta, `PV-…` preventa). Emite `favorites:change` en `window`.
 * Simulación: se guardan en este dispositivo, separados por correo del perfil.
 * Integración con backend: GET/PUT /api/cuenta/destacados con las mismas firmas; al iniciar sesión se
 * leen del servidor.
 */
import { getProfile } from './account.js';

const keyFor = (profile) => `kibah:favorites:${profile.email}`;

function read() {
  const profile = getProfile();
  if (!profile) return [];
  try {
    const value = JSON.parse(localStorage.getItem(keyFor(profile)) ?? '[]');
    return Array.isArray(value) ? value : [];
  } catch {
    return [];
  }
}

function write(ids) {
  const profile = getProfile();
  if (!profile) return;
  try {
    localStorage.setItem(keyFor(profile), JSON.stringify(ids));
  } catch {
    /* Almacenamiento no disponible: los destacados duran solo la sesión. */
  }
  window.dispatchEvent(new CustomEvent('favorites:change', { detail: { ids } }));
}

export function getFavorites() {
  return read();
}

export function isFavorite(id) {
  return read().includes(id);
}

/** Alterna un elemento en destacados y devuelve el nuevo estado. Sin perfil no hace nada y devuelve false. */
export function toggleFavorite(id) {
  if (!getProfile()) return false;
  const ids = read();
  const next = ids.includes(id) ? ids.filter((x) => x !== id) : [...ids, id];
  write(next);
  return next.includes(id);
}

/** Guarda (sin alternar) un elemento: lo usa el corazón tras crear el perfil. */
export function addFavorite(id) {
  if (!getProfile() || isFavorite(id)) return;
  write([...read(), id]);
}
