<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

#[Fillable(['label_periode', 'file_pdf'])]
class AcademicCalendarSetting extends Model
{
    public static function current(): self
    {
        return static::query()->first() ?? new self([
            'label_periode' => 'Semester Genap 2026/2027',
            'file_pdf' => null,
        ]);
    }

    public function pdfUrl(): ?string
    {
        if (! $this->file_pdf) {
            return null;
        }

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk->url($this->file_pdf);
    }
}
