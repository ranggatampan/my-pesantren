<?php

namespace App\Http\Requests\Admin;

use App\Models\KoperasiSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKoperasiSettingRequest extends FormRequest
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
            'promo_mode' => ['required', 'string', Rule::in(array_keys(KoperasiSetting::PROMO_MODES))],
            'promo_aktif' => ['required', 'boolean'],
            'tarif_normal' => ['required', 'integer', 'min:0', 'max:1000000'],
            'promo_radius_km' => ['required', 'numeric', 'min:0', 'max:100'],
            'promo_min_belanja' => ['required', 'integer', 'min:0', 'max:100000000'],
            'tarif_flat_promo' => ['required', 'integer', 'min:0', 'max:1000000'],
            'max_radius_km' => ['required', 'numeric', 'min:0.5', 'max:200'],
            'pondok_latitude' => ['required', 'numeric', 'between:-90,90'],
            'pondok_longitude' => ['required', 'numeric', 'between:-180,180'],
        ];
    }
}
