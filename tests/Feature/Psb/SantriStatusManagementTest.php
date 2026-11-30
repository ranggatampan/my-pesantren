<?php

namespace Tests\Feature\Psb;

use App\Enums\PendaftaranStatus;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SantriStatusManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_all_registrations_with_their_wali(): void
    {
        $wali = User::factory()->waliSantri()->create(['name' => 'Bapak Fauzan']);
        $santri = Santri::factory()->create([
            'user_id' => $wali->id,
            'nama_lengkap' => 'Ahmad Fauzan',
            'nisn' => '1234567890',
        ]);

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Pendaftaran Santri Baru')
            ->assertSee('Ahmad Fauzan')
            ->assertSee('Bapak Fauzan')
            ->assertSee('1234567890');
    }

    public function test_admin_can_accept_a_registration(): void
    {
        $santri = Santri::factory()->create(['status_pendaftaran' => PendaftaranStatus::Pending]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->patch(route('admin.santri.status', $santri), ['status' => 'diterima'])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success');

        $this->assertSame(PendaftaranStatus::Diterima, $santri->fresh()->status_pendaftaran);
    }

    public function test_admin_can_reject_a_registration(): void
    {
        $santri = Santri::factory()->create(['status_pendaftaran' => PendaftaranStatus::Pending]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->patch(route('admin.santri.status', $santri), ['status' => 'ditolak'])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success');

        $this->assertSame(PendaftaranStatus::Ditolak, $santri->fresh()->status_pendaftaran);
    }

    public function test_admin_cannot_set_status_back_to_pending(): void
    {
        $santri = Santri::factory()->create(['status_pendaftaran' => PendaftaranStatus::Diterima]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->patch(route('admin.santri.status', $santri), ['status' => 'pending'])
            ->assertSessionHasErrors(['status']);

        $this->assertSame(PendaftaranStatus::Diterima, $santri->fresh()->status_pendaftaran);
    }

    public function test_wali_santri_cannot_change_a_registration_status(): void
    {
        $santri = Santri::factory()->create();
        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->patch(route('admin.santri.status', $santri), ['status' => 'diterima'])
            ->assertForbidden();

        $this->assertSame(PendaftaranStatus::Pending, $santri->fresh()->status_pendaftaran);
    }

    public function test_guest_cannot_change_a_registration_status(): void
    {
        $santri = Santri::factory()->create();

        $this->patch(route('admin.santri.status', $santri), ['status' => 'diterima'])
            ->assertRedirect(route('login'));

        $this->assertSame(PendaftaranStatus::Pending, $santri->fresh()->status_pendaftaran);
    }
}
