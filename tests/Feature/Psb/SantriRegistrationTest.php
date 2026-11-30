<?php

namespace Tests\Feature\Psb;

use App\Enums\PendaftaranStatus;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SantriRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_wali_santri_can_register_a_child(): void
    {
        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->post('/parent/santri', [
                'nama_lengkap' => 'Ahmad Fauzan',
                'nisn' => '1234567890',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2013-05-14',
            ])
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('santris', [
            'user_id' => $wali->id,
            'nama_lengkap' => 'Ahmad Fauzan',
            'nisn' => '1234567890',
            'jenis_kelamin' => 'L',
            'status_pendaftaran' => PendaftaranStatus::Pending->value,
        ]);
    }

    public function test_registration_is_always_created_as_pending(): void
    {
        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->post('/parent/santri', [
                'nama_lengkap' => 'Ahmad Fauzan',
                'nisn' => '1234567890',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2013-05-14',
                'status_pendaftaran' => 'diterima',
            ])
            ->assertRedirect(route('parent.dashboard'));

        $this->assertDatabaseHas('santris', [
            'nisn' => '1234567890',
            'status_pendaftaran' => PendaftaranStatus::Pending->value,
        ]);
    }

    public function test_registration_form_requires_valid_data(): void
    {
        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->post('/parent/santri', [
                'nama_lengkap' => '',
                'nisn' => '123',
                'jenis_kelamin' => 'X',
                'tanggal_lahir' => now()->addDay()->toDateString(),
            ])
            ->assertSessionHasErrors([
                'nama_lengkap',
                'nisn',
                'jenis_kelamin',
                'tanggal_lahir',
            ]);

        $this->assertDatabaseCount('santris', 0);
    }

    public function test_nisn_must_be_unique(): void
    {
        Santri::factory()->create(['nisn' => '1234567890']);
        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->post('/parent/santri', [
                'nama_lengkap' => 'Ahmad Fauzan',
                'nisn' => '1234567890',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2013-05-14',
            ])
            ->assertSessionHasErrors(['nisn' => 'NISN sudah terdaftar.']);

        $this->assertDatabaseCount('santris', 1);
    }

    public function test_wali_only_sees_their_own_children_on_the_dashboard(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $otherWali = User::factory()->waliSantri()->create();

        Santri::factory()->create([
            'user_id' => $wali->id,
            'nama_lengkap' => 'Anak Wali Sendiri',
            'nisn' => '1111111111',
        ]);

        Santri::factory()->create([
            'user_id' => $otherWali->id,
            'nama_lengkap' => 'Anak Wali Lain',
            'nisn' => '2222222222',
        ]);

        $this->actingAs($wali)
            ->get('/parent/dashboard')
            ->assertOk()
            ->assertSee('Riwayat pendaftaran anak')
            ->assertSee('Anak Wali Sendiri')
            ->assertDontSee('Anak Wali Lain');
    }

    public function test_admin_cannot_register_a_child_through_the_parent_route(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/parent/santri', [
                'nama_lengkap' => 'Ahmad Fauzan',
                'nisn' => '1234567890',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2013-05-14',
            ])
            ->assertForbidden();
    }

    public function test_guest_cannot_register_a_child(): void
    {
        $this->post('/parent/santri', [
            'nama_lengkap' => 'Ahmad Fauzan',
            'nisn' => '1234567890',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2013-05-14',
        ])->assertRedirect(route('login'));
    }
}
