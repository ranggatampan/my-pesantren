<?php

namespace Tests\Feature\Donasi;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CampaignManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_campaign(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.donasi.index'))
            ->post(route('admin.donasi.store'), [
                'judul' => 'Renovasi Asrama Putri',
                'deskripsi' => 'Perluasan 12 kamar dan perbaikan sanitasi.',
                'target_dana' => 250000000,
                'batas_waktu' => now()->addDays(30)->toDateString(),
                'kategori' => 'Infrastruktur',
                'ikon' => 'building',
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.donasi.index'))
            ->assertSessionHas('success');

        $campaign = Campaign::query()->sole();
        $this->assertSame('Renovasi Asrama Putri', $campaign->judul);
        $this->assertSame(250000000, $campaign->target_dana);
        $this->assertSame(0, $campaign->terkumpul);
        $this->assertSame('Infrastruktur', $campaign->kategori);
        $this->assertSame('building', $campaign->ikon);
        $this->assertTrue($campaign->is_active);
    }

    public function test_campaign_creation_applies_defaults(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.donasi.index'))
            ->post(route('admin.donasi.store'), [
                'judul' => 'Beasiswa Santri Yatim',
                'deskripsi' => 'Biaya pendidikan satu tahun penuh untuk santri yatim.',
                'target_dana' => 120000000,
                'batas_waktu' => now()->addDays(10)->toDateString(),
            ])
            ->assertSessionHas('success');

        $campaign = Campaign::query()->sole();
        $this->assertSame('Donasi', $campaign->kategori);
        $this->assertSame('heart', $campaign->ikon);
        $this->assertTrue($campaign->is_active);
    }

    public function test_campaign_creation_is_validated(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.donasi.index'))
            ->post(route('admin.donasi.store'), [
                'judul' => '',
                'deskripsi' => '',
                'target_dana' => 50000,
                'batas_waktu' => now()->subDay()->toDateString(),
                'ikon' => 'tidak-ada',
            ])
            ->assertSessionHasErrors(['judul', 'deskripsi', 'target_dana', 'batas_waktu', 'ikon']);

        $this->assertDatabaseCount('campaigns', 0);
    }

    public function test_admin_can_update_a_campaign(): void
    {
        $admin = User::factory()->admin()->create();
        $campaign = Campaign::factory()->create([
            'judul' => 'Judul Lama',
            'target_dana' => 50000000,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.donasi.index'))
            ->patch(route('admin.donasi.update', $campaign), [
                'judul' => 'Judul Baru',
                'deskripsi' => 'Deskripsi yang diperbarui.',
                'target_dana' => 75000000,
                'batas_waktu' => now()->addDays(25)->toDateString(),
                'kategori' => 'Pendidikan',
                'ikon' => 'graduation-cap',
                'is_active' => 0,
            ])
            ->assertRedirect(route('admin.donasi.index'))
            ->assertSessionHas('success');

        $campaign->refresh();
        $this->assertSame('Judul Baru', $campaign->judul);
        $this->assertSame(75000000, $campaign->target_dana);
        $this->assertFalse($campaign->is_active);
    }

    public function test_admin_can_update_an_expired_campaign_without_changing_the_deadline(): void
    {
        $admin = User::factory()->admin()->create();
        $campaign = Campaign::factory()->kedaluwarsa()->create();
        $tanggal = $campaign->batas_waktu->format('Y-m-d');

        $this->actingAs($admin)
            ->from(route('admin.donasi.index'))
            ->patch(route('admin.donasi.update', $campaign), [
                'judul' => 'Judul Diperpanjang',
                'deskripsi' => $campaign->deskripsi,
                'target_dana' => $campaign->target_dana,
                'batas_waktu' => $tanggal,
                'kategori' => $campaign->kategori,
                'ikon' => $campaign->ikon,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.donasi.index'))
            ->assertSessionHas('success');

        $this->assertSame('Judul Diperpanjang', $campaign->fresh()->judul);
    }

    public function test_admin_can_close_a_campaign(): void
    {
        $admin = User::factory()->admin()->create();
        $campaign = Campaign::factory()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->from(route('admin.donasi.index'))
            ->patch(route('admin.donasi.close', $campaign))
            ->assertRedirect(route('admin.donasi.index'))
            ->assertSessionHas('success');

        $this->assertFalse($campaign->fresh()->is_active);
    }

    public function test_admin_donation_page_lists_campaigns_and_donations(): void
    {
        $admin = User::factory()->admin()->create();
        $campaign = Campaign::factory()->create(['judul' => 'Renovasi Asrama Putri']);
        $donation = Donation::factory()->success()->create([
            'campaign_id' => $campaign->id,
            'nominal' => 75000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.donasi.index'))
            ->assertOk()
            ->assertSee('Manajemen Donasi')
            ->assertSee('Renovasi Asrama Putri')
            ->assertSee($donation->user->name)
            ->assertSee('75.000');
    }

    public function test_wali_cannot_manage_campaigns(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $campaign = Campaign::factory()->create();

        $this->actingAs($wali)
            ->get(route('admin.donasi.index'))
            ->assertForbidden();

        $this->actingAs($wali)
            ->from(route('parent.dashboard'))
            ->post(route('admin.donasi.store'), [
                'judul' => 'Campaign Ilegal',
                'deskripsi' => 'Tidak boleh.',
                'target_dana' => 100000,
                'batas_waktu' => now()->addDays(5)->toDateString(),
            ])
            ->assertForbidden();

        $this->actingAs($wali)
            ->from(route('parent.dashboard'))
            ->patch(route('admin.donasi.close', $campaign))
            ->assertForbidden();

        $this->assertDatabaseCount('campaigns', 1);
        $this->assertTrue($campaign->fresh()->is_active);
    }
}
