<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('status_pengiriman', 40)->nullable()->after('status');
            $table->text('catatan_admin')->nullable()->after('status_pengiriman');
            $table->json('riwayat_status')->nullable()->after('catatan_admin');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'status_pengiriman',
                'catatan_admin',
                'riwayat_status',
            ]);
        });
    }
};
