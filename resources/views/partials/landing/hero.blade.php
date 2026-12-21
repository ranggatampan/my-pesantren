<section id="beranda" class="relative isolate overflow-hidden">
    <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
        <div class="absolute -left-40 top-0 h-[26rem] w-[26rem] rounded-full bg-pine-100/80 blur-3xl"></div>
        <div class="absolute -right-24 top-32 h-80 w-80 rounded-full bg-sand-100/80 blur-3xl"></div>
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-pine-200/70 to-transparent"></div>
    </div>

    <div class="shell relative grid gap-14 pb-14 pt-12 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:gap-12 lg:pb-24 lg:pt-16">
        <div class="reveal">
            <p class="eyebrow">
                <span class="h-1.5 w-1.5 rounded-full bg-pine-500"></span>
                {{ $pesantren['name'] }} · Sejak {{ $pesantren['founded'] }}
            </p>

            <h1 class="heading-xl mt-6 font-serif">
                Mencetak generasi
                <span class="relative whitespace-nowrap">
                    <span class="relative z-10">Qur'ani</span>
                    <svg class="absolute -bottom-1 left-0 z-0 h-3 w-full text-sand-500/50" viewBox="0 0 120 12" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M2 9c26-6 66-7 116-3" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                    </svg>
                </span>
                yang berakhlak dan berdaya.
            </h1>

            <p class="lede mt-6 max-w-xl">
                Pesantren modern dengan kurikulum nasional, pembinaan tahfidz, dan kemandirian ekonomi melalui Kopontren. Kami mendampingi setiap santri tumbuh dalam ilmu, adab, dan amal.
            </p>

            <div class="mt-9 flex flex-col gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('psb.index') }}" class="btn bg-amber-500 font-bold text-emerald-950 shadow-[0_18px_35px_-20px_rgba(180,83,9,0.85)] hover:-translate-y-0.5 hover:bg-amber-600">
                    Daftar Santri Baru
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
                <a href="#kopontren" class="btn btn-soft">
                    Jelajahi Kopontren
                    <x-icon name="arrow-up-right" class="h-4 w-4" />
                </a>
            </div>

            <ul class="mt-9 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-pine-900/70">
                <li class="inline-flex items-center gap-2">
                    <x-icon name="shield-check" class="h-4 w-4 text-pine-600" />
                    Terakreditasi A
                </li>
                <li class="inline-flex items-center gap-2">
                    <x-icon name="book-open" class="h-4 w-4 text-pine-600" />
                    Nasional + Diniyah
                </li>
                <li class="inline-flex items-center gap-2">
                    <x-icon name="clock" class="h-4 w-4 text-pine-600" />
                    Pendampingan 24 jam
                </li>
            </ul>
        </div>

        <div class="reveal reveal-delay-1 relative mx-auto w-full max-w-xl lg:max-w-none">
            <div class="relative min-h-[27rem] overflow-hidden rounded-[2.5rem] shadow-soft ring-1 ring-pine-900/10 sm:min-h-[30rem]">
                <img
                    src="/images/hero-pesantren.jpg"
                    alt="Suasana asrama dan kegiatan santri Pondok Pesantren Al-Hikmah"
                    class="absolute inset-0 h-full w-full object-cover"
                    loading="eager"
                    decoding="async"
                >
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-900/85 via-emerald-900/55 to-transparent" aria-hidden="true"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/70 via-transparent to-transparent" aria-hidden="true"></div>

                <div class="relative flex h-full min-h-[27rem] flex-col p-7 sm:min-h-[30rem] sm:p-10">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-[11px] font-medium uppercase tracking-[0.32em] text-pine-100">Sejak {{ $pesantren['founded'] }}</p>
                        <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[11px] font-medium text-white/90 backdrop-blur">Terakreditasi A</span>
                    </div>

                    <p class="mt-5 max-w-xs text-sm leading-relaxed text-white/85">
                        Ilmu, adab, dan kemandirian tumbuh bersama dalam satu lingkungan asrama yang hangat.
                    </p>
                </div>
            </div>

            <div class="absolute -right-2 top-6 hidden w-52 rounded-2xl border border-emerald-900/10 bg-white p-4 shadow-xl shadow-emerald-900/5 sm:block lg:-right-6">
                <div @class([
                    'flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.14em]',
                    'text-pine-700' => $psb->is_open,
                    'text-red-700' => ! $psb->is_open,
                ])>
                    <span @class([
                        'h-1.5 w-1.5 rounded-full',
                        'bg-pine-500' => $psb->is_open,
                        'bg-red-500' => ! $psb->is_open,
                    ])></span>
                    {{ $psb->is_open ? 'Pendaftaran dibuka' : 'Pendaftaran ditutup' }}
                </div>
                <p class="mt-2 text-sm font-semibold text-pine-950">{{ $psb->heroGelombangLabel() }}</p>
                <p class="text-xs text-pine-900/60">{{ $psb->periode }}</p>
            </div>

            <div class="absolute -left-2 bottom-8 w-56 rounded-2xl border border-emerald-900/10 bg-white p-4 shadow-xl shadow-emerald-900/5 sm:-left-6 sm:bottom-10">
                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-pine-700">Donasi bulan ini</p>
                <p class="mt-2 text-xl font-semibold tracking-tight text-pine-950">Rp 42,8 jt</p>
                <div class="progress-track mt-3">
                    <span class="progress-fill" style="--progress: 72%"></span>
                </div>
                <p class="mt-2 text-[11px] text-pine-900/60">72% dari target bulanan</p>
            </div>
        </div>
    </div>

    <div class="shell relative pb-16 lg:pb-20">
        <ul class="reveal grid grid-cols-2 gap-3 rounded-[2rem] border border-emerald-900/10 bg-white p-3 shadow-xl shadow-emerald-900/5 sm:gap-4 lg:grid-cols-4">
            @foreach ($stats as $stat)
                <li class="flex items-center gap-3 rounded-3xl bg-pine-50/70 px-3 py-4 sm:gap-4 sm:px-5">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-white text-pine-700 ring-1 ring-pine-100">
                        <x-icon :name="$stat['icon']" class="h-5 w-5" />
                    </span>
                    <span class="min-w-0">
                        <span class="block text-xl font-semibold tracking-tight text-pine-950 sm:text-2xl">
                            @if (! is_null($stat['count']))
                                <span data-count="{{ $stat['count'] }}" data-suffix="{{ $stat['suffix'] }}">{{ $stat['value'] }}{{ $stat['suffix'] }}</span>
                            @else
                                {{ $stat['value'] }}
                            @endif
                        </span>
                        <span class="mt-0.5 block text-xs font-medium leading-snug text-pine-900/60">{{ $stat['label'] }}</span>
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
</section>
