<?php

namespace App\Http\Controllers\WaliSantri;

use App\Http\Controllers\Controller;
use App\Http\Requests\WaliSantri\StoreTopUpRequest;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;

class WalletController extends Controller
{
    public function __construct(private readonly WalletService $walletService) {}

    public function store(StoreTopUpRequest $request): RedirectResponse
    {
        $transaction = $this->walletService->requestTopUp(
            $request->user(),
            (int) $request->validated('nominal'),
        );

        return redirect()
            ->route('parent.dashboard')
            ->with('success', 'Pengajuan top up sebesar Rp '.number_format($transaction->nominal, 0, ',', '.').' berhasil dikirim dan menunggu persetujuan admin.');
    }
}
