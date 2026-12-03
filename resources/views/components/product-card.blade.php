@props([
    'product',
])

@php
    use App\Services\ProductCatalog;
@endphp

<article class="group bg-white border border-border-hairline hover:border-navy/35 rounded-xs flex flex-col justify-between transition-colors">
    <div>
        {{-- Preview Frame --}}
        <a href="{{ route('products.show', $product['slug']) }}" class="block p-4 pb-0">
            <x-product-preview :product="$product" variant="card" />
        </a>

        {{-- Product Meta & Description --}}
        <div class="p-5 sm:p-6">
            <div class="flex items-center justify-between gap-3 mb-3">
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-blue-deep">
                    <span class="w-1.5 h-1.5 bg-blue-electric"></span>
                    {{ $product['category_name'] }}
                </span>
                <span class="text-xs font-mono text-slate">{{ $product['version'] }}</span>
            </div>

            <h3 class="font-display text-xl font-bold text-navy group-hover:text-blue-electric transition-colors">
                <a href="{{ route('products.show', $product['slug']) }}">
                    {{ $product['name'] }}
                </a>
            </h3>

            <p class="mt-2 text-sm text-slate-dark leading-relaxed line-clamp-2">
                {{ $product['short_description'] }}
            </p>
        </div>
    </div>

    {{-- Pricing & Actions --}}
    <div class="px-5 sm:px-6 py-4 border-t border-border-hairline bg-surface-soft/50 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="block text-[11px] uppercase tracking-wider text-slate">Mulai dari</span>
            <span class="font-display text-lg font-bold text-navy">{{ ProductCatalog::formatRupiah((int) $product['price']) }}</span>
        </div>

        <div class="flex items-center gap-2">
            @if ($product['has_demo'] ?? false)
                <a
                    href="{{ route('products.demo', $product['slug']) }}"
                    class="inline-flex items-center justify-center px-3.5 py-2 text-xs font-semibold text-navy bg-white border border-border-strong hover:border-navy rounded-xs"
                >
                    Lihat Demo
                </a>
            @endif
            <a
                href="{{ route('products.show', $product['slug']) }}"
                class="inline-flex items-center justify-center px-4 py-2 text-xs font-semibold text-white bg-navy hover:bg-blue-electric rounded-xs"
            >
                Lihat Detail
            </a>
        </div>
    </div>
</article>
