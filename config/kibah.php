<?php

/*
 * Datos del sitio que no viven en la base de datos (contacto, destacados y zonas con foto).
 */
return [

    // Los teléfonos y el WhatsApp están escritos directo en las vistas (pie: 55 6421 7478; resto: 55 3483 6081).
    'correo' => 'contacto@kibah.com.mx',
    'url_publica' => env('KIBAH_PUBLIC_URL', 'https://kibah.com.mx'),

    'meta_pixel_id' => env('META_PIXEL_ID', '939355188912587'),

    // IDs (columna id de pagina_web_kibah) que aparecen primero en «Una selección de KIBAH».
    'destacadas' => [1964, 1963, 1904, 1909],

    // Minutos que se guarda en caché el inventario leído de la base de datos.
    'cache_minutos' => (int) env('KIBAH_CACHE_MINUTOS', 10),

    // Fotos de zona incluidas en el diseño (public/assets/img/zonas/{slug}.jpg). La clave es el slug de la colonia.
    // Las colonias sin foto usan la imagen de una de sus propiedades.
    'zonas' => [
        'polanco' => ['nombre' => 'Polanco', 'alcaldia' => 'Miguel Hidalgo', 'alt' => 'Avenida arbolada con jacarandas en flor y fachadas de cantera en Polanco'],
        'lomas-de-chapultepec' => ['nombre' => 'Lomas de Chapultepec', 'alcaldia' => 'Miguel Hidalgo', 'alt' => 'Calle tranquila con muros cubiertos de bugambilia y una casa moderna entre árboles en Lomas de Chapultepec'],
        'bosques-de-las-lomas' => ['nombre' => 'Bosques de las Lomas', 'alcaldia' => 'Cuajimalpa · Miguel Hidalgo', 'alt' => 'Casa contemporánea de piedra, madera y concreto entre árboles altos en Bosques de las Lomas'],
        'jardines-del-pedregal' => ['nombre' => 'Jardines del Pedregal', 'alcaldia' => 'Álvaro Obregón', 'alt' => 'Casa moderna de muros rosa y ocre sobre roca volcánica con agaves, en Jardines del Pedregal'],
        'san-angel' => ['nombre' => 'San Ángel', 'alcaldia' => 'Álvaro Obregón', 'alt' => 'Patio con arcos y jardín de agaves y esculturas en San Ángel'],
        'condesa' => ['nombre' => 'Condesa', 'alcaldia' => 'Cuauhtémoc', 'alt' => 'Calle con jacarandas y edificios art déco de balcones curvos en la Condesa'],
    ],
];
