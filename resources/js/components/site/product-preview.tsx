import type { ProductItem } from '@/types';

export const ProductPreview = ({
    product,
    dark = false,
}: {
    product: ProductItem;
    dark?: boolean;
}) => {
    const activeSlide = product.preview_images?.[0] ?? null;
    const imagePath = activeSlide?.image_path ?? null;
    const previewType = product.preview_type ?? 'admin-kit';

    return (
        <div
            className={`overflow-hidden rounded-xs border ${
                dark ? 'border-white/15 bg-navy-deep' : 'border-border-hairline bg-surface-soft'
            }`}
        >
            <div
                className={`flex items-center justify-between gap-3 border-b px-3.5 py-2 ${
                    dark ? 'border-white/10 bg-[#0A183D]' : 'border-border-hairline bg-white'
                }`}
            >
                <div className="flex items-center gap-1.5" aria-hidden="true">
                    <span className={`h-2 w-2 ${dark ? 'bg-white/25' : 'bg-navy/20'}`} />
                    <span className={`h-2 w-2 ${dark ? 'bg-white/25' : 'bg-navy/20'}`} />
                    <span className="h-2 w-2 bg-blue-electric" />
                </div>
                <div className="min-w-0 flex-1">
                    <div
                        className={`mx-auto max-w-[260px] truncate rounded-xs border px-2.5 py-0.5 text-center font-mono text-[10px] ${
                            dark
                                ? 'border-white/10 bg-white/5 text-white/60'
                                : 'border-border-hairline bg-surface-soft text-slate'
                        }`}
                    >
                        app.gunovadigital.id/{product.slug}
                    </div>
                </div>
                <span
                    className={`shrink-0 text-[10px] font-medium tracking-wide uppercase ${
                        dark ? 'text-white/55' : 'text-slate'
                    }`}
                >
                    {imagePath ? 'Screenshot' : 'Konsep UI'}
                </span>
            </div>

            <div
                className={`relative aspect-[16/10] w-full overflow-hidden ${
                    dark ? 'bg-[#081536]' : 'bg-surface-soft'
                }`}
            >
                {imagePath ? (
                    <img
                        src={imagePath}
                        alt={activeSlide?.title ?? product.name}
                        loading="lazy"
                        className="h-full w-full object-cover object-top"
                    />
                ) : (
                    <div className="flex h-full w-full flex-col justify-between p-3 text-[11px] leading-tight select-none sm:p-4">
                        {previewType === 'pos' && (
                            <div className="grid h-full grid-cols-12 gap-2.5">
                                <div className="col-span-7 flex flex-col justify-between rounded-xs border border-border-hairline bg-white p-2.5">
                                    <div className="flex items-center justify-between gap-2 border-b border-border-hairline pb-2">
                                        <span className="font-display text-[11px] font-semibold text-navy">
                                            Daftar Menu &amp; SKU
                                        </span>
                                        <span className="border border-border-hairline bg-surface-soft px-1.5 py-0.5 text-[9px] text-slate">
                                            Kasir 01
                                        </span>
                                    </div>
                                    <div className="my-auto grid grid-cols-2 gap-1.5">
                                        <div className="rounded-xs border border-blue-electric/40 bg-blue-electric/5 p-2">
                                            <div className="text-[9px] text-slate">SKU-01</div>
                                            <div className="truncate font-semibold text-navy">
                                                Kopi Susu Gula Aren
                                            </div>
                                            <div className="mt-1 font-semibold text-blue-electric">
                                                Rp 18.000
                                            </div>
                                        </div>
                                        <div className="rounded-xs border border-border-hairline bg-surface-soft/50 p-2">
                                            <div className="text-[9px] text-slate">SKU-02</div>
                                            <div className="truncate font-semibold text-navy">
                                                Roti Bakar Keju
                                            </div>
                                            <div className="mt-1 font-semibold text-navy">Rp 22.000</div>
                                        </div>
                                        <div className="rounded-xs border border-border-hairline bg-surface-soft/50 p-2">
                                            <div className="text-[9px] text-slate">SKU-03</div>
                                            <div className="truncate font-semibold text-navy">
                                                Teh Tarik Dingin
                                            </div>
                                            <div className="mt-1 font-semibold text-navy">Rp 15.000</div>
                                        </div>
                                        <div className="rounded-xs border border-border-hairline bg-surface-soft/50 p-2">
                                            <div className="text-[9px] text-slate">SKU-04</div>
                                            <div className="truncate font-semibold text-navy">
                                                Air Mineral 600ml
                                            </div>
                                            <div className="mt-1 font-semibold text-navy">Rp 6.000</div>
                                        </div>
                                    </div>
                                    <div className="flex items-center justify-between border-t border-border-hairline pt-2 text-[9px] text-slate">
                                        <span>Sinkronisasi Stok: Aktif</span>
                                        <span>58mm / 80mm</span>
                                    </div>
                                </div>

                                <div className="col-span-5 flex flex-col justify-between rounded-xs bg-navy p-2.5 text-white">
                                    <div className="flex items-center justify-between border-b border-white/10 pb-1.5">
                                        <span className="font-display text-[10px] font-semibold">
                                            Struk #TRX-408
                                        </span>
                                        <span className="h-1.5 w-1.5 bg-blue-electric" />
                                    </div>
                                    <div className="my-auto space-y-1.5 text-[10px]">
                                        <div className="flex justify-between text-white/85">
                                            <span>2x Kopi Susu</span>
                                            <span>36.000</span>
                                        </div>
                                        <div className="flex justify-between text-white/85">
                                            <span>1x Roti Bakar</span>
                                            <span>22.000</span>
                                        </div>
                                        <div className="flex justify-between border-t border-white/10 pt-1 text-white/60">
                                            <span>Subtotal</span>
                                            <span>58.000</span>
                                        </div>
                                        <div className="flex justify-between text-white/60">
                                            <span>PPN (11%)</span>
                                            <span>6.380</span>
                                        </div>
                                        <div className="flex justify-between border-t border-white/15 pt-1 font-bold text-white">
                                            <span>Total</span>
                                            <span>Rp 64.380</span>
                                        </div>
                                    </div>
                                    <div className="rounded-xs bg-blue-electric py-1.5 text-center text-[10px] font-semibold text-white">
                                        Selesaikan Pembayaran
                                    </div>
                                </div>
                            </div>
                        )}

                        {previewType === 'inventory' && (
                            <div className="flex h-full flex-col justify-between rounded-xs border border-border-hairline bg-white p-2.5">
                                <div className="flex items-center justify-between border-b border-border-hairline pb-2">
                                    <div className="flex items-center gap-2">
                                        <span className="h-2 w-2 bg-blue-electric" />
                                        <span className="font-display text-[11px] font-semibold text-navy">
                                            Mutasi &amp; Saldo Gudang
                                        </span>
                                    </div>
                                    <div className="flex gap-1 text-[9px]">
                                        <span className="rounded-xs bg-navy px-1.5 py-0.5 text-white">
                                            Gudang Utama
                                        </span>
                                        <span className="rounded-xs border border-border-hairline px-1.5 py-0.5 text-slate">
                                            Cabang B
                                        </span>
                                    </div>
                                </div>
                                <div className="my-auto overflow-hidden rounded-xs border border-border-hairline">
                                    <div className="grid grid-cols-12 border-b border-border-hairline bg-surface-soft px-2 py-1 text-[9px] font-semibold text-slate">
                                        <span className="col-span-3">SKU</span>
                                        <span className="col-span-5">Nama Barang</span>
                                        <span className="col-span-2 text-right">Saldo</span>
                                        <span className="col-span-2 text-right">Status</span>
                                    </div>
                                    <div className="divide-y divide-border-hairline text-[10px]">
                                        <div className="grid grid-cols-12 items-center px-2 py-1.5">
                                            <span className="col-span-3 font-mono text-slate">INV-104</span>
                                            <span className="col-span-5 truncate font-medium text-navy">
                                                Kardus Packing 20cm
                                            </span>
                                            <span className="col-span-2 text-right font-semibold text-navy">
                                                184
                                            </span>
                                            <span className="col-span-2 text-right font-semibold text-blue-deep">
                                                Aman
                                            </span>
                                        </div>
                                        <div className="grid grid-cols-12 items-center bg-blue-electric/5 px-2 py-1.5">
                                            <span className="col-span-3 font-mono text-slate">INV-209</span>
                                            <span className="col-span-5 truncate font-medium text-navy">
                                                Kertas Thermal 80mm
                                            </span>
                                            <span className="col-span-2 text-right font-semibold text-navy">
                                                6
                                            </span>
                                            <span className="col-span-2 text-right font-semibold text-blue-electric">
                                                Menipis
                                            </span>
                                        </div>
                                        <div className="grid grid-cols-12 items-center px-2 py-1.5">
                                            <span className="col-span-3 font-mono text-slate">INV-312</span>
                                            <span className="col-span-5 truncate font-medium text-navy">
                                                Lakban Bening 48mm
                                            </span>
                                            <span className="col-span-2 text-right font-semibold text-navy">
                                                92
                                            </span>
                                            <span className="col-span-2 text-right font-semibold text-blue-deep">
                                                Aman
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div className="flex items-center justify-between border-t border-border-hairline pt-2 text-[9px] text-slate">
                                    <span>Audit Opname Terakhir: Hari ini</span>
                                    <span className="font-medium text-navy">Ekspor CSV / PDF</span>
                                </div>
                            </div>
                        )}

                        {previewType === 'erp' && (
                            <div className="grid h-full grid-cols-12 gap-2.5">
                                <div className="col-span-4 flex flex-col justify-between rounded-xs bg-navy p-2.5 text-white">
                                    <div className="border-b border-white/10 pb-1.5 font-display text-[10px] font-semibold">
                                        Modul BizCore
                                    </div>
                                    <div className="space-y-1 text-[10px]">
                                        <div className="rounded-xs bg-blue-electric px-2 py-1 font-medium text-white">
                                            Proyek &amp; Klien
                                        </div>
                                        <div className="px-2 py-1 text-white/70">Penawaran Harga</div>
                                        <div className="px-2 py-1 text-white/70">Invoice Termin</div>
                                        <div className="px-2 py-1 text-white/70">Arus Kas Proyek</div>
                                    </div>
                                    <div className="text-[9px] text-white/50">B2B Operations</div>
                                </div>
                                <div className="col-span-8 flex flex-col justify-between rounded-xs border border-border-hairline bg-white p-2.5">
                                    <div className="flex items-center justify-between border-b border-border-hairline pb-1.5">
                                        <span className="font-display text-[11px] font-semibold text-navy">
                                            Proyek &amp; Penagihan Aktif
                                        </span>
                                        <span className="text-[9px] font-semibold text-blue-electric">
                                            3 Milestone
                                        </span>
                                    </div>
                                    <div className="my-auto space-y-1.5 text-[10px]">
                                        <div className="flex items-center justify-between rounded-xs border border-border-hairline p-2">
                                            <div>
                                                <div className="font-semibold text-navy">PT Sinar Logistik</div>
                                                <div className="text-[9px] text-slate">
                                                    Implementasi Sistem Gudang · Termin 2
                                                </div>
                                            </div>
                                            <span className="border border-border-hairline bg-surface-soft px-1.5 py-0.5 font-semibold text-navy">
                                                Berjalan
                                            </span>
                                        </div>
                                        <div className="flex items-center justify-between rounded-xs border border-border-hairline p-2">
                                            <div>
                                                <div className="font-semibold text-navy">CV Karya Mandiri</div>
                                                <div className="text-[9px] text-slate">
                                                    Portal Klien &amp; Penawaran · Final
                                                </div>
                                            </div>
                                            <span className="bg-blue-electric/10 px-1.5 py-0.5 font-semibold text-blue-electric">
                                                Terbit Invoice
                                            </span>
                                        </div>
                                    </div>
                                    <div className="flex justify-between border-t border-border-hairline pt-1.5 text-[9px] text-slate">
                                        <span>Konversi Quotation &rarr; Invoice</span>
                                        <span className="font-medium text-navy">PDF Siap Kirim</span>
                                    </div>
                                </div>
                            </div>
                        )}

                        {previewType !== 'pos' &&
                            previewType !== 'inventory' &&
                            previewType !== 'erp' && (
                                <div className="grid h-full grid-cols-12 gap-2.5">
                                    <div className="col-span-4 flex flex-col justify-between rounded-xs border border-border-hairline bg-white p-2.5">
                                        <div className="border-b border-border-hairline pb-1.5 font-display text-[10px] font-semibold text-navy">
                                            Struktur Modul
                                        </div>
                                        <div className="space-y-1 text-[10px]">
                                            <div className="border-l-2 border-blue-electric bg-surface-soft px-2 py-1 font-semibold text-navy">
                                                Dashboard
                                            </div>
                                            <div className="px-2 py-1 text-slate-dark">Pengguna &amp; Peran</div>
                                            <div className="px-2 py-1 text-slate-dark">Matriks Izin (RBAC)</div>
                                            <div className="px-2 py-1 text-slate-dark">Log Aktivitas</div>
                                        </div>
                                        <div className="font-mono text-[9px] text-slate">Laravel + Blade</div>
                                    </div>
                                    <div className="col-span-8 flex flex-col justify-between rounded-xs border border-border-hairline bg-white p-2.5">
                                        <div className="flex items-center justify-between border-b border-border-hairline pb-1.5">
                                            <span className="font-display text-[11px] font-semibold text-navy">
                                                Matriks Hak Akses (RBAC)
                                            </span>
                                            <span className="font-mono text-[9px] text-blue-electric">v1.6.0</span>
                                        </div>
                                        <div className="my-auto overflow-hidden rounded-xs border border-border-hairline text-[9px]">
                                            <div className="grid grid-cols-4 border-b border-border-hairline bg-surface-soft px-2 py-1 font-semibold text-slate">
                                                <span>Peran</span>
                                                <span>Lihat</span>
                                                <span>Ubah</span>
                                                <span>Ekspor</span>
                                            </div>
                                            <div className="grid grid-cols-4 border-b border-border-hairline px-2 py-1.5">
                                                <span className="font-semibold text-navy">Administrator</span>
                                                <span className="text-blue-electric">Ya</span>
                                                <span className="text-blue-electric">Ya</span>
                                                <span className="text-blue-electric">Ya</span>
                                            </div>
                                            <div className="grid grid-cols-4 border-b border-border-hairline px-2 py-1.5">
                                                <span className="font-semibold text-navy">Supervisor</span>
                                                <span className="text-blue-electric">Ya</span>
                                                <span className="text-blue-electric">Ya</span>
                                                <span className="text-slate">Terbatas</span>
                                            </div>
                                            <div className="grid grid-cols-4 px-2 py-1.5">
                                                <span className="font-semibold text-navy">Operator</span>
                                                <span className="text-blue-electric">Ya</span>
                                                <span className="text-slate">Tidak</span>
                                                <span className="text-slate">Tidak</span>
                                            </div>
                                        </div>
                                        <div className="flex justify-between border-t border-border-hairline pt-1.5 text-[9px] text-slate">
                                            <span>Audit Trail &amp; Rate Limiting</span>
                                            <span className="font-mono text-navy">PHPUnit Ready</span>
                                        </div>
                                    </div>
                                </div>
                            )}
                    </div>
                )}
            </div>
        </div>
    );
};
