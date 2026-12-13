<?php

use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('kategori', 60)->nullable()->after('nama_produk');
            $table->string('satuan', 40)->nullable()->after('harga');
            $table->string('ikon', 40)->nullable()->after('satuan');
            $table->string('badge', 40)->nullable()->after('ikon');
        });

        if (app()->runningUnitTests()) {
            return;
        }

        $catalogProducts = [
            [
                'nama_produk' => 'Kopi Arabika Santri',
                'kategori' => 'Olahan Kopi',
                'deskripsi' => 'Single origin dari kebun pesantren, disangrai medium untuk rasa cokelat dan jeruk yang seimbang.',
                'harga' => 45000,
                'satuan' => '250 gram',
                'ikon' => 'coffee',
                'badge' => 'Best Seller',
                'stok' => 25,
                'is_active' => true,
            ],
            [
                'nama_produk' => 'Madu Hutan Asli',
                'kategori' => 'Hasil Bumi',
                'deskripsi' => 'Madu murni dari peternak binaan pesantren, tanpa campuran gula dan tanpa pemanasan.',
                'harga' => 85000,
                'satuan' => '500 ml',
                'ikon' => 'droplet',
                'badge' => 'Stok Terbatas',
                'stok' => 15,
                'is_active' => true,
            ],
            [
                'nama_produk' => 'Beras Organik Premium',
                'kategori' => 'Sembako',
                'deskripsi' => 'Beras pandan wangi dari sawah organik mitra pesantren, pulen dan beraroma alami.',
                'harga' => 78000,
                'satuan' => '5 kg',
                'ikon' => 'wheat',
                'badge' => 'Baru',
                'stok' => 30,
                'is_active' => true,
            ],
            [
                'nama_produk' => 'Batik Tulis Pesantren',
                'kategori' => 'Kriya Santri',
                'deskripsi' => 'Batik tulis motif khas pesantren karya santri, pewarna alami, dan dikerjakan secara handmade.',
                'harga' => 185000,
                'satuan' => 'per pcs',
                'ikon' => 'palette',
                'badge' => 'Handmade',
                'stok' => 10,
                'is_active' => true,
            ],
        ];

        foreach ($catalogProducts as $item) {
            $product = Product::query()->firstOrCreate(
                ['nama_produk' => $item['nama_produk']],
                $item,
            );

            $missingMetadata = [];

            foreach (['kategori', 'satuan', 'ikon', 'badge'] as $field) {
                if ($product->{$field} === null && isset($item[$field])) {
                    $missingMetadata[$field] = $item[$field];
                }
            }

            if ($missingMetadata !== []) {
                $product->update($missingMetadata);
            }
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'satuan', 'ikon', 'badge']);
        });
    }
};
