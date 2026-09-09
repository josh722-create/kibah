<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Integración con la API de Whaapy para los leads de los formularios web.
 *
 * Flujo por lead:
 *  1. Crear el contacto (o actualizarlo si el teléfono ya existía).
 *  2. Asignarlo al asesor configurado y ponerle el tag "pagina web".
 *  3. Avisar al asesor por WhatsApp con un template aprobado.
 */
class WhaapyService
{
    public const TAG = 'pagina web';

    private array $config;

    public function __construct()
    {
        $this->config = config('services.whaapy', []);
    }

    /**
     * Normaliza un teléfono a E.164. Asume México cuando vienen 10 dígitos.
     * Devuelve null si no parece un número válido.
     *
     * Los contactos existentes en Whaapy están guardados como 52 + 10 dígitos
     * (sin el "1" antiguo de celulares), así que se usa ese mismo formato para
     * que la detección de duplicados coincida.
     */
    public static function normalizePhone(?string $raw): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $raw);

        if ($digits === '') {
            return null;
        }

        // 10 dígitos: número mexicano sin lada internacional.
        if (strlen($digits) === 10) {
            return '+52' . $digits;
        }

        // 52 + 10 dígitos: ya viene completo.
        if (strlen($digits) === 12 && str_starts_with($digits, '52')) {
            return '+' . $digits;
        }

        // 521 + 10 dígitos: formato viejo de celulares, se quita el 1.
        if (strlen($digits) === 13 && str_starts_with($digits, '521')) {
            return '+52' . substr($digits, 3);
        }

        // Otro país con lada internacional.
        if (strlen($digits) >= 11 && strlen($digits) <= 15) {
            return '+' . $digits;
        }

        return null;
    }

    /**
     * Registra un lead completo: contacto + asignación + aviso al asesor.
     *
     * @param array $lead  nombre, telefono (E.164), email, desarrollo,
     *                     presupuesto, mensaje, fecha, hora, metros, origen
     */
    public function registrarLead(array $lead): bool
    {
        if (empty($this->config['key'])) {
            Log::error('Whaapy: falta WHAAPY_API_KEY, no se envió el lead.', ['lead' => $lead]);
            return false;
        }

        $contact = $this->upsertContact($this->buildContactPayload($lead));

        if ($contact === null) {
            return false;
        }

        $this->notifyAdvisor($lead);

        return true;
    }

    /**
     * Arma el payload del contacto a partir de los datos del formulario.
     *
     * Las claves de custom_fields coinciden con los campos personalizados
     * definidos en Whaapy (GET /contacts/v1/fields): desarrollo, rango_presupuesto,
     * fecha, hora, metros_cuadrados y mensaje. Solo se mandan los que traen valor.
     */
    public function buildContactPayload(array $lead): array
    {
        $customFields = array_filter([
            'desarrollo'        => $lead['desarrollo'] ?? null,
            'rango_presupuesto' => $lead['presupuesto'] ?? null,
            'fecha'             => $lead['fecha'] ?? null,
            'hora'              => $lead['hora'] ?? null,
            'metros_cuadrados'  => $lead['metros'] ?? null,
            'mensaje'           => $lead['mensaje'] ?? null,
        ], fn ($v) => $v !== null && $v !== '');

        $payload = [
            'phone_number'  => $lead['telefono'],
            'name'          => $lead['nombre'],
            'email'         => $lead['email'] ?? null,
            'source'        => 'website',
            'tags'          => [self::TAG],
            'custom_fields' => $customFields,
            'notes'         => $this->buildNotes($lead),
        ];

        if (! empty($this->config['agent_id'])) {
            $payload['assigned_agent_id'] = $this->config['agent_id'];
        } else {
            Log::warning('Whaapy: falta WHAAPY_AGENT_ID, el lead se crea sin asesor asignado.');
        }

        if (! empty($this->config['stage_id'])) {
            $payload['funnel_stage_id'] = $this->config['stage_id'];
        }

        return array_filter($payload, fn ($v) => $v !== null && $v !== '' && $v !== []);
    }

    /**
     * Crea el contacto. Si Whaapy responde 409 (teléfono ya existe), actualiza
     * el contacto existente conservando sus tags y campos anteriores.
     *
     * @return array|null  El contacto devuelto por Whaapy, o null si falló.
     */
    public function upsertContact(array $payload): ?array
    {
        try {
            $response = $this->http()->post('/contacts/v1', $payload);
        } catch (\Throwable $e) {
            Log::error('Whaapy: error de red al crear contacto: ' . $e->getMessage());
            return null;
        }

        if ($response->successful()) {
            return $response->json('contact') ?? $response->json() ?? [];
        }

        if ($response->status() !== 409) {
            $this->logFailure('crear contacto', $response, $payload);
            return null;
        }

        $existingId = $response->json('existing_contact_id');

        if (! $existingId) {
            $this->logFailure('crear contacto (409 sin existing_contact_id)', $response, $payload);
            return null;
        }

        // En PATCH, "tags" reemplaza; usamos add_tags para no borrar los previos.
        // custom_fields se fusiona con los existentes (solo mandamos los que traen valor).
        $update = $payload;
        unset($update['phone_number'], $update['tags'], $update['source']);
        $update['add_tags'] = [self::TAG];

        if (! empty($update['notes'])) {
            $update['notes'] = $this->mergeNotes($this->fetchContact($existingId)['notes'] ?? null, $update['notes']);
        }

        try {
            $patch = $this->http()->patch("/contacts/v1/{$existingId}", $update);
        } catch (\Throwable $e) {
            Log::error('Whaapy: error de red al actualizar contacto: ' . $e->getMessage());
            return null;
        }

        if (! $patch->successful()) {
            $this->logFailure('actualizar contacto existente', $patch, $update);
            return null;
        }

        Log::info('Whaapy: lead repetido, se actualizó el contacto existente.', ['contact_id' => $existingId]);

        return $patch->json('contact') ?? $patch->json() ?? [];
    }

    /**
     * Decide qué mandar en "notes" al actualizar un contacto existente.
     *
     * Whaapy devuelve las notas como historial (lista de {body, source, createdAt}),
     * cada nota enviada por API se agrega como una entrada nueva y nada se pierde:
     * en ese caso se manda solo la nota nueva. Si algún día devolviera un texto
     * plano (semántica de reemplazo), se conserva el anterior y se agrega el nuevo.
     */
    public static function mergeNotes(mixed $existing, string $new): string
    {
        if (is_string($existing) && trim($existing) !== '') {
            return trim($existing) . "\n\n" . $new;
        }

        return $new;
    }

    /** Lee un contacto existente. Devuelve [] si falla, para no bloquear el flujo. */
    public function fetchContact(string $id): array
    {
        try {
            $response = $this->http()->get("/contacts/v1/{$id}");
        } catch (\Throwable $e) {
            Log::warning('Whaapy: error de red al leer el contacto existente: ' . $e->getMessage());
            return [];
        }

        if (! $response->successful()) {
            $this->logFailure('leer contacto existente', $response, ['id' => $id]);
            return [];
        }

        return $response->json('contact') ?? $response->json() ?? [];
    }

    /** Manda al asesor un template de WhatsApp con los datos del lead. */
    public function notifyAdvisor(array $lead): bool
    {
        $to       = self::normalizePhone($this->config['notify_phone'] ?? null);
        $template = $this->config['notify_template'] ?? null;

        if (! $to || ! $template) {
            Log::warning('Whaapy: no se avisó al asesor, falta WHAAPY_NOTIFY_PHONE o WHAAPY_NOTIFY_TEMPLATE.');
            return false;
        }

        $parameters = array_map(
            fn ($text) => ['type' => 'text', 'text' => $text],
            $this->templateParams($lead)
        );

        $body = [
            'to'   => $to,
            'type' => 'template',
            'template' => [
                'name'       => $template,
                'language'   => ['code' => $this->config['notify_language'] ?? 'es_MX'],
                'components' => [
                    ['type' => 'body', 'parameters' => $parameters],
                ],
            ],
        ];

        try {
            $response = $this->http()->post('/messages/v1', $body);
        } catch (\Throwable $e) {
            Log::error('Whaapy: error de red al avisar al asesor: ' . $e->getMessage());
            return false;
        }

        if (! $response->successful()) {
            $this->logFailure('avisar al asesor', $response, $body);
            return false;
        }

        return true;
    }

    /**
     * Valores para los {{n}} del template, en el orden de WHAAPY_NOTIFY_PARAMS.
     * Los parámetros de template de Meta no admiten saltos de línea.
     */
    public function templateParams(array $lead): array
    {
        $keys = array_filter(array_map('trim', explode(',', (string) ($this->config['notify_params'] ?? ''))));

        $values = $this->leadValues($lead);

        return array_values(array_map(function ($key) use ($values) {
            $text = trim(preg_replace('/\s+/', ' ', (string) ($values[$key] ?? '')));
            return $text !== '' ? $text : '-';
        }, $keys));
    }

    private function leadValues(array $lead): array
    {
        $origen      = $lead['origen'] ?? 'Página web';
        $desarrollo  = (string) ($lead['desarrollo'] ?? '');
        $presupuesto = (string) ($lead['presupuesto'] ?? '');

        $interes = $desarrollo !== '' ? $desarrollo : $origen;
        if ($presupuesto !== '') {
            $interes .= " ({$presupuesto})";
        }

        $registrado = $origen;
        if (! empty($lead['email'])) {
            $registrado .= ' · ' . $lead['email'];
        }

        return [
            'nombre'      => $lead['nombre'] ?? '',
            'telefono'    => $lead['telefono'] ?? '',
            'email'       => $lead['email'] ?? '',
            'desarrollo'  => $desarrollo,
            'presupuesto' => $presupuesto,
            'fecha'       => $lead['fecha'] ?? '',
            'hora'        => $lead['hora'] ?? '',
            'metros'      => $lead['metros'] ?? '',
            'mensaje'     => $lead['mensaje'] ?? '',
            'origen'      => $origen,
            'interes'     => $interes,
            'registrado'  => $registrado,
        ];
    }

    /** Resumen legible que queda en las notas del contacto. */
    private function buildNotes(array $lead): string
    {
        // Hora de México para que el asesor la lea sin convertir (la app corre en UTC).
        $lines = ['Lead de ' . ($lead['origen'] ?? 'Página web') . ' (' . now('America/Mexico_City')->format('d/m/Y H:i') . ')'];

        $map = [
            'desarrollo'  => 'Desarrollo',
            'presupuesto' => 'Presupuesto',
            'fecha'       => 'Fecha de cita',
            'hora'        => 'Hora de cita',
            'metros'      => 'Metros',
            'mensaje'     => 'Mensaje',
        ];

        foreach ($map as $key => $label) {
            if (! empty($lead[$key])) {
                $lines[] = "{$label}: {$lead[$key]}";
            }
        }

        return implode("\n", $lines);
    }

    private function http(): PendingRequest
    {
        return Http::baseUrl(rtrim($this->config['base_url'] ?? 'https://api.whaapy.com', '/'))
            ->withToken($this->config['key'])
            ->acceptJson()
            ->asJson()
            ->timeout(10);
    }

    private function logFailure(string $accion, Response $response, array $sent): void
    {
        Log::error("Whaapy: falló {$accion}.", [
            'status' => $response->status(),
            'body'   => $response->json() ?? $response->body(),
            'sent'   => $sent,
        ]);
    }
}
