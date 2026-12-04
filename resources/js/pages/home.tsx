import { useState } from 'react';
import { Head, usePage } from '@inertiajs/react';
import { CoreHero } from '@/components/hero/core-hero';
import { Footer } from '@/components/site/footer';
import { Navbar } from '@/components/site/navbar';
import { ProductCard } from '@/components/site/product-card';
import { ProductPreview } from '@/components/site/product-preview';
import type { CategoryItem, ProductItem, SharedPageProps } from '@/types';

type HomePageProps = SharedPageProps & {
    categories: CategoryItem[];
    featuredProducts: ProductItem[];
    spotlightProduct: ProductItem | null;
};

const ADVANTAGES = [
    {
        code: '01',
        title: 'Antarmuka Mudah Digunakan',
        desc: 'Tata letak menu disusun berdasarkan alur kerja staf operasional sehingga tim baru dapat beradaptasi dengan cepat.',
    },
    {
        code: '02',
        title: 'Sesuai Alur Bisnis Nyata',
        desc: 'Setiap modul kasir, inventaris, maupun penagihan mencerminkan proses pencatatan usaha yang berlaku di lapangan.',
    },
    {
        code: '03',
        title: 'Dokumentasi Penggunaan Lengkap',
        desc: 'Disertai panduan instalasi, konfigurasi environment, struktur peran pengguna, dan penjelasan fitur dalam Bahasa Indonesia.',
    },
    {
        code: '04',
        title: 'Tampilan Responsif Lintas Perangkat',
        desc: 'Antarmuka menyesuaikan ukuran layar desktop, laptop, tablet operasional, hingga ponsel dengan rapi.',
    },
    {
        code: '05',
        title: 'Kemudahan Instalasi & Modifikasi',
        desc: 'Menggunakan tumpukan teknologi standar tanpa enkripsi kode sumber sehingga mudah di-deploy dan dikembangkan lanjut.',
    },
    {
        code: '06',
        title: 'Dukungan Teknis Sesuai Ketentuan',
        desc: 'Tersedia layanan bantuan instalasi awal dan perbaikan bug selama periode lisensi aktif melalui kanal dukungan resmi.',
    },
] as const;

export default function HomePage() {
    const { props } = usePage<HomePageProps>();
    const {
        brandName,
        brand,
        categories,
        featuredProducts,
        spotlightProduct,
        cartCount,
        csrfToken,
        flash,
        routes,
    } = props;

    const [flashDismissed, setFlashDismissed] = useState(false);

    const demoUrl = spotlightProduct?.demo_url ?? routes.productsIndex;

    return (
        <div className="core-root flex min-h-screen flex-col bg-surface text-navy antialiased">
            <Head title={`${brandName} — Produk Digital untuk Kebutuhan Bisnis Anda`} />

            <a
                href="#main-content"
                className="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-navy focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white"
            >
                Langsung ke konten utama
            </a>

            <Navbar brandName={brandName} brand={brand} cartCount={cartCount} routes={routes} />

            {flash?.status && !flashDismissed && (
                <div role="status" className="border-b border-blue-electric/25 bg-blue-electric/5 text-navy">
                    <div className="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 text-sm sm:px-6 lg:px-8">
                        <div className="flex items-center gap-2.5">
                            <span className="inline-block h-2 w-2 shrink-0 bg-blue-electric" />
                            <span className="font-medium">{flash.status}</span>
                        </div>
                        <div className="flex shrink-0 items-center gap-4">
                            <a
                                href={routes.cartIndex}
                                className="font-semibold text-blue-electric underline underline-offset-4 hover:text-blue-electric-hover"
                            >
                                Lihat Keranjang ({cartCount})
                            </a>
                            <button
                                type="button"
                                onClick={() => setFlashDismissed(true)}
                                className="cursor-pointer text-xs font-medium text-slate hover:text-navy"
                                aria-label="Tutup notifikasi"
                            >
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            )}

            <main id="main-content" className="flex-1">
                {/* 1. HERO SECTION — Isometric Core */}
                <CoreHero brandName={brandName} productsUrl={routes.productsIndex} demoUrl={demoUrl} />

                {/* 2. KATEGORI PRODUK */}
                <section className="border-b border-border-hairline bg-surface-soft" aria-labelledby="kategori-heading">
                    <div className="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                        <div className="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                            <div>
                                <h2 id="kategori-heading" className="font-display text-lg font-bold text-navy">
                                    Kategori Produk Digital
                                </h2>
                                <p className="text-sm text-slate">
                                    Pilih jenis solusi perangkat lunak sesuai kebutuhan operasional Anda.
                                </p>
                            </div>
                            <a
                                href={routes.productsIndex}
                                className="shrink-0 text-sm font-semibold text-blue-electric hover:text-blue-electric-hover"
                            >
                                Semua Produk &rarr;
                            </a>
                        </div>

                        <div className="grid grid-cols-1 border-t border-l border-border-hairline bg-white sm:grid-cols-2 lg:grid-cols-5">
                            {categories.map((category) => (
                                <a
                                    key={category.slug}
                                    href={category.url ?? `${routes.productsIndex}?kategori=${category.slug}`}
                                    className="group flex flex-col justify-between gap-2 border-r border-b border-border-hairline p-4 hover:bg-surface-soft/70"
                                >
                                    <div className="flex items-center justify-between gap-2">
                                        <span className="font-display text-sm font-bold text-navy group-hover:text-blue-electric">
                                            {category.name}
                                        </span>
                                        <span
                                            className="text-xs text-slate group-hover:text-blue-electric"
                                            aria-hidden="true"
                                        >
                                            &rarr;
                                        </span>
                                    </div>
                                    <p className="text-xs leading-relaxed text-slate">{category.summary}</p>
                                </a>
                            ))}
                        </div>
                    </div>
                </section>

                {/* 3. PRODUK UNGGULAN */}
                <section
                    className="border-b border-border-hairline bg-white py-16 sm:py-20"
                    aria-labelledby="produk-unggulan-heading"
                >
                    <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div className="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                            <div className="max-w-2xl">
                                <span className="text-xs font-semibold tracking-wider uppercase text-blue-deep">
                                    Katalog Pilihan
                                </span>
                                <h2
                                    id="produk-unggulan-heading"
                                    className="mt-1.5 font-display text-2xl font-bold text-navy sm:text-3xl"
                                >
                                    Produk Unggulan {brandName}
                                </h2>
                                <p className="mt-2 text-sm leading-relaxed text-slate-dark sm:text-base">
                                    Setiap produk dirancang dengan struktur antarmuka yang jelas, alur penggunaan
                                    praktis, dan dokumentasi teknis siap implementasi.
                                </p>
                            </div>
                            <a
                                href={routes.productsIndex}
                                className="inline-flex shrink-0 items-center justify-center rounded-xs border border-border-strong bg-white px-5 py-2.5 text-sm font-semibold text-navy hover:border-navy"
                            >
                                Lihat Seluruh Katalog
                            </a>
                        </div>

                        <div className="grid grid-cols-1 gap-6 md:grid-cols-2 lg:gap-8">
                            {featuredProducts.map((product) => (
                                <ProductCard key={product.slug} product={product} />
                            ))}
                        </div>
                    </div>
                </section>

                {/* 4. FEATURED PRODUCT SPOTLIGHT */}
                {spotlightProduct && (
                    <section
                        className="gunova-grid-bg-dark border-b border-white/10 bg-navy py-16 text-white sm:py-22"
                        aria-labelledby="spotlight-heading"
                    >
                        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                            <div className="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                                <div className="space-y-3 lg:col-span-7">
                                    <div className="flex items-center justify-between text-xs text-white/60">
                                        <span className="font-semibold tracking-wider uppercase text-blue-electric">
                                            Sorotan Produk Utama
                                        </span>
                                        <span className="font-mono">
                                            {spotlightProduct.version} · Diperbarui {spotlightProduct.updated_at}
                                        </span>
                                    </div>
                                    <ProductPreview product={spotlightProduct} dark />
                                </div>

                                <div className="space-y-6 lg:col-span-5">
                                    <div>
                                        <span className="inline-block rounded-xs border border-white/15 bg-white/10 px-2.5 py-1 text-[11px] font-semibold tracking-wider uppercase text-white">
                                            {spotlightProduct.category_name}
                                        </span>
                                        <h2
                                            id="spotlight-heading"
                                            className="mt-3 font-display text-2xl font-bold text-white sm:text-3xl"
                                        >
                                            {spotlightProduct.name}
                                        </h2>
                                        <p className="mt-2.5 text-sm leading-relaxed text-white/75 sm:text-base">
                                            {spotlightProduct.full_description?.[0] ?? spotlightProduct.short_description}
                                        </p>
                                    </div>

                                    <div className="grid grid-cols-1 gap-5 border-t border-white/15 pt-4 text-sm sm:grid-cols-2">
                                        <div>
                                            <h3 className="mb-2.5 text-xs font-semibold tracking-wider uppercase text-white/55">
                                                Fitur Utama
                                            </h3>
                                            <ul className="space-y-2 text-white/85">
                                                {spotlightProduct.features.slice(0, 3).map((feat) => (
                                                    <li key={feat.title} className="flex items-start gap-2">
                                                        <span className="mt-1.5 h-1.5 w-1.5 shrink-0 bg-blue-electric" />
                                                        <span>{feat.title}</span>
                                                    </li>
                                                ))}
                                            </ul>
                                        </div>

                                        <div>
                                            <h3 className="mb-2.5 text-xs font-semibold tracking-wider uppercase text-white/55">
                                                Manfaat &amp; Target
                                            </h3>
                                            <ul className="space-y-2 text-white/85">
                                                {spotlightProduct.benefits.slice(0, 2).map((benefit) => (
                                                    <li key={benefit} className="flex items-start gap-2">
                                                        <span className="mt-1.5 h-1.5 w-1.5 shrink-0 bg-white/40" />
                                                        <span>{benefit}</span>
                                                    </li>
                                                ))}
                                                <li className="pt-1 text-xs text-white/60">
                                                    Cocok untuk: {spotlightProduct.target_users.slice(0, 2).join(', ')}.
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div className="flex flex-wrap items-center justify-between gap-4 border-t border-white/15 pt-5">
                                        <div>
                                            <span className="block text-xs text-white/55">Lisensi Bisnis Tunggal</span>
                                            <span className="font-display text-2xl font-bold text-white">
                                                {spotlightProduct.formatted_price}
                                            </span>
                                        </div>

                                        <div className="flex flex-wrap items-center gap-2.5">
                                            {spotlightProduct.demo_url && (
                                                <a
                                                    href={spotlightProduct.demo_url}
                                                    className="inline-flex items-center justify-center rounded-xs border border-white/25 px-4 py-2.5 text-sm font-semibold text-white hover:border-white"
                                                >
                                                    Coba Demo
                                                </a>
                                            )}
                                            <form action={routes.cartAdd} method="POST">
                                                <input type="hidden" name="_token" value={csrfToken} />
                                                <input type="hidden" name="slug" value={spotlightProduct.slug} />
                                                <input type="hidden" name="license" value="standard" />
                                                <input type="hidden" name="redirect_to" value="cart" />
                                                <button
                                                    type="submit"
                                                    className="inline-flex cursor-pointer items-center justify-center rounded-xs bg-blue-electric px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-electric-hover"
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
                )}

                {/* 5. KEUNGGULAN GUNOVA DIGITAL */}
                <section
                    className="border-b border-border-hairline bg-white py-16 sm:py-20"
                    aria-labelledby="keunggulan-heading"
                >
                    <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div className="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12">
                            <div className="space-y-4 lg:col-span-5">
                                <span className="text-xs font-semibold tracking-wider uppercase text-blue-deep">
                                    Standar Pengembangan
                                </span>
                                <h2
                                    id="keunggulan-heading"
                                    className="font-display text-2xl leading-snug font-bold text-navy sm:text-3xl"
                                >
                                    Dibangun dengan Kejelasan Struktur dan Kebutuhan Operasional Nyata
                                </h2>
                                <p className="text-sm leading-relaxed text-slate-dark sm:text-base">
                                    Kami memprioritaskan keandalan fungsi harian, keterbacaan kode sumber, dan
                                    kelengkapan dokumentasi agar produk dapat langsung dioperasikan oleh bisnis
                                    maupun tim teknis Anda.
                                </p>
                                <div className="pt-2">
                                    <a
                                        href={routes.about}
                                        className="text-sm font-semibold text-blue-electric hover:text-blue-electric-hover"
                                    >
                                        Pelajari Pendekatan Pengembangan Kami &rarr;
                                    </a>
                                </div>
                            </div>

                            <div className="border-t border-l border-border-hairline lg:col-span-7">
                                <div className="grid grid-cols-1 sm:grid-cols-2">
                                    {ADVANTAGES.map((item) => (
                                        <div key={item.code} className="border-r border-b border-border-hairline p-5 sm:p-6">
                                            <span className="font-mono text-xs font-semibold text-blue-electric">
                                                {item.code}
                                            </span>
                                            <h3 className="mt-2 font-display text-base font-bold text-navy">
                                                {item.title}
                                            </h3>
                                            <p className="mt-1.5 text-sm leading-relaxed text-slate-dark">
                                                {item.desc}
                                            </p>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {/* 6. TENTANG GUNOVA DIGITAL */}
                <section
                    className="border-b border-border-hairline bg-surface-soft py-16 sm:py-20"
                    aria-labelledby="tentang-ringkas-heading"
                >
                    <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div className="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-12">
                            <div className="space-y-4 lg:col-span-7">
                                <span className="text-xs font-semibold tracking-wider uppercase text-blue-deep">
                                    Tentang Brand
                                </span>
                                <h2
                                    id="tentang-ringkas-heading"
                                    className="font-display text-2xl font-bold text-navy sm:text-3xl"
                                >
                                    Studio Pengembang Perangkat Lunak Bisnis yang Terstruktur
                                </h2>
                                <p className="text-sm leading-relaxed text-slate-dark sm:text-base">
                                    {brandName} hadir sebagai studio pengembangan produk digital yang berfokus pada
                                    pembuatan sistem kerja, aplikasi web siap pakai, website template, dan source code
                                    berkualitas produksi. Kami percaya perangkat lunak bisnis yang baik adalah sistem
                                    yang dapat dipahami penggunanya tanpa kerumitan yang tidak perlu.
                                </p>
                                <p className="text-sm leading-relaxed text-slate-dark sm:text-base">
                                    Setiap produk dirancang secara modular agar dapat digunakan langsung oleh pemilik
                                    usaha maupun dijadikan fondasi pengembangan lanjutan oleh tim developer atau
                                    agensi teknologi.
                                </p>
                                <div className="pt-2">
                                    <a
                                        href={routes.about}
                                        className="inline-flex items-center justify-center rounded-xs border border-border-strong bg-white px-5 py-2.5 text-sm font-semibold text-navy hover:border-navy"
                                    >
                                        Baca Profil {brandName}
                                    </a>
                                </div>
                            </div>

                            <div className="space-y-4 rounded-xs border border-border-hairline bg-white p-6 lg:col-span-5">
                                <h3 className="border-b border-border-hairline pb-3 font-display text-base font-bold text-navy">
                                    Fokus Pengembangan Kami
                                </h3>
                                <dl className="space-y-3 text-sm">
                                    <div className="flex justify-between gap-4 border-b border-border-hairline/70 pb-2.5">
                                        <dt className="text-slate">Aplikasi Operasional</dt>
                                        <dd className="text-right font-semibold text-navy">
                                            POS, Inventaris, ERP Ringkas
                                        </dd>
                                    </div>
                                    <div className="flex justify-between gap-4 border-b border-border-hairline/70 pb-2.5">
                                        <dt className="text-slate">Aset Developer</dt>
                                        <dd className="text-right font-semibold text-navy">Admin Kit &amp; Source Code</dd>
                                    </div>
                                    <div className="flex justify-between gap-4 border-b border-border-hairline/70 pb-2.5">
                                        <dt className="text-slate">Tampilan Perusahaan</dt>
                                        <dd className="text-right font-semibold text-navy">Website Template B2B</dd>
                                    </div>
                                    <div className="flex justify-between gap-4">
                                        <dt className="text-slate">Teknologi Inti</dt>
                                        <dd className="text-right font-semibold text-navy">
                                            Laravel, PHP, Tailwind CSS
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </div>
                </section>

                {/* 7. CALL TO ACTION */}
                <section className="bg-white py-16 sm:py-20" aria-labelledby="cta-heading">
                    <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div className="flex flex-col justify-between gap-8 rounded-xs border border-border-hairline border-l-4 border-l-blue-electric bg-surface-soft/60 p-8 sm:p-10 lg:flex-row lg:items-center lg:p-12">
                            <div className="max-w-2xl space-y-2.5">
                                <h2 id="cta-heading" className="font-display text-2xl font-bold text-navy sm:text-3xl">
                                    Siap Memilih Solusi Digital untuk Usaha Anda?
                                </h2>
                                <p className="text-sm leading-relaxed text-slate-dark sm:text-base">
                                    Telusuri katalog produk kami untuk melihat spesifikasi lengkap, coba mode demo
                                    interaktif, atau diskusikan kebutuhan penyesuaian sistem bersama tim {brandName}.
                                </p>
                            </div>
                            <div className="flex shrink-0 flex-wrap items-center gap-3">
                                <a
                                    href={routes.productsIndex}
                                    className="inline-flex items-center justify-center rounded-xs bg-navy px-6 py-3 text-sm font-semibold text-white hover:bg-blue-deep"
                                >
                                    Jelajahi Katalog
                                </a>
                                <a
                                    href={routes.contactIndex}
                                    className="inline-flex items-center justify-center rounded-xs bg-blue-electric px-6 py-3 text-sm font-semibold text-white hover:bg-blue-electric-hover"
                                >
                                    Hubungi Tim Kami
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
            </main>

            <Footer brandName={brandName} brand={brand} categories={categories} routes={routes} />
        </div>
    );
}
