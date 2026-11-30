<?php

namespace App\Http\Requests\WaliSantri;

use Illuminate\Foundation\Http\FormRequest;

class StoreTopUpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'nominal' => ['required', 'integer', 'min:10000', 'max:10000000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nominal.required' => 'Nominal top up wajib diisi.',
            'nominal.integer' => 'Nominal top up harus berupa angka.',
            'nominal.min' => 'Minimal top up adalah Rp 10.000.',
            'nominal.max' => 'Maksimal top up adalah Rp 10.000.000.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nominal' => 'nominal top up',
        ];
    }
}
