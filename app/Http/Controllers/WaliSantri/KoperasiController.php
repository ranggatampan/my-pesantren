<?php

namespace App\Http\Controllers\WaliSantri;

use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Http\Requests\WaliSantri\StoreOrderRequest;
use App\Models\Product;
use App\Services\KoperasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KoperasiController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $wallet = $user->wallet()->firstOrCreate([]);

        $products = Product::query()
            ->tersedia()
            ->orderBy('nama_produk')
            ->get();

        $orders = $user->orders()
            ->with('items.product')
            ->latest()
            ->limit(15)
            ->get();

        $activeOrdersCount = $user->orders()
            ->whereIn('status', [StatusPesanan::Pending->value, StatusPesanan::Diproses->value])
            ->count();

        return view('wali-santri.traktir-santri', [
            'user' => $user,
            'wallet' => $wallet,
            'products' => $products,
            'orders' => $orders,
            'activeOrdersCount' => $activeOrdersCount,
            'servicesLocked' => $user->hasPendingSantriVerification(),
        ]);
    }

    public function store(StoreOrderRequest $request, Product $product, KoperasiService $koperasi): RedirectResponse
    {
        $order = $koperasi->checkout($request->user(), $product, $request->integer('jumlah'));

        return back()
            ->with('success', "Pesanan {$order->kodePesanan()} berhasil dibuat. Saldo terpotong Rp ".number_format($order->total_harga, 0, ',', '.').'.');
    }
    public function checkoutCart(Request $request, KoperasiService $koperasi): RedirectResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ], [
            'items.required' => 'Keranjang belanja masih kosong.',
            'items.min' => 'Keranjang belanja masih kosong.',
        ]);

        $order = $koperasi->checkoutFromLanding(
            $validated['items'],
            [
                'tipe_pembeli' => 'wali_santri',
                'nama_pemesan' => $request->user()->name,
                'metode_pengambilan' => 'ambil_pondok',
                'metode_pembayaran' => 'E-Wallet',
            ],
            $request->user(),
        );

        return back()
            ->with('clear_cart', true)
            ->with('success', "Pesanan gabungan {$order->kodePesanan()} berhasil dibuat! Saldo terpotong Rp ".number_format($order->total_harga, 0, ',', '.').'.');
    }

}
