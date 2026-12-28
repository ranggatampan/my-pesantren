<section id="kalender" class="section-pad scroll-mt-20 bg-white">
    <div class="shell">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div class="reveal">
                <p class="eyebrow">
                    <span class="h-1.5 w-1.5 rounded-full bg-sand-500"></span>
                    Kalender Akademik
                </p>
                <h2 class="heading-lg mt-5 font-serif">Jadwal kegiatan &amp; agenda pesantren.</h2>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-pine-900/60">
                    Pantau agenda {{ $calendarSetting->label_periode }} mulai dari jadwal ujian, diniyah &amp; tahfidz, hingga hari libur santri.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                @if ($calendarSetting->pdfUrl())
                    <a href="{{ $calendarSetting->pdfUrl() }}" target="_blank" rel="noopener noreferrer" class="btn border border-pine-200 bg-white px-5 py-2.5 text-xs font-semibold text-pine-800 hover:bg-pine-50">
                        Unduh PDF Resmi
                    </a>
                @endif
                <a href="{{ route('kalender.index') }}" class="btn btn-primary px-5 py-2.5 text-xs">
                    Lihat Kalender Lengkap
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        </div>

        <div class="mt-10 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            @forelse ($upcomingEvents as $event)
                <article class="reveal flex flex-col rounded-2xl border border-pine-100 bg-cream/60 p-5 transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="badge w-fit {{ $event->badgeClasses() }}">{{ $event->kategori }}</span>
                    <h3 class="mt-3 text-base font-semibold tracking-tight text-pine-950">{{ $event->judul }}</h3>
                    <p class="mt-1 text-xs font-semibold text-pine-700">{{ $event->dateLabel() }}</p>
                    @if ($event->deskripsi)
                        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-pine-900/60">{{ $event->deskripsi }}</p>
                    @endif
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-pine-200 bg-cream/40 px-6 py-8 text-center text-sm text-pine-900/60 md:col-span-2 lg:col-span-4">
                    Agenda kalender akademik belum ditambahkan. Silakan buka halaman kalender lengkap atau hubungi sekretariat.
                </div>
            @endforelse
        </div>
    </div>
</section>
