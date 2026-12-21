<?php

namespace App\Http\Requests\Admin;

use App\Enums\StatusPesanan;
use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStatusPesananRequest extends FormRequest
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
            'status' => ['required', Rule::enum(StatusPesanan::class)],
            'status_pengiriman' => ['nullable', 'string', Rule::in(array_keys(Order::SHIPPING_STATUSES))],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status pesanan wajib dipilih.',
            'status.enum' => 'Status pesanan tidak valid.',
            'status_pengiriman.in' => 'Tahapan status pengiriman tidak valid.',
            'catatan_admin.max' => 'Catatan atau alasan maksimal 500 karakter.',
        ];
    }
}
