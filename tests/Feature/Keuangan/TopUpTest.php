<?php

namespace Tests\Feature\Keuangan;

use App\Enums\StatusTransaksi;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class TopUpTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function topUpPayload(array $overrides = []): array
    {
        return array_merge([
            'nominal' => 250000,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_transfer' => UploadedFile::fake()->image('bukti-transfer.jpg'),
        ], $overrides);
    }

    public function test_wali_can_request_a_top_up(): void
    {
        Storage::fake('public');

        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->post('/parent/wallet/topup', $this->topUpPayload())
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHas('success');

        $wallet = Wallet::where('user_id', $wali->id)->first();

        $this->assertNotNull($wallet);
        $this->assertSame(0, $wallet->saldo);
        $this->assertDatabaseHas('transactions', [
            'wallet_id' => $wallet->id,
            'jenis' => 'topup',
            'nominal' => 250000,
            'status' => StatusTransaksi::Pending->value,
            'metode_pembayaran' => 'Transfer Bank',
        ]);

        $topUp = Transaction::query()->where('wallet_id', $wallet->id)->firstOrFail();

        $this->assertNotNull($topUp->bukti_transfer);
        $this->assertStringStartsWith('topup/bukti/', $topUp->bukti_transfer);
        Storage::disk('public')->assertExists($topUp->bukti_transfer);
    }

    public function test_top_up_requires_a_payment_method_and_proof(): void
    {
        Storage::fake('public');

        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->post('/parent/wallet/topup', ['nominal' => 250000])
            ->assertSessionHasErrors(['metode_pembayaran', 'bukti_transfer']);

        $this->assertDatabaseCount('transactions', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('topup/bukti'));
    }

    public function test_top_up_rejects_an_unsupported_payment_method(): void
    {
        Storage::fake('public');

        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->post('/parent/wallet/topup', $this->topUpPayload(['metode_pembayaran' => 'Bitcoin']))
            ->assertSessionHasErrors('metode_pembayaran');

        $this->assertDatabaseCount('transactions', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('topup/bukti'));
    }

    public function test_top_up_rejects_an_invalid_proof_file_type(): void
    {
        Storage::fake('public');

        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->post('/parent/wallet/topup', $this->topUpPayload([
                'bukti_transfer' => UploadedFile::fake()->create('bukti.txt', 100, 'text/plain'),
            ]))
            ->assertSessionHasErrors('bukti_transfer');

        $this->assertDatabaseCount('transactions', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('topup/bukti'));
    }

    public function test_top_up_rejects_an_oversized_proof_file(): void
    {
        Storage::fake('public');

        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->post('/parent/wallet/topup', $this->topUpPayload([
                'bukti_transfer' => UploadedFile::fake()->image('bukti-transfer.jpg')->size(3000),
            ]))
            ->assertSessionHasErrors('bukti_transfer');

        $this->assertDatabaseCount('transactions', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('topup/bukti'));
    }

    public function test_stored_proof_is_removed_when_saving_the_top_up_fails(): void
    {
        Storage::fake('public');
        $this->withoutExceptionHandling();

        Transaction::flushEventListeners();
        Transaction::creating(function (): void {
            throw new RuntimeException('Simulasi gagal menyimpan top up.');
        });

        $wali = User::factory()->waliSantri()->create();

        try {
            $this->actingAs($wali)->post('/parent/wallet/topup', $this->topUpPayload());
            $this->fail('Pengajuan top up seharusnya gagal saat penyimpanan gagal.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulasi gagal menyimpan top up.', $exception->getMessage());
        } finally {
            Transaction::flushEventListeners();
        }

        $this->assertDatabaseCount('transactions', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('topup/bukti'));
    }

    public function test_top_up_nominal_below_minimum_is_rejected(): void
    {
        Storage::fake('public');

        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->post('/parent/wallet/topup', $this->topUpPayload(['nominal' => 5000]))
            ->assertSessionHasErrors('nominal');

        $this->assertDatabaseCount('transactions', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('topup/bukti'));
    }

    public function test_admin_approval_adds_the_balance(): void
    {
        $admin = User::factory()->admin()->create();
        $wallet = Wallet::factory()->create(['saldo' => 100000]);
        $topUp = Transaction::factory()->create([
            'wallet_id' => $wallet->id,
            'nominal' => 250000,
            'status' => StatusTransaksi::Pending,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.topup.approve', $topUp))
            ->assertRedirect(route('admin.keuangan.index'))
            ->assertSessionHas('success');

        $this->assertSame(350000, $wallet->fresh()->saldo);
        $this->assertSame(StatusTransaksi::Success, $topUp->fresh()->status);
    }

    public function test_top_up_cannot_be_approved_twice(): void
    {
        $admin = User::factory()->admin()->create();
        $wallet = Wallet::factory()->create(['saldo' => 0]);
        $topUp = Transaction::factory()->create([
            'wallet_id' => $wallet->id,
            'nominal' => 250000,
            'status' => StatusTransaksi::Pending,
        ]);

        $this->actingAs($admin)->patch(route('admin.topup.approve', $topUp));
        $this->actingAs($admin)
            ->patch(route('admin.topup.approve', $topUp))
            ->assertSessionHasErrors('topup');

        $this->assertSame(250000, $wallet->fresh()->saldo);
    }

    public function test_admin_can_reject_a_top_up_without_changing_the_balance(): void
    {
        $admin = User::factory()->admin()->create();
        $wallet = Wallet::factory()->create(['saldo' => 50000]);
        $topUp = Transaction::factory()->create([
            'wallet_id' => $wallet->id,
            'nominal' => 250000,
            'status' => StatusTransaksi::Pending,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.topup.reject', $topUp))
            ->assertRedirect(route('admin.keuangan.index'))
            ->assertSessionHas('success');

        $this->assertSame(50000, $wallet->fresh()->saldo);
        $this->assertSame(StatusTransaksi::Failed, $topUp->fresh()->status);
    }

    public function test_admin_cannot_approve_a_spp_payment_transaction(): void
    {
        $admin = User::factory()->admin()->create();
        $payment = Transaction::factory()->bayarSpp()->create();

        $this->actingAs($admin)
            ->patch(route('admin.topup.approve', $payment))
            ->assertSessionHasErrors('topup');

        $this->assertSame(StatusTransaksi::Success, $payment->fresh()->status);
    }

    public function test_wali_cannot_approve_a_top_up(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $topUp = Transaction::factory()->create([
            'status' => StatusTransaksi::Pending,
        ]);

        $this->actingAs($wali)
            ->patch(route('admin.topup.approve', $topUp))
            ->assertForbidden();

        $this->assertSame(StatusTransaksi::Pending, $topUp->fresh()->status);
    }

    public function test_wali_can_see_finance_summary_on_dashboard(): void
    {
        $wali = User::factory()->waliSantri()->create();
        Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 125000]);

        $this->actingAs($wali)
            ->get('/parent/dashboard')
            ->assertOk()
            ->assertSee('E-Wallet Santri')
            ->assertSee('Rp 125.000');
    }

    public function test_wali_dashboard_shows_payment_details_and_proof_link(): void
    {
        Storage::fake('public');

        $wali = User::factory()->waliSantri()->create();
        $wallet = Wallet::factory()->create(['user_id' => $wali->id]);
        Storage::disk('public')->put('topup/bukti/bukti-wali.jpg', 'dummy');

        Transaction::factory()->create([
            'wallet_id' => $wallet->id,
            'nominal' => 150000,
            'status' => StatusTransaksi::Pending,
            'metode_pembayaran' => 'QRIS',
            'bukti_transfer' => 'topup/bukti/bukti-wali.jpg',
        ]);

        $this->actingAs($wali)
            ->get('/parent/dashboard')
            ->assertOk()
            ->assertSee('Salin No. Rekening')
            ->assertSee(config('pesantren.payment.account_number'))
            ->assertSee('QRIS')
            ->assertSee('Lihat bukti')
            ->assertSee(Storage::disk('public')->url('topup/bukti/bukti-wali.jpg'), false);
    }

    public function test_admin_can_view_the_finance_page(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $wallet = Wallet::factory()->create();
        Storage::disk('public')->put('topup/bukti/bukti-admin.jpg', 'dummy');

        Transaction::factory()->create([
            'wallet_id' => $wallet->id,
            'nominal' => 175000,
            'status' => StatusTransaksi::Pending,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_transfer' => 'topup/bukti/bukti-admin.jpg',
        ]);

        $this->actingAs($admin)
            ->get('/admin/keuangan')
            ->assertOk()
            ->assertSee('Request Top-Up Saldo')
            ->assertSee('Setujui')
            ->assertSee('Transfer Bank')
            ->assertSee('Lihat Bukti')
            ->assertSee(Storage::disk('public')->url('topup/bukti/bukti-admin.jpg'), false);

        $this->actingAs(User::factory()->waliSantri()->create())
            ->get('/admin/keuangan')
            ->assertForbidden();
    }

    public function test_admin_history_shows_a_dash_for_top_ups_without_proof(): void
    {
        $admin = User::factory()->admin()->create();
        $wallet = Wallet::factory()->create();

        Transaction::factory()->success()->create([
            'wallet_id' => $wallet->id,
            'nominal' => 200000,
        ]);

        $this->actingAs($admin)
            ->get('/admin/keuangan')
            ->assertOk()
            ->assertSee('—');
    }

    public function test_guest_cannot_request_a_top_up(): void
    {
        $this->post('/parent/wallet/topup', $this->topUpPayload())
            ->assertRedirect(route('login'));
    }
}
