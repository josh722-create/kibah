<?php

namespace App\Support;

/**
 * Formato de cifras igual al de public/js/utils/format.js, para lo que se pinta en el servidor
 * (fichas, primera página del catálogo y metadatos).
 */
class Formato
{
    /** ['amount' => 24900000] → "$24,900,000 MXN". */
    public static function precio(?array $price): string
    {
        if (! $price || ! isset($price['amount'])) {
            return 'Precio a consultar';
        }

        return '$'.number_format($price['amount']).' '.($price['currency'] ?? 'MXN');
    }

    /** 1200 → "1,200"; 2.5 → "2.5". */
    public static function numero(int|float|null $n): string
    {
        if ($n === null) {
            return '';
        }

        return number_format($n, fmod((float) $n, 1.0) !== 0.0 ? 1 : 0);
    }

    /** "2 a 3", "2 a 3 recámaras" o un solo valor si min y max coinciden. */
    public static function rango(int|float|null $min, int|float|null $max, string $unidad = '', string $separador = ' a '): string
    {
        $max ??= $min;
        $sufijo = $unidad !== '' ? " {$unidad}" : '';

        return $min == $max
            ? self::numero($min).$sufijo
            : self::numero($min).$separador.self::numero($max).$sufijo;
    }

    public static function plural(int|float $n, string $singular, ?string $plural = null): string
    {
        return self::numero($n).' '.($n == 1 ? $singular : ($plural ?? $singular.'s'));
    }

    /** Valor o rango con su unidad en singular o plural según el valor máximo. */
    public static function cantidad(int|float|null $min, int|float|null $max, string $singular, ?string $plural = null): ?string
    {
        if ($min === null) {
            return null;
        }
        $max ??= $min;

        return $min == $max ? self::plural($min, $singular, $plural) : self::rango($min, $max, $plural ?? $singular.'s');
    }

    public static function superficie(int|float|null $min, int|float|null $max): ?string
    {
        return $min === null ? null : self::rango($min, $max, 'm²');
    }

    /** Línea de datos de la tarjeta: recámaras, baños y superficie (como property-card.js). */
    public static function datosTarjeta(array $item): array
    {
        return array_values(array_filter([
            self::cantidad($item['bedrooms'], $item['bedroomsMax'], 'recámara'),
            self::cantidad($item['bathrooms'], $item['bathroomsMax'], 'baño'),
            self::superficie($item['builtArea'], $item['builtAreaMax']),
        ]));
    }

    /** Precio de tarjeta y ficha: "Desde $9,800,000 MXN" o "$31,000,000 MXN". */
    public static function precioListing(array $item): string
    {
        return ($item['priceFrom'] ? 'Desde ' : '').self::precio($item['price']);
    }
}
