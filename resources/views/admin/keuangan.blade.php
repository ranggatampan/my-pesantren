@use('Illuminate\Support\Facades\Storage')

<x-layouts.dashboard
    title="Keuangan Pesantren"
    subtitle="Setujui pengajuan top up saldo wali santri dan terbitkan tagihan SPP untuk santri aktif."
    :hide-header="true"
>
    {{-- 3 Kartu Ringkasan Atas --}}
    <section class="grid gap-4 sm:grid-cols-3" aria-label="Ringkasan keuangan">
        <article class="dash-card-forest dash-card-kpi flex items-baseline gap-3 rounded-2xl px-6 py-5 text-white">
            <p class="relative z-10 text-2xl font-bold tracking-tight tabular-nums sm:text-3xl">
                <x-rupiah :value="$summary['totalSaldo']" />
            </p>
            <p class="relative z-10 text-xs font-medium text-white/85 sm:text-sm">Total saldo E-Wallet</p>
        </article>

        <article class="dash-card-forest dash-card-kpi flex items-baseline gap-3 rounded-2xl px-6 py-5 text-white">
            <p class="relative z-10 text-2xl font-bold tracking-tight tabular-nums sm:text-3xl">
                {{ $summary['pendingTopUp'] }}
            </p>
            <p class="relative z-10 text-xs font-medium text-white/85 sm:text-sm">Request top up menunggu</p>
        </article>

        <article class="dash-card-forest dash-card-kpi flex items-baseline gap-3 rounded-2xl px-6 py-5 text-white">
            <p class="relative z-10 text-2xl font-bold tracking-tight tabular-nums sm:text-3xl">
                {{ $summary['belumDibayar'] }}
            </p>
            <p class="relative z-10 text-xs font-medium text-white/85 sm:text-sm">Tagihan belum dibayar</p>
        </article>
    </section>

    {{-- Grid Utama: 3 Tabel di Kiri + Form Generate Tagihan di Kanan --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-12 lg:items-start">
        {{-- KOLOM KIRI --}}
        <div class="space-y-6 lg:col-span-8">
            {{-- 1. Request Top-Up Saldo --}}
            <section class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="topup-request-heading">
                <div class="relative z-10 flex flex-wrap items-center gap-3">
                    <h2 id="topup-request-heading" class="text-xl font-bold tracking-tight">Request Top-Up Saldo</h2>
                    <span class="rounded-full bg-[#fde68a] px-3 py-0.5 text-xs font-bold text-[#78350f]">
                        {{ $pendingTopUps->count() }} menunggu
                    </span>
                </div>

                <div class="relative z-10 mt-4 overflow-x-auto">
                    <table class="w-full min-w-[680px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-white/15 text-xs font-semibold text-white/75">
                                <th scope="col" class="pb-2.5 pr-4">Wali Santri</th>
                                <th scope="col" class="pb-2.5 pr-4">Diajukan</th>
                                <th scope="col" class="pb-2.5 pr-4">Nominal</th>
                                <th scope="col" class="pb-2.5 pr-4">Metode</th>
                                <th scope="col" class="pb-2.5 pr-4">Bukti</th>
                                <th scope="col" class="pb-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse ($pendingTopUps as $topUp)
                                <tr>
                                    <td class="py-3.5 pr-4">
                                        <p class="font-semibold text-white">{{ $topUp->wallet->user->name }}</p>
                                        <p class="text-xs text-white/65">{{ $topUp->wallet->user->email }}</p>
                                    </td>
                                    <td class="py-3.5 pr-4 text-xs text-white/80">
                                        {{ $topUp->created_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                    </td>
                                    <td class="py-3.5 pr-4 font-bold tabular-nums text-white">
                                        <x-rupiah :value="$topUp->nominal" />
                                    </td>
                                    <td class="py-3.5 pr-4 text-xs text-white/80">{{ $topUp->metode_pembayaran ?? '—' }}</td>
                                    <td class="py-3.5 pr-4">
                                        @if ($topUp->bukti_transfer)
                                            <a
                                                href="{{ Storage::disk('public')->url($topUp->bukti_transfer) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1 rounded-full bg-white px-3 py-1 text-[11px] font-bold text-[#0f3b2e] transition hover:bg-pine-50"
                                            >
                                                <x-icon name="eye" class="h-3.5 w-3.5" />
                                                Bukti
                                            </a>
                                        @else
                                            <span class="text-xs text-white/45">—</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 text-right">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <form method="POST" action="{{ route('admin.topup.approve', $topUp) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-full bg-[#bbf7d0] px-3 py-1 text-xs font-bold text-[#0f3b2e] transition hover:bg-[#86efac]">
                                                    Setujui
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.topup.reject', $topUp) }}" onsubmit="return confirm('Tolak pengajuan top up ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-full bg-[#9e1b1b] px-3 py-1 text-xs font-bold text-white transition hover:bg-[#7f1515]">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-sm text-white/75">
                                        Tidak ada pengajuan menunggu.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="topup-history-heading">
                <div class="relative z-10 flex flex-wrap items-center gap-3">
                    <h2 id="topup-history-heading" class="text-xl font-bold tracking-tight">Riwayat Top Up</h2>
                    <span class="whitespace-nowrap rounded-full bg-[#1d9a6c] px-3 py-0.5 text-xs font-bold text-white">
                        {{ $topUpHistory->count() }} transaksi
                    </span>
                </div>
                <div class="dash-scroll-light relative z-10 mt-4 pr-2" style="max-height: 315px; overflow-y: auto; overflow-x: auto;">
                    <table class="w-full min-w-[660px] text-left text-sm">
                        <thead class="sticky top-0 z-10" style="background-color: #103d30;">

                        <thead class="sticky top-0 z-10 bg-[#103d30]">
                            <tr class="border-b border-white/15 text-xs font-semibold text-white/75">
                                <th scope="col" class="pb-2.5 pr-4">Wali Santri</th>
                                <th scope="col" class="pb-2.5 pr-4">Tanggal</th>
                                <th scope="col" class="pb-2.5 pr-4">Nominal</th>
                                <th scope="col" class="pb-2.5 pr-4">Metode</th>
                                <th scope="col" class="pb-2.5 pr-4">Bukti</th>
                                <th scope="col" class="pb-2.5 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse ($topUpHistory as $topUp)
                                <tr>
                                    <td class="py-3 pr-4">
                                        <p class="font-semibold text-white">{{ $topUp->wallet->user->name }}</p>
                                        <p class="text-xs text-white/65">{{ $topUp->wallet->user->email }}</p>
                                    </td>
                                    <td class="py-3 pr-4 text-xs text-white/80">
                                        {{ $topUp->updated_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                    </td>
                                    <td class="py-3 pr-4 font-bold tabular-nums text-white">
                                        <x-rupiah :value="$topUp->nominal" />
                                    </td>
                                    <td class="py-3 pr-4 text-xs text-white/80">{{ $topUp->metode_pembayaran ?? '—' }}</td>
                                    <td class="py-3 pr-4">
                                        @if ($topUp->bukti_transfer)
                                            <a
                                                href="{{ Storage::disk('public')->url($topUp->bukti_transfer) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1 rounded-full bg-white px-3 py-1 text-[11px] font-bold text-[#0f3b2e] hover:bg-pine-50"
                                            >
                                                <x-icon name="eye" class="h-3.5 w-3.5" />
                                                Bukti
                                            </a>
                                        @else
                                            <span class="text-xs text-white/45">—</span>
                                        @endif
                                    </td>
                                    <td class="py-3 text-right">
                                        <span @class([
                                            'inline-flex rounded-full px-3 py-1 text-xs font-bold',
                                            'bg-[#bbf7d0] text-[#0f3b2e]' => $topUp->status->value === 'success',
                                            'bg-red-200 text-red-900' => $topUp->status->value === 'failed',
                                        ])>
                                            {{ $topUp->status->label() }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-sm text-white/75">
                                        Belum ada riwayat top up.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- 3. Tagihan SPP Terbaru --}}
            <section class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="tagihan-list-heading">
                <div class="relative z-10 flex flex-wrap items-center gap-3">
                    <h2 id="tagihan-list-heading" class="text-xl font-bold tracking-tight">Tagihan SPP Terbaru</h2>
                    <span class="rounded-full bg-[#1d9a6c] px-3 py-0.5 text-xs font-bold text-white">
                        {{ $tagihans->count() }} tagihan
                    </span>
                </div>

                <div class="relative z-10 mt-4 overflow-x-auto">
                    <table class="w-full min-w-[600px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-white/15 text-xs font-semibold text-white/75">
                                <th scope="col" class="pb-2.5 pr-4">Santri</th>
                                <th scope="col" class="pb-2.5 pr-4">Wali</th>
                                <th scope="col" class="pb-2.5 pr-4">Periode</th>
                                <th scope="col" class="pb-2.5 pr-4">Nominal</th>
                                <th scope="col" class="pb-2.5 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse ($tagihans as $tagihan)
                                <tr>
                                    <td class="py-3 pr-4 font-semibold text-white">{{ $tagihan->santri->nama_lengkap ?? '—' }}</td>
                                    <td class="py-3 pr-4 text-xs text-white/80">{{ $tagihan->santri->user->name ?? '—' }}</td>
                                    <td class="py-3 pr-4 text-xs text-white/85">{{ $tagihan->periodeLabel() }}</td>
                                    <td class="py-3 pr-4 font-bold tabular-nums text-white"><x-rupiah :value="$tagihan->nominal" /></td>
                                    <td class="py-3 text-right">
                                        <span @class([
                                            'inline-flex rounded-full px-3 py-1 text-xs font-bold',
                                            'bg-[#bbf7d0] text-[#0f3b2e]' => $tagihan->isLunas(),
                                            'bg-[#fde68a] text-[#78350f]' => ! $tagihan->isLunas(),
                                        ])>
                                            {{ $tagihan->status->label() }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-sm text-white/75">
                                        Belum ada tagihan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        {{-- KOLOM KANAN: Form Generate Tagihan SPP --}}
        <section class="dash-card-forest rounded-3xl p-6 text-white lg:sticky lg:top-6 lg:col-span-4" aria-labelledby="tagihan-admin-heading">
            <div class="relative z-10">
                <h2 id="tagihan-admin-heading" class="text-xl font-bold tracking-tight">Generate Tagihan SPP</h2>
                <p class="mt-1 text-xs text-white/75">Untuk santri aktif yang sudah diterima.</p>

                <form method="POST" action="{{ route('admin.tagihan.store') }}" class="mt-5 space-y-4">
                    @csrf

                    @if ($errors->any())
                        <div class="rounded-xl bg-red-500/20 px-3.5 py-2.5 text-xs text-red-100 ring-1 ring-red-300/40" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div>
                        <label for="santri_id" class="mb-1.5 block text-xs font-semibold text-white">Santri Aktif</label>
                        <select
                            id="santri_id"
                            name="santri_id"
                            required
                            class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:ring-2 focus:ring-[#e58632]"
                        >
                            <option value="">Pilih santri</option>
                            @foreach ($santris as $santri)
                                <option value="{{ $santri->id }}" @selected(old('santri_id') == $santri->id)>
                                    {{ $santri->nama_lengkap }} — {{ $santri->nisn }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                                        <div>
                        <label for="bulan_tahun" class="mb-1.5 block text-xs font-semibold text-white">Periode</label>
                        <select
                            id="bulan_tahun"
                            name="bulan_tahun"
                            required
                            class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:ring-2 focus:ring-[#e58632]"
                        >
                            @for ($i = 0; $i <= 12; $i++)
                                @php
                                    $periodeDate = now()->startOfMonth()->addMonths($i);
                                    $periodeValue = $periodeDate->format('Y-m');
                                    $periodeLabel = $periodeDate->locale('id')->translatedFormat('F Y');
                                @endphp
                                <option value="{{ $periodeValue }}" @selected(old('bulan_tahun', now()->format('Y-m')) === $periodeValue)>
                                    {{ $periodeLabel }}
                                </option>
                            @endfor
                        </select>
                    </div>


                    <div>
                        <label for="nominal" class="mb-1.5 block text-xs font-semibold text-white">Nominal (Rp)</label>
                        <input
                            id="nominal"
                            name="nominal"
                            type="number"
                            min="1000"
                            max="10000000"
                            step="1000"
                            inputmode="numeric"
                            value="{{ old('nominal') }}"
                            placeholder="Contoh: 450000"
                            required
                            class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-[#6b7d75] outline-none focus:ring-2 focus:ring-[#e58632]"
                        >
                    </div>

                    @if ($santris->isEmpty())
                        <p class="rounded-xl bg-white/10 px-3.5 py-2.5 text-xs text-amber-200">
                            Belum ada santri aktif. Setujui pendaftaran santri terlebih dahulu di Dashboard Admin.
                        </p>
                    @endif

                    <button
                        type="submit"
                        @disabled($santris->isEmpty())
                        class="btn-dash-orange flex min-h-[46px] w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold shadow-md disabled:opacity-50"
                    >
                        Terbitkan
                        <x-icon name="plus" class="h-4 w-4" />
                    </button>
                </form>
            </div>
        </section>
    </div>
</x-layouts.dashboard>
