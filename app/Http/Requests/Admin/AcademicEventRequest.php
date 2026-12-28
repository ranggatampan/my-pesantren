<?php

namespace App\Http\Requests\Admin;

use App\Models\AcademicEvent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AcademicEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:120'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'kategori' => ['required', 'string', Rule::in(AcademicEvent::KATEGORI)],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'string', Rule::in(AcademicEvent::SEMESTER)],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'is_public' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul agenda wajib diisi.',
            'kategori.in' => 'Kategori agenda tidak valid.',
            'semester.in' => 'Semester harus Ganjil atau Genap.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ];
    }
}
