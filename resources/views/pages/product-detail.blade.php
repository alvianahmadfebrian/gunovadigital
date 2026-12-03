@extends('layouts.app')

@section('title', $product['name'].' — '.$product['category_name'].' | GUNOVA DIGITAL')
@section('meta_description', $product['short_description'])

@section('content')
    @php
        use App\Services\ProductCatalog;
        $slides = $product['preview_images'] ?? [];
        $hasExtended = ! empty($product['extended_price']);
    @endphp

    {{-- Breadcrumb --}}
    <div class="bg-surface-soft border-b border-border-hairline">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate">
                <a href="{{ route('home') }}" class="hover:text-navy">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('products.index') }}" class="hover:text-navy">Produk</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('products.index', ['kategori' => $product['category_slug']]) }}" class="hover:text-navy">{{ $product['category_name'] }}</a>
                <span aria-hidden="true">/</span>
                <span class="text-navy font-semibold">{{ $product['name'] }}</span>
            </nav>
        </div>
    </div>

    {{-- Main Product Overview & Purchase Panel --}}
    <section class="bg-white py-10 sm:py-14 border-b border-border-hairline">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                {{-- Left Column: Screenshot Gallery & Specifications --}}
                <div class="lg:col-span-7 space-y-10">
                    {{-- Gallery Frame --}}
                    <div class="space-y-3">
                        @foreach ($slides as $index => $slide)
                            <div
                                data-gallery-panel="{{ $slide['key'] }}"
                                class="{{ $index === 0 ? 'block' : 'hidden' }}"
                            >
                                <x-product-preview :product="$product" :slide="$slide" variant="gallery" />
                                <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-dark">
                                    <span class="font-semibold text-navy">{{ $slide['title'] }}</span>
                                    <span>{{ $slide['caption'] }}</span>
                                </div>
                            </div>
                        @endforeach

                        @if (count($slides) > 1)
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 pt-2">
                                @foreach ($slides as $index => $slide)
                                    <button
                                        type="button"
                                        data-gallery-tab="{{ $slide['key'] }}"
                                        class="gallery-thumb-btn text-left p-3 border rounded-xs cursor-pointer {{ $index === 0 ? 'border-blue-electric bg-blue-electric/5 text-navy' : 'border-border-hairline bg-surface-soft/50 text-slate-dark hover:border-navy/40' }}"
                                    >
                                        <span class="block text-[10px] font-mono uppercase text-slate">Tampilan 0{{ $index + 1 }}</span>
                                        <span class="block text-xs font-semibold mt-0.5 truncate">{{ $slide['title'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Full Description --}}
                    <div class="pt-6 border-t border-border-hairline space-y-4">
                        <h2 class="font-display text-xl font-bold text-navy">Deskripsi Produk</h2>
                        <div class="space-y-3 text-sm sm:text-base text-slate-dark leading-relaxed">
                            @foreach ($product['full_description'] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>

                    {{-- Main Features --}}
                    <div class="pt-6 border-t border-border-hairline space-y-4">
                        <h2 class="font-display text-xl font-bold text-navy">Fitur Utama</h2>
                        <div class="border-t border-l border-border-hairline grid grid-cols-1 sm:grid-cols-2">
                            @foreach ($product['features'] as $feature)
                                <div class="p-4 sm:p-5 border-r border-b border-border-hairline">
                                    <h3 class="font-display text-sm font-bold text-navy">{{ $feature['title'] }}</h3>
                                    <p class="mt-1.5 text-sm text-slate-dark leading-relaxed">{{ $feature['detail'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Benefits & Target Users --}}
                    <div class="pt-6 border-t border-border-hairline grid grid-cols-1 sm:grid-cols-2 gap-8">
                        <div class="space-y-3">
                            <h2 class="font-display text-lg font-bold text-navy">Manfaat Produk</h2>
                            <ul class="space-y-2.5 text-sm text-slate-dark">
                                @foreach ($product['benefits'] as $benefit)
                                    <li class="flex items-start gap-2.5">
                                        <span class="w-1.5 h-1.5 bg-blue-electric mt-2 shrink-0"></span>
                                        <span class="leading-relaxed">{{ $benefit }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="space-y-3">
                            <h2 class="font-display text-lg font-bold text-navy">Target Pengguna</h2>
                            <ul class="space-y-2.5 text-sm text-slate-dark">
                                @foreach ($product['target_users'] as $target)
                                    <li class="flex items-start gap-2.5">
                                        <span class="w-1.5 h-1.5 bg-navy mt-2 shrink-0"></span>
                                        <span class="leading-relaxed">{{ $target }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    {{-- Technical Specs, Files & Documentation --}}
                    <div class="pt-6 border-t border-border-hairline space-y-6">
                        <h2 class="font-display text-xl font-bold text-navy">Spesifikasi Teknis &amp; Paket File</h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="p-5 bg-surface-soft border border-border-hairline rounded-xs space-y-3">
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-blue-deep">Teknologi yang Digunakan</h3>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($product['tech_stack'] as $tech)
                                        <span class="px-2.5 py-1 text-xs font-mono font-medium bg-white border border-border-hairline text-navy rounded-xs">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>

                                <h3 class="text-xs font-semibold uppercase tracking-wider text-blue-deep pt-3">Persyaratan Sistem</h3>
                                <ul class="space-y-1.5 text-xs text-slate-dark leading-relaxed">
                                    @foreach ($product['system_requirements'] as $req)
                                        <li>• {{ $req }}</li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="p-5 bg-surface-soft border border-border-hairline rounded-xs space-y-3">
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-blue-deep">File yang Diperoleh Pelanggan</h3>
                                <ul class="space-y-1.5 text-xs text-slate-dark leading-relaxed">
                                    @foreach ($product['included_files'] as $file)
                                        <li>• {{ $file }}</li>
                                    @endforeach
                                </ul>

                                <h3 class="text-xs font-semibold uppercase tracking-wider text-blue-deep pt-3">Dokumentasi</h3>
                                <p class="text-xs text-slate-dark leading-relaxed">
                                    {{ $product['documentation_info'] }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- License & Support Terms --}}
                    <div class="pt-6 border-t border-border-hairline grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="p-5 border border-border-hairline rounded-xs space-y-2">
                            <h3 class="font-display text-sm font-bold text-navy">Informasi Lisensi</h3>
                            <p class="text-xs sm:text-sm text-slate-dark leading-relaxed">{{ $product['license_info'] }}</p>
                            <a href="{{ route('legal.license') }}" class="inline-block text-xs font-semibold text-blue-electric hover:text-blue-electric-hover pt-1">
                                Baca Ketentuan Lisensi Lengkap &rarr;
                            </a>
                        </div>

                        <div class="p-5 border border-border-hairline rounded-xs space-y-2">
                            <h3 class="font-display text-sm font-bold text-navy">Ketentuan Dukungan Teknis</h3>
                            <p class="text-xs sm:text-sm text-slate-dark leading-relaxed">{{ $product['support_terms'] }}</p>
                            <a href="{{ route('contact.index', ['produk' => $product['name'], 'topik' => 'dukungan-teknis']) }}" class="inline-block text-xs font-semibold text-blue-electric hover:text-blue-electric-hover pt-1">
                                Ajukan Pertanyaan Teknis &rarr;
                            </a>
                        </div>
                    </div>

                    {{-- FAQ Accordion --}}
                    @if (! empty($product['faqs']))
                        <div class="pt-6 border-t border-border-hairline space-y-4">
                            <h2 class="font-display text-xl font-bold text-navy">Pertanyaan yang Sering Diajukan</h2>
                            <div class="divide-y divide-border-hairline border border-border-hairline rounded-xs">
                                @foreach ($product['faqs'] as $idx => $faq)
                                    <details class="group bg-white" @if ($idx === 0) open @endif>
                                        <summary class="px-5 py-4 flex items-center justify-between gap-4 cursor-pointer list-none font-display text-sm font-bold text-navy hover:bg-surface-soft/60">
                                            <span>{{ $faq['question'] }}</span>
                                            <span class="text-blue-electric text-base font-mono shrink-0 group-open:rotate-45 transition-transform">+</span>
                                        </summary>
                                        <div class="px-5 pb-4 text-sm text-slate-dark leading-relaxed border-t border-border-hairline/60 pt-3">
                                            {{ $faq['answer'] }}
                                        </div>
                                    </details>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Right Column: Sticky Purchase & License Configurator --}}
                <aside class="lg:col-span-5 lg:sticky lg:top-24">
                    <div class="border border-border-hairline bg-white p-6 sm:p-7 rounded-xs space-y-6">
                        <div class="space-y-2 pb-5 border-b border-border-hairline">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-semibold uppercase tracking-wider text-blue-deep">{{ $product['category_name'] }}</span>
                                <span class="font-mono text-slate">{{ $product['version'] }} · {{ $product['updated_at'] }}</span>
                            </div>
                            <h1 class="font-display text-2xl sm:text-3xl font-bold text-navy">{{ $product['name'] }}</h1>
                            <p class="text-sm text-slate-dark leading-relaxed">{{ $product['tagline'] }}</p>
                        </div>

                        {{-- License Selector & Price --}}
                        <form action="{{ route('cart.add') }}" method="POST" class="space-y-5" id="product-purchase-form">
                            @csrf
                            <input type="hidden" name="slug" value="{{ $product['slug'] }}">

                            <div class="space-y-2.5">
                                <span class="block text-xs font-semibold uppercase tracking-wider text-navy">Pilih Tipe Lisensi</span>

                                <label class="block p-3.5 border border-blue-electric bg-blue-electric/5 rounded-xs cursor-pointer license-option" data-price="{{ ProductCatalog::formatRupiah((int) $product['price']) }}">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex items-start gap-2.5">
                                            <input type="radio" name="license" value="standard" checked class="mt-1 accent-blue-electric">
                                            <div>
                                                <span class="block text-sm font-bold text-navy">{{ $licenses['standard']['label'] ?? 'Lisensi Bisnis Tunggal' }}</span>
                                                <span class="block text-xs text-slate-dark mt-0.5">{{ $licenses['standard']['summary'] ?? '' }}</span>
                                            </div>
                                        </div>
                                        <span class="font-display text-sm font-bold text-navy shrink-0">
                                            {{ ProductCatalog::formatRupiah((int) $product['price']) }}
                                        </span>
                                    </div>
                                </label>

                                @if ($hasExtended)
                                    <label class="block p-3.5 border border-border-hairline hover:border-navy/40 bg-white rounded-xs cursor-pointer license-option" data-price="{{ ProductCatalog::formatRupiah((int) $product['extended_price']) }}">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="flex items-start gap-2.5">
                                                <input type="radio" name="license" value="extended" class="mt-1 accent-blue-electric">
                                                <div>
                                                    <span class="block text-sm font-bold text-navy">{{ $licenses['extended']['label'] ?? 'Lisensi Multi-Cabang / Agensi' }}</span>
                                                    <span class="block text-xs text-slate-dark mt-0.5">{{ $licenses['extended']['summary'] ?? '' }}</span>
                                                </div>
                                            </div>
                                            <span class="font-display text-sm font-bold text-navy shrink-0">
                                                {{ ProductCatalog::formatRupiah((int) $product['extended_price']) }}
                                            </span>
                                        </div>
                                    </label>
                                @endif
                            </div>

                            {{-- Active Selected Price Summary --}}
                            <div class="p-4 bg-surface-soft border border-border-hairline flex items-center justify-between rounded-xs">
                                <span class="text-xs font-medium text-slate-dark">Total Investasi Lisensi</span>
                                <span id="selected-license-price" class="font-display text-2xl font-bold text-navy">
                                    {{ ProductCatalog::formatRupiah((int) $product['price']) }}
                                </span>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="space-y-2.5">
                                <button
                                    type="submit"
                                    name="redirect_to"
                                    value="cart"
                                    class="w-full inline-flex items-center justify-center px-5 py-3 text-sm font-semibold text-white bg-blue-electric hover:bg-blue-electric-hover rounded-xs cursor-pointer"
                                >
                                    Beli &amp; Lanjut ke Pemesanan
                                </button>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    <button
                                        type="submit"
                                        name="redirect_to"
                                        value="back"
                                        class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-navy bg-white border border-border-strong hover:border-navy rounded-xs cursor-pointer"
                                    >
                                        + Tambah Keranjang
                                    </button>

                                    @if ($product['has_demo'] ?? false)
                                        <a
                                            href="{{ route('products.demo', $product['slug']) }}"
                                            class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-navy bg-surface-soft border border-border-hairline hover:border-navy rounded-xs"
                                        >
                                            Lihat Live Demo
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>

                        {{-- Quick Consultation Link --}}
                        <div class="pt-4 border-t border-border-hairline text-xs text-slate-dark flex items-center justify-between gap-4">
                            <span>Butuh penyesuaian modul khusus?</span>
                            <a href="{{ route('contact.index', ['produk' => $product['name'], 'topik' => 'konsultasi-bisnis']) }}" class="font-semibold text-blue-electric hover:text-blue-electric-hover shrink-0">
                                Diskusikan Kebutuhan &rarr;
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Related Products --}}
    @if ($relatedProducts->isNotEmpty())
        <section class="bg-surface-soft py-14 sm:py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between gap-4 mb-8">
                    <h2 class="font-display text-2xl font-bold text-navy">Produk Terkait Lainnya</h2>
                    <a href="{{ route('products.index') }}" class="text-sm font-semibold text-blue-electric hover:text-blue-electric-hover">
                        Semua Produk &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($relatedProducts as $related)
                        <x-product-card :product="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
