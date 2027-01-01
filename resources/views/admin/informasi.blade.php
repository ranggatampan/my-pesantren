@use('Illuminate\Support\Facades\Storage')

<x-layouts.dashboard
    title="Informasi & Pengumuman"
    subtitle="Buat dan kelola pengumuman pondok yang tampil di dashboard wali santri."
    :hide-header="true"
>
    {{-- 4 Kartu Statistik Atas (tanpa dummy data) --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan informasi">
        <article class="dash-card-forest dash-card-kpi rounded-2xl p-5 text-white shadow-sm">
            <div class="relative z-10 flex items-start justify-between gap-3">
                <p class="text-3xl font-bold tabular-nums">{{ $stats['total'] }}</p>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-white/10 text-white">
                    <x-icon name="file-text" class="h-5 w-5" />
                </span>
            </div>
            <p class="relative z-10 mt-2 text-xs font-bold uppercase tracking-wider text-white">Total Informasi</p>
            <p class="relative z-10 mt-0.5 text-xs text-white/70">Seluruh pengumuman tercatat</p>
        </article>

        <article class="dash-card-forest dash-card-kpi rounded-2xl p-5 text-white shadow-sm">
            <div class="relative z-10 flex items-start justify-between gap-3">
                <p class="text-3xl font-bold tabular-nums">{{ $stats['published'] }}</p>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-white/10 text-white">
                    <x-icon name="check-circle" class="h-5 w-5" />
                </span>
            </div>
            <p class="relative z-10 mt-2 text-xs font-bold uppercase tracking-wider text-white">Dipublikasikan</p>
            <p class="relative z-10 mt-0.5 text-xs text-white/70">Tampil di aplikasi &amp; dashboard</p>
        </article>

        <article class="dash-card-forest dash-card-kpi rounded-2xl p-5 text-white shadow-sm">
            <div class="relative z-10 flex items-start justify-between gap-3">
                <p class="text-3xl font-bold tabular-nums">{{ $stats['draft'] }}</p>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-white/10 text-white">
                    <x-icon name="clock" class="h-5 w-5" />
                </span>
            </div>
            <p class="relative z-10 mt-2 text-xs font-bold uppercase tracking-wider text-white">Draf</p>
            <p class="relative z-10 mt-0.5 text-xs text-white/70">Belum diterbitkan</p>
        </article>

        <article class="dash-card-forest dash-card-kpi rounded-2xl p-5 text-white shadow-sm">
            <div class="relative z-10 flex items-start justify-between gap-3">
                <p class="text-3xl font-bold tabular-nums">{{ $stats['kategoriCount'] }}</p>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-white/10 text-white">
                    <x-icon name="tag" class="h-5 w-5" />
                </span>
            </div>
            <p class="relative z-10 mt-2 text-xs font-bold uppercase tracking-wider text-white">Kategori</p>
            <p class="relative z-10 mt-0.5 text-xs text-white/70">{{ implode(', ', $kategoriList) }}</p>
        </article>
    </section>

    {{-- Grid Utama 2 Kolom: Daftar Kiri & Form Tambah Kanan --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-12 lg:items-start">
        {{-- KOLOM KIRI: Daftar Informasi & Pengumuman --}}
        <section class="dash-card-forest rounded-3xl p-6 text-white shadow-md lg:col-span-6" aria-labelledby="daftar-info-heading">
            <div class="relative z-10">
                <h1 id="daftar-info-heading" class="text-2xl font-bold tracking-tight">Daftar Informasi &amp; Pengumuman</h1>
                <p class="mt-1 text-sm text-white/75">Daftar seluruh informasi yang telah dibuat</p>

                {{-- Pencarian --}}
                <form method="GET" action="{{ route('admin.informasi.index') }}" class="mt-4">
                    @if ($activeKategori !== '')
                        <input type="hidden" name="kategori" value="{{ $activeKategori }}">
                    @endif
                    <div class="relative">
                        <input
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari informasi..."
                            class="w-full rounded-full bg-white py-2.5 pl-4 pr-11 text-sm text-ink placeholder:text-[#6b7d75] outline-none focus:ring-2 focus:ring-[#e58632]"
                        >
                        <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 grid h-8 w-8 place-items-center rounded-full text-[#0f3b2e] hover:bg-pine-50" aria-label="Cari">
                            <x-icon name="search" class="h-4 w-4" />
                        </button>
                    </div>
                </form>

                {{-- Filter Kategori --}}
                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <a
                        href="{{ route('admin.informasi.index', array_filter(['q' => $search])) }}"
                        @class([
                            'rounded-full px-3.5 py-1 text-xs font-semibold transition',
                            'bg-white text-[#0f3b2e]' => $activeKategori === '',
                            'bg-white/15 text-white hover:bg-white/25' => $activeKategori !== '',
                        ])
                    >
                        Semua
                    </a>
                    @foreach ($kategoriList as $kat)
                        <a
                            href="{{ route('admin.informasi.index', array_filter(['q' => $search, 'kategori' => $kat])) }}"
                            @class([
                                'rounded-full px-3.5 py-1 text-xs font-semibold transition',
                                'bg-white text-[#0f3b2e]' => $activeKategori === $kat,
                                'bg-white/15 text-white hover:bg-white/25' => $activeKategori !== $kat,
                            ])
                        >
                            {{ $kat }}
                        </a>
                    @endforeach
                </div>

                {{-- Daftar Item --}}
                <div class="mt-5 divide-y divide-white/10">
                    @forelse ($informasis as $item)
                        @php
                            $fotoUrl = $item->foto_path ? Storage::url($item->foto_path) : null;
                            $badgeClass = match ($item->kategori) {
                                'Kegiatan' => 'bg-amber-400/20 text-amber-200',
                                'Akademik' => 'bg-sky-400/20 text-sky-200',
                                'Umum' => 'bg-purple-400/20 text-purple-200',
                                default => 'bg-[#e58632]/25 text-orange-200',
                            };
                        @endphp
                        <article class="flex flex-wrap items-center justify-between gap-3 py-4">
                            <div class="flex min-w-0 flex-1 items-center gap-3.5">
                                @if ($fotoUrl)
                                    <img src="{{ $fotoUrl }}" alt="{{ $item->judul }}" class="h-14 w-14 shrink-0 rounded-xl object-cover ring-1 ring-white/20">
                                @else
                                    <span class="grid h-14 w-14 shrink-0 place-items-center rounded-xl bg-white/10 text-white/75 ring-1 ring-white/15">
                                        <x-icon name="file-text" class="h-6 w-6" />
                                    </span>
                                @endif

                                <div class="min-w-0">
                                    <h3 class="truncate text-sm font-bold text-white">{{ $item->judul }}</h3>
                                    <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px]">
                                        <span class="rounded-full px-2.5 py-0.5 font-semibold {{ $badgeClass }}">{{ $item->kategori }}</span>
                                        <span class="inline-flex items-center gap-1 text-white/75">
                                            <x-icon name="calendar" class="h-3.5 w-3.5" />
                                            {{ optional($item->tanggal_publikasi)->locale('id')->translatedFormat('d M Y') ?? '—' }}
                                        </span>
                                        <span @class([
                                            'inline-flex items-center gap-1 font-semibold',
                                            'text-emerald-300' => $item->is_published,
                                            'text-amber-300' => ! $item->is_published,
                                        ])>
                                            <x-icon :name="$item->is_published ? 'check-circle' : 'clock'" class="h-3.5 w-3.5" />
                                            {{ $item->is_published ? 'Publik' : 'Draf' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 text-xs font-semibold">
                                <button
                                    type="button"
                                    data-info-edit-open
                                    data-action="{{ route('admin.informasi.update', $item) }}"
                                    data-judul="{{ $item->judul }}"
                                    data-kategori="{{ $item->kategori }}"
                                    data-target="{{ $item->target_penerima }}"
                                    data-tanggal="{{ optional($item->tanggal_publikasi)->format('Y-m-d') ?? '' }}"
                                    data-isi="{{ $item->isi }}"
                                    data-published="{{ $item->is_published ? '1' : '0' }}"
                                    class="inline-flex items-center gap-1 text-white/85 transition hover:text-white"
                                >
                                    <x-icon name="pencil" class="h-3.5 w-3.5" />
                                    Edit
                                </button>

                                <form method="POST" action="{{ route('admin.informasi.destroy', $item) }}" onsubmit="return confirm('Yakin ingin menghapus informasi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 text-white/75 transition hover:text-red-300">
                                        <x-icon name="trash" class="h-3.5 w-3.5" />
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="py-12 text-center">
                            <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-white/10 text-white/75">
                                <x-icon name="info" class="h-6 w-6" />
                            </span>
                            <p class="mt-3 text-sm font-bold text-white">Belum ada informasi</p>
                            <p class="mt-1 text-xs text-white/70">Tambahkan informasi baru lewat formulir di sebelah kanan.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Paginasi --}}
                @if ($informasis->hasPages())
                    <nav class="mt-5 flex items-center justify-center gap-2 pt-2 text-sm text-white" aria-label="Paginasi informasi">
                        @if ($informasis->onFirstPage())
                            <span class="grid h-7 w-7 place-items-center text-white/35"><x-icon name="chevron-left" class="h-4 w-4" /></span>
                        @else
                            <a href="{{ $informasis->previousPageUrl() }}" class="grid h-7 w-7 place-items-center rounded-full hover:bg-white/15"><x-icon name="chevron-left" class="h-4 w-4" /></a>
                        @endif

                        @foreach ($informasis->getUrlRange(1, $informasis->lastPage()) as $page => $url)
                            @if ($page === $informasis->currentPage())
                                <span class="grid h-7 min-w-[28px] place-items-center rounded-md bg-white px-2 text-xs font-bold text-[#0f3b2e]">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="grid h-7 min-w-[28px] place-items-center rounded-md px-2 text-xs text-white/80 hover:bg-white/15">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($informasis->hasMorePages())
                            <a href="{{ $informasis->nextPageUrl() }}" class="grid h-7 w-7 place-items-center rounded-full hover:bg-white/15"><x-icon name="chevron-right" class="h-4 w-4" /></a>
                        @else
                            <span class="grid h-7 w-7 place-items-center text-white/35"><x-icon name="chevron-right" class="h-4 w-4" /></span>
                        @endif
                    </nav>
                @endif
            </div>
        </section>

        {{-- KOLOM KANAN: Tambah Informasi Baru --}}
        <section class="dash-card-forest rounded-3xl p-6 text-white shadow-md lg:col-span-6" aria-labelledby="tambah-info-heading">
            <div class="relative z-10">
                <h2 id="tambah-info-heading" class="text-2xl font-bold tracking-tight">Tambah Informasi Baru</h2>
                <p class="mt-1 text-sm text-white/75">Isi data berikut untuk langsung membuat dan mengirim informasi baru</p>

                <form method="POST" action="{{ route('admin.informasi.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf

                    @if ($errors->any())
                        <div class="rounded-xl bg-red-500/20 px-4 py-2.5 text-xs text-red-100 ring-1 ring-red-300/40" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div>
                        <label for="info_judul" class="mb-1.5 block text-xs font-semibold text-white">Judul Informasi</label>
                        <input
                            id="info_judul"
                            name="judul"
                            type="text"
                            maxlength="180"
                            value="{{ old('judul') }}"
                            placeholder="Contoh: Buka Bersama atau Pengumuman Jadwal Ujian"
                            required
                            class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-ink placeholder:text-[#6b7d75] outline-none focus:ring-2 focus:ring-[#e58632]"
                        >
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="info_kategori" class="mb-1.5 block text-xs font-semibold text-white">Kategori</label>
                            <select id="info_kategori" name="kategori" required class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:ring-2 focus:ring-[#e58632]">
                                @foreach ($kategoriList as $kat)
                                    <option value="{{ $kat }}" @selected(old('kategori', 'Pengumuman') === $kat)>{{ $kat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="info_target" class="mb-1.5 block text-xs font-semibold text-white">Target Penerima</label>
                            <select id="info_target" name="target_penerima" required class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:ring-2 focus:ring-[#e58632]">
                                @foreach ($targetList as $target)
                                    <option value="{{ $target }}" @selected(old('target_penerima', 'Wali Santri') === $target)>{{ $target }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="info_tanggal" class="mb-1.5 block text-xs font-semibold text-white">Tanggal Publikasi</label>
                            <input
                                id="info_tanggal"
                                name="tanggal_publikasi"
                                type="date"
                                value="{{ old('tanggal_publikasi', now()->toDateString()) }}"
                                class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:ring-2 focus:ring-[#e58632]"
                            >
                        </div>
                        <div>
                            <label for="info_foto" class="mb-1.5 block text-xs font-semibold text-white">Unggah Foto / Banner (maks 5 MB)</label>
                            <input
                                id="info_foto"
                                name="foto"
                                type="file"
                                accept="image/jpeg,image/png,image/webp"
                                class="w-full rounded-xl bg-white px-3 py-2 text-xs text-ink file:mr-3 file:rounded-md file:border file:border-gray-300 file:bg-gray-100 file:px-2.5 file:py-1 file:text-xs file:font-semibold file:text-ink"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="info_isi" class="mb-1.5 block text-xs font-semibold text-white">Isi / Konten Informasi</label>
                        <textarea
                            id="info_isi"
                            name="isi"
                            rows="4"
                            maxlength="5000"
                            placeholder="Tulis detail lengkap informasi atau pengumuman di sini... (minimal 10 karakter)"
                            required
                            class="w-full rounded-xl bg-white px-4 py-3 text-sm text-ink placeholder:text-[#6b7d75] outline-none focus:ring-2 focus:ring-[#e58632]"
                        >{{ old('isi') }}</textarea>
                    </div>

                    <label class="flex cursor-pointer items-center gap-2.5 text-xs font-medium text-white/90">
                        <input type="checkbox" name="is_published" value="1" checked class="h-4 w-4 rounded border-white/40 accent-[#2f9bff]">
                        Publikasikan sekarang ke dashboard wali santri
                    </label>

                    <button type="submit" class="btn-dash-orange flex min-h-[46px] w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold shadow-md">
                        <x-icon name="plus" class="h-4 w-4" />
                        Publikasikan &amp; Kirim Informasi
                    </button>
                </form>
            </div>
        </section>
    </div>

    {{-- MODAL Edit Informasi --}}
    <div id="info-edit-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="info-edit-title">
        <div class="absolute inset-0 bg-[#06251a]/65 backdrop-blur-sm" data-info-edit-close aria-hidden="true"></div>
        <div class="relative z-10 max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-3 border-b border-pine-100 pb-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#2f6f58]">Perbarui Data</p>
                    <h3 id="info-edit-title" class="mt-1 text-lg font-bold text-[#0f3b2e]">Edit Informasi</h3>
                </div>
                <button type="button" data-info-edit-close class="grid h-9 w-9 place-items-center rounded-full border border-pine-100 text-[#0f3b2e] hover:bg-pine-50" aria-label="Tutup">
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>

            <form id="info-edit-form" method="POST" action="#" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="edit_judul" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Judul Informasi</label>
                    <input id="edit_judul" name="judul" type="text" maxlength="180" required class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="edit_kategori" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Kategori</label>
                        <select id="edit_kategori" name="kategori" required class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                            @foreach ($kategoriList as $kat)
                                <option value="{{ $kat }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="edit_target" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Target Penerima</label>
                        <select id="edit_target" name="target_penerima" required class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                            @foreach ($targetList as $target)
                                <option value="{{ $target }}">{{ $target }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="edit_tanggal" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Tanggal Publikasi</label>
                        <input id="edit_tanggal" name="tanggal_publikasi" type="date" class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]">
                    </div>
                    <div>
                        <label for="edit_foto" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Ganti Foto (opsional)</label>
                        <input id="edit_foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="w-full rounded-xl border border-pine-200 px-3 py-2 text-xs text-ink">
                    </div>
                </div>

                <div>
                    <label for="edit_isi" class="mb-1 block text-xs font-semibold text-[#0f3b2e]">Isi Informasi</label>
                    <textarea id="edit_isi" name="isi" rows="4" maxlength="5000" required class="w-full rounded-xl border border-pine-200 px-3.5 py-2.5 text-sm text-ink outline-none focus:border-[#0f3b2e]"></textarea>
                </div>

                <label class="flex cursor-pointer items-center gap-2 text-xs font-semibold text-[#0f3b2e]">
                    <input id="edit_published" type="checkbox" name="is_published" value="1" class="h-4 w-4 rounded accent-[#0f3b2e]">
                    Publikasikan ke dashboard wali santri
                </label>

                <div class="flex items-center justify-end gap-2 border-t border-pine-100 pt-4">
                    <button type="button" data-info-edit-close class="rounded-full border border-pine-200 px-4 py-2 text-xs font-semibold text-[#0f3b2e] hover:bg-pine-50">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full bg-[#0f3b2e] px-5 py-2 text-xs font-semibold text-white hover:bg-[#14503f]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const modal = document.getElementById('info-edit-modal');
            const form = document.getElementById('info-edit-form');
            if (!modal || !form) return;

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            };

            document.querySelectorAll('[data-info-edit-open]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    form.action = btn.dataset.action || '#';
                    document.getElementById('edit_judul').value = btn.dataset.judul || '';
                    document.getElementById('edit_kategori').value = btn.dataset.kategori || 'Pengumuman';
                    document.getElementById('edit_target').value = btn.dataset.target || 'Wali Santri';
                    document.getElementById('edit_tanggal').value = btn.dataset.tanggal || '';
                    document.getElementById('edit_isi').value = btn.dataset.isi || '';
                    document.getElementById('edit_published').checked = btn.dataset.published === '1';
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                });
            });

            modal.querySelectorAll('[data-info-edit-close]').forEach((btn) => {
                btn.addEventListener('click', closeModal);
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
            });
        })();
    </script>
</x-layouts.dashboard>
