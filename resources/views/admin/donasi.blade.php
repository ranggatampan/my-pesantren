@use('Illuminate\Support\Facades\Storage')

<x-layouts.dashboard
    title="Manajemen Donasi"
    subtitle="Kelola campaign donasi dan verifikasi transaksi donatur."
    :hide-header="true"
>
    {{-- 4 Kartu Ringkasan Atas --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan donasi">
        <article class="dash-card-forest dash-card-kpi flex items-center gap-3.5 rounded-2xl px-5 py-5 text-white">
            <span class="relative z-10 grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white/10 text-white">
                <x-icon name="heart" class="h-5 w-5" />
            </span>
            <div class="relative z-10 min-w-0">
                <p class="text-2xl font-bold tabular-nums">{{ $summary['campaignAktif'] }}</p>
                <p class="text-xs text-white/80">Campaign aktif</p>
            </div>
        </article>

        <article class="dash-card-forest dash-card-kpi flex items-center gap-3.5 rounded-2xl px-5 py-5 text-white">
            <span class="relative z-10 grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white/10 text-white">
                <x-icon name="banknote" class="h-5 w-5" />
            </span>
            <div class="relative z-10 min-w-0">
                <p class="truncate text-xl font-bold tabular-nums sm:text-2xl">
                    <x-rupiah :value="$summary['totalTerkumpul']" />
                </p>
                <p class="text-xs text-white/80">Total dana terkumpul</p>
            </div>
        </article>

        <article class="dash-card-forest dash-card-kpi flex items-center gap-3.5 rounded-2xl px-5 py-5 text-white">
            <span class="relative z-10 grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white/10 text-white">
                <x-icon name="check-circle" class="h-5 w-5" />
            </span>
            <div class="relative z-10 min-w-0">
                <p class="text-2xl font-bold tabular-nums">{{ $summary['donasiBerhasil'] }}</p>
                <p class="text-xs text-white/80">Transaksi donasi berhasil</p>
            </div>
        </article>

        <article class="dash-card-forest dash-card-kpi flex items-center gap-3.5 rounded-2xl px-5 py-5 text-white">
            <span class="relative z-10 grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white/10 text-white">
                <x-icon name="clock" class="h-5 w-5" />
            </span>
            <div class="relative z-10 min-w-0">
                <p class="text-2xl font-bold tabular-nums">{{ $summary['menungguVerifikasi'] }}</p>
                <p class="text-xs text-white/80">Menunggu verifikasi admin</p>
            </div>
        </article>
    </section>

    {{-- Grid Utama: Daftar & Riwayat (Kiri) + Tambah Campaign Baru (Kanan) --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-12 lg:items-start">
        {{-- KOLOM KIRI --}}
        <div class="space-y-6 lg:col-span-7">
            {{-- 1. Daftar Campaign --}}
            <section class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="daftar-campaign-heading">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 id="daftar-campaign-heading" class="text-xl font-bold tracking-tight">Daftar Campaign</h2>
                    <span class="rounded-full bg-white/15 px-3 py-0.5 text-xs font-semibold text-white">
                        {{ $campaigns->count() }} campaign
                    </span>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-white/15 text-[11px] font-semibold uppercase tracking-wide text-white/75">
                                <th scope="col" class="pb-2.5 pr-4">Campaign</th>
                                <th scope="col" class="pb-2.5 pr-4">Target</th>
                                <th scope="col" class="pb-2.5 pr-4">Terkumpul</th>
                                <th scope="col" class="pb-2.5 pr-4">Batas Waktu</th>
                                <th scope="col" class="pb-2.5 pr-4">Status</th>
                                <th scope="col" class="pb-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse ($campaigns as $campaign)
                                @php($progress = $campaign->progressPercentage())
                                
                                <tr>
                                    <td class="py-3.5 pr-4">
                                        <p class="font-semibold text-white">{{ $campaign->judul }}</p>
                                        <p class="text-[11px] text-white/65">{{ $campaign->kategori }} · {{ $campaign->donors_count }} donatur</p>
                                    </td>
                                    <td class="py-3.5 pr-4 text-xs font-semibold tabular-nums text-white/90">
                                        <x-rupiah :value="$campaign->target_dana" />
                                    </td>
                                    <td class="py-3.5 pr-4">
                                        <div class="flex items-center justify-between gap-2 text-xs">
                                            <span class="font-bold tabular-nums text-white"><x-rupiah :value="$campaign->terkumpul" /></span>
                                            <span class="text-white/70">{{ $progress }}%</span>
                                        </div>
                                        <div class="mt-1 h-1.5 w-28 overflow-hidden rounded-full bg-white/15">
                                            <div class="h-full rounded-full bg-[#22c55e]" style="width: {{ min(100, $progress) }}%"></div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 pr-4 text-xs text-white/80">
                                        {{ $campaign->batas_waktu ? $campaign->batas_waktu->locale('id')->translatedFormat('d M Y') : '—' }}
                                    </td>
                                    <td class="py-3.5 pr-4">
                                        <span @class([
                                            'inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold',
                                            'bg-[#16a34a] text-white' => $campaign->isOpen(),
                                            'bg-white/20 text-white/80' => ! $campaign->isOpen(),
                                        ])>
                                            {{ $campaign->isOpen() ? 'Aktif' : 'Tutup' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 text-right">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <button
                                                type="button"
                                                data-campaign-edit-open
                                                data-action="{{ route('admin.donasi.update', $campaign) }}"
                                                data-judul="{{ $campaign->judul }}"
                                                data-target="{{ $campaign->target_dana }}"
                                                data-batas="{{ $campaign->batas_waktu ? $campaign->batas_waktu->format('Y-m-d') : '' }}"
                                                data-kategori="{{ $campaign->kategori }}"
                                                data-ikon="{{ $campaign->ikon }}"
                                                data-deskripsi="{{ $campaign->deskripsi ?? '' }}"
                                                data-active="{{ $campaign->is_active ? '1' : '0' }}"
                                                class="rounded-lg bg-white px-2.5 py-1 text-[11px] font-bold text-[#0f3b2e] hover:bg-pine-50"
                                            >
                                                Edit
                                            </button>
                                            <button
                                                type="button"
                                                onclick="openReportModal({{ $campaign->id }}, @js($campaign->judul))"
                                                class="rounded-full bg-[#e58632] px-3 py-1 text-[11px] font-semibold text-white transition hover:brightness-110"
                                            >
                                                + Laporan ({{ $campaign->reports_count ?? 0 }})
                                            </button>
                                            <a
                                                href="{{ route('donasi.laporan', $campaign) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="rounded-full border border-white/25 px-3 py-1 text-[11px] font-semibold text-white/90 transition hover:bg-white/10"
                                            >
                                                Lihat Publik
                                            </a>

                                            @if ($campaign->is_active)
                                                <form method="POST" action="{{ route('admin.donasi.close', $campaign) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="rounded-lg bg-white/15 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-white/25">Tutup</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.donasi.activate', $campaign) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="rounded-lg bg-[#bbf7d0] px-2.5 py-1 text-[11px] font-bold text-[#0f3b2e] hover:bg-[#86efac]">Aktifkan</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @if ($campaign->reports->isNotEmpty())
                                    <tr class="border-b border-white/10 bg-black/15">
                                        <td colspan="6" class="py-3 pr-2 text-xs text-white/85">
                                            <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                                                <span class="font-semibold text-white">
                                                    Tersalurkan: Rp {{ number_format($campaign->totalDisbursed(), 0, ',', '.') }}
                                                </span>
                                                <span class="text-white/70">
                                                    Sisa Saldo: Rp {{ number_format($campaign->remainingBalance(), 0, ',', '.') }}
                                                </span>
                                            </div>
                                            <ul class="space-y-1.5">
                                                @foreach ($campaign->reports->take(3) as $report)
                                                    <li class="flex items-center justify-between gap-3">
                                                        <span class="truncate">
                                                            {{ $report->tanggal_penyaluran->format('d/m/Y') }} &mdash; {{ $report->judul }}
                                                            (Rp {{ number_format($report->nominal_tersalurkan, 0, ',', '.') }})
                                                        </span>
                                                        <form action="{{ route('admin.donasi.laporan.destroy', $report) }}" method="POST" onsubmit="return confirm('Hapus laporan ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="shrink-0 text-[11px] font-semibold text-red-300 hover:text-red-200">
                                                                Hapus
                                                            </button>
                                                        </form>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-sm text-white/75">
                                    
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- 2. Riwayat Donatur (scroll rapi 5 baris) --}}
            <section class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="riwayat-donatur-heading">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 id="riwayat-donatur-heading" class="text-xl font-bold tracking-tight">Riwayat Donatur</h2>
                    <span class="rounded-full bg-white/15 px-3 py-0.5 text-xs font-semibold text-white">
                        {{ $donations->count() }} transaksi
                    </span>
                </div>

                <div class="dash-scroll-light mt-4 pr-2" style="max-height: 320px; overflow: auto;">
                    <table class="w-full min-w-[660px] text-left text-sm">
                        <thead class="sticky top-0 z-10" style="background-color: #103d30;">
                            <tr class="border-b border-white/15 text-[11px] font-semibold uppercase tracking-wide text-white/75">
                                <th scope="col" class="pb-2.5 pr-4">Donatur</th>
                                <th scope="col" class="pb-2.5 pr-4">Campaign</th>
                                <th scope="col" class="pb-2.5 pr-4">Tanggal</th>
                                <th scope="col" class="pb-2.5 pr-4">Nominal</th>
                                <th scope="col" class="pb-2.5 pr-4">Metode</th>
                                <th scope="col" class="pb-2.5 text-right">Status / Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse ($donations as $donation)
                                <tr>
                                    <td class="py-3 pr-4">
                                        <p class="font-semibold text-white">{{ $donation->nama_donatur ?: ($donation->user->name ?? 'Hamba Allah') }}</p>
                                        @if ($donation->no_hp_donatur)
                                            <p class="text-[11px] text-white/65">{{ $donation->no_hp_donatur }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3 pr-4 text-xs text-white/85">{{ $donation->campaign->judul ?? '—' }}</td>
                                    <td class="py-3 pr-4 text-xs text-white/75">{{ $donation->created_at->locale('id')->translatedFormat('d M Y') }}</td>
                                    <td class="py-3 pr-4 font-bold tabular-nums text-white"><x-rupiah :value="$donation->nominal" /></td>
                                    <td class="py-3 pr-4 text-xs text-white/80">
                                        <p>{{ $donation->metode_pembayaran ?? '—' }}</p>
                                        @if ($donation->bukti_transfer)
                                            <a
                                                href="{{ Storage::disk('public')->url($donation->bukti_transfer) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="mt-1 inline-flex items-center gap-1 rounded-full bg-white px-2 py-0.5 text-[10px] font-bold text-[#0f3b2e]"
                                            >
                                                <x-icon name="eye" class="h-3 w-3" />
                                                Bukti
                                            </a>
                                        @endif
                                    </td>
                                    <td class="py-3 text-right">
                                        @if ($donation->status->value === 'pending')
                                            <div class="inline-flex flex-col items-end gap-1">
                                                <span class="rounded-full bg-[#fde68a] px-2.5 py-0.5 text-[10px] font-bold text-[#78350f]">Menunggu</span>
                                                <div class="flex gap-1">
                                                    <form method="POST" action="{{ route('admin.donasi.verifikasi', $donation) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="rounded-full bg-[#bbf7d0] px-2.5 py-0.5 text-[10px] font-bold text-[#0f3b2e]">Verifikasi</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.donasi.tolak', $donation) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="rounded-full bg-[#9e1b1b] px-2.5 py-0.5 text-[10px] font-bold text-white">Tolak</button>
                                                    </form>
                                                </div>
                                            </div>
                                        @else
                                            <span @class([
                                                'inline-flex rounded-full px-3 py-0.5 text-[11px] font-bold',
                                                'bg-[#bbf7d0] text-[#0f3b2e]' => $donation->status->value === 'terverifikasi',
                                                'bg-red-200 text-red-900' => $donation->status->value === 'ditolak',
                                            ])>
                                                {{ $donation->status->label() }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-12 text-center">
                                        <span class="mx-auto grid h-11 w-11 place-items-center rounded-2xl bg-white/10 text-white/75">
                                            <x-icon name="users" class="h-6 w-6" />
                                        </span>
                                        <p class="mt-3 text-sm font-bold text-white">Belum ada donasi</p>
                                        <p class="mt-1 text-xs text-white/70">Donasi akan muncul di sini setelah campaign berjalan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        {{-- KOLOM KANAN: Tambah Campaign Baru --}}
        <section class="dash-card-forest rounded-3xl p-6 text-white lg:sticky lg:top-6 lg:col-span-5" aria-labelledby="tambah-campaign-heading">
            <div class="relative z-10">
                <h2 id="tambah-campaign-heading" class="text-xl font-bold tracking-tight">Tambah Campaign Baru</h2>
                <p class="mt-1 text-xs text-white/75">Campaign baru langsung tampil di landing page dan portal donasi.</p>

                <form method="POST" action="{{ route('admin.donasi.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf

                    @if ($errors->any() && old('_form') !== 'edit_campaign')
                        <div class="rounded-xl bg-red-500/20 px-3.5 py-2.5 text-xs text-red-100 ring-1 ring-red-300/40" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div>
                        <label for="judul" class="mb-1.5 block text-xs font-semibold text-white">Judul campaign</label>
                        <input
                            id="judul"
                            name="judul"
                            type="text"
                            value="{{ old('judul') }}"
                            placeholder="Contoh: Renovasi Asrama Putri"
                            required
                            class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-[#6b7d75] outline-none focus:ring-2 focus:ring-[#e58632]"
                        >
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="target_dana" class="mb-1.5 block text-xs font-semibold text-white">Target dana (Rp)</label>
                            <input
                                id="target_dana"
                                name="target_dana"
                                type="number"
                                min="10000"
                                step="1000"
                                value="{{ old('target_dana') }}"
                                placeholder="Contoh: 250000000"
                                required
                                class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-[#6b7d75] outline-none focus:ring-2 focus:ring-[#e58632]"
                            >
                        </div>
                        <div>
                            <label for="batas_waktu" class="mb-1.5 block text-xs font-semibold text-white">Batas waktu</label>
                            <input
                                id="batas_waktu"
                                name="batas_waktu"
                                type="date"
                                value="{{ old('batas_waktu') }}"
                                required
                                class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:ring-2 focus:ring-[#e58632]"
                            >
                        </div>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="kategori" class="mb-1.5 block text-xs font-semibold text-white">Kategori</label>
                            <select id="kategori" name="kategori" required class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:ring-2 focus:ring-[#e58632]">
                                @foreach (['Donasi', 'Pendidikan', 'Infrastruktur', 'Sosial', 'Dakwah'] as $kat)
                                    <option value="{{ $kat }}" @selected(old('kategori', 'Donasi') === $kat)>{{ $kat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="ikon" class="mb-1.5 block text-xs font-semibold text-white">Ikon</label>
                            <select id="ikon" name="ikon" required class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:ring-2 focus:ring-[#e58632]">
                                @foreach ($ikonOptions as $iconKey => $iconLabel)
                                    <option value="{{ is_string($iconKey) ? $iconKey : $iconLabel }}" @selected(old('ikon', 'heart') === (is_string($iconKey) ? $iconKey : $iconLabel))>
                                        {{ is_string($iconLabel) ? $iconLabel : ucfirst($iconLabel) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="gambar" class="mb-1.5 block text-xs font-semibold text-white">Foto campaign (opsional)</label>
                        <input
                            id="gambar"
                            name="gambar"
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            class="w-full rounded-xl bg-white px-3 py-2 text-xs text-ink file:mr-3 file:rounded-md file:border file:border-gray-300 file:bg-gray-100 file:px-2.5 file:py-1 file:text-xs file:font-semibold file:text-ink"
                        >
                    </div>

                    <div>
                        <label for="deskripsi" class="mb-1.5 block text-xs font-semibold text-white">Deskripsi singkat campaign</label>
                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="3"
                            placeholder="Jelaskan tujuan campaign..."
                            required
                            class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-[#6b7d75] outline-none focus:ring-2 focus:ring-[#e58632]"
                        >{{ old('deskripsi') }}</textarea>
                    </div>

                    <label class="flex items-center gap-2 text-xs font-medium text-white/90">
                        <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded accent-[#2f9bff]">
                        Campaign aktif
                    </label>

                    <button type="submit" class="btn-dash-orange flex min-h-[46px] w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold shadow-md">
                        <x-icon name="plus" class="h-4 w-4" />
                        Tambah campaign
                    </button>
                </form>
            </div>
        </section>
    </div>

    {{-- MODAL Edit Campaign --}}
    <div id="campaign-edit-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="campaign-edit-title">
        <div class="absolute inset-0 bg-[#06251a]/65 backdrop-blur-sm" data-campaign-edit-close aria-hidden="true"></div>
        <div class="relative z-10 max-h-[92vh] w-full max-w-lg overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-3 border-b border-pine-100 pb-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#2f6f58]">Perbarui Data</p>
                    <h3 id="campaign-edit-title" class="mt-1 text-lg font-bold text-[#0f3b2e]">Edit Campaign</h3>
                </div>
                <button type="button" data-campaign-edit-close class="grid h-9 w-9 place-items-center rounded-full border border-pine-100 text-[#0f3b2e] hover:bg-pine-50" aria-label="Tutup">
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>

            <form id="campaign-edit-form" method="POST" action="#" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')
                <input type="hidden" name="_form" value="edit_campaign">

                <div>
                    <label for="edit_judul_c" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Judul campaign</label>
                    <input id="edit_judul_c" name="judul" type="text" required class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="edit_target_c" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Target dana (Rp)</label>
                        <input id="edit_target_c" name="target_dana" type="number" min="10000" required class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                    </div>
                    <div>
                        <label for="edit_batas_c" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Batas waktu</label>
                        <input id="edit_batas_c" name="batas_waktu" type="date" required class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                    </div>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="edit_kategori_c" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Kategori</label>
                        <select id="edit_kategori_c" name="kategori" required class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none">
                            @foreach (['Donasi', 'Pendidikan', 'Infrastruktur', 'Sosial', 'Dakwah'] as $kat)
                                <option value="{{ $kat }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="edit_ikon_c" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Ikon</label>
                        <select id="edit_ikon_c" name="ikon" required class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none">
                            @foreach ($ikonOptions as $iconKey => $iconLabel)
                                <option value="{{ is_string($iconKey) ? $iconKey : $iconLabel }}">
                                    {{ is_string($iconLabel) ? $iconLabel : ucfirst($iconLabel) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label for="edit_gambar_c" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Ganti foto (opsional)</label>
                    <input id="edit_gambar_c" name="gambar" type="file" accept="image/jpeg,image/png,image/webp" class="w-full rounded-xl border border-pine-200 px-3 py-2 text-xs text-ink">
                </div>
                <div>
                    <label for="edit_deskripsi_c" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Deskripsi</label>
                    <textarea id="edit_deskripsi_c" name="deskripsi" rows="3" required class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]"></textarea>
                </div>
                <label class="flex items-center gap-2 text-xs font-semibold text-[#0f3b2e]">
                    <input id="edit_active_c" type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded accent-[#0f3b2e]">
                    Campaign aktif
                </label>

                <div class="flex items-center justify-end gap-2 border-t border-pine-100 pt-4">
                    <button type="button" data-campaign-edit-close class="rounded-full border border-pine-200 px-4 py-2 text-xs font-semibold text-[#0f3b2e] hover:bg-pine-50">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full bg-[#0f3b2e] px-5 py-2 text-xs font-semibold text-white hover:bg-[#14503f]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const modal = document.getElementById('campaign-edit-modal');
            const form = document.getElementById('campaign-edit-form');
            if (!modal || !form) return;

            const toggle = (show) => {
                modal.classList.toggle('hidden', !show);
                modal.classList.toggle('flex', show);
                document.body.classList.toggle('overflow-hidden', show);
            };

            document.querySelectorAll('[data-campaign-edit-open]').forEach((b) => {
                b.addEventListener('click', () => {
                    form.action = b.dataset.action || '#';
                    document.getElementById('edit_judul_c').value = b.dataset.judul || '';
                    document.getElementById('edit_target_c').value = b.dataset.target || '0';
                    document.getElementById('edit_batas_c').value = b.dataset.batas || '';
                    document.getElementById('edit_kategori_c').value = b.dataset.kategori || 'Donasi';
                    document.getElementById('edit_ikon_c').value = b.dataset.ikon || 'heart';
                    document.getElementById('edit_deskripsi_c').value = b.dataset.deskripsi || '';
                    document.getElementById('edit_active_c').checked = b.dataset.active === '1';
                    toggle(true);
                });
            });

            modal.querySelectorAll('[data-campaign-edit-close]').forEach((b) => b.addEventListener('click', () => toggle(false)));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) toggle(false);
            });
        })();
    </script>
    {{-- Modal Tambah Laporan Penyaluran --}}
    <div id="report-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4 backdrop-blur-sm">
        <div class="w-full max-w-lg rounded-3xl bg-[#0f3b2e] p-6 text-white shadow-2xl ring-1 ring-white/10">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold">Tambah Laporan Penyaluran</h3>
                    <p id="report-modal-campaign" class="mt-0.5 text-xs text-white/70"></p>
                </div>
                <button type="button" onclick="closeReportModal()" class="rounded-full px-2 py-1 text-sm text-white/70 hover:bg-white/10 hover:text-white">&times;</button>
            </div>

            <form id="report-modal-form" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-medium text-white/80">Judul Penyaluran</label>
                    <input type="text" name="judul" required maxlength="120" placeholder="Contoh: Pembelian 50 sak semen"
                        class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#e58632]">
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-white/80">Nominal Disalurkan (Rp)</label>
                        <input type="number" name="nominal_tersalurkan" required min="1" placeholder="500000"
                            class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#e58632]">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-white/80">Tanggal Penyaluran</label>
                        <input type="date" name="tanggal_penyaluran" required value="{{ now()->toDateString() }}"
                            class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#e58632]">
                    </div>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-white/80">Penerima (opsional)</label>
                    <input type="text" name="penerima" maxlength="120" placeholder="Contoh: Panitia Pembangunan Asrama"
                        class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#e58632]">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-white/80">Rincian Penggunaan Dana</label>
                    <textarea name="deskripsi" required rows="3" placeholder="Jelaskan rincian barang/kegiatan yang dibiayai..."
                        class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#e58632]"></textarea>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-white/80">Bukti Foto / Nota PDF (opsional, maks. 4 MB)</label>
                    <input type="file" name="bukti_foto" accept=".jpg,.jpeg,.png,.webp,.pdf"
                        class="w-full rounded-xl bg-white/10 px-3 py-2 text-xs text-white file:mr-3 file:rounded-lg file:border-0 file:bg-[#e58632] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeReportModal()" class="rounded-xl border border-white/20 px-4 py-2 text-xs font-semibold text-white/85 hover:bg-white/10">Batal</button>
                    <button type="submit" class="btn-dash-orange rounded-xl px-5 py-2 text-xs font-semibold text-white">Simpan Laporan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openReportModal(campaignId, campaignTitle) {
            const modal = document.getElementById('report-modal');
            const form = document.getElementById('report-modal-form');
            const title = document.getElementById('report-modal-campaign');

            form.action = `/admin/donasi/${campaignId}/laporan`;
            title.textContent = `Campaign: ${campaignTitle}`;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeReportModal() {
            const modal = document.getElementById('report-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

</x-layouts.dashboard>
