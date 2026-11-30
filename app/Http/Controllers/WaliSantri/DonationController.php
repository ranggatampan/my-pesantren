<?php

namespace App\Http\Controllers\WaliSantri;

use App\Http\Controllers\Controller;
use App\Http\Requests\WaliSantri\StoreDonationRequest;
use App\Models\Campaign;
use App\Services\DonationService;
use Illuminate\Http\RedirectResponse;

class DonationController extends Controller
{
    public function store(StoreDonationRequest $request, Campaign $campaign, DonationService $donations): RedirectResponse
    {
        $donation = $donations->donate($request->user(), $campaign, $request->integer('nominal'));

        return redirect()
            ->route('parent.dashboard')
            ->withFragment('donasi')
            ->with('success', 'Donasi Rp '.number_format($donation->nominal, 0, ',', '.')." untuk \"{$campaign->judul}\" berhasil disalurkan. Jazakumullah khairan.");
    }
}
