<?php

namespace App\Providers;

use App\Entidades\Sucursal;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Registrar helpers globales
        if (! function_exists('fontawesome_css')) {
            function fontawesome_css()
            {
                return '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />';
            }
        }

        // Compartir sucursales con todas las vistas
        try {
            $sucursal = new Sucursal;
            $aSucursales = $sucursal->obtenerTodos();
        } catch (\Exception $e) {
            $aSucursales = [];
        }
        View::share('aSucursales', $aSucursales);
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // ...existing code...
    }
}
