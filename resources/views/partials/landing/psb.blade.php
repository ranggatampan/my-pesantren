<section id="psb" class="section-pad relative isolate scroll-mt-20 overflow-hidden bg-emerald-50/50">
    <div class="pointer-events-none absolute inset-0 -z-10 opacity-5" aria-hidden="true">
        <div class="pattern-soft absolute inset-0"></div>
        <div class="absolute -right-32 top-24 h-96 w-96 rounded-full bg-pine-600 blur-3xl"></div>
        <div class="absolute -left-24 bottom-10 h-80 w-80 rounded-full bg-amber-500 blur-3xl"></div>
    </div>

    <div class="shell">
        <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
            <div class="reveal max-w-2xl">
                <p class="eyebrow">
                    <span class="h-1.5 w-1.5 rounded-full bg-pine-500"></span>
                    Pendaftaran Santri Baru
                </p>
                <h2 class="heading-lg mt-5 font-serif">{{ $psb->judul_utama }}</h2>
                <p class="lede mt-5">
                    {{ $psb->subjudul }}
                </p>
            </div>
            <div @class([
                'reveal reveal-delay-1 inline-flex items-center gap-3 self-start rounded-2xl border px-4 py-3 text-sm lg:self-end',
                'border-pine-100 bg-pine-50/70 text-pine-800' => $psb->is_open,
                'border-red-200 bg-red-50 text-red-700' => ! $psb->is_open,
            ])>
                @if ($psb->is_open)
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-pine-500 opacity-60"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-pine-600"></span>
                    </span>
                    Pendaftaran sedang dibuka
                @else
                    <span class="h-2.5 w-2.5 rounded-full bg-red-500"></span>
                    Pendaftaran ditutup
                @endif
            </div>
        </div>

        <ol class="mt-12 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($steps as $step)
                <li class="reveal relative flex flex-col rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-xl shadow-emerald-900/5 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-900/20">
                    <div class="flex items-center justify-between">
                        <span class="grid h-11 w-11 place-items-center rounded-2xl bg-pine-50 text-pine-700 ring-1 ring-pine-100">
                            <x-icon :name="$step['icon']" class="h-5 w-5" />
                        </span>
                        <span class="text-3xl font-semibold tracking-tight text-pine-100">0{{ $loop->iteration }}</span>
                    </div>
                    <p class="mt-5 inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-[0.12em] text-pine-600">
                        <x-icon name="clock" class="h-3.5 w-3.5" />
                        {{ $step['meta'] }}
                    </p>
                    <h3 class="mt-2 font-serif text-base font-semibold text-pine-950">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-pine-900/65">{{ $step['description'] }}</p>
                </li>
            @endforeach
        </ol>

        <div class="mt-6 grid gap-6 lg:grid-cols-[1.05fr_0.95fr]">
            <div class="reveal rounded-3xl border border-emerald-900/10 bg-white p-7 shadow-xl shadow-emerald-900/5 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-900/20 sm:p-8">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-pine-50 text-pine-700 ring-1 ring-pine-100">
                        <x-icon name="book-open" class="h-5 w-5" />
                    </span>
                    <h3 class="font-serif text-base font-semibold text-pine-950">Dokumen yang disiapkan</h3>
                </div>
                <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                    @foreach ($requirements as $requirement)
                        <li class="flex items-start gap-2.5 text-sm text-pine-900/70">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-pine-100 text-pine-700">
                                <x-icon name="check" class="h-3 w-3" />
                            </span>
                            {{ $requirement }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="reveal reveal-delay-1 rounded-3xl border border-emerald-900/10 bg-white p-7 shadow-xl shadow-emerald-900/5 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-900/20 sm:p-8">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-pine-50 text-pine-700 ring-1 ring-pine-100">
                        <x-icon name="calendar" class="h-5 w-5" />
                    </span>
                    <h3 class="font-serif text-base font-semibold text-pine-950">{{ $psb->jadwal_judul }}</h3>
                </div>
                <dl class="mt-6 space-y-3">
                    @foreach ($schedule as $row)
                        <div class="flex items-center justify-between gap-4 border-b border-pine-100/80 pb-3 last:border-0 last:pb-0">
                            <dt class="text-xs font-medium uppercase tracking-[0.1em] text-pine-900/50">{{ $row['label'] }}</dt>
                            <dd class="text-right text-sm font-semibold text-pine-950">{{ $row['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
                <p class="mt-5 text-xs leading-relaxed text-pine-900/55">
                    {{ $psb->catatan_kaki }}
                </p>
            </div>
        </div>

        <div class="reveal relative mt-10 isolate overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-pine-900 via-pine-800 to-pine-950 px-7 py-10 text-white shadow-soft sm:px-12 sm:py-14">
            <div class="pattern-dots pointer-events-none absolute inset-0 -z-10 opacity-50" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-16 -top-20 -z-10 h-64 w-64 rounded-full border border-white/10" aria-hidden="true"></div>

            <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <p class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-sand-500">
                        <x-icon name="sparkles" class="h-4 w-4" />
                        Kuota terbatas
                    </p>
                    <h3 class="mt-4 font-serif text-2xl font-semibold leading-tight tracking-tight text-white sm:text-3xl">
                        Mulai langkah pertama menuju pendidikan yang bermakna.
                    </h3>
                    <p class="mt-3 text-sm leading-relaxed text-pine-100/70">
                        Tim PSB siap membantu proses pendaftaran Anda pada {{ $pesantren['hours'] }}.
                    </p>
                </div>
                <div class="flex shrink-0 flex-col gap-3 sm:flex-row lg:flex-col">
                    <a href="{{ route('psb.index') }}" class="btn btn-gold">
                        {{ $psb->is_open ? 'Daftar Sekarang' : 'Lihat Info Penutupan' }}
                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ 'tel:' . $pesantren['phone_link'] }}" class="btn btn-outline">
                        <x-icon name="phone" class="h-4 w-4" />
                        Hubungi Panitia
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
