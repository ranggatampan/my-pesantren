<x-layouts.dashboard title="Kalender Akademik" :hide-header="true">
    @php
        $pdfUrl = $setting->pdfUrl();
    @endphp

    <div class="space-y-3">
        {{-- Container utama hijau gelap (header + filter + toolbar + grid menyatu) --}}
        <section
            class="dash-card-plain overflow-hidden rounded-3xl border border-white/10 bg-[#0f3b2e] text-white shadow-xl"
            aria-label="Kalender Akademik"
        >
            {{-- Header & Filter Kategori di dalam container --}}
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 px-5 py-4">
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-white">Kalender Akademik</h1>
                    <p class="mt-0.5 text-xs text-white/70">{{ $setting->label_periode }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <div class="flex flex-wrap items-center gap-1.5" id="cal-kategori-filters">
                        <button
                            type="button"
                            data-kategori="all"
                            class="cal-kat-btn rounded-full bg-white px-3 py-1 text-[11px] font-bold text-[#0f3b2e] shadow-sm transition"
                        >
                            Semua
                        </button>
                        @foreach ($kategoriOptions as $kat)
                            <button
                                type="button"
                                data-kategori="{{ $kat }}"
                                class="cal-kat-btn rounded-full border border-white/20 bg-white/5 px-3 py-1 text-[11px] font-semibold text-white/85 transition hover:bg-white/15 hover:text-white"
                            >
                                {{ $kat }}
                            </button>
                        @endforeach
                    </div>

                    @if ($pdfUrl)
                        <a
                            href="{{ $pdfUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-[#d97706] px-3 py-1.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#b45309]"
                        >
                            <x-icon name="document-text" class="h-3.5 w-3.5" />
                            Unduh PDF
                        </a>
                    @endif
                </div>
            </div>

            {{-- Toolbar navigasi bulan/minggu/hari --}}
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 bg-[#0c3227] px-5 py-3.5">
                {{-- Kiri: Bulan/Tahun, Hari Ini, < > --}}
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 id="cal-title" class="min-w-[140px] text-lg font-bold tracking-tight text-white">
                        Memuat...
                    </h2>
                    <button
                        type="button"
                        id="cal-btn-today"
                        class="rounded-xl border border-white/20 bg-white/5 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-white/15"
                    >
                        Hari Ini
                    </button>
                    <div class="flex items-center gap-1">
                        <button
                            type="button"
                            id="cal-btn-prev"
                            aria-label="Periode sebelumnya"
                            class="flex h-8 w-8 items-center justify-center rounded-xl border border-white/20 bg-white/5 text-white transition hover:bg-white/15"
                        >
                            <x-icon name="chevron-left" class="h-4 w-4" />
                        </button>
                        <button
                            type="button"
                            id="cal-btn-next"
                            aria-label="Periode berikutnya"
                            class="flex h-8 w-8 items-center justify-center rounded-xl border border-white/20 bg-white/5 text-white transition hover:bg-white/15"
                        >
                            <x-icon name="chevron-right" class="h-4 w-4" />
                        </button>
                    </div>
                </div>

                {{-- Kanan: Toggle Hari | Minggu | Bulan + Badge Periode --}}
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="inline-flex rounded-xl bg-white/10 p-1" role="tablist" aria-label="Mode tampilan kalender">
                        <button
                            type="button"
                            data-view="day"
                            role="tab"
                            class="cal-view-btn rounded-lg px-3 py-1 text-xs font-semibold text-white/80 transition hover:text-white"
                        >
                            Hari
                        </button>
                        <button
                            type="button"
                            data-view="week"
                            role="tab"
                            class="cal-view-btn rounded-lg px-3 py-1 text-xs font-semibold text-white/80 transition hover:text-white"
                        >
                            Minggu
                        </button>
                        <button
                            type="button"
                            data-view="month"
                            role="tab"
                            class="cal-view-btn rounded-lg bg-white px-3 py-1 text-xs font-bold text-[#0f3b2e] shadow-sm transition"
                        >
                            Bulan
                        </button>
                    </div>

                    <div class="inline-flex items-center gap-1.5 rounded-xl border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-semibold text-white/90">
                        <x-icon name="calendar" class="h-3.5 w-3.5 text-white/75" />
                        <span id="cal-period-badge">-</span>
                    </div>
                </div>
            </div>

            {{-- Konten Grid Kalender (di-render oleh JS) --}}
            <div id="cal-body" class="overflow-x-auto"></div>
        </section>

        {{-- Legenda warna kategori & petunjuk singkat --}}
        <div class="flex flex-wrap items-center justify-between gap-2 px-1 text-xs text-slate-600">
            <div class="flex flex-wrap items-center gap-4">
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-[#c4b5fd]"></span> Akademik
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-[#86efac]"></span> Diniyah &amp; Tahfidz
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-[#bae6fd]"></span> Asrama &amp; Libur
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-[#fde68a]"></span> PSB
                </span>
            </div>
            <span class="text-[11px] text-slate-500">Tips: Klik 2× kotak tanggal untuk membuka tampilan Harian.</span>
        </div>
    </div>

    {{-- Modal Detail Agenda --}}
    <div
        id="cal-event-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs"
        role="dialog"
        aria-modal="true"
        aria-labelledby="cal-modal-title"
    >
        <div class="w-full max-w-md overflow-hidden rounded-3xl bg-white shadow-2xl">
            <div class="flex items-start justify-between gap-3 bg-[#0f3b2e] px-6 py-4 text-white">
                <div class="space-y-1">
                    <span id="cal-modal-kat" class="inline-block rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white"></span>
                    <h3 id="cal-modal-title" class="text-base font-bold leading-snug"></h3>
                </div>
                <button
                    type="button"
                    id="cal-modal-close"
                    aria-label="Tutup detail agenda"
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/10 text-white transition hover:bg-white/20"
                >
                    <x-icon name="x-mark" class="h-4 w-4" />
                </button>
            </div>

            <div class="space-y-4 p-6 text-sm text-slate-700">
                <div class="grid grid-cols-2 gap-3 rounded-2xl bg-slate-50 p-3.5 text-xs">
                    <div>
                        <p class="font-semibold text-slate-400">Tanggal</p>
                        <p id="cal-modal-date" class="mt-0.5 font-bold text-[#0f3b2e]"></p>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-400">Tahun Ajaran / Semester</p>
                        <p id="cal-modal-periode" class="mt-0.5 font-bold text-[#0f3b2e]"></p>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Keterangan</p>
                    <p id="cal-modal-desc" class="mt-1 whitespace-pre-line leading-relaxed text-slate-700"></p>
                </div>

                <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                    <span id="cal-modal-visibility" class="text-[11px] font-medium text-slate-500"></span>
                    <button
                        type="button"
                        id="cal-modal-ok"
                        class="rounded-xl bg-[#0f3b2e] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#08241c]"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const ALL_EVENTS = @json($events);

            const MONTHS_ID = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];
            const MONTHS_SHORT_ID = [
                'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
            ];
            const DAYS_FULL_ID = ['SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU', 'MINGGU'];
            const DAYS_SHORT_ID = ['SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB', 'MIN'];

            // Patokan terverifikasi: 1 Januari 2027 = Jumat Pon (index 2)
            const PASARAN_JAWA = ['Legi', 'Pahing', 'Pon', 'Wage', 'Kliwon'];
            const PASARAN_ANCHOR_UTC_DAY = Math.floor(Date.UTC(2027, 0, 1) / 86400000);

            function getPasaran(d) {
                const targetUtcDay = Math.floor(Date.UTC(d.getFullYear(), d.getMonth(), d.getDate()) / 86400000);
                const diff = targetUtcDay - PASARAN_ANCHOR_UTC_DAY;
                return PASARAN_JAWA[((diff + 2) % 5 + 5) % 5];
            }

            const KAT_STYLE = {
                'Akademik': {
                    card: 'bg-[#ede9fe] text-[#3b0764] border-[#c4b5fd]',
                    bar: 'bg-[#ddd6fe] text-[#4c1d95]',
                    pill: 'bg-[#ede9fe] text-[#4c1d95] hover:bg-[#ddd6fe]',
                    dot: 'bg-[#7c3aed]',
                },
                'Diniyah & Tahfidz': {
                    card: 'bg-[#dcfce7] text-[#052e16] border-[#86efac]',
                    bar: 'bg-[#bbf7d0] text-[#14532d]',
                    pill: 'bg-[#dcfce7] text-[#14532d] hover:bg-[#bbf7d0]',
                    dot: 'bg-[#059669]',
                },
                'Asrama & Libur': {
                    card: 'bg-[#e0f2fe] text-[#0c4a6e] border-[#7dd3fc]',
                    bar: 'bg-[#bae6fd] text-[#0c4a6e]',
                    pill: 'bg-[#e0f2fe] text-[#0c4a6e] hover:bg-[#bae6fd]',
                    dot: 'bg-[#0284c7]',
                },
                'PSB': {
                    card: 'bg-[#fef3c7] text-[#78350f] border-[#fcd34d]',
                    bar: 'bg-[#fde68a] text-[#78350f]',
                    pill: 'bg-[#fef3c7] text-[#78350f] hover:bg-[#fde68a]',
                    dot: 'bg-[#d97706]',
                },
            };

            const DEFAULT_STYLE = KAT_STYLE['Akademik'];

            const state = {
                view: 'month',
                cursor: startOfDay(new Date()),
                kategori: 'all',
            };

            const elTitle = document.getElementById('cal-title');
            const elBadge = document.getElementById('cal-period-badge');
            const elBody = document.getElementById('cal-body');
            const modal = document.getElementById('cal-event-modal');

            function startOfDay(d) {
                return new Date(d.getFullYear(), d.getMonth(), d.getDate());
            }

            function toIso(d) {
                const y = d.getFullYear();
                const m = String(d.getMonth() + 1).padStart(2, '0');
                const day = String(d.getDate()).padStart(2, '0');
                return `${y}-${m}-${day}`;
            }

            function mondayIndex(d) {
                return (d.getDay() + 6) % 7;
            }

            function startOfWeek(d) {
                const res = startOfDay(d);
                res.setDate(res.getDate() - mondayIndex(res));
                return res;
            }

            function addDays(d, n) {
                const res = startOfDay(d);
                res.setDate(res.getDate() + n);
                return res;
            }

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function filteredEvents() {
                if (state.kategori === 'all') return ALL_EVENTS;
                return ALL_EVENTS.filter((e) => e.kategori === state.kategori);
            }

            function eventsOnDate(iso) {
                return filteredEvents().filter(
                    (e) => e.tanggal_mulai <= iso && e.tanggal_selesai >= iso
                );
            }

            function isSameDay(a, b) {
                return a.getFullYear() === b.getFullYear()
                    && a.getMonth() === b.getMonth()
                    && a.getDate() === b.getDate();
            }

            function jumpToDay(iso) {
                const [y, m, d] = iso.split('-').map(Number);
                state.cursor = new Date(y, m - 1, d);
                state.view = 'day';
                render();
            }

            function updateHeaderAndButtons() {
                const c = state.cursor;
                elTitle.textContent = `${MONTHS_ID[c.getMonth()]} ${c.getFullYear()}`;

                if (state.view === 'month') {
                    elBadge.textContent = `${MONTHS_ID[c.getMonth()]} ${c.getFullYear()}`;
                } else if (state.view === 'week') {
                    const ws = startOfWeek(c);
                    const we = addDays(ws, 6);
                    elBadge.textContent = `${ws.getDate()} ${MONTHS_SHORT_ID[ws.getMonth()]} - ${we.getDate()} ${MONTHS_SHORT_ID[we.getMonth()]} ${we.getFullYear()}`;
                } else {
                    elBadge.textContent = `${c.getDate()} ${MONTHS_SHORT_ID[c.getMonth()]} ${c.getFullYear()}`;
                }

                document.querySelectorAll('.cal-view-btn').forEach((btn) => {
                    const active = btn.dataset.view === state.view;
                    btn.className = active
                        ? 'cal-view-btn rounded-lg bg-white px-3 py-1 text-xs font-bold text-[#0f3b2e] shadow-sm transition'
                        : 'cal-view-btn rounded-lg px-3 py-1 text-xs font-semibold text-white/80 transition hover:text-white';
                });
            }

            function renderMonth() {
                const year = state.cursor.getFullYear();
                const month = state.cursor.getMonth();
                const firstDay = new Date(year, month, 1);
                const gridStart = startOfWeek(firstDay);
                const today = startOfDay(new Date());

                const lastDay = new Date(year, month + 1, 0);
                const daysUsed = mondayIndex(firstDay) + lastDay.getDate();
                const totalCells = daysUsed > 35 ? 42 : 35;

                let html = '<div class="min-w-[720px]">';
                html += '<div class="grid grid-cols-7 border-b border-white/10 bg-[#0b2e24]">';
                DAYS_FULL_ID.forEach((dayName) => {
                    html += `<div class="border-r border-white/10 px-2 py-2.5 text-center text-[11px] font-bold tracking-wider text-white/80 last:border-r-0">${dayName}</div>`;
                });
                html += '</div>';

                html += '<div class="grid grid-cols-7">';
                for (let i = 0; i < totalCells; i++) {
                    const cellDate = addDays(gridStart, i);
                    const iso = toIso(cellDate);
                    const inMonth = cellDate.getMonth() === month;
                    const isToday = isSameDay(cellDate, today);
                    const dayEvents = eventsOnDate(iso);
                    const pasaran = getPasaran(cellDate);

                    const cellBg = isToday
                        ? 'bg-[#1a5644]'
                        : (inMonth ? 'bg-[#0f3b2e]' : 'bg-[#0a2b21]/90');

                    html += `<div data-day-cell="${iso}" title="Klik 2× untuk melihat jadwal harian" class="min-h-[112px] cursor-pointer select-none border-b border-r border-white/10 p-2 ${cellBg} transition hover:bg-white/[0.05] [&:nth-child(7n)]:border-r-0">`;
                    html += `<div class="mb-1.5 flex items-center justify-between gap-1">`;
                    html += `<div class="flex items-center gap-1.5">`;
                    html += `<span class="${
                        isToday
                            ? 'flex h-6 w-6 items-center justify-center rounded-full bg-white text-xs font-extrabold text-[#0f3b2e]'
                            : `text-xs font-bold ${inMonth ? 'text-white' : 'text-white/35'}`
                    }">${cellDate.getDate()}</span>`;
                    html += `<span class="text-[10px] font-medium ${
                        isToday ? 'text-emerald-200' : (inMonth ? 'text-white/45' : 'text-white/20')
                    }">${pasaran}</span>`;
                    html += `</div>`;
                    if (dayEvents.length > 3) {
                        html += `<span class="text-[10px] font-semibold text-white/60">${dayEvents.length} agenda</span>`;
                    }
                    html += `</div>`;

                    html += '<div class="space-y-1">';
                    dayEvents.slice(0, 3).forEach((ev) => {
                        const st = KAT_STYLE[ev.kategori] || DEFAULT_STYLE;
                        html += `<button type="button" data-event-id="${ev.id}" class="flex w-full items-center gap-1.5 truncate rounded-md px-1.5 py-0.5 text-left text-[11px] font-semibold transition ${st.pill}">`;
                        html += `<span class="h-1.5 w-1.5 shrink-0 rounded-full ${st.dot}"></span>`;
                        html += `<span class="truncate">${escapeHtml(ev.judul)}</span>`;
                        html += `</button>`;
                    });
                    if (dayEvents.length > 3) {
                        html += `<button type="button" data-jump-day="${iso}" class="w-full rounded px-1 text-left text-[10px] font-semibold text-amber-200 hover:underline">+${dayEvents.length - 3} lainnya</button>`;
                    }
                    html += '</div></div>';
                }
                html += '</div></div>';
                elBody.innerHTML = html;
            }

            function renderWeek() {
                const ws = startOfWeek(state.cursor);
                const today = startOfDay(new Date());

                let html = '<div class="min-w-[820px]">';
                html += '<div class="grid grid-cols-7 border-b border-white/10 bg-[#0b2e24]">';
                for (let i = 0; i < 7; i++) {
                    const d = addDays(ws, i);
                    const iso = toIso(d);
                    const isToday = isSameDay(d, today);
                    html += `<div data-day-cell="${iso}" title="Klik 2× untuk melihat jadwal harian" class="cursor-pointer select-none border-r border-white/10 px-2 py-2.5 text-center last:border-r-0 ${isToday ? 'bg-white/15' : 'hover:bg-white/5'}">`;
                    html += `<p class="text-[11px] font-bold tracking-wider ${isToday ? 'text-white' : 'text-white/75'}">${DAYS_SHORT_ID[i]} ${d.getDate()}</p>`;
                    html += `<p class="mt-0.5 text-[10px] font-medium ${isToday ? 'text-emerald-200' : 'text-white/45'}">${getPasaran(d)}</p>`;
                    html += `</div>`;
                }
                html += '</div>';

                html += '<div class="grid min-h-[420px] grid-cols-7">';
                for (let i = 0; i < 7; i++) {
                    const d = addDays(ws, i);
                    const iso = toIso(d);
                    const isToday = isSameDay(d, today);
                    const dayEvents = eventsOnDate(iso);

                    html += `<div data-day-cell="${iso}" title="Klik 2× untuk melihat jadwal harian" class="cursor-pointer select-none space-y-2 border-r border-white/10 p-2.5 last:border-r-0 ${isToday ? 'bg-white/[0.06]' : 'hover:bg-white/[0.03]'}">`;
                    if (dayEvents.length === 0) {
                        html += `<p class="pt-6 text-center text-[11px] text-white/30">—</p>`;
                    } else {
                        dayEvents.forEach((ev) => {
                            const st = KAT_STYLE[ev.kategori] || DEFAULT_STYLE;
                            html += `<button type="button" data-event-id="${ev.id}" class="block w-full overflow-hidden rounded-xl border text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md ${st.card}">`;
                            html += `<div class="px-2.5 py-1 text-[10px] font-bold ${st.bar}">${escapeHtml(ev.kategori)}</div>`;
                            html += `<div class="p-2.5">`;
                            html += `<p class="text-xs font-bold leading-snug">${escapeHtml(ev.judul)}</p>`;
                            html += `<p class="mt-1 text-[10px] opacity-75">${escapeHtml(ev.date_label)}</p>`;
                            html += `</div></button>`;
                        });
                    }
                    html += '</div>';
                }
                html += '</div></div>';
                elBody.innerHTML = html;
            }

            function renderDay() {
                const d = state.cursor;
                const iso = toIso(d);
                const dayName = DAYS_FULL_ID[mondayIndex(d)];
                const dayEvents = eventsOnDate(iso);

                let html = '<div class="min-h-[380px]">';
                html += `<div class="border-b border-white/10 bg-[#0b2e24] px-6 py-3 text-center">`;
                html += `<span class="text-xs font-bold tracking-wider text-white/90">${dayName} ${getPasaran(d).toUpperCase()}, ${d.getDate()} ${MONTHS_SHORT_ID[d.getMonth()].toUpperCase()} ${d.getFullYear()}</span>`;
                html += `</div>`;

                html += '<div class="space-y-3 p-6">';
                if (dayEvents.length === 0) {
                    html += `
                        <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-white/15 py-16 text-center">
                            <p class="text-sm font-semibold text-white/80">Tidak ada agenda pada tanggal ini</p>
                            <p class="mt-1 text-xs text-white/50">Gunakan tombol panah atau beralih ke tampilan Bulan untuk melihat jadwal lainnya.</p>
                        </div>
                    `;
                } else {
                    dayEvents.forEach((ev) => {
                        const st = KAT_STYLE[ev.kategori] || DEFAULT_STYLE;
                        html += `<button type="button" data-event-id="${ev.id}" class="block w-full overflow-hidden rounded-2xl border text-left shadow-sm transition hover:shadow-md ${st.card}">`;
                        html += `<div class="flex flex-wrap items-center justify-between gap-2 px-4 py-1.5 text-[11px] font-bold ${st.bar}">`;
                        html += `<span>${escapeHtml(ev.date_label)}</span>`;
                        html += `<span>${escapeHtml(ev.kategori)}</span>`;
                        html += `</div>`;
                        html += `<div class="p-4">`;
                        html += `<p class="text-sm font-bold">${escapeHtml(ev.judul)}</p>`;
                        if (ev.deskripsi) {
                            html += `<p class="mt-1 line-clamp-2 text-xs opacity-80">${escapeHtml(ev.deskripsi)}</p>`;
                        }
                        html += `</div></button>`;
                    });
                }
                html += '</div></div>';
                elBody.innerHTML = html;
            }

            function render() {
                updateHeaderAndButtons();
                if (state.view === 'month') renderMonth();
                else if (state.view === 'week') renderWeek();
                else renderDay();
            }

            function openModal(ev) {
                if (!ev) return;
                document.getElementById('cal-modal-kat').textContent = ev.kategori;
                document.getElementById('cal-modal-title').textContent = ev.judul;
                document.getElementById('cal-modal-date').textContent = ev.date_label;
                document.getElementById('cal-modal-periode').textContent = `${ev.tahun_ajaran} · ${ev.semester}`;
                document.getElementById('cal-modal-desc').textContent = ev.deskripsi || 'Tidak ada keterangan tambahan.';
                document.getElementById('cal-modal-visibility').textContent = ev.is_public ? 'Agenda Publik' : 'Khusus Wali Santri';

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            document.getElementById('cal-btn-today').addEventListener('click', () => {
                state.cursor = startOfDay(new Date());
                render();
            });

            document.getElementById('cal-btn-prev').addEventListener('click', () => {
                if (state.view === 'month') {
                    state.cursor = new Date(state.cursor.getFullYear(), state.cursor.getMonth() - 1, 1);
                } else if (state.view === 'week') {
                    state.cursor = addDays(state.cursor, -7);
                } else {
                    state.cursor = addDays(state.cursor, -1);
                }
                render();
            });

            document.getElementById('cal-btn-next').addEventListener('click', () => {
                if (state.view === 'month') {
                    state.cursor = new Date(state.cursor.getFullYear(), state.cursor.getMonth() + 1, 1);
                } else if (state.view === 'week') {
                    state.cursor = addDays(state.cursor, 7);
                } else {
                    state.cursor = addDays(state.cursor, 1);
                }
                render();
            });

            document.querySelectorAll('.cal-view-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    state.view = btn.dataset.view;
                    render();
                });
            });

            document.querySelectorAll('.cal-kat-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    state.kategori = btn.dataset.kategori;
                    document.querySelectorAll('.cal-kat-btn').forEach((b) => {
                        const active = b.dataset.kategori === state.kategori;
                        b.className = active
                            ? 'cal-kat-btn rounded-full bg-white px-3 py-1 text-[11px] font-bold text-[#0f3b2e] shadow-sm transition'
                            : 'cal-kat-btn rounded-full border border-white/20 bg-white/5 px-3 py-1 text-[11px] font-semibold text-white/85 transition hover:bg-white/15 hover:text-white';
                    });
                    render();
                });
            });

            // Klik 1× pada pill agenda = buka modal; klik "+N lainnya" = loncat ke Harian
            elBody.addEventListener('click', (e) => {
                const evBtn = e.target.closest('[data-event-id]');
                if (evBtn) {
                    const id = Number(evBtn.dataset.eventId);
                    openModal(ALL_EVENTS.find((ev) => ev.id === id));
                    return;
                }

                const jumpBtn = e.target.closest('[data-jump-day]');
                if (jumpBtn) {
                    jumpToDay(jumpBtn.dataset.jumpDay);
                }
            });

            // Klik 2× pada kotak tanggal (di Bulan / Minggu) = langsung pindah ke tampilan Harian
            elBody.addEventListener('dblclick', (e) => {
                if (e.target.closest('[data-event-id]')) return;
                const cell = e.target.closest('[data-day-cell]');
                if (cell) {
                    jumpToDay(cell.dataset.dayCell);
                }
            });

            document.getElementById('cal-modal-close').addEventListener('click', closeModal);
            document.getElementById('cal-modal-ok').addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeModal();
            });

            render();
        })();
    </script>
</x-layouts.dashboard>
