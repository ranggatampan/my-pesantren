<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->string('no_hp', 20)->nullable()->after('tanggal_lahir');
            $table->text('alamat')->nullable()->after('no_hp');
            $table->string('tempat_lahir', 100)->nullable()->after('alamat');
            $table->string('asal_sekolah', 150)->nullable()->after('tempat_lahir');
            $table->string('jenjang_tujuan', 100)->nullable()->after('asal_sekolah');
            $table->string('pas_foto', 255)->nullable()->after('jenjang_tujuan');
            $table->string('kartu_keluarga', 255)->nullable()->after('pas_foto');
            $table->string('akta_kelahiran', 255)->nullable()->after('kartu_keluarga');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->dropColumn([
                'no_hp',
                'alamat',
                'tempat_lahir',
                'asal_sekolah',
                'jenjang_tujuan',
                'pas_foto',
                'kartu_keluarga',
                'akta_kelahiran',
            ]);
        });
    }
};
