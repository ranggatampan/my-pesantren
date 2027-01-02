<article @class([
    'flex flex-col rounded-[2rem] border border-emerald-900/10 bg-white p-6 shadow-xl shadow-emerald-900/5 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-900/20',
    'reveal' => $useReveal ?? false,
])>
    @if ($campaign['image'])
        <div class="-mx-6 -mt-6 mb-5 aspect-[16/10] overflow-hidden rounded-t-[2rem] border-b border-emerald-900/10 bg-pine-50">
            <img
                src="{{ $campaign['image'] }}"
                alt="{{ $campaign['title'] }}"
                loading="lazy"
                class="h-full w-full object-cover transition duration-500 hover:scale-105"
            >
        </div>
    @endif

    <div class="flex items-start justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2.5">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-pine-50 text-pine-700 ring-1 ring-pine-100">
                <x-icon :name="$campaign['icon']" class="h-5 w-5" />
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

    <h3 class="mt-5 font-serif text-xl font-semibold tracking-tight text-pine-950">{{ $campaign['title'] }}</h3>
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
    
    <div class="mb-4 flex items-center justify-between gap-3 rounded-2xl bg-pine-50/70 px-3.5 py-2.5 text-xs">
        <span class="text-pine-900/70">
            Tersalurkan: <strong class="text-pine-950">Rp {{ number_format($campaign['disbursed'] ?? 0, 0, ',', '.') }}</strong>
        </span>
        <a
            href="{{ $campaign['report_url'] ?? route('donasi.laporan', $campaign['id']) }}"
            class="inline-flex items-center gap-1 font-semibold text-pine-700 underline-offset-2 hover:text-pine-950 hover:underline"
        >
            Laporan ({{ $campaign['reports_count'] ?? 0 }})
        </a>
    </div>

    <div class="mt-auto flex flex-wrap items-center justify-between gap-4 border-t border-emerald-900/10 pt-5">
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
