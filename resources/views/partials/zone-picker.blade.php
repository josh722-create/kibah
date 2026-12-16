{{--
  Colonias: lista desplegable con las colonias de la base de datos; se pueden elegir varias.
  Comportamiento: js/components/zone-picker.js. Sin JS, el panel se muestra abierto (ver estilos <noscript> de cada página)
  y el formulario manda ?zona=a&zona=b, que el servidor también entiende.

  Parámetros:
  - $zonas      lista de ['id', 'name', 'propertyCount', 'developmentCount'] (Catalogo::zones())
  - $elegidas   ids marcados
  - $id         id del botón (el panel usa "{$id}-panel")
  - $iconos     true en el catálogo: icono de ubicación e indicador SVG (la barra de la portada dibuja el suyo con CSS)
  - $arriba     true para abrir el panel hacia arriba (buscador al pie de la portada)
  - $accion     texto inicial del botón del panel
--}}
@php
  $iconos = $iconos ?? false;
  $arriba = $arriba ?? false;
  $nombresElegidos = collect($zonas)->whereIn('id', $elegidas)->pluck('name')->values();
  $resumen = match ($nombresElegidos->count()) {
      0 => 'Todas las zonas',
      1 => $nombresElegidos[0],
      2 => $nombresElegidos[0].' y '.$nombresElegidos[1],
      default => $nombresElegidos[0].' y '.($nombresElegidos->count() - 1).' más',
  };
  $elegidasTexto = match ($nombresElegidos->count()) { 0 => '', 1 => '1 elegida', default => $nombresElegidos->count().' elegidas' };
@endphp
<div class="search-form__field search-form__field--multi" data-zone-picker @if ($nombresElegidos->isNotEmpty()) data-has-value @endif>
  @if ($iconos)
    <svg class="search-form__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M12 21s-6.5-6.2-6.5-11.2a6.5 6.5 0 0 1 13 0C18.5 14.8 12 21 12 21z"/><circle cx="12" cy="9.8" r="2.3"/></svg>
  @endif
  <span class="search-form__label" id="{{ $id }}-label">Colonia o zona</span>
  <button class="search-form__select search-form__trigger" type="button" id="{{ $id }}" aria-labelledby="{{ $id }}-label {{ $id }}" aria-haspopup="true" aria-expanded="false" aria-controls="{{ $id }}-panel" data-zone-toggle>
    <span data-zone-summary>{{ $resumen }}</span>
  </button>
  @if ($iconos)
    <svg class="search-form__chevron" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 6l4 4 4-4"/></svg>
  @endif

  <div class="zone-picker {{ $arriba ? 'zone-picker--up' : '' }}" id="{{ $id }}-panel" role="group" aria-labelledby="{{ $id }}-label" hidden data-zone-panel>
    <div class="zone-picker__head">
      <p class="zone-picker__title">Elige una o varias colonias</p>
      <p class="zone-picker__selected" aria-live="polite" data-zone-selected>{{ $elegidasTexto }}</p>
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
            <input type="checkbox" name="zona" value="{{ $zona['id'] }}" @checked(in_array($zona['id'], $elegidas, true))>
            <span class="zone-picker__name">{{ $zona['name'] }}</span>
            <span class="zone-picker__count">{{ $zona['propertyCount'] + $zona['developmentCount'] }}</span>
          </label>
        </li>
      @endforeach
    </ul>
    <p class="zone-picker__empty" hidden data-zone-empty>No hay colonias con ese nombre.</p>
    <div class="zone-picker__foot">
      <button class="zone-picker__clear" type="button" data-zone-clear>Quitar todas</button>
      <button class="button zone-picker__apply" type="submit" data-zone-apply>{{ $accion ?? 'Aplicar' }}</button>
    </div>
  </div>
</div>
