@extends('layouts.sitio')

@section('page', 'error')
@section('robots', 'noindex')
@section('title', 'Página no encontrada · KIBAH')


@section('content')
<main id="contenido" class="error-page">
  <div class="container error-page__inner">
    <p class="eyebrow">Error 404</p>
    <h1 class="contact-page__title">Esta página <em>no existe</em></h1>
    <p class="contact-page__lead">Puede que la propiedad ya no esté disponible o que el enlace haya cambiado. Te ayudamos a encontrar lo que buscas.</p>
    <div class="error-page__actions">
      <a class="button" href="/propiedades">Ver propiedades</a>
      <a class="button button--outline" href="/">Ir al inicio</a>
    </div>
    <nav class="error-page__links" aria-label="Accesos rápidos">
      <h2 class="t-sub">También puedes</h2>
      <ul>
        <li><a class="link-arrow" href="/propiedades?estatus=preventa">Ver preventas</a></li>
        <li><a class="link-arrow" href="/contacto">Escribirnos</a></li>
        <li><a class="link-arrow" href="tel:+525534836081">Llamar al 55 3483 6081</a></li>
      </ul>
    </nav>
  </div>
</main>
@endsection
