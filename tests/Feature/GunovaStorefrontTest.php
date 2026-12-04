<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
use App\Models\OrderRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class GunovaStorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_brand_sections_and_official_logo(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('id="gunova-splash-screen"', false);
        $response->assertSee('gunova_splash_seen', false);
        $response->assertSee('/images/gunova-logo.png', false);

        $response->assertInertia(fn (Assert $page) => $page
            ->component('home', false)
            ->where('brandName', 'GUNOVA DIGITAL')
            ->where('cartCount', 0)
            ->has('categories', 5)
            ->has('featuredProducts', 4)
            ->where('spotlightProduct.slug', 'kasirflow-pos')
            ->where('spotlightProduct.demo_url', route('products.demo', 'kasirflow-pos'))
            ->where('routes.productsIndex', route('products.index'))
        );
    }

    public function test_catalog_supports_search_category_price_and_empty_state(): void
    {
        $allResponse = $this->get(route('products.index'));
        $allResponse->assertOk();
        $allResponse->assertSee('KasirFlow POS');
        $allResponse->assertSee('CorporateGrid Web Template');

        $filteredResponse = $this->get(route('products.index', [
            'kategori' => 'source-code',
            'harga' => 'under-750k',
        ]));
        $filteredResponse->assertOk();
        $filteredResponse->assertSee('Gunova Admin Kit');
        $filteredResponse->assertDontSee('KasirFlow POS');

        $emptyResponse = $this->get(route('products.index', [
            'q' => 'produk-tidak-mungkin-ada-xyz',
        ]));
        $emptyResponse->assertOk();
        $emptyResponse->assertSee('Produk Tidak Ditemukan');
    }

    public function test_product_detail_and_demo_pages_render_and_return_404_for_unknown_slug(): void
    {
        $detail = $this->get(route('products.show', 'kasirflow-pos'));
        $detail->assertOk();
        $detail->assertSee('KasirFlow POS');
        $detail->assertSee('Persyaratan Sistem');
        $detail->assertSee('File yang Diperoleh Pelanggan');

        $demo = $this->get(route('products.demo', 'kasirflow-pos'));
        $demo->assertOk();
        $demo->assertSee('Mode Simulasi Demo');
        $demo->assertSee('Struk Transaksi Aktif');

        $this->get(route('products.show', 'slug-tidak-ada'))->assertNotFound();
    }

    public function test_about_and_legal_pages_render_successfully(): void
    {
        $this->get(route('about'))->assertOk()->assertSee('Pendekatan Pengembangan Produk');
        $this->get(route('legal.privacy'))->assertOk()->assertSee('Kebijakan Privasi');
        $this->get(route('legal.terms'))->assertOk()->assertSee('Syarat dan Ketentuan');
        $this->get(route('legal.license'))->assertOk()->assertSee('Informasi Lisensi Produk');
    }

    public function test_contact_form_validates_input_and_persists_inquiry(): void
    {
        $invalid = $this->post(route('contact.store'), [
            'name' => 'A',
            'email' => 'bukan-email',
            'topic' => 'tidak-valid',
            'message' => 'pendek',
        ]);
        $invalid->assertSessionHasErrors(['name', 'email', 'topic', 'message']);

        $valid = $this->post(route('contact.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@contohbisnis.id',
            'whatsapp' => '081234567890',
            'company' => 'CV Sinar Maju',
            'topic' => 'konsultasi-bisnis',
            'product_interest' => 'KasirFlow POS',
            'message' => 'Kami membutuhkan sistem kasir untuk dua gerai ritel di Surabaya.',
        ]);

        $valid->assertRedirect(route('contact.index'));
        $valid->assertSessionHas('contact_success');

        $this->assertDatabaseHas(ContactInquiry::class, [
            'email' => 'budi@contohbisnis.id',
            'topic' => 'konsultasi-bisnis',
            'product_interest' => 'KasirFlow POS',
        ]);
    }

    public function test_cart_add_remove_and_simulated_checkout_flow(): void
    {
        $addResponse = $this->post(route('cart.add'), [
            'slug' => 'kasirflow-pos',
            'license' => 'extended',
            'redirect_to' => 'cart',
        ]);
        $addResponse->assertRedirect(route('cart.index'));

        $cartPage = $this->get(route('cart.index'));
        $cartPage->assertOk();
        $cartPage->assertSee('KasirFlow POS');
        $cartPage->assertSee('Rp 2.890.000');

        $checkoutResponse = $this->post(route('checkout.store'), [
            'customer_name' => 'Rina Kartika',
            'customer_email' => 'rina@tokokita.id',
            'customer_whatsapp' => '081298765432',
            'business_name' => 'Toko Kita Mandiri',
            'notes' => 'Mohon panduan instalasi awal.',
        ]);

        $order = OrderRequest::first();
        $this->assertNotNull($order);
        $this->assertSame(2890000, $order->total_amount);
        $checkoutResponse->assertRedirect(route('checkout.success', ['referenceCode' => $order->reference_code]));

        $this->get(route('checkout.success', ['referenceCode' => $order->reference_code]))
            ->assertOk()
            ->assertSee($order->reference_code)
            ->assertSee('Rina Kartika');

        $this->post(route('cart.add'), [
            'slug' => 'corporategrid-template',
            'license' => 'standard',
            'redirect_to' => 'cart',
        ])->assertRedirect(route('cart.index'));

        $this->delete(route('cart.remove', 'corporategrid-template:standard'))
            ->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))->assertSee('Keranjang Pemesanan Kosong');
    }

    public function test_floating_navbar_tracks_active_route_and_cart_badge(): void
    {
        $catalog = $this->get(route('products.index'));
        $catalog->assertOk();
        $catalog->assertSee('id="gunova-navbar"', false);
        $catalog->assertSee('id="gunova-navbar-bar"', false);
        $catalog->assertSee('Keranjang pemesanan (0 item)', false);
        $catalog->assertSee('href="'.route('products.index').'"', false);
        $catalog->assertSee('data-nav-active="true"', false);

        $this->post(route('cart.add'), [
            'slug' => 'kasirflow-pos',
            'license' => 'standard',
            'redirect_to' => 'back',
        ]);

        $about = $this->get(route('about'));
        $about->assertOk();
        $about->assertSee('Keranjang pemesanan (1 item)', false);
    }
}
