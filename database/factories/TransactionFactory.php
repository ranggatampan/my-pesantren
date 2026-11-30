<?php

namespace Database\Factories;

use App\Enums\JenisTransaksi;
use App\Enums\StatusTransaksi;
use App\Models\TagihanSpp;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'wallet_id' => Wallet::factory(),
            'tagihan_spp_id' => null,
            'jenis' => JenisTransaksi::Topup,
            'nominal' => 100000,
            'status' => StatusTransaksi::Pending,
            'keterangan' => 'Top up saldo',
        ];
    }

    public function success(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StatusTransaksi::Success,
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StatusTransaksi::Failed,
        ]);
    }

    public function bayarSpp(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis' => JenisTransaksi::BayarSpp,
            'status' => StatusTransaksi::Success,
            'tagihan_spp_id' => TagihanSpp::factory(),
            'keterangan' => 'Pembayaran SPP',
        ]);
    }
}
