<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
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
            ->has('categories', 10)
            ->has('portfolioProjects', 6)
            ->where('portfolioProjects.0.title', 'Proats Music Center - Catalog Store')
            ->where('portfolioProjects.0.external_url', 'https://catalog.proatsmusiccenter.com/')
            ->where('portfolioProjects.2.title', 'E-Voters.id')
            ->where('portfolioProjects.2.external_url', 'https://e-voters.id/')
            ->where('portfolioProjects.3.status', 'Konsep Produk')
            ->where('portfolioProjects.3.external_url', null)
            ->where('routes.contactIndex', route('contact.index'))
            ->missing('productsIndex')
            ->missing('cartCount')
            ->missing('routes.about')
            ->missing('routes.portfolioIndex')
            ->missing('routes.productsIndex')
            ->missing('routes.cartIndex')
        );
    }

    public function test_removed_pages_catalog_demo_and_cart_routes_return_not_found(): void
    {
        $this->get('/tentang-kami')->assertNotFound();
        $this->get('/portofolio')->assertNotFound();
        $this->get('/produk')->assertNotFound();
        $this->get('/produk/kasirflow-pos')->assertNotFound();
        $this->get('/demo/kasirflow-pos')->assertNotFound();
        $this->get('/keranjang')->assertNotFound();
        $this->post('/keranjang/tambah', ['slug' => 'kasirflow-pos'])->assertNotFound();
        $this->post('/checkout')->assertNotFound();
    }

    public function test_legal_pages_render_successfully(): void
    {
        $this->get(route('legal.privacy'))->assertOk()->assertSee('Kebijakan Privasi');
        $this->get(route('legal.terms'))->assertOk()->assertSee('Syarat dan Ketentuan');
        $this->get(route('legal.license'))->assertOk()->assertSee('Informasi Lisensi Produk');
    }

    public function test_contact_form_validates_input_and_persists_inquiry(): void
    {
        $this->get(route('contact.index', ['topik' => 'konsultasi-bisnis', 'produk' => 'Bisnis & Perusahaan']))
            ->assertOk()
            ->assertSee('Bisnis &amp; Perusahaan', false);

        $invalid = $this->post(route('contact.store'), [
            'name' => 'A',
            'email' => 'bukan-email',
            'topic' => 'tidak-valid',
            'service_type' => 'paket-ilegal',
            'reference_url' => 'javascript:alert(1)',
            'message' => 'pendek',
        ]);
        $invalid->assertRedirect(route('contact.index').'#konsultasi');
        $invalid->assertSessionHasErrors([
            'name',
            'email',
            'topic',
            'service_type',
            'reference_url',
            'message',
        ]);

        $honeypot = $this->post(route('contact.store'), [
            'website_confirm' => 'https://spam-bot.invalid',
            'name' => 'Bot Spam',
            'email' => 'bot@spam.invalid',
            'topic' => 'konsultasi-bisnis',
            'message' => 'Pesan otomatis yang harus ditolak honeypot.',
        ]);
        $honeypot->assertSessionHasErrors(['website_confirm']);

        $payload = [
            'name' => 'Budi Santoso',
            'email' => 'budi@contohbisnis.id',
            'whatsapp' => '081234567890',
            'company' => 'CV Sinar Maju',
            'topic' => 'konsultasi-bisnis',
            'service_type' => 'custom-development',
            'product_interest' => 'Bisnis & Perusahaan',
            'project_title' => 'Sistem Manajemen Gudang Terpadu',
            'reference_url' => 'https://contoh-referensi.id',
            'timeline' => '1-3-bulan',
            'preferred_contact_time' => 'pagi',
            'source_context' => 'service:custom-development|category:bisnis-perusahaan',
            'message' => 'Kami membutuhkan sistem informasi operasional untuk perusahaan kami.',
        ];

        $valid = $this->post(route('contact.store'), $payload);

        $valid->assertRedirect(route('contact.index').'#konsultasi');
        $valid->assertSessionHas('contact_success');

        $this->assertDatabaseHas(ContactInquiry::class, [
            'email' => 'budi@contohbisnis.id',
            'topic' => 'konsultasi-bisnis',
            'service_type' => 'custom-development',
            'product_interest' => 'Bisnis & Perusahaan',
            'project_title' => 'Sistem Manajemen Gudang Terpadu',
            'timeline' => '1-3-bulan',
            'preferred_contact_time' => 'pagi',
        ]);

        // Duplicate submission within short window should not insert a duplicate row
        $duplicate = $this->post(route('contact.store'), $payload);
        $duplicate->assertRedirect(route('contact.index').'#konsultasi');
        $this->assertSame(1, ContactInquiry::where('email', 'budi@contohbisnis.id')->count());
    }

    public function test_contact_page_prefills_service_category_and_project_from_url_parameters(): void
    {
        $response = $this->get(route('contact.index', [
            'service' => 'ready-to-use',
            'category' => 'website-web-development',
            'proyek' => 'E-Voters.id',
        ]));

        $response->assertOk();
        $response->assertSee('<option value="ready-to-use" selected', false);
        $response->assertSee('Website &amp; Web Development', false);
        $response->assertSee('value="E-Voters.id"', false);
    }

    public function test_contact_form_enforces_rate_limiting(): void
    {
        for ($i = 0; $i < 8; $i++) {
            $this->post(route('contact.store'), [
                'name' => 'Penguji Rate Limit',
                'email' => "uji{$i}@contohbisnis.id",
                'topic' => 'pertanyaan-produk',
                'message' => "Pesan konsultasi percobaan nomor {$i} untuk validasi batas laju.",
            ])->assertRedirect(route('contact.index').'#konsultasi');
        }

        $throttled = $this->post(route('contact.store'), [
            'name' => 'Penguji Rate Limit',
            'email' => 'uji9@contohbisnis.id',
            'topic' => 'pertanyaan-produk',
            'message' => 'Permintaan kesembilan harus dibatasi oleh rate limiter.',
        ]);

        $throttled->assertRedirect(route('contact.index').'#konsultasi');
        $throttled->assertSessionHasErrors(['rate_limit']);
    }

    public function test_navbar_tracks_active_route_and_links_to_home_sections(): void
    {
        $contact = $this->get(route('contact.index'));
        $contact->assertOk();
        $contact->assertSee('id="gunova-navbar"', false);
        $contact->assertSee('id="gunova-navbar-bar"', false);
        $contact->assertSee('href="'.route('home').'#hero-section"', false);
        $contact->assertSee('href="'.route('home').'#kategori-produk"', false);
        $contact->assertSee('href="'.route('home').'#portofolio-proyek"', false);
        $contact->assertSee('href="'.route('home').'#tentang-kami"', false);
        $contact->assertSee('href="'.route('contact.index').'"', false);
        $contact->assertSee('href="'.route('contact.index', ['topik' => 'konsultasi-bisnis']).'#konsultasi"', false);
        $contact->assertSee('gunovadigital@gmail.com', false);
        $contact->assertSee('+62 889-0712-8113', false);
        $contact->assertSee('https://www.instagram.com/gunovadigital?bqrl=aXphZ2hwaDdyZTUw', false);
        $contact->assertSee('https://www.facebook.com/share/1bGCotmzDe/', false);
        $contact->assertSee('https://www.tiktok.com/@gunovadigital', false);
        $contact->assertDontSee('Media Sosial');
        $contact->assertSee('data-nav-active="true"', false);
        $contact->assertDontSee('Keranjang pemesanan');
        $contact->assertDontSee('/produk"');
    }
}
