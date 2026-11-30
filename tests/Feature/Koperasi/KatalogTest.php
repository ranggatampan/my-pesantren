<?php

namespace Tests\Feature\Koperasi;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_wali_only_sees_active_products_with_stock(): void
    {
        $wali = User::factory()->waliSantri()->create();

        Product::factory()->create(['nama_produk' => 'Beras Tersedia']);
        Product::factory()->nonaktif()->create(['nama_produk' => 'Produk Nonaktif']);
        Product::factory()->habis()->create(['nama_produk' => 'Produk Habis']);

        $this->actingAs($wali)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee('Koperasi Pondok')
            ->assertSee('Beras Tersedia')
            ->assertDontSee('Produk Nonaktif')
            ->assertDontSee('Produk Habis');
    }

    public function test_wali_dashboard_still_renders_finance_and_psb_sections(): void
    {
        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee('E-Wallet Santri')
            ->assertSee('Tagihan SPP')
            ->assertSee('Riwayat pendaftaran anak')
            ->assertSee('Daftarkan Santri Baru');
    }

    public function test_wali_order_history_is_listed_on_the_dashboard(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $order = Order::factory()->diproses()->create(['user_id' => $wali->id, 'total_harga' => 72000]);

        $this->actingAs($wali)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee('Pesanan saya')
            ->assertSee($order->kodePesanan())
            ->assertSee('Diproses');
    }

    public function test_admin_koperasi_page_shows_catalogue_and_incoming_orders(): void
    {
        $admin = User::factory()->admin()->create();
        $wali = User::factory()->waliSantri()->create(['name' => 'Wali Penguji']);
        Product::factory()->create(['nama_produk' => 'Seragam Santri']);
        $order = Order::factory()->create(['user_id' => $wali->id]);

        $this->actingAs($admin)
            ->get(route('admin.koperasi.index'))
            ->assertOk()
            ->assertSee('Manajemen Koperasi')
            ->assertSee('Seragam Santri')
            ->assertSee('Wali Penguji')
            ->assertSee($order->kodePesanan());
    }

    public function test_wali_cannot_open_the_admin_koperasi_page(): void
    {
        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->get(route('admin.koperasi.index'))
            ->assertForbidden();
    }
}
