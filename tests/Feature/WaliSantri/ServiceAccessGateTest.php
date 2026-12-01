<?php

namespace Tests\Feature\WaliSantri;

use App\Enums\StatusTagihan;
use App\Models\Campaign;
use App\Models\Product;
use App\Models\Santri;
use App\Models\TagihanSpp;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ServiceAccessGateTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_wali_cannot_request_a_top_up(): void
    {
        $wali = User::factory()->waliSantri()->create();
        Santri::factory()->create(['user_id' => $wali->id]);
        $wallet = Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 150000]);

        $this->actingAs($wali)
            ->post(route('parent.wallet.topup'), ['nominal' => 250000])
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHas('error');

        $this->assertSame(150000, $wallet->fresh()->saldo);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_pending_wali_cannot_pay_an_spp_bill(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $santri = Santri::factory()->create(['user_id' => $wali->id]);
        $wallet = Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 500000]);
        $tagihan = TagihanSpp::factory()->create([
            'santri_id' => $santri->id,
            'nominal' => 450000,
        ]);

        $this->actingAs($wali)
            ->patch(route('parent.tagihan.bayar', $tagihan))
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHas('error');

        $this->assertSame(StatusTagihan::BelumDibayar, $tagihan->fresh()->status);
        $this->assertSame(500000, $wallet->fresh()->saldo);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_pending_wali_cannot_checkout_a_koperasi_product(): void
    {
        $wali = User::factory()->waliSantri()->create();
        Santri::factory()->create(['user_id' => $wali->id]);
        $wallet = Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 200000]);
        $product = Product::factory()->create(['harga' => 50000, 'stok' => 10]);

        $this->actingAs($wali)
            ->post(route('parent.koperasi.beli', $product), ['jumlah' => 2])
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHas('error');

        $this->assertSame(200000, $wallet->fresh()->saldo);
        $this->assertSame(10, $product->fresh()->stok);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_pending_wali_cannot_donate(): void
    {
        $wali = User::factory()->waliSantri()->create();
        Santri::factory()->create(['user_id' => $wali->id]);
        $wallet = Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 200000]);
        $campaign = Campaign::factory()->create(['terkumpul' => 0]);

        $this->actingAs($wali)
            ->post(route('parent.donasi.store', $campaign), ['nominal' => 50000])
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHas('error');

        $this->assertSame(200000, $wallet->fresh()->saldo);
        $this->assertSame(0, $campaign->fresh()->terkumpul);
        $this->assertDatabaseCount('donations', 0);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_verified_wali_can_still_request_a_top_up(): void
    {
        Storage::fake('public');

        $wali = User::factory()->waliSantri()->create();
        Santri::factory()->diterima()->create(['user_id' => $wali->id]);

        $this->actingAs($wali)
            ->post(route('parent.wallet.topup'), [
                'nominal' => 250000,
                'metode_pembayaran' => 'Transfer Bank',
                'bukti_transfer' => UploadedFile::fake()->image('bukti-transfer.jpg'),
            ])
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('transactions', 1);
    }
}
