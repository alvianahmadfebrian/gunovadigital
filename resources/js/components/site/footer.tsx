import type { CategoryItem, SharedPageProps } from '@/types';

export const Footer = ({
    brandName,
    brand,
    categories,
    routes,
}: {
    brandName: string;
    brand: SharedPageProps['brand'];
    categories: CategoryItem[];
    routes: SharedPageProps['routes'];
}) => (
    <footer className="border-t border-white/10 bg-navy text-white">
        <div className="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
            <div className="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12 lg:gap-8">
                <div className="space-y-5 lg:col-span-4">
                    <div className="gunova-chamfer-tr inline-flex items-center bg-white px-4 py-2.5">
                        <img
                            src={brand.brand.logo}
                            alt={brandName}
                            width={950}
                            height={184}
                            className="h-7 w-auto select-none object-contain"
                        />
                    </div>
                    <p className="max-w-sm text-sm leading-relaxed text-white/75">
                        {brand.brand.description}
                    </p>
                    <div className="space-y-1 text-xs text-white/60">
                        <p>{brand.contact.location}</p>
                        <p>{brand.contact.hours}</p>
                    </div>
                </div>

                <div className="lg:col-span-2">
                    <h2 className="mb-4 text-xs font-semibold tracking-wider uppercase text-white/50">
                        Navigasi
                    </h2>
                    <ul className="space-y-2.5 text-sm">
                        <li>
                            <a href={routes.home} className="text-white/80 hover:text-white">
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a href={`${routes.home}#kategori-produk`} className="text-white/80 hover:text-white">
                                Kategori Solusi
                            </a>
                        </li>
                        <li>
                            <a href={`${routes.home}#tentang-kami`} className="text-white/80 hover:text-white">
                                Tentang Kami
                            </a>
                        </li>
                        <li>
                            <a href={routes.contactIndex} className="text-white/80 hover:text-white">
                                Kontak &amp; Konsultasi
                            </a>
                        </li>
                        <li>
                            <a href={`${routes.home}#portofolio-proyek`} className="text-white/80 hover:text-white">
                                Portofolio Proyek
                            </a>
                        </li>
                    </ul>
                </div>

                <div className="lg:col-span-3">
                    <h2 className="mb-4 text-xs font-semibold tracking-wider uppercase text-white/50">
                        Kategori Produk
                    </h2>
                    <ul className="space-y-2.5 text-sm">
                        {categories.map((category) => (
                            <li key={category.slug}>
                                <a
                                    href={category.url ?? `${routes.contactIndex}?topik=konsultasi-bisnis&produk=${encodeURIComponent(category.name)}`}
                                    className="text-white/80 hover:text-white"
                                >
                                    {category.name}
                                </a>
                            </li>
                        ))}
                    </ul>
                </div>

                <div className="space-y-4 lg:col-span-3">
                    <h2 className="mb-4 text-xs font-semibold tracking-wider uppercase text-white/50">
                        Kontak Resmi
                    </h2>
                    <ul className="space-y-2.5 text-sm text-white/80">
                        <li>
                            <span className="block text-xs text-white/50">Email</span>
                            <a href={`mailto:${brand.contact.email}`} className="font-medium hover:text-white">
                                {brand.contact.email}
                            </a>
                        </li>
                        <li>
                            <span className="block text-xs text-white/50">WhatsApp</span>
                            <a
                                href={`https://wa.me/${brand.contact.whatsapp_number}`}
                                target="_blank"
                                rel="noopener noreferrer"
                                className="font-medium hover:text-white"
                            >
                                {brand.contact.whatsapp_display}
                            </a>
                        </li>
                    </ul>

                    <div className="pt-2">
                        <span className="mb-2 block text-xs text-white/50">Media Sosial</span>
                        <div className="flex flex-wrap gap-2">
                            {brand.social.map((social) => (
                                <a
                                    key={social.name}
                                    href={social.url}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="inline-flex items-center rounded-xs border border-white/15 bg-white/5 px-2.5 py-1 text-xs font-medium text-white/80 hover:border-blue-electric hover:text-white"
                                >
                                    {social.name}
                                </a>
                            ))}
                        </div>
                    </div>
                </div>
            </div>

            <div className="mt-12 flex flex-col items-start justify-between gap-4 border-t border-white/10 pt-6 text-xs text-white/60 sm:flex-row sm:items-center">
                <p>
                    &copy; {brand.brand.year} {brandName}. Seluruh hak cipta dilindungi.
                </p>
                <div className="flex flex-wrap items-center gap-5">
                    <a href={routes.legalPrivacy} className="hover:text-white">
                        Kebijakan Privasi
                    </a>
                    <a href={routes.legalTerms} className="hover:text-white">
                        Syarat &amp; Ketentuan
                    </a>
                    <a href={routes.legalLicense} className="hover:text-white">
                        Informasi Lisensi
                    </a>
                </div>
            </div>
        </div>
    </footer>
);
