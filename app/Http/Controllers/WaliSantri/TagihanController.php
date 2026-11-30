<?php

namespace App\Http\Controllers\WaliSantri;

use App\Http\Controllers\Controller;
use App\Models\TagihanSpp;
use App\Services\SppPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TagihanController extends Controller
{
    public function __construct(private readonly SppPaymentService $sppPaymentService) {}

    public function pay(Request $request, TagihanSpp $tagihan): RedirectResponse
    {
        Gate::authorize('pay', $tagihan);

        $transaction = $this->sppPaymentService->pay($request->user(), $tagihan);
        $sisaSaldo = $request->user()->wallet()->value('saldo') ?? 0;

        return redirect()
            ->route('parent.dashboard')
            ->with('success', 'Pembayaran SPP '.$tagihan->periodeLabel().' sebesar Rp '.number_format($transaction->nominal, 0, ',', '.').' berhasil. Sisa saldo: Rp '.number_format($sisaSaldo, 0, ',', '.').'.');
    }
}
