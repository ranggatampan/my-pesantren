@props(['pesantren', 'title' => 'Pendaftaran Santri Baru'])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b3d2e">
    <meta name="description" content="{{ $title }} — {{ $pesantren['name'] }}. Daftarkan calon santri secara online dan pantau statusnya melalui dashboard wali santri.">

    <title>{{ $title }} — {{ $pesantren['name'] }}</title>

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

    @php($anchorBase = route('landing'))
    @include('partials.landing.navbar')

    <main id="main" class="relative isolate overflow-hidden">
        <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
            <div class="absolute -left-40 top-0 h-[26rem] w-[26rem] rounded-full bg-pine-100/70 blur-3xl"></div>
            <div class="absolute -right-24 top-32 h-80 w-80 rounded-full bg-sand-100/70 blur-3xl"></div>
            <div class="pattern-soft absolute inset-0 opacity-5"></div>
        </div>

        {{ $slot }}
    </main>

    @include('partials.landing.footer')
</body>
</html>
