<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Informasi extends Model
{
    use HasFactory;

    public const KATEGORI_LIST = [
        'Pengumuman',
        'Kegiatan',
        'Akademik',
        'Umum',
    ];

        public const TARGET_LIST = [
        'Wali Santri',
        'Publik',
    ];

    protected $fillable = [
        'user_id',
        'judul',
        'kategori',
        'target_penerima',
        'tanggal_publikasi',
        'foto_path',
        'isi',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_publikasi' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
