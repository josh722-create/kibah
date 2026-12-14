/**
 * Corazón de «Destacados» (RF-32) y ventana para crear perfil.
 * - Tarjetas: `renderFavoriteButton(item)` devuelve el botón (HTML). Fichas: botón `.ficha-tool[data-fav]` en el HTML.
 * - Un solo manejador para todo el sitio (delegación en `document`), iniciado en js/main.js.
 * - Sin perfil: el corazón abre la ventana «Guarda tus destacados» (crear perfil o iniciar sesión). Al terminar,
 *   la propiedad queda guardada y se avisa con un mensaje que enlaza a /destacados/.
 * - Encabezado: el enlace [data-fav-link] muestra el número de destacados en [data-fav-count].
 * Entradas: `data-fav` (ID del elemento) y `data-fav-title` (nombre, para los textos accesibles).
 * Integración con backend: js/services/account.js y js/services/favorites.js (mismas firmas).
 */
import { html, raw } from '../utils/dom.js';
import { getProfile, createProfile, signIn } from '../services/account.js';
import { getFavorites, isFavorite, toggleFavorite, addFavorite } from '../services/favorites.js';

const HEART = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg>';
const CLOSE = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg>';

/** Botón de corazón para la foto de una tarjeta. */
export function renderFavoriteButton(item) {
  const on = Boolean(getProfile()) && isFavorite(item.id);
  return html`<button class="fav-button" type="button" data-fav="${item.id}" data-fav-title="${item.title}" aria-pressed="${String(on)}" aria-label="Guardar ${item.title} en tus destacados">${raw(HEART)}</button>`;
}

/** Pinta todos los corazones y el contador del encabezado según el perfil y los destacados. */
function paint() {
  const signed = Boolean(getProfile());
  const ids = new Set(getFavorites());
  document.querySelectorAll('[data-fav]').forEach((btn) => {
    const on = signed && ids.has(btn.dataset.fav);
    btn.setAttribute('aria-pressed', String(on));
    const label = btn.querySelector('[data-fav-label]');
    if (label) label.textContent = on ? 'Guardada' : 'Guardar';
    btn.hidden = false;
  });
  document.querySelectorAll('[data-fav-count]').forEach((el) => { el.textContent = ids.size ? String(ids.size) : ''; });
  document.querySelectorAll('[data-fav-link]').forEach((a) => {
    a.setAttribute('aria-label', ids.size ? `Destacados (${ids.size})` : 'Destacados');
  });
}

/* ---------- Aviso breve tras guardar ---------- */
let toastTimer;
function toast(message) {
  let el = document.querySelector('.fav-toast');
  if (!el) {
    el = document.createElement('div');
    el.className = 'fav-toast';
    el.setAttribute('role', 'status');
    document.body.append(el);
  }
  el.innerHTML = message;
  el.classList.add('is-visible');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => el.classList.remove('is-visible'), 4500);
}

/* ---------- Ventana de perfil ---------- */
const MODES = {
  create: {
    title: 'Guarda tus destacados',
    meta: 'Crea tu perfil para guardar las propiedades que te gustan y volver a verlas cuando quieras.',
    submit: 'Crear perfil y guardar',
    switchText: '¿Ya tienes perfil?',
    switchLabel: 'Inicia sesión',
  },
  signin: {
    title: 'Inicia sesión',
    meta: 'Entra a tu perfil para ver y guardar tus destacados.',
    submit: 'Iniciar sesión',
    switchText: '¿Aún no tienes perfil?',
    switchLabel: 'Créalo aquí',
  },
};

const ERRORS = {
  name: 'Escribe tu nombre.',
  email: 'Escribe un correo válido, por ejemplo nombre@dominio.com.',
  password: 'La contraseña debe tener al menos 8 caracteres.',
};

function field(id, name, label, type, extra = '') {
  return `<div class="field" data-field="${name}">
        <label class="field__label" for="${id}">${label}</label>
        <input class="field__control" id="${id}" name="${name}" type="${type}" required aria-describedby="${id}-error"${extra}>
        <p class="field__error" id="${id}-error"></p>
      </div>`;
}

let dialog;
let pendingId = null;
let returnFocus = null;

function buildDialog() {
  dialog = document.createElement('dialog');
  dialog.className = 'visit-dialog profile-dialog';
  dialog.setAttribute('aria-labelledby', 'perfil-title');
  dialog.innerHTML = `
    <div class="visit-dialog__head">
      <div>
        <h2 class="visit-dialog__title" id="perfil-title"></h2>
        <p class="visit-dialog__meta" data-profile-meta></p>
      </div>
      <button class="visit-dialog__close" type="button" data-profile-close><span class="visually-hidden">Cerrar</span>${CLOSE}</button>
    </div>
    <form class="contact-form" novalidate>
      ${field('p-name', 'name', 'Nombre', 'text', ' autocomplete="name"')}
      ${field('p-email', 'email', 'Correo', 'email', ' autocomplete="email"')}
      ${field('p-password', 'password', 'Contraseña', 'password', ' minlength="8"')}
      <p class="profile-dialog__hint" data-only="create">Mínimo 8 caracteres.</p>
      <label class="check" data-only="create"><input type="checkbox" name="privacy"> <span>He leído y acepto el <a href="/legal/aviso-de-privacidad/" target="_blank" rel="noopener">aviso de privacidad<span class="visually-hidden"> (se abre en otra pestaña)</span></a>.</span></label>
      <label class="check" data-only="create"><input type="checkbox" name="marketing" value="1"> <span>Quiero recibir novedades de propiedades por correo (opcional).</span></label>
      <div class="contact-form__actions">
        <button class="button" type="submit"></button>
        <p class="contact-form__status" data-form-status role="status"></p>
      </div>
      <p class="profile-dialog__switch"><span data-switch-text></span> <button class="profile-dialog__link" type="button" data-profile-switch></button></p>
    </form>`;
  document.body.append(dialog);

  const form = dialog.querySelector('form');
  dialog.querySelector('[data-profile-close]').addEventListener('click', () => dialog.close());
  dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });   // clic en el fondo
  dialog.addEventListener('close', () => { pendingId = null; returnFocus?.focus?.(); });
  dialog.querySelector('[data-profile-switch]').addEventListener('click', () => {
    setMode(dialog.dataset.mode === 'create' ? 'signin' : 'create');
    form.elements[dialog.dataset.mode === 'create' ? 'name' : 'email'].focus();
  });
  form.querySelectorAll('.field__control').forEach((input) => input.addEventListener('blur', () => { if (input.value) validate(input); }));
  form.addEventListener('submit', onSubmit);
}

function setMode(mode) {
  const m = MODES[mode];
  dialog.dataset.mode = mode;
  dialog.querySelector('#perfil-title').textContent = m.title;
  dialog.querySelector('[data-profile-meta]').textContent = m.meta;
  dialog.querySelector('[type="submit"]').textContent = m.submit;
  dialog.querySelector('[data-switch-text]').textContent = m.switchText;
  dialog.querySelector('[data-profile-switch]').textContent = m.switchLabel;
  const create = mode === 'create';
  dialog.querySelectorAll('[data-only="create"], [data-field="name"]').forEach((el) => { el.hidden = !create; });
  const form = dialog.querySelector('form');
  form.elements.name.required = create;
  form.elements.password.autocomplete = create ? 'new-password' : 'current-password';
  form.querySelectorAll('.field__control').forEach((i) => { i.removeAttribute('aria-invalid'); document.getElementById(`${i.id}-error`).textContent = ''; });
  const status = form.querySelector('[data-form-status]');
  status.textContent = '';
  delete status.dataset.state;
}

function validate(input) {
  if (!input.required) return true;
  const bad = input.validity.valueMissing || input.validity.typeMismatch || input.validity.tooShort
    || (input.name === 'password' && input.value.length < 8);
  input.setAttribute('aria-invalid', String(bad));
  document.getElementById(`${input.id}-error`).textContent = bad ? ERRORS[input.name] : '';
  return !bad;
}

async function onSubmit(event) {
  event.preventDefault();
  const form = event.currentTarget;
  const create = dialog.dataset.mode === 'create';
  const status = form.querySelector('[data-form-status]');
  const inputs = [...form.querySelectorAll('.field__control')].filter((i) => i.required);
  const invalid = inputs.filter((i) => !validate(i));
  if (invalid.length) { invalid[0].focus(); return; }
  if (create && !form.elements.privacy.checked) {
    status.dataset.state = 'error';
    status.textContent = 'Para crear tu perfil, acepta el aviso de privacidad.';
    form.elements.privacy.focus();
    return;
  }
  const submit = form.querySelector('[type="submit"]');
  submit.setAttribute('aria-busy', 'true');
  status.dataset.state = 'pending';
  status.textContent = create ? 'Creando tu perfil…' : 'Entrando…';
  try {
    const data = { email: form.elements.email.value, password: form.elements.password.value };
    const profile = create
      ? await createProfile({ ...data, name: form.elements.name.value, marketing: form.elements.marketing.checked })
      : await signIn(data);
    const id = pendingId;
    const title = returnFocus?.dataset?.favTitle;
    if (id) addFavorite(id);
    form.reset();
    dialog.close();
    paint();
    const first = profile.name.split(' ')[0];
    toast(id
      ? html`Listo, ${first}. ${title ?? 'La propiedad'} quedó en tus destacados. <a href="/destacados/">Ver destacados</a>`
      : html`Hola, ${first}. Ya puedes guardar tus destacados.`);
  } catch (error) {
    status.dataset.state = 'error';
    status.textContent = error.message;
  } finally {
    submit.removeAttribute('aria-busy');
  }
}

/**
 * Abre la ventana de perfil. `id` es el elemento que se guardará al terminar (opcional).
 * @param {{ id?: string|null, trigger?: HTMLElement|null, mode?: 'create'|'signin' }} [options]
 */
export function openProfileDialog({ id = null, trigger = null, mode = 'create' } = {}) {
  if (!dialog) buildDialog();
  setMode(mode);
  pendingId = id;
  returnFocus = trigger ?? document.activeElement;
  if (typeof dialog.showModal === 'function') dialog.showModal();
  else dialog.setAttribute('open', '');
  dialog.querySelector('form').elements[mode === 'create' ? 'name' : 'email'].focus();
}

/** Inicia el corazón en toda la página. Llamar una vez (js/main.js). */
export function initFavorites() {
  document.addEventListener('click', (event) => {
    const btn = event.target.closest('[data-fav]');
    if (!btn) return;
    event.preventDefault();
    if (!getProfile()) {
      openProfileDialog({ id: btn.dataset.fav, trigger: btn });
      return;
    }
    const on = toggleFavorite(btn.dataset.fav);
    const title = btn.dataset.favTitle ?? 'La propiedad';
    toast(on
      ? html`${title} quedó en tus destacados. <a href="/destacados/">Ver destacados</a>`
      : html`${title} se quitó de tus destacados.`);
  });
  window.addEventListener('favorites:change', paint);
  window.addEventListener('profile:change', paint);
  window.addEventListener('storage', paint);   // otra pestaña
  paint();
}

/** Vuelve a pintar los corazones tras insertar tarjetas nuevas (catálogo, similares, inicio). */
export const refreshFavorites = paint;
