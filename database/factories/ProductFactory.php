<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_produk' => fake()->randomElement([
                'Beras Premium 5 kg',
                'Kitab Riyadhus Shalihin',
                'Seragam Santri Putih',
                'Minyak Goreng 2 L',
                'Sajadah Turki',
                'Madu Hutan 250 ml',
            ]),
            'deskripsi' => fake()->sentence(12),
            'harga' => fake()->numberBetween(5, 150) * 1000,
            'stok' => fake()->numberBetween(5, 60),
            'is_active' => true,
        ];
    }

    public function nonaktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function habis(): static
    {
        return $this->state(fn (array $attributes) => [
            'stok' => 0,
        ]);
    }
}
