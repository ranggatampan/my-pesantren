@use('Illuminate\Support\Facades\Storage')

<x-layouts.dashboard
    title="E-Wallet & SPP"
    subtitle="Kelola saldo E-Wallet, ajukan top up, dan lunasi tagihan SPP santri."
    :hide-header="true"
>
    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="status">
            <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-700" />
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
            <p class="flex items-center gap-2 font-semibold">
                <x-icon name="alert-circle" class="h-4 w-4 shrink-0" />
                Periksa kembali data yang dimasukkan:
            </p>
            <ul class="mt-1.5 list-disc space-y-1 pl-6 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($servicesLocked)
        <div class="mb-5 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-900">
            <p class="font-semibold">Layanan E-Wallet &amp; SPP belum aktif.</p>
            <p class="mt-1 text-xs text-amber-900/80">
                Pendaftaran santri Anda masih menunggu verifikasi admin. Fitur top up dan bayar SPP aktif otomatis setelah disetujui.
            </p>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-12 lg:items-start">
        {{-- KOLOM KIRI: Saldo + Rekening + Form Top Up --}}
        <div class="space-y-6 lg:col-span-6">
            {{-- 1. Kartu Saldo E-Wallet --}}
            <section class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="ewallet-saldo-heading">
                <h2 id="ewallet-saldo-heading" class="text-lg font-bold tracking-tight">E Wallet Santri</h2>
                <div class="mt-6 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs text-white/70">Sisa Saldo Anda</p>
                        <p class="mt-1 text-4xl font-bold tracking-tight">
                            Rp {{ number_format((int) $wallet->saldo, 0, ',', '.') }}
                        </p>
                    </div>
                    <span class="rounded-full bg-white/15 px-3.5 py-1 text-xs font-semibold text-white/95">
                        {{ $user->name }}
                    </span>
                </div>
            </section>

                        {{-- 2. Rekening Pesantren (3 Lapis: Dinding Belakang + Kartu + Saku Melengkung) --}}
            <div class="relative pt-10" aria-labelledby="rekening-heading">
                {{-- Lapis 1: Dinding belakang dompet --}}
                <div
                    class="absolute inset-x-0 top-10 h-20 rounded-t-3xl"
                    style="background: linear-gradient(180deg, #0b2d23 0%, #0f3b2e 100%);"
                    aria-hidden="true"
                ></div>

                {{-- Lapis 2: Kartu BSI masuk di dalam dompet --}}
                <div
                    class="pointer-events-none absolute left-1/2 top-0 z-10 h-32 w-[62%] max-w-[290px] -translate-x-1/2 overflow-hidden rounded-t-xl border border-amber-200/50 shadow-[0_8px_20px_rgba(0,0,0,0.4)]"
                    style="background: linear-gradient(135deg, #f7b733 0%, #e08e1b 48%, #bd6408 100%);"
                    aria-hidden="true"
                >
                    <div class="absolute inset-0 opacity-25" style="background: radial-gradient(circle at 60% 100%, #fff6d1 0%, transparent 58%);"></div>
                    <div class="relative flex items-start justify-between px-4 pt-2.5 text-white">
                        <div>
                            <p class="text-[11px] font-semibold tracking-wide drop-shadow-sm">BSI Hasanah Card</p>
                            <svg class="mt-2 h-6 w-8 opacity-85" viewBox="0 0 36 26" fill="none">
                                <rect x="1" y="1" width="34" height="24" rx="4" stroke="#6b3e00" stroke-width="1.5" fill="rgba(255,220,140,0.45)"/>
                                <path d="M1 9h34M1 17h34M12 1v24M24 1v24" stroke="#6b3e00" stroke-width="1.2"/>
                            </svg>
                        </div>
                        <span class="text-lg font-extrabold tracking-tight drop-shadow-sm">BSI</span>
                    </div>
                                        {{-- Bayangan lipatan dompet di bagian bawah kartu (tebal) --}}
                    <div
                        class="pointer-events-none absolute inset-x-0 bottom-0 h-20"
                        style="background: linear-gradient(to top, rgba(4, 18, 13, 0.96) 0%, rgba(4, 18, 13, 0.72) 48%, rgba(4, 18, 13, 0.25) 75%, transparent 100%);"
                        aria-hidden="true"
                    ></div>
                </div>

                {{-- Lapis 3: Saku depan dengan bibir V melengkung + bayangan ke kartu --}}
                <section
                    class="relative z-20 mt-10 rounded-b-3xl px-6 pb-6 pt-10 text-white shadow-xl"
                    style="background: linear-gradient(180deg, #0f3b2e 0%, #09261d 100%); filter: drop-shadow(0 -6px 10px rgba(0,0,0,0.35)); clip-path: polygon(0 0, 50% 24px, 100% 0, 100% 100%, 0 100%);"
                >
                    <h2 id="rekening-heading" class="text-xl font-bold tracking-tight">Rekening Pesantren</h2>

                    <div data-ewallet-panel="Transfer Bank" @class(['mt-4', 'hidden' => in_array(old('metode_pembayaran'), ['QRIS', 'Tunai ke Kantor'], true)])>
                        <div class="flex flex-wrap items-end justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ config('pesantren.payment.bank') }}</p>
                                <p class="mt-1 font-mono text-lg font-bold tracking-wide text-amber-300">
                                    {{ config('pesantren.payment.account_number') }}
                                </p>
                                <p class="mt-0.5 text-xs text-white/75">a.n. {{ config('pesantren.payment.account_holder') }}</p>
                            </div>

                            <button
                                type="button"
                                data-copy-account="{{ config('pesantren.payment.account_number') }}"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3.5 py-2 text-xs font-semibold text-[#0f3b2e] transition hover:bg-emerald-50"
                            >
                                <x-icon name="copy" class="h-3.5 w-3.5" />
                                <span data-copy-label>Salin No. Rekening</span>
                            </button>
                        </div>
                    </div>

                    <div data-ewallet-panel="QRIS" @class(['mt-4', 'hidden' => old('metode_pembayaran') !== 'QRIS'])>
                        <div class="flex flex-wrap items-center gap-4">
                            <img
                                src="{{ asset(config('pesantren.payment.qris_image')) }}"
                                alt="QRIS Resmi {{ config('pesantren.payment.account_holder') }}"
                                class="h-28 w-28 shrink-0 rounded-xl bg-white object-contain p-1.5"
                            >
                            <div class="text-xs text-white/80">
                                <p class="text-sm font-semibold text-white">Scan QRIS Resmi</p>
                                <p class="mt-1">{{ config('pesantren.payment.account_holder') }}</p>
                                <p class="mt-1 text-white/60">Simpan tangkapan layar bukti pembayaran lalu unggah pada form di bawah.</p>
                            </div>
                        </div>
                    </div>

                    <div data-ewallet-panel="Tunai ke Kantor" @class(['mt-4', 'hidden' => old('metode_pembayaran') !== 'Tunai ke Kantor'])>
                        <p class="text-xs leading-relaxed text-white/85">
                            {{ config('pesantren.payment.office_info') }}
                        </p>
                    </div>

                    <p class="mt-4 border-t border-white/15 pt-3 text-[11px] text-white/65">
                        {{ config('pesantren.payment.note') }}
                    </p>
                </section>
            </div>

            {{-- 3. Form Top Up E-Wallet --}}
            <section class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="topup-form-heading">
                <h2 id="topup-form-heading" class="text-lg font-bold tracking-tight">Top Up E Wallet</h2>

                <form
                    method="POST"
                    action="{{ route('parent.wallet.topup') }}"
                    enctype="multipart/form-data"
                    class="mt-4 grid gap-4 sm:grid-cols-12 sm:items-end"
                >
                    @csrf

                    <div class="space-y-4 sm:col-span-8">
                        <div>
                            <label for="nominal" class="mb-1.5 block text-xs font-semibold text-white/85">Mau Top Up Berapa</label>
                            <input
                                id="nominal"
                                name="nominal"
                                type="number"
                                min="10000"
                                step="1000"
                                required
                                value="{{ old('nominal') }}"
                                placeholder="Masukkan nominal (min. 10000)"
                                @disabled($servicesLocked)
                                class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632] disabled:opacity-60"
                            >
                        </div>

                        <div>
                            <label for="metode_pembayaran" class="mb-1.5 block text-xs font-semibold text-white/85">Metode Pembayaran</label>
                            <select
                                id="metode_pembayaran"
                                name="metode_pembayaran"
                                required
                                @disabled($servicesLocked)
                                class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632] disabled:opacity-60"
                            >
                                @foreach (config('pesantren.payment.methods', ['Transfer Bank', 'QRIS', 'Tunai ke Kantor']) as $method)
                                    <option value="{{ $method }}" @selected(old('metode_pembayaran') === $method)>{{ $method }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="sm:col-span-4">
                        <span class="mb-1.5 block text-xs font-semibold text-white/85">Bukti Pembayaran</span>
                        <label
                            for="bukti_transfer"
                            class="flex h-[108px] cursor-pointer flex-col items-center justify-center rounded-xl bg-white px-3 text-center text-[#0f3b2e] transition hover:bg-emerald-50"
                        >
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/>
                                <circle cx="12" cy="13" r="3"/>
                            </svg>
                            <span id="bukti-file-label" class="mt-1.5 line-clamp-1 text-[11px] font-semibold">Pilih foto</span>
                            <input
                                id="bukti_transfer"
                                name="bukti_transfer"
                                type="file"
                                accept="image/*,.pdf"
                                required
                                @disabled($servicesLocked)
                                class="sr-only"
                            >
                        </label>
                    </div>

                    <div class="sm:col-span-12">
                        <button
                            type="submit"
                            @disabled($servicesLocked)
                            class="btn-dash-orange w-full rounded-xl px-5 py-3 text-sm font-semibold text-white disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            Konfirmasi
                        </button>
                    </div>
                </form>
            </section>
        </div>

        {{-- KOLOM KANAN: Pengajuan Top Up + Tagihan SPP --}}
        <div class="space-y-6 lg:col-span-6">
            {{-- 1. Riwayat Pengajuan Top Up --}}
            <section class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="riwayat-topup-heading">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <h2 id="riwayat-topup-heading" class="text-xl font-bold tracking-tight">Pengajuan Top Up</h2>
                        <p class="mt-1 text-xs text-white/65">Pengajuan diproses admin pada jam kerja pesantren.</p>
                    </div>
                    <span class="rounded-full bg-white/15 px-3 py-0.5 text-xs font-semibold text-white">
                        {{ $topUps->count() }} pengajuan
                    </span>
                </div>

                <div class="dash-scroll-light mt-5 space-y-3 pr-1" style="max-height: 460px; overflow-y: auto;">
                    @forelse ($topUps as $trx)
                        @php
                            $statusVal = $trx->status->value ?? (string) $trx->status;
                            $statusLabel = match ($statusVal) {
                                'berhasil', 'approved', 'sukses' => 'Berhasil',
                                'gagal', 'rejected', 'ditolak' => 'Ditolak',
                                default => 'Menunggu',
                            };
                            $statusClass = match ($statusLabel) {
                                'Berhasil' => 'bg-emerald-500 text-white',
                                'Ditolak' => 'bg-red-600 text-white',
                                default => 'bg-[#e58632] text-white',
                            };
                            $buktiUrl = $trx->bukti_transfer ? Storage::disk('public')->url($trx->bukti_transfer) : null;
                        @endphp
                        <div class="flex items-center justify-between gap-4 rounded-2xl bg-white/10 p-4 ring-1 ring-white/10">
                            <div class="min-w-0">
                                <p class="text-base font-bold text-white">
                                    Rp {{ number_format((int) $trx->nominal, 0, ',', '.') }}
                                </p>
                                <p class="mt-0.5 text-[11px] text-white/75">
                                    {{ $trx->created_at?->locale('id')->translatedFormat('d F Y, H:i') }} WIB
                                </p>
                                <p class="mt-0.5 text-[11px] text-white/65">{{ $trx->metode_pembayaran ?? 'Transfer' }}</p>
                            </div>
                            <div class="flex shrink-0 flex-col items-end gap-2">
                                <span class="rounded-full px-3 py-0.5 text-[11px] font-semibold {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                                @if ($buktiUrl)
                                    <a
                                        href="{{ $buktiUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-[11px] font-medium text-white/85 underline-offset-2 hover:text-white hover:underline"
                                    >
                                        Lihat Bukti
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-white/20 bg-white/5 px-6 py-12 text-center">
                            <p class="text-sm font-semibold text-white">Belum ada pengajuan top up.</p>
                            <p class="mt-1 text-xs text-white/60">Riwayat pengajuan top up Anda akan tampil di sini.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- 2. Daftar Tagihan SPP --}}
            <section id="spp" class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="spp-list-heading">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 id="spp-list-heading" class="text-lg font-bold tracking-tight">Tagihan SPP</h2>
                    <span class="rounded-full bg-white/15 px-3 py-0.5 text-xs font-semibold text-white">
                        {{ $tagihans->count() }} tagihan
                    </span>
                </div>

                <div class="dash-scroll-light mt-4 space-y-2.5 pr-1" style="max-height: 280px; overflow-y: auto;">
                    @forelse ($tagihans as $tagihan)
                        @php
                            $isLunas = ($tagihan->status->value ?? $tagihan->status) === 'lunas';
                        @endphp
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white/10 p-3.5 ring-1 ring-white/10">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $tagihan->santri?->nama_lengkap ?? '-' }}</p>
                                <p class="text-[11px] text-white/70">
                                    {{ method_exists($tagihan, 'periodeLabel') ? $tagihan->periodeLabel() : $tagihan->bulan_tahun }}
                                    &middot; Rp {{ number_format((int) $tagihan->nominal, 0, ',', '.') }}
                                </p>
                            </div>

                            @if ($isLunas)
                                <span class="rounded-full bg-emerald-500 px-3 py-1 text-[11px] font-semibold text-white">Lunas</span>
                            @else
                                <form method="POST" action="{{ route('parent.tagihan.bayar', $tagihan) }}" onsubmit="return confirm('Bayar tagihan SPP ini dari saldo E-Wallet?')">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        @disabled($servicesLocked)
                                        class="btn-dash-orange rounded-xl px-4 py-1.5 text-xs font-semibold text-white disabled:opacity-60"
                                    >
                                        Bayar
                                    </button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="py-6 text-center text-xs text-white/65">Belum ada tagihan SPP.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Switch panel Rekening / QRIS / Kantor
            const select = document.getElementById('metode_pembayaran');
            const panels = document.querySelectorAll('[data-ewallet-panel]');
            const syncPanels = () => {
                if (!select) return;
                panels.forEach((p) => {
                    p.classList.toggle('hidden', p.dataset.ewalletPanel !== select.value);
                });
            };
            if (select) {
                select.addEventListener('change', syncPanels);
                syncPanels();
            }

            // Copy No. Rekening
            document.querySelectorAll('[data-copy-account]').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    try {
                        await navigator.clipboard.writeText(btn.dataset.copyAccount);
                        const label = btn.querySelector('[data-copy-label]');
                        if (label) {
                            const prev = label.textContent;
                            label.textContent = 'Tersalin!';
                            setTimeout(() => label.textContent = prev, 1800);
                        }
                    } catch (_) {}
                });
            });

            // Preview nama file bukti transfer
            const fileInput = document.getElementById('bukti_transfer');
            const fileLabel = document.getElementById('bukti-file-label');
            if (fileInput && fileLabel) {
                fileInput.addEventListener('change', () => {
                    fileLabel.textContent = fileInput.files?.[0]?.name || 'Pilih foto';
                });
            }
        });
    </script>
</x-layouts.dashboard>
