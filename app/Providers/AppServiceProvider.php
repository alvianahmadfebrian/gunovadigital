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
            $view->with('brand', config('gunova'));
        });
    }
}
