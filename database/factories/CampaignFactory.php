<?php

namespace Database\Factories;

use App\Models\Campaign;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Campaign>
 */
class CampaignFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => fake()->sentence(4),
            'deskripsi' => fake()->paragraph(3),
            'target_dana' => fake()->numberBetween(20, 200) * 1000000,
            'terkumpul' => 0,
            'batas_waktu' => now()->addDays(20)->toDateString(),
            'is_active' => true,
            'kategori' => 'Pendidikan',
            'ikon' => 'graduation-cap',
        ];
    }

    public function nonaktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function kedaluwarsa(): static
    {
        return $this->state(fn (array $attributes) => [
            'batas_waktu' => now()->subDay()->toDateString(),
        ]);
    }
}
