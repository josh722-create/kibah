<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** Páginas del diseño nuevo, API del frontend y redirecciones del sitio anterior. */
class SitioTest extends TestCase
{
    private const COLUMNAS = [
        'Nombre de la Propiedad', 'Nombre Kibah', 'Entrega Inmediata/Preventa', 'Tipo de Entrega', 'Colonia', 'Alcaldia',
        'Dirección', 'Precio Min', 'Precio Max', 'Recámaras Min', 'Recámaras Max', 'Baños Min', 'Baños Max',
        'Estacionamientos Min', 'Estacionamientos Max', 'M2 Totales Min', 'M2 Totales Max', 'Link Imagen',
        'Imagen 1', 'Imagen 2', 'Imagen 3', 'Fecha de Construcción/Entrega', 'Descripción Desarrollo',
        'Disponibilidad', 'Link Maps',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('pagina_web_kibah', function (Blueprint $table) {
            $table->id();
            foreach (self::COLUMNAS as $columna) {
                $table->text($columna)->nullable();
            }
            $table->timestamps();
        });

        DB::table('pagina_web_kibah')->insert([
            $this->fila(1964, [
                'Nombre Kibah' => 'Penthouse con terraza en Polanco',
                'Entrega Inmediata/Preventa' => 'Entrega Inmediata',
                'Colonia' => 'Polanco', 'Alcaldia' => 'Miguel Hidalgo',
                'Precio Min' => '$24,500,000.00', 'Precio Max' => '$24,500,000.00',
                'Recámaras Min' => '3', 'Recámaras Max' => '3', 'Baños Min' => '3.5', 'Baños Max' => '3.5',
                'M2 Totales Min' => '320', 'M2 Totales Max' => '320',
                'Descripción Desarrollo' => "Primer párrafo.\nSegundo párrafo.",
                'Link Maps' => '<iframe src="https://www.google.com/maps/embed?pb=abc" width="640" height="480"></iframe>',
            ]),
            $this->fila(2001, [
                'Nombre Kibah' => 'Torre Alcanfor',
                'Entrega Inmediata/Preventa' => 'Preventa',
                'Colonia' => 'Del Valle', 'Alcaldia' => 'Benito Juárez',
                'Precio Min' => '9.8', 'Precio Max' => '16.4',
                'Recámaras Min' => '2', 'Recámaras Max' => '3', 'M2 Totales Min' => '120', 'M2 Totales Max' => '205',
                'Fecha de Construcción/Entrega' => 'Diciembre 2027',
                'Link Maps' => 'https://www.google.com/maps/d/u/0/edit?mid=1mL83q1NiKDzlGqtq2f3PHT90Wrhj8jc&usp=sharing',
            ]),
            $this->fila(2002, [
                'Nombre Kibah' => 'Casa en Polanco',
                'Entrega Inmediata/Preventa' => 'Entrega Inmediata',
                'Colonia' => 'Polanco',
                'Precio Min' => '$70,000,000', 'Recámaras Min' => '5',
                'Link Imagen' => '', // sin foto
            ]),
        ]);
    }

    private function fila(int $id, array $valores): array
    {
        return array_merge(array_fill_keys(self::COLUMNAS, null), [
            'id' => $id,
            'Link Imagen' => "https://img.example.com/{$id}.jpg",
        ], $valores);
    }

    public function test_paginas_principales_responden(): void
    {
        $this->get('/')->assertOk()->assertSee('nuevo depa', false)->assertSee('/propiedades?zona=polanco', false);
        // CSS y JS con versión en la URL: Cloudflare no puede servir archivos viejos después de publicar
        $this->get('/propiedades')->assertOk()
            ->assertSee('<script type="importmap">', false)
            ->assertSee('"/js/components/zone-picker.js": "/js/components/zone-picker.js?v=', false)
            ->assertSee('href="/css/components/search-form.css?v=', false);
        // La portada lista las colonias de la base de datos para elegir varias
        $this->get('/')->assertOk()->assertSee('name="zona" value="polanco"', false)->assertSee('name="zona" value="del-valle"', false);
        $this->get('/contacto')->assertOk()->assertSee('data-contact-form', false);
        $this->get('/destacados')->assertRedirect('/propiedades');
        $this->get('/legal/aviso-de-privacidad')->assertOk();
        $this->get('/contacto/gracias')->assertOk()->assertSee("fbq('track', 'Lead')", false);
    }

    public function test_catalogo_pinta_la_primera_pagina_y_filtra(): void
    {
        $this->get('/propiedades')->assertOk()
            ->assertSee('Todas las propiedades')
            ->assertSee('3 propiedades')
            ->assertSee('Penthouse con terraza en Polanco')
            ->assertSee('$24,500,000 MXN');

        $this->get('/propiedades?estatus=preventa')->assertOk()
            ->assertSee('Preventas')
            ->assertSee('Torre Alcanfor')
            ->assertDontSee('Penthouse con terraza en Polanco');
    }

    public function test_catalogo_filtra_por_varias_colonias(): void
    {
        // La lista de colonias sale de la base de datos
        $this->get('/propiedades')->assertOk()
            ->assertSee('name="zona" value="polanco"', false)
            ->assertSee('name="zona" value="del-valle"', false)
            ->assertSee('data-save-filter', false);

        $this->get('/propiedades?zona=del-valle')->assertOk()
            ->assertSee('Propiedades en Del Valle')
            ->assertSee('1 propiedad')
            ->assertDontSee('Penthouse con terraza en Polanco');

        $this->get('/propiedades?zona=polanco,del-valle')->assertOk()
            ->assertSee('Propiedades en Polanco y Del Valle')
            ->assertSee('3 propiedades')
            ->assertSee('2 elegidas');

        // Sin JavaScript el formulario manda la zona repetida
        $this->get('/propiedades?zona=polanco&zona=del-valle')->assertOk()->assertSee('3 propiedades');

        $this->getJson('/api/listings?zona=polanco,del-valle')->assertOk()->assertJsonPath('total', 3);
        $this->getJson('/api/listings/count?zona=del-valle')->assertJsonPath('count', 1);
    }

    public function test_ficha_de_venta_y_de_preventa(): void
    {
        $this->get('/propiedades/penthouse-con-terraza-en-polanco-1964')->assertOk()
            ->assertSee('<h1 class="ficha__title">Penthouse con terraza en Polanco</h1>', false)
            ->assertSee('Clave KB-1964')
            ->assertSee('https://www.google.com/maps/embed?pb=abc', false)
            ->assertSee('id="initial-data"', false)
            ->assertSee('"@type":"RealEstateListing"', false);

        $this->get('/preventas/torre-alcanfor-2001')->assertOk()
            ->assertSee('Desde $9,800,000 MXN')
            ->assertSee('Entrega Diciembre 2027')
            ->assertSee('120 a 205 m²')
            ->assertSee('https://www.google.com/maps/d/embed?mid=1mL83q1NiKDzlGqtq2f3PHT90Wrhj8jc', false);
    }

    public function test_redirecciones_de_urls(): void
    {
        // Slug viejo o mal escrito → URL canónica.
        $this->get('/propiedades/otro-nombre-1964')->assertRedirect('/propiedades/penthouse-con-terraza-en-polanco-1964');
        // Preventa pedida como venta → su URL de preventa.
        $this->get('/propiedades/torre-alcanfor-2001')->assertRedirect('/preventas/torre-alcanfor-2001');
        // URLs del sitio anterior.
        $this->get('/propiedad/1964')->assertStatus(301)->assertRedirect('/propiedades/penthouse-con-terraza-en-polanco-1964');
        $this->get('/buscar?colonia=Polanco&tipo_propiedad=Preventa')->assertRedirect('/propiedades?zona=polanco&estatus=preventa');
        $this->get('/nosotros')->assertRedirect('/#somos');
        $this->get('/privacidad')->assertRedirect('/legal/aviso-de-privacidad');
        // Inexistente → 404 con el diseño nuevo.
        $this->get('/propiedades/no-existe-99999')->assertNotFound()->assertSee('no existe');
    }

    public function test_api_del_catalogo(): void
    {
        $this->getJson('/api/listings?zona=polanco')->assertOk()
            ->assertJsonPath('total', 2)
            ->assertJsonPath('items.0.id', 'KB-1964')   // destacada primero
            ->assertJsonPath('items.0.price.amount', 24500000)
            ->assertJsonPath('items.0.bathrooms', 3.5)
            ->assertJsonPath('items.0.type', 'penthouse')
            ->assertJsonPath('items.1.type', 'casa');

        $this->getJson('/api/listings?precio=60-')->assertJsonPath('total', 1)->assertJsonPath('items.0.id', 'KB-2002');
        $this->getJson('/api/listings?recamaras=4')->assertJsonPath('total', 1);
        $this->getJson('/api/listings/count?estatus=preventa')->assertExactJson(['count' => 1]);
        $this->getJson('/api/listings?ids=PV-2001,KB-1964,KB-404')->assertJsonCount(2)->assertJsonPath('0.id', 'PV-2001');
        $this->getJson('/api/listings/seleccion')->assertJsonPath('0.id', 'KB-1964')->assertJsonCount(2); // la de sin foto no sale
        $this->getJson('/api/preventas/destacadas')->assertJsonPath('0.name', 'Torre Alcanfor')
            ->assertJsonPath('0.priceFrom.amount', 9800000)
            ->assertJsonPath('0.areaRange', [120, 205]);
        $this->getJson('/api/zonas')->assertJsonCount(2)->assertJsonPath('0.id', 'del-valle');
        $this->getJson('/api/zonas?destacadas=1')->assertJsonPath('0.image.src', '/assets/img/zonas/polanco.jpg');
        $this->getJson('/api/listings/KB-1964/similares')->assertOk();
    }

    public function test_prospecto_de_ficha_llega_a_whaapy_y_devuelve_gracias(): void
    {
        config()->set('services.whaapy', [
            'key' => 'wha_test', 'base_url' => 'https://api.whaapy.com', 'agent_id' => null, 'stage_id' => null,
            'notify_phone' => null, 'notify_template' => null, 'notify_language' => 'es_MX', 'notify_params' => '',
        ]);
        Http::fake(['api.whaapy.com/*' => Http::response(['contact' => ['id' => 'nuevo']], 201)]);

        $this->postJson('/api/prospectos', [
            'name' => 'Ana López', 'phone' => '55 1234 5678', 'email' => 'ana@example.com',
            'reason' => 'visita', 'message' => 'Quiero verla', 'privacyAccepted' => true,
            'source' => 'ficha', 'propertyId' => 'KB-1964', 'time' => 'tarde',
        ])->assertOk()->assertJson(['ok' => true, 'redirect' => route('contacto.gracias')]);

        Http::assertSent(function ($request) {
            $body = json_encode($request->data(), JSON_UNESCAPED_UNICODE);

            return str_contains($request->url(), '/contacts/v1')
                && $request['phone_number'] === '+525512345678'
                && str_contains($body, 'Penthouse con terraza en Polanco (KB-1964)')
                && str_contains($body, 'Tarde (13 a 18 h)');
        });
    }

    /** El aviso al asesor con el template completo: propiedad, motivo, rango y mensaje (o "No dice …"). */
    public function test_aviso_al_asesor_trae_propiedad_motivo_rango_y_mensaje(): void
    {
        config()->set('services.whaapy', [
            'key' => 'wha_test', 'base_url' => 'https://api.whaapy.com', 'agents' => 'agente-1:5511112222',
            'stage_id' => null, 'notify_template' => 'aviso_completo', 'notify_language' => 'es_MX',
            'notify_params' => 'nombre,telefono,email,propiedad,motivo,rango,comentario',
        ]);
        Http::fake(['api.whaapy.com/*' => Http::response(['contact' => ['id' => 'nuevo']], 201)]);

        $params = function (): array {
            $sent = collect(Http::recorded())->map(fn ($pair) => $pair[0])
                ->filter(fn ($r) => str_contains($r->url(), '/messages/v1'))->last();

            return array_column($sent['template']['components'][0]['parameters'], 'text');
        };

        $this->postJson('/api/prospectos', [
            'name' => 'Ana López', 'phone' => '55 1234 5678', 'email' => 'ana@example.com',
            'reason' => 'preventa', 'message' => "Me interesa\nel de 3 recámaras", 'privacyAccepted' => true,
            'source' => 'ficha', 'propertyId' => 'PV-2001',
        ])->assertOk();

        $this->assertSame([
            'Ana López', '+525512345678', 'ana@example.com', 'Torre Alcanfor (PV-2001)',
            'Información de una preventa', 'Desde $9,800,000 MXN', 'Me interesa el de 3 recámaras',
        ], $params());

        $this->postJson('/api/prospectos', [
            'name' => 'Beto Ruiz', 'phone' => '55 9999 8888', 'email' => 'beto@example.com',
            'reason' => 'comprar', 'privacyAccepted' => true, 'source' => 'contacto',
        ])->assertOk();

        $this->assertSame([
            'Beto Ruiz', '+525599998888', 'beto@example.com', 'No dice propiedad',
            'Comprar una propiedad', 'No dice rango', 'Sin mensaje',
        ], $params());
    }

    public function test_vender_va_a_captacion_del_crm_y_no_a_whaapy(): void
    {
        config()->set('services.supabase', ['url' => 'https://crm.supabase.co', 'service_key' => 'srv_test']);
        Http::fake([
            'crm.supabase.co/rest/v1/kibah_crm_captaciones?*' => Http::response([], 200),
            'crm.supabase.co/rest/v1/kibah_crm_captaciones' => Http::response(null, 201),
            '*' => Http::response([], 500),
        ]);

        $this->postJson('/api/prospectos', [
            'name' => 'Luis Pérez', 'phone' => '55 1234 5678', 'email' => 'luis@example.com',
            'reason' => 'vender', 'message' => 'Depto en Narvarte', 'privacyAccepted' => true, 'source' => 'contacto',
        ])->assertOk()->assertJson(['ok' => true]);

        Http::assertSent(fn ($r) => $r->method() === 'POST'
            && $r->url() === 'https://crm.supabase.co/rest/v1/kibah_crm_captaciones'
            && $r->hasHeader('apikey', 'srv_test')
            && $r['propietario'] === 'Luis Pérez'
            && $r['telefono'] === '+525512345678'
            && $r['origen'] === 'Página web'
            && $r['etapa'] === 'prospecto'
            && str_contains($r['notas'], 'Depto en Narvarte'));
        Http::assertNotSent(fn ($r) => str_contains($r->url(), 'whaapy'));
    }

    public function test_vender_con_telefono_existente_agrega_nota_sin_duplicar(): void
    {
        config()->set('services.supabase', ['url' => 'https://crm.supabase.co', 'service_key' => 'srv_test']);
        Http::fake([
            'crm.supabase.co/rest/v1/kibah_crm_captaciones?select=*' => Http::response([['id' => 'c1', 'notas' => 'Nota vieja', 'email' => null]], 200),
            'crm.supabase.co/rest/v1/kibah_crm_captaciones?id=eq.c1' => Http::response(null, 204),
        ]);

        $this->postJson('/api/prospectos', [
            'name' => 'Luis Pérez', 'phone' => '5512345678', 'email' => 'luis@example.com',
            'reason' => 'vender', 'privacyAccepted' => true,
        ])->assertOk();

        Http::assertSent(fn ($r) => $r->method() === 'PATCH'
            && str_starts_with($r['notas'], "Nota vieja\n\n")
            && $r['email'] === 'luis@example.com');
        Http::assertNotSent(fn ($r) => $r->method() === 'POST');
    }

    public function test_vender_sin_crm_se_manda_a_whaapy_para_no_perderlo(): void
    {
        config()->set('services.supabase', ['url' => null, 'service_key' => null]);
        config()->set('services.whaapy', [
            'key' => 'wha_test', 'base_url' => 'https://api.whaapy.com', 'agent_id' => null, 'stage_id' => null,
            'notify_phone' => null, 'notify_template' => null, 'notify_language' => 'es_MX', 'notify_params' => '',
        ]);
        Http::fake(['api.whaapy.com/*' => Http::response(['contact' => ['id' => 'nuevo']], 201)]);

        $this->postJson('/api/prospectos', [
            'name' => 'Luis Pérez', 'phone' => '5512345678', 'email' => 'luis@example.com',
            'reason' => 'vender', 'privacyAccepted' => true,
        ])->assertOk();

        Http::assertSent(fn ($r) => str_contains($r->url(), '/contacts/v1'));
    }

    public function test_prospecto_valida_datos_y_aviso_de_privacidad(): void
    {
        Http::fake();

        $this->postJson('/api/prospectos', ['name' => 'Ana', 'phone' => '123', 'email' => 'no-es-correo'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['phone', 'email', 'privacyAccepted']);

        Http::assertNothingSent();
    }
}
