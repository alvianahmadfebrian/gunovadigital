@php
    $cleanWhatsapp = preg_replace('/\D+/', '', (string) ($brand['contact']['whatsapp_number'] ?? ''));
    $whatsappHref = 'https://wa.me/' . $cleanWhatsapp;
    $currentYear = date('Y');
    $shortWordmark = $brand['brand']['short_name'] ?? 'GUNOVA';
@endphp

<footer class="gunova-hover-footer-shell relative w-full overflow-hidden">
    <div class="relative z-40 mx-auto max-w-7xl px-4 pt-14 pb-8 sm:px-6 sm:pt-16 lg:px-8 lg:pt-18 lg:pb-10">
        <div class="grid grid-cols-1 gap-12 pb-12 md:grid-cols-2 md:gap-8 lg:grid-cols-4 lg:gap-14">
                {{-- Brand Column --}}
                <div class="flex flex-col space-y-4">
                    <a
                        href="{{ route('home') }}"
                        aria-label="Kembali ke beranda {{ $brand['brand']['name'] }}"
                        class="inline-flex w-fit items-center gap-3"
                    >
                        <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-lg bg-white p-1.5 shadow-xs">
                            <img
                                src="{{ asset($brand['brand']['mark']) }}"
                                alt=""
                                width="263"
                                height="263"
                                class="size-full object-contain select-none"
                            >
                        </span>
                        <span class="font-display text-2xl font-bold tracking-tight text-white">
                            {{ $shortWordmark }} <span class="text-[#4FA3FF]">DIGITAL</span>
                        </span>
                    </a>

                    <p class="text-sm leading-relaxed text-[#CBD5E1]/80">
                        {{ $brand['brand']['description'] }}
                    </p>
                </div>

                {{-- Navigation Column --}}
                <div>
                    <h2 class="font-display mb-6 text-lg font-semibold tracking-tight text-white">Navigasi</h2>
                    <ul class="space-y-3 text-sm text-[#CBD5E1]/80">
                        <li>
                            <a href="{{ route('home') }}#hero-section" class="transition-colors hover:text-[#4FA3FF]">Beranda</a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#kategori-produk" class="transition-colors hover:text-[#4FA3FF]">Solusi Digital</a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#portofolio-proyek" class="transition-colors hover:text-[#4FA3FF]">Portofolio Proyek</a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#keunggulan" class="transition-colors hover:text-[#4FA3FF]">Keunggulan</a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#pilihan-layanan" class="transition-colors hover:text-[#4FA3FF]">Pilihan Layanan</a>
                        </li>
                    </ul>
                </div>

                {{-- Information & Legal Column --}}
                <div>
                    <h2 class="font-display mb-6 text-lg font-semibold tracking-tight text-white">Informasi &amp; Layanan</h2>
                    <ul class="space-y-3 text-sm text-[#CBD5E1]/80">
                        <li>
                            <a href="{{ route('legal.privacy') }}" class="transition-colors hover:text-[#4FA3FF]">Kebijakan Privasi</a>
                        </li>
                        <li>
                            <a href="{{ route('legal.terms') }}" class="transition-colors hover:text-[#4FA3FF]">Syarat &amp; Ketentuan</a>
                        </li>
                        <li>
                            <a href="{{ route('legal.license') }}" class="transition-colors hover:text-[#4FA3FF]">Informasi Lisensi</a>
                        </li>
                        <li class="relative w-fit">
                            <a href="{{ route('contact.index', ['topik' => 'konsultasi-bisnis']) }}#konsultasi" class="transition-colors hover:text-[#4FA3FF]">Konsultasi Proyek</a>
                            <span aria-hidden="true" class="absolute top-0.5 -right-3 size-2 rounded-full bg-[#0074FF] motion-safe:animate-pulse"></span>
                        </li>
                    </ul>
                </div>

                {{-- Contact Column --}}
                <div>
                    <h2 class="font-display mb-6 text-lg font-semibold tracking-tight text-white">Hubungi Kami</h2>
                    <ul class="space-y-4 text-sm text-[#CBD5E1]/80">
                        <li class="flex items-start space-x-3">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 size-[18px] shrink-0 text-[#4FA3FF]">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <a href="mailto:{{ $brand['contact']['email'] }}" class="transition-colors hover:text-[#4FA3FF]">
                                {{ $brand['contact']['email'] }}
                            </a>
                        </li>
                        <li class="flex items-start space-x-3">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 size-[18px] shrink-0 text-[#4FA3FF]">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            <a href="{{ $whatsappHref }}" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-[#4FA3FF]">
                                {{ $brand['contact']['whatsapp_display'] }}
                            </a>
                        </li>
                        <li class="flex items-start space-x-3">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 size-[18px] shrink-0 text-[#4FA3FF]">
                                <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <span class="leading-relaxed">{{ $brand['contact']['location'] }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="my-8 border-t border-white/12">

            <div class="flex flex-col items-center justify-between gap-4 text-sm text-[#94A3B8] md:flex-row">
                <div class="flex items-center space-x-6">
                    @foreach ($brand['social'] as $social)
                        @php $socialName = strtolower($social['name']); @endphp
                        <a
                            href="{{ $social['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="{{ $social['name'] }}"
                            title="{{ $social['name'] }}"
                            class="text-[#94A3B8] transition-colors hover:text-[#4FA3FF]"
                        >
                            @if (str_contains($socialName, 'github'))
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                    <path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"/>
                                    <path d="M9 18c-4.51 2-5-2-7-2"/>
                                </svg>
                            @elseif (str_contains($socialName, 'linkedin'))
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                    <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/>
                                    <rect width="4" height="12" x="2" y="9"/>
                                    <circle cx="4" cy="4" r="2"/>
                                </svg>
                            @elseif (str_contains($socialName, 'instagram'))
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                    <rect width="20" height="20" x="2" y="2" rx="5" ry="5"/>
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                                    <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>
                                </svg>
                            @elseif (str_contains($socialName, 'facebook'))
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                                </svg>
                            @elseif (str_contains($socialName, 'tiktok'))
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                    <path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/>
                                </svg>
                            @else
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                    <circle cx="12" cy="12" r="10"/>
                                    <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/>
                                    <path d="M2 12h20"/>
                                </svg>
                            @endif
                        </a>
                    @endforeach
                </div>

                <p class="text-center md:text-left">
                    &copy; {{ $currentYear }} {{ $brand['brand']['name'] }}. Seluruh hak cipta dilindungi.
                </p>
            </div>
        </div>

    {{-- Monumental Hover Outline SVG Text Effect --}}
    <div class="relative z-30 mx-auto -mt-36 -mb-20 hidden h-[24rem] max-w-7xl px-4 sm:px-6 lg:flex lg:px-8">
        <svg
            data-hover-footer-svg
            width="100%"
            height="100%"
            viewBox="0 0 360 100"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
            class="relative z-30 cursor-pointer uppercase select-none"
        >
            <defs>
                <linearGradient id="gunovaBladeHoverGradient" gradientUnits="userSpaceOnUse" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#DCEEFF" />
                    <stop offset="28%" stop-color="#8AC9FF" />
                    <stop offset="55%" stop-color="#0074FF" />
                    <stop offset="80%" stop-color="#38BDF8" />
                    <stop offset="100%" stop-color="#003D98" />
                </linearGradient>
                <radialGradient id="gunovaBladeRevealMask" gradientUnits="userSpaceOnUse" r="24%" cx="50%" cy="50%">
                    <stop offset="0%" stop-color="white" />
                    <stop offset="100%" stop-color="black" />
                </radialGradient>
                <mask id="gunovaBladeTextMask">
                    <rect x="0" y="0" width="100%" height="100%" fill="url(#gunovaBladeRevealMask)" />
                </mask>
            </defs>

            <text
                data-hover-ghost
                x="50%"
                y="52%"
                text-anchor="middle"
                dominant-baseline="middle"
                stroke-width="0.42"
                class="font-display fill-transparent stroke-white/20 text-[74px] font-bold tracking-[-0.02em] transition-opacity duration-300"
                style="opacity: 0;"
            >
                {{ $shortWordmark }}
            </text>

            <text
                x="50%"
                y="52%"
                text-anchor="middle"
                dominant-baseline="middle"
                stroke-width="0.42"
                class="gunova-footer-stroke-anim font-display fill-transparent stroke-[#4FA3FF]/45 text-[74px] font-bold tracking-[-0.02em]"
            >
                {{ $shortWordmark }}
            </text>

            <text
                data-hover-reveal
                x="50%"
                y="52%"
                text-anchor="middle"
                dominant-baseline="middle"
                stroke="url(#gunovaBladeHoverGradient)"
                stroke-width="0.52"
                mask="url(#gunovaBladeTextMask)"
                class="font-display fill-transparent text-[74px] font-bold tracking-[-0.02em]"
                style="opacity: 0;"
            >
                {{ $shortWordmark }}
            </text>
        </svg>
    </div>

    <div aria-hidden="true" class="gunova-hover-footer-bg pointer-events-none absolute inset-0 z-0"></div>
</footer>
