@php($base = $anchorBase ?? '')

<footer id="kontak" class="relative isolate scroll-mt-20 overflow-hidden bg-pine-950 text-white">
    <div class="pattern-dots pointer-events-none absolute inset-0 -z-10 opacity-30" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-24 top-0 -z-10 h-72 w-72 rounded-full bg-pine-700/25 blur-3xl" aria-hidden="true"></div>

    <div class="shell py-16 lg:py-20">
        <div class="grid gap-12 lg:grid-cols-[1.35fr_0.75fr_1fr_1.1fr]">
            <div>
                <a href="{{ $base }}#main" class="flex items-center gap-3" aria-label="{{ $pesantren['name'] }} — kembali ke atas">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-white/10 text-white ring-1 ring-white/15">
                        <svg viewBox="0 0 32 32" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 27V15a10 10 0 0 1 20 0v12" />
                            <path d="M11 27V16a5 5 0 0 1 10 0v11" />
                            <path d="M16 3v4" />
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-[11px] font-semibold uppercase tracking-[0.16em] text-pine-200/80">Pondok Pesantren</span>
                        <span class="block text-lg font-semibold tracking-tight text-white">{{ $pesantren['short_name'] }}</span>
                    </span>
                </a>

                <p class="mt-5 max-w-sm text-sm leading-relaxed text-pine-100/60">
                    {{ $pesantren['tagline'] }}. Membina generasi Qur'ani melalui pendidikan yang seimbang antara ilmu, adab, dan kemandirian.
                </p>

                <div class="mt-6 flex items-center gap-2">
                    <a href="#" class="grid h-10 w-10 place-items-center rounded-full border border-white/10 bg-white/5 text-pine-100 transition hover:border-white/25 hover:bg-white/10" aria-label="Instagram {{ $pesantren['short_name'] }}">
                        <x-icon name="instagram" class="h-4.5 w-4.5" />
                    </a>
                    <a href="#" class="grid h-10 w-10 place-items-center rounded-full border border-white/10 bg-white/5 text-pine-100 transition hover:border-white/25 hover:bg-white/10" aria-label="Facebook {{ $pesantren['short_name'] }}">
                        <x-icon name="facebook" class="h-4.5 w-4.5" />
                    </a>
                    <a href="#" class="grid h-10 w-10 place-items-center rounded-full border border-white/10 bg-white/5 text-pine-100 transition hover:border-white/25 hover:bg-white/10" aria-label="YouTube {{ $pesantren['short_name'] }}">
                        <x-icon name="youtube" class="h-4.5 w-4.5" />
                    </a>
                </div>
            </div>

            <nav aria-label="Navigasi footer">
                <h2 class="text-xs font-semibold uppercase tracking-[0.18em] text-pine-200/70">Jelajahi</h2>
                <ul class="mt-5 space-y-3 text-sm">
                    <li><a href="{{ $base }}#profil" class="text-pine-100/70 transition hover:text-white">Profil &amp; Visi Misi</a></li>
                    <li><a href="{{ $base }}#kopontren" class="text-pine-100/70 transition hover:text-white">Katalog Kopontren</a></li>
                    <li><a href="{{ $base }}#donasi" class="text-pine-100/70 transition hover:text-white">Portal Donasi</a></li>
                    <li><a href="{{ $base }}#psb" class="text-pine-100/70 transition hover:text-white">Pendaftaran Santri</a></li>
                </ul>
            </nav>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-[0.18em] text-pine-200/70">Kontak</h2>
                <ul class="mt-5 space-y-4 text-sm">
                    <li class="flex gap-3">
                        <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-sand-500" />
                        <span class="text-pine-100/70">{{ $pesantren['address'] }}</span>
                    </li>
                    <li class="flex gap-3">
                        <x-icon name="phone" class="mt-0.5 h-4 w-4 shrink-0 text-sand-500" />
                        <a href="{{ 'tel:' . $pesantren['phone_link'] }}" class="text-pine-100/70 transition hover:text-white">{{ $pesantren['phone'] }}</a>
                    </li>
                    <li class="flex gap-3">
                        <x-icon name="mail" class="mt-0.5 h-4 w-4 shrink-0 text-sand-500" />
                        <a href="{{ 'mailto:' . $pesantren['email'] }}" class="break-all text-pine-100/70 transition hover:text-white">{{ $pesantren['email'] }}</a>
                    </li>
                </ul>
            </div>

            <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                <p class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-pine-200/80">
                    <x-icon name="clock" class="h-4 w-4 text-sand-500" />
                    Layanan PSB
                </p>
                <p class="mt-3 text-sm font-medium text-white">{{ $pesantren['hours'] }}</p>
                <p class="mt-2 text-xs leading-relaxed text-pine-100/60">
                    Konsultasi pendaftaran, biaya pendidikan, dan kunjungan pesantren.
                </p>
                <a href="{{ route('psb.index') }}" class="btn btn-outline mt-5 w-full px-4 py-2.5 text-xs">
                    Daftar Sekarang
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        </div>

        <div class="mt-14 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-pine-100/45 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ $pesantren['name'] }}. Seluruh hak cipta dilindungi.</p>
            <p class="inline-flex items-center gap-1.5">
                Dibangun dengan
                <x-icon name="heart" class="h-3.5 w-3.5 text-sand-500" />
                menggunakan Laravel
            </p>
        </div>
    </div>
</footer>
