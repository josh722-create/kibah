/**
 * Servicio de prospectos (formularios de contacto, inicio y fichas).
 * Entrada: { name, phone, email, reason, message, privacyAccepted, marketingAccepted, source, propertyId?, date?, time?, unit? }.
 * Salida: { ok: true, redirect } o lanza un Error con un mensaje para el usuario.
 * Destino: POST /api/prospectos (App\Http\Controllers\ContactoController@prospecto → Whaapy).
 */

/** @param {Record<string, any>} lead */
export async function submitLead(lead) {
  if (!lead?.privacyAccepted) {
    throw new Error('Es necesario aceptar el aviso de privacidad.');
  }

  let res;
  try {
    res = await fetch('/api/prospectos', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
      },
      credentials: 'same-origin',
      body: JSON.stringify(lead),
    });
  } catch {
    throw new Error('No hay conexión. Revisa tu internet e inténtalo de nuevo.');
  }

  const data = await res.json().catch(() => ({}));
  if (res.ok) return data;
  if (res.status === 422 && data.errors) {
    throw new Error(Object.values(data.errors).flat()[0] ?? 'Revisa los datos del formulario.');
  }
  if (res.status === 419) throw new Error('La página caducó. Recárgala e inténtalo de nuevo.');
  if (res.status === 429) throw new Error('Demasiados envíos seguidos. Espera un minuto e inténtalo de nuevo.');
  throw new Error(`No se pudo enviar el mensaje. Inténtalo de nuevo o llámanos al 55 2715 0540.`);
}
