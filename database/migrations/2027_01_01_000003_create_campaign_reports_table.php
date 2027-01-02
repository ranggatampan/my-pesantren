<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaign_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $table->string('judul', 120);
            $table->text('deskripsi');
            $table->unsignedBigInteger('nominal_tersalurkan');
            $table->date('tanggal_penyaluran');
            $table->string('penerima', 120)->nullable();
            $table->string('bukti_foto')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['campaign_id', 'tanggal_penyaluran']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_reports');
    }
};
