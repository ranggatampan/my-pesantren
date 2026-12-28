<?php

namespace Tests\Feature\Donasi;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CampaignPhotoAndPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_donation_portal_shows_all_active_campaigns_and_filters_by_category(): void
    {
        Campaign::factory()->create(['judul' => 'Renovasi Asrama', 'kategori' => 'Infrastruktur']);
        Campaign::factory()->create(['judul' => 'Beasiswa Yatim', 'kategori' => 'Pendidikan']);
        Campaign::factory()->nonaktif()->create(['judul' => 'Campaign Nonaktif', 'kategori' => 'Infrastruktur']);
        Campaign::factory()->kedaluwarsa()->create(['judul' => 'Campaign Kedaluwarsa', 'kategori' => 'Pendidikan']);

        $this->get(route('donasi.index'))
            ->assertOk()
            ->assertSee('Renovasi Asrama')
            ->assertSee('Beasiswa Yatim')
            ->assertDontSee('Campaign Nonaktif')
            ->assertDontSee('Campaign Kedaluwarsa');

        $this->get(route('donasi.index', ['kategori' => 'Infrastruktur']))
            ->assertOk()
            ->assertSee('Renovasi Asrama')
            ->assertDontSee('Beasiswa Yatim');

        $this->get(route('donasi.index', ['kategori' => 'TidakAda']))
            ->assertOk()
            ->assertSee('Renovasi Asrama')
            ->assertSee('Beasiswa Yatim');
    }

    public function test_admin_can_upload_replace_and_remove_campaign_photo(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($admin)
            ->post(route('admin.donasi.store'), [
                'judul' => 'Renovasi Masjid',
                'deskripsi' => 'Pembangunan tempat wudhu dan atap masjid.',
                'target_dana' => 50000000,
                'batas_waktu' => now()->addDays(15)->format('Y-m-d'),
                'kategori' => 'Infrastruktur',
                'ikon' => 'building',
                'is_active' => '1',
                'gambar' => UploadedFile::fake()->image('masjid.jpg'),
            ])
            ->assertRedirect();

        $campaign = Campaign::query()->firstOrFail();
        $oldPath = $campaign->gambar;

        $this->assertNotNull($oldPath);
        Storage::disk('public')->assertExists($oldPath);

        $this->get(route('landing'))->assertOk()->assertSee($campaign->gambarUrl());
        $this->get(route('donasi.index'))->assertOk()->assertSee($campaign->gambarUrl());
        $this->actingAs($wali)->get(route('parent.dashboard'))->assertOk()->assertSee($campaign->gambarUrl());

        $this->actingAs($admin)
            ->patch(route('admin.donasi.update', $campaign), [
                'judul' => 'Renovasi Masjid',
                'deskripsi' => 'Pembangunan tempat wudhu dan atap masjid.',
                'target_dana' => 50000000,
                'batas_waktu' => now()->addDays(15)->format('Y-m-d'),
                'kategori' => 'Infrastruktur',
                'ikon' => 'building',
                'is_active' => '1',
                'gambar' => UploadedFile::fake()->image('masjid-baru.png'),
            ])
            ->assertRedirect();

        $campaign->refresh();
        $newPath = $campaign->gambar;

        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);

        $this->actingAs($admin)
            ->patch(route('admin.donasi.update', $campaign), [
                'judul' => 'Renovasi Masjid',
                'deskripsi' => 'Pembangunan tempat wudhu dan atap masjid.',
                'target_dana' => 50000000,
                'batas_waktu' => now()->addDays(15)->format('Y-m-d'),
                'kategori' => 'Infrastruktur',
                'ikon' => 'building',
                'is_active' => '1',
                'hapus_gambar' => '1',
            ])
            ->assertRedirect();

        $campaign->refresh();
        $this->assertNull($campaign->gambar);
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_campaign_photo_validation_rejects_invalid_mime_and_oversized_file(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.donasi.store'), [
                'judul' => 'Campaign Tes',
                'deskripsi' => 'Deskripsi valid campaign.',
                'target_dana' => 1000000,
                'batas_waktu' => now()->addDays(10)->format('Y-m-d'),
                'gambar' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('gambar');

        $this->actingAs($admin)
            ->post(route('admin.donasi.store'), [
                'judul' => 'Campaign Tes',
                'deskripsi' => 'Deskripsi valid campaign.',
                'target_dana' => 1000000,
                'batas_waktu' => now()->addDays(10)->format('Y-m-d'),
                'gambar' => UploadedFile::fake()->image('terlalu-besar.jpg')->size(2500),
            ])
            ->assertSessionHasErrors('gambar');
    }

    public function test_deleting_campaign_cleans_photo_only_when_without_donations(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $emptyPath = UploadedFile::fake()->image('kosong.jpg')->store('campaigns', 'public');
        $emptyCampaign = Campaign::factory()->create(['gambar' => $emptyPath]);

        $donatedPath = UploadedFile::fake()->image('berdonatur.jpg')->store('campaigns', 'public');
        $donatedCampaign = Campaign::factory()->create(['gambar' => $donatedPath]);
        Donation::factory()->success()->create(['campaign_id' => $donatedCampaign->id]);

        $this->actingAs($admin)
            ->get(route('admin.donasi.index'))
            ->assertOk()
            ->assertSee('data-can-delete="1"', false)
            ->assertSee('data-can-delete="0"', false)
            ->assertSee('id="delete-campaign-form"', false);

        $this->actingAs($admin)->delete(route('admin.donasi.destroy', $emptyCampaign))->assertRedirect();
        $this->assertDatabaseMissing('campaigns', ['id' => $emptyCampaign->id]);
        Storage::disk('public')->assertMissing($emptyPath);

        $this->actingAs($admin)->delete(route('admin.donasi.destroy', $donatedCampaign))->assertRedirect();
        $this->assertDatabaseHas('campaigns', ['id' => $donatedCampaign->id, 'is_active' => false]);
        Storage::disk('public')->assertExists($donatedPath);
    }
}
