<?php

namespace App\Http\Requests\WaliSantri;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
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
            'jumlah' => ['required', 'integer', 'min:1', 'max:99'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'jumlah.required' => 'Jumlah produk wajib diisi.',
            'jumlah.integer' => 'Jumlah produk harus berupa angka.',
            'jumlah.min' => 'Jumlah produk minimal 1.',
            'jumlah.max' => 'Jumlah produk maksimal 99 per pesanan.',
        ];
    }
}
