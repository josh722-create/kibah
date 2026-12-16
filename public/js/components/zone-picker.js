/**
 * Colonias: lista desplegable con casillas (partials/zone-picker.blade.php). La usan el catálogo y la portada.
 * Se pueden elegir varias; en la URL van separadas por coma (?zona=polanco,condesa).
 *
 * initZonePicker(picker, { onChange, onOpen }) devuelve:
 * - zones                  [{ id, name }] en el orden de la lista
 * - value() / setValue(v)  ids elegidos como texto "a,b"
 * - nameOf(id)             nombre de una colonia
 * - open(bool)             abre o cierra el panel
 * - setApplyText(texto)    texto del botón del panel
 */
const listFormat = new Intl.ListFormat('es', { type: 'conjunction' });
const plain = (text) => text.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();

export function initZonePicker(picker, { onChange = () => {}, onOpen = () => {} } = {}) {
  if (!picker) return null;
  const toggle = picker.querySelector('[data-zone-toggle]');
  const panel = picker.querySelector('[data-zone-panel]');
  const summary = picker.querySelector('[data-zone-summary]');
  const selected = picker.querySelector('[data-zone-selected]');
  const search = picker.querySelector('[data-zone-search]');
  const empty = picker.querySelector('[data-zone-empty]');
  const apply = picker.querySelector('[data-zone-apply]');
  const inputs = [...picker.querySelectorAll('input[name="zona"]')];
  const zones = inputs.map((input) => ({
    id: input.value,
    name: input.closest('label').querySelector('.zone-picker__name').textContent.trim(),
  }));
  const nameOf = (id) => zones.find((z) => z.id === id)?.name;

  const value = () => inputs.filter((input) => input.checked).map((input) => input.value).join(',');

  function update() {
    const names = inputs.filter((input) => input.checked).map((input) => nameOf(input.value));
    summary.textContent = names.length === 0 ? 'Todas las zonas'
      : names.length <= 2 ? listFormat.format(names)
      : `${names[0]} y ${names.length - 1} más`;
    if (selected) selected.textContent = names.length === 0 ? '' : names.length === 1 ? '1 elegida' : `${names.length} elegidas`;
    picker.toggleAttribute('data-has-value', names.length > 0);
  }

  function setValue(text) {
    const ids = String(text ?? '').split(',').map((id) => id.trim()).filter(Boolean);
    inputs.forEach((input) => { input.checked = ids.includes(input.value); });
    update();
  }

  function filter(term) {
    let visible = 0;
    picker.querySelectorAll('[data-zone-option]').forEach((option) => {
      const match = !term || option.dataset.search.includes(term);
      option.hidden = !match;
      if (match) visible += 1;
    });
    if (empty) empty.hidden = visible > 0;
  }

  function open(on) {
    if (panel.hidden === !on) return;
    panel.hidden = !on;
    toggle.setAttribute('aria-expanded', String(on));
    picker.toggleAttribute('data-open', on);
    if (on) {
      onOpen();
      (search ?? inputs[0])?.focus({ preventScroll: true });
    } else if (search?.value) {
      search.value = '';
      filter('');
    }
  }

  toggle.addEventListener('click', () => open(panel.hidden));
  document.addEventListener('click', (event) => {
    if (!picker.contains(event.target)) open(false);
  });
  picker.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !panel.hidden) {
      event.preventDefault();
      event.stopPropagation();
      open(false);
      toggle.focus();
    }
  });
  picker.addEventListener('focusout', (event) => {
    if (event.relatedTarget && !picker.contains(event.relatedTarget)) open(false);
  });
  panel.addEventListener('change', (event) => {
    if (event.target.name !== 'zona') return;
    update();
    onChange(value());
  });
  search?.addEventListener('keydown', (event) => { if (event.key === 'Enter') event.preventDefault(); });
  search?.addEventListener('input', () => filter(plain(search.value)));
  picker.querySelector('[data-zone-clear]')?.addEventListener('click', () => {
    setValue('');
    onChange('');
    (search ?? inputs[0])?.focus({ preventScroll: true });
  });

  update();
  return {
    zones,
    nameOf,
    value,
    setValue,
    open,
    setApplyText: (text) => { if (apply) apply.textContent = text; },
  };
}
