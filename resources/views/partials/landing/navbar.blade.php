@php($base = $anchorBase ?? '')

<header id="site-header" data-scrolled="false" class="site-header sticky top-0 z-50 border-b border-transparent bg-cream/85 backdrop-blur-xl">
    <div class="shell flex h-20 items-center justify-between gap-6">
        <a href="{{ $base }}#main" class="flex items-center gap-3" aria-label="{{ $pesantren['name'] }} — kembali ke atas">
            <span class="grid h-11 w-11 place-items-center rounded-2xl bg-pine-900 text-white shadow-[0_14px_28px_-16px_rgba(6,37,26,0.9)]">
                <svg viewBox="0 0 32 32" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 27V15a10 10 0 0 1 20 0v12" />
                    <path d="M11 27V16a5 5 0 0 1 10 0v11" />
                    <path d="M16 3v4" />
                </svg>
            </span>
            <span class="leading-tight">
                <span class="block text-[11px] font-semibold uppercase tracking-[0.16em] text-pine-700">Pondok Pesantren</span>
                <span class="block text-lg font-semibold tracking-tight text-pine-950">{{ $pesantren['short_name'] }}</span>
            </span>
        </a>

        <nav class="hidden items-center gap-8 lg:flex" aria-label="Navigasi utama">
            <a href="{{ $base }}#profil" class="nav-link">Profil</a>
            <a href="{{ $base }}#kopontren" class="nav-link">Kopontren</a>
            <a href="{{ $base }}#donasi" class="nav-link">Donasi</a>
            <a href="{{ $base }}#kalender" class="nav-link">Kalender</a>
            <a href="{{ $base }}#psb" class="nav-link">Pendaftaran</a>
        </nav>

        <div class="flex items-center gap-2 sm:gap-3">
            <button type="button" data-cart-view class="relative inline-flex h-11 w-11 items-center justify-center rounded-full border border-pine-200 bg-white text-pine-800 transition hover:border-pine-300 hover:bg-pine-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pine-600 focus-visible:ring-offset-2" aria-label="Lihat keranjang belanja">
                <x-icon name="cart" class="h-5 w-5" />
                <span data-cart-count class="absolute -right-1 -top-1 hidden min-w-5 rounded-full bg-sand-500 px-1.5 py-0.5 text-center text-[10px] font-bold leading-4 text-pine-950">0</span>
            </button>

            <a href="{{ route('psb.index') }}" class="btn bg-amber-500 font-bold text-emerald-950 shadow-[0_18px_35px_-20px_rgba(180,83,9,0.85)] hover:-translate-y-0.5 hover:bg-amber-600 hidden sm:inline-flex">
                Daftar Santri
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>

            @guest
                <a href="{{ route('login') }}" class="hidden items-center justify-center rounded-full border border-pine-200 bg-white px-4 py-2.5 text-sm font-semibold text-pine-800 transition hover:border-pine-300 hover:bg-pine-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pine-600 focus-visible:ring-offset-2 sm:inline-flex">
                    Masuk
                </a>
            @else
                <a href="{{ auth()->user()->dashboardUrl() }}" class="hidden items-center justify-center rounded-full border border-pine-200 bg-white px-4 py-2.5 text-sm font-semibold text-pine-800 transition hover:border-pine-300 hover:bg-pine-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pine-600 focus-visible:ring-offset-2 sm:inline-flex">
                    Dashboard
                </a>
            @endguest

            <button type="button" id="menu-toggle" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-pine-200 bg-white text-pine-900 transition hover:bg-pine-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pine-600 focus-visible:ring-offset-2 lg:hidden" aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu navigasi">
                <span data-menu-icon="open"><x-icon name="menu" class="h-5 w-5" /></span>
                <span data-menu-icon="close" class="hidden"><x-icon name="close" class="h-5 w-5" /></span>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden border-t border-pine-100 bg-cream lg:hidden">
        <nav class="shell flex flex-col gap-1 py-4" aria-label="Navigasi seluler">
            <a href="{{ $base }}#profil" class="rounded-xl px-3 py-3 text-sm font-medium text-pine-900 transition hover:bg-pine-50">Profil &amp; Visi Misi</a>
            <a href="{{ $base }}#kopontren" class="rounded-xl px-3 py-3 text-sm font-medium text-pine-900 transition hover:bg-pine-50">Katalog Kopontren</a>
            <a href="{{ $base }}#donasi" class="rounded-xl px-3 py-3 text-sm font-medium text-pine-900 transition hover:bg-pine-50">Portal Donasi</a>
            <a href="{{ $base }}#kalender" class="rounded-xl px-3 py-3 text-sm font-medium text-pine-900 transition hover:bg-pine-50">Kalender Akademik</a>
            <a href="{{ $base }}#psb" class="rounded-xl px-3 py-3 text-sm font-medium text-pine-900 transition hover:bg-pine-50">Pendaftaran Santri Baru</a>

            @guest
                <a href="{{ route('login') }}" class="mt-2 inline-flex items-center justify-center gap-2 rounded-xl border border-pine-200 px-3 py-3 text-sm font-semibold text-pine-800 transition hover:bg-pine-50">
                    Masuk ke Akun
                </a>
            @else
                <div class="mt-2 rounded-xl bg-pine-50 px-3 py-3">
                    <p class="text-xs text-pine-900/60">
                        Masuk sebagai <span class="font-semibold text-pine-950">{{ auth()->user()->name }}</span>
                    </p>
                    <div class="mt-2 flex items-center gap-2">
                        <a href="{{ auth()->user()->dashboardUrl() }}" class="btn btn-primary flex-1 px-4 py-2.5 text-xs">
                            Dashboard
                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-full border border-pine-200 bg-white px-4 py-2.5 text-xs font-semibold text-pine-700 transition hover:bg-pine-100">
                                <x-icon name="log-out" class="h-3.5 w-3.5" />
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @endguest

            <a href="{{ $base }}#kontak" class="btn btn-primary mt-2 w-full">
                Hubungi Kami
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </nav>
    </div>
</header>
