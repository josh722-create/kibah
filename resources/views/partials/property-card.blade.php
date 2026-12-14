{{-- Misma salida que public/js/components/property-card.js (primera página del catálogo pintada en el servidor). --}}
@php($titulo = $item['title'])
<article class="property-card">
  <div class="property-card__media">
    @if ($item['image'])
    <img src="{{ $item['image']['src'] }}" alt="{{ $item['image']['alt'] }}" sizes="(min-width: 64em) 33vw, (min-width: 48em) 50vw, 100vw" loading="lazy" decoding="async">
    @endif
    @if ($badge ?? false)
    <span class="property-card__badge">{{ $item['operation'] === 'preventa' ? 'En preventa' : 'En venta' }}</span>
    @endif
    <button class="fav-button" type="button" data-fav="{{ $item['id'] }}" data-fav-title="{{ $titulo }}" aria-pressed="false" aria-label="Guardar {{ $titulo }} en tus destacados"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg></button>
  </div>
  <h3 class="property-card__title"><a class="property-card__link" href="{{ $item['url'] }}">{{ $titulo }}</a><span class="property-card__place">, {{ $item['zone']['name'] ?? '' }}</span></h3>
  <p class="property-card__data numeric">@foreach (\App\Support\Formato::datosTarjeta($item) as $dato)<span>{{ $dato }}</span>@endforeach<span class="property-card__price">{{ \App\Support\Formato::precioListing($item) }}</span></p>
</article>
