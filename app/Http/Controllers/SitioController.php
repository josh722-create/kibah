<?php

namespace App\Http\Controllers;

use App\Services\Catalogo;
use App\Support\Formato;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Páginas del sitio (diseño kibah-frontend). Los datos dinámicos del inicio los pide el JS a /api/*. */
class SitioController extends Controller
{
    private const TIPO_PLURAL = ['casa' => 'Casas', 'departamento' => 'Departamentos', 'penthouse' => 'Penthouses'];

    private const TIPO_SINGULAR = ['casa' => 'Casa', 'departamento' => 'Departamento', 'penthouse' => 'Penthouse'];

    /** Parámetros del catálogo en su orden canónico (igual que public/js/components/catalog.js). */
    private const PARAMS = ['zona', 'precio', 'tipo', 'superficie', 'recamaras', 'banos', 'estatus', 'orden', 'pagina'];

    public function __construct(private Catalogo $catalogo)
    {
    }

    public function inicio()
    {
        // Colonias del buscador de la portada; si la base no responde, la portada carga igual sin la lista
        try {
            $zonas = $this->catalogo->zones();
        } catch (\Throwable $e) {
            report($e);
            $zonas = [];
        }

        return view('sitio.inicio', compact('zonas'));
    }

    /** Catálogo: la primera página se pinta en el servidor (SEO y sin JS); después filtra catalog.js. */
    public function propiedades(Request $request)
    {
        $query = $this->catalogQuery($request);
        $resultado = $this->catalogo->search($query);

        $zonas = $this->catalogo->zones();
        $nombres = collect($zonas)->pluck('name', 'id');
        $zonasElegidas = array_values(array_filter(Catalogo::zonaIds($query['zona'] ?? null), fn ($id) => isset($nombres[$id])));

        $sustantivo = self::TIPO_PLURAL[$query['tipo'] ?? ''] ?? 'Propiedades';
        if (($query['estatus'] ?? null) === 'preventa') {
            $sustantivo = isset($query['tipo']) ? "{$sustantivo} en preventa" : 'Preventas';
        } elseif (($query['estatus'] ?? null) === 'venta') {
            $sustantivo .= ' en venta';
        }
        $titulo = $zonasElegidas
            ? $sustantivo.' en '.self::listaColonias(array_map(fn ($id) => $nombres[$id], $zonasElegidas))
            : ($sustantivo === 'Propiedades' ? 'Todas las propiedades' : $sustantivo);

        // Canónica: solo una zona y estatus (las demás combinaciones no se indexan por separado).
        $canonical = array_intersect_key($query, array_flip(['estatus']));
        if (count($zonasElegidas) === 1) {
            $canonical = ['zona' => $zonasElegidas[0]] + $canonical;
        }
        $canonicalQuery = http_build_query($canonical);

        return view('sitio.propiedades', compact('resultado', 'titulo', 'canonicalQuery', 'zonas', 'zonasElegidas'));
    }

    /** "Polanco", "Polanco y Condesa", "Polanco, Condesa y San Ángel", "4 colonias". */
    private static function listaColonias(array $nombres): string
    {
        $n = count($nombres);
        if ($n > 3) {
            return "{$n} colonias";
        }
        $ultima = array_pop($nombres);

        return $nombres ? implode(', ', $nombres).' y '.$ultima : $ultima;
    }

    public function fichaVenta(string $slug)
    {
        return $this->ficha('venta', $slug);
    }

    public function fichaPreventa(string $slug)
    {
        return $this->ficha('preventa', $slug);
    }

    private function ficha(string $operation, string $slug)
    {
        $p = $this->catalogo->find($operation, $slug);

        if (! $p) {
            // Quizá cambió de venta a preventa (o al revés): se redirige a su URL actual.
            $otra = preg_match('/(\d+)$/', $slug, $m) ? $this->catalogo->findById((int) $m[1]) : null;
            abort_unless($otra, 404);

            return redirect($otra['url'], 301);
        }

        if ($p['slug'] !== $slug) {
            return redirect($p['url'], 301);   // nombre cambiado: URL canónica
        }

        $preventa = $operation === 'preventa';
        $base = rtrim(config('kibah.url_publica'), '/');
        $canonical = $base.$p['url'];
        $zonaNombre = $p['zone']['name'] ?? null;
        $tipoTexto = $preventa
            ? (self::TIPO_PLURAL[$p['type']] ?? 'Propiedades')
            : (self::TIPO_SINGULAR[$p['type']] ?? 'Propiedad');
        $precio = Formato::precioListing($p);
        $lugar = $zonaNombre ? " en {$zonaNombre}" : '';

        $titulo = $preventa
            ? "{$p['title']} · Preventa{$lugar} · {$precio} · KIBAH"
            : "{$p['title']}{$lugar} · {$precio} · KIBAH";

        $datos = array_filter([
            Formato::superficie($p['builtArea'], $p['builtAreaMax']),
            Formato::cantidad($p['bedrooms'], $p['bedroomsMax'], 'recámara'),
            Formato::cantidad($p['bathrooms'], $p['bathroomsMax'], 'baño'),
        ]);
        $descripcion = Str::limit(trim(
            ($preventa ? "{$p['title']}: preventa de ".mb_strtolower($tipoTexto) : "{$tipoTexto} en venta").$lugar.'. '
            .($datos ? implode(', ', $datos).'. ' : '').$precio.'. '
            .($p['description'][0] ?? '')
        ), 300);

        $mensajeInicial = $preventa
            ? "Me interesa {$p['title']}{$lugar} (clave {$p['id']}). ¿Me pueden enviar precios, planos y disponibilidad?"
            : "Me interesa {$p['title']}{$lugar} (clave {$p['id']}). ¿Podemos agendar una visita?";

        $whatsappUrl = 'https://wa.me/5215534836081?text='.rawurlencode(
            "Hola, me interesa {$p['title']}{$lugar} (clave {$p['id']}). {$canonical}"
        );

        $zona = $p['zoneId'] ? collect($this->catalogo->zones())->firstWhere('id', $p['zoneId']) : null;

        $jsonLd = [
            array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'RealEstateListing',
                'name' => $p['title'],
                'url' => $canonical,
                'description' => implode(' ', $p['description']) ?: null,
                'image' => array_column($p['gallery'], 'src') ?: null,
                'offers' => $p['price'] ? [
                    '@type' => 'Offer',
                    'price' => $p['price']['amount'],
                    'priceCurrency' => 'MXN',
                    'availability' => 'https://schema.org/InStock',
                ] : null,
                'address' => $zonaNombre ? array_filter([
                    '@type' => 'PostalAddress',
                    'addressLocality' => $zonaNombre,
                    'addressRegion' => 'Ciudad de México',
                    'addressCountry' => 'MX',
                ]) : null,
            ]),
            [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => array_values(array_filter([
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $base.'/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $preventa ? 'Preventas' : 'Propiedades', 'item' => $base.($preventa ? '/propiedades?estatus=preventa' : '/propiedades')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $p['title'], 'item' => $canonical],
                ])),
            ],
        ];

        return view('sitio.ficha', compact(
            'p', 'zona', 'titulo', 'descripcion', 'canonical', 'tipoTexto', 'mensajeInicial', 'whatsappUrl', 'jsonLd'
        ));
    }

    public function contacto()
    {
        return view('sitio.contacto');
    }

    public function avisoDePrivacidad()
    {
        return view('sitio.aviso-de-privacidad');
    }

    public function gracias()
    {
        return view('sitio.gracias');
    }

    /* ------------------------------------------------------------------ URLs del sitio anterior */

    /** /propiedad/{id} → ficha nueva (301), para no perder enlaces ni posicionamiento. */
    public function propiedadAnterior(int $id)
    {
        $p = $this->catalogo->findById($id);
        abort_unless($p, 404);

        return redirect($p['url'], 301);
    }

    /** /buscar?colonia=…&tipo_propiedad=… → /propiedades con los parámetros nuevos. */
    public function buscarAnterior(Request $request)
    {
        $query = array_filter([
            'zona' => $request->filled('colonia') ? Str::slug($request->input('colonia')) : null,
            'estatus' => match ($request->input('tipo_propiedad') ?? $request->input('estado')) {
                'Preventa' => 'preventa',
                'Entrega Inmediata' => 'venta',
                default => null,
            },
            'recamaras' => $request->input('recamaras_min'),
            'banos' => $request->input('banos_min'),
        ]);

        return redirect('/propiedades'.($query ? '?'.http_build_query($query) : ''), 301);
    }

    /** PHP se queda solo con el último ?zona=…&zona=…; aquí se leen todos de la cadena original. */
    private static function valoresRepetidos(string $key): array
    {
        $valores = [];
        foreach (explode('&', (string) request()->server('QUERY_STRING')) as $par) {
            [$k, $v] = array_pad(explode('=', $par, 2), 2, '');
            if (urldecode($k) === $key) {
                $valores[] = urldecode($v);
            }
        }

        return $valores;
    }

    /** Lee y valida los parámetros del catálogo (los inválidos se ignoran). */
    private function catalogQuery(Request $request): array
    {
        $q = [];
        foreach (self::PARAMS as $key) {
            if ($key === 'zona') {
                // Varias colonias: ?zona=polanco,condesa (o zona=…&zona=… / zona[]=… sin JavaScript)
                $repetidos = self::valoresRepetidos('zona');
                $zonas = Catalogo::zonaIds(count($repetidos) > 1 ? $repetidos : $request->query('zona'));
                if ($zonas) {
                    $q['zona'] = implode(',', $zonas);
                }
                continue;
            }
            $value = $request->query($key, '');
            $value = is_string($value) ? trim($value) : '';
            if ($value === '') {
                continue;
            }
            $valid = match ($key) {
                'precio' => array_key_exists($value, Catalogo::PRICE_RANGES),
                'tipo' => in_array($value, Catalogo::TIPOS, true),
                'estatus' => in_array($value, ['venta', 'preventa'], true),
                'orden' => in_array($value, Catalogo::SORTS, true),
                default => ctype_digit($value),
            };
            if ($valid) {
                $q[$key] = $value;
            }
        }

        return $q;
    }
}
