<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tagihan_spp_id')
                ->nullable()
                ->constrained('tagihan_spps')
                ->nullOnDelete();
            $table->enum('jenis', ['topup', 'bayar_spp', 'belanja_koperasi', 'donasi']);
            $table->unsignedBigInteger('nominal');
            $table->enum('status', ['pending', 'success', 'failed'])
                ->default('pending');
            $table->string('keterangan')->nullable();
            $table->timestamps();

            $table->index(['status', 'jenis']);
            $table->index(['wallet_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
