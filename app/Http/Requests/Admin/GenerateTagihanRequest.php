<?php

namespace App\Http\Requests\Admin;

use App\Enums\PendaftaranStatus;
use App\Models\Santri;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateTagihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'santri_id' => [
                'required',
                'integer',
                'exists:santris,id',
                function (string $attribute, mixed $value, Closure $fail) {
                    $santri = Santri::find($value);

                    if ($santri && $santri->status_pendaftaran !== PendaftaranStatus::Diterima) {
                        $fail('Tagihan hanya dapat diterbitkan untuk santri yang sudah diterima.');
                    }
                },
            ],
            'bulan_tahun' => [
                'required',
                'date_format:Y-m',
                function (string $attribute, mixed $value, Closure $fail) {
                    if (is_string($value) && $value < now()->format('Y-m')) {
                        $fail('Periode tagihan tidak boleh sebelum bulan berjalan.');
                    }
                },
                Rule::unique('tagihan_spps', 'bulan_tahun')
                    ->where(fn ($query) => $query->where('santri_id', $this->input('santri_id'))),
            ],
            'nominal' => ['required', 'integer', 'min:1000', 'max:10000000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'santri_id.required' => 'Santri wajib dipilih.',
            'santri_id.exists' => 'Santri yang dipilih tidak ditemukan.',
            'bulan_tahun.required' => 'Periode tagihan wajib diisi.',
            'bulan_tahun.date_format' => 'Format periode tagihan tidak valid.',
            'bulan_tahun.unique' => 'Tagihan untuk periode ini sudah diterbitkan.',
            'nominal.required' => 'Nominal tagihan wajib diisi.',
            'nominal.integer' => 'Nominal tagihan harus berupa angka.',
            'nominal.min' => 'Minimal nominal tagihan adalah Rp 1.000.',
            'nominal.max' => 'Maksimal nominal tagihan adalah Rp 10.000.000.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'santri_id' => 'santri',
            'bulan_tahun' => 'periode tagihan',
            'nominal' => 'nominal tagihan',
        ];
    }
}
