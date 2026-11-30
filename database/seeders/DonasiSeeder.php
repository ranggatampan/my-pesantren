<?php

namespace Database\Seeders;

use App\Models\Campaign;
use Illuminate\Database\Seeder;

class DonasiSeeder extends Seeder
{
    /**
     * Seed the donation portal with the initial campaigns.
     */
    public function run(): void
    {
        $campaigns = [
            [
                'judul' => 'Renovasi Asrama Putri',
                'deskripsi' => 'Perluasan 12 kamar, perbaikan sanitasi, dan ruang belajar yang layak untuk 96 santriwati.',
                'target_dana' => 250000000,
                'batas_waktu' => now()->addDays(24)->toDateString(),
                'kategori' => 'Infrastruktur',
                'ikon' => 'building',
            ],
            [
                'judul' => 'Beasiswa Santri Yatim',
                'deskripsi' => 'Biaya pendidikan, makan, dan pembinaan satu tahun penuh untuk 40 santri yatim dan dhuafa.',
                'target_dana' => 120000000,
                'batas_waktu' => now()->addDays(11)->toDateString(),
                'kategori' => 'Pendidikan',
                'ikon' => 'graduation-cap',
            ],
        ];

        foreach ($campaigns as $campaign) {
            Campaign::query()->firstOrCreate(['judul' => $campaign['judul']], $campaign);
        }
    }
}
