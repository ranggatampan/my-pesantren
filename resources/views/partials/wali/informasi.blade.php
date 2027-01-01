@php
    $contactPhone = config('pesantren.phone', '-');
    $contactPhoneLink = preg_replace('/[^0-9]/', '', (string) config('pesantren.phone_link', ''));
    $contactEmail = config('pesantren.email', '-');
    $unpaidTagihansCount = $tagihans->filter(fn ($t) => ($t->status->value ?? $t->status) !== 'lunas')->count();
@endphp

<div class="space-y-6">
    {{-- Banner Menunggu Verifikasi (jika layanan masih terkunci) --}}
    @if ($servicesLocked)
        <section class="rounded-3xl border border-amber-200 bg-amber-50 p-5 text-amber-950 sm:p-6" aria-labelledby="verifikasi-heading">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-amber-200/70 text-amber-800">
                        <x-icon name="clock" class="h-5 w-5" />
                    </span>
                    <div>
                        <h2 id="verifikasi-heading" class="text-base font-bold">Menunggu Verifikasi Pendaftaran</h2>
                        <p class="mt-1 max-w-2xl text-xs leading-relaxed text-amber-900/80">
                            @if ($pendingSantris > 0)
                                {{ $pendingSantris }} pendaftaran santri Anda sedang ditinjau admin.
                            @else
                                Pendaftaran santri Anda sedang ditinjau admin.
                            @endif
                            Layanan E-Wallet, Pembayaran SPP, Koperasi, dan Donasi akan aktif otomatis setelah disetujui.
                        </p>
                    </div>
                </div>
                @if ($psb->is_open)
                    <a href="{{ route('psb.index') }}" class="btn-dash-orange inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-semibold text-white">
                        + Daftar Santri Baru
                    </a>
                @endif
            </div>
        </section>
    @endif

    {{-- 1. Informasi Pendaftaran Anak --}}
    <section class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="wali-santri-heading">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 id="wali-santri-heading" class="text-xl font-bold tracking-tight">Informasi pendaftaran anak</h2>
            <span class="rounded-full bg-white/15 px-3 py-0.5 text-xs font-semibold text-white">
                {{ $santris->count() }} santri
            </span>
        </div>

        <div class="dash-scroll-light mt-4 overflow-x-auto">
            <table class="w-full min-w-[780px] text-left text-sm">
                <thead>
                    <tr class="border-b border-white/15 text-[11px] font-semibold uppercase tracking-wide text-white/75">
                        <th scope="col" class="pb-2.5 pr-4">Nama Santri</th>
                        <th scope="col" class="pb-2.5 pr-4">NISN</th>
                        <th scope="col" class="pb-2.5 pr-4">Jenjang</th>
                        <th scope="col" class="pb-2.5 pr-4">Tanggal Lahir</th>
                        <th scope="col" class="pb-2.5 pr-4">Berkas</th>
                        <th scope="col" class="pb-2.5 pr-4">Status</th>
                        <th scope="col" class="pb-2.5 text-right">Terdaftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse ($santris as $santri)
                        @php
                            $berkasLengkap = ! empty($santri->pas_foto) && ! empty($santri->kartu_keluarga) && ! empty($santri->akta_kelahiran);
                            $statusVal = $santri->status_pendaftaran->value ?? (string) $santri->status_pendaftaran;
                            $statusLabel = method_exists($santri->status_pendaftaran, 'label')
                                ? $santri->status_pendaftaran->label()
                                : ucfirst($statusVal);
                        @endphp
                        <tr data-santri-row @class(['hidden' => $loop->index >= 4])>
                            <td class="py-3.5 pr-4 font-semibold text-white">{{ $santri->nama_lengkap }}</td>
                            <td class="py-3.5 pr-4 font-mono text-xs text-white/85">{{ $santri->nisn ?: '-' }}</td>
                            <td class="py-3.5 pr-4 text-xs text-white/85">{{ $santri->jenjang_tujuan ?: '-' }}</td>
                            <td class="py-3.5 pr-4 text-xs text-white/85 whitespace-nowrap">
                                {{ $santri->tanggal_lahir ? $santri->tanggal_lahir->locale('id')->translatedFormat('d F Y') : '-' }}
                            </td>
                            <td class="py-3.5 pr-4">
                                @if ($berkasLengkap)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500 px-2.5 py-0.5 text-[11px] font-semibold text-white">
                                        <x-icon name="check" class="h-3 w-3" />
                                        Lengkap
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-amber-200 px-2.5 py-0.5 text-[11px] font-semibold text-amber-950">
                                        Belum lengkap
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 pr-4">
                                <span @class([
                                    'inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold whitespace-nowrap',
                                    'bg-emerald-500 text-white' => $statusVal === 'diterima',
                                    'bg-amber-200 text-amber-950' => $statusVal === 'pending',
                                    'bg-red-200 text-red-950' => $statusVal === 'ditolak',
                                ])>
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="py-3.5 text-right text-xs text-white/75 whitespace-nowrap">
                                {{ $santri->created_at ? $santri->created_at->locale('id')->translatedFormat('d M Y') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-sm text-white/70">
                                Belum ada data pendaftaran santri.
                                @if ($psb->is_open)
                                    <a href="{{ route('psb.index') }}" class="ml-1 font-semibold text-amber-300 underline hover:text-amber-200">
                                        Daftar sekarang
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($santris->count() > 4)
            <div class="mt-4 flex justify-center">
                <button
                    type="button"
                    id="toggle-santri-rows"
                    class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-5 py-2 text-xs font-semibold text-white transition hover:bg-white/25"
                >
                    <span>Lihat Semua ({{ $santris->count() }})</span>
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </button>
            </div>
        @endif
    </section>

    {{-- Grid Bawah: Kiri (SPP + Kontak) | Kanan (Pengumuman Pesantren) --}}
    <div class="grid gap-6 lg:grid-cols-12 lg:items-start">
        {{-- Kolom Kiri --}}
        <div class="space-y-4 lg:col-span-5">
            <section class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="wali-spp-heading">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 id="wali-spp-heading" class="text-xl font-bold tracking-tight">Pembayaran SPP</h2>
                    @if ($unpaidTagihansCount > 0)
                        <span class="rounded-full bg-red-500/90 px-2.5 py-0.5 text-[11px] font-semibold text-white">
                            {{ $unpaidTagihansCount }} belum dibayar
                        </span>
                    @endif
                </div>

                <div class="dash-scroll-light mt-4 overflow-x-auto">
                    <table class="w-full min-w-[360px] text-left text-xs">
                        <thead>
                            <tr class="border-b border-white/15 text-[11px] font-semibold uppercase tracking-wide text-white/75">
                                <th scope="col" class="pb-2.5 pr-3">Nama Santri</th>
                                <th scope="col" class="pb-2.5 pr-3">Tagihan</th>
                                <th scope="col" class="pb-2.5 pr-3">Status</th>
                                <th scope="col" class="pb-2.5 text-right">Periode</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse ($tagihans->take(4) as $tagihan)
                                @php
                                    $isLunas = ($tagihan->status->value ?? $tagihan->status) === 'lunas';
                                    $periodeLabel = $tagihan->bulan_tahun
                                        ? \Illuminate\Support\Carbon::parse($tagihan->bulan_tahun . '-01')->locale('id')->translatedFormat('M Y')
                                        : '-';
                                @endphp
                                <tr>
                                    <td class="py-3 pr-3 font-semibold text-white">
                                        {{ $tagihan->santri?->nama_lengkap ?? '-' }}
                                    </td>
                                    <td class="py-3 pr-3 font-semibold text-white whitespace-nowrap">
                                        Rp {{ number_format((int) $tagihan->nominal, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 pr-3">
                                        <span @class([
                                            'inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold whitespace-nowrap',
                                            'bg-emerald-500 text-white' => $isLunas,
                                            'bg-red-600 text-white' => ! $isLunas,
                                        ])>
                                            {{ $isLunas ? 'Terbayar' : 'Belum terbayar' }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right text-white/80 whitespace-nowrap">{{ $periodeLabel }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-xs text-white/65">
                                        Belum ada tagihan SPP.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @unless ($servicesLocked)
                    <div class="mt-5 flex flex-wrap gap-3">
                        <a
                            href="#keuangan"
                            class="flex-1 rounded-xl bg-white/15 px-4 py-2.5 text-center text-xs font-semibold text-white transition hover:bg-white/25"
                        >
                            Cek Semua Tagihan
                        </a>
                        @if ($unpaidTagihansCount > 0)
                            <a
                                href="#keuangan"
                                class="btn-dash-orange flex-1 rounded-xl px-4 py-2.5 text-center text-xs font-semibold text-white"
                            >
                                Bayar Sekarang
                            </a>
                        @endif
                    </div>
                @endunless
            </section>

            {{-- Hubungi Pengurus Pesantren --}}
            <div class="dash-card-plain flex flex-wrap items-center justify-between gap-3 rounded-2xl px-5 py-3.5 text-xs text-white">
                <span class="font-semibold">Hubungi Pengurus Pesantren</span>
                <div class="flex flex-wrap items-center gap-3 text-white/90">
                    @if ($contactPhoneLink !== '')
                        <a
                            href="https://wa.me/{{ $contactPhoneLink }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 font-semibold text-emerald-300 hover:text-emerald-200"
                        >
                            <span>{{ $contactPhone }}</span>
                        </a>
                    @else
                        <span>{{ $contactPhone }}</span>
                    @endif
                    <span class="text-white/30">|</span>
                    <a href="mailto:{{ $contactEmail }}" class="hover:underline">{{ $contactEmail }}</a>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Pengumuman Pesantren (Real DB `informasis`) --}}
        <section class="dash-card-plain rounded-3xl p-6 text-white lg:col-span-7" aria-labelledby="wali-pengumuman-heading">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 id="wali-pengumuman-heading" class="text-xl font-bold tracking-tight">Pengumuman Pesantren</h2>
                <span class="rounded-full bg-white/15 px-3 py-0.5 text-xs font-semibold text-white">
                    {{ $informasis->count() }} informasi
                </span>
            </div>

            @if ($informasis->isEmpty())
                <div class="mt-5 rounded-2xl border border-dashed border-white/20 bg-white/5 px-6 py-12 text-center">
                    <p class="text-sm font-semibold text-white">Belum ada pengumuman terbaru.</p>
                    <p class="mt-1 text-xs text-white/60">Informasi dan agenda dari pengurus pesantren akan tampil di sini.</p>
                </div>
            @else
                <div class="dash-scroll-light mt-5 flex gap-4 overflow-x-auto pb-2">
                    @foreach ($informasis as $info)
                        @php
                            $gambarUrl = $info->gambar ? \Illuminate\Support\Facades\Storage::disk('public')->url($info->gambar) : null;
                            $tglLabel = $info->tanggal_publikasi
                                ? \Illuminate\Support\Carbon::parse($info->tanggal_publikasi)->locale('id')->translatedFormat('d M Y')
                                : '-';
                        @endphp
                        <button
                            type="button"
                            data-wali-info-open
                            data-judul="{{ $info->judul }}"
                            data-kategori="{{ $info->kategori ?? 'Umum' }}"
                            data-tanggal="{{ $tglLabel }}"
                            data-isi="{{ $info->isi }}"
                            data-gambar="{{ $gambarUrl ?? '' }}"
                            class="group relative flex h-56 w-52 shrink-0 flex-col justify-end overflow-hidden rounded-2xl border border-white/10 bg-[#0b2f24] text-left transition hover:-translate-y-1 hover:border-white/25"
                        >
                            @if ($gambarUrl)
                                <img
                                    src="{{ $gambarUrl }}"
                                    alt="{{ $info->judul }}"
                                    loading="lazy"
                                    class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-transparent"></div>
                            @else
                                <div class="absolute inset-0 bg-gradient-to-br from-emerald-800/70 via-[#0f3b2e] to-[#08221a]"></div>
                            @endif

                            <div class="relative z-10 p-4">
                                <span class="inline-flex rounded-full bg-white/20 px-2 py-0.5 text-[10px] font-semibold text-white backdrop-blur-sm">
                                    {{ $info->kategori ?? 'Informasi' }}
                                </span>
                                <h3 class="mt-2 line-clamp-2 text-sm font-bold leading-snug text-white">
                                    {{ $info->judul }}
                                </h3>
                                <p class="mt-1 text-[11px] text-white/75">{{ $tglLabel }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</div>

{{-- Modal Baca Pengumuman --}}
<div id="wali-info-modal" class="fixed inset-0 z-[80] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="wali-info-modal-title">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" data-wali-info-close></div>
    <div class="relative z-10 max-h-[88vh] w-full max-w-lg overflow-y-auto rounded-3xl bg-[#0f3b2e] p-6 text-white shadow-2xl ring-1 ring-white/10">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p id="wali-info-modal-meta" class="text-[11px] font-semibold uppercase tracking-wide text-amber-300"></p>
                <h3 id="wali-info-modal-title" class="mt-1 text-xl font-bold leading-snug"></h3>
            </div>
            <button type="button" data-wali-info-close class="rounded-full px-2 py-1 text-sm text-white/70 hover:bg-white/10 hover:text-white">&times;</button>
        </div>

        <img id="wali-info-modal-img" src="" alt="" class="mt-4 hidden max-h-56 w-full rounded-2xl object-cover">

        <p id="wali-info-modal-body" class="mt-4 whitespace-pre-line text-sm leading-relaxed text-white/85"></p>

        <div class="mt-6 flex justify-end">
            <button type="button" data-wali-info-close class="rounded-xl bg-white/15 px-5 py-2 text-xs font-semibold text-white hover:bg-white/25">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Toggle Lihat Semua Santri
        const toggleBtn = document.getElementById('toggle-santri-rows');
        if (toggleBtn) {
            let expanded = false;
            const total = document.querySelectorAll('[data-santri-row]').length;
            toggleBtn.addEventListener('click', () => {
                expanded = !expanded;
                document.querySelectorAll('[data-santri-row]').forEach((row, idx) => {
                    if (idx >= 4) row.classList.toggle('hidden', !expanded);
                });
                toggleBtn.querySelector('span').textContent = expanded ? 'Tampilkan Ringkas' : `Lihat Semua (${total})`;
            });
        }

        // Modal Pengumuman
        const modal = document.getElementById('wali-info-modal');
        if (!modal) return;
        const close = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        document.querySelectorAll('[data-wali-info-open]').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.getElementById('wali-info-modal-meta').textContent = `${btn.dataset.kategori} · ${btn.dataset.tanggal}`;
                document.getElementById('wali-info-modal-title').textContent = btn.dataset.judul || '';
                document.getElementById('wali-info-modal-body').textContent = btn.dataset.isi || '';
                const img = document.getElementById('wali-info-modal-img');
                if (btn.dataset.gambar) {
                    img.src = btn.dataset.gambar;
                    img.alt = btn.dataset.judul || '';
                    img.classList.remove('hidden');
                } else {
                    img.classList.add('hidden');
                }
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });

        modal.querySelectorAll('[data-wali-info-close]').forEach((el) => el.addEventListener('click', close));
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) close();
        });
    });
</script>
