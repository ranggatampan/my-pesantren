<?php

namespace Tests\Feature\Koperasi;

use App\Enums\StatusPesanan;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_wali_can_buy_a_product_using_the_wallet_balance(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $wallet = Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 200000]);
        $product = Product::factory()->create([
            'nama_produk' => 'Beras Premium',
            'harga' => 50000,
            'stok' => 10,
        ]);

        $this->actingAs($wali)
            ->post(route('parent.koperasi.beli', $product), ['jumlah' => 2])
            ->assertRedirect(route('parent.dashboard').'#koperasi')
            ->assertSessionHas('success');

        $this->assertSame(100000, $wallet->fresh()->saldo);
        $this->assertSame(8, $product->fresh()->stok);

        $order = Order::query()->sole();
        $this->assertSame($wali->id, $order->user_id);
        $this->assertSame(100000, $order->total_harga);
        $this->assertSame(StatusPesanan::Pending, $order->status);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'jumlah' => 2,
            'subtotal' => 100000,
        ]);

        $this->assertDatabaseHas('transactions', [
            'wallet_id' => $wallet->id,
            'order_id' => $order->id,
            'jenis' => 'belanja_koperasi',
            'nominal' => 100000,
            'status' => 'success',
        ]);
    }

    public function test_checkout_rolls_back_when_the_balance_is_not_enough(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $wallet = Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 30000]);
        $product = Product::factory()->create(['harga' => 50000, 'stok' => 10]);

        $this->actingAs($wali)
            ->post(route('parent.koperasi.beli', $product), ['jumlah' => 1])
            ->assertSessionHasErrors('saldo');

        $this->assertSame(30000, $wallet->fresh()->saldo);
        $this->assertSame(10, $product->fresh()->stok);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_checkout_fails_when_the_stock_is_not_enough(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $wallet = Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 500000]);
        $product = Product::factory()->create(['harga' => 50000, 'stok' => 1]);

        $this->actingAs($wali)
            ->post(route('parent.koperasi.beli', $product), ['jumlah' => 2])
            ->assertSessionHasErrors('jumlah');

        $this->assertSame(500000, $wallet->fresh()->saldo);
        $this->assertSame(1, $product->fresh()->stok);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_inactive_product_cannot_be_purchased(): void
    {
        $wali = User::factory()->waliSantri()->create();
        Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 500000]);
        $product = Product::factory()->nonaktif()->create(['harga' => 50000, 'stok' => 10]);

        $this->actingAs($wali)
            ->post(route('parent.koperasi.beli', $product), ['jumlah' => 1])
            ->assertSessionHasErrors('produk');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_fails_gracefully_when_the_wali_has_no_wallet_yet(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $product = Product::factory()->create(['harga' => 50000, 'stok' => 10]);

        $this->actingAs($wali)
            ->post(route('parent.koperasi.beli', $product), ['jumlah' => 1])
            ->assertSessionHasErrors('saldo');

        $this->assertDatabaseCount('wallets', 0);
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(10, $product->fresh()->stok);
    }

    public function test_jumlah_is_required_and_must_be_positive(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $product = Product::factory()->create();

        $this->actingAs($wali)
            ->post(route('parent.koperasi.beli', $product), ['jumlah' => 0])
            ->assertSessionHasErrors('jumlah');
    }

    public function test_admin_cannot_checkout(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();

        $this->actingAs($admin)
            ->post(route('parent.koperasi.beli', $product), ['jumlah' => 1])
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $product = Product::factory()->create();

        $this->post(route('parent.koperasi.beli', $product), ['jumlah' => 1])
            ->assertRedirect(route('login'));
    }
}
