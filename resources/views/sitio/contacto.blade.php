@extends('layouts.sitio')

@section('page', 'contact')
@section('title', 'Contacto · KIBAH Inmobiliaria en Ciudad de México')
@section('description', 'Escríbenos para comprar, vender o invertir en una preventa en Ciudad de México. Teléfono 55 2715 0540, WhatsApp y contacto@kibah.com.mx. Visitas con cita previa.')

@push('head')
  <script type="application/ld+json">{"@@context": "https://schema.org", "@@type": "ContactPage", "name": "Contacto · KIBAH", "url": "https://kibah.com.mx/contacto/", "mainEntity": {"@@type": "RealEstateAgent", "name": "KIBAH", "legalName": "KIBAH Inmobiliaria Digital, S.A. de C.V.", "url": "https://kibah.com.mx/", "logo": "https://kibah.com.mx/assets/img/brand/icons/icon-512.png", "telephone": "+52 55 2715 0540", "email": "contacto@@kibah.com.mx", "areaServed": {"@@type": "City", "name": "Ciudad de México"}, "sameAs": ["https://www.instagram.com/kibah.inmo/", "https://mx.linkedin.com/company/kibah-inmobiliaria-digital", "https://www.facebook.com/p/Kibah-Inmobiliaria-100094405302218/"]}}</script>
@endpush

@section('content')
<main id="contenido" class="contact-page">
  <div class="container">
    <nav class="breadcrumb" aria-label="Ruta de navegación">
      <ol><li><a href="/">Inicio</a></li><li aria-current="page">Contacto</li></ol>
    </nav>
  </div>

  <div class="container contact contact-page__body">
    <div class="contact__intro">
      <p class="eyebrow">Contacto</p>
      <h1 class="contact-page__title">Hablemos de lo que <em>buscas</em></h1>
      <p class="contact-page__lead">Comprar, vender o invertir en una preventa en Ciudad de México. Cuéntanos qué necesitas y un asesor de KIBAH te responde.</p>

      <ul class="contact__channels">
        <li><span class="meta">Teléfono</span><a href="tel:{{ config('kibah.telefono_href') }}">{{ config('kibah.telefono') }}</a></li>
        <li><span class="meta">Correo</span><a href="mailto:{{ config('kibah.correo') }}">{{ config('kibah.correo') }}</a></li>
        <li><span class="meta">Visitas</span>Solo con cita previa, en Ciudad de México</li>
      </ul>
      <a class="button button--outline contact-page__wa" href="https://wa.me/{{ config('kibah.whatsapp') }}?text=Hola%2C%20KIBAH.%20Me%20gustar%C3%ADa%20recibir%20informaci%C3%B3n." target="_blank" rel="noopener"><svg class="button__icon button__icon--solid" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>Escribir por WhatsApp<span class="visually-hidden"> (se abre en otra pestaña)</span></a>
    </div>

    <div class="contact__form-wrap" id="formulario">
      <h2 class="visually-hidden">Formulario de contacto</h2>
      <form class="contact-form" data-contact-form data-source="contacto">
        <div class="contact-form__row contact-form__row--2">
          <div class="field">
            <label class="field__label" for="c-name">Nombre</label>
            <input class="field__control" id="c-name" name="name" autocomplete="name" required aria-describedby="c-name-error">
            <p class="field__error" id="c-name-error"></p>
          </div>
          <div class="field">
            <label class="field__label" for="c-phone">Teléfono</label>
            <input class="field__control" id="c-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" pattern="[\d\s+\(\)\-]{10,}" required aria-describedby="c-phone-error">
            <p class="field__error" id="c-phone-error"></p>
          </div>
        </div>
        <div class="field">
          <label class="field__label" for="c-email">Correo</label>
          <input class="field__control" id="c-email" name="email" type="email" autocomplete="email" required aria-describedby="c-email-error">
          <p class="field__error" id="c-email-error"></p>
        </div>
        <div class="field">
          <label class="field__label" for="c-reason">Motivo</label>
          <select class="field__control" id="c-reason" name="reason">
            <option value="comprar">Comprar una propiedad</option>
            <option value="vender">Vender una propiedad</option>
            <option value="preventa">Información de una preventa</option>
            <option value="desarrollador">Servicios para desarrolladores</option>
            <option value="empleo">Trabajar en KIBAH</option>
            <option value="otro">Otro</option>
          </select>
        </div>
        <div class="field">
          <label class="field__label" for="c-message">Mensaje <span class="is-optional">(opcional)</span></label>
          <textarea class="field__control" id="c-message" name="message" rows="4"></textarea>
        </div>
        <label class="check"><input type="checkbox" name="privacy" required> <span>He leído y acepto el <a href="/legal/aviso-de-privacidad" target="_blank" rel="noopener">aviso de privacidad<span class="visually-hidden"> (se abre en otra pestaña)</span></a>.</span></label>
        <label class="check"><input type="checkbox" name="marketing" value="1"> <span>Quiero recibir novedades de propiedades por correo (opcional).</span></label>
        <div class="contact-form__actions">
          <button class="button" type="submit">Enviar mensaje</button>
          <p class="contact-form__status" data-form-status role="status"></p>
        </div>
      </form>
    </div>

      <div class="contact-page__routes">
      <h2 class="t-sub">Otros motivos</h2>
      <ul>
        <li><a class="link-arrow" href="/contacto?motivo=vender#formulario" data-contact-reason="vender">Vender una propiedad</a></li>
        <li><a class="link-arrow" href="/contacto?motivo=desarrollador#formulario" data-contact-reason="desarrollador">Servicios para desarrolladores</a></li>
        <li><a class="link-arrow" href="/contacto?motivo=empleo#formulario" data-contact-reason="empleo">Trabajar en KIBAH</a></li>
      </ul>
    </div>
  </div>
</main>
@endsection
