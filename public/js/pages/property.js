/**
 * Ficha de propiedad en venta (/propiedades/{slug}/) y de preventa (/preventas/{slug}/, RF-56). El HTML llega
 * completo (tools/fichas/build-fichas.py o SSR); aquí solo se añade el comportamiento:
 * - Galería y visor (components/gallery.js).
 * - «Ver más» en la descripción (RF-44): se recorta solo si de verdad es larga.
 * - Compartir (Web Share API o copiar enlace, RF-50). «Guardar» (RF-32) lo maneja components/favorite.js.
 * - Agendar visita (venta) o Solicitar información (preventa) en un <dialog> (RF-48); el formulario lo valida
 *   y envía components/contact-form.js.
 * - Similares (RF-54): propiedades parecidas en venta u otras preventas, según `kind`.
 * Datos: #initial-data `{ kind: 'venta'|'preventa', property, zone }`; si no existe, se piden al servicio por
 * el slug de la URL (getProperty o getDevelopment según <body data-kind>).
 * Integración con backend: el servidor debe incluir #initial-data con el contrato de getProperty().
 */
import { initGallery } from '../components/gallery.js';
import { renderPropertyCard } from '../components/property-card.js';
import { getDevelopment, getProperty, getSimilarDevelopments, getSimilarProperties } from '../services/catalog.js';

function readInitialData() {
  try {
    return JSON.parse(document.getElementById('initial-data')?.textContent ?? 'null');
  } catch {
    return null;
  }
}

function initReadMore() {
  const box = document.querySelector('[data-readmore]');
  const toggle = document.querySelector('[data-readmore-toggle]');
  if (!box || !toggle) return;
  box.classList.add('is-clamped');
  if (box.scrollHeight <= box.clientHeight + 4) { box.classList.remove('is-clamped'); return; }
  toggle.hidden = false;
  toggle.addEventListener('click', () => {
    const open = box.classList.toggle('is-clamped') === false;
    toggle.setAttribute('aria-expanded', String(open));
    toggle.textContent = open ? 'Ver menos' : 'Ver más';
  });
}

function initShare(property, zone) {
  const btn = document.querySelector('[data-share]');
  const status = document.querySelector('[data-share-status]');
  if (!btn) return;
  const canShare = typeof navigator.share === 'function';
  const canCopy = Boolean(navigator.clipboard?.writeText);
  if (!canShare && !canCopy) return;   // sin destino funcional, el botón no aparece (D-05)
  btn.hidden = false;
  const url = location.href.split('#')[0];
  btn.addEventListener('click', async () => {
    const name = property.title ?? property.name;
    const data = { title: `${name} · KIBAH`, text: `${name} en ${zone?.name ?? ''}`, url };
    try {
      if (canShare) { await navigator.share(data); return; }
      await navigator.clipboard.writeText(url);
      if (status) status.textContent = 'Enlace copiado.';
      setTimeout(() => { if (status) status.textContent = ''; }, 3000);
    } catch {
      /* El usuario canceló el diálogo de compartir: no se muestra nada. */
    }
  });
}

function initVisit() {
  const dialog = document.querySelector('[data-visit-dialog]');
  if (!dialog || typeof HTMLDialogElement === 'undefined') return;   // sin <dialog>: el enlace lleva a /contacto/
  const date = dialog.querySelector('[data-min-today]');
  if (date) date.min = new Date().toISOString().slice(0, 10);
  let opener = null;
  document.addEventListener('click', (e) => {
    const link = e.target.closest('[data-visit-open]');
    if (!link) return;
    e.preventDefault();
    opener = link;
    document.documentElement.classList.add('has-dialog');
    dialog.showModal();
    dialog.querySelector('input:not([type=hidden])')?.focus();
  });
  dialog.querySelector('[data-visit-close]')?.addEventListener('click', () => dialog.close());
  dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
  dialog.addEventListener('close', () => {
    document.documentElement.classList.remove('has-dialog');
    opener?.focus();
  });
}

async function renderSimilar(property, kind) {
  const section = document.querySelector('[data-similar]');
  const list = section?.querySelector('[data-render="similar"]');
  if (!list) return;
  const items = kind === 'preventa'
    ? await getSimilarDevelopments(property, { limit: 3 })
    : await getSimilarProperties(property, { limit: 3 });
  if (!items.length) return;
  list.innerHTML = items.map((p) => `<li>${renderPropertyCard(p)}</li>`).join('');
  section.hidden = false;
}

export async function initProperty() {
  initGallery(document.querySelector('[data-gallery]'));
  initReadMore();
  initVisit();

  const kind = document.body.dataset.kind === 'preventa' ? 'preventa' : 'venta';
  let data = readInitialData();
  if (!data?.property) {
    const slug = location.pathname.split('/').filter(Boolean).pop();
    const property = await (kind === 'preventa' ? getDevelopment(slug) : getProperty(slug));
    data = property ? { property, zone: property.zone } : null;
  }
  if (!data) return;
  initShare(data.property, data.zone);
  try {
    await renderSimilar(data.property, kind);
  } catch (error) {
    console.error('[ficha] No se pudieron cargar las propiedades similares', error);
  }
}
