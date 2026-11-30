<x-layouts.auth title="Masuk">
    <span class="eyebrow">
        <x-icon name="shield-check" class="h-3.5 w-3.5" />
        Portal Pesantren
    </span>

    <h1 class="mt-5 text-3xl font-semibold tracking-tight text-pine-950 sm:text-[2.15rem]">
        Masuk ke akun Anda
    </h1>
    <p class="mt-3 text-sm leading-relaxed text-pine-900/65">
        Gunakan email dan kata sandi yang terdaftar untuk mengakses dashboard sesuai peran Anda.
    </p>

    @if (session('status'))
        <div class="mt-6 rounded-xl border border-pine-200 bg-pine-50 px-4 py-3 text-sm font-medium text-pine-800" role="status">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
        @csrf

        <x-form-input
            name="email"
            label="Alamat Email"
            type="email"
            placeholder="nama@email.com"
            autocomplete="email"
            required
            autofocus
        />

        <x-form-input
            name="password"
            label="Kata Sandi"
            type="password"
            placeholder="Masukkan kata sandi"
            autocomplete="current-password"
            required
        />

        <div class="flex items-center justify-between gap-4">
            <label for="remember" class="inline-flex items-center gap-2.5 text-sm text-pine-900/70">
                <input
                    id="remember"
                    name="remember"
                    type="checkbox"
                    value="1"
                    @checked(old('remember'))
                    class="h-4 w-4 rounded border-pine-300 text-pine-700 accent-pine-700 focus:ring-pine-500"
                >
                Ingat saya
            </label>

            <a href="{{ route('landing') }}#kontak" class="text-sm font-medium text-pine-700 transition hover:text-pine-900">
                Butuh bantuan?
            </a>
        </div>

        <button type="submit" class="btn btn-primary w-full">
            Masuk ke Dashboard
            <x-icon name="arrow-right" class="h-4 w-4" />
        </button>
    </form>

    <p class="mt-7 text-sm text-pine-900/65">
        Belum memiliki akun?
        <a href="{{ route('register') }}" class="font-semibold text-pine-700 underline decoration-pine-300 underline-offset-4 transition hover:text-pine-900">
            Daftar sebagai wali santri
        </a>
    </p>

    <div class="mt-10 rounded-2xl border border-pine-100 bg-white/70 p-5">
        <p class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.14em] text-pine-700">
            <x-icon name="users" class="h-4 w-4" />
            Akun demo
        </p>
        <dl class="mt-3 space-y-2 text-xs leading-relaxed text-pine-900/65">
            <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1">
                <dt class="font-medium text-pine-950">Admin</dt>
                <dd class="font-mono text-[11px]">admin@alhikmah.sch.id / Admin#12345</dd>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1">
                <dt class="font-medium text-pine-950">Wali Santri</dt>
                <dd class="font-mono text-[11px]">wali@alhikmah.sch.id / Wali#12345</dd>
            </div>
        </dl>
    </div>
</x-layouts.auth>
