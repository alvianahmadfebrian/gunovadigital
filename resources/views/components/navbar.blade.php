<header data-splash-reveal class="sticky top-0 z-40 bg-white/95 backdrop-blur-xs border-b border-border-hairline">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-18 flex items-center justify-between gap-6">
            {{-- Official GUNOVA DIGITAL Logo (Original proportions & colors preserved) --}}
            <a href="{{ route('home') }}" class="inline-flex items-center shrink-0 py-1" aria-label="Beranda GUNOVA DIGITAL">
                <img
                    src="{{ asset($brand['brand']['logo']) }}"
                    alt="GUNOVA DIGITAL"
                    width="950"
                    height="184"
                    class="h-7 sm:h-8 w-auto object-contain select-none"
                >
            </a>

            {{-- Primary Desktop Navigation --}}
            <nav class="hidden md:flex items-center gap-7" aria-label="Navigasi utama">
                @php
                    $navItems = [
                        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
                        ['label' => 'Produk', 'route' => 'products.index', 'active' => request()->routeIs('products.*')],
                        ['label' => 'Tentang Kami', 'route' => 'about', 'active' => request()->routeIs('about')],
                        ['label' => 'Kontak', 'route' => 'contact.index', 'active' => request()->routeIs('contact.*')],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="relative py-2 text-sm font-medium tracking-tight {{ $item['active'] ? 'text-navy font-semibold' : 'text-slate-dark hover:text-navy' }}"
                    >
                        {{ $item['label'] }}
                        @if ($item['active'])
                            <span class="absolute left-0 right-0 -bottom-[1.125rem] h-0.5 bg-blue-electric" aria-hidden="true"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            {{-- Desktop Actions --}}
            <div class="hidden md:flex items-center gap-3 shrink-0">
                <a
                    href="{{ route('cart.index') }}"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-sm font-medium text-navy border border-border-hairline hover:border-navy/40 bg-surface-soft/60 hover:bg-surface-soft rounded-xs"
                    aria-label="Keranjang pemesanan ({{ $cartCount }} item)"
                >
                    <svg class="w-4 h-4 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="square" stroke-linejoin="miter" d="M6 6h15l-1.5 9h-12L5 3H2" />
                        <circle cx="9" cy="20" r="1.5" />
                        <circle cx="18" cy="20" r="1.5" />
                    </svg>
                    <span>Keranjang</span>
                    <span class="inline-flex items-center justify-center min-w-5 h-5 px-1 text-xs font-semibold {{ $cartCount > 0 ? 'bg-blue-electric text-white' : 'bg-border-hairline text-slate-dark' }} rounded-xs">
                        {{ $cartCount }}
                    </span>
                </a>

                <a
                    href="{{ route('contact.index', ['topik' => 'konsultasi-bisnis']) }}"
                    class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-blue-electric hover:bg-blue-electric-hover rounded-xs"
                >
                    Konsultasi
                </a>
            </div>

            {{-- Mobile Controls --}}
            <div class="flex md:hidden items-center gap-2">
                <a
                    href="{{ route('cart.index') }}"
                    class="inline-flex items-center gap-1.5 px-2.5 py-2 text-xs font-semibold text-navy border border-border-hairline rounded-xs"
                    aria-label="Keranjang ({{ $cartCount }} item)"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="square" d="M6 6h15l-1.5 9h-12L5 3H2" />
                        <circle cx="9" cy="20" r="1.5" />
                        <circle cx="18" cy="20" r="1.5" />
                    </svg>
                    <span>{{ $cartCount }}</span>
                </a>

                <button
                    type="button"
                    id="mobile-menu-toggle"
                    aria-expanded="false"
                    aria-controls="mobile-menu-panel"
                    class="inline-flex items-center justify-center p-2 border border-border-hairline text-navy hover:bg-surface-soft rounded-xs cursor-pointer"
                    aria-label="Buka menu navigasi"
                >
                    <svg id="mobile-menu-icon-open" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="square" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg id="mobile-menu-icon-close" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="square" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Menu Panel --}}
    <div id="mobile-menu-panel" class="hidden md:hidden border-t border-border-hairline bg-white">
        <nav class="max-w-7xl mx-auto px-4 py-4 flex flex-col gap-1" aria-label="Navigasi seluler">
            <a href="{{ route('home') }}" class="px-3 py-2.5 text-sm font-medium rounded-xs {{ request()->routeIs('home') ? 'bg-surface-soft text-navy font-semibold border-l-2 border-blue-electric' : 'text-slate-dark hover:bg-surface-soft' }}">
                Beranda
            </a>
            <a href="{{ route('products.index') }}" class="px-3 py-2.5 text-sm font-medium rounded-xs {{ request()->routeIs('products.*') ? 'bg-surface-soft text-navy font-semibold border-l-2 border-blue-electric' : 'text-slate-dark hover:bg-surface-soft' }}">
                Produk
            </a>
            <a href="{{ route('about') }}" class="px-3 py-2.5 text-sm font-medium rounded-xs {{ request()->routeIs('about') ? 'bg-surface-soft text-navy font-semibold border-l-2 border-blue-electric' : 'text-slate-dark hover:bg-surface-soft' }}">
                Tentang Kami
            </a>
            <a href="{{ route('contact.index') }}" class="px-3 py-2.5 text-sm font-medium rounded-xs {{ request()->routeIs('contact.*') ? 'bg-surface-soft text-navy font-semibold border-l-2 border-blue-electric' : 'text-slate-dark hover:bg-surface-soft' }}">
                Kontak
            </a>
            <div class="pt-3 mt-2 border-t border-border-hairline">
                <a href="{{ route('contact.index', ['topik' => 'konsultasi-bisnis']) }}" class="w-full inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-white bg-blue-electric hover:bg-blue-electric-hover rounded-xs">
                    Konsultasi Kebutuhan Bisnis
                </a>
            </div>
        </nav>
    </div>
</header>
