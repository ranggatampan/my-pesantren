<?php

namespace Tests\Feature\Donasi;

use App\Enums\StatusDonasi;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class PublicDonationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(Campaign $campaign, array $overrides = []): array
    {
        return array_merge([
            'campaign_id' => $campaign->id,
            'nama_donatur' => 'Ahmad Fauzi',
            'no_hp_donatur' => '081234567890',
            'nominal' => 150000,
            'metode_pembayaran' => config('pesantren.payment.methods')[0],
            'pesan' => 'Semoga menjadi amal jariyah.',
            'bukti_transfer' => UploadedFile::fake()->image('bukti-transfer.jpg'),
        ], $overrides);
    }

    public function test_guest_can_submit_a_public_donation_that_waits_for_verification(): void
    {
        Storage::fake('public');

        $campaign = Campaign::factory()->create(['terkumpul' => 0]);

        $this->post(route('donasi.publik.store'), $this->payload($campaign))
            ->assertRedirect(route('landing').'#donasi')
            ->assertSessionHas('success');

        $donation = Donation::query()->sole();

        $this->assertNull($donation->user_id);
        $this->assertSame('Ahmad Fauzi', $donation->nama_donatur);
        $this->assertSame('081234567890', $donation->no_hp_donatur);
        $this->assertSame(150000, $donation->nominal);
        $this->assertSame(StatusDonasi::Pending, $donation->status);
        $this->assertNotNull($donation->bukti_transfer);
        $this->assertStringStartsWith('donasi/bukti/', $donation->bukti_transfer);
        Storage::disk('public')->assertExists($donation->bukti_transfer);

        $this->assertSame(0, $campaign->fresh()->terkumpul);
    }

    public function test_hidden_donor_name_is_stored_as_hamba_allah(): void
    {
        Storage::fake('public');

        $campaign = Campaign::factory()->create();

        $this->post(route('donasi.publik.store'), $this->payload($campaign, [
            'nama_donatur' => '',
            'sembunyikan_nama' => '1',
        ]))->assertSessionHas('success');

        $this->assertSame('Hamba Allah', Donation::query()->sole()->nama_donatur);
    }

    public function test_donor_name_is_required_when_not_hidden(): void
    {
        Storage::fake('public');

        $campaign = Campaign::factory()->create();

        $this->post(route('donasi.publik.store'), $this->payload($campaign, ['nama_donatur' => '']))
            ->assertSessionHasErrors('nama_donatur');

        $this->assertDatabaseCount('donations', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('donasi/bukti'));
    }

    public function test_nominal_must_be_at_least_ten_thousand(): void
    {
        Storage::fake('public');

        $campaign = Campaign::factory()->create();

        $this->post(route('donasi.publik.store'), $this->payload($campaign, ['nominal' => 5000]))
            ->assertSessionHasErrors('nominal');

        $this->assertDatabaseCount('donations', 0);
    }

    public function test_payment_method_must_come_from_the_configuration(): void
    {
        Storage::fake('public');

        $campaign = Campaign::factory()->create();

        $this->post(route('donasi.publik.store'), $this->payload($campaign, ['metode_pembayaran' => 'Bitcoin']))
            ->assertSessionHasErrors('metode_pembayaran');

        $this->assertDatabaseCount('donations', 0);
    }

    public function test_proof_must_be_a_jpg_png_or_pdf_file(): void
    {
        Storage::fake('public');

        $campaign = Campaign::factory()->create();

        $this->post(route('donasi.publik.store'), $this->payload($campaign, [
            'bukti_transfer' => UploadedFile::fake()->create('bukti.txt', 100, 'text/plain'),
        ]))->assertSessionHasErrors('bukti_transfer');

        $this->assertDatabaseCount('donations', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('donasi/bukti'));
    }

    public function test_proof_cannot_exceed_two_megabytes(): void
    {
        Storage::fake('public');

        $campaign = Campaign::factory()->create();

        $this->post(route('donasi.publik.store'), $this->payload($campaign, [
            'bukti_transfer' => UploadedFile::fake()->image('bukti-transfer.jpg')->size(3000),
        ]))->assertSessionHasErrors('bukti_transfer');

        $this->assertDatabaseCount('donations', 0);
    }

    public function test_proof_is_required(): void
    {
        Storage::fake('public');

        $campaign = Campaign::factory()->create();

        $payload = $this->payload($campaign);
        unset($payload['bukti_transfer']);

        $this->post(route('donasi.publik.store'), $payload)
            ->assertSessionHasErrors('bukti_transfer');

        $this->assertDatabaseCount('donations', 0);
    }

    public function test_closed_campaign_rejects_the_donation_and_removes_the_proof(): void
    {
        Storage::fake('public');

        $campaign = Campaign::factory()->nonaktif()->create();

        $this->post(route('donasi.publik.store'), $this->payload($campaign))
            ->assertSessionHasErrors('campaign_id');

        $this->assertDatabaseCount('donations', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('donasi/bukti'));
    }

    public function test_stored_proof_is_removed_when_saving_the_donation_fails(): void
    {
        Storage::fake('public');
        $this->withoutExceptionHandling();

        Donation::flushEventListeners();
        Donation::creating(function (): void {
            throw new RuntimeException('Simulasi gagal menyimpan donasi.');
        });

        $campaign = Campaign::factory()->create();

        try {
            $this->post(route('donasi.publik.store'), $this->payload($campaign));
            $this->fail('Donasi seharusnya gagal disimpan.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulasi gagal menyimpan donasi.', $exception->getMessage());
        } finally {
            Donation::flushEventListeners();
        }

        $this->assertDatabaseCount('donations', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('donasi/bukti'));
    }

    public function test_pending_donation_does_not_change_the_campaign_progress(): void
    {
        $campaign = Campaign::factory()->create(['terkumpul' => 250000]);
        Donation::factory()->guest()->create(['campaign_id' => $campaign->id, 'nominal' => 500000]);

        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('0 donatur')
            ->assertDontSee('750.000');
    }

    public function test_admin_can_verify_a_pending_donation_and_the_progress_increases(): void
    {
        $admin = User::factory()->admin()->create();
        $campaign = Campaign::factory()->create(['terkumpul' => 100000]);
        $donation = Donation::factory()->guest()->create([
            'campaign_id' => $campaign->id,
            'nominal' => 75000,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.donasi.verifikasi', $donation))
            ->assertSessionHas('success');

        $this->assertSame(175000, $campaign->fresh()->terkumpul);
        $this->assertSame(StatusDonasi::Terverifikasi, $donation->fresh()->status);
    }

    public function test_a_pending_donation_cannot_be_verified_twice(): void
    {
        $admin = User::factory()->admin()->create();
        $campaign = Campaign::factory()->create(['terkumpul' => 0]);
        $donation = Donation::factory()->guest()->create([
            'campaign_id' => $campaign->id,
            'nominal' => 75000,
        ]);

        $this->actingAs($admin)->patch(route('admin.donasi.verifikasi', $donation));
        $this->actingAs($admin)
            ->patch(route('admin.donasi.verifikasi', $donation))
            ->assertSessionHasErrors('donasi');

        $this->assertSame(75000, $campaign->fresh()->terkumpul);
    }

    public function test_admin_can_reject_a_pending_donation_without_changing_the_progress(): void
    {
        $admin = User::factory()->admin()->create();
        $campaign = Campaign::factory()->create(['terkumpul' => 50000]);
        $donation = Donation::factory()->guest()->create([
            'campaign_id' => $campaign->id,
            'nominal' => 75000,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.donasi.tolak', $donation))
            ->assertSessionHas('success');

        $this->assertSame(StatusDonasi::Ditolak, $donation->fresh()->status);
        $this->assertSame(50000, $campaign->fresh()->terkumpul);
    }

    public function test_non_admin_cannot_verify_a_public_donation(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $campaign = Campaign::factory()->create(['terkumpul' => 0]);
        $donation = Donation::factory()->guest()->create([
            'campaign_id' => $campaign->id,
            'nominal' => 75000,
        ]);

        $this->actingAs($wali)
            ->patch(route('admin.donasi.verifikasi', $donation))
            ->assertForbidden();

        $this->assertSame(StatusDonasi::Pending, $donation->fresh()->status);
        $this->assertSame(0, $campaign->fresh()->terkumpul);
    }

    public function test_public_donation_endpoint_is_rate_limited(): void
    {
        Storage::fake('public');

        $campaign = Campaign::factory()->create();

        for ($attempt = 1; $attempt <= 6; $attempt++) {
            $this->post(route('donasi.publik.store'), $this->payload($campaign))
                ->assertSessionHasNoErrors();
        }

        $this->post(route('donasi.publik.store'), $this->payload($campaign))
            ->assertStatus(429);

        $this->assertDatabaseCount('donations', 6);
    }

    public function test_landing_page_exposes_the_public_donation_modal_and_bank_account(): void
    {
        $campaign = Campaign::factory()->create(['judul' => 'Renovasi Asrama Putri']);

        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('Donasi publik')
            ->assertSee(config('pesantren.payment.account_number'))
            ->assertSee('data-donate-open', false)
            ->assertSee('data-campaign-id="'.$campaign->id.'"', false)
            ->assertSee(route('donasi.publik.store'));
    }
}
