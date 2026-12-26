<section id="kopontren" class="section-pad relative isolate scroll-mt-20 overflow-hidden bg-pine-950 text-white">
    <div class="pattern-dots pointer-events-none absolute inset-0 -z-10 opacity-40" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-32 top-10 -z-10 h-96 w-96 rounded-full bg-pine-700/30 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-24 bottom-0 -z-10 h-80 w-80 rounded-full bg-sand-500/10 blur-3xl" aria-hidden="true"></div>

    <div class="shell">
        <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
            <div class="reveal max-w-2xl">
                <p class="eyebrow-dark">
                    <span class="h-1.5 w-1.5 rounded-full bg-sand-500"></span>
                    Katalog Kopontren
                </p>
                <h2 class="heading-lg mt-5 font-serif text-white">Produk santri,<br class="hidden sm:block"> kualitas pesantren.</h2>
                <p class="mt-5 text-base leading-relaxed text-pine-100/70">
                    Hasil karya santri dan unit usaha pesantren, dikelola secara profesional. Setiap pembelian mendukung program kemandirian dan beasiswa santri.
                </p>
            </div>
            <div class="reveal reveal-delay-1 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center lg:flex-nowrap">
                <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-pine-100/80 whitespace-nowrap">
                    <x-icon name="store" class="h-5 w-5 shrink-0 text-sand-500" />
                    Dikelola langsung oleh santri
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button
                        type="button"
                        data-cart-view
                        class="inline-flex items-center gap-2 whitespace-nowrap rounded-2xl border border-sand-500/40 bg-sand-500 px-4 py-3 text-sm font-semibold text-pine-950 transition hover:bg-sand-100"
                    >
                        <x-icon name="cart" class="h-4 w-4" />
                        Lihat Keranjang
                        <span data-cart-count class="hidden rounded-full bg-pine-950 px-2 py-0.5 text-[11px] font-bold text-white">0</span>
                    </button>

                    <button
                        type="button"
                        data-track-open
                        class="inline-flex items-center gap-2 whitespace-nowrap rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-sm font-semibold text-white transition hover:bg-white/20"
                    >
                        <x-icon name="package" class="h-4 w-4 text-sand-500" />
                        Lacak Pesanan
                    </button>
                </div>
            </div>
        </div>

        @if ($products === [])
            <div class="mt-12 rounded-3xl border border-dashed border-white/15 bg-white/5 px-6 py-12 text-center">
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-white/10 text-sand-500">
                    <x-icon name="shopping-bag" class="h-6 w-6" />
                </span>
                <p class="mt-4 font-serif text-lg font-semibold text-white">Produk Kopontren sedang disiapkan</p>
                <p class="mt-1 text-sm text-pine-100/65">Katalog akan tampil otomatis setelah produk diaktifkan oleh admin koperasi.</p>
            </div>
        @else
            <div class="mt-10 flex items-center justify-between gap-2 text-xs text-pine-100/60">
                <span>Geser ke samping untuk melihat semua produk</span>
                <span>{{ count($products) }} produk tersedia</span>
            </div>

            <div class="relative mt-4 md:px-2">
                <button
                    type="button"
                    data-kopontren-prev
                    aria-label="Geser produk Kopontren ke kiri"
                    class="absolute left-1 top-1/2 z-20 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full border border-pine-200 bg-white/95 text-pine-950 opacity-0 pointer-events-none shadow-lg transition hover:bg-amber-400 md:-left-6"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19.5 12h-15M10.5 6l-6 6 6 6" />
                    </svg>
                </button>

                <div data-kopontren-track class="kopontren-carousel flex overflow-x-auto snap-x snap-mandatory gap-6 pb-4 scroll-smooth">
                @foreach ($products as $product)
                    <article class="group reveal flex w-[270px] shrink-0 snap-start flex-col overflow-hidden rounded-3xl bg-white ring-1 ring-white/10 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-900/20 sm:w-[290px]">
                        <div class="relative flex aspect-[4/3] items-center justify-center overflow-hidden" style="background-image: linear-gradient(135deg, {{ $product['tint_from'] }}, {{ $product['tint_to'] }});">
                            @if (! empty($product['image']))
                                <img
                                    src="{{ $product['image'] }}"
                                    alt="{{ $product['name'] }}"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    loading="lazy"
                                >
                                <div class="pointer-events-none absolute inset-x-0 top-0 h-20 bg-gradient-to-b from-pine-950/35 to-transparent" aria-hidden="true"></div>
                            @else
                                <div class="absolute inset-0 opacity-40" aria-hidden="true">
                                    <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full border border-pine-900/15"></div>
                                    <div class="absolute -bottom-10 -left-6 h-32 w-32 rounded-full border border-pine-900/10"></div>
                                </div>

                                <span class="relative grid h-24 w-24 place-items-center rounded-full bg-white/55 text-pine-900/70 ring-1 ring-white/70 transition duration-500 group-hover:scale-105">
                                    <x-icon :name="$product['icon']" class="h-11 w-11" />
                                </span>
                            @endif

                            @if ($product['badge'])
                                <span class="absolute left-3 top-3 z-10 rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.08em] text-pine-800 shadow-sm backdrop-blur-sm">
                                    {{ $product['badge'] }}
                                </span>
                            @endif

                            <span class="absolute right-3 top-3 z-10 rounded-full bg-pine-950/80 px-2.5 py-1 text-[10px] font-semibold text-white backdrop-blur-sm">
                                Stok {{ $product['stok'] }}
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col p-5 sm:p-6">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-pine-600">{{ $product['category'] }}</p>
                            <h3 class="mt-2 font-serif text-base font-semibold leading-snug text-pine-950">{{ $product['name'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-pine-900/60">{{ $product['description'] }}</p>

                            <div class="mt-auto flex items-end justify-between gap-3 pt-5">
                                <p class="text-base font-semibold tracking-tight text-pine-950">
                                    Rp {{ number_format($product['price'], 0, ',', '.') }}
                                    <span class="block text-[11px] font-medium text-pine-900/50">/ {{ $product['unit'] }}</span>
                                </p>
                                <button
                                    type="button"
                                    data-add-to-cart
                                    data-product-id="{{ $product['id'] }}"
                                    data-name="{{ $product['name'] }}"
                                    data-price="{{ $product['price'] }}"
                                    data-stok="{{ $product['stok'] }}"
                                    data-unit="{{ $product['unit'] }}"
                                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-pine-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-pine-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pine-600 focus-visible:ring-offset-2"
                                    aria-label="Tambahkan {{ $product['name'] }} ke keranjang"
                                >
                                    <x-icon name="cart" class="h-4 w-4" />
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
                </div>

                <button
                    type="button"
                    data-kopontren-next
                    aria-label="Geser produk Kopontren ke kanan"
                    class="absolute right-1 top-1/2 z-20 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full border border-pine-200 bg-white/95 text-pine-950 shadow-lg transition hover:bg-amber-400 md:-right-6"
                >
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </button>
            </div>
        @endif

        <div class="mt-8 flex flex-col gap-3 text-xs text-pine-100/55 sm:flex-row sm:items-center sm:justify-between">
            <p>Tersedia layanan Ambil di Pondok, Titip Santri ke Asrama, dan Delivery dengan pengecekan jarak peta otomatis.</p>
            <p class="inline-flex items-center gap-2">
                <x-icon name="leaf" class="h-4 w-4 text-sand-500" />
                Sebagian hasil penjualan dialokasikan untuk beasiswa santri
            </p>
        </div>
    </div>
</section>
