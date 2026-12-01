<?php

namespace Database\Factories;

use App\Enums\StatusDonasi;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Donation>
 */
class DonationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'campaign_id' => Campaign::factory(),
            'user_id' => User::factory()->waliSantri(),
            'nominal' => 50000,
            'status' => StatusDonasi::Pending,
        ];
    }

    public function success(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StatusDonasi::Terverifikasi,
        ]);
    }

    public function guest(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => null,
            'nama_donatur' => 'Hamba Allah',
            'no_hp_donatur' => '081234567890',
            'metode_pembayaran' => 'Transfer Bank',
            'status' => StatusDonasi::Pending,
        ]);
    }
}
