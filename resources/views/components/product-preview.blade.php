@props([
    'product',
    'slide' => null,
    'variant' => 'card',
    'dark' => false,
])

@php
    $activeSlide = $slide ?? ($product['preview_images'][0] ?? null);
    $imagePath = $activeSlide['image_path'] ?? null;
    $hasRealImage = is_string($imagePath) && $imagePath !== '' && file_exists(public_path($imagePath));
    $previewType = $product['preview_type'] ?? 'admin-kit';
    $slideKey = $activeSlide['key'] ?? 'default';

    $aspectClass = match ($variant) {
        'hero' => 'aspect-[16/10]',
        'spotlight' => 'aspect-[16/10]',
        'gallery' => 'aspect-[16/10]',
        default => 'aspect-[16/10]',
    };
    $isHero = $variant === 'hero';
    $frameClass = match (true) {
        $dark => 'border-white/15 bg-navy-deep',
        $isHero => 'border-navy/12 bg-white shadow-[0_12px_32px_-12px_rgba(6,17,45,0.12),0_2px_8px_rgba(0,123,255,0.06)] ring-1 ring-inset ring-white',
        default => 'border-border-hairline bg-surface-soft',
    };
@endphp

<div {{ $attributes->merge(['class' => 'overflow-hidden border '.$frameClass.' rounded-xs']) }}>
    {{-- Minimal Browser Top Bar --}}
    <div class="px-3.5 py-2 border-b {{ $dark ? 'border-white/10 bg-[#0A183D]' : ($isHero ? 'border-navy/10 bg-gradient-to-b from-white to-[#F8FAFF]' : 'border-border-hairline bg-white') }} flex items-center justify-between gap-3">
        <div class="flex items-center gap-1.5" aria-hidden="true">
            <span class="w-2 h-2 {{ $dark ? 'bg-white/25' : 'bg-navy/20' }}"></span>
            <span class="w-2 h-2 {{ $dark ? 'bg-white/25' : 'bg-navy/20' }}"></span>
            <span class="w-2 h-2 bg-blue-electric"></span>
        </div>
        <div class="flex-1 min-w-0">
            <div class="max-w-[260px] mx-auto px-2.5 py-0.5 text-[10px] font-mono truncate text-center {{ $dark ? 'bg-white/5 text-white/60 border border-white/10' : 'bg-surface-soft text-slate border border-border-hairline' }} rounded-xs">
                app.gunovadigital.id/{{ $product['slug'] }}
            </div>
        </div>
        <span class="text-[10px] font-medium tracking-wide uppercase {{ $dark ? 'text-white/55' : 'text-slate' }} shrink-0">
            {{ $hasRealImage ? 'Screenshot' : 'Konsep UI' }}
        </span>
    </div>

    {{-- Preview Canvas --}}
    <div class="{{ $aspectClass }} w-full relative overflow-hidden {{ $dark ? 'bg-[#081536]' : 'bg-surface-soft' }}">
        @if ($hasRealImage)
            <img
                src="{{ asset($imagePath) }}"
                alt="{{ $activeSlide['title'] ?? $product['name'] }}"
                loading="lazy"
                class="w-full h-full object-cover object-top"
            >
        @else
            <div class="w-full h-full p-3 sm:p-4 flex flex-col justify-between select-none text-[11px] leading-tight">
                @if ($previewType === 'pos')
                    {{-- KasirFlow POS Interface Blueprint --}}
                    <div class="grid grid-cols-12 gap-2.5 h-full">
                        <div class="col-span-7 bg-white border border-border-hairline p-2.5 flex flex-col justify-between rounded-xs">
                            <div class="flex items-center justify-between gap-2 pb-2 border-b border-border-hairline">
                                <span class="font-display font-semibold text-navy text-[11px]">{{ $slideKey === 'shift' ? 'Rekap Shift #02' : 'Daftar Menu & SKU' }}</span>
                                <span class="px-1.5 py-0.5 bg-surface-soft border border-border-hairline text-[9px] text-slate">Kasir 01</span>
                            </div>
                            @if ($slideKey === 'shift')
                                <div class="space-y-1.5 my-auto text-[10px]">
                                    <div class="flex justify-between py-1 border-b border-border-hairline/70"><span class="text-slate-dark">Modal Awal Laci</span><span class="font-semibold text-navy">Rp 500.000</span></div>
                                    <div class="flex justify-between py-1 border-b border-border-hairline/70"><span class="text-slate-dark">Penjualan Tunai (24 trx)</span><span class="font-semibold text-navy">Rp 1.840.000</span></div>
                                    <div class="flex justify-between py-1 border-b border-border-hairline/70"><span class="text-slate-dark">Non-Tunai / QRIS (19 trx)</span><span class="font-semibold text-navy">Rp 1.425.000</span></div>
                                    <div class="flex justify-between pt-1"><span class="font-semibold text-navy">Status Rekonsiliasi</span><span class="text-blue-electric font-semibold">Sesuai</span></div>
                                </div>
                            @else
                                <div class="grid grid-cols-2 gap-1.5 my-auto">
                                    <div class="p-2 border border-blue-electric/40 bg-blue-electric/5 rounded-xs">
                                        <div class="text-[9px] text-slate">SKU-01</div>
                                        <div class="font-semibold text-navy truncate">Kopi Susu Gula Aren</div>
                                        <div class="text-blue-electric font-semibold mt-1">Rp 18.000</div>
                                    </div>
                                    <div class="p-2 border border-border-hairline bg-surface-soft/50 rounded-xs">
                                        <div class="text-[9px] text-slate">SKU-02</div>
                                        <div class="font-semibold text-navy truncate">Roti Bakar Keju</div>
                                        <div class="text-navy font-semibold mt-1">Rp 22.000</div>
                                    </div>
                                    <div class="p-2 border border-border-hairline bg-surface-soft/50 rounded-xs">
                                        <div class="text-[9px] text-slate">SKU-03</div>
                                        <div class="font-semibold text-navy truncate">Teh Tarik Dingin</div>
                                        <div class="text-navy font-semibold mt-1">Rp 15.000</div>
                                    </div>
                                    <div class="p-2 border border-border-hairline bg-surface-soft/50 rounded-xs">
                                        <div class="text-[9px] text-slate">SKU-04</div>
                                        <div class="font-semibold text-navy truncate">Air Mineral 600ml</div>
                                        <div class="text-navy font-semibold mt-1">Rp 6.000</div>
                                    </div>
                                </div>
                            @endif
                            <div class="flex items-center justify-between pt-2 border-t border-border-hairline text-[9px] text-slate">
                                <span>Sinkronisasi Stok: Aktif</span>
                                <span>58mm / 80mm</span>
                            </div>
                        </div>

                        <div class="col-span-5 bg-navy text-white p-2.5 flex flex-col justify-between rounded-xs">
                            <div class="pb-1.5 border-b border-white/10 flex items-center justify-between">
                                <span class="font-display font-semibold text-[10px]">{{ $slideKey === 'receipt' ? 'Pratinjau Struk' : 'Struk #TRX-408' }}</span>
                                <span class="w-1.5 h-1.5 bg-blue-electric"></span>
                            </div>
                            <div class="space-y-1.5 text-[10px] my-auto">
                                <div class="flex justify-between text-white/85"><span>2x Kopi Susu</span><span>36.000</span></div>
                                <div class="flex justify-between text-white/85"><span>1x Roti Bakar</span><span>22.000</span></div>
                                <div class="flex justify-between text-white/60 pt-1 border-t border-white/10"><span>Subtotal</span><span>58.000</span></div>
                                <div class="flex justify-between text-white/60"><span>PPN (11%)</span><span>6.380</span></div>
                                <div class="flex justify-between font-bold text-white pt-1 border-t border-white/15"><span>Total</span><span>Rp 64.380</span></div>
                            </div>
                            <div class="py-1.5 text-center bg-blue-electric text-white font-semibold text-[10px] rounded-xs">
                                Selesaikan Pembayaran
                            </div>
                        </div>
                    </div>
                @elseif ($previewType === 'inventory')
                    {{-- StokLogix Inventory Interface Blueprint --}}
                    <div class="bg-white border border-border-hairline h-full p-2.5 flex flex-col justify-between rounded-xs">
                        <div class="flex items-center justify-between pb-2 border-b border-border-hairline">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 bg-blue-electric"></span>
                                <span class="font-display font-semibold text-navy text-[11px]">{{ $slideKey === 'alerts' ? 'Peringatan Stok Minimum' : 'Mutasi & Saldo Gudang' }}</span>
                            </div>
                            <div class="flex gap-1 text-[9px]">
                                <span class="px-1.5 py-0.5 bg-navy text-white rounded-xs">Gudang Utama</span>
                                <span class="px-1.5 py-0.5 border border-border-hairline text-slate rounded-xs">Cabang B</span>
                            </div>
                        </div>
                        <div class="my-auto border border-border-hairline rounded-xs overflow-hidden">
                            <div class="grid grid-cols-12 bg-surface-soft px-2 py-1 text-[9px] font-semibold text-slate border-b border-border-hairline">
                                <span class="col-span-3">SKU</span>
                                <span class="col-span-5">Nama Barang</span>
                                <span class="col-span-2 text-right">Saldo</span>
                                <span class="col-span-2 text-right">Status</span>
                            </div>
                            <div class="divide-y divide-border-hairline text-[10px]">
                                <div class="grid grid-cols-12 px-2 py-1.5 items-center">
                                    <span class="col-span-3 font-mono text-slate">INV-104</span>
                                    <span class="col-span-5 font-medium text-navy truncate">Kardus Packing 20cm</span>
                                    <span class="col-span-2 text-right font-semibold text-navy">184</span>
                                    <span class="col-span-2 text-right text-blue-deep font-semibold">Aman</span>
                                </div>
                                <div class="grid grid-cols-12 px-2 py-1.5 items-center bg-blue-electric/5">
                                    <span class="col-span-3 font-mono text-slate">INV-209</span>
                                    <span class="col-span-5 font-medium text-navy truncate">Kertas Thermal 80mm</span>
                                    <span class="col-span-2 text-right font-semibold text-navy">6</span>
                                    <span class="col-span-2 text-right text-blue-electric font-semibold">Menipis</span>
                                </div>
                                <div class="grid grid-cols-12 px-2 py-1.5 items-center">
                                    <span class="col-span-3 font-mono text-slate">INV-312</span>
                                    <span class="col-span-5 font-medium text-navy truncate">Lakban Bening 48mm</span>
                                    <span class="col-span-2 text-right font-semibold text-navy">92</span>
                                    <span class="col-span-2 text-right text-blue-deep font-semibold">Aman</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-border-hairline text-[9px] text-slate">
                            <span>Audit Opname Terakhir: Hari ini</span>
                            <span class="text-navy font-medium">Ekspor CSV / PDF</span>
                        </div>
                    </div>
                @elseif ($previewType === 'erp')
                    {{-- BizCore ERP Interface Blueprint --}}
                    <div class="grid grid-cols-12 gap-2.5 h-full">
                        <div class="col-span-4 bg-navy text-white p-2.5 flex flex-col justify-between rounded-xs">
                            <div class="font-display font-semibold text-[10px] pb-1.5 border-b border-white/10">Modul BizCore</div>
                            <div class="space-y-1 text-[10px]">
                                <div class="px-2 py-1 bg-blue-electric text-white font-medium rounded-xs">Proyek & Klien</div>
                                <div class="px-2 py-1 text-white/70">Penawaran Harga</div>
                                <div class="px-2 py-1 text-white/70">Invoice Termin</div>
                                <div class="px-2 py-1 text-white/70">Arus Kas Proyek</div>
                            </div>
                            <div class="text-[9px] text-white/50">B2B Operations</div>
                        </div>
                        <div class="col-span-8 bg-white border border-border-hairline p-2.5 flex flex-col justify-between rounded-xs">
                            <div class="flex items-center justify-between pb-1.5 border-b border-border-hairline">
                                <span class="font-display font-semibold text-navy text-[11px]">Proyek & Penagihan Aktif</span>
                                <span class="text-[9px] text-blue-electric font-semibold">3 Milestone</span>
                            </div>
                            <div class="space-y-1.5 my-auto text-[10px]">
                                <div class="p-2 border border-border-hairline flex items-center justify-between rounded-xs">
                                    <div>
                                        <div class="font-semibold text-navy">PT Sinar Logistik</div>
                                        <div class="text-[9px] text-slate">Implementasi Sistem Gudang · Termin 2</div>
                                    </div>
                                    <span class="px-1.5 py-0.5 bg-surface-soft border border-border-hairline font-semibold text-navy">Berjalan</span>
                                </div>
                                <div class="p-2 border border-border-hairline flex items-center justify-between rounded-xs">
                                    <div>
                                        <div class="font-semibold text-navy">CV Karya Mandiri</div>
                                        <div class="text-[9px] text-slate">Portal Klien & Penawaran · Final</div>
                                    </div>
                                    <span class="px-1.5 py-0.5 bg-blue-electric/10 text-blue-electric font-semibold">Terbit Invoice</span>
                                </div>
                            </div>
                            <div class="flex justify-between pt-1.5 border-t border-border-hairline text-[9px] text-slate">
                                <span>Konversi Quotation → Invoice</span>
                                <span class="text-navy font-medium">PDF Siap Kirim</span>
                            </div>
                        </div>
                    </div>
                @elseif ($previewType === 'admin-kit')
                    {{-- Gunova Admin Kit Interface Blueprint --}}
                    <div class="grid grid-cols-12 gap-2.5 h-full">
                        <div class="col-span-4 bg-white border border-border-hairline p-2.5 flex flex-col justify-between rounded-xs">
                            <div class="font-display font-semibold text-navy text-[10px] pb-1.5 border-b border-border-hairline">Struktur Modul</div>
                            <div class="space-y-1 text-[10px]">
                                <div class="px-2 py-1 bg-surface-soft border-l-2 border-blue-electric font-semibold text-navy">Dashboard</div>
                                <div class="px-2 py-1 text-slate-dark">Pengguna & Peran</div>
                                <div class="px-2 py-1 text-slate-dark">Matriks Izin (RBAC)</div>
                                <div class="px-2 py-1 text-slate-dark">Log Aktivitas</div>
                            </div>
                            <div class="text-[9px] font-mono text-slate">Laravel + Blade</div>
                        </div>
                        <div class="col-span-8 bg-white border border-border-hairline p-2.5 flex flex-col justify-between rounded-xs">
                            <div class="flex items-center justify-between pb-1.5 border-b border-border-hairline">
                                <span class="font-display font-semibold text-navy text-[11px]">Matriks Hak Akses (RBAC)</span>
                                <span class="text-[9px] font-mono text-blue-electric">v1.6.0</span>
                            </div>
                            <div class="border border-border-hairline rounded-xs overflow-hidden my-auto text-[9px]">
                                <div class="grid grid-cols-4 bg-surface-soft px-2 py-1 font-semibold text-slate border-b border-border-hairline">
                                    <span>Peran</span><span>Lihat</span><span>Ubah</span><span>Ekspor</span>
                                </div>
                                <div class="grid grid-cols-4 px-2 py-1.5 border-b border-border-hairline">
                                    <span class="font-semibold text-navy">Administrator</span><span class="text-blue-electric">Ya</span><span class="text-blue-electric">Ya</span><span class="text-blue-electric">Ya</span>
                                </div>
                                <div class="grid grid-cols-4 px-2 py-1.5 border-b border-border-hairline">
                                    <span class="font-semibold text-navy">Supervisor</span><span class="text-blue-electric">Ya</span><span class="text-blue-electric">Ya</span><span class="text-slate">Terbatas</span>
                                </div>
                                <div class="grid grid-cols-4 px-2 py-1.5">
                                    <span class="font-semibold text-navy">Operator</span><span class="text-blue-electric">Ya</span><span class="text-slate">Tidak</span><span class="text-slate">Tidak</span>
                                </div>
                            </div>
                            <div class="text-[9px] text-slate pt-1.5 border-t border-border-hairline flex justify-between">
                                <span>Audit Trail & Rate Limiting</span>
                                <span class="font-mono text-navy">PHPUnit Ready</span>
                            </div>
                        </div>
                    </div>
                @elseif ($previewType === 'corporate-template')
                    {{-- CorporateGrid Web Template Blueprint --}}
                    <div class="bg-white border border-border-hairline h-full p-2.5 flex flex-col justify-between rounded-xs">
                        <div class="flex items-center justify-between pb-2 border-b border-border-hairline">
                            <span class="font-display font-semibold text-navy text-[10px]">PT CORP · TEMPLATE</span>
                            <div class="flex gap-2 text-[9px] text-slate">
                                <span>Layanan</span><span>Studi Kasus</span><span class="text-blue-electric font-semibold">Kontak</span>
                            </div>
                        </div>
                        <div class="grid grid-cols-12 gap-2 my-auto items-center">
                            <div class="col-span-7 space-y-1.5">
                                <div class="w-12 h-1 bg-blue-electric"></div>
                                <div class="font-display font-bold text-navy text-xs">Arsitektur Profil Perusahaan B2B</div>
                                <div class="text-[9px] text-slate leading-relaxed">7 halaman semantik dengan komponen terpisah dan design tokens terpusat.</div>
                                <div class="inline-block px-2 py-1 bg-navy text-white text-[9px] font-medium">Lihat Layanan</div>
                            </div>
                            <div class="col-span-5 bg-surface-soft border border-border-hairline p-2 space-y-1.5 rounded-xs">
                                <div class="h-10 bg-navy/10 border border-border-hairline"></div>
                                <div class="h-2 w-4/5 bg-navy/20"></div>
                                <div class="h-2 w-3/5 bg-navy/10"></div>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-1.5 pt-2 border-t border-border-hairline text-[9px] text-slate">
                            <div class="p-1 bg-surface-soft border border-border-hairline text-center">HTML5 Statis</div>
                            <div class="p-1 bg-surface-soft border border-border-hairline text-center">Laravel Blade</div>
                            <div class="p-1 bg-surface-soft border border-border-hairline text-center">Tailwind v4</div>
                        </div>
                    </div>
                @else
                    {{-- InvoiceMate Billing Blueprint --}}
                    <div class="bg-white border border-border-hairline h-full p-2.5 flex flex-col justify-between rounded-xs">
                        <div class="flex items-center justify-between pb-2 border-b border-border-hairline">
                            <span class="font-display font-semibold text-navy text-[11px]">Daftar Faktur Komersial</span>
                            <span class="px-1.5 py-0.5 bg-blue-electric text-white text-[9px] font-semibold rounded-xs">+ Buat Faktur</span>
                        </div>
                        <div class="space-y-1.5 my-auto text-[10px]">
                            <div class="p-2 border border-border-hairline flex items-center justify-between rounded-xs">
                                <div>
                                    <div class="font-mono font-semibold text-navy">INV-2026-084</div>
                                    <div class="text-[9px] text-slate">PT Mitra Niaga · Jatuh tempo 14 Des</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-semibold text-navy">Rp 4.500.000</div>
                                    <div class="text-[9px] text-blue-electric font-semibold">Termin 50%</div>
                                </div>
                            </div>
                            <div class="p-2 border border-border-hairline flex items-center justify-between rounded-xs">
                                <div>
                                    <div class="font-mono font-semibold text-navy">INV-2026-083</div>
                                    <div class="text-[9px] text-slate">CV Sumber Jaya · Lunas 01 Des</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-semibold text-navy">Rp 2.750.000</div>
                                    <div class="text-[9px] text-blue-deep font-semibold">Lunas</div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-border-hairline text-[9px] text-slate">
                            <span>Kalkulasi Pajak & DP Otomatis</span>
                            <span class="text-navy font-medium">Unduh PDF</span>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
