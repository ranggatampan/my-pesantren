<?php

namespace Tests\Feature\Donasi;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingDonationTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_shows_the_three_latest_active_campaigns(): void
    {
        Campaign::factory()->create([
            'judul' => 'Campaign Keempat',
            'created_at' => now()->subDays(4),
        ]);
        Campaign::factory()->create([
            'judul' => 'Campaign Ketiga',
            'created_at' => now()->subDays(3),
        ]);
        Campaign::factory()->create([
            'judul' => 'Campaign Kedua',
            'created_at' => now()->subDays(2),
        ]);
        Campaign::factory()->create([
            'judul' => 'Campaign Terbaru',
            'created_at' => now()->subDay(),
        ]);

        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('Campaign Terbaru')
            ->assertSee('Campaign Kedua')
            ->assertSee('Campaign Ketiga')
            ->assertDontSee('Campaign Keempat')
            ->assertSee('Lihat Semua Campaign (4)')
            ->assertSee(route('donasi.index'));
    }

    public function test_landing_page_ignores_inactive_and_expired_campaigns(): void
    {
        Campaign::factory()->nonaktif()->create(['judul' => 'Campaign Nonaktif']);
        Campaign::factory()->kedaluwarsa()->create(['judul' => 'Campaign Kedaluwarsa']);
        Campaign::factory()->create(['judul' => 'Campaign Aktif']);

        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('Campaign Aktif')
            ->assertDontSee('Campaign Nonaktif')
            ->assertDontSee('Campaign Kedaluwarsa')
            ->assertDontSee('Lihat Semua Campaign');
    }

    public function test_landing_page_shows_progress_and_successful_donors_only(): void
    {
        $campaign = Campaign::factory()->create([
            'judul' => 'Renovasi Asrama Putri',
            'target_dana' => 200000,
            'terkumpul' => 50000,
        ]);

        Donation::factory()->success()->create(['campaign_id' => $campaign->id]);
        Donation::factory()->success()->create(['campaign_id' => $campaign->id]);
        Donation::factory()->create(['campaign_id' => $campaign->id]);

        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('Renovasi Asrama Putri')
            ->assertSee('25%')
            ->assertSee('2 donatur')
            ->assertSee('50.000');
    }

    public function test_wali_dashboard_shows_active_campaigns_and_donation_form(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $campaign = Campaign::factory()->create([
            'judul' => 'Renovasi Asrama Putri',
            'target_dana' => 1000000,
            'terkumpul' => 250000,
        ]);

        $this->actingAs($wali)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee('Portal Donasi')
            ->assertSee('Renovasi Asrama Putri')
            ->assertSee('25%')
            ->assertSee(route('parent.donasi.store', $campaign));
    }

    public function test_wali_dashboard_shows_own_donation_history_only(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $otherWali = User::factory()->waliSantri()->create();
        $campaign = Campaign::factory()->create(['judul' => 'Beasiswa Santri Yatim']);

        Donation::factory()->success()->create([
            'campaign_id' => $campaign->id,
            'user_id' => $wali->id,
            'nominal' => 125000,
        ]);
        Donation::factory()->success()->create([
            'campaign_id' => $campaign->id,
            'user_id' => $otherWali->id,
            'nominal' => 875000,
        ]);

        $this->actingAs($wali)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee('Donasi saya')
            ->assertSee('125.000')
            ->assertDontSee('875.000');
    }
}
