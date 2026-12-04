<?php

namespace App\Http\Controllers;

use App\Services\ProductCatalog;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __construct(public ProductCatalog $catalog) {}

    public function index(): Response
    {
        $mapProduct = fn (array $product): array => [
            ...$product,
            'detail_url' => route('products.show', $product['slug']),
            'demo_url' => ($product['has_demo'] ?? false) ? route('products.demo', $product['slug']) : null,
            'formatted_price' => ProductCatalog::formatRupiah((int) $product['price']),
        ];

        $spotlight = $this->catalog->spotlight();

        return Inertia::render('home', [
            'categories' => $this->catalog->categories()
                ->map(fn (array $category): array => [
                    ...$category,
                    'url' => route('products.index', ['kategori' => $category['slug']]),
                ])
                ->values()
                ->all(),
            'featuredProducts' => $this->catalog->featuredForHome()
                ->map($mapProduct)
                ->values()
                ->all(),
            'spotlightProduct' => $spotlight !== null ? $mapProduct($spotlight) : null,
        ]);
    }
}
