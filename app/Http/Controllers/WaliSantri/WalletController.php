<?php

namespace App\Http\Controllers\WaliSantri;

use App\Http\Controllers\Controller;
use App\Http\Requests\WaliSantri\StoreTopUpRequest;
use App\Models\TagihanSpp;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class WalletController extends Controller
{
    public function __construct(private readonly WalletService $walletService) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $wallet = $user->wallet()->firstOrCreate([]);

        $topUps = $wallet->transactions()
            ->where('jenis', 'topup')
            ->latest()
            ->limit(20)
            ->get();

        $tagihans = TagihanSpp::query()
            ->whereHas('santri', fn ($query) => $query->where('user_id', $user->id))
            ->with('santri')
            ->orderByDesc('bulan_tahun')
            ->latest()
            ->get();

        return view('wali-santri.ewallet', [
            'user' => $user,
            'wallet' => $wallet,
            'topUps' => $topUps,
            'tagihans' => $tagihans,
            'servicesLocked' => $user->hasPendingSantriVerification(),
        ]);
    }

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

        return back()
            ->with('success', 'Pengajuan top up sebesar Rp '.number_format($transaction->nominal, 0, ',', '.').' berhasil dikirim dan menunggu persetujuan admin.');
    }
}
