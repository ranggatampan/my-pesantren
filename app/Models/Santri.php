<?php

namespace App\Models;

use App\Enums\JenisKelamin;
use App\Enums\PendaftaranStatus;
use Database\Factories\SantriFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'nama_lengkap',
    'nisn',
    'jenis_kelamin',
    'tanggal_lahir',
    'no_hp',
    'alamat',
    'tempat_lahir',
    'asal_sekolah',
    'jenjang_tujuan',
    'pas_foto',
    'kartu_keluarga',
    'akta_kelahiran',
    'status_pendaftaran',
    'status_santri',
    'tanggal_nonaktif',
])]
class Santri extends Model
{
    /** @use HasFactory<SantriFactory> */
    use HasFactory;

    public const STATUS_SANTRI_LIST = [
        'aktif' => 'Aktif',
        'lulus' => 'Lulus',
        'keluar' => 'Keluar',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tanggal_nonaktif' => 'date',
            'jenis_kelamin' => JenisKelamin::class,
            'status_pendaftaran' => PendaftaranStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tagihanSpps(): HasMany
    {
        return $this->hasMany(TagihanSpp::class);
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query
            ->where('status_pendaftaran', PendaftaranStatus::Diterima)
            ->where('status_santri', 'aktif');
    }

    public function statusSantriLabel(): string
    {
        return self::STATUS_SANTRI_LIST[$this->status_santri] ?? 'Aktif';
    }
}
