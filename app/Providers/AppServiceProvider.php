<?php

namespace App\Providers;

use App\Services\Catalogo;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Una sola instancia por petición: el inventario se lee y normaliza una vez.
        $this->app->singleton(Catalogo::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Zonas del pie: las de la base de datos o, si no responde (p. ej. en la página de error), las del diseño.
        View::composer('partials.site-footer', function ($view) {
            try {
                $zones = app(Catalogo::class)->zones(featured: true);
            } catch (\Throwable $e) {
                Log::warning('No se pudieron cargar las zonas del pie: '.$e->getMessage());
                $zones = [];
            }

            if (! $zones) {
                $zones = collect(config('kibah.zonas'))->map(fn ($z, $id) => ['id' => $id, 'name' => $z['nombre']])->values()->all();
            }

            $view->with('footerZones', $zones);
        });
    }
}
