<?php

namespace Tests\Feature\Donasi;

use App\Enums\StatusDonasi;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationTest extends TestCase
{
    use RefreshDatabase;

    public function test_wali_can_donate_using_the_wallet_balance(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $wallet = Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 200000]);
        $campaign = Campaign::factory()->create([
            'judul' => 'Renovasi Asrama Putri',
            'target_dana' => 1000000,
            'terkumpul' => 0,
        ]);

        $this->actingAs($wali)
            ->post(route('parent.donasi.store', $campaign), ['nominal' => 75000])
            ->assertRedirect(route('parent.dashboard').'#donasi')
            ->assertSessionHas('success');

        $this->assertSame(125000, $wallet->fresh()->saldo);
        $this->assertSame(75000, $campaign->fresh()->terkumpul);

        $donation = Donation::query()->sole();
        $this->assertSame($wali->id, $donation->user_id);
        $this->assertSame($campaign->id, $donation->campaign_id);
        $this->assertSame(75000, $donation->nominal);
        $this->assertSame(StatusDonasi::Terverifikasi, $donation->status);

        $this->assertDatabaseHas('transactions', [
            'wallet_id' => $wallet->id,
            'donation_id' => $donation->id,
            'jenis' => 'donasi',
            'nominal' => 75000,
            'status' => 'success',
        ]);
    }

    public function test_donation_rolls_back_when_the_balance_is_not_enough(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $wallet = Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 30000]);
        $campaign = Campaign::factory()->create(['terkumpul' => 50000]);

        $this->actingAs($wali)
            ->post(route('parent.donasi.store', $campaign), ['nominal' => 50000])
            ->assertSessionHasErrors('saldo');

        $this->assertSame(30000, $wallet->fresh()->saldo);
        $this->assertSame(50000, $campaign->fresh()->terkumpul);
        $this->assertDatabaseCount('donations', 0);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_donation_can_use_the_entire_balance(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $wallet = Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 50000]);
        $campaign = Campaign::factory()->create();

        $this->actingAs($wali)
            ->post(route('parent.donasi.store', $campaign), ['nominal' => 50000])
            ->assertSessionHas('success');

        $this->assertSame(0, $wallet->fresh()->saldo);
        $this->assertSame(50000, $campaign->fresh()->terkumpul);
    }

    public function test_inactive_campaign_cannot_receive_donations(): void
    {
        $wali = User::factory()->waliSantri()->create();
        Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 500000]);
        $campaign = Campaign::factory()->nonaktif()->create();

        $this->actingAs($wali)
            ->post(route('parent.donasi.store', $campaign), ['nominal' => 50000])
            ->assertSessionHasErrors('campaign');

        $this->assertDatabaseCount('donations', 0);
        $this->assertSame(0, $campaign->fresh()->terkumpul);
    }

    public function test_expired_campaign_cannot_receive_donations(): void
    {
        $wali = User::factory()->waliSantri()->create();
        Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 500000]);
        $campaign = Campaign::factory()->kedaluwarsa()->create();

        $this->actingAs($wali)
            ->post(route('parent.donasi.store', $campaign), ['nominal' => 50000])
            ->assertSessionHasErrors('campaign');

        $this->assertDatabaseCount('donations', 0);
    }

    public function test_nominal_must_be_at_least_ten_thousand(): void
    {
        $wali = User::factory()->waliSantri()->create();
        Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 500000]);
        $campaign = Campaign::factory()->create();

        $this->actingAs($wali)
            ->post(route('parent.donasi.store', $campaign), ['nominal' => 5000])
            ->assertSessionHasErrors('nominal');

        $this->assertDatabaseCount('donations', 0);
    }

    public function test_nominal_is_required(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $campaign = Campaign::factory()->create();

        $this->actingAs($wali)
            ->post(route('parent.donasi.store', $campaign), [])
            ->assertSessionHasErrors('nominal');
    }

    public function test_donation_fails_gracefully_when_the_wali_has_no_wallet_yet(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $campaign = Campaign::factory()->create();

        $this->actingAs($wali)
            ->post(route('parent.donasi.store', $campaign), ['nominal' => 50000])
            ->assertSessionHasErrors('saldo');

        $this->assertDatabaseCount('wallets', 0);
        $this->assertDatabaseCount('donations', 0);
    }

    public function test_admin_cannot_donate(): void
    {
        $admin = User::factory()->admin()->create();
        $campaign = Campaign::factory()->create();

        $this->actingAs($admin)
            ->post(route('parent.donasi.store', $campaign), ['nominal' => 50000])
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $campaign = Campaign::factory()->create();

        $this->post(route('parent.donasi.store', $campaign), ['nominal' => 50000])
            ->assertRedirect(route('login'));
    }
}
