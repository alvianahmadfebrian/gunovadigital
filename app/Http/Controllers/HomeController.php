<?php

namespace App\Http\Controllers;

use App\Services\ProductCatalog;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(public ProductCatalog $catalog) {}

    public function index(): View
    {
        return view('pages.home', [
            'categories' => $this->catalog->categories(),
            'heroProducts' => $this->catalog->heroShowcase(),
            'featuredProducts' => $this->catalog->featuredForHome(),
            'spotlightProduct' => $this->catalog->spotlight(),
        ]);
    }
}
