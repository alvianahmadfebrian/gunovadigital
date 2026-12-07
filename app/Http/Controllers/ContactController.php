<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactInquiryRequest;
use App\Models\ContactInquiry;
use App\Services\ProductCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __construct(public ProductCatalog $catalog) {}

    public function index(Request $request): View
    {
        $categories = $this->catalog->categories();

        $allowedTopics = [
            'pertanyaan-produk',
            'konsultasi-bisnis',
            'lisensi-agensi',
            'dukungan-teknis',
        ];
        $allowedServices = [
            'ready-to-use',
            'custom-development',
            'belum-menentukan',
        ];

        $rawService = Str::of($request->string('service', $request->string('layanan')->toString())->toString())
            ->trim()
            ->lower()
            ->toString();

        $serviceAliasMap = [
            'ready' => 'ready-to-use',
            'ready-to-use' => 'ready-to-use',
            'custom' => 'custom-development',
            'custom-development' => 'custom-development',
            'belum-menentukan' => 'belum-menentukan',
        ];
        $selectedService = $serviceAliasMap[$rawService] ?? (in_array($rawService, $allowedServices, true) ? $rawService : '');

        $rawTopic = trim($request->string('topik')->toString());
        $selectedTopic = in_array($rawTopic, $allowedTopics, true)
            ? $rawTopic
            : ($selectedService === 'custom-development' ? 'konsultasi-bisnis' : 'pertanyaan-produk');

        $rawCategory = trim(strip_tags($request->string('category', $request->string('produk')->toString())->toString()));
        $matchedCategory = $categories->first(function (array $cat) use ($rawCategory): bool {
            return strcasecmp($cat['slug'], $rawCategory) === 0
                || strcasecmp($cat['name'], $rawCategory) === 0;
        });

        $selectedProduct = $matchedCategory['name'] ?? Str::limit($rawCategory, 120, '');

        $rawProject = trim(strip_tags($request->string('proyek', $request->string('project')->toString())->toString()));
        if ($rawProject === '' && $rawCategory !== '' && $matchedCategory === null && strcasecmp($rawCategory, 'Pengembangan Sistem Kustom') !== 0) {
            $rawProject = $rawCategory;
            $selectedProduct = '';
        }
        $selectedProjectTitle = Str::limit($rawProject, 160, '');

        $sourceParts = array_filter([
            $selectedService !== '' ? 'service:'.$selectedService : null,
            $selectedProduct !== '' ? 'category:'.Str::slug($selectedProduct) : null,
            $selectedProjectTitle !== '' ? 'project:'.Str::slug($selectedProjectTitle) : null,
        ]);
        $sourceContext = Str::limit(implode('|', $sourceParts), 120, '');

        return view('pages.contact', [
            'categories' => $categories,
            'selectedTopic' => $selectedTopic,
            'selectedService' => $selectedService,
            'selectedProduct' => $selectedProduct,
            'selectedProjectTitle' => $selectedProjectTitle,
            'sourceContext' => $sourceContext,
        ]);
    }

    public function store(StoreContactInquiryRequest $request): RedirectResponse
    {
        $validated = collect($request->validated())
            ->except(['website_confirm'])
            ->all();

        $duplicate = ContactInquiry::query()
            ->where('email', $validated['email'])
            ->where('message', $validated['message'])
            ->where('created_at', '>=', now()->subMinutes(2))
            ->exists();

        if (! $duplicate) {
            ContactInquiry::create($validated);
        }

        return redirect(route('contact.index').'#konsultasi')
            ->with(
                'contact_success',
                'Terima kasih. Permintaan konsultasi Anda telah diterima oleh GUNOVA DIGITAL.'
            );
    }
}
