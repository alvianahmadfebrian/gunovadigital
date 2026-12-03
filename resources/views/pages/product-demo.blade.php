@extends('layouts.app')

@section('title', 'Live Demo: '.$product['name'].' — GUNOVA DIGITAL')
@section('meta_description', 'Simulasi demo interaktif untuk '.$product['name'].' oleh GUNOVA DIGITAL.')

@section('content')
    @php
        use App\Services\ProductCatalog;
    @endphp

    {{-- Top Demo Control Bar --}}
    <section class="bg-navy text-white border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wider bg-blue-electric text-white rounded-xs">
                    Mode Simulasi Demo
                </span>
                <div>
                    <h1 class="font-display text-base sm:text-lg font-bold">{{ $product['name'] }}</h1>
                    <p class="text-xs text-white/65">{{ $product['tagline'] }}</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a
                    href="{{ route('products.show', $product['slug']) }}"
                    class="px-3.5 py-2 text-xs font-semibold text-white border border-white/25 hover:border-white rounded-xs"
                >
                    &larr; Kembali ke Detail
                </a>
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $product['slug'] }}">
                    <input type="hidden" name="license" value="standard">
                    <input type="hidden" name="redirect_to" value="cart">
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-electric hover:bg-blue-electric-hover rounded-xs cursor-pointer">
                        Beli Produk ({{ ProductCatalog::formatRupiah((int) $product['price']) }})
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- Interactive Sandbox Container --}}
    <section class="bg-surface-soft py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-border-hairline rounded-xs overflow-hidden">
                {{-- Sandbox Header --}}
                <div class="px-5 py-3.5 bg-surface-soft border-b border-border-hairline flex flex-wrap items-center justify-between gap-3 text-xs text-slate-dark">
                    <span>Data pada pratinjau ini adalah data contoh interaktif yang berjalan di browser Anda.</span>
                    <span class="font-mono text-navy font-semibold">{{ $product['version'] }}</span>
                </div>

                @if ($product['preview_type'] === 'pos')
                    {{-- Interactive KasirFlow POS Simulator --}}
                    <div class="p-5 sm:p-6 grid grid-cols-1 lg:grid-cols-12 gap-6" id="demo-pos-app">
                        <div class="lg:col-span-7 space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <h2 class="font-display text-base font-bold text-navy">Pilih Produk ke Transaksi</h2>
                                <span class="text-xs text-slate">Klik item untuk menambahkan ke struk kasir</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @php
                                    $posMenu = [
                                        ['sku' => 'SKU-01', 'name' => 'Kopi Susu Gula Aren', 'cat' => 'Minuman', 'price' => 18000],
                                        ['sku' => 'SKU-02', 'name' => 'Roti Bakar Keju Cokelat', 'cat' => 'Makanan', 'price' => 22000],
                                        ['sku' => 'SKU-03', 'name' => 'Teh Tarik Dingin', 'cat' => 'Minuman', 'price' => 15000],
                                        ['sku' => 'SKU-04', 'name' => 'Air Mineral 600ml', 'cat' => 'Minuman', 'price' => 6000],
                                        ['sku' => 'SKU-05', 'name' => 'Croissant Mentega', 'cat' => 'Pastry', 'price' => 24000],
                                        ['sku' => 'SKU-06', 'name' => 'Americano Panas', 'cat' => 'Minuman', 'price' => 16000],
                                    ];
                                @endphp
                                @foreach ($posMenu as $item)
                                    <button
                                        type="button"
                                        data-pos-item
                                        data-sku="{{ $item['sku'] }}"
                                        data-name="{{ $item['name'] }}"
                                        data-price="{{ $item['price'] }}"
                                        class="text-left p-4 border border-border-hairline hover:border-blue-electric bg-surface-soft/50 hover:bg-blue-electric/5 rounded-xs cursor-pointer flex items-center justify-between gap-3"
                                    >
                                        <div>
                                            <span class="block text-[10px] font-mono text-slate">{{ $item['sku'] }} · {{ $item['cat'] }}</span>
                                            <span class="block text-sm font-bold text-navy mt-0.5">{{ $item['name'] }}</span>
                                        </div>
                                        <span class="font-display text-sm font-bold text-blue-electric shrink-0">
                                            {{ ProductCatalog::formatRupiah($item['price']) }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="lg:col-span-5 bg-navy text-white p-5 sm:p-6 rounded-xs flex flex-col justify-between space-y-5">
                            <div>
                                <div class="flex items-center justify-between pb-3 border-b border-white/15">
                                    <span class="font-display font-bold text-base">Struk Transaksi Aktif</span>
                                    <button type="button" id="pos-reset-btn" class="text-xs text-white/70 hover:text-white underline cursor-pointer">
                                        Kosongkan
                                    </button>
                                </div>

                                <div id="pos-cart-lines" class="py-4 space-y-2.5 text-sm min-h-[150px]">
                                    <p class="text-xs text-white/60">Belum ada item dipilih.</p>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-white/15 space-y-2 text-sm">
                                <div class="flex justify-between text-white/75">
                                    <span>Subtotal</span>
                                    <span id="pos-subtotal">Rp 0</span>
                                </div>
                                <div class="flex justify-between text-white/75">
                                    <span>PPN (11%)</span>
                                    <span id="pos-tax">Rp 0</span>
                                </div>
                                <div class="flex justify-between font-display text-lg font-bold text-white pt-2 border-t border-white/15">
                                    <span>Total Tagihan</span>
                                    <span id="pos-total">Rp 0</span>
                                </div>

                                <button
                                    type="button"
                                    id="pos-pay-btn"
                                    class="w-full mt-3 py-2.5 text-sm font-semibold text-white bg-blue-electric hover:bg-blue-electric-hover rounded-xs cursor-pointer"
                                >
                                    Simulasikan Pembayaran Lunas
                                </button>
                                <p id="pos-status-msg" class="text-xs text-blue-electric hidden pt-1"></p>
                            </div>
                        </div>
                    </div>
                @elseif ($product['preview_type'] === 'inventory')
                    {{-- Interactive StokLogix Inventory Simulator --}}
                    <div class="p-5 sm:p-6 space-y-4" id="demo-inventory-app">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="font-display text-base font-bold text-navy">Simulasi Kartu Stok Gudang</h2>
                            <div class="flex gap-2">
                                <button type="button" data-inv-filter="all" class="inv-filter-btn px-3 py-1.5 text-xs font-semibold bg-navy text-white rounded-xs cursor-pointer">Semua SKU</button>
                                <button type="button" data-inv-filter="low" class="inv-filter-btn px-3 py-1.5 text-xs font-semibold bg-surface-soft text-navy border border-border-hairline rounded-xs cursor-pointer">Stok Menipis</button>
                            </div>
                        </div>

                        <div class="overflow-x-auto border border-border-hairline rounded-xs">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-surface-soft text-xs uppercase text-slate border-b border-border-hairline">
                                    <tr>
                                        <th class="px-4 py-3">SKU</th>
                                        <th class="px-4 py-3">Nama Barang</th>
                                        <th class="px-4 py-3">Gudang</th>
                                        <th class="px-4 py-3 text-right">Min. Stok</th>
                                        <th class="px-4 py-3 text-right">Saldo</th>
                                        <th class="px-4 py-3 text-right">Aksi Simulasi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border-hairline" id="inv-table-body">
                                    <tr data-low="false">
                                        <td class="px-4 py-3 font-mono text-xs text-slate">INV-104</td>
                                        <td class="px-4 py-3 font-semibold text-navy">Kardus Packing 20cm</td>
                                        <td class="px-4 py-3 text-slate-dark">Gudang Utama</td>
                                        <td class="px-4 py-3 text-right">30</td>
                                        <td class="px-4 py-3 text-right font-bold text-navy inv-stock-val">184</td>
                                        <td class="px-4 py-3 text-right space-x-1">
                                            <button type="button" class="inv-adj px-2.5 py-1 text-xs border border-border-strong rounded-xs cursor-pointer" data-delta="10">+10</button>
                                            <button type="button" class="inv-adj px-2.5 py-1 text-xs border border-border-strong rounded-xs cursor-pointer" data-delta="-10">-10</button>
                                        </td>
                                    </tr>
                                    <tr data-low="true" class="bg-blue-electric/5">
                                        <td class="px-4 py-3 font-mono text-xs text-slate">INV-209</td>
                                        <td class="px-4 py-3 font-semibold text-navy">Kertas Thermal 80mm</td>
                                        <td class="px-4 py-3 text-slate-dark">Cabang B</td>
                                        <td class="px-4 py-3 text-right">15</td>
                                        <td class="px-4 py-3 text-right font-bold text-blue-electric inv-stock-val">6</td>
                                        <td class="px-4 py-3 text-right space-x-1">
                                            <button type="button" class="inv-adj px-2.5 py-1 text-xs border border-border-strong rounded-xs cursor-pointer" data-delta="10">+10</button>
                                            <button type="button" class="inv-adj px-2.5 py-1 text-xs border border-border-strong rounded-xs cursor-pointer" data-delta="-1">-1</button>
                                        </td>
                                    </tr>
                                    <tr data-low="true" class="bg-blue-electric/5">
                                        <td class="px-4 py-3 font-mono text-xs text-slate">INV-315</td>
                                        <td class="px-4 py-3 font-semibold text-navy">Label Barcode Roll</td>
                                        <td class="px-4 py-3 text-slate-dark">Gudang Utama</td>
                                        <td class="px-4 py-3 text-right">20</td>
                                        <td class="px-4 py-3 text-right font-bold text-blue-electric inv-stock-val">12</td>
                                        <td class="px-4 py-3 text-right space-x-1">
                                            <button type="button" class="inv-adj px-2.5 py-1 text-xs border border-border-strong rounded-xs cursor-pointer" data-delta="15">+15</button>
                                            <button type="button" class="inv-adj px-2.5 py-1 text-xs border border-border-strong rounded-xs cursor-pointer" data-delta="-2">-2</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    {{-- Multi-Screen Interactive Preview Switcher for ERP / Admin / Template / Billing --}}
                    <div class="p-5 sm:p-6 space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="font-display text-base font-bold text-navy">Eksplorasi Layar {{ $product['name'] }}</h2>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($product['preview_images'] as $index => $slide)
                                    <button
                                        type="button"
                                        data-gallery-tab="{{ $slide['key'] }}"
                                        class="gallery-thumb-btn px-3 py-1.5 text-xs font-semibold border rounded-xs cursor-pointer {{ $index === 0 ? 'border-blue-electric bg-blue-electric/5 text-navy' : 'border-border-hairline bg-surface-soft text-slate-dark' }}"
                                    >
                                        {{ $slide['title'] }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        @foreach ($product['preview_images'] as $index => $slide)
                            <div data-gallery-panel="{{ $slide['key'] }}" class="{{ $index === 0 ? 'block' : 'hidden' }}">
                                <x-product-preview :product="$product" :slide="$slide" variant="gallery" />
                                <p class="mt-3 text-sm text-slate-dark">{{ $slide['caption'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
