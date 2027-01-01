<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'campaign_id',
    'judul',
    'deskripsi',
    'nominal_tersalurkan',
    'tanggal_penyaluran',
    'penerima',
    'bukti_foto',
    'created_by',
])]
class CampaignReport extends Model
{
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nominal_tersalurkan' => 'integer',
            'tanggal_penyaluran' => 'date',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function buktiFotoUrl(): ?string
    {
        if (! $this->bukti_foto) {
            return null;
        }

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk->url($this->bukti_foto);
    }

    public function isPdfBukti(): bool
    {
        return $this->bukti_foto !== null
            && str_ends_with(strtolower($this->bukti_foto), '.pdf');
    }
}
