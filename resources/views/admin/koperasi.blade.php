<x-layouts.dashboard
    title="Manajemen Koperasi"
    subtitle="Kelola katalog produk kopontren dan pantau pesanan belanja wali santri yang terhubung ke saldo E-Wallet."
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

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="produk-form-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="produk-form-heading" class="text-lg font-semibold tracking-tight text-pine-950">
                    {{ $editing ? 'Edit produk' : 'Tambah produk' }}
                </h2>
                <p class="mt-1 text-sm text-pine-900/55">
                    {{ $editing ? 'Perbarui data "'.$editing->nama_produk.'".' : 'Produk baru langsung tampil di katalog wali santri bila aktif dan stoknya tersedia.' }}
                </p>
            </div>

            @if ($editing)
                <a href="{{ route('admin.koperasi.index') }}" class="inline-flex items-center gap-1 rounded-full border border-pine-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-pine-700 transition hover:border-pine-300 hover:bg-pine-50">
                    <x-icon name="close" class="h-3.5 w-3.5" />
                    Batalkan edit
                </a>
            @endif
        </div>

        <form
            method="POST"
            action="{{ $editing ? route('admin.koperasi.update', $editing) : route('admin.koperasi.store') }}"
            class="grid gap-5 px-6 py-6 sm:grid-cols-2 xl:grid-cols-[2fr_1fr_1fr_auto] xl:items-end"
        >
            @csrf
            @if ($editing)
                @method('PATCH')
            @endif

            <x-form-input
                name="nama_produk"
                label="Nama produk"
                placeholder="Contoh: Beras Premium 5 kg"
                :value="$editing?->nama_produk"
                required
            />

            <x-form-input
                name="harga"
                label="Harga (Rp)"
                type="number"
                min="500"
                max="10000000"
                step="500"
                inputmode="numeric"
                placeholder="Contoh: 72000"
                :value="$editing?->harga"
                required
            />

            <x-form-input
                name="stok"
                label="Stok"
                type="number"
                min="0"
                max="100000"
                inputmode="numeric"
                placeholder="Contoh: 20"
                :value="$editing?->stok"
                required
            />

            <button type="submit" class="btn btn-primary w-full xl:w-auto">
                {{ $editing ? 'Simpan perubahan' : 'Tambah produk' }}
                <x-icon :name="$editing ? 'check' : 'plus'" class="h-4 w-4" />
            </button>

            <div class="sm:col-span-2 xl:col-span-3">
                <label for="deskripsi" class="mb-2 block text-sm font-semibold text-pine-900">Deskripsi</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="2"
                    maxlength="1000"
                    placeholder="Keterangan singkat produk (opsional)"
                    @class([
                        'w-full rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition placeholder:text-pine-900/35 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15',
                        'border-red-300' => $errors->has('deskripsi'),
                        'border-pine-200' => ! $errors->has('deskripsi'),
                    ])
                >{{ old('deskripsi', $editing?->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm font-medium text-pine-900/70 sm:col-span-2 xl:col-span-1 xl:pb-2">
                <input type="hidden" name="is_active" value="0">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked(old('is_active', $editing?->is_active ?? true))
                    class="h-4 w-4 rounded border-pine-300 text-pine-700 focus:ring-pine-500"
                >
                Produk aktif
            </label>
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
                                <p class="font-semibold text-pine-950">{{ $product->nama_produk }}</p>
                                @if ($product->deskripsi)
                                    <p class="mt-0.5 line-clamp-1 text-xs text-pine-900/50">{{ $product->deskripsi }}</p>
                                @endif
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
                                    <a href="{{ route('admin.koperasi.index', ['edit' => $product->id]) }}" class="inline-flex items-center gap-1 rounded-full border border-pine-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-pine-700 transition hover:border-pine-300 hover:bg-pine-50">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.koperasi.destroy', $product) }}" onsubmit="return confirm('{{ $product->orderItems_count > 0 ? 'Produk memiliki riwayat pesanan dan akan dinonaktifkan. Lanjutkan?' : 'Hapus produk ini dari katalog?' }}')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-red-600 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-red-700">
                                            <x-icon :name="$product->orderItems_count > 0 ? 'close' : 'trash'" class="h-3.5 w-3.5" />
                                            {{ $product->orderItems_count > 0 ? 'Nonaktifkan' : 'Hapus' }}
                                        </button>
                                    </form>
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
                <p class="mt-1 text-sm text-pine-900/55">Histori belanja wali santri di koperasi pondok.</p>
            </div>
            <span class="badge bg-pine-50 text-pine-700">
                <x-icon name="package" class="h-3.5 w-3.5" />
                {{ $orders->count() }} pesanan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[960px] text-left text-sm">
                <thead>
                    <tr class="border-b border-pine-100 bg-pine-50/60 text-[11px] font-semibold uppercase tracking-[0.1em] text-pine-900/50">
                        <th scope="col" class="px-6 py-3">Pesanan</th>
                        <th scope="col" class="px-6 py-3">Wali Santri</th>
                        <th scope="col" class="px-6 py-3">Item</th>
                        <th scope="col" class="px-6 py-3">Total</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pine-100">
                    @forelse ($orders as $order)
                        @php
                            $transisi = match ($order->status->value) {
                                'pending' => ['diproses' => 'Diproses', 'dibatalkan' => 'Batalkan'],
                                'diproses' => ['selesai' => 'Selesai', 'dibatalkan' => 'Batalkan'],
                                default => [],
                            };
                        @endphp

                        <tr class="transition hover:bg-pine-50/40">
                            <td class="px-6 py-4">
                                <p class="font-mono text-xs font-semibold text-pine-900/70">{{ $order->kodePesanan() }}</p>
                                <p class="mt-0.5 text-[11px] text-pine-900/45">
                                    {{ $order->created_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                </p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-pine-950">{{ $order->user->name }}</p>
                                <p class="mt-0.5 text-xs text-pine-900/50">{{ $order->user->email }}</p>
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
                            </td>
                            <td class="px-6 py-4">
                                @if ($transisi === [])
                                    <p class="text-right text-[11px] font-semibold text-pine-900/40">Final</p>
                                @else
                                    <form method="POST" action="{{ route('admin.koperasi.pesanan.status', $order) }}" class="flex items-center justify-end gap-1.5">
                                        @csrf
                                        @method('PATCH')

                                        <select
                                            name="status"
                                            aria-label="Status baru untuk {{ $order->kodePesanan() }}"
                                            class="rounded-xl border border-pine-200 bg-white px-2.5 py-1.5 text-xs text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15"
                                        >
                                            @foreach ($transisi as $value => $label)
                                                <option value="{{ $value }}">{{ $label }}</option>
                                            @endforeach
                                        </select>

                                        <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-pine-700 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-pine-800">
                                            <x-icon name="check" class="h-3.5 w-3.5" />
                                            Simpan
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-pine-50 text-pine-700">
                                    <x-icon name="package" class="h-6 w-6" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-pine-950">Belum ada pesanan</p>
                                <p class="mt-1 text-xs text-pine-900/50">Pesanan wali santri akan muncul di sini setelah checkout koperasi.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.dashboard>
