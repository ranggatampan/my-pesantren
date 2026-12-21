<x-layouts.public :pesantren="$pesantren" title="Pendaftaran Santri Baru Ditutup">
    <section class="section-pad">
        <div class="shell">
            <div class="mx-auto max-w-2xl rounded-[2.25rem] border border-emerald-900/10 bg-white p-8 shadow-xl shadow-emerald-900/5 sm:p-10">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="eyebrow">
                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                        Pendaftaran Santri Baru
                    </span>
                    <span class="badge bg-red-100 text-red-700">
                        Pendaftaran ditutup
                    </span>
                </div>

                @error('psb')
                    <div class="mt-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert">
                        {{ $message }}
                    </div>
                @enderror

                <h1 class="heading-lg mt-6 font-serif text-pine-950">
                    Pendaftaran Santri Baru Sedang Ditutup
                </h1>

                <p class="mt-4 text-sm leading-relaxed text-pine-900/65 sm:text-base">
                    Saat ini portal penerimaan santri baru {{ $pesantren['name'] }} belum dibuka kembali. Silakan pantau informasi gelombang berikutnya atau hubungi panitia PSB.
                </p>

                <dl class="mt-6 space-y-3 rounded-2xl border border-pine-100 bg-pine-50/50 p-5 text-sm">
                    <div class="flex items-center justify-between gap-4 border-b border-pine-100 pb-3">
                        <dt class="text-xs font-semibold uppercase tracking-[0.08em] text-pine-900/50">Jadwal Terakhir</dt>
                        <dd class="font-semibold text-pine-950">{{ $psb->jadwal_judul }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-pine-100 pb-3">
                        <dt class="text-xs font-semibold uppercase tracking-[0.08em] text-pine-900/50">Periode</dt>
                        <dd class="font-semibold text-pine-950">{{ $psb->periode }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.08em] text-pine-900/50">Informasi Panitia</dt>
                        <dd class="mt-1 text-xs leading-relaxed text-pine-900/70">{{ $psb->catatan_kaki }}</dd>
                    </div>
                </dl>

                <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center">
                    @if ($whatsappUrl)
                        <a
                            href="{{ $whatsappUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-primary"
                        >
                            <x-icon name="phone" class="h-4 w-4" />
                            Hubungi Panitia via WhatsApp
                        </a>
                    @endif

                    <a href="{{ route('landing') }}" class="btn btn-soft">
                        Kembali ke Beranda
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
