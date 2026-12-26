<?php

namespace App\Models;

use Database\Factories\CampaignFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['judul', 'deskripsi', 'target_dana', 'terkumpul', 'batas_waktu', 'is_active', 'kategori', 'ikon'])]
class Campaign extends Model
{
    /** @use HasFactory<CampaignFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'target_dana' => 'integer',
            'terkumpul' => 'integer',
            'batas_waktu' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function scopeAktif(Builder $query): void
    {
        $query->where('is_active', true)
            ->whereDate('batas_waktu', '>=', now()->toDateString());
    }

    public function progressPercentage(): int
    {
        if ($this->target_dana <= 0) {
            return 0;
        }

        return (int) min(100, round($this->terkumpul / $this->target_dana * 100));
    }

    public function daysLeft(): int
    {
        return max(0, (int) now()->startOfDay()->diffInDays($this->batas_waktu->copy()->startOfDay(), false));
    }

    public function isExpired(): bool
    {
        return $this->batas_waktu->toDateString() < now()->toDateString();
    }

    public function isTargetReached(): bool
    {
        return $this->target_dana > 0 && $this->terkumpul >= $this->target_dana;
    }

    public function isOpen(): bool
    {
        return $this->is_active
            && ! $this->isExpired();
    }
}
