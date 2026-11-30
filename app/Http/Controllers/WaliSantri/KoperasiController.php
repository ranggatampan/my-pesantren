<?php

namespace App\Http\Controllers\WaliSantri;

use App\Http\Controllers\Controller;
use App\Http\Requests\WaliSantri\StoreOrderRequest;
use App\Models\Product;
use App\Services\KoperasiService;
use Illuminate\Http\RedirectResponse;

class KoperasiController extends Controller
{
    public function store(StoreOrderRequest $request, Product $product, KoperasiService $koperasi): RedirectResponse
    {
        $order = $koperasi->checkout($request->user(), $product, $request->integer('jumlah'));

        return redirect()
            ->route('parent.dashboard')
            ->withFragment('koperasi')
            ->with('success', "Pesanan {$order->kodePesanan()} berhasil dibuat. Saldo terpotong Rp ".number_format($order->total_harga, 0, ',', '.').'.');
    }
}
