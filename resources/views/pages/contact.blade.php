@extends('layouts.app')

@section('title', 'Kontak & Konsultasi — GUNOVA DIGITAL')
@section('meta_description', 'Hubungi GUNOVA DIGITAL untuk pertanyaan produk, konsultasi kebutuhan sistem bisnis, informasi lisensi agensi, atau dukungan teknis.')

@section('content')
    {{-- Page Header --}}
    <section class="bg-surface-soft border-b border-border-hairline">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
            <div class="max-w-3xl space-y-3">
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-blue-deep">
                    <span class="w-2 h-2 bg-blue-electric"></span>
                    <span>Kontak &amp; Konsultasi</span>
                </div>
                <h1 class="font-display text-3xl sm:text-4xl font-bold text-navy">
                    Hubungi Tim GUNOVA DIGITAL
                </h1>
                <p class="text-sm sm:text-base text-slate-dark leading-relaxed">
                    Ajukan pertanyaan terkait spesifikasi produk, konsultasi kesesuaian sistem untuk bisnis Anda, atau permintaan penawaran lisensi multi-cabang.
                </p>
            </div>
        </div>
    </section>

    <section class="bg-white py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">
                {{-- Left Column: Contact Form --}}
                <div class="lg:col-span-7">
                    @if (session('contact_success'))
                        <div role="alert" class="mb-6 p-5 border border-blue-electric bg-blue-electric/5 rounded-xs space-y-1.5">
                            <h2 class="font-display text-base font-bold text-navy">Pesan Berhasil Dikirim</h2>
                            <p class="text-sm text-slate-dark">{{ session('contact_success') }}</p>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="mb-6 p-4 border border-red-300 bg-red-50 text-red-900 rounded-xs text-sm">
                            <p class="font-semibold">Mohon periksa kembali isian formulir:</p>
                            <ul class="mt-1.5 list-disc list-inside space-y-0.5 text-xs">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="border border-border-hairline p-6 sm:p-8 rounded-xs space-y-5 bg-white" data-loading-form>
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="contact-name" class="block text-xs font-semibold uppercase tracking-wider text-navy mb-1.5">
                                    Nama Lengkap <span class="text-blue-electric">*</span>
                                </label>
                                <input
                                    id="contact-name"
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    placeholder="Nama lengkap Anda"
                                    class="w-full px-3.5 py-2.5 text-sm border {{ $errors->has('name') ? 'border-red-500' : 'border-border-strong' }} focus:border-blue-electric focus:outline-none rounded-xs text-navy"
                                >
                                @error('name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="contact-email" class="block text-xs font-semibold uppercase tracking-wider text-navy mb-1.5">
                                    Alamat Email <span class="text-blue-electric">*</span>
                                </label>
                                <input
                                    id="contact-email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="nama@perusahaan.com"
                                    class="w-full px-3.5 py-2.5 text-sm border {{ $errors->has('email') ? 'border-red-500' : 'border-border-strong' }} focus:border-blue-electric focus:outline-none rounded-xs text-navy"
                                >
                                @error('email')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="contact-whatsapp" class="block text-xs font-semibold uppercase tracking-wider text-navy mb-1.5">
                                    Nomor WhatsApp
                                </label>
                                <input
                                    id="contact-whatsapp"
                                    type="text"
                                    name="whatsapp"
                                    value="{{ old('whatsapp') }}"
                                    placeholder="0812xxxxxxxx"
                                    class="w-full px-3.5 py-2.5 text-sm border {{ $errors->has('whatsapp') ? 'border-red-500' : 'border-border-strong' }} focus:border-blue-electric focus:outline-none rounded-xs text-navy"
                                >
                                @error('whatsapp')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="contact-company" class="block text-xs font-semibold uppercase tracking-wider text-navy mb-1.5">
                                    Nama Usaha / Instansi
                                </label>
                                <input
                                    id="contact-company"
                                    type="text"
                                    name="company"
                                    value="{{ old('company') }}"
                                    placeholder="Opsional"
                                    class="w-full px-3.5 py-2.5 text-sm border border-border-strong focus:border-blue-electric focus:outline-none rounded-xs text-navy"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="contact-topic" class="block text-xs font-semibold uppercase tracking-wider text-navy mb-1.5">
                                    Topik Keperluan <span class="text-blue-electric">*</span>
                                </label>
                                @php
                                    $currentTopic = old('topic', $selectedTopic);
                                @endphp
                                <select
                                    id="contact-topic"
                                    name="topic"
                                    required
                                    class="w-full px-3.5 py-2.5 text-sm border border-border-strong focus:border-blue-electric focus:outline-none rounded-xs text-navy bg-white"
                                >
                                    <option value="pertanyaan-produk" @selected($currentTopic === 'pertanyaan-produk')>Pertanyaan Spesifikasi Produk</option>
                                    <option value="konsultasi-bisnis" @selected($currentTopic === 'konsultasi-bisnis')>Konsultasi Kebutuhan Bisnis</option>
                                    <option value="lisensi-agensi" @selected($currentTopic === 'lisensi-agensi')>Lisensi Multi-Cabang / Agensi</option>
                                    <option value="dukungan-teknis" @selected($currentTopic === 'dukungan-teknis')>Dukungan Teknis &amp; Instalasi</option>
                                </select>
                            </div>

                            <div>
                                <label for="contact-product" class="block text-xs font-semibold uppercase tracking-wider text-navy mb-1.5">
                                    Produk Terkait
                                </label>
                                @php
                                    $currentProduct = old('product_interest', $selectedProduct);
                                @endphp
                                <select
                                    id="contact-product"
                                    name="product_interest"
                                    class="w-full px-3.5 py-2.5 text-sm border border-border-strong focus:border-blue-electric focus:outline-none rounded-xs text-navy bg-white"
                                >
                                    <option value="">-- Pilih produk (opsional) --</option>
                                    @foreach ($products as $prod)
                                        <option value="{{ $prod['name'] }}" @selected($currentProduct === $prod['name'])>
                                            {{ $prod['name'] }} ({{ $prod['category_name'] }})
                                        </option>
                                    @endforeach
                                    <option value="Pengembangan Sistem Kustom" @selected($currentProduct === 'Pengembangan Sistem Kustom')>
                                        Kebutuhan Sistem Kustom
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="contact-message" class="block text-xs font-semibold uppercase tracking-wider text-navy mb-1.5">
                                Rincian Kebutuhan / Pertanyaan <span class="text-blue-electric">*</span>
                            </label>
                            <textarea
                                id="contact-message"
                                name="message"
                                rows="5"
                                required
                                placeholder="Tuliskan pertanyaan Anda atau jelaskan alur bisnis, jumlah pengguna, dan target implementasi yang dibutuhkan..."
                                class="w-full px-3.5 py-2.5 text-sm border {{ $errors->has('message') ? 'border-red-500' : 'border-border-strong' }} focus:border-blue-electric focus:outline-none rounded-xs text-navy"
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-2 flex flex-wrap items-center justify-between gap-4">
                            <span class="text-xs text-slate">{{ $brand['contact']['response_sla'] }}</span>
                            <button
                                type="submit"
                                data-submit-btn
                                class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white bg-blue-electric hover:bg-blue-electric-hover rounded-xs cursor-pointer"
                            >
                                Kirim Pesan
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Right Column: Direct Channels & Consultation Guide --}}
                <aside class="lg:col-span-5 space-y-6">
                    <div class="bg-surface-soft border border-border-hairline p-6 rounded-xs space-y-5">
                        <h2 class="font-display text-lg font-bold text-navy pb-3 border-b border-border-hairline">
                            Saluran Komunikasi Resmi
                        </h2>

                        <div class="space-y-4 text-sm">
                            <div>
                                <span class="block text-xs uppercase tracking-wider text-slate">Email Umum &amp; Penawaran</span>
                                <a href="mailto:{{ $brand['contact']['email'] }}" class="font-semibold text-navy hover:text-blue-electric">
                                    {{ $brand['contact']['email'] }}
                                </a>
                            </div>

                            <div>
                                <span class="block text-xs uppercase tracking-wider text-slate">Email Dukungan Teknis</span>
                                <a href="mailto:{{ $brand['contact']['support_email'] }}" class="font-semibold text-navy hover:text-blue-electric">
                                    {{ $brand['contact']['support_email'] }}
                                </a>
                            </div>

                            <div>
                                <span class="block text-xs uppercase tracking-wider text-slate">WhatsApp Bisnis</span>
                                <a
                                    href="https://wa.me/{{ $brand['contact']['whatsapp_number'] }}?text={{ urlencode('Halo tim GUNOVA DIGITAL, saya ingin berkonsultasi mengenai produk digital.') }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 mt-1 px-4 py-2 text-xs font-semibold text-white bg-navy hover:bg-blue-deep rounded-xs"
                                >
                                    Chat WhatsApp ({{ $brand['contact']['whatsapp_display'] }})
                                </a>
                            </div>

                            <div class="pt-3 border-t border-border-hairline">
                                <span class="block text-xs uppercase tracking-wider text-slate mb-2">Media Sosial</span>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($brand['social'] as $social)
                                        <a
                                            href="{{ $social['url'] }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="px-3 py-1.5 text-xs font-medium bg-white border border-border-hairline hover:border-navy text-navy rounded-xs"
                                        >
                                            {{ $social['name'] }} ({{ $social['handle'] }})
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border border-border-hairline p-6 rounded-xs space-y-3">
                        <h2 class="font-display text-base font-bold text-navy">Panduan Konsultasi Produk</h2>
                        <p class="text-xs sm:text-sm text-slate-dark leading-relaxed">
                            Agar konsultasi berjalan efektif, Anda dapat mencantumkan informasi berikut pada pesan:
                        </p>
                        <ul class="space-y-2 text-xs sm:text-sm text-slate-dark">
                            <li>• Jenis usaha atau alur operasional yang ingin didigitalkan.</li>
                            <li>• Produk katalog yang paling mendekati kebutuhan Anda.</li>
                            <li>• Rencana lokasi hosting (VPS, shared hosting, atau server lokal).</li>
                        </ul>
                        <p class="text-xs text-slate pt-2 border-t border-border-hairline">
                            Jam Operasional: {{ $brand['contact']['hours'] }}
                        </p>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
