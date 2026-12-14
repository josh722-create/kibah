/**
 * Catálogo de propiedades reutilizable (RF-20 a RF-27): buscador, panel de filtros, filtros activos,
 * orden, conteo, retícula, paginación y estados de carga, vacío y error.
 *
 * Entrada: elemento [data-catalog] con el marcado de /propiedades/index.html. Configuración por atributos:
 * - data-fixed='{"estatus":"preventa"}' o '{"zona":"polanco"}': filtros fijos de la página (preventas, zonas).
 *   No aparecen como filtros activos ni en la URL; el formulario no debe incluir sus controles.
 * La URL es la fuente de verdad: los parámetros se normalizan (orden fijo, sin vacíos) y se conservan
 * con history.pushState; atrás y adelante restauran la búsqueda.
 * Datos: solo a través de js/services/catalog.js (D-03). Integración: el backend puede renderizar la primera
 * página en el HTML y este módulo seguirá funcionando igual (ver docs/seo-rendering.md).
 */
import { searchListings, countListings, getZones, PRICE_RANGES, SORTS } from '../services/catalog.js';
import { renderPropertyCard } from './property-card.js';
import { html } from '../utils/dom.js';

/** Orden canónico de los parámetros en la URL (docs/seo-rendering.md: parámetros normalizados). */
const KEYS = ['zona', 'precio', 'tipo', 'superficie', 'recamaras', 'banos', 'estatus', 'orden', 'pagina'];
/** Filtros que viven en el panel "Más filtros" (los demás están en la barra). */
const PANEL_KEYS = ['estatus', 'tipo', 'superficie', 'recamaras', 'banos'];
const DEFAULTS = { orden: 'relevancia', pagina: '1' };

const TYPE_PLURAL = { casa: 'Casas', departamento: 'Departamentos', penthouse: 'Penthouses' };
const SKELETON_COUNT = 6;

const nf = new Intl.NumberFormat('es-MX');
const countText = (n) => `${nf.format(n)} ${n === 1 ? 'propiedad' : 'propiedades'}`;

export async function initCatalog(root) {
  if (!root) return;
  const form = root.querySelector('[data-catalog-form]');
  const dialog = root.querySelector('#filtros');
  const grid = root.querySelector('[data-results]');
  const title = root.querySelector('[data-results-title]');
  const count = root.querySelector('[data-results-count]');
  const empty = root.querySelector('[data-empty]');
  const error = root.querySelector('[data-error]');
  const pagination = root.querySelector('[data-pagination]');
  const active = root.querySelector('[data-active-filters]');
  const activeList = root.querySelector('[data-active-list]');
  const sort = root.querySelector('[data-sort]');
  const openBtn = root.querySelector('[data-filters-open]');
  const openCount = root.querySelector('[data-filters-count]');
  const applyBtn = root.querySelector('[data-filters-apply]');
  const fixed = JSON.parse(root.dataset.fixed || '{}');
  const basePath = new URL(form.action).pathname;
  const baseTitle = document.title.split(' · ').pop();

  /* ---------- Zonas (para el selector y para validar ?zona=) ---------- */
  const zones = await getZones().catch(() => []);
  const zoneSelect = form.elements.zona;
  if (zoneSelect) zoneSelect.insertAdjacentHTML('beforeend', zones.map((z) => html`<option value="${z.id}">${z.name}</option>`).join(''));
  const zoneName = (id) => zones.find((z) => z.id === id)?.name;

  /* ---------- Estado <-> URL ---------- */
  const allowed = (key, value) => {
    if (key === 'zona') return Boolean(zoneName(value));
    if (key === 'precio') return value in PRICE_RANGES;
    if (key === 'orden') return SORTS.includes(value);
    if (key === 'pagina') return /^\d+$/.test(value);
    const control = form.elements[key];
    if (!control) return false;
    return control instanceof RadioNodeList || control.options
      ? [...(control.options ?? control)].some((o) => o.value === value)
      : true;
  };

  function readUrl() {
    const params = new URLSearchParams(location.search);
    const state = {};
    KEYS.forEach((key) => {
      const value = params.get(key);
      if (value && !(key in fixed) && allowed(key, value)) state[key] = value;
    });
    return state;
  }

  function toQueryString(state) {
    const params = new URLSearchParams();
    KEYS.forEach((key) => {
      const value = state[key];
      if (value && value !== DEFAULTS[key] && !(key in fixed)) params.set(key, value);
    });
    const qs = params.toString();
    return qs ? `?${qs}` : '';
  }

  function readForm() {
    const data = new FormData(form);
    const state = {};
    KEYS.forEach((key) => {
      const value = data.get(key) ?? (key === 'orden' ? sort?.value : null);
      if (value) state[key] = String(value);
    });
    delete state.pagina;
    return state;
  }

  /** Marca la opción con ese valor (RadioNodeList.value = '' no marca la opción vacía en todos los navegadores). */
  function setControl(key, value) {
    const control = form.elements[key];
    if (!control) return;
    if (control instanceof RadioNodeList) {
      [...control].forEach((input) => { input.checked = input.value === value; });
    } else {
      control.value = value;
    }
  }

  function writeForm(state) {
    KEYS.forEach((key) => setControl(key, state[key] ?? (key === 'orden' ? DEFAULTS.orden : '')));
    if (sort) sort.value = state.orden ?? DEFAULTS.orden;
    const n = PANEL_KEYS.filter((key) => state[key]).length;
    if (openCount) {
      openCount.hidden = !n;
      openCount.innerHTML = n ? `${n}<span class="visually-hidden"> ${n === 1 ? 'filtro activo' : 'filtros activos'}</span>` : '';
    }
    openBtn?.setAttribute('aria-label', n ? `Más filtros, ${n} activos` : 'Más filtros');
  }

  /* ---------- Textos derivados ---------- */
  function headingFor(state) {
    const q = { ...state, ...fixed };
    let noun = TYPE_PLURAL[q.tipo] ?? 'Propiedades';
    if (q.estatus === 'preventa') noun = q.tipo ? `${noun} en preventa` : 'Preventas';
    if (q.estatus === 'venta') noun = `${noun} en venta`;
    if (q.zona) return `${noun} en ${zoneName(q.zona) ?? ''}`;
    return noun === 'Propiedades' ? 'Todas las propiedades' : noun;
  }

  function chipLabel(key, value) {
    if (key === 'zona') return zoneName(value);
    const control = form.elements[key];
    if (!control) return value;
    if (control instanceof RadioNodeList) {
      return [...control].find((input) => input.value === value)?.dataset.chip ?? value;
    }
    return [...control.options].find((o) => o.value === value)?.textContent ?? value;
  }

  /* ---------- Pintado ---------- */
  function renderChips(state) {
    const keys = KEYS.filter((key) => state[key] && key !== 'orden' && key !== 'pagina');
    active.hidden = !keys.length;
    activeList.innerHTML = keys.map((key) => {
      const label = chipLabel(key, state[key]);
      return html`<li><button class="active-filters__chip" type="button" data-remove="${key}" aria-label="Quitar filtro: ${label}">${label}<span aria-hidden="true">×</span></button></li>`;
    }).join('');
  }

  function renderSkeleton() {
    grid.setAttribute('aria-busy', 'true');
    grid.innerHTML = Array.from({ length: SKELETON_COUNT }, () => `<li class="catalog__skeleton" aria-hidden="true">
      <span class="catalog__skeleton-media"></span><span class="catalog__skeleton-line"></span><span class="catalog__skeleton-line catalog__skeleton-line--short"></span>
    </li>`).join('');
    count.textContent = 'Cargando propiedades…';
    empty.hidden = true;
    error.hidden = true;
  }

  function pageHref(state, page) {
    return `${basePath}${toQueryString({ ...state, pagina: String(page) })}`;
  }

  function renderPagination(state, { page, pageCount }) {
    pagination.hidden = pageCount < 2;
    if (pageCount < 2) { pagination.innerHTML = ''; return; }
    const items = [];
    if (page > 1) items.push(html`<li><a class="pagination__link" href="${pageHref(state, page - 1)}" data-goto-page="${page - 1}" rel="prev">Anterior</a></li>`);
    for (let i = 1; i <= pageCount; i += 1) {
      items.push(i === page
        ? html`<li><span class="pagination__link" aria-current="page">${i}</span></li>`
        : html`<li><a class="pagination__link" href="${pageHref(state, i)}" data-goto-page="${i}" aria-label="Página ${i}">${i}</a></li>`);
    }
    if (page < pageCount) items.push(html`<li><a class="pagination__link" href="${pageHref(state, page + 1)}" data-goto-page="${page + 1}" rel="next">Siguiente</a></li>`);
    pagination.innerHTML = `<ul class="pagination__list">${items.join('')}</ul>`;
  }

  let requestId = 0;
  let current = {};

  async function render(state, { scroll = false } = {}) {
    current = state;
    const id = ++requestId;
    writeForm(state);
    renderChips(state);
    const heading = headingFor(state);
    title.textContent = heading;
    document.title = `${heading} · ${baseTitle}`;
    renderSkeleton();
    if (scroll) root.querySelector('.catalog__results').scrollIntoView({ behavior: 'auto', block: 'start' });

    try {
      const result = await searchListings({ ...state, ...fixed });
      if (id !== requestId) return; // llegó una búsqueda más reciente
      grid.innerHTML = result.items.map((item) => `<li>${renderPropertyCard(item)}</li>`).join('');
      grid.setAttribute('aria-busy', 'false');
      // Página fuera de rango (p. ej. ?pagina=99): se corrige en la URL sin crear otra entrada del historial
      if (String(result.page) !== String(state.pagina ?? 1)) {
        current = { ...state, pagina: String(result.page) };
        history.replaceState(null, '', `${basePath}${toQueryString(current)}`);
      }
      count.textContent = result.total
        ? `${countText(result.total)}${result.pageCount > 1 ? ` · página ${result.page} de ${result.pageCount}` : ''}`
        : 'Sin resultados';
      empty.hidden = result.total > 0;
      renderPagination(state, result);
    } catch (err) {
      if (id !== requestId) return;
      console.error('[catálogo] No se pudo completar la búsqueda', err);
      grid.innerHTML = '';
      grid.setAttribute('aria-busy', 'false');
      count.textContent = '';
      error.hidden = false;
      pagination.hidden = true;
    }
  }

  function navigate(state, options) {
    const url = `${basePath}${toQueryString(state)}`;
    if (url !== `${location.pathname}${location.search}`) history.pushState(null, '', url);
    render(state, options);
  }

  /* ---------- Estado "abierto" de los campos del buscador ----------
     El <select> nativo no avisa cuándo despliega su lista; se aproxima con el puntero y el teclado
     para que el campo muestre el indicador girado mientras la lista está abierta. */
  for (const field of root.querySelectorAll('[data-search-field]')) {
    const select = field.querySelector('select');
    const setOpen = (on) => field.toggleAttribute('data-open', on);
    select.addEventListener('pointerdown', () => setOpen(!field.hasAttribute('data-open')));
    select.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' || event.key === 'Tab') setOpen(false);
      else if (event.key === 'F4' || (event.altKey && event.key === 'ArrowDown') || event.key === ' ') setOpen(true);
      else if (event.key === 'Enter') setOpen(!field.hasAttribute('data-open'));
    });
    select.addEventListener('change', () => setOpen(false));
    select.addEventListener('blur', () => setOpen(false));
  }

  /* ---------- Panel de filtros (<dialog>) ---------- */
  const updateApplyCount = async () => {
    const n = await countListings({ ...readForm(), ...fixed });
    applyBtn.textContent = n ? `Ver ${countText(n)}` : 'Sin resultados con estos filtros';
  };

  openBtn?.addEventListener('click', () => {
    dialog.showModal();
    openBtn.setAttribute('aria-expanded', 'true');
    updateApplyCount();
  });
  dialog?.addEventListener('close', () => {
    openBtn?.setAttribute('aria-expanded', 'false');
    writeForm(current); // cerrar sin aplicar descarta los cambios del panel
  });
  root.querySelector('[data-filters-close]')?.addEventListener('click', () => dialog.close());
  dialog?.addEventListener('click', (event) => { if (event.target === dialog) dialog.close(); }); // clic en el fondo
  dialog?.addEventListener('change', updateApplyCount);
  root.querySelector('[data-filters-clear]')?.addEventListener('click', () => {
    PANEL_KEYS.forEach((key) => setControl(key, ''));
    updateApplyCount();
  });

  /* ---------- Eventos ---------- */
  form.addEventListener('submit', (event) => {
    event.preventDefault();
    const state = readForm();
    if (dialog?.open) { current = state; dialog.close(); }
    navigate(state, { scroll: false });
  });

  sort?.addEventListener('change', () => navigate({ ...current, orden: sort.value, pagina: undefined }));

  root.addEventListener('click', (event) => {
    const remove = event.target.closest('[data-remove]');
    if (remove) {
      const next = { ...current };
      delete next[remove.dataset.remove];
      delete next.pagina;
      navigate(next);
      // El chip desaparece: el foco pasa al siguiente filtro activo o al título de resultados
      requestAnimationFrame(() => (activeList.querySelector('button') ?? title).focus?.());
      return;
    }
    if (event.target.closest('[data-clear-all]')) {
      navigate(current.orden ? { orden: current.orden } : {});
      return;
    }
    if (event.target.closest('[data-retry]')) {
      render(current);
      return;
    }
    const pageLink = event.target.closest('[data-goto-page]');
    if (pageLink && !event.metaKey && !event.ctrlKey) {
      event.preventDefault();
      navigate({ ...current, pagina: pageLink.dataset.gotoPage }, { scroll: true });
      return;
    }
  });

  window.addEventListener('popstate', () => render(readUrl()));

  title.tabIndex = -1;
  // Al cargar, la URL se normaliza (orden fijo, sin parámetros vacíos ni inválidos) sin crear historial
  const initial = readUrl();
  const canonical = `${basePath}${toQueryString(initial)}`;
  if (canonical !== `${location.pathname}${location.search}`) history.replaceState(null, '', `${canonical}${location.hash}`);
  render(initial);
}
