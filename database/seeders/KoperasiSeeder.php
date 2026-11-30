<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class KoperasiSeeder extends Seeder
{
    /**
     * Seed the cooperative catalogue with demo products.
     */
    public function run(): void
    {
        $produk = [
            ['nama_produk' => 'Beras Premium 5 kg', 'deskripsi' => 'Beras pulen kualitas premium untuk kebutuhan dapur pondok.', 'harga' => 72000, 'stok' => 40],
            ['nama_produk' => 'Minyak Goreng 2 L', 'deskripsi' => 'Minyak goreng kemasan pouch 2 liter.', 'harga' => 38000, 'stok' => 30],
            ['nama_produk' => 'Kitab Riyadhus Shalihin', 'deskripsi' => 'Kitab hadits pilihan untuk kajian harian santri.', 'harga' => 85000, 'stok' => 20],
            ['nama_produk' => 'Seragam Santri Putih', 'deskripsi' => 'Seragam resmi santri bahan adem dan nyaman.', 'harga' => 125000, 'stok' => 25],
            ['nama_produk' => 'Madu Hutan 250 ml', 'deskripsi' => 'Madu hutan murni tanpa campuran.', 'harga' => 55000, 'stok' => 15],
            ['nama_produk' => 'Sajadah Turki', 'deskripsi' => 'Sajadah tebal motif Turki, nyaman untuk ibadah.', 'harga' => 95000, 'stok' => 18],
        ];

        foreach ($produk as $item) {
            Product::query()->updateOrCreate(
                ['nama_produk' => $item['nama_produk']],
                $item + ['is_active' => true],
            );
        }
    }
}
