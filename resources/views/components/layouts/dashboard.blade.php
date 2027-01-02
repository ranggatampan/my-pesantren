@props(['title' => 'Dashboard', 'subtitle' => null, 'hideHeader' => false])


@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();

    $navItems = $isAdmin
        ? [
            [
                'label' => 'Dashboard',
                'href' => route('admin.dashboard'),
                'icon' => 'layout-dashboard',
                'active' => request()->routeIs('admin.dashboard'),
            ],
            [
                'label' => 'Informasi',
                'href' => route('admin.informasi.index'),
                'icon' => 'info',
                'active' => request()->routeIs('admin.informasi.*'),
            ],
            [
                'label' => 'Keuangan',
                'href' => route('admin.keuangan.index'),
                'icon' => 'credit-card',
                'active' => request()->routeIs('admin.keuangan.*'),
            ],
            [
                'label' => 'Koperasi',
                'href' => route('admin.koperasi.index'),
                'icon' => 'shopping-bag',
                'active' => request()->routeIs('admin.koperasi.*'),
            ],
            [
                'label' => 'Donasi',
                'href' => route('admin.donasi.index'),
                'icon' => 'hand-heart',
                'active' => request()->routeIs('admin.donasi.*'),
            ],
            [
                'label' => 'Kalender Akademik',
                'href' => route('admin.kalender.index'),
                'icon' => 'calendar',
                'active' => request()->routeIs('admin.kalender.*'),
            ],
        ]
        : 
    $waliNav = [
        [
            'label' => 'Informasi',
            'icon' => 'info',
            'href' => route('parent.dashboard'),
            'active' => request()->routeIs('parent.dashboard'),
        ],
        [
            'label' => 'E-Wallet',
            'icon' => 'credit-card',
            'href' => route('parent.ewallet'),
            'active' => request()->routeIs('parent.ewallet'),
        ],
        [
            'label' => 'Traktir Santri',
            'icon' => 'shopping-bag',
            'href' => route('parent.traktir'),
            'active' => request()->routeIs('parent.traktir'),
        ],
        [
            'label' => 'Donasi',
            'icon' => 'hand-heart',
            'href' => route('parent.donasi'),
            'active' => request()->routeIs('parent.donasi*'),
        ],
        [
            'label' => 'Kalender Akademik', 
            'href' => route('parent.kalender'), 
            'icon' => 'calendar', 
            'active' => request()->routeIs('parent.kalender')
        ],
        [
            'label' => 'Riwayat Pengeluaran', 
            'href' => route('parent.riwayat'), 
            'icon' => 'clock', 
            'active' => request()->routeIs('parent.riwayat')
        ],


    ];
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f3b2e">
    <meta name="robots" content="noindex, nofollow">

    <title>{{ $title }} — Pondok Pesantren Al-Hamdan</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <script>
        // Terapkan status sidebar sebelum halaman digambar agar tidak berkedip
        try {
            if (localStorage.getItem('sidebar_collapsed') === 'true') {
                document.documentElement.classList.add('sidebar-collapsed');
            }
        } catch {}
    </script>
    @vite(['resources/css/landing.css', 'resources/css/dashboard-theme.css', 'resources/js/dashboard.js'])
</head>
<body class="min-h-screen bg-dash-cream font-sans text-ink antialiased">
    <div
        id="sidebar-backdrop"
        class="fixed inset-0 z-40 hidden bg-[#06251a]/50 backdrop-blur-[2px] lg:hidden"
        aria-hidden="true"
    ></div>

    <div class="flex min-h-screen w-full">
        <aside
            id="dashboard-sidebar"
            class="dash-scroll fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col justify-between overflow-y-auto rounded-r-3xl bg-white px-5 py-6 shadow-[10px_0_35px_-20px_rgba(15,59,46,0.22)] transition-transform duration-300 ease-out lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:shrink-0 lg:translate-x-0 lg:overflow-visible xl:w-72"
            aria-label="Navigasi utama"
        >
            {{-- Tombol Collapse bulat di tepi kanan sidebar (khusus desktop) --}}
            <button
                type="button"
                data-sidebar-collapse
                class="hidden lg:grid lg:place-items-center absolute -right-3.5 top-8 z-20 h-7 w-7 rounded-full border border-pine-200 bg-white text-[#0f3b2e] shadow-md transition hover:bg-pine-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0f3b2e]"
                aria-expanded="true"
                aria-label="Kecilkan menu samping"
                title="Kecilkan menu samping"
            >
                <span id="sidebar-collapse-icon" class="grid place-items-center">
                    <x-icon name="chevron-left" class="h-4 w-4" />
                </span>
            </button>

            <div>
                <div class="flex items-center justify-between gap-3 px-1">
                    <a
                        href="{{ route('landing') }}"
                        title="Pondok Pesantren Al-Hamdan"
                        class="sidebar-brand-link flex w-full items-center gap-3 rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pine-700"
                    >
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#0f3b2e] text-white shadow-sm">
                            <svg viewBox="0 0 32 32" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 27V15a10 10 0 0 1 20 0v12" />
                                <path d="M11 27V16a5 5 0 0 1 10 0v11" />
                                <path d="M16 3v4" />
                            </svg>
                        </span>
                        <span class="sidebar-label leading-tight whitespace-nowrap">
                            <span class="block text-[11px] font-medium text-[#2f453c]">Pondok Pesantren</span>
                            <span class="block text-xl font-bold tracking-tight text-[#0f3b2e]">Al-Hamdan</span>
                        </span>
                    </a>

                    <button
                        type="button"
                        data-sidebar-close
                        class="grid h-9 w-9 shrink-0 place-items-center rounded-full border border-pine-100 text-[#0f3b2e] hover:bg-pine-50 lg:hidden"
                        aria-label="Tutup menu navigasi"
                    >
                        <x-icon name="close" class="h-4 w-4" />
                    </button>
                </div>

                <nav class="mt-9 space-y-1.5" aria-label="Menu {{ $user->role->label() }}">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ $item['href'] }}"
                            title="{{ $item['label'] }}"
                            @class([
                                'sidebar-nav-link flex min-h-[46px] items-center gap-3.5 rounded-xl px-4 py-2.5 text-[15px] transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0f3b2e] focus-visible:ring-offset-2',
                                'sidebar-nav-active font-semibold' => $item['active'],
                                'font-medium text-[#2f453c] hover:bg-[#f2f7f4] hover:text-[#0f3b2e]' => ! $item['active'],
                            ])
                            @if ($item['active']) aria-current="page" @endif
                        >
                            <x-icon :name="$item['icon']" @class(['h-5 w-5 shrink-0', 'text-white' => $item['active'], 'text-[#0f3b2e]' => ! $item['active']]) />
                            <span class="sidebar-label truncate leading-snug">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="mt-8 space-y-2.5 border-t border-pine-100 pt-5">
                {{-- Tombol Daftar Santri Baru: HANYA muncul untuk Wali Santri --}}
                @if (auth()->user()?->isWaliSantri())
                    <a
                        href="{{ route('psb.index') }}"
                        class="relative flex w-full items-center justify-center rounded-xl bg-[#0f3b2e] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#08241c]"
                        title="Daftar Santri Baru"
                    >
                        <x-icon name="plus" class="h-4 w-4 shrink-0 sm:absolute sm:left-3.5" />
                        <span class="sidebar-label">Daftar Santri Baru</span>
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button
                        type="submit"
                        class="relative flex w-full items-center justify-center rounded-xl bg-[#b91c1c] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#991b1b]"
                        title="Keluar"
                    >
                        <x-icon name="logout" class="h-4 w-4 shrink-0 sm:absolute sm:left-3.5" />
                        <span class="sidebar-label">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-pine-100 bg-white/95 px-4 backdrop-blur lg:hidden">
                <button
                    type="button"
                    data-sidebar-open
                    class="inline-flex h-10 items-center gap-2 rounded-xl border border-pine-200 bg-white px-3 text-sm font-semibold text-[#0f3b2e] hover:bg-pine-50"
                    aria-label="Buka menu navigasi"
                >
                    <x-icon name="menu" class="h-5 w-5" />
                    Menu
                </button>

                <span class="text-sm font-bold text-[#0f3b2e]">Al-Hamdan</span>

                <span class="grid h-9 w-9 place-items-center rounded-full bg-pine-100 text-xs font-bold text-[#0f3b2e]" aria-label="{{ $user->name }}">
                    {{ mb_substr($user->name, 0, 1) }}
                </span>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-7 xl:px-10">
                @unless ($hideHeader)
                    <div class="mb-6 flex flex-wrap items-end justify-between gap-4 border-b border-[#e8e2d3] pb-5">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#2f6f58]">{{ $user->role->label() }}</p>
                            <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#0f3b2e] sm:text-3xl">{{ $title }}</h1>
                            @if ($subtitle)
                                <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-[#455950]">{{ $subtitle }}</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-[#0f3b2e]">{{ $user->name }}</p>
                            <p class="text-xs text-[#455950]">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
                        </div>
                    </div>
                @endunless

                <x-flash-message />

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
