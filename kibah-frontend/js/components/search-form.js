/**
 * Buscador principal. En la portada: colonia o zona y presupuesto (propuesta L1); el campo tipo es opcional.
 * Formulario GET a /propiedades/ (funciona sin JS). JS solo completa las zonas desde el servicio.
 * Integración: el backend lee ?zona=&precio= (y ?tipo= si el formulario lo incluye).
 */
import { getZones } from '../services/catalog.js';
import { html } from '../utils/dom.js';

export async function initSearchForms(forms) {
  if (!forms.length) return;
  const zones = await getZones();
  const options = zones.map((z) => html`<option value="${z.id}">${z.name}</option>`).join('');
  forms.forEach((form) => {
    const select = form.querySelector('[name="zona"]');
    if (select) select.insertAdjacentHTML('beforeend', options);
  });
}
