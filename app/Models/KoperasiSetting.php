<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'promo_mode',
    'promo_aktif',
    'tarif_normal',
    'promo_radius_km',
    'promo_min_belanja',
    'tarif_flat_promo',
    'max_radius_km',
    'pondok_latitude',
    'pondok_longitude',
])]
class KoperasiSetting extends Model
{
    public const PROMO_MODES = [
        'normal' => 'Tarif Normal',
        'gratis_radius' => 'Gratis Ongkir Radius Dekat',
        'gratis_min_belanja' => 'Gratis Ongkir Minimal Belanja',
        'flat_promo' => 'Tarif Flat Promo',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'promo_aktif' => 'boolean',
            'tarif_normal' => 'integer',
            'promo_radius_km' => 'float',
            'promo_min_belanja' => 'integer',
            'tarif_flat_promo' => 'integer',
            'max_radius_km' => 'float',
            'pondok_latitude' => 'float',
            'pondok_longitude' => 'float',
        ];
    }

    public static function current(): self
    {
        return self::query()->firstOrCreate([], [
            'promo_mode' => 'normal',
            'promo_aktif' => true,
            'tarif_normal' => 10000,
            'promo_radius_km' => 3.00,
            'promo_min_belanja' => 100000,
            'tarif_flat_promo' => 5000,
            'max_radius_km' => 15.00,
            'pondok_latitude' => -6.9215000,
            'pondok_longitude' => 106.9270000,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function toFrontendConfig(): array
    {
        return [
            'promo_mode' => $this->promo_mode,
            'promo_aktif' => $this->promo_aktif,
            'tarif_normal' => $this->tarif_normal,
            'promo_radius_km' => (float) $this->promo_radius_km,
            'promo_min_belanja' => $this->promo_min_belanja,
            'tarif_flat_promo' => $this->tarif_flat_promo,
            'max_radius_km' => (float) $this->max_radius_km,
            'pondok_latitude' => (float) $this->pondok_latitude,
            'pondok_longitude' => (float) $this->pondok_longitude,
        ];
    }
}
