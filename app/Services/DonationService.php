<?php

namespace App\Services;

use App\Enums\JenisTransaksi;
use App\Enums\StatusDonasi;
use App\Enums\StatusTransaksi;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DonationService
{
    public function donate(User $wali, Campaign $campaign, int $nominal): Donation
    {
        return DB::transaction(function () use ($wali, $campaign, $nominal) {
            $lockedCampaign = Campaign::query()->lockForUpdate()->findOrFail($campaign->getKey());

            if (! $lockedCampaign->isOpen()) {
                throw ValidationException::withMessages([
                    'campaign' => 'Campaign donasi sudah ditutup atau telah berakhir.',
                ]);
            }

            $wali->wallet()->firstOrCreate([]);
            $wallet = Wallet::query()
                ->where('user_id', $wali->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($wallet->saldo < $nominal) {
                throw ValidationException::withMessages([
                    'saldo' => 'Saldo E-Wallet tidak mencukupi untuk donasi ini.',
                ]);
            }

            $wallet->decrement('saldo', $nominal);
            $lockedCampaign->increment('terkumpul', $nominal);

            $donation = $lockedCampaign->donations()->create([
                'user_id' => $wali->getKey(),
                'nominal' => $nominal,
                'status' => StatusDonasi::Success,
            ]);

            $wallet->transactions()->create([
                'donation_id' => $donation->getKey(),
                'jenis' => JenisTransaksi::Donasi,
                'nominal' => $nominal,
                'status' => StatusTransaksi::Success,
                'keterangan' => "Donasi {$lockedCampaign->judul}",
            ]);

            return $donation;
        });
    }
}
