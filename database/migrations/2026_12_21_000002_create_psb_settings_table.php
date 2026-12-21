<?php

use App\Models\PsbSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('psb_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_open')->default(true);
            $table->unsignedInteger('total_santri_pondok')->default(1250);
            $table->string('judul_utama', 180);
            $table->text('subjudul');
            $table->json('steps');
            $table->json('requirements');
            $table->string('jadwal_judul', 120);
            $table->string('gelombang', 60);
            $table->string('periode', 120);
            $table->string('kuota', 80);
            $table->string('tanggal_tes', 120);
            $table->text('catatan_kaki');
            $table->timestamps();
        });

        if (! app()->runningUnitTests()) {
            PsbSetting::query()->firstOrCreate([], PsbSetting::defaults());
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('psb_settings');
    }
};
