<?php

namespace App\Services;

use App\Models\Propiedad;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Inventario del sitio con el "contrato de datos" del frontend (kibah-frontend/docs/integration-guide.md §4).
 *
 * La tabla pagina_web_kibah guarda cada propiedad con rangos (Min/Max) y textos con formato. Aquí se
 * convierte cada fila a un "listing" normalizado: números de verdad, zona resuelta, URL, imagen y galería.
 * Las fichas, el catálogo y los endpoints /api/* leen siempre de este servicio.
 *
 * Clave pública: KB-{id} para entrega inmediata y PV-{id} para preventas.
 */
class Catalogo
{
    public const PAGE_SIZE = 12;

    /** Rangos de presupuesto en millones de MXN (mismo vocabulario que el buscador). */
    public const PRICE_RANGES = [
        '8-15' => [8, 15],
        '15-30' => [15, 30],
        '30-60' => [30, 60],
        '60-' => [60, INF],
    ];

    public const SORTS = ['relevancia', 'precio-asc', 'precio-desc', 'superficie-desc'];

    public const TIPOS = ['casa', 'departamento', 'penthouse'];

    private ?Collection $listings = null;

    /** Todo el inventario normalizado (con caché). */
    public function all(): Collection
    {
        if ($this->listings !== null) {
            return $this->listings;
        }

        $load = fn () => Propiedad::query()->orderByDesc('id')->get()
            ->map(fn (Propiedad $row) => $this->toListing($row->getAttributes()))
            ->filter()
            ->values()
            ->all();

        $minutes = (int) config('kibah.cache_minutos', 10);
        $items = $minutes > 0
            ? Cache::remember('kibah:inventario:v1', now()->addMinutes($minutes), $load)
            : $load();

        return $this->listings = collect($items);
    }

    /* ------------------------------------------------------------------ Búsqueda */

    /**
     * @param  array<string, mixed>  $query  zona, precio, tipo, superficie, recamaras, banos, estatus, orden, pagina
     * @return array{items: array, total: int, page: int, pageCount: int, pageSize: int}
     */
    public function search(array $query): array
    {
        $found = $this->filter($query);
        $found = $this->sort($found, (string) ($query['orden'] ?? 'relevancia'));

        $total = $found->count();
        $pageCount = max(1, (int) ceil($total / self::PAGE_SIZE));
        $page = min(max(1, (int) ($query['pagina'] ?? 1)), $pageCount);

        return [
            'items' => $found->slice(($page - 1) * self::PAGE_SIZE, self::PAGE_SIZE)->values()->all(),
            'total' => $total,
            'page' => $page,
            'pageCount' => $pageCount,
            'pageSize' => self::PAGE_SIZE,
        ];
    }

    public function count(array $query): int
    {
        return $this->filter($query)->count();
    }

    private function filter(array $q): Collection
    {
        $q = array_filter(array_map(fn ($v) => is_string($v) ? trim($v) : $v, $q), fn ($v) => $v !== null && $v !== '' && $v !== []);
        $zonas = self::zonaIds($q['zona'] ?? null);

        return $this->all()->filter(function (array $item) use ($q, $zonas) {
            if ($zonas && ! in_array($item['zoneId'], $zonas, true)) {
                return false;
            }
            if (isset($q['estatus']) && $item['operation'] !== $q['estatus']) {
                return false;
            }
            if (isset($q['tipo']) && $item['type'] !== $q['tipo']) {
                return false;
            }
            if (isset($q['precio'], self::PRICE_RANGES[$q['precio']])) {
                [$min, $max] = self::PRICE_RANGES[$q['precio']];
                $from = ($item['price']['amount'] ?? null);
                $to = $item['priceMax'] ?? $from;
                // Coincide si el rango de precios de la propiedad se cruza con el rango buscado.
                if ($from === null || $to / 1e6 < $min || $from / 1e6 > $max) {
                    return false;
                }
            }
            foreach (['superficie' => 'builtArea', 'recamaras' => 'bedrooms', 'banos' => 'bathrooms'] as $param => $field) {
                if (isset($q[$param]) && (self::maxOf($item, $field) ?? -1) < (float) $q[$param]) {
                    return false;
                }
            }

            return true;
        });
    }

    private function sort(Collection $items, string $order): Collection
    {
        $price = fn (array $i) => $i['price']['amount'] ?? null;

        $sorted = match ($order) {
            'precio-asc' => $items->sortBy(fn ($i) => $price($i) ?? PHP_INT_MAX),
            'precio-desc' => $items->sortByDesc(fn ($i) => $price($i) ?? -1),
            'superficie-desc' => $items->sortByDesc(fn ($i) => self::maxOf($i, 'builtArea') ?? -1),
            // Relevancia: destacadas primero y luego las más recientes (orden original).
            default => $items->sortBy(fn ($i) => $i['featured'] ? 0 : 1),
        };

        return $sorted->values();
    }

    /** ?zona=polanco,condesa (o zona[]=…) → ['polanco', 'condesa']. Se pueden elegir varias colonias. */
    public static function zonaIds(mixed $value): array
    {
        $ids = is_array($value) ? $value : explode(',', (string) $value);

        return array_values(array_unique(array_filter(
            array_map(fn ($id) => trim((string) $id), $ids),
            fn ($id) => (bool) preg_match('/^[a-z0-9-]+$/', $id)
        )));
    }

    private static function maxOf(array $item, string $field): int|float|null
    {
        return $item[$field.'Max'] ?? $item[$field] ?? null;
    }

    /* ------------------------------------------------------------------ Selecciones */

    /** «Una selección de KIBAH» (inicio): destacadas de config/kibah.php y después las más recientes. */
    public function selection(int $limit = 6): array
    {
        $ids = config('kibah.destacadas', []);
        $all = $this->all();
        $featured = collect($ids)->map(fn ($id) => $all->firstWhere('dbId', (int) $id))->filter();

        return $featured->concat($all->reject(fn ($i) => in_array($i['dbId'], $ids)))
            ->filter(fn ($i) => $i['image'] !== null)
            ->take($limit)->values()->all();
    }

    /** Preventas para la sección «Preventas destacadas», con la forma que espera la tarjeta de desarrollo. */
    public function featuredDevelopments(int $limit = 3): array
    {
        return $this->all()
            ->where('operation', 'preventa')
            ->filter(fn ($i) => $i['image'] !== null)
            ->sortBy(fn ($i) => $i['featured'] ? 0 : 1)
            ->take($limit)
            ->map(fn ($i) => [
                'id' => $i['id'],
                'slug' => $i['slug'],
                'url' => $i['url'],
                'name' => $i['title'],
                'zone' => $i['zone'],
                'priceFrom' => $i['price'],
                'delivery' => $i['delivery'],
                'bedroomsRange' => $i['bedrooms'] !== null ? [$i['bedrooms'], $i['bedroomsMax'] ?? $i['bedrooms']] : null,
                'areaRange' => $i['builtArea'] !== null ? [$i['builtArea'], $i['builtAreaMax'] ?? $i['builtArea']] : null,
                'image' => $i['image'],
            ])
            ->values()->all();
    }

    /** Similares para la ficha: misma operación; misma zona primero, luego mismo tipo y precio cercano. */
    public function similar(array $listing, int $limit = 3): array
    {
        $base = $listing['price']['amount'] ?? null;

        return $this->all()
            ->where('operation', $listing['operation'])
            ->reject(fn ($i) => $i['id'] === $listing['id'] || $i['image'] === null)
            ->sortByDesc(function ($i) use ($listing, $base) {
                $score = ($i['zoneId'] === $listing['zoneId'] ? 2 : 0) + ($i['type'] === $listing['type'] ? 1 : 0);
                $price = $i['price']['amount'] ?? null;
                if ($base && $price) {
                    $score -= min(1, abs($price - $base) / $base);
                }

                return $score;
            })
            ->take($limit)->values()->all();
    }

    /** Listings por clave (KB-…/PV-…), en el orden recibido. */
    public function byCodes(array $codes): array
    {
        $byCode = $this->all()->keyBy('id');

        return collect($codes)->map(fn ($c) => $byCode->get(strtoupper(trim((string) $c))))->filter()->values()->all();
    }

    public function findByCode(?string $code): ?array
    {
        return $code ? $this->all()->firstWhere('id', strtoupper(trim($code))) : null;
    }

    /** Ficha por tipo ('venta' | 'preventa') y slug; el id va al final del slug. */
    public function find(string $operation, string $slug): ?array
    {
        if (! preg_match('/(\d+)$/', $slug, $m)) {
            return null;
        }

        return $this->findById((int) $m[1], $operation);
    }

    public function findById(int $id, ?string $operation = null): ?array
    {
        $item = $this->all()->firstWhere('dbId', $id);

        return $item && (! $operation || $item['operation'] === $operation) ? $item : null;
    }

    /* ------------------------------------------------------------------ Zonas */

    /**
     * Colonias con inventario. Con $featured devuelve hasta 6 para el inicio y el pie: primero las que
     * tienen foto propia (config/kibah.php), luego las de más inventario.
     */
    public function zones(bool $featured = false): array
    {
        $config = config('kibah.zonas', []);

        $zones = $this->all()->whereNotNull('zoneId')->groupBy('zoneId')->map(function (Collection $items, string $id) use ($config) {
            $first = $items->first();
            $withImage = $items->first(fn ($i) => $i['image'] !== null);
            $image = isset($config[$id]) && is_file(public_path("assets/img/zonas/{$id}.jpg"))
                ? ['src' => "/assets/img/zonas/{$id}.jpg", 'alt' => $config[$id]['alt']]
                : ($withImage ? ['src' => $withImage['image']['src'], 'alt' => $first['zone']['name']] : null);

            return [
                'id' => $id,
                'name' => $first['zone']['name'],
                'borough' => $first['zone']['borough'] ?? $config[$id]['alcaldia'] ?? '',
                'image' => $image,
                'hasOwnImage' => isset($config[$id]),
                'propertyCount' => $items->where('operation', 'venta')->count(),
                'developmentCount' => $items->where('operation', 'preventa')->count(),
            ];
        });

        if (! $featured) {
            return $zones->sortBy(fn ($z) => Str::ascii(mb_strtolower($z['name'])))->values()->all();
        }

        $order = array_keys($config);

        return $zones->filter(fn ($z) => $z['image'] !== null)
            ->sortBy(fn ($z) => [
                $z['hasOwnImage'] ? array_search($z['id'], $order) : 999,
                -($z['propertyCount'] + $z['developmentCount']),
            ])
            ->take(6)->values()->all();
    }

    /* ------------------------------------------------------------------ Fila → listing */

    /** @param  array<string, mixed>  $a  Atributos crudos de la fila. */
    public function toListing(array $a): ?array
    {
        $get = function (string ...$keys) use ($a): ?string {
            foreach ($keys as $key) {
                $value = isset($a[$key]) ? trim((string) $a[$key]) : '';
                if ($value !== '' && ! in_array(mb_strtolower($value), ['n/a', 'na', 'null', '-'], true)) {
                    return $value;
                }
            }

            return null;
        };

        $id = (int) ($a['id'] ?? 0);
        if ($id <= 0) {
            return null;
        }

        $preventa = str_contains(mb_strtolower($get('Entrega Inmediata/Preventa') ?? ''), 'preventa');
        $title = $get('Nombre Kibah', 'Nombre de la Propiedad') ?? "Propiedad {$id}";
        $colonia = $get('Colonia');
        $zoneId = $colonia ? Str::slug($colonia) : null;
        $slug = trim(Str::limit(Str::slug($title), 80, ''), '-').'-'.$id;

        [$priceMin, $priceMax] = self::range(self::money($get('Precio Min')), self::money($get('Precio Max')));
        [$bedrooms, $bedroomsMax] = self::range(self::number($get('Recámaras Min', 'Recamaras Min')), self::number($get('Recámaras Max', 'Recamaras Max')));
        [$bathrooms, $bathroomsMax] = self::range(self::number($get('Baños Min', 'Banos Min')), self::number($get('Baños Max', 'Banos Max')));
        [$area, $areaMax] = self::range(self::number($get('M2 Totales Min')), self::number($get('M2 Totales Max')));
        [$parking, $parkingMax] = self::range(self::number($get('Estacionamientos Min')), self::number($get('Estacionamientos Max')));

        $gallery = collect([$get('Link Imagen'), $get('Imagen 1'), $get('Imagen 2'), $get('Imagen 3')])
            ->filter(fn ($src) => $src && preg_match('#^(https?://|/)#i', $src))
            ->unique()->values()
            ->map(fn ($src, $i) => ['src' => $src, 'alt' => $i === 0 ? $title : "{$title}, foto ".($i + 1)])
            ->all();

        $description = collect(preg_split('/\R{1,}/u', (string) $get('Descripción Desarrollo', 'Descripcion Desarrollo')))
            ->map(fn ($p) => trim($p))->filter()->values()->all();

        $operation = $preventa ? 'preventa' : 'venta';

        return [
            'id' => ($preventa ? 'PV-' : 'KB-').$id,
            'dbId' => $id,
            'slug' => $slug,
            'url' => $preventa ? "/preventas/{$slug}" : "/propiedades/{$slug}",
            'operation' => $operation,
            'status' => 'disponible',
            'featured' => in_array($id, config('kibah.destacadas', [])),
            'type' => self::guessType($title.' '.$get('Nombre de la Propiedad')),
            'title' => $title,
            'zoneId' => $zoneId,
            'zone' => $zoneId ? ['id' => $zoneId, 'name' => $colonia, 'borough' => $get('Alcaldia', 'Alcaldía')] : null,
            'address' => $get('Dirección', 'Direccion'),
            'price' => $priceMin ? ['amount' => $priceMin, 'currency' => 'MXN'] : null,
            'priceMax' => $priceMax,
            // "Desde" en preventas y cuando la propiedad tiene un rango de precios.
            'priceFrom' => $priceMin && ($preventa || $priceMax !== $priceMin),
            'bedrooms' => $bedrooms,
            'bedroomsMax' => $bedroomsMax,
            'bathrooms' => $bathrooms,
            'bathroomsMax' => $bathroomsMax,
            'builtArea' => $area,
            'builtAreaMax' => $areaMax,
            'parking' => $parking,
            'parkingMax' => $parkingMax,
            'image' => $gallery[0] ?? null,
            'gallery' => $gallery,
            'delivery' => $get('Fecha de Construcción/Entrega', 'Fecha de Construccion/Entrega'),
            'deliveryType' => $get('Tipo de Entrega'),
            'availability' => $get('Disponibilidad'),
            'description' => $description,
            'mapUrl' => self::mapUrl($get('Link Maps')),
        ];
    }

    /** "$8,500,000.00" → 8500000. Valores menores a 1,000 se toman como millones ("8.5" → 8,500,000). */
    public static function money(?string $value): ?int
    {
        if ($value === null) {
            return null;
        }
        $clean = preg_replace('/[^0-9.,]/', '', $value);
        // "8.500.000" (puntos como miles) o "8,500,000.00" (comas como miles).
        $clean = substr_count($clean, '.') > 1 ? str_replace('.', '', $clean) : str_replace(',', '', $clean);
        if ($clean === '' || ! is_numeric($clean)) {
            return null;
        }
        $amount = (float) $clean;
        if ($amount > 0 && $amount < 1000) {
            $amount *= 1_000_000;
        }

        return $amount > 0 ? (int) round($amount) : null;
    }

    /** Primer número de un texto ("2.5 baños" → 2.5, "180 m²" → 180). */
    public static function number(?string $value): int|float|null
    {
        // Quita separadores de miles ("1,200 m²") antes de leer el número.
        $value = $value === null ? null : preg_replace('/(\d),(\d{3})\b/', '$1$2', $value);
        if ($value === null || ! preg_match('/\d+(?:[.,]\d+)?/', $value, $m)) {
            return null;
        }
        $n = (float) str_replace(',', '.', $m[0]);

        return $n == (int) $n ? (int) $n : $n;
    }

    /** Ordena y completa un par min/max: si solo hay uno, se usa para ambos. */
    private static function range(int|float|null $min, int|float|null $max): array
    {
        // 0 en la hoja significa "sin dato".
        $min = $min > 0 ? $min : null;
        $max = $max > 0 ? $max : null;
        $min ??= $max;
        $max ??= $min;
        if ($min !== null && $max < $min) {
            [$min, $max] = [$max, $min];
        }

        return [$min, $max];
    }

    private static function guessType(string $text): string
    {
        $text = Str::ascii(mb_strtolower($text));

        return match (true) {
            (bool) preg_match('/\b(penthouse|pent house|ph)\b/', $text) => 'penthouse',
            (bool) preg_match('/\b(casa|casas|residencia|townhouse)\b/', $text) => 'casa',
            default => 'departamento',
        };
    }

    /**
     * URL de Google Maps para el <iframe>, a partir de lo guardado en "Link Maps": el <iframe> de
     * "Insertar un mapa", su URL directa, o un link de Google My Maps (/maps/d/edit|viewer?mid=...),
     * que se convierte a /maps/d/embed?mid=...
     */
    private static function mapUrl(?string $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        $url = preg_match('/src=["\']([^"\']+)["\']/i', $value, $m) ? html_entity_decode($m[1]) : $value;
        $host = parse_url($url, PHP_URL_HOST) ?: '';
        if (! preg_match('/(^|\.)google\.[a-z.]+$/i', $host)) {
            return null;
        }

        if (str_contains($url, '/maps/d/')) {
            parse_str((string) parse_url($url, PHP_URL_QUERY), $q);
            $mid = is_string($q['mid'] ?? null) ? $q['mid'] : '';

            return preg_match('/^[\w-]+$/', $mid) ? "https://www.google.com/maps/d/embed?mid={$mid}" : null;
        }

        return str_contains($url, '/maps/embed') ? $url : null;
    }
}
