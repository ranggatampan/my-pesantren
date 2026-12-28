<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CampaignRequest extends FormRequest
{
    public const IKON = [
        'heart', 'building', 'graduation-cap', 'book-open', 'users',
        'shield-check', 'sparkles', 'store', 'leaf', 'coffee',
        'droplet', 'wheat', 'palette', 'target', 'calendar', 'banknote',
    ];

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
            'deskripsi' => ['required', 'string', 'max:2000'],
            'target_dana' => ['required', 'integer', 'min:100000', 'max:10000000000'],
            'batas_waktu' => array_filter([
                'required',
                'date',
                $this->isMethod('POST') ? 'after_or_equal:today' : null,
            ]),
            'kategori' => ['nullable', 'string', 'max:40'],
            'ikon' => ['nullable', 'string', Rule::in(self::IKON)],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_gambar' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul campaign wajib diisi.',
            'judul.max' => 'Judul campaign maksimal 120 karakter.',
            'deskripsi.required' => 'Deskripsi campaign wajib diisi.',
            'target_dana.required' => 'Target dana wajib diisi.',
            'target_dana.min' => 'Target dana minimal Rp 100.000.',
            'target_dana.max' => 'Target dana maksimal Rp 10.000.000.000.',
            'batas_waktu.required' => 'Batas waktu campaign wajib diisi.',
            'batas_waktu.after_or_equal' => 'Batas waktu campaign tidak boleh sebelum hari ini.',
            'ikon.in' => 'Ikon campaign tidak valid.',
            'gambar.image' => 'File foto campaign harus berupa gambar.',
            'gambar.mimes' => 'Format foto campaign harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran foto campaign maksimal 2 MB.',
        ];
    }
}
