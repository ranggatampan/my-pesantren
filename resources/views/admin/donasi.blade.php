<x-layouts.dashboard title="Donasi" :hide-header="true">
    @php
        $formatRp = fn (int $amount): string => 'Rp '.number_format($amount, 0, ',', '.');
        $campaignList = $campaigns ?? collect();
        $donationList = $donations ?? collect();
        $pendingList = $pendingDonations ?? collect();
        $sum = $summary ?? [
            'campaignAktif' => $campaignList->filter(fn ($c) => $c->isOpen())->count(),
            'totalTerkumpul' => (int) $campaignList->sum('terkumpul'),
            'donasiBerhasil' => $donationList->filter(fn ($d) => ($d->status instanceof \BackedEnum ? $d->status->value : $d->status) === 'terverifikasi')->count(),
            'menungguVerifikasi' => $pendingList->count(),
        ];
    @endphp

    <div class="space-y-6">
        {{-- KPI Ringkasan --}}
        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4" aria-label="Ringkasan donasi">
            <article class="dash-card-forest dash-card-kpi rounded-2xl px-5 py-4 text-white">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-white/70">Campaign Aktif</p>
                <p class="mt-1.5 text-2xl font-extrabold">{{ $sum['campaignAktif'] ?? 0 }}</p>
            </article>

            <article class="dash-card-forest dash-card-kpi rounded-2xl px-5 py-4 text-white">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-white/70">Total Terkumpul</p>
                <p class="mt-1.5 text-2xl font-extrabold">{{ $formatRp((int) ($sum['totalTerkumpul'] ?? 0)) }}</p>
            </article>

            <article class="dash-card-forest dash-card-kpi rounded-2xl px-5 py-4 text-white">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-white/70">Donasi Terverifikasi</p>
                <p class="mt-1.5 text-2xl font-extrabold">{{ $sum['donasiBerhasil'] ?? 0 }}</p>
            </article>

            <article class="dash-card-forest dash-card-kpi rounded-2xl px-5 py-4 text-white">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-white/70">Menunggu Verifikasi</p>
                <p class="mt-1.5 text-2xl font-extrabold">{{ $sum['menungguVerifikasi'] ?? 0 }}</p>
            </article>
        </section>

        {{-- 1. Daftar Campaign (Grid 2x2 Aksi Rapi, Anti-Potong) --}}
        <section class="dash-card-plain overflow-hidden rounded-3xl p-5 text-white sm:p-6" aria-labelledby="campaign-heading">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 id="campaign-heading" class="text-xl font-bold tracking-tight">Daftar Campaign</h2>
                    <p class="mt-0.5 text-xs text-white/70">Kelola campaign donasi dan laporan penyaluran dana.</p>
                </div>

                <div class="flex items-center gap-2">
                    <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white/90">
                        {{ $campaignList->count() }} campaign
                    </span>
                    <button
                        type="button"
                        onclick="openCampaignCreateModal()"
                        class="btn-dash-orange inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-bold shadow-sm"
                    >
                        <x-icon name="plus" class="h-4 w-4" />
                        Tambah Campaign
                    </button>
                </div>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-white/15 text-[11px] font-bold uppercase tracking-wider text-white/70">
                        <tr>
                            <th class="py-3 pr-3">Campaign</th>
                            <th class="px-3 py-3 whitespace-nowrap">Target</th>
                            <th class="px-3 py-3 whitespace-nowrap">Terkumpul</th>
                            <th class="px-3 py-3 whitespace-nowrap">Batas Waktu</th>
                            <th class="px-3 py-3 text-center whitespace-nowrap">Status</th>
                            <th class="py-3 pl-3 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($campaignList as $campaign)
                            @php
                                $reports = $campaign->relationLoaded('reports') ? $campaign->reports : collect();
                                $reportCount = $campaign->reports_count ?? $reports->count();
                                $pct = $campaign->progressPercentage();
                                $isOpen = $campaign->isOpen();
                                $isExpired = $campaign->isExpired();

                                [$statusLabel, $statusClass] = match (true) {
                                    $isOpen => ['Aktif', 'bg-emerald-500 text-white'],
                                    $isExpired => ['Kedaluwarsa', 'bg-amber-500 text-white'],
                                    default => ['Ditutup', 'bg-slate-500 text-white'],
                                };

                                $editPayload = [
                                    'id' => $campaign->id,
                                    'judul' => $campaign->judul,
                                    'deskripsi' => $campaign->deskripsi,
                                    'target_dana' => $campaign->target_dana,
                                    'batas_waktu' => $campaign->batas_waktu?->format('Y-m-d'),
                                    'kategori' => $campaign->kategori,
                                    'ikon' => $campaign->ikon,
                                    'is_active' => (bool) $campaign->is_active,
                                    'update_url' => route('admin.donasi.update', $campaign),
                                ];
                            @endphp
                            <tr class="align-middle transition hover:bg-white/[0.03]">
                                {{-- Campaign --}}
                                <td class="min-w-[180px] max-w-[240px] py-3.5 pr-3">
                                    <p class="font-bold leading-snug text-white">{{ $campaign->judul }}</p>
                                    <p class="mt-0.5 text-[11px] text-white/65">
                                        {{ $campaign->kategori }} · {{ (int) ($campaign->donors_count ?? 0) }} donatur
                                    </p>
                                </td>

                                {{-- Target --}}
                                <td class="px-3 py-3.5 whitespace-nowrap font-medium text-white/90">
                                    {{ $formatRp((int) $campaign->target_dana) }}
                                </td>

                                {{-- Terkumpul + Progress --}}
                                <td class="min-w-[130px] px-3 py-3.5">
                                    <div class="flex items-center justify-between gap-2 text-[11px]">
                                        <span class="font-bold text-white">{{ $formatRp((int) $campaign->terkumpul) }}</span>
                                        <span class="text-white/75">{{ $pct }}%</span>
                                    </div>
                                    <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-white/15">
                                        <div class="h-full rounded-full bg-emerald-400" style="width: {{ $pct }}%"></div>
                                    </div>
                                </td>

                                {{-- Batas Waktu --}}
                                <td class="px-3 py-3.5 whitespace-nowrap text-white/85">
                                    {{ $campaign->batas_waktu?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                </td>

                                {{-- Status --}}
                                <td class="px-3 py-3.5 text-center whitespace-nowrap">
                                    <span class="inline-flex rounded-full px-3 py-1 text-[11px] font-bold {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                {{-- Aksi: Grid 2x2 Kompak & Rapi --}}
                                <td class="py-3.5 pl-3 text-right">
                                    <div class="ml-auto grid w-[204px] grid-cols-2 gap-1.5">
                                        <button
                                            type="button"
                                            data-campaign='@json($editPayload)'
                                            onclick="openCampaignEditModal(JSON.parse(this.dataset.campaign))"
                                            class="whitespace-nowrap rounded-lg bg-white px-2.5 py-1.5 text-center text-[11px] font-bold text-[#0f3b2e] transition hover:bg-slate-100"
                                        >
                                            Edit
                                        </button>

                                        <button
                                            type="button"
                                            data-id="{{ $campaign->id }}"
                                            data-judul="{{ $campaign->judul }}"
                                            data-action="{{ url('/admin/donasi/'.$campaign->id.'/laporan') }}"
                                            onclick="openReportModal(this)"
                                            class="whitespace-nowrap rounded-lg bg-[#d97706] px-2.5 py-1.5 text-center text-[11px] font-bold text-white transition hover:bg-[#b45309]"
                                        >
                                            + Laporan ({{ $reportCount }})
                                        </button>

                                        <a
                                            href="{{ route('donasi.laporan', $campaign) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="whitespace-nowrap rounded-lg border border-white/25 bg-white/5 px-2.5 py-1.5 text-center text-[11px] font-semibold text-white transition hover:bg-white/15"
                                        >
                                            Lihat Publik
                                        </a>

                                        @if ($campaign->is_active)
                                            <form method="POST" action="{{ route('admin.donasi.close', $campaign) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="w-full whitespace-nowrap rounded-lg border border-white/20 bg-white/10 px-2.5 py-1.5 text-center text-[11px] font-semibold text-white transition hover:bg-white/20"
                                                >
                                                    Tutup
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.donasi.activate', $campaign) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="w-full whitespace-nowrap rounded-lg bg-emerald-600 px-2.5 py-1.5 text-center text-[11px] font-bold text-white transition hover:bg-emerald-500"
                                                >
                                                    Aktifkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            {{-- Sub-baris riwayat laporan penyaluran dana (jika ada) --}}
                            @if ($reports->isNotEmpty())
                                <tr class="bg-black/15">
                                    <td colspan="6" class="px-4 py-3">
                                        <p class="mb-2 text-[10px] font-bold uppercase tracking-wider text-amber-300">
                                            Laporan Penyaluran — {{ $campaign->judul }}
                                        </p>
                                        <div class="space-y-1.5">
                                            @foreach ($reports as $report)
                                                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-white/5 px-3 py-2 text-[11px]">
                                                    <div>
                                                        <span class="font-bold text-white">{{ $report->judul }}</span>
                                                        <span class="ml-2 text-white/60">
                                                            {{ $report->tanggal_penyaluran?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                                        </span>
                                                    </div>
                                                    <span class="font-bold text-emerald-300">
                                                        {{ $formatRp((int) $report->nominal_disalurkan) }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-sm text-white/65">
                                    Belum ada campaign donasi. Klik <strong>+ Tambah Campaign</strong> untuk mulai membuat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- 2. Verifikasi Donasi Pending (jika ada) --}}
        @if ($pendingList->isNotEmpty())
            <section class="dash-card-plain rounded-3xl p-5 text-white sm:p-6" aria-labelledby="pending-donasi-heading">
                <div class="flex items-center justify-between gap-3">
                    <h2 id="pending-donasi-heading" class="text-lg font-bold tracking-tight">Menunggu Verifikasi</h2>
                    <span class="rounded-full bg-amber-400 px-3 py-1 text-xs font-bold text-[#0f3b2e]">
                        {{ $pendingList->count() }} donasi
                    </span>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left text-xs">
                        <thead class="border-b border-white/15 text-[11px] font-bold uppercase tracking-wider text-white/70">
                            <tr>
                                <th class="py-2.5 pr-3">Donatur</th>
                                <th class="px-3 py-2.5">Campaign</th>
                                <th class="px-3 py-2.5">Nominal</th>
                                <th class="py-2.5 pl-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @foreach ($pendingList as $pending)
                                <tr>
                                    <td class="py-3 pr-3 font-semibold text-white">
                                        {{ $pending->nama_donatur ?? $pending->user?->name ?? 'Hamba Allah' }}
                                    </td>
                                    <td class="px-3 py-3 text-white/80">{{ $pending->campaign?->judul ?? '-' }}</td>
                                    <td class="px-3 py-3 font-bold text-emerald-300">{{ $formatRp((int) $pending->nominal) }}</td>
                                    <td class="py-3 pl-3 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <form method="POST" action="{{ route('admin.donasi.verifikasi', $pending) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-lg bg-emerald-500 px-3 py-1.5 text-[11px] font-bold text-white transition hover:bg-emerald-400">
                                                    Verifikasi
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.donasi.tolak', $pending) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-lg bg-rose-600 px-3 py-1.5 text-[11px] font-bold text-white transition hover:bg-rose-500">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        {{-- 3. Riwayat Donasi Masuk --}}
        <section class="dash-card-plain rounded-3xl p-5 text-white sm:p-6" aria-labelledby="riwayat-donasi-heading">
            <div class="flex items-center justify-between gap-3">
                <h2 id="riwayat-donasi-heading" class="text-lg font-bold tracking-tight">Riwayat Donasi Masuk</h2>
                <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white/90">
                    {{ $donationList->count() }} transaksi
                </span>
            </div>

            <div class="mt-4 max-h-[380px] overflow-auto">
                <table class="w-full min-w-[640px] text-left text-xs">
                    <thead class="sticky top-0 border-b border-white/15 bg-[#0f3b2e] text-[11px] font-bold uppercase tracking-wider text-white/70">
                        <tr>
                            <th class="py-2.5 pr-3">Tanggal</th>
                            <th class="px-3 py-2.5">Donatur</th>
                            <th class="px-3 py-2.5">Campaign</th>
                            <th class="px-3 py-2.5">Nominal</th>
                            <th class="py-2.5 pl-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($donationList as $donation)
                            @php
                                $dStatus = $donation->status instanceof \BackedEnum ? $donation->status->value : $donation->status;
                                [$dLabel, $dBadge] = match ($dStatus) {
                                    'terverifikasi' => ['Berhasil', 'bg-emerald-200 text-emerald-900'],
                                    'ditolak' => ['Ditolak', 'bg-rose-200 text-rose-900'],
                                    default => ['Menunggu', 'bg-amber-200 text-amber-900'],
                                };
                            @endphp
                            <tr>
                                <td class="whitespace-nowrap py-3 pr-3 text-white/75">
                                    {{ $donation->created_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="px-3 py-3 font-semibold text-white">
                                    {{ $donation->nama_donatur ?? $donation->user?->name ?? 'Hamba Allah' }}
                                </td>
                                <td class="px-3 py-3 text-white/80">{{ $donation->campaign?->judul ?? '-' }}</td>
                                <td class="whitespace-nowrap px-3 py-3 font-bold text-white">{{ $formatRp((int) $donation->nominal) }}</td>
                                <td class="whitespace-nowrap py-3 pl-3 text-right">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $dBadge }}">
                                        {{ $dLabel }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-white/60">Belum ada riwayat donasi masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- Modal Tambah / Edit Campaign --}}
    <div id="campaign-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs">
        <div class="w-full max-w-lg overflow-hidden rounded-3xl bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-[#0f3b2e] px-6 py-4 text-white">
                <h3 id="campaign-modal-title" class="text-base font-bold">Tambah Campaign</h3>
                <button type="button" onclick="closeCampaignModal()" class="rounded-lg bg-white/10 p-1.5 hover:bg-white/20">
                    <x-icon name="x-mark" class="h-4 w-4" />
                </button>
            </div>

            <form id="campaign-form" method="POST" action="{{ route('admin.donasi.store') }}" enctype="multipart/form-data" class="space-y-4 p-6 text-xs text-slate-700">
                @csrf
                <input type="hidden" name="_method" id="campaign-form-method" value="POST">

                <div>
                    <label class="mb-1 block font-bold text-slate-700">Judul Campaign</label>
                    <input type="text" name="judul" id="cm-judul" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 outline-none focus:border-[#0f3b2e]">
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block font-bold text-slate-700">Target Dana (Rp)</label>
                        <input type="number" name="target_dana" id="cm-target" min="100000" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 outline-none focus:border-[#0f3b2e]">
                    </div>
                    <div>
                        <label class="mb-1 block font-bold text-slate-700">Batas Waktu</label>
                        <input type="date" name="batas_waktu" id="cm-batas" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 outline-none focus:border-[#0f3b2e]">
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block font-bold text-slate-700">Kategori</label>
                        <input type="text" name="kategori" id="cm-kategori" placeholder="Pendidikan / Infrastruktur" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 outline-none focus:border-[#0f3b2e]">
                    </div>
                    <div>
                        <label class="mb-1 block font-bold text-slate-700">Ikon</label>
                        <select name="ikon" id="cm-ikon" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 outline-none focus:border-[#0f3b2e]">
                            @foreach ($ikonOptions ?? ['heart', 'building', 'graduation-cap', 'book-open', 'users'] as $ikon)
                                <option value="{{ $ikon }}">{{ $ikon }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="mb-1 block font-bold text-slate-700">Deskripsi</label>
                    <textarea name="deskripsi" id="cm-deskripsi" rows="3" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 outline-none focus:border-[#0f3b2e]"></textarea>
                </div>

                <div>
                    <label class="mb-1 block font-bold text-slate-700">Foto Campaign (opsional)</label>
                    <input type="file" name="gambar" accept="image/*" class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-xs">
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                    <button type="button" onclick="closeCampaignModal()" class="rounded-xl border border-slate-300 px-4 py-2 font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-[#0f3b2e] px-5 py-2 font-bold text-white hover:bg-[#08241c]">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Tambah Laporan Penyaluran Dana --}}
    <div id="report-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md overflow-hidden rounded-3xl bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-[#0f3b2e] px-6 py-4 text-white">
                <div>
                    <h3 class="text-base font-bold">Tambah Laporan Penyaluran</h3>
                    <p id="report-modal-subtitle" class="text-[11px] text-white/75"></p>
                </div>
                <button type="button" onclick="closeReportModal()" class="rounded-lg bg-white/10 p-1.5 hover:bg-white/20">
                    <x-icon name="x-mark" class="h-4 w-4" />
                </button>
            </div>

            <form id="report-form" method="POST" action="#" enctype="multipart/form-data" class="space-y-4 p-6 text-xs text-slate-700">
                @csrf
                <div>
                    <label class="mb-1 block font-bold text-slate-700">Judul Laporan</label>
                    <input type="text" name="judul" required placeholder="Contoh: Pembelian Semen Tahap 1" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 outline-none focus:border-[#0f3b2e]">
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block font-bold text-slate-700">Nominal Disalurkan (Rp)</label>
                        <input type="number" name="nominal_disalurkan" min="1000" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 outline-none focus:border-[#0f3b2e]">
                    </div>
                    <div>
                        <label class="mb-1 block font-bold text-slate-700">Tanggal</label>
                        <input type="date" name="tanggal_penyaluran" value="{{ now()->format('Y-m-d') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 outline-none focus:border-[#0f3b2e]">
                    </div>
                </div>

                <div>
                    <label class="mb-1 block font-bold text-slate-700">Keterangan / Rincian</label>
                    <textarea name="deskripsi" rows="3" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 outline-none focus:border-[#0f3b2e]"></textarea>
                </div>

                <div>
                    <label class="mb-1 block font-bold text-slate-700">Foto Dokumentasi (opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-xs">
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                    <button type="button" onclick="closeReportModal()" class="rounded-xl border border-slate-300 px-4 py-2 font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-[#d97706] px-5 py-2 font-bold text-white hover:bg-[#b45309]">
                        Simpan Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const campaignModal = document.getElementById('campaign-modal');
        const campaignForm = document.getElementById('campaign-form');
        const campaignMethod = document.getElementById('campaign-form-method');
        const campaignTitle = document.getElementById('campaign-modal-title');
        const reportModal = document.getElementById('report-modal');
        const reportForm = document.getElementById('report-form');

        function openCampaignCreateModal() {
            campaignTitle.textContent = 'Tambah Campaign';
            campaignForm.action = "{{ route('admin.donasi.store') }}";
            campaignMethod.value = 'POST';
            campaignForm.reset();
            campaignModal.classList.remove('hidden');
            campaignModal.classList.add('flex');
        }

        function openCampaignEditModal(data) {
            campaignTitle.textContent = 'Edit Campaign';
            campaignForm.action = data.update_url;
            campaignMethod.value = 'PATCH';
            document.getElementById('cm-judul').value = data.judul || '';
            document.getElementById('cm-target').value = data.target_dana || '';
            document.getElementById('cm-batas').value = data.batas_waktu || '';
            document.getElementById('cm-kategori').value = data.kategori || '';
            document.getElementById('cm-ikon').value = data.ikon || 'heart';
            document.getElementById('cm-deskripsi').value = data.deskripsi || '';
            campaignModal.classList.remove('hidden');
            campaignModal.classList.add('flex');
        }

        function closeCampaignModal() {
            campaignModal.classList.add('hidden');
            campaignModal.classList.remove('flex');
        }

        function openReportModal(btn) {
            document.getElementById('report-modal-subtitle').textContent = btn.dataset.judul || '';
            reportForm.action = btn.dataset.action;
            reportForm.reset();
            reportModal.classList.remove('hidden');
            reportModal.classList.add('flex');
        }

        function closeReportModal() {
            reportModal.classList.add('hidden');
            reportModal.classList.remove('flex');
        }

        campaignModal.addEventListener('click', (e) => {
            if (e.target === campaignModal) closeCampaignModal();
        });
        reportModal.addEventListener('click', (e) => {
            if (e.target === reportModal) closeReportModal();
        });
    </script>
</x-layouts.dashboard>
