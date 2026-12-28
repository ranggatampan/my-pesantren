<div
    id="donasi-modal"
    class="fixed inset-0 z-[80] hidden items-center justify-center p-4 sm:p-6"
    data-donate-modal
    data-open-campaign="{{ old('campaign_id') }}"
    role="dialog"
    aria-modal="true"
    aria-labelledby="donasi-modal-title"
>
    <div class="absolute inset-0 bg-pine-950/60 backdrop-blur-sm" data-donate-close aria-hidden="true"></div>

    <div class="relative z-10 max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-[2rem] bg-white p-6 shadow-2xl sm:p-8">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="eyebrow">Donasi publik</p>
                <h2 id="donasi-modal-title" class="mt-3 font-serif text-2xl font-semibold tracking-tight text-pine-950">
                    Salurkan donasi untuk <span data-donate-campaign-title>campaign pilihan Anda</span>
                </h2>
                <p class="mt-1 text-sm leading-relaxed text-pine-900/60">
                    Isi data berikut, unggah bukti transfer, lalu tunggu verifikasi admin pesantren.
                </p>
            </div>

            <button
                type="button"
                class="grid h-10 w-10 shrink-0 place-items-center rounded-full border border-pine-100 bg-white text-pine-700 transition hover:bg-pine-50"
                data-donate-close
                aria-label="Tutup modal donasi"
            >
                <x-icon name="close" class="h-4 w-4" />
            </button>
        </div>

        <div class="mt-5 rounded-2xl border border-pine-100 bg-pine-50/60 p-4">
            <div data-donate-method-panel="Transfer Bank" @class(['hidden' => old('metode_pembayaran') === 'QRIS'])>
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
                        data-copy-text="{{ config('pesantren.payment.account_number') }}"
                    >
                        <x-icon name="copy" class="h-3.5 w-3.5" />
                        <span data-copy-label aria-live="polite">Salin No. Rekening</span>
                    </button>
                </div>
            </div>

            <div data-donate-method-panel="QRIS" @class(['hidden' => old('metode_pembayaran') !== 'QRIS'])>
                <div class="flex flex-col items-center gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <img
                            src="{{ asset(config('pesantren.payment.qris_image')) }}"
                            alt="QRIS Resmi {{ config('pesantren.payment.account_holder') }}"
                            class="h-28 w-28 shrink-0 rounded-xl border border-pine-200 bg-white object-contain p-1.5 shadow-sm"
                        >
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/50">Scan QRIS Resmi Pesantren</p>
                            <p class="mt-1 text-sm font-semibold text-pine-950">{{ config('pesantren.payment.account_holder') }}</p>
                            <p class="mt-1 text-xs leading-relaxed text-pine-900/60">Pindai kode QRIS melalui aplikasi mobile banking atau e-wallet, lalu unggah bukti pembayaran.</p>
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

            <p class="mt-3 flex items-start gap-2 border-t border-pine-100 pt-3 text-xs leading-relaxed text-pine-900/55">
                <x-icon name="shield-check" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                {{ config('pesantren.payment.public_note') }}
            </p>
            <p class="mt-2 text-[11px] leading-relaxed text-pine-900/55">
                Jika target awal campaign telah tercapai, kelebihan donasi tetap dialokasikan untuk kebutuhan pendukung atau program serupa pesantren.
            </p>
        </div>

        <form method="POST" action="{{ route('donasi.publik.store') }}" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2">
            @csrf

            <input type="hidden" name="campaign_id" value="{{ old('campaign_id') }}" data-donate-campaign-input>

            <div class="sm:col-span-2">
                <x-form-input
                    name="nama_donatur"
                    label="Nama Donatur"
                    maxlength="120"
                    placeholder="Nama lengkap atau nama keluarga"
                />

                <label class="mt-2 flex items-center gap-2 text-xs font-medium text-pine-900/70">
                    <input
                        type="checkbox"
                        name="sembunyikan_nama"
                        value="1"
                        @checked(old('sembunyikan_nama'))
                        class="h-4 w-4 rounded border-pine-300 text-pine-700 focus:ring-pine-500"
                    >
                    Sembunyikan nama (tampil sebagai "Hamba Allah")
                </label>
            </div>

            <x-form-input
                name="no_hp_donatur"
                label="No. WhatsApp (opsional)"
                type="tel"
                maxlength="25"
                placeholder="Contoh: 081234567890"
            />

            <x-form-input
                name="nominal"
                label="Nominal Donasi (Rp)"
                type="number"
                min="10000"
                max="100000000"
                step="1000"
                inputmode="numeric"
                placeholder="Contoh: 50000"
                required
            />

            <x-form-select
                name="metode_pembayaran"
                label="Metode Pembayaran"
                :options="collect(config('pesantren.payment.public_methods'))->mapWithKeys(fn ($method) => [$method => $method])->all()"
                placeholder="Pilih metode pembayaran"
                required
            />

            <div class="sm:col-span-2">
                <x-form-textarea
                    name="pesan"
                    label="Pesan / Doa (opsional)"
                    rows="2"
                    maxlength="500"
                    placeholder="Tuliskan pesan atau doa Anda"
                />
            </div>

            <div class="sm:col-span-2">
                <x-form-file
                    name="bukti_transfer"
                    label="Bukti Transfer"
                    accept=".jpg,.jpeg,.png,.pdf"
                    hint="Format JPG, PNG, atau PDF, maksimal 2 MB."
                    required
                />

                <p class="mt-2 hidden text-xs font-medium text-pine-900/60" data-donate-file-name></p>
            </div>

            <button type="submit" class="btn btn-primary w-full sm:col-span-2">
                Kirim Donasi
                <x-icon name="heart" class="h-4 w-4" />
            </button>
        </form>

        <div class="mt-5 flex items-start gap-2.5 rounded-2xl border border-pine-100 bg-pine-50/40 px-4 py-3 text-xs leading-relaxed text-pine-900/65">
            <x-icon name="building" class="mt-0.5 h-4 w-4 shrink-0 text-pine-700" />
            <p>{{ config('pesantren.payment.office_info') }}</p>
        </div>
    </div>
</div>
