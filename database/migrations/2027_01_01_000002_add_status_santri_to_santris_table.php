<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->string('status_santri', 20)->default('aktif')->after('status_pendaftaran');
            $table->date('tanggal_nonaktif')->nullable()->after('status_santri');
        });
    }

    public function down(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->dropColumn(['status_santri', 'tanggal_nonaktif']);
        });
    }
};
