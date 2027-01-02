<x-layouts.dashboard
    title="Manajemen Koperasi"
    subtitle="Kelola katalog produk Kopontren, pesanan masuk, dan pengaturan promo ongkir."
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

    {{-- 3 KPI Ringkasan --}}
    <section class="grid gap-4 sm:grid-cols-3" aria-label="Ringkasan koperasi">
        <article class="dash-card-forest dash-card-kpi flex items-baseline gap-3 rounded-2xl px-6 py-5 text-white">
            <p class="text-3xl font-bold tracking-tight">{{ $summary['produkAktif'] }}</p>
            <p class="text-xs font-medium text-white/75">Produk aktif</p>
        </article>
        <article class="dash-card-forest dash-card-kpi flex items-baseline gap-3 rounded-2xl px-6 py-5 text-white">
            <p class="text-3xl font-bold tracking-tight">{{ $summary['pesananMenunggu'] }}</p>
            <p class="text-xs font-medium text-white/75">Pesanan menunggu</p>
        </article>
        <article class="dash-card-forest dash-card-kpi flex items-baseline gap-3 rounded-2xl px-6 py-5 text-white">
            <p class="text-3xl font-bold tracking-tight">Rp {{ number_format((int) $summary['totalSelesai'], 0, ',', '.') }}</p>
            <p class="text-xs font-medium text-white/75">Nilai pesanan selesai</p>
        </article>
    </section>

    {{-- Grid Utama: Katalog & Pesanan (Kiri) + Promo Ongkir (Kanan) --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-12 lg:items-start">
        {{-- KOLOM KIRI --}}
        <div class="space-y-6 lg:col-span-8">
            {{-- 1. Katalog Produk --}}
            <section class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="katalog-heading">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 id="katalog-heading" class="text-xl font-bold tracking-tight">Katalog Produk</h2>
                    <button
                        type="button"
                        onclick="openCreateProdukModal()"
                        class="btn-dash-orange inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-bold text-white shadow-sm"
                    >
                        <x-icon name="plus" class="h-4 w-4" />
                        Tambah Produk
                    </button>
                </div>

                <div class="dash-scroll-light mt-4 overflow-x-auto">
                    <table class="w-full min-w-[660px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-white/15 text-[11px] font-semibold uppercase tracking-wide text-white/75">
                                <th scope="col" class="pb-2.5 pr-4">Produk</th>
                                <th scope="col" class="pb-2.5 pr-4">Harga</th>
                                <th scope="col" class="pb-2.5 pr-4">Stok</th>
                                <th scope="col" class="pb-2.5 pr-4">Status</th>
                                <th scope="col" class="pb-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse ($products as $product)
                                @php
                                    $imgUrl = $product->gambarUrl();
                                    $imgPos = $product->gambar_posisi ?: '50% 50%';
                                @endphp
                                <tr>
                                    <td class="py-3.5 pr-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 shrink-0 overflow-hidden rounded-lg bg-white/15">
                                                @if ($imgUrl)
                                                    <img
                                                        src="{{ $imgUrl }}"
                                                        alt="{{ $product->nama_produk }}"
                                                        class="h-full w-full object-cover"
                                                        style="object-position: {{ $imgPos }};"
                                                    >
                                                @else
                                                    <div class="grid h-full w-full place-items-center text-white/60">
                                                        <x-icon :name="$product->ikon ?: 'shopping-bag'" class="h-4 w-4" />
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <p class="truncate font-semibold text-white">{{ $product->nama_produk }}</p>
                                                <p class="text-[11px] text-white/60">{{ $product->kategori ?: 'Kopontren' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 pr-4 font-semibold text-white whitespace-nowrap">
                                        Rp {{ number_format((int) $product->harga, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 pr-4 text-xs text-white/85 whitespace-nowrap">
                                        {{ $product->stok }} {{ $product->satuan ?: 'pcs' }}
                                    </td>
                                    <td class="py-3.5 pr-4">
                                        <span @class([
                                            'inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold',
                                            'bg-emerald-200 text-emerald-950' => $product->is_active,
                                            'bg-white/15 text-white/75' => ! $product->is_active,
                                        ])>
                                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button
                                                type="button"
                                                data-produk-edit-btn
                                                data-update-url="{{ route('admin.koperasi.update', $product) }}"
                                                data-nama="{{ $product->nama_produk }}"
                                                data-kategori="{{ $product->kategori }}"
                                                data-deskripsi="{{ $product->deskripsi }}"
                                                data-harga="{{ $product->harga }}"
                                                data-satuan="{{ $product->satuan }}"
                                                data-stok="{{ $product->stok }}"
                                                data-badge="{{ $product->badge }}"
                                                data-ikon="{{ $product->ikon ?: 'shopping-bag' }}"
                                                data-active="{{ $product->is_active ? '1' : '0' }}"
                                                data-gambar="{{ $imgUrl ?? '' }}"
                                                data-gambar-posisi="{{ $imgPos }}"
                                                class="rounded-lg bg-white px-2.5 py-1 text-[11px] font-bold text-[#0f3b2e] transition hover:bg-emerald-50"
                                            >
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('admin.koperasi.toggle', $product) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    @class([
                                                        'rounded-lg px-2.5 py-1 text-[11px] font-semibold text-white transition',
                                                        'bg-red-600 hover:bg-red-700' => $product->is_active,
                                                        'bg-emerald-600 hover:bg-emerald-700' => ! $product->is_active,
                                                    ])
                                                >
                                                    {{ $product->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-xs text-white/65">Belum ada produk di katalog koperasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (method_exists($products, 'hasPages') && $products->hasPages())
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-white/15 pt-4 text-xs text-white/75">
                        <span>Produk {{ $products->firstItem() }}&ndash;{{ $products->lastItem() }} dari {{ $products->total() }}</span>
                        <div class="flex items-center gap-2">
                            @if ($products->onFirstPage())
                                <span class="text-white/35">&larr; Sebelumnya</span>
                            @else
                                <a href="{{ $products->previousPageUrl() }}" class="font-semibold text-white hover:text-amber-300">&larr; Sebelumnya</a>
                            @endif
                            @if ($products->hasMorePages())
                                <a href="{{ $products->nextPageUrl() }}" class="font-semibold text-white hover:text-amber-300">Selanjutnya &rarr;</a>
                            @else
                                <span class="text-white/35">Selanjutnya &rarr;</span>
                            @endif
                        </div>
                    </div>
                @endif
            </section>

            {{-- 2. Pesanan Masuk --}}
            <section class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="pesanan-heading">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 id="pesanan-heading" class="text-xl font-bold tracking-tight">Pesanan Masuk</h2>
                    <span class="rounded-full bg-white/15 px-3 py-0.5 text-xs font-semibold text-white">
                        {{ $orders->count() }} pesanan
                    </span>
                </div>

                <div class="dash-scroll-light mt-4" style="max-height: 360px; overflow-y: auto; overflow-x: auto;">
                    <table class="w-full min-w-[680px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-white/15 text-[11px] font-semibold uppercase tracking-wide text-white/75">
                                <th scope="col" class="pb-2.5 pr-4">Pesanan</th>
                                <th scope="col" class="pb-2.5 pr-4">Pemesan</th>
                                <th scope="col" class="pb-2.5 pr-4">Item &amp; Pengambilan</th>
                                <th scope="col" class="pb-2.5 pr-4">Total</th>
                                <th scope="col" class="pb-2.5 text-right">Status / Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse ($orders as $order)
                                @php
                                    $statusVal = $order->status->value ?? (string) $order->status;
                                @endphp
                                <tr>
                                    <td class="py-3.5 pr-4 whitespace-nowrap">
                                        <p class="font-bold text-white">{{ $order->kodePesanan() }}</p>
                                        <p class="text-[11px] text-white/60">{{ $order->created_at?->locale('id')->translatedFormat('d M Y, H:i') }}</p>
                                    </td>
                                    <td class="py-3.5 pr-4">
                                        <p class="font-semibold text-white">{{ $order->pemesanLabel() }}</p>
                                        <p class="text-[11px] text-white/60">{{ $order->tipePembeliLabel() }}</p>
                                    </td>
                                    <td class="py-3.5 pr-4 text-xs text-white/85">
                                        {{ $order->items->count() }} item &middot; {{ $order->pengambilanLabel() }}
                                    </td>
                                    <td class="py-3.5 pr-4 font-bold text-white whitespace-nowrap">
                                        Rp {{ number_format((int) $order->total_harga, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 text-right">
                                        @if (in_array($statusVal, ['selesai', 'dibatalkan'], true))
                                            <span @class([
                                                'inline-flex rounded-full px-3 py-1 text-[11px] font-semibold',
                                                'bg-emerald-200 text-emerald-950' => $statusVal === 'selesai',
                                                'bg-red-200 text-red-950' => $statusVal === 'dibatalkan',
                                            ])>
                                                {{ $order->status->label() }}
                                            </span>
                                        @else
                                            <form method="POST" action="{{ route('admin.koperasi.pesanan.status', $order) }}" class="inline-flex items-center gap-1.5">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" class="rounded-lg bg-white px-2 py-1 text-[11px] font-semibold text-slate-900">
                                                    <option value="diproses" @selected($statusVal === 'diproses')>Diproses</option>
                                                    <option value="selesai">Selesai</option>
                                                    <option value="dibatalkan">Batalkan</option>
                                                </select>
                                                <button type="submit" class="btn-dash-orange rounded-lg px-2.5 py-1 text-[11px] font-semibold text-white">Simpan</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-xs text-white/65">Belum ada pesanan masuk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        {{-- KOLOM KANAN: Promo Ongkir --}}
        <aside class="lg:sticky lg:top-6 lg:col-span-4">
            <section class="dash-card-forest rounded-3xl p-6 text-white" aria-labelledby="promo-ongkir-heading">
                <h2 id="promo-ongkir-heading" class="text-xl font-bold tracking-tight">Promo Ongkir</h2>
                <p class="mt-1 text-xs text-white/65">Radius delivery &amp; tarif pengiriman.</p>

                <form method="POST" action="{{ route('admin.koperasi.pengaturan.update') }}" class="mt-5 space-y-4">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="pondok_latitude" value="{{ $setting->pondok_latitude }}">
                    <input type="hidden" name="pondok_longitude" value="{{ $setting->pondok_longitude }}">

                    <div>
                        <label for="promo_mode" class="mb-1.5 block text-xs font-semibold text-white/85">Mode Promo Ongkir</label>
                        <select id="promo_mode" name="promo_mode" class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                            @foreach ($promoModes as $value => $label)
                                <option value="{{ $value }}" @selected(old('promo_mode', $setting->promo_mode) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="tarif_normal" class="mb-1.5 block text-xs font-semibold text-white/85">Tarif Ongkir Normal (Rp)</label>
                        <input id="tarif_normal" name="tarif_normal" type="number" min="0" required value="{{ old('tarif_normal', $setting->tarif_normal) }}" class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                    </div>

                    <div>
                        <label for="max_radius_km" class="mb-1.5 block text-xs font-semibold text-white/85">Batas Maks. Delivery (km)</label>
                        <input id="max_radius_km" name="max_radius_km" type="number" step="0.1" min="0.5" required value="{{ old('max_radius_km', $setting->max_radius_km) }}" class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                    </div>

                    <div id="promo-extra-fields" class="space-y-4">
                        <div>
                            <label for="gratis_radius_km" class="mb-1.5 block text-xs font-semibold text-white/85">Gratis Ongkir Radius (km)</label>
                            <input id="gratis_radius_km" name="gratis_radius_km" type="number" step="0.1" min="0" value="{{ old('gratis_radius_km', $setting->gratis_radius_km) }}" class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                        </div>
                        <div>
                            <label for="min_belanja_gratis" class="mb-1.5 block text-xs font-semibold text-white/85">Min. Belanja Gratis Ongkir (Rp)</label>
                            <input id="min_belanja_gratis" name="min_belanja_gratis" type="number" min="0" value="{{ old('min_belanja_gratis', $setting->min_belanja_gratis) }}" class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                        </div>
                    </div>

                    <button type="submit" class="btn-dash-orange w-full rounded-xl px-5 py-3 text-sm font-semibold text-white">
                        Simpan Pengaturan &#10003;
                    </button>
                </form>
            </section>
        </aside>
    </div>

    {{-- MODAL TAMBAH PRODUK --}}
    <div id="create-produk-modal" class="fixed inset-0 z-[80] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="create-produk-title">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeCreateProdukModal()"></div>
        <div class="relative z-10 max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-[#0f3b2e] p-6 text-white shadow-2xl ring-1 ring-white/10">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 id="create-produk-title" class="text-xl font-bold">Tambah Produk Baru</h3>
                    <p class="mt-0.5 text-xs text-white/65">Lengkapi detail produk beserta titik fokus fotonya.</p>
                </div>
                <button type="button" onclick="closeCreateProdukModal()" class="rounded-full px-2 py-1 text-sm text-white/70 hover:bg-white/10 hover:text-white">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin.koperasi.store') }}" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf

                <div class="sm:col-span-2">
                    <label for="create-nama" class="mb-1.5 block text-xs font-semibold text-white/85">Nama Produk</label>
                    <input id="create-nama" name="nama_produk" type="text" required maxlength="120" class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                </div>

                <div>
                    <label for="create-kategori" class="mb-1.5 block text-xs font-semibold text-white/85">Kategori</label>
                    <input id="create-kategori" name="kategori" type="text" maxlength="60" placeholder="Contoh: Sembako" class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                </div>

                <div>
                    <label for="create-satuan" class="mb-1.5 block text-xs font-semibold text-white/85">Satuan</label>
                    <input id="create-satuan" name="satuan" type="text" maxlength="30" placeholder="pcs / kg / bungkus" value="pcs" class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                </div>

                <div>
                    <label for="create-harga" class="mb-1.5 block text-xs font-semibold text-white/85">Harga (Rp)</label>
                    <input id="create-harga" name="harga" type="number" min="0" required class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                </div>

                <div>
                    <label for="create-stok" class="mb-1.5 block text-xs font-semibold text-white/85">Stok</label>
                    <input id="create-stok" name="stok" type="number" min="0" required class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                </div>

                <div class="sm:col-span-2">
                    <label for="create-deskripsi" class="mb-1.5 block text-xs font-semibold text-white/85">Deskripsi (opsional)</label>
                    <textarea id="create-deskripsi" name="deskripsi" rows="2" class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]"></textarea>
                </div>

                <div class="sm:col-span-2">
                    <label for="create-gambar-input" class="mb-1.5 block text-xs font-semibold text-white/85">Foto Produk (opsional)</label>
                    <input id="create-gambar-input" name="gambar" type="file" accept="image/*" class="w-full rounded-xl bg-white/10 px-3 py-2 text-xs text-white file:mr-3 file:rounded-lg file:border-0 file:bg-[#e58632] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">

                    {{-- Picker Titik Fokus Foto --}}
                    <div class="mt-3 rounded-2xl bg-black/20 p-3">
                        <p class="mb-2 text-xs font-semibold text-white/85">Posisi Fokus Foto (klik bagian foto yang ingin ditampilkan)</p>
                        <input type="hidden" name="gambar_posisi" id="create-gambar-posisi" value="50% 50%">
                        <div class="flex items-center gap-4">
                            <div
                                id="create-focal-box"
                                class="relative h-28 w-28 shrink-0 cursor-crosshair overflow-hidden rounded-xl border border-white/25 bg-white/10"
                                title="Klik untuk menentukan fokus foto"
                            >
                                <img id="create-focal-img" src="" alt="" class="hidden h-full w-full object-cover pointer-events-none" style="object-position: 50% 50%;">
                                <span id="create-focal-empty" class="grid h-full w-full place-items-center px-2 text-center text-[10px] text-white/60">Pilih foto dulu</span>
                                <span
                                    id="create-focal-dot"
                                    class="pointer-events-none absolute hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white bg-[#e58632] shadow"
                                    style="left: 50%; top: 50%;"
                                ></span>
                            </div>
                            <div class="space-y-1.5 text-[11px] text-white/75">
                                <p>Titik aktif: <strong id="create-focal-label" class="text-amber-300">50% 50%</strong></p>
                                <div class="flex flex-wrap gap-1.5">
                                    <button type="button" onclick="setFocalPreset('create', '50% 15%')" class="rounded-lg bg-white/15 px-2.5 py-1 hover:bg-white/25">Atas</button>
                                    <button type="button" onclick="setFocalPreset('create', '50% 50%')" class="rounded-lg bg-white/15 px-2.5 py-1 hover:bg-white/25">Tengah</button>
                                    <button type="button" onclick="setFocalPreset('create', '50% 85%')" class="rounded-lg bg-white/15 px-2.5 py-1 hover:bg-white/25">Bawah</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-1 sm:col-span-2">
                    <button type="button" onclick="closeCreateProdukModal()" class="rounded-xl border border-white/25 px-4 py-2 text-xs font-semibold text-white/85 hover:bg-white/10">Batal</button>
                    <button type="submit" class="btn-dash-orange rounded-xl px-5 py-2 text-xs font-semibold text-white">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT PRODUK --}}
    <div id="edit-produk-modal" class="fixed inset-0 z-[80] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="edit-produk-title">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeEditProdukModal()"></div>
        <div class="relative z-10 max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-[#0f3b2e] p-6 text-white shadow-2xl ring-1 ring-white/10">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 id="edit-produk-title" class="text-xl font-bold">Edit Produk</h3>
                    <p class="mt-0.5 text-xs text-white/65">Perbarui detail produk dan atur posisi fokus foto.</p>
                </div>
                <button type="button" onclick="closeEditProdukModal()" class="rounded-full px-2 py-1 text-sm text-white/70 hover:bg-white/10 hover:text-white">&times;</button>
            </div>

            <form id="edit-produk-form" method="POST" action="" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PATCH')

                <div class="sm:col-span-2">
                    <label for="edit-nama" class="mb-1.5 block text-xs font-semibold text-white/85">Nama Produk</label>
                    <input id="edit-nama" name="nama_produk" type="text" required maxlength="120" class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                </div>

                <div>
                    <label for="edit-kategori" class="mb-1.5 block text-xs font-semibold text-white/85">Kategori</label>
                    <input id="edit-kategori" name="kategori" type="text" maxlength="60" class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                </div>

                <div>
                    <label for="edit-satuan" class="mb-1.5 block text-xs font-semibold text-white/85">Satuan</label>
                    <input id="edit-satuan" name="satuan" type="text" maxlength="30" class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                </div>

                <div>
                    <label for="edit-harga" class="mb-1.5 block text-xs font-semibold text-white/85">Harga (Rp)</label>
                    <input id="edit-harga" name="harga" type="number" min="0" required class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                </div>

                <div>
                    <label for="edit-stok" class="mb-1.5 block text-xs font-semibold text-white/85">Stok</label>
                    <input id="edit-stok" name="stok" type="number" min="0" required class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                </div>

                <div class="sm:col-span-2">
                    <label for="edit-deskripsi" class="mb-1.5 block text-xs font-semibold text-white/85">Deskripsi (opsional)</label>
                    <textarea id="edit-deskripsi" name="deskripsi" rows="2" class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]"></textarea>
                </div>

                <div class="sm:col-span-2">
                    <label for="edit-gambar-input" class="mb-1.5 block text-xs font-semibold text-white/85">Ganti Foto Produk (opsional)</label>
                    <input id="edit-gambar-input" name="gambar" type="file" accept="image/*" class="w-full rounded-xl bg-white/10 px-3 py-2 text-xs text-white file:mr-3 file:rounded-lg file:border-0 file:bg-[#e58632] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">

                    {{-- Picker Titik Fokus Foto --}}
                    <div class="mt-3 rounded-2xl bg-black/20 p-3">
                        <p class="mb-2 text-xs font-semibold text-white/85">Posisi Fokus Foto (klik bagian foto yang ingin ditampilkan)</p>
                        <input type="hidden" name="gambar_posisi" id="edit-gambar-posisi" value="50% 50%">
                        <div class="flex items-center gap-4">
                            <div
                                id="edit-focal-box"
                                class="relative h-28 w-28 shrink-0 cursor-crosshair overflow-hidden rounded-xl border border-white/25 bg-white/10"
                                title="Klik untuk menentukan fokus foto"
                            >
                                <img id="edit-focal-img" src="" alt="" class="hidden h-full w-full object-cover pointer-events-none" style="object-position: 50% 50%;">
                                <span id="edit-focal-empty" class="grid h-full w-full place-items-center px-2 text-center text-[10px] text-white/60">Belum ada foto</span>
                                <span
                                    id="edit-focal-dot"
                                    class="pointer-events-none absolute hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white bg-[#e58632] shadow"
                                    style="left: 50%; top: 50%;"
                                ></span>
                            </div>
                            <div class="space-y-1.5 text-[11px] text-white/75">
                                <p>Titik aktif: <strong id="edit-focal-label" class="text-amber-300">50% 50%</strong></p>
                                <div class="flex flex-wrap gap-1.5">
                                    <button type="button" onclick="setFocalPreset('edit', '50% 15%')" class="rounded-lg bg-white/15 px-2.5 py-1 hover:bg-white/25">Atas</button>
                                    <button type="button" onclick="setFocalPreset('edit', '50% 50%')" class="rounded-lg bg-white/15 px-2.5 py-1 hover:bg-white/25">Tengah</button>
                                    <button type="button" onclick="setFocalPreset('edit', '50% 85%')" class="rounded-lg bg-white/15 px-2.5 py-1 hover:bg-white/25">Bawah</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <label class="flex items-center gap-2 text-xs text-white/90 sm:col-span-2">
                    <input type="hidden" name="is_active" value="0">
                    <input id="edit-active" type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-white/30 text-[#e58632]">
                    Tampilkan produk (Aktif)
                </label>

                <div class="flex justify-end gap-2 pt-1 sm:col-span-2">
                    <button type="button" onclick="closeEditProdukModal()" class="rounded-xl border border-white/25 px-4 py-2 text-xs font-semibold text-white/85 hover:bg-white/10">Batal</button>
                    <button type="submit" class="btn-dash-orange rounded-xl px-5 py-2 text-xs font-semibold text-white">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCreateProdukModal() {
            showFocalPreview('create', '', '50% 50%');
            const m = document.getElementById('create-produk-modal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }
        function closeCreateProdukModal() {
            const m = document.getElementById('create-produk-modal');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }
        function closeEditProdukModal() {
            const m = document.getElementById('edit-produk-modal');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        function applyFocalPosition(prefix, pos) {
            const safe = /^\d{1,3}%\s+\d{1,3}%$/.test(pos || '') ? pos : '50% 50%';
            const [x, y] = safe.split(/\s+/);
            const input = document.getElementById(`${prefix}-gambar-posisi`);
            const img = document.getElementById(`${prefix}-focal-img`);
            const dot = document.getElementById(`${prefix}-focal-dot`);
            const label = document.getElementById(`${prefix}-focal-label`);
            if (input) input.value = safe;
            if (img) img.style.objectPosition = safe;
            if (dot) { dot.style.left = x; dot.style.top = y; }
            if (label) label.textContent = safe;
        }
        function setFocalPreset(prefix, pos) {
            applyFocalPosition(prefix, pos);
        }
        function showFocalPreview(prefix, url, pos = '50% 50%') {
            const img = document.getElementById(`${prefix}-focal-img`);
            const empty = document.getElementById(`${prefix}-focal-empty`);
            const dot = document.getElementById(`${prefix}-focal-dot`);
            if (!img) return;
            if (url) {
                img.src = url;
                img.classList.remove('hidden');
                if (empty) empty.classList.add('hidden');
                if (dot) dot.classList.remove('hidden');
                applyFocalPosition(prefix, pos);
            } else {
                img.classList.add('hidden');
                if (empty) empty.classList.remove('hidden');
                if (dot) dot.classList.add('hidden');
                applyFocalPosition(prefix, '50% 50%');
            }
        }
        function bindFocalPicker(prefix) {
            const box = document.getElementById(`${prefix}-focal-box`);
            if (!box) return;
            box.addEventListener('click', (e) => {
                const img = document.getElementById(`${prefix}-focal-img`);
                if (!img || img.classList.contains('hidden')) return;
                const rect = box.getBoundingClientRect();
                const x = Math.max(0, Math.min(100, Math.round(((e.clientX - rect.left) / rect.width) * 100)));
                const y = Math.max(0, Math.min(100, Math.round(((e.clientY - rect.top) / rect.height) * 100)));
                applyFocalPosition(prefix, `${x}% ${y}%`);
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            bindFocalPicker('create');
            bindFocalPicker('edit');

            document.getElementById('create-gambar-input')?.addEventListener('change', (e) => {
                const f = e.target.files?.[0];
                if (f) showFocalPreview('create', URL.createObjectURL(f), '50% 50%');
            });
            document.getElementById('edit-gambar-input')?.addEventListener('change', (e) => {
                const f = e.target.files?.[0];
                if (f) showFocalPreview('edit', URL.createObjectURL(f), '50% 50%');
            });

            document.querySelectorAll('[data-produk-edit-btn]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    document.getElementById('edit-produk-form').action = btn.dataset.updateUrl;
                    document.getElementById('edit-nama').value = btn.dataset.nama || '';
                    document.getElementById('edit-kategori').value = btn.dataset.kategori || '';
                    document.getElementById('edit-satuan').value = btn.dataset.satuan || 'pcs';
                    document.getElementById('edit-harga').value = btn.dataset.harga || '0';
                    document.getElementById('edit-stok').value = btn.dataset.stok || '0';
                    document.getElementById('edit-deskripsi').value = btn.dataset.deskripsi || '';
                    document.getElementById('edit-active').checked = btn.dataset.active === '1';
                    showFocalPreview('edit', btn.dataset.gambar || '', btn.dataset.gambarPosisi || '50% 50%');
                    const m = document.getElementById('edit-produk-modal');
                    m.classList.remove('hidden');
                    m.classList.add('flex');
                });
            });

            // Toggle extra promo ongkir fields
            const promoMode = document.getElementById('promo_mode');
            const extra = document.getElementById('promo-extra-fields');
            const syncPromo = () => {
                if (!promoMode || !extra) return;
                extra.classList.toggle('hidden', promoMode.value === 'normal');
            };
            promoMode?.addEventListener('change', syncPromo);
            syncPromo();

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeCreateProdukModal();
                    closeEditProdukModal();
                }
            });
        });
    </script>
</x-layouts.dashboard>
