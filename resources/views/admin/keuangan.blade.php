@use('Illuminate\Support\Facades\Storage')

<x-layouts.dashboard
    title="Keuangan Pesantren"
    subtitle="Setujui pengajuan top up saldo wali santri dan terbitkan tagihan SPP untuk santri yang sudah diterima."
>
    <section class="mt-8 grid gap-4 sm:grid-cols-3" aria-label="Ringkasan keuangan">
        <article class="rounded-2xl border border-pine-100 bg-white p-5 shadow-[0_18px_40px_-36px_rgba(6,37,26,0.6)]">
            <div class="flex items-start justify-between gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-pine-50 text-pine-700">
                    <x-icon name="banknote" class="h-5 w-5" />
                </span>
                <span class="rounded-full bg-pine-50 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-pine-700">
                    Saldo wali
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight text-pine-950">
                <x-rupiah :value="$summary['totalSaldo']" />
            </p>
            <p class="mt-1 text-sm text-pine-900/55">Total saldo E-Wallet</p>
        </article>

        <article class="rounded-2xl border border-pine-100 bg-white p-5 shadow-[0_18px_40px_-36px_rgba(6,37,26,0.6)]">
            <div class="flex items-start justify-between gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-pine-50 text-pine-700">
                    <x-icon name="clock" class="h-5 w-5" />
                </span>
                <span class="rounded-full bg-sand-100 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-sand-600">
                    Perlu ditinjau
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight text-pine-950">{{ $summary['pendingTopUp'] }}</p>
            <p class="mt-1 text-sm text-pine-900/55">Request top up menunggu</p>
        </article>

        <article class="rounded-2xl border border-pine-100 bg-white p-5 shadow-[0_18px_40px_-36px_rgba(6,37,26,0.6)]">
            <div class="flex items-start justify-between gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-pine-50 text-pine-700">
                    <x-icon name="receipt" class="h-5 w-5" />
                </span>
                <span class="rounded-full bg-pine-50 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-pine-700">
                    SPP
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight text-pine-950">{{ $summary['belumDibayar'] }}</p>
            <p class="mt-1 text-sm text-pine-900/55">Tagihan belum dibayar</p>
        </article>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="topup-request-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="topup-request-heading" class="text-lg font-semibold tracking-tight text-pine-950">Request Top-Up Saldo</h2>
                <p class="mt-1 text-sm text-pine-900/55">Pengajuan dari wali santri yang menunggu persetujuan.</p>
            </div>
            <span class="badge bg-pine-50 text-pine-700">
                <x-icon name="clock" class="h-3.5 w-3.5" />
                {{ $pendingTopUps->count() }} menunggu
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] text-left text-sm">
                <thead>
                    <tr class="border-b border-pine-100 bg-pine-50/60 text-[11px] font-semibold uppercase tracking-[0.1em] text-pine-900/50">
                        <th scope="col" class="px-6 py-3">Wali Santri</th>
                        <th scope="col" class="px-6 py-3">Diajukan</th>
                        <th scope="col" class="px-6 py-3">Nominal</th>
                        <th scope="col" class="px-6 py-3">Metode</th>
                        <th scope="col" class="px-6 py-3">Bukti</th>
                        <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pine-100">
                    @forelse ($pendingTopUps as $topUp)
                        <tr class="transition hover:bg-pine-50/40">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-pine-100 text-xs font-bold text-pine-800" aria-hidden="true">
                                        {{ mb_substr($topUp->wallet->user->name, 0, 1) }}
                                    </span>
                                    <div>
                                        <p class="font-semibold text-pine-950">{{ $topUp->wallet->user->name }}</p>
                                        <p class="mt-0.5 text-xs text-pine-900/50">{{ $topUp->wallet->user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-pine-900/70">
                                {{ $topUp->created_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                            </td>
                            <td class="px-6 py-4 font-semibold text-pine-950">
                                <x-rupiah :value="$topUp->nominal" />
                            </td>
                            <td class="px-6 py-4 text-pine-900/70">{{ $topUp->metode_pembayaran ?? '—' }}</td>
                            <td class="px-6 py-4">
                                @if ($topUp->bukti_transfer)
                                    <a
                                        href="{{ Storage::disk('public')->url($topUp->bukti_transfer) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1 rounded-full border border-pine-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-pine-800 transition hover:bg-pine-50"
                                    >
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-xs text-pine-900/40">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <form method="POST" action="{{ route('admin.topup.approve', $topUp) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-pine-700 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-pine-800" aria-label="Setujui top up {{ $topUp->wallet->user->name }}">
                                            <x-icon name="check" class="h-3.5 w-3.5" />
                                            Setujui
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.topup.reject', $topUp) }}" onsubmit="return confirm('Tolak pengajuan top up ini?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-red-600 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-red-700" aria-label="Tolak top up {{ $topUp->wallet->user->name }}">
                                            <x-icon name="close" class="h-3.5 w-3.5" />
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-pine-50 text-pine-700">
                                    <x-icon name="clock" class="h-6 w-6" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-pine-950">Tidak ada pengajuan menunggu</p>
                                <p class="mt-1 text-xs text-pine-900/50">Pengajuan top up baru dari wali santri akan muncul di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="topup-history-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="topup-history-heading" class="text-lg font-semibold tracking-tight text-pine-950">Riwayat top up</h2>
                <p class="mt-1 text-sm text-pine-900/55">Pengajuan yang sudah diproses admin.</p>
            </div>
            <span class="badge bg-pine-50 text-pine-700">{{ $topUpHistory->count() }} transaksi</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[960px] text-left text-sm">
                <thead>
                    <tr class="border-b border-pine-100 bg-pine-50/60 text-[11px] font-semibold uppercase tracking-[0.1em] text-pine-900/50">
                        <th scope="col" class="px-6 py-3">Wali Santri</th>
                        <th scope="col" class="px-6 py-3">Tanggal</th>
                        <th scope="col" class="px-6 py-3">Nominal</th>
                        <th scope="col" class="px-6 py-3">Metode</th>
                        <th scope="col" class="px-6 py-3">Bukti</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pine-100">
                    @forelse ($topUpHistory as $topUp)
                        <tr class="transition hover:bg-pine-50/40">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-pine-950">{{ $topUp->wallet->user->name }}</p>
                                <p class="mt-0.5 text-xs text-pine-900/50">{{ $topUp->wallet->user->email }}</p>
                            </td>
                            <td class="px-6 py-4 text-pine-900/70">
                                {{ $topUp->updated_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                            </td>
                            <td class="px-6 py-4 font-semibold text-pine-950">
                                <x-rupiah :value="$topUp->nominal" />
                            </td>
                            <td class="px-6 py-4 text-pine-900/70">{{ $topUp->metode_pembayaran ?? '—' }}</td>
                            <td class="px-6 py-4">
                                @if ($topUp->bukti_transfer)
                                    <a
                                        href="{{ Storage::disk('public')->url($topUp->bukti_transfer) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1 rounded-full border border-pine-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-pine-800 transition hover:bg-pine-50"
                                    >
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-xs text-pine-900/40">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span @class([
                                    'badge',
                                    'bg-pine-100 text-pine-800' => $topUp->status->value === 'success',
                                    'bg-red-100 text-red-700' => $topUp->status->value === 'failed',
                                ])>
                                    {{ $topUp->status->label() }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-xs text-pine-900/50">
                                Belum ada riwayat top up.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="tagihan-admin-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="tagihan-admin-heading" class="text-lg font-semibold tracking-tight text-pine-950">Generate Tagihan SPP</h2>
                <p class="mt-1 text-sm text-pine-900/55">Terbitkan tagihan bulanan untuk santri yang sudah diterima.</p>
            </div>
            <span class="badge bg-pine-50 text-pine-700">
                <x-icon name="receipt" class="h-3.5 w-3.5" />
                {{ $tagihans->count() }} tagihan terbaru
            </span>
        </div>

        <form method="POST" action="{{ route('admin.tagihan.store') }}" class="grid gap-5 border-b border-pine-100 px-6 py-6 sm:grid-cols-2 xl:grid-cols-[1.5fr_1fr_1fr_auto] xl:items-end">
            @csrf

            <x-form-select
                name="santri_id"
                label="Santri Diterima"
                placeholder="Pilih santri"
                :options="$santris->mapWithKeys(fn ($santri) => [$santri->id => $santri->nama_lengkap.' — '.$santri->nisn])->all()"
                required
            />

            <x-form-input
                name="bulan_tahun"
                label="Periode"
                type="month"
                min="{{ now()->format('Y-m') }}"
                max="{{ now()->addYear()->format('Y-m') }}"
                value="{{ now()->format('Y-m') }}"
                required
            />

            <x-form-input
                name="nominal"
                label="Nominal (Rp)"
                type="number"
                min="1000"
                max="10000000"
                step="1000"
                inputmode="numeric"
                placeholder="Contoh: 450000"
                required
            />

            <button type="submit" class="btn btn-primary w-full xl:w-auto" @disabled($santris->isEmpty())>
                Terbitkan
                <x-icon name="plus" class="h-4 w-4" />
            </button>
        </form>

        @if ($santris->isEmpty())
            <p class="flex items-start gap-2 border-b border-pine-100 bg-sand-50/60 px-6 py-3 text-xs leading-relaxed text-sand-600">
                <x-icon name="alert-circle" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                Belum ada santri berstatus Diterima. Setujui pendaftaran santri terlebih dahulu pada dashboard utama.
            </p>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] text-left text-sm">
                <thead>
                    <tr class="border-b border-pine-100 bg-pine-50/60 text-[11px] font-semibold uppercase tracking-[0.1em] text-pine-900/50">
                        <th scope="col" class="px-6 py-3">Santri</th>
                        <th scope="col" class="px-6 py-3">Wali</th>
                        <th scope="col" class="px-6 py-3">Periode</th>
                        <th scope="col" class="px-6 py-3">Nominal</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pine-100">
                    @forelse ($tagihans as $tagihan)
                        <tr class="transition hover:bg-pine-50/40">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-pine-950">{{ $tagihan->santri->nama_lengkap }}</p>
                                <p class="mt-0.5 font-mono text-xs text-pine-900/50">{{ $tagihan->santri->nisn }}</p>
                            </td>
                            <td class="px-6 py-4 text-pine-900/70">{{ $tagihan->santri->user->name }}</td>
                            <td class="px-6 py-4 text-pine-900/70">{{ $tagihan->periodeLabel() }}</td>
                            <td class="px-6 py-4 font-semibold text-pine-950">
                                <x-rupiah :value="$tagihan->nominal" />
                            </td>
                            <td class="px-6 py-4">
                                <span @class([
                                    'badge',
                                    'bg-sand-100 text-sand-600' => ! $tagihan->isLunas(),
                                    'bg-pine-100 text-pine-800' => $tagihan->isLunas(),
                                ])>
                                    {{ $tagihan->status->label() }}
                                </span>
                                @if ($tagihan->paid_at)
                                    <p class="mt-1 text-[11px] text-pine-900/45">
                                        Dibayar {{ $tagihan->paid_at->locale('id')->translatedFormat('d M Y') }}
                                    </p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-pine-50 text-pine-700">
                                    <x-icon name="receipt" class="h-6 w-6" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-pine-950">Belum ada tagihan</p>
                                <p class="mt-1 text-xs text-pine-900/50">Gunakan formulir di atas untuk menerbitkan tagihan SPP.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.dashboard>
