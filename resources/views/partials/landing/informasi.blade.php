@use('Illuminate\Support\Facades\Storage')

<section id="informasi" class="bg-white py-20 sm:py-24" aria-labelledby="informasi-publik-heading">
    <div class="shell">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-pine-100 pb-6">
            <div>
                <span class="eyebrow">
                    <x-icon name="info" class="h-3.5 w-3.5" />
                    Kabar Pondok
                </span>
                <h2 id="informasi-publik-heading" class="mt-3 text-3xl font-semibold tracking-tight text-pine-950 sm:text-4xl">
                    Informasi &amp; Pengumuman Terbaru
                </h2>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-[#455950]">
                    Kabar resmi, kegiatan, dan pengumuman terbuka dari Pondok Pesantren Al-Hamdan.
                </p>
            </div>
        </div>

        @if ($informasis->isNotEmpty())
            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($informasis as $item)
                    @php
                        $fotoUrl = $item->foto_path ? Storage::url($item->foto_path) : null;
                        $badgeColor = match ($item->kategori) {
                            'Kegiatan' => 'bg-amber-100 text-amber-800',
                            'Akademik' => 'bg-sky-100 text-sky-800',
                            'Umum' => 'bg-purple-100 text-purple-800',
                            default => 'bg-pine-100 text-pine-800',
                        };
                    @endphp

                    <article class="flex h-full flex-col overflow-hidden rounded-3xl border border-pine-100 bg-cream/60 shadow-[0_18px_40px_-32px_rgba(6,37,26,0.4)] transition hover:-translate-y-0.5 hover:border-pine-200 hover:shadow-md">
                        @if ($fotoUrl)
                            <img
                                src="{{ $fotoUrl }}"
                                alt="{{ $item->judul }}"
                                loading="lazy"
                                class="h-48 w-full object-cover"
                            >
                        @else
                            <div class="grid h-48 w-full place-items-center bg-pine-900/5 text-pine-700/45" aria-hidden="true">
                                <x-icon name="file-text" class="h-12 w-12" />
                            </div>
                        @endif

                        <div class="flex flex-1 flex-col p-6">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="rounded-full px-3 py-1 font-semibold {{ $badgeColor }}">
                                    {{ $item->kategori }}
                                </span>
                                <span class="inline-flex items-center gap-1 text-[#455950]">
                                    <x-icon name="calendar" class="h-3.5 w-3.5" />
                                    {{ optional($item->tanggal_publikasi)->locale('id')->translatedFormat('d M Y') ?? '—' }}
                                </span>
                            </div>

                            <h3 class="mt-4 text-lg font-semibold leading-snug text-pine-950">
                                {{ $item->judul }}
                            </h3>

                            <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-[#455950]">
                                {{ $item->isi }}
                            </p>

                            <button
                                type="button"
                                data-landing-info-open
                                data-judul="{{ $item->judul }}"
                                data-kategori="{{ $item->kategori }}"
                                data-tanggal="{{ optional($item->tanggal_publikasi)->locale('id')->translatedFormat('d F Y') ?? '—' }}"
                                data-isi="{{ $item->isi }}"
                                data-foto="{{ $fotoUrl ?? '' }}"
                                class="mt-5 inline-flex items-center gap-1.5 self-start text-sm font-semibold text-pine-800 transition hover:text-pine-600"
                            >
                                Baca selengkapnya
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="mt-8 rounded-3xl border border-dashed border-pine-200 bg-cream/60 px-6 py-12 text-center">
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-pine-50 text-pine-700">
                    <x-icon name="info" class="h-6 w-6" />
                </span>
                <p class="mt-3 text-base font-semibold text-pine-950">Belum ada pengumuman publik</p>
                <p class="mt-1 text-sm text-[#455950]">Informasi terbaru dari pengasuh dan admin pondok akan tampil di sini.</p>
            </div>
        @endif
    </div>
</section>

{{-- Modal Baca Selengkapnya --}}
<div id="landing-info-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="landing-info-modal-title">
    <div class="absolute inset-0 bg-pine-950/60 backdrop-blur-sm" data-landing-info-close aria-hidden="true"></div>
    <div class="relative z-10 max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-white shadow-2xl">
        <button
            type="button"
            data-landing-info-close
            class="absolute right-4 top-4 z-20 grid h-9 w-9 place-items-center rounded-full bg-white/90 text-pine-900 shadow-sm transition hover:bg-pine-50"
            aria-label="Tutup pengumuman"
        >
            <x-icon name="close" class="h-4 w-4" />
        </button>

        <img id="landing-info-foto" src="" alt="" class="hidden max-h-72 w-full object-cover">

        <div class="p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <span id="landing-info-kategori" class="rounded-full bg-pine-100 px-3 py-1 font-semibold text-pine-800">—</span>
                <span id="landing-info-tanggal" class="text-[#455950]">—</span>
            </div>

            <h3 id="landing-info-modal-title" class="mt-3 text-2xl font-semibold leading-snug text-pine-950">—</h3>

            <p id="landing-info-isi" class="mt-4 whitespace-pre-line text-sm leading-relaxed text-[#2f453c]">—</p>
        </div>
    </div>
</div>

<script>
    (() => {
        const modal = document.getElementById('landing-info-modal');
        if (!modal) return;

        const foto = document.getElementById('landing-info-foto');
        const judul = document.getElementById('landing-info-modal-title');
        const kategori = document.getElementById('landing-info-kategori');
        const tanggal = document.getElementById('landing-info-tanggal');
        const isi = document.getElementById('landing-info-isi');

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        };

        document.querySelectorAll('[data-landing-info-open]').forEach((btn) => {
            btn.addEventListener('click', () => {
                judul.textContent = btn.dataset.judul || '—';
                kategori.textContent = btn.dataset.kategori || 'Pengumuman';
                tanggal.textContent = btn.dataset.tanggal || '—';
                isi.textContent = btn.dataset.isi || '—';

                if (btn.dataset.foto) {
                    foto.src = btn.dataset.foto;
                    foto.alt = btn.dataset.judul || '';
                    foto.classList.remove('hidden');
                } else {
                    foto.removeAttribute('src');
                    foto.classList.add('hidden');
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            });
        });

        modal.querySelectorAll('[data-landing-info-close]').forEach((btn) => {
            btn.addEventListener('click', closeModal);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
        });
    })();
</script>
