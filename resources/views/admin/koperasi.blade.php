@use('Illuminate\Support\Facades\Storage')

<x-layouts.dashboard
    title="Manajemen Koperasi"
    subtitle="Kelola katalog produk kopontren, promo ongkir, dan pesanan masuk."
    :hide-header="true"
>
    {{-- 3 Kartu Ringkasan Atas --}}
    <section class="grid gap-4 sm:grid-cols-3" aria-label="Ringkasan koperasi">
        <article class="dash-card-forest dash-card-kpi flex items-baseline gap-3 rounded-2xl px-6 py-5 text-white">
            <p class="relative z-10 text-2xl font-bold tabular-nums sm:text-3xl">{{ $summary['produkAktif'] }}</p>
            <p class="relative z-10 text-xs font-medium text-white/85 sm:text-sm">Produk aktif</p>
        </article>

        <article class="dash-card-forest dash-card-kpi flex items-baseline gap-3 rounded-2xl px-6 py-5 text-white">
            <p class="relative z-10 text-2xl font-bold tabular-nums sm:text-3xl">{{ $summary['pesananMenunggu'] }}</p>
            <p class="relative z-10 text-xs font-medium text-white/85 sm:text-sm">Pesanan menunggu</p>
        </article>

        <article class="dash-card-forest dash-card-kpi flex items-baseline gap-3 rounded-2xl px-6 py-5 text-white">
            <p class="relative z-10 text-2xl font-bold tabular-nums sm:text-3xl">
                <x-rupiah :value="$summary['totalSelesai']" />
            </p>
            <p class="relative z-10 text-xs font-medium text-white/85 sm:text-sm">Nilai pesanan selesai</p>
        </article>
    </section>

    {{-- Grid Utama: Katalog & Pesanan (Kiri) + Promo Ongkir (Kanan) --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-12 lg:items-start">
        {{-- KOLOM KIRI --}}
        <div class="space-y-6 lg:col-span-8">
            {{-- 1. Katalog Produk (dengan tombol + Tambah Produk di dalam header container) --}}
            <section class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="katalog-heading">
                <div class="relative z-10 flex flex-wrap items-center justify-between gap-3">
                    <h2 id="katalog-heading" class="text-xl font-bold tracking-tight">Katalog Produk</h2>
                    <button
                        type="button"
                        data-produk-create-open
                        class="btn-dash-orange inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-bold shadow-sm"
                    >
                        <x-icon name="plus" class="h-4 w-4" />
                        Tambah Produk
                    </button>
                </div>

                <div class="relative z-10 mt-4 overflow-x-auto">
                    <table class="w-full min-w-[620px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-white/15 text-xs font-semibold text-white/75">
                                <th scope="col" class="pb-2.5 pr-4">Produk</th>
                                <th scope="col" class="pb-2.5 pr-4">Harga</th>
                                <th scope="col" class="pb-2.5 pr-4">Stok</th>
                                <th scope="col" class="pb-2.5 pr-4">Status</th>
                                <th scope="col" class="pb-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse ($products as $product)
                                <tr>
                                    <td class="py-3.5 pr-4">
                                        <p class="font-semibold text-white">{{ $product->nama_produk }}</p>
                                    </td>
                                    <td class="py-3.5 pr-4 font-semibold tabular-nums text-white/95">
                                        <x-rupiah :value="$product->harga" />
                                    </td>
                                    <td class="py-3.5 pr-4 tabular-nums text-white/90">{{ $product->stok }}</td>
                                    <td class="py-3.5 pr-4">
                                        <span @class([
                                            'inline-flex rounded-full px-3 py-0.5 text-xs font-bold',
                                            'bg-[#16a34a] text-white' => $product->is_active,
                                            'bg-white/20 text-white/80' => ! $product->is_active,
                                        ])>
                                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 text-right">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <button
                                                type="button"
                                                data-produk-edit-open
                                                data-action="{{ route('admin.koperasi.update', $product) }}"
                                                data-nama="{{ $product->nama_produk }}"
                                                data-harga="{{ $product->harga }}"
                                                data-stok="{{ $product->stok }}"
                                                data-deskripsi="{{ $product->deskripsi ?? '' }}"
                                                data-active="{{ $product->is_active ? '1' : '0' }}"
                                                class="rounded-lg bg-white px-3 py-1 text-xs font-bold text-[#0f3b2e] transition hover:bg-pine-50"
                                            >
                                                Edit
                                            </button>

                                            <form method="POST" action="{{ route('admin.koperasi.toggle', $product) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    @class([
                                                        'rounded-lg px-3 py-1 text-xs font-bold transition',
                                                        'bg-[#9e1b1b] text-white hover:bg-[#7f1515]' => $product->is_active,
                                                        'bg-[#bbf7d0] text-[#0f3b2e] hover:bg-[#86efac]' => ! $product->is_active,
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
                                    <td colspan="5" class="py-10 text-center text-sm text-white/75">
                                        Belum ada produk. Klik tombol <strong>+ Tambah Produk</strong> di kanan atas untuk menambahkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($products->total() > 0)
                    <div class="relative z-10 mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-white/10 pt-4 text-xs text-white/80">
                        <p>
                            Produk {{ $products->firstItem() }}–{{ $products->lastItem() }} dari {{ $products->total() }}
                        </p>
                        <div class="flex items-center gap-2">
                            @if (! $products->onFirstPage())
                                <a href="{{ $products->previousPageUrl() }}" class="rounded-xl bg-white/15 px-3.5 py-2 font-semibold text-white transition hover:bg-white/25">
                                    ← Sebelumnya
                                </a>
                            @endif
                            @if ($products->hasMorePages())
                                <a href="{{ $products->nextPageUrl() }}" class="rounded-xl bg-white/20 px-4 py-2 font-semibold text-white transition hover:bg-white/30">
                                    Selanjutnya →
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </section>

            {{-- 2. Pesanan Masuk --}}
            <section class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="pesanan-heading">
                <div class="relative z-10 flex flex-wrap items-center justify-between gap-2">
                    <h2 id="pesanan-heading" class="text-xl font-bold tracking-tight">Pesanan Masuk</h2>
                    <span class="rounded-full bg-white/15 px-3 py-0.5 text-xs font-semibold text-white">
                        {{ $orders->count() }} pesanan
                    </span>
                </div>

                <div class="dash-scroll-light relative z-10 mt-4 pr-2" style="max-height: 360px; overflow: auto;">
                    <table class="w-full min-w-[680px] text-left text-sm">
                        <thead class="sticky top-0 z-10" style="background-color: #103d30;">
                            <tr class="border-b border-white/15 text-xs font-semibold text-white/75">
                                <th scope="col" class="pb-2.5 pr-4">Pesanan</th>
                                <th scope="col" class="pb-2.5 pr-4">Pemesan</th>
                                <th scope="col" class="pb-2.5 pr-4">Item &amp; Pengambilan</th>
                                <th scope="col" class="pb-2.5 pr-4">Total &amp; Bukti</th>
                                <th scope="col" class="pb-2.5 text-right">Status / Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse ($orders as $order)
                                <tr>
                                    <td class="py-3.5 pr-4">
                                        <p class="font-mono text-xs font-bold text-white">{{ $order->kodePesanan() }}</p>
                                        <p class="text-[11px] text-white/65">{{ $order->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</p>
                                    </td>
                                    <td class="py-3.5 pr-4">
                                        <p class="font-semibold text-white">{{ $order->pemesanLabel() }}</p>
                                        <p class="text-[11px] text-white/65">{{ $order->tipePembeliLabel() }}</p>
                                    </td>
                                    <td class="py-3.5 pr-4 text-xs text-white/85">
                                        <p>{{ $order->items->count() }} item · {{ $order->pengambilanLabel() }}</p>
                                        @if ($order->nama_santri_tujuan)
                                            <p class="text-white/65">Untuk: {{ $order->nama_santri_tujuan }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3.5 pr-4">
                                        <p class="font-bold tabular-nums text-white"><x-rupiah :value="$order->total_harga" /></p>
                                        @if ($order->bukti_pembayaran)
                                            <a
                                                href="{{ Storage::disk('public')->url($order->bukti_pembayaran) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="mt-1 inline-flex items-center gap-1 rounded-full bg-white px-2.5 py-0.5 text-[11px] font-bold text-[#0f3b2e]"
                                            >
                                                <x-icon name="eye" class="h-3 w-3" />
                                                Bukti
                                            </a>
                                        @endif
                                    </td>
                                    <td class="py-3.5 text-right">
                                        <form method="POST" action="{{ route('admin.koperasi.pesanan.status', $order) }}" class="inline-flex flex-col items-end gap-1.5">
                                            @csrf
                                            @method('PATCH')
                                            <span @class([
                                                'rounded-full px-2.5 py-0.5 text-[11px] font-bold',
                                                'bg-[#fde68a] text-[#78350f]' => $order->status->value === 'pending',
                                                'bg-[#bbf7d0] text-[#0f3b2e]' => $order->status->value === 'selesai',
                                                'bg-red-200 text-red-900' => $order->status->value === 'dibatalkan',
                                            ])>
                                                {{ $order->status->label() }}
                                            </span>
                                            @if ($order->status->value === 'pending')
                                                <div class="flex gap-1">
                                                    <button type="submit" name="status" value="selesai" class="rounded-full bg-[#bbf7d0] px-2.5 py-0.5 text-[11px] font-bold text-[#0f3b2e]">Selesai</button>
                                                    <button type="submit" name="status" value="dibatalkan" class="rounded-full bg-[#9e1b1b] px-2.5 py-0.5 text-[11px] font-bold text-white">Batal</button>
                                                </div>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-sm text-white/75">
                                        Belum ada pesanan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        {{-- KOLOM KANAN: Promo Ongkir --}}
        <section class="dash-card-forest rounded-3xl p-6 text-white lg:sticky lg:top-6 lg:col-span-4" aria-labelledby="promo-ongkir-heading">
            <div class="relative z-10">
                <h2 id="promo-ongkir-heading" class="text-xl font-bold tracking-tight">Promo Ongkir</h2>
                <p class="mt-0.5 text-xs text-white/75">Radius delivery</p>

                <span class="mt-3 inline-flex rounded-lg bg-[#f6e3a8] px-3 py-1 text-xs font-bold text-[#614808]">
                    {{ ($setting->promo_aktif && $setting->promo_mode !== 'normal') ? ($promoModes[$setting->promo_mode] ?? 'Promo Aktif') : 'Tarif Normal' }}
                </span>

                <form method="POST" action="{{ route('admin.koperasi.pengaturan.update') }}" class="mt-5 space-y-4">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="pondok_latitude" value="{{ old('pondok_latitude', $setting->pondok_latitude) }}">
                    <input type="hidden" name="pondok_longitude" value="{{ old('pondok_longitude', $setting->pondok_longitude) }}">
                    <input type="hidden" id="promo_aktif_input" name="promo_aktif" value="{{ old('promo_aktif', ($setting->promo_aktif && $setting->promo_mode !== 'normal') ? '1' : '0') }}">

                    <div>
                        <label for="promo_mode" class="mb-1.5 block text-xs font-semibold text-white">Mode Promo Ongkir</label>
                        <select
                            id="promo_mode"
                            name="promo_mode"
                            class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:ring-2 focus:ring-[#e58632]"
                        >
                            @foreach ($promoModes as $modeKey => $modeLabel)
                                <option value="{{ $modeKey }}" @selected(old('promo_mode', $setting->promo_mode) === $modeKey)>{{ $modeLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="tarif_normal" class="mb-1.5 block text-xs font-semibold text-white">Tarif Ongkir Normal (Rp)</label>
                        <input
                            id="tarif_normal"
                            name="tarif_normal"
                            type="number"
                            min="0"
                            step="500"
                            value="{{ old('tarif_normal', $setting->tarif_normal) }}"
                            required
                            class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:ring-2 focus:ring-[#e58632]"
                        >
                    </div>

                    <div>
                        <label for="max_radius_km" class="mb-1.5 block text-xs font-semibold text-white">Batas Maks. Delivery (km)</label>
                        <input
                            id="max_radius_km"
                            name="max_radius_km"
                            type="number"
                            min="0.5"
                            max="200"
                            step="0.5"
                            value="{{ old('max_radius_km', $setting->max_radius_km) }}"
                            required
                            class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:ring-2 focus:ring-[#e58632]"
                        >
                    </div>

                    <div data-promo-box="gratis_radius" class="{{ old('promo_mode', $setting->promo_mode) === 'gratis_radius' ? '' : 'hidden' }}">
                        <label for="promo_radius_km" class="mb-1.5 block text-xs font-semibold text-white">Radius Gratis Ongkir (km)</label>
                        <input id="promo_radius_km" name="promo_radius_km" type="number" min="0" step="0.5" value="{{ old('promo_radius_km', $setting->promo_radius_km) }}" class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink outline-none">
                    </div>

                    <div data-promo-box="gratis_min_belanja" class="{{ old('promo_mode', $setting->promo_mode) === 'gratis_min_belanja' ? '' : 'hidden' }}">
                        <label for="promo_min_belanja" class="mb-1.5 block text-xs font-semibold text-white">Minimal Belanja Gratis (Rp)</label>
                        <input id="promo_min_belanja" name="promo_min_belanja" type="number" min="0" step="1000" value="{{ old('promo_min_belanja', $setting->promo_min_belanja) }}" class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink outline-none">
                    </div>

                    <div data-promo-box="flat_promo" class="{{ old('promo_mode', $setting->promo_mode) === 'flat_promo' ? '' : 'hidden' }}">
                        <label for="tarif_flat_promo" class="mb-1.5 block text-xs font-semibold text-white">Tarif Flat Promo (Rp)</label>
                        <input id="tarif_flat_promo" name="tarif_flat_promo" type="number" min="0" step="500" value="{{ old('tarif_flat_promo', $setting->tarif_flat_promo) }}" class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink outline-none">
                    </div>

                    <button type="submit" class="btn-dash-orange flex min-h-[46px] w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold shadow-md">
                        Simpan Pengaturan
                        <x-icon name="check" class="h-4 w-4" />
                    </button>
                </form>
            </div>
        </section>
    </div>

    {{-- MODAL 1: Tambah Produk Baru --}}
    <div id="produk-create-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="produk-create-title">
        <div class="absolute inset-0 bg-[#06251a]/65 backdrop-blur-sm" data-produk-create-close aria-hidden="true"></div>
        <div class="relative z-10 max-h-[92vh] w-full max-w-lg overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-3 border-b border-pine-100 pb-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#2f6f58]">Katalog Kopontren</p>
                    <h3 id="produk-create-title" class="mt-1 text-lg font-bold text-[#0f3b2e]">Tambah Produk Baru</h3>
                </div>
                <button type="button" data-produk-create-close class="grid h-9 w-9 place-items-center rounded-full border border-pine-100 text-[#0f3b2e] hover:bg-pine-50" aria-label="Tutup">
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>

            <form method="POST" action="{{ route('admin.koperasi.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="add_nama_produk" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Nama Produk</label>
                    <input id="add_nama_produk" name="nama_produk" type="text" required placeholder="Contoh: Kitab Riyadhus Shalihin" class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="add_harga" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Harga (Rp)</label>
                        <input id="add_harga" name="harga" type="number" min="0" required placeholder="85000" class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                    </div>
                    <div>
                        <label for="add_stok" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Stok</label>
                        <input id="add_stok" name="stok" type="number" min="0" required placeholder="20" class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                    </div>
                </div>
                <div>
                    <label for="add_gambar" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Foto Produk (opsional)</label>
                    <input id="add_gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp" class="w-full rounded-xl border border-pine-200 px-3 py-2 text-xs text-ink">
                </div>
                <div>
                    <label for="add_deskripsi" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Deskripsi (opsional)</label>
                    <textarea id="add_deskripsi" name="deskripsi" rows="3" placeholder="Keterangan singkat produk..." class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]"></textarea>
                </div>
                <label class="flex items-center gap-2 text-xs font-semibold text-[#0f3b2e]">
                    <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded accent-[#0f3b2e]">
                    Langsung tampilkan di katalog (Aktif)
                </label>

                <div class="flex items-center justify-end gap-2 border-t border-pine-100 pt-4">
                    <button type="button" data-produk-create-close class="rounded-full border border-pine-200 px-4 py-2 text-xs font-semibold text-[#0f3b2e] hover:bg-pine-50">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full bg-[#0f3b2e] px-5 py-2 text-xs font-semibold text-white hover:bg-[#14503f]">
                        Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 2: Edit Produk --}}
    <div id="produk-edit-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="produk-edit-title">
        <div class="absolute inset-0 bg-[#06251a]/65 backdrop-blur-sm" data-produk-edit-close aria-hidden="true"></div>
        <div class="relative z-10 max-h-[92vh] w-full max-w-lg overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-3 border-b border-pine-100 pb-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#2f6f58]">Perbarui Produk</p>
                    <h3 id="produk-edit-title" class="mt-1 text-lg font-bold text-[#0f3b2e]">Edit Produk</h3>
                </div>
                <button type="button" data-produk-edit-close class="grid h-9 w-9 place-items-center rounded-full border border-pine-100 text-[#0f3b2e] hover:bg-pine-50" aria-label="Tutup">
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>

            <form id="produk-edit-form" method="POST" action="#" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label for="edit_nama_produk" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Nama Produk</label>
                    <input id="edit_nama_produk" name="nama_produk" type="text" required class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="edit_harga" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Harga (Rp)</label>
                        <input id="edit_harga" name="harga" type="number" min="0" required class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                    </div>
                    <div>
                        <label for="edit_stok" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Stok</label>
                        <input id="edit_stok" name="stok" type="number" min="0" required class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                    </div>
                </div>
                <div>
                    <label for="edit_gambar" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Ganti Foto (opsional)</label>
                    <input id="edit_gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp" class="w-full rounded-xl border border-pine-200 px-3 py-2 text-xs text-ink">
                </div>
                <div>
                    <label for="edit_deskripsi" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Deskripsi</label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="3" class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]"></textarea>
                </div>
                <label class="flex items-center gap-2 text-xs font-semibold text-[#0f3b2e]">
                    <input id="edit_is_active" type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded accent-[#0f3b2e]">
                    Produk aktif di katalog
                </label>

                <div class="flex items-center justify-end gap-2 border-t border-pine-100 pt-4">
                    <button type="button" data-produk-edit-close class="rounded-full border border-pine-200 px-4 py-2 text-xs font-semibold text-[#0f3b2e] hover:bg-pine-50">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full bg-[#0f3b2e] px-5 py-2 text-xs font-semibold text-white hover:bg-[#14503f]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const createModal = document.getElementById('produk-create-modal');
            const editModal = document.getElementById('produk-edit-modal');
            const editForm = document.getElementById('produk-edit-form');

            const toggle = (modal, show) => {
                if (!modal) return;
                modal.classList.toggle('hidden', !show);
                modal.classList.toggle('flex', show);
                document.body.classList.toggle('overflow-hidden', show);
            };

            document.querySelectorAll('[data-produk-create-open]').forEach((b) => b.addEventListener('click', () => toggle(createModal, true)));
            document.querySelectorAll('[data-produk-create-close]').forEach((b) => b.addEventListener('click', () => toggle(createModal, false)));

            document.querySelectorAll('[data-produk-edit-open]').forEach((b) => {
                b.addEventListener('click', () => {
                    editForm.action = b.dataset.action || '#';
                    document.getElementById('edit_nama_produk').value = b.dataset.nama || '';
                    document.getElementById('edit_harga').value = b.dataset.harga || '0';
                    document.getElementById('edit_stok').value = b.dataset.stok || '0';
                    document.getElementById('edit_deskripsi').value = b.dataset.deskripsi || '';
                    document.getElementById('edit_is_active').checked = b.dataset.active === '1';
                    toggle(editModal, true);
                });
            });
            document.querySelectorAll('[data-produk-edit-close]').forEach((b) => b.addEventListener('click', () => toggle(editModal, false)));

            const modeSelect = document.getElementById('promo_mode');
            const promoAktif = document.getElementById('promo_aktif_input');
            const syncPromo = () => {
                if (!modeSelect) return;
                const val = modeSelect.value;
                if (promoAktif) promoAktif.value = val === 'normal' ? '0' : '1';
                document.querySelectorAll('[data-promo-box]').forEach((box) => {
                    box.classList.toggle('hidden', box.dataset.promoBox !== val);
                });
            };
            modeSelect?.addEventListener('change', syncPromo);

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    toggle(createModal, false);
                    toggle(editModal, false);
                }
            });
        })();
    </script>
</x-layouts.dashboard>
