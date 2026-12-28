@use('Illuminate\Support\Facades\Storage')

@php
    $isCreateError = $errors->any() && old('_form') !== 'edit_campaign';
    $isEditError = $errors->any() && old('_form') === 'edit_campaign';
    $reopenCampaign = $isEditError ? $campaigns->firstWhere('id', (int) old('edit_campaign_id')) : null;
    $shouldReopenEdit = $reopenCampaign !== null;
    $reopenExpired = $reopenCampaign?->isExpired() ?? false;
    $reopenReached = $reopenCampaign?->isTargetReached() ?? false;
    $reopenCanDelete = $reopenCampaign ? $reopenCampaign->all_donations_count === 0 : false;
    $reopenGambarUrl = $reopenCampaign?->gambarUrl();
@endphp

<x-layouts.dashboard
    title="Manajemen Donasi"
    subtitle="Kelola campaign donasi dan wakaf pesantren serta pantau riwayat donatur yang terhubung ke saldo E-Wallet."
>
    <section class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan donasi">
        <article class="rounded-2xl border border-pine-100 bg-white p-5 shadow-[0_18px_40px_-36px_rgba(6,37,26,0.6)]">
            <div class="flex items-start justify-between gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-pine-50 text-pine-700">
                    <x-icon name="heart" class="h-5 w-5" />
                </span>
                <span class="rounded-full bg-pine-50 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-pine-700">
                    Campaign
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight text-pine-950">{{ $summary['campaignAktif'] }}</p>
            <p class="mt-1 text-sm text-pine-900/55">
                Campaign aktif{{ $summary['campaignTercapai'] > 0 ? ' · '.$summary['campaignTercapai'].' tercapai' : '' }}
            </p>
        </article>

        <article class="rounded-2xl border border-pine-100 bg-white p-5 shadow-[0_18px_40px_-36px_rgba(6,37,26,0.6)]">
            <div class="flex items-start justify-between gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-pine-50 text-pine-700">
                    <x-icon name="banknote" class="h-5 w-5" />
                </span>
                <span class="rounded-full bg-pine-50 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-pine-700">
                    Terkumpul
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight text-pine-950">
                <x-rupiah :value="$summary['totalTerkumpul']" />
            </p>
            <p class="mt-1 text-sm text-pine-900/55">Total dana terkumpul</p>
        </article>

        <article class="rounded-2xl border border-pine-100 bg-white p-5 shadow-[0_18px_40px_-36px_rgba(6,37,26,0.6)]">
            <div class="flex items-start justify-between gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-pine-50 text-pine-700">
                    <x-icon name="users" class="h-5 w-5" />
                </span>
                <span class="rounded-full bg-sand-100 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-sand-600">
                    Berhasil
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight text-pine-950">{{ $summary['donasiBerhasil'] }}</p>
            <p class="mt-1 text-sm text-pine-900/55">Transaksi donasi berhasil</p>
        </article>

        <article class="rounded-2xl border border-pine-100 bg-white p-5 shadow-[0_18px_40px_-36px_rgba(6,37,26,0.6)]">
            <div class="flex items-start justify-between gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-sand-100 text-sand-600">
                    <x-icon name="clock" class="h-5 w-5" />
                </span>
                <span class="rounded-full bg-sand-100 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-sand-600">
                    Pending
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight text-pine-950">{{ $summary['menungguVerifikasi'] }}</p>
            <p class="mt-1 text-sm text-pine-900/55">Menunggu verifikasi admin</p>
        </article>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="pending-donasi-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="pending-donasi-heading" class="text-lg font-semibold tracking-tight text-pine-950">Menunggu verifikasi</h2>
                <p class="mt-1 text-sm text-pine-900/55">
                    Donasi publik belum menambah dana terkumpul. Setujui setelah bukti transfer sesuai.
                </p>
            </div>
            <span class="badge bg-sand-100 text-sand-600">
                <x-icon name="clock" class="h-3.5 w-3.5" />
                {{ $pendingDonations->count() }} pending
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[960px] text-left text-sm">
                <thead>
                    <tr class="border-b border-pine-100 bg-pine-50/60 text-[11px] font-semibold uppercase tracking-[0.1em] text-pine-900/50">
                        <th scope="col" class="px-6 py-3">Donatur</th>
                        <th scope="col" class="px-6 py-3">Campaign</th>
                        <th scope="col" class="px-6 py-3">Nominal</th>
                        <th scope="col" class="px-6 py-3">Metode</th>
                        <th scope="col" class="px-6 py-3">Bukti</th>
                        <th scope="col" class="px-6 py-3">Tanggal</th>
                        <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pine-100">
                    @forelse ($pendingDonations as $donation)
                        <tr class="transition hover:bg-pine-50/40">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-pine-950">{{ $donation->nama_donatur ?? $donation->user?->name ?? 'Tamu' }}</p>
                                <p class="mt-0.5 text-xs text-pine-900/50">{{ $donation->no_hp_donatur ?? $donation->user?->email ?? 'Tanpa kontak' }}</p>
                                @if ($donation->pesan)
                                    <p class="mt-1 max-w-xs text-xs italic text-pine-900/60">"{{ $donation->pesan }}"</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-pine-900/70">{{ $donation->campaign?->judul ?? 'Campaign dihapus' }}</td>
                            <td class="px-6 py-4 font-semibold text-pine-950">
                                <x-rupiah :value="$donation->nominal" />
                            </td>
                            <td class="px-6 py-4 text-pine-900/70">{{ $donation->metode_pembayaran ?? '—' }}</td>
                            <td class="px-6 py-4">
                                @if ($donation->bukti_transfer)
                                    <a
                                        href="{{ Storage::disk('public')->url($donation->bukti_transfer) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1 rounded-full border border-pine-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-pine-800 transition hover:bg-pine-50"
                                    >
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-xs text-pine-900/45">Tidak ada</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-pine-900/70">
                                {{ $donation->created_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <form method="POST" action="{{ route('admin.donasi.verifikasi', $donation) }}" onsubmit="return confirm('Setujui donasi ini? Dana akan ditambahkan ke campaign.')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-pine-700 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-pine-800">
                                            <x-icon name="check" class="h-3.5 w-3.5" />
                                            Setujui
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.donasi.tolak', $donation) }}" onsubmit="return confirm('Tolak donasi ini? Dana tidak akan ditambahkan ke campaign.')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-red-600 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-red-700">
                                            <x-icon name="close" class="h-3.5 w-3.5" />
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-pine-50 text-pine-700">
                                    <x-icon name="clock" class="h-6 w-6" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-pine-950">Tidak ada donasi pending</p>
                                <p class="mt-1 text-xs text-pine-900/50">Donasi publik dari landing page akan muncul di sini untuk diverifikasi.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="campaign-form-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="campaign-form-heading" class="text-lg font-semibold tracking-tight text-pine-950">Tambah campaign</h2>
                <p class="mt-1 text-sm text-pine-900/55">
                    Campaign baru langsung tampil di landing page, halaman donasi, dan portal donasi wali santri bila aktif.
                </p>
            </div>
        </div>

        <form
            method="POST"
            action="{{ route('admin.donasi.store') }}"
            enctype="multipart/form-data"
            class="grid gap-5 px-6 py-6 sm:grid-cols-2 xl:grid-cols-4 xl:items-start"
        >
            @csrf
            <input type="hidden" name="_form" value="create_campaign">

            <div class="sm:col-span-2">
                <label for="create-judul" class="mb-2 block text-sm font-semibold text-pine-900">Judul campaign</label>
                <input
                    id="create-judul"
                    name="judul"
                    type="text"
                    maxlength="120"
                    placeholder="Contoh: Renovasi Asrama Putri"
                    value="{{ $isCreateError ? old('judul') : '' }}"
                    required
                    @class([
                        'w-full rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition placeholder:text-pine-900/35 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                        'border-red-300' => $isCreateError && $errors->has('judul'),
                        'border-pine-200' => ! ($isCreateError && $errors->has('judul')),
                    ])
                >
                @if ($isCreateError)
                    @error('judul')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <div>
                <label for="create-target_dana" class="mb-2 block text-sm font-semibold text-pine-900">Target dana (Rp)</label>
                <input
                    id="create-target_dana"
                    name="target_dana"
                    type="number"
                    min="100000"
                    max="10000000000"
                    step="1000"
                    inputmode="numeric"
                    placeholder="Contoh: 250000000"
                    value="{{ $isCreateError ? old('target_dana') : '' }}"
                    required
                    @class([
                        'w-full rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition placeholder:text-pine-900/35 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                        'border-red-300' => $isCreateError && $errors->has('target_dana'),
                        'border-pine-200' => ! ($isCreateError && $errors->has('target_dana')),
                    ])
                >
                @if ($isCreateError)
                    @error('target_dana')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <div>
                <label for="create-batas_waktu" class="mb-2 block text-sm font-semibold text-pine-900">Batas waktu</label>
                <input
                    id="create-batas_waktu"
                    name="batas_waktu"
                    type="date"
                    value="{{ $isCreateError ? old('batas_waktu') : '' }}"
                    required
                    @class([
                        'w-full rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                        'border-red-300' => $isCreateError && $errors->has('batas_waktu'),
                        'border-pine-200' => ! ($isCreateError && $errors->has('batas_waktu')),
                    ])
                >
                @if ($isCreateError)
                    @error('batas_waktu')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <div>
                <label for="create-kategori" class="mb-2 block text-sm font-semibold text-pine-900">Kategori</label>
                <input
                    id="create-kategori"
                    name="kategori"
                    type="text"
                    maxlength="40"
                    placeholder="Contoh: Pendidikan"
                    value="{{ $isCreateError ? old('kategori', 'Donasi') : 'Donasi' }}"
                    @class([
                        'w-full rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition placeholder:text-pine-900/35 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                        'border-red-300' => $isCreateError && $errors->has('kategori'),
                        'border-pine-200' => ! ($isCreateError && $errors->has('kategori')),
                    ])
                >
                @if ($isCreateError)
                    @error('kategori')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <div>
                <label for="create-ikon" class="mb-2 block text-sm font-semibold text-pine-900">Ikon</label>
                <div class="relative">
                    <select
                        id="create-ikon"
                        name="ikon"
                        class="w-full appearance-none rounded-xl border border-pine-200 bg-white px-4 py-3 pr-10 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                    >
                        @foreach ($ikonOptions as $ikon)
                            <option value="{{ $ikon }}" @selected(($isCreateError ? old('ikon', 'heart') : 'heart') === $ikon)>{{ $ikon }}</option>
                        @endforeach
                    </select>
                    <span class="pointer-events-none absolute inset-y-0 right-3 grid place-items-center text-pine-700" aria-hidden="true">
                        <x-icon name="chevron-down" class="h-4 w-4" />
                    </span>
                </div>
                @if ($isCreateError)
                    @error('ikon')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <div class="sm:col-span-2">
                <label for="create-gambar" class="mb-2 block text-sm font-semibold text-pine-900">Foto campaign <span class="font-normal text-pine-900/50">(opsional)</span></label>
                <input
                    id="create-gambar"
                    name="gambar"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                    @class([
                        'w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-pine-950 shadow-sm outline-none transition file:mr-3 file:rounded-lg file:border-0 file:bg-pine-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-pine-800 hover:file:bg-pine-100 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                        'border-red-300' => $isCreateError && $errors->has('gambar'),
                        'border-pine-200' => ! ($isCreateError && $errors->has('gambar')),
                    ])
                >
                <p class="mt-1.5 text-[11px] text-pine-900/50">Format JPG, JPEG, PNG, atau WEBP, maksimal 2 MB.</p>
                @if ($isCreateError)
                    @error('gambar')
                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <div class="sm:col-span-2 xl:col-span-3">
                <label for="create-deskripsi" class="mb-2 block text-sm font-semibold text-pine-900">Deskripsi</label>
                <textarea
                    id="create-deskripsi"
                    name="deskripsi"
                    rows="3"
                    maxlength="2000"
                    placeholder="Jelaskan tujuan campaign dan peruntukan dana secara singkat"
                    required
                    @class([
                        'w-full rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition placeholder:text-pine-900/35 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                        'border-red-300' => $isCreateError && $errors->has('deskripsi'),
                        'border-pine-200' => ! ($isCreateError && $errors->has('deskripsi')),
                    ])
                >{{ $isCreateError ? old('deskripsi') : '' }}</textarea>
                @if ($isCreateError)
                    @error('deskripsi')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <div class="flex flex-col justify-end gap-3 sm:col-span-2 xl:col-span-1 xl:pt-7">
                <label class="flex items-center gap-2 text-sm font-medium text-pine-900/70">
                    <input type="hidden" name="is_active" value="0">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked($isCreateError ? (bool) old('is_active') : true)
                        class="h-4 w-4 rounded border-pine-300 text-pine-700 focus:ring-pine-500"
                    >
                    Campaign aktif
                </label>

                <button type="submit" class="btn btn-primary w-full justify-center">
                    Tambah campaign
                    <x-icon name="plus" class="h-4 w-4" />
                </button>
            </div>
        </form>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="campaign-list-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="campaign-list-heading" class="text-lg font-semibold tracking-tight text-pine-950">Daftar campaign</h2>
                <p class="mt-1 text-sm text-pine-900/55">
                    Seluruh campaign donasi. Campaign yang mencapai 100% berstatus Tercapai namun tetap dibuka hingga ditutup manual atau melewati batas waktu.
                </p>
            </div>
            <span class="badge bg-pine-50 text-pine-700">
                <x-icon name="target" class="h-3.5 w-3.5" />
                {{ $campaigns->count() }} campaign
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] text-left text-sm">
                <thead>
                    <tr class="border-b border-pine-100 bg-pine-50/60 text-[11px] font-semibold uppercase tracking-[0.1em] text-pine-900/50">
                        <th scope="col" class="px-6 py-3">Campaign</th>
                        <th scope="col" class="px-6 py-3">Target</th>
                        <th scope="col" class="px-6 py-3">Terkumpul</th>
                        <th scope="col" class="px-6 py-3">Batas waktu</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pine-100">
                    @forelse ($campaigns as $campaign)
                        @php
                            $isOpen = $campaign->isOpen();
                            $isExpired = $campaign->isExpired();
                            $isReached = $campaign->isTargetReached();
                            $canDelete = $campaign->all_donations_count === 0;
                            $gambarUrl = $campaign->gambarUrl();
                        @endphp
                        <tr class="transition hover:bg-pine-50/40">
                            <td class="px-6 py-4">
                                <div class="flex items-start gap-3">
                                    @if ($gambarUrl)
                                        <img
                                            src="{{ $gambarUrl }}"
                                            alt="{{ $campaign->judul }}"
                                            class="h-10 w-10 shrink-0 rounded-lg border border-pine-100 object-cover"
                                        >
                                    @else
                                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-pine-50 text-pine-700">
                                            <x-icon :name="$campaign->ikon" class="h-4 w-4" />
                                        </span>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-pine-950">{{ $campaign->judul }}</p>
                                        <p class="mt-0.5 text-xs text-pine-900/50">{{ $campaign->kategori }} &middot; {{ $campaign->donors_count }} donatur</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-pine-950">
                                <x-rupiah :value="$campaign->target_dana" />
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-pine-950">
                                    <x-rupiah :value="$campaign->terkumpul" />
                                </p>
                                <div class="mt-1.5 flex items-center gap-2">
                                    <div class="progress-track h-1.5 w-24" role="progressbar" aria-label="Progress {{ $campaign->judul }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $campaign->progressPercentage() }}">
                                        <span class="progress-fill" style="--progress: {{ $campaign->progressPercentage() }}%"></span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-pine-700">{{ $campaign->progressPercentage() }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-pine-900/70">
                                {{ $campaign->batas_waktu->locale('id')->translatedFormat('d M Y') }}
                                <p class="mt-0.5 text-[11px] text-pine-900/45">
                                    @if ($isOpen)
                                        {{ $campaign->daysLeft() === 0 ? 'Hari terakhir' : $campaign->daysLeft().' hari lagi' }}
                                    @elseif ($isExpired)
                                        Berakhir
                                    @else
                                        Ditutup
                                    @endif
                                </p>
                            </td>
                            <td class="px-6 py-4">
                                @if ($isOpen && $isReached)
                                    <span class="badge bg-emerald-600 text-white">
                                        <x-icon name="check" class="h-3 w-3" />
                                        Tercapai
                                    </span>
                                    <p class="mt-1 text-[11px] font-medium text-emerald-700">Masih dibuka</p>
                                @elseif ($isOpen)
                                    <span class="badge bg-pine-100 text-pine-800">Aktif</span>
                                @elseif ($campaign->is_active && $isExpired)
                                    <span class="badge bg-red-100 text-red-700">Kedaluwarsa</span>
                                @else
                                    <span class="badge bg-pine-50 text-pine-700">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-nowrap items-center justify-end gap-1.5">
                                    <button
                                        type="button"
                                        data-edit-campaign-trigger
                                        data-campaign-id="{{ $campaign->id }}"
                                        data-update-url="{{ route('admin.donasi.update', $campaign) }}"
                                        data-delete-url="{{ route('admin.donasi.destroy', $campaign) }}"
                                        data-can-delete="{{ $canDelete ? '1' : '0' }}"
                                        data-judul="{{ $campaign->judul }}"
                                        data-deskripsi="{{ $campaign->deskripsi }}"
                                        data-target-dana="{{ $campaign->target_dana }}"
                                        data-batas-waktu="{{ $campaign->batas_waktu->format('Y-m-d') }}"
                                        data-kategori="{{ $campaign->kategori }}"
                                        data-ikon="{{ $campaign->ikon }}"
                                        data-gambar-url="{{ $gambarUrl ?? '' }}"
                                        data-is-active="{{ $campaign->is_active ? '1' : '0' }}"
                                        data-is-expired="{{ $isExpired ? '1' : '0' }}"
                                        data-is-reached="{{ $isReached ? '1' : '0' }}"
                                        class="inline-flex shrink-0 items-center gap-1 whitespace-nowrap rounded-full border border-pine-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-pine-700 transition hover:border-pine-300 hover:bg-pine-50"
                                    >
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        Edit
                                    </button>

                                    @if ($isOpen)
                                        <form method="POST" action="{{ route('admin.donasi.close', $campaign) }}" onsubmit="return confirm('Tutup campaign ini? Donasi baru tidak akan diterima.')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="inline-flex shrink-0 items-center gap-1 whitespace-nowrap rounded-full bg-red-600 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-red-700">
                                                <x-icon name="close" class="h-3.5 w-3.5" />
                                                Tutup
                                            </button>
                                        </form>
                                    @elseif (! $campaign->is_active && ! $isExpired)
                                        <form method="POST" action="{{ route('admin.donasi.activate', $campaign) }}" onsubmit="return confirm('Aktifkan kembali campaign ini agar tampil lagi di portal donasi?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="inline-flex shrink-0 items-center gap-1 whitespace-nowrap rounded-full bg-pine-700 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-pine-800">
                                                <x-icon name="check" class="h-3.5 w-3.5" />
                                                Aktifkan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-pine-50 text-pine-700">
                                    <x-icon name="heart" class="h-6 w-6" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-pine-950">Belum ada campaign</p>
                                <p class="mt-1 text-xs text-pine-900/50">Gunakan formulir di atas untuk membuat campaign donasi pertama.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="donatur-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="donatur-heading" class="text-lg font-semibold tracking-tight text-pine-950">Riwayat donatur</h2>
                <p class="mt-1 text-sm text-pine-900/55">Lima puluh donasi terakhir yang masuk melalui portal wali santri.</p>
            </div>
            <span class="badge bg-pine-50 text-pine-700">
                <x-icon name="users" class="h-3.5 w-3.5" />
                {{ $donations->count() }} donasi
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1040px] text-left text-sm">
                <thead>
                    <tr class="border-b border-pine-100 bg-pine-50/60 text-[11px] font-semibold uppercase tracking-[0.1em] text-pine-900/50">
                        <th scope="col" class="px-6 py-3">Donatur</th>
                        <th scope="col" class="px-6 py-3">Campaign</th>
                        <th scope="col" class="px-6 py-3">Tanggal</th>
                        <th scope="col" class="px-6 py-3">Nominal</th>
                        <th scope="col" class="px-6 py-3">Metode</th>
                        <th scope="col" class="px-6 py-3">Bukti</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pine-100">
                    @forelse ($donations as $donation)
                        <tr class="transition hover:bg-pine-50/40">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-pine-950">{{ $donation->nama_donatur ?? $donation->user?->name ?? 'Tamu' }}</p>
                                <p class="mt-0.5 text-xs text-pine-900/50">{{ $donation->no_hp_donatur ?? $donation->user?->email ?? 'Tanpa kontak' }}</p>
                            </td>
                            <td class="px-6 py-4 text-pine-900/70">{{ $donation->campaign?->judul ?? 'Campaign dihapus' }}</td>
                            <td class="px-6 py-4 text-pine-900/70">
                                {{ $donation->created_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                            </td>
                            <td class="px-6 py-4 font-semibold text-pine-950">
                                <x-rupiah :value="$donation->nominal" />
                            </td>
                            <td class="px-6 py-4 text-pine-900/70">{{ $donation->metode_pembayaran ?? '—' }}</td>
                            <td class="px-6 py-4">
                                @if ($donation->bukti_transfer)
                                    <a
                                        href="{{ Storage::disk('public')->url($donation->bukti_transfer) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1 rounded-full border border-pine-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-pine-800 transition hover:bg-pine-50"
                                    >
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                        Lihat
                                    </a>
                                @else
                                    <span class="text-xs text-pine-900/45">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span @class([
                                    'badge',
                                    'bg-sand-100 text-sand-600' => $donation->status->value === 'pending',
                                    'bg-pine-100 text-pine-800' => $donation->status->value === 'terverifikasi',
                                    'bg-red-100 text-red-700' => $donation->status->value === 'ditolak',
                                ])>
                                    {{ $donation->status->label() }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-pine-50 text-pine-700">
                                    <x-icon name="users" class="h-6 w-6" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-pine-950">Belum ada donasi</p>
                                <p class="mt-1 text-xs text-pine-900/50">Donasi wali santri akan muncul di sini setelah campaign berjalan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div
        id="edit-campaign-modal"
        data-reopen="{{ $shouldReopenEdit ? '1' : '0' }}"
        role="dialog"
        aria-modal="true"
        aria-labelledby="edit-campaign-modal-title"
        @class([
            'fixed inset-0 z-[80] items-center justify-center p-4 sm:p-6',
            'flex' => $shouldReopenEdit,
            'hidden' => ! $shouldReopenEdit,
        ])
    >
        <div class="absolute inset-0 bg-pine-950/60 backdrop-blur-sm" data-edit-modal-close aria-hidden="true"></div>

        <div class="relative z-10 max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-[2rem] bg-white p-6 shadow-2xl sm:p-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-pine-700">Manajemen Campaign</p>
                    <h2 id="edit-campaign-modal-title" class="mt-1 text-2xl font-semibold tracking-tight text-pine-950">Edit campaign</h2>
                    <p id="edit-campaign-subtitle" class="mt-1 text-sm text-pine-900/60">
                        {{ $reopenCampaign ? 'Perbarui data "'.$reopenCampaign->judul.'".' : 'Perbarui informasi campaign donasi.' }}
                    </p>
                </div>

                <button
                    type="button"
                    data-edit-modal-close
                    aria-label="Tutup modal edit campaign"
                    class="grid h-10 w-10 shrink-0 place-items-center rounded-full border border-pine-100 bg-white text-pine-700 transition hover:bg-pine-50"
                >
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>

            <div
                id="edit-expired-notice"
                @class([
                    'mt-5 flex items-start gap-2.5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs leading-relaxed text-amber-900',
                    'hidden' => ! $reopenExpired,
                ])
            >
                <x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0 text-amber-700" />
                <p>
                    Campaign ini sudah kedaluwarsa. Untuk mengaktifkannya kembali, majukan <strong>batas waktu</strong> minimal ke hari ini dan pastikan kotak <strong>Campaign aktif</strong> dicentang. Anda tetap dapat menyimpan perubahan teks tanpa mengubah tanggal.
                </p>
            </div>

            <div
                id="edit-reached-notice"
                @class([
                    'mt-4 flex items-start gap-2.5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs leading-relaxed text-emerald-900',
                    'hidden' => ! $reopenReached,
                ])
            >
                <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-700" />
                <p>
                    Target dana awal sudah tercapai. Campaign tetap dibuka untuk donasi tambahan sampai batas waktu berakhir atau Anda menghapus centang <strong>Campaign aktif</strong>.
                </p>
            </div>

            <form
                id="edit-campaign-form"
                method="POST"
                action="{{ $reopenCampaign ? route('admin.donasi.update', $reopenCampaign) : '' }}"
                enctype="multipart/form-data"
                class="mt-6 grid gap-5 sm:grid-cols-2"
            >
                @csrf
                @method('PATCH')
                <input type="hidden" name="_form" value="edit_campaign">
                <input type="hidden" id="edit-campaign-id" name="edit_campaign_id" value="{{ $isEditError ? old('edit_campaign_id') : '' }}">

                <div class="sm:col-span-2">
                    <label for="edit-judul" class="mb-2 block text-sm font-semibold text-pine-900">Judul campaign</label>
                    <input
                        id="edit-judul"
                        name="judul"
                        type="text"
                        maxlength="120"
                        value="{{ $isEditError ? old('judul') : '' }}"
                        required
                        @class([
                            'w-full rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition placeholder:text-pine-900/35 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                            'border-red-300' => $isEditError && $errors->has('judul'),
                            'border-pine-200' => ! ($isEditError && $errors->has('judul')),
                        ])
                    >
                    @if ($isEditError)
                        @error('judul')
                            <p data-edit-error class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div>
                    <label for="edit-target_dana" class="mb-2 block text-sm font-semibold text-pine-900">Target dana (Rp)</label>
                    <input
                        id="edit-target_dana"
                        name="target_dana"
                        type="number"
                        min="100000"
                        max="10000000000"
                        step="1000"
                        inputmode="numeric"
                        value="{{ $isEditError ? old('target_dana') : '' }}"
                        required
                        @class([
                            'w-full rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition placeholder:text-pine-900/35 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                            'border-red-300' => $isEditError && $errors->has('target_dana'),
                            'border-pine-200' => ! ($isEditError && $errors->has('target_dana')),
                        ])
                    >
                    @if ($isEditError)
                        @error('target_dana')
                            <p data-edit-error class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div>
                    <label for="edit-batas_waktu" class="mb-2 block text-sm font-semibold text-pine-900">Batas waktu</label>
                    <input
                        id="edit-batas_waktu"
                        name="batas_waktu"
                        type="date"
                        value="{{ $isEditError ? old('batas_waktu') : '' }}"
                        required
                        @class([
                            'w-full rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                            'border-red-300' => $isEditError && $errors->has('batas_waktu'),
                            'border-pine-200' => ! ($isEditError && $errors->has('batas_waktu')),
                        ])
                    >
                    <p class="mt-1.5 text-[11px] text-pine-900/50">Majukan minimal hari ini agar campaign kembali aktif.</p>
                    @if ($isEditError)
                        @error('batas_waktu')
                            <p data-edit-error class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div>
                    <label for="edit-kategori" class="mb-2 block text-sm font-semibold text-pine-900">Kategori</label>
                    <input
                        id="edit-kategori"
                        name="kategori"
                        type="text"
                        maxlength="40"
                        value="{{ $isEditError ? old('kategori') : '' }}"
                        @class([
                            'w-full rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition placeholder:text-pine-900/35 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                            'border-red-300' => $isEditError && $errors->has('kategori'),
                            'border-pine-200' => ! ($isEditError && $errors->has('kategori')),
                        ])
                    >
                    @if ($isEditError)
                        @error('kategori')
                            <p data-edit-error class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div>
                    <label for="edit-ikon" class="mb-2 block text-sm font-semibold text-pine-900">Ikon</label>
                    <div class="relative">
                        <select
                            id="edit-ikon"
                            name="ikon"
                            class="w-full appearance-none rounded-xl border border-pine-200 bg-white px-4 py-3 pr-10 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                        >
                            @foreach ($ikonOptions as $ikon)
                                <option value="{{ $ikon }}" @selected($isEditError && old('ikon') === $ikon)>{{ $ikon }}</option>
                            @endforeach
                        </select>
                        <span class="pointer-events-none absolute inset-y-0 right-3 grid place-items-center text-pine-700" aria-hidden="true">
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </div>
                    @if ($isEditError)
                        @error('ikon')
                            <p data-edit-error class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div class="sm:col-span-2">
                    <label for="edit-gambar" class="mb-2 block text-sm font-semibold text-pine-900">Foto campaign <span class="font-normal text-pine-900/50">(opsional)</span></label>
                    <input
                        id="edit-gambar"
                        name="gambar"
                        type="file"
                        accept=".jpg,.jpeg,.png,.webp"
                        @class([
                            'w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-pine-950 shadow-sm outline-none transition file:mr-3 file:rounded-lg file:border-0 file:bg-pine-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-pine-800 hover:file:bg-pine-100 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                            'border-red-300' => $isEditError && $errors->has('gambar'),
                            'border-pine-200' => ! ($isEditError && $errors->has('gambar')),
                        ])
                    >
                    <p class="mt-1.5 text-[11px] text-pine-900/50">Format JPG, JPEG, PNG, atau WEBP, maksimal 2 MB. Unggah file baru untuk mengganti foto lama.</p>
                    @if ($isEditError)
                        @error('gambar')
                            <p data-edit-error class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    @endif

                    <div
                        id="edit-gambar-preview-wrap"
                        @class([
                            'mt-3 flex flex-wrap items-center gap-4 rounded-xl border border-pine-100 bg-pine-50/50 p-3',
                            'hidden' => ! $reopenGambarUrl,
                        ])
                    >
                        <img
                            id="edit-gambar-preview"
                            src="{{ $reopenGambarUrl ?? '' }}"
                            alt="Foto campaign saat ini"
                            class="h-16 w-24 shrink-0 rounded-lg border border-pine-100 bg-white object-cover"
                        >
                        <div class="space-y-1.5">
                            <a
                                id="edit-gambar-link"
                                href="{{ $reopenGambarUrl ?? '' }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 text-xs font-semibold text-pine-800 underline-offset-2 hover:underline"
                            >
                                <x-icon name="eye" class="h-3.5 w-3.5" />
                                Lihat foto saat ini
                            </a>
                            <label class="flex items-center gap-2 text-xs font-medium text-red-700">
                                <input
                                    id="edit-hapus_gambar"
                                    type="checkbox"
                                    name="hapus_gambar"
                                    value="1"
                                    @checked($isEditError && (bool) old('hapus_gambar'))
                                    class="h-4 w-4 rounded border-red-300 text-red-600 focus:ring-red-500"
                                >
                                Hapus foto saat ini
                            </label>
                        </div>
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label for="edit-deskripsi" class="mb-2 block text-sm font-semibold text-pine-900">Deskripsi</label>
                    <textarea
                        id="edit-deskripsi"
                        name="deskripsi"
                        rows="3"
                        maxlength="2000"
                        required
                        @class([
                            'w-full rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition placeholder:text-pine-900/35 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                            'border-red-300' => $isEditError && $errors->has('deskripsi'),
                            'border-pine-200' => ! ($isEditError && $errors->has('deskripsi')),
                        ])
                    >{{ $isEditError ? old('deskripsi') : '' }}</textarea>
                    @if ($isEditError)
                        @error('deskripsi')
                            <p data-edit-error class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <label class="flex items-center gap-2 text-sm font-medium text-pine-900/80 sm:col-span-2">
                    <input type="hidden" name="is_active" value="0">
                    <input
                        id="edit-is_active"
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked($isEditError ? (bool) old('is_active') : false)
                        class="h-4 w-4 rounded border-pine-300 text-pine-700 focus:ring-pine-500"
                    >
                    Campaign aktif (tampil dan menerima donasi bila batas waktu belum lewat)
                </label>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-pine-100 pt-5 sm:col-span-2">
                    <div>
                        <button
                            id="edit-delete-button"
                            type="submit"
                            form="delete-campaign-form"
                            formnovalidate
                            @class([
                                'inline-flex items-center gap-1.5 rounded-full border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:border-red-300 hover:bg-red-50',
                                'hidden' => ! $reopenCanDelete,
                            ])
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <path d="M3 6h18" />
                                <path d="M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2" />
                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                <path d="M10 11v6M14 11v6" />
                            </svg>
                            Hapus campaign
                        </button>

                        <p
                            id="edit-delete-locked"
                            @class([
                                'flex max-w-xs items-start gap-1.5 text-xs leading-relaxed text-pine-900/55',
                                'hidden' => $reopenCanDelete || ! $reopenCampaign,
                            ])
                        >
                            <x-icon name="shield-check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-pine-600" />
                            <span>Tidak dapat dihapus karena sudah ada riwayat donasi &mdash; gunakan tombol <strong>Tutup</strong>.</span>
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            data-edit-modal-close
                            class="inline-flex items-center gap-1 rounded-full border border-pine-200 bg-white px-4 py-2.5 text-sm font-semibold text-pine-700 transition hover:bg-pine-50"
                        >
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            Simpan perubahan
                            <x-icon name="check" class="h-4 w-4" />
                        </button>
                    </div>
                </div>
            </form>

            <form
                id="delete-campaign-form"
                method="POST"
                action="{{ $reopenCampaign ? route('admin.donasi.destroy', $reopenCampaign) : '' }}"
                onsubmit="return confirm('Hapus permanen campaign ini beserta fotonya? Tindakan tidak dapat dibatalkan.')"
                class="hidden"
            >
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('edit-campaign-modal');
            const form = document.getElementById('edit-campaign-form');
            const deleteForm = document.getElementById('delete-campaign-form');

            if (! modal || ! form || ! deleteForm) {
                return;
            }

            const subtitle = document.getElementById('edit-campaign-subtitle');
            const expiredNotice = document.getElementById('edit-expired-notice');
            const reachedNotice = document.getElementById('edit-reached-notice');
            const idInput = document.getElementById('edit-campaign-id');
            const judulInput = document.getElementById('edit-judul');
            const targetInput = document.getElementById('edit-target_dana');
            const batasInput = document.getElementById('edit-batas_waktu');
            const kategoriInput = document.getElementById('edit-kategori');
            const ikonInput = document.getElementById('edit-ikon');
            const gambarInput = document.getElementById('edit-gambar');
            const gambarPreviewWrap = document.getElementById('edit-gambar-preview-wrap');
            const gambarPreview = document.getElementById('edit-gambar-preview');
            const gambarLink = document.getElementById('edit-gambar-link');
            const hapusGambarInput = document.getElementById('edit-hapus_gambar');
            const deskripsiInput = document.getElementById('edit-deskripsi');
            const activeInput = document.getElementById('edit-is_active');
            const deleteButton = document.getElementById('edit-delete-button');
            const deleteLocked = document.getElementById('edit-delete-locked');

            const openModal = () => {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            };

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            };

            if (modal.dataset.reopen === '1') {
                openModal();
            }

            document.querySelectorAll('[data-edit-campaign-trigger]').forEach((trigger) => {
                trigger.addEventListener('click', () => {
                    form.querySelectorAll('[data-edit-error]').forEach((el) => el.remove());
                    form.querySelectorAll('.border-red-300').forEach((el) => {
                        el.classList.remove('border-red-300');
                        el.classList.add('border-pine-200');
                    });

                    form.action = trigger.dataset.updateUrl || '';
                    deleteForm.action = trigger.dataset.deleteUrl || '';
                    idInput.value = trigger.dataset.campaignId || '';
                    judulInput.value = trigger.dataset.judul || '';
                    targetInput.value = trigger.dataset.targetDana || '';
                    batasInput.value = trigger.dataset.batasWaktu || '';
                    kategoriInput.value = trigger.dataset.kategori || '';
                    ikonInput.value = trigger.dataset.ikon || 'heart';
                    deskripsiInput.value = trigger.dataset.deskripsi || '';
                    activeInput.checked = trigger.dataset.isActive === '1';

                    gambarInput.value = '';
                    hapusGambarInput.checked = false;

                    const gambarUrl = trigger.dataset.gambarUrl || '';
                    if (gambarUrl) {
                        gambarPreview.src = gambarUrl;
                        gambarLink.href = gambarUrl;
                        gambarPreviewWrap.classList.remove('hidden');
                    } else {
                        gambarPreview.removeAttribute('src');
                        gambarLink.removeAttribute('href');
                        gambarPreviewWrap.classList.add('hidden');
                    }

                    const canDelete = trigger.dataset.canDelete === '1';
                    deleteButton.classList.toggle('hidden', ! canDelete);
                    deleteLocked.classList.toggle('hidden', canDelete);

                    subtitle.textContent = `Perbarui data "${trigger.dataset.judul || ''}".`;
                    expiredNotice.classList.toggle('hidden', trigger.dataset.isExpired !== '1');
                    reachedNotice.classList.toggle('hidden', trigger.dataset.isReached !== '1');

                    openModal();
                    judulInput.focus();
                });
            });

            modal.querySelectorAll('[data-edit-modal-close]').forEach((btn) => {
                btn.addEventListener('click', closeModal);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && ! modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
        });
    </script>
</x-layouts.dashboard>
