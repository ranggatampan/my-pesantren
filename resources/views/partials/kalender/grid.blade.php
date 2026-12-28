@php
    $calendarId = $calendarId ?? 'academic-calendar';
    $eventsJson = json_encode($calendarEvents ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp

<div id="{{ $calendarId }}" class="rounded-3xl border border-pine-100 bg-white p-5 shadow-[0_18px_40px_-36px_rgba(6,37,26,0.6)] sm:p-7" data-calendar-root>
    <script type="application/json" data-calendar-events>{!! $eventsJson !!}</script>

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-pine-100 pb-5">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-pine-700">{{ $calendarSetting->label_periode }}</p>
            <h3 data-calendar-month-label class="mt-1 font-serif text-2xl font-semibold tracking-tight text-pine-950"></h3>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" data-calendar-prev class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-pine-200 bg-white text-pine-800 transition hover:bg-pine-50" aria-label="Bulan sebelumnya">
                <span aria-hidden="true">&larr;</span>
            </button>
            <button type="button" data-calendar-today class="rounded-full border border-pine-200 bg-white px-4 py-2 text-xs font-semibold text-pine-800 transition hover:bg-pine-50">
                Hari Ini
            </button>
            <button type="button" data-calendar-next class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-pine-200 bg-white text-pine-800 transition hover:bg-pine-50" aria-label="Bulan berikutnya">
                <span aria-hidden="true">&rarr;</span>
            </button>

            @if ($calendarSetting->pdfUrl())
                <a href="{{ $calendarSetting->pdfUrl() }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary px-4 py-2 text-xs">
                    <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                    Unduh PDF
                </a>
            @endif
        </div>
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-2" role="group" aria-label="Filter kategori kalender">
        <button type="button" data-calendar-filter="ALL" class="rounded-full bg-pine-900 px-3.5 py-1.5 text-xs font-semibold text-white transition">
            Semua
        </button>
        @foreach ($kategoriOptions as $kat)
            <button type="button" data-calendar-filter="{{ $kat }}" class="rounded-full border border-pine-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-pine-800 transition hover:bg-pine-50">
                {{ $kat }}
            </button>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1.35fr_0.65fr]">
        <div>
            <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-semibold uppercase tracking-[0.08em] text-pine-900/50">
                <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
            </div>
            <div data-calendar-grid class="mt-2 grid grid-cols-7 gap-1.5"></div>
        </div>

        <aside class="rounded-2xl border border-pine-100 bg-pine-50/50 p-4 sm:p-5">
            <p data-calendar-detail-heading class="text-xs font-semibold uppercase tracking-[0.12em] text-pine-700">Agenda Bulan Ini</p>
            <div data-calendar-detail-list class="mt-3 space-y-3"></div>
        </aside>
    </div>
</div>

<script>
    (function () {
        const root = document.getElementById(@json($calendarId));
        if (! root) return;

        const raw = root.querySelector('[data-calendar-events]')?.textContent || '[]';
        const allEvents = JSON.parse(raw);

        const monthLabel = root.querySelector('[data-calendar-month-label]');
        const grid = root.querySelector('[data-calendar-grid]');
        const detailHeading = root.querySelector('[data-calendar-detail-heading]');
        const detailList = root.querySelector('[data-calendar-detail-list]');
        const filterBtns = root.querySelectorAll('[data-calendar-filter]');

        const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const pad = (n) => String(n).padStart(2, '0');
        const fmt = (y, m, d) => `${y}-${pad(m + 1)}-${pad(d)}`;

        const today = new Date();
        const todayStr = fmt(today.getFullYear(), today.getMonth(), today.getDate());

        let viewYear = today.getFullYear();
        let viewMonth = today.getMonth();
        let activeFilter = 'ALL';
        let selectedDate = null;

        const filteredEvents = () => activeFilter === 'ALL'
            ? allEvents
            : allEvents.filter((e) => e.kategori === activeFilter);

        const eventsOnDate = (dateStr) => filteredEvents().filter((e) => e.tanggal_mulai <= dateStr && dateStr <= e.tanggal_selesai);

        const escapeHtml = (str) => String(str || '').replace(/[&<>"']/g, (m) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        }[m]));

        const renderDetails = () => {
            let items = [];
            if (selectedDate) {
                detailHeading.textContent = `Agenda Tanggal ${selectedDate.split('-').reverse().join('/')}`;
                items = eventsOnDate(selectedDate);
            } else {
                const startStr = fmt(viewYear, viewMonth, 1);
                const lastDay = new Date(viewYear, viewMonth + 1, 0).getDate();
                const endStr = fmt(viewYear, viewMonth, lastDay);
                detailHeading.textContent = `Agenda ${monthNames[viewMonth]} ${viewYear}`;
                items = filteredEvents().filter((e) => e.tanggal_mulai <= endStr && e.tanggal_selesai >= startStr);
            }

            if (items.length === 0) {
                detailList.innerHTML = `<p class="rounded-xl border border-dashed border-pine-200 bg-white px-4 py-5 text-center text-xs text-pine-900/55">Belum ada agenda pada periode ini.</p>`;
                return;
            }

            detailList.innerHTML = items.map((e) => `
                <article class="rounded-xl border border-pine-100 bg-white p-3.5 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="badge ${escapeHtml(e.badge_classes)}">${escapeHtml(e.kategori)}</span>
                        ${e.is_public ? '' : '<span class="rounded-full bg-pine-900 px-2 py-0.5 text-[10px] font-semibold text-white">Khusus Wali</span>'}
                    </div>
                    <h4 class="mt-2 text-sm font-semibold text-pine-950">${escapeHtml(e.judul)}</h4>
                    <p class="mt-0.5 text-[11px] font-medium text-pine-700">${escapeHtml(e.date_label)}</p>
                    ${e.deskripsi ? `<p class="mt-1.5 text-xs leading-relaxed text-pine-900/65">${escapeHtml(e.deskripsi)}</p>` : ''}
                </article>
            `).join('');
        };

        const render = () => {
            monthLabel.textContent = `${monthNames[viewMonth]} ${viewYear}`;
            const firstDay = new Date(viewYear, viewMonth, 1);
            const startOffset = (firstDay.getDay() + 6) % 7;
            const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();

            let html = '';
            for (let i = 0; i < startOffset; i++) {
                html += `<div class="min-h-[3.25rem] rounded-xl bg-pine-50/30"></div>`;
            }

            for (let d = 1; d <= daysInMonth; d++) {
                const dateStr = fmt(viewYear, viewMonth, d);
                const dayEvents = eventsOnDate(dateStr);
                const isToday = dateStr === todayStr;
                const isSelected = dateStr === selectedDate;

                const dots = dayEvents.slice(0, 3).map((e) =>
                    `<span class="h-1.5 w-1.5 rounded-full" style="background-color:${escapeHtml(e.dot_color)}"></span>`
                ).join('');

                html += `
                    <button
                        type="button"
                        data-calendar-date="${dateStr}"
                        class="flex min-h-[3.25rem] flex-col items-center justify-between rounded-xl border p-2 text-xs transition ${
                            isSelected
                                ? 'border-pine-900 bg-pine-900 font-semibold text-white shadow-sm'
                                : isToday
                                    ? 'border-sand-500 bg-sand-100/70 font-semibold text-pine-950'
                                    : dayEvents.length
                                        ? 'border-pine-200 bg-pine-50/60 font-medium text-pine-950 hover:bg-pine-100/70'
                                        : 'border-pine-100 bg-white text-pine-900/70 hover:bg-pine-50/40'
                        }"
                    >
                        <span>${d}</span>
                        <span class="flex items-center gap-0.5">${dots}</span>
                    </button>
                `;
            }

            grid.innerHTML = html;
            grid.querySelectorAll('[data-calendar-date]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const clicked = btn.dataset.calendarDate;
                    selectedDate = selectedDate === clicked ? null : clicked;
                    render();
                });
            });

            renderDetails();
        };

        root.querySelector('[data-calendar-prev]').addEventListener('click', () => {
            viewMonth -= 1;
            if (viewMonth < 0) { viewMonth = 11; viewYear -= 1; }
            selectedDate = null;
            render();
        });

        root.querySelector('[data-calendar-next]').addEventListener('click', () => {
            viewMonth += 1;
            if (viewMonth > 11) { viewMonth = 0; viewYear += 1; }
            selectedDate = null;
            render();
        });

        root.querySelector('[data-calendar-today]').addEventListener('click', () => {
            viewYear = today.getFullYear();
            viewMonth = today.getMonth();
            selectedDate = todayStr;
            render();
        });

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeFilter = btn.dataset.calendarFilter;
                filterBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('bg-pine-900', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('border', ! active);
                    b.classList.toggle('border-pine-200', ! active);
                    b.classList.toggle('bg-white', ! active);
                    b.classList.toggle('text-pine-800', ! active);
                });
                render();
            });
        });

        render();
    })();
</script>
