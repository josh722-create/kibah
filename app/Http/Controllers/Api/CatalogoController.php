<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Catalogo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Endpoints que consume public/js/services/catalog.js (contrato en kibah-frontend/docs/integration-guide.md §4).
 */
class CatalogoController extends Controller
{
    private const FILTROS = ['zona', 'precio', 'tipo', 'superficie', 'recamaras', 'banos', 'estatus', 'orden', 'pagina'];

    public function __construct(private Catalogo $catalogo)
    {
    }

    /** GET /api/listings?zona=&precio=…  ·  GET /api/listings?ids=KB-1024,PV-201 (destacados del perfil). */
    public function listings(Request $request): JsonResponse
    {
        if ($request->filled('ids')) {
            $ids = array_slice(explode(',', (string) $request->query('ids')), 0, 200);

            return $this->json($this->catalogo->byCodes($ids));
        }

        return $this->json($this->catalogo->search($request->only(self::FILTROS)));
    }

    /** GET /api/listings/count?… */
    public function count(Request $request): JsonResponse
    {
        return $this->json(['count' => $this->catalogo->count($request->only(self::FILTROS))]);
    }

    /** GET /api/listings/seleccion?limit=6 */
    public function seleccion(Request $request): JsonResponse
    {
        return $this->json($this->catalogo->selection($this->limit($request, 6)));
    }

    /** GET /api/listings/{codigo}/similares */
    public function similares(Request $request, string $codigo): JsonResponse
    {
        $listing = $this->catalogo->findByCode($codigo);
        abort_unless($listing, 404);

        return $this->json($this->catalogo->similar($listing, $this->limit($request, 3)));
    }

    /** GET /api/preventas/destacadas?limit=3 */
    public function preventasDestacadas(Request $request): JsonResponse
    {
        return $this->json($this->catalogo->featuredDevelopments($this->limit($request, 3)));
    }

    /** GET /api/zonas  ·  GET /api/zonas?destacadas=1 (inicio). */
    public function zonas(Request $request): JsonResponse
    {
        return $this->json($this->catalogo->zones($request->boolean('destacadas')));
    }

    private function limit(Request $request, int $default): int
    {
        return min(24, max(1, (int) $request->query('limit', $default)));
    }

    private function json(mixed $data): JsonResponse
    {
        return response()->json($data)->header('Cache-Control', 'public, max-age=60');
    }
}
