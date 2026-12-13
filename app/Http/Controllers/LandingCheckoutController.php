<?php

namespace App\Http\Controllers;

use App\Http\Requests\Landing\StoreLandingCheckoutRequest;
use App\Services\KoperasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class LandingCheckoutController extends Controller
{
    public function store(StoreLandingCheckoutRequest $request, KoperasiService $koperasi): RedirectResponse
    {
        $validated = $request->validated();
        $buktiPembayaran = null;

        if ($request->hasFile('bukti_pembayaran')) {
            $buktiPembayaran = $request->file('bukti_pembayaran')->store('koperasi/bukti', 'public');
        }

        try {
            $order = $koperasi->checkoutFromLanding(
                $validated['items'],
                $validated,
                $request->user(),
                $buktiPembayaran,
            );
        } catch (\Throwable $exception) {
            if ($buktiPembayaran) {
                Storage::disk('public')->delete($buktiPembayaran);
            }

            throw $exception;
        }

        $message = $order->metode_pembayaran === 'E-Wallet'
            ? "Pesanan {$order->kodePesanan()} berhasil dibuat. Total Rp ".number_format($order->total_harga, 0, ',', '.').' terpotong dari saldo E-Wallet.'
            : "Pesanan {$order->kodePesanan()} sebesar Rp ".number_format($order->total_harga, 0, ',', '.').' berhasil dikirim dan menunggu verifikasi admin.';

        return redirect()
            ->to(route('landing').'#kopontren')
            ->with('checkout_success', true)
            ->with('success', $message);
    }
}
