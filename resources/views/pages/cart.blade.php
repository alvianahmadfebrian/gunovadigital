@extends('layouts.app')

@section('title', 'Keranjang & Pemesanan — GUNOVA DIGITAL')
@section('meta_description', 'Tinjau daftar produk digital yang dipilih dan lengkapi formulir simulasi pemesanan lisensi GUNOVA DIGITAL.')

@section('content')
    @php
        use App\Services\ProductCatalog;
    @endphp

    <section class="bg-surface-soft border-b border-border-hairline">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-blue-deep mb-2">
                <span class="w-2 h-2 bg-blue-electric"></span>
                <span>Pemesanan Produk Digital</span>
            </div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-navy">Keranjang &amp; Konfirmasi Pesanan</h1>
        </div>
    </section>

    <section class="bg-white py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (count($cartItems) === 0)
                <div class="max-w-xl mx-auto border border-border-hairline bg-surface-soft p-10 text-center rounded-xs space-y-4">
                    <h2 class="font-display text-xl font-bold text-navy">Keranjang Pemesanan Kosong</h2>
                    <p class="text-sm text-slate-dark leading-relaxed">
                        Anda belum menambahkan produk digital ke dalam keranjang. Jelajahi katalog untuk memilih aplikasi, template, atau source code yang dibutuhkan.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-6 py-2.5 text-sm font-semibold text-white bg-blue-electric hover:bg-blue-electric-hover rounded-xs">
                            Jelajahi Katalog Produk
                        </a>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                    {{-- Cart Items List --}}
                    <div class="lg:col-span-7 space-y-4">
                        <h2 class="font-display text-lg font-bold text-navy">Daftar Produk Dipilih ({{ count($cartItems) }})</h2>

                        <div class="divide-y divide-border-hairline border border-border-hairline rounded-xs">
                            @foreach ($cartItems as $item)
                                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white">
                                    <div class="space-y-1">
                                        <span class="text-[11px] font-semibold uppercase tracking-wider text-blue-deep">
                                            {{ $item['category_name'] }} · {{ $item['version'] }}
                                        </span>
                                        <h3 class="font-display text-base font-bold text-navy">
                                            <a href="{{ route('products.show', $item['slug']) }}" class="hover:text-blue-electric">
                                                {{ $item['name'] }}
                                            </a>
                                        </h3>
                                        <p class="text-xs text-slate-dark">{{ $item['license_label'] }}</p>
                                    </div>

                                    <div class="flex items-center justify-between sm:justify-end gap-5">
                                        <span class="font-display text-base font-bold text-navy">
                                            {{ ProductCatalog::formatRupiah($item['price']) }}
                                        </span>

                                        <form action="{{ route('cart.remove', $item['key']) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-medium text-slate hover:text-red-600 underline underline-offset-4 cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="p-4 bg-surface-soft border border-border-hairline text-xs text-slate-dark leading-relaxed rounded-xs">
                            <strong class="text-navy">Catatan Simulasi:</strong> {{ $brand['simulation_notice'] }}
                        </div>
                    </div>

                    {{-- Checkout Form --}}
                    <div class="lg:col-span-5 border border-border-hairline bg-white p-6 sm:p-7 rounded-xs space-y-5">
                        <div class="pb-4 border-b border-border-hairline flex items-center justify-between">
                            <span class="text-sm font-medium text-slate-dark">Total Estimasi</span>
                            <span class="font-display text-2xl font-bold text-navy">{{ ProductCatalog::formatRupiah($totalAmount) }}</span>
                        </div>

                        @if ($errors->any())
                            <div role="alert" class="p-3.5 border border-red-300 bg-red-50 text-red-900 rounded-xs text-xs space-y-1">
                                @foreach ($errors->all() as $error)
                                    <p>• {{ $error }}</p>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('checkout.store') }}" method="POST" class="space-y-4" data-loading-form>
                            @csrf

                            <div>
                                <label for="customer_name" class="block text-xs font-semibold uppercase tracking-wider text-navy mb-1">
                                    Nama Pemesan <span class="text-blue-electric">*</span>
                                </label>
                                <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" required class="w-full px-3.5 py-2 text-sm border border-border-strong focus:border-blue-electric focus:outline-none rounded-xs">
                            </div>

                            <div>
                                <label for="customer_email" class="block text-xs font-semibold uppercase tracking-wider text-navy mb-1">
                                    Email Pengiriman Lisensi <span class="text-blue-electric">*</span>
                                </label>
                                <input id="customer_email" type="email" name="customer_email" value="{{ old('customer_email') }}" required class="w-full px-3.5 py-2 text-sm border border-border-strong focus:border-blue-electric focus:outline-none rounded-xs">
                            </div>

                            <div>
                                <label for="customer_whatsapp" class="block text-xs font-semibold uppercase tracking-wider text-navy mb-1">
                                    Nomor WhatsApp Aktif <span class="text-blue-electric">*</span>
                                </label>
                                <input id="customer_whatsapp" type="text" name="customer_whatsapp" value="{{ old('customer_whatsapp') }}" required placeholder="0812xxxxxxxx" class="w-full px-3.5 py-2 text-sm border border-border-strong focus:border-blue-electric focus:outline-none rounded-xs">
                            </div>

                            <div>
                                <label for="business_name" class="block text-xs font-semibold uppercase tracking-wider text-navy mb-1">
                                    Nama Usaha / Perusahaan
                                </label>
                                <input id="business_name" type="text" name="business_name" value="{{ old('business_name') }}" placeholder="Opsional" class="w-full px-3.5 py-2 text-sm border border-border-strong focus:border-blue-electric focus:outline-none rounded-xs">
                            </div>

                            <div>
                                <label for="order_notes" class="block text-xs font-semibold uppercase tracking-wider text-navy mb-1">
                                    Catatan Tambahan
                                </label>
                                <textarea id="order_notes" name="notes" rows="2" placeholder="Mis. domain target atau permintaan faktur perusahaan" class="w-full px-3.5 py-2 text-sm border border-border-strong focus:border-blue-electric focus:outline-none rounded-xs">{{ old('notes') }}</textarea>
                            </div>

                            <button type="submit" data-submit-btn class="w-full py-3 text-sm font-semibold text-white bg-blue-electric hover:bg-blue-electric-hover rounded-xs cursor-pointer">
                                Buat Ringkasan Pesanan (Simulasi)
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
