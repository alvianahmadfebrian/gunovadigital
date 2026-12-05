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
            'message' => 'pendek',
        ]);
        $invalid->assertSessionHasErrors(['name', 'email', 'topic', 'message']);

        $valid = $this->post(route('contact.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@contohbisnis.id',
            'whatsapp' => '081234567890',
            'company' => 'CV Sinar Maju',
            'topic' => 'konsultasi-bisnis',
            'product_interest' => 'Bisnis & Perusahaan',
            'message' => 'Kami membutuhkan sistem informasi operasional untuk perusahaan kami.',
        ]);

        $valid->assertRedirect(route('contact.index'));
        $valid->assertSessionHas('contact_success');

        $this->assertDatabaseHas(ContactInquiry::class, [
            'email' => 'budi@contohbisnis.id',
            'topic' => 'konsultasi-bisnis',
            'product_interest' => 'Bisnis & Perusahaan',
        ]);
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
        $contact->assertSee('href="'.route('home').'#kontak"', false);
        $contact->assertSee('data-nav-active="true"', false);
        $contact->assertDontSee('Keranjang pemesanan');
        $contact->assertDontSee('/produk"');
    }
}
