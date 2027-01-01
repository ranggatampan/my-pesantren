@use('Illuminate\Support\Facades\Storage')

@php
    $isSantriCountError = $errors->any() && old('_form') === 'update_santri_count';
    $isPsbInfoError = $errors->any() && old('_form') === 'update_psb_info';
    $requirementsTextValue = $isPsbInfoError
        ? old('requirements_text')
        : implode("\n", $psbSetting->requirements ?? []);
    $stepsValues = $isPsbInfoError ? old('steps', $psbSetting->steps) : $psbSetting->steps;

    $radius = 45;
    $circumference = 2 * pi() * $radius;
    $lakiDash = $genderStats['hasData'] ? ($genderStats['lakiPercent'] / 100) * $circumference : 0;
@endphp

<x-layouts.dashboard
    title="Dashboard Admin"
    subtitle="Kelola statistik santri dan tinjau pendaftaran calon santri baru dari akun wali santri."
    :hide-header="true"
>
    <div class="grid gap-6 lg:grid-cols-12 lg:items-stretch">
        {{-- KOLOM KIRI: Kartu Total Santri & Total Pendaftar --}}
        <div class="flex flex-col gap-6 lg:col-span-5 xl:col-span-4">
            {{-- 1. KARTU TOTAL SANTRI --}}
            <section class="pattern-islamic-dark relative overflow-hidden rounded-3xl p-6 text-white shadow-[0_18px_40px_-24px_rgba(15,59,46,0.75)]" aria-labelledby="total-santri-heading">
                <div class="relative z-10 flex items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 id="total-santri-heading" class="text-xl font-semibold tracking-tight text-white">Total Santri</h2>
                            <button
                                type="button"
                                data-santri-count-open
                                class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-0.5 text-[11px] font-semibold text-white transition hover:bg-white/25 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                                aria-label="Ubah total santri pondok"
                            >
                                <x-icon name="pencil" class="h-3 w-3" />
                                Ubah
                            </button>
                        </div>
                        <p class="mt-2 text-3xl font-bold tracking-tight tabular-nums sm:text-4xl">
                            {{ number_format($psbSetting->total_santri_pondok, 0, ',', '.') }}
                        </p>
                        <p class="mt-1 text-xs text-white/80">
                            {{ $keaktifanCounts['aktif'] }} aktif · {{ $keaktifanCounts['lulus'] }} lulus · {{ $keaktifanCounts['keluar'] }} keluar
                        </p>
                    </div>

                    <span class="shrink-0 text-white" aria-hidden="true">
                        <x-icon name="students-cap" class="h-16 w-16 sm:h-[72px] sm:w-[72px]" />
                    </span>
                </div>

                <div class="relative z-10 mt-5 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm font-medium text-white">
                    <span class="inline-flex items-center gap-2">
                        <span class="h-3.5 w-3.5 rounded-full bg-[#d89cf6]" aria-hidden="true"></span>
                        perempuan
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="h-3.5 w-3.5 rounded-full bg-[#2f9bff]" aria-hidden="true"></span>
                        laki laki
                    </span>
                </div>

                <div class="relative z-10 mt-4 flex items-center justify-center gap-3 sm:gap-4">
                    <div class="text-center">
                        <p class="text-xs font-medium text-white/90 sm:text-sm">laki laki</p>
                        <p class="text-base font-bold tabular-nums text-white">{{ $genderStats['lakiPercent'] }}%</p>
                    </div>

                    <div class="relative h-36 w-36 shrink-0 sm:h-40 sm:w-40">
                        <svg viewBox="0 0 200 200" class="h-full w-full -rotate-90" role="img" aria-label="Perbandingan pendaftar laki-laki {{ $genderStats['lakiPercent'] }} persen dan perempuan {{ $genderStats['perempuanPercent'] }} persen">
                            @if ($genderStats['hasData'])
                                <circle
                                    cx="100"
                                    cy="100"
                                    r="{{ $radius }}"
                                    fill="transparent"
                                    stroke="#d89cf6"
                                    stroke-width="90"
                                    tabindex="0"
                                    class="pie-slice cursor-pointer"
                                    data-pie-label="Perempuan"
                                    data-pie-value="{{ $genderStats['perempuanCount'] }}"
                                    data-pie-percent="{{ $genderStats['perempuanPercent'] }}"
                                />
                                <circle
                                    cx="100"
                                    cy="100"
                                    r="{{ $radius }}"
                                    fill="transparent"
                                    stroke="#2f9bff"
                                    stroke-width="90"
                                    stroke-dasharray="{{ $lakiDash }} {{ $circumference }}"
                                    stroke-dashoffset="0"
                                    tabindex="0"
                                    class="pie-slice cursor-pointer"
                                    data-pie-label="Laki-laki"
                                    data-pie-value="{{ $genderStats['lakiCount'] }}"
                                    data-pie-percent="{{ $genderStats['lakiPercent'] }}"
                                />
                            @else
                                {{-- Kondisi kosong tanpa dummy data --}}
                                <circle
                                    cx="100"
                                    cy="100"
                                    r="68"
                                    fill="rgba(255,255,255,0.06)"
                                    stroke="rgba(255,255,255,0.22)"
                                    stroke-width="10"
                                    stroke-dasharray="8 8"
                                />
                            @endif
                        </svg>

                        @unless ($genderStats['hasData'])
                            <div class="pointer-events-none absolute inset-0 flex items-center justify-center px-3 text-center">
                                <span class="text-[11px] font-medium leading-tight text-white/80">Belum ada data</span>
                            </div>
                        @endunless

                        <div
                            id="gender-pie-tooltip"
                            class="pointer-events-none absolute -bottom-3 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-full bg-[#06251a] px-3 py-1 text-[11px] font-semibold text-white opacity-0 shadow-lg transition-opacity duration-150"
                            role="status"
                            aria-live="polite"
                        ></div>
                    </div>

                    <div class="text-center">
                        <p class="text-xs font-medium text-white/90 sm:text-sm">perempuan</p>
                        <p class="text-base font-bold tabular-nums text-white">{{ $genderStats['perempuanPercent'] }}%</p>
                    </div>
                </div>
            </section>

            {{-- 2. KARTU TOTAL PENDAFTAR --}}
            <section class="pattern-islamic-light flex flex-1 flex-col justify-between rounded-3xl border border-[#d6ddd9] p-6 shadow-[0_14px_30px_-24px_rgba(15,59,46,0.28)]" aria-labelledby="total-pendaftar-heading">
                <div>
                    <h2 id="total-pendaftar-heading" class="text-xl font-bold tracking-tight text-ink sm:text-2xl">Total Pendaftar</h2>

                    <div class="mt-3 flex items-baseline justify-between gap-2">
                        <span class="text-3xl font-bold tabular-nums text-ink sm:text-4xl">{{ $pendaftarCounts['total'] }}</span>
                        <span class="text-xl font-semibold text-ink sm:text-2xl">Calon Santri</span>
                    </div>

                    <div class="mt-6 space-y-4">
                        <div class="flex items-baseline justify-between gap-2 border-b-[3px] border-[#e5a122] pb-2">
                            <span class="text-2xl font-semibold tabular-nums text-[#e5a122] sm:text-3xl">{{ $pendaftarCounts['pending'] }}</span>
                            <span class="text-base font-medium text-[#d48f12] sm:text-lg">Menunggu Verifikasi</span>
                        </div>

                        <div class="flex items-baseline justify-between gap-2 border-b-[3px] border-[#1d9a6c] pb-2">
                            <span class="text-2xl font-semibold tabular-nums text-[#1d9a6c] sm:text-3xl">{{ $pendaftarCounts['diterima'] }}</span>
                            <span class="text-base font-medium text-[#158259] sm:text-lg">Diterima</span>
                        </div>

                        <div class="flex items-baseline justify-between gap-2 border-b-[3px] border-[#b82a33] pb-2">
                            <span class="text-2xl font-semibold tabular-nums text-[#b82a33] sm:text-3xl">{{ $pendaftarCounts['ditolak'] }}</span>
                            <span class="text-base font-medium text-[#a3222a] sm:text-lg">Ditolak</span>
                        </div>
                    </div>
                </div>

                <div id="panel-informasi" class="mt-6 flex flex-wrap items-center justify-between gap-2 border-t border-pine-100 pt-4">
                    <span @class([
                        'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold',
                        'bg-emerald-100 text-emerald-800' => $psbSetting->is_open,
                        'bg-red-100 text-red-700' => ! $psbSetting->is_open,
                    ])>
                        <span @class([
                            'h-2 w-2 rounded-full',
                            'bg-emerald-600' => $psbSetting->is_open,
                            'bg-red-600' => ! $psbSetting->is_open,
                        ])></span>
                        {{ $psbSetting->is_open ? 'PSB Dibuka' : 'PSB Ditutup' }}
                    </span>

                    <div class="flex flex-wrap items-center gap-1.5">
                        <form method="POST" action="{{ route('admin.psb.toggle') }}">
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                @class([
                                    'rounded-full px-3 py-1.5 text-xs font-semibold transition',
                                    'bg-[#9e1b1b] text-white hover:bg-[#7f1515]' => $psbSetting->is_open,
                                    'bg-[#0f3b2e] text-white hover:bg-[#14503f]' => ! $psbSetting->is_open,
                                ])
                            >
                                {{ $psbSetting->is_open ? 'Tutup PSB' : 'Buka PSB' }}
                            </button>
                        </form>
                        <button
                            type="button"
                            data-psb-info-open
                            class="inline-flex items-center gap-1 rounded-full border border-pine-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0f3b2e] transition hover:bg-pine-50"
                        >
                            <x-icon name="pencil" class="h-3 w-3" />
                            Info PSB
                        </button>
                    </div>
                </div>
            </section>
        </div>

        {{-- KOLOM KANAN: Kartu Besar Pendaftaran Santri Baru --}}
        <section class="flex flex-col overflow-hidden rounded-3xl bg-[#0f3b2e] text-white shadow-[0_20px_45px_-24px_rgba(15,59,46,0.7)] lg:col-span-7 xl:col-span-8" aria-labelledby="psb-admin-heading">
            <div class="relative overflow-hidden px-6 pb-5 pt-7 sm:px-7">
                <img
                    src="{{ asset('images/hero-pesantren.jpg') }}"
                    alt=""
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-20 mix-blend-luminosity"
                >
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#0f3b2e]/55 via-[#0f3b2e]/80 to-[#0f3b2e]" aria-hidden="true"></div>

                <div class="relative z-10 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h1 id="psb-admin-heading" class="text-2xl font-bold tracking-tight text-white sm:text-3xl">Pendaftaran Santri Baru</h1>
                        <p class="mt-1 text-sm text-white/85">Seluruh calon santri yang mendaftar melalui akun wali santri.</p>
                    </div>
                    <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-white ring-1 ring-white/20">
                        {{ $pendaftarCounts['total'] }} pendaftar
                    </span>
                </div>
            </div>
            <div class="flex flex-1 flex-col px-4 pb-5 sm:px-6">
                {{-- Tab & Kolom Pencarian dalam 1 baris rapi --}}
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <a
                            href="{{ route('admin.dashboard', ['tab' => 'pendaftaran']) }}"
                            @class([
                                'rounded-full px-4 py-1.5 text-xs font-bold transition',
                                'bg-white text-[#0f3b2e]' => $activeTab === 'pendaftaran',
                                'bg-white/15 text-white hover:bg-white/25' => $activeTab !== 'pendaftaran',
                            ])
                        >
                            Pendaftaran Baru ({{ $pendaftarCounts['total'] }})
                        </a>
                        <a
                            href="{{ route('admin.dashboard', ['tab' => 'santri']) }}"
                            @class([
                                'rounded-full px-4 py-1.5 text-xs font-bold transition',
                                'bg-white text-[#0f3b2e]' => $activeTab === 'santri',
                                'bg-white/15 text-white hover:bg-white/25' => $activeTab !== 'santri',
                            ])
                        >
                            Santri Aktif / Alumni ({{ $keaktifanCounts['aktif'] }})
                        </a>
                    </div>

                    <form method="GET" action="{{ route('admin.dashboard') }}" class="relative w-full sm:w-64">
                        <input type="hidden" name="tab" value="{{ $activeTab }}">
                        <input
                            type="search"
                            name="q"
                            value="{{ $search ?? '' }}"
                            placeholder="Cari nama, NISN, wali..."
                            class="w-full rounded-full bg-white py-2 pl-4 pr-10 text-xs text-ink placeholder:text-[#6b7d75] outline-none focus:ring-2 focus:ring-[#e58632]"
                        >
                        <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 grid h-7 w-7 place-items-center rounded-full text-[#0f3b2e] hover:bg-pine-50" aria-label="Cari">
                            <x-icon name="search" class="h-3.5 w-3.5" />
                        </button>
                    </form>
                </div>

                @if ($activeTab === 'pendaftaran')
                    <div class="hidden items-center gap-3 rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-[#0f3b2e] md:grid md:grid-cols-12">
                        <span class="col-span-4">Nama</span>
                        <span class="col-span-3">Wali</span>
                        <span class="col-span-1 text-center">Detail</span>
                        <span class="col-span-2 text-center">Status</span>
                        <span class="col-span-2 text-right">Aksi</span>
                    </div>

                    <div class="mt-2.5 flex-1 space-y-2.5">
                        @forelse ($santris as $santri)
                            @php
                                $status = $santri->status_pendaftaran;
                                $fotoUrl = $santri->pas_foto ? Storage::url($santri->pas_foto) : null;
                                $kkUrl = $santri->kartu_keluarga ? Storage::url($santri->kartu_keluarga) : null;
                                $aktaUrl = $santri->akta_kelahiran ? Storage::url($santri->akta_kelahiran) : null;
                                $tempatTanggalLahir = trim(($santri->tempat_lahir ?? '').', '.$santri->tanggal_lahir->locale('id')->translatedFormat('d M Y'), ', ');
                            @endphp

                            <article class="grid grid-cols-1 items-center gap-3 rounded-2xl bg-white px-4 py-3 text-ink shadow-sm md:grid-cols-12">
                                <div class="min-w-0 md:col-span-4">
                                    <p class="truncate text-sm font-bold text-ink">{{ $santri->nama_lengkap }}</p>
                                    <p class="mt-0.5 text-xs text-[#455950]">
                                        <span class="font-mono">{{ $santri->nisn }}</span> · {{ $santri->jenis_kelamin->label() }}
                                    </p>
                                </div>
                                <div class="min-w-0 md:col-span-3">
                                    <p class="truncate text-sm font-medium text-ink">{{ $santri->user->name }}</p>
                                    @if ($santri->no_hp)
                                        <p class="mt-0.5 text-xs text-[#455950]">{{ $santri->no_hp }}</p>
                                    @endif
                                </div>
                                <div class="flex md:col-span-1 md:justify-center">
                                    <button
                                        type="button"
                                        data-detail-open
                                        data-nama="{{ $santri->nama_lengkap }}"
                                        data-nisn="{{ $santri->nisn }}"
                                        data-ttl="{{ $tempatTanggalLahir }}"
                                        data-jk="{{ $santri->jenis_kelamin->label() }}"
                                        data-asal-sekolah="{{ $santri->asal_sekolah ?? '—' }}"
                                        data-jenjang="{{ $santri->jenjang_tujuan ?? '—' }}"
                                        data-wali="{{ $santri->user->name }}"
                                        data-email="{{ $santri->user->email }}"
                                        data-no-hp="{{ $santri->no_hp ?? '' }}"
                                        data-alamat="{{ $santri->alamat ?? '—' }}"
                                        data-foto="{{ $fotoUrl ?? '' }}"
                                        data-inisial="{{ mb_substr($santri->nama_lengkap, 0, 1) }}"
                                        data-kk="{{ $kkUrl ?? '' }}"
                                        data-akta="{{ $aktaUrl ?? '' }}"
                                        data-status-label="{{ $status->label() }}"
                                        data-status-value="{{ $status->value }}"
                                        class="inline-flex min-h-[32px] items-center justify-center rounded-full bg-[#0f3b2e] px-3.5 py-1 text-xs font-semibold text-white transition hover:bg-[#175542]"
                                    >
                                        Lihat
                                    </button>
                                </div>
                                <div class="flex md:col-span-2 md:justify-center">
                                    <span @class([
                                        'inline-flex min-w-[84px] items-center justify-center rounded-full px-3 py-1 text-xs font-semibold',
                                        'bg-[#fef3c7] text-[#92400e]' => $status->value === 'pending',
                                        'bg-[#dcfce7] text-[#166534]' => $status->value === 'diterima',
                                        'bg-[#fee2e2] text-[#991b1b]' => $status->value === 'ditolak',
                                    ])>
                                        {{ $status->label() }}
                                    </span>
                                </div>
                                <div class="md:col-span-2">
                                    <form method="POST" action="{{ route('admin.santri.status', $santri) }}" class="flex flex-row justify-end gap-1.5 md:flex-col">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" name="status" value="diterima" @disabled($status->value !== 'pending') class="inline-flex min-h-[30px] items-center justify-center rounded-full bg-[#bbf7d0] px-3 py-1 text-xs font-bold text-[#0f3b2e] transition hover:bg-[#86efac] disabled:bg-gray-100 disabled:text-gray-400">Setujui</button>
                                        <button type="submit" name="status" value="ditolak" @disabled($status->value !== 'pending') class="inline-flex min-h-[30px] items-center justify-center rounded-full bg-[#9e1b1b] px-3 py-1 text-xs font-bold text-white transition hover:bg-[#7f1515] disabled:bg-gray-100 disabled:text-gray-400">Tolak</button>
                                    </form>
                                </div>
                            </article>
                        @empty
                            <div class="rounded-2xl bg-white/95 px-6 py-12 text-center text-[#0f3b2e]">
                                <p class="text-base font-bold">Belum ada data pendaftar</p>
                            </div>
                        @endforelse
                    </div>

                    @if ($santris->hasPages())
                        <nav class="mt-4 flex items-center justify-center gap-2 text-sm text-white" aria-label="Paginasi pendaftar">
                            {{ $santris->links() }}
                        </nav>
                    @endif
                @else
                    <div class="hidden items-center gap-3 rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-[#0f3b2e] md:grid md:grid-cols-12">
                        <span class="col-span-4">Nama Santri</span>
                        <span class="col-span-3">Wali</span>
                        <span class="col-span-2 text-center">Status</span>
                        <span class="col-span-3 text-right">Ubah Status</span>
                    </div>

                    <div class="mt-2.5 flex-1 space-y-2.5">
                        @forelse ($santriDiterima as $santri)
                            <article class="grid grid-cols-1 items-center gap-3 rounded-2xl bg-white px-4 py-3 text-ink shadow-sm md:grid-cols-12">
                                <div class="min-w-0 md:col-span-4">
                                    <p class="truncate text-sm font-bold text-ink">{{ $santri->nama_lengkap }}</p>
                                    <p class="mt-0.5 text-xs text-[#455950]">
                                        <span class="font-mono">{{ $santri->nisn }}</span> · {{ $santri->jenjang_tujuan ?? '—' }}
                                        @if ($santri->tanggal_nonaktif)
                                            · {{ $santri->tanggal_nonaktif->locale('id')->translatedFormat('d M Y') }}
                                        @endif
                                    </p>
                                </div>
                                <div class="min-w-0 md:col-span-3">
                                    <p class="truncate text-sm font-medium text-ink">{{ $santri->user->name }}</p>
                                </div>
                                <div class="flex md:col-span-2 md:justify-center">
                                    <span @class([
                                        'inline-flex min-w-[76px] items-center justify-center rounded-full px-3 py-1 text-xs font-semibold',
                                        'bg-emerald-100 text-emerald-800' => $santri->status_santri === 'aktif',
                                        'bg-sky-100 text-sky-800' => $santri->status_santri === 'lulus',
                                        'bg-red-100 text-red-700' => $santri->status_santri === 'keluar',
                                    ])>
                                        {{ $santri->statusSantriLabel() }}
                                    </span>
                                </div>
                                <div class="md:col-span-3">
                                    <form method="POST" action="{{ route('admin.santri.keaktifan', $santri) }}" class="flex flex-wrap items-center gap-1.5 md:justify-end">
                                        @csrf
                                        @method('PATCH')
                                        @if ($santri->status_santri === 'aktif')
                                            <button type="submit" name="status_santri" value="lulus" class="rounded-full bg-sky-100 px-3 py-1 text-xs font-bold text-sky-800 transition hover:bg-sky-200">Lulus</button>
                                            <button type="submit" name="status_santri" value="keluar" class="rounded-full bg-[#9e1b1b] px-3 py-1 text-xs font-bold text-white transition hover:bg-[#7f1515]">Keluar</button>
                                        @else
                                            <button type="submit" name="status_santri" value="aktif" class="rounded-full bg-[#bbf7d0] px-3 py-1 text-xs font-bold text-[#0f3b2e] transition hover:bg-[#86efac]">Aktifkan</button>
                                        @endif
                                    </form>
                                </div>
                            </article>
                        @empty
                            <div class="rounded-2xl bg-white/95 px-6 py-12 text-center text-[#0f3b2e]">
                                <p class="text-base font-bold">Belum ada santri yang diterima</p>
                            </div>
                        @endforelse
                    </div>

                    @if ($santriDiterima->hasPages())
                        <nav class="mt-4 flex items-center justify-center gap-2 text-sm text-white" aria-label="Paginasi santri aktif">
                            {{ $santriDiterima->appends(['tab' => 'santri', 'q' => $search ?? ''])->links() }}
                        </nav>
                    @endif
                @endif
            </div>
        </section>
    </div>

    {{-- Ringkasan Koneksi ke Modul Keuangan --}}
    <section class="mt-6 grid gap-4 sm:grid-cols-3" aria-label="Ringkasan koneksi modul keuangan">
        <a href="{{ route('admin.keuangan.index') }}" class="flex items-center justify-between rounded-2xl border border-[#e3decb] bg-white px-5 py-4 transition hover:border-[#0f3b2e]/40 hover:shadow-sm">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[#455950]">Total Saldo Wali</p>
                <p class="mt-1 text-lg font-bold text-[#0f3b2e]"><x-rupiah :value="$keuangan['totalSaldo']" /></p>
            </div>
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-pine-50 text-[#0f3b2e]">
                <x-icon name="banknote" class="h-5 w-5" />
            </span>
        </a>

        <a href="{{ route('admin.keuangan.index') }}" class="flex items-center justify-between rounded-2xl border border-[#e3decb] bg-white px-5 py-4 transition hover:border-[#0f3b2e]/40 hover:shadow-sm">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[#455950]">Top-Up Menunggu</p>
                <p class="mt-1 text-lg font-bold text-[#0f3b2e]">{{ $keuangan['pendingTopUp'] }} pengajuan</p>
            </div>
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-50 text-[#d48f12]">
                <x-icon name="clock" class="h-5 w-5" />
            </span>
        </a>

        <a href="{{ route('admin.keuangan.index') }}" class="flex items-center justify-between rounded-2xl border border-[#e3decb] bg-white px-5 py-4 transition hover:border-[#0f3b2e]/40 hover:shadow-sm">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[#455950]">Tagihan SPP Belum Lunas</p>
                <p class="mt-1 text-lg font-bold text-[#0f3b2e]">{{ $keuangan['belumDibayar'] }} tagihan</p>
            </div>
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-50 text-[#1d9a6c]">
                <x-icon name="receipt" class="h-5 w-5" />
            </span>
        </a>
    </section>

    {{-- MODAL 1: Ubah Total Santri Pondok --}}
    <div
        id="admin-santri-count-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center p-4"
        data-santri-count-modal
        data-open-on-error="{{ $isSantriCountError ? 'true' : 'false' }}"
        role="dialog"
        aria-modal="true"
        aria-labelledby="santri-count-modal-title"
    >
        <div class="absolute inset-0 bg-[#06251a]/60 backdrop-blur-sm" data-santri-count-close aria-hidden="true"></div>
        <div class="relative z-10 w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-3 border-b border-pine-100 pb-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#2f6f58]">Statistik Pondok</p>
                    <h3 id="santri-count-modal-title" class="mt-1 text-lg font-bold text-[#0f3b2e]">Ubah Total Santri Pondok</h3>
                </div>
                <button type="button" data-santri-count-close class="grid h-9 w-9 place-items-center rounded-full border border-pine-100 text-[#0f3b2e] hover:bg-pine-50" aria-label="Tutup">
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>

            <form method="POST" action="{{ route('admin.psb.santri-count') }}" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')
                <input type="hidden" name="_form" value="update_santri_count">

                <div>
                    <label for="total_santri_pondok" class="mb-2 block text-sm font-semibold text-[#0f3b2e]">Jumlah Santri Aktif di Pondok</label>
                    <input
                        id="total_santri_pondok"
                        name="total_santri_pondok"
                        type="number"
                        min="0"
                        max="1000000"
                        value="{{ $isSantriCountError ? old('total_santri_pondok') : $psbSetting->total_santri_pondok }}"
                        required
                        class="w-full rounded-xl border border-pine-200 bg-white px-4 py-3 text-sm text-ink shadow-sm outline-none transition focus:border-[#0f3b2e] focus:ring-4 focus:ring-[#0f3b2e]/15"
                    >
                    <p class="mt-1.5 text-xs text-[#455950]">Angka ini langsung disinkronkan ke Landing Page.</p>
                    @if ($isSantriCountError)
                        @error('total_santri_pondok')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-pine-100 pt-4">
                    <button type="button" data-santri-count-close class="rounded-full border border-pine-200 bg-white px-4 py-2 text-xs font-semibold text-[#0f3b2e] hover:bg-pine-50">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full bg-[#0f3b2e] px-5 py-2 text-xs font-semibold text-white transition hover:bg-[#14503f]">
                        Simpan Jumlah
                        <x-icon name="check" class="h-4 w-4" />
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 2: Kelola Informasi PSB --}}
    <div
        id="admin-psb-settings-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center p-4"
        data-psb-info-modal
        data-open-on-error="{{ $isPsbInfoError ? 'true' : 'false' }}"
        role="dialog"
        aria-modal="true"
        aria-labelledby="psb-settings-modal-title"
    >
        <div class="absolute inset-0 bg-[#06251a]/60 backdrop-blur-sm" data-psb-info-close aria-hidden="true"></div>
        <div class="relative z-10 max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl sm:p-8">
            <div class="flex items-start justify-between gap-3 border-b border-pine-100 pb-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#2f6f58]">Pengaturan Halaman Depan</p>
                    <h3 id="psb-settings-modal-title" class="mt-1 text-xl font-bold text-[#0f3b2e]">Kelola Informasi PSB</h3>
                    <p class="mt-1 text-xs text-[#455950]">Perubahan langsung tampil di halaman depan &amp; halaman PSB.</p>
                </div>
                <button type="button" data-psb-info-close class="grid h-9 w-9 place-items-center rounded-full border border-pine-100 text-[#0f3b2e] hover:bg-pine-50" aria-label="Tutup">
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>

            <form method="POST" action="{{ route('admin.psb.update') }}" class="mt-5 space-y-6">
                @csrf
                @method('PATCH')
                <input type="hidden" name="_form" value="update_psb_info">

                @if ($isPsbInfoError)
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" role="alert">
                        Periksa kembali isian info PSB Anda: {{ $errors->first() }}
                    </div>
                @endif

                <div class="grid gap-4">
                    <div>
                        <label for="psb_judul_utama" class="mb-1.5 block text-xs font-semibold text-[#0f3b2e]">Judul Utama PSB</label>
                        <input id="psb_judul_utama" name="judul_utama" type="text" maxlength="180" value="{{ $isPsbInfoError ? old('judul_utama') : $psbSetting->judul_utama }}" required class="w-full rounded-xl border border-pine-200 bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-[#0f3b2e] focus:ring-4 focus:ring-[#0f3b2e]/15">
                    </div>

                    <div>
                        <label for="psb_subjudul" class="mb-1.5 block text-xs font-semibold text-[#0f3b2e]">Subjudul / Deskripsi</label>
                        <textarea id="psb_subjudul" name="subjudul" rows="2" maxlength="1000" required class="w-full rounded-xl border border-pine-200 bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-[#0f3b2e] focus:ring-4 focus:ring-[#0f3b2e]/15">{{ $isPsbInfoError ? old('subjudul') : $psbSetting->subjudul }}</textarea>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-bold text-[#0f3b2e]">4 Langkah Alur Pendaftaran</h4>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        @for ($i = 0; $i < 4; $i++)
                            @php($stepItem = $stepsValues[$i] ?? ['title' => '', 'meta' => '', 'description' => '', 'icon' => 'book-open'])
                            <div class="space-y-2.5 rounded-2xl border border-pine-100 bg-pine-50/40 p-3.5">
                                <p class="text-[11px] font-bold uppercase tracking-[0.08em] text-[#2f6f58]">Langkah 0{{ $i + 1 }}</p>
                                <input name="steps[{{ $i }}][title]" type="text" maxlength="80" value="{{ $stepItem['title'] ?? '' }}" placeholder="Judul langkah" required class="w-full rounded-xl border border-pine-200 bg-white px-3 py-2 text-xs font-semibold text-ink outline-none focus:border-[#0f3b2e]">
                                <div class="grid grid-cols-2 gap-2">
                                    <input name="steps[{{ $i }}][meta]" type="text" maxlength="60" value="{{ $stepItem['meta'] ?? '' }}" placeholder="Durasi" required class="w-full rounded-xl border border-pine-200 bg-white px-3 py-2 text-xs text-ink outline-none focus:border-[#0f3b2e]">
                                    <select name="steps[{{ $i }}][icon]" class="w-full rounded-xl border border-pine-200 bg-white px-2.5 py-2 text-xs text-ink outline-none focus:border-[#0f3b2e]">
                                        @foreach ($stepIcons as $iconKey => $iconLabel)
                                            <option value="{{ $iconKey }}" @selected(($stepItem['icon'] ?? 'book-open') === $iconKey)>{{ $iconLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <textarea name="steps[{{ $i }}][description]" rows="2" maxlength="300" placeholder="Deskripsi singkat" required class="w-full rounded-xl border border-pine-200 bg-white px-3 py-2 text-xs text-ink outline-none focus:border-[#0f3b2e]">{{ $stepItem['description'] ?? '' }}</textarea>
                            </div>
                        @endfor
                    </div>
                </div>

                <div>
                    <label for="psb_requirements_text" class="mb-1.5 block text-xs font-semibold text-[#0f3b2e]">Dokumen yang Disiapkan (1 baris = 1 dokumen)</label>
                    <textarea id="psb_requirements_text" name="requirements_text" rows="4" maxlength="2000" required class="w-full rounded-xl border border-pine-200 bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-[#0f3b2e] focus:ring-4 focus:ring-[#0f3b2e]/15">{{ $requirementsTextValue }}</textarea>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="psb_jadwal_judul" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Judul Kartu Jadwal</label>
                        <input id="psb_jadwal_judul" name="jadwal_judul" type="text" maxlength="120" value="{{ $isPsbInfoError ? old('jadwal_judul') : $psbSetting->jadwal_judul }}" required class="w-full rounded-xl border border-pine-200 bg-white px-3.5 py-2 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                    </div>
                    <div>
                        <label for="psb_gelombang" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Gelombang</label>
                        <input id="psb_gelombang" name="gelombang" type="text" maxlength="60" value="{{ $isPsbInfoError ? old('gelombang') : $psbSetting->gelombang }}" required class="w-full rounded-xl border border-pine-200 bg-white px-3.5 py-2 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                    </div>
                    <div>
                        <label for="psb_periode" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Periode</label>
                        <input id="psb_periode" name="periode" type="text" maxlength="120" value="{{ $isPsbInfoError ? old('periode') : $psbSetting->periode }}" required class="w-full rounded-xl border border-pine-200 bg-white px-3.5 py-2 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                    </div>
                    <div>
                        <label for="psb_kuota" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Kuota</label>
                        <input id="psb_kuota" name="kuota" type="text" maxlength="80" value="{{ $isPsbInfoError ? old('kuota') : $psbSetting->kuota }}" required class="w-full rounded-xl border border-pine-200 bg-white px-3.5 py-2 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                    </div>
                    <div>
                        <label for="psb_tanggal_tes" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Tes Seleksi</label>
                        <input id="psb_tanggal_tes" name="tanggal_tes" type="text" maxlength="120" value="{{ $isPsbInfoError ? old('tanggal_tes') : $psbSetting->tanggal_tes }}" required class="w-full rounded-xl border border-pine-200 bg-white px-3.5 py-2 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                    </div>
                    <div>
                        <label for="psb_catatan_kaki" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Catatan Kaki</label>
                        <input id="psb_catatan_kaki" name="catatan_kaki" type="text" maxlength="500" value="{{ $isPsbInfoError ? old('catatan_kaki') : $psbSetting->catatan_kaki }}" required class="w-full rounded-xl border border-pine-200 bg-white px-3.5 py-2 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-pine-100 pt-4">
                    <button type="button" data-psb-info-close class="rounded-full border border-pine-200 bg-white px-4 py-2 text-xs font-semibold text-[#0f3b2e] hover:bg-pine-50">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full bg-[#0f3b2e] px-5 py-2 text-xs font-semibold text-white transition hover:bg-[#14503f]">
                        Simpan Info PSB
                        <x-icon name="check" class="h-4 w-4" />
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 3: Detail Calon Santri --}}
    <div id="santri-detail-modal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="santri-detail-title">
        <div class="absolute inset-0 bg-[#06251a]/60 backdrop-blur-sm" data-detail-close aria-hidden="true"></div>

        <div class="relative flex min-h-full items-center justify-center p-4">
            <div class="relative flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-3xl bg-white shadow-2xl">
                <div class="flex items-start justify-between gap-4 border-b border-pine-100 px-6 py-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#2f6f58]">Detail Pendaftar</p>
                        <h2 id="santri-detail-title" class="mt-1 text-lg font-bold tracking-tight text-[#0f3b2e]">Data Lengkap Calon Santri</h2>
                    </div>
                    <button type="button" id="detail-close-button" data-detail-close class="grid h-9 w-9 shrink-0 place-items-center rounded-full border border-pine-100 text-[#0f3b2e] transition hover:bg-pine-50" aria-label="Tutup detail">
                        <x-icon name="close" class="h-4 w-4" />
                    </button>
                </div>

                <div class="overflow-y-auto px-6 py-5">
                    <div class="grid gap-6 sm:grid-cols-[140px_1fr]">
                        <div class="justify-self-center sm:justify-self-start">
                            <img id="detail-foto" src="" alt="" class="hidden h-32 w-28 rounded-2xl object-cover ring-1 ring-pine-100">
                            <span id="detail-foto-fallback" class="grid h-32 w-28 place-items-center rounded-2xl bg-pine-100 text-3xl font-bold text-[#0f3b2e]" aria-hidden="true">A</span>
                        </div>

                        <dl class="grid gap-x-6 gap-y-3 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-[#455950]">Nama Lengkap</dt>
                                <dd data-field="nama" class="mt-1 text-sm font-bold text-ink">—</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-[#455950]">NISN</dt>
                                <dd data-field="nisn" class="mt-1 font-mono text-sm text-ink">—</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-[#455950]">Jenis Kelamin</dt>
                                <dd data-field="jk" class="mt-1 text-sm text-ink">—</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-[#455950]">Tempat &amp; Tanggal Lahir</dt>
                                <dd data-field="ttl" class="mt-1 text-sm text-ink">—</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-[#455950]">Asal Sekolah</dt>
                                <dd data-field="asalSekolah" class="mt-1 text-sm text-ink">—</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-[#455950]">Jenjang Tujuan</dt>
                                <dd data-field="jenjang" class="mt-1 text-sm text-ink">—</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-[#455950]">Nama Wali</dt>
                                <dd data-field="wali" class="mt-1 text-sm text-ink">—</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-[#455950]">Email Wali</dt>
                                <dd data-field="email" class="mt-1 break-all text-sm text-ink">—</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-[#455950]">Nomor WhatsApp</dt>
                                <dd class="mt-1 text-sm">
                                    <a id="detail-wa" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-semibold text-[#0f3b2e] underline decoration-pine-300 underline-offset-2 transition hover:text-[#175542]">
                                        <x-icon name="phone" class="h-4 w-4" />
                                        <span>—</span>
                                    </a>
                                </dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-[#455950]">Alamat Lengkap</dt>
                                <dd data-field="alamat" class="mt-1 whitespace-pre-line text-sm leading-relaxed text-ink">—</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-6 border-t border-pine-100 pt-5">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-[#455950]">Berkas Persyaratan</p>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <a id="detail-kk" href="#" target="_blank" rel="noopener noreferrer" class="badge bg-pine-50 text-[#0f3b2e] transition hover:bg-pine-100">
                                <x-icon name="file-text" class="h-3.5 w-3.5" />
                                Lihat Kartu Keluarga
                            </a>
                            <a id="detail-akta" href="#" target="_blank" rel="noopener noreferrer" class="badge bg-pine-50 text-[#0f3b2e] transition hover:bg-pine-100">
                                <x-icon name="file-text" class="h-3.5 w-3.5" />
                                Lihat Akta Kelahiran
                            </a>
                            <span id="detail-berkas-empty" class="hidden text-xs text-[#455950]">Belum ada berkas yang diunggah.</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-pine-100 bg-pine-50/40 px-6 py-4">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-medium text-[#455950]">Status pendaftaran</span>
                        <span id="detail-status" class="badge bg-amber-100 text-amber-800">—</span>
                    </div>
                    <p class="text-[11px] text-[#455950]">Gunakan tombol Setujui / Tolak pada tabel untuk memperbarui status.</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
