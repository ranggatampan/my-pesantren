@use('Illuminate\Support\Facades\Storage')

<x-layouts.dashboard
    title="Dashboard Admin"
    subtitle="Kelola seluruh pendaftaran santri baru. Tinjau data calon santri, lalu tentukan status kelulusannya."
>
    <section class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan statistik">
        @foreach ($stats as $stat)
            <article class="rounded-2xl border border-pine-100 bg-white p-5 shadow-[0_18px_40px_-36px_rgba(6,37,26,0.6)]">
                <div class="flex items-start justify-between gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-pine-50 text-pine-700">
                        <x-icon :name="$stat['icon']" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-pine-50 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-pine-700">
                        {{ $stat['note'] }}
                    </span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-pine-950">{{ $stat['value'] }}</p>
                <p class="mt-1 text-sm text-pine-900/55">{{ $stat['label'] }}</p>
            </article>
        @endforeach
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white" aria-labelledby="psb-admin-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pine-100 px-6 py-5">
            <div>
                <h2 id="psb-admin-heading" class="text-lg font-semibold tracking-tight text-pine-950">Pendaftaran Santri Baru</h2>
                <p class="mt-1 text-sm text-pine-900/55">Seluruh calon santri yang mendaftar melalui akun wali santri.</p>
            </div>
            <span class="badge bg-pine-50 text-pine-700">
                <x-icon name="users" class="h-3.5 w-3.5" />
                {{ $santris->count() }} pendaftar
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1180px] text-left text-sm">
                <thead>
                    <tr class="border-b border-pine-100 bg-pine-50/60 text-[11px] font-semibold uppercase tracking-[0.1em] text-pine-900/50">
                        <th scope="col" class="whitespace-nowrap px-6 py-3">Calon Santri</th>
                        <th scope="col" class="whitespace-nowrap px-6 py-3">NISN</th>
                        <th scope="col" class="whitespace-nowrap px-6 py-3">Jenjang</th>
                        <th scope="col" class="whitespace-nowrap px-6 py-3">JK</th>
                        <th scope="col" class="whitespace-nowrap px-6 py-3">Tanggal Lahir</th>
                        <th scope="col" class="whitespace-nowrap px-6 py-3">Wali</th>
                        <th scope="col" class="whitespace-nowrap px-6 py-3">Berkas</th>
                        <th scope="col" class="whitespace-nowrap px-6 py-3">Status</th>
                        <th scope="col" class="whitespace-nowrap px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pine-100">
                    @forelse ($santris as $santri)
                        @php($status = $santri->status_pendaftaran)
                        <tr class="transition hover:bg-pine-50/40">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($santri->pas_foto)
                                        <img
                                            src="{{ Storage::url($santri->pas_foto) }}"
                                            alt="Pas foto {{ $santri->nama_lengkap }}"
                                            loading="lazy"
                                            class="h-10 w-10 shrink-0 rounded-xl object-cover ring-1 ring-pine-100"
                                        >
                                    @else
                                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-pine-100 text-xs font-bold text-pine-800" aria-hidden="true">
                                            {{ mb_substr($santri->nama_lengkap, 0, 1) }}
                                        </span>
                                    @endif
                                    <span class="font-semibold text-pine-950">{{ $santri->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 font-mono text-xs text-pine-900/70">{{ $santri->nisn }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-pine-900/70">{{ $santri->jenjang_tujuan ?? '—' }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-pine-900/70">{{ $santri->jenis_kelamin->label() }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-pine-900/70">{{ $santri->tanggal_lahir->locale('id')->translatedFormat('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-pine-950">{{ $santri->user->name }}</p>
                                <p class="text-xs text-pine-900/50">{{ $santri->user->email }}</p>
                                @if ($santri->no_hp)
                                    <p class="text-xs text-pine-900/50">{{ $santri->no_hp }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @if ($santri->kartu_keluarga)
                                        <a href="{{ Storage::url($santri->kartu_keluarga) }}" target="_blank" rel="noopener noreferrer" class="badge bg-pine-50 text-pine-700 transition hover:bg-pine-100" aria-label="Lihat Kartu Keluarga {{ $santri->nama_lengkap }}">
                                            <x-icon name="file-text" class="h-3.5 w-3.5" />
                                            KK
                                        </a>
                                    @endif
                                    @if ($santri->akta_kelahiran)
                                        <a href="{{ Storage::url($santri->akta_kelahiran) }}" target="_blank" rel="noopener noreferrer" class="badge bg-pine-50 text-pine-700 transition hover:bg-pine-100" aria-label="Lihat Akta Kelahiran {{ $santri->nama_lengkap }}">
                                            <x-icon name="file-text" class="h-3.5 w-3.5" />
                                            Akta
                                        </a>
                                    @endif
                                    @if (! $santri->kartu_keluarga && ! $santri->akta_kelahiran)
                                        <span class="text-xs text-pine-900/40">—</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span @class([
                                    'badge',
                                    'bg-sand-100 text-sand-600' => $status->value === 'pending',
                                    'bg-pine-100 text-pine-800' => $status->value === 'diterima',
                                    'bg-red-100 text-red-700' => $status->value === 'ditolak',
                                ])>
                                    {{ $status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <form method="POST" action="{{ route('admin.santri.status', $santri) }}" class="flex flex-wrap items-center justify-end gap-1.5">
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        name="status"
                                        value="diterima"
                                        @disabled($status->value === 'diterima')
                                        class="inline-flex items-center gap-1 rounded-full bg-pine-700 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-pine-800 disabled:cursor-not-allowed disabled:bg-pine-100 disabled:text-pine-700"
                                        aria-label="Terima pendaftaran {{ $santri->nama_lengkap }}"
                                    >
                                        <x-icon name="check" class="h-3.5 w-3.5" />
                                        Terima
                                    </button>

                                    <button
                                        type="submit"
                                        name="status"
                                        value="ditolak"
                                        @disabled($status->value === 'ditolak')
                                        class="inline-flex items-center gap-1 rounded-full bg-red-600 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:bg-red-50 disabled:text-red-400"
                                        aria-label="Tolak pendaftaran {{ $santri->nama_lengkap }}"
                                    >
                                        <x-icon name="close" class="h-3.5 w-3.5" />
                                        Tolak
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center">
                                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-pine-50 text-pine-700">
                                    <x-icon name="users" class="h-6 w-6" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-pine-950">Belum ada pendaftar</p>
                                <p class="mt-1 text-xs text-pine-900/50">Pendaftaran dari akun wali santri akan muncul di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-6 rounded-2xl border border-pine-100 bg-white p-6" aria-labelledby="keuangan-admin-heading">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 id="keuangan-admin-heading" class="text-lg font-semibold tracking-tight text-pine-950">Keuangan pesantren</h2>
                <p class="mt-1 text-sm text-pine-900/55">Ringkasan saldo wali, pengajuan top up, dan tagihan SPP.</p>
            </div>
            <a href="{{ route('admin.keuangan.index') }}" class="btn btn-primary">
                Kelola Keuangan
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        <dl class="mt-5 grid gap-3 sm:grid-cols-3">
            <div class="rounded-xl border border-pine-100 px-4 py-4">
                <dt class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.08em] text-pine-900/45">
                    <x-icon name="banknote" class="h-4 w-4 text-pine-700" />
                    Total Saldo Wali
                </dt>
                <dd class="mt-2 text-xl font-semibold tracking-tight text-pine-950">
                    <x-rupiah :value="$keuangan['totalSaldo']" />
                </dd>
            </div>
            <div class="rounded-xl border border-pine-100 px-4 py-4">
                <dt class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.08em] text-pine-900/45">
                    <x-icon name="clock" class="h-4 w-4 text-pine-700" />
                    Top-Up Menunggu
                </dt>
                <dd class="mt-2 text-xl font-semibold tracking-tight text-pine-950">{{ $keuangan['pendingTopUp'] }}</dd>
            </div>
            <div class="rounded-xl border border-pine-100 px-4 py-4">
                <dt class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.08em] text-pine-900/45">
                    <x-icon name="receipt" class="h-4 w-4 text-pine-700" />
                    Tagihan Belum Dibayar
                </dt>
                <dd class="mt-2 text-xl font-semibold tracking-tight text-pine-950">{{ $keuangan['belumDibayar'] }}</dd>
            </div>
        </dl>
    </section>

    <section class="relative mt-6 overflow-hidden rounded-2xl bg-pine-900 p-6 text-white" aria-labelledby="pintasan-heading">
        <div class="pattern-dots pointer-events-none absolute inset-0 opacity-50" aria-hidden="true"></div>

        <div class="relative">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 id="pintasan-heading" class="text-lg font-semibold tracking-tight">Pintasan pengelolaan</h2>
                    <p class="mt-1 text-sm text-pine-100/65">Akses cepat ke halaman publik pesantren.</p>
                </div>
                <span class="badge bg-white/10 text-pine-100 ring-1 ring-white/15">
                    <x-icon name="shield-check" class="h-3.5 w-3.5" />
                    Admin
                </span>
            </div>

            <ul class="mt-5 grid gap-2.5 sm:grid-cols-3">
                <li>
                    <a href="{{ route('landing') }}#kopontren" class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-medium transition hover:bg-white/10">
                        <span class="inline-flex items-center gap-2.5">
                            <x-icon name="store" class="h-4 w-4 text-sand-500" />
                            Katalog Kopontren
                        </span>
                        <x-icon name="chevron-right" class="h-4 w-4 text-pine-100/60" />
                    </a>
                </li>
                <li>
                    <a href="{{ route('landing') }}#donasi" class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-medium transition hover:bg-white/10">
                        <span class="inline-flex items-center gap-2.5">
                            <x-icon name="heart" class="h-4 w-4 text-sand-500" />
                            Kampanye Donasi
                        </span>
                        <x-icon name="chevron-right" class="h-4 w-4 text-pine-100/60" />
                    </a>
                </li>
                <li>
                    <a href="{{ route('landing') }}#psb" class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-medium transition hover:bg-white/10">
                        <span class="inline-flex items-center gap-2.5">
                            <x-icon name="graduation-cap" class="h-4 w-4 text-sand-500" />
                            Info PSB
                        </span>
                        <x-icon name="chevron-right" class="h-4 w-4 text-pine-100/60" />
                    </a>
                </li>
            </ul>

            <p class="mt-5 flex items-start gap-2 border-t border-white/10 pt-4 text-xs leading-relaxed text-pine-100/55">
                <x-icon name="shield-check" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                Hanya akun admin yang dapat mengubah status pendaftaran santri.
            </p>
        </div>
    </section>
</x-layouts.dashboard>
