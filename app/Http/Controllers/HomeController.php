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
        return Inertia::render('home', [
            'categories' => $this->catalog->categories()
                ->map(fn (array $category): array => [
                    ...$category,
                    'url' => route('contact.index', [
                        'topik' => 'konsultasi-bisnis',
                        'category' => $category['slug'],
                        'produk' => $category['name'],
                    ]).'#konsultasi',
                ])
                ->values()
                ->all(),
            'portfolioProjects' => $this->catalog->portfolioProjects()
                ->take(6)
                ->values()
                ->all(),
        ]);
    }
}
