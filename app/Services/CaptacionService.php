<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Prospectos de «Vender una propiedad»: van a Captación del CRM de KIBAH (repo crm-kibah),
 * no a Whaapy. Se escriben directo en la tabla kibah_crm_captaciones de Supabase (API REST)
 * con la service role key, igual que la alta de Whaapy del CRM: etapa «prospecto», sin asesor.
 *
 * Si el teléfono ya tiene una captación, no se duplica: se agrega la solicitud a sus notas.
 */
class CaptacionService
{
    private const TABLE = 'kibah_crm_captaciones';
    public const ORIGEN = 'Página web';

    /**
     * @param array{nombre:string, telefono:?string, email:?string, notas:?string} $datos
     * @return bool true si quedó guardada en el CRM.
     */
    public function registrar(array $datos): bool
    {
        $config = config('services.supabase');
        if (empty($config['url']) || empty($config['service_key'])) {
            Log::error('Captación: falta SUPABASE_URL o SUPABASE_SERVICE_ROLE_KEY, no se guardó.', ['datos' => $datos]);
            return false;
        }

        $fecha = now()->timezone('America/Mexico_City')->format('d/m/Y H:i');
        $nota = trim("[{$fecha}] Formulario de la página web (Vender una propiedad).\n" . ($datos['notas'] ?? ''));

        try {
            $existente = $this->buscarPorTelefono($datos['telefono'] ?? null);
            if ($existente) {
                $this->http()->patch(self::TABLE . '?id=eq.' . $existente['id'], [
                    'notas' => trim(($existente['notas'] ?? '') . "\n\n" . $nota),
                    'email' => $existente['email'] ?: ($datos['email'] ?? null),
                    'updated_at' => now()->toIso8601String(),
                ])->throw();
                return true;
            }

            $this->http()->withHeaders(['Prefer' => 'return=minimal'])->post(self::TABLE, [
                'propietario' => $datos['nombre'],
                'telefono' => $datos['telefono'] ?? null,
                'email' => $datos['email'] ?? null,
                'origen' => self::ORIGEN,
                'operacion' => 'venta',
                'estatus' => 'activa',
                'etapa' => 'prospecto',
                'notas' => $nota,
            ])->throw();
            return true;
        } catch (\Throwable $e) {
            Log::error('Captación: no se pudo guardar en Supabase.', ['error' => $e->getMessage(), 'datos' => $datos]);
            return false;
        }
    }

    /** Misma regla que el CRM (findCaptacionByTelefono): coincide por los últimos 10 dígitos. */
    private function buscarPorTelefono(?string $telefono): ?array
    {
        $digitos = substr(preg_replace('/\D/', '', (string) $telefono), -10);
        if (strlen($digitos) < 10) {
            return null;
        }

        return $this->http()->get(self::TABLE, [
            'select' => 'id,notas,email',
            'telefono' => "like.*{$digitos}",
            'limit' => 1,
        ])->throw()->json()[0] ?? null;
    }

    private function http()
    {
        $config = config('services.supabase');

        return Http::baseUrl(rtrim($config['url'], '/') . '/rest/v1/')
            ->withHeaders(['apikey' => $config['service_key']])
            ->withToken($config['service_key'])
            ->acceptJson()
            ->asJson()
            ->timeout(10);
    }
}
