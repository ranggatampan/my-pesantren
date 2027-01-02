<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b3d2e">
    <meta name="description" content="{{ $pesantren['name'] }} — {{ $pesantren['tagline'] }}. Pesantren modern dengan kurikulum nasional, tahfidz Al-Qur'an, Kopontren, dan program beasiswa santri.">

    <title>{{ $pesantren['name'] }} — {{ $pesantren['tagline'] }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">

    <script>
        document.documentElement.classList.add('js');

        window.setTimeout(function () {
            if (! window.landingReady) {
                document.documentElement.classList.remove('js');
            }
        }, 2500);
    </script>
    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body class="bg-cream font-sans text-ink antialiased">
    <a href="#main" class="sr-only z-[90] rounded-full bg-pine-900 px-5 py-3 text-sm font-semibold text-white focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
        Lewati ke konten utama
    </a>

    @include('partials.landing.navbar')

    <main id="main" class="relative isolate">
        <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden opacity-5" aria-hidden="true">
            <svg class="absolute -left-36 top-[22%] h-[34rem] w-[34rem] text-emerald-900" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linejoin="round">
                <rect x="46" y="46" width="108" height="108" />
                <rect x="46" y="46" width="108" height="108" transform="rotate(45 100 100)" />
                <path d="M100 20 124 76 180 100 124 124 100 180 76 124 20 100 76 76Z" />
                <circle cx="100" cy="100" r="76" />
                <circle cx="100" cy="100" r="42" />
                <circle cx="100" cy="100" r="6" />
            </svg>

            <svg class="absolute -right-44 top-[74%] h-[38rem] w-[38rem] text-emerald-900" viewBox="0 0 240 240" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linejoin="round">
                <defs>
                    <pattern id="ornamen-batik" width="80" height="80" patternUnits="userSpaceOnUse">
                        <path d="M40 4 76 40 40 76 4 40Z" />
                        <path d="M40 14 66 40 40 66 14 40Z" opacity="0.6" />
                        <circle cx="40" cy="40" r="9" />
                    </pattern>
                </defs>
                <rect width="240" height="240" fill="url(#ornamen-batik)" />
            </svg>
        </div>

        @include('partials.landing.hero')
        @include('partials.landing.profil')
        @include('partials.landing.kopontren')
        @include('partials.landing.donasi')
        @include('partials.landing.kalender')
        @include('partials.landing.informasi')
        @include('partials.landing.psb')

    </main>

    @include('partials.landing.footer')

    @include('partials.landing.donasi-modal')
    @include('partials.landing.kopontren-cart-modal')
    @include('partials.landing.kopontren-receipt-modal')
    @include('partials.landing.kopontren-track-modal')

    <div id="toast" class="toast" role="status" aria-live="polite" data-visible="false"></div>
</body>
</html>
