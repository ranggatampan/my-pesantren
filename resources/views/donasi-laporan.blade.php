<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Transparansi: {{ $campaign->judul }} &mdash; {{ $pesantren['name'] ?? 'Pondok Pesantren Al-Hamdan' }}</title>
    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body class="bg-cream text-pine-950 antialiased">
    @include('partials.landing.navbar')

    <main class="pb-20 pt-28 sm:pt-32">
        <div class="shell">
            <div class="flex flex-wrap items-center gap-3 text-sm font-semibold text-pine-700">
                <a href="{{ route('donasi.index') }}" class="transition hover:text-pine-950">&larr; Semua Campaign</a>
                <span class="text-pine-300">/</span>
                <span class="text-pine-900/60">Laporan Transparansi</span>
            </div>

            <div class="mt-6 grid gap-8 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-8">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="badge bg-pine-50 text-pine-700 ring-1 ring-pine-100">{{ $campaign->kategori }}</span>
                        <span class="badge bg-sand-100 text-sand-700">
                            <x-icon name="shield-check" class="mr-1 h-3.5 w-3.5" />
                            Transparansi Penyaluran
                        </span>
                    </div>

                    <h1 class="mt-4 font-serif text-3xl font-semibold tracking-tight text-pine-950 sm:text-4xl">
                        {{ $campaign->judul }}
                    </h1>
                    <p class="mt-3 text-sm leading-relaxed text-pine-900/70 sm:text-base">
                        {{ $campaign->deskripsi }}
                    </p>
                </div>

                @if ($campaign->gambarUrl())
                    <div class="overflow-hidden rounded-[2rem] border border-emerald-900/10 bg-pine-50 shadow-lg lg:col-span-4">
                        <img src="{{ $campaign->gambarUrl() }}" alt="{{ $campaign->judul }}" class="aspect-[16/10] w-full object-cover">
                    </div>
                @endif
            </div>

            {{-- Ringkasan Dana --}}
            <section class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-3xl border border-emerald-900/10 bg-white p-5 shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/50">Target Dana</p>
                    <p class="mt-2 font-serif text-2xl font-semibold text-pine-950">
                        Rp {{ number_format($campaign->target_dana, 0, ',', '.') }}
                    </p>
                </div>
                <div class="rounded-3xl border border-emerald-900/10 bg-white p-5 shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/50">Dana Terkumpul</p>
                    <p class="mt-2 font-serif text-2xl font-semibold text-emerald-700">
                        Rp {{ number_format($campaign->terkumpul, 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs text-pine-900/55">{{ $campaign->progressPercentage() }}% dari target</p>
                </div>
                <div class="rounded-3xl border border-emerald-900/10 bg-white p-5 shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/50">Sudah Disalurkan</p>
                    <p class="mt-2 font-serif text-2xl font-semibold text-amber-600">
                        Rp {{ number_format($totalDisbursed, 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs text-pine-900/55">{{ $disbursedPercentage }}% dari dana terkumpul</p>
                </div>
                <div class="rounded-3xl border border-emerald-900/10 bg-pine-900 p-5 text-white shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-white/65">Sisa Saldo Amanah</p>
                    <p class="mt-2 font-serif text-2xl font-semibold">
                        Rp {{ number_format($remainingBalance, 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs text-white/70">{{ $verifiedDonations->count() }} donatur terverifikasi</p>
                </div>
            </section>

            {{-- Progress Penyaluran --}}
            <div class="mt-6 rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                    <span class="font-semibold text-pine-950">Rasio Penyaluran terhadap Dana Terkumpul</span>
                    <span class="font-semibold text-pine-700">{{ $disbursedPercentage }}% tersalurkan</span>
                </div>
                <div class="progress-track mt-3" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $disbursedPercentage }}">
                    <span class="progress-fill" style="--progress: {{ $disbursedPercentage }}%"></span>
                </div>
            </div>

            <div class="mt-10 grid gap-8 lg:grid-cols-12">
                {{-- Laporan Penyaluran Dana Keluar --}}
                <section class="lg:col-span-7">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="font-serif text-2xl font-semibold text-pine-950">Riwayat Penyaluran Dana</h2>
                        <span class="badge bg-pine-50 text-pine-700 ring-1 ring-pine-100">{{ $reports->count() }} laporan</span>
                    </div>

                    <div class="mt-5 space-y-4">
                        @forelse ($reports as $report)
                            <article class="rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <p class="text-xs font-semibold text-pine-700">
                                            {{ $report->tanggal_penyaluran->locale('id')->translatedFormat('d F Y') }}
                                            @if ($report->penerima)
                                                &middot; Penerima: {{ $report->penerima }}
                                            @endif
                                        </p>
                                        <h3 class="mt-1 font-serif text-xl font-semibold text-pine-950">{{ $report->judul }}</h3>
                                    </div>
                                    <span class="rounded-full bg-amber-50 px-3 py-1 text-sm font-bold text-amber-800 ring-1 ring-amber-200">
                                        - Rp {{ number_format($report->nominal_tersalurkan, 0, ',', '.') }}
                                    </span>
                                </div>

                                <p class="mt-3 text-sm leading-relaxed text-pine-900/75 whitespace-pre-line">{{ $report->deskripsi }}</p>

                                @if ($report->buktiFotoUrl())
                                    <div class="mt-4">
                                        @if ($report->isPdfBukti())
                                            <a
                                                href="{{ $report->buktiFotoUrl() }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center gap-2 rounded-full border border-pine-200 bg-pine-50 px-4 py-2 text-xs font-semibold text-pine-800 transition hover:bg-pine-100"
                                            >
                                                <x-icon name="file-text" class="h-4 w-4" />
                                                Lihat Bukti / Nota (PDF)
                                            </a>
                                        @else
                                            <a href="{{ $report->buktiFotoUrl() }}" target="_blank" rel="noopener noreferrer" class="group inline-block overflow-hidden rounded-2xl border border-emerald-900/10">
                                                <img
                                                    src="{{ $report->buktiFotoUrl() }}"
                                                    alt="Bukti penyaluran {{ $report->judul }}"
                                                    loading="lazy"
                                                    class="max-h-56 w-auto object-cover transition duration-300 group-hover:scale-[1.02]"
                                                >
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </article>
                        @empty
                            <div class="rounded-3xl border border-dashed border-pine-200 bg-white/70 p-8 text-center">
                                <p class="font-serif text-lg font-semibold text-pine-900">Belum ada laporan penyaluran</p>
                                <p class="mt-1 text-sm text-pine-900/60">
                                    Laporan dana keluar beserta bukti/nota akan ditampilkan di sini segera setelah admin melakukan penyaluran.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </section>

                {{-- Daftar Donatur Terverifikasi --}}
                <section class="lg:col-span-5">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="font-serif text-2xl font-semibold text-pine-950">Donatur Terverifikasi</h2>
                        <span class="badge bg-pine-50 text-pine-700 ring-1 ring-pine-100">{{ $verifiedDonations->count() }} donasi</span>
                    </div>

                    <div class="mt-5 rounded-3xl border border-emerald-900/10 bg-white p-5 shadow-sm">
                        @if ($verifiedDonations->isEmpty())
                            <p class="py-6 text-center text-sm text-pine-900/60">Belum ada donasi terverifikasi.</p>
                        @else
                            <ul class="divide-y divide-emerald-900/10" style="max-height: 520px; overflow-y: auto;">
                                @foreach ($verifiedDonations as $donation)
                                    @php
                                        $donorName = $donation->nama_donatur ?: ($donation->user?->name ?: 'Hamba Allah');
                                    @endphp
                                    <li class="py-3.5 first:pt-1 last:pb-1">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-semibold text-pine-950">{{ $donorName }}</p>
                                                <p class="mt-0.5 text-xs text-pine-900/50">
                                                    {{ $donation->created_at?->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                                </p>
                                            </div>
                                            <p class="shrink-0 text-sm font-bold text-emerald-700">
                                                Rp {{ number_format($donation->nominal, 0, ',', '.') }}
                                            </p>
                                        </div>
                                        @if ($donation->pesan)
                                            <p class="mt-1.5 rounded-xl bg-pine-50/70 px-3 py-2 text-xs italic text-pine-900/70">
                                                "{{ $donation->pesan }}"
                                            </p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
