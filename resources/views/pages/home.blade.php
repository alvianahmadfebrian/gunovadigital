@extends('layouts.app')

@section('title', 'GUNOVA DIGITAL — Produk Digital untuk Kebutuhan Bisnis Anda')
@section('meta_description', 'GUNOVA DIGITAL mengembangkan aplikasi berbasis web, sistem kasir POS, manajemen inventaris, sistem informasi bisnis, dashboard admin, dan source code siap pakai.')

@section('content')
    @php
        use App\Services\ProductCatalog;
    @endphp

    {{-- 1. HERO SECTION (Asymmetric 5/7 Split with Interactive Fluid Gradient Background) --}}
    <section id="hero-section" class="relative bg-[#F8FAFF] border-b border-border-hairline overflow-hidden">
        <x-hero-fluid-background />

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-18 lg:py-22">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                {{-- Left Column: Primary Copy & Actions --}}
                <div class="lg:col-span-5 space-y-6">
                    <div class="inline-flex items-center gap-2.5 px-3 py-1 bg-white/90 border border-navy/12 text-xs font-semibold uppercase tracking-wider text-navy rounded-xs shadow-[0_2px_10px_rgba(6,17,45,0.04)]">
                        <span class="w-2 h-2 bg-blue-electric" aria-hidden="true"></span>
                        <span>Studio Produk &amp; Solusi Digital</span>
                    </div>

                    <h1 class="font-display text-3xl sm:text-4xl lg:text-[2.65rem] font-bold text-navy leading-[1.14]">
                        Produk Digital untuk Kebutuhan Bisnis Anda.
                    </h1>

                    <p class="text-base text-slate-dark leading-relaxed">
                        GUNOVA DIGITAL mengembangkan aplikasi berbasis web, sistem informasi, dashboard administrasi, dan berbagai solusi perangkat lunak yang membantu operasional bisnis berjalan lebih praktis, efisien, dan terorganisir.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a
                            href="{{ route('products.index') }}"
                            class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white bg-blue-electric hover:bg-blue-electric-hover rounded-xs shadow-[0_8px_20px_-6px_rgba(0,123,255,0.45)]"
                        >
                            Jelajahi Produk
                        </a>
                        @if ($spotlightProduct)
                            <a
                                href="{{ route('products.demo', $spotlightProduct['slug']) }}"
                                class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-navy bg-white/92 border border-navy/15 hover:border-navy hover:bg-white rounded-xs shadow-[0_4px_14px_rgba(6,17,45,0.05)]"
                            >
                                Lihat Demo
                            </a>
                        @endif
                    </div>

                    {{-- Factual Studio Scope Strip --}}
                    <div class="pt-5 border-t border-navy/10 grid grid-cols-3 gap-4 text-xs">
                        <div>
                            <span class="block font-display font-bold text-navy text-sm">Siap Pakai</span>
                            <span class="text-slate-dark">Aplikasi &amp; sistem web</span>
                        </div>
                        <div>
                            <span class="block font-display font-bold text-navy text-sm">Source Code</span>
                            <span class="text-slate-dark">Terstruktur &amp; modular</span>
                        </div>
                        <div>
                            <span class="block font-display font-bold text-navy text-sm">Dokumentasi</span>
                            <span class="text-slate-dark">Panduan Bahasa Indonesia</span>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Refined Layered Product Preview Frame --}}
                <div class="lg:col-span-7">
                    <div class="relative p-3 sm:p-4 bg-white/82 backdrop-blur-md border border-navy/12 ring-1 ring-inset ring-white/90 gunova-chamfer-tr rounded-xs shadow-[0_24px_60px_-15px_rgba(6,17,45,0.14),0_8px_24px_-8px_rgba(0,123,255,0.14)]">
                        {{-- Subtle Top Specular Accent Line --}}
                        <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-blue-electric/45 to-transparent" aria-hidden="true"></div>

                        {{-- Product Switcher Header --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                            <div class="flex items-center gap-1.5" role="tablist" aria-label="Pratinjau produk unggulan">
                                @foreach ($heroProducts as $index => $heroProduct)
                                    <button
                                        type="button"
                                        role="tab"
                                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                        data-hero-tab="{{ $heroProduct['slug'] }}"
                                        class="hero-preview-tab px-3 py-1.5 text-xs font-semibold border rounded-xs cursor-pointer {{ $index === 0 ? 'bg-navy text-white border-navy shadow-[0_2px_8px_rgba(6,17,45,0.18)]' : 'bg-white/90 text-slate-dark border-navy/12 hover:border-navy/35 hover:bg-white' }}"
                                    >
                                        {{ $heroProduct['name'] }}
                                    </button>
                                @endforeach
                            </div>

                            <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-slate-dark">
                                <span class="w-1.5 h-1.5 bg-blue-electric" aria-hidden="true"></span>
                                Pratinjau Antarmuka Produk
                            </span>
                        </div>

                        {{-- Switchable Mockup Panels --}}
                        @foreach ($heroProducts as $index => $heroProduct)
                            <div
                                data-hero-panel="{{ $heroProduct['slug'] }}"
                                class="{{ $index === 0 ? 'block' : 'hidden' }}"
                            >
                                <x-product-preview :product="$heroProduct" variant="hero" />
                                <div class="mt-3 px-1 flex flex-wrap items-center justify-between gap-3 text-xs">
                                    <div class="text-slate-dark">
                                        <span class="font-semibold text-navy">{{ $heroProduct['name'] }}</span>
                                        <span class="mx-1.5 text-border-strong">/</span>
                                        <span>{{ $heroProduct['tagline'] }}</span>
                                    </div>
                                    <a href="{{ route('products.show', $heroProduct['slug']) }}" class="font-semibold text-blue-electric hover:text-blue-electric-hover shrink-0">
                                        Detail Produk &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. KATEGORI PRODUK (Functional Navigation Strip) --}}
    <section class="bg-surface-soft border-b border-border-hairline" aria-labelledby="kategori-heading">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-5">
                <div>
                    <h2 id="kategori-heading" class="font-display text-lg font-bold text-navy">
                        Kategori Produk Digital
                    </h2>
                    <p class="text-sm text-slate">Pilih jenis solusi perangkat lunak sesuai kebutuhan operasional Anda.</p>
                </div>
                <a href="{{ route('products.index') }}" class="text-sm font-semibold text-blue-electric hover:text-blue-electric-hover shrink-0">
                    Semua Produk &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 border-t border-l border-border-hairline bg-white">
                @foreach ($categories as $category)
                    <a
                        href="{{ route('products.index', ['kategori' => $category['slug']]) }}"
                        class="group p-4 border-r border-b border-border-hairline hover:bg-surface-soft/70 flex flex-col justify-between gap-2"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-display text-sm font-bold text-navy group-hover:text-blue-electric">
                                {{ $category['name'] }}
                            </span>
                            <span class="text-xs text-slate group-hover:text-blue-electric" aria-hidden="true">&rarr;</span>
                        </div>
                        <p class="text-xs text-slate leading-relaxed">
                            {{ $category['summary'] }}
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. PRODUK UNGGULAN (2-Column Spacious Product Showcase) --}}
    <section class="bg-white py-16 sm:py-20 border-b border-border-hairline" aria-labelledby="produk-unggulan-heading">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div class="max-w-2xl">
                    <span class="text-xs font-semibold uppercase tracking-wider text-blue-deep">Katalog Pilihan</span>
                    <h2 id="produk-unggulan-heading" class="font-display text-2xl sm:text-3xl font-bold text-navy mt-1.5">
                        Produk Unggulan GUNOVA DIGITAL
                    </h2>
                    <p class="mt-2 text-sm sm:text-base text-slate-dark leading-relaxed">
                        Setiap produk dirancang dengan struktur antarmuka yang jelas, alur penggunaan praktis, dan dokumentasi teknis siap implementasi.
                    </p>
                </div>
                <a
                    href="{{ route('products.index') }}"
                    class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-navy bg-white border border-border-strong hover:border-navy rounded-xs shrink-0"
                >
                    Lihat Seluruh Katalog
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                @foreach ($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. FEATURED PRODUCT SPOTLIGHT (Midnight Navy Editorial Contrast Section) --}}
    @if ($spotlightProduct)
        <section class="bg-navy text-white py-16 sm:py-22 gunova-grid-bg-dark border-b border-white/10" aria-labelledby="spotlight-heading">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                    {{-- Large Visual Preview --}}
                    <div class="lg:col-span-7 space-y-3">
                        <div class="flex items-center justify-between text-xs text-white/60">
                            <span class="uppercase tracking-wider font-semibold text-blue-electric">Sorotan Produk Utama</span>
                            <span class="font-mono">{{ $spotlightProduct['version'] }} · Diperbarui {{ $spotlightProduct['updated_at'] }}</span>
                        </div>
                        <x-product-preview :product="$spotlightProduct" variant="spotlight" :dark="true" />
                    </div>

                    {{-- Editorial Product Specification --}}
                    <div class="lg:col-span-5 space-y-6">
                        <div>
                            <span class="inline-block px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wider bg-white/10 text-white border border-white/15 rounded-xs">
                                {{ $spotlightProduct['category_name'] }}
                            </span>
                            <h2 id="spotlight-heading" class="font-display text-2xl sm:text-3xl font-bold text-white mt-3">
                                {{ $spotlightProduct['name'] }}
                            </h2>
                            <p class="mt-2.5 text-sm sm:text-base text-white/75 leading-relaxed">
                                {{ $spotlightProduct['full_description'][0] ?? $spotlightProduct['short_description'] }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-4 border-t border-white/15 text-sm">
                            <div>
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-white/55 mb-2.5">Fitur Utama</h3>
                                <ul class="space-y-2 text-white/85">
                                    @foreach (array_slice($spotlightProduct['features'], 0, 3) as $feat)
                                        <li class="flex items-start gap-2">
                                            <span class="w-1.5 h-1.5 bg-blue-electric mt-1.5 shrink-0"></span>
                                            <span>{{ $feat['title'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div>
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-white/55 mb-2.5">Manfaat &amp; Target</h3>
                                <ul class="space-y-2 text-white/85">
                                    @foreach (array_slice($spotlightProduct['benefits'], 0, 2) as $benefit)
                                        <li class="flex items-start gap-2">
                                            <span class="w-1.5 h-1.5 bg-white/40 mt-1.5 shrink-0"></span>
                                            <span>{{ $benefit }}</span>
                                        </li>
                                    @endforeach
                                    <li class="text-xs text-white/60 pt-1">
                                        Cocok untuk: {{ implode(', ', array_slice($spotlightProduct['target_users'], 0, 2)) }}.
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="pt-5 border-t border-white/15 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <span class="block text-xs text-white/55">Lisensi Bisnis Tunggal</span>
                                <span class="font-display text-2xl font-bold text-white">
                                    {{ ProductCatalog::formatRupiah((int) $spotlightProduct['price']) }}
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2.5">
                                <a
                                    href="{{ route('products.demo', $spotlightProduct['slug']) }}"
                                    class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-white border border-white/25 hover:border-white rounded-xs"
                                >
                                    Coba Demo
                                </a>
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="slug" value="{{ $spotlightProduct['slug'] }}">
                                    <input type="hidden" name="license" value="standard">
                                    <input type="hidden" name="redirect_to" value="cart">
                                    <button
                                        type="submit"
                                        class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white bg-blue-electric hover:bg-blue-electric-hover rounded-xs cursor-pointer"
                                    >
                                        Beli Sekarang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 5. KEUNGGULAN GUNOVA DIGITAL (Asymmetric 5/7 Specification Matrix) --}}
    <section class="bg-white py-16 sm:py-20 border-b border-border-hairline" aria-labelledby="keunggulan-heading">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">
                <div class="lg:col-span-5 space-y-4">
                    <span class="text-xs font-semibold uppercase tracking-wider text-blue-deep">Standar Pengembangan</span>
                    <h2 id="keunggulan-heading" class="font-display text-2xl sm:text-3xl font-bold text-navy leading-snug">
                        Dibangun dengan Kejelasan Struktur dan Kebutuhan Operasional Nyata
                    </h2>
                    <p class="text-sm sm:text-base text-slate-dark leading-relaxed">
                        Kami memprioritaskan keandalan fungsi harian, keterbacaan kode sumber, dan kelengkapan dokumentasi agar produk dapat langsung dioperasikan oleh bisnis maupun tim teknis Anda.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('about') }}" class="text-sm font-semibold text-blue-electric hover:text-blue-electric-hover">
                            Pelajari Pendekatan Pengembangan Kami &rarr;
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7 border-t border-l border-border-hairline">
                    @php
                        $advantages = [
                            ['code' => '01', 'title' => 'Antarmuka Mudah Digunakan', 'desc' => 'Tata letak menu disusun berdasarkan alur kerja staf operasional sehingga tim baru dapat beradaptasi dengan cepat.'],
                            ['code' => '02', 'title' => 'Sesuai Alur Bisnis Nyata', 'desc' => 'Setiap modul kasir, inventaris, maupun penagihan mencerminkan proses pencatatan usaha yang berlaku di lapangan.'],
                            ['code' => '03', 'title' => 'Dokumentasi Penggunaan Lengkap', 'desc' => 'Disertai panduan instalasi, konfigurasi environment, struktur peran pengguna, dan penjelasan fitur dalam Bahasa Indonesia.'],
                            ['code' => '04', 'title' => 'Tampilan Responsif Lintas Perangkat', 'desc' => 'Antarmuka menyesuaikan ukuran layar desktop, laptop, tablet operasional, hingga ponsel dengan rapi.'],
                            ['code' => '05', 'title' => 'Kemudahan Instalasi & Modifikasi', 'desc' => 'Menggunakan tumpukan teknologi standar tanpa enkripsi kode sumber sehingga mudah di-deploy dan dikembangkan lanjut.'],
                            ['code' => '06', 'title' => 'Dukungan Teknis Sesuai Ketentuan', 'desc' => 'Tersedia layanan bantuan instalasi awal dan perbaikan bug selama periode lisensi aktif melalui kanal dukungan resmi.'],
                        ];
                    @endphp

                    <div class="grid grid-cols-1 sm:grid-cols-2">
                        @foreach ($advantages as $item)
                            <div class="p-5 sm:p-6 border-r border-b border-border-hairline">
                                <span class="font-mono text-xs font-semibold text-blue-electric">{{ $item['code'] }}</span>
                                <h3 class="font-display text-base font-bold text-navy mt-2">{{ $item['title'] }}</h3>
                                <p class="mt-1.5 text-sm text-slate-dark leading-relaxed">{{ $item['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. TENTANG GUNOVA DIGITAL --}}
    <section class="bg-surface-soft py-16 sm:py-20 border-b border-border-hairline" aria-labelledby="tentang-ringkas-heading">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                <div class="lg:col-span-7 space-y-4">
                    <span class="text-xs font-semibold uppercase tracking-wider text-blue-deep">Tentang Brand</span>
                    <h2 id="tentang-ringkas-heading" class="font-display text-2xl sm:text-3xl font-bold text-navy">
                        Studio Pengembang Perangkat Lunak Bisnis yang Terstruktur
                    </h2>
                    <p class="text-sm sm:text-base text-slate-dark leading-relaxed">
                        GUNOVA DIGITAL hadir sebagai studio pengembangan produk digital yang berfokus pada pembuatan sistem kerja, aplikasi web siap pakai, website template, dan source code berkualitas produksi. Kami percaya perangkat lunak bisnis yang baik adalah sistem yang dapat dipahami penggunanya tanpa kerumitan yang tidak perlu.
                    </p>
                    <p class="text-sm sm:text-base text-slate-dark leading-relaxed">
                        Setiap produk dirancang secara modular agar dapat digunakan langsung oleh pemilik usaha maupun dijadikan fondasi pengembangan lanjutan oleh tim developer atau agensi teknologi.
                    </p>
                    <div class="pt-2">
                        <a
                            href="{{ route('about') }}"
                            class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-navy bg-white border border-border-strong hover:border-navy rounded-xs"
                        >
                            Baca Profil GUNOVA DIGITAL
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-white border border-border-hairline p-6 rounded-xs space-y-4">
                    <h3 class="font-display text-base font-bold text-navy pb-3 border-b border-border-hairline">
                        Fokus Pengembangan Kami
                    </h3>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between gap-4 pb-2.5 border-b border-border-hairline/70">
                            <dt class="text-slate">Aplikasi Operasional</dt>
                            <dd class="font-semibold text-navy text-right">POS, Inventaris, ERP Ringkas</dd>
                        </div>
                        <div class="flex justify-between gap-4 pb-2.5 border-b border-border-hairline/70">
                            <dt class="text-slate">Aset Developer</dt>
                            <dd class="font-semibold text-navy text-right">Admin Kit &amp; Source Code</dd>
                        </div>
                        <div class="flex justify-between gap-4 pb-2.5 border-b border-border-hairline/70">
                            <dt class="text-slate">Tampilan Perusahaan</dt>
                            <dd class="font-semibold text-navy text-right">Website Template B2B</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate">Teknologi Inti</dt>
                            <dd class="font-semibold text-navy text-right">Laravel, PHP, Tailwind CSS</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. CALL TO ACTION --}}
    <section class="bg-white py-16 sm:py-20" aria-labelledby="cta-heading">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="border border-border-hairline border-l-4 border-l-blue-electric bg-surface-soft/60 p-8 sm:p-10 lg:p-12 flex flex-col lg:flex-row lg:items-center justify-between gap-8 rounded-xs">
                <div class="max-w-2xl space-y-2.5">
                    <h2 id="cta-heading" class="font-display text-2xl sm:text-3xl font-bold text-navy">
                        Siap Memilih Solusi Digital untuk Usaha Anda?
                    </h2>
                    <p class="text-sm sm:text-base text-slate-dark leading-relaxed">
                        Telusuri katalog produk kami untuk melihat spesifikasi lengkap, coba mode demo interaktif, atau diskusikan kebutuhan penyesuaian sistem bersama tim GUNOVA DIGITAL.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a
                        href="{{ route('products.index') }}"
                        class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white bg-navy hover:bg-blue-deep rounded-xs"
                    >
                        Jelajahi Katalog
                    </a>
                    <a
                        href="{{ route('contact.index') }}"
                        class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white bg-blue-electric hover:bg-blue-electric-hover rounded-xs"
                    >
                        Hubungi Tim Kami
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
