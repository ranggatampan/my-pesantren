<?php

namespace App\Http\Controllers\WaliSantri;

use App\Http\Controllers\Controller;
use App\Http\Requests\WaliSantri\StoreTopUpRequest;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class WalletController extends Controller
{
    public function __construct(private readonly WalletService $walletService) {}

    public function store(StoreTopUpRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $buktiTransfer = $request->file('bukti_transfer')->store('topup/bukti', 'public');

        try {
            $transaction = $this->walletService->requestTopUp(
                $request->user(),
                (int) $validated['nominal'],
                $validated['metode_pembayaran'],
                $buktiTransfer,
            );
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($buktiTransfer);

            throw $exception;
        }

        return redirect()
            ->route('parent.dashboard')
            ->with('success', 'Pengajuan top up sebesar Rp '.number_format($transaction->nominal, 0, ',', '.').' berhasil dikirim dan menunggu persetujuan admin.');
    }
}
