<?php

namespace App\Providers;

use App\Services\ProductCatalog;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ProductCatalog::class);
    }

    public function boot(): void
    {
        View::composer('*', function (ViewInstance $view): void {
            $rawCart = session('gunova_cart', []);
            $view->with('cartCount', is_array($rawCart) ? count($rawCart) : 0);
            $view->with('brand', config('gunova'));
        });
    }
}
