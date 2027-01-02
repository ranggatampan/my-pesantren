<x-layouts.dashboard
    title="Detail Donasi"
    subtitle="{{ $campaign->judul }}"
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
        $pct = $campaign->progressPercentage();
        $deadlineIso = $campaign->batas_waktu->copy()->endOfDay()->toIso8601String();
    @endphp

    <div class="grid gap-6 lg:grid-cols-12 lg:items-start">
        {{-- KOLOM KIRI: Detail Program + Penyaluran + Donatur --}}
        <section class="dash-card-plain rounded-3xl p-6 text-white lg:col-span-8">
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <a href="{{ route('parent.donasi') }}" class="inline-flex items-center gap-1 rounded-full bg-white/15 px-3 py-1 font-semibold text-white transition hover:bg-white/25">
                    &larr; Kembali ke Semua Donasi
                </a>
                <span class="text-white/50">/</span>
                <span class="text-white/75">Detail Program</span>
            </div>

            <h1 class="mt-4 text-2xl font-bold tracking-tight sm:text-3xl">{{ $campaign->judul }}</h1>
            <p class="mt-1 text-xs text-white/70">
                Oleh: {{ config('pesantren.name', 'Pondok Pesantren Al-Hamdan') }} &middot; Kategori: {{ $campaign->kategori }}
            </p>

            @if ($campaign->gambarUrl())
                <div class="relative mt-4 overflow-hidden rounded-2xl border border-white/10 bg-black/20">
                    <img src="{{ $campaign->gambarUrl() }}" alt="{{ $campaign->judul }}" class="aspect-[16/8] w-full object-cover">
                    <span class="absolute left-3 top-3 rounded-full bg-[#fdf8ec]/95 px-3 py-1 text-[11px] font-bold text-[#0f3b2e]">
                        {{ $campaign->kategori }} &middot; Kampanye Resmi
                    </span>
                </div>
            @endif

            {{-- Progress --}}
            <div class="mt-5">
                <p class="text-3xl font-bold tracking-tight">
                    Rp {{ number_format((int) $campaign->terkumpul, 0, ',', '.') }}
                </p>
                <p class="mt-0.5 text-xs text-white/70">
                    Terkumpul dari target Rp {{ number_format((int) $campaign->target_dana, 0, ',', '.') }}
                </p>
                <div class="mt-3 flex items-center gap-3">
                    <div class="h-2.5 flex-1 overflow-hidden rounded-full bg-white/15">
                        <div class="h-full rounded-full bg-emerald-400" style="width: {{ $pct }}%;"></div>
                    </div>
                    <span class="text-xs font-bold text-white">{{ $pct }}%</span>
                </div>
            </div>

            {{-- 3 Kotak Statistik --}}
            <div class="mt-5 grid gap-3 sm:grid-cols-3">
                <div class="rounded-2xl bg-[#fdfaf3] p-4 text-[#0f3b2e]">
                    <p class="text-lg font-extrabold">{{ (int) ($campaign->donors_count ?? 0) }} Orang</p>
                    <p class="text-[11px] text-slate-600">Donatur (Muhsinin)</p>
                </div>
                <div class="rounded-2xl bg-[#fdfaf3] p-4 text-[#0f3b2e]">
                    <p class="text-lg font-extrabold">Rp {{ number_format($shortage, 0, ',', '.') }}</p>
                    <p class="text-[11px] text-slate-600">Kekurangan Dana</p>
                </div>
                <div class="rounded-2xl bg-emerald-50 p-4 text-[#0f3b2e]">
                    <p class="text-lg font-extrabold">{{ $pct }}%</p>
                    <p class="text-[11px] text-slate-600">Tercapai</p>
                </div>
            </div>

            {{-- Tentang Program --}}
            <div class="mt-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-bold">Tentang Program Ini</h2>
                    <a
                        href="{{ route('donasi.laporan', $campaign) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold text-amber-300 hover:bg-white/25"
                    >
                        Buka Halaman Transparansi &rarr;
                    </a>
                </div>
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-white/85">
                    {{ $campaign->deskripsi }}
                </p>
                <div class="mt-3 flex flex-wrap gap-2 text-[10px] font-semibold text-[#0f3b2e]">
                    <span class="rounded-full bg-emerald-100 px-3 py-1">&#10003; {{ $campaign->kategori }}</span>
                    <span class="rounded-full bg-emerald-100 px-3 py-1">&#10003; Transparan &amp; Tercatat</span>
                    <span class="rounded-full bg-emerald-100 px-3 py-1">
                        &#10003; Tersalurkan: Rp {{ number_format($campaign->totalDisbursed(), 0, ',', '.') }}
                    </span>
                </div>
            </div>

            {{-- Donatur Terbaru --}}
            <div class="mt-6">
                <h2 class="text-base font-bold">Donatur Terbaru (Muhsinin)</h2>
                @if ($recentDonors->isEmpty())
                    <p class="mt-2 rounded-2xl border border-dashed border-white/20 py-6 text-center text-xs text-white/65">
                        Belum ada donatur terverifikasi untuk campaign ini.
                    </p>
                @else
                    <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($recentDonors as $donor)
                            @php
                                $donorName = $donor->nama_donatur ?: ($donor->user?->name ?: 'Hamba Allah');
                            @endphp
                            <div class="rounded-2xl bg-white p-3.5 text-slate-900">
                                <p class="truncate text-xs font-bold text-[#0f3b2e]">
                                    {{ $donorName }} &middot; Rp {{ number_format((int) $donor->nominal, 0, ',', '.') }}
                                </p>
                                <p class="mt-0.5 text-[10px] text-slate-500">
                                    {{ $donor->created_at?->locale('id')->diffForHumans() }}
                                </p>
                                @if ($donor->pesan)
                                    <p class="mt-1 line-clamp-2 text-[10px] italic text-slate-600">"{{ $donor->pesan }}"</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- KOLOM KANAN: Countdown + Form Donasi E-Wallet --}}
        <aside class="dash-card-plain rounded-3xl p-5 text-white lg:sticky lg:top-6 lg:col-span-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-white/80">Hitung Mundur Penutupan</h2>

            <div id="donation-countdown" data-deadline="{{ $deadlineIso }}" class="mt-3 grid grid-cols-4 gap-2 text-center">
                <div class="rounded-xl bg-white py-2.5 text-[#0f3b2e]">
                    <p id="cd-days" class="text-xl font-extrabold">{{ $campaign->daysLeft() }}</p>
                    <p class="text-[9px] font-semibold uppercase text-slate-500">Hari</p>
                </div>
                <div class="rounded-xl bg-white py-2.5 text-[#0f3b2e]">
                    <p id="cd-hours" class="text-xl font-extrabold">00</p>
                    <p class="text-[9px] font-semibold uppercase text-slate-500">Jam</p>
                </div>
                <div class="rounded-xl bg-white py-2.5 text-[#0f3b2e]">
                    <p id="cd-mins" class="text-xl font-extrabold">00</p>
                    <p class="text-[9px] font-semibold uppercase text-slate-500">Menit</p>
                </div>
                <div class="rounded-xl bg-white py-2.5 text-[#0f3b2e]">
                    <p id="cd-secs" class="text-xl font-extrabold">00</p>
                    <p class="text-[9px] font-semibold uppercase text-slate-500">Detik</p>
                </div>
            </div>

            <p class="mt-2 text-[11px] text-white/70">
                Batas akhir: {{ $campaign->batas_waktu->locale('id')->translatedFormat('d F Y') }}
            </p>

            <div class="mt-5 space-y-4">
                <div>
                    <p class="mb-2 text-xs font-bold uppercase tracking-wide text-white/80">Pilih Nominal Donasi</p>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach ([20000, 50000, 100000, 250000, 500000, 1000000] as $preset)
                            <button
                                type="button"
                                onclick="setDonationNominal({{ $preset }})"
                                class="rounded-xl bg-white px-3 py-2 text-xs font-bold text-[#0f3b2e] transition hover:bg-amber-100"
                            >
                                Rp {{ number_format($preset, 0, ',', '.') }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="donasi-nominal" class="mb-1.5 block text-xs font-semibold text-white/85">Masukkan Nominal Lainnya (Rp):</label>
                    <input
                        id="donasi-nominal"
                        type="number"
                        min="10000"
                        step="1000"
                        value="{{ old('nominal', 50000) }}"
                        @disabled($servicesLocked || ! $campaign->isOpen())
                        class="w-full rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632] disabled:opacity-60"
                    >
                    <p class="mt-1 text-[10px] text-white/65">
                        Minimal Rp 10.000 &middot; Saldo E-Wallet Anda: <strong class="text-amber-300">Rp {{ number_format((int) $wallet->saldo, 0, ',', '.') }}</strong>
                    </p>
                </div>

                <label class="flex cursor-pointer items-center gap-2 text-xs font-medium text-white/90">
                    <input id="detail-anonim" type="checkbox" class="h-4 w-4 rounded border-white/30 text-[#e58632] focus:ring-[#e58632]">
                    Ingin menggunakan nama Hamba Allah?
                </label>

                <div>
                    <label for="detail-pesan" class="mb-1 block text-xs font-semibold text-white/85">Doa &amp; Harapan (opsional)</label>
                    <textarea id="detail-pesan" rows="2" maxlength="500" placeholder="Tulis doa untuk para santri..." class="w-full rounded-xl bg-white px-3.5 py-2 text-xs text-slate-900 outline-none focus:ring-2 focus:ring-[#e58632]"></textarea>
                </div>

                <button
                    type="button"
                    @disabled($servicesLocked || ! $campaign->isOpen())
                    onclick="openDetailConfirm()"
                    class="w-full rounded-xl bg-[#f5c85b] px-5 py-3 text-sm font-extrabold text-[#0f3b2e] shadow transition hover:brightness-105 disabled:cursor-not-allowed disabled:opacity-60"
                >
                    &#9829; DONASI SEKARANG
                </button>
                <p class="text-center text-[10px] text-white/70">
                    &#10003; Transaksi Aman, Transparan &amp; Terverifikasi
                </p>
            </div>
        </aside>
    </div>

    <script>
        function setDonationNominal(amount) {
            const input = document.getElementById('donasi-nominal');
            if (input) input.value = amount;
        }

        document.addEventListener('DOMContentLoaded', () => {
            const box = document.getElementById('donation-countdown');
            if (!box) return;
            const target = new Date(box.dataset.deadline).getTime();

            const tick = () => {
                const diff = Math.max(0, target - Date.now());
                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
                const mins = Math.floor((diff / (1000 * 60)) % 60);
                const secs = Math.floor((diff / 1000) % 60);

                document.getElementById('cd-days').textContent = String(days).padStart(2, '0');
                document.getElementById('cd-hours').textContent = String(hours).padStart(2, '0');
                document.getElementById('cd-mins').textContent = String(mins).padStart(2, '0');
                document.getElementById('cd-secs').textContent = String(secs).padStart(2, '0');
            };
            tick();
            setInterval(tick, 1000);
        });
    </script>
        {{-- Popup Konfirmasi Donasi Detail --}}
    <div id="detail-confirm-modal" class="fixed inset-0 z-[90] hidden items-center justify-center p-4" role="dialog" aria-modal="true">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeDetailConfirm()"></div>
        <div class="relative z-10 w-full max-w-md rounded-3xl bg-[#0f3b2e] p-6 text-white shadow-2xl ring-1 ring-white/10">
            <h3 class="text-lg font-bold">Konfirmasi Donasi</h3>
            <p class="mt-0.5 text-xs text-white/70">Pastikan nominal dan pilihan nama sudah sesuai.</p>

            <div class="mt-4 space-y-2.5 rounded-2xl bg-white/10 p-4 text-xs ring-1 ring-white/10">
                <div class="flex justify-between gap-3">
                    <span class="text-white/70">Campaign</span>
                    <span class="text-right font-bold text-white">{{ $campaign->judul }}</span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-white/70">Nama Donatur</span>
                    <span id="dc-donor" class="font-bold text-emerald-300"></span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-white/70">Nominal</span>
                    <span id="dc-nominal" class="font-extrabold text-amber-300"></span>
                </div>
                <div class="flex justify-between gap-3 border-t border-white/15 pt-2.5">
                    <span class="text-white/70">Sisa Saldo Setelah Donasi</span>
                    <span id="dc-sisa" class="font-bold text-white"></span>
                </div>
            </div>

            <form method="POST" action="{{ route('parent.donasi.store', $campaign) }}" class="mt-5 flex justify-end gap-2">
                @csrf
                <input type="hidden" name="nominal" id="dc-input-nominal">
                <input type="hidden" name="is_anonim" id="dc-input-anonim" value="0">
                <input type="hidden" name="pesan" id="dc-input-pesan" value="">
                <button type="button" onclick="closeDetailConfirm()" class="rounded-xl border border-white/25 px-4 py-2.5 text-xs font-semibold text-white/85 hover:bg-white/10">Batal</button>
                <button id="dc-submit-btn" type="submit" class="btn-dash-orange rounded-xl px-5 py-2.5 text-xs font-bold text-white disabled:opacity-50">Ya, Kirim Donasi</button>
            </form>
        </div>
    </div>

    <script>
        function openDetailConfirm() {
            const nominal = parseInt(document.getElementById('donasi-nominal')?.value || '0', 10);
            if (!nominal || nominal < 10000) {
                alert('Nominal donasi minimal Rp 10.000.');
                return;
            }
            const isAnon = document.getElementById('detail-anonim')?.checked;
            const pesan = document.getElementById('detail-pesan')?.value || '';
            const saldo = {{ (int) $wallet->saldo }};
            const sisa = saldo - nominal;
            const fmt = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

            document.getElementById('dc-donor').textContent = isAnon ? 'Hamba Allah' : @json($user->name);
            document.getElementById('dc-nominal').textContent = fmt(nominal);
            document.getElementById('dc-sisa').textContent = sisa >= 0 ? fmt(sisa) : 'Saldo tidak cukup';
            document.getElementById('dc-input-nominal').value = nominal;
            document.getElementById('dc-input-anonim').value = isAnon ? '1' : '0';
            document.getElementById('dc-input-pesan').value = pesan;
            document.getElementById('dc-submit-btn').disabled = sisa < 0;

            const m = document.getElementById('detail-confirm-modal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }
        function closeDetailConfirm() {
            const m = document.getElementById('detail-confirm-modal');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }
    </script>
</x-layouts.dashboard>
