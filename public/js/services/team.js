/**
 * Servicio del equipo de KIBAH (sección «Nuestro equipo» del inicio).
 * Salida: personas con nombre, cargo y, si existen, teléfono (formato de pantalla y enlace tel:), correo y foto.
 * Integración con backend: misma firma; el equipo podrá venir del CMS.
 */
import { getMock } from './http.js';

/** "+52 55 1234 5678" → "+525512345678" para el enlace tel:. */
const telHref = (phone) => `tel:${phone.replace(/[^\d+]/g, '')}`;

/**
 * @returns {Promise<Array<{ id: string, name: string, role: string, initials: string,
 *   phone: null | { label: string, href: string }, email: string | null,
 *   photo: null | { src: string, alt: string, width?: number, height?: number } }>>}
 */
export async function getTeam() {
  const people = await getMock('team');
  return people.map((p) => ({
    ...p,
    initials: p.name.split(/\s+/).filter(Boolean).slice(0, 2).map((w) => w[0]).join(''),
    phone: p.phone ? { label: p.phone, href: telHref(p.phone) } : null,
  }));
}
