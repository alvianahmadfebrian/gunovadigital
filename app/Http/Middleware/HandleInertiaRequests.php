<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'brandName' => config('gunova.brand.name', 'GUNOVA DIGITAL'),
            'brand' => config('gunova'),
            'categories' => config('gunova_products.categories', []),
            'csrfToken' => csrf_token(),
            'flash' => [
                'status' => fn (): mixed => $request->session()->get('status'),
            ],
            'routes' => [
                'home' => route('home'),
                'contactIndex' => route('contact.index'),
                'legalPrivacy' => route('legal.privacy'),
                'legalTerms' => route('legal.terms'),
                'legalLicense' => route('legal.license'),
            ],
        ];
    }
}
