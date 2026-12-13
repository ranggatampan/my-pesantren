<?php

namespace App\Services;

use App\Models\KoperasiSetting;
use Illuminate\Validation\ValidationException;

class OngkirService
{
    private const EARTH_RADIUS_KM = 6371.0;

    public function calculateDistanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * (sin($dLng / 2) ** 2);

        $c = 2 * atan2(sqrt($a), sqrt(max(0.0, 1.0 - $a)));

        return round(self::EARTH_RADIUS_KM * $c, 2);
    }

    /**
     * @return array{ongkir: int, jarak_km: ?float, promo_label: ?string}
     */
    public function calculate(
        KoperasiSetting $setting,
        string $metodePengambilan,
        int $subtotal,
        ?float $latitude = null,
        ?float $longitude = null,
    ): array {
        if ($metodePengambilan !== 'delivery') {
            return [
                'ongkir' => 0,
                'jarak_km' => null,
                'promo_label' => null,
            ];
        }

        if ($latitude === null || $longitude === null) {
            throw ValidationException::withMessages([
                'lokasi' => 'Titik koordinat pengantaran pada peta wajib ditentukan untuk opsi Delivery.',
            ]);
        }

        $jarakKm = $this->calculateDistanceKm(
            (float) $setting->pondok_latitude,
            (float) $setting->pondok_longitude,
            $latitude,
            $longitude,
        );

        $maxRadius = (float) $setting->max_radius_km;

        if ($jarakKm > $maxRadius) {
            throw ValidationException::withMessages([
                'lokasi' => "Lokasi tujuan ({$jarakKm} km) berada di luar batas radius maksimal pengantaran ({$maxRadius} km).",
            ]);
        }

        if (! $setting->promo_aktif || $setting->promo_mode === 'normal') {
            return [
                'ongkir' => $setting->tarif_normal,
                'jarak_km' => $jarakKm,
                'promo_label' => 'Tarif Normal',
            ];
        }

        return match ($setting->promo_mode) {
            'gratis_radius' => $jarakKm <= (float) $setting->promo_radius_km
                ? [
                    'ongkir' => 0,
                    'jarak_km' => $jarakKm,
                    'promo_label' => 'Gratis Ongkir Radius ≤ '.rtrim(rtrim(number_format((float) $setting->promo_radius_km, 2, '.', ''), '0'), '.').' km',
                ]
                : [
                    'ongkir' => $setting->tarif_normal,
                    'jarak_km' => $jarakKm,
                    'promo_label' => 'Tarif Normal',
                ],
            'gratis_min_belanja' => $subtotal >= $setting->promo_min_belanja
                ? [
                    'ongkir' => 0,
                    'jarak_km' => $jarakKm,
                    'promo_label' => 'Gratis Ongkir Minimal Belanja Rp '.number_format($setting->promo_min_belanja, 0, ',', '.'),
                ]
                : [
                    'ongkir' => $setting->tarif_normal,
                    'jarak_km' => $jarakKm,
                    'promo_label' => 'Tarif Normal',
                ],
            'flat_promo' => [
                'ongkir' => $setting->tarif_flat_promo,
                'jarak_km' => $jarakKm,
                'promo_label' => 'Tarif Flat Promo',
            ],
            default => [
                'ongkir' => $setting->tarif_normal,
                'jarak_km' => $jarakKm,
                'promo_label' => 'Tarif Normal',
            ],
        };
    }
}
