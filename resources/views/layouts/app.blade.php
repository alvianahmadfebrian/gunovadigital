<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', $brand['brand']['description'])">
    <meta name="theme-color" content="#06112D">

    <title>@yield('title', 'GUNOVA DIGITAL — Produk Digital untuk Kebutuhan Bisnis Anda')</title>

    <link rel="icon" type="image/png" href="{{ asset($brand['brand']['mark']) }}">
    <link rel="apple-touch-icon" href="{{ asset($brand['brand']['mark']) }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen flex flex-col bg-surface text-navy antialiased selection:bg-blue-electric/15 selection:text-navy">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-navy focus:text-white focus:px-4 focus:py-2 focus:text-sm focus:font-medium">
        Langsung ke konten utama
    </a>

    <x-navbar />

    @if (session('status'))
        <div id="flash-status" role="status" class="border-b border-blue-electric/25 bg-blue-electric/5 text-navy">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-4 text-sm">
                <div class="flex items-center gap-2.5">
                    <span class="inline-block w-2 h-2 bg-blue-electric shrink-0"></span>
                    <span class="font-medium">{{ session('status') }}</span>
                </div>
                <div class="flex items-center gap-4 shrink-0">
                    <a href="{{ route('cart.index') }}" class="text-blue-electric hover:text-blue-electric-hover font-semibold underline underline-offset-4">
                        Lihat Keranjang ({{ $cartCount }})
                    </a>
                    <button type="button" onclick="document.getElementById('flash-status')?.remove()" class="text-slate hover:text-navy text-xs font-medium cursor-pointer" aria-label="Tutup notifikasi">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <x-footer />

    @stack('scripts')
</body>
</html>
