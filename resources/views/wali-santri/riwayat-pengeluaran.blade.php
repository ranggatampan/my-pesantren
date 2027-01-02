<x-layouts.dashboard title="Riwayat Pengeluaran" :hide-header="true">
    @php
        $tabs = [
            ['key' => 'all', 'label' => 'Semua Transaksi'],
            ['key' => 'belanja_koperasi', 'label' => 'Traktir Santri'],
            ['key' => 'donasi', 'label' => 'Donasi'],
            ['key' => 'bayar_spp', 'label' => 'Bayar SPP'],
            ['key' => 'topup', 'label' => 'Top-Up E-Wallet'],
        ];

        $formatRp = fn (int $amount): string => 'Rp '.number_format($amount, 0, ',', '.');
    @endphp

    <section class="dash-card-plain overflow-hidden rounded-3xl border border-white/10 bg-[#0f3b2e] p-6 text-white shadow-xl">
        {{-- Breadcrumb & Header --}}
        <header>
            <h1 class="text-2xl font-extrabold tracking-tight text-white">Riwayat Pengeluaran &amp; Transaksi</h1>
            <p class="mt-1 text-xs text-white/75">
                Catatan pengeluaran, donasi, pembayaran SPP, dan top-up saldo e-wallet wali santri
            </p>
        </header>

        {{-- 3 Kartu KPI Putih --}}
        <div class="mt-5 grid gap-4 md:grid-cols-3">
            <article class="rounded-2xl bg-white p-5 text-[#0f3b2e] shadow-sm">
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                    <x-icon name="wallet" class="h-4 w-4 text-[#0f3b2e]" />
                    <span>Saldo E-Wallet Saat Ini</span>
                </div>
                <p class="mt-2.5 text-2xl font-extrabold tracking-tight">{{ $formatRp($wallet->saldo) }}</p>
                <p class="mt-1 text-[11px] text-slate-500">Siap digunakan untuk santri</p>
            </article>

            <article class="rounded-2xl bg-white p-5 text-[#0f3b2e] shadow-sm">
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                    <svg class="h-4 w-4 text-[#0f3b2e]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 8v4l2.5 2.5" />
                        <circle cx="12" cy="12" r="9" />
                    </svg>
                    <span>Total Pengeluaran</span>
                </div>
                <p class="mt-2.5 text-2xl font-extrabold tracking-tight">{{ $formatRp($totalPengeluaran) }}</p>
                <p class="mt-1 text-[11px] text-slate-500">
                    Traktir: {{ $formatRp($sumKoperasi) }} · Donasi: {{ $formatRp($sumDonasi) }}
                    @if ($sumSpp > 0)
                        · SPP: {{ $formatRp($sumSpp) }}
                    @endif
                </p>
            </article>

            <article class="rounded-2xl bg-white p-5 text-[#0f3b2e] shadow-sm">
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                    <svg class="h-4 w-4 text-[#0f3b2e]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3v12m0 0-4-4m4 4 4-4" />
                        <path d="M4 17v1a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-1" />
                    </svg>
                    <span>Total Top-Up Masuk</span>
                </div>
                <p class="mt-2.5 text-2xl font-extrabold tracking-tight">{{ $formatRp($sumTopup) }}</p>
                <p class="mt-1 text-[11px] text-slate-500">
                    {{ $bulan === 'all' ? 'Akumulasi pemasukan berhasil' : 'Pemasukan berhasil · '.($monthOptions[$bulan] ?? $bulan) }}
                </p>
            </article>
        </div>

        {{-- Baris Filter Chip + Dropdown Bulan + Pencarian --}}
        <form
            method="GET"
            action="{{ route('parent.riwayat') }}"
            class="mt-6 flex flex-wrap items-center justify-between gap-3"
        >
            <input type="hidden" name="jenis" value="{{ $jenis }}">

            {{-- Filter chip kategori --}}
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($tabs as $tab)
                    @php
                        $isActive = $jenis === $tab['key'];
                        $tabUrl = route('parent.riwayat', array_filter([
                            'jenis' => $tab['key'] === 'all' ? null : $tab['key'],
                            'bulan' => $bulan === 'all' ? null : $bulan,
                            'q' => $search !== '' ? $search : null,
                        ]));
                    @endphp
                    <a
                        href="{{ $tabUrl }}"
                        class="{{ $isActive
                            ? 'bg-white text-[#0f3b2e] font-bold shadow-sm'
                            : 'border border-white/25 bg-white/5 text-white/85 font-semibold hover:bg-white/15 hover:text-white'
                        }} rounded-full px-3.5 py-1.5 text-xs transition"
                    >
                        {{ $tab['label'] }}
                    </a>
                @endforeach
            </div>

            {{-- Dropdown Bulan & Search --}}
            <div class="flex flex-wrap items-center gap-2">
                <div class="relative">
                    <select
                        name="bulan"
                        onchange="this.form.submit()"
                        aria-label="Filter bulan transaksi"
                        class="rounded-full border border-white/25 bg-white/10 py-1.5 pl-3.5 pr-8 text-xs font-semibold text-white outline-none transition hover:bg-white/15 focus:border-white"
                    >
                        <option value="all" class="bg-[#0f3b2e] text-white" @selected($bulan === 'all')>Semua Bulan</option>
                        @foreach ($monthOptions as $ym => $label)
                            <option value="{{ $ym }}" class="bg-[#0f3b2e] text-white" @selected($bulan === $ym)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="relative">
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari transaksi..."
                        class="w-48 rounded-full border border-white/25 bg-white/10 py-1.5 pl-3.5 pr-9 text-xs text-white placeholder-white/60 outline-none transition focus:border-white focus:bg-white/15 sm:w-56"
                    >
                    <button
                        type="submit"
                        aria-label="Cari transaksi"
                        class="absolute inset-y-0 right-2.5 flex items-center text-white/75 transition hover:text-white"
                    >
                        <x-icon name="magnifying-glass" class="h-3.5 w-3.5" />
                    </button>
                </div>
            </div>
        </form>

        {{-- Tabel Transaksi Putih --}}
        <div class="mt-4 overflow-hidden rounded-2xl bg-white text-slate-800 shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-xs">
                    <thead class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Tanggal &amp; Waktu</th>
                            <th class="px-4 py-3.5">Jenis Transaksi</th>
                            <th class="px-4 py-3.5">Keterangan</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($transactions as $tx)
                            @php
                                $jenisValue = $tx->jenis->value;
                                $isTopup = $jenisValue === 'topup';

                                [$jenisLabel, $jenisBadge] = match ($jenisValue) {
                                    'topup' => ['Top-Up E-Wallet', 'bg-emerald-100 text-emerald-800'],
                                    'belanja_koperasi' => ['Traktir Santri', 'bg-amber-100 text-amber-800'],
                                    'donasi' => ['Donasi', 'bg-sky-100 text-sky-800'],
                                    'bayar_spp' => ['Bayar SPP', 'bg-violet-100 text-violet-800'],
                                    default => [$tx->jenis->label(), 'bg-slate-100 text-slate-700'],
                                };

                                [$statusLabel, $statusDot, $statusText] = match ($tx->status->value) {
                                    'success' => ['Berhasil', 'bg-emerald-500', 'text-emerald-700'],
                                    'pending' => ['Menunggu', 'bg-amber-500', 'text-amber-700'],
                                    'failed' => ['Gagal', 'bg-rose-500', 'text-rose-700'],
                                    default => [$tx->status->label(), 'bg-slate-400', 'text-slate-600'],
                                };

                                $waktuLabel = $tx->created_at
                                    ? $tx->created_at->locale('id')->translatedFormat('d M Y - H:i')
                                    : '-';
                            @endphp
                            <tr class="transition hover:bg-slate-50/80">
                                <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-600">
                                    {{ $waktuLabel }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <span class="inline-flex items-center rounded-md px-2.5 py-1 text-[11px] font-bold {{ $jenisBadge }}">
                                        {{ $jenisLabel }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-slate-800">
                                        {{ $tx->keterangan ?: $tx->jenis->label() }}
                                    </p>
                                    @if ($tx->metode_pembayaran)
                                        <p class="mt-0.5 text-[11px] text-slate-400">{{ $tx->metode_pembayaran }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 font-semibold {{ $statusText }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $statusDot }}"></span>
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right text-sm font-bold {{ $isTopup ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $isTopup ? '+' : '-' }} {{ $formatRp($tx->nominal) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-14 text-center">
                                    <p class="text-sm font-semibold text-slate-700">Belum ada transaksi ditemukan</p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Riwayat top-up, traktir santri, donasi, dan pembayaran SPP Anda akan tampil otomatis di sini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Footer Ringkasan & Pagination --}}
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-xs text-white/75">
            <p>
                @if ($transactions->total() > 0)
                    Menampilkan <span class="font-semibold text-white">{{ $transactions->firstItem() }}</span>
                    – <span class="font-semibold text-white">{{ $transactions->lastItem() }}</span>
                    dari <span class="font-semibold text-white">{{ $transactions->total() }}</span> transaksi
                @else
                    Menampilkan 0 transaksi
                @endif
            </p>

            @if ($transactions->hasPages())
                <div class="flex items-center gap-1.5">
                    {{-- Sebelumnya --}}
                    @if ($transactions->onFirstPage())
                        <span class="cursor-not-allowed rounded-lg px-2.5 py-1 text-white/35">&lsaquo; Sebelumnya</span>
                    @else
                        <a
                            href="{{ $transactions->previousPageUrl() }}"
                            class="rounded-lg px-2.5 py-1 font-medium text-white/85 transition hover:bg-white/10 hover:text-white"
                        >
                            &lsaquo; Sebelumnya
                        </a>
                    @endif

                    {{-- Nomor Halaman --}}
                    @php
                        $current = $transactions->currentPage();
                        $last = $transactions->lastPage();
                        $start = max(1, $current - 2);
                        $end = min($last, $current + 2);
                    @endphp
                    @for ($page = $start; $page <= $end; $page++)
                        @if ($page === $current)
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-white text-xs font-extrabold text-[#0f3b2e]">
                                {{ $page }}
                            </span>
                        @else
                            <a
                                href="{{ $transactions->url($page) }}"
                                class="flex h-7 w-7 items-center justify-center rounded-lg text-xs font-semibold text-white/80 transition hover:bg-white/10 hover:text-white"
                            >
                                {{ $page }}
                            </a>
                        @endif
                    @endfor

                    {{-- Berikutnya --}}
                    @if ($transactions->hasMorePages())
                        <a
                            href="{{ $transactions->nextPageUrl() }}"
                            class="rounded-lg px-2.5 py-1 font-medium text-white/85 transition hover:bg-white/10 hover:text-white"
                        >
                            Berikutnya &rsaquo;
                        </a>
                    @else
                        <span class="cursor-not-allowed rounded-lg px-2.5 py-1 text-white/35">Berikutnya &rsaquo;</span>
                    @endif
                </div>
            @endif
        </div>
    </section>
</x-layouts.dashboard>
