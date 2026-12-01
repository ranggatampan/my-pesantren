<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->string('nama_donatur', 120)->nullable()->after('user_id');
            $table->string('no_hp_donatur', 25)->nullable()->after('nama_donatur');
            $table->string('metode_pembayaran', 50)->nullable()->after('nominal');
            $table->string('bukti_transfer')->nullable()->after('metode_pembayaran');
            $table->string('pesan', 500)->nullable()->after('bukti_transfer');
            $table->string('status', 30)->default('terverifikasi')->change();
        });

        DB::table('donations')->update(['status' => 'terverifikasi']);
    }

    public function down(): void
    {
        DB::table('donations')->whereNull('user_id')->delete();
        DB::table('donations')->where('status', 'terverifikasi')->update(['status' => 'success']);
        DB::table('donations')->where('status', 'ditolak')->update(['status' => 'pending']);

        Schema::table('donations', function (Blueprint $table) {
            $table->enum('status', ['pending', 'success'])->default('pending')->change();
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            $table->dropColumn(['nama_donatur', 'no_hp_donatur', 'metode_pembayaran', 'bukti_transfer', 'pesan']);
        });
    }
};
