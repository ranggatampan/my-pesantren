<x-layouts.auth title="Daftar Wali Santri">
    <span class="eyebrow">
        <x-icon name="graduation-cap" class="h-3.5 w-3.5" />
        Pendaftaran Wali Santri
    </span>

    <h1 class="mt-5 text-3xl font-semibold tracking-tight text-pine-950 sm:text-[2.15rem]">
        Buat akun wali santri
    </h1>
    <p class="mt-3 text-sm leading-relaxed text-pine-900/65">
        Pantau administrasi, pembayaran, dan pengumuman pesantren setelah akun Anda aktif.
    </p>

    <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5">
        @csrf

        <x-form-input
            name="name"
            label="Nama Lengkap"
            placeholder="Nama sesuai kartu identitas"
            autocomplete="name"
            required
            autofocus
        />

        <x-form-input
            name="email"
            label="Alamat Email"
            type="email"
            placeholder="nama@email.com"
            autocomplete="email"
            required
        />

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

        <div class="flex items-start gap-2 rounded-xl bg-pine-50 px-4 py-3 text-xs leading-relaxed text-pine-800">
            <x-icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0" />
            <p>
                Gunakan minimal 8 karakter dengan kombinasi huruf dan angka. Akun baru otomatis terdaftar sebagai
                <span class="font-semibold">Wali Santri</span>.
            </p>
        </div>

        <button type="submit" class="btn btn-primary w-full">
            Buat Akun
            <x-icon name="arrow-right" class="h-4 w-4" />
        </button>
    </form>

    <p class="mt-7 text-sm text-pine-900/65">
        Sudah memiliki akun?
        <a href="{{ route('login') }}" class="font-semibold text-pine-700 underline decoration-pine-300 underline-offset-4 transition hover:text-pine-900">
            Masuk di sini
        </a>
    </p>
</x-layouts.auth>
