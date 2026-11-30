<?php

namespace App\Models;

use App\Enums\StatusTagihan;
use Database\Factories\TagihanSppFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

#[Fillable(['santri_id', 'bulan_tahun', 'nominal', 'status', 'paid_at'])]
class TagihanSpp extends Model
{
    /** @use HasFactory<TagihanSppFactory> */
    use HasFactory;

    protected $table = 'tagihan_spps';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nominal' => 'integer',
            'status' => StatusTagihan::class,
            'paid_at' => 'datetime',
        ];
    }

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function periodeLabel(): string
    {
        return Carbon::createFromFormat('Y-m', $this->bulan_tahun)
            ->locale('id')
            ->translatedFormat('F Y');
    }

    public function isLunas(): bool
    {
        return $this->status === StatusTagihan::Lunas;
    }
}
