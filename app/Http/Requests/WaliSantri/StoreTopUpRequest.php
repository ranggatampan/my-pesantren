<?php

namespace App\Http\Requests\WaliSantri;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTopUpRequest extends FormRequest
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
            'nominal' => ['required', 'integer', 'min:10000', 'max:10000000'],
            'metode_pembayaran' => ['required', 'string', Rule::in(config('pesantren.payment.methods'))],
            'bukti_transfer' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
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
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'metode_pembayaran.in' => 'Metode pembayaran tidak dikenali.',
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
            'nominal' => 'nominal top up',
            'metode_pembayaran' => 'metode pembayaran',
            'bukti_transfer' => 'bukti transfer',
        ];
    }
}
