<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b3d2e">
    <meta name="robots" content="noindex, nofollow">

    <title>Akses Ditolak — Pondok Pesantren Al-Hikmah</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/landing.css'])
</head>
<body class="grid min-h-screen place-items-center bg-cream px-5 py-12 font-sans text-ink antialiased">
    <main class="w-full max-w-lg text-center">
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-3" aria-label="Pondok Pesantren Al-Hikmah — beranda">
            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-pine-900 text-white">
                <svg viewBox="0 0 32 32" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 27V15a10 10 0 0 1 20 0v12" />
                    <path d="M11 27V16a5 5 0 0 1 10 0v11" />
                    <path d="M16 3v4" />
                </svg>
            </span>
            <span class="text-left leading-tight">
                <span class="block text-[11px] font-semibold uppercase tracking-[0.16em] text-pine-700">Pondok Pesantren</span>
                <span class="block text-lg font-semibold tracking-tight text-pine-950">Al-Hikmah</span>
            </span>
        </a>

        <div class="mt-10 rounded-3xl border border-pine-100 bg-white p-8 shadow-[0_30px_70px_-50px_rgba(6,37,26,0.55)] sm:p-10">
            <span class="grid mx-auto h-16 w-16 place-items-center rounded-2xl bg-sand-100 text-sand-600">
                <x-icon name="shield-check" class="h-8 w-8" />
            </span>

            <p class="mt-6 text-[11px] font-semibold uppercase tracking-[0.2em] text-pine-700">Error 403</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-pine-950">Akses ditolak</h1>
            <p class="mt-3 text-sm leading-relaxed text-pine-900/60">
                {{ $exception->getMessage() ?: 'Akun Anda tidak memiliki izin untuk membuka halaman ini.' }}
            </p>

            <div class="mt-7 flex flex-col justify-center gap-2 sm:flex-row">
                @auth
                    <a href="{{ auth()->user()->dashboardUrl() }}" class="btn btn-primary">
                        Kembali ke Dashboard
                        <x-icon name="layout-dashboard" class="h-4 w-4" />
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        Masuk ke Akun
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                @endauth

                <a href="{{ route('landing') }}" class="btn btn-soft">
                    Halaman Utama
                </a>
            </div>
        </div>

        <p class="mt-6 text-xs text-pine-900/40">
            &copy; {{ date('Y') }} Pondok Pesantren Al-Hikmah
        </p>
    </main>
</body>
</html>
