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
    /**
     * @param  array{nama_donatur: string, no_hp_donatur?: ?string, nominal: int, metode_pembayaran: string, pesan?: ?string}  $data
     */
    public function recordPublicDonation(Campaign $campaign, array $data, ?string $buktiTransfer = null): Donation
    {
        return DB::transaction(function () use ($campaign, $data, $buktiTransfer) {
            $lockedCampaign = Campaign::query()->lockForUpdate()->findOrFail($campaign->getKey());

            if (! $lockedCampaign->isOpen()) {
                throw ValidationException::withMessages([
                    'campaign_id' => 'Campaign donasi sudah ditutup atau telah berakhir.',
                ]);
            }

            return $lockedCampaign->donations()->create([
                'user_id' => null,
                'nama_donatur' => $data['nama_donatur'],
                'no_hp_donatur' => $data['no_hp_donatur'] ?? null,
                'nominal' => $data['nominal'],
                'metode_pembayaran' => $data['metode_pembayaran'],
                'bukti_transfer' => $buktiTransfer,
                'pesan' => $data['pesan'] ?? null,
                'status' => StatusDonasi::Pending,
            ]);
        });
    }

    public function verifyPublicDonation(Donation $donation): void
    {
        DB::transaction(function () use ($donation) {
            $locked = Donation::query()->lockForUpdate()->findOrFail($donation->getKey());

            $this->ensurePendingDonation($locked);

            $campaign = Campaign::query()->lockForUpdate()->findOrFail($locked->campaign_id);
            $campaign->increment('terkumpul', $locked->nominal);

            $locked->update(['status' => StatusDonasi::Terverifikasi]);
        });
    }

    public function rejectPublicDonation(Donation $donation): void
    {
        DB::transaction(function () use ($donation) {
            $locked = Donation::query()->lockForUpdate()->findOrFail($donation->getKey());

            $this->ensurePendingDonation($locked);

            $locked->update(['status' => StatusDonasi::Ditolak]);
        });
    }

    private function ensurePendingDonation(Donation $donation): void
    {
        if ($donation->status !== StatusDonasi::Pending) {
            throw ValidationException::withMessages([
                'donasi' => 'Donasi ini sudah diverifikasi sebelumnya.',
            ]);
        }
    }

    public function donate(User $wali, Campaign $campaign, int $nominal, bool $isAnonim = false, ?string $pesan = null): Donation
    {
        return DB::transaction(function () use ($wali, $campaign, $nominal, $isAnonim, $pesan) {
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
                'nama_donatur' => $isAnonim ? 'Hamba Allah' : $wali->name,
                'nominal' => $nominal,
                'pesan' => $pesan ? trim($pesan) : null,
                'status' => StatusDonasi::Terverifikasi,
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
