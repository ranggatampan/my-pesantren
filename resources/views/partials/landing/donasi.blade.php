<section id="donasi" class="section-pad scroll-mt-20 bg-cream">
    <div class="shell">
        <div class="grid gap-8 lg:grid-cols-[0.95fr_1.05fr] lg:items-end">
            <div class="reveal">
                <p class="eyebrow">
                    <span class="h-1.5 w-1.5 rounded-full bg-sand-500"></span>
                    Portal Donasi
                </p>
                <h2 class="heading-lg mt-5 font-serif">Salurkan kebaikan,<br class="hidden sm:block"> tumbuhkan harapan.</h2>
            </div>
            <div class="reveal reveal-delay-1 lg:pb-2">
                <p class="lede">
                    Setiap donasi dikelola dengan amanah dan dilaporkan secara terbuka. Pilih campaign yang Anda dukung, lalu salurkan melalui kanal resmi pesantren.
                </p>
                <p class="mt-4 inline-flex items-center gap-2 text-sm font-medium text-pine-700">
                    <x-icon name="shield-check" class="h-4 w-4" />
                    Laporan penyaluran diperbarui setiap bulan
                </p>
            </div>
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

        <div class="mt-12 grid gap-6 md:grid-cols-2">
            @foreach ($campaigns as $campaign)
                <article class="reveal flex flex-col rounded-[2rem] border border-emerald-900/10 bg-white p-6 shadow-xl shadow-emerald-900/5 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-900/20 sm:p-8">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-pine-50 text-pine-700 ring-1 ring-pine-100">
                                <x-icon :name="$campaign['icon']" class="h-6 w-6" />
                            </span>
                            <span class="badge bg-pine-50 text-pine-700 ring-1 ring-pine-100">{{ $campaign['tag'] }}</span>
                        </div>
                        <div class="flex flex-wrap items-center justify-end gap-1.5">
                            @if ($campaign['is_target_reached'])
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-600 px-3 py-1 text-[11px] font-semibold text-white">
                                    <x-icon name="check" class="h-3.5 w-3.5" />
                                    Tercapai
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-sand-100 px-3 py-1 text-[11px] font-semibold text-sand-600">
                                <x-icon name="clock" class="h-3.5 w-3.5" />
                                {{ $campaign['days_left'] }} hari lagi
                            </span>
                        </div>
                    </div>

                    <h3 class="mt-6 font-serif text-xl font-semibold tracking-tight text-pine-950">{{ $campaign['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-pine-900/65">{{ $campaign['summary'] }}</p>

                    <div class="mb-5 mt-6">
                        <div class="flex items-end justify-between gap-4">
                            <p class="text-lg font-semibold tracking-tight text-pine-950">
                                Rp {{ number_format($campaign['raised'], 0, ',', '.') }}
                            </p>
                            <p class="text-sm font-semibold text-pine-700">{{ $campaign['percentage'] }}%</p>
                        </div>
                        <div
                            class="progress-track mt-3"
                            role="progressbar"
                            aria-label="Progress donasi {{ $campaign['title'] }}"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            aria-valuenow="{{ $campaign['percentage'] }}"
                        >
                            <span class="progress-fill" style="--progress: {{ $campaign['percentage'] }}%"></span>
                        </div>
                        <p class="mt-2 text-xs text-pine-900/55">
                            Terkumpul dari target Rp {{ number_format($campaign['target'], 0, ',', '.') }}
                        </p>
                        @if ($campaign['is_target_reached'])
                            <p class="mt-2.5 rounded-xl border border-emerald-200 bg-emerald-50/80 px-3 py-2 text-[11px] leading-relaxed text-emerald-900">
                                Target awal tercapai &mdash; kelebihan donasi tetap dibuka hingga batas waktu dan dialokasikan untuk kebutuhan pendukung atau program serupa.
                            </p>
                        @endif
                    </div>

                    <div class="mt-auto flex flex-wrap items-center justify-between gap-4 border-t border-emerald-900/10 pt-6">
                        <p class="inline-flex items-center gap-2 text-xs font-medium text-pine-900/60">
                            <x-icon name="users" class="h-4 w-4 text-pine-600" />
                            {{ number_format($campaign['donors'], 0, ',', '.') }} donatur
                        </p>
                        <button
                            type="button"
                            class="btn bg-amber-500 px-5 py-2.5 text-xs font-bold text-emerald-950 shadow-[0_18px_35px_-20px_rgba(180,83,9,0.85)] hover:-translate-y-0.5 hover:bg-amber-600"
                            data-donate-open
                            data-campaign-id="{{ $campaign['id'] }}"
                            data-campaign-title="{{ $campaign['title'] }}"
                        >
                            Donasi Sekarang
                            <x-icon name="arrow-up-right" class="h-4 w-4" />
                        </button>
                    </div>
                </article>
            @endforeach
        </div>

        <ul class="mt-8 flex flex-col gap-3 rounded-3xl border border-emerald-900/10 bg-white px-6 py-5 text-sm text-pine-900/70 shadow-xl shadow-emerald-900/5 sm:flex-row sm:items-center sm:justify-between">
            <li class="inline-flex items-center gap-2">
                <x-icon name="check" class="h-4 w-4 text-pine-600" />
                Transparan &amp; tercatat
            </li>
            <li class="inline-flex items-center gap-2">
                <x-icon name="check" class="h-4 w-4 text-pine-600" />
                Tepat sasaran
            </li>
            <li class="inline-flex items-center gap-2">
                <x-icon name="check" class="h-4 w-4 text-pine-600" />
                Laporan berkala
            </li>
        </ul>
    </div>
</section>
