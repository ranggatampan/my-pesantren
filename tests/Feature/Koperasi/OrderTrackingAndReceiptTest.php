<?php

namespace Tests\Feature\Koperasi;

use App\Enums\StatusPesanan;
use App\Models\Order;
use App\Models\Product;
use App\Models\Santri;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderTrackingAndReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_flashes_receipt_once_and_renders_receipt_modal_with_config_whatsapp(): void
    {
        Storage::fake('public');

        $product = Product::factory()->create([
            'nama_produk' => 'Kopi Arabika Santri',
            'harga' => 45000,
            'stok' => 10,
        ]);

        $response = $this->post(route('kopontren.checkout'), [
            'items' => [['product_id' => $product->id, 'jumlah' => 2]],
            'tipe_pembeli' => 'umum',
            'nama_pemesan' => 'Ahmad Fauzi',
            'no_hp_pemesan' => '081234567890',
            'metode_pengambilan' => 'ambil_pondok',
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_pembayaran' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $order = Order::query()->sole();

        $response
            ->assertRedirect(route('landing').'#kopontren')
            ->assertSessionHas('kopontren_receipt', function (array $receipt) use ($order): bool {
                return $receipt['kode_invoice'] === $order->kodePesanan()
                    && $receipt['nama_pemesan'] === 'Ahmad Fauzi'
                    && $receipt['total_harga'] === 90000
                    && str_contains((string) $receipt['whatsapp_admin_url'], 'https://wa.me/6281234567890');
            });

        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('kopontren-receipt-modal', false)
            ->assertSee($order->kodePesanan())
            ->assertSee('Salin Kode Invoice')
            ->assertSee('Lacak Pesanan Ini')
            ->assertSee('Hubungi Admin via WhatsApp');

        // Flash session must not reappear on subsequent refresh
        $this->get(route('landing'))
            ->assertOk()
            ->assertDontSee('kopontren-receipt-modal', false);
    }

    public function test_public_tracking_normalizes_phone_numbers_and_returns_explicit_json(): void
    {
        $product = Product::factory()->create(['nama_produk' => 'Madu Hutan Asli', 'harga' => 85000]);
        $order = Order::factory()->create([
            'user_id' => null,
            'tipe_pembeli' => 'umum',
            'nama_pemesan' => 'Siti Aminah',
            'no_hp_pemesan' => '081234567890',
            'metode_pengambilan' => 'delivery',
            'alamat_pengiriman' => 'Jl. Merdeka No. 1',
            'jarak_km' => 2.5,
            'subtotal' => 85000,
            'ongkir' => 5000,
            'total_harga' => 90000,
            'status' => StatusPesanan::Diproses,
            'status_pengiriman' => 'dalam_pengantaran',
            'riwayat_status' => [
                ['status' => 'menunggu_verifikasi', 'label' => 'Menunggu Verifikasi', 'catatan' => null, 'timestamp' => now()->subMinutes(10)->toIso8601String()],
                ['status' => 'disiapkan', 'label' => 'Disetujui & Disiapkan', 'catatan' => null, 'timestamp' => now()->subMinutes(5)->toIso8601String()],
                ['status' => 'dalam_pengantaran', 'label' => 'Kurir Menuju Alamat', 'catatan' => null, 'timestamp' => now()->toIso8601String()],
            ],
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'jumlah' => 1,
            'subtotal' => 85000,
        ]);

        foreach (['081234567890', '+62 812-3456-7890', '6281234567890', '62081234567890'] as $variant) {
            $this->getJson(route('kopontren.lacak', [
                'kode_invoice' => $order->kodePesanan(),
                'no_hp_pemesan' => $variant,
            ]))
                ->assertOk()
                ->assertJsonPath('kode_invoice', $order->kodePesanan())
                ->assertJsonPath('status_pengiriman', 'dalam_pengantaran')
                ->assertJsonPath('status_label', 'Kurir Menuju Alamat')
                ->assertJsonPath('items.0.nama', 'Madu Hutan Asli')
                ->assertJsonMissingPath('user_id')
                ->assertJsonMissingPath('bukti_pembayaran');
        }
    }

    public function test_public_tracking_returns_404_when_phone_or_invoice_does_not_match(): void
    {
        $order = Order::factory()->create([
            'user_id' => null,
            'no_hp_pemesan' => '081234567890',
        ]);

        $this->getJson(route('kopontren.lacak', [
            'kode_invoice' => $order->kodePesanan(),
            'no_hp_pemesan' => '089999999999',
        ]))
            ->assertNotFound()
            ->assertJsonPath('message', 'Pesanan tidak ditemukan. Pastikan nomor invoice dan nomor WhatsApp sesuai.');

        $this->getJson(route('kopontren.lacak', [
            'kode_invoice' => 'INV-999999',
            'no_hp_pemesan' => '081234567890',
        ]))->assertNotFound();
    }

    public function test_public_tracking_endpoint_is_rate_limited(): void
    {
        $order = Order::factory()->create(['no_hp_pemesan' => '081234567890']);

        for ($i = 1; $i <= 20; $i++) {
            $this->getJson(route('kopontren.lacak', [
                'kode_invoice' => $order->kodePesanan(),
                'no_hp_pemesan' => '081234567890',
            ]))->assertOk();
        }

        $this->getJson(route('kopontren.lacak', [
            'kode_invoice' => $order->kodePesanan(),
            'no_hp_pemesan' => '081234567890',
        ]))->assertStatus(429);
    }

    public function test_admin_contextual_shipping_substage_transitions_and_guards(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['stok' => 10]);

        $deliveryOrder = Order::factory()->create([
            'user_id' => null,
            'metode_pengambilan' => 'delivery',
            'no_hp_pemesan' => '081234567890',
            'stok_dikurangi' => false,
            'status' => StatusPesanan::Pending,
            'status_pengiriman' => 'menunggu_verifikasi',
        ]);
        $deliveryOrder->items()->create([
            'product_id' => $product->id,
            'jumlah' => 2,
            'subtotal' => 100000,
        ]);

        // 1. Setujui -> Diproses (disiapkan), deducts stock
        $this->actingAs($admin)
            ->patch(route('admin.koperasi.pesanan.status', $deliveryOrder), [
                'status' => 'diproses',
                'status_pengiriman' => 'disiapkan',
            ])
            ->assertSessionHasNoErrors();

        $deliveryOrder->refresh();
        $this->assertSame(StatusPesanan::Diproses, $deliveryOrder->status);
        $this->assertSame('disiapkan', $deliveryOrder->status_pengiriman);
        $this->assertSame(8, $product->fresh()->stok);

        // 2. Diproses -> Diproses WITHOUT explicit status_pengiriman must be rejected
        $this->actingAs($admin)
            ->patch(route('admin.koperasi.pesanan.status', $deliveryOrder), [
                'status' => 'diproses',
            ])
            ->assertSessionHasErrors('status');

        // 3. Diproses -> Diproses with mismatched sub-stage (siap_diambil for delivery) must be rejected
        $this->actingAs($admin)
            ->patch(route('admin.koperasi.pesanan.status', $deliveryOrder), [
                'status' => 'diproses',
                'status_pengiriman' => 'siap_diambil',
            ])
            ->assertSessionHasErrors('status_pengiriman');

        // 4. Valid sub-stage: dalam_pengantaran
        $this->actingAs($admin)
            ->patch(route('admin.koperasi.pesanan.status', $deliveryOrder), [
                'status' => 'diproses',
                'status_pengiriman' => 'dalam_pengantaran',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('dalam_pengantaran', $deliveryOrder->fresh()->status_pengiriman);

        // 5. Mark Selesai
        $this->actingAs($admin)
            ->patch(route('admin.koperasi.pesanan.status', $deliveryOrder), [
                'status' => 'selesai',
                'status_pengiriman' => 'selesai',
            ])
            ->assertSessionHasNoErrors();

        $deliveryOrder->refresh();
        $this->assertSame(StatusPesanan::Selesai, $deliveryOrder->status);
        $this->assertSame('selesai', $deliveryOrder->status_pengiriman);
        $this->assertCount(3, $deliveryOrder->riwayat_status);
    }

    public function test_rejecting_pending_transfer_with_reason_does_not_add_stock_and_cancelling_diproses_logs_dibatalkan_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['harga' => 50000, 'stok' => 10]);

        $pendingTransfer = Order::factory()->create([
            'user_id' => null,
            'nama_pemesan' => 'Pembeli Ditolak',
            'no_hp_pemesan' => '081234567899',
            'metode_pembayaran' => 'Transfer Bank',
            'stok_dikurangi' => false,
            'status' => StatusPesanan::Pending,
            'status_pengiriman' => 'menunggu_verifikasi',
        ]);
        $pendingTransfer->items()->create([
            'product_id' => $product->id,
            'jumlah' => 3,
            'subtotal' => 150000,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.koperasi.pesanan.status', $pendingTransfer), [
                'status' => 'dibatalkan',
                'status_pengiriman' => 'ditolak',
                'catatan_admin' => 'Bukti transfer buram tidak terbaca.',
            ])
            ->assertSessionHasNoErrors();

        $pendingTransfer->refresh();
        $this->assertSame(StatusPesanan::Dibatalkan, $pendingTransfer->status);
        $this->assertSame('ditolak', $pendingTransfer->status_pengiriman);
        $this->assertSame('Bukti transfer buram tidak terbaca.', $pendingTransfer->catatan_admin);
        $this->assertSame('Ditolak', $pendingTransfer->shippingStatusLabel());
        $this->assertSame(10, $product->fresh()->stok);

        // Verify WhatsApp notify link on Admin page
        $this->actingAs($admin)
            ->get(route('admin.koperasi.index'))
            ->assertOk()
            ->assertSee('Kabari via WhatsApp')
            ->assertSee('https://wa.me/6281234567899', false);

        // Now test cancelling a Diproses order that already deducted stock & E-Wallet
        $wali = User::factory()->waliSantri()->create();
        $wallet = Wallet::factory()->create(['user_id' => $wali->id, 'saldo' => 100000]);

        $this->actingAs($wali)->post(route('parent.koperasi.beli', $product), ['jumlah' => 1]);
        $ewalletOrder = Order::query()->where('user_id', $wali->id)->sole();
        $this->assertSame(9, $product->fresh()->stok);
        $this->assertSame(50000, $wallet->fresh()->saldo);

        $this->actingAs($admin)
            ->patch(route('admin.koperasi.pesanan.status', $ewalletOrder), ['status' => 'diproses']);

        $this->actingAs($admin)
            ->patch(route('admin.koperasi.pesanan.status', $ewalletOrder), [
                'status' => 'dibatalkan',
                'status_pengiriman' => 'ditolak',
                'catatan_admin' => 'Pesanan dibatalkan oleh pengurus.',
            ])
            ->assertSessionHasNoErrors();

        $ewalletOrder->refresh();
        $this->assertSame('Dibatalkan Admin', $ewalletOrder->shippingStatusLabel());
        $this->assertSame(10, $product->fresh()->stok);
        $this->assertSame(100000, $wallet->fresh()->saldo);
    }

    public function test_wali_dashboard_displays_active_order_progress_card_only_for_own_orders(): void
    {
        $wali = User::factory()->waliSantri()->create();
        Santri::factory()->diterima()->create(['user_id' => $wali->id]);
        $otherWali = User::factory()->waliSantri()->create();
        $product = Product::factory()->create(['nama_produk' => 'Sajadah Turki']);

        $ownOrder = Order::factory()->diproses()->create([
            'user_id' => $wali->id,
            'metode_pengambilan' => 'asrama',
            'status_pengiriman' => 'diantar_asrama',
            'total_harga' => 95000,
        ]);
        $ownOrder->items()->create([
            'product_id' => $product->id,
            'jumlah' => 1,
            'subtotal' => 95000,
        ]);

        $otherOrder = Order::factory()->diproses()->create([
            'user_id' => $otherWali->id,
            'status_pengiriman' => 'disiapkan',
            'total_harga' => 95000,
        ]);

        $this->actingAs($wali)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee('Progres Pesanan Aktif')
            ->assertSee($ownOrder->kodePesanan())
            ->assertSee('Diantar ke Asrama')
            ->assertDontSee($otherOrder->kodePesanan());
    }
}
