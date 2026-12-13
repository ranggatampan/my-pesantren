<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->string('tipe_pembeli', 30)->default('wali_santri')->after('user_id');
            $table->string('nama_pemesan', 120)->nullable()->after('tipe_pembeli');
            $table->string('no_hp_pemesan', 25)->nullable()->after('nama_pemesan');
            $table->foreignId('santri_id')->nullable()->after('no_hp_pemesan')->constrained('santris')->nullOnDelete();
            $table->string('nama_santri_tujuan', 150)->nullable()->after('santri_id');
            $table->string('metode_pengambilan', 30)->default('ambil_pondok')->after('nama_santri_tujuan');
            $table->text('alamat_pengiriman')->nullable()->after('metode_pengambilan');
            $table->decimal('latitude', 10, 7)->nullable()->after('alamat_pengiriman');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->decimal('jarak_km', 8, 2)->nullable()->after('longitude');
            $table->unsignedBigInteger('subtotal')->default(0)->after('jarak_km');
            $table->unsignedBigInteger('ongkir')->default(0)->after('subtotal');
            $table->string('promo_ongkir_label', 120)->nullable()->after('ongkir');
            $table->string('metode_pembayaran', 50)->default('E-Wallet')->after('total_harga');
            $table->string('bukti_pembayaran', 255)->nullable()->after('metode_pembayaran');
            $table->boolean('stok_dikurangi')->default(true)->after('bukti_pembayaran');
        });

        DB::table('orders')->where('subtotal', 0)->update([
            'subtotal' => DB::raw('total_harga'),
        ]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('santri_id');
            $table->dropColumn([
                'tipe_pembeli',
                'nama_pemesan',
                'no_hp_pemesan',
                'nama_santri_tujuan',
                'metode_pengambilan',
                'alamat_pengiriman',
                'latitude',
                'longitude',
                'jarak_km',
                'subtotal',
                'ongkir',
                'promo_ongkir_label',
                'metode_pembayaran',
                'bukti_pembayaran',
                'stok_dikurangi',
            ]);
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });
    }
};
