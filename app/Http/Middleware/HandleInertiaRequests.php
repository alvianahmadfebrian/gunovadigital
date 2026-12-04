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
        $rawCart = $request->session()->get('gunova_cart', []);

        return [
            ...parent::share($request),
            'brandName' => config('gunova.brand.name', 'GUNOVA DIGITAL'),
            'brand' => config('gunova'),
            'categories' => config('gunova_products.categories', []),
            'cartCount' => is_array($rawCart) ? count($rawCart) : 0,
            'csrfToken' => csrf_token(),
            'flash' => [
                'status' => fn (): mixed => $request->session()->get('status'),
            ],
            'routes' => [
                'home' => route('home'),
                'productsIndex' => route('products.index'),
                'about' => route('about'),
                'contactIndex' => route('contact.index'),
                'cartIndex' => route('cart.index'),
                'cartAdd' => route('cart.add'),
                'legalPrivacy' => route('legal.privacy'),
                'legalTerms' => route('legal.terms'),
                'legalLicense' => route('legal.license'),
            ],
        ];
    }
}
