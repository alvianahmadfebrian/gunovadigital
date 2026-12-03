@extends('layouts.app')

@section('title', 'Katalog Produk Digital — GUNOVA DIGITAL')
@section('meta_description', 'Telusuri katalog produk digital GUNOVA DIGITAL: sistem kasir POS, manajemen inventaris, sistem informasi bisnis, website template, dan source code.')

@section('content')
    {{-- Page Header --}}
    <section class="bg-surface-soft border-b border-border-hairline">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
            <div class="max-w-3xl space-y-3">
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-blue-deep">
                    <span class="w-2 h-2 bg-blue-electric"></span>
                    <span>Katalog Produk</span>
                </div>
                <h1 class="font-display text-3xl sm:text-4xl font-bold text-navy">
                    Katalog Produk Digital GUNOVA DIGITAL
                </h1>
                <p class="text-sm sm:text-base text-slate-dark leading-relaxed">
                    Temukan aplikasi web siap pakai, sistem informasi operasional, dashboard admin, website template, dan source code yang dapat disesuaikan dengan alur bisnis Anda.
                </p>
            </div>
        </div>
    </section>

    {{-- Filter & Search Controls --}}
    <section class="bg-white border-b border-border-hairline">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <form id="catalog-filter-form" action="{{ route('products.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    {{-- Search Input --}}
                    <div class="md:col-span-5">
                        <label for="catalog-search" class="sr-only">Cari produk</label>
                        <div class="relative">
                            <input
                                id="catalog-search"
                                type="search"
                                name="q"
                                value="{{ $filters['q'] }}"
                                placeholder="Cari nama produk, fitur, atau teknologi (mis. POS, Laravel)..."
                                class="w-full px-3.5 py-2.5 text-sm bg-white border border-border-strong focus:border-blue-electric focus:outline-none rounded-xs text-navy placeholder:text-slate"
                            >
                        </div>
                    </div>

                    {{-- Category Select --}}
                    <div class="md:col-span-3">
                        <label for="catalog-category" class="sr-only">Filter kategori</label>
                        <select
                            id="catalog-category"
                            name="kategori"
                            class="w-full px-3.5 py-2.5 text-sm bg-white border border-border-strong focus:border-blue-electric focus:outline-none rounded-xs text-navy"
                        >
                            <option value="semua" @selected($filters['kategori'] === 'semua')>Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category['slug'] }}" @selected($filters['kategori'] === $category['slug'])>
                                    {{ $category['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Price Range Select --}}
                    <div class="md:col-span-2">
                        <label for="catalog-price" class="sr-only">Filter rentang harga</label>
                        <select
                            id="catalog-price"
                            name="harga"
                            class="w-full px-3.5 py-2.5 text-sm bg-white border border-border-strong focus:border-blue-electric focus:outline-none rounded-xs text-navy"
                        >
                            <option value="semua" @selected($filters['harga'] === 'semua')>Semua Harga</option>
                            <option value="under-750k" @selected($filters['harga'] === 'under-750k')>Di bawah Rp 750 rb</option>
                            <option value="750k-1500k" @selected($filters['harga'] === '750k-1500k')>Rp 750 rb – 1,5 jt</option>
                            <option value="above-1500k" @selected($filters['harga'] === 'above-1500k')>Di atas Rp 1,5 jt</option>
                        </select>
                    </div>

                    {{-- Sort Select --}}
                    <div class="md:col-span-2">
                        <label for="catalog-sort" class="sr-only">Urutkan produk</label>
                        <select
                            id="catalog-sort"
                            name="urutan"
                            class="w-full px-3.5 py-2.5 text-sm bg-white border border-border-strong focus:border-blue-electric focus:outline-none rounded-xs text-navy"
                        >
                            <option value="unggulan" @selected($filters['urutan'] === 'unggulan')>Urutan: Unggulan</option>
                            <option value="harga-terendah" @selected($filters['urutan'] === 'harga-terendah')>Harga Terendah</option>
                            <option value="harga-tertinggi" @selected($filters['urutan'] === 'harga-tertinggi')>Harga Tertinggi</option>
                            <option value="nama-az" @selected($filters['urutan'] === 'nama-az')>Nama (A–Z)</option>
                        </select>
                    </div>
                </div>

                {{-- Category Quick Tabs & Submit --}}
                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <a
                            href="{{ route('products.index', array_filter(['q' => $filters['q'], 'harga' => $filters['harga'] !== 'semua' ? $filters['harga'] : null, 'urutan' => $filters['urutan'] !== 'unggulan' ? $filters['urutan'] : null])) }}"
                            class="px-3 py-1.5 text-xs font-semibold border rounded-xs {{ $filters['kategori'] === 'semua' ? 'bg-navy text-white border-navy' : 'bg-surface-soft text-slate-dark border-border-hairline hover:border-navy/40' }}"
                        >
                            Semua ({{ $totalCatalogCount }})
                        </a>
                        @foreach ($categories as $category)
                            <a
                                href="{{ route('products.index', array_filter(['kategori' => $category['slug'], 'q' => $filters['q'], 'harga' => $filters['harga'] !== 'semua' ? $filters['harga'] : null, 'urutan' => $filters['urutan'] !== 'unggulan' ? $filters['urutan'] : null])) }}"
                                class="px-3 py-1.5 text-xs font-semibold border rounded-xs {{ $filters['kategori'] === $category['slug'] ? 'bg-navy text-white border-navy' : 'bg-surface-soft text-slate-dark border-border-hairline hover:border-navy/40' }}"
                            >
                                {{ $category['name'] }}
                            </a>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-2">
                        @if ($filters['q'] !== '' || $filters['kategori'] !== 'semua' || $filters['harga'] !== 'semua' || $filters['urutan'] !== 'unggulan')
                            <a href="{{ route('products.index') }}" class="px-3 py-1.5 text-xs font-semibold text-slate-dark hover:text-navy underline underline-offset-4">
                                Reset Filter
                            </a>
                        @endif
                        <button
                            type="submit"
                            id="catalog-submit-btn"
                            class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-blue-electric hover:bg-blue-electric-hover rounded-xs cursor-pointer"
                        >
                            <span>Terapkan Filter</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    {{-- Catalog Results Grid --}}
    <section class="bg-white py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-4 mb-6 text-sm text-slate-dark">
                <p>
                    Menampilkan <strong class="text-navy">{{ $products->count() }}</strong> dari {{ $totalCatalogCount }} produk digital
                    @if ($filters['q'] !== '')
                        untuk kata kunci <strong class="text-navy">"{{ $filters['q'] }}"</strong>
                    @endif
                </p>
                <span id="catalog-loading-indicator" class="hidden text-xs font-medium text-blue-electric">
                    Memperbarui daftar produk...
                </span>
            </div>

            @if ($products->isEmpty())
                {{-- Empty State --}}
                <div class="border border-border-hairline bg-surface-soft p-10 sm:p-14 text-center max-w-2xl mx-auto rounded-xs">
                    <div class="inline-flex items-center justify-center w-10 h-10 bg-white border border-border-hairline text-navy mb-4">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="square" d="M20 20l-3.5-3.5" />
                        </svg>
                    </div>
                    <h2 class="font-display text-xl font-bold text-navy">Produk Tidak Ditemukan</h2>
                    <p class="mt-2 text-sm text-slate-dark leading-relaxed">
                        Belum ada produk yang sesuai dengan kombinasi pencarian atau filter harga saat ini. Anda dapat mengatur ulang filter atau menghubungi kami untuk kebutuhan sistem khusus.
                    </p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('products.index') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-navy hover:bg-blue-deep rounded-xs">
                            Tampilkan Semua Produk
                        </a>
                        <a href="{{ route('contact.index', ['topik' => 'konsultasi-bisnis']) }}" class="px-5 py-2.5 text-sm font-semibold text-navy bg-white border border-border-strong hover:border-navy rounded-xs">
                            Konsultasi Kebutuhan
                        </a>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
