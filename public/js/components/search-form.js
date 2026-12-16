/**
 * Buscador de la portada: colonias (varias, js/components/zone-picker.js) y presupuesto.
 * Formulario GET a /propiedades (funciona sin JS: manda ?zona=a&zona=b). Con JS, las colonias van
 * juntas en un solo parámetro (?zona=a,b) y el botón del panel dice cuántas propiedades hay.
 */
import { countListings } from '../services/catalog.js';
import { initZonePicker } from './zone-picker.js';

const nf = new Intl.NumberFormat('es-MX');
const countText = (n) => `${nf.format(n)} ${n === 1 ? 'propiedad' : 'propiedades'}`;

export function initSearchForms(forms) {
  forms.forEach((form) => {
    const price = form.querySelector('[name="precio"]');
    const query = () => ({ zona: picker?.value() || undefined, precio: price?.value || undefined });

    let countId = 0;
    async function updateCount() {
      const id = ++countId;
      const n = await countListings(query()).catch(() => null);
      if (id !== countId || n === null) return;
      picker.setApplyText(n ? `Ver ${countText(n)}` : 'Sin resultados');
    }

    const picker = initZonePicker(form.querySelector('[data-zone-picker]'), { onOpen: updateCount, onChange: updateCount });

    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const params = new URLSearchParams();
      Object.entries(query()).forEach(([key, value]) => { if (value) params.set(key, value); });
      const qs = params.toString().replace(/%2C/gi, ',');
      location.assign(`${new URL(form.action).pathname}${qs ? `?${qs}` : ''}`);
    });
  });
}
