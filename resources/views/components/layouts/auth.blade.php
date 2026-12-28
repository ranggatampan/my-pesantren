@props(['title' => 'Masuk'])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b3d2e">
    <meta name="robots" content="noindex, nofollow">

    <title>{{ $title }} — Pondok Pesantren Al-Hamdan</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/landing.css'])
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased">
    <div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
        <aside class="relative hidden overflow-hidden bg-pine-900 lg:flex lg:flex-col lg:justify-between lg:p-12 xl:p-14">
            <div class="pattern-dots pointer-events-none absolute inset-0 opacity-70" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-24 top-1/4 h-72 w-72 rounded-full bg-pine-500/20 blur-3xl" aria-hidden="true"></div>

            <div class="relative">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-3" aria-label="Pondok Pesantren Al-Hamdan — kembali ke beranda">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-white/10 text-white ring-1 ring-white/15">
                        <svg viewBox="0 0 32 32" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 27V15a10 10 0 0 1 20 0v12" />
                            <path d="M11 27V16a5 5 0 0 1 10 0v11" />
                            <path d="M16 3v4" />
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-[11px] font-semibold uppercase tracking-[0.16em] text-pine-100/80">Pondok Pesantren</span>
                        <span class="block text-lg font-semibold tracking-tight text-white">Al-Hamdan</span>
                    </span>
                </a>

                <div class="mt-16 max-w-md">
                    <span class="eyebrow-dark">
                        <x-icon name="sparkles" class="h-3.5 w-3.5" />
                        Satu portal, seluruh layanan
                    </span>
                    <h2 class="mt-6 text-3xl font-semibold leading-tight tracking-tight text-white xl:text-[2.6rem]">
                        Bersama membangun santri yang berilmu, berakhlak, dan berdaya.
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-pine-100/75">
                        Kelola administrasi santri, pantau perkembangan belajar, dan dukung program pesantren dalam satu tempat yang aman.
                    </p>
                </div>

                <ul class="mt-10 space-y-4 text-sm text-pine-100/85">
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full bg-white/10 text-sand-500">
                            <x-icon name="shield-check" class="h-4 w-4" />
                        </span>
                        <span>Akses terpisah untuk admin dan wali santri.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full bg-white/10 text-sand-500">
                            <x-icon name="book-open" class="h-4 w-4" />
                        </span>
                        <span>Informasi akademik dan administrasi yang rapi.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full bg-white/10 text-sand-500">
                            <x-icon name="heart" class="h-4 w-4" />
                        </span>
                        <span>Dukungan program donasi dan Kopontren pesantren.</span>
                    </li>
                </ul>
            </div>

            <p class="relative text-xs leading-relaxed text-pine-100/55">
                &copy; {{ date('Y') }} Pondok Pesantren Al-Hamdan. Seluruh hak cipta dilindungi.
            </p>
        </aside>

        <main class="flex flex-col px-5 py-8 sm:px-10 lg:px-14">
            <div class="flex items-center justify-between lg:hidden">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5" aria-label="Pondok Pesantren Al-Hamdan — kembali ke beranda">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-pine-900 text-white">
                        <svg viewBox="0 0 32 32" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 27V15a10 10 0 0 1 20 0v12" />
                            <path d="M11 27V16a5 5 0 0 1 10 0v11" />
                            <path d="M16 3v4" />
                        </svg>
                    </span>
                    <span class="text-sm font-semibold text-pine-950">Al-Hamdan</span>
                </a>

                <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-pine-700 transition hover:text-pine-900">
                    Beranda
                    <x-icon name="arrow-up-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="flex flex-1 items-center justify-center py-10">
                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </div>

            <p class="text-center text-xs text-pine-900/45 lg:hidden">
                &copy; {{ date('Y') }} Pondok Pesantren Al-Hamdan
            </p>
        </main>
    </div>
</body>
</html>
