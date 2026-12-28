<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AcademicCalendarSettingRequest extends FormRequest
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
            'label_periode' => ['required', 'string', 'max:100'],
            'file_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'hapus_pdf' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'label_periode.required' => 'Label periode akademik wajib diisi.',
            'file_pdf.mimes' => 'File kalender akademik harus berformat PDF.',
            'file_pdf.max' => 'Ukuran file PDF maksimal 5 MB.',
        ];
    }
}
