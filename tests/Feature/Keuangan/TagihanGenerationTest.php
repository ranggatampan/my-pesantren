<?php

namespace Tests\Feature\Keuangan;

use App\Models\Santri;
use App\Models\TagihanSpp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagihanGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_generate_a_bill_for_an_accepted_santri(): void
    {
        $admin = User::factory()->admin()->create();
        $santri = Santri::factory()->diterima()->create();
        $periode = now()->format('Y-m');

        $this->actingAs($admin)
            ->post('/admin/tagihan', [
                'santri_id' => $santri->id,
                'bulan_tahun' => $periode,
                'nominal' => 450000,
            ])
            ->assertRedirect(route('admin.keuangan.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('tagihan_spps', [
            'santri_id' => $santri->id,
            'bulan_tahun' => $periode,
            'nominal' => 450000,
            'status' => 'belum_dibayar',
        ]);
    }

    public function test_a_bill_cannot_be_generated_for_a_santri_who_is_not_accepted(): void
    {
        $admin = User::factory()->admin()->create();
        $santri = Santri::factory()->create();

        $this->actingAs($admin)
            ->post('/admin/tagihan', [
                'santri_id' => $santri->id,
                'bulan_tahun' => now()->format('Y-m'),
                'nominal' => 450000,
            ])
            ->assertSessionHasErrors('santri_id');

        $this->assertDatabaseCount('tagihan_spps', 0);
    }

    public function test_the_same_period_cannot_be_billed_twice(): void
    {
        $admin = User::factory()->admin()->create();
        $santri = Santri::factory()->diterima()->create();

        TagihanSpp::factory()->create([
            'santri_id' => $santri->id,
            'bulan_tahun' => now()->format('Y-m'),
        ]);

        $this->actingAs($admin)
            ->post('/admin/tagihan', [
                'santri_id' => $santri->id,
                'bulan_tahun' => now()->format('Y-m'),
                'nominal' => 450000,
            ])
            ->assertSessionHasErrors('bulan_tahun');

        $this->assertDatabaseCount('tagihan_spps', 1);
    }

    public function test_the_period_cannot_be_before_the_current_month(): void
    {
        $admin = User::factory()->admin()->create();
        $santri = Santri::factory()->diterima()->create();

        $this->actingAs($admin)
            ->post('/admin/tagihan', [
                'santri_id' => $santri->id,
                'bulan_tahun' => now()->subMonth()->format('Y-m'),
                'nominal' => 450000,
            ])
            ->assertSessionHasErrors('bulan_tahun');

        $this->assertDatabaseCount('tagihan_spps', 0);
    }

    public function test_wali_cannot_generate_a_bill(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $santri = Santri::factory()->diterima()->create(['user_id' => $wali->id]);

        $this->actingAs($wali)
            ->post('/admin/tagihan', [
                'santri_id' => $santri->id,
                'bulan_tahun' => now()->format('Y-m'),
                'nominal' => 450000,
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('tagihan_spps', 0);
    }

    public function test_guest_cannot_generate_a_bill(): void
    {
        $santri = Santri::factory()->diterima()->create();

        $this->post('/admin/tagihan', [
            'santri_id' => $santri->id,
            'bulan_tahun' => now()->format('Y-m'),
            'nominal' => 450000,
        ])->assertRedirect(route('login'));
    }
}
