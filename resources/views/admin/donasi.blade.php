@use('Illuminate\Support\Facades\Storage')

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
            <p class="mt-1 text-sm text-pine-900/55">Campaign aktif</p>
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
                <h2 id="campaign-form-heading" class="text-lg font-semibold tracking-tight text-pine-950">
                    {{ $editing ? 'Edit campaign' : 'Tambah campaign' }}
                </h2>
                <p class="mt-1 text-sm text-pine-900/55">
                    {{ $editing ? 'Perbarui data "'.$editing->judul.'".' : 'Campaign baru langsung tampil di landing page dan portal donasi wali santri bila aktif.' }}
                </p>
            </div>

            @if ($editing)
                <a href="{{ route('admin.donasi.index') }}" class="inline-flex items-center gap-1 rounded-full border border-pine-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-pine-700 transition hover:border-pine-300 hover:bg-pine-50">
                    <x-icon name="close" class="h-3.5 w-3.5" />
                    Batalkan edit
                </a>
            @endif
        </div>

        <form
            method="POST"
            action="{{ $editing ? route('admin.donasi.update', $editing) : route('admin.donasi.store') }}"
            class="grid gap-5 px-6 py-6 sm:grid-cols-2 xl:grid-cols-4 xl:items-end"
        >
            @csrf
            @if ($editing)
                @method('PATCH')
            @endif

            <div class="sm:col-span-2">
                <x-form-input
                    name="judul"
                    label="Judul campaign"
                    placeholder="Contoh: Renovasi Asrama Putri"
                    :value="$editing?->judul"
                    required
                />
            </div>

            <x-form-input
                name="target_dana"
                label="Target dana (Rp)"
                type="number"
                min="100000"
                max="10000000000"
                step="1000"
                inputmode="numeric"
                placeholder="Contoh: 250000000"
                :value="$editing?->target_dana"
                required
            />

            <x-form-input
                name="batas_waktu"
                label="Batas waktu"
                type="date"
                :value="$editing?->batas_waktu?->format('Y-m-d')"
                required
            />

            <x-form-input
                name="kategori"
                label="Kategori"
                placeholder="Contoh: Pendidikan"
                :value="$editing?->kategori ?? 'Donasi'"
            />

            <div>
                <label for="ikon" class="mb-2 block text-sm font-semibold text-pine-900">Ikon</label>
                <div class="relative">
                    <select
                        id="ikon"
                        name="ikon"
                        class="w-full appearance-none rounded-xl border border-pine-200 bg-white px-4 py-3 pr-10 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                    >
                        @foreach ($ikonOptions as $ikon)
                            <option value="{{ $ikon }}" @selected(old('ikon', $editing?->ikon ?? 'heart') === $ikon)>{{ $ikon }}</option>
                        @endforeach
                    </select>
                    <span class="pointer-events-none absolute inset-y-0 right-3 grid place-items-center text-pine-700" aria-hidden="true">
                        <x-icon name="chevron-down" class="h-4 w-4" />
                    </span>
                </div>
                @error('ikon')
                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-full xl:w-auto">
                {{ $editing ? 'Simpan perubahan' : 'Tambah campaign' }}
                <x-icon :name="$editing ? 'check' : 'plus'" class="h-4 w-4" />
            </button>

            <div class="sm:col-span-2 xl:col-span-3">
                <label for="deskripsi" class="mb-2 block text-sm font-semibold text-pine-900">Deskripsi</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="3"
                    maxlength="2000"
                    placeholder="Jelaskan tujuan campaign dan peruntukan dana secara singkat"
                    required
                    @class([
                        'w-full rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition placeholder:text-pine-900/35 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                        'border-red-300' => $errors->has('deskripsi'),
                        'border-pine-200' => ! $errors->has('deskripsi'),
                    ])
                >{{ old('deskripsi', $editing?->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm font-medium text-pine-900/70 sm:col-span-2 xl:col-span-1 xl:pb-2">
                <input type="hidden" name="is_active" value="0">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked(old('is_active', $editing?->is_active ?? true))
                    class="h-4 w-4 rounded border-pine-300 text-pine-700 focus:ring-pine-500"
                >
                Campaign aktif
            </label>
        </form>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="campaign-list-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="campaign-list-heading" class="text-lg font-semibold tracking-tight text-pine-950">Daftar campaign</h2>
                <p class="mt-1 text-sm text-pine-900/55">Seluruh campaign donasi, termasuk yang nonaktif dan kedaluwarsa.</p>
            </div>
            <span class="badge bg-pine-50 text-pine-700">
                <x-icon name="target" class="h-3.5 w-3.5" />
                {{ $campaigns->count() }} campaign
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[960px] text-left text-sm">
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
                        <tr class="transition hover:bg-pine-50/40">
                            <td class="px-6 py-4">
                                <div class="flex items-start gap-3">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-pine-50 text-pine-700">
                                        <x-icon :name="$campaign->ikon" class="h-4 w-4" />
                                    </span>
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
                                    {{ $campaign->isOpen() ? $campaign->daysLeft().' hari lagi' : 'Berakhir' }}
                                </p>
                            </td>
                            <td class="px-6 py-4">
                                <span @class([
                                    'badge',
                                    'bg-pine-100 text-pine-800' => $campaign->isOpen(),
                                    'bg-red-100 text-red-700' => $campaign->is_active && ! $campaign->isOpen(),
                                    'bg-pine-50 text-pine-700' => ! $campaign->is_active,
                                ])>
                                    {{ $campaign->isOpen() ? 'Aktif' : ($campaign->is_active ? 'Kedaluwarsa' : 'Nonaktif') }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.donasi.index', ['edit' => $campaign->id]) }}" class="inline-flex items-center gap-1 rounded-full border border-pine-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-pine-700 transition hover:border-pine-300 hover:bg-pine-50">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        Edit
                                    </a>

                                    @if ($campaign->isOpen())
                                        <form method="POST" action="{{ route('admin.donasi.close', $campaign) }}" onsubmit="return confirm('Tutup campaign ini? Donasi baru tidak akan diterima.')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-red-600 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-red-700">
                                                <x-icon name="close" class="h-3.5 w-3.5" />
                                                Tutup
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
</x-layouts.dashboard>
