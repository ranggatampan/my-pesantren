@php
    $isCheckoutError = $errors->any() && old('_form') === 'kopontren_checkout';
    $defaultTipePembeli = old('tipe_pembeli', $isWali ? 'wali_santri' : 'umum');
    $defaultPengambilan = old('metode_pengambilan', $defaultTipePembeli === 'umum' ? 'ambil_pondok' : 'asrama');
    $defaultPembayaran = old('metode_pembayaran', ($isWali && ! $waliServicesLocked) ? 'E-Wallet' : 'Transfer Bank');
    $kopontrenConfigPayload = [
        'products' => $products,
        'setting' => $koperasiSetting,
        'isWali' => $isWali,
        'waliWalletSaldo' => $waliWalletSaldo,
        'waliServicesLocked' => $waliServicesLocked,
        'checkoutSuccess' => session()->has('checkout_success'),
    ];
@endphp

<script type="application/json" id="kopontren-config">
@json($kopontrenConfigPayload)
</script>

<div
    id="kopontren-cart-modal"
    class="fixed inset-0 z-[85] hidden items-center justify-center p-4 sm:p-6"
    data-cart-modal
    data-open-on-error="{{ $isCheckoutError ? 'true' : 'false' }}"
    role="dialog"
    aria-modal="true"
    aria-labelledby="kopontren-cart-title"
>
    <div class="absolute inset-0 bg-pine-950/65 backdrop-blur-sm" data-cart-close aria-hidden="true"></div>

    <div class="relative z-10 max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-[2rem] bg-white p-6 shadow-2xl sm:p-8">
        <div class="flex items-start justify-between gap-4 border-b border-pine-100 pb-5">
            <div>
                <p class="eyebrow">Kopontren Al-Hamdan</p>
                <h2 id="kopontren-cart-title" class="mt-3 font-serif text-2xl font-semibold tracking-tight text-pine-950">
                    Keranjang &amp; Checkout Pesanan
                </h2>
                <p class="mt-1 text-sm leading-relaxed text-pine-900/60">
                    Atur jumlah produk, pilih pengambilan atau delivery berbasis peta, lalu selesaikan pembayaran.
                </p>
            </div>

            <button
                type="button"
                class="grid h-10 w-10 shrink-0 place-items-center rounded-full border border-pine-100 bg-white text-pine-700 transition hover:bg-pine-50"
                data-cart-close
                aria-label="Tutup keranjang belanja"
            >
                <x-icon name="close" class="h-4 w-4" />
            </button>
        </div>

        @if ($isCheckoutError)
            <div class="mt-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" role="alert">
                <p class="font-semibold">Periksa kembali data pesanan Anda:</p>
                <ul class="mt-1.5 list-disc space-y-0.5 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-5">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-sm font-semibold text-pine-950">Daftar Item Keranjang</h3>
                <button type="button" data-cart-clear class="hidden text-xs font-semibold text-red-600 transition hover:text-red-700">
                    Kosongkan keranjang
                </button>
            </div>

            <div data-cart-empty class="mt-3 rounded-2xl border border-dashed border-pine-200 bg-pine-50/40 px-4 py-8 text-center">
                <span class="mx-auto grid h-11 w-11 place-items-center rounded-2xl bg-white text-pine-700 shadow-sm">
                    <x-icon name="shopping-bag" class="h-5 w-5" />
                </span>
                <p class="mt-3 text-sm font-semibold text-pine-950">Keranjang Anda masih kosong</p>
                <p class="mt-1 text-xs text-pine-900/55">Klik tombol Add to Cart pada produk Kopontren untuk mulai berbelanja.</p>
            </div>

            <ul data-cart-items class="mt-3 hidden space-y-2.5"></ul>
        </div>

        <form method="POST" action="{{ route('kopontren.checkout') }}" enctype="multipart/form-data" class="mt-6 space-y-6" data-cart-form>
            @csrf
            <input type="hidden" name="_form" value="kopontren_checkout">
            <div data-cart-hidden-inputs></div>

            <div>
                <label class="mb-2.5 block text-sm font-semibold text-pine-900">Tipe Pembeli</label>
                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-pine-200 bg-white p-3.5 transition has-[:checked]:border-pine-600 has-[:checked]:bg-pine-50/70">
                        <input
                            type="radio"
                            name="tipe_pembeli"
                            value="umum"
                            @checked($defaultTipePembeli === 'umum')
                            class="mt-1 h-4 w-4 border-pine-300 text-pine-700 focus:ring-pine-500"
                        >
                        <div>
                            <span class="block text-sm font-semibold text-pine-950">Orang Umum</span>
                            <span class="mt-0.5 block text-xs text-pine-900/55">Ambil sendiri di pondok atau delivery ke alamat Anda.</span>
                        </div>
                    </label>

                    @if ($isWali)
                        <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-pine-200 bg-white p-3.5 transition has-[:checked]:border-pine-600 has-[:checked]:bg-pine-50/70">
                            <input
                                type="radio"
                                name="tipe_pembeli"
                                value="wali_santri"
                                @checked($defaultTipePembeli === 'wali_santri')
                                class="mt-1 h-4 w-4 border-pine-300 text-pine-700 focus:ring-pine-500"
                            >
                            <div>
                                <span class="block text-sm font-semibold text-pine-950">Wali Santri (Titipan Santri)</span>
                                <span class="mt-0.5 block text-xs text-pine-900/55">Terdeteksi akun wali; mendukung E-Wallet &amp; antar ke asrama.</span>
                            </div>
                        </label>
                    @else
                        <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-pine-200 bg-white p-3.5 transition has-[:checked]:border-pine-600 has-[:checked]:bg-pine-50/70">
                            <input
                                type="radio"
                                name="tipe_pembeli"
                                value="titip_santri"
                                @checked($defaultTipePembeli === 'titip_santri')
                                class="mt-1 h-4 w-4 border-pine-300 text-pine-700 focus:ring-pine-500"
                            >
                            <div>
                                <span class="block text-sm font-semibold text-pine-950">Beli untuk Santri di Pondok</span>
                                <span class="mt-0.5 block text-xs text-pine-900/55">Titipan langsung ke asrama santri tanpa ongkos kirim.</span>
                            </div>
                        </label>
                    @endif
                </div>
            </div>

            <div data-buyer-fields="guest" class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="checkout_nama_pemesan" class="mb-2 block text-sm font-semibold text-pine-900">Nama Lengkap</label>
                    <input
                        id="checkout_nama_pemesan"
                        name="nama_pemesan"
                        type="text"
                        maxlength="120"
                        value="{{ old('nama_pemesan') }}"
                        placeholder="Nama lengkap pemesan"
                        class="w-full rounded-xl border border-pine-200 bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                    >
                </div>

                <div>
                    <label for="checkout_no_hp" class="mb-2 block text-sm font-semibold text-pine-900">No. WhatsApp</label>
                    <input
                        id="checkout_no_hp"
                        name="no_hp_pemesan"
                        type="tel"
                        maxlength="25"
                        value="{{ old('no_hp_pemesan') }}"
                        placeholder="Contoh: 081234567890"
                        class="w-full rounded-xl border border-pine-200 bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                    >
                </div>
            </div>

            <div data-buyer-fields="titip_santri" class="hidden">
                <label for="checkout_nama_santri_tujuan" class="mb-2 block text-sm font-semibold text-pine-900">Nama Santri / Kelas Tujuan</label>
                <input
                    id="checkout_nama_santri_tujuan"
                    name="nama_santri_tujuan"
                    type="text"
                    maxlength="150"
                    value="{{ old('nama_santri_tujuan') }}"
                    placeholder="Contoh: Ahmad Fauzan - Kelas 8A / Asrama Umar"
                    class="w-full rounded-xl border border-pine-200 bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                >
            </div>

            @if ($isWali)
                <div data-buyer-fields="wali_santri" class="hidden rounded-2xl border border-pine-100 bg-pine-50/50 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs font-semibold text-pine-900">Akun Wali: {{ auth()->user()->name }}</p>
                        <span class="rounded-full bg-white px-3 py-1 text-[11px] font-semibold text-pine-800 shadow-sm">
                            Saldo E-Wallet: Rp {{ number_format($waliWalletSaldo, 0, ',', '.') }}
                        </span>
                    </div>

                    @if ($waliSantris !== [])
                        <div class="mt-3">
                            <label for="checkout_santri_id" class="mb-1.5 block text-xs font-semibold text-pine-900">Pilih Santri Asuhan</label>
                            <select
                                id="checkout_santri_id"
                                name="santri_id"
                                class="w-full rounded-xl border border-pine-200 bg-white px-4 py-2.5 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                            >
                                @foreach ($waliSantris as $santriItem)
                                    <option value="{{ $santriItem['id'] }}" @selected((string) old('santri_id') === (string) $santriItem['id'])>
                                        {{ $santriItem['nama'] }} — {{ $santriItem['jenjang'] }} ({{ $santriItem['status'] }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <p class="mt-2 text-xs text-pine-900/60">Belum ada santri terdaftar pada akun ini. Anda tetap dapat memesan untuk diambil atau diantar.</p>
                    @endif
                </div>
            @endif

            <div>
                <label class="mb-2.5 block text-sm font-semibold text-pine-900">Metode Pengambilan</label>
                <div class="grid gap-3 sm:grid-cols-3">
                    <label data-pickup-option="asrama" class="hidden cursor-pointer items-start gap-2.5 rounded-2xl border border-pine-200 bg-white p-3.5 transition has-[:checked]:border-pine-600 has-[:checked]:bg-pine-50/70">
                        <input
                            type="radio"
                            name="metode_pengambilan"
                            value="asrama"
                            @checked($defaultPengambilan === 'asrama')
                            class="mt-1 h-4 w-4 border-pine-300 text-pine-700 focus:ring-pine-500"
                        >
                        <div>
                            <span class="block text-xs font-semibold text-pine-950">Antar ke Asrama</span>
                            <span class="mt-0.5 block text-[11px] text-pine-700">Gratis Ongkir (Rp 0)</span>
                        </div>
                    </label>

                    <label data-pickup-option="ambil_pondok" class="flex cursor-pointer items-start gap-2.5 rounded-2xl border border-pine-200 bg-white p-3.5 transition has-[:checked]:border-pine-600 has-[:checked]:bg-pine-50/70">
                        <input
                            type="radio"
                            name="metode_pengambilan"
                            value="ambil_pondok"
                            @checked($defaultPengambilan === 'ambil_pondok')
                            class="mt-1 h-4 w-4 border-pine-300 text-pine-700 focus:ring-pine-500"
                        >
                        <div>
                            <span class="block text-xs font-semibold text-pine-950">Ambil di Pondok</span>
                            <span class="mt-0.5 block text-[11px] text-pine-700">Gratis Ongkir (Rp 0)</span>
                        </div>
                    </label>

                    <label data-pickup-option="delivery" class="flex cursor-pointer items-start gap-2.5 rounded-2xl border border-pine-200 bg-white p-3.5 transition has-[:checked]:border-pine-600 has-[:checked]:bg-pine-50/70">
                        <input
                            type="radio"
                            name="metode_pengambilan"
                            value="delivery"
                            @checked($defaultPengambilan === 'delivery')
                            class="mt-1 h-4 w-4 border-pine-300 text-pine-700 focus:ring-pine-500"
                        >
                        <div>
                            <span class="block text-xs font-semibold text-pine-950">Delivery ke Alamat</span>
                            <span class="mt-0.5 block text-[11px] text-pine-900/55">Deteksi jarak peta otomatis</span>
                        </div>
                    </label>
                </div>
            </div>

            <div data-delivery-section class="hidden space-y-4 rounded-2xl border border-pine-100 bg-pine-50/40 p-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-pine-950">Titik Lokasi Pengantaran</p>
                        <p data-map-status class="mt-0.5 text-xs text-pine-900/60">Mendeteksi lokasi perangkat...</p>
                    </div>
                    <button
                        type="button"
                        data-map-geolocate
                        class="inline-flex items-center gap-1.5 rounded-full border border-pine-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-pine-800 transition hover:bg-pine-50"
                    >
                        <x-icon name="map-pin" class="h-3.5 w-3.5" />
                        Gunakan Lokasi Saat Ini
                    </button>
                </div>

                <div id="kopontren-delivery-map" class="relative z-10 h-64 w-full overflow-hidden rounded-2xl border border-pine-200 bg-pine-100/40"></div>

                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-pine-100 bg-white px-3.5 py-2.5 text-xs">
                    <span class="text-pine-900/70">
                        Jarak ke Pondok: <strong data-map-distance class="text-pine-950">—</strong>
                        <span class="text-pine-900/45">(Maks. {{ rtrim(rtrim(number_format($koperasiSetting['max_radius_km'], 2, '.', ''), '0'), '.') }} km)</span>
                    </span>
                    <span data-map-promo-badge class="rounded-full bg-pine-50 px-2.5 py-0.5 font-semibold text-pine-800">Tarif Normal</span>
                </div>

                <p data-radius-warning class="hidden rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs font-medium text-red-700"></p>

                <input type="hidden" name="latitude" value="{{ old('latitude', $koperasiSetting['pondok_latitude']) }}" data-checkout-lat>
                <input type="hidden" name="longitude" value="{{ old('longitude', $koperasiSetting['pondok_longitude']) }}" data-checkout-lng>

                <div>
                    <label for="checkout_alamat" class="mb-2 block text-sm font-semibold text-pine-900">Alamat Lengkap &amp; Patokan</label>
                    <textarea
                        id="checkout_alamat"
                        name="alamat_pengiriman"
                        rows="2"
                        maxlength="500"
                        placeholder="Tuliskan jalan, nomor rumah, RT/RW, atau patokan terdekat"
                        class="w-full rounded-xl border border-pine-200 bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                    >{{ old('alamat_pengiriman') }}</textarea>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label for="checkout_metode_pembayaran" class="mb-2 block text-sm font-semibold text-pine-900">Metode Pembayaran</label>
                    <select
                        id="checkout_metode_pembayaran"
                        name="metode_pembayaran"
                        data-checkout-payment-select
                        class="w-full rounded-xl border border-pine-200 bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                    >
                        @if ($isWali && ! $waliServicesLocked)
                            <option value="E-Wallet" data-ewallet-option @selected($defaultPembayaran === 'E-Wallet')>
                                Saldo E-Wallet (Rp {{ number_format($waliWalletSaldo, 0, ',', '.') }})
                            </option>
                        @endif
                        @foreach (config('pesantren.payment.public_methods') as $method)
                            <option value="{{ $method }}" @selected($defaultPembayaran === $method)>{{ $method }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="rounded-2xl border border-pine-100 bg-pine-50/60 p-4">
                    <div data-checkout-payment-panel="Transfer Bank" @class(['hidden' => $defaultPembayaran !== 'Transfer Bank'])>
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

                    <div data-checkout-payment-panel="QRIS" @class(['hidden' => $defaultPembayaran !== 'QRIS'])>
                        <div class="flex flex-col items-center gap-4 sm:flex-row sm:justify-between">
                            <div class="flex items-center gap-4">
                                <img
                                    src="{{ asset(config('pesantren.payment.qris_image')) }}"
                                    alt="QRIS Resmi {{ config('pesantren.payment.account_holder') }}"
                                    class="h-24 w-24 shrink-0 rounded-xl border border-pine-200 bg-white object-contain p-1.5 shadow-sm"
                                >
                                <div>
                                    <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/50">Scan QRIS Resmi Pesantren</p>
                                    <p class="mt-1 text-sm font-semibold text-pine-950">{{ config('pesantren.payment.account_holder') }}</p>
                                    <p class="mt-1 text-xs leading-relaxed text-pine-900/60">Pindai QRIS lalu unggah bukti pembayaran di bawah ini.</p>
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

                    <div data-checkout-payment-panel="E-Wallet" @class(['hidden' => $defaultPembayaran !== 'E-Wallet'])>
                        <p class="text-xs leading-relaxed text-pine-900/75">
                            Total tagihan akan langsung dipotong dari saldo E-Wallet akun Anda (<strong class="text-pine-950">Rp {{ number_format($waliWalletSaldo, 0, ',', '.') }}</strong>) tanpa perlu unggah bukti transfer.
                        </p>
                    </div>
                </div>

                <div data-checkout-proof-wrapper @class(['hidden' => $defaultPembayaran === 'E-Wallet'])>
                    <label for="checkout_bukti_pembayaran" class="mb-2 block text-sm font-semibold text-pine-900">Bukti Pembayaran</label>
                    <input
                        id="checkout_bukti_pembayaran"
                        name="bukti_pembayaran"
                        type="file"
                        accept=".jpg,.jpeg,.png,.pdf"
                        class="block w-full rounded-xl border border-pine-200 bg-white px-4 py-2.5 text-sm text-pine-950 file:mr-4 file:rounded-full file:border-0 file:bg-pine-100 file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-pine-800 hover:file:bg-pine-200"
                    >
                    <p class="mt-1.5 text-xs text-pine-900/50">Wajib untuk Transfer Bank atau QRIS. Format JPG, PNG, atau PDF, maksimal 2 MB.</p>
                </div>
            </div>

            <div class="rounded-2xl border border-pine-100 bg-pine-950 p-5 text-white">
                <div class="space-y-2 text-sm">
                    <div class="flex items-center justify-between text-pine-100/75">
                        <span>Subtotal produk</span>
                        <span data-checkout-subtotal class="font-semibold text-white">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between text-pine-100/75">
                        <span>Ongkos kirim <span data-checkout-promo-label class="text-xs text-sand-500"></span></span>
                        <span data-checkout-ongkir class="font-semibold text-white">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-white/10 pt-3 text-base font-semibold">
                        <span>Total Tagihan</span>
                        <span data-checkout-total class="text-lg text-sand-500">Rp 0</span>
                    </div>
                </div>

                <button
                    type="submit"
                    data-checkout-submit
                    class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-full bg-sand-500 px-6 py-3.5 text-sm font-semibold text-pine-950 transition hover:bg-sand-100 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    Buat Pesanan Kopontren
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </button>
            </div>
        </form>
    </div>
</div>
