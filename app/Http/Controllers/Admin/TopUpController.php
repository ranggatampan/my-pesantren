<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;

class TopUpController extends Controller
{
    public function __construct(private readonly WalletService $walletService) {}

    public function approve(Transaction $transaction): RedirectResponse
    {
        $this->walletService->approveTopUp($transaction);

        return redirect()
            ->route('admin.keuangan.index')
            ->with('success', 'Top up sebesar Rp '.number_format($transaction->nominal, 0, ',', '.').' disetujui dan saldo wali telah ditambahkan.');
    }

    public function reject(Transaction $transaction): RedirectResponse
    {
        $this->walletService->rejectTopUp($transaction);

        return redirect()
            ->route('admin.keuangan.index')
            ->with('success', 'Pengajuan top up sebesar Rp '.number_format($transaction->nominal, 0, ',', '.').' ditolak.');
    }
}
