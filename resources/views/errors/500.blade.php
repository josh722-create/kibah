@extends('layouts.sitio')

@section('page', 'error')
@section('robots', 'noindex')
@section('title', 'Algo salió mal · KIBAH')


@section('content')
<main id="contenido" class="error-page">
  <div class="container error-page__inner">
    <p class="eyebrow">Error del servidor</p>
    <h1 class="contact-page__title">Algo <em>salió mal</em></h1>
    <p class="contact-page__lead">Tuvimos un problema al cargar esta página. Intenta de nuevo en unos minutos o escríbenos y te atendemos directamente.</p>
    <div class="error-page__actions">
      <a class="button" href="/propiedades">Ver propiedades</a>
      <a class="button button--outline" href="/">Ir al inicio</a>
    </div>
    <nav class="error-page__links" aria-label="Accesos rápidos">
      <h2 class="t-sub">También puedes</h2>
      <ul>
        <li><a class="link-arrow" href="/propiedades?estatus=preventa">Ver preventas</a></li>
        <li><a class="link-arrow" href="/contacto">Escribirnos</a></li>
        <li><a class="link-arrow" href="tel:+525527150540">Llamar al 55 2715 0540</a></li>
      </ul>
    </nav>
  </div>
</main>
@endsection
