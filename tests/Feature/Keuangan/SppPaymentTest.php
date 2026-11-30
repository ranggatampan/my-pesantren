<?php

namespace Tests\Feature\Keuangan;

use App\Enums\StatusTagihan;
use App\Models\Santri;
use App\Models\TagihanSpp;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SppPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_wali_can_pay_a_bill_using_the_wallet_balance(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $santri = Santri::factory()->diterima()->create(['user_id' => $wali->id]);
        $wallet = Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 500000]);
        $tagihan = TagihanSpp::factory()->create([
            'santri_id' => $santri->id,
            'nominal' => 450000,
        ]);

        $this->actingAs($wali)
            ->patch(route('parent.tagihan.bayar', $tagihan))
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHas('success');

        $this->assertSame(StatusTagihan::Lunas, $tagihan->fresh()->status);
        $this->assertNotNull($tagihan->fresh()->paid_at);
        $this->assertSame(50000, $wallet->fresh()->saldo);

        $this->assertDatabaseHas('transactions', [
            'wallet_id' => $wallet->id,
            'tagihan_spp_id' => $tagihan->id,
            'jenis' => 'bayar_spp',
            'nominal' => 450000,
            'status' => 'success',
        ]);
    }

    public function test_payment_fails_when_the_balance_is_not_enough(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $santri = Santri::factory()->diterima()->create(['user_id' => $wali->id]);
        $wallet = Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 100000]);
        $tagihan = TagihanSpp::factory()->create([
            'santri_id' => $santri->id,
            'nominal' => 450000,
        ]);

        $this->actingAs($wali)
            ->patch(route('parent.tagihan.bayar', $tagihan))
            ->assertSessionHasErrors('saldo');

        $this->assertSame(StatusTagihan::BelumDibayar, $tagihan->fresh()->status);
        $this->assertNull($tagihan->fresh()->paid_at);
        $this->assertSame(100000, $wallet->fresh()->saldo);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_a_paid_bill_cannot_be_paid_again(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $santri = Santri::factory()->diterima()->create(['user_id' => $wali->id]);
        $wallet = Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 500000]);
        $tagihan = TagihanSpp::factory()->lunas()->create([
            'santri_id' => $santri->id,
            'nominal' => 450000,
        ]);

        $this->actingAs($wali)
            ->patch(route('parent.tagihan.bayar', $tagihan))
            ->assertSessionHasErrors('tagihan');

        $this->assertSame(500000, $wallet->fresh()->saldo);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_wali_cannot_pay_another_wali_bill(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $otherWali = User::factory()->waliSantri()->create();
        $santri = Santri::factory()->diterima()->create(['user_id' => $otherWali->id]);
        $tagihan = TagihanSpp::factory()->create([
            'santri_id' => $santri->id,
            'nominal' => 450000,
        ]);

        Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 500000]);

        $this->actingAs($wali)
            ->patch(route('parent.tagihan.bayar', $tagihan))
            ->assertForbidden();

        $this->assertSame(StatusTagihan::BelumDibayar, $tagihan->fresh()->status);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_admin_cannot_pay_a_bill_through_the_parent_route(): void
    {
        $admin = User::factory()->admin()->create();
        $tagihan = TagihanSpp::factory()->create();

        $this->actingAs($admin)
            ->patch(route('parent.tagihan.bayar', $tagihan))
            ->assertForbidden();
    }

    public function test_guest_cannot_pay_a_bill(): void
    {
        $tagihan = TagihanSpp::factory()->create();

        $this->patch(route('parent.tagihan.bayar', $tagihan))
            ->assertRedirect(route('login'));
    }

    public function test_wali_only_sees_bills_for_their_own_children(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $ownSantri = Santri::factory()->diterima()->create([
            'user_id' => $wali->id,
            'nama_lengkap' => 'Anak Sendiri',
        ]);
        $otherSantri = Santri::factory()->diterima()->create([
            'nama_lengkap' => 'Anak Orang Lain',
        ]);

        TagihanSpp::factory()->create(['santri_id' => $ownSantri->id]);
        TagihanSpp::factory()->create([
            'santri_id' => $otherSantri->id,
            'bulan_tahun' => now()->addMonth()->format('Y-m'),
        ]);

        $this->actingAs($wali)
            ->get('/parent/dashboard')
            ->assertOk()
            ->assertSee('Anak Sendiri')
            ->assertDontSee('Anak Orang Lain');
    }
}
