import type { ProductItem } from '@/types';
import { ProductPreview } from './product-preview';

export const ProductCard = ({ product }: { product: ProductItem }) => (
    <article className="group flex flex-col justify-between rounded-xs border border-border-hairline bg-white transition-colors hover:border-navy/35">
        <div>
            <a href={product.detail_url} className="block p-4 pb-0">
                <ProductPreview product={product} />
            </a>

            <div className="p-5 sm:p-6">
                <div className="mb-3 flex items-center justify-between gap-3">
                    <span className="inline-flex items-center gap-1.5 text-xs font-semibold tracking-wider uppercase text-blue-deep">
                        <span className="h-1.5 w-1.5 bg-blue-electric" />
                        {product.category_name}
                    </span>
                    <span className="font-mono text-xs text-slate">{product.version}</span>
                </div>

                <h3 className="font-display text-xl font-bold text-navy transition-colors group-hover:text-blue-electric">
                    <a href={product.detail_url}>{product.name}</a>
                </h3>

                <p className="mt-2 line-clamp-2 text-sm leading-relaxed text-slate-dark">
                    {product.short_description}
                </p>
            </div>
        </div>

        <div className="flex flex-wrap items-center justify-between gap-4 border-t border-border-hairline bg-surface-soft/50 px-5 py-4 sm:px-6">
            <div>
                <span className="block text-[11px] tracking-wider uppercase text-slate">Mulai dari</span>
                <span className="font-display text-lg font-bold text-navy">{product.formatted_price}</span>
            </div>

            <div className="flex items-center gap-2">
                {product.has_demo && product.demo_url && (
                    <a
                        href={product.demo_url}
                        className="inline-flex items-center justify-center rounded-xs border border-border-strong bg-white px-3.5 py-2 text-xs font-semibold text-navy hover:border-navy"
                    >
                        Lihat Demo
                    </a>
                )}
                <a
                    href={product.detail_url}
                    className="inline-flex items-center justify-center rounded-xs bg-navy px-4 py-2 text-xs font-semibold text-white hover:bg-blue-electric"
                >
                    Lihat Detail
                </a>
            </div>
        </div>
    </article>
);
