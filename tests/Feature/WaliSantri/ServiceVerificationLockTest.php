<?php

namespace Tests\Feature\WaliSantri;

use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceVerificationLockTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_hides_services_while_registration_is_pending(): void
    {
        $wali = User::factory()->waliSantri()->create();
        Santri::factory()->create([
            'user_id' => $wali->id,
            'nama_lengkap' => 'Ahmad Fauzan',
        ]);

        $this->actingAs($wali)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee('Status Verifikasi Pendaftaran')
            ->assertSee('Riwayat pendaftaran anak')
            ->assertSee('Daftarkan Santri Baru')
            ->assertDontSee('id="keuangan"', false)
            ->assertDontSee('id="tagihan-spp"', false)
            ->assertDontSee('id="koperasi"', false)
            ->assertDontSee('id="donasi"', false)
            ->assertDontSee('Request Top-Up')
            ->assertDontSee('Bayar pakai Saldo')
            ->assertDontSee('Salurkan kebaikan');
    }

    public function test_dashboard_shows_services_when_a_santri_is_accepted(): void
    {
        $wali = User::factory()->waliSantri()->create();
        Santri::factory()->diterima()->create(['user_id' => $wali->id]);

        $this->actingAs($wali)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertDontSee('Status Verifikasi Pendaftaran')
            ->assertSee('id="keuangan"', false)
            ->assertSee('id="tagihan-spp"', false)
            ->assertSee('id="koperasi"', false)
            ->assertSee('id="donasi"', false)
            ->assertSee('E-Wallet Santri')
            ->assertSee('Tagihan SPP');
    }

    public function test_dashboard_shows_services_when_the_wali_has_no_santri(): void
    {
        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertDontSee('Status Verifikasi Pendaftaran')
            ->assertSee('E-Wallet Santri')
            ->assertSee('Tagihan SPP');
    }

    public function test_dashboard_shows_services_when_at_least_one_santri_is_accepted(): void
    {
        $wali = User::factory()->waliSantri()->create();
        Santri::factory()->diterima()->create(['user_id' => $wali->id]);
        Santri::factory()->create(['user_id' => $wali->id]);

        $this->actingAs($wali)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertDontSee('Status Verifikasi Pendaftaran')
            ->assertSee('E-Wallet Santri')
            ->assertSee('Tagihan SPP');
    }
}
