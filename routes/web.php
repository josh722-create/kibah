<?php

use App\Http\Controllers\Api\CatalogoController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\SitioController;
use Illuminate\Support\Facades\Route;

/* ---------------------------------------------------------------- Páginas */
Route::get('/', [SitioController::class, 'inicio'])->name('home');
Route::get('/propiedades', [SitioController::class, 'propiedades'])->name('propiedades.all');
Route::get('/propiedades/{slug}', [SitioController::class, 'fichaVenta'])->where('slug', '[a-z0-9-]+')->name('propiedades.show');
Route::get('/preventas/{slug}', [SitioController::class, 'fichaPreventa'])->where('slug', '[a-z0-9-]+')->name('preventas.show');
Route::get('/contacto', [SitioController::class, 'contacto'])->name('contacto');
Route::get('/contacto/gracias', [SitioController::class, 'gracias'])->name('contacto.gracias');
Route::get('/destacados', [SitioController::class, 'destacados'])->name('destacados');
Route::get('/legal/aviso-de-privacidad', [SitioController::class, 'avisoDePrivacidad'])->name('privacidad');

/* ---------------------------------------------------------------- API del frontend (public/js/services) */
Route::prefix('api')->group(function () {
    Route::get('/listings', [CatalogoController::class, 'listings']);
    Route::get('/listings/count', [CatalogoController::class, 'count']);
    Route::get('/listings/seleccion', [CatalogoController::class, 'seleccion']);
    Route::get('/listings/{codigo}/similares', [CatalogoController::class, 'similares']);
    Route::get('/preventas/destacadas', [CatalogoController::class, 'preventasDestacadas']);
    Route::get('/zonas', [CatalogoController::class, 'zonas']);
    Route::post('/prospectos', [ContactoController::class, 'prospecto'])->middleware('throttle:10,1')->name('prospectos.store');
});

/* ---------------------------------------------------------------- URLs del sitio anterior (301) */
Route::get('/propiedad/{id}', [SitioController::class, 'propiedadAnterior'])->whereNumber('id')->name('propiedad.show');
Route::get('/buscar', [SitioController::class, 'buscarAnterior'])->name('buscar');
Route::permanentRedirect('/nosotros', '/#somos')->name('nosotros');
Route::permanentRedirect('/privacidad', '/legal/aviso-de-privacidad');

// Formularios del sitio anterior (páginas en caché o enlaces viejos).
Route::post('/contacto/enviar', [ContactoController::class, 'enviar'])->name('contacto.enviar');
Route::post('/contacto/enviar-nosotros', [ContactoController::class, 'enviarNosotros'])->name('contacto.enviarNosotros');
