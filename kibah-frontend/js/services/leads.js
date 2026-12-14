/**
 * Servicio de prospectos (formularios de contacto).
 * Entrada: { name, phone, email, reason, message, privacyAccepted, marketingAccepted, source }.
 * Salida: { ok: true, id } o lanza un Error con mensaje para el usuario.
 * SIMULADO: no envía datos a ningún sitio; solo espera unos milisegundos.
 * Integración con backend: POST al endpoint de prospectos (destinatario y canal según Q-15).
 */

const LATENCY_MS = 700;

/** @param {Record<string, any>} lead */
export async function submitLead(lead) {
  if (!lead?.privacyAccepted) {
    throw new Error('Es necesario aceptar el aviso de privacidad.');
  }
  await new Promise((resolve) => setTimeout(resolve, LATENCY_MS));
  return { ok: true, id: `SIM-${Date.now().toString(36).toUpperCase()}` };
}
