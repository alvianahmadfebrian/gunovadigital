@extends('layouts.app')

@section('title', 'Pesanan Tercatat: '.$order->reference_code.' — GUNOVA DIGITAL')

@section('content')
    @php
        use App\Services\ProductCatalog;
        $waText = urlencode("Halo GUNOVA DIGITAL, saya telah membuat ringkasan pesanan dengan kode referensi {$order->reference_code} atas nama {$order->customer_name}.");
    @endphp

    <section class="bg-surface-soft py-14 sm:py-20">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-border-hairline p-6 sm:p-10 rounded-xs space-y-6">
                <div class="flex items-start justify-between gap-4 pb-6 border-b border-border-hairline">
                    <div class="space-y-1.5">
                        <span class="inline-block px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wider bg-blue-electric/10 text-blue-electric rounded-xs">
                            Simulasi Pesanan Tercatat
                        </span>
                        <h1 class="font-display text-2xl sm:text-3xl font-bold text-navy">
                            Ringkasan Pemesanan Dibuat
                        </h1>
                        <p class="text-sm text-slate-dark">
                            Kode Referensi: <strong class="font-mono text-navy">{{ $order->reference_code }}</strong>
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm bg-surface-soft p-4 border border-border-hairline rounded-xs">
                    <div>
                        <span class="block text-xs text-slate">Pemesan</span>
                        <span class="font-semibold text-navy">{{ $order->customer_name }}</span>
                        @if ($order->business_name)
                            <span class="block text-xs text-slate-dark">{{ $order->business_name }}</span>
                        @endif
                    </div>
                    <div>
                        <span class="block text-xs text-slate">Kontak Pengiriman</span>
                        <span class="block font-medium text-navy">{{ $order->customer_email }}</span>
                        <span class="block text-xs text-slate-dark">{{ $order->customer_whatsapp }}</span>
                    </div>
                </div>

                <div class="space-y-2">
                    <h2 class="font-display text-sm font-bold uppercase tracking-wider text-navy">Item Pesanan</h2>
                    <div class="divide-y divide-border-hairline border border-border-hairline rounded-xs">
                        @foreach ($order->items as $item)
                            <div class="p-4 flex items-center justify-between gap-4 text-sm">
                                <div>
                                    <span class="font-semibold text-navy block">{{ $item['name'] }}</span>
                                    <span class="text-xs text-slate">{{ $item['license_label'] }}</span>
                                </div>
                                <span class="font-display font-bold text-navy">{{ ProductCatalog::formatRupiah((int) $item['price']) }}</span>
                            </div>
                        @endforeach
                        <div class="p-4 bg-surface-soft flex items-center justify-between">
                            <span class="text-sm font-semibold text-navy">Total</span>
                            <span class="font-display text-xl font-bold text-navy">{{ ProductCatalog::formatRupiah($order->total_amount) }}</span>
                        </div>
                    </div>
                </div>

                <p class="text-xs text-slate-dark leading-relaxed">
                    {{ $brand['simulation_notice'] }} Untuk menindaklanjuti pesanan ini secara langsung, Anda dapat mengirim kode referensi ke WhatsApp resmi kami.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a
                        href="https://wa.me/{{ $brand['contact']['whatsapp_number'] }}?text={{ $waText }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="px-5 py-2.5 text-sm font-semibold text-white bg-blue-electric hover:bg-blue-electric-hover rounded-xs"
                    >
                        Konfirmasi via WhatsApp
                    </a>
                    <a href="{{ route('products.index') }}" class="px-5 py-2.5 text-sm font-semibold text-navy border border-border-strong hover:border-navy rounded-xs">
                        Kembali ke Katalog
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
