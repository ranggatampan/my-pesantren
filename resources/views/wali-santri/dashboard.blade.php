@use('Illuminate\Support\Facades\Storage')

<x-layouts.dashboard
    title="Dashboard Wali Santri"
    subtitle="Daftarkan anak Anda dan pantau status pendaftaran santri baru langsung dari halaman ini."
>
    @if ($servicesLocked)
        <section class="mt-8 rounded-2xl border border-pine-100 bg-white p-6 sm:p-8" aria-labelledby="verifikasi-heading">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-start gap-4">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-sand-100 text-sand-600">
                        <x-icon name="clock" class="h-6 w-6" />
                    </span>
                    <div>
                        <span class="eyebrow">Verifikasi pendaftaran</span>
                        <h2 id="verifikasi-heading" class="mt-2 text-xl font-semibold tracking-tight text-pine-950">Status Verifikasi Pendaftaran</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-pine-900/60">
                            Pendaftaran santri Anda sedang ditinjau admin. Layanan E-Wallet, pembayaran SPP, Koperasi, dan Donasi akan aktif otomatis setelah pendaftaran disetujui.
                        </p>
                    </div>
                </div>
                <span class="badge bg-sand-100 text-sand-600">
                    <x-icon name="clock" class="h-3.5 w-3.5" />
                    Menunggu verifikasi
                </span>
            </div>

            <div class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['icon' => 'wallet', 'label' => 'E-Wallet Santri'],
                    ['icon' => 'receipt', 'label' => 'Pembayaran SPP'],
                    ['icon' => 'shopping-bag', 'label' => 'Koperasi Pondok'],
                    ['icon' => 'heart', 'label' => 'Portal Donasi'],
                ] as $service)
                    <div class="flex items-center gap-3 rounded-xl border border-pine-100 bg-pine-50/40 px-4 py-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-white text-pine-700">
                            <x-icon :name="$service['icon']" class="h-4 w-4" />
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-pine-950">{{ $service['label'] }}</p>
                            <p class="text-[11px] text-pine-900/50">Aktif setelah verifikasi</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-pine-100 pt-5">
                <p class="flex items-start gap-2 text-xs leading-relaxed text-pine-900/55">
                    <x-icon name="shield-check" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                    @if ($pendingSantris > 0)
                        {{ $pendingSantris }} pendaftaran sedang ditinjau admin. Pantau statusnya pada riwayat di bawah.
                    @else
                        Pantau status pendaftaran pada riwayat di bawah halaman ini.
                    @endif
                </p>
                @if ($psb->is_open)
                    <a href="{{ route('psb.index') }}" class="btn btn-primary px-4 py-2.5 text-xs">
                        <x-icon name="plus" class="h-3.5 w-3.5" />
                        Daftarkan Santri Baru
                    </a>
                @else
                    <span class="badge bg-red-100 text-red-700">Pendaftaran PSB Ditutup</span>
                @endif
            </div>
        </section>
    @endif

    @unless ($servicesLocked)
    <section id="keuangan" class="mt-8 grid gap-6 lg:grid-cols-[1.15fr_1fr]" aria-labelledby="wallet-heading">
        <div class="rounded-2xl border border-pine-100 bg-white p-6">
            <span class="eyebrow">
                <x-icon name="wallet" class="h-3.5 w-3.5" />
                E-Wallet Santri
            </span>

            <div class="mt-5 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm text-pine-900/55">Sisa saldo Anda</p>
                    <p class="mt-1 text-4xl font-semibold tracking-tight text-pine-950">
                        <x-rupiah :value="$wallet->saldo" />
                    </p>
                </div>
                <span class="badge bg-pine-50 text-pine-700">
                    <x-icon name="shield-check" class="h-3.5 w-3.5" />
                    {{ $user->name }}
                </span>
            </div>

            <div class="mt-5 rounded-2xl border border-pine-100 bg-pine-50/60 p-4">
                <div data-topup-method-panel="Transfer Bank" @class(['hidden' => in_array(old('metode_pembayaran'), ['QRIS', 'Tunai ke Kantor'], true)])>
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/50">Rekening tujuan transfer</p>
                            <p class="mt-1 text-sm font-semibold text-pine-950">{{ config('pesantren.payment.bank') }}</p>
                            <p class="mt-0.5 font-mono text-lg font-semibold tracking-wide text-pine-900">{{ config('pesantren.payment.account_number') }}</p>
                            <p class="mt-0.5 text-xs text-pine-900/55">a.n. {{ config('pesantren.payment.account_holder') }}</p>
                        </div>

                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-full border border-pine-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-pine-800 transition hover:bg-pine-50"
                            data-copy-account="{{ config('pesantren.payment.account_number') }}"
                        >
                            <x-icon name="copy" class="h-3.5 w-3.5" />
                            <span data-copy-label aria-live="polite">Salin No. Rekening</span>
                        </button>
                    </div>
                </div>

                <div data-topup-method-panel="QRIS" @class(['hidden' => old('metode_pembayaran') !== 'QRIS'])>
                    <div class="flex flex-col items-center gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            <img
                                src="{{ asset(config('pesantren.payment.qris_image')) }}"
                                alt="QRIS Resmi {{ config('pesantren.payment.account_holder') }}"
                                class="h-24 w-24 shrink-0 rounded-xl border border-pine-200 bg-white object-contain p-1.5 shadow-sm"
                            >
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/50">Scan QRIS Resmi Pesantren</p>
                                <p class="mt-1 text-sm font-semibold text-pine-950">{{ config('pesantren.payment.account_holder') }}</p>
                                <p class="mt-1 text-xs leading-relaxed text-pine-900/60">Pindai kode QRIS untuk melakukan pembayaran top-up, lalu unggah bukti transaksi.</p>
                            </div>
                        </div>

                        <a
                            href="{{ asset(config('pesantren.payment.qris_image')) }}"
                            download="QRIS-Pesantren-Al-Hamdan.png"
                            class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-pine-200 bg-white px-3.5 py-2 text-[11px] font-semibold text-pine-800 transition hover:bg-pine-50"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <path d="M12 4v11m0 0-4-4m4 4 4-4" />
                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" />
                            </svg>
                            Unduh Gambar QRIS
                        </a>
                    </div>
                </div>

                <div data-topup-method-panel="Tunai ke Kantor" @class(['hidden' => old('metode_pembayaran') !== 'Tunai ke Kantor'])>
                    <div class="flex items-start gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white text-pine-700 shadow-sm">
                            <x-icon name="building" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/50">Pembayaran tunai di kantor bendahara</p>
                            <p class="mt-1 text-sm font-semibold text-pine-950">Kantor Bendahara {{ config('pesantren.name') }}</p>
                            <p class="mt-1 text-xs leading-relaxed text-pine-900/60">
                                Serahkan dana top-up secara langsung kepada petugas bendahara ({{ config('pesantren.hours') }}), lalu unggah foto kwitansi resmi pada kolom Bukti Transfer di bawah ini.
                            </p>
                        </div>
                    </div>
                </div>

                <p class="mt-3 flex items-start gap-2 border-t border-pine-100 pt-3 text-xs leading-relaxed text-pine-900/55">
                    <x-icon name="shield-check" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                    {{ config('pesantren.payment.note') }}
                </p>
            </div>

            <form method="POST" action="{{ route('parent.wallet.topup') }}" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf

                <x-form-input
                    name="nominal"
                    label="Request Top-Up Saldo"
                    type="number"
                    min="10000"
                    max="10000000"
                    step="1000"
                    inputmode="numeric"
                    placeholder="Contoh: 250000"
                    required
                />

                <x-form-select
                    name="metode_pembayaran"
                    label="Metode Pembayaran"
                    :options="collect(config('pesantren.payment.methods'))->mapWithKeys(fn ($method) => [$method => $method])->all()"
                    placeholder="Pilih metode pembayaran"
                    required
                />

                <div class="sm:col-span-2">
                    <x-form-file
                        name="bukti_transfer"
                        label="Bukti Transfer"
                        accept=".jpg,.jpeg,.png,.pdf"
                        hint="Format JPG, PNG, atau PDF, maksimal 2 MB."
                        required
                    />

                    <div data-proof-preview class="mt-3 hidden overflow-hidden rounded-xl border border-pine-100 bg-white">
                        <img data-proof-image alt="Pratinjau bukti transfer" class="mx-auto hidden max-h-56 w-auto object-contain">
                        <p class="flex items-center gap-1.5 border-t border-pine-100 px-3 py-2 text-xs font-medium text-pine-900/70">
                            <x-icon name="file-text" class="h-3.5 w-3.5 shrink-0" />
                            <span data-proof-name class="truncate"></span>
                        </p>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-full sm:col-span-2">
                    Request Top-Up
                    <x-icon name="plus" class="h-4 w-4" />
                </button>
            </form>

            <p class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-pine-900/50">
                <x-icon name="clock" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                Minimal top up Rp 10.000. Saldo bertambah setelah admin menyetujui pengajuan.
            </p>
        </div>

        <aside class="relative overflow-hidden rounded-2xl bg-pine-900 p-6 text-white" aria-labelledby="topup-history-heading">
            <div class="pattern-dots pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>

            <div class="relative">
                <h2 id="topup-history-heading" class="text-lg font-semibold tracking-tight">Pengajuan top up</h2>
                <p class="mt-1 text-sm text-pine-100/65">Riwayat lima pengajuan terakhir Anda.</p>

                <ul class="mt-5 space-y-2.5">
                    @forelse ($topUps as $topUp)
                        <li class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3">
                            <div>
                                <p class="text-sm font-semibold">
                                    <x-rupiah :value="$topUp->nominal" />
                                </p>
                                <p class="mt-0.5 text-xs text-pine-100/55">
                                    {{ $topUp->created_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                </p>
                                @if ($topUp->metode_pembayaran)
                                    <p class="mt-0.5 text-[11px] text-pine-100/45">{{ $topUp->metode_pembayaran }}</p>
                                @endif
                            </div>
                            <div class="flex flex-col items-end gap-1.5">
                                <span @class([
                                    'badge',
                                    'bg-white/10 text-sand-500' => $topUp->status->value === 'pending',
                                    'bg-pine-100/10 text-pine-100' => $topUp->status->value === 'success',
                                    'bg-red-500/15 text-red-200' => $topUp->status->value === 'failed',
                                ])>
                                    {{ $topUp->status->label() }}
                                </span>
                                @if ($topUp->bukti_transfer)
                                    <a
                                        href="{{ Storage::disk('public')->url($topUp->bukti_transfer) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1 text-[11px] font-semibold text-pine-100/70 underline-offset-2 transition hover:text-white hover:underline"
                                    >
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                        Lihat bukti
                                    </a>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="rounded-xl border border-dashed border-white/15 px-4 py-6 text-center text-xs text-pine-100/55">
                            Belum ada pengajuan top up.
                        </li>
                    @endforelse
                </ul>

                <p class="mt-4 flex items-start gap-2 border-t border-white/10 pt-4 text-xs leading-relaxed text-pine-100/55">
                    <x-icon name="clock" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                    Pengajuan diproses admin pada jam kerja pesantren.
                </p>
            </div>
        </aside>
    </section>

    <section id="tagihan-spp" class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="tagihan-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="tagihan-heading" class="text-lg font-semibold tracking-tight text-pine-950">Tagihan SPP</h2>
                <p class="mt-1 text-sm text-pine-900/55">Tagihan SPP seluruh anak Anda, dibayar langsung dari saldo E-Wallet.</p>
            </div>
            <span class="badge bg-pine-50 text-pine-700">
                <x-icon name="receipt" class="h-3.5 w-3.5" />
                {{ $tagihans->count() }} tagihan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead>
                    <tr class="border-b border-pine-100 bg-pine-50/60 text-[11px] font-semibold uppercase tracking-[0.1em] text-pine-900/50">
                        <th scope="col" class="px-6 py-3">Santri</th>
                        <th scope="col" class="px-6 py-3">Periode</th>
                        <th scope="col" class="px-6 py-3">Nominal</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pine-100">
                    @forelse ($tagihans as $tagihan)
                        <tr class="transition hover:bg-pine-50/40">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-pine-950">{{ $tagihan->santri->nama_lengkap }}</p>
                                <p class="mt-0.5 font-mono text-xs text-pine-900/50">{{ $tagihan->santri->nisn }}</p>
                            </td>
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
                            <td class="px-6 py-4 text-right">
                                @if ($tagihan->isLunas())
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-pine-700">
                                        <x-icon name="check" class="h-3.5 w-3.5" />
                                        Sudah dibayar
                                    </span>
                                @else
                                    <form
                                        method="POST"
                                        action="{{ route('parent.tagihan.bayar', $tagihan) }}"
                                        class="inline-flex"
                                        onsubmit="return confirm('Bayar tagihan {{ $tagihan->periodeLabel() }} menggunakan saldo E-Wallet?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-pine-700 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-pine-800">
                                            <x-icon name="wallet" class="h-3.5 w-3.5" />
                                            Bayar pakai Saldo
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-pine-50 text-pine-700">
                                    <x-icon name="receipt" class="h-6 w-6" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-pine-950">Belum ada tagihan SPP</p>
                                <p class="mt-1 text-xs text-pine-900/50">Tagihan yang diterbitkan admin akan muncul di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="flex items-start gap-2 border-t border-pine-100 px-6 py-4 text-xs leading-relaxed text-pine-900/50">
            <x-icon name="shield-check" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
            Pembayaran memotong saldo E-Wallet secara langsung dan tercatat otomatis pada riwayat transaksi.
        </p>
    </section>

    <section id="koperasi" class="mt-8" aria-labelledby="koperasi-heading">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <span class="eyebrow">
                    <x-icon name="shopping-bag" class="h-3.5 w-3.5" />
                    Koperasi Pondok
                </span>
                <h2 id="koperasi-heading" class="mt-3 text-xl font-semibold tracking-tight text-pine-950">Belanja kebutuhan santri</h2>
                <p class="mt-1 text-sm text-pine-900/55">Pembelian langsung dibayar dari saldo E-Wallet Anda.</p>
            </div>
            <span class="badge bg-pine-50 text-pine-700">
                <x-icon name="store" class="h-3.5 w-3.5" />
                {{ $products->count() }} produk tersedia
            </span>
        </div>

        @if ($products->isEmpty())
            <div class="mt-6 rounded-2xl border border-dashed border-pine-200 bg-white px-6 py-12 text-center">
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-pine-50 text-pine-700">
                    <x-icon name="shopping-bag" class="h-6 w-6" />
                </span>
                <p class="mt-3 text-sm font-semibold text-pine-950">Belum ada produk</p>
                <p class="mt-1 text-xs text-pine-900/50">Katalog koperasi akan tampil di sini setelah admin menambahkan produk.</p>
            </div>
        @else
            <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($products as $product)
                    <article class="flex flex-col rounded-2xl border border-pine-100 bg-white p-5 shadow-[0_18px_40px_-36px_rgba(6,37,26,0.6)]">
                        <div class="flex items-start justify-between gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-pine-50 text-pine-700">
                                <x-icon name="shopping-bag" class="h-5 w-5" />
                            </span>
                            <span class="badge bg-pine-50 text-pine-700">Stok {{ $product->stok }}</span>
                        </div>

                        <h3 class="mt-4 text-base font-semibold tracking-tight text-pine-950">{{ $product->nama_produk }}</h3>
                        <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-pine-900/55">{{ $product->deskripsi }}</p>

                        <p class="mt-3 text-lg font-semibold text-pine-950">
                            <x-rupiah :value="$product->harga" />
                        </p>

                        <form
                            method="POST"
                            action="{{ route('parent.koperasi.beli', $product) }}"
                            class="mt-auto flex items-end gap-2 pt-4"
                            onsubmit="return confirm('Beli produk ini menggunakan saldo E-Wallet?')"
                        >
                            @csrf

                            <div class="w-20">
                                <label for="jumlah-{{ $product->id }}" class="mb-1 block text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/50">Jumlah</label>
                                <input
                                    id="jumlah-{{ $product->id }}"
                                    name="jumlah"
                                    type="number"
                                    min="1"
                                    max="{{ min(99, $product->stok) }}"
                                    value="{{ old('jumlah', 1) }}"
                                    required
                                    class="w-full rounded-xl border border-pine-200 bg-white px-3 py-2.5 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                                >
                            </div>

                            <button type="submit" class="btn btn-primary flex-1 justify-center">
                                <x-icon name="cart" class="h-4 w-4" />
                                Beli
                            </button>
                        </form>
                    </article>
                @endforeach
            </div>
        @endif

        @if ($activeOrders->isNotEmpty())
            <div class="mt-6 rounded-2xl border border-pine-200 bg-pine-50/50 p-6" aria-labelledby="progres-pesanan-heading">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 id="progres-pesanan-heading" class="text-lg font-semibold tracking-tight text-pine-950">Progres Pesanan Aktif</h3>
                        <p class="mt-0.5 text-sm text-pine-900/60">Pantau status pesanan koperasi Anda yang sedang diproses secara langsung.</p>
                    </div>
                    <span class="badge bg-pine-100 text-pine-800">{{ $activeOrders->count() }} aktif</span>
                </div>

                <div class="mt-4 grid gap-4 lg:grid-cols-2">
                    @foreach ($activeOrders as $activeOrder)
                        <article class="rounded-2xl border border-pine-100 bg-white p-4 shadow-sm">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div>
                                    <p class="font-mono text-xs font-bold text-pine-950">{{ $activeOrder->kodePesanan() }}</p>
                                    <p class="mt-0.5 text-xs text-pine-900/55">
                                        {{ $activeOrder->pengambilanLabel() }} · <x-rupiah :value="$activeOrder->total_harga" />
                                    </p>
                                </div>
                                <span class="badge bg-sand-100 text-sand-600">{{ $activeOrder->shippingStatusLabel() }}</span>
                            </div>

                            <p class="mt-2 text-xs text-pine-900/75">
                                {{ $activeOrder->items->map(fn ($item) => ($item->product?->nama_produk ?? 'Produk').' x'.$item->jumlah)->implode(', ') }}
                            </p>

                            <ol class="mt-3 grid grid-cols-4 gap-1.5 text-[10px]">
                                @foreach ($activeOrder->trackingTimeline() as $step)
                                    <li @class([
                                        'rounded-lg border px-2 py-1.5 text-center font-semibold',
                                        'border-pine-600 bg-pine-50 text-pine-900' => $step['current'],
                                        'border-pine-200 bg-pine-100/60 text-pine-800' => $step['completed'] && ! $step['current'],
                                        'border-pine-100 bg-pine-50/30 text-pine-900/40' => ! $step['completed'],
                                    ])>
                                        {{ $step['label'] }}
                                    </li>
                                @endforeach
                            </ol>

                            @if ($activeOrder->catatan_admin)
                                <p class="mt-2.5 text-xs italic text-pine-900/70">Catatan admin: "{{ $activeOrder->catatan_admin }}"</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="pesanan-saya-heading">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
                <div>
                    <h3 id="pesanan-saya-heading" class="text-lg font-semibold tracking-tight text-pine-950">Pesanan saya</h3>
                    <p class="mt-1 text-sm text-pine-900/55">Lima pesanan koperasi terakhir beserta statusnya.</p>
                </div>
                <span class="badge bg-pine-50 text-pine-700">
                    <x-icon name="package" class="h-3.5 w-3.5" />
                    {{ $orders->count() }} pesanan
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-pine-100 bg-pine-50/60 text-[11px] font-semibold uppercase tracking-[0.1em] text-pine-900/50">
                            <th scope="col" class="px-6 py-3">Pesanan</th>
                            <th scope="col" class="px-6 py-3">Item</th>
                            <th scope="col" class="px-6 py-3">Total</th>
                            <th scope="col" class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pine-100">
                        @forelse ($orders as $order)
                            <tr class="transition hover:bg-pine-50/40">
                                <td class="px-6 py-4">
                                    <p class="font-mono text-xs font-semibold text-pine-900/70">{{ $order->kodePesanan() }}</p>
                                    <p class="mt-0.5 text-[11px] text-pine-900/45">
                                        {{ $order->created_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                    </p>
                                </td>
                                <td class="px-6 py-4 text-pine-900/70">
                                    {{ $order->items->map(fn ($item) => ($item->product?->nama_produk ?? 'Produk').' x'.$item->jumlah)->implode(', ') }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-pine-950">
                                    <x-rupiah :value="$order->total_harga" />
                                </td>
                                <td class="px-6 py-4">
                                    <span @class([
                                        'badge',
                                        'bg-sand-100 text-sand-600' => $order->status->value === 'pending',
                                        'bg-pine-50 text-pine-700' => $order->status->value === 'diproses',
                                        'bg-pine-100 text-pine-800' => $order->status->value === 'selesai',
                                        'bg-red-100 text-red-700' => $order->status->value === 'dibatalkan',
                                    ])>
                                        {{ $order->status->label() }}
                                    </span>
                                    <p class="mt-1 text-[11px] font-medium text-pine-900/65">{{ $order->shippingStatusLabel() }}</p>
                                    @if ($order->catatan_admin)
                                        <p class="mt-0.5 text-[11px] italic text-red-700/80">"{{ $order->catatan_admin }}"</p>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-xs text-pine-900/50">
                                    Belum ada pesanan koperasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="flex items-start gap-2 border-t border-pine-100 px-6 py-4 text-xs leading-relaxed text-pine-900/50">
                <x-icon name="shield-check" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                Pembelian memotong saldo E-Wallet secara langsung. Pesanan yang dibatalkan admin akan mengembalikan saldo Anda.
            </p>
        </div>
    </section>

    <section id="donasi" class="mt-8" aria-labelledby="donasi-heading">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <span class="eyebrow">
                    <x-icon name="heart" class="h-3.5 w-3.5" />
                    Portal Donasi
                </span>
                <h2 id="donasi-heading" class="mt-3 text-xl font-semibold tracking-tight text-pine-950">Salurkan kebaikan</h2>
                <p class="mt-1 text-sm text-pine-900/55">Donasi dipotong langsung dari saldo E-Wallet dan tercatat pada riwayat transaksi Anda.</p>
            </div>
            <span class="badge bg-pine-50 text-pine-700">
                <x-icon name="heart" class="h-3.5 w-3.5" />
                {{ $campaigns->count() }} campaign aktif
            </span>
        </div>

        @if ($campaigns->isEmpty())
            <div class="mt-6 rounded-2xl border border-dashed border-pine-200 bg-white px-6 py-12 text-center">
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-pine-50 text-pine-700">
                    <x-icon name="heart" class="h-6 w-6" />
                </span>
                <p class="mt-3 text-sm font-semibold text-pine-950">Belum ada campaign donasi</p>
                <p class="mt-1 text-xs text-pine-900/50">Campaign yang dibuka admin akan tampil di sini.</p>
            </div>
        @else
            <div class="mt-6 grid gap-4 lg:grid-cols-2">
                @foreach ($campaigns as $campaign)
                    <article class="flex flex-col rounded-2xl border border-pine-100 bg-white p-5 shadow-[0_18px_40px_-36px_rgba(6,37,26,0.6)]">
                        @if ($campaign->gambarUrl())
                            <div class="-mx-5 -mt-5 mb-4 aspect-[16/10] overflow-hidden rounded-t-2xl border-b border-pine-100 bg-pine-50">
                                <img
                                    src="{{ $campaign->gambarUrl() }}"
                                    alt="{{ $campaign->judul }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover"
                                >
                            </div>
                        @endif
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="grid h-10 w-10 place-items-center rounded-xl bg-pine-50 text-pine-700">
                                    <x-icon :name="$campaign->ikon" class="h-5 w-5" />
                                </span>
                                <span class="badge bg-pine-50 text-pine-700">{{ $campaign->kategori }}</span>
                                @if ($campaign->isTargetReached())
    <span class="badge bg-emerald-600 text-white">
        <x-icon name="check" class="h-3 w-3" />
        Tercapai
    </span>
@endif
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-sand-100 px-3 py-1 text-[11px] font-semibold text-sand-600">
                                <x-icon name="clock" class="h-3.5 w-3.5" />
                                {{ $campaign->daysLeft() }} hari lagi
                            </span>
                        </div>

                        <h3 class="mt-4 text-base font-semibold tracking-tight text-pine-950">{{ $campaign->judul }}</h3>
                        <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-pine-900/55">{{ $campaign->deskripsi }}</p>

                        <div class="mt-4">
                            <div class="flex items-end justify-between gap-4">
                                <p class="text-base font-semibold text-pine-950">
                                    <x-rupiah :value="$campaign->terkumpul" />
                                </p>
                                <p class="text-sm font-semibold text-pine-700">{{ $campaign->progressPercentage() }}%</p>
                            </div>
                            <div
                                class="progress-track mt-2"
                                role="progressbar"
                                aria-label="Progress donasi {{ $campaign->judul }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                aria-valuenow="{{ $campaign->progressPercentage() }}"
                            >
                                <span class="progress-fill" style="--progress: {{ $campaign->progressPercentage() }}%"></span>
                            </div>
                          <p class="mt-2 text-[11px] text-pine-900/50">
                                Terkumpul dari target <x-rupiah :value="$campaign->target_dana" />
                            </p>
                            @if ($campaign->isTargetReached())
                                <p class="mt-2 rounded-lg border border-emerald-200 bg-emerald-50/80 px-2.5 py-1.5 text-[11px] leading-relaxed text-emerald-900">
                                    Target awal tercapai &mdash; kelebihan donasi dialokasikan untuk kebutuhan pendukung atau program serupa.
                                </p>
                            @endif
                        </div>

                        <p class="mt-3 inline-flex items-center gap-2 text-xs font-medium text-pine-900/60">
                            <x-icon name="users" class="h-4 w-4 text-pine-600" />
                            {{ number_format($campaign->donors_count, 0, ',', '.') }} donatur
                        </p>

                        <form
                            method="POST"
                            action="{{ route('parent.donasi.store', $campaign) }}"
                            class="mt-auto flex items-end gap-2 border-t border-pine-100 pt-4"
                            onsubmit="return confirm('Salurkan donasi ini menggunakan saldo E-Wallet?')"
                        >
                            @csrf

                            <div class="flex-1">
                                <label for="nominal-{{ $campaign->id }}" class="mb-1 block text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/50">Nominal donasi</label>
                                <input
                                    id="nominal-{{ $campaign->id }}"
                                    name="nominal"
                                    type="number"
                                    min="10000"
                                    max="100000000"
                                    step="1000"
                                    value="{{ old('nominal', 50000) }}"
                                    inputmode="numeric"
                                    required
                                    class="w-full rounded-xl border border-pine-200 bg-white px-3 py-2.5 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                                >
                            </div>

                            <button type="submit" class="btn btn-primary justify-center">
                                <x-icon name="heart" class="h-4 w-4" />
                                Donasi
                            </button>
                        </form>
                    </article>
                @endforeach
            </div>
        @endif

        <div class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="donasi-saya-heading">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
                <div>
                    <h3 id="donasi-saya-heading" class="text-lg font-semibold tracking-tight text-pine-950">Donasi saya</h3>
                    <p class="mt-1 text-sm text-pine-900/55">Lima donasi terakhir beserta statusnya.</p>
                </div>
                <span class="badge bg-pine-50 text-pine-700">
                    <x-icon name="heart" class="h-3.5 w-3.5" />
                    {{ $donations->count() }} donasi
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-pine-100 bg-pine-50/60 text-[11px] font-semibold uppercase tracking-[0.1em] text-pine-900/50">
                            <th scope="col" class="px-6 py-3">Campaign</th>
                            <th scope="col" class="px-6 py-3">Tanggal</th>
                            <th scope="col" class="px-6 py-3">Nominal</th>
                            <th scope="col" class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pine-100">
                        @forelse ($donations as $donation)
                            <tr class="transition hover:bg-pine-50/40">
                                <td class="px-6 py-4 font-semibold text-pine-950">
                                    {{ $donation->campaign?->judul ?? 'Campaign dihapus' }}
                                </td>
                                <td class="px-6 py-4 text-pine-900/70">
                                    {{ $donation->created_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                </td>
                                <td class="px-6 py-4 font-semibold text-pine-950">
                                    <x-rupiah :value="$donation->nominal" />
                                </td>
                                <td class="px-6 py-4">
                                    <span @class([
                                        'badge',
                                        'bg-sand-100 text-sand-600' => $donation->status->value === 'pending',
                                        'bg-pine-100 text-pine-800' => $donation->status->value === 'success',
                                    ])>
                                        {{ $donation->status->label() }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-xs text-pine-900/50">
                                    Belum ada donasi. Pilih campaign di atas untuk mulai menyalurkan kebaikan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="flex items-start gap-2 border-t border-pine-100 px-6 py-4 text-xs leading-relaxed text-pine-900/50">
                <x-icon name="shield-check" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                Setiap donasi dicatat pada transaksi E-Wallet dan laporan penyaluran dilaporkan secara berkala.
            </p>
        </div>
    </section>
    @endunless

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="riwayat-psb-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="riwayat-psb-heading" class="text-lg font-semibold tracking-tight text-pine-950">Riwayat pendaftaran anak</h2>
                <p class="mt-1 text-sm text-pine-900/55">Semua pendaftaran yang Anda kirim beserta status kelulusannya.</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="badge bg-pine-50 text-pine-700">
                    <x-icon name="users" class="h-3.5 w-3.5" />
                    {{ $santris->count() }} pendaftaran
                </span>
                @if ($psb->is_open)
                    <a href="{{ route('psb.index') }}" class="btn btn-primary px-4 py-2.5 text-xs">
                        <x-icon name="plus" class="h-3.5 w-3.5" />
                        Daftarkan Santri Baru
                    </a>
                @else
                    <span class="badge bg-red-100 text-red-700">Pendaftaran PSB Ditutup</span>
                @endif
            </div>
        </div>

        @unless ($psb->is_open)
            <div class="border-b border-pine-100 bg-red-50/70 px-6 py-3 text-xs font-medium text-red-700">
                Pendaftaran Santri Baru ({{ $psb->jadwal_judul }} · {{ $psb->periode }}) saat ini sedang ditutup oleh panitia pesantren.
            </div>
        @endunless

        <div class="overflow-x-auto">
            <table class="w-full min-w-[960px] text-left text-sm">
                <thead>
                    <tr class="border-b border-pine-100 bg-pine-50/60 text-[11px] font-semibold uppercase tracking-[0.1em] text-pine-900/50">
                        <th scope="col" class="px-6 py-3">Nama Santri</th>
                        <th scope="col" class="px-6 py-3">NISN</th>
                        <th scope="col" class="px-6 py-3">Jenjang</th>
                        <th scope="col" class="px-6 py-3">Jenis Kelamin</th>
                        <th scope="col" class="px-6 py-3">Tanggal Lahir</th>
                        <th scope="col" class="px-6 py-3">Berkas</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3">Terdaftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pine-100">
                    @forelse ($santris as $santri)
                        @php($berkasTerunggah = collect(['pas_foto', 'kartu_keluarga', 'akta_kelahiran'])->filter(fn (string $kolom): bool => filled($santri->{$kolom}))->count())
                        <tr class="transition hover:bg-pine-50/40">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="grid h-9 w-9 place-items-center rounded-full bg-pine-100 text-xs font-bold text-pine-800" aria-hidden="true">
                                        {{ mb_substr($santri->nama_lengkap, 0, 1) }}
                                    </span>
                                    <span class="font-semibold text-pine-950">{{ $santri->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-pine-900/70">{{ $santri->nisn }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-pine-900/70">{{ $santri->jenjang_tujuan ?? '—' }}</td>
                            <td class="px-6 py-4 text-pine-900/70">{{ $santri->jenis_kelamin->label() }}</td>
                            <td class="px-6 py-4 text-pine-900/70">{{ $santri->tanggal_lahir->locale('id')->translatedFormat('d M Y') }}</td>
                            <td class="px-6 py-4">
                                @if ($berkasTerunggah === 3)
                                    <span class="badge bg-pine-100 text-pine-800">
                                        <x-icon name="check" class="h-3.5 w-3.5" />
                                        Lengkap
                                    </span>
                                @else
                                    <span class="badge bg-sand-100 text-sand-600">{{ $berkasTerunggah }}/3 berkas</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span @class([
                                    'badge',
                                    'bg-sand-100 text-sand-600' => $santri->status_pendaftaran->value === 'pending',
                                    'bg-pine-100 text-pine-800' => $santri->status_pendaftaran->value === 'diterima',
                                    'bg-red-100 text-red-700' => $santri->status_pendaftaran->value === 'ditolak',
                                ])>
                                    {{ $santri->status_pendaftaran->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-pine-900/50">{{ $santri->created_at->locale('id')->translatedFormat('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-pine-50 text-pine-700">
                                    <x-icon name="graduation-cap" class="h-6 w-6" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-pine-950">Belum ada pendaftaran</p>
                                <p class="mt-1 text-xs text-pine-900/50">Klik tombol Daftarkan Santri Baru untuk mengirim pendaftaran.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white p-6" aria-labelledby="pengumuman-heading">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 id="pengumuman-heading" class="text-lg font-semibold tracking-tight text-pine-950">Pengumuman pesantren</h2>
                <p class="mt-1 text-sm text-pine-900/55">Informasi terbaru untuk wali santri.</p>
            </div>
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-pine-50 text-pine-700">
                <x-icon name="megaphone" class="h-5 w-5" />
            </span>
        </div>

        <div class="mt-5 grid gap-4 md:grid-cols-2">
            @foreach ($announcements as $announcement)
                <article class="rounded-xl border border-pine-100 bg-pine-50/50 p-5">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-sm font-semibold text-pine-950">{{ $announcement['title'] }}</h3>
                        <span class="shrink-0 text-[11px] font-medium text-pine-900/45">{{ $announcement['date'] }}</span>
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-pine-900/60">{{ $announcement['body'] }}</p>
                </article>
            @endforeach
        </div>

       <a href="{{ route('landing') }}#kontak" class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-pine-700 transition hover:text-pine-900">
            Hubungi pengurus pesantren
            <x-icon name="arrow-right" class="h-4 w-4" />
        </a>
    </section>

    <section id="kalender" class="mt-6 scroll-mt-24" aria-labelledby="kalender-heading">
        <h2 id="kalender-heading" class="mb-4 text-xl font-semibold tracking-tight text-pine-950">Kalender Akademik</h2>
        @include('partials.kalender.grid', [
            'calendarId' => 'wali-academic-calendar',
            'calendarSetting' => $calendarSetting,
            'calendarEvents' => $calendarEvents,
            'kategoriOptions' => $calendarKategoriOptions,
        ])
    </section>
    <script>
        (() => {
            const copyButton = document.querySelector('[data-copy-account]');

            if (copyButton) {
                const copyLabel = copyButton.querySelector('[data-copy-label]');
                const defaultLabel = copyLabel.textContent;

                copyButton.addEventListener('click', async () => {
                    try {
                        await navigator.clipboard.writeText(copyButton.dataset.copyAccount);
                        copyLabel.textContent = 'Tersalin!';
                    } catch (error) {
                        copyLabel.textContent = 'Gagal menyalin';
                    }

                    window.setTimeout(() => {
                        copyLabel.textContent = defaultLabel;
                    }, 2000);
                });
            }

            const topUpSelect = document.querySelector('#keuangan select[name="metode_pembayaran"]');
            const topUpPanels = document.querySelectorAll('#keuangan [data-topup-method-panel]');

            if (topUpSelect && topUpPanels.length > 0) {
                const syncTopUpPanels = () => {
                    const selected = topUpSelect.value;
                    const activeMethod = selected === 'QRIS' || selected === 'Tunai ke Kantor'
                        ? selected
                        : 'Transfer Bank';

                    topUpPanels.forEach((panel) => {
                        panel.classList.toggle('hidden', panel.dataset.topupMethodPanel !== activeMethod);
                    });
                };

                syncTopUpPanels();
                topUpSelect.addEventListener('change', syncTopUpPanels);
            }

            const proofInput = document.querySelector('#bukti_transfer');
            const proofPreview = document.querySelector('[data-proof-preview]');

            if (proofInput && proofPreview) {
                const proofImage = proofPreview.querySelector('[data-proof-image]');
                const proofName = proofPreview.querySelector('[data-proof-name]');
                let objectUrl = null;

                proofInput.addEventListener('change', () => {
                    const file = proofInput.files && proofInput.files[0];

                    if (objectUrl) {
                        URL.revokeObjectURL(objectUrl);
                        objectUrl = null;
                    }

                    if (!file) {
                        proofPreview.classList.add('hidden');
                        proofImage.classList.add('hidden');
                        proofName.textContent = '';

                        return;
                    }

                    proofName.textContent = file.name;
                    proofPreview.classList.remove('hidden');

                    if (file.type.startsWith('image/')) {
                        objectUrl = URL.createObjectURL(file);
                        proofImage.src = objectUrl;
                        proofImage.classList.remove('hidden');
                    } else {
                        proofImage.removeAttribute('src');
                        proofImage.classList.add('hidden');
                    }
                });
            }
        })();
    </script>
</x-layouts.dashboard>
