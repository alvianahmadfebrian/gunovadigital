@php
    $categories = config('gunova_products.categories', []);
@endphp

<footer class="bg-navy text-white border-t border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8">
            {{-- Brand Identity --}}
            <div class="lg:col-span-4 space-y-5">
                <div class="inline-flex items-center bg-white px-4 py-2.5 gunova-chamfer-tr">
                    <img
                        src="{{ asset($brand['brand']['logo']) }}"
                        alt="GUNOVA DIGITAL"
                        width="950"
                        height="184"
                        class="h-7 w-auto object-contain select-none"
                    >
                </div>
                <p class="text-sm text-white/75 leading-relaxed max-w-sm">
                    {{ $brand['brand']['description'] }}
                </p>
                <div class="text-xs text-white/60 space-y-1">
                    <p>{{ $brand['contact']['location'] }}</p>
                    <p>{{ $brand['contact']['hours'] }}</p>
                </div>
            </div>

            {{-- Website Navigation --}}
            <div class="lg:col-span-2">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-white/50 mb-4">Navigasi</h2>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}" class="text-white/80 hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('home') }}#kategori-produk" class="text-white/80 hover:text-white">Kategori Solusi</a></li>
                    <li><a href="{{ route('home') }}#tentang-kami" class="text-white/80 hover:text-white">Tentang Kami</a></li>
                    <li><a href="{{ route('contact.index') }}" class="text-white/80 hover:text-white">Kontak & Konsultasi</a></li>
                    <li><a href="{{ route('home') }}#portofolio-proyek" class="text-white/80 hover:text-white">Portofolio Proyek</a></li>
                </ul>
            </div>

            {{-- Product Categories --}}
            <div class="lg:col-span-3">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-white/50 mb-4">Kategori Produk</h2>
                <ul class="space-y-2.5 text-sm">
                    @foreach ($categories as $category)
                        <li>
                            <a href="{{ route('contact.index', ['topik' => 'konsultasi-bisnis', 'produk' => $category['name']]) }}" class="text-white/80 hover:text-white">
                                {{ $category['name'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Contact & Social --}}
            <div class="lg:col-span-3 space-y-4">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-white/50 mb-4">Kontak Resmi</h2>
                <ul class="space-y-2.5 text-sm text-white/80">
                    <li>
                        <span class="block text-xs text-white/50">Email</span>
                        <a href="mailto:{{ $brand['contact']['email'] }}" class="hover:text-white font-medium">
                            {{ $brand['contact']['email'] }}
                        </a>
                    </li>
                    <li>
                        <span class="block text-xs text-white/50">WhatsApp</span>
                        <a
                            href="https://wa.me/{{ $brand['contact']['whatsapp_number'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="hover:text-white font-medium"
                        >
                            {{ $brand['contact']['whatsapp_display'] }}
                        </a>
                    </li>
                </ul>

                <div class="pt-2">
                    <span class="block text-xs text-white/50 mb-2">Media Sosial</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($brand['social'] as $social)
                            <a
                                href="{{ $social['url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center px-2.5 py-1 text-xs font-medium text-white/80 hover:text-white border border-white/15 hover:border-blue-electric bg-white/5 rounded-xs"
                            >
                                {{ $social['name'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Legal & Copyright Bottom Bar --}}
        <div class="mt-12 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs text-white/60">
            <p>&copy; {{ $brand['brand']['year'] }} {{ $brand['brand']['name'] }}. Seluruh hak cipta dilindungi.</p>
            <div class="flex flex-wrap items-center gap-5">
                <a href="{{ route('legal.privacy') }}" class="hover:text-white">Kebijakan Privasi</a>
                <a href="{{ route('legal.terms') }}" class="hover:text-white">Syarat &amp; Ketentuan</a>
                <a href="{{ route('legal.license') }}" class="hover:text-white">Informasi Lisensi</a>
            </div>
        </div>
    </div>
</footer>
