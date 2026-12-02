<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Producto;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Paginación global sin Tailwind: se usa la vista Bootstrap 5 personalizada de Tenebrios Gold.
        Paginator::useBootstrapFive();

        // Compartir conteo de alertas de stock bajo con todas las vistas administrativas (una sola consulta por petición)
        View::composer(['layouts.admin', 'layouts.app', 'admin.*'], function ($view) {
            static $conteoAlertasStock = null;
            if ($conteoAlertasStock === null) {
                try {
                    $conteoAlertasStock = Producto::alertaStock()->count();
                } catch (\Throwable $e) {
                    $conteoAlertasStock = 0;
                }
            }
            $view->with('conteoAlertasStock', $conteoAlertasStock);
        });
    }
}
