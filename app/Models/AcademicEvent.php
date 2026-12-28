<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['judul', 'deskripsi', 'kategori', 'tahun_ajaran', 'semester', 'tanggal_mulai', 'tanggal_selesai', 'is_public'])]
class AcademicEvent extends Model
{
    use HasFactory;

    public const KATEGORI = [
        'Akademik',
        'Diniyah & Tahfidz',
        'Asrama & Libur',
        'PSB',
    ];

    public const SEMESTER = ['Ganjil', 'Genap'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'is_public' => 'boolean',
        ];
    }

    public function scopePublik(Builder $query): void
    {
        $query->where('is_public', true);
    }

    public function scopeMendatang(Builder $query): void
    {
        $query->whereDate('tanggal_selesai', '>=', now()->toDateString())
            ->orderBy('tanggal_mulai')
            ->orderBy('id');
    }

    public function badgeClasses(): string
    {
        return match ($this->kategori) {
            'Diniyah & Tahfidz' => 'bg-emerald-100 text-emerald-800',
            'Asrama & Libur' => 'bg-sand-100 text-sand-600',
            'PSB' => 'bg-amber-100 text-amber-800',
            default => 'bg-pine-100 text-pine-800',
        };
    }

    public function dotColor(): string
    {
        return match ($this->kategori) {
            'Diniyah & Tahfidz' => '#059669',
            'Asrama & Libur' => '#d97706',
            'PSB' => '#b45309',
            default => '#0b3d2e',
        };
    }

    public function dateLabel(): string
    {
        $mulai = $this->tanggal_mulai->locale('id');
        $selesai = $this->tanggal_selesai->locale('id');

        if ($this->tanggal_mulai->isSameDay($this->tanggal_selesai)) {
            return $mulai->translatedFormat('d M Y');
        }

        if ($this->tanggal_mulai->isSameMonth($this->tanggal_selesai)) {
            return $mulai->translatedFormat('d').'–'.$selesai->translatedFormat('d M Y');
        }

        return $mulai->translatedFormat('d M Y').' – '.$selesai->translatedFormat('d M Y');
    }

    /**
     * @return array<string, mixed>
     */
    public function toCalendarArray(): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'deskripsi' => $this->deskripsi ?? '',
            'kategori' => $this->kategori,
            'tahun_ajaran' => $this->tahun_ajaran,
            'semester' => $this->semester,
            'tanggal_mulai' => $this->tanggal_mulai->format('Y-m-d'),
            'tanggal_selesai' => $this->tanggal_selesai->format('Y-m-d'),
            'date_label' => $this->dateLabel(),
            'is_public' => $this->is_public,
            'dot_color' => $this->dotColor(),
            'badge_classes' => $this->badgeClasses(),
        ];
    }
}
