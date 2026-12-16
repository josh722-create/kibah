@extends('layouts.sitio')

@section('page', 'catalog')
@section('title', $titulo.' · Propiedades en venta y preventa en Ciudad de México · KIBAH')
@section('description', 'Casas, departamentos y preventas en Ciudad de México desde $8 millones. Busca por colonia, presupuesto, tipo, superficie, recámaras y baños.')
@section('canonical', rtrim(config('kibah.url_publica'), '/').'/propiedades'.($canonicalQuery ? '?'.$canonicalQuery : ''))

@push('styles')
  {{-- Sin JS, el panel de filtros se muestra dentro del formulario (mejora progresiva) --}}
  <noscript><style>.filter-panel { display: block; position: static; inset: auto; width: auto; max-width: none; height: auto; max-height: none; border: 0; padding: 0; margin-top: var(--space-m); } .filter-panel__head button, [data-filters-open], [data-filters-clear] { display: none; } .zone-picker[hidden] { display: block; position: static; box-shadow: none; } [data-zone-toggle], [data-zone-search], .zone-picker__foot, [data-save-filter] { display: none; }</style></noscript>
@endpush

@section('content')
<main id="contenido" class="catalog" data-catalog>
  {{-- Hero editorial: fotografía de fondo con velo; el buscador cabalga sobre su borde inferior --}}
  <div class="catalog-hero">
    <div class="catalog-hero__media">
      <img src="/assets/img/provisional/catalogo-hero-2400.jpg" srcset="/assets/img/provisional/catalogo-hero-1200.jpg 1200w, /assets/img/provisional/catalogo-hero-2400.jpg 2400w" sizes="100vw" width="2400" height="1340" alt="" fetchpriority="high" decoding="async">
    </div>
    <div class="container catalog-hero__inner">
    <p class="catalog-hero__eyebrow">Venta y preventa · Ciudad de México</p>
    <h1 class="catalog__title">Encuentra tu próxima <em>propiedad</em></h1>

    <form id="buscar" class="search-form search-form--catalog" action="/propiedades" method="get" role="search" aria-label="Buscar propiedades" data-catalog-form>
      {{-- Colonias: lista desplegable con las colonias que hay en la base de datos; se pueden elegir varias --}}
      <div class="search-form__field search-form__field--multi" data-zone-picker>
        <svg class="search-form__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M12 21s-6.5-6.2-6.5-11.2a6.5 6.5 0 0 1 13 0C18.5 14.8 12 21 12 21z"/><circle cx="12" cy="9.8" r="2.3"/></svg>
        <span class="search-form__label" id="f-zona-label">Colonia o zona</span>
        <button class="search-form__select search-form__trigger" type="button" id="f-zona" aria-labelledby="f-zona-label f-zona" aria-haspopup="true" aria-expanded="false" aria-controls="f-zona-panel" data-zone-toggle>
          @php
            $nombresElegidos = collect($zonas)->whereIn('id', $zonasElegidas)->pluck('name')->values();
          @endphp
          <span data-zone-summary>{{ match ($nombresElegidos->count()) { 0 => 'Todas las zonas', 1 => $nombresElegidos[0], 2 => $nombresElegidos[0].' y '.$nombresElegidos[1], default => $nombresElegidos[0].' y '.($nombresElegidos->count() - 1).' más' } }}</span>
        </button>
        <svg class="search-form__chevron" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 6l4 4 4-4"/></svg>

        <div class="zone-picker" id="f-zona-panel" role="group" aria-labelledby="f-zona-label" hidden data-zone-panel>
          <div class="zone-picker__head">
            <p class="zone-picker__title">Elige una o varias colonias</p>
            <p class="zone-picker__selected" aria-live="polite" data-zone-selected>{{ $nombresElegidos->isEmpty() ? '' : ($nombresElegidos->count() === 1 ? '1 elegida' : $nombresElegidos->count().' elegidas') }}</p>
          </div>
          @if (count($zonas) > 8)
            <div class="zone-picker__search">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5 21 21"/></svg>
              <input type="search" placeholder="Buscar colonia" aria-label="Buscar colonia" autocomplete="off" data-zone-search>
            </div>
          @endif
          <ul class="zone-picker__list">
            @foreach ($zonas as $zona)
              <li data-zone-option data-search="{{ \Illuminate\Support\Str::ascii(mb_strtolower($zona['name'])) }}">
                <label class="zone-picker__option">
                  <input type="checkbox" name="zona" value="{{ $zona['id'] }}" @checked(in_array($zona['id'], $zonasElegidas, true))>
                  <span class="zone-picker__name">{{ $zona['name'] }}</span>
                  <span class="zone-picker__count">{{ $zona['propertyCount'] + $zona['developmentCount'] }}</span>
                </label>
              </li>
            @endforeach
          </ul>
          <p class="zone-picker__empty" hidden data-zone-empty>No hay colonias con ese nombre.</p>
          <div class="zone-picker__foot">
            <button class="filter-panel__clear" type="button" data-zone-clear>Quitar todas</button>
            <button class="button zone-picker__apply" type="submit" data-zone-apply>Aplicar</button>
          </div>
        </div>
      </div>
      <div class="search-form__field" data-search-field>
        <svg class="search-form__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><rect x="3" y="6.5" width="18" height="11"/><circle cx="12" cy="12" r="2.5"/><path d="M6 9.5v5M18 9.5v5"/></svg>
        <label class="search-form__label" for="f-precio">Presupuesto</label>
        <select class="search-form__select" id="f-precio" name="precio" data-chip-select>
          <option value="">Cualquiera</option>
          <option value="8-15">$8 a $15 millones</option>
          <option value="15-30">$15 a $30 millones</option>
          <option value="30-60">$30 a $60 millones</option>
          <option value="60-">Más de $60 millones</option>
        </select>
        <svg class="search-form__chevron" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 6l4 4 4-4"/></svg>
      </div>
      <button class="search-form__more" type="button" data-filters-open aria-controls="filtros" aria-haspopup="dialog" aria-expanded="false">
        <svg class="search-form__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M4 7h10M18 7h2M4 17h4M12 17h8"/><circle cx="16" cy="7" r="2"/><circle cx="10" cy="17" r="2"/></svg>
        <span class="search-form__more-label">Más filtros</span><span class="search-form__more-count" data-filters-count hidden></span>
        <svg class="search-form__chevron" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 6l4 4 4-4"/></svg>
      </button>
      <button class="button search-form__submit" type="submit">
        <span>Buscar</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5 21 21"/></svg>
      </button>

      <dialog class="filter-panel" id="filtros" aria-labelledby="filtros-title">
        <div class="filter-panel__head">
          <h2 class="filter-panel__title" id="filtros-title">Filtros</h2>
          <button class="filter-panel__close" type="button" data-filters-close aria-label="Cerrar filtros">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
          </button>
        </div>
        <div class="filter-panel__body">
          <fieldset class="filter-panel__group">
            <legend class="filter-panel__legend">Estatus</legend>
            <div class="filter-options">
              <label class="filter-option"><input type="radio" name="estatus" value="" checked><span>Todas</span></label>
              <label class="filter-option"><input type="radio" name="estatus" value="venta" data-chip="En venta"><span>En venta</span></label>
              <label class="filter-option"><input type="radio" name="estatus" value="preventa" data-chip="En preventa"><span>En preventa</span></label>
            </div>
          </fieldset>
          <fieldset class="filter-panel__group">
            <legend class="filter-panel__legend">Tipo de inmueble</legend>
            <div class="filter-options">
              <label class="filter-option"><input type="radio" name="tipo" value="" checked><span>Todos</span></label>
              <label class="filter-option"><input type="radio" name="tipo" value="casa" data-chip="Casa"><span>Casa</span></label>
              <label class="filter-option"><input type="radio" name="tipo" value="departamento" data-chip="Departamento"><span>Departamento</span></label>
              <label class="filter-option"><input type="radio" name="tipo" value="penthouse" data-chip="Penthouse"><span>Penthouse</span></label>
            </div>
          </fieldset>
          <fieldset class="filter-panel__group">
            <legend class="filter-panel__legend">Superficie construida</legend>
            <div class="filter-options">
              <label class="filter-option"><input type="radio" name="superficie" value="" checked><span>Cualquiera</span></label>
              <label class="filter-option"><input type="radio" name="superficie" value="150" data-chip="150 m² o más"><span>150 m² o más</span></label>
              <label class="filter-option"><input type="radio" name="superficie" value="250" data-chip="250 m² o más"><span>250 m² o más</span></label>
              <label class="filter-option"><input type="radio" name="superficie" value="400" data-chip="400 m² o más"><span>400 m² o más</span></label>
              <label class="filter-option"><input type="radio" name="superficie" value="600" data-chip="600 m² o más"><span>600 m² o más</span></label>
            </div>
          </fieldset>
          <fieldset class="filter-panel__group">
            <legend class="filter-panel__legend">Recámaras</legend>
            <div class="filter-options">
              <label class="filter-option"><input type="radio" name="recamaras" value="" checked><span>Cualquiera</span></label>
              <label class="filter-option"><input type="radio" name="recamaras" value="1" data-chip="1 o más recámaras"><span>1 o más</span></label>
              <label class="filter-option"><input type="radio" name="recamaras" value="2" data-chip="2 o más recámaras"><span>2 o más</span></label>
              <label class="filter-option"><input type="radio" name="recamaras" value="3" data-chip="3 o más recámaras"><span>3 o más</span></label>
              <label class="filter-option"><input type="radio" name="recamaras" value="4" data-chip="4 o más recámaras"><span>4 o más</span></label>
              <label class="filter-option"><input type="radio" name="recamaras" value="5" data-chip="5 o más recámaras"><span>5 o más</span></label>
            </div>
          </fieldset>
          <fieldset class="filter-panel__group">
            <legend class="filter-panel__legend">Baños</legend>
            <div class="filter-options">
              <label class="filter-option"><input type="radio" name="banos" value="" checked><span>Cualquiera</span></label>
              <label class="filter-option"><input type="radio" name="banos" value="2" data-chip="2 o más baños"><span>2 o más</span></label>
              <label class="filter-option"><input type="radio" name="banos" value="3" data-chip="3 o más baños"><span>3 o más</span></label>
              <label class="filter-option"><input type="radio" name="banos" value="4" data-chip="4 o más baños"><span>4 o más</span></label>
            </div>
          </fieldset>
        </div>
        <div class="filter-panel__foot">
          <button class="filter-panel__clear" type="button" data-filters-clear>Limpiar filtros</button>
          <button class="button filter-panel__apply" type="submit" data-filters-apply>Ver resultados</button>
        </div>
      </dialog>
    </form>
    </div>
  </div>

  <div class="container">

    <div class="active-filters" data-active-filters hidden>
      <p class="active-filters__label" id="filtros-activos">Filtros activos</p>
      <ul class="active-filters__list" aria-labelledby="filtros-activos" data-active-list></ul>
      <button class="active-filters__clear" type="button" data-clear-all>Limpiar todo</button>
      <button class="active-filters__save" type="button" aria-pressed="false" data-save-filter>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M6.5 3.5h11v17l-5.5-4-5.5 4z"/></svg>
        <span data-save-label>Guardar filtro</span>
      </button>
    </div>

    {{-- Filtros guardados en este dispositivo (public/js/services/saved-filters.js) --}}
    <div class="saved-filters" data-saved-filters hidden>
      <p class="active-filters__label" id="filtros-guardados">Filtros guardados</p>
      <ul class="saved-filters__list" aria-labelledby="filtros-guardados" data-saved-list></ul>
    </div>
    <p class="visually-hidden" role="status" aria-live="polite" data-saved-status></p>

    <section class="catalog__results" aria-labelledby="resultados-title">
      <header class="catalog__head">
        <div class="catalog__heading">
          <h2 class="catalog__results-title" id="resultados-title" data-results-title>{{ $titulo }}</h2>
          <p class="catalog__count" data-results-count role="status" aria-live="polite">{{ $resultado['total'] ? number_format($resultado['total']).' '.($resultado['total'] === 1 ? 'propiedad' : 'propiedades') : 'Sin resultados' }}</p>
        </div>
        <div class="catalog__sort">
          <label class="catalog__sort-label" for="f-orden">Ordenar por</label>
          <select class="catalog__sort-select" id="f-orden" name="orden" form="buscar" data-sort>
            <option value="relevancia">Más relevantes</option>
            <option value="precio-asc">Precio: menor a mayor</option>
            <option value="precio-desc">Precio: mayor a menor</option>
            <option value="superficie-desc">Mayor superficie</option>
          </select>
        </div>
      </header>

      <ul class="property-grid catalog__grid" data-results aria-busy="true">@foreach ($resultado['items'] as $item)<li>@include('partials.property-card', ['item' => $item])</li>@endforeach</ul>

      <div class="catalog__empty" data-empty @if ($resultado['total'] > 0) hidden @endif>
        <p class="catalog__empty-title">No hay propiedades con estos filtros.</p>
        <p class="catalog__empty-text">Quita algún filtro o cuéntanos qué buscas y te avisamos cuando haya algo parecido.</p>
        <div class="catalog__empty-actions">
          <button class="button button--outline" type="button" data-clear-all>Limpiar filtros</button>
          <a class="link-arrow" href="/contacto?motivo=comprar">Contactar a KIBAH</a>
        </div>
      </div>

      <div class="catalog__error" data-error hidden>
        <p class="catalog__empty-title">No se pudieron cargar las propiedades.</p>
        <button class="button button--outline" type="button" data-retry>Intentar de nuevo</button>
      </div>

      <nav class="pagination" aria-label="Páginas de resultados" data-pagination hidden></nav>
    </section>
  </div>
</main>
@endsection
