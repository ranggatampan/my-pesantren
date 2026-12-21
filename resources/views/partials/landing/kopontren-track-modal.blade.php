<div
    id="kopontren-track-modal"
    class="fixed inset-0 z-[85] hidden items-center justify-center p-4 sm:p-6"
    data-track-modal
    data-track-url="{{ route('kopontren.lacak') }}"
    role="dialog"
    aria-modal="true"
    aria-labelledby="kopontren-track-title"
>
    <div class="absolute inset-0 bg-pine-950/65 backdrop-blur-sm" data-track-close aria-hidden="true"></div>

    <div class="relative z-10 max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-[2rem] bg-white p-6 shadow-2xl sm:p-8">
        <div class="flex items-start justify-between gap-4 border-b border-pine-100 pb-5">
            <div>
                <p class="eyebrow">Lacak Pesanan Kopontren</p>
                <h2 id="kopontren-track-title" class="mt-3 font-serif text-2xl font-semibold tracking-tight text-pine-950">
                    Pantau Progres Pesanan
                </h2>
                <p class="mt-1 text-sm leading-relaxed text-pine-900/60">
                    Masukkan nomor invoice dan nomor WhatsApp yang digunakan saat pemesanan.
                </p>
            </div>

            <button
                type="button"
                class="grid h-10 w-10 shrink-0 place-items-center rounded-full border border-pine-100 bg-white text-pine-700 transition hover:bg-pine-50"
                data-track-close
                aria-label="Tutup modal lacak pesanan"
            >
                <x-icon name="close" class="h-4 w-4" />
            </button>
        </div>

        <form class="mt-5 grid gap-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end" data-track-form>
            <div>
                <label for="track_kode_invoice" class="mb-1.5 block text-xs font-semibold text-pine-900">Nomor Invoice</label>
                <input
                    id="track_kode_invoice"
                    name="kode_invoice"
                    type="text"
                    required
                    placeholder="Contoh: INV-000001"
                    class="w-full rounded-xl border border-pine-200 bg-white px-4 py-2.5 text-sm font-mono text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                >
            </div>

            <div>
                <label for="track_no_hp" class="mb-1.5 block text-xs font-semibold text-pine-900">No. WhatsApp Pemesan</label>
                <input
                    id="track_no_hp"
                    name="no_hp_pemesan"
                    type="tel"
                    required
                    placeholder="Contoh: 081234567890"
                    class="w-full rounded-xl border border-pine-200 bg-white px-4 py-2.5 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                >
            </div>

            <button
                type="submit"
                data-track-submit
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-pine-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-pine-800 disabled:opacity-50"
            >
                <x-icon name="eye" class="h-4 w-4" />
                Lacak
            </button>
        </form>

        <p data-track-error class="mt-4 hidden rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700" role="alert"></p>

        <div data-track-result class="mt-6 hidden space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-pine-100 bg-pine-50/60 p-4">
                <div>
                    <p class="font-mono text-base font-bold text-pine-950" data-track-invoice></p>
                    <p class="mt-0.5 text-xs text-pine-900/60" data-track-meta></p>
                </div>
                <span data-track-status-badge class="badge bg-pine-100 text-pine-800"></span>
            </div>

            <div data-track-note-box class="hidden rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs leading-relaxed text-amber-900">
                <p class="font-semibold">Catatan / Keterangan Admin:</p>
                <p class="mt-1" data-track-note-text></p>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-[0.1em] text-pine-900/55">Timeline Progres Pesanan</h3>
                <ol data-track-timeline class="mt-3 space-y-3"></ol>
            </div>

            <div class="rounded-2xl border border-pine-100 bg-white p-4 text-xs">
                <p class="font-semibold uppercase tracking-[0.08em] text-pine-900/55">Detail Pesanan &amp; Rincian Biaya</p>
                <p class="mt-2 text-pine-900/75" data-track-delivery-info></p>

                <ul data-track-items class="mt-3 space-y-1.5 border-t border-pine-100 pt-3"></ul>

                <div class="mt-3 space-y-1 border-t border-pine-100 pt-3">
                    <div class="flex justify-between text-pine-900/65">
                        <span>Subtotal</span>
                        <span data-track-subtotal></span>
                    </div>
                    <div class="flex justify-between text-pine-900/65">
                        <span>Ongkos Kirim <span data-track-promo class="text-pine-700"></span></span>
                        <span data-track-ongkir></span>
                    </div>
                    <div class="flex justify-between pt-1 text-sm font-bold text-pine-950">
                        <span>Total Tagihan</span>
                        <span data-track-total></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
