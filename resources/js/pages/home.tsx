import { useState } from 'react';
import { Head, usePage } from '@inertiajs/react';
import { CoreHero } from '@/components/hero/core-hero';
import { PortfolioSection } from '@/components/portfolio';
import { CategorySection } from '@/components/site/category-section';
import { Footer } from '@/components/site/footer';
import { Navbar } from '@/components/site/navbar';
import { ProcessSection } from '@/components/process';
import { TechStackSection } from '@/components/tech-stack';
import { WhyChooseSection } from '@/components/why-choose';
import type { PortfolioProjectItem, SharedPageProps } from '@/types';

type HomePageProps = SharedPageProps & {
    portfolioProjects: PortfolioProjectItem[];
};

export default function HomePage() {
    const { props } = usePage<HomePageProps>();
    const {
        brandName,
        brand,
        categories,
        portfolioProjects,
        flash,
        routes,
    } = props;

    const [flashDismissed, setFlashDismissed] = useState(false);

    return (
        <div className="core-root flex min-h-screen flex-col bg-surface text-navy antialiased">
            <Head title={`${brandName} — Produk Digital untuk Kebutuhan Bisnis Anda`} />

            <a
                href="#main-content"
                className="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-navy focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white"
            >
                Langsung ke konten utama
            </a>

            <Navbar brandName={brandName} brand={brand} routes={routes} />

            {flash?.status && !flashDismissed && (
                <div role="status" className="border-b border-blue-electric/25 bg-blue-electric/5 text-navy">
                    <div className="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 text-sm sm:px-6 lg:px-8">
                        <div className="flex items-center gap-2.5">
                            <span className="inline-block h-2 w-2 shrink-0 bg-blue-electric" />
                            <span className="font-medium">{flash.status}</span>
                        </div>
                        <div className="flex shrink-0 items-center gap-4">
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
                <CoreHero brandName={brandName} productsUrl="#kategori-produk" portfolioUrl="#portofolio-proyek" />

                {/* 2. KATEGORI PRODUK */}
                <CategorySection
                    categories={categories}
                    contactUrl={routes.contactIndex}
                />

                {/* 3. PORTOFOLIO PROYEK */}
                <PortfolioSection
                    projects={portfolioProjects}
                    contactUrl={routes.contactIndex}
                    whatsappNumber={brand.contact.whatsapp_number}
                />

                {/* 4. WHY CHOOSE US — Asymmetric Animated Bento Grid */}
                <WhyChooseSection />

                {/* 5. DEVELOPMENT PROCESS — Scroll-Driven Timeline */}
                <ProcessSection />

                {/* 6. TECHNOLOGY STACK — Ruixen IntegrationHero */}
                <TechStackSection />

                {/* 4. TENTANG GUNOVA DIGITAL */}
                <section
                    id="tentang-kami"
                    className="scroll-mt-24 border-b border-border-hairline bg-surface-soft py-16 sm:py-20"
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
                                    {brandName} hadir sebagai studio pengembangan solusi digital yang berfokus pada
                                    perancangan sistem kerja, aplikasi web, sistem informasi, otomatisasi, dan perangkat
                                    lunak bisnis yang jelas bagi penggunanya.
                                </p>
                                <p className="text-sm leading-relaxed text-slate-dark sm:text-base">
                                    Setiap proyek dirancang secara modular agar mudah diadaptasi oleh perusahaan, UMKM,
                                    institusi pendidikan, maupun dikembangkan lanjut bersama tim Anda.
                                </p>
                            </div>

                            <div className="space-y-4 rounded-xs border border-border-hairline bg-white p-6 lg:col-span-5">
                                <h3 className="border-b border-border-hairline pb-3 font-display text-base font-bold text-navy">
                                    Fokus Pengembangan Kami
                                </h3>
                                <dl className="space-y-3 text-sm">
                                    <div className="flex justify-between gap-4 border-b border-border-hairline/70 pb-2.5">
                                        <dt className="text-slate">Aplikasi Operasional</dt>
                                        <dd className="text-right font-semibold text-navy">
                                            POS, Inventaris, Sistem Informasi
                                        </dd>
                                    </div>
                                    <div className="flex justify-between gap-4 border-b border-border-hairline/70 pb-2.5">
                                        <dt className="text-slate">Otomatisasi &amp; Integrasi</dt>
                                        <dd className="text-right font-semibold text-navy">API, Workflow, Notifikasi</dd>
                                    </div>
                                    <div className="flex justify-between gap-4 border-b border-border-hairline/70 pb-2.5">
                                        <dt className="text-slate">Website &amp; Portofolio</dt>
                                        <dd className="text-right font-semibold text-navy">Web Perusahaan &amp; Kustom</dd>
                                    </div>
                                    <div className="flex justify-between gap-4">
                                        <dt className="text-slate">Teknologi Inti</dt>
                                        <dd className="text-right font-semibold text-navy">
                                            Laravel, PHP, React, Tailwind CSS
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </div>
                </section>

                {/* 5. CALL TO ACTION */}
                <section id="kontak" className="scroll-mt-24 bg-white py-16 sm:py-20" aria-labelledby="cta-heading">
                    <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div className="flex flex-col justify-between gap-8 rounded-xs border border-border-hairline border-l-4 border-l-blue-electric bg-surface-soft/60 p-8 sm:p-10 lg:flex-row lg:items-center lg:p-12">
                            <div className="max-w-2xl space-y-2.5">
                                <h2 id="cta-heading" className="font-display text-2xl font-bold text-navy sm:text-3xl">
                                    Siap Mengembangkan Solusi Digital untuk Usaha Anda?
                                </h2>
                                <p className="text-sm leading-relaxed text-slate-dark sm:text-base">
                                    Jelajahi portofolio proyek kami atau diskusikan kebutuhan pengembangan sistem
                                    bisnis secara langsung bersama tim {brandName}.
                                </p>
                            </div>
                            <div className="flex shrink-0 flex-wrap items-center gap-3">
                                <a
                                    href="#portofolio-proyek"
                                    className="inline-flex items-center justify-center rounded-xs bg-navy px-6 py-3 text-sm font-semibold text-white hover:bg-blue-deep"
                                >
                                    Lihat Portofolio
                                </a>
                                <a
                                    href={`${routes.contactIndex}?topik=konsultasi-bisnis`}
                                    className="inline-flex items-center justify-center rounded-xs bg-blue-electric px-6 py-3 text-sm font-semibold text-white hover:bg-blue-electric-hover"
                                >
                                    Konsultasikan Proyek Anda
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
