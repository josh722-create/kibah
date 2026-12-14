@extends('layouts.sitio')

@section('page', 'favorites')
@section('robots', 'noindex')
@section('title', 'Tus destacados · KIBAH')
@section('description', 'Las propiedades y preventas que guardaste con el corazón en KIBAH.')


@section('content')
<main id="contenido" class="favorites-page">
  <div class="container">
    <nav class="breadcrumb" aria-label="Ruta de navegación">
      <ol><li><a href="/">Inicio</a></li><li aria-current="page">Destacados</li></ol>
    </nav>
    <header class="favorites-page__head">
      <p class="eyebrow">Tu perfil</p>
      <h1 class="contact-page__title">Tus <em>destacados</em></h1>
    </header>
    <div class="favorites-page__body" data-favorites-root aria-live="polite">
      <noscript><p>Para ver tus destacados activa JavaScript en tu navegador.</p></noscript>
    </div>
  </div>
</main>
@endsection
