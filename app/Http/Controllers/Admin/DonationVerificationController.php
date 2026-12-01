<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Services\DonationService;
use Illuminate\Http\RedirectResponse;

class DonationVerificationController extends Controller
{
    public function verify(Donation $donation, DonationService $donations): RedirectResponse
    {
        $donations->verifyPublicDonation($donation);

        return back()->with('success', 'Donasi '.$this->donorLabel($donation).' sebesar Rp '.number_format($donation->nominal, 0, ',', '.').' berhasil diverifikasi.');
    }

    public function reject(Donation $donation, DonationService $donations): RedirectResponse
    {
        $donations->rejectPublicDonation($donation);

        return back()->with('success', 'Donasi '.$this->donorLabel($donation).' ditolak. Dana terkumpul tidak berubah.');
    }

    private function donorLabel(Donation $donation): string
    {
        return $donation->nama_donatur ?: ($donation->user?->name ?? 'donatur');
    }
}
