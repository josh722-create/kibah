<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Supabase del CRM de KIBAH (repo crm-kibah)
    |--------------------------------------------------------------------------
    | Los prospectos de «Vender una propiedad» se crean en Captación
    | (tabla kibah_crm_captaciones). La service role key solo vive en el servidor.
    */
    'supabase' => [
        'url'         => env('SUPABASE_URL', env('NEXT_PUBLIC_SUPABASE_URL')),
        'service_key' => env('SUPABASE_SERVICE_ROLE_KEY'),
    ],

    /*
    | Whaapy (CRM de WhatsApp). Los leads de los formularios de contacto se
    | crean como contactos, se asignan a un asesor y se le avisa por WhatsApp.
    */
    'whaapy' => [
        'key'             => env('WHAAPY_API_KEY'),
        'base_url'        => env('WHAAPY_BASE_URL', 'https://api.whaapy.com'),
        // Asesores entre los que se reparten los leads por turnos, en orden:
        // "uuid:telefono,uuid:telefono". El UUID sale de GET /team/v1 y el
        // teléfono es el WhatsApp donde ese asesor recibe el aviso (opcional).
        // La lista vive aquí para no depender del .env; WHAAPY_AGENTS solo la sobreescribe.
        'agents'          => env('WHAAPY_AGENTS', implode(',', [
            'bd1d717d-19ad-4b96-acf4-a0c5b4f26462:+525550305525', // Jair
            '68a73640-d92b-4500-a5a6-28e054524908:+525534836081', // Julio Roldán
            'ba4fee35-c694-442f-bebd-b1e268f41e48:',              // Jessica Badillo (falta WhatsApp)
            '9cfb8ddc-ea00-466e-a007-d348cd01f41a:+525564217478', // Iñaki
        ])),
        // Asesor único (y su WhatsApp, abajo). Solo se usa si WHAAPY_AGENTS está vacío.
        'agent_id'        => env('WHAAPY_AGENT_ID'),
        // UUID de etapa del funnel. Vacío = no se mete a ninguna etapa.
        'stage_id'        => env('WHAAPY_STAGE_ID'),
        // WhatsApp del asesor que recibe el aviso (10 dígitos o E.164).
        'notify_phone'    => env('WHAAPY_NOTIFY_PHONE'),
        // Template aprobado por Meta que se le manda al asesor.
        'notify_template' => env('WHAAPY_NOTIFY_TEMPLATE', 'utility_notificacion_asesor_pagina_web'),
        'notify_language' => env('WHAAPY_NOTIFY_LANGUAGE', 'es_MX'),
        // Qué dato del lead va en cada {{n}} del template, en orden.
        // Claves válidas: nombre, telefono, email, desarrollo, presupuesto,
        // fecha, hora, metros, mensaje, interes, registrado, origen.
        'notify_params'   => env('WHAAPY_NOTIFY_PARAMS', 'nombre,telefono,email'),
    ],

];
