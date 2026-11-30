<?php

namespace Tests\Feature\Koperasi;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProdukManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_product(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.koperasi.index'))
            ->post(route('admin.koperasi.store'), [
                'nama_produk' => 'Kitab Fathul Qarib',
                'deskripsi' => 'Kitab fiqih dasar untuk santri.',
                'harga' => 45000,
                'stok' => 12,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.koperasi.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'nama_produk' => 'Kitab Fathul Qarib',
            'harga' => 45000,
            'stok' => 12,
            'is_active' => true,
        ]);
    }

    public function test_product_creation_is_validated(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.koperasi.index'))
            ->post(route('admin.koperasi.store'), [
                'nama_produk' => '',
                'harga' => 100,
                'stok' => -1,
            ])
            ->assertSessionHasErrors(['nama_produk', 'harga', 'stok']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_admin_can_update_a_product(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create([
            'nama_produk' => 'Produk Lama',
            'harga' => 10000,
            'stok' => 5,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.koperasi.index'))
            ->patch(route('admin.koperasi.update', $product), [
                'nama_produk' => 'Produk Baru',
                'deskripsi' => 'Deskripsi baru.',
                'harga' => 25000,
                'stok' => 8,
                'is_active' => 0,
            ])
            ->assertRedirect(route('admin.koperasi.index'))
            ->assertSessionHas('success');

        $product->refresh();

        $this->assertSame('Produk Baru', $product->nama_produk);
        $this->assertSame(25000, $product->harga);
        $this->assertSame(8, $product->stok);
        $this->assertFalse($product->is_active);
    }

    public function test_admin_can_delete_a_product_without_order_history(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.koperasi.index'))
            ->delete(route('admin.koperasi.destroy', $product))
            ->assertRedirect(route('admin.koperasi.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_product_with_order_history_is_deactivated_instead_of_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();
        OrderItem::factory()->create([
            'order_id' => Order::factory(),
            'product_id' => $product->id,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.koperasi.index'))
            ->delete(route('admin.koperasi.destroy', $product))
            ->assertRedirect(route('admin.koperasi.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('products', ['id' => $product->id, 'is_active' => false]);
        $this->assertDatabaseCount('order_items', 1);
    }

    public function test_wali_cannot_manage_products(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $product = Product::factory()->create();

        $this->actingAs($wali)
            ->from(route('parent.dashboard'))
            ->post(route('admin.koperasi.store'), [
                'nama_produk' => 'Produk Ilegal',
                'harga' => 10000,
                'stok' => 1,
            ])
            ->assertForbidden();

        $this->actingAs($wali)
            ->from(route('parent.dashboard'))
            ->patch(route('admin.koperasi.update', $product), [
                'nama_produk' => 'Diubah',
                'harga' => 10000,
                'stok' => 1,
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('products', 1);
        $this->assertSame($product->nama_produk, $product->fresh()->nama_produk);
    }
}
