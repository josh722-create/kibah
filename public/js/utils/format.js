/**
 * Formato de cifras en español de México (Intl). Única fuente de formato para precios y superficies.
 */

const priceFormatters = new Map();

/**
 * @param {{ amount: number, currency?: string }} price
 * @returns {string} p. ej. "$24,900,000 MXN"
 */
export function formatPrice(price) {
  if (!price || typeof price.amount !== 'number') return 'Precio a consultar';
  const currency = price.currency ?? 'MXN';
  if (!priceFormatters.has(currency)) {
    priceFormatters.set(currency, new Intl.NumberFormat('es-MX', { style: 'currency', currency, currencyDisplay: 'narrowSymbol', maximumFractionDigits: 0 }));
  }
  return `${priceFormatters.get(currency).format(price.amount)} ${currency}`;
}

const numberFormat = new Intl.NumberFormat('es-MX', { maximumFractionDigits: 0 });

/** @returns {string} p. ej. "1,400 m²" */
export function formatArea(value) {
  return `${numberFormat.format(value)} m²`;
}

/** "3 recámaras", "1 recámara". */
export function plural(count, singular, pluralForm = `${singular}s`) {
  return `${numberFormat.format(count)} ${count === 1 ? singular : pluralForm}`;
}

/** Baños completos y medios baños como en el mercado mexicano: "4.5 baños". */
export function formatBathrooms(full, half = 0) {
  const total = full + (half ? 0.5 * half : 0);
  return `${String(total)} ${total === 1 ? 'baño' : 'baños'}`;
}

const rangeFormat = new Intl.NumberFormat('es-MX', { maximumFractionDigits: 1 });

/** Rango "2 a 3" (admite medios, p. ej. "3 a 4.5 baños") o valor único. */
export function formatRange([min, max], unit = '') {
  const suffix = unit ? ` ${unit}` : '';
  return min === max ? `${rangeFormat.format(min)}${suffix}` : `${rangeFormat.format(min)} a ${rangeFormat.format(max)}${suffix}`;
}
