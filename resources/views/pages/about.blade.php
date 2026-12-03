@extends('layouts.app')

@section('title', 'Tentang Kami — GUNOVA DIGITAL')
@section('meta_description', 'Profil studio pengembang produk digital GUNOVA DIGITAL: identitas brand, visi dan misi, pendekatan pengembangan perangkat lunak, komitmen kualitas, dan kompetensi teknologi.')

@section('content')
    {{-- Page Header --}}
    <section class="bg-surface-soft border-b border-border-hairline">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                <div class="lg:col-span-8 space-y-3">
                    <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-blue-deep">
                        <span class="w-2 h-2 bg-blue-electric"></span>
                        <span>Tentang Kami</span>
                    </div>
                    <h1 class="font-display text-3xl sm:text-4xl font-bold text-navy leading-tight">
                        Studio Pengembang Produk Digital untuk Kebutuhan Operasional Bisnis
                    </h1>
                    <p class="text-sm sm:text-base text-slate-dark leading-relaxed max-w-2xl">
                        GUNOVA DIGITAL berfokus pada perancangan dan pengembangan aplikasi web, sistem informasi, dashboard administrasi, website template, dan source code yang terstruktur serta mudah diimplementasikan.
                    </p>
                </div>

                <div class="lg:col-span-4 lg:text-right">
                    <div class="inline-flex items-center bg-white border border-border-hairline px-5 py-3 gunova-chamfer-tr">
                        <img
                            src="{{ asset($brand['brand']['logo']) }}"
                            alt="GUNOVA DIGITAL"
                            width="950"
                            height="184"
                            class="h-8 w-auto object-contain select-none"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Brand Identity & Background --}}
    <section class="bg-white py-14 sm:py-18 border-b border-border-hairline">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">
                <div class="lg:col-span-5 space-y-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-blue-deep">Identitas &amp; Latar Belakang</span>
                    <h2 class="font-display text-2xl font-bold text-navy">
                        Perangkat Lunak yang Jelas, Praktis, dan Dapat Dipelihara
                    </h2>
                </div>

                <div class="lg:col-span-7 space-y-4 text-sm sm:text-base text-slate-dark leading-relaxed">
                    <p>
                        GUNOVA DIGITAL dibentuk untuk menjawab kebutuhan pelaku usaha maupun tim pengembang akan perangkat lunak bisnis yang tidak rumit saat dipakai sehari-hari, namun memiliki fondasi teknis yang rapi di balik layar.
                    </p>
                    <p>
                        Banyak usaha membutuhkan sistem kasir, pencatatan gudang, pengelolaan proyek, atau panel administrasi internal tanpa harus membangun seluruh sistem dari nol dengan biaya dan waktu panjang. Di sisi lain, developer sering memerlukan basis source code yang bersih untuk mempercepat penyelesaian proyek klien.
                    </p>
                    <p>
                        Melalui pendekatan studio produk, setiap solusi yang kami rilis melewati perancangan antarmuka, penyusunan struktur basis data, penulisan kode modular, serta penyusunan dokumentasi teknis dalam Bahasa Indonesia.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Vision & Mission --}}
    <section class="bg-navy text-white py-14 sm:py-18 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">
                <div class="lg:col-span-5 space-y-4">
                    <span class="text-xs font-semibold uppercase tracking-wider text-blue-electric">Visi</span>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold leading-snug">
                        Menjadi mitra penyedia produk digital yang mengutamakan kegunaan nyata, keteraturan sistem, dan keandalan jangka panjang.
                    </h2>
                </div>

                <div class="lg:col-span-7 space-y-4 border-t lg:border-t-0 lg:border-l border-white/15 pt-8 lg:pt-0 lg:pl-10">
                    <span class="text-xs font-semibold uppercase tracking-wider text-blue-electric">Misi Pengembangan</span>
                    <ul class="space-y-4 text-sm sm:text-base text-white/85">
                        <li class="flex items-start gap-3">
                            <span class="font-mono text-xs text-blue-electric mt-1">01</span>
                            <span>Menghadirkan aplikasi bisnis dan source code dengan antarmuka yang ringkas serta alur kerja yang sesuai praktik operasional.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="font-mono text-xs text-blue-electric mt-1">02</span>
                            <span>Menjaga standar penulisan kode yang bersih, terstruktur, dan bebas dari penguncian kode (tanpa obfuscation) agar mudah dikembangkan lebih lanjut.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="font-mono text-xs text-blue-electric mt-1">03</span>
                            <span>Menyediakan dokumentasi instalasi dan panduan penggunaan yang jelas agar pelanggan dapat mengoperasikan sistem secara mandiri.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Engineering Approach (4-Stage Horizontal Process) --}}
    <section class="bg-white py-14 sm:py-18 border-b border-border-hairline">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10 space-y-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-blue-deep">Metodologi</span>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-navy">Pendekatan Pengembangan Produk</h2>
                <p class="text-sm sm:text-base text-slate-dark">Setiap produk di katalog GUNOVA DIGITAL melewati empat tahapan kerja terukur sebelum dirilis.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 border-t border-l border-border-hairline">
                @php
                    $stages = [
                        ['step' => 'Tahap 01', 'title' => 'Pemetaan Alur Kerja', 'desc' => 'Mengidentifikasi proses inti pengguna—seperti kasir, mutasi stok, atau penagihan—agar tidak ada langkah yang mubazir.'],
                        ['step' => 'Tahap 02', 'title' => 'Desain Antarmuka Geometris', 'desc' => 'Menyusun hierarki tipografi, tabel data, dan komponen form yang nyaman dibaca dalam penggunaan harian.'],
                        ['step' => 'Tahap 03', 'title' => 'Implementasi Modular', 'desc' => 'Membangun logika backend, validasi input, dan skema database dengan konvensi kerangka kerja modern.'],
                        ['step' => 'Tahap 04', 'title' => 'Pengujian & Dokumentasi', 'desc' => 'Memverifikasi skenario fungsional utama serta menyusun panduan instalasi dan penggunaan yang siap diikuti.'],
                    ];
                @endphp
                @foreach ($stages as $stage)
                    <div class="p-6 border-r border-b border-border-hairline space-y-2.5">
                        <span class="inline-block font-mono text-xs font-semibold text-blue-electric">{{ $stage['step'] }}</span>
                        <h3 class="font-display text-base font-bold text-navy">{{ $stage['title'] }}</h3>
                        <p class="text-sm text-slate-dark leading-relaxed">{{ $stage['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Quality Commitment & Technology Competencies --}}
    <section class="bg-surface-soft py-14 sm:py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">
                <div class="lg:col-span-6 bg-white border border-border-hairline p-6 sm:p-8 rounded-xs space-y-4">
                    <span class="text-xs font-semibold uppercase tracking-wider text-blue-deep">Komitmen Kualitas</span>
                    <h2 class="font-display text-2xl font-bold text-navy">Prinsip Kualitas di Setiap Rilis</h2>
                    <ul class="space-y-3 text-sm text-slate-dark leading-relaxed">
                        <li class="flex items-start gap-2.5">
                            <span class="w-1.5 h-1.5 bg-blue-electric mt-2 shrink-0"></span>
                            <span><strong>Transparansi Spesifikasi:</strong> Persyaratan sistem, daftar file yang diterima, dan cakupan lisensi dijelaskan secara terbuka sebelum pembelian.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-1.5 h-1.5 bg-blue-electric mt-2 shrink-0"></span>
                            <span><strong>Responsivitas &amp; Keterbacaan:</strong> Pengujian dilakukan pada resolusi desktop, laptop, tablet, dan ponsel.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-1.5 h-1.5 bg-blue-electric mt-2 shrink-0"></span>
                            <span><strong>Keamanan Dasar Aplikasi:</strong> Penerapan validasi server-side, proteksi CSRF, sanitasi keluaran template, dan kontrol akses peran.</span>
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-6 bg-white border border-border-hairline p-6 sm:p-8 rounded-xs space-y-5">
                    <span class="text-xs font-semibold uppercase tracking-wider text-blue-deep">Kompetensi Teknis</span>
                    <h2 class="font-display text-2xl font-bold text-navy">Teknologi yang Kami Gunakan</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="p-4 bg-surface-soft border border-border-hairline rounded-xs">
                            <h3 class="font-display font-bold text-navy">Backend &amp; Arsitektur</h3>
                            <p class="mt-1 text-xs text-slate-dark leading-relaxed">PHP 8.3+, Laravel Framework, REST API, Role-Based Access Control, PDF &amp; CSV Reporting.</p>
                        </div>
                        <div class="p-4 bg-surface-soft border border-border-hairline rounded-xs">
                            <h3 class="font-display font-bold text-navy">Antarmuka &amp; Frontend</h3>
                            <p class="mt-1 text-xs text-slate-dark leading-relaxed">HTML5 Semantik, Tailwind CSS, Blade Components, JavaScript modular, aksesibilitas UI.</p>
                        </div>
                        <div class="p-4 bg-surface-soft border border-border-hairline rounded-xs">
                            <h3 class="font-display font-bold text-navy">Basis Data</h3>
                            <p class="mt-1 text-xs text-slate-dark leading-relaxed">MySQL, MariaDB, PostgreSQL, SQLite, perancangan migrasi dan indeksasi terstruktur.</p>
                        </div>
                        <div class="p-4 bg-surface-soft border border-border-hairline rounded-xs">
                            <h3 class="font-display font-bold text-navy">Pengujian &amp; Build</h3>
                            <p class="mt-1 text-xs text-slate-dark leading-relaxed">PHPUnit feature tests, Vite asset bundling, serta panduan deployment server Nginx/Apache.</p>
                        </div>
                    </div>

                    <div class="pt-2 flex flex-wrap gap-3">
                        <a href="{{ route('products.index') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-navy hover:bg-blue-deep rounded-xs">
                            Lihat Katalog Produk
                        </a>
                        <a href="{{ route('contact.index') }}" class="px-5 py-2.5 text-sm font-semibold text-navy border border-border-strong hover:border-navy rounded-xs">
                            Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
