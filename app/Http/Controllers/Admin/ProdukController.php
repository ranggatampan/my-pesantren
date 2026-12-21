<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProdukRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;

class ProdukController extends Controller
{
    public function store(ProdukRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $product = Product::query()->create($data);

        return back()->with('success', "Produk \"{$product->nama_produk}\" berhasil ditambahkan.");
    }

    public function update(ProdukRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        $product->update($data);

        return back()->with('success', "Produk \"{$product->nama_produk}\" berhasil diperbarui.");
    }

    public function toggleStatus(Product $product): RedirectResponse
    {
        $product->update([
            'is_active' => ! $product->is_active,
        ]);

        $statusLabel = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Produk \"{$product->nama_produk}\" berhasil {$statusLabel}.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->orderItems()->exists()) {
            $product->update(['is_active' => false]);

            return back()->with('success', "Produk \"{$product->nama_produk}\" memiliki riwayat pesanan sehingga dinonaktifkan.");
        }

        $nama = $product->nama_produk;
        $product->delete();

        return back()->with('success', "Produk \"{$nama}\" dihapus dari katalog.");
    }
}
