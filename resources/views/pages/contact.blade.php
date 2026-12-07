@extends('layouts.app')

@section('title', 'Kontak & Konsultasi — GUNOVA DIGITAL')
@section('meta_description', 'Hubungi GUNOVA DIGITAL untuk diskusi kebutuhan proyek, pertanyaan solusi digital siap pakai maupun pengembangan custom.')

@php
    $currentTopic = old('topic', $selectedTopic ?? 'konsultasi-bisnis');
    $currentService = old('service_type', $selectedService ?? '');
    $currentProduct = old('product_interest', $selectedProduct ?? '');
    $currentProjectTitle = old('project_title', $selectedProjectTitle ?? '');
    $cleanWhatsapp = preg_replace('/\D+/', '', (string) ($brand['contact']['whatsapp_number'] ?? ''));
    $whatsappConsultUrl = 'https://wa.me/' . $cleanWhatsapp . '?text=' . urlencode('Halo tim GUNOVA DIGITAL, saya ingin berdiskusi mengenai kebutuhan solusi digital untuk usaha kami.');
@endphp

@section('content')
    <section id="konsultasi" aria-labelledby="contact-heading" class="gunova-contact-section relative isolate flex flex-1 items-center overflow-x-clip py-16 sm:py-24">
        <div aria-hidden="true" class="gunova-contact-ambient pointer-events-none absolute inset-0 -z-10"></div>

        <svg
            aria-hidden="true"
            width="100%"
            height="100%"
            class="gunova-contact-grid-bg pointer-events-none absolute inset-0 -z-10"
        >
            <defs>
                <pattern id="gunova-contact-iso-grid" width="84" height="48" patternUnits="userSpaceOnUse">
                    <path
                        d="M0 24L42 0L84 24M0 24L42 48L84 24"
                        fill="none"
                        stroke="var(--hero-grid-stroke, var(--color-border-hairline))"
                        stroke-width="0.85"
                    />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#gunova-contact-iso-grid)" />
        </svg>

        <div class="mx-auto grid w-full max-w-6xl grid-cols-1 items-start gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:gap-16 lg:px-8">
            {{-- Left Column: Open Breathable Studio Copy & Simple Details (@kevingirelli/contact-form) --}}
            <div class="max-w-lg lg:col-span-5 lg:pt-3">
                <p class="inline-flex w-fit items-center gap-2.5 rounded-xs border border-border-hairline bg-white px-3 py-1.5 text-xs font-semibold tracking-wider uppercase text-navy">
                    <span aria-hidden="true" class="core-dot size-2 bg-blue-electric"></span>
                    <span>Kontak &amp; Konsultasi</span>
                </p>

                <h1 id="contact-heading" class="font-display mt-5 text-3xl leading-[1.12] font-bold tracking-[-0.025em] text-navy sm:text-4xl lg:text-[2.65rem]">
                    Mari wujudkan <span class="text-blue-electric">ide digital</span> Anda.
                </h1>

                <p class="mt-4 text-sm leading-relaxed text-slate-dark sm:text-base">
                    Ada pertanyaan mengenai produk digital atau berencana membangun sistem khusus? Kirimkan ringkasan kebutuhan Anda dan tim kami akan merespons pada hari kerja.
                </p>

                <ul class="mt-8 space-y-4 text-sm text-slate-dark">
                    <li class="flex items-center gap-3.5">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4 shrink-0 text-blue-electric">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        <a href="mailto:{{ $brand['contact']['email'] }}" class="font-medium text-navy underline-offset-4 hover:text-blue-electric hover:underline">
                            {{ $brand['contact']['email'] }}
                        </a>
                        <button
                            type="button"
                            data-copy-email="{{ $brand['contact']['email'] }}"
                            class="cursor-pointer rounded-xs border border-border-hairline bg-white px-2 py-0.5 text-[11px] font-semibold text-blue-deep transition-colors hover:border-blue-electric hover:text-blue-electric"
                        >
                            <span data-copy-label>Salin</span>
                        </button>
                    </li>

                    <li class="flex items-center gap-3.5">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4 shrink-0 text-blue-electric">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                        <a
                            href="{{ $whatsappConsultUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-medium text-navy underline-offset-4 hover:text-blue-electric hover:underline"
                        >
                            {{ $brand['contact']['whatsapp_display'] }}
                        </a>
                    </li>

                    <li class="flex items-center gap-3.5">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4 shrink-0 text-blue-electric">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 6v6l4 2" />
                        </svg>
                        <span>{{ $brand['contact']['hours'] }} &middot; {{ $brand['contact']['response_sla'] }}</span>
                    </li>
                </ul>

                @if (! empty($brand['social']))
                    <div class="mt-8 flex items-center gap-3 border-t border-border-hairline pt-6">
                        @foreach ($brand['social'] as $social)
                            @php $socialName = strtolower($social['name']); @endphp
                            <a
                                href="{{ $social['url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="{{ $social['name'] }}"
                                title="{{ $social['name'] }}"
                                class="inline-flex size-9 items-center justify-center rounded-full border border-border-hairline bg-white text-slate-dark transition-colors hover:border-blue-electric hover:text-blue-electric"
                            >
                                @if (str_contains($socialName, 'instagram'))
                                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                                        <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                        <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                                    </svg>
                                @elseif (str_contains($socialName, 'facebook'))
                                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                                    </svg>
                                @elseif (str_contains($socialName, 'tiktok'))
                                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                                        <path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5" />
                                    </svg>
                                @else
                                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20" />
                                        <path d="M2 12h20" />
                                    </svg>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Right Column: Single Sleek Rounded Ceramic Form Card --}}
            <div class="lg:col-span-7">
                <div class="gunova-contact-card rounded-2xl p-6 sm:p-8 lg:p-9">
                    @if (session('contact_success'))
                        <div role="alert" class="mb-6 rounded-xl border border-blue-electric/40 bg-blue-electric/5 p-4 text-sm">
                            <p class="font-display font-bold text-navy">Permintaan Konsultasi Diterima</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-dark">{{ session('contact_success') }}</p>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="mb-6 rounded-xl border border-red-300 bg-red-50 p-4 text-xs text-red-950">
                            <p class="font-semibold">Mohon periksa kembali isian formulir:</p>
                            <ul class="mt-1.5 list-inside list-disc space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form
                        action="{{ route('contact.store') }}"
                        method="POST"
                        data-contact-form
                        class="space-y-5"
                    >
                        @csrf
                        <input type="hidden" name="topic" value="{{ $currentTopic }}">
                        <input type="hidden" name="source_context" value="{{ old('source_context', $sourceContext ?? '') }}">

                        {{-- Honeypot --}}
                        <div class="hidden" aria-hidden="true">
                            <label for="website-confirm">Biarkan kosong</label>
                            <input id="website-confirm" type="text" name="website_confirm" tabindex="-1" autocomplete="off" value="">
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="contact-name" class="mb-1.5 block text-xs font-semibold text-navy">
                                    Nama Lengkap <span class="text-blue-electric">*</span>
                                </label>
                                <input
                                    id="contact-name"
                                    type="text"
                                    name="name"
                                    required
                                    minlength="2"
                                    maxlength="120"
                                    autocomplete="name"
                                    value="{{ old('name') }}"
                                    aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                                    placeholder="Nama Anda"
                                    class="gunova-field-input"
                                >
                            </div>

                            <div>
                                <label for="contact-email" class="mb-1.5 block text-xs font-semibold text-navy">
                                    Email <span class="text-blue-electric">*</span>
                                </label>
                                <input
                                    id="contact-email"
                                    type="email"
                                    name="email"
                                    required
                                    maxlength="160"
                                    autocomplete="email"
                                    value="{{ old('email') }}"
                                    aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                    placeholder="nama@email.com"
                                    class="gunova-field-input"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="contact-whatsapp" class="mb-1.5 block text-xs font-semibold text-navy">
                                    Nomor WhatsApp
                                </label>
                                <input
                                    id="contact-whatsapp"
                                    type="tel"
                                    name="whatsapp"
                                    maxlength="40"
                                    autocomplete="tel"
                                    value="{{ old('whatsapp') }}"
                                    aria-invalid="{{ $errors->has('whatsapp') ? 'true' : 'false' }}"
                                    placeholder="08xxxxxxxxxx"
                                    class="gunova-field-input"
                                >
                            </div>

                            <div>
                                <label for="contact-service" class="mb-1.5 block text-xs font-semibold text-navy">
                                    Pendekatan Layanan
                                </label>
                                <select id="contact-service" name="service_type" class="gunova-field-input">
                                    <option value="belum-menentukan" @selected($currentService === '' || $currentService === 'belum-menentukan')>Belum Menentukan</option>
                                    <option value="ready-to-use" @selected($currentService === 'ready-to-use')>Ready-to-Use Solution</option>
                                    <option value="custom-development" @selected($currentService === 'custom-development')>Custom Development</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="contact-product" class="mb-1.5 block text-xs font-semibold text-navy">
                                Kategori Solusi
                            </label>
                            <select id="contact-product" name="product_interest" class="gunova-field-input">
                                <option value="">Lainnya / Konsultasikan terlebih dahulu</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat['name'] }}" @selected($currentProduct === $cat['name'])>
                                        {{ $cat['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @if ($currentProjectTitle !== '')
                            <div>
                                <label for="contact-project-title" class="mb-1.5 block text-xs font-semibold text-navy">
                                    Referensi Proyek
                                </label>
                                <input
                                    id="contact-project-title"
                                    type="text"
                                    name="project_title"
                                    maxlength="160"
                                    value="{{ $currentProjectTitle }}"
                                    class="gunova-field-input"
                                >
                            </div>
                        @endif

                        <div>
                            <label for="contact-message" class="mb-1.5 block text-xs font-semibold text-navy">
                                Deskripsi Kebutuhan / Pesan <span class="text-blue-electric">*</span>
                            </label>
                            <textarea
                                id="contact-message"
                                name="message"
                                rows="4"
                                required
                                minlength="10"
                                maxlength="2000"
                                aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
                                placeholder="Ceritakan singkat kebutuhan atau pertanyaan Anda..."
                                class="gunova-field-input"
                            >{{ old('message') }}</textarea>
                        </div>

                        <div class="flex flex-col justify-between gap-4 pt-1 sm:flex-row sm:items-center">
                            <p class="text-[11px] leading-relaxed text-slate">
                                Sesuai <a href="{{ route('legal.privacy') }}" class="font-semibold text-blue-deep hover:text-blue-electric">Kebijakan Privasi</a> kami.
                            </p>

                            <button
                                type="submit"
                                data-submit-btn
                                class="inline-flex h-11 shrink-0 cursor-pointer items-center justify-center gap-2 rounded-full bg-navy px-7 text-sm font-semibold text-white transition-colors hover:bg-blue-electric focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-electric"
                            >
                                <svg data-submit-spinner aria-hidden="true" viewBox="0 0 24 24" fill="none" class="hidden size-4 animate-spin">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-opacity="0.25" stroke-width="3" />
                                    <path d="M22 12a10 10 0 0 1-10 10" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
                                </svg>
                                <span data-submit-label>Kirim Pesan</span>
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
