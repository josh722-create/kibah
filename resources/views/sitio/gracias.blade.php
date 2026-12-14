@extends('layouts.sitio')

@section('page', 'thanks')
@section('robots', 'noindex')
@section('title', 'Gracias por escribirnos · KIBAH')

@push('pixel')
  fbq('track', 'Lead');
@endpush

@section('content')
{{-- Destino de todos los formularios: aquí se dispara el evento Lead de Meta Pixel. --}}
<main id="contenido" class="error-page">
  <div class="container error-page__inner">
    <p class="eyebrow">Mensaje enviado</p>
    <h1 class="contact-page__title">Gracias, <em>pronto te contactamos</em></h1>
    <p class="contact-page__lead">Recibimos tus datos. Un asesor de KIBAH te escribirá por WhatsApp o te llamará en breve.</p>
    <div class="error-page__actions">
      <a class="button" href="/propiedades">Seguir viendo propiedades</a>
      <a class="button button--outline" href="/">Ir al inicio</a>
    </div>
    <nav class="error-page__links" aria-label="Accesos rápidos">
      <h2 class="t-sub">¿Te urge?</h2>
      <ul>
        <li><a class="link-arrow" href="https://wa.me/{{ config('kibah.whatsapp') }}?text={{ rawurlencode('Hola, KIBAH. Acabo de enviar mis datos en la página web.') }}" target="_blank" rel="noopener">Escríbenos por WhatsApp</a></li>
        <li><a class="link-arrow" href="tel:{{ config('kibah.telefono_href') }}">Llamar al {{ config('kibah.telefono') }}</a></li>
      </ul>
    </nav>
  </div>
</main>
@endsection
