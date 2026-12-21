@use('Illuminate\Support\Facades\Storage')

@php
    $isSantriCountError = $errors->any() && old('_form') === 'update_santri_count';
    $isPsbInfoError = $errors->any() && old('_form') === 'update_psb_info';
    $requirementsTextValue = $isPsbInfoError
        ? old('requirements_text')
        : implode("\n", $psbSetting->requirements ?? []);
    $stepsValues = $isPsbInfoError ? old('steps', $psbSetting->steps) : $psbSetting->steps;
@endphp

<x-layouts.dashboard
    title="Dashboard Admin"
    subtitle="Kelola seluruh pendaftaran santri baru. Tinjau data calon santri, lalu tentukan status kelulusannya."
>
    <section class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5" aria-label="Ringkasan statistik">
        @foreach ($stats as $stat)
            <article class="rounded-2xl border border-pine-100 bg-white p-5 shadow-[0_18px_40px_-36px_rgba(6,37,26,0.6)]">
                <div class="flex items-start justify-between gap-3">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-pine-50 text-pine-700">
                        <x-icon :name="$stat['icon']" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-pine-50 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-pine-700">
                        {{ $stat['note'] }}
                    </span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-pine-950">{{ $stat['value'] }}</p>
                <p class="mt-1 text-sm text-pine-900/55">{{ $stat['label'] }}</p>
            </article>
        @endforeach

        <article class="rounded-2xl border border-pine-200 bg-pine-50/40 p-5 shadow-[0_18px_40px_-36px_rgba(6,37,26,0.6)]">
            <div class="flex items-start justify-between gap-2">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white text-pine-700 ring-1 ring-pine-100">
                    <x-icon name="graduation-cap" class="h-5 w-5" />
                </span>
                <button
                    type="button"
                    data-santri-count-open
                    class="inline-flex items-center gap-1 rounded-full border border-pine-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-pine-800 transition hover:bg-pine-50"
                >
                    <x-icon name="pencil" class="h-3 w-3" />
                    Ubah
                </button>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight text-pine-950">{{ number_format($psbSetting->total_santri_pondok, 0, ',', '.') }}</p>
            <p class="mt-1 text-sm text-pine-900/65">Total Santri Pondok</p>
        </article>
    </section>

    <section class="mt-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-pine-100 bg-white px-6 py-4" aria-label="Kontrol pendaftaran santri baru">
        <div class="flex flex-wrap items-center gap-3">
            <span @class([
                'badge',
                'bg-pine-100 text-pine-800' => $psbSetting->is_open,
                'bg-red-100 text-red-700' => ! $psbSetting->is_open,
            ])>
                <span @class([
                    'h-2 w-2 rounded-full',
                    'bg-pine-600' => $psbSetting->is_open,
                    'bg-red-600' => ! $psbSetting->is_open,
                ])></span>
                {{ $psbSetting->is_open ? 'Pendaftaran Dibuka' : 'Pendaftaran Ditutup' }}
            </span>
            <p class="text-xs text-pine-900/65">
                <strong class="font-semibold text-pine-950">{{ $psbSetting->jadwal_judul }}</strong> · {{ $psbSetting->periode }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form method="POST" action="{{ route('admin.psb.toggle') }}">
                @csrf
                @method('PATCH')
                <button
                    type="submit"
                    @class([
                        'inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-semibold transition',
                        'bg-red-600 text-white hover:bg-red-700' => $psbSetting->is_open,
                        'bg-pine-700 text-white hover:bg-pine-800' => ! $psbSetting->is_open,
                    ])
                >
                    <x-icon :name="$psbSetting->is_open ? 'close' : 'check'" class="h-3.5 w-3.5" />
                    {{ $psbSetting->is_open ? 'Tutup Pendaftaran' : 'Buka Pendaftaran' }}
                </button>
            </form>

            <button
                type="button"
                data-psb-info-open
                class="inline-flex items-center gap-1.5 rounded-full border border-pine-200 bg-white px-4 py-2 text-xs font-semibold text-pine-800 transition hover:bg-pine-50"
            >
                <x-icon name="pencil" class="h-3.5 w-3.5" />
                Kelola Info PSB
            </button>
        </div>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="psb-admin-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="psb-admin-heading" class="text-lg font-semibold tracking-tight text-pine-950">Pendaftaran Santri Baru</h2>
                <p class="mt-1 text-sm text-pine-900/55">Seluruh calon santri yang mendaftar melalui akun wali santri.</p>
            </div>
            <span class="badge bg-pine-50 text-pine-700">
                <x-icon name="users" class="h-3.5 w-3.5" />
                {{ $santris->count() }} pendaftar
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[880px] text-left text-sm">
                <thead>
                    <tr class="border-b border-pine-100 bg-pine-50/60 text-[11px] font-semibold uppercase tracking-[0.1em] text-pine-900/50">
                        <th scope="col" class="px-4 py-3">Calon Santri</th>
                        <th scope="col" class="px-4 py-3">Wali</th>
                        <th scope="col" class="px-4 py-3">Berkas</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pine-100">
                    @forelse ($santris as $santri)
                        @php
                            $status = $santri->status_pendaftaran;
                            $fotoUrl = $santri->pas_foto ? Storage::url($santri->pas_foto) : null;
                            $kkUrl = $santri->kartu_keluarga ? Storage::url($santri->kartu_keluarga) : null;
                            $aktaUrl = $santri->akta_kelahiran ? Storage::url($santri->akta_kelahiran) : null;
                            $tempatTanggalLahir = trim(($santri->tempat_lahir ?? '').', '.$santri->tanggal_lahir->locale('id')->translatedFormat('d M Y'), ', ');
                        @endphp
                        <tr class="transition hover:bg-pine-50/40">
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($fotoUrl)
                                        <img
                                            src="{{ $fotoUrl }}"
                                            alt="Pas foto {{ $santri->nama_lengkap }}"
                                            loading="lazy"
                                            class="h-10 w-10 shrink-0 rounded-xl object-cover ring-1 ring-pine-100"
                                        >
                                    @else
                                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-pine-100 text-xs font-bold text-pine-800" aria-hidden="true">
                                            {{ mb_substr($santri->nama_lengkap, 0, 1) }}
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold text-pine-950">{{ $santri->nama_lengkap }}</p>
                                        <p class="mt-0.5 font-mono text-[11px] text-pine-900/55">NISN {{ $santri->nisn }}</p>
                                        <p class="mt-0.5 text-[11px] text-pine-900/55">
                                            {{ $santri->jenjang_tujuan ?? '—' }} · {{ $santri->jenis_kelamin->label() }} · {{ $santri->tanggal_lahir->locale('id')->translatedFormat('d M Y') }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <p class="text-sm font-medium text-pine-950">{{ $santri->user->name }}</p>
                                @if ($santri->no_hp)
                                    <p class="mt-0.5 text-xs text-pine-900/55">{{ $santri->no_hp }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @if ($kkUrl)
                                        <a href="{{ $kkUrl }}" target="_blank" rel="noopener noreferrer" class="badge bg-pine-50 text-pine-700 transition hover:bg-pine-100" aria-label="Lihat Kartu Keluarga {{ $santri->nama_lengkap }}">
                                            <x-icon name="file-text" class="h-3.5 w-3.5" />
                                            KK
                                        </a>
                                    @endif
                                    @if ($aktaUrl)
                                        <a href="{{ $aktaUrl }}" target="_blank" rel="noopener noreferrer" class="badge bg-pine-50 text-pine-700 transition hover:bg-pine-100" aria-label="Lihat Akta Kelahiran {{ $santri->nama_lengkap }}">
                                            <x-icon name="file-text" class="h-3.5 w-3.5" />
                                            Akta
                                        </a>
                                    @endif
                                    @if (! $kkUrl && ! $aktaUrl)
                                        <span class="text-xs text-pine-900/40">—</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <span @class([
                                    'badge',
                                    'bg-sand-100 text-sand-600' => $status->value === 'pending',
                                    'bg-pine-100 text-pine-800' => $status->value === 'diterima',
                                    'bg-red-100 text-red-700' => $status->value === 'ditolak',
                                ])>
                                    {{ $status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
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
                                        class="inline-flex items-center gap-1 rounded-full bg-white px-3 py-1.5 text-[11px] font-semibold text-pine-800 ring-1 ring-pine-200 transition hover:bg-pine-50"
                                        aria-label="Lihat detail pendaftaran {{ $santri->nama_lengkap }}"
                                    >
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                        Detail
                                    </button>

                                    <form method="POST" action="{{ route('admin.santri.status', $santri) }}" class="flex flex-wrap items-center justify-end gap-1.5">
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            name="status"
                                            value="diterima"
                                            @disabled($status->value !== 'pending')
                                            class="inline-flex items-center gap-1 rounded-full bg-pine-700 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-pine-800 disabled:cursor-not-allowed disabled:bg-pine-100 disabled:text-pine-700"
                                            aria-label="Terima pendaftaran {{ $santri->nama_lengkap }}"
                                        >
                                            <x-icon name="check" class="h-3.5 w-3.5" />
                                            Terima
                                        </button>

                                        <button
                                            type="submit"
                                            name="status"
                                            value="ditolak"
                                            @disabled($status->value !== 'pending')
                                            class="inline-flex items-center gap-1 rounded-full bg-red-600 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:bg-red-50 disabled:text-red-400"
                                            aria-label="Tolak pendaftaran {{ $santri->nama_lengkap }}"
                                        >
                                            <x-icon name="close" class="h-3.5 w-3.5" />
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-pine-50 text-pine-700">
                                    <x-icon name="users" class="h-6 w-6" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-pine-950">Belum ada pendaftar</p>
                                <p class="mt-1 text-xs text-pine-900/50">Pendaftaran dari akun wali santri akan muncul di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div
        id="admin-santri-count-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center p-4"
        data-santri-count-modal
        data-open-on-error="{{ $isSantriCountError ? 'true' : 'false' }}"
        role="dialog"
        aria-modal="true"
        aria-labelledby="santri-count-modal-title"
    >
        <div class="absolute inset-0 bg-pine-950/60 backdrop-blur-sm" data-santri-count-close aria-hidden="true"></div>
        <div class="relative z-10 w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-3 border-b border-pine-100 pb-4">
                <div>
                    <p class="eyebrow">Statistik Pondok</p>
                    <h3 id="santri-count-modal-title" class="mt-2 text-lg font-semibold text-pine-950">Ubah Total Santri Pondok</h3>
                </div>
                <button type="button" data-santri-count-close class="grid h-9 w-9 place-items-center rounded-full border border-pine-100 text-pine-700 hover:bg-pine-50" aria-label="Tutup">
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>

            <form method="POST" action="{{ route('admin.psb.santri-count') }}" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')
                <input type="hidden" name="_form" value="update_santri_count">

                <div>
                    <label for="total_santri_pondok" class="mb-2 block text-sm font-semibold text-pine-900">Jumlah Santri Aktif di Pondok</label>
                    <input
                        id="total_santri_pondok"
                        name="total_santri_pondok"
                        type="number"
                        min="0"
                        max="1000000"
                        value="{{ $isSantriCountError ? old('total_santri_pondok') : $psbSetting->total_santri_pondok }}"
                        required
                        class="w-full rounded-xl border border-pine-200 bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                    >
                    <p class="mt-1.5 text-xs text-pine-900/55">Angka ini ditampilkan pada Dashboard Admin dan disinkronkan ke statistik halaman depan.</p>
                    @if ($isSantriCountError)
                        @error('total_santri_pondok')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-pine-100 pt-4">
                    <button type="button" data-santri-count-close class="rounded-full border border-pine-200 bg-white px-4 py-2 text-xs font-semibold text-pine-800 hover:bg-pine-50">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Simpan Jumlah
                        <x-icon name="check" class="h-4 w-4" />
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div
        id="admin-psb-settings-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center p-4"
        data-psb-info-modal
        data-open-on-error="{{ $isPsbInfoError ? 'true' : 'false' }}"
        role="dialog"
        aria-modal="true"
        aria-labelledby="psb-settings-modal-title"
    >
        <div class="absolute inset-0 bg-pine-950/60 backdrop-blur-sm" data-psb-info-close aria-hidden="true"></div>
        <div class="relative z-10 max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl sm:p-8">
            <div class="flex items-start justify-between gap-3 border-b border-pine-100 pb-4">
                <div>
                    <p class="eyebrow">Pengaturan Halaman Depan</p>
                    <h3 id="psb-settings-modal-title" class="mt-2 text-xl font-semibold text-pine-950">Kelola Informasi PSB</h3>
                    <p class="mt-1 text-xs text-pine-900/60">Perubahan langsung tampil pada bagian Pendaftaran Santri Baru di halaman landing.</p>
                </div>
                <button type="button" data-psb-info-close class="grid h-9 w-9 place-items-center rounded-full border border-pine-100 text-pine-700 hover:bg-pine-50" aria-label="Tutup">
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
                        <label for="psb_judul_utama" class="mb-1.5 block text-xs font-semibold text-pine-900">Judul Utama PSB</label>
                        <input
                            id="psb_judul_utama"
                            name="judul_utama"
                            type="text"
                            maxlength="180"
                            value="{{ $isPsbInfoError ? old('judul_utama') : $psbSetting->judul_utama }}"
                            required
                            class="w-full rounded-xl border border-pine-200 bg-white px-4 py-2.5 text-sm text-pine-950 shadow-sm outline-none focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                        >
                    </div>

                    <div>
                        <label for="psb_subjudul" class="mb-1.5 block text-xs font-semibold text-pine-900">Subjudul / Deskripsi</label>
                        <textarea
                            id="psb_subjudul"
                            name="subjudul"
                            rows="2"
                            maxlength="1000"
                            required
                            class="w-full rounded-xl border border-pine-200 bg-white px-4 py-2.5 text-sm text-pine-950 shadow-sm outline-none focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                        >{{ $isPsbInfoError ? old('subjudul') : $psbSetting->subjudul }}</textarea>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-pine-950">4 Langkah Alur Pendaftaran</h4>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        @for ($i = 0; $i < 4; $i++)
                            @php($stepItem = $stepsValues[$i] ?? ['title' => '', 'meta' => '', 'description' => '', 'icon' => 'book-open'])
                            <div class="space-y-2.5 rounded-2xl border border-pine-100 bg-pine-50/40 p-3.5">
                                <p class="text-[11px] font-bold uppercase tracking-[0.08em] text-pine-700">Langkah 0{{ $i + 1 }}</p>
                                <input
                                    name="steps[{{ $i }}][title]"
                                    type="text"
                                    maxlength="80"
                                    value="{{ $stepItem['title'] ?? '' }}"
                                    placeholder="Judul langkah"
                                    required
                                    class="w-full rounded-xl border border-pine-200 bg-white px-3 py-2 text-xs font-semibold text-pine-950 outline-none focus:border-pine-500"
                                >
                                <div class="grid grid-cols-2 gap-2">
                                    <input
                                        name="steps[{{ $i }}][meta]"
                                        type="text"
                                        maxlength="60"
                                        value="{{ $stepItem['meta'] ?? '' }}"
                                        placeholder="Durasi"
                                        required
                                        class="w-full rounded-xl border border-pine-200 bg-white px-3 py-2 text-xs text-pine-950 outline-none focus:border-pine-500"
                                    >
                                    <select
                                        name="steps[{{ $i }}][icon]"
                                        class="w-full rounded-xl border border-pine-200 bg-white px-2.5 py-2 text-xs text-pine-950 outline-none focus:border-pine-500"
                                    >
                                        @foreach ($stepIcons as $iconKey => $iconLabel)
                                            <option value="{{ $iconKey }}" @selected(($stepItem['icon'] ?? 'book-open') === $iconKey)>{{ $iconLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <textarea
                                    name="steps[{{ $i }}][description]"
                                    rows="2"
                                    maxlength="300"
                                    placeholder="Deskripsi singkat"
                                    required
                                    class="w-full rounded-xl border border-pine-200 bg-white px-3 py-2 text-xs text-pine-950 outline-none focus:border-pine-500"
                                >{{ $stepItem['description'] ?? '' }}</textarea>
                            </div>
                        @endfor
                    </div>
                </div>

                <div>
                    <label for="psb_requirements_text" class="mb-1.5 block text-xs font-semibold text-pine-900">Dokumen yang Disiapkan (1 baris = 1 dokumen)</label>
                    <textarea
                        id="psb_requirements_text"
                        name="requirements_text"
                        rows="5"
                        maxlength="2000"
                        required
                        class="w-full rounded-xl border border-pine-200 bg-white px-4 py-2.5 text-sm text-pine-950 shadow-sm outline-none focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                    >{{ $requirementsTextValue }}</textarea>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-pine-950">Jadwal Gelombang</h4>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="psb_jadwal_judul" class="mb-1 block text-xs font-semibold text-pine-900">Judul Kartu Jadwal</label>
                            <input
                                id="psb_jadwal_judul"
                                name="jadwal_judul"
                                type="text"
                                maxlength="120"
                                value="{{ $isPsbInfoError ? old('jadwal_judul') : $psbSetting->jadwal_judul }}"
                                required
                                class="w-full rounded-xl border border-pine-200 bg-white px-3.5 py-2 text-sm text-pine-950 outline-none focus:border-pine-500"
                            >
                        </div>
                        <div>
                            <label for="psb_gelombang" class="mb-1 block text-xs font-semibold text-pine-900">Gelombang</label>
                            <input
                                id="psb_gelombang"
                                name="gelombang"
                                type="text"
                                maxlength="60"
                                value="{{ $isPsbInfoError ? old('gelombang') : $psbSetting->gelombang }}"
                                required
                                class="w-full rounded-xl border border-pine-200 bg-white px-3.5 py-2 text-sm text-pine-950 outline-none focus:border-pine-500"
                            >
                        </div>
                        <div>
                            <label for="psb_periode" class="mb-1 block text-xs font-semibold text-pine-900">Periode</label>
                            <input
                                id="psb_periode"
                                name="periode"
                                type="text"
                                maxlength="120"
                                value="{{ $isPsbInfoError ? old('periode') : $psbSetting->periode }}"
                                required
                                class="w-full rounded-xl border border-pine-200 bg-white px-3.5 py-2 text-sm text-pine-950 outline-none focus:border-pine-500"
                            >
                        </div>
                        <div>
                            <label for="psb_kuota" class="mb-1 block text-xs font-semibold text-pine-900">Kuota</label>
                            <input
                                id="psb_kuota"
                                name="kuota"
                                type="text"
                                maxlength="80"
                                value="{{ $isPsbInfoError ? old('kuota') : $psbSetting->kuota }}"
                                required
                                class="w-full rounded-xl border border-pine-200 bg-white px-3.5 py-2 text-sm text-pine-950 outline-none focus:border-pine-500"
                            >
                        </div>
                        <div>
                            <label for="psb_tanggal_tes" class="mb-1 block text-xs font-semibold text-pine-900">Tes Seleksi</label>
                            <input
                                id="psb_tanggal_tes"
                                name="tanggal_tes"
                                type="text"
                                maxlength="120"
                                value="{{ $isPsbInfoError ? old('tanggal_tes') : $psbSetting->tanggal_tes }}"
                                required
                                class="w-full rounded-xl border border-pine-200 bg-white px-3.5 py-2 text-sm text-pine-950 outline-none focus:border-pine-500"
                            >
                        </div>
                        <div>
                            <label for="psb_catatan_kaki" class="mb-1 block text-xs font-semibold text-pine-900">Catatan Kaki</label>
                            <input
                                id="psb_catatan_kaki"
                                name="catatan_kaki"
                                type="text"
                                maxlength="500"
                                value="{{ $isPsbInfoError ? old('catatan_kaki') : $psbSetting->catatan_kaki }}"
                                required
                                class="w-full rounded-xl border border-pine-200 bg-white px-3.5 py-2 text-sm text-pine-950 outline-none focus:border-pine-500"
                            >
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-pine-100 pt-4">
                    <button type="button" data-psb-info-close class="rounded-full border border-pine-200 bg-white px-4 py-2 text-xs font-semibold text-pine-800 hover:bg-pine-50">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Simpan Info PSB
                        <x-icon name="check" class="h-4 w-4" />
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="santri-detail-modal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="santri-detail-title">
        <div class="absolute inset-0 bg-pine-950/60" data-detail-close aria-hidden="true"></div>

        <div class="relative flex min-h-full items-center justify-center p-4">
            <div class="relative flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl">
                <div class="flex items-start justify-between gap-4 border-b border-pine-100 px-6 py-5">
                    <div>
                        <span class="eyebrow">Detail pendaftar</span>
                        <h2 id="santri-detail-title" class="mt-2 text-lg font-semibold tracking-tight text-pine-950">Data Lengkap Calon Santri</h2>
                    </div>
                    <button
                        type="button"
                        id="detail-close-button"
                        data-detail-close
                        class="grid h-9 w-9 shrink-0 place-items-center rounded-full text-pine-900/60 transition hover:bg-pine-50 hover:text-pine-900"
                        aria-label="Tutup detail"
                    >
                        <x-icon name="close" class="h-4 w-4" />
                    </button>
                </div>

                <div class="overflow-y-auto px-6 py-5">
                    <div class="grid gap-6 sm:grid-cols-[140px_1fr]">
                        <div class="justify-self-center sm:justify-self-start">
                            <img id="detail-foto" src="" alt="" class="hidden h-32 w-28 rounded-xl object-cover ring-1 ring-pine-100">
                            <span id="detail-foto-fallback" class="grid h-32 w-28 place-items-center rounded-xl bg-pine-100 text-3xl font-bold text-pine-800" aria-hidden="true">A</span>
                        </div>

                        <dl class="grid gap-x-6 gap-y-3 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/45">Nama Lengkap</dt>
                                <dd data-field="nama" class="mt-1 text-sm font-semibold text-pine-950">—</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/45">NISN</dt>
                                <dd data-field="nisn" class="mt-1 font-mono text-sm text-pine-900/75">—</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/45">Jenis Kelamin</dt>
                                <dd data-field="jk" class="mt-1 text-sm text-pine-900/75">—</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/45">Tempat &amp; Tanggal Lahir</dt>
                                <dd data-field="ttl" class="mt-1 text-sm text-pine-900/75">—</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/45">Asal Sekolah</dt>
                                <dd data-field="asalSekolah" class="mt-1 text-sm text-pine-900/75">—</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/45">Jenjang Tujuan</dt>
                                <dd data-field="jenjang" class="mt-1 text-sm text-pine-900/75">—</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/45">Nama Wali</dt>
                                <dd data-field="wali" class="mt-1 text-sm text-pine-900/75">—</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/45">Email Wali</dt>
                                <dd data-field="email" class="mt-1 break-all text-sm text-pine-900/75">—</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/45">Nomor WhatsApp</dt>
                                <dd class="mt-1 text-sm">
                                    <a id="detail-wa" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-semibold text-pine-700 underline decoration-pine-300 underline-offset-2 transition hover:text-pine-900">
                                        <x-icon name="phone" class="h-4 w-4" />
                                        <span>—</span>
                                    </a>
                                </dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/45">Alamat Lengkap</dt>
                                <dd data-field="alamat" class="mt-1 whitespace-pre-line text-sm leading-relaxed text-pine-900/75">—</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-6 border-t border-pine-100 pt-5">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/45">Berkas persyaratan</p>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <a id="detail-kk" href="#" target="_blank" rel="noopener noreferrer" class="badge bg-pine-50 text-pine-700 transition hover:bg-pine-100">
                                <x-icon name="file-text" class="h-3.5 w-3.5" />
                                Lihat Kartu Keluarga
                            </a>
                            <a id="detail-akta" href="#" target="_blank" rel="noopener noreferrer" class="badge bg-pine-50 text-pine-700 transition hover:bg-pine-100">
                                <x-icon name="file-text" class="h-3.5 w-3.5" />
                                Lihat Akta Kelahiran
                            </a>
                            <span id="detail-berkas-empty" class="hidden text-xs text-pine-900/45">Belum ada berkas yang diunggah.</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-pine-100 bg-pine-50/40 px-6 py-4">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-medium text-pine-900/55">Status pendaftaran</span>
                        <span id="detail-status" class="badge bg-sand-100 text-sand-600">—</span>
                    </div>
                    <p class="text-[11px] text-pine-900/50">Gunakan tombol Terima/Tolak pada tabel untuk mengubah status.</p>
                </div>
            </div>
        </div>
    </div>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white p-6" aria-labelledby="keuangan-admin-heading">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 id="keuangan-admin-heading" class="text-lg font-semibold tracking-tight text-pine-950">Keuangan pesantren</h2>
                <p class="mt-1 text-sm text-pine-900/55">Ringkasan saldo wali, pengajuan top up, dan tagihan SPP.</p>
            </div>
            <a href="{{ route('admin.keuangan.index') }}" class="btn btn-primary">
                Kelola Keuangan
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        <dl class="mt-5 grid gap-3 sm:grid-cols-3">
            <div class="rounded-xl border border-pine-100 px-4 py-4">
                <dt class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.08em] text-pine-900/45">
                    <x-icon name="banknote" class="h-4 w-4 text-pine-700" />
                    Total Saldo Wali
                </dt>
                <dd class="mt-2 text-xl font-semibold tracking-tight text-pine-950">
                    <x-rupiah :value="$keuangan['totalSaldo']" />
                </dd>
            </div>
            <div class="rounded-xl border border-pine-100 px-4 py-4">
                <dt class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.08em] text-pine-900/45">
                    <x-icon name="clock" class="h-4 w-4 text-pine-700" />
                    Top-Up Menunggu
                </dt>
                <dd class="mt-2 text-xl font-semibold tracking-tight text-pine-950">{{ $keuangan['pendingTopUp'] }}</dd>
            </div>
            <div class="rounded-xl border border-pine-100 px-4 py-4">
                <dt class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.08em] text-pine-900/45">
                    <x-icon name="receipt" class="h-4 w-4 text-pine-700" />
                    Tagihan Belum Dibayar
                </dt>
                <dd class="mt-2 text-xl font-semibold tracking-tight text-pine-950">{{ $keuangan['belumDibayar'] }}</dd>
            </div>
        </dl>
    </section>

    <section class="relative mt-6 overflow-hidden rounded-2xl bg-pine-900 p-6 text-white" aria-labelledby="pintasan-heading">
        <div class="pattern-dots pointer-events-none absolute inset-0 opacity-50" aria-hidden="true"></div>

        <div class="relative">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 id="pintasan-heading" class="text-lg font-semibold tracking-tight">Pintasan pengelolaan</h2>
                    <p class="mt-1 text-sm text-pine-100/65">Akses cepat ke halaman publik pesantren.</p>
                </div>
                <span class="badge bg-white/10 text-pine-100 ring-1 ring-white/15">
                    <x-icon name="shield-check" class="h-3.5 w-3.5" />
                    Admin
                </span>
            </div>

            <ul class="mt-5 grid gap-2.5 sm:grid-cols-3">
                <li>
                    <a href="{{ route('landing') }}#kopontren" class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-medium transition hover:bg-white/10">
                        <span class="inline-flex items-center gap-2.5">
                            <x-icon name="store" class="h-4 w-4 text-sand-500" />
                            Katalog Kopontren
                        </span>
                        <x-icon name="chevron-right" class="h-4 w-4 text-pine-100/60" />
                    </a>
                </li>
                <li>
                    <a href="{{ route('landing') }}#donasi" class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-medium transition hover:bg-white/10">
                        <span class="inline-flex items-center gap-2.5">
                            <x-icon name="heart" class="h-4 w-4 text-sand-500" />
                            Kampanye Donasi
                        </span>
                        <x-icon name="chevron-right" class="h-4 w-4 text-pine-100/60" />
                    </a>
                </li>
                <li>
                    <a href="{{ route('landing') }}#psb" class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-medium transition hover:bg-white/10">
                        <span class="inline-flex items-center gap-2.5">
                            <x-icon name="graduation-cap" class="h-4 w-4 text-sand-500" />
                            Info PSB
                        </span>
                        <x-icon name="chevron-right" class="h-4 w-4 text-pine-100/60" />
                    </a>
                </li>
            </ul>

            <p class="mt-5 flex items-start gap-2 border-t border-white/10 pt-4 text-xs leading-relaxed text-pine-100/55">
                <x-icon name="shield-check" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                Hanya akun admin yang dapat mengubah status pendaftaran santri.
            </p>
        </div>
    </section>

    <script>
        (() => {
            const modal = document.getElementById('santri-detail-modal');

            if (!modal) {
                return;
            }

            const foto = modal.querySelector('#detail-foto');
            const fallback = modal.querySelector('#detail-foto-fallback');
            const waLink = modal.querySelector('#detail-wa');
            const kkLink = modal.querySelector('#detail-kk');
            const aktaLink = modal.querySelector('#detail-akta');
            const berkasEmpty = modal.querySelector('#detail-berkas-empty');
            const statusBadge = modal.querySelector('#detail-status');
            const closeButton = modal.querySelector('#detail-close-button');
            let lastTrigger = null;

            const waNumber = (raw) => {
                const digits = String(raw || '').replace(/\D+/g, '');

                if (!digits) {
                    return '';
                }

                return digits.startsWith('0') ? `62${digits.slice(1)}` : digits;
            };

            const toggleLink = (link, url) => {
                if (url) {
                    link.href = url;
                    link.classList.remove('hidden');
                } else {
                    link.removeAttribute('href');
                    link.classList.add('hidden');
                }
            };

            const openModal = (trigger) => {
                const data = trigger.dataset;

                modal.querySelectorAll('[data-field]').forEach((node) => {
                    node.textContent = data[node.dataset.field] || '—';
                });

                if (data.foto) {
                    foto.src = data.foto;
                    foto.alt = `Pas foto ${data.nama}`;
                    foto.classList.remove('hidden');
                    fallback.classList.add('hidden');
                } else {
                    foto.removeAttribute('src');
                    foto.classList.add('hidden');
                    fallback.textContent = data.inisial || '?';
                    fallback.classList.remove('hidden');
                }

                const nomorWhatsapp = waNumber(data.noHp);
                if (nomorWhatsapp) {
                    waLink.href = `https://wa.me/${nomorWhatsapp}`;
                    waLink.querySelector('span').textContent = data.noHp;
                } else {
                    waLink.removeAttribute('href');
                    waLink.querySelector('span').textContent = '—';
                }

                toggleLink(kkLink, data.kk);
                toggleLink(aktaLink, data.akta);
                berkasEmpty.classList.toggle('hidden', Boolean(data.kk || data.akta));

                statusBadge.textContent = data.statusLabel || '—';
                statusBadge.className = 'badge ' + ({
                    pending: 'bg-sand-100 text-sand-600',
                    diterima: 'bg-pine-100 text-pine-800',
                    ditolak: 'bg-red-100 text-red-700',
                }[data.statusValue] || 'bg-pine-50 text-pine-700');

                lastTrigger = trigger;
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
                closeButton.focus();
            };

            const closeModal = () => {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');

                if (lastTrigger) {
                    lastTrigger.focus();
                    lastTrigger = null;
                }
            };

            document.querySelectorAll('[data-detail-open]').forEach((trigger) => {
                trigger.addEventListener('click', () => openModal(trigger));
            });

            modal.querySelectorAll('[data-detail-close]').forEach((button) => {
                button.addEventListener('click', closeModal);
            });

            document.addEventListener('keydown', (event) => {
                if (modal.classList.contains('hidden')) {
                    return;
                }

                if (event.key === 'Escape') {
                    closeModal();
                    return;
                }

                if (event.key !== 'Tab') {
                    return;
                }

                const focusable = modal.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])');
                const first = focusable[0];
                const last = focusable[focusable.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            });
        })();

        (() => {
            const bindSimpleModal = (modalSelector, openSelector, closeSelector, focusSelector) => {
                const modal = document.querySelector(modalSelector);

                if (!modal) {
                    return;
                }

                const openModal = () => {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                    const focusEl = modal.querySelector(focusSelector);
                    window.requestAnimationFrame(() => focusEl?.focus());
                };

                const closeModal = () => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.body.classList.remove('overflow-hidden');
                };

                document.querySelectorAll(openSelector).forEach((btn) => {
                    btn.addEventListener('click', openModal);
                });

                modal.querySelectorAll(closeSelector).forEach((btn) => {
                    btn.addEventListener('click', closeModal);
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                        closeModal();
                    }
                });

                if (modal.dataset.openOnError === 'true') {
                    openModal();
                }
            };

            bindSimpleModal('[data-santri-count-modal]', '[data-santri-count-open]', '[data-santri-count-close]', 'input[name="total_santri_pondok"]');
            bindSimpleModal('[data-psb-info-modal]', '[data-psb-info-open]', '[data-psb-info-close]', 'input[name="judul_utama"]');
        })();
    </script>
</x-layouts.dashboard>
