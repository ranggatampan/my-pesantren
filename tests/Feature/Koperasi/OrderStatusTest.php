<?php

namespace Tests\Feature\Koperasi;

use App\Enums\StatusPesanan;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_move_a_pending_order_to_diproses(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.koperasi.index'))
            ->patch(route('admin.koperasi.pesanan.status', $order), ['status' => 'diproses'])
            ->assertRedirect(route('admin.koperasi.index'))
            ->assertSessionHas('success');

        $this->assertSame(StatusPesanan::Diproses, $order->fresh()->status);
    }

    public function test_admin_can_complete_a_processed_order(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->diproses()->create();

        $this->actingAs($admin)
            ->from(route('admin.koperasi.index'))
            ->patch(route('admin.koperasi.pesanan.status', $order), ['status' => 'selesai'])
            ->assertRedirect(route('admin.koperasi.index'));

        $this->assertSame(StatusPesanan::Selesai, $order->fresh()->status);
    }

    public function test_invalid_status_transition_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->selesai()->create();

        $this->actingAs($admin)
            ->from(route('admin.koperasi.index'))
            ->patch(route('admin.koperasi.pesanan.status', $order), ['status' => 'pending'])
            ->assertSessionHasErrors('status');

        $this->assertSame(StatusPesanan::Selesai, $order->fresh()->status);
    }

    public function test_cancelling_an_order_refunds_the_wallet_and_restores_stock(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $wallet = Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 100000]);
        $product = Product::factory()->create(['harga' => 50000, 'stok' => 10]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($wali)
            ->post(route('parent.koperasi.beli', $product), ['jumlah' => 2])
            ->assertSessionHas('success');

        $order = Order::query()->sole();
        $this->assertSame(0, $wallet->fresh()->saldo);
        $this->assertSame(8, $product->fresh()->stok);

        $this->actingAs($admin)
            ->from(route('admin.koperasi.index'))
            ->patch(route('admin.koperasi.pesanan.status', $order), ['status' => 'dibatalkan'])
            ->assertRedirect(route('admin.koperasi.index'))
            ->assertSessionHas('success');

        $this->assertSame(StatusPesanan::Dibatalkan, $order->fresh()->status);
        $this->assertSame(100000, $wallet->fresh()->saldo);
        $this->assertSame(10, $product->fresh()->stok);

        $this->assertDatabaseHas('transactions', [
            'order_id' => $order->id,
            'jenis' => 'belanja_koperasi',
            'status' => 'failed',
        ]);
    }

    public function test_cancelling_twice_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->dibatalkan()->create();

        $this->actingAs($admin)
            ->from(route('admin.koperasi.index'))
            ->patch(route('admin.koperasi.pesanan.status', $order), ['status' => 'dibatalkan'])
            ->assertSessionHasErrors('status');
    }

    public function test_wali_cannot_change_an_order_status(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $order = Order::factory()->create(['user_id' => $wali->id]);

        $this->actingAs($wali)
            ->from(route('parent.dashboard'))
            ->patch(route('admin.koperasi.pesanan.status', $order), ['status' => 'selesai'])
            ->assertForbidden();

        $this->assertSame(StatusPesanan::Pending, $order->fresh()->status);
    }
}
