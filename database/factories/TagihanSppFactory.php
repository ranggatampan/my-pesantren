<?php

namespace Database\Factories;

use App\Enums\StatusTagihan;
use App\Models\Santri;
use App\Models\TagihanSpp;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TagihanSpp>
 */
class TagihanSppFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'santri_id' => Santri::factory()->diterima(),
            'bulan_tahun' => now()->format('Y-m'),
            'nominal' => 450000,
            'status' => StatusTagihan::BelumDibayar,
            'paid_at' => null,
        ];
    }

    public function lunas(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StatusTagihan::Lunas,
            'paid_at' => now(),
        ]);
    }
}
