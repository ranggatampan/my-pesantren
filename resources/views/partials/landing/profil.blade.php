<section id="profil" class="section-pad relative isolate scroll-mt-20 overflow-hidden bg-emerald-50/50">
    <div class="pointer-events-none absolute inset-0 -z-10 opacity-5" aria-hidden="true">
        <div class="pattern-soft absolute inset-0"></div>
        <div class="absolute -left-32 top-16 h-96 w-96 rounded-full bg-pine-600 blur-3xl"></div>
        <div class="absolute -right-28 bottom-0 h-80 w-80 rounded-full bg-amber-500 blur-3xl"></div>
    </div>

    <div class="shell">
        <div class="grid gap-8 lg:grid-cols-[0.95fr_1.05fr] lg:items-end">
            <div class="reveal">
                <p class="eyebrow">
                    <span class="h-1.5 w-1.5 rounded-full bg-pine-500"></span>
                    Profil Pesantren
                </p>
                <h2 class="heading-lg mt-5 font-serif">Berakar pada tradisi,<br class="hidden sm:block"> tumbuh dengan kemandirian.</h2>
            </div>
            <p class="lede reveal reveal-delay-1 lg:pb-2">
                Sejak lebih dari dua dekade, {{ $pesantren['short_name'] }} membina santri untuk menjadi pribadi yang teguh dalam iman, unggul dalam ilmu, dan siap berkontribusi bagi masyarakat.
            </p>
        </div>

        <div class="mt-14 grid gap-6 lg:grid-cols-[1.02fr_0.98fr]">
            <div class="reveal space-y-6">
                <div class="space-y-4 text-base leading-relaxed text-pine-900/70">
                    @foreach ($about as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <figure class="relative overflow-hidden rounded-3xl border border-emerald-900/10 bg-white p-7 shadow-xl shadow-emerald-900/5 sm:p-8">
                    <blockquote class="relative text-lg font-medium leading-relaxed text-pine-950">
                        {{ $quote['text'] }}
                    </blockquote>
                    <figcaption class="relative mt-5 flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-full bg-pine-900 text-xs font-semibold text-white">
                            AF
                        </span>
                        <span>
                            <span class="block text-sm font-semibold text-pine-950">{{ $quote['author'] }}</span>
                            <span class="block text-xs text-pine-900/60">{{ $quote['role'] }}</span>
                        </span>
                    </figcaption>
                </figure>
            </div>

            <div class="reveal reveal-delay-1 space-y-6">
                <div class="relative overflow-hidden rounded-3xl border border-emerald-900/10 bg-white p-7 shadow-xl shadow-emerald-900/5 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-900/20 sm:p-8">
                    <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-pine-700 via-pine-600 to-sand-500" aria-hidden="true"></span>
                    <div class="pattern-soft pointer-events-none absolute inset-0 opacity-[0.04]" aria-hidden="true"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-2xl bg-pine-50 text-pine-700 ring-1 ring-pine-100">
                                <x-icon name="sparkles" class="h-5 w-5" />
                            </span>
                            <h3 class="font-serif text-sm font-semibold uppercase tracking-[0.18em] text-pine-700">Visi</h3>
                        </div>
                        <p class="mt-5 text-lg font-medium leading-relaxed text-pine-950">
                            {{ $vision }}
                        </p>
                    </div>
                </div>

                <div class="rounded-3xl border border-emerald-900/10 bg-white p-7 shadow-xl shadow-emerald-900/5 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-900/20 sm:p-8">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-2xl bg-pine-50 text-pine-700 ring-1 ring-pine-100">
                            <x-icon name="target" class="h-5 w-5" />
                        </span>
                        <h3 class="font-serif text-sm font-semibold uppercase tracking-[0.18em] text-pine-700">Misi</h3>
                    </div>
                    <ol class="mt-5 space-y-4">
                        @foreach ($missions as $mission)
                            <li class="flex gap-4">
                                <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-pine-100 text-[11px] font-bold text-pine-800">
                                    {{ $loop->iteration }}
                                </span>
                                <p class="text-sm leading-relaxed text-pine-900/75">{{ $mission }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>

        <ul class="mt-6 grid gap-6 sm:grid-cols-3">
            @foreach ($values as $value)
                <li class="reveal rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-xl shadow-emerald-900/5 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-900/20">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-pine-50 text-pine-700 ring-1 ring-pine-100">
                        <x-icon :name="$value['icon']" class="h-5 w-5" />
                    </span>
                    <h3 class="mt-5 font-serif text-base font-semibold text-pine-950">{{ $value['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-pine-900/65">{{ $value['description'] }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
