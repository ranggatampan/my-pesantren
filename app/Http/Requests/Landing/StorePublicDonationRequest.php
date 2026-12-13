<?php

namespace App\Http\Requests\Landing;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePublicDonationRequest extends FormRequest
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
            'campaign_id' => ['required', 'integer', Rule::exists('campaigns', 'id')],
            'sembunyikan_nama' => ['nullable', 'boolean'],
            'nama_donatur' => [
                'nullable',
                'string',
                'max:120',
                Rule::requiredIf(fn (): bool => ! $this->boolean('sembunyikan_nama')),
            ],
            'no_hp_donatur' => ['nullable', 'string', 'max:25', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'nominal' => ['required', 'integer', 'min:10000', 'max:100000000'],
            'metode_pembayaran' => ['required', 'string', Rule::in(config('pesantren.payment.public_methods'))],
            'pesan' => ['nullable', 'string', 'max:500'],
            'bukti_transfer' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'campaign_id.required' => 'Campaign donasi wajib dipilih.',
            'campaign_id.exists' => 'Campaign donasi tidak ditemukan.',
            'nama_donatur.required' => 'Nama donatur wajib diisi atau centang "Sembunyikan nama".',
            'nama_donatur.max' => 'Nama donatur maksimal 120 karakter.',
            'no_hp_donatur.regex' => 'Nomor WhatsApp tidak valid. Contoh: 081234567890.',
            'nominal.required' => 'Nominal donasi wajib diisi.',
            'nominal.integer' => 'Nominal donasi harus berupa angka.',
            'nominal.min' => 'Nominal donasi minimal Rp 10.000.',
            'nominal.max' => 'Nominal donasi maksimal Rp 100.000.000.',
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'metode_pembayaran.in' => 'Metode pembayaran tidak dikenali.',
            'pesan.max' => 'Pesan atau doa maksimal 500 karakter.',
            'bukti_transfer.required' => 'Bukti transfer wajib diunggah.',
            'bukti_transfer.file' => 'Bukti transfer harus berupa berkas.',
            'bukti_transfer.mimes' => 'Bukti transfer harus berformat JPG, PNG, atau PDF.',
            'bukti_transfer.max' => 'Ukuran bukti transfer maksimal 2 MB.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'campaign_id' => 'campaign donasi',
            'nama_donatur' => 'nama donatur',
            'no_hp_donatur' => 'nomor WhatsApp',
            'metode_pembayaran' => 'metode pembayaran',
            'bukti_transfer' => 'bukti transfer',
        ];
    }
}
