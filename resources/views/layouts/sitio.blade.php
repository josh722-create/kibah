@php
    $base = rtrim(config('kibah.url_publica'), '/');
    $canonical = trim($__env->yieldContent('canonical')) ?: $base.(request()->path() === '/' ? '/' : '/'.request()->path());
    $ogImage = trim($__env->yieldContent('og_image')) ?: $base.'/assets/video/hero/kibah-hero-poster-desktop.webp';
@endphp
<!DOCTYPE html>
<html lang="es-MX" data-type="c" data-palette="blanco">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @hasSection('robots')
  <meta name="robots" content="@yield('robots')">
  @endif
  <title>@yield('title', 'KIBAH · Propiedades residenciales en Ciudad de México')</title>
  <meta name="description" content="@yield('description', 'Departamentos, casas y desarrollos en Ciudad de México desde $8 millones. Compra, venta y preventas con KIBAH.')">
  <link rel="canonical" href="{{ $canonical }}">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="es_MX">
  <meta property="og:site_name" content="KIBAH">
  <meta property="og:title" content="@yield('og_title', trim($__env->yieldContent('title', 'KIBAH')))">
  <meta property="og:description" content="@yield('description', 'Departamentos, casas y desarrollos en Ciudad de México desde $8 millones.')">
  <meta property="og:url" content="{{ $canonical }}">
  <meta property="og:image" content="{{ $ogImage }}">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="preload" href="/assets/fonts/newsreader-var.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/assets/fonts/hanken-grotesk-var.woff2" as="font" type="font/woff2" crossorigin>
  @stack('preload')
  <link rel="icon" href="/favicon.ico" sizes="32x32">
  <link rel="icon" href="/favicon.svg" type="image/svg+xml">
  <link rel="apple-touch-icon" href="/apple-touch-icon.png">
  <link rel="manifest" href="/site.webmanifest">
  <meta name="theme-color" content="#1d2833">
  {{-- CSS y JS con la huella de su contenido en la URL (App\Support\Assets): Cloudflare no puede servir versiones viejas --}}
  @foreach (\App\Support\Assets::stylesheets('css/main.css') as $hoja)
  <link rel="stylesheet" href="{{ $hoja }}">
  @endforeach
  @stack('styles')
  <script type="importmap">{!! \App\Support\Assets::importMap() !!}</script>
  <script type="module" src="{{ \App\Support\Assets::url('js/main.js') }}"></script>
  @stack('head')
  @include('partials.meta-pixel')
</head>
<body data-page="@yield('page')"@hasSection('kind') data-kind="@yield('kind')"@endif @hasSection('body_id') id="@yield('body_id')"@endif>
<a class="skip-link" href="#contenido">Saltar al contenido</a>

@include('partials.site-header')

@yield('content')

@include('partials.site-footer')
@stack('scripts')
</body>
</html>
