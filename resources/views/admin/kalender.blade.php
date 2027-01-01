<x-layouts.dashboard
    title="Kalender Akademik"
    subtitle="Kelola agenda tahunan/semesteran pesantren serta unggah dokumen PDF kalender akademik resmi."
    :hide-header="true"
>
    {{-- Notifikasi Sukses / Error --}}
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

    {{-- 4 KPI Ringkasan --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan kalender">
        <article class="dash-card-forest dash-card-kpi rounded-3xl p-5 text-white">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-3xl font-bold tracking-tight">{{ $summary['total'] }}</p>
                    <p class="mt-2 text-[11px] font-semibold uppercase tracking-[0.12em] text-white/80">Total Agenda</p>
                    <p class="mt-1 text-xs text-white/60">Seluruh kegiatan tercatat</p>
                </div>
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/10 text-white/90">
                    <x-icon name="calendar" class="h-5 w-5" />
                </span>
            </div>
        </article>

        <article class="dash-card-forest dash-card-kpi rounded-3xl p-5 text-white">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-3xl font-bold tracking-tight">{{ $summary['mendatang'] }}</p>
                    <p class="mt-2 text-[11px] font-semibold uppercase tracking-[0.12em] text-white/80">Mendatang</p>
                    <p class="mt-1 text-xs text-white/60">Belum selesai / akan datang</p>
                </div>
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/10 text-white/90">
                    <x-icon name="clock" class="h-5 w-5" />
                </span>
            </div>
        </article>

        <article class="dash-card-forest dash-card-kpi rounded-3xl p-5 text-white">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-3xl font-bold tracking-tight">{{ $summary['publik'] }}</p>
                    <p class="mt-2 text-[11px] font-semibold uppercase tracking-[0.12em] text-white/80">Publik</p>
                    <p class="mt-1 text-xs text-white/60">Tampil di halaman depan</p>
                </div>
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/10 text-white/90">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                    </svg>
                </span>
            </div>
        </article>

        <article class="dash-card-forest dash-card-kpi rounded-3xl p-5 text-white">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-3xl font-bold tracking-tight">{{ $summary['khususWali'] }}</p>
                    <p class="mt-2 text-[11px] font-semibold uppercase tracking-[0.12em] text-white/80">Khusus Wali</p>
                    <p class="mt-1 text-xs text-white/60">Hanya di dashboard wali santri</p>
                </div>
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/10 text-white/90">
                    <x-icon name="users" class="h-5 w-5" />
                </span>
            </div>
        </article>
    </section>

    {{-- Grid Utama: Kiri (Pengaturan + Daftar Agenda) | Kanan (Tambah Agenda Baru) --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-12 lg:items-start">
        {{-- Kolom Kiri --}}
        <div class="space-y-6 lg:col-span-7">
            {{-- 1. Pengaturan Kalender & PDF --}}
            <section class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="pengaturan-kalender-heading">
                <h2 id="pengaturan-kalender-heading" class="text-xl font-bold tracking-tight">Pengaturan Kalender &amp; PDF</h2>
                <p class="mt-1 text-xs text-white/65">Unggah PDF Kalender (maks 5 MB) &amp; Label Periode.</p>

                <form method="POST" action="{{ route('admin.kalender.settings.update') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="label_periode" class="mb-1.5 block text-xs font-semibold text-white/85">Label Periode</label>
                            <input
                                id="label_periode"
                                name="label_periode"
                                type="text"
                                maxlength="100"
                                required
                                value="{{ old('label_periode', $setting->label_periode) }}"
                                class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]"
                            >
                        </div>

                        <div>
                            <label for="file_pdf" class="mb-1.5 block text-xs font-semibold text-white/85">File Kalender</label>
                            <input
                                id="file_pdf"
                                name="file_pdf"
                                type="file"
                                accept=".pdf,application/pdf"
                                class="w-full rounded-xl bg-white px-3 py-2 text-xs text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-[#0f3b2e] file:px-3 file:py-1 file:text-xs file:font-semibold file:text-white"
                            >
                        </div>
                    </div>

                    @if ($setting->pdfUrl())
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-white/10 px-4 py-2.5 text-xs">
                            <a href="{{ $setting->pdfUrl() }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-amber-300 underline hover:text-amber-200">
                                Lihat PDF saat ini
                            </a>
                            <label class="inline-flex items-center gap-2 text-red-200">
                                <input type="checkbox" name="hapus_pdf" value="1" class="h-4 w-4 rounded border-red-300">
                                Hapus PDF
                            </label>
                        </div>
                    @endif

                    <button type="submit" class="btn-dash-orange w-full rounded-xl px-5 py-3 text-sm font-semibold text-white">
                        + Simpan Pengaturan
                    </button>
                </form>
            </section>

            {{-- 2. Daftar Agenda --}}
            <section class="dash-card-plain rounded-3xl p-6 text-white" aria-labelledby="daftar-agenda-heading">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 id="daftar-agenda-heading" class="text-xl font-bold tracking-tight">Daftar Agenda</h2>
                    <span class="rounded-full bg-white/15 px-3 py-0.5 text-xs font-semibold text-white">
                        {{ $events->count() }} agenda
                    </span>
                </div>

                <div class="dash-scroll-light mt-4" style="max-height: 440px; overflow-y: auto; overflow-x: auto;">
                    <table class="w-full min-w-[680px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-white/15 text-[11px] font-semibold uppercase tracking-wide text-white/75">
                                <th scope="col" class="pb-2.5 pr-4">Agenda</th>
                                <th scope="col" class="pb-2.5 pr-4">Kategori</th>
                                <th scope="col" class="pb-2.5 pr-4">Tanggal</th>
                                <th scope="col" class="pb-2.5 pr-4">Visibilitas</th>
                                <th scope="col" class="pb-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse ($events as $event)
                                <tr>
                                    <td class="py-3.5 pr-4">
                                        <p class="font-semibold text-white">{{ $event->judul }}</p>
                                        <p class="mt-0.5 text-xs text-white/60">{{ $event->semester }} {{ $event->tahun_ajaran }}</p>
                                    </td>
                                    <td class="py-3.5 pr-4">
                                        <span class="inline-flex rounded-full bg-white/15 px-2.5 py-0.5 text-[11px] font-semibold text-white">
                                            {{ $event->kategori }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 pr-4 text-xs text-white/85 whitespace-nowrap">
                                        {{ $event->dateLabel() }}
                                    </td>
                                    <td class="py-3.5 pr-4">
                                        <span @class([
                                            'inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold whitespace-nowrap',
                                            'bg-emerald-200 text-emerald-950' => $event->is_public,
                                            'bg-amber-200 text-amber-950' => ! $event->is_public,
                                        ])>
                                            {{ $event->is_public ? 'Publik' : 'Khusus Wali' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button
                                                type="button"
                                                data-edit-event-trigger
                                                data-update-url="{{ route('admin.kalender.update', $event) }}"
                                                data-judul="{{ $event->judul }}"
                                                data-deskripsi="{{ $event->deskripsi }}"
                                                data-kategori="{{ $event->kategori }}"
                                                data-tahun-ajaran="{{ $event->tahun_ajaran }}"
                                                data-semester="{{ $event->semester }}"
                                                data-tanggal-mulai="{{ $event->tanggal_mulai->format('Y-m-d') }}"
                                                data-tanggal-selesai="{{ $event->tanggal_selesai->format('Y-m-d') }}"
                                                data-is-public="{{ $event->is_public ? '1' : '0' }}"
                                                class="rounded-lg bg-white px-2.5 py-1 text-[11px] font-bold text-[#0f3b2e] transition hover:bg-emerald-50"
                                            >
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('admin.kalender.destroy', $event) }}" onsubmit="return confirm('Hapus agenda ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg bg-red-600 px-2.5 py-1 text-[11px] font-semibold text-white transition hover:bg-red-700">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 text-center">
                                        <div class="mx-auto grid h-11 w-11 place-items-center rounded-xl bg-white/10 text-white/70">
                                            <x-icon name="calendar" class="h-5 w-5" />
                                        </div>
                                        <p class="mt-3 text-sm font-semibold text-white">Belum ada agenda kalender akademik.</p>
                                        <p class="mt-1 text-xs text-white/60">Agenda yang ditambahkan akan muncul di tabel ini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        {{-- Kolom Kanan: Form Tambah Agenda Baru --}}
        <aside class="lg:sticky lg:top-6 lg:col-span-5">
            <section class="dash-card-forest rounded-3xl p-6 text-white" aria-labelledby="tambah-agenda-heading">
                <h2 id="tambah-agenda-heading" class="text-xl font-bold tracking-tight">Tambah Agenda Baru</h2>
                <p class="mt-1 text-xs text-white/65">Tambahkan agenda baru untuk kalender akademik santri.</p>

                <form method="POST" action="{{ route('admin.kalender.store') }}" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="create-judul" class="mb-1.5 block text-xs font-semibold text-white/85">Judul Agenda</label>
                        <input
                            id="create-judul"
                            name="judul"
                            type="text"
                            maxlength="120"
                            required
                            value="{{ old('judul') }}"
                            placeholder="Contoh: Ujian Akhir Semester Genap"
                            class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]"
                        >
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="create-kategori" class="mb-1.5 block text-xs font-semibold text-white/85">Kategori</label>
                            <select
                                id="create-kategori"
                                name="kategori"
                                class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]"
                            >
                                @foreach ($kategoriOptions as $kat)
                                    <option value="{{ $kat }}" @selected(old('kategori') === $kat)>{{ $kat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="create-semester" class="mb-1.5 block text-xs font-semibold text-white/85">Semester</label>
                            <select
                                id="create-semester"
                                name="semester"
                                class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]"
                            >
                                @foreach ($semesterOptions as $sem)
                                    <option value="{{ $sem }}" @selected(old('semester') === $sem)>{{ $sem }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="create-tahun_ajaran" class="mb-1.5 block text-xs font-semibold text-white/85">Tahun Ajaran</label>
                            <input
                                id="create-tahun_ajaran"
                                name="tahun_ajaran"
                                type="text"
                                maxlength="20"
                                required
                                value="{{ old('tahun_ajaran', '2026/2027') }}"
                                placeholder="2026/2027"
                                class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]"
                            >
                        </div>

                        <div>
                            <label for="create-tanggal_mulai" class="mb-1.5 block text-xs font-semibold text-white/85">Tanggal Mulai</label>
                            <input
                                id="create-tanggal_mulai"
                                name="tanggal_mulai"
                                type="date"
                                required
                                value="{{ old('tanggal_mulai') }}"
                                class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="create-tanggal_selesai" class="mb-1.5 block text-xs font-semibold text-white/85">Tanggal Selesai</label>
                        <input
                            id="create-tanggal_selesai"
                            name="tanggal_selesai"
                            type="date"
                            required
                            value="{{ old('tanggal_selesai') }}"
                            class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]"
                        >
                    </div>

                    <div>
                        <label for="create-deskripsi" class="mb-1.5 block text-xs font-semibold text-white/85">Deskripsi (opsional)</label>
                        <textarea
                            id="create-deskripsi"
                            name="deskripsi"
                            rows="2"
                            maxlength="1000"
                            placeholder="Keterangan singkat agenda..."
                            class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]"
                        >{{ old('deskripsi') }}</textarea>
                    </div>

                    <label class="flex items-center gap-2.5 text-xs font-medium text-white/90">
                        <input type="hidden" name="is_public" value="0">
                        <input
                            type="checkbox"
                            name="is_public"
                            value="1"
                            @checked(old('is_public', '1') == '1')
                            class="h-4 w-4 rounded border-white/30 text-[#e58632] focus:ring-[#e58632]"
                        >
                        Tampilkan untuk publik
                    </label>

                    <button type="submit" class="btn-dash-orange w-full rounded-xl px-5 py-3 text-sm font-semibold text-white">
                        + Tambah Agenda
                    </button>
                </form>
            </section>
        </aside>
    </div>

    {{-- Modal Edit Agenda --}}
    <div id="edit-event-modal" class="fixed inset-0 z-[80] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="edit-event-title">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" data-edit-event-close></div>
        <div class="relative z-10 w-full max-w-xl rounded-3xl bg-[#0f3b2e] p-6 text-white shadow-2xl ring-1 ring-white/10">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 id="edit-event-title" class="text-xl font-bold">Edit Agenda</h2>
                    <p class="mt-0.5 text-xs text-white/65">Perbarui rincian kegiatan kalender akademik.</p>
                </div>
                <button type="button" data-edit-event-close class="rounded-full px-2 py-1 text-sm text-white/70 hover:bg-white/10 hover:text-white">&times;</button>
            </div>

            <form id="edit-event-form" method="POST" action="" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PATCH')

                <div class="sm:col-span-2">
                    <label for="edit-judul" class="mb-1.5 block text-xs font-semibold text-white/85">Judul Agenda</label>
                    <input id="edit-judul" name="judul" type="text" required maxlength="120" class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                </div>

                <div>
                    <label for="edit-kategori" class="mb-1.5 block text-xs font-semibold text-white/85">Kategori</label>
                    <select id="edit-kategori" name="kategori" class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                        @foreach ($kategoriOptions as $kat)
                            <option value="{{ $kat }}">{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="edit-semester" class="mb-1.5 block text-xs font-semibold text-white/85">Semester</label>
                    <select id="edit-semester" name="semester" class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                        @foreach ($semesterOptions as $sem)
                            <option value="{{ $sem }}">{{ $sem }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="edit-tahun_ajaran" class="mb-1.5 block text-xs font-semibold text-white/85">Tahun Ajaran</label>
                    <input id="edit-tahun_ajaran" name="tahun_ajaran" type="text" required maxlength="20" class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                </div>

                <div class="flex items-end">
                    <label class="flex items-center gap-2 pb-2.5 text-xs font-medium text-white/90">
                        <input type="hidden" name="is_public" value="0">
                        <input id="edit-is_public" type="checkbox" name="is_public" value="1" class="h-4 w-4 rounded border-white/30 text-[#e58632]">
                        Tampilkan untuk publik
                    </label>
                </div>

                <div>
                    <label for="edit-tanggal_mulai" class="mb-1.5 block text-xs font-semibold text-white/85">Tanggal Mulai</label>
                    <input id="edit-tanggal_mulai" name="tanggal_mulai" type="date" required class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                </div>

                <div>
                    <label for="edit-tanggal_selesai" class="mb-1.5 block text-xs font-semibold text-white/85">Tanggal Selesai</label>
                    <input id="edit-tanggal_selesai" name="tanggal_selesai" type="date" required class="w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]">
                </div>

                <div class="sm:col-span-2">
                    <label for="edit-deskripsi" class="mb-1.5 block text-xs font-semibold text-white/85">Deskripsi (opsional)</label>
                    <textarea id="edit-deskripsi" name="deskripsi" rows="2" maxlength="1000" class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-1 sm:col-span-2">
                    <button type="button" data-edit-event-close class="rounded-xl border border-white/25 px-4 py-2 text-xs font-semibold text-white/85 hover:bg-white/10">Batal</button>
                    <button type="submit" class="btn-dash-orange rounded-xl px-5 py-2 text-xs font-semibold text-white">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('edit-event-modal');
            const form = document.getElementById('edit-event-form');
            const close = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            document.querySelectorAll('[data-edit-event-trigger]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    form.action = btn.dataset.updateUrl;
                    document.getElementById('edit-judul').value = btn.dataset.judul || '';
                    document.getElementById('edit-deskripsi').value = btn.dataset.deskripsi || '';
                    document.getElementById('edit-kategori').value = btn.dataset.kategori || 'Akademik';
                    document.getElementById('edit-semester').value = btn.dataset.semester || 'Genap';
                    document.getElementById('edit-tahun_ajaran').value = btn.dataset.tahunAjaran || '';
                    document.getElementById('edit-tanggal_mulai').value = btn.dataset.tanggalMulai || '';
                    document.getElementById('edit-tanggal_selesai').value = btn.dataset.tanggalSelesai || '';
                    document.getElementById('edit-is_public').checked = btn.dataset.isPublic === '1';
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
            });

            modal.querySelectorAll('[data-edit-event-close]').forEach((el) => el.addEventListener('click', close));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) close();
            });
        });
    </script>
</x-layouts.dashboard>
