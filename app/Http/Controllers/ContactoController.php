<?php

namespace App\Http\Controllers;

use App\Services\WhaapyService;
use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function __construct(private WhaapyService $whaapy)
    {
    }

    /** Formulario de la ficha de propiedad (agenda de visita). */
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

    /** Formulario de la página "Nosotros". */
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
