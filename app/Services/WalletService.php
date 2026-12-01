<?php

namespace App\Services;

use App\Enums\JenisTransaksi;
use App\Enums\StatusTransaksi;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WalletService
{
    public function walletFor(User $wali): Wallet
    {
        return $wali->wallet()->firstOrCreate([]);
    }

    public function requestTopUp(User $wali, int $nominal, string $metodePembayaran, ?string $buktiTransfer = null): Transaction
    {
        return DB::transaction(fn () => $this->walletFor($wali)->transactions()->create([
            'jenis' => JenisTransaksi::Topup,
            'nominal' => $nominal,
            'status' => StatusTransaksi::Pending,
            'keterangan' => 'Pengajuan top up saldo dari wali santri',
            'metode_pembayaran' => $metodePembayaran,
            'bukti_transfer' => $buktiTransfer,
        ]));
    }

    public function approveTopUp(Transaction $transaction): void
    {
        DB::transaction(function () use ($transaction) {
            $locked = Transaction::query()->lockForUpdate()->findOrFail($transaction->getKey());

            $this->ensurePendingTopUp($locked);

            $wallet = Wallet::query()->lockForUpdate()->findOrFail($locked->wallet_id);
            $wallet->increment('saldo', $locked->nominal);

            $locked->update(['status' => StatusTransaksi::Success]);
        });
    }

    public function rejectTopUp(Transaction $transaction): void
    {
        DB::transaction(function () use ($transaction) {
            $locked = Transaction::query()->lockForUpdate()->findOrFail($transaction->getKey());

            $this->ensurePendingTopUp($locked);

            $locked->update(['status' => StatusTransaksi::Failed]);
        });
    }

    private function ensurePendingTopUp(Transaction $transaction): void
    {
        if ($transaction->jenis !== JenisTransaksi::Topup || ! $transaction->isPending()) {
            throw ValidationException::withMessages([
                'topup' => 'Pengajuan top up ini sudah diproses sebelumnya.',
            ]);
        }
    }
}
