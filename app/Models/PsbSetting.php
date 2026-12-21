<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'is_open',
    'total_santri_pondok',
    'judul_utama',
    'subjudul',
    'steps',
    'requirements',
    'jadwal_judul',
    'gelombang',
    'periode',
    'kuota',
    'tanggal_tes',
    'catatan_kaki',
])]
class PsbSetting extends Model
{
    public const STEP_ICONS = [
        'book-open' => 'Buku Terbuka',
        'shield-check' => 'Perisai Verifikasi',
        'users' => 'Pengguna / Seleksi',
        'check' => 'Centang Selesai',
        'clock' => 'Jam / Durasi',
        'calendar' => 'Kalender',
        'graduation-cap' => 'Pendidikan',
        'sparkles' => 'Bintang',
        'file-text' => 'Dokumen',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
            'total_santri_pondok' => 'integer',
            'steps' => 'array',
            'requirements' => 'array',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'is_open' => true,
            'total_santri_pondok' => 1250,
            'judul_utama' => 'Bergabung menjadi keluarga Al-Hikmah.',
            'subjudul' => 'Pendaftaran gelombang 1 telah dibuka. Ikuti empat langkah berikut, siapkan dokumen yang diperlukan, dan tim PSB akan mendampingi Anda sampai selesai.',
            'steps' => [
                ['title' => 'Pendaftaran Online', 'description' => 'Isi formulir pendaftaran dan unggah berkas persyaratan melalui portal PSB.', 'meta' => '±10 menit', 'icon' => 'book-open'],
                ['title' => 'Verifikasi Berkas', 'description' => 'Panitia memeriksa kelengkapan dan keabsahan dokumen calon santri.', 'meta' => '1–2 hari kerja', 'icon' => 'shield-check'],
                ['title' => 'Tes Seleksi', 'description' => 'Tes baca Al-Qur\'an, wawancara, dan potensi akademik bersama pembina.', 'meta' => '±90 menit', 'icon' => 'users'],
                ['title' => 'Daftar Ulang', 'description' => 'Pelunasan administrasi, pengambilan seragam, dan orientasi santri baru.', 'meta' => '2 hari', 'icon' => 'check'],
            ],
            'requirements' => [
                'Fotokopi Kartu Keluarga',
                'Akta Kelahiran',
                'Ijazah / Surat Keterangan Lulus',
                'Pas foto 3×4 (4 lembar)',
                'KTP orang tua / wali',
                'Surat keterangan sehat',
            ],
            'jadwal_judul' => 'Jadwal gelombang 1',
            'gelombang' => '1 (satu)',
            'periode' => '1 November – 31 Desember 2026',
            'kuota' => '120 santri',
            'tanggal_tes' => '10 Januari 2027',
            'catatan_kaki' => 'Gelombang 2 dibuka hanya apabila kuota gelombang 1 belum terpenuhi.',
        ];
    }

    public static function current(): self
    {
        return self::query()->first() ?? new self(self::defaults());
    }

    public static function forUpdate(): self
    {
        return self::query()->firstOrCreate([], self::defaults());
    }

    /**
     * @return array<int, array{label: string, value: string}>
     */
    public function scheduleRows(): array
    {
        return [
            ['label' => 'Gelombang', 'value' => $this->gelombang],
            ['label' => 'Periode', 'value' => $this->periode],
            ['label' => 'Kuota', 'value' => $this->kuota],
            ['label' => 'Tes seleksi', 'value' => $this->tanggal_tes],
        ];
    }

    public function heroGelombangLabel(): string
    {
        $cleaned = trim((string) preg_replace('/^jadwal\s+/i', '', $this->jadwal_judul));

        return $cleaned !== '' ? ucfirst($cleaned) : 'Gelombang '.$this->gelombang;
    }
}
