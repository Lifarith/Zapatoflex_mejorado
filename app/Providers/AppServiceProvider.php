<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use App\Models\Producto;
use Illuminate\Support\ServiceProvider;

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
            View::composer('*', function ($view) {

        // Ejemplo: últimos productos o aleatorios
        $relacionados = Producto::inRandomOrder()
            ->take(4)
            ->get();

        $view->with('relacionadosGlobal', $relacionados);
    });

    }

    
}
