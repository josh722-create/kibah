<?php

namespace App\Http\Controllers;

use App\Services\CaptacionService;
use App\Services\Catalogo;
use App\Services\WhaapyService;
use App\Support\Formato;
use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function __construct(private WhaapyService $whaapy)
    {
    }

    /** Formulario de la ficha del sitio anterior (agenda de visita). Se conserva por páginas en caché o enlaces viejos. */
    public function enviar(Request $request)
    {
        $data = $request->validate([
            // Fecha y hora están comentadas en la vista; si se reactivan, siguen siendo opcionales.
            'fecha'       => 'nullable|date',
            'hora'        => 'nullable|string|max:10',
            'desarrollo'  => 'required|string|max:255',
            'presupuesto' => 'required|string|max:255',
            'nombre'      => 'required|string|max:255',
            'telefono'    => $this->reglasTelefono(),
            'email'       => 'required|email|max:255',
            'mensaje'     => 'nullable|string|max:2000',
        ]);

        $this->whaapy->registrarLead([
            'origen'      => 'Página web (propiedad)',
            'nombre'      => $data['nombre'],
            'telefono'    => WhaapyService::normalizePhone($data['telefono']),
            'email'       => $data['email'],
            'desarrollo'  => $data['desarrollo'],
            'presupuesto' => $data['presupuesto'],
            'fecha'       => $data['fecha'] ?? null,
            'hora'        => $data['hora'] ?? null,
            'mensaje'     => $data['mensaje'] ?? null,
        ]);

        return redirect()->route('contacto.gracias');
    }

    /** Formulario de la página "Nosotros" del sitio anterior. Se conserva por páginas en caché o enlaces viejos. */
    public function enviarNosotros(Request $request)
    {
        $data = $request->validate([
            'nombre'      => 'required|string|max:255',
            'apellido'    => 'required|string|max:255',
            'telefono'    => $this->reglasTelefono(),
            'email'       => 'required|email|max:255',
            'desarrollo'  => 'nullable|string|max:255',
            'presupuesto' => 'required|string|max:255',
            'metros'      => 'nullable|string|max:100',
            'comentarios' => 'nullable|string|max:2000',
        ]);

        $this->whaapy->registrarLead([
            'origen'      => 'Página web (nosotros)',
            'nombre'      => trim($data['nombre'] . ' ' . $data['apellido']),
            'telefono'    => WhaapyService::normalizePhone($data['telefono']),
            'email'       => $data['email'],
            'desarrollo'  => $data['desarrollo'] ?? null,
            'presupuesto' => $data['presupuesto'],
            'metros'      => $data['metros'] ?? null,
            'mensaje'     => $data['comentarios'] ?? null,
        ]);

        return redirect()->route('contacto.gracias');
    }

    /**
     * Formularios del diseño nuevo (inicio, contacto y fichas). Los envía public/js/services/leads.js en JSON.
     * Responde { ok, redirect } y el JS lleva al usuario a /contacto/gracias (evento Lead de Meta Pixel).
     */
    public function prospecto(Request $request, Catalogo $catalogo, CaptacionService $captacion)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'phone'             => $this->reglasTelefono(),
            'email'             => 'required|email|max:255',
            'reason'            => 'nullable|string|in:' . implode(',', array_keys(self::MOTIVOS)),
            'message'           => 'nullable|string|max:2000',
            'privacyAccepted'   => 'accepted',
            'marketingAccepted' => 'nullable|boolean',
            'source'            => 'nullable|string|in:inicio,contacto,ficha',
            'propertyId'        => 'nullable|string|max:20',
            'date'              => 'nullable|date',
            'time'              => 'nullable|string|in:indistinto,manana,tarde',
            'unit'              => 'nullable|string|max:100',
        ], [
            'name.required'            => 'Escribe un nombre.',
            'email.required'           => 'Escribe un correo válido, por ejemplo nombre@dominio.com.',
            'email.email'              => 'Escribe un correo válido, por ejemplo nombre@dominio.com.',
            'phone.required'           => 'Escribe un teléfono de 10 dígitos.',
            'privacyAccepted.accepted' => 'Para enviar, acepta el aviso de privacidad.',
        ]);

        $propiedad = $catalogo->findByCode($data['propertyId'] ?? null);
        $motivo = self::MOTIVOS[$data['reason'] ?? 'otro'] ?? null;
        $origen = ['inicio' => 'inicio', 'contacto' => 'contacto', 'ficha' => 'propiedad'][$data['source'] ?? 'contacto'];

        $mensaje = collect([
            $motivo ? "Motivo: {$motivo}" : null,
            ! empty($data['unit']) ? "Tipología: {$data['unit']}" : null,
            ! empty($data['marketingAccepted']) ? 'Acepta recibir novedades por correo.' : null,
            $data['message'] ?? null,
        ])->filter()->implode("\n");

        // «Vender una propiedad» no es un lead de compra: va a Captación del CRM (Supabase), no a Whaapy.
        // Si el CRM no responde, se manda a Whaapy para no perder al propietario.
        if (($data['reason'] ?? null) === 'vender') {
            $guardada = $captacion->registrar([
                'nombre'   => trim($data['name']),
                'telefono' => WhaapyService::normalizePhone($data['phone']),
                'email'    => $data['email'],
                'notas'    => collect([
                    ! empty($data['marketingAccepted']) ? 'Acepta recibir novedades por correo.' : null,
                    $data['message'] ?? null,
                ])->filter()->implode("\n") ?: null,
            ]);
            if ($guardada) {
                return response()->json(['ok' => true, 'redirect' => route('contacto.gracias')]);
            }
        }

        $this->whaapy->registrarLead([
            'origen'      => "Página web ({$origen})",
            'nombre'      => trim($data['name']),
            'telefono'    => WhaapyService::normalizePhone($data['phone']),
            'email'       => $data['email'],
            'desarrollo'  => $propiedad ? "{$propiedad['title']} ({$propiedad['id']})" : $motivo,
            'presupuesto' => $propiedad ? Formato::precioListing($propiedad) : null,
            'fecha'       => $data['date'] ?? null,
            'hora'        => ['manana' => 'Mañana (9 a 13 h)', 'tarde' => 'Tarde (13 a 18 h)'][$data['time'] ?? ''] ?? null,
            'mensaje'     => $mensaje ?: null,
            // Datos sueltos para el aviso al asesor (template de WhatsApp).
            'propiedad'   => $propiedad ? "{$propiedad['title']} ({$propiedad['id']})" : null,
            'motivo'      => $motivo,
            'comentario'  => $data['message'] ?? null,
        ]);

        return response()->json(['ok' => true, 'redirect' => route('contacto.gracias')]);
    }

    private const MOTIVOS = [
        'comprar'       => 'Comprar una propiedad',
        'vender'        => 'Vender una propiedad',
        'preventa'      => 'Información de una preventa',
        'desarrollador' => 'Servicios para desarrolladores',
        'empleo'        => 'Trabajar en KIBAH',
        'otro'          => 'Otro',
        'visita'        => 'Agendar visita',
    ];

    /** El teléfono debe poder convertirse a E.164, que es lo que exige Whaapy. */
    private function reglasTelefono(): array
    {
        return [
            'required',
            'string',
            'max:30',
            function (string $attribute, mixed $value, \Closure $fail) {
                if (WhaapyService::normalizePhone($value) === null) {
                    $fail('Ingresa un teléfono válido de 10 dígitos.');
                }
            },
        ];
    }
}
