@extends('layouts.sitio')

@section('page', 'home')
@section('body_id', 'inicio')
@section('title', 'KIBAH · Propiedades residenciales en Ciudad de México')
@section('description', 'Departamentos, casas y desarrollos en Ciudad de México desde $8 millones. Compra, venta y preventas con KIBAH.')

@push('styles')
  <link rel="stylesheet" href="{{ \App\Support\Assets::url('css/pages/home-c.css') }}">
  {{-- Sin JS, la lista de colonias de la portada se muestra abierta dentro de la barra --}}
  <noscript><style>.hero-b__search .zone-picker[hidden] { display: flex; position: static; width: auto; box-shadow: none; } .hero-b__search [data-zone-toggle], .hero-b__search [data-zone-search], .hero-b__search .zone-picker__foot { display: none; }</style></noscript>
@endpush

@section('content')
<main id="contenido">
  {{-- 01 · Portada cinematográfica con video de fondo (js/components/hero-video.js).
       Dos versiones del mismo montaje: desktop 16:9 y mobile 9:16 (reencuadre propio por escena; tools/video/).
       Se elige por la forma del hero: vertical → mobile. El <video> no lleva <source> en el HTML: el script
       inserta solo las de la versión que corresponde, para que el navegador descargue un único archivo.
       El póster usa el mismo criterio con <picture>. Recursos: docs/recursos-portada-c.md --}}
  <section class="hero-b hero-c" aria-labelledby="hero-title" data-hero-video>
    <div class="hero-b__media">
      <div class="hero-video">
        <picture>
          <source media="(max-aspect-ratio: 1/1)" srcset="/assets/video/hero/kibah-hero-poster-mobile.webp?v=2" type="image/webp" width="720" height="1280">
          <img src="/assets/video/hero/kibah-hero-poster-desktop.webp?v=2" width="1920" height="1080" alt="Ángel de la Independencia sobre Paseo de la Reforma, entre jacarandas en flor" fetchpriority="high">
        </picture>
        <video muted loop playsinline preload="none" aria-hidden="true" disablepictureinpicture
               data-media-mobile="(max-aspect-ratio: 1/1)"
               data-src-desktop-webm="/assets/video/hero/kibah-hero-desktop.webm?v=2"
               data-src-desktop-mp4="/assets/video/hero/kibah-hero-desktop.mp4?v=2"
               data-src-mobile-webm="/assets/video/hero/kibah-hero-mobile.webm?v=2"
               data-src-mobile-mp4="/assets/video/hero/kibah-hero-mobile.mp4?v=2"></video>
      </div>
    </div>
    <div class="hero-c__toggle-wrap">
      <button class="hero-video__toggle" type="button" data-hero-video-toggle hidden>
        <svg class="is-pause" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M9.5 7v10M14.5 7v10"/></svg>
        <svg class="is-play" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 7v10l8-5z"/></svg>
        <span class="visually-hidden" data-hero-video-label>Pausar video</span>
      </button>
    </div>
    <div class="container hero-b__content">
      <h1 class="t-display hero-b__title" id="hero-title">Te ayudamos a encontrar tu <em>nuevo depa</em> en Ciudad de México.</h1>
      <p class="hero-b__lead">Departamentos, casas y desarrollos desde $8&nbsp;millones.</p>
      <form id="buscar" class="search-form search-form--bar hero-b__search" action="/propiedades" method="get" role="search" aria-label="Buscar propiedades" data-search-form>
          @include('partials.zone-picker', ['zonas' => $zonas, 'elegidas' => [], 'id' => 'b-zona', 'arriba' => true, 'accion' => 'Ver propiedades'])
          <div class="search-form__field">
            <label class="search-form__label" for="b-precio">Presupuesto</label>
            <select class="search-form__select" id="b-precio" name="precio">
              <option value="">Cualquiera</option>
              <option value="8-15">$8 a $15 millones</option>
              <option value="15-30">$15 a $30 millones</option>
              <option value="30-60">$30 a $60 millones</option>
              <option value="60-">Más de $60 millones</option>
            </select>
          </div>
          <button class="button search-form__submit" type="submit">Buscar</button>
        </form>
    </div>
  </section>

  {{-- 02 · Somos KIBAH: declaración editorial con fotografías integradas (ref. «What we do» de Stellar).
       Sustituye el texto y la foto panorámica de la versión B para no repetir contenido institucional.
       Texto provisional; historia, valores y equipo pendientes del cliente (Q-28). --}}
  <section class="section section--alt" id="somos" aria-labelledby="somos-title">
    <div class="container statement-block">
      <p class="eyebrow">Somos KIBAH</p>
      <h2 class="statement" id="somos-title">De colonias <span class="statement__group"><em>emblemáticas</em> <span class="statement__img"><img src="/assets/img/somos/colonias.jpg" alt="" width="600" height="270" loading="lazy" decoding="async"></span></span> a nuevos <span class="statement__group"><em>desarrollos</em> <span class="statement__img"><img src="/assets/img/somos/desarrollos.jpg" alt="" width="600" height="270" loading="lazy" decoding="async"></span>,</span> conectamos personas con espacios para vivir <span class="statement__group"><em>Ciudad de México</em> <span class="statement__img"><img src="/assets/img/somos/ciudad.jpg" alt="" width="600" height="270" loading="lazy" decoding="async"></span></span></h2>
      <p class="statement-block__text">Compra y venta de propiedades residenciales, preventas y servicios para desarrolladores.</p>
    </div>
  </section>

  {{-- 03 · Propiedades destacadas --}}
  <section class="section" id="destacadas" aria-labelledby="destacadas-title">
    <div class="container">
      <header class="section-head">
        <div class="section-head__main">
          <h2 class="t-h2" id="destacadas-title">Una <em>selección</em> de KIBAH</h2>
        </div>
        <a class="link-arrow" href="/propiedades">Ver todas las propiedades</a>
      </header>
      <ul class="property-grid" data-render="properties" aria-live="polite"></ul>
    </div>
  </section>

  {{-- 04 · Explorar por zonas --}}
  <section class="section section--alt" id="zonas" aria-labelledby="zonas-title">
    <div class="container">
      <div class="zone-index zone-index--explore" data-render="zones" data-zone-style="minimal">
        <div class="zone-index__intro">
          <h2 class="t-h2" id="zonas-title">Explora nuestra <em>ciudad</em>.</h2>
          <p class="section-head__text">De calles arboladas a zonas con nueva energía, descubre las distintas formas de vivir Ciudad de México.</p>
          <ul class="zone-index__list" data-zone-list></ul>
          <a class="link-arrow zone-index__more" href="/propiedades">Ver todas las propiedades</a>
        </div>
        <figure class="zone-index__figure" aria-hidden="true">
          <div class="zone-index__frame" data-zone-frame></div>
          <figcaption class="zone-index__caption meta" data-zone-caption></figcaption>
        </figure>
      </div>
    </div>
  </section>

  {{-- 05 · Preventas destacadas (D-01: producto que se compra) --}}
  <section class="section section--inverse" id="preventas" aria-labelledby="preventas-title">
    <div class="container">
      <header class="section-head">
        <div class="section-head__main">
          <h2 class="t-h2" id="preventas-title">Preventas <em>destacadas</em></h2>
        </div>
        <a class="link-arrow" href="/propiedades?estatus=preventa">Ver todas las preventas</a>
      </header>
      <ul class="property-grid" data-render="developments" aria-live="polite"></ul>
    </div>
  </section>

  {{-- 06 · High End Selection (D-02). Canal de YouTube de Iñaki Inmuebles entregado por el usuario (Q-30, parcial).
       Las demás redes (RF-14) se añadirán cuando haya URLs; hoy se omiten (D-05). --}}
  <section class="section" id="high-end" aria-labelledby="high-end-title">
    <div class="container">
      <header class="section-head">
        <div class="section-head__main">
          <h2 class="t-h2" id="high-end-title">Recorridos con <em>Iñaki Inmuebles</em></h2>
          <p class="section-head__text">Conoce nuestras propiedades en video, de la mano de KIBAH.</p>
        </div>
        <a class="link-arrow" href="https://www.youtube.com/@inakiinmuebles" target="_blank" rel="noopener">Ver el canal en YouTube<span class="visually-hidden"> (se abre en una pestaña nueva)</span></a>
      </header>
      <ul class="video-grid" data-render="videos" aria-live="polite"></ul>
      {{-- Redes de Iñaki Inmuebles (pág. 6). Se pintan desde js/data/mock/social.json solo si hay URL (Q-30); las de KIBAH van en el pie. --}}
      <div class="social-links" data-render="social" hidden></div>
    </div>
  </section>

  {{-- 07 · Vende con KIBAH: dos accesos (propietarios y desarrolladores) --}}
  <section class="section section--alt" id="vende" aria-labelledby="vende-title">
    <div class="container sell">
      <div class="sell__content">
        <div class="sell__intro">
          <h2 class="t-h2" id="vende-title">Vende con <em>KIBAH</em></h2>
          <p class="sell__lead">Presentamos cada propiedad y cada desarrollo con el mismo cuidado: buena fotografía, un precio bien fundamentado y seguimiento cercano hasta el cierre.</p>
        </div>
        <div class="sell__options">
          <section class="sell__option" aria-labelledby="vende-propiedad">
            <h3 class="t-sub" id="vende-propiedad">Venta de propiedad</h3>
            <p class="sell__desc">Para propietarios de casas y departamentos en Ciudad de México.</p>
            <ol class="sell__steps">
              <li>Evaluación comercial</li>
              <li>Preparación del anuncio</li>
              <li>Promoción y visitas</li>
              <li>Negociación y acompañamiento</li>
            </ol>
            <a class="button sell__cta" href="/contacto?motivo=vender" data-contact-reason="vender">Vender mi propiedad</a>
          </section>
          <section class="sell__option" aria-labelledby="vende-desarrollos">
            <h3 class="t-sub" id="vende-desarrollos">Servicios para desarrolladores</h3>
            <p class="sell__desc">Para desarrolladores que comercializan preventas residenciales.</p>
            <ol class="sell__steps">
              <li>Estrategia de comercialización</li>
              <li>Presentación del proyecto</li>
              <li>Generación de prospectos</li>
              <li>Seguimiento del inventario</li>
            </ol>
            <a class="button button--outline sell__cta" href="/contacto?motivo=desarrollador" data-contact-reason="desarrollador">Solicitar información</a>
          </section>
        </div>
      </div>
      <figure class="sell__media">
        <img src="/assets/img/vende/calle-1200.jpg" srcset="/assets/img/vende/calle-700.jpg 700w, /assets/img/vende/calle-1200.jpg 1200w" sizes="(min-width: 64em) 50vw, 100vw" width="1200" height="1490" alt="Calle arbolada con jacarandas en flor y fachadas de cantera, con gente caminando por la banqueta" loading="lazy" decoding="async">
      </figure>
    </div>
  </section>

  {{-- 08 · Nuestro equipo: cofundadores (js/data/mock/team.json); fotos pendientes --}}
  <section class="section" id="equipo" aria-labelledby="equipo-title">
    <div class="container team">
      <header class="section-head">
        <div class="section-head__main">
          <h2 class="t-h2" id="equipo-title">Nuestro <em>equipo</em></h2>
        </div>
      </header>
      <ul class="team-grid" data-render="team" aria-live="polite"></ul>
    </div>
  </section>

  {{-- 09 · Contacto y trabaja con nosotros --}}
  <section class="section" id="contacto" aria-labelledby="contacto-title">
    <div class="container contact">
      <div class="contact__intro">
        <h2 class="t-h2" id="contacto-title">Contacto</h2>
        <ul class="contact__channels">
          <li><span class="meta">Teléfono</span><a href="tel:+525534836081">55 3483 6081</a></li>
          <li><span class="meta">Correo</span><a href="mailto:{{ config('kibah.correo') }}">{{ config('kibah.correo') }}</a></li>
          <li><span class="meta">Visitas</span>Solo con cita previa, en Ciudad de México</li>
        </ul>
        <div class="contact__jobs">
          <h3 class="t-sub">Trabaja con nosotros</h3>
          <p>Postulaciones para formar parte del equipo de KIBAH.</p>
          <a class="link-arrow" href="/?motivo=empleo#contacto" data-contact-reason="empleo">Enviar postulación</a>
        </div>
      </div>
      <div class="contact__form-wrap">
        <form class="contact-form" data-contact-form>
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
            <textarea class="field__control" id="c-message" name="message" rows="3"></textarea>
          </div>
          <label class="check"><input type="checkbox" name="privacy" required> <span>He leído y acepto el <a href="/legal/aviso-de-privacidad" target="_blank" rel="noopener">aviso de privacidad<span class="visually-hidden"> (se abre en otra pestaña)</span></a>.</span></label>
          <label class="check"><input type="checkbox" name="marketing" value="1"> <span>Quiero recibir novedades de propiedades por correo (opcional).</span></label>
          <div class="contact-form__actions">
            <button class="button" type="submit">Enviar mensaje</button>
            <p class="contact-form__status" data-form-status role="status"></p>
          </div>
        </form>
      </div>
    </div>
  </section>
</main>
@endsection
