<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Models\KoperasiSetting;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KoperasiController extends Controller
{
    public function __invoke(Request $request): View
    {
        $products = Product::query()
            ->withCount('orderItems')
            ->orderByDesc('is_active')
            ->orderBy('nama_produk')
            ->get();

        $editing = $request->filled('edit')
            ? Product::query()->find($request->integer('edit'))
            : null;

        $orders = Order::query()
            ->with(['user', 'santri', 'items.product'])
            ->latest()
            ->limit(50)
            ->get();

        return view('admin.koperasi', [
            'user' => $request->user(),
            'products' => $products,
            'editing' => $editing,
            'orders' => $orders,
            'setting' => KoperasiSetting::current(),
            'promoModes' => KoperasiSetting::PROMO_MODES,
            'summary' => [
                'produkAktif' => $products->where('is_active', true)->count(),
                'pesananMenunggu' => Order::query()->where('status', StatusPesanan::Pending->value)->count(),
                'totalSelesai' => (int) Order::query()->where('status', StatusPesanan::Selesai->value)->sum('total_harga'),
            ],
        ]);
    }
}
