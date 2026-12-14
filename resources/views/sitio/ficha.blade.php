@extends('layouts.sitio')
@use('App\Support\Formato')
@php

    $preventa = $p['operation'] === 'preventa';
    $zonaNombre = $p['zone']['name'] ?? null;
    $precio = Formato::precioListing($p);
    $precioRango = $p['price'] && $p['priceMax'] && $p['priceMax'] !== $p['price']['amount']
        ? Formato::precio($p['price']).' a '.Formato::precio(['amount' => $p['priceMax']])
        : Formato::precio($p['price']);
    $fotos = $p['gallery'];
    $totalFotos = count($fotos);
    $accion = $preventa ? 'Solicitar información' : 'Agendar visita';
    $motivo = $preventa ? 'preventa' : 'comprar';
    $listado = $preventa ? '/propiedades?estatus=preventa' : '/propiedades';
    $llaves = array_filter([
        'Superficie' => Formato::superficie($p['builtArea'], $p['builtAreaMax']),
        'Recámaras' => $p['bedrooms'] !== null ? Formato::rango($p['bedrooms'], $p['bedroomsMax'], '', ' – ') : null,
        'Baños' => $p['bathrooms'] !== null ? Formato::rango($p['bathrooms'], $p['bathroomsMax'], '', ' – ') : null,
        'Estacionamientos' => $p['parking'] !== null ? Formato::rango($p['parking'], $p['parkingMax'], '', ' – ') : null,
        'Entrega' => $p['delivery'],
    ]);
    $caracteristicas = array_filter([
        'Tipo' => $tipoTexto,
        'Superficie' => Formato::superficie($p['builtArea'], $p['builtAreaMax']),
        'Recámaras' => $llaves['Recámaras'] ?? null,
        'Baños' => $llaves['Baños'] ?? null,
        'Estacionamientos' => $llaves['Estacionamientos'] ?? null,
        'Precio' => $p['price'] ? $precioRango : null,
        $preventa ? 'Entrega estimada' : 'Construcción / entrega' => $p['delivery'],
        'Tipo de entrega' => $p['deliveryType'],
        'Disponibilidad' => $p['availability'],
        'Clave' => $p['id'],
    ]);
@endphp

@section('page', 'property')
@section('kind', $preventa ? 'preventa' : 'venta')
@section('title', $titulo)
@section('description', $descripcion)
@section('canonical', $canonical)
@section('og_title', $p['title'].($zonaNombre ? ' · '.$zonaNombre : '').' · '.$precio)
@if ($p['image'])
@section('og_image', $p['image']['src'])
@endif

@push('preload')
  @if ($p['image'])
  <link rel="preload" as="image" href="{{ $p['image']['src'] }}">
  @endif
@endpush

@push('head')
  <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
<main id="contenido" class="ficha {{ $preventa ? 'ficha--preventa' : 'ficha--venta' }}">
  <div class="container">
    <nav class="breadcrumb" aria-label="Ruta de navegación">
      <ol>
        <li><a href="/">Inicio</a></li><li><a href="{{ $listado }}">{{ $preventa ? 'Preventas' : 'Propiedades' }}</a></li>@if ($zonaNombre)<li><a href="{{ $listado.($preventa ? '&' : '?').'zona='.$p['zoneId'] }}">{{ $zonaNombre }}</a></li>@endif<li aria-current="page">{{ $p['title'] }}</li>
      </ol>
    </nav>
  </div>

  @if ($totalFotos)
  {{-- Galería: retícula en escritorio, carrusel con contador en móvil; visor en js/components/gallery.js --}}
  <section class="container ficha-gallery" data-gallery aria-label="{{ $preventa ? 'Imágenes del desarrollo' : 'Fotografías de la propiedad' }}">
    <ul class="ficha-gallery__track" data-gallery-track>
      @foreach ($fotos as $i => $foto)<li class="ficha-gallery__item"><a class="ficha-gallery__open" href="{{ $foto['src'] }}" data-gallery-index="{{ $i }}"><img src="{{ $foto['src'] }}" alt="{{ $foto['alt'] }}" sizes="{{ $i === 0 ? '(min-width: 64em) 50vw, 100vw' : '(min-width: 64em) 25vw, 100vw' }}" decoding="async" @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif><span class="visually-hidden">Ver foto {{ $i + 1 }} de {{ $totalFotos }} en grande</span></a></li>@endforeach
    </ul>
    <p class="ficha-gallery__count numeric" aria-hidden="true"><span data-gallery-current>1</span> / {{ $totalFotos }}</p>
    <a class="button button--light ficha-gallery__all" href="{{ $fotos[0]['src'] }}" data-gallery-index="0">{{ $totalFotos === 1 ? 'Ver la foto' : 'Ver las '.$totalFotos.' fotos' }}</a>
  </section>
  @endif

  <div class="container ficha__layout">
    <div class="ficha__main">
      <header class="ficha__head">
        <p class="ficha__eyebrow"><span class="ficha__status">{{ $preventa ? 'En preventa' : 'En venta' }}</span><span aria-hidden="true"> · </span>{{ $preventa && $p['delivery'] ? 'Entrega '.$p['delivery'] : 'Clave '.$p['id'] }}</p>
        <h1 class="ficha__title">{{ $p['title'] }}</h1>
        @if ($zonaNombre)
        <p class="ficha__place">{{ $tipoTexto }} en {{ $zonaNombre }}@if ($p['zone']['borough']), {{ $p['zone']['borough'] }}@endif</p>
        @endif
        <p class="ficha__price numeric">{{ $precio }}</p>
      </header>

      @if ($llaves)
      <ul class="ficha__keys numeric" aria-label="Datos principales">
        @foreach ($llaves as $etiqueta => $valor)<li><span class="ficha__key-value">{{ $valor }}</span><span class="ficha__key-label">{{ $etiqueta }}</span></li>@endforeach
      </ul>
      @endif

      @if ($p['description'])
      <section class="ficha__section" aria-labelledby="f-descripcion">
        <h2 class="ficha__h2" id="f-descripcion">Descripción</h2>
        <div class="ficha__description" id="ficha-descripcion" data-readmore>
          @foreach ($p['description'] as $parrafo)<p>{{ $parrafo }}</p>@endforeach
        </div>
        <button class="link-arrow ficha__readmore" type="button" data-readmore-toggle aria-controls="ficha-descripcion" aria-expanded="false" hidden>Ver más</button>
      </section>
      @endif

      <section class="ficha__section" aria-labelledby="f-caracteristicas">
        <h2 class="ficha__h2" id="f-caracteristicas">Características</h2>
        <dl class="ficha__specs numeric">
          @foreach ($caracteristicas as $etiqueta => $valor)<div><dt>{{ $etiqueta }}</dt><dd>{{ $valor }}</dd></div>@endforeach
        </dl>
      </section>

      @if ($zonaNombre || $p['mapUrl'])
      <section class="ficha__section" aria-labelledby="f-ubicacion">
        <h2 class="ficha__h2" id="f-ubicacion">Ubicación</h2>
        @if ($zonaNombre)
        <div class="ficha__zone">
          @if ($zona && $zona['image'])
          <div class="ficha__zone-media"><img src="{{ $zona['image']['src'] }}" alt="{{ $zona['image']['alt'] }}" sizes="(min-width: 64em) 20vw, (min-width: 48em) 30vw, 100vw" decoding="async" loading="lazy"></div>
          @endif
          <div class="ficha__zone-text">
            <p class="ficha__zone-name">{{ $zonaNombre }}@if ($p['zone']['borough']), <span>{{ $p['zone']['borough'] }}</span>@endif</p>
            @if ($p['address'])
            <p>{{ $p['address'] }}</p>
            @else
            <p>{{ $preventa ? 'La dirección exacta y la sala de ventas se comparten al agendar la cita.' : 'La ubicación exacta se comparte al confirmar la visita.' }}</p>
            @endif
            <a class="link-arrow" href="{{ $listado.($preventa ? '&' : '?').'zona='.$p['zoneId'] }}">Ver {{ $preventa ? 'preventas' : 'propiedades' }} en {{ $zonaNombre }}</a>
          </div>
        </div>
        @endif
        @if ($p['mapUrl'])
        <div class="ficha__map">
          <iframe src="{{ $p['mapUrl'] }}" title="Mapa de {{ $p['title'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
        @endif
      </section>
      @endif

      @if ($preventa)
      <p class="ficha__legal">Preventa: precios, superficies, acabados, amenidades y fecha de entrega sujetos a cambio sin previo aviso y a lo que establezca el contrato de compraventa. Imágenes y renders ilustrativos. La información no constituye una oferta vinculante.</p>
      @else
      <p class="ficha__legal">Precios, superficies y disponibilidad sujetos a cambio sin previo aviso. Imágenes ilustrativas. La información no constituye una oferta vinculante.</p>
      @endif
    </div>

    {{-- Panel de contacto fijo en escritorio --}}
    <aside class="ficha__aside" aria-label="Contacto">
      <div class="ficha-panel">
        <p class="ficha-panel__price numeric">{{ $precio }}</p>
        <p class="ficha-panel__meta">{{ $preventa ? ($p['delivery'] ? 'Entrega '.$p['delivery'] : $p['title']) : $p['title'] }}@if ($zonaNombre) · {{ $zonaNombre }}@endif</p>
        <a class="button ficha-panel__cta" href="/contacto?motivo={{ $motivo }}" data-visit-open><svg class="button__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="4" y="5.5" width="16" height="14.5" rx="1"/><path d="M4 10h16M8.5 3.5v4M15.5 3.5v4"/></svg>{{ $accion }}</a>
        <a class="button button--outline ficha-panel__cta" href="{{ $whatsappUrl }}" target="_blank" rel="noopener">@include('partials.icono-whatsapp')Escribir por WhatsApp</a>
        <div class="ficha-panel__tools">
          <button class="ficha-tool" type="button" data-fav="{{ $p['id'] }}" data-fav-title="{{ $p['title'] }}" aria-pressed="false" hidden><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg><span data-fav-label>Guardar</span><span class="visually-hidden"> en tus destacados</span></button>
          <button class="ficha-tool" type="button" data-share hidden><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 15V4m0 0L8 8m4-4 4 4M5 13v6h14v-6"/></svg><span>Compartir</span></button>
        </div>
        <p class="ficha-panel__note">{{ $preventa ? 'Atención en sala de ventas solo con cita previa.' : 'Visitas solo con cita previa.' }} Teléfono: <a href="tel:{{ config('kibah.telefono_href') }}">{{ config('kibah.telefono') }}</a></p>
        <p class="ficha-panel__status" role="status" data-share-status></p>
      </div>
    </aside>
  </div>

  {{-- Similares: las pinta js/pages/property.js; sin resultados, la sección se oculta --}}
  <section class="section" aria-labelledby="f-similares" data-similar hidden>
    <div class="container">
      <header class="section-head">
        <div class="section-head__main"><h2 class="t-h2" id="f-similares">{!! $preventa ? 'Otras <em>preventas</em>' : 'Propiedades <em>similares</em>' !!}</h2></div>
        @if ($zonaNombre && ! $preventa)
        <a class="link-arrow" href="/propiedades?zona={{ $p['zoneId'] }}">Ver más en {{ $zonaNombre }}</a>
        @else
        <a class="link-arrow" href="{{ $listado }}">{{ $preventa ? 'Ver todas las preventas' : 'Ver todas las propiedades' }}</a>
        @endif
      </header>
      <ul class="property-grid" data-render="similar"></ul>
    </div>
  </section>

  {{-- Barra fija en móvil: acción principal y WhatsApp con mensaje precargado --}}
  <div class="ficha-bar">
    <a class="button" href="/contacto?motivo={{ $motivo }}" data-visit-open><svg class="button__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="4" y="5.5" width="16" height="14.5" rx="1"/><path d="M4 10h16M8.5 3.5v4M15.5 3.5v4"/></svg>{{ $accion }}</a>
    <a class="button button--whatsapp ficha-bar__wa" href="{{ $whatsappUrl }}" target="_blank" rel="noopener" aria-label="Escribir por WhatsApp">@include('partials.icono-whatsapp')</a>
  </div>

  <dialog class="visit-dialog" data-visit-dialog aria-labelledby="visita-title">
    <div class="visit-dialog__head">
      <div>
        <h2 class="visit-dialog__title" id="visita-title">{{ $accion }}</h2>
        <p class="visit-dialog__meta">{{ $p['title'] }}@if ($zonaNombre) · {{ $zonaNombre }}@endif · Clave {{ $p['id'] }}</p>
      </div>
      <button class="visit-dialog__close" type="button" data-visit-close><span class="visually-hidden">Cerrar</span><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    </div>
    <form class="contact-form" data-contact-form data-source="ficha" data-success="{{ $preventa ? 'Gracias, te enviaremos precios y planos y te llamaremos para resolver tus dudas.' : 'Gracias, te llamaremos para confirmar la visita.' }}">
      <input type="hidden" name="reason" value="{{ $preventa ? 'preventa' : 'visita' }}">
      <input type="hidden" name="propertyId" value="{{ $p['id'] }}">
      <div class="contact-form__row contact-form__row--2">
        <div class="field">
          <label class="field__label" for="v-name">Nombre</label>
          <input class="field__control" id="v-name" name="name" autocomplete="name" required aria-describedby="v-name-error">
          <p class="field__error" id="v-name-error"></p>
        </div>
        <div class="field">
          <label class="field__label" for="v-phone">Teléfono</label>
          <input class="field__control" id="v-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" pattern="[\d\s+\(\)\-]{10,}" required aria-describedby="v-phone-error">
          <p class="field__error" id="v-phone-error"></p>
        </div>
      </div>
      <div class="field">
        <label class="field__label" for="v-email">Correo</label>
        <input class="field__control" id="v-email" name="email" type="email" autocomplete="email" required aria-describedby="v-email-error">
        <p class="field__error" id="v-email-error"></p>
      </div>
      <div class="contact-form__row contact-form__row--2">
        @if ($preventa)
        <div class="field">
          <label class="field__label" for="v-date">Fecha para visitar <span class="is-optional">(opcional)</span></label>
          <input class="field__control" id="v-date" name="date" type="date" data-min-today>
        </div>
        <div class="field">
          <label class="field__label" for="v-time">Horario para llamarte</label>
          <select class="field__control" id="v-time" name="time"><option value="indistinto">Indistinto</option><option value="manana">Mañana (9 a 13 h)</option><option value="tarde">Tarde (13 a 18 h)</option></select>
        </div>
        @else
        <div class="field">
          <label class="field__label" for="v-date">Fecha preferida <span class="is-optional">(opcional)</span></label>
          <input class="field__control" id="v-date" name="date" type="date" data-min-today>
        </div>
        <div class="field">
          <label class="field__label" for="v-time">Horario</label>
          <select class="field__control" id="v-time" name="time"><option value="indistinto">Indistinto</option><option value="manana">Mañana (9 a 13 h)</option><option value="tarde">Tarde (13 a 18 h)</option></select>
        </div>
        @endif
      </div>
      <div class="field">
        <label class="field__label" for="v-message">Mensaje <span class="is-optional">(opcional)</span></label>
        <textarea class="field__control" id="v-message" name="message" rows="3">{{ $mensajeInicial }}</textarea>
      </div>
      <label class="check"><input type="checkbox" name="privacy" required> <span>He leído y acepto el <a href="/legal/aviso-de-privacidad" target="_blank" rel="noopener">aviso de privacidad<span class="visually-hidden"> (se abre en otra pestaña)</span></a>.</span></label>
      <div class="contact-form__actions">
        <button class="button" type="submit">{{ $preventa ? 'Solicitar información' : 'Solicitar visita' }}</button>
        <p class="contact-form__status" data-form-status role="status"></p>
      </div>
    </form>
  </dialog>
</main>

<script type="application/json" id="initial-data">{!! json_encode(['kind' => $p['operation'], 'property' => $p, 'zone' => $p['zone']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endsection
