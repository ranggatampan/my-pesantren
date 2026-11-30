<?php

namespace Database\Factories;

use App\Enums\JenisKelamin;
use App\Enums\PendaftaranStatus;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Santri>
 */
class SantriFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->waliSantri(),
            'nama_lengkap' => fake()->name(),
            'nisn' => fake()->unique()->numerify('##########'),
            'jenis_kelamin' => fake()->randomElement(JenisKelamin::cases()),
            'tanggal_lahir' => fake()->dateTimeBetween('-20 years', '-6 years')->format('Y-m-d'),
            'status_pendaftaran' => PendaftaranStatus::Pending,
        ];
    }

    public function diterima(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_pendaftaran' => PendaftaranStatus::Diterima,
        ]);
    }

    public function ditolak(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_pendaftaran' => PendaftaranStatus::Ditolak,
        ]);
    }
}
