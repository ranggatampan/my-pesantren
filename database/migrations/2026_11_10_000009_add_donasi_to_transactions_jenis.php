<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite (test env) enforces enum values via CHECK constraint, so the
        // value set is extended in the original create migration instead.
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE transactions MODIFY jenis ENUM('topup', 'bayar_spp', 'belanja_koperasi', 'donasi') NOT NULL");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE transactions MODIFY jenis ENUM('topup', 'bayar_spp', 'belanja_koperasi') NOT NULL");
        }
    }
};
