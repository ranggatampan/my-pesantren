<?php

namespace App\Http\Requests\WaliSantri;

use Illuminate\Foundation\Http\FormRequest;

class StoreDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isWaliSantri() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nominal' => ['required', 'integer', 'min:10000', 'max:100000000'],
            'is_anonim' => ['nullable', 'boolean'],
            'pesan' => ['nullable', 'string', 'max:500'],
        ];
    }


    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nominal.required' => 'Nominal donasi wajib diisi.',
            'nominal.integer' => 'Nominal donasi harus berupa angka.',
            'nominal.min' => 'Nominal donasi minimal Rp 10.000.',
            'nominal.max' => 'Nominal donasi maksimal Rp 100.000.000.',
        ];
    }
}
