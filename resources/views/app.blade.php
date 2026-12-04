<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ config('gunova.brand.description') }}">
    <meta name="theme-color" content="#06112D">

    <title inertia>{{ config('gunova.brand.name', 'GUNOVA DIGITAL') }} — Produk Digital untuk Kebutuhan Bisnis Anda</title>

    <link rel="icon" type="image/png" href="{{ asset(config('gunova.brand.mark')) }}">
    <link rel="apple-touch-icon" href="{{ asset(config('gunova.brand.mark')) }}">
    @if (config('gunova.splash.enabled', true))
        <link rel="preload" as="image" href="{{ asset(config('gunova.brand.logo')) }}">
    @endif

    @php
        $splashCfg = config('gunova.splash', [
            'enabled' => true,
            'once_per_session' => true,
            'session_key' => 'gunova_splash_seen',
        ]);
    @endphp
    <script>
        (function () {
            var splashCfg = @json($splashCfg);
            window.__gunovaSplashConfig = {
                enabled: Boolean(splashCfg.enabled),
                oncePerSession: Boolean(splashCfg.once_per_session),
                sessionKey: splashCfg.session_key || 'gunova_splash_seen'
            };

            if (!window.__gunovaSplashConfig.enabled) {
                return;
            }

            try {
                var params = new URLSearchParams(window.location.search);
                if (params.get('replay_splash') === '1') {
                    window.sessionStorage.removeItem(window.__gunovaSplashConfig.sessionKey);
                }

                var alreadySeen = window.__gunovaSplashConfig.oncePerSession &&
                    window.sessionStorage.getItem(window.__gunovaSplashConfig.sessionKey) === '1';

                if (!alreadySeen) {
                    document.documentElement.classList.add('gunova-splash-active');
                    window.setTimeout(function () {
                        document.documentElement.classList.remove('gunova-splash-active');
                    }, 5500);
                }
            } catch (e) {
                document.documentElement.classList.remove('gunova-splash-active');
            }
        })();
    </script>

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.tsx'])
    @inertiaHead
</head>
<body class="min-h-screen flex flex-col bg-surface text-navy antialiased selection:bg-blue-electric/15 selection:text-navy">
    <x-splash-screen />
    @inertia
</body>
</html>
