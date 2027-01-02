<x-layouts.dashboard
    title="Donasi & Wakaf"
    subtitle="Salurkan kebaikan untuk kebutuhan santri dan pantau laporan penyaluran secara transparan."
    :hide-header="true"
>
    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="status">
            <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-700" />
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
            <p class="font-semibold">Donasi belum berhasil:</p>
            <ul class="mt-1 list-disc space-y-0.5 pl-5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $campaignReportsMap = $campaigns->mapWithKeys(function ($c) {
            return [
                $c->id => [
                    'id' => $c->id,
                    'judul' => $c->judul,
                    'total_disbursed' => $c->totalDisbursed(),
                    'report_url' => route('donasi.laporan', $c),
                    'reports' => $c->reports->map(fn ($r) => [
                        'judul' => $r->judul,
                        'nominal' => (int) $r->nominal_tersalurkan,
                        'tanggal' => $r->tanggal_penyaluran->locale('id')->translatedFormat('d M Y'),
                        'deskripsi' => $r->deskripsi,
                        'foto' => ($r->buktiFotoUrl() && ! $r->isPdfBukti()) ? $r->buktiFotoUrl() : null,
                        'url' => route('donasi.laporan', $c),
                    ])->values()->all(),
                ],
            ];
        });
    @endphp

    <div class="grid gap-6 lg:grid-cols-12 lg:items-start">
        {{-- KOLOM KIRI: Daftar Campaign Donasi --}}
        <section class="dash-card-plain rounded-3xl p-6 text-white lg:col-span-8">
            <div>
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">
                    Program Donasi {{ config('pesantren.name', 'Pondok Pesantren Al-Hamdan') }}
                </h1>
                <p class="mt-1 text-xs text-white/75">
                    Klik <strong>1&times;</strong> gambar/judul untuk melihat laporan penyaluran campaign tersebut, atau klik <strong>2&times;</strong> untuk masuk ke detail program.
                </p>
                <div class="mt-3 flex flex-wrap items-center gap-2 text-[11px] font-semibold">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-white">
                        <x-icon name="hand-heart" class="h-3.5 w-3.5" />
                        Portal Donasi
                    </span>
                    <span class="rounded-full bg-white/10 px-3 py-1 text-white/90">
                        Saldo E-Wallet: Rp {{ number_format((int) $wallet->saldo, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            @if ($campaigns->isEmpty())
                <div class="mt-6 rounded-2xl border border-dashed border-white/20 bg-white/5 px-6 py-14 text-center">
                    <p class="text-sm font-semibold text-white">Belum ada campaign donasi aktif.</p>
                    <p class="mt-1 text-xs text-white/60">Program donasi terbaru dari pengurus pesantren akan tampil di sini.</p>
                </div>
            @else
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    @foreach ($campaigns as $campaign)
                        @php
                            $pct = $campaign->progressPercentage();
                            $imgUrl = $campaign->gambarUrl();
                            $detailUrl = route('parent.donasi.show', $campaign);
                        @endphp
                        <article
                            data-campaign-card="{{ $campaign->id }}"
                            class="flex flex-col overflow-hidden rounded-2xl bg-white text-slate-900 shadow-lg ring-2 ring-transparent transition"
                        >
                            {{-- Area klik 1x (fokus laporan) & 2x (buka detail) --}}
                            <div
                                data-campaign-select="{{ $campaign->id }}"
                                data-detail-url="{{ $detailUrl }}"
                                class="cursor-pointer select-none"
                                title="Klik 1×: lihat laporan · Klik 2×: buka detail"
                            >
                                <div class="relative aspect-[16/9] overflow-hidden bg-emerald-950">
                                    @if ($imgUrl)
                                        <img src="{{ $imgUrl }}" alt="{{ $campaign->judul }}" loading="lazy" class="h-full w-full object-cover">
                                    @else
                                        <div class="grid h-full w-full place-items-center bg-gradient-to-br from-[#0f3b2e] to-emerald-800 text-white/40">
                                            <x-icon :name="$campaign->ikon ?: 'heart'" class="h-10 w-10" />
                                        </div>
                                    @endif
                                    <span class="absolute right-2.5 top-2.5 rounded-full bg-[#fdf8ec]/95 px-2.5 py-1 text-[10px] font-bold text-[#0f3b2e] shadow">
                                        Ditutup dalam {{ $campaign->daysLeft() }} hari
                                    </span>
                                </div>

                                <div class="px-4 pt-3.5">
                                    <h2 class="line-clamp-2 text-sm font-bold leading-snug text-[#0f3b2e]">
                                        {{ $campaign->judul }}
                                    </h2>

                                    <div class="mt-2.5">
                                        <div class="flex items-center gap-2">
                                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-200">
                                                <div class="h-full rounded-full bg-emerald-600" style="width: {{ $pct }}%;"></div>
                                            </div>
                                            <span class="text-[11px] font-bold text-[#0f3b2e]">{{ $pct }}%</span>
                                        </div>
                                        <p class="mt-1 text-[11px] text-slate-600">
                                            Terkumpul <strong class="text-slate-900">Rp {{ number_format((int) $campaign->terkumpul, 0, ',', '.') }}</strong>
                                            / Rp {{ number_format((int) $campaign->target_dana, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <div class="mt-2 flex items-center justify-between rounded-xl bg-slate-100 px-3 py-1.5 text-[10px] font-semibold text-slate-700">
                                        <span>{{ (int) ($campaign->donors_count ?? 0) }} Donatur</span>
                                        <span>Min. Rp 10.000</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Input Nominal Langsung + Hamba Allah + Tombol Donasi --}}
                            <div class="mt-auto space-y-2.5 p-4 pt-3">
                                <input
                                    id="card-nominal-{{ $campaign->id }}"
                                    type="number"
                                    min="10000"
                                    step="1000"
                                    value="50000"
                                    placeholder="Masukkan nominal (Rp)"
                                    @disabled($servicesLocked || ! $campaign->isOpen())
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-900 outline-none focus:border-[#0f3b2e] focus:ring-1 focus:ring-[#0f3b2e]"
                                >

                                <label class="flex cursor-pointer items-center gap-2 text-[11px] font-medium text-slate-600">
                                    <input
                                        id="card-anonim-{{ $campaign->id }}"
                                        type="checkbox"
                                        class="h-3.5 w-3.5 rounded border-slate-300 text-[#0f3b2e] focus:ring-[#0f3b2e]"
                                    >
                                    Ingin menggunakan nama Hamba Allah?
                                </label>

                                <div class="flex gap-2">
                                    <button
                                        type="button"
                                        @disabled($servicesLocked || ! $campaign->isOpen())
                                        onclick="openDonateConfirm({{ $campaign->id }}, @js($campaign->judul), '{{ route('parent.donasi.store', $campaign) }}', document.getElementById('card-nominal-{{ $campaign->id }}').value, document.getElementById('card-anonim-{{ $campaign->id }}').checked, '')"
                                        class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-[#0f3b2e] px-3 py-2 text-xs font-bold text-white transition hover:bg-emerald-900 disabled:cursor-not-allowed disabled:opacity-50"
                                    >
                                        <x-icon name="hand-heart" class="h-3.5 w-3.5" />
                                        Donasi
                                    </button>
                                    <a
                                        href="{{ $detailUrl }}"
                                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-3 py-2 text-[11px] font-bold text-[#0f3b2e] transition hover:bg-slate-100"
                                    >
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- KOLOM KANAN: Fokus Penyaluran Campaign Terpilih --}}
        <aside class="dash-card-plain rounded-3xl p-5 text-white lg:sticky lg:top-6 lg:col-span-4">
            <h2 class="text-lg font-bold uppercase leading-snug tracking-wide">
                Penyaluran Dana<br>Campaign
            </h2>
            <p id="report-panel-campaign-title" class="mt-1 text-xs font-semibold text-amber-300">
                Pilih 1 campaign di kiri untuk melihat laporannya.
            </p>

            <div class="mt-4 rounded-2xl bg-[#f3e3b8] px-4 py-3 text-[#0f3b2e]">
                <p class="text-xs font-bold">Total Dana Tersalurkan</p>
                <p id="report-panel-total" class="mt-0.5 text-lg font-extrabold">Rp 0</p>
                <p class="mt-0.5 text-[10px] font-medium text-[#0f3b2e]/70">Penyaluran terverifikasi admin</p>
            </div>

            <div id="report-panel-list" class="dash-scroll-light mt-4 space-y-3 pr-1" style="max-height: 440px; overflow-y: auto;">
                <div class="rounded-2xl border border-dashed border-white/20 bg-white/5 px-4 py-8 text-center text-xs text-white/65">
                    Klik <strong>1&times;</strong> pada foto atau judul campaign di sebelah kiri untuk menampilkan kabar penyaluran dananya.
                </div>
            </div>
        </aside>
    </div>

    {{-- POPUP KONFIRMASI DONASI --}}
    <div id="donate-confirm-modal" class="fixed inset-0 z-[90] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="donate-confirm-title">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeDonateConfirm()"></div>
        <div class="relative z-10 w-full max-w-md rounded-3xl bg-[#0f3b2e] p-6 text-white shadow-2xl ring-1 ring-white/10">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 id="donate-confirm-title" class="text-lg font-bold">Konfirmasi Donasi</h3>
                    <p class="mt-0.5 text-xs text-white/70">Pastikan nominal dan pilihan nama sudah sesuai.</p>
                </div>
                <button type="button" onclick="closeDonateConfirm()" class="rounded-full px-2 py-1 text-sm text-white/70 hover:bg-white/10 hover:text-white">&times;</button>
            </div>

            <div class="mt-4 space-y-2.5 rounded-2xl bg-white/10 p-4 text-xs ring-1 ring-white/10">
                <div class="flex justify-between gap-3">
                    <span class="text-white/70">Campaign</span>
                    <span id="confirm-campaign-name" class="text-right font-bold text-white"></span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-white/70">Nama Donatur</span>
                    <span id="confirm-donor-name" class="font-bold text-emerald-300"></span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-white/70">Nominal Donasi</span>
                    <span id="confirm-nominal" class="font-extrabold text-amber-300"></span>
                </div>
                <div class="flex justify-between gap-3 border-t border-white/15 pt-2.5">
                    <span class="text-white/70">Sisa Saldo Setelah Donasi</span>
                    <span id="confirm-balance-after" class="font-bold text-white"></span>
                </div>
            </div>

            <p id="confirm-balance-warning" class="mt-3 hidden rounded-xl bg-red-500/20 px-3 py-2 text-[11px] font-semibold text-red-200">
                Saldo E-Wallet tidak mencukupi. Silakan kurangi nominal atau top up terlebih dahulu.
            </p>

            <form id="donate-confirm-form" method="POST" action="" class="mt-5 flex justify-end gap-2">
                @csrf
                <input type="hidden" name="nominal" id="confirm-input-nominal">
                <input type="hidden" name="is_anonim" id="confirm-input-anonim" value="0">
                <input type="hidden" name="pesan" id="confirm-input-pesan" value="">
                <button type="button" onclick="closeDonateConfirm()" class="rounded-xl border border-white/25 px-4 py-2.5 text-xs font-semibold text-white/85 hover:bg-white/10">
                    Batal
                </button>
                <button id="confirm-submit-btn" type="submit" class="btn-dash-orange rounded-xl px-5 py-2.5 text-xs font-bold text-white disabled:opacity-50">
                    Ya, Kirim Donasi
                </button>
            </form>
        </div>
    </div>

    <script>
        const CAMPAIGN_REPORTS = @json($campaignReportsMap);
        const CURRENT_WALLET_SALDO = {{ (int) $wallet->saldo }};
        const WALI_REAL_NAME = @json($user->name);

        function fmtRp(n) {
            return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        }

        function escapeHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;').replace(/</g, '&lt;')
                .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        function selectCampaignReports(campaignId) {
            const data = CAMPAIGN_REPORTS[campaignId];
            if (!data) return;

            document.querySelectorAll('[data-campaign-card]').forEach((card) => {
                const active = String(card.dataset.campaignCard) === String(campaignId);
                card.classList.toggle('ring-[#f5c85b]', active);
                card.classList.toggle('ring-transparent', !active);
            });

            document.getElementById('report-panel-campaign-title').textContent = data.judul;
            document.getElementById('report-panel-total').textContent = fmtRp(data.total_disbursed);

            const listEl = document.getElementById('report-panel-list');
            if (!data.reports || data.reports.length === 0) {
                listEl.innerHTML = `
                    <div class="rounded-2xl border border-dashed border-white/20 bg-white/5 px-4 py-8 text-center text-xs text-white/65">
                        Belum ada laporan penyaluran dana untuk <strong>${escapeHtml(data.judul)}</strong>.
                    </div>
                `;
                return;
            }

            listEl.innerHTML = data.reports.map((r) => `
                <a href="${r.url}" target="_blank" rel="noopener noreferrer" class="flex gap-3 rounded-2xl bg-white p-3 text-slate-900 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="h-14 w-14 shrink-0 overflow-hidden rounded-xl bg-emerald-100">
                        ${r.foto
                            ? `<img src="${r.foto}" alt="${escapeHtml(r.judul)}" loading="lazy" class="h-full w-full object-cover">`
                            : `<div class="grid h-full w-full place-items-center text-[#0f3b2e] font-bold">&#10003;</div>`}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="line-clamp-2 text-xs font-bold leading-snug text-[#0f3b2e]">${escapeHtml(r.judul)}</p>
                        <p class="mt-0.5 text-[10px] font-semibold text-slate-600">${fmtRp(r.nominal)} &middot; ${escapeHtml(r.tanggal)}</p>
                        <p class="mt-1 line-clamp-2 text-[10px] leading-relaxed text-slate-500">${escapeHtml(r.deskripsi)}</p>
                        <span class="mt-1.5 inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-[9px] font-bold text-emerald-800">&#10003; Tersalurkan</span>
                    </div>
                </a>
            `).join('');
        }

        function openDonateConfirm(campaignId, campaignTitle, actionUrl, rawNominal, isAnonim, pesan) {
            const nominal = parseInt(rawNominal || '0', 10);
            if (!nominal || nominal < 10000) {
                alert('Nominal donasi minimal Rp 10.000.');
                return;
            }

            const sisa = CURRENT_WALLET_SALDO - nominal;
            document.getElementById('confirm-campaign-name').textContent = campaignTitle;
            document.getElementById('confirm-donor-name').textContent = isAnonim ? 'Hamba Allah' : WALI_REAL_NAME;
            document.getElementById('confirm-nominal').textContent = fmtRp(nominal);
            document.getElementById('confirm-balance-after').textContent = sisa >= 0 ? fmtRp(sisa) : 'Tidak cukup';
            document.getElementById('donate-confirm-form').action = actionUrl;
            document.getElementById('confirm-input-nominal').value = nominal;
            document.getElementById('confirm-input-anonim').value = isAnonim ? '1' : '0';
            document.getElementById('confirm-input-pesan').value = pesan || '';

            const warn = document.getElementById('confirm-balance-warning');
            const submit = document.getElementById('confirm-submit-btn');
            warn.classList.toggle('hidden', sisa >= 0);
            submit.disabled = sisa < 0;

            const modal = document.getElementById('donate-confirm-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDonateConfirm() {
            const modal = document.getElementById('donate-confirm-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Single click = fokus laporan di kanan | Double click = masuk detail donasi
            document.querySelectorAll('[data-campaign-select]').forEach((el) => {
                el.addEventListener('click', () => {
                    selectCampaignReports(el.dataset.campaignSelect);
                });
                el.addEventListener('dblclick', () => {
                    window.location.href = el.dataset.detailUrl;
                });
            });

            // Auto-pilih campaign pertama saat halaman dibuka agar panel kanan langsung berisi
            const firstId = Object.keys(CAMPAIGN_REPORTS)[0];
            if (firstId) selectCampaignReports(firstId);

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeDonateConfirm();
            });
        });
    </script>
</x-layouts.dashboard>
