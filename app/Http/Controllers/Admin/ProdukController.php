<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProdukRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProdukController extends Controller
{
    public function store(ProdukRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['gambar', 'hapus_gambar']);
        $data['is_active'] = $request->boolean('is_active', true);

        $newImagePath = null;

        if ($request->hasFile('gambar')) {
            $newImagePath = $request->file('gambar')->store('koperasi/produk', 'public');
            $data['gambar'] = $newImagePath;
        }

        try {
            $product = Product::query()->create($data);
        } catch (Throwable $e) {
            if ($newImagePath !== null) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $e;
        }

        return back()->with('success', "Produk \"{$product->nama_produk}\" berhasil ditambahkan.");
    }

    public function update(ProdukRequest $request, Product $product): RedirectResponse
    {
        $data = $request->safe()->except(['gambar', 'hapus_gambar']);

        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        $oldImagePath = $product->gambar;
        $newImagePath = null;
        $shouldDeleteOldImage = false;

        if ($request->hasFile('gambar')) {
            $newImagePath = $request->file('gambar')->store('koperasi/produk', 'public');
            $data['gambar'] = $newImagePath;
            $shouldDeleteOldImage = $oldImagePath !== null && $oldImagePath !== $newImagePath;
        } elseif ($request->boolean('hapus_gambar')) {
            $data['gambar'] = null;
            $shouldDeleteOldImage = $oldImagePath !== null;
        }

        try {
            $product->update($data);
        } catch (Throwable $e) {
            if ($newImagePath !== null) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $e;
        }

        if ($shouldDeleteOldImage && $oldImagePath !== null) {
            Storage::disk('public')->delete($oldImagePath);
        }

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
        $imagePath = $product->gambar;
        $product->delete();

        if ($imagePath !== null) {
            Storage::disk('public')->delete($imagePath);
        }

        return back()->with('success', "Produk \"{$nama}\" dihapus dari katalog.");
    }
}
