<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactInquiryRequest;
use App\Models\ContactInquiry;
use App\Services\ProductCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __construct(public ProductCatalog $catalog) {}

    public function index(Request $request): View
    {
        return view('pages.contact', [
            'categories' => $this->catalog->categories(),
            'selectedProduct' => $request->string('produk')->toString(),
            'selectedTopic' => $request->string('topik', 'pertanyaan-produk')->toString(),
        ]);
    }

    public function store(StoreContactInquiryRequest $request): RedirectResponse
    {
        ContactInquiry::create($request->validated());

        return redirect()
            ->route('contact.index')
            ->with('contact_success', 'Pesan Anda telah tercatat. Tim GUNOVA DIGITAL akan meninjau kebutuhan Anda dan merespons melalui email atau WhatsApp sesuai jam operasional.');
    }
}
