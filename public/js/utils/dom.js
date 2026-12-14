/** Utilidades mínimas de DOM. */

const ESCAPES = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };

/** Escapa texto para insertarlo en plantillas HTML. */
export function escapeHTML(value) {
  return String(value ?? '').replace(/[&<>"']/g, (c) => ESCAPES[c]);
}

/** Etiqueta para plantillas: escapa todas las interpolaciones salvo las marcadas con `raw()`. */
export function html(strings, ...values) {
  return strings.reduce((out, str, i) => {
    if (i >= values.length) return out + str;
    const value = values[i];
    const rendered = Array.isArray(value)
      ? value.map((v) => (v?.__raw ? v.value : escapeHTML(v))).join('')
      : value?.__raw ? value.value : escapeHTML(value);
    return out + str + rendered;
  }, '');
}

/** Marca un fragmento ya construido con `html` para que no se vuelva a escapar. */
export function raw(value) {
  return { __raw: true, value };
}
