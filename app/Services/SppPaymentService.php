<?php

namespace App\Services;

use App\Enums\JenisTransaksi;
use App\Enums\PendaftaranStatus;
use App\Enums\StatusTagihan;
use App\Enums\StatusTransaksi;
use App\Models\Santri;
use App\Models\TagihanSpp;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SppPaymentService
{
    public function generateBill(Santri $santri, string $bulanTahun, int $nominal): TagihanSpp
    {
        if ($santri->status_pendaftaran !== PendaftaranStatus::Diterima) {
            throw ValidationException::withMessages([
                'santri_id' => 'Tagihan hanya dapat diterbitkan untuk santri yang sudah diterima.',
            ]);
        }

        try {
            return $santri->tagihanSpps()->create([
                'bulan_tahun' => $bulanTahun,
                'nominal' => $nominal,
                'status' => StatusTagihan::BelumDibayar,
            ]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'bulan_tahun' => 'Tagihan untuk periode ini sudah diterbitkan.',
            ]);
        }
    }

    public function pay(User $wali, TagihanSpp $tagihan): Transaction
    {
        return DB::transaction(function () use ($wali, $tagihan) {
            $locked = TagihanSpp::query()->lockForUpdate()->findOrFail($tagihan->getKey());

            if ($locked->isLunas()) {
                throw ValidationException::withMessages([
                    'tagihan' => 'Tagihan ini sudah lunas.',
                ]);
            }

            $wali->wallet()->firstOrCreate([]);
            $wallet = Wallet::query()->where('user_id', $wali->getKey())->lockForUpdate()->firstOrFail();

            if ($wallet->saldo < $locked->nominal) {
                throw ValidationException::withMessages([
                    'saldo' => 'Saldo tidak mencukupi untuk membayar tagihan ini.',
                ]);
            }

            $locked->loadMissing('santri');

            $wallet->decrement('saldo', $locked->nominal);
            $locked->update([
                'status' => StatusTagihan::Lunas,
                'paid_at' => now(),
            ]);

            return $wallet->transactions()->create([
                'tagihan_spp_id' => $locked->getKey(),
                'jenis' => JenisTransaksi::BayarSpp,
                'nominal' => $locked->nominal,
                'status' => StatusTransaksi::Success,
                'keterangan' => "Pembayaran SPP {$locked->periodeLabel()} - {$locked->santri->nama_lengkap}",
            ]);
        });
    }
}
