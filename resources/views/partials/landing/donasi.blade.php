@php($activeCampaignsCount = $activeCampaignsCount ?? count($campaigns))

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

        <div @class([
            'mt-12 grid gap-6 md:grid-cols-2',
            'lg:grid-cols-3' => count($campaigns) >= 3,
        ])>
            @foreach ($campaigns as $campaign)
                @include('partials.landing.donasi-card', ['campaign' => $campaign, 'useReveal' => true])
            @endforeach
        </div>

        @if ($activeCampaignsCount > count($campaigns))
            <div class="mt-8 flex justify-center">
                <a
                    href="{{ route('donasi.index') }}"
                    class="btn border border-pine-200 bg-white px-6 py-3 text-sm font-semibold text-pine-800 shadow-sm transition hover:-translate-y-0.5 hover:border-pine-300 hover:bg-pine-50"
                >
                    Lihat Semua Campaign ({{ $activeCampaignsCount }})
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        @endif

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
