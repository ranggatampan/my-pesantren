<?php

namespace Database\Factories;

use App\Enums\StatusPesanan;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->waliSantri(),
            'total_harga' => 50000,
            'status' => StatusPesanan::Pending,
        ];
    }

    public function diproses(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StatusPesanan::Diproses,
        ]);
    }

    public function selesai(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StatusPesanan::Selesai,
        ]);
    }

    public function dibatalkan(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StatusPesanan::Dibatalkan,
        ]);
    }
}
