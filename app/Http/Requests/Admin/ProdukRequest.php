<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProdukRequest extends FormRequest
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
            'nama_produk' => ['required', 'string', 'max:120'],
            'kategori' => ['nullable', 'string', 'max:60'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'harga' => ['required', 'integer', 'min:500', 'max:10000000'],
            'satuan' => ['nullable', 'string', 'max:40'],
            'ikon' => ['nullable', 'string', 'max:40'],
            'badge' => ['nullable', 'string', 'max:40'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_gambar' => ['sometimes', 'boolean'],
            'stok' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['sometimes', 'boolean'],
            'gambar_posisi' => ['nullable', 'string', 'max:30', 'regex:/^\d{1,3}%\s+\d{1,3}%$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.max' => 'Nama produk maksimal 120 karakter.',
            'harga.required' => 'Harga produk wajib diisi.',
            'harga.min' => 'Harga minimal Rp 500.',
            'harga.max' => 'Harga maksimal Rp 10.000.000.',
            'stok.required' => 'Stok produk wajib diisi.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'gambar.image' => 'File foto produk harus berupa gambar.',
            'gambar.mimes' => 'Format foto produk harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran foto produk maksimal 2 MB.',
        ];
    }
}
