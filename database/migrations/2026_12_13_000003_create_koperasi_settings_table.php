<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('koperasi_settings', function (Blueprint $table) {
            $table->id();
            $table->string('promo_mode', 40)->default('normal');
            $table->boolean('promo_aktif')->default(true);
            $table->unsignedBigInteger('tarif_normal')->default(10000);
            $table->decimal('promo_radius_km', 6, 2)->default(3.00);
            $table->unsignedBigInteger('promo_min_belanja')->default(100000);
            $table->unsignedBigInteger('tarif_flat_promo')->default(5000);
            $table->decimal('max_radius_km', 6, 2)->default(15.00);
            $table->decimal('pondok_latitude', 10, 7)->default(-6.9215000);
            $table->decimal('pondok_longitude', 10, 7)->default(106.9270000);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('koperasi_settings');
    }
};
