/**
 * Formulario de contacto con validación accesible y estados (envío, éxito, error).
 * Requiere aceptar el aviso de privacidad (RL-02); el consentimiento de marketing es opcional y separado (RL-03).
 * Integración: envía con js/services/leads.js (POST /api/prospectos) y, al terminar, lleva a /contacto/gracias.
 * Destinos provisionales (mientras no existan Vende, Desarrolladores y Trabaja con nosotros):
 * - Enlaces `/?motivo=vender#contacto` con [data-contact-reason]: en la misma página se interceptan; desde otra
 *   página se navega y el parámetro `motivo` preselecciona el motivo al cargar.
 * El valor viaja como `reason` y permite al backend clasificar el prospecto (RF-94).
 * Reutilizable: `data-source` indica el origen del prospecto (p. ej. «ficha» en Agendar visita, RF-48) y
 * `data-success` el mensaje de confirmación. Emite `contact:sent` en el formulario al enviarse.
 */
import { submitLead } from '../services/leads.js';

const MESSAGES = {
  name: 'Escribe un nombre.',
  email: 'Escribe un correo válido, por ejemplo nombre@dominio.com.',
  phone: 'Escribe un teléfono de 10 dígitos.',
};

function validate(field) {
  const error = document.getElementById(`${field.id}-error`);
  let message = '';
  if (field.validity.valueMissing || field.validity.typeMismatch || field.validity.patternMismatch) {
    message = MESSAGES[field.name] ?? 'Revisa este campo.';
  }
  field.setAttribute('aria-invalid', String(Boolean(message)));
  if (error) error.textContent = message;
  return !message;
}

export function initContactForm(form) {
  if (!form) return;
  form.noValidate = true;
  const status = form.querySelector('[data-form-status]');
  const submit = form.querySelector('[type="submit"]');
  const fields = [...form.querySelectorAll('.field__control[name]')];

  fields.forEach((f) => f.addEventListener('blur', () => { if (f.value) validate(f); }));

  // Motivo preseleccionado: por URL (?motivo=…) al llegar desde otra página, o por clic en la misma página
  const reason = form.elements.reason;
  const hasReason = (value) => Boolean(reason?.options) && [...reason.options].some((o) => o.value === value);   // en la ficha `reason` es un campo oculto
  const fromUrl = new URLSearchParams(location.search).get('motivo');
  if (hasReason(fromUrl)) reason.value = fromUrl;
  document.addEventListener('click', (event) => {
    const link = event.target.closest('[data-contact-reason]');
    if (!link || !reason) return;
    const value = link.dataset.contactReason;
    const url = new URL(link.href);
    if (url.pathname !== location.pathname || !hasReason(value)) return;
    event.preventDefault();
    reason.value = value;
    const target = document.getElementById(url.hash.slice(1)) ?? form;
    const smooth = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    target.scrollIntoView({ behavior: smooth ? 'smooth' : 'auto', block: 'start' });
    form.elements.name?.focus({ preventScroll: true });
    history.replaceState(null, '', url.search + url.hash);
  });

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const invalid = fields.filter((f) => !validate(f));
    const privacy = form.elements.privacy;
    if (!privacy.checked) {
      status.dataset.state = 'error';
      status.textContent = 'Para enviar, acepta el aviso de privacidad.';
    }
    if (invalid.length) { invalid[0].focus(); return; }
    if (!privacy.checked) { privacy.focus(); return; }

    const data = Object.fromEntries(new FormData(form));
    submit.setAttribute('aria-busy', 'true');
    status.dataset.state = 'pending';
    status.textContent = 'Enviando…';
    try {
      const result = await submitLead({ ...data, privacyAccepted: true, marketingAccepted: Boolean(data.marketing), source: form.dataset.source ?? 'inicio' });
      form.reset();
      status.dataset.state = 'success';
      status.textContent = form.dataset.success ?? 'Gracias, recibimos tu mensaje.';
      form.dispatchEvent(new CustomEvent('contact:sent', { bubbles: true }));
      // Página de gracias: ahí se registra la conversión (evento Lead de Meta Pixel).
      if (result?.redirect) location.assign(result.redirect);
    } catch (error) {
      status.dataset.state = 'error';
      status.textContent = error.message;
    } finally {
      submit.removeAttribute('aria-busy');
    }
  });
}
