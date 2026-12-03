<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\OrderRequest;
use App\Services\ProductCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CartController extends Controller
{
    private const SESSION_KEY = 'gunova_cart';

    public function __construct(public ProductCatalog $catalog) {}

    public function index(Request $request): View
    {
        $cartItems = $this->resolveCartItems($request);
        $totalAmount = collect($cartItems)->sum('price');

        return view('pages.cart', [
            'cartItems' => $cartItems,
            'totalAmount' => $totalAmount,
        ]);
    }

    public function add(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'slug' => ['required', 'string'],
            'license' => ['nullable', 'string', 'in:standard,extended'],
            'redirect_to' => ['nullable', 'string', 'in:cart,back'],
        ]);

        $product = $this->catalog->findBySlug($validated['slug']);

        if ($product === null) {
            abort(404);
        }

        $license = $validated['license'] ?? 'standard';

        if ($license === 'extended' && empty($product['extended_price'])) {
            $license = 'standard';
        }

        $itemKey = $product['slug'].':'.$license;
        $cart = $request->session()->get(self::SESSION_KEY, []);

        $cart[$itemKey] = [
            'key' => $itemKey,
            'slug' => $product['slug'],
            'license' => $license,
        ];

        $request->session()->put(self::SESSION_KEY, $cart);

        $resolvedItems = $this->resolveCartItems($request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $product['name'].' ditambahkan ke keranjang.',
                'cart_count' => count($resolvedItems),
                'total_amount' => collect($resolvedItems)->sum('price'),
            ]);
        }

        if (($validated['redirect_to'] ?? 'back') === 'cart') {
            return redirect()
                ->route('cart.index')
                ->with('status', $product['name'].' ditambahkan ke keranjang pemesanan.');
        }

        return back()->with('status', $product['name'].' ditambahkan ke keranjang.');
    }

    public function remove(Request $request, string $itemKey): RedirectResponse
    {
        $cart = $request->session()->get(self::SESSION_KEY, []);

        if (isset($cart[$itemKey])) {
            unset($cart[$itemKey]);
            $request->session()->put(self::SESSION_KEY, $cart);
        }

        return redirect()
            ->route('cart.index')
            ->with('status', 'Item dihapus dari keranjang.');
    }

    public function checkout(StoreOrderRequest $request): RedirectResponse
    {
        $cartItems = $this->resolveCartItems($request);

        if (count($cartItems) === 0) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['cart' => 'Keranjang Anda masih kosong. Pilih produk terlebih dahulu sebelum melanjutkan pemesanan.']);
        }

        $validated = $request->validated();
        $totalAmount = (int) collect($cartItems)->sum('price');
        $referenceCode = 'GNV-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));

        OrderRequest::create([
            'reference_code' => $referenceCode,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_whatsapp' => $validated['customer_whatsapp'],
            'business_name' => $validated['business_name'] ?? null,
            'items' => collect($cartItems)->map(fn (array $item): array => [
                'slug' => $item['slug'],
                'name' => $item['name'],
                'category_name' => $item['category_name'],
                'license' => $item['license'],
                'license_label' => $item['license_label'],
                'price' => $item['price'],
            ])->values()->all(),
            'total_amount' => $totalAmount,
            'notes' => $validated['notes'] ?? null,
            'status' => 'simulated_pending',
        ]);

        $request->session()->forget(self::SESSION_KEY);

        return redirect()->route('checkout.success', ['referenceCode' => $referenceCode]);
    }

    public function success(string $referenceCode): View
    {
        $order = OrderRequest::where('reference_code', $referenceCode)->firstOrFail();

        return view('pages.checkout-success', [
            'order' => $order,
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function resolveCartItems(Request $request): array
    {
        $rawCart = $request->session()->get(self::SESSION_KEY, []);
        $licenses = config('gunova.licenses', []);
        $resolved = [];

        foreach ($rawCart as $itemKey => $entry) {
            $product = $this->catalog->findBySlug((string) ($entry['slug'] ?? ''));

            if ($product === null) {
                continue;
            }

            $license = ($entry['license'] ?? 'standard') === 'extended' && ! empty($product['extended_price'])
                ? 'extended'
                : 'standard';

            $price = $license === 'extended'
                ? (int) $product['extended_price']
                : (int) $product['price'];

            $resolved[] = [
                'key' => (string) $itemKey,
                'slug' => $product['slug'],
                'name' => $product['name'],
                'category_name' => $product['category_name'],
                'version' => $product['version'],
                'license' => $license,
                'license_label' => $licenses[$license]['label'] ?? 'Lisensi Standar',
                'price' => $price,
                'product' => $product,
            ];
        }

        return $resolved;
    }
}
