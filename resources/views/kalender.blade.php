<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b3d2e">
    <title>Kalender Akademik — {{ $pesantren['name'] }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,600;0,700&display=swap" rel="stylesheet">
    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased">
    @include('partials.landing.navbar')

    <main class="shell py-12 md:py-16">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">
                    <span class="h-1.5 w-1.5 rounded-full bg-sand-500"></span>
                    Kalender Akademik
                </p>
                <h1 class="heading-lg mt-4 font-serif">Kalender Kegiatan Pesantren</h1>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-pine-900/60">
                    Pilih tanggal bertanda warna untuk melihat rincian agenda, atau saring berdasarkan kategori kegiatan.
                </p>
            </div>
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 rounded-full border border-pine-200 bg-white px-4 py-2 text-xs font-semibold text-pine-800 transition hover:bg-pine-50">
                &larr; Kembali ke Beranda
            </a>
        </div>

        @include('partials.kalender.grid', [
            'calendarId' => 'public-academic-calendar',
            'calendarSetting' => $calendarSetting,
            'calendarEvents' => $calendarEvents,
            'kategoriOptions' => $kategoriOptions,
        ])
    </main>

    @include('partials.landing.footer')
</body>
</html>
