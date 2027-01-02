<?php

namespace App\Http\Controllers\WaliSantri;

use App\Enums\JenisTransaksi;
use App\Enums\StatusTransaksi;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionHistoryController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $wallet = $user->wallet()->firstOrCreate([]);

        $jenis = (string) $request->query('jenis', 'all');
        $allowedJenis = array_map(fn (JenisTransaksi $case) => $case->value, JenisTransaksi::cases());
        if ($jenis !== 'all' && ! in_array($jenis, $allowedJenis, true)) {
            $jenis = 'all';
        }

        $bulan = (string) $request->query('bulan', 'all');
        if ($bulan !== 'all' && ! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $bulan = 'all';
        }

        $search = trim((string) $request->query('q', ''));

        // Daftar pilihan bulan dari transaksi asli milik wali + bulan berjalan
        $monthKeys = $wallet->transactions()
            ->pluck('created_at')
            ->filter()
            ->map(fn ($dt) => Carbon::parse($dt)->format('Y-m'))
            ->push(now()->format('Y-m'))
            ->unique()
            ->sortDesc()
            ->values();

        $monthOptions = $monthKeys->mapWithKeys(function (string $ym): array {
            $label = Carbon::createFromFormat('Y-m', $ym)
                ->locale('id')
                ->translatedFormat('F Y');

            return [$ym => $label];
        });

        // Query dasar untuk KPI (mengikuti filter bulan, status berhasil saja)
        $kpiQuery = $wallet->transactions()
            ->where('status', StatusTransaksi::Success->value);

        if ($bulan !== 'all') {
            [$year, $month] = explode('-', $bulan);
            $kpiQuery->whereYear('created_at', (int) $year)
                ->whereMonth('created_at', (int) $month);
        }

        $sumTopup = (clone $kpiQuery)->where('jenis', JenisTransaksi::Topup->value)->sum('nominal');
        $sumKoperasi = (clone $kpiQuery)->where('jenis', JenisTransaksi::BelanjaKoperasi->value)->sum('nominal');
        $sumDonasi = (clone $kpiQuery)->where('jenis', JenisTransaksi::Donasi->value)->sum('nominal');
        $sumSpp = (clone $kpiQuery)->where('jenis', JenisTransaksi::BayarSpp->value)->sum('nominal');
        $totalPengeluaran = $sumKoperasi + $sumDonasi + $sumSpp;

        // Query daftar transaksi (mengikuti filter jenis, bulan, dan pencarian)
        $transactionsQuery = $wallet->transactions()->latest('created_at')->latest('id');

        if ($jenis !== 'all') {
            $transactionsQuery->where('jenis', $jenis);
        }

        if ($bulan !== 'all') {
            [$year, $month] = explode('-', $bulan);
            $transactionsQuery->whereYear('created_at', (int) $year)
                ->whereMonth('created_at', (int) $month);
        }

        if ($search !== '') {
            $transactionsQuery->where(function ($query) use ($search): void {
                $query->where('keterangan', 'like', "%{$search}%")
                    ->orWhere('metode_pembayaran', 'like', "%{$search}%");
            });
        }

        $transactions = $transactionsQuery->paginate(10)->withQueryString();

        return view('wali-santri.riwayat-pengeluaran', [
            'wallet' => $wallet,
            'transactions' => $transactions,
            'jenis' => $jenis,
            'bulan' => $bulan,
            'search' => $search,
            'monthOptions' => $monthOptions,
            'sumTopup' => $sumTopup,
            'sumKoperasi' => $sumKoperasi,
            'sumDonasi' => $sumDonasi,
            'sumSpp' => $sumSpp,
            'totalPengeluaran' => $totalPengeluaran,
        ]);
    }
}
