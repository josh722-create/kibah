<?php

namespace Tests\Feature;

use App\Services\WhaapyService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ContactoFormTest extends TestCase
{
    private const INAKI = '9cfb8ddc-ea00-466e-a007-d348cd01f41a';

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.whaapy', [
            'key'             => 'wha_test',
            'base_url'        => 'https://api.whaapy.com',
            'agent_id'        => self::INAKI,
            'stage_id'        => null,
            'notify_phone'    => '+52 55 6421 7478',
            'notify_template' => 'utility_notificacion_asesor_pagina_web',
            'notify_language' => 'es_MX',
            'notify_params'   => 'nombre,telefono,email',
        ]);
    }

    private function fakeWhaapyOk(): void
    {
        Http::fake([
            'api.whaapy.com/contacts/v1' => Http::response(['contact' => ['id' => 'nuevo-uuid']], 201),
            'api.whaapy.com/messages/v1' => Http::response(['messages' => [['id' => 'msg-1']]], 200),
        ]);
    }

    private function propiedadData(array $overrides = []): array
    {
        return array_merge([
            'desarrollo'  => 'Torre Kibah',
            'nombre'      => 'Juan Pérez',
            'telefono'    => '55 1234 5678',
            'email'       => 'juan@ejemplo.com',
            'presupuesto' => '3 a 5 MDP',
            'mensaje'     => '',
        ], $overrides);
    }

    private function contactRequest(Request $request): bool
    {
        return $request->url() === 'https://api.whaapy.com/contacts/v1' && $request->method() === 'POST';
    }

    public function test_formulario_propiedad_crea_contacto_asignado_a_inaki_y_avisa_al_asesor(): void
    {
        $this->fakeWhaapyOk();

        $response = $this->post(route('contacto.enviar'), $this->propiedadData());

        $response->assertRedirect(route('contacto.gracias'));

        Http::assertSent(function (Request $request) {
            if (! $this->contactRequest($request)) {
                return false;
            }
            $body = $request->data();

            return $request->hasHeader('Authorization', 'Bearer wha_test')
                && $body['phone_number'] === '+525512345678'
                && $body['name'] === 'Juan Pérez'
                && $body['email'] === 'juan@ejemplo.com'
                && $body['tags'] === [WhaapyService::TAG]
                && $body['assigned_agent_id'] === self::INAKI
                && $body['custom_fields']['desarrollo'] === 'Torre Kibah'
                && $body['custom_fields']['rango_presupuesto'] === '3 a 5 MDP'
                && ! array_key_exists('fecha', $body['custom_fields'])
                && ! array_key_exists('hora', $body['custom_fields'])
                && ! array_key_exists('funnel_stage_id', $body);
        });

        Http::assertSent(function (Request $request) {
            if ($request->url() !== 'https://api.whaapy.com/messages/v1') {
                return false;
            }
            $body   = $request->data();
            $params = array_column($body['template']['components'][0]['parameters'], 'text');

            return $body['to'] === '+525564217478'
                && $body['type'] === 'template'
                && $body['template']['name'] === 'utility_notificacion_asesor_pagina_web'
                && $body['template']['language']['code'] === 'es_MX'
                && $params === ['Juan Pérez', '+525512345678', 'juan@ejemplo.com'];
        });

        Http::assertSentCount(2);
    }

    public function test_formulario_nosotros_crea_contacto_asignado_a_inaki_y_avisa_al_asesor(): void
    {
        $this->fakeWhaapyOk();

        $response = $this->post(route('contacto.enviarNosotros'), [
            'nombre'      => 'Ana',
            'apellido'    => 'López',
            'telefono'    => '+52 55 9876 5432',
            'email'       => 'ana@ejemplo.com',
            'desarrollo'  => '',
            'presupuesto' => '5 a 8 MDP',
            'metros'      => '80 m²',
            'comentarios' => 'Busco algo en Polanco',
        ]);

        $response->assertRedirect(route('contacto.gracias'));

        Http::assertSent(function (Request $request) {
            if (! $this->contactRequest($request)) {
                return false;
            }
            $body = $request->data();

            return $body['phone_number'] === '+525598765432'
                && $body['name'] === 'Ana López'
                && $body['tags'] === [WhaapyService::TAG]
                && $body['assigned_agent_id'] === self::INAKI
                && $body['custom_fields']['metros_cuadrados'] === '80 m²'
                && $body['custom_fields']['mensaje'] === 'Busco algo en Polanco'
                && ! array_key_exists('desarrollo', $body['custom_fields']);
        });

        Http::assertSent(function (Request $request) {
            if ($request->url() !== 'https://api.whaapy.com/messages/v1') {
                return false;
            }
            $params = array_column($request->data()['template']['components'][0]['parameters'], 'text');

            return $params === ['Ana López', '+525598765432', 'ana@ejemplo.com'];
        });

        Http::assertSentCount(2);
    }

    public function test_fecha_y_hora_son_opcionales_pero_se_envian_si_vienen(): void
    {
        $this->fakeWhaapyOk();

        $fecha = now()->addDay()->format('Y-m-d');

        $this->post(route('contacto.enviar'), $this->propiedadData(['fecha' => $fecha, 'hora' => '10:00']))
            ->assertRedirect(route('contacto.gracias'));

        Http::assertSent(function (Request $r) use ($fecha) {
            return $this->contactRequest($r)
                && $r->data()['custom_fields']['fecha'] === $fecha
                && $r->data()['custom_fields']['hora'] === '10:00'
                && str_contains($r->data()['notes'], "Fecha de cita: {$fecha}");
        });
    }

    public function test_nunca_consulta_el_equipo_de_whaapy(): void
    {
        $this->fakeWhaapyOk();

        $this->post(route('contacto.enviar'), $this->propiedadData());

        Http::assertNotSent(fn (Request $r) => str_contains($r->url(), '/team/v1'));
    }

    public function test_sin_agent_id_el_contacto_se_crea_sin_asignar(): void
    {
        config()->set('services.whaapy.agent_id', null);
        $this->fakeWhaapyOk();

        $this->post(route('contacto.enviar'), $this->propiedadData())
            ->assertRedirect(route('contacto.gracias'));

        Http::assertSent(fn (Request $r) => $this->contactRequest($r) && ! array_key_exists('assigned_agent_id', $r->data()));
    }

    public function test_contacto_duplicado_se_actualiza_sin_borrar_tags_ni_notas(): void
    {
        Http::fake([
            'api.whaapy.com/contacts/v1' => Http::response([
                'error'               => 'duplicate_contact',
                'existing_contact_id' => 'existente-uuid',
            ], 409),
            'api.whaapy.com/contacts/v1/existente-uuid' => function (Request $request) {
                if ($request->method() === 'GET') {
                    // Whaapy devuelve las notas como historial, así se vio en la prueba real.
                    return Http::response(['contact' => [
                        'id'            => 'existente-uuid',
                        'notes'         => [['body' => 'Nota anterior del asesor', 'source' => 'manual', 'createdAt' => '2026-09-01T10:00:00Z']],
                        'tags'          => ['polanco'],
                        'custom_fields' => ['desarrollo' => 'Torre Vieja', 'enganche' => '20%'],
                    ]], 200);
                }

                return Http::response(['contact' => ['id' => 'existente-uuid']], 200);
            },
            'api.whaapy.com/messages/v1' => Http::response([], 200),
        ]);

        $this->post(route('contacto.enviar'), $this->propiedadData())
            ->assertRedirect(route('contacto.gracias'));

        Http::assertSent(function (Request $request) {
            if ($request->url() !== 'https://api.whaapy.com/contacts/v1/existente-uuid' || $request->method() !== 'PATCH') {
                return false;
            }
            $body = $request->data();

            return $body['add_tags'] === [WhaapyService::TAG]
                && ! array_key_exists('tags', $body)
                && ! array_key_exists('phone_number', $body)
                && $body['assigned_agent_id'] === self::INAKI
                && str_starts_with($body['notes'], 'Lead de Página web (propiedad)') // solo la nota nueva: Whaapy guarda historial
                && ! str_contains($body['notes'], 'Nota anterior del asesor')
                && str_contains($body['notes'], 'Desarrollo: Torre Kibah')
                && $body['custom_fields']['desarrollo'] === 'Torre Kibah'
                && ! array_key_exists('enganche', $body['custom_fields']); // no se toca lo que no viene del formulario
        });

        Http::assertSentCount(4); // POST 409, GET existente, PATCH, aviso
    }

    public function test_si_whaapy_falla_no_se_avisa_al_asesor_pero_el_usuario_ve_gracias(): void
    {
        Http::fake([
            'api.whaapy.com/contacts/v1' => Http::response(['error' => 'validation_error'], 400),
            'api.whaapy.com/messages/v1' => Http::response([], 200),
        ]);

        $this->post(route('contacto.enviar'), $this->propiedadData())
            ->assertRedirect(route('contacto.gracias'));

        Http::assertNotSent(fn (Request $r) => $r->url() === 'https://api.whaapy.com/messages/v1');
    }

    public function test_telefono_invalido_regresa_error_sin_llamar_a_whaapy(): void
    {
        Http::fake();

        $this->from(route('propiedad.show', 1))
            ->post(route('contacto.enviar'), $this->propiedadData(['telefono' => '1234']))
            ->assertRedirect(route('propiedad.show', 1))
            ->assertSessionHasErrors('telefono');

        Http::assertNothingSent();
    }

    public function test_sin_telefono_del_asesor_solo_se_crea_el_contacto(): void
    {
        config()->set('services.whaapy.notify_phone', null);
        $this->fakeWhaapyOk();

        $this->post(route('contacto.enviar'), $this->propiedadData())
            ->assertRedirect(route('contacto.gracias'));

        Http::assertNotSent(fn (Request $r) => $r->url() === 'https://api.whaapy.com/messages/v1');
        Http::assertSentCount(1);
    }

    private function usarCuatroAsesores(): void
    {
        config()->set('services.whaapy.agents', 'jair-id:5511111111, julio-id:5522222222, jess-id:, ' . self::INAKI . ':+525564217478');
    }

    /** @return array<int, array{agente: ?string, aviso: ?string}> */
    private function enviarLeads(int $cuantos): array
    {
        $resultados = [];

        for ($i = 0; $i < $cuantos; $i++) {
            $this->fakeWhaapyOk();
            $this->post(route('contacto.enviar'), $this->propiedadData())->assertRedirect(route('contacto.gracias'));

            $agente = $aviso = null;
            foreach (Http::recorded() as [$request]) {
                if ($this->contactRequest($request)) {
                    $agente = $request->data()['assigned_agent_id'] ?? null;
                }
                if ($request->url() === 'https://api.whaapy.com/messages/v1') {
                    $aviso = $request->data()['to'];
                }
            }

            $resultados[] = ['agente' => $agente, 'aviso' => $aviso];
            $this->app->forgetInstance(\Illuminate\Http\Client\Factory::class);
            Http::clearResolvedInstances();
        }

        return $resultados;
    }

    public function test_los_leads_se_reparten_por_turnos_y_el_aviso_va_al_asesor_que_le_toco(): void
    {
        $this->usarCuatroAsesores();

        $this->assertSame([
            ['agente' => 'jair-id',   'aviso' => '+525511111111'],
            ['agente' => 'julio-id',  'aviso' => '+525522222222'],
            ['agente' => 'jess-id',   'aviso' => null], // sin teléfono: se asigna pero no hay aviso
            ['agente' => self::INAKI, 'aviso' => '+525564217478'],
            ['agente' => 'jair-id',   'aviso' => '+525511111111'], // vuelve a empezar
        ], $this->enviarLeads(5));
    }

    public function test_si_whaapy_falla_el_turno_no_avanza(): void
    {
        $this->usarCuatroAsesores();

        Http::fake(['api.whaapy.com/contacts/v1' => Http::response(['error' => 'validation_error'], 400)]);
        $this->post(route('contacto.enviar'), $this->propiedadData());
        $this->app->forgetInstance(\Illuminate\Http\Client\Factory::class);
        Http::clearResolvedInstances();

        $this->assertSame('jair-id', $this->enviarLeads(1)[0]['agente']);
    }

    public function test_contacto_que_ya_es_de_un_asesor_se_queda_con_el_y_no_gasta_turno(): void
    {
        $this->usarCuatroAsesores();

        Http::fake([
            'api.whaapy.com/contacts/v1' => Http::response(['existing_contact_id' => 'existente-uuid'], 409),
            'api.whaapy.com/contacts/v1/existente-uuid' => Http::response(['contact' => [
                'id' => 'existente-uuid', 'assigned_agent_id' => 'julio-id', 'notes' => [],
            ]], 200),
            'api.whaapy.com/messages/v1' => Http::response([], 200),
        ]);

        $this->post(route('contacto.enviar'), $this->propiedadData())->assertRedirect(route('contacto.gracias'));

        Http::assertSent(fn (Request $r) => $r->method() === 'PATCH' && ! array_key_exists('assigned_agent_id', $r->data()));
        Http::assertSent(fn (Request $r) => $r->url() === 'https://api.whaapy.com/messages/v1' && $r->data()['to'] === '+525522222222');

        $this->app->forgetInstance(\Illuminate\Http\Client\Factory::class);
        Http::clearResolvedInstances();

        // El turno sigue siendo de Jair.
        $this->assertSame('jair-id', $this->enviarLeads(1)[0]['agente']);
    }

    public function test_contacto_de_un_asesor_fuera_de_la_lista_se_reasigna_al_turno(): void
    {
        $this->usarCuatroAsesores();

        Http::fake([
            'api.whaapy.com/contacts/v1' => Http::response(['existing_contact_id' => 'existente-uuid'], 409),
            'api.whaapy.com/contacts/v1/existente-uuid' => Http::response(['contact' => [
                'id' => 'existente-uuid', 'assigned_agent_id' => 'otro-asesor', 'notes' => [],
            ]], 200),
            'api.whaapy.com/messages/v1' => Http::response([], 200),
        ]);

        $this->post(route('contacto.enviar'), $this->propiedadData());

        Http::assertSent(fn (Request $r) => $r->method() === 'PATCH' && $r->data()['assigned_agent_id'] === 'jair-id');
    }

    public function test_merge_de_notas_segun_formato_de_whaapy(): void
    {
        // Historial (lista): Whaapy agrega la nota, no hay que repetir lo anterior.
        $this->assertSame('nueva', WhaapyService::mergeNotes([['body' => 'vieja']], 'nueva'));
        // Texto plano (reemplazo): se conserva lo anterior.
        $this->assertSame("vieja\n\nnueva", WhaapyService::mergeNotes('vieja', 'nueva'));
        $this->assertSame('nueva', WhaapyService::mergeNotes('', 'nueva'));
        $this->assertSame('nueva', WhaapyService::mergeNotes(null, 'nueva'));
    }

    public function test_normalizacion_de_telefonos(): void
    {
        $this->assertSame('+525512345678', WhaapyService::normalizePhone('55 1234 5678'));
        $this->assertSame('+525512345678', WhaapyService::normalizePhone('(55) 1234-5678'));
        $this->assertSame('+525512345678', WhaapyService::normalizePhone('525512345678'));
        $this->assertSame('+525512345678', WhaapyService::normalizePhone('+52 1 55 1234 5678'));
        $this->assertSame('+14155552671', WhaapyService::normalizePhone('+1 415 555 2671'));
        $this->assertNull(WhaapyService::normalizePhone('1234'));
        $this->assertNull(WhaapyService::normalizePhone(''));
        $this->assertNull(WhaapyService::normalizePhone(null));
    }
}
