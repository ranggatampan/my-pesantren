<?php

namespace App\Http\Controllers\WaliSantri;

use App\Enums\StatusDonasi;
use App\Http\Controllers\Controller;
use App\Http\Requests\WaliSantri\StoreDonationRequest;
use App\Models\Campaign;
use App\Models\CampaignReport;
use App\Services\DonationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function index(Request $request): View
    {
        $user =$request->user();
        $wallet =$user->wallet()->firstOrCreate([]);

        $campaigns = Campaign::query()
            ->aktif()
            ->with([
                'reports' => fn ($query) => $query->orderByDesc('tanggal_penyaluran')->orderByDesc('id'),
            ])
            ->withCount([
                'donations as donors_count' => fn ($query) => $query->where('status', StatusDonasi::Terverifikasi->value),
                'reports',
            ])
            ->withSum('reports as disbursed_sum', 'nominal_tersalurkan')
            ->latest()
            ->get();


        $latestReports = CampaignReport::query()
            ->with('campaign:id,judul')
            ->orderByDesc('tanggal_penyaluran')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        return view('wali-santri.donasi', [
            'user' => $user,
            'wallet' => $wallet,
            'campaigns' => $campaigns,
            'latestReports' => $latestReports,
            'totalTersalurkan' => (int) CampaignReport::query()->sum('nominal_tersalurkan'),
            'servicesLocked' => $user->hasPendingSantriVerification(),
        ]);
    }

    public function show(Request $request, Campaign$campaign): View
    {
        $user =$request->user();
        $wallet =$user->wallet()->firstOrCreate([]);

        $campaign->load([
            'reports' => fn ($query) =>$query->orderByDesc('tanggal_penyaluran')->orderByDesc('id'),
        ])->loadCount([
            'donations as donors_count' => fn ($query) =>$query->where('status', StatusDonasi::Terverifikasi->value),
        ])->loadSum('reports as disbursed_sum', 'nominal_tersalurkan');

        $recentDonors =$campaign->donations()
            ->with('user:id,name')
            ->where('status', StatusDonasi::Terverifikasi->value)
            ->latest()
            ->limit(12)
            ->get();

        $shortage = max(0, (int) $campaign->target_dana - (int)$campaign->terkumpul);

        return view('wali-santri.donasi-detail', [
            'user' => $user,
            'wallet' => $wallet,
            'campaign' => $campaign,
            'recentDonors' => $recentDonors,
            'shortage' => $shortage,
            'servicesLocked' => $user->hasPendingSantriVerification(),
        ]);
    }

    public function store(StoreDonationRequest $request, Campaign $campaign, DonationService $donations): RedirectResponse
    {
        $donation = $donations->donate(
            $request->user(),
            $campaign,
            $request->integer('nominal'),
            $request->boolean('is_anonim'),
            $request->input('pesan'),
        );

        return back()
            ->with('success', 'Donasi Rp '.number_format($donation->nominal, 0, ',', '.')." untuk \"{$campaign->judul}\" berhasil disalurkan. Jazakumullah khairan.");
    }
}
