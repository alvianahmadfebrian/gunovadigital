<?php

namespace App\Http\Controllers;

use App\Services\ProductCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(public ProductCatalog $catalog) {}

    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $category = $request->string('kategori', 'semua')->toString();
        $priceRange = $request->string('harga', 'semua')->toString();
        $sort = $request->string('urutan', 'unggulan')->toString();

        $products = $this->catalog->filter($search, $category, $priceRange, $sort);

        return view('pages.catalog', [
            'products' => $products,
            'categories' => $this->catalog->categories(),
            'filters' => [
                'q' => $search,
                'kategori' => $category,
                'harga' => $priceRange,
                'urutan' => $sort,
            ],
            'totalCatalogCount' => $this->catalog->all()->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $product = $this->catalog->findBySlug($slug);

        if ($product === null) {
            abort(404);
        }

        return view('pages.product-detail', [
            'product' => $product,
            'relatedProducts' => $this->catalog->related($slug, 3),
            'licenses' => config('gunova.licenses', []),
        ]);
    }

    public function demo(string $slug): View
    {
        $product = $this->catalog->findBySlug($slug);

        if ($product === null || ! ($product['has_demo'] ?? false)) {
            abort(404);
        }

        return view('pages.product-demo', [
            'product' => $product,
        ]);
    }
}
