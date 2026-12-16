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
import { searchListings, countListings, PRICE_RANGES, SORTS } from '../services/catalog.js';
import { getSavedFilters, findSavedFilter, saveFilter, removeSavedFilter } from '../services/saved-filters.js';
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
const listFormat = new Intl.ListFormat('es', { type: 'conjunction' });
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

  /* ---------- Colonias: casillas que pinta el servidor con las colonias de la base de datos ----------
     Se pueden elegir varias; en la URL van separadas por coma (?zona=polanco,condesa). */
  const zonePicker = root.querySelector('[data-zone-picker]');
  const zoneToggle = root.querySelector('[data-zone-toggle]');
  const zonePanel = root.querySelector('[data-zone-panel]');
  const zoneSummary = root.querySelector('[data-zone-summary]');
  const zoneSearch = root.querySelector('[data-zone-search]');
  const zoneEmpty = root.querySelector('[data-zone-empty]');
  const zoneApply = root.querySelector('[data-zone-apply]');
  const zoneInputs = [...form.querySelectorAll('input[name="zona"]')];
  const zones = zoneInputs.map((input) => ({
    id: input.value,
    name: input.closest('label').querySelector('.zone-picker__name').textContent.trim(),
  }));
  const zoneName = (id) => zones.find((z) => z.id === id)?.name;
  const zoneIds = (value) => String(value ?? '').split(',').map((id) => id.trim()).filter(Boolean);
  /** Solo colonias que existen, sin repetir y en el orden de la lista (URL canónica). */
  const normalizeZones = (value) => {
    const wanted = new Set(zoneIds(value));
    return zones.filter((z) => wanted.has(z.id)).map((z) => z.id).join(',');
  };
  /** "Polanco", "Polanco y Condesa", "Polanco, Condesa y San Ángel", "4 colonias". */
  const zonesText = (value) => {
    const names = zoneIds(value).map(zoneName).filter(Boolean);
    return names.length > 3 ? `${names.length} colonias` : listFormat.format(names);
  };

  /* ---------- Estado <-> URL ---------- */
  const allowed = (key, value) => {
    if (key === 'precio') return value in PRICE_RANGES;
    if (key === 'orden') return SORTS.includes(value);
    if (key === 'pagina') return /^\d+$/.test(value);
    const control = form.elements[key];
    if (!control) return false;
    return control instanceof RadioNodeList || control.options
      ? [...(control.options ?? control)].some((o) => o.value === value)
      : true;
  };

  function readUrl(search = location.search) {
    const params = new URLSearchParams(search);
    const state = {};
    KEYS.forEach((key) => {
      if (key in fixed) return;
      if (key === 'zona') {
        const value = normalizeZones(params.getAll('zona').join(','));
        if (value) state.zona = value;
        return;
      }
      const value = params.get(key);
      if (value && allowed(key, value)) state[key] = value;
    });
    return state;
  }

  function toQueryString(state) {
    const params = new URLSearchParams();
    KEYS.forEach((key) => {
      const value = state[key];
      if (value && value !== DEFAULTS[key] && !(key in fixed)) params.set(key, value);
    });
    const qs = params.toString().replace(/%2C/gi, ',');   // ?zona=polanco,condesa legible
    return qs ? `?${qs}` : '';
  }

  function readForm() {
    const data = new FormData(form);
    const state = {};
    KEYS.forEach((key) => {
      const value = key === 'zona'
        ? normalizeZones(data.getAll('zona').join(','))
        : data.get(key) ?? (key === 'orden' ? sort?.value : null);
      if (value) state[key] = String(value);
    });
    delete state.pagina;
    return state;
  }

  /** Marca la opción con ese valor (RadioNodeList.value = '' no marca la opción vacía en todos los navegadores). */
  function setControl(key, value) {
    if (key === 'zona') {
      const ids = zoneIds(value);
      zoneInputs.forEach((input) => { input.checked = ids.includes(input.value); });
      updateZoneSummary();
      return;
    }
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
    if (q.zona) return `${noun} en ${zonesText(q.zona)}`;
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
    // Una etiqueta por colonia, para poder quitar solo una
    const chips = keys.flatMap((key) => (key === 'zona'
      ? zoneIds(state.zona).map((id) => ({ key, value: id, label: zoneName(id) }))
      : [{ key, value: '', label: chipLabel(key, state[key]) }]));
    activeList.innerHTML = chips.map(({ key, value, label }) => html`<li><button class="active-filters__chip" type="button" data-remove="${key}" data-value="${value}" aria-label="Quitar filtro: ${label}">${label}<span aria-hidden="true">×</span></button></li>`).join('');
    updateSaveButton();
  }

  /* ---------- Filtros guardados ---------- */
  const saveBtn = root.querySelector('[data-save-filter]');
  const saveLabel = root.querySelector('[data-save-label]');
  const savedBox = root.querySelector('[data-saved-filters]');
  const savedList = root.querySelector('[data-saved-list]');
  const savedStatus = root.querySelector('[data-saved-status]');

  /** La búsqueda que se guarda: filtros sin página ni orden. */
  const savedQuery = (state) => {
    const { pagina, orden, ...filters } = state;
    return toQueryString(filters);
  };

  function filterName(state) {
    const parts = [headingFor(state)];
    ['precio', 'superficie', 'recamaras', 'banos'].forEach((key) => {
      if (state[key]) parts.push(chipLabel(key, state[key]));
    });
    return parts.join(' · ');
  }

  function updateSaveButton() {
    if (!saveBtn) return;
    const saved = Boolean(findSavedFilter(savedQuery(current)));
    saveBtn.setAttribute('aria-pressed', String(saved));
    saveLabel.textContent = saved ? 'Filtro guardado' : 'Guardar filtro';
    savedList?.querySelectorAll('[data-saved-open]').forEach((link) => {
      if (link.dataset.savedOpen === savedQuery(current)) link.setAttribute('aria-current', 'true');
      else link.removeAttribute('aria-current');
    });
  }

  function renderSaved() {
    if (!savedBox) return;
    const list = getSavedFilters();
    savedBox.hidden = !list.length;
    savedList.innerHTML = list.map((f) => html`<li class="saved-filters__item">
      <a class="saved-filters__link" href="${basePath}${f.query}" data-saved-open="${f.query}">${f.name}</a>
      <button class="saved-filters__remove" type="button" data-saved-remove="${f.id}" aria-label="Borrar filtro guardado: ${f.name}"><span aria-hidden="true">×</span></button>
    </li>`).join('');
    updateSaveButton();
  }

  saveBtn?.addEventListener('click', () => {
    const query = savedQuery(current);
    if (!query) return;
    const existing = findSavedFilter(query);
    if (existing) {
      removeSavedFilter(existing.id);
      savedStatus.textContent = 'Se quitó el filtro guardado.';
    } else {
      savedStatus.textContent = saveFilter({ query, name: filterName(current) })
        ? 'Filtro guardado. Lo encuentras en «Filtros guardados».'
        : 'No se pudo guardar el filtro en este navegador.';
    }
    renderSaved();
  });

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
    if (!select) continue;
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

  /* ---------- Lista desplegable de colonias (varias a la vez) ---------- */
  function updateZoneSummary() {
    if (!zoneSummary) return;
    const names = zoneInputs.filter((input) => input.checked).map((input) => zoneName(input.value));
    zoneSummary.textContent = names.length === 0 ? 'Todas las zonas'
      : names.length <= 2 ? listFormat.format(names)
      : `${names[0]} y ${names.length - 1} más`;
    const selected = zonePanel?.querySelector('[data-zone-selected]');
    if (selected) selected.textContent = names.length === 0 ? '' : names.length === 1 ? '1 elegida' : `${names.length} elegidas`;
    zonePicker.toggleAttribute('data-has-value', names.length > 0);
  }

  let zoneCountId = 0;
  async function updateZoneApply() {
    if (!zoneApply) return;
    const id = ++zoneCountId;
    const n = await countListings({ ...readForm(), ...fixed }).catch(() => null);
    if (id !== zoneCountId || n === null) return;
    zoneApply.textContent = n ? `Ver ${countText(n)}` : 'Sin resultados';
  }

  function openZones(open) {
    if (!zonePanel || zonePanel.hidden === !open) return;
    zonePanel.hidden = !open;
    zoneToggle.setAttribute('aria-expanded', String(open));
    zonePicker.toggleAttribute('data-open', open);
    if (open) {
      updateZoneApply();
      (zoneSearch ?? zoneInputs[0])?.focus();
    }
  }

  zoneToggle?.addEventListener('click', () => openZones(zonePanel.hidden));
  document.addEventListener('click', (event) => {
    if (zonePicker && !zonePicker.contains(event.target)) openZones(false);
  });
  zonePicker?.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !zonePanel.hidden) {
      event.preventDefault();
      openZones(false);
      zoneToggle.focus();
    }
  });
  zonePicker?.addEventListener('focusout', (event) => {
    if (event.relatedTarget && !zonePicker.contains(event.relatedTarget)) openZones(false);
  });
  zonePanel?.addEventListener('change', (event) => {
    if (event.target.name !== 'zona') return;
    updateZoneSummary();
    updateZoneApply();
  });
  zoneSearch?.addEventListener('keydown', (event) => { if (event.key === 'Enter') event.preventDefault(); });
  zoneSearch?.addEventListener('input', () => {
    const term = zoneSearch.value.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();
    let visible = 0;
    zonePanel.querySelectorAll('[data-zone-option]').forEach((option) => {
      const match = !term || option.dataset.search.includes(term);
      option.hidden = !match;
      if (match) visible += 1;
    });
    zoneEmpty.hidden = visible > 0;
  });
  root.querySelector('[data-zone-clear]')?.addEventListener('click', () => {
    zoneInputs.forEach((input) => { input.checked = false; });
    updateZoneSummary();
    updateZoneApply();
  });

  /* ---------- Panel de filtros (<dialog>) ---------- */
  const updateApplyCount = async () => {
    const n = await countListings({ ...readForm(), ...fixed });
    applyBtn.textContent = n ? `Ver ${countText(n)}` : 'Sin resultados con estos filtros';
  };

  openBtn?.addEventListener('click', () => {
    openZones(false);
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
    openZones(false);
    if (dialog?.open) { current = state; dialog.close(); }
    navigate(state, { scroll: false });
  });

  sort?.addEventListener('change', () => navigate({ ...current, orden: sort.value, pagina: undefined }));

  root.addEventListener('click', (event) => {
    const remove = event.target.closest('[data-remove]');
    if (remove) {
      const next = { ...current };
      const key = remove.dataset.remove;
      const rest = key === 'zona' && remove.dataset.value
        ? zoneIds(next.zona).filter((id) => id !== remove.dataset.value).join(',')
        : '';
      if (rest) next.zona = rest;
      else delete next[key];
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
    const savedLink = event.target.closest('[data-saved-open]');
    if (savedLink && !event.metaKey && !event.ctrlKey) {
      event.preventDefault();
      navigate({ ...readUrl(savedLink.dataset.savedOpen), ...(current.orden ? { orden: current.orden } : {}) });
      return;
    }
    const savedRemove = event.target.closest('[data-saved-remove]');
    if (savedRemove) {
      removeSavedFilter(savedRemove.dataset.savedRemove);
      savedStatus.textContent = 'Se borró el filtro guardado.';
      renderSaved();
      (savedList.querySelector('a') ?? title).focus?.();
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
  renderSaved();
}
