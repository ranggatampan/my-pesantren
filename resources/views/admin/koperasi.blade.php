@use('Illuminate\Support\Facades\Storage')

<x-layouts.dashboard
    title="Manajemen Koperasi"
    subtitle="Kelola katalog produk kopontren, promo ongkir dinamis, dan verifikasi pesanan masuk."
>
    <section class="mt-8 grid gap-4 sm:grid-cols-3" aria-label="Ringkasan koperasi">
        <article class="rounded-2xl border border-pine-100 bg-white p-5 shadow-[0_18px_40px_-36px_rgba(6,37,26,0.6)]">
            <div class="flex items-start justify-between gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-pine-50 text-pine-700">
                    <x-icon name="shopping-bag" class="h-5 w-5" />
                </span>
                <span class="rounded-full bg-pine-50 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-pine-700">
                    Katalog
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight text-pine-950">{{ $summary['produkAktif'] }}</p>
            <p class="mt-1 text-sm text-pine-900/55">Produk aktif</p>
        </article>

        <article class="rounded-2xl border border-pine-100 bg-white p-5 shadow-[0_18px_40px_-36px_rgba(6,37,26,0.6)]">
            <div class="flex items-start justify-between gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-pine-50 text-pine-700">
                    <x-icon name="package" class="h-5 w-5" />
                </span>
                <span class="rounded-full bg-sand-100 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-sand-600">
                    Perlu diproses
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight text-pine-950">{{ $summary['pesananMenunggu'] }}</p>
            <p class="mt-1 text-sm text-pine-900/55">Pesanan menunggu</p>
        </article>

        <article class="rounded-2xl border border-pine-100 bg-white p-5 shadow-[0_18px_40px_-36px_rgba(6,37,26,0.6)]">
            <div class="flex items-start justify-between gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-pine-50 text-pine-700">
                    <x-icon name="banknote" class="h-5 w-5" />
                </span>
                <span class="rounded-full bg-pine-50 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-pine-700">
                    Selesai
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight text-pine-950">
                <x-rupiah :value="$summary['totalSelesai']" />
            </p>
            <p class="mt-1 text-sm text-pine-900/55">Nilai pesanan selesai</p>
        </article>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="promo-ongkir-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="promo-ongkir-heading" class="text-lg font-semibold tracking-tight text-pine-950">Pengaturan Promo Ongkir &amp; Radius Delivery</h2>
                <p class="mt-1 text-sm text-pine-900/55">Pilih skema ongkir yang diinginkan; kolom isian dan status promo akan menyesuaikan otomatis.</p>
            </div>
            <span
                data-promo-status-badge
                @class([
                    'badge',
                    'bg-pine-100 text-pine-800' => $setting->promo_aktif && $setting->promo_mode !== 'normal',
                    'bg-sand-100 text-sand-600' => ! $setting->promo_aktif || $setting->promo_mode === 'normal',
                ])
            >
                {{ ($setting->promo_aktif && $setting->promo_mode !== 'normal') ? ($promoModes[$setting->promo_mode] ?? 'Promo Aktif') : 'Tarif Normal' }}
            </span>
        </div>

        <form method="POST" action="{{ route('admin.koperasi.pengaturan.update') }}" class="space-y-5 px-6 py-6" data-promo-form>
            @csrf
            @method('PATCH')

            <input
                type="hidden"
                id="promo_aktif"
                name="promo_aktif"
                value="{{ old('promo_aktif', ($setting->promo_aktif && $setting->promo_mode !== 'normal') ? '1' : '0') }}"
                data-promo-aktif-input
            >

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="promo_mode" class="mb-2 block text-sm font-semibold text-pine-900">Mode Promo Ongkir</label>
                    <select
                        id="promo_mode"
                        name="promo_mode"
                        data-promo-mode-select
                        class="w-full rounded-xl border border-pine-200 bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                    >
                        @foreach ($promoModes as $modeKey => $modeLabel)
                            <option value="{{ $modeKey }}" @selected(old('promo_mode', $setting->promo_mode) === $modeKey)>{{ $modeLabel }}</option>
                        @endforeach
                    </select>
                    @error('promo_mode')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <x-form-input
                    name="tarif_normal"
                    label="Tarif Ongkir Normal (Rp)"
                    type="number"
                    min="0"
                    max="1000000"
                    step="500"
                    :value="$setting->tarif_normal"
                    required
                />

                <x-form-input
                    name="max_radius_km"
                    label="Batas Maks. Delivery (km)"
                    type="number"
                    min="0.5"
                    max="200"
                    step="0.5"
                    :value="$setting->max_radius_km"
                    required
                />

                <div data-promo-param="gratis_radius" @class(['hidden' => old('promo_mode', $setting->promo_mode) !== 'gratis_radius'])>
                    <x-form-input
                        name="promo_radius_km"
                        label="Radius Gratis Ongkir (km)"
                        type="number"
                        min="0"
                        max="100"
                        step="0.5"
                        :value="$setting->promo_radius_km"
                        required
                    />
                </div>

                <div data-promo-param="gratis_min_belanja" @class(['hidden' => old('promo_mode', $setting->promo_mode) !== 'gratis_min_belanja'])>
                    <x-form-input
                        name="promo_min_belanja"
                        label="Minimal Belanja Gratis (Rp)"
                        type="number"
                        min="0"
                        max="100000000"
                        step="1000"
                        :value="$setting->promo_min_belanja"
                        required
                    />
                </div>

                <div data-promo-param="flat_promo" @class(['hidden' => old('promo_mode', $setting->promo_mode) !== 'flat_promo'])>
                    <x-form-input
                        name="tarif_flat_promo"
                        label="Tarif Flat Promo (Rp)"
                        type="number"
                        min="0"
                        max="1000000"
                        step="500"
                        :value="$setting->tarif_flat_promo"
                        required
                    />
                </div>
            </div>

            <details
                data-pondok-picker
                @if ($errors->hasAny(['pondok_latitude', 'pondok_longitude'])) open @endif
                class="group rounded-2xl border border-pine-100 bg-pine-50/40"
            >
                <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-3.5 text-sm font-semibold text-pine-950 select-none">
                    <span class="inline-flex items-center gap-2">
                        <x-icon name="map-pin" class="h-4 w-4 text-pine-700" />
                        Atur Lokasi Pondok di Peta
                        <span class="text-xs font-normal text-pine-900/55">(Opsional — ubah titik pusat koordinat Pondok)</span>
                    </span>
                    <x-icon name="chevron-down" class="h-4 w-4 text-pine-700 transition group-open:rotate-180" />
                </summary>

                <div class="space-y-4 border-t border-pine-100 px-4 py-4">
                    <p class="text-xs leading-relaxed text-pine-900/65">
                        Geser pin atau klik langsung pada peta untuk menentukan lokasi Pondok Pesantren. Anda juga dapat mengetik koordinat secara manual dan peta akan menyesuaikan otomatis.
                    </p>

                    <div class="relative overflow-hidden rounded-2xl border border-pine-200 bg-white">
                        <button
                            type="button"
                            data-toggle-map-size
                            class="absolute left-14 top-3 z-[400] inline-flex items-center gap-1.5 rounded-xl border border-pine-200 bg-white/95 px-3 py-1.5 text-xs font-semibold text-pine-950 shadow-md transition hover:bg-pine-50"
                        >
                            Perbesar Peta
                        </button>
                        <div id="admin-pondok-map" class="relative z-10 h-[380px] w-full bg-white transition-[height] duration-200"></div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-form-input
                            name="pondok_latitude"
                            label="Latitude Pondok"
                            type="number"
                            step="0.0000001"
                            :value="$setting->pondok_latitude"
                            required
                        />

                        <x-form-input
                            name="pondok_longitude"
                            label="Longitude Pondok"
                            type="number"
                            step="0.0000001"
                            :value="$setting->pondok_longitude"
                            required
                        />
                    </div>

                    <div>
                        <a
                            href="https://www.google.com/maps?q={{ $setting->pondok_latitude }},{{ $setting->pondok_longitude }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            data-pondok-maps-link
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-pine-700 hover:underline"
                        >
                            <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                            Lihat titik Pondok saat ini di Google Maps
                        </a>
                    </div>
                </div>
            </details>

            <div class="flex items-start gap-3 rounded-2xl border border-pine-200/80 bg-pine-50/70 px-4 py-3.5 text-xs leading-relaxed text-pine-900" role="status" aria-live="polite">
                <x-icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-pine-700" />
                <p data-promo-simulation class="font-medium"></p>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-pine-100 pt-4">
                <button type="submit" class="btn btn-primary">
                    Simpan Pengaturan Ongkir
                    <x-icon name="check" class="h-4 w-4" />
                </button>
            </div>
        </form>
    </section>

    @php
        $isCreateError = $errors->any() && old('_form') === 'create_product';
        $isEditError = $errors->any() && old('_form') === 'edit_product';
        $editTargetId = $isEditError ? (int) old('edit_product_id') : ($editing?->id ?? 0);
        $editTargetProduct = $editing ?? ($editTargetId > 0 ? $products->firstWhere('id', $editTargetId) : null);
        $editTargetImageUrl = $editTargetProduct?->gambarUrl();
        $editActionUrl = $editTargetId > 0 ? route('admin.koperasi.update', $editTargetId) : '';
        $shouldOpenEditModal = $isEditError || $editing !== null;
    @endphp

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="produk-form-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="produk-form-heading" class="text-lg font-semibold tracking-tight text-pine-950">
                    Tambah produk
                </h2>
                <p class="mt-1 text-sm text-pine-900/55">
                    Produk baru langsung tampil di katalog wali santri dan landing page bila aktif dan stoknya tersedia.
                </p>
            </div>
        </div>

        <form
            method="POST"
            action="{{ route('admin.koperasi.store') }}"
            enctype="multipart/form-data"
            class="grid gap-5 px-6 py-6 sm:grid-cols-2 xl:grid-cols-[2fr_1fr_1fr_auto] xl:items-end"
        >
            @csrf
            <input type="hidden" name="_form" value="create_product">

            <div>
                <label for="create_nama_produk" class="mb-2 block text-sm font-semibold text-pine-900">Nama produk</label>
                <input
                    id="create_nama_produk"
                    name="nama_produk"
                    type="text"
                    value="{{ $isCreateError ? old('nama_produk') : '' }}"
                    placeholder="Contoh: Beras Premium 5 kg"
                    required
                    @class([
                        'w-full rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition placeholder:text-pine-900/35 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                        'border-red-300' => $isCreateError && $errors->has('nama_produk'),
                        'border-pine-200' => ! ($isCreateError && $errors->has('nama_produk')),
                    ])
                >
                @if ($isCreateError)
                    @error('nama_produk')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <div>
                <label for="create_harga" class="mb-2 block text-sm font-semibold text-pine-900">Harga (Rp)</label>
                <input
                    id="create_harga"
                    name="harga"
                    type="number"
                    min="500"
                    max="10000000"
                    step="500"
                    inputmode="numeric"
                    value="{{ $isCreateError ? old('harga') : '' }}"
                    placeholder="Contoh: 72000"
                    required
                    @class([
                        'w-full rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition placeholder:text-pine-900/35 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                        'border-red-300' => $isCreateError && $errors->has('harga'),
                        'border-pine-200' => ! ($isCreateError && $errors->has('harga')),
                    ])
                >
                @if ($isCreateError)
                    @error('harga')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <div>
                <label for="create_stok" class="mb-2 block text-sm font-semibold text-pine-900">Stok</label>
                <input
                    id="create_stok"
                    name="stok"
                    type="number"
                    min="0"
                    max="100000"
                    inputmode="numeric"
                    value="{{ $isCreateError ? old('stok') : '' }}"
                    placeholder="Contoh: 20"
                    required
                    @class([
                        'w-full rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition placeholder:text-pine-900/35 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                        'border-red-300' => $isCreateError && $errors->has('stok'),
                        'border-pine-200' => ! ($isCreateError && $errors->has('stok')),
                    ])
                >
                @if ($isCreateError)
                    @error('stok')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <button type="submit" class="btn btn-primary w-full xl:w-auto">
                Tambah produk
                <x-icon name="plus" class="h-4 w-4" />
            </button>

            <div class="sm:col-span-2 xl:col-span-3">
                <label for="create_deskripsi" class="mb-2 block text-sm font-semibold text-pine-900">Deskripsi</label>
                <textarea
                    id="create_deskripsi"
                    name="deskripsi"
                    rows="2"
                    maxlength="1000"
                    placeholder="Keterangan singkat produk (opsional)"
                    @class([
                        'w-full rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition placeholder:text-pine-900/35 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                        'border-red-300' => $isCreateError && $errors->has('deskripsi'),
                        'border-pine-200' => ! ($isCreateError && $errors->has('deskripsi')),
                    ])
                >{{ $isCreateError ? old('deskripsi') : '' }}</textarea>
                @if ($isCreateError)
                    @error('deskripsi')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <label class="flex items-center gap-2 text-sm font-medium text-pine-900/70 sm:col-span-2 xl:col-span-1 xl:pb-2">
                <input type="hidden" name="is_active" value="0">
                <input
                    id="create_is_active"
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked($isCreateError ? (bool) old('is_active') : true)
                    class="h-4 w-4 rounded border-pine-300 text-pine-700 focus:ring-pine-500"
                >
                Produk aktif
            </label>

            <div class="rounded-2xl border border-dashed border-pine-200 bg-pine-50/40 p-4 sm:col-span-2 xl:col-span-4">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <div class="h-16 w-20 shrink-0 overflow-hidden rounded-xl border border-pine-200 bg-white">
                        <img
                            src=""
                            alt="Pratinjau foto produk baru"
                            data-create-image-preview
                            class="hidden h-full w-full object-cover"
                        >
                        <span
                            data-create-image-placeholder
                            class="grid h-full w-full place-items-center text-pine-700/70"
                            aria-hidden="true"
                        >
                            <x-icon name="shopping-bag" class="h-6 w-6" />
                        </span>
                    </div>

                    <div class="min-w-0 flex-1">
                        <label for="create_gambar" class="mb-1.5 block text-sm font-semibold text-pine-900">Foto produk</label>
                        <div class="flex flex-wrap items-center gap-3">
                            <input
                                id="create_gambar"
                                name="gambar"
                                type="file"
                                accept="image/jpeg,image/png,image/webp"
                                class="block w-full max-w-sm text-xs text-pine-900/75 file:mr-3 file:cursor-pointer file:rounded-full file:border-0 file:bg-pine-900 file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-white file:transition hover:file:bg-pine-800"
                            >
                            <button
                                type="button"
                                data-create-image-reset
                                class="hidden rounded-full border border-pine-200 bg-white px-3 py-1 text-[11px] font-semibold text-pine-700 transition hover:bg-pine-50"
                            >
                                Batal pilih
                            </button>
                        </div>
                        <p class="mt-1.5 text-xs text-pine-900/55">Opsional · Format JPG, PNG, atau WEBP, maks. 2 MB (disarankan rasio 4:3).</p>
                        @if ($isCreateError)
                            @error('gambar')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="katalog-admin-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="katalog-admin-heading" class="text-lg font-semibold tracking-tight text-pine-950">Katalog produk</h2>
                <p class="mt-1 text-sm text-pine-900/55">Seluruh produk kopontren, termasuk yang nonaktif.</p>
            </div>
            <span class="badge bg-pine-50 text-pine-700">
                <x-icon name="shopping-bag" class="h-3.5 w-3.5" />
                {{ $products->count() }} produk
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[840px] text-left text-sm">
                <thead>
                    <tr class="border-b border-pine-100 bg-pine-50/60 text-[11px] font-semibold uppercase tracking-[0.1em] text-pine-900/50">
                        <th scope="col" class="px-6 py-3">Produk</th>
                        <th scope="col" class="px-6 py-3">Harga</th>
                        <th scope="col" class="px-6 py-3">Stok</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pine-100">
                    @forelse ($products as $product)
                        <tr class="transition hover:bg-pine-50/40">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($product->gambarUrl())
                                        <img
                                            src="{{ $product->gambarUrl() }}"
                                            alt="Foto {{ $product->nama_produk }}"
                                            class="h-12 w-12 shrink-0 rounded-xl border border-pine-100 object-cover"
                                            loading="lazy"
                                        >
                                    @else
                                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl border border-pine-100 bg-pine-50 text-pine-700" aria-hidden="true">
                                            <x-icon :name="$product->ikon ?: 'shopping-bag'" class="h-5 w-5" />
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold text-pine-950">{{ $product->nama_produk }}</p>
                                        @if ($product->deskripsi)
                                            <p class="mt-0.5 line-clamp-1 text-xs text-pine-900/50">{{ $product->deskripsi }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-pine-950">
                                <x-rupiah :value="$product->harga" />
                            </td>
                            <td class="px-6 py-4 text-pine-900/70">{{ $product->stok }}</td>
                            <td class="px-6 py-4">
                                <span @class([
                                    'badge',
                                    'bg-pine-100 text-pine-800' => $product->is_active,
                                    'bg-red-100 text-red-700' => ! $product->is_active,
                                ])>
                                    {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                @if ($product->stok <= 0 && $product->is_active)
                                    <p class="mt-1 text-[11px] text-sand-600">Stok habis</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <button
                                        type="button"
                                        data-edit-product-trigger
                                        data-product-id="{{ $product->id }}"
                                        data-product-action="{{ route('admin.koperasi.update', $product) }}"
                                        data-product-name="{{ $product->nama_produk }}"
                                        data-product-harga="{{ $product->harga }}"
                                        data-product-stok="{{ $product->stok }}"
                                        data-product-deskripsi="{{ $product->deskripsi ?? '' }}"
                                        data-product-image="{{ $product->gambarUrl() ?? '' }}"
                                        data-product-active="{{ $product->is_active ? '1' : '0' }}"
                                        class="inline-flex items-center gap-1 rounded-full border border-pine-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-pine-700 transition hover:border-pine-300 hover:bg-pine-50"
                                    >
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        Edit
                                    </button>

                                    <form method="POST" action="{{ route('admin.koperasi.toggle', $product) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            @class([
                                                'inline-flex items-center gap-1 rounded-full px-3 py-1.5 text-[11px] font-semibold transition',
                                                'border border-pine-200 bg-pine-50 text-pine-800 hover:bg-pine-100' => ! $product->is_active,
                                                'border border-sand-200 bg-sand-100 text-sand-700 hover:bg-sand-200/70' => $product->is_active,
                                            ])
                                        >
                                            <x-icon :name="$product->is_active ? 'close' : 'check'" class="h-3.5 w-3.5" />
                                            {{ $product->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    @if ($product->orderItems_count === 0)
                                        <form method="POST" action="{{ route('admin.koperasi.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini dari katalog?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-red-600 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-red-700">
                                                <x-icon name="trash" class="h-3.5 w-3.5" />
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-pine-50 text-pine-700">
                                    <x-icon name="shopping-bag" class="h-6 w-6" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-pine-950">Katalog masih kosong</p>
                                <p class="mt-1 text-xs text-pine-900/50">Gunakan formulir di atas untuk menambah produk pertama.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="pesanan-masuk-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="pesanan-masuk-heading" class="text-lg font-semibold tracking-tight text-pine-950">Pesanan masuk</h2>
                <p class="mt-1 text-sm text-pine-900/55">Verifikasi pesanan dari katalog umum, titipan santri, dan E-Wallet wali santri.</p>
            </div>
            <span class="badge bg-pine-50 text-pine-700">
                <x-icon name="package" class="h-3.5 w-3.5" />
                {{ $orders->count() }} pesanan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1120px] text-left text-sm">
                <thead>
                    <tr class="border-b border-pine-100 bg-pine-50/60 text-[11px] font-semibold uppercase tracking-[0.1em] text-pine-900/50">
                        <th scope="col" class="px-6 py-3">Pesanan</th>
                        <th scope="col" class="px-6 py-3">Pemesan</th>
                        <th scope="col" class="px-6 py-3">Item &amp; Pengambilan</th>
                        <th scope="col" class="px-6 py-3">Total &amp; Bukti</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pine-100">
                    @forelse ($orders as $order)
                        <tr class="transition hover:bg-pine-50/40">
                            <td class="px-6 py-4 align-top">
                                <p class="font-mono text-xs font-semibold text-pine-900/70">{{ $order->kodePesanan() }}</p>
                                <p class="mt-0.5 text-[11px] text-pine-900/45">
                                    {{ $order->created_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                </p>
                                <span class="mt-1.5 inline-flex rounded-full bg-pine-50 px-2.5 py-0.5 text-[10px] font-semibold text-pine-700">
                                    {{ $order->tipePembeliLabel() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 align-top">
                                <p class="font-semibold text-pine-950">{{ $order->pemesanLabel() }}</p>
                                <p class="mt-0.5 text-xs text-pine-900/50">{{ $order->no_hp_pemesan ?? $order->user?->email ?? '—' }}</p>
                                @if ($order->nama_santri_tujuan)
                                    <p class="mt-1 text-xs font-medium text-pine-700">Santri: {{ $order->nama_santri_tujuan }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 align-top text-pine-900/70">
                                <p class="font-medium text-pine-950">
                                    {{ $order->items->map(fn ($item) => ($item->product?->nama_produk ?? 'Produk').' x'.$item->jumlah)->implode(', ') }}
                                </p>
                                <div class="mt-1.5 flex flex-wrap items-center gap-2 text-xs">
                                    <span class="rounded-full bg-sand-100 px-2.5 py-0.5 font-semibold text-sand-600">
                                        {{ $order->pengambilanLabel() }}
                                        @if ($order->jarak_km !== null)
                                            ({{ number_format($order->jarak_km, 2) }} km)
                                        @endif
                                    </span>
                                    @if ($order->googleMapsUrl())
                                        <a
                                            href="{{ $order->googleMapsUrl() }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1 font-semibold text-pine-700 hover:underline"
                                        >
                                            <x-icon name="map-pin" class="h-3.5 w-3.5" />
                                            Buka di Maps
                                        </a>
                                    @endif
                                </div>
                                @if ($order->alamat_pengiriman)
                                    <p class="mt-1 max-w-xs text-xs text-pine-900/55">{{ $order->alamat_pengiriman }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 align-top">
                                <p class="font-semibold text-pine-950">
                                    <x-rupiah :value="$order->total_harga" />
                                </p>
                                <p class="mt-0.5 text-[11px] text-pine-900/50">
                                    Ongkir: <x-rupiah :value="$order->ongkir" />
                                    @if ($order->promo_ongkir_label)
                                        · {{ $order->promo_ongkir_label }}
                                    @endif
                                </p>
                                <div class="mt-1.5 flex flex-wrap items-center gap-2">
                                    <span class="text-[11px] font-medium text-pine-800">{{ $order->metode_pembayaran ?? 'E-Wallet' }}</span>
                                    @if ($order->bukti_pembayaran)
                                        <a
                                            href="{{ Storage::disk('public')->url($order->bukti_pembayaran) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1 rounded-full border border-pine-200 bg-white px-2.5 py-0.5 text-[11px] font-semibold text-pine-800 hover:bg-pine-50"
                                        >
                                            <x-icon name="eye" class="h-3 w-3" />
                                            Lihat Bukti
                                        </a>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 align-top">
                                <span @class([
                                    'badge',
                                    'bg-sand-100 text-sand-600' => $order->status->value === 'pending',
                                    'bg-pine-50 text-pine-700' => $order->status->value === 'diproses',
                                    'bg-pine-100 text-pine-800' => $order->status->value === 'selesai',
                                    'bg-red-100 text-red-700' => $order->status->value === 'dibatalkan',
                                ])>
                                    {{ $order->status->label() }}
                                </span>
                                <p class="mt-1 text-[11px] font-semibold text-pine-900/70">{{ $order->shippingStatusLabel() }}</p>
                                @if ($order->catatan_admin)
                                    <p class="mt-1 max-w-[180px] text-[11px] italic text-red-700/80">"{{ $order->catatan_admin }}"</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 align-top">
                                <div class="flex flex-col items-end gap-2">
                                    @if ($order->status->value === 'pending')
                                        <div class="flex flex-wrap items-center justify-end gap-1.5">
                                            <form method="POST" action="{{ route('admin.koperasi.pesanan.status', $order) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="diproses">
                                                <input type="hidden" name="status_pengiriman" value="disiapkan">
                                                <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-pine-700 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-pine-800">
                                                    <x-icon name="check" class="h-3.5 w-3.5" />
                                                    Setujui
                                                </button>
                                            </form>

                                            <button
                                                type="button"
                                                data-reject-trigger
                                                data-reject-action="{{ route('admin.koperasi.pesanan.status', $order) }}"
                                                data-reject-invoice="{{ $order->kodePesanan() }}"
                                                data-reject-title="Tolak Pesanan"
                                                class="inline-flex items-center gap-1 rounded-full bg-red-600 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-red-700"
                                            >
                                                <x-icon name="close" class="h-3.5 w-3.5" />
                                                Tolak
                                            </button>
                                        </div>
                                    @elseif ($order->status->value === 'diproses')
                                        @php($shippingStage = $order->effectiveShippingStatus())
                                        <div class="flex flex-wrap items-center justify-end gap-1.5">
                                            @if ($shippingStage === 'disiapkan')
                                                @php($nextStep = \App\Models\Order::expectedStepForPickup($order->metode_pengambilan))
                                                @php($nextLabel = match ($nextStep) {
                                                    'dalam_pengantaran' => 'Kirim Kurir ke Alamat',
                                                    'diantar_asrama' => 'Antar ke Asrama',
                                                    default => 'Siap Diambil di Pondok',
                                                })
                                                <form method="POST" action="{{ route('admin.koperasi.pesanan.status', $order) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="diproses">
                                                    <input type="hidden" name="status_pengiriman" value="{{ $nextStep }}">
                                                    <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-pine-700 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-pine-800">
                                                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                                        {{ $nextLabel }}
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.koperasi.pesanan.status', $order) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="selesai">
                                                    <input type="hidden" name="status_pengiriman" value="selesai">
                                                    <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-pine-900 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-pine-800">
                                                        <x-icon name="check" class="h-3.5 w-3.5" />
                                                        Tandai Selesai
                                                    </button>
                                                </form>
                                            @endif

                                            <button
                                                type="button"
                                                data-reject-trigger
                                                data-reject-action="{{ route('admin.koperasi.pesanan.status', $order) }}"
                                                data-reject-invoice="{{ $order->kodePesanan() }}"
                                                data-reject-title="Batalkan Pesanan"
                                                class="inline-flex items-center gap-1 rounded-full border border-red-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-red-700 transition hover:bg-red-50"
                                            >
                                                Batalkan
                                            </button>
                                        </div>
                                    @else
                                        <p class="text-[11px] font-semibold text-pine-900/40">Final</p>
                                    @endif

                                    @if ($order->whatsappNotifyUrl())
                                        <a
                                            href="{{ $order->whatsappNotifyUrl() }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1 rounded-full border border-pine-200 bg-white px-3 py-1 text-[11px] font-semibold text-pine-800 transition hover:bg-pine-50"
                                        >
                                            <x-icon name="phone" class="h-3 w-3 text-pine-700" />
                                            Kabari via WhatsApp
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-pine-50 text-pine-700">
                                    <x-icon name="package" class="h-6 w-6" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-pine-950">Belum ada pesanan</p>
                                <p class="mt-1 text-xs text-pine-900/50">Pesanan dari katalog kopontren maupun wali santri akan muncul di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div
        id="admin-edit-product-modal"
        class="fixed inset-0 z-[80] hidden items-center justify-center p-4"
        data-edit-product-modal
        data-edit-open-on-load="{{ $shouldOpenEditModal ? 'true' : 'false' }}"
        data-edit-product-image="{{ $editTargetImageUrl ?? '' }}"
        role="dialog"
        aria-modal="true"
        aria-labelledby="edit-product-modal-title"
    >
        <div class="absolute inset-0 bg-pine-950/60 backdrop-blur-sm" data-edit-product-close aria-hidden="true"></div>
        <div class="relative z-10 max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-3 border-b border-pine-100 pb-4">
                <div>
                    <p class="eyebrow">Manajemen Katalog</p>
                    <h3 id="edit-product-modal-title" class="mt-2 text-lg font-semibold text-pine-950">Edit Produk Kopontren</h3>
                    <p class="mt-0.5 text-xs text-pine-900/60">Perbarui nama, harga, stok, deskripsi, foto, atau status aktif produk.</p>
                </div>
                <button type="button" data-edit-product-close class="grid h-9 w-9 place-items-center rounded-full border border-pine-100 text-pine-700 hover:bg-pine-50" aria-label="Tutup modal edit produk">
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>

            <form method="POST" action="{{ $editActionUrl }}" enctype="multipart/form-data" data-edit-product-form class="mt-5 space-y-4">
                @csrf
                @method('PATCH')
                <input type="hidden" name="_form" value="edit_product">
                <input type="hidden" name="edit_product_id" value="{{ $editTargetId ?: '' }}" data-edit-product-id>

                <div>
                    <label for="edit_nama_produk" class="mb-1.5 block text-sm font-semibold text-pine-900">Nama produk</label>
                    <input
                        id="edit_nama_produk"
                        name="nama_produk"
                        type="text"
                        value="{{ $isEditError ? old('nama_produk') : ($editing?->nama_produk ?? '') }}"
                        required
                        class="w-full rounded-xl border border-pine-200 bg-white px-4 py-2.5 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                    >
                    @if ($isEditError)
                        @error('nama_produk')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="edit_harga" class="mb-1.5 block text-sm font-semibold text-pine-900">Harga (Rp)</label>
                        <input
                            id="edit_harga"
                            name="harga"
                            type="number"
                            min="500"
                            max="10000000"
                            step="500"
                            inputmode="numeric"
                            value="{{ $isEditError ? old('harga') : ($editing?->harga ?? '') }}"
                            required
                            class="w-full rounded-xl border border-pine-200 bg-white px-4 py-2.5 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                        >
                        @if ($isEditError)
                            @error('harga')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>

                    <div>
                        <label for="edit_stok" class="mb-1.5 block text-sm font-semibold text-pine-900">Stok</label>
                        <input
                            id="edit_stok"
                            name="stok"
                            type="number"
                            min="0"
                            max="100000"
                            inputmode="numeric"
                            value="{{ $isEditError ? old('stok') : ($editing?->stok ?? '') }}"
                            required
                            class="w-full rounded-xl border border-pine-200 bg-white px-4 py-2.5 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                        >
                        @if ($isEditError)
                            @error('stok')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                </div>

                <div>
                    <label for="edit_deskripsi" class="mb-1.5 block text-sm font-semibold text-pine-900">Deskripsi</label>
                    <textarea
                        id="edit_deskripsi"
                        name="deskripsi"
                        rows="3"
                        maxlength="1000"
                        placeholder="Keterangan singkat produk (opsional)"
                        class="w-full rounded-xl border border-pine-200 bg-white px-4 py-2.5 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                    >{{ $isEditError ? old('deskripsi') : ($editing?->deskripsi ?? '') }}</textarea>
                    @if ($isEditError)
                        @error('deskripsi')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div class="rounded-2xl border border-dashed border-pine-200 bg-pine-50/40 p-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <div class="h-20 w-24 shrink-0 overflow-hidden rounded-xl border border-pine-200 bg-white">
                            <img
                                id="edit_gambar_preview"
                                src="{{ $editTargetImageUrl ?? '' }}"
                                alt="Pratinjau foto produk"
                                @class(['h-full w-full object-cover', 'hidden' => ! $editTargetImageUrl])
                            >
                            <span
                                id="edit_gambar_placeholder"
                                @class(['grid h-full w-full place-items-center text-pine-700/70', 'hidden' => (bool) $editTargetImageUrl])
                                aria-hidden="true"
                            >
                                <x-icon name="shopping-bag" class="h-6 w-6" />
                            </span>
                        </div>

                        <div class="min-w-0 flex-1 space-y-2">
                            <label for="edit_gambar" class="block text-sm font-semibold text-pine-900">Foto produk</label>
                            <input
                                id="edit_gambar"
                                name="gambar"
                                type="file"
                                accept="image/jpeg,image/png,image/webp"
                                class="block w-full text-xs text-pine-900/75 file:mr-3 file:cursor-pointer file:rounded-full file:border-0 file:bg-pine-900 file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-white file:transition hover:file:bg-pine-800"
                            >
                            <p class="text-[11px] text-pine-900/55">Kosongkan bila tidak mengganti foto. Format JPG, PNG, atau WEBP, maks. 2 MB.</p>
                            @if ($isEditError)
                                @error('gambar')
                                    <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            @endif

                            <label
                                data-edit-remove-image-wrap
                                @class(['flex items-center gap-2 pt-0.5 text-xs font-medium text-red-700', 'hidden' => ! $editTargetImageUrl])
                            >
                                <input type="hidden" name="hapus_gambar" value="0">
                                <input
                                    id="edit_hapus_gambar"
                                    type="checkbox"
                                    name="hapus_gambar"
                                    value="1"
                                    @checked($isEditError && (bool) old('hapus_gambar'))
                                    class="h-3.5 w-3.5 rounded border-red-300 text-red-600 focus:ring-red-500"
                                >
                                Hapus foto produk saat ini (kembali ke ikon bawaan)
                            </label>
                        </div>
                    </div>
                </div>

                <label class="flex items-center gap-2 text-sm font-medium text-pine-900/80">
                    <input type="hidden" name="is_active" value="0">
                    <input
                        id="edit_is_active"
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked($isEditError ? (bool) old('is_active') : ($editing?->is_active ?? false))
                        class="h-4 w-4 rounded border-pine-300 text-pine-700 focus:ring-pine-500"
                    >
                    Produk aktif (tampil di katalog pembeli)
                </label>

                <div class="flex items-center justify-end gap-2 border-t border-pine-100 pt-4">
                    <button type="button" data-edit-product-close class="rounded-full border border-pine-200 bg-white px-4 py-2 text-xs font-semibold text-pine-800 hover:bg-pine-50">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Simpan perubahan
                        <x-icon name="check" class="h-4 w-4" />
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div
        id="admin-reject-order-modal"
        class="fixed inset-0 z-[80] hidden items-center justify-center p-4"
        data-reject-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="reject-modal-title"
    >
        <div class="absolute inset-0 bg-pine-950/60 backdrop-blur-sm" data-reject-close aria-hidden="true"></div>
        <div class="relative z-10 w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="eyebrow">Konfirmasi Penolakan</p>
                    <h3 id="reject-modal-title" data-reject-heading class="mt-2 text-lg font-semibold text-pine-950">Tolak Pesanan</h3>
                    <p class="mt-1 text-xs text-pine-900/60">Invoice: <span data-reject-invoice-label class="font-mono font-semibold text-pine-950"></span></p>
                </div>
                <button type="button" data-reject-close class="grid h-9 w-9 place-items-center rounded-full border border-pine-100 text-pine-700 hover:bg-pine-50" aria-label="Tutup">
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>

            <form method="POST" action="" data-reject-form class="mt-4 space-y-4">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="dibatalkan">
                <input type="hidden" name="status_pengiriman" value="ditolak">

                <div>
                    <label for="reject_catatan_admin" class="mb-1.5 block text-xs font-semibold text-pine-900">Alasan Penolakan / Pembatalan</label>
                    <textarea
                        id="reject_catatan_admin"
                        name="catatan_admin"
                        rows="3"
                        maxlength="500"
                        required
                        placeholder="Contoh: Bukti transfer belum sesuai nominal atau stok produk baru saja habis."
                        class="w-full rounded-xl border border-pine-200 bg-white px-3.5 py-2.5 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                    ></textarea>
                </div>

                <div class="flex items-center justify-end gap-2">
                    <button type="button" data-reject-close class="rounded-full border border-pine-200 bg-white px-4 py-2 text-xs font-semibold text-pine-800 hover:bg-pine-50">
                        Batal
                    </button>
                    <button type="submit" class="rounded-full bg-red-600 px-4 py-2 text-xs font-semibold text-white hover:bg-red-700">
                        Konfirmasi Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>

    @vite(['resources/js/app.js'])

    <script>
        (() => {
            const promoForm = document.querySelector('[data-promo-form]');

            if (!promoForm) {
                return;
            }

            const modeSelect = promoForm.querySelector('[data-promo-mode-select]');
            const promoAktifInput = promoForm.querySelector('[data-promo-aktif-input]');
            const statusBadge = document.querySelector('[data-promo-status-badge]');
            const simulationEl = promoForm.querySelector('[data-promo-simulation]');
            const paramGroups = promoForm.querySelectorAll('[data-promo-param]');

            const tarifNormalInput = promoForm.querySelector('input[name="tarif_normal"]');
            const maxRadiusInput = promoForm.querySelector('input[name="max_radius_km"]');
            const promoRadiusInput = promoForm.querySelector('input[name="promo_radius_km"]');
            const minBelanjaInput = promoForm.querySelector('input[name="promo_min_belanja"]');
            const flatPromoInput = promoForm.querySelector('input[name="tarif_flat_promo"]');

            const formatRp = (value) => `Rp ${Number(value || 0).toLocaleString('id-ID')}`;
            const formatKm = (value) => {
                const num = Number(value || 0);

                return Number.isInteger(num) ? String(num) : String(num);
            };

            const modeLabels = {
                normal: 'Tarif Normal',
                gratis_radius: 'Gratis Ongkir Radius Dekat',
                gratis_min_belanja: 'Gratis Ongkir Minimal Belanja',
                flat_promo: 'Tarif Flat Promo',
            };

            const syncPromoUI = () => {
                const mode = modeSelect?.value || 'normal';
                const isPromoActive = mode !== 'normal';

                if (promoAktifInput) {
                    promoAktifInput.value = isPromoActive ? '1' : '0';
                }

                paramGroups.forEach((group) => {
                    group.classList.toggle('hidden', group.dataset.promoParam !== mode);
                });

                if (statusBadge) {
                    statusBadge.textContent = modeLabels[mode] || 'Tarif Normal';
                    statusBadge.classList.toggle('bg-pine-100', isPromoActive);
                    statusBadge.classList.toggle('text-pine-800', isPromoActive);
                    statusBadge.classList.toggle('bg-sand-100', !isPromoActive);
                    statusBadge.classList.toggle('text-sand-600', !isPromoActive);
                }

                if (simulationEl) {
                    const tarifNormal = formatRp(tarifNormalInput?.value);
                    const maxRadius = formatKm(maxRadiusInput?.value);
                    const promoRadius = formatKm(promoRadiusInput?.value);
                    const minBelanja = formatRp(minBelanjaInput?.value);
                    const flatPromo = formatRp(flatPromoInput?.value);

                    if (mode === 'gratis_radius') {
                        simulationEl.textContent = `Simulasi: Belanja dalam radius ≤ ${promoRadius} km mendapat GRATIS ONGKIR. Jarak di atas ${promoRadius} km s/d ${maxRadius} km dikenakan ongkir ${tarifNormal}.`;
                    } else if (mode === 'gratis_min_belanja') {
                        simulationEl.textContent = `Simulasi: Belanja minimal ${minBelanja} mendapat GRATIS ONGKIR (maks. radius ${maxRadius} km). Di bawah minimal belanja dikenakan ongkir ${tarifNormal}.`;
                    } else if (mode === 'flat_promo') {
                        simulationEl.textContent = `Simulasi: Seluruh pengiriman Delivery dalam radius ≤ ${maxRadius} km dikenakan tarif flat promo ${flatPromo} (tarif normal ${tarifNormal}).`;
                    } else {
                        simulationEl.textContent = `Simulasi: Semua pengiriman Delivery (maks. radius ${maxRadius} km) dikenakan tarif normal ${tarifNormal}.`;
                    }
                }
            };

            [modeSelect, tarifNormalInput, maxRadiusInput, promoRadiusInput, minBelanjaInput, flatPromoInput].forEach((el) => {
                el?.addEventListener('change', syncPromoUI);
                el?.addEventListener('input', syncPromoUI);
            });

            syncPromoUI();

            const createGambarInput = document.getElementById('create_gambar');
            const createImagePreview = document.querySelector('[data-create-image-preview]');
            const createImagePlaceholder = document.querySelector('[data-create-image-placeholder]');
            const createImageReset = document.querySelector('[data-create-image-reset]');
            let createObjectUrl = null;

            const resetCreateImagePreview = () => {
                if (createObjectUrl) {
                    URL.revokeObjectURL(createObjectUrl);
                    createObjectUrl = null;
                }

                if (createGambarInput) createGambarInput.value = '';
                if (createImagePreview) {
                    createImagePreview.removeAttribute('src');
                    createImagePreview.classList.add('hidden');
                }
                createImagePlaceholder?.classList.remove('hidden');
                createImageReset?.classList.add('hidden');
            };

            createGambarInput?.addEventListener('change', () => {
                const file = createGambarInput.files?.[0];

                if (!file) {
                    resetCreateImagePreview();
                    return;
                }

                if (createObjectUrl) {
                    URL.revokeObjectURL(createObjectUrl);
                }

                createObjectUrl = URL.createObjectURL(file);

                if (createImagePreview) {
                    createImagePreview.src = createObjectUrl;
                    createImagePreview.classList.remove('hidden');
                }
                createImagePlaceholder?.classList.add('hidden');
                createImageReset?.classList.remove('hidden');
            });

            createImageReset?.addEventListener('click', resetCreateImagePreview);

            const rejectModal = document.querySelector('[data-reject-modal]');

            if (rejectModal) {
                const rejectForm = rejectModal.querySelector('[data-reject-form]');
                const rejectHeading = rejectModal.querySelector('[data-reject-heading]');
                const rejectInvoiceLabel = rejectModal.querySelector('[data-reject-invoice-label]');
                const rejectReasonInput = rejectModal.querySelector('textarea[name="catatan_admin"]');

                const closeRejectModal = () => {
                    rejectModal.classList.add('hidden');
                    rejectModal.classList.remove('flex');
                };

                document.querySelectorAll('[data-reject-trigger]').forEach((button) => {
                    button.addEventListener('click', () => {
                        if (rejectForm) rejectForm.action = button.dataset.rejectAction || '';
                        if (rejectHeading) rejectHeading.textContent = button.dataset.rejectTitle || 'Tolak Pesanan';
                        if (rejectInvoiceLabel) rejectInvoiceLabel.textContent = button.dataset.rejectInvoice || '';
                        if (rejectReasonInput) rejectReasonInput.value = '';

                        rejectModal.classList.remove('hidden');
                        rejectModal.classList.add('flex');
                        window.requestAnimationFrame(() => rejectReasonInput?.focus());
                    });
                });

                rejectModal.querySelectorAll('[data-reject-close]').forEach((el) => {
                    el.addEventListener('click', closeRejectModal);
                });
            }

            const editProductModal = document.querySelector('[data-edit-product-modal]');

            if (editProductModal) {
                const editForm = editProductModal.querySelector('[data-edit-product-form]');
                const editIdInput = editProductModal.querySelector('[data-edit-product-id]');
                const editNamaInput = editProductModal.querySelector('#edit_nama_produk');
                const editHargaInput = editProductModal.querySelector('#edit_harga');
                const editStokInput = editProductModal.querySelector('#edit_stok');
                const editDeskripsiInput = editProductModal.querySelector('#edit_deskripsi');
                const editGambarInput = editProductModal.querySelector('#edit_gambar');
                const editGambarPreview = editProductModal.querySelector('#edit_gambar_preview');
                const editGambarPlaceholder = editProductModal.querySelector('#edit_gambar_placeholder');
                const editRemoveImageWrap = editProductModal.querySelector('[data-edit-remove-image-wrap]');
                const editHapusGambarInput = editProductModal.querySelector('#edit_hapus_gambar');
                const editActiveInput = editProductModal.querySelector('#edit_is_active');
                let currentEditImageUrl = editProductModal.dataset.editProductImage || '';
                let editObjectUrl = null;

                const revokeEditObjectUrl = () => {
                    if (editObjectUrl) {
                        URL.revokeObjectURL(editObjectUrl);
                        editObjectUrl = null;
                    }
                };

                const renderEditImagePreview = (url) => {
                    if (url) {
                        if (editGambarPreview) {
                            editGambarPreview.src = url;
                            editGambarPreview.classList.remove('hidden');
                        }
                        editGambarPlaceholder?.classList.add('hidden');
                    } else {
                        if (editGambarPreview) {
                            editGambarPreview.removeAttribute('src');
                            editGambarPreview.classList.add('hidden');
                        }
                        editGambarPlaceholder?.classList.remove('hidden');
                    }
                };

                const openEditProductModal = () => {
                    editProductModal.classList.remove('hidden');
                    editProductModal.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                    window.requestAnimationFrame(() => editNamaInput?.focus());
                };

                const closeEditProductModal = () => {
                    revokeEditObjectUrl();
                    editProductModal.classList.add('hidden');
                    editProductModal.classList.remove('flex');
                    document.body.style.overflow = '';
                };

                editGambarInput?.addEventListener('change', () => {
                    const file = editGambarInput.files?.[0];
                    revokeEditObjectUrl();

                    if (!file) {
                        renderEditImagePreview(editHapusGambarInput?.checked ? '' : currentEditImageUrl);
                        return;
                    }

                    if (editHapusGambarInput) {
                        editHapusGambarInput.checked = false;
                    }

                    editObjectUrl = URL.createObjectURL(file);
                    renderEditImagePreview(editObjectUrl);
                });

                editHapusGambarInput?.addEventListener('change', () => {
                    if (editHapusGambarInput.checked) {
                        revokeEditObjectUrl();
                        if (editGambarInput) editGambarInput.value = '';
                        renderEditImagePreview('');
                    } else {
                        renderEditImagePreview(currentEditImageUrl);
                    }
                });

                document.querySelectorAll('[data-edit-product-trigger]').forEach((button) => {
                    button.addEventListener('click', () => {
                        revokeEditObjectUrl();
                        currentEditImageUrl = button.dataset.productImage || '';

                        if (editForm) editForm.action = button.dataset.productAction || '';
                        if (editIdInput) editIdInput.value = button.dataset.productId || '';
                        if (editNamaInput) editNamaInput.value = button.dataset.productName || '';
                        if (editHargaInput) editHargaInput.value = button.dataset.productHarga || '';
                        if (editStokInput) editStokInput.value = button.dataset.productStok || '';
                        if (editDeskripsiInput) editDeskripsiInput.value = button.dataset.productDeskripsi || '';
                        if (editGambarInput) editGambarInput.value = '';
                        if (editHapusGambarInput) editHapusGambarInput.checked = false;
                        editRemoveImageWrap?.classList.toggle('hidden', !currentEditImageUrl);
                        renderEditImagePreview(currentEditImageUrl);
                        if (editActiveInput) editActiveInput.checked = button.dataset.productActive === '1';

                        openEditProductModal();
                    });
                });

                editProductModal.querySelectorAll('[data-edit-product-close]').forEach((el) => {
                    el.addEventListener('click', closeEditProductModal);
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && !editProductModal.classList.contains('hidden')) {
                        event.preventDefault();
                        closeEditProductModal();
                    }
                });

                if (editProductModal.dataset.editOpenOnLoad === 'true') {
                    if (editHapusGambarInput?.checked) {
                        renderEditImagePreview('');
                    }
                    openEditProductModal();
                }
            }
        })();
    </script>
</x-layouts.dashboard>
