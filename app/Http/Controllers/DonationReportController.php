<?php

namespace App\Http\Controllers;

use App\Enums\StatusDonasi;
use App\Models\Campaign;
use Illuminate\Contracts\View\View;

class DonationReportController extends Controller
{
    public function __invoke(Campaign $campaign): View
    {
        $campaign->load([
            'reports' => fn ($query) => $query->orderByDesc('tanggal_penyaluran')->orderByDesc('id'),
        ])->loadSum('reports as disbursed_sum', 'nominal_tersalurkan');

        $verifiedDonations = $campaign->donations()
            ->with('user:id,name')
            ->where('status', StatusDonasi::Terverifikasi->value)
            ->latest()
            ->get();

        $totalDisbursed = $campaign->totalDisbursed();
        $remainingBalance = $campaign->remainingBalance();
        $disbursedPercentage = $campaign->terkumpul > 0
            ? (int) min(100, round($totalDisbursed / $campaign->terkumpul * 100))
            : 0;

        return view('donasi-laporan', [
            'pesantren' => config('pesantren'),
            'campaign' => $campaign,
            'reports' => $campaign->reports,
            'verifiedDonations' => $verifiedDonations,
            'totalDisbursed' => $totalDisbursed,
            'remainingBalance' => $remainingBalance,
            'disbursedPercentage' => $disbursedPercentage,
        ]);
    }
}
