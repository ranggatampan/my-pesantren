<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 120);
            $table->text('deskripsi');
            $table->unsignedBigInteger('target_dana');
            $table->unsignedBigInteger('terkumpul')->default(0);
            $table->date('batas_waktu');
            $table->boolean('is_active')->default(true);
            $table->string('kategori', 40)->default('Donasi');
            $table->string('ikon', 40)->default('heart');
            $table->timestamps();

            $table->index(['is_active', 'batas_waktu']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
