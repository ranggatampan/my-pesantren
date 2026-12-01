<?php

namespace App\Http\Controllers;

use App\Http\Requests\Landing\StorePublicDonationRequest;
use App\Models\Campaign;
use App\Services\DonationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class LandingDonationController extends Controller
{
    public function store(StorePublicDonationRequest $request, DonationService $donations): RedirectResponse
    {
        $validated = $request->validated();
        $campaign = Campaign::query()->findOrFail($validated['campaign_id']);

        $buktiTransfer = $request->file('bukti_transfer')->store('donasi/bukti', 'public');

        try {
            $donation = $donations->recordPublicDonation($campaign, [
                'nama_donatur' => $request->boolean('sembunyikan_nama') ? 'Hamba Allah' : $validated['nama_donatur'],
                'no_hp_donatur' => $validated['no_hp_donatur'] ?? null,
                'nominal' => (int) $validated['nominal'],
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'pesan' => $validated['pesan'] ?? null,
            ], $buktiTransfer);
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($buktiTransfer);

            throw $exception;
        }

        return redirect()
            ->to(route('landing').'#donasi')
            ->with('success', 'Terima kasih, donasi sebesar Rp '.number_format($donation->nominal, 0, ',', '.')." untuk \"{$campaign->judul}\" diterima dan menunggu verifikasi admin.");
    }
}
