<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusDonasi;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CampaignRequest;
use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function __invoke(Request $request): View
    {
        $campaigns = Campaign::query()
            ->with([
                'reports' => fn ($query) => $query->orderByDesc('tanggal_penyaluran')->orderByDesc('id'),
            ])
            ->withCount([
                'donations as donors_count' => fn ($query) => $query->where('status', StatusDonasi::Terverifikasi->value),
                'donations as all_donations_count',
                'reports',
            ])
            ->withSum('reports as disbursed_sum', 'nominal_tersalurkan')
            ->orderByDesc('is_active')
            ->orderBy('batas_waktu')
            ->orderBy('judul')
            ->get();


        $donations = Donation::query()
            ->with(['user', 'campaign'])
            ->latest()
            ->limit(50)
            ->get();

        $pendingDonations = Donation::query()
            ->with('campaign')
            ->where('status', StatusDonasi::Pending->value)
            ->oldest()
            ->get();

        return view('admin.donasi', [
            'user' => $request->user(),
            'campaigns' => $campaigns,
            'donations' => $donations,
            'pendingDonations' => $pendingDonations,
            'ikonOptions' => CampaignRequest::IKON,
            'summary' => [
                'campaignAktif' => $campaigns->filter(fn (Campaign $campaign) => $campaign->isOpen())->count(),
                'campaignTercapai' => $campaigns->filter(fn (Campaign $campaign) => $campaign->isOpen() && $campaign->isTargetReached())->count(),
                'totalTerkumpul' => (int) Campaign::query()->sum('terkumpul'),
                'donasiBerhasil' => Donation::query()->where('status', StatusDonasi::Terverifikasi->value)->count(),
                'menungguVerifikasi' => $pendingDonations->count(),
            ],
        ]);
    }
}
