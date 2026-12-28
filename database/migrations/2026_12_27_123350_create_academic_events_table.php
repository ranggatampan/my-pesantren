<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_events', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 120);
            $table->text('deskripsi')->nullable();
            $table->string('kategori', 40)->default('Akademik');
            $table->string('tahun_ajaran', 20)->default('2026/2027');
            $table->string('semester', 20)->default('Genap');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->boolean('is_public')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_events');
    }
};
