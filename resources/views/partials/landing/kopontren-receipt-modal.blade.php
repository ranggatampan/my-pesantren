@php($receipt = session('kopontren_receipt'))

@if (is_array($receipt))
    <div
        id="kopontren-receipt-modal"
        class="fixed inset-0 z-[86] hidden items-center justify-center p-4 sm:p-6"
        data-receipt-modal
        data-open-on-load="true"
        role="dialog"
        aria-modal="true"
        aria-labelledby="kopontren-receipt-title"
    >
        <div class="absolute inset-0 bg-pine-950/65 backdrop-blur-sm" data-receipt-close aria-hidden="true"></div>

        <div class="relative z-10 max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-[2rem] bg-white p-6 shadow-2xl sm:p-8">
            <div class="flex items-start justify-between gap-4 border-b border-pine-100 pb-5">
                <div class="flex items-start gap-3.5">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-pine-100 text-pine-700">
                        <x-icon name="check" class="h-6 w-6" />
                    </span>
                    <div>
                        <p class="eyebrow">Struk Pemesanan Kopontren</p>
                        <h2 id="kopontren-receipt-title" class="mt-2 font-serif text-2xl font-semibold tracking-tight text-pine-950">
                            Pesanan Berhasil Dibuat
                        </h2>
                        <p class="mt-1 text-xs text-pine-900/60">
                            Simpan nomor invoice Anda untuk memantau progres pesanan kapan saja.
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    class="grid h-10 w-10 shrink-0 place-items-center rounded-full border border-pine-100 bg-white text-pine-700 transition hover:bg-pine-50"
                    data-receipt-close
                    aria-label="Tutup struk pesanan"
                >
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>

            <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-pine-200 bg-pine-50/70 p-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/50">Nomor Invoice</p>
                    <p class="mt-0.5 font-mono text-xl font-bold tracking-wide text-pine-950">{{ $receipt['kode_invoice'] }}</p>
                </div>

                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded-full border border-pine-200 bg-white px-3.5 py-2 text-xs font-semibold text-pine-800 transition hover:bg-pine-50"
                    data-copy-text="{{ $receipt['kode_invoice'] }}"
                >
                    <x-icon name="copy" class="h-3.5 w-3.5" />
                    <span data-copy-label aria-live="polite">Salin Kode Invoice</span>
                </button>
            </div>

            <dl class="mt-4 grid gap-3 rounded-2xl border border-pine-100 bg-white p-4 text-xs sm:grid-cols-2">
                <div>
                    <dt class="text-pine-900/50">Pemesan</dt>
                    <dd class="mt-0.5 font-semibold text-pine-950">{{ $receipt['nama_pemesan'] }} ({{ $receipt['tipe_pembeli_label'] }})</dd>
                </div>
                <div>
                    <dt class="text-pine-900/50">No. WhatsApp</dt>
                    <dd class="mt-0.5 font-semibold text-pine-950">{{ $receipt['no_hp_pemesan'] ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-pine-900/50">Pengambilan</dt>
                    <dd class="mt-0.5 font-semibold text-pine-950">{{ $receipt['pengambilan_label'] }}</dd>
                </div>
                <div>
                    <dt class="text-pine-900/50">Pembayaran &amp; Status</dt>
                    <dd class="mt-0.5 font-semibold text-pine-950">{{ $receipt['metode_pembayaran'] }} · <span class="text-pine-700">{{ $receipt['status_label'] }}</span></dd>
                </div>
                @if (! empty($receipt['nama_santri_tujuan']))
                    <div class="sm:col-span-2">
                        <dt class="text-pine-900/50">Santri Tujuan</dt>
                        <dd class="mt-0.5 font-semibold text-pine-950">{{ $receipt['nama_santri_tujuan'] }}</dd>
                    </div>
                @endif
            </dl>

            <div class="mt-4 rounded-2xl border border-pine-100 bg-pine-50/35 p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.08em] text-pine-900/55">Rincian Item</p>
                <ul class="mt-2.5 space-y-2 text-xs">
                    @foreach ($receipt['items'] as $item)
                        <li class="flex items-center justify-between gap-3 text-pine-950">
                            <span>{{ $item['nama'] }} <span class="text-pine-900/55">x{{ $item['jumlah'] }}</span></span>
                            <span class="font-semibold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-3 space-y-1.5 border-t border-pine-100 pt-3 text-xs">
                    <div class="flex items-center justify-between text-pine-900/65">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($receipt['subtotal'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-pine-900/65">
                        <span>Ongkos Kirim</span>
                        <span>Rp {{ number_format($receipt['ongkir'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between pt-1 text-sm font-bold text-pine-950">
                        <span>Total Tagihan</span>
                        <span>Rp {{ number_format($receipt['total_harga'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-5 grid gap-2.5 sm:grid-cols-2">
                <button
                    type="button"
                    data-track-receipt
                    data-invoice="{{ $receipt['kode_invoice'] }}"
                    data-phone="{{ $receipt['no_hp_pemesan'] }}"
                    class="inline-flex items-center justify-center gap-2 rounded-full bg-pine-900 px-5 py-3 text-xs font-semibold text-white transition hover:bg-pine-800"
                >
                    <x-icon name="package" class="h-4 w-4" />
                    Lacak Pesanan Ini
                </button>

                @if (! empty($receipt['whatsapp_admin_url']))
                    <a
                        href="{{ $receipt['whatsapp_admin_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 rounded-full border border-pine-200 bg-white px-5 py-3 text-xs font-semibold text-pine-900 transition hover:bg-pine-50"
                    >
                        <x-icon name="phone" class="h-4 w-4 text-pine-700" />
                        Hubungi Admin via WhatsApp
                    </a>
                @endif
            </div>
        </div>
    </div>
@endif
