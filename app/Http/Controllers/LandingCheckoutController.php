<?php

namespace App\Http\Controllers;

use App\Http\Requests\Landing\StoreLandingCheckoutRequest;
use App\Models\Order;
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

        $order->loadMissing('items.product');

        $adminPhone = Order::normalizePhone(config('pesantren.phone_link') ?? config('pesantren.phone'));
        $waText = rawurlencode(
            "Assalamu'alaikum Admin Kopontren ".config('pesantren.short_name').",\n"
            ."Saya baru saja membuat pesanan *{$order->kodePesanan()}* atas nama *{$order->pemesanLabel()}* "
            .'sebesar Rp '.number_format($order->total_harga, 0, ',', '.').'. Mohon dibantu verifikasinya. Terima kasih.',
        );

        $receipt = [
            'kode_invoice' => $order->kodePesanan(),
            'nama_pemesan' => $order->pemesanLabel(),
            'no_hp_pemesan' => $order->no_hp_pemesan,
            'tipe_pembeli_label' => $order->tipePembeliLabel(),
            'pengambilan_label' => $order->pengambilanLabel(),
            'nama_santri_tujuan' => $order->nama_santri_tujuan,
            'metode_pembayaran' => $order->metode_pembayaran,
            'subtotal' => $order->subtotal,
            'ongkir' => $order->ongkir,
            'total_harga' => $order->total_harga,
            'status_label' => $order->shippingStatusLabel(),
            'items' => $order->items->map(fn ($item): array => [
                'nama' => $item->product?->nama_produk ?? 'Produk',
                'jumlah' => $item->jumlah,
                'subtotal' => $item->subtotal,
            ])->all(),
            'whatsapp_admin_url' => $adminPhone ? "https://wa.me/{$adminPhone}?text={$waText}" : null,
        ];

        $message = $order->metode_pembayaran === 'E-Wallet'
            ? "Pesanan {$order->kodePesanan()} berhasil dibuat. Total Rp ".number_format($order->total_harga, 0, ',', '.').' terpotong dari saldo E-Wallet.'
            : "Pesanan {$order->kodePesanan()} sebesar Rp ".number_format($order->total_harga, 0, ',', '.').' berhasil dikirim dan menunggu verifikasi admin.';

        return redirect()
            ->to(route('landing').'#kopontren')
            ->with('checkout_success', true)
            ->with('kopontren_receipt', $receipt)
            ->with('success', $message);
    }
}
