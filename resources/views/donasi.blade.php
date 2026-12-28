<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Semua Campaign Donasi &mdash; {{ $pesantren['name'] ?? 'Pondok Pesantren Al-Hamdan' }}</title>
    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body class="bg-cream text-pine-950 antialiased">
    @include('partials.landing.navbar')

    <main class="pb-20 pt-28 sm:pt-32">
        <div class="shell">
            <a
                href="{{ route('landing') }}#donasi"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-pine-700 transition hover:text-pine-900"
            >
                &larr; Kembali ke Beranda
            </a>

            <div class="mt-6 flex flex-wrap items-end justify-between gap-6">
                <div>
                    <p class="eyebrow">
                        <span class="h-1.5 w-1.5 rounded-full bg-sand-500"></span>
                        Portal Donasi
                    </p>
                    <h1 class="heading-lg mt-4 font-serif">Semua Campaign Donasi</h1>
                    <p class="lede mt-3 max-w-2xl">
                        Pilih program kebaikan yang ingin Anda dukung. Setiap donasi dikelola secara amanah, diverifikasi admin, dan dilaporkan berkala.
                    </p>
                </div>

                <span class="badge bg-pine-50 px-4 py-2 text-xs text-pine-800 ring-1 ring-pine-100">
                    <x-icon name="heart" class="h-3.5 w-3.5" />
                    {{ $totalActiveCount }} campaign aktif
                </span>
            </div>

            @if (session('success'))
                <div class="mt-8 flex items-start gap-3 rounded-2xl border border-pine-200 bg-pine-50 px-5 py-4 text-sm text-pine-900" role="status">
                    <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-pine-700" />
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-8 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700" role="alert">
                    <p class="flex items-center gap-2 font-semibold">
                        <x-icon name="alert-circle" class="h-4 w-4 shrink-0" />
                        Donasi belum terkirim. Periksa kembali data berikut:
                    </p>
                    <ul class="mt-2 list-disc space-y-1 pl-8">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (count($categories) > 0)
                <nav class="mt-8 flex flex-wrap items-center gap-2" aria-label="Filter kategori campaign">
                    <a
                        href="{{ route('donasi.index') }}"
                        @class([
                            'rounded-full px-4 py-2 text-xs font-semibold transition',
                            'bg-pine-800 text-white shadow-sm' => $selectedCategory === '',
                            'border border-pine-200 bg-white text-pine-800 hover:bg-pine-50' => $selectedCategory !== '',
                        ])
                    >
                        Semua ({{ $totalActiveCount }})
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('donasi.index', ['kategori' => $category]) }}"
                            @class([
                                'rounded-full px-4 py-2 text-xs font-semibold transition',
                                'bg-pine-800 text-white shadow-sm' => $selectedCategory === $category,
                                'border border-pine-200 bg-white text-pine-800 hover:bg-pine-50' => $selectedCategory !== $category,
                            ])
                        >
                            {{ $category }}
                        </a>
                    @endforeach
                </nav>
            @endif

            @if (count($campaigns) > 0)
                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($campaigns as $campaign)
                        @include('partials.landing.donasi-card', ['campaign' => $campaign, 'useReveal' => false])
                    @endforeach
                </div>
            @else
                <div class="mt-10 rounded-[2rem] border border-dashed border-pine-200 bg-white px-6 py-16 text-center">
                    <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-pine-50 text-pine-700">
                        <x-icon name="heart" class="h-7 w-7" />
                    </span>
                    <p class="mt-4 text-base font-semibold text-pine-950">Belum ada campaign aktif</p>
                    <p class="mt-1 text-sm text-pine-900/55">
                        {{ $selectedCategory !== '' ? 'Belum ada campaign aktif pada kategori "'.$selectedCategory.'".' : 'Campaign donasi baru akan tampil di halaman ini setelah dibuka oleh admin.' }}
                    </p>
                    @if ($selectedCategory !== '')
                        <a
                            href="{{ route('donasi.index') }}"
                            class="btn mt-5 border border-pine-200 bg-white px-5 py-2.5 text-xs font-semibold text-pine-800 hover:bg-pine-50"
                        >
                            Tampilkan semua kategori
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </main>

    @include('partials.landing.donasi-modal')
    @include('partials.landing.footer')
</body>
</html>
