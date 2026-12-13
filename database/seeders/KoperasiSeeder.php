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
            ['nama_produk' => 'Kopi Arabika Santri', 'kategori' => 'Olahan Kopi', 'deskripsi' => 'Single origin dari kebun pesantren, disangrai medium untuk rasa cokelat dan jeruk yang seimbang.', 'harga' => 45000, 'satuan' => '250 gram', 'ikon' => 'coffee', 'badge' => 'Best Seller', 'stok' => 25],
            ['nama_produk' => 'Madu Hutan Asli', 'kategori' => 'Hasil Bumi', 'deskripsi' => 'Madu murni dari peternak binaan pesantren, tanpa campuran gula dan tanpa pemanasan.', 'harga' => 85000, 'satuan' => '500 ml', 'ikon' => 'droplet', 'badge' => 'Stok Terbatas', 'stok' => 15],
            ['nama_produk' => 'Beras Organik Premium', 'kategori' => 'Sembako', 'deskripsi' => 'Beras pandan wangi dari sawah organik mitra pesantren, pulen dan beraroma alami.', 'harga' => 78000, 'satuan' => '5 kg', 'ikon' => 'wheat', 'badge' => 'Baru', 'stok' => 30],
            ['nama_produk' => 'Batik Tulis Pesantren', 'kategori' => 'Kriya Santri', 'deskripsi' => 'Batik tulis motif khas pesantren karya santri, pewarna alami, dan dikerjakan secara handmade.', 'harga' => 185000, 'satuan' => 'per pcs', 'ikon' => 'palette', 'badge' => 'Handmade', 'stok' => 10],
            ['nama_produk' => 'Beras Premium 5 kg', 'kategori' => 'Sembako', 'deskripsi' => 'Beras pulen kualitas premium untuk kebutuhan dapur pondok.', 'harga' => 72000, 'satuan' => '5 kg', 'ikon' => 'wheat', 'badge' => null, 'stok' => 40],
            ['nama_produk' => 'Minyak Goreng 2 L', 'kategori' => 'Sembako', 'deskripsi' => 'Minyak goreng kemasan pouch 2 liter.', 'harga' => 38000, 'satuan' => '2 liter', 'ikon' => 'droplet', 'badge' => null, 'stok' => 30],
            ['nama_produk' => 'Kitab Riyadhus Shalihin', 'kategori' => 'Kitab & Buku', 'deskripsi' => 'Kitab hadits pilihan untuk kajian harian santri.', 'harga' => 85000, 'satuan' => 'eksemplar', 'ikon' => 'book-open', 'badge' => null, 'stok' => 20],
            ['nama_produk' => 'Seragam Santri Putih', 'kategori' => 'Perlengkapan', 'deskripsi' => 'Seragam resmi santri bahan adem dan nyaman.', 'harga' => 125000, 'satuan' => 'pcs', 'ikon' => 'shopping-bag', 'badge' => null, 'stok' => 25],
            ['nama_produk' => 'Madu Hutan 250 ml', 'kategori' => 'Hasil Bumi', 'deskripsi' => 'Madu hutan murni tanpa campuran.', 'harga' => 55000, 'satuan' => '250 ml', 'ikon' => 'droplet', 'badge' => null, 'stok' => 15],
            ['nama_produk' => 'Sajadah Turki', 'kategori' => 'Perlengkapan', 'deskripsi' => 'Sajadah tebal motif Turki, nyaman untuk ibadah.', 'harga' => 95000, 'satuan' => 'pcs', 'ikon' => 'sparkles', 'badge' => null, 'stok' => 18],
        ];

        foreach ($produk as $item) {
            Product::query()->updateOrCreate(
                ['nama_produk' => $item['nama_produk']],
                $item + ['is_active' => true],
            );
        }
    }
}
