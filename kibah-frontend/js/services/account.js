/**
 * Perfil del visitante (simulado). Lo pide el corazón de «Destacados» antes de guardar una propiedad.
 * Salidas: `{ name, email }` o null. Emite `profile:change` en `window` al crear, iniciar o cerrar sesión.
 * Simulación: el perfil se guarda solo en este dispositivo (localStorage) y la contraseña NUNCA se guarda.
 * Integración con backend: el otro equipo implementa registro e inicio de sesión reales
 * (p. ej. POST /api/cuenta, POST /api/sesion, DELETE /api/sesion) conservando estas firmas `async`;
 * `getProfile` pasará a leer la sesión (cookie httpOnly) en lugar de localStorage.
 */

const KEY = 'kibah:profile';
const wait = (ms) => new Promise((resolve) => { setTimeout(resolve, ms); });

function save(profile) {
  try {
    if (profile) localStorage.setItem(KEY, JSON.stringify(profile));
    else localStorage.removeItem(KEY);
  } catch {
    /* Sin almacenamiento (modo privado): el perfil dura lo que la página. */
  }
  window.dispatchEvent(new CustomEvent('profile:change', { detail: { profile } }));
}

/** Perfil activo o null. */
export function getProfile() {
  try {
    const value = JSON.parse(localStorage.getItem(KEY) ?? 'null');
    return value?.email ? value : null;
  } catch {
    return null;
  }
}

/**
 * Crea un perfil.
 * @param {{ name: string, email: string, password: string, marketing?: boolean }} data
 * @returns {Promise<{ name: string, email: string }>}
 */
export async function createProfile({ name, email, password, marketing = false }) {
  await wait(400);
  if (!name?.trim() || !email?.includes('@') || (password ?? '').length < 8) throw new Error('Revisa los datos del perfil.');
  const profile = { name: name.trim(), email: email.trim().toLowerCase(), marketing: Boolean(marketing), created: new Date().toISOString() };
  save(profile);
  return profile;
}

/**
 * Inicia sesión con un perfil existente.
 * @param {{ email: string, password: string }} data
 * @returns {Promise<{ name: string, email: string }>}
 */
export async function signIn({ email, password }) {
  await wait(400);
  if (!email?.includes('@') || (password ?? '').length < 8) throw new Error('Correo o contraseña incorrectos.');
  const normalized = email.trim().toLowerCase();
  let known = null;
  try { known = JSON.parse(localStorage.getItem(`${KEY}:${normalized}`) ?? 'null'); } catch { /* sin almacenamiento */ }
  const profile = known ?? { name: normalized.split('@')[0], email: normalized };
  save(profile);
  return profile;
}

/** Cierra la sesión; los destacados quedan guardados en el perfil. */
export async function signOut() {
  const profile = getProfile();
  try { if (profile) localStorage.setItem(`${KEY}:${profile.email}`, JSON.stringify(profile)); } catch { /* sin almacenamiento */ }
  save(null);
}
