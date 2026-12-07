@php
    $homeUrl = route('home');
    $navItems = [
        ['label' => 'Beranda', 'href' => $homeUrl . '#hero-section', 'active' => request()->routeIs('home')],
        ['label' => 'Solusi', 'href' => $homeUrl . '#kategori-produk', 'active' => false],
        ['label' => 'Portofolio', 'href' => $homeUrl . '#portofolio-proyek', 'active' => false],
        ['label' => 'Tentang Kami', 'href' => $homeUrl . '#tentang-kami', 'active' => false],
        ['label' => 'Kontak', 'href' => route('contact.index'), 'active' => request()->routeIs('contact.*')],
    ];
    $consultationHref = route('contact.index', ['topik' => 'konsultasi-bisnis']) . '#konsultasi';
@endphp

<header id="gunova-navbar" data-splash-reveal class="sticky top-0 z-40">
    <div id="gunova-navbar-bar" class="gunova-nav-bar">
        <nav
            aria-label="Navigasi utama"
            class="mx-auto flex h-18 max-w-7xl items-center justify-between px-4 sm:px-6 lg:h-22 lg:px-8"
        >
            {{-- Left: Official GUNOVA DIGITAL Logo --}}
            <a
                href="{{ route('home') }}"
                aria-label="Beranda GUNOVA DIGITAL"
                class="inline-flex shrink-0 items-center py-1 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-electric"
            >
                <img
                    src="{{ asset($brand['brand']['logo']) }}"
                    alt="GUNOVA DIGITAL"
                    width="950"
                    height="184"
                    class="h-7 w-auto select-none object-contain sm:h-8"
                >
            </a>

            {{-- Center: Navigation Links --}}
            <ul class="hidden items-center gap-9 lg:flex">
                @foreach ($navItems as $item)
                    <li>
                        <a
                            href="{{ $item['href'] }}"
                            data-nav-active="{{ $item['active'] ? 'true' : 'false' }}"
                            class="inline-flex items-center py-2 text-[15.5px] transition-colors duration-200 focus-visible:text-blue-electric focus-visible:outline-none {{ $item['active'] ? 'font-semibold text-blue-electric' : 'font-medium text-navy hover:text-blue-electric' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            {{-- Right: Konsultasi CTA (Syntra pill button) --}}
            <div class="flex items-center gap-2 sm:gap-3">
                <a
                    href="{{ $consultationHref }}"
                    class="gunova-flip inline-flex h-11 items-center rounded-full bg-navy px-5 text-[14.5px] font-medium text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-electric sm:h-12 sm:px-6 sm:text-[15.5px]"
                >
                    <span class="gunova-flip-box">
                        <span class="gunova-flip-face gap-2">
                            <span>Konsultasi</span>
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </span>
                        <span aria-hidden="true" class="gunova-flip-face gunova-flip-back gap-2">
                            <span>Konsultasi</span>
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </span>
                    </span>
                </a>

                <button
                    type="button"
                    id="mobile-menu-toggle"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="gunova-mobile-menu"
                    class="grid size-11 cursor-pointer place-items-center rounded-full text-navy lg:hidden"
                >
                    <svg id="mobile-menu-icon-open" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="mobile-menu-icon-close" class="hidden size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </nav>

        <div
            id="gunova-mobile-menu"
            data-open="false"
            aria-hidden="true"
            class="gunova-mobile-drawer mx-auto max-w-7xl px-4 pb-5 sm:px-6 lg:hidden"
        >
            <ul class="flex flex-col border-t border-navy/10 pt-2">
                @foreach ($navItems as $item)
                    <li>
                        <a
                            href="{{ $item['href'] }}"
                            data-mobile-nav-link
                            class="flex h-12 items-center text-[16px] {{ $item['active'] ? 'font-semibold text-blue-electric' : 'text-navy hover:text-blue-electric' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</header>
