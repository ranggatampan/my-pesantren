<?php

namespace Tests\Feature\Koperasi;

use App\Enums\StatusPesanan;
use App\Models\KoperasiSetting;
use App\Models\Order;
use App\Models\Product;
use App\Models\Santri;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LandingCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_displays_active_database_products_and_cart_drawer(): void
    {
        Product::factory()->create([
            'nama_produk' => 'Kopi Arabika Santri',
            'harga' => 45000,
            'stok' => 12,
        ]);
        Product::factory()->habis()->create(['nama_produk' => 'Produk Habis']);
        Product::factory()->nonaktif()->create(['nama_produk' => 'Produk Nonaktif']);

        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('Kopi Arabika Santri')
            ->assertSee('Stok 12')
            ->assertDontSee('Produk Habis')
            ->assertDontSee('Produk Nonaktif')
            ->assertSee('kopontren-cart-modal', false)
            ->assertSee(route('kopontren.checkout'));
    }

    public function test_public_buyer_can_checkout_ambil_pondok_and_stock_deducts_on_admin_approval(): void
    {
        Storage::fake('public');

        $product = Product::factory()->create([
            'nama_produk' => 'Kopi Arabika Santri',
            'harga' => 45000,
            'stok' => 10,
        ]);
        $admin = User::factory()->admin()->create();

        $this->post(route('kopontren.checkout'), [
            '_form' => 'kopontren_checkout',
            'items' => [
                ['product_id' => $product->id, 'jumlah' => 2],
            ],
            'tipe_pembeli' => 'umum',
            'nama_pemesan' => 'Budi Santoso',
            'no_hp_pemesan' => '081234567890',
            'metode_pengambilan' => 'ambil_pondok',
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_pembayaran' => UploadedFile::fake()->image('bukti.jpg'),
        ])
            ->assertRedirect(route('landing').'#kopontren')
            ->assertSessionHas('checkout_success', true);

        $order = Order::query()->sole();

        $this->assertNull($order->user_id);
        $this->assertSame('umum', $order->tipe_pembeli);
        $this->assertSame('Budi Santoso', $order->nama_pemesan);
        $this->assertSame('ambil_pondok', $order->metode_pengambilan);
        $this->assertSame(90000, $order->subtotal);
        $this->assertSame(0, $order->ongkir);
        $this->assertSame(90000, $order->total_harga);
        $this->assertFalse($order->stok_dikurangi);
        $this->assertSame(StatusPesanan::Pending, $order->status);
        Storage::disk('public')->assertExists($order->bukti_pembayaran);

        // Stock is still 10 before admin approves
        $this->assertSame(10, $product->fresh()->stok);

        // Admin approves (Setujui -> diproses) and stock reduces atomically
        $this->actingAs($admin)
            ->from(route('admin.koperasi.index'))
            ->patch(route('admin.koperasi.pesanan.status', $order), ['status' => 'diproses'])
            ->assertRedirect(route('admin.koperasi.index'))
            ->assertSessionHas('success');

        $this->assertSame(8, $product->fresh()->stok);
        $this->assertTrue($order->fresh()->stok_dikurangi);
        $this->assertSame(StatusPesanan::Diproses, $order->fresh()->status);
    }

    public function test_rejecting_unpaid_transfer_order_does_not_inflate_stock(): void
    {
        Storage::fake('public');

        $product = Product::factory()->create(['harga' => 50000, 'stok' => 5]);
        $admin = User::factory()->admin()->create();

        $this->post(route('kopontren.checkout'), [
            'items' => [['product_id' => $product->id, 'jumlah' => 2]],
            'tipe_pembeli' => 'umum',
            'nama_pemesan' => 'Siti Aminah',
            'no_hp_pemesan' => '081234567891',
            'metode_pengambilan' => 'ambil_pondok',
            'metode_pembayaran' => 'QRIS',
            'bukti_pembayaran' => UploadedFile::fake()->image('qris.png'),
        ])->assertSessionHasNoErrors();

        $order = Order::query()->sole();

        $this->actingAs($admin)
            ->from(route('admin.koperasi.index'))
            ->patch(route('admin.koperasi.pesanan.status', $order), ['status' => 'dibatalkan'])
            ->assertRedirect(route('admin.koperasi.index'));

        $this->assertSame(StatusPesanan::Dibatalkan, $order->fresh()->status);
        $this->assertSame(5, $product->fresh()->stok);
    }

    public function test_delivery_outside_max_radius_is_rejected_by_server_haversine_and_cleans_proof(): void
    {
        Storage::fake('public');

        KoperasiSetting::query()->create([
            'promo_mode' => 'normal',
            'promo_aktif' => true,
            'tarif_normal' => 10000,
            'max_radius_km' => 5.0,
            'pondok_latitude' => -6.9215000,
            'pondok_longitude' => 106.9270000,
        ]);

        $product = Product::factory()->create(['harga' => 45000, 'stok' => 10]);

        // Coordinates ~100+ km away in Jakarta
        $this->post(route('kopontren.checkout'), [
            'items' => [['product_id' => $product->id, 'jumlah' => 1]],
            'tipe_pembeli' => 'umum',
            'nama_pemesan' => 'Pembeli Jauh',
            'no_hp_pemesan' => '081234567892',
            'metode_pengambilan' => 'delivery',
            'alamat_pengiriman' => 'Jakarta Pusat',
            'latitude' => -6.2000000,
            'longitude' => 106.8166660,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_pembayaran' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertSessionHasErrors('lokasi');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('koperasi/bukti'));
    }

    public function test_all_promo_ongkir_modes_calculate_shipping_accurately_on_server(): void
    {
        Storage::fake('public');

        $product = Product::factory()->create(['harga' => 60000, 'stok' => 50]);

        // ~1.11 km away from pondok (-6.9215, 106.9270)
        $nearLat = -6.9115000;
        $nearLng = 106.9270000;

        // 1. gratis_radius <= 3 km -> Rp 0
        $setting = KoperasiSetting::query()->create([
            'promo_mode' => 'gratis_radius',
            'promo_aktif' => true,
            'tarif_normal' => 12000,
            'promo_radius_km' => 3.0,
            'promo_min_belanja' => 100000,
            'tarif_flat_promo' => 5000,
            'max_radius_km' => 15.0,
            'pondok_latitude' => -6.9215000,
            'pondok_longitude' => 106.9270000,
        ]);

        $this->post(route('kopontren.checkout'), [
            'items' => [['product_id' => $product->id, 'jumlah' => 1]],
            'tipe_pembeli' => 'umum',
            'nama_pemesan' => 'Dekat',
            'no_hp_pemesan' => '081234567890',
            'metode_pengambilan' => 'delivery',
            'alamat_pengiriman' => 'Dekat Pondok',
            'latitude' => $nearLat,
            'longitude' => $nearLng,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_pembayaran' => UploadedFile::fake()->image('b1.jpg'),
        ])->assertSessionHasNoErrors();

        $order1 = Order::query()->latest('id')->firstOrFail();
        $this->assertSame(0, $order1->ongkir);
        $this->assertSame(60000, $order1->total_harga);

        // 2. gratis_min_belanja >= 100000 (subtotal 120000 -> Rp 0)
        $setting->update(['promo_mode' => 'gratis_min_belanja']);

        $this->post(route('kopontren.checkout'), [
            'items' => [['product_id' => $product->id, 'jumlah' => 2]],
            'tipe_pembeli' => 'umum',
            'nama_pemesan' => 'Belanja Banyak',
            'no_hp_pemesan' => '081234567890',
            'metode_pengambilan' => 'delivery',
            'alamat_pengiriman' => 'Dekat Pondok',
            'latitude' => $nearLat,
            'longitude' => $nearLng,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_pembayaran' => UploadedFile::fake()->image('b2.jpg'),
        ])->assertSessionHasNoErrors();

        $order2 = Order::query()->latest('id')->firstOrFail();
        $this->assertSame(0, $order2->ongkir);
        $this->assertSame(120000, $order2->total_harga);

        // 3. flat_promo -> 5000
        $setting->update(['promo_mode' => 'flat_promo']);

        $this->post(route('kopontren.checkout'), [
            'items' => [['product_id' => $product->id, 'jumlah' => 1]],
            'tipe_pembeli' => 'umum',
            'nama_pemesan' => 'Flat Promo',
            'no_hp_pemesan' => '081234567890',
            'metode_pengambilan' => 'delivery',
            'alamat_pengiriman' => 'Dekat Pondok',
            'latitude' => $nearLat,
            'longitude' => $nearLng,
            'metode_pembayaran' => 'QRIS',
            'bukti_pembayaran' => UploadedFile::fake()->image('b3.jpg'),
        ])->assertSessionHasNoErrors();

        $order3 = Order::query()->latest('id')->firstOrFail();
        $this->assertSame(5000, $order3->ongkir);
        $this->assertSame(65000, $order3->total_harga);
    }

    public function test_guest_can_checkout_for_santri_at_pondok_without_shipping_fee(): void
    {
        Storage::fake('public');

        $product = Product::factory()->create(['harga' => 85000, 'stok' => 5]);

        $this->post(route('kopontren.checkout'), [
            'items' => [['product_id' => $product->id, 'jumlah' => 1]],
            'tipe_pembeli' => 'titip_santri',
            'nama_pemesan' => 'Pak Hasan',
            'no_hp_pemesan' => '081234567895',
            'nama_santri_tujuan' => 'Ahmad Hasan - Kelas 8A',
            'metode_pengambilan' => 'asrama',
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_pembayaran' => UploadedFile::fake()->image('titip.jpg'),
        ])->assertSessionHasNoErrors();

        $order = Order::query()->sole();
        $this->assertSame('titip_santri', $order->tipe_pembeli);
        $this->assertSame('Ahmad Hasan - Kelas 8A', $order->nama_santri_tujuan);
        $this->assertSame('asrama', $order->metode_pengambilan);
        $this->assertSame(0, $order->ongkir);
        $this->assertSame(85000, $order->total_harga);
    }

    public function test_logged_in_wali_can_checkout_from_landing_using_ewallet_and_cancel_refunds(): void
    {
        $wali = User::factory()->waliSantri()->create();
        $santri = Santri::factory()->diterima()->create([
            'user_id' => $wali->id,
            'nama_lengkap' => 'Zaid Al-Farisi',
            'jenjang_tujuan' => 'MTs / SMP Islam',
        ]);
        $wallet = Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 200000]);
        $product = Product::factory()->create(['harga' => 78000, 'stok' => 10]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($wali)
            ->post(route('kopontren.checkout'), [
                'items' => [['product_id' => $product->id, 'jumlah' => 2]],
                'tipe_pembeli' => 'wali_santri',
                'santri_id' => $santri->id,
                'metode_pengambilan' => 'asrama',
                'metode_pembayaran' => 'E-Wallet',
            ])
            ->assertRedirect(route('landing').'#kopontren')
            ->assertSessionHas('checkout_success', true);

        $order = Order::query()->sole();
        $this->assertSame($wali->id, $order->user_id);
        $this->assertSame($santri->id, $order->santri_id);
        $this->assertTrue($order->stok_dikurangi);
        $this->assertSame(44000, $wallet->fresh()->saldo);
        $this->assertSame(8, $product->fresh()->stok);

        // Cancel restores both wallet and stock
        $this->actingAs($admin)
            ->patch(route('admin.koperasi.pesanan.status', $order), ['status' => 'dibatalkan'])
            ->assertSessionHasNoErrors();

        $this->assertSame(200000, $wallet->fresh()->saldo);
        $this->assertSame(10, $product->fresh()->stok);
    }

    public function test_locked_wali_cannot_use_ewallet_on_landing_checkout(): void
    {
        $wali = User::factory()->waliSantri()->create();
        Santri::factory()->create(['user_id' => $wali->id]); // pending verification
        Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 500000]);
        $product = Product::factory()->create(['harga' => 45000, 'stok' => 10]);

        $this->actingAs($wali)
            ->post(route('kopontren.checkout'), [
                'items' => [['product_id' => $product->id, 'jumlah' => 1]],
                'tipe_pembeli' => 'wali_santri',
                'metode_pengambilan' => 'asrama',
                'metode_pembayaran' => 'E-Wallet',
            ])
            ->assertSessionHasErrors('metode_pembayaran');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_admin_can_update_koperasi_promo_settings_and_see_delivery_maps_link(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->patch(route('admin.koperasi.pengaturan.update'), [
                'promo_mode' => 'flat_promo',
                'promo_aktif' => 1,
                'tarif_normal' => 12000,
                'promo_radius_km' => 4,
                'promo_min_belanja' => 150000,
                'tarif_flat_promo' => 4000,
                'max_radius_km' => 20,
                'pondok_latitude' => -6.9215,
                'pondok_longitude' => 106.927,
            ])
            ->assertForbidden();

        $this->actingAs($admin)
            ->from(route('admin.koperasi.index'))
            ->patch(route('admin.koperasi.pengaturan.update'), [
                'promo_mode' => 'flat_promo',
                'promo_aktif' => 1,
                'tarif_normal' => 12000,
                'promo_radius_km' => 4,
                'promo_min_belanja' => 150000,
                'tarif_flat_promo' => 4000,
                'max_radius_km' => 20,
                'pondok_latitude' => -6.9215,
                'pondok_longitude' => 106.927,
            ])
            ->assertRedirect(route('admin.koperasi.index'))
            ->assertSessionHas('success');

        $setting = KoperasiSetting::current();
        $this->assertSame('flat_promo', $setting->promo_mode);
        $this->assertSame(4000, $setting->tarif_flat_promo);

        $order = Order::factory()->create([
            'user_id' => null,
            'tipe_pembeli' => 'umum',
            'nama_pemesan' => 'Pelanggan Delivery',
            'no_hp_pemesan' => '081234567890',
            'metode_pengambilan' => 'delivery',
            'alamat_pengiriman' => 'Jl. Melati No. 5',
            'latitude' => -6.9150000,
            'longitude' => 106.9250000,
            'jarak_km' => 0.75,
            'subtotal' => 45000,
            'ongkir' => 4000,
            'total_harga' => 49000,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_pembayaran' => 'koperasi/bukti/test.jpg',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.koperasi.index'))
            ->assertOk()
            ->assertSee('Pelanggan Delivery')
            ->assertSee('Buka di Maps')
            ->assertSee('https://www.google.com/maps?q=-6.915,106.925', false)
            ->assertSee('Lihat Bukti')
            ->assertSee('Setujui')
            ->assertSee('Tolak');
    }

    public function test_checkout_endpoint_is_rate_limited(): void
    {
        Storage::fake('public');

        $product = Product::factory()->create(['harga' => 20000, 'stok' => 50]);

        for ($i = 1; $i <= 10; $i++) {
            $this->post(route('kopontren.checkout'), [
                'items' => [['product_id' => $product->id, 'jumlah' => 1]],
                'tipe_pembeli' => 'umum',
                'nama_pemesan' => "Pembeli {$i}",
                'no_hp_pemesan' => '081234567890',
                'metode_pengambilan' => 'ambil_pondok',
                'metode_pembayaran' => 'Transfer Bank',
                'bukti_pembayaran' => UploadedFile::fake()->image("b{$i}.jpg"),
            ])->assertSessionHasNoErrors();
        }

        $this->post(route('kopontren.checkout'), [
            'items' => [['product_id' => $product->id, 'jumlah' => 1]],
            'tipe_pembeli' => 'umum',
            'nama_pemesan' => 'Pembeli 11',
            'no_hp_pemesan' => '081234567890',
            'metode_pengambilan' => 'ambil_pondok',
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_pembayaran' => UploadedFile::fake()->image('b11.jpg'),
        ])->assertStatus(429);
    }
}
