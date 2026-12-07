<?php

namespace App\Providers;

use App\Services\ProductCatalog;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('contact-inquiry', function (Request $request): Limit {
            return Limit::perMinute(8)
                ->by($request->ip() ?: 'guest')
                ->response(function (Request $request) {
                    return redirect(route('contact.index').'#konsultasi')
                        ->withInput($request->except(['website_confirm', '_token']))
                        ->withErrors([
                            'rate_limit' => 'Terlalu banyak percobaan pengiriman dalam waktu singkat. Mohon tunggu sekitar satu menit sebelum mencoba kembali.',
                        ]);
                });
        });

        View::composer('*', function (ViewInstance $view): void {
            $view->with('brand', config('gunova'));
        });
    }
}
