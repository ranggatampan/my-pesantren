<x-layouts.dashboard
    title="Traktir Santri"
    subtitle="Belanja kebutuhan santri langsung dari saldo E-Wallet."
    :hide-header="true"
>
    <style>
        @keyframes cartBounce {
            0%   { transform: scale(1); }
            30%  { transform: scale(1.28) rotate(-8deg); }
            60%  { transform: scale(0.92) rotate(6deg); }
            100% { transform: scale(1) rotate(0deg); }
        }
        .cart-bounce {
            animation: cartBounce 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .fly-clone {
            position: fixed;
            z-index: 9999;
            pointer-events: none;
            border-radius: 14px;
            object-fit: cover;
            box-shadow: 0 18px 36px rgba(0, 0, 0, 0.35);
            transition: transform 0.72s cubic-bezier(0.22, 0.9, 0.32, 1), opacity 0.72s ease;
        }
    </style>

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
                Pesanan belum berhasil:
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
            <p class="font-semibold">Layanan Traktir Santri belum aktif.</p>
            <p class="mt-1 text-xs text-amber-900/80">
                Pendaftaran santri Anda masih menunggu verifikasi admin. Fitur belanja koperasi aktif otomatis setelah disetujui.
            </p>
        </div>
    @endif

    {{-- Container Utama Hijau Tua --}}
    <section class="overflow-hidden rounded-3xl bg-[#0f3b2e] text-white shadow-xl">
        <div class="relative overflow-hidden px-6 pb-6 pt-7 sm:px-8">
            <img
                src="{{ asset('images/hero-pesantren.jpg') }}"
                alt=""
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-20"
            >
            <div
                class="pointer-events-none absolute inset-0"
                style="background: linear-gradient(180deg, rgba(15, 59, 46, 0.55) 0%, #0f3b2e 100%);"
                aria-hidden="true"
            ></div>

            <div class="relative z-10 flex items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Koperasi Pondok</h1>
                    <p class="mt-4 text-xs text-white/75">Sisa Saldo Anda</p>
                    <p class="mt-0.5 text-3xl font-bold tracking-tight sm:text-4xl">
                        Rp {{ number_format((int) $wallet->saldo, 0, ',', '.') }}
                    </p>
                </div>

                {{-- Ikon Keranjang Target Animasi --}}
                <button
                    id="cart-icon-btn"
                    type="button"
                    onclick="openOrdersModal()"
                    class="relative grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-white/15 text-white backdrop-blur-sm transition hover:bg-white/25"
                    aria-label="Lihat keranjang dan riwayat pesanan"
                >
                    <x-icon name="shopping-bag" class="h-6 w-6" />
                    <span
                        id="cart-badge-count"
                        @class([
                            'absolute -right-1 -top-1 grid h-5 min-w-[20px] place-items-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white shadow',
                            'hidden' => $activeOrdersCount === 0,
                        ])
                        data-base-orders="{{ $activeOrdersCount }}"
                    >
                        {{ $activeOrdersCount }}
                    </span>
                </button>
            </div>

            <div class="relative z-10 mt-6">
                <h2 class="text-lg font-bold tracking-tight">Belanja Kebutuhan Santri</h2>
                <p class="mt-0.5 text-xs text-white/75">Pembelian langsung dibayar dari saldo E-Wallet Anda.</p>
            </div>
        </div>

        {{-- Grid Produk Putih --}}
        <div class="px-5 pb-6 sm:px-7 sm:pb-7">
            <div class="rounded-2xl bg-white p-4 text-slate-900 shadow-inner sm:p-5">
                @if ($products->isEmpty())
                    <div class="py-16 text-center">
                        <div class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-emerald-50 text-[#0f3b2e]">
                            <x-icon name="shopping-bag" class="h-6 w-6" />
                        </div>
                        <p class="mt-3 text-sm font-bold text-[#0f3b2e]">Belum ada produk tersedia.</p>
                        <p class="mt-1 text-xs text-slate-500">Produk dari admin koperasi akan tampil otomatis di sini.</p>
                    </div>
                @else
                    <div class="grid gap-4 grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 pr-1" style="max-height: 520px; overflow-y: auto;">
                        @foreach ($products as $product)
                            @php
                                $imageUrl = $product->gambarUrl();
                                $imagePos = $product->gambar_posisi ?: '50% 50%';
                            @endphp
                            <article class="flex flex-col rounded-2xl border border-slate-100 bg-[#fdfaf3] p-2.5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                                <div class="aspect-square overflow-hidden rounded-xl bg-slate-200">
                                    @if ($imageUrl)
                                        <img
                                            id="product-img-{{ $product->id }}"
                                            src="{{ $imageUrl }}"
                                            alt="{{ $product->nama_produk }}"
                                            loading="lazy"
                                            class="h-full w-full object-cover"
                                            style="object-position: {{ $imagePos }};"
                                        >
                                    @else
                                        <div id="product-img-{{ $product->id }}" class="grid h-full w-full place-items-center bg-gradient-to-br from-emerald-50 to-emerald-100 text-[#0f3b2e]/60">
                                            <x-icon :name="$product->ikon ?: 'shopping-bag'" class="h-8 w-8" />
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-2.5 flex-1">
                                    <h3 class="line-clamp-2 text-xs font-bold leading-snug text-[#0f3b2e]">
                                        {{ $product->nama_produk }}
                                    </h3>
                                    <p class="mt-0.5 text-xs font-semibold text-slate-700">
                                        Rp {{ number_format((int) $product->harga, 0, ',', '.') }}
                                    </p>
                                    <p class="mt-0.5 text-[10px] text-slate-500">
                                        Stok: {{ $product->stok }} {{ $product->satuan ?: 'pcs' }}
                                    </p>
                                </div>

                                <div class="mt-2.5 flex gap-1.5">
                                    <button
                                        type="button"
                                        @disabled($servicesLocked)
                                        onclick="openBuyModal({{ $product->id }}, @js($product->nama_produk), {{ (int) $product->harga }}, {{ (int) $product->stok }}, @js($product->satuan ?: 'pcs'))"
                                        class="flex-1 rounded-lg bg-emerald-100 px-2 py-1.5 text-[11px] font-bold text-emerald-900 transition hover:bg-emerald-200 disabled:cursor-not-allowed disabled:opacity-50"
                                    >
                                        Beli
                                    </button>
                                    <button
                                        type="button"
                                        @disabled($servicesLocked)
                                        onclick="openCartQtyModal({{ $product->id }}, @js($product->nama_produk), {{ (int) $product->harga }}, {{ (int) $product->stok }}, @js($product->satuan ?: 'pcs'), @js($imageUrl ?? ''), @js($imagePos))"
                                        class="flex-1 rounded-lg bg-amber-100 px-2 py-1.5 text-[11px] font-bold text-amber-900 transition hover:bg-amber-200 disabled:cursor-not-allowed disabled:opacity-50"
                                    >
                                        Keranjang
                                    </button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Popup Tambah ke Keranjang (Pilih Jumlah) --}}
    <div id="cart-qty-modal" class="fixed inset-0 z-[85] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="cart-qty-title">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeCartQtyModal()"></div>
        <div class="relative z-10 w-full max-w-md rounded-3xl bg-[#0f3b2e] p-6 text-white shadow-2xl ring-1 ring-white/10">
            <div class="flex items-start justify-between gap-4">
                <h3 id="cart-qty-title" class="text-lg font-bold">Tambah ke Keranjang</h3>
                <button type="button" onclick="closeCartQtyModal()" class="rounded-full px-2 py-1 text-sm text-white/70 hover:bg-white/10 hover:text-white">&times;</button>
            </div>

            <div class="mt-4 flex items-center gap-4 rounded-2xl bg-white/10 p-3 ring-1 ring-white/10">
                <div class="h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-white/15">
                    <img id="cart-qty-img" src="" alt="" class="hidden h-full w-full object-cover">
                    <div id="cart-qty-placeholder" class="grid h-full w-full place-items-center text-white/70">
                        <x-icon name="shopping-bag" class="h-6 w-6" />
                    </div>
                </div>
                <div class="min-w-0">
                    <p id="cart-qty-name" class="truncate text-sm font-bold text-white"></p>
                    <p id="cart-qty-price" class="mt-0.5 text-xs font-semibold text-amber-300"></p>
                    <p id="cart-qty-stock" class="mt-0.5 text-[11px] text-white/65"></p>
                </div>
            </div>

            <div class="mt-5">
                <label for="cart-qty-input" class="mb-2 block text-xs font-semibold text-white/85">Mau masukkan berapa barang?</label>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="stepCartQty(-1)" class="grid h-10 w-10 place-items-center rounded-xl bg-white/15 text-lg font-bold text-white hover:bg-white/25">&minus;</button>
                    <input
                        id="cart-qty-input"
                        type="number"
                        min="1"
                        value="1"
                        class="h-10 flex-1 rounded-xl bg-white text-center text-sm font-bold text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]"
                    >
                    <button type="button" onclick="stepCartQty(1)" class="grid h-10 w-10 place-items-center rounded-xl bg-white/15 text-lg font-bold text-white hover:bg-white/25">+</button>
                </div>
            </div>

            <div class="mt-4 flex items-center justify-between rounded-2xl bg-white/10 px-4 py-3 text-sm">
                <span class="text-white/80">Subtotal</span>
                <span id="cart-qty-subtotal" class="font-bold text-amber-300">Rp 0</span>
            </div>

            <div class="mt-5 flex justify-end gap-2">
                <button type="button" onclick="closeCartQtyModal()" class="rounded-xl border border-white/25 px-4 py-2.5 text-xs font-semibold text-white/85 hover:bg-white/10">
                    Batal
                </button>
                <button type="button" onclick="confirmAddToCart()" class="btn-dash-orange rounded-xl px-5 py-2.5 text-xs font-semibold text-white">
                    Masukkan ke Keranjang
                </button>
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Beli Langsung --}}
    <div id="buy-modal" class="fixed inset-0 z-[85] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="buy-modal-title">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeBuyModal()"></div>
        <div class="relative z-10 w-full max-w-md rounded-3xl bg-[#0f3b2e] p-6 text-white shadow-2xl ring-1 ring-white/10">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 id="buy-modal-title" class="text-lg font-bold">Beli Produk</h3>
                    <p id="buy-modal-name" class="mt-0.5 text-xs text-amber-300"></p>
                </div>
                <button type="button" onclick="closeBuyModal()" class="rounded-full px-2 py-1 text-sm text-white/70 hover:bg-white/10 hover:text-white">&times;</button>
            </div>

            <form id="buy-modal-form" method="POST" action="" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="buy-qty" class="mb-1.5 block text-xs font-semibold text-white/85">Jumlah Beli</label>
                    <input
                        id="buy-qty"
                        name="jumlah"
                        type="number"
                        min="1"
                        value="1"
                        required
                        class="w-full rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]"
                    >
                    <p id="buy-modal-stock" class="mt-1 text-[11px] text-white/65"></p>
                </div>

                <div class="flex items-center justify-between rounded-2xl bg-white/10 px-4 py-3 text-sm">
                    <span class="text-white/80">Total Bayar</span>
                    <span id="buy-modal-total" class="font-bold text-amber-300">Rp 0</span>
                </div>

                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" onclick="closeBuyModal()" class="rounded-xl border border-white/25 px-4 py-2 text-xs font-semibold text-white/85 hover:bg-white/10">
                        Batal
                    </button>
                    <button type="submit" class="btn-dash-orange rounded-xl px-5 py-2 text-xs font-semibold text-white">
                        Bayar dengan E-Wallet
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Keranjang & Riwayat Pesanan --}}
    <div id="orders-modal" class="fixed inset-0 z-[85] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="orders-modal-title">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeOrdersModal()"></div>
        <div class="relative z-10 max-h-[88vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-[#0f3b2e] p-6 text-white shadow-2xl ring-1 ring-white/10">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 id="orders-modal-title" class="text-lg font-bold">Keranjang &amp; Pesanan Saya</h3>
                    <p class="mt-0.5 text-xs text-white/65">Daftar belanja cepat &amp; riwayat pesanan koperasi terbaru.</p>
                </div>
                <button type="button" onclick="closeOrdersModal()" class="rounded-full px-2 py-1 text-sm text-white/70 hover:bg-white/10 hover:text-white">&times;</button>
            </div>

            <div id="quick-cart-wrapper" class="mt-5 hidden">
                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-amber-300">Isi Keranjang</p>
                <div id="quick-cart-list" class="space-y-2"></div>

                <div class="mt-3 flex items-center justify-between rounded-2xl bg-white/15 px-4 py-3 text-sm">
                    <span class="text-white/85">Total Semua Produk</span>
                    <span id="quick-cart-grand-total" class="font-bold text-amber-300">Rp 0</span>
                </div>

                <form id="cart-checkout-form" method="POST" action="{{ route('parent.koperasi.checkout-cart') }}" class="mt-3">
                    @csrf
                    <div id="cart-checkout-inputs"></div>
                    <button
                        type="submit"
                        @disabled($servicesLocked)
                        onclick="return confirm('Bayar semua produk di keranjang sekaligus dari saldo E-Wallet?')"
                        class="btn-dash-orange w-full rounded-xl px-5 py-3 text-xs font-bold text-white disabled:opacity-50"
                    >
                        Bayar Semua dengan E-Wallet
                    </button>
                </form>
            </div>


            <div class="mt-5">
                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-white/75">Riwayat Pesanan ({{ $orders->count() }})</p>
                <div class="space-y-2.5">
                    @forelse ($orders as $order)
                        @php
                            $statusVal = $order->status->value ?? (string) $order->status;
                            $badgeClass = match ($statusVal) {
                                'selesai' => 'bg-emerald-500 text-white',
                                'diproses' => 'bg-amber-400 text-slate-900',
                                'dibatalkan' => 'bg-red-600 text-white',
                                default => 'bg-white/20 text-white',
                            };
                        @endphp
                        <div class="rounded-2xl bg-white/10 p-3.5 text-xs ring-1 ring-white/10">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-white">{{ $order->kodePesanan() }}</span>
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $badgeClass }}">
                                    {{ $order->shippingStatusLabel() }}
                                </span>
                            </div>
                            <p class="mt-1 text-white/75">
                                {{ $order->items->count() }} item &middot; Total Rp {{ number_format((int) $order->total_harga, 0, ',', '.') }}
                            </p>
                            <p class="mt-0.5 text-[10px] text-white/55">
                                {{ $order->created_at?->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                            </p>
                        </div>
                    @empty
                        <p class="rounded-2xl border border-dashed border-white/20 py-6 text-center text-xs text-white/65">
                            Belum ada pesanan koperasi.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script>
        const CART_STORAGE_KEY = 'mypesantren_wali_cart_v1';
        let quickCart = JSON.parse(localStorage.getItem(CART_STORAGE_KEY) || '[]');
        let buyCurrentPrice = 0;
        let buyCurrentMaxStock = 1;
        let pendingCartProduct = null;

        function formatRupiah(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }

        function saveCart() {
            localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(quickCart));
        }

        function updateCartBadge() {
            const badge = document.getElementById('cart-badge-count');
            const base = parseInt(badge.dataset.baseOrders || '0', 10);
            const cartQtySum = quickCart.reduce((acc, item) => acc + (parseInt(item.qty, 10) || 1), 0);
            const total = base + cartQtySum;
            badge.textContent = total;
            badge.classList.toggle('hidden', total === 0);
        }

        // === ANIMASI TERBANG KE IKON KERANJANG ===
        function flyProductToCart(productId, imageUrl) {
            const sourceEl = document.getElementById(`product-img-${productId}`);
            const cartBtn = document.getElementById('cart-icon-btn');
            if (!sourceEl || !cartBtn) return;

            const srcRect = sourceEl.getBoundingClientRect();
            const dstRect = cartBtn.getBoundingClientRect();

            const clone = document.createElement(imageUrl ? 'img' : 'div');
            if (imageUrl) {
                clone.src = imageUrl;
            } else {
                clone.style.background = '#e58632';
            }
            clone.className = 'fly-clone';
            clone.style.left = `${srcRect.left}px`;
            clone.style.top = `${srcRect.top}px`;
            clone.style.width = `${srcRect.width}px`;
            clone.style.height = `${srcRect.height}px`;
            clone.style.opacity = '1';
            document.body.appendChild(clone);

            // Force reflow
            clone.getBoundingClientRect();

            const dx = (dstRect.left + dstRect.width / 2) - (srcRect.left + srcRect.width / 2);
            const dy = (dstRect.top + dstRect.height / 2) - (srcRect.top + srcRect.height / 2);

            requestAnimationFrame(() => {
                clone.style.transform = `translate(${dx}px, ${dy}px) scale(0.18)`;
                clone.style.opacity = '0.25';
            });

            setTimeout(() => {
                clone.remove();
                cartBtn.classList.remove('cart-bounce');
                void cartBtn.offsetWidth;
                cartBtn.classList.add('cart-bounce');
                updateCartBadge();
            }, 720);
        }

        // === POPUP PILIH JUMLAH KERANJANG ===
        function openCartQtyModal(id, name, price, stock, unit, imageUrl, imagePos) {
            pendingCartProduct = { id, name, price, stock, unit, imageUrl, imagePos };
            document.getElementById('cart-qty-name').textContent = name;
            document.getElementById('cart-qty-price').textContent = `${formatRupiah(price)} / ${unit}`;
            document.getElementById('cart-qty-stock').textContent = `Stok tersedia: ${stock} ${unit}`;

            const img = document.getElementById('cart-qty-img');
            const placeholder = document.getElementById('cart-qty-placeholder');
            if (imageUrl) {
                img.src = imageUrl;
                img.alt = name;
                img.style.objectPosition = imagePos || '50% 50%';
                img.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } else {
                img.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }

            const input = document.getElementById('cart-qty-input');
            input.max = Math.max(1, stock);
            input.value = 1;
            updateCartQtySubtotal();

            const modal = document.getElementById('cart-qty-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCartQtyModal() {
            const modal = document.getElementById('cart-qty-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function stepCartQty(delta) {
            if (!pendingCartProduct) return;
            const input = document.getElementById('cart-qty-input');
            const next = Math.max(1, Math.min(pendingCartProduct.stock, (parseInt(input.value || '1', 10) + delta)));
            input.value = next;
            updateCartQtySubtotal();
        }

        function updateCartQtySubtotal() {
            if (!pendingCartProduct) return;
            const input = document.getElementById('cart-qty-input');
            const qty = Math.max(1, Math.min(pendingCartProduct.stock, parseInt(input.value || '1', 10)));
            input.value = qty;
            document.getElementById('cart-qty-subtotal').textContent = formatRupiah(qty * pendingCartProduct.price);
        }

        function confirmAddToCart() {
            if (!pendingCartProduct) return;
            const qty = Math.max(1, Math.min(pendingCartProduct.stock, parseInt(document.getElementById('cart-qty-input').value || '1', 10)));
            const existing = quickCart.find((item) => item.id === pendingCartProduct.id);
            if (existing) {
                existing.qty = Math.min(pendingCartProduct.stock, (parseInt(existing.qty, 10) || 0) + qty);
            } else {
                quickCart.push({
                    id: pendingCartProduct.id,
                    name: pendingCartProduct.name,
                    price: pendingCartProduct.price,
                    stock: pendingCartProduct.stock,
                    unit: pendingCartProduct.unit,
                    qty,
                });
            }
            saveCart();
            renderQuickCart();
            const targetId = pendingCartProduct.id;
            const targetImg = pendingCartProduct.imageUrl;
            closeCartQtyModal();
            flyProductToCart(targetId, targetImg);
        }

        // === BUY LANGSUNG ===
        function updateBuyTotal() {
            const qtyInput = document.getElementById('buy-qty');
            const qty = Math.max(1, Math.min(buyCurrentMaxStock, parseInt(qtyInput.value || '1', 10)));
            qtyInput.value = qty;
            document.getElementById('buy-modal-total').textContent = formatRupiah(qty * buyCurrentPrice);
        }

        function openBuyModal(productId, name, price, stock, unit, initialQty = 1) {
            buyCurrentPrice = price;
            buyCurrentMaxStock = Math.max(1, stock);
            document.getElementById('buy-modal-name').textContent = `${name} (${formatRupiah(price)} / ${unit})`;
            document.getElementById('buy-modal-stock').textContent = `Stok tersedia: ${stock} ${unit}`;
            document.getElementById('buy-modal-form').action = `/parent/koperasi/${productId}/beli`;
            const qtyInput = document.getElementById('buy-qty');
            qtyInput.max = buyCurrentMaxStock;
            qtyInput.value = Math.min(buyCurrentMaxStock, Math.max(1, initialQty));
            updateBuyTotal();
            const modal = document.getElementById('buy-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeBuyModal() {
            const modal = document.getElementById('buy-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function removeFromQuickCart(productId) {
            quickCart = quickCart.filter((item) => item.id !== productId);
            saveCart();
            updateCartBadge();
            renderQuickCart();
        }

        function renderQuickCart() {
            const wrapper = document.getElementById('quick-cart-wrapper');
            const list = document.getElementById('quick-cart-list');
            const grandTotalEl = document.getElementById('quick-cart-grand-total');
            const inputsEl = document.getElementById('cart-checkout-inputs');

            if (quickCart.length === 0) {
                wrapper.classList.add('hidden');
                list.innerHTML = '';
                if (inputsEl) inputsEl.innerHTML = '';
                if (grandTotalEl) grandTotalEl.textContent = formatRupiah(0);
                return;
            }

            wrapper.classList.remove('hidden');
            let grandTotal = 0;

            list.innerHTML = quickCart.map((item) => {
                const sub = (parseInt(item.qty, 10) || 1) * item.price;
                grandTotal += sub;
                return `
                    <div class="flex items-center justify-between gap-2 rounded-2xl bg-white/10 p-3 text-xs ring-1 ring-white/10">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-white">${item.name}</p>
                            <p class="text-[11px] text-amber-300">${item.qty} &times; ${formatRupiah(item.price)} = ${formatRupiah(sub)}</p>
                        </div>
                        <button type="button" onclick="removeFromQuickCart(${item.id})" class="shrink-0 rounded-lg bg-white/10 px-2.5 py-1 text-[10px] font-semibold text-red-200 hover:bg-white/20">Hapus</button>
                    </div>
                `;
            }).join('');

            if (grandTotalEl) grandTotalEl.textContent = formatRupiah(grandTotal);

            if (inputsEl) {
                inputsEl.innerHTML = quickCart.map((item, idx) => `
                    <input type="hidden" name="items[${idx}][product_id]" value="${item.id}">
                    <input type="hidden" name="items[${idx}][jumlah]" value="${item.qty}">
                `).join('');
            }
        }


        function openOrdersModal() {
            renderQuickCart();
            const modal = document.getElementById('orders-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeOrdersModal() {
            const modal = document.getElementById('orders-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('DOMContentLoaded', () => {
            @if (session('clear_cart'))
                quickCart = [];
                saveCart();
            @endif
            updateCartBadge();
            renderQuickCart();
            document.getElementById('buy-qty')?.addEventListener('input', updateBuyTotal);
            document.getElementById('cart-qty-input')?.addEventListener('input', updateCartQtySubtotal);
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeCartQtyModal();
                    closeBuyModal();
                    closeOrdersModal();
                }
            });
        });
    </script>
</x-layouts.dashboard>
