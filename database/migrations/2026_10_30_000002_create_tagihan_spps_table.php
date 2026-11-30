<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan_spps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained()->cascadeOnDelete();
            $table->char('bulan_tahun', 7);
            $table->unsignedBigInteger('nominal');
            $table->enum('status', ['belum_dibayar', 'lunas'])
                ->default('belum_dibayar')
                ->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->unique(['santri_id', 'bulan_tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan_spps');
    }
};
