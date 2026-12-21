<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LandingOrderTrackingController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_invoice' => ['required', 'string', 'max:40'],
            'no_hp_pemesan' => ['required', 'string', 'max:30'],
        ], [
            'kode_invoice.required' => 'Nomor invoice wajib diisi.',
            'no_hp_pemesan.required' => 'Nomor WhatsApp pemesan wajib diisi.',
        ]);

        $orderId = Order::parseInvoiceId($validated['kode_invoice']);
        $inputPhone = Order::normalizePhone($validated['no_hp_pemesan']);

        if (! $orderId || ! $inputPhone) {
            return response()->json([
                'message' => 'Pesanan tidak ditemukan. Pastikan nomor invoice dan nomor WhatsApp sesuai.',
            ], 404);
        }

        $order = Order::query()
            ->with(['items.product', 'santri'])
            ->find($orderId);

        $orderPhone = $order ? Order::normalizePhone($order->no_hp_pemesan) : null;
        $santriPhone = $order ? Order::normalizePhone($order->santri?->no_hp) : null;

        $phoneMatches = $order !== null && (
            ($orderPhone !== null && hash_equals($orderPhone, $inputPhone))
            || ($santriPhone !== null && hash_equals($santriPhone, $inputPhone))
        );

        if (! $phoneMatches) {
            return response()->json([
                'message' => 'Pesanan tidak ditemukan. Pastikan nomor invoice dan nomor WhatsApp sesuai.',
            ], 404);
        }

        return response()->json([
            'kode_invoice' => $order->kodePesanan(),
            'nama_pemesan' => $order->pemesanLabel(),
            'tipe_pembeli_label' => $order->tipePembeliLabel(),
            'metode_pengambilan' => $order->metode_pengambilan,
            'pengambilan_label' => $order->pengambilanLabel(),
            'nama_santri_tujuan' => $order->nama_santri_tujuan,
            'alamat_pengiriman' => $order->alamat_pengiriman,
            'jarak_km' => $order->jarak_km,
            'metode_pembayaran' => $order->metode_pembayaran,
            'subtotal' => $order->subtotal,
            'ongkir' => $order->ongkir,
            'promo_ongkir_label' => $order->promo_ongkir_label,
            'total_harga' => $order->total_harga,
            'status' => $order->status->value,
            'status_pengiriman' => $order->effectiveShippingStatus(),
            'status_label' => $order->shippingStatusLabel(),
            'catatan_admin' => $order->catatan_admin,
            'created_at_formatted' => $order->created_at?->locale('id')->translatedFormat('d M Y, H:i').' WIB',
            'items' => $order->items->map(fn ($item): array => [
                'nama' => $item->product?->nama_produk ?? 'Produk',
                'jumlah' => $item->jumlah,
                'subtotal' => $item->subtotal,
            ])->values()->all(),
            'timeline' => $order->trackingTimeline(),
        ]);
    }
}
