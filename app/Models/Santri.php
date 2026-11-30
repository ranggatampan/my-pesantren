<?php

namespace App\Models;

use App\Enums\JenisKelamin;
use App\Enums\PendaftaranStatus;
use Database\Factories\SantriFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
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
])]
class Santri extends Model
{
    /** @use HasFactory<SantriFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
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
}
