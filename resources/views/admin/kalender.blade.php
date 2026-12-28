<x-layouts.dashboard
    title="Kalender Akademik"
    subtitle="Kelola agenda tahunan/semesteran pesantren serta unggah dokumen PDF kalender akademik resmi."
>
    <section class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan kalender">
        <article class="rounded-2xl border border-pine-100 bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-[0.1em] text-pine-700">Total Agenda</p>
            <p class="mt-3 text-2xl font-semibold text-pine-950">{{ $summary['total'] }}</p>
            <p class="mt-1 text-xs text-pine-900/55">Seluruh kegiatan tercatat</p>
        </article>
        <article class="rounded-2xl border border-pine-100 bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-[0.1em] text-pine-700">Mendatang</p>
            <p class="mt-3 text-2xl font-semibold text-pine-950">{{ $summary['mendatang'] }}</p>
            <p class="mt-1 text-xs text-pine-900/55">Belum selesai / akan datang</p>
        </article>
        <article class="rounded-2xl border border-pine-100 bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-[0.1em] text-pine-700">Publik</p>
            <p class="mt-3 text-2xl font-semibold text-pine-950">{{ $summary['publik'] }}</p>
            <p class="mt-1 text-xs text-pine-900/55">Tampil di halaman depan</p>
        </article>
        <article class="rounded-2xl border border-pine-100 bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-[0.1em] text-pine-700">Khusus Wali</p>
            <p class="mt-3 text-2xl font-semibold text-pine-950">{{ $summary['khususWali'] }}</p>
            <p class="mt-1 text-xs text-pine-900/55">Hanya di dashboard wali santri</p>
        </article>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white p-6">
        <h2 class="text-lg font-semibold text-pine-950">Pengaturan Periode &amp; PDF Resmi</h2>
        <p class="mt-1 text-sm text-pine-900/55">Dokumen PDF ini dapat diunduh langsung dari halaman kalender publik maupun dashboard wali.</p>

        <form method="POST" action="{{ route('admin.kalender.settings.update') }}" enctype="multipart/form-data" class="mt-5 grid gap-4 md:grid-cols-3 md:items-end">
            @csrf
            @method('PATCH')

            <div>
                <label for="label_periode" class="mb-2 block text-sm font-semibold text-pine-900">Label Periode</label>
                <input id="label_periode" name="label_periode" type="text" maxlength="100" required value="{{ old('label_periode', $setting->label_periode) }}" class="w-full rounded-xl border border-pine-200 px-4 py-3 text-sm outline-none focus:border-pine-500">
            </div>

            <div>
                <label for="file_pdf" class="mb-2 block text-sm font-semibold text-pine-900">Unggah PDF Kalender (maks 5 MB)</label>
                <input id="file_pdf" name="file_pdf" type="file" accept=".pdf,application/pdf" class="w-full rounded-xl border border-pine-200 bg-white px-3 py-2.5 text-sm">
                @if ($setting->pdfUrl())
                    <div class="mt-2 flex flex-wrap items-center gap-3 text-xs">
                        <a href="{{ $setting->pdfUrl() }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-pine-700 underline">Lihat PDF saat ini</a>
                        <label class="inline-flex items-center gap-1.5 text-red-700">
                            <input type="checkbox" name="hapus_pdf" value="1" class="rounded border-red-300">
                            Hapus PDF
                        </label>
                    </div>
                @endif
            </div>

            <button type="submit" class="btn btn-primary w-full md:w-auto">Simpan Pengaturan</button>
        </form>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white p-6">
        <h2 class="text-lg font-semibold text-pine-950">Tambah Agenda Baru</h2>

        <form method="POST" action="{{ route('admin.kalender.store') }}" class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4 xl:items-end">
            @csrf

            <div class="sm:col-span-2">
                <label for="create-judul" class="mb-2 block text-sm font-semibold text-pine-900">Judul Agenda</label>
                <input id="create-judul" name="judul" type="text" maxlength="120" required placeholder="Contoh: Ujian Akhir Semester Genap" class="w-full rounded-xl border border-pine-200 px-4 py-3 text-sm outline-none focus:border-pine-500">
            </div>

            <div>
                <label for="create-kategori" class="mb-2 block text-sm font-semibold text-pine-900">Kategori</label>
                <select id="create-kategori" name="kategori" class="w-full rounded-xl border border-pine-200 bg-white px-4 py-3 text-sm outline-none focus:border-pine-500">
                    @foreach ($kategoriOptions as $kat)
                        <option value="{{ $kat }}">{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="create-semester" class="mb-2 block text-sm font-semibold text-pine-900">Semester</label>
                <select id="create-semester" name="semester" class="w-full rounded-xl border border-pine-200 bg-white px-4 py-3 text-sm outline-none focus:border-pine-500">
                    @foreach ($semesterOptions as $sem)
                        <option value="{{ $sem }}">{{ $sem }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="create-tahun_ajaran" class="mb-2 block text-sm font-semibold text-pine-900">Tahun Ajaran</label>
                <input id="create-tahun_ajaran" name="tahun_ajaran" type="text" maxlength="20" required value="2026/2027" class="w-full rounded-xl border border-pine-200 px-4 py-3 text-sm outline-none focus:border-pine-500">
            </div>

            <div>
                <label for="create-tanggal_mulai" class="mb-2 block text-sm font-semibold text-pine-900">Tanggal Mulai</label>
                <input id="create-tanggal_mulai" name="tanggal_mulai" type="date" required class="w-full rounded-xl border border-pine-200 px-4 py-3 text-sm outline-none focus:border-pine-500">
            </div>

            <div>
                <label for="create-tanggal_selesai" class="mb-2 block text-sm font-semibold text-pine-900">Tanggal Selesai</label>
                <input id="create-tanggal_selesai" name="tanggal_selesai" type="date" required class="w-full rounded-xl border border-pine-200 px-4 py-3 text-sm outline-none focus:border-pine-500">
            </div>

            <button type="submit" class="btn btn-primary w-full xl:w-auto">Tambah Agenda</button>

            <div class="sm:col-span-2 xl:col-span-3">
                <label for="create-deskripsi" class="mb-2 block text-sm font-semibold text-pine-900">Deskripsi (opsional)</label>
                <textarea id="create-deskripsi" name="deskripsi" rows="2" maxlength="1000" placeholder="Keterangan singkat agenda" class="w-full rounded-xl border border-pine-200 px-4 py-2.5 text-sm outline-none focus:border-pine-500"></textarea>
            </div>

            <label class="flex items-center gap-2 text-sm font-medium text-pine-900/80 xl:pb-2">
                <input type="hidden" name="is_public" value="0">
                <input type="checkbox" name="is_public" value="1" checked class="h-4 w-4 rounded border-pine-300 text-pine-700">
                Tampilkan untuk publik
            </label>
        </form>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white">
        <div class="border-b border-pine-100 px-6 py-5">
            <h2 class="text-lg font-semibold text-pine-950">Daftar Agenda</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead>
                    <tr class="border-b border-pine-100 bg-pine-50/60 text-[11px] font-semibold uppercase tracking-[0.1em] text-pine-900/50">
                        <th class="px-6 py-3">Agenda</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Visibilitas</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pine-100">
                    @forelse ($events as $event)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-pine-950">{{ $event->judul }}</p>
                                <p class="text-xs text-pine-900/50">{{ $event->semester }} {{ $event->tahun_ajaran }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="badge {{ $event->badgeClasses() }}">{{ $event->kategori }}</span>
                            </td>
                            <td class="px-6 py-4 text-pine-900/75">{{ $event->dateLabel() }}</td>
                            <td class="px-6 py-4">
                                <span @class([
                                    'badge',
                                    'bg-pine-100 text-pine-800' => $event->is_public,
                                    'bg-pine-900 text-white' => ! $event->is_public,
                                ])>
                                    {{ $event->is_public ? 'Publik' : 'Khusus Wali' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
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
                                        class="rounded-full border border-pine-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-pine-700 hover:bg-pine-50"
                                    >
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('admin.kalender.destroy', $event) }}" onsubmit="return confirm('Hapus agenda ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full border border-red-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-red-700 hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-pine-900/55">Belum ada agenda kalender akademik.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div id="edit-event-modal" class="fixed inset-0 z-[80] hidden items-center justify-center p-4" role="dialog" aria-modal="true">
        <div class="absolute inset-0 bg-pine-950/60 backdrop-blur-sm" data-edit-event-close></div>
        <div class="relative z-10 w-full max-w-xl rounded-3xl bg-white p-6 shadow-2xl">
            <h2 class="text-xl font-semibold text-pine-950">Edit Agenda</h2>
            <form id="edit-event-form" method="POST" action="" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PATCH')
                <div class="sm:col-span-2">
                    <label for="edit-judul" class="mb-1 block text-sm font-semibold text-pine-900">Judul</label>
                    <input id="edit-judul" name="judul" type="text" required class="w-full rounded-xl border border-pine-200 px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="edit-kategori" class="mb-1 block text-sm font-semibold text-pine-900">Kategori</label>
                    <select id="edit-kategori" name="kategori" class="w-full rounded-xl border border-pine-200 bg-white px-4 py-2.5 text-sm">
                        @foreach ($kategoriOptions as $kat)
                            <option value="{{ $kat }}">{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="edit-semester" class="mb-1 block text-sm font-semibold text-pine-900">Semester</label>
                    <select id="edit-semester" name="semester" class="w-full rounded-xl border border-pine-200 bg-white px-4 py-2.5 text-sm">
                        @foreach ($semesterOptions as $sem)
                            <option value="{{ $sem }}">{{ $sem }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="edit-tahun_ajaran" class="mb-1 block text-sm font-semibold text-pine-900">Tahun Ajaran</label>
                    <input id="edit-tahun_ajaran" name="tahun_ajaran" type="text" required class="w-full rounded-xl border border-pine-200 px-4 py-2.5 text-sm">
                </div>
                <div class="flex items-end">
                    <label class="flex items-center gap-2 pb-2 text-sm font-medium text-pine-900/80">
                        <input type="hidden" name="is_public" value="0">
                        <input id="edit-is_public" type="checkbox" name="is_public" value="1" class="h-4 w-4 rounded border-pine-300 text-pine-700">
                        Tampilkan publik
                    </label>
                </div>
                <div>
                    <label for="edit-tanggal_mulai" class="mb-1 block text-sm font-semibold text-pine-900">Tanggal Mulai</label>
                    <input id="edit-tanggal_mulai" name="tanggal_mulai" type="date" required class="w-full rounded-xl border border-pine-200 px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="edit-tanggal_selesai" class="mb-1 block text-sm font-semibold text-pine-900">Tanggal Selesai</label>
                    <input id="edit-tanggal_selesai" name="tanggal_selesai" type="date" required class="w-full rounded-xl border border-pine-200 px-4 py-2.5 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label for="edit-deskripsi" class="mb-1 block text-sm font-semibold text-pine-900">Deskripsi</label>
                    <textarea id="edit-deskripsi" name="deskripsi" rows="2" class="w-full rounded-xl border border-pine-200 px-4 py-2.5 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2 sm:col-span-2">
                    <button type="button" data-edit-event-close class="rounded-full border border-pine-200 px-4 py-2 text-sm font-semibold text-pine-700">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('edit-event-modal');
            const form = document.getElementById('edit-event-form');
            const close = () => { modal.classList.add('hidden'); modal.classList.remove('flex'); };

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
        });
    </script>
</x-layouts.dashboard>
