<x-layouts.public :pesantren="$pesantren" title="Pendaftaran Santri Baru">
    <section class="section-pad">
        <div class="shell">
            <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                <div class="reveal max-w-2xl">
                    <p class="eyebrow">
                        <span class="h-1.5 w-1.5 rounded-full bg-pine-500"></span>
                        Pendaftaran Santri Baru
                    </p>
                    <h1 class="heading-lg mt-5 font-serif">Mulai langkah pertama menuju keluarga {{ $pesantren['short_name'] }}.</h1>
                    <p class="lede mt-5">
                        Isi data calon santri dengan benar. Tim PSB akan memverifikasi pendaftaran Anda dan menghubungi melalui kontak yang terdaftar.
                    </p>
                </div>
                <div class="reveal reveal-delay-1 inline-flex items-center gap-3 self-start rounded-2xl border border-emerald-900/10 bg-white px-4 py-3 text-sm text-pine-800 shadow-xl shadow-emerald-900/5 lg:self-end">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-pine-500 opacity-60"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-pine-600"></span>
                    </span>
                    {{ $psb->heroGelombangLabel() }} · {{ $psb->periode }}
                </div>
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-[1.1fr_0.9fr] lg:items-start">
                <div class="reveal rounded-[2rem] border border-emerald-900/10 bg-white p-6 shadow-xl shadow-emerald-900/5 sm:p-8">
                    <h2 class="font-serif text-xl font-semibold tracking-tight text-pine-950">Formulir pendaftaran</h2>
                    <p class="mt-1.5 text-sm leading-relaxed text-pine-900/55">
                        Kolom bertanda wajib harus diisi. Satu NISN hanya dapat didaftarkan satu kali.
                    </p>

                    <form method="POST" action="{{ route('psb.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-6">
                        @csrf

                        @if ($errors->any())
                            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                                Periksa kembali data yang Anda isi. Beberapa kolom masih belum valid.
                            </div>
                        @endif

                        @guest
                            <fieldset class="min-w-0">
                                <legend class="font-serif text-base font-semibold text-pine-950">Data akun wali santri</legend>
                                <p class="mt-1 text-xs leading-relaxed text-pine-900/55">Akun ini digunakan untuk memantau status pendaftaran dan layanan pesantren lainnya.</p>

                                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <x-form-input
                                            name="name"
                                            label="Nama Lengkap Wali"
                                            placeholder="Nama sesuai identitas"
                                            autocomplete="name"
                                            :value="old('name')"
                                            required
                                        />
                                    </div>

                                    <div class="sm:col-span-2">
                                        <x-form-input
                                            name="email"
                                            label="Alamat Email"
                                            type="email"
                                            placeholder="nama@email.com"
                                            autocomplete="email"
                                            :value="old('email')"
                                            required
                                        />
                                    </div>

                                    <x-form-input
                                        name="password"
                                        label="Kata Sandi"
                                        type="password"
                                        placeholder="Minimal 8 karakter"
                                        autocomplete="new-password"
                                        required
                                    />

                                    <x-form-input
                                        name="password_confirmation"
                                        label="Konfirmasi Kata Sandi"
                                        type="password"
                                        placeholder="Ulangi kata sandi"
                                        autocomplete="new-password"
                                        required
                                    />

                                    <p class="sm:col-span-2 text-xs leading-relaxed text-pine-900/50">
                                        Kata sandi minimal 8 karakter dan harus mengandung huruf serta angka.
                                    </p>
                                </div>
                            </fieldset>
                        @endguest

                        @auth
                            <div class="rounded-2xl border border-pine-100 bg-pine-50/60 p-4">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-pine-700">Masuk sebagai wali santri</p>
                                <p class="mt-2 text-sm font-semibold text-pine-950">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-pine-900/60">{{ auth()->user()->email }}</p>
                                <p class="mt-2 text-xs leading-relaxed text-pine-900/55">
                                    Pendaftaran akan langsung terhubung ke akun Anda, tanpa perlu membuat akun baru.
                                </p>
                            </div>
                        @endauth

                        <fieldset class="min-w-0 border-t border-pine-100 pt-6">
                            <legend class="font-serif text-base font-semibold text-pine-950">Data kontak wali</legend>
                            <p class="mt-1 text-xs leading-relaxed text-pine-900/55">Nomor dan alamat ini digunakan panitia untuk menghubungi Anda selama proses verifikasi.</p>

                            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                                <x-form-input
                                    name="no_hp"
                                    label="Nomor WhatsApp Aktif"
                                    type="tel"
                                    placeholder="Contoh: 081234567890"
                                    inputmode="tel"
                                    autocomplete="tel"
                                    :value="old('no_hp')"
                                    required
                                />

                                <div class="sm:col-span-2">
                                    <x-form-textarea
                                        name="alamat"
                                        label="Alamat Domisili Singkat"
                                        placeholder="Contoh: Desa Sukamaju RT 02/03, Kec. Ungaran, Kab. Semarang"
                                        rows="2"
                                        maxlength="300"
                                        :value="old('alamat')"
                                        required
                                    />
                                    <p class="mt-2 text-xs leading-relaxed text-pine-900/50">Cukup alamat domisili saat ini. Detail alamat dapat dilengkapi saat verifikasi.</p>
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="min-w-0 border-t border-pine-100 pt-6">
                            <legend class="font-serif text-base font-semibold text-pine-950">Data calon santri</legend>

                            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <x-form-input
                                        name="nama_lengkap"
                                        label="Nama Lengkap Santri"
                                        placeholder="Nama sesuai akta kelahiran"
                                        autocomplete="off"
                                        :value="old('nama_lengkap')"
                                        required
                                    />
                                </div>

                                <x-form-input
                                    name="nisn"
                                    label="NISN"
                                    placeholder="10 digit NISN"
                                    inputmode="numeric"
                                    maxlength="10"
                                    pattern="[0-9]{10}"
                                    autocomplete="off"
                                    :value="old('nisn')"
                                    required
                                />

                                <x-form-select
                                    name="jenis_kelamin"
                                    label="Jenis Kelamin"
                                    placeholder="Pilih jenis kelamin"
                                    :options="['L' => 'Laki-laki', 'P' => 'Perempuan']"
                                    required
                                />

                                <x-form-input
                                    name="tempat_lahir"
                                    label="Tempat Lahir"
                                    placeholder="Contoh: Sukabumi"
                                    autocomplete="off"
                                    :value="old('tempat_lahir')"
                                    required
                                />

                                <x-form-input
                                    name="tanggal_lahir"
                                    label="Tanggal Lahir"
                                    type="date"
                                    max="{{ now()->toDateString() }}"
                                    :value="old('tanggal_lahir')"
                                    required
                                />

                                <x-form-input
                                    name="asal_sekolah"
                                    label="Asal Sekolah"
                                    placeholder="Contoh: SD Negeri 1 Sukabumi"
                                    autocomplete="off"
                                    :value="old('asal_sekolah')"
                                    required
                                />

                                <x-form-select
                                    name="jenjang_tujuan"
                                    label="Jenjang / Program Tujuan"
                                    placeholder="Pilih jenjang tujuan"
                                    :options="$jenjangOptions"
                                    required
                                />
                            </div>
                        </fieldset>

                        <fieldset class="min-w-0 border-t border-pine-100 pt-6">
                            <legend class="font-serif text-base font-semibold text-pine-950">Unggah berkas persyaratan</legend>
                            <p class="mt-1 text-xs leading-relaxed text-pine-900/55">Semua berkas maksimal 2 MB. Pastikan hasil pindai atau foto terbaca jelas.</p>

                            <div class="mt-5 grid gap-5">
                                <div class="grid gap-5 sm:grid-cols-[10rem_1fr] sm:items-start">
                                    <div>
                                        <p class="mb-2 text-sm font-semibold text-pine-900">Pratinjau pas foto</p>
                                        <div id="pas_foto_preview" class="flex aspect-[3/4] w-40 items-center justify-center overflow-hidden rounded-2xl border border-dashed border-pine-200 bg-pine-50/60">
                                            <img data-pas-foto-image alt="Pratinjau pas foto" class="hidden h-full w-full object-cover">
                                            <span data-pas-foto-empty class="grid place-items-center gap-1.5 p-4 text-center text-[11px] leading-relaxed text-pine-900/45">                                                <x-icon name="users" class="h-6 w-6 text-pine-700/60" />
                                                Belum ada foto
                                            </span>
                                        </div>
                                    </div>

                                    <div>
                                        <x-form-file
                                            name="pas_foto"
                                            label="Pas Foto Calon Santri"
                                            accept="image/jpeg,image/png"
                                            hint="Format JPG atau PNG, ukuran maksimal 2 MB."
                                            required
                                        />
                                        <p id="pas_foto_name" class="mt-2 hidden text-xs font-medium text-pine-700"></p>
                                    </div>
                                </div>

                                <div class="grid gap-5 sm:grid-cols-2">
                                    <x-form-file
                                        name="kartu_keluarga"
                                        label="Kartu Keluarga"
                                        accept=".jpg,.jpeg,.png,.pdf"
                                        hint="Format JPG, PNG, atau PDF. Maksimal 2 MB."
                                        required
                                    />

                                    <x-form-file
                                        name="akta_kelahiran"
                                        label="Akta Kelahiran / SKL"
                                        accept=".jpg,.jpeg,.png,.pdf"
                                        hint="Format JPG, PNG, atau PDF. Maksimal 2 MB."
                                        required
                                    />
                                </div>
                            </div>
                        </fieldset>

                        <div class="flex flex-col gap-3 border-t border-pine-100 pt-6 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
                            <p class="max-w-md text-xs leading-relaxed text-pine-900/50">
                                Dengan mengirim formulir, Anda menyetujui data digunakan untuk proses pendaftaran santri.
                            </p>
                            <button type="submit" class="btn inline-flex shrink-0 items-center justify-center gap-2 whitespace-nowrap bg-amber-500 px-6 py-3 font-bold text-emerald-950 shadow-[0_18px_35px_-20px_rgba(180,83,9,0.85)] hover:-translate-y-0.5 hover:bg-amber-600">
                                Kirim Pendaftaran
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </button>
                        </div>
                    </form>
                </div>

                <div class="space-y-6">
                    <aside class="reveal reveal-delay-1 relative isolate overflow-hidden rounded-[2rem] bg-pine-900 p-6 text-white shadow-soft sm:p-8" aria-labelledby="alur-psb-heading">
                        <div class="pattern-dots pointer-events-none absolute inset-0 -z-10 opacity-60" aria-hidden="true"></div>

                        <h2 id="alur-psb-heading" class="font-serif text-xl font-semibold tracking-tight">Alur pendaftaran</h2>
                        <p class="mt-1.5 text-sm text-pine-100/65">Tiga langkah sederhana sampai anak Anda terdaftar.</p>

                        <ol class="mt-6 space-y-5">
                            @foreach ($steps as $step)
                                <li class="flex gap-3">
                                    <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white/10 text-xs font-bold text-sand-500">{{ $loop->iteration }}</span>
                                    <div>
                                        <p class="text-sm font-semibold">{{ $step['title'] }}</p>
                                        <p class="mt-0.5 text-xs leading-relaxed text-pine-100/60">{{ $step['description'] }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>

                        <div class="mt-6 flex items-start gap-2.5 rounded-xl border border-white/10 bg-white/5 p-4 text-xs leading-relaxed text-pine-100/70">
                            <x-icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-sand-500" />
                            NISN bersifat unik. Satu NISN hanya dapat didaftarkan satu kali.
                        </div>
                    </aside>

                    @guest
                        <div class="reveal reveal-delay-1 rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-xl shadow-emerald-900/5">
                            <p class="text-sm font-semibold text-pine-950">Sudah memiliki akun?</p>
                            <p class="mt-1 text-xs leading-relaxed text-pine-900/55">Masuk agar pendaftaran langsung terhubung ke akun wali santri Anda.</p>
                            <a href="{{ route('login') }}" class="btn btn-soft mt-4 w-full px-4 py-2.5 text-xs">
                                Masuk ke akun
                                <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                            </a>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    <script>
        (() => {
            const input = document.getElementById('pas_foto');

            if (!input) {
                return;
            }

            const image = document.querySelector('[data-pas-foto-image]');
            const empty = document.querySelector('[data-pas-foto-empty]');
            const nameLabel = document.getElementById('pas_foto_name');
            let objectUrl = null;

            const resetPreview = () => {
                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }

                image.classList.add('hidden');
                image.removeAttribute('src');
                empty.classList.remove('hidden');
                nameLabel.textContent = '';
                nameLabel.classList.add('hidden');
                nameLabel.classList.remove('text-red-600');
            };

            input.addEventListener('change', () => {
                const file = input.files && input.files[0];

                resetPreview();

                if (!file) {
                    return;
                }

                const validType = ['image/jpeg', 'image/png'].includes(file.type);
                const validSize = file.size <= 2 * 1024 * 1024;

                nameLabel.classList.remove('hidden');

                if (!validType || !validSize) {
                    nameLabel.textContent = 'Berkas harus berformat JPG/PNG dengan ukuran maksimal 2 MB.';
                    nameLabel.classList.add('text-red-600');

                    return;
                }

                objectUrl = URL.createObjectURL(file);
                image.src = objectUrl;
                image.classList.remove('hidden');
                empty.classList.add('hidden');
                nameLabel.textContent = file.name;
            });
        })();
    </script>
</x-layouts.public>
