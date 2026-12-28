@props(['title' => 'Dashboard', 'subtitle' => null])

@php($user = auth()->user())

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
    <header class="sticky top-0 z-40 border-b border-pine-100 bg-white/90 backdrop-blur-xl">
        <div class="shell flex h-20 items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('landing') }}" class="flex items-center gap-3" aria-label="Pondok Pesantren Al-Hamdan — beranda">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-pine-900 text-white">
                        <svg viewBox="0 0 32 32" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 27V15a10 10 0 0 1 20 0v12" />
                            <path d="M11 27V16a5 5 0 0 1 10 0v11" />
                            <path d="M16 3v4" />
                        </svg>
                    </span>
                    <span class="hidden leading-tight sm:block">
                        <span class="block text-[10px] font-semibold uppercase tracking-[0.16em] text-pine-700">Pondok Pesantren</span>
                        <span class="block text-base font-semibold tracking-tight text-pine-950">Al-Hamdan</span>
                    </span>
                </a>

                <span class="hidden h-6 w-px bg-pine-100 md:block" aria-hidden="true"></span>

                <nav class="hidden items-center gap-5 md:flex" aria-label="Navigasi dashboard">
                    <a href="{{ $user->dashboardUrl() }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-pine-900">
                        <x-icon name="layout-dashboard" class="h-4 w-4" />
                        Dashboard
                    </a>
                    @if ($user->isAdmin())
                        <a href="{{ route('admin.keuangan.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-pine-900/60 transition hover:text-pine-900">
                            <x-icon name="wallet" class="h-4 w-4" />
                            Keuangan
                        </a>
                        <a href="{{ route('admin.koperasi.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-pine-900/60 transition hover:text-pine-900">
                            <x-icon name="shopping-bag" class="h-4 w-4" />
                            Koperasi
                        </a>
                        <a href="{{ route('admin.donasi.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-pine-900/60 transition hover:text-pine-900">
                            <x-icon name="heart" class="h-4 w-4" />
                            Donasi
                        </a>
                        <a href="{{ route('admin.kalender.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-pine-900/60 transition hover:text-pine-900">
                            <x-icon name="calendar" class="h-4 w-4" />
                            Kalender
                        </a>
                    @endif
                    <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-pine-900/60 transition hover:text-pine-900">
                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                        Landing Page
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold leading-tight text-pine-950">{{ $user->name }}</p>
                    <p class="text-[11px] font-medium uppercase tracking-[0.12em] text-pine-700">{{ $user->role->label() }}</p>
                </div>

                <span class="grid h-10 w-10 place-items-center rounded-full bg-pine-100 text-sm font-bold text-pine-800" aria-hidden="true">
                    {{ mb_substr($user->name, 0, 1) }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-pine-200 bg-white text-pine-700 transition hover:border-pine-300 hover:bg-pine-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pine-600 focus-visible:ring-offset-2" aria-label="Keluar dari akun" title="Keluar">
                        <x-icon name="log-out" class="h-4 w-4" />
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="shell py-10 md:py-12">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-pine-100 pb-7">
            <div>
                <span class="eyebrow">
                    <x-icon name="layout-dashboard" class="h-3.5 w-3.5" />
                    {{ $user->role->label() }}
                </span>
                <h1 class="mt-4 text-3xl font-semibold tracking-tight text-pine-950 sm:text-4xl">{{ $title }}</h1>
                @if ($subtitle)
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-pine-900/60">{{ $subtitle }}</p>
                @endif
            </div>

            <p class="text-xs font-medium text-pine-900/45">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </p>
        </div>

        <x-flash-message />

        {{ $slot }}
    </main>

    <footer class="border-t border-pine-100 bg-white">
        <div class="shell flex flex-col items-center justify-between gap-2 py-6 text-xs text-pine-900/45 sm:flex-row">
            <p>&copy; {{ date('Y') }} Pondok Pesantren Al-Hamdan</p>
            <p>Dashboard sementara — data masih berupa contoh.</p>
        </div>
    </footer>
</body>
</html>
