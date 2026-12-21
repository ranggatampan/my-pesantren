<?php

namespace App\Services;

use App\Enums\JenisTransaksi;
use App\Enums\StatusPesanan;
use App\Enums\StatusTransaksi;
use App\Models\KoperasiSetting;
use App\Models\Order;
use App\Models\Product;
use App\Models\Santri;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KoperasiService
{
    public function __construct(
        private readonly OngkirService $ongkirService,
    ) {}

    public function checkout(User $wali, Product $product, int $jumlah): Order
    {
        return DB::transaction(function () use ($wali, $product, $jumlah) {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->getKey());

            if (! $lockedProduct->is_active) {
                throw ValidationException::withMessages([
                    'produk' => 'Produk ini sedang tidak tersedia.',
                ]);
            }

            if ($lockedProduct->stok < $jumlah) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok produk tidak mencukupi. Tersisa {$lockedProduct->stok}.",
                ]);
            }

            $subtotal = $lockedProduct->harga * $jumlah;

            $wali->wallet()->firstOrCreate([]);
            $wallet = Wallet::query()
                ->where('user_id', $wali->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($wallet->saldo < $subtotal) {
                throw ValidationException::withMessages([
                    'saldo' => 'Saldo E-Wallet tidak mencukupi untuk pembelian ini.',
                ]);
            }

            $wallet->decrement('saldo', $subtotal);
            $lockedProduct->decrement('stok', $jumlah);

            $order = $wali->orders()->create([
                'tipe_pembeli' => 'wali_santri',
                'nama_pemesan' => $wali->name,
                'metode_pengambilan' => 'ambil_pondok',
                'subtotal' => $subtotal,
                'ongkir' => 0,
                'total_harga' => $subtotal,
                'metode_pembayaran' => 'E-Wallet',
                'stok_dikurangi' => true,
                'status' => StatusPesanan::Pending,
                'status_pengiriman' => 'menunggu_verifikasi',
                'riwayat_status' => [[
                    'status' => 'menunggu_verifikasi',
                    'label' => Order::SHIPPING_STATUSES['menunggu_verifikasi'],
                    'catatan' => 'Pesanan dibayar via E-Wallet dan menunggu verifikasi admin.',
                    'timestamp' => now()->toIso8601String(),
                ]],
            ]);

            $order->items()->create([
                'product_id' => $lockedProduct->getKey(),
                'jumlah' => $jumlah,
                'subtotal' => $subtotal,
            ]);

            $wallet->transactions()->create([
                'order_id' => $order->getKey(),
                'jenis' => JenisTransaksi::BelanjaKoperasi,
                'nominal' => $subtotal,
                'status' => StatusTransaksi::Success,
                'keterangan' => "Belanja Koperasi {$order->kodePesanan()} - {$lockedProduct->nama_produk} x{$jumlah}",
            ]);

            return $order;
        });
    }

    /**
     * @param  array<int, array{product_id: int, jumlah: int}>  $itemsInput
     * @param  array<string, mixed>  $data
     */
    public function checkoutFromLanding(
        array $itemsInput,
        array $data,
        ?User $user = null,
        ?string $buktiPembayaran = null,
    ): Order {
        return DB::transaction(function () use ($itemsInput, $data, $user, $buktiPembayaran) {
            $requested = [];

            foreach ($itemsInput as $item) {
                $productId = (int) $item['product_id'];
                $jumlah = (int) $item['jumlah'];
                $requested[$productId] = ($requested[$productId] ?? 0) + $jumlah;
            }

            if ($requested === []) {
                throw ValidationException::withMessages([
                    'items' => 'Keranjang belanja masih kosong.',
                ]);
            }

            ksort($requested);

            $products = Product::query()
                ->whereIn('id', array_keys($requested))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $lineItems = [];

            foreach ($requested as $productId => $jumlah) {
                $product = $products->get($productId);

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'produk' => 'Salah satu produk di keranjang sedang tidak tersedia.',
                    ]);
                }

                if ($product->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Stok {$product->nama_produk} tidak mencukupi. Tersisa {$product->stok}.",
                    ]);
                }

                $lineSubtotal = $product->harga * $jumlah;
                $subtotal += $lineSubtotal;
                $lineItems[] = [
                    'product' => $product,
                    'jumlah' => $jumlah,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $setting = KoperasiSetting::current();
            $metodePengambilan = (string) $data['metode_pengambilan'];
            $latitude = isset($data['latitude']) && $data['latitude'] !== '' ? (float) $data['latitude'] : null;
            $longitude = isset($data['longitude']) && $data['longitude'] !== '' ? (float) $data['longitude'] : null;

            $ongkirResult = $this->ongkirService->calculate(
                $setting,
                $metodePengambilan,
                $subtotal,
                $latitude,
                $longitude,
            );

            $totalHarga = $subtotal + $ongkirResult['ongkir'];
            $tipePembeli = (string) $data['tipe_pembeli'];
            $metodePembayaran = (string) $data['metode_pembayaran'];
            $isEwallet = $metodePembayaran === 'E-Wallet';

            $santri = null;
            $namaSantriTujuan = $data['nama_santri_tujuan'] ?? null;

            if ($tipePembeli === 'wali_santri') {
                if (! $user || ! $user->isWaliSantri()) {
                    throw ValidationException::withMessages([
                        'tipe_pembeli' => 'Silakan masuk sebagai Wali Santri untuk menggunakan fitur akun wali.',
                    ]);
                }

                if (! empty($data['santri_id'])) {
                    $santri = Santri::query()
                        ->where('user_id', $user->getKey())
                        ->findOrFail((int) $data['santri_id']);
                    $namaSantriTujuan = $santri->nama_lengkap.' ('.($santri->jenjang_tujuan ?: 'Santri').')';
                }
            }

            $wallet = null;
            $stokDikurangi = false;

            if ($isEwallet) {
                if (! $user || ! $user->isWaliSantri() || $tipePembeli !== 'wali_santri') {
                    throw ValidationException::withMessages([
                        'metode_pembayaran' => 'Pembayaran E-Wallet hanya tersedia untuk Wali Santri yang sudah masuk.',
                    ]);
                }

                if ($user->hasPendingSantriVerification()) {
                    throw ValidationException::withMessages([
                        'metode_pembayaran' => 'Layanan E-Wallet masih menunggu verifikasi pendaftaran santri. Gunakan Transfer Bank atau QRIS.',
                    ]);
                }

                $user->wallet()->firstOrCreate([]);
                $wallet = Wallet::query()
                    ->where('user_id', $user->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($wallet->saldo < $totalHarga) {
                    throw ValidationException::withMessages([
                        'saldo' => 'Saldo E-Wallet tidak mencukupi untuk total belanja dan ongkir.',
                    ]);
                }

                $wallet->decrement('saldo', $totalHarga);

                foreach ($lineItems as $line) {
                    $line['product']->decrement('stok', $line['jumlah']);
                }

                $stokDikurangi = true;
            }

            $noHp = $data['no_hp_pemesan'] ?? $santri?->no_hp;

            $order = Order::query()->create([
                'user_id' => $user?->getKey(),
                'tipe_pembeli' => $tipePembeli,
                'nama_pemesan' => $data['nama_pemesan'] ?? $user?->name,
                'no_hp_pemesan' => $noHp,
                'santri_id' => $santri?->getKey(),
                'nama_santri_tujuan' => $namaSantriTujuan,
                'metode_pengambilan' => $metodePengambilan,
                'alamat_pengiriman' => $metodePengambilan === 'delivery' ? ($data['alamat_pengiriman'] ?? null) : null,
                'latitude' => $metodePengambilan === 'delivery' ? $latitude : null,
                'longitude' => $metodePengambilan === 'delivery' ? $longitude : null,
                'jarak_km' => $ongkirResult['jarak_km'],
                'subtotal' => $subtotal,
                'ongkir' => $ongkirResult['ongkir'],
                'promo_ongkir_label' => $ongkirResult['promo_label'],
                'total_harga' => $totalHarga,
                'metode_pembayaran' => $metodePembayaran,
                'bukti_pembayaran' => $isEwallet ? null : $buktiPembayaran,
                'stok_dikurangi' => $stokDikurangi,
                'status' => StatusPesanan::Pending,
                'status_pengiriman' => 'menunggu_verifikasi',
                'riwayat_status' => [[
                    'status' => 'menunggu_verifikasi',
                    'label' => Order::SHIPPING_STATUSES['menunggu_verifikasi'],
                    'catatan' => $isEwallet
                        ? 'Pesanan dibayar via E-Wallet dan menunggu konfirmasi admin.'
                        : 'Pesanan dikirim beserta bukti pembayaran dan menunggu verifikasi admin.',
                    'timestamp' => now()->toIso8601String(),
                ]],
            ]);

            foreach ($lineItems as $line) {
                $order->items()->create([
                    'product_id' => $line['product']->getKey(),
                    'jumlah' => $line['jumlah'],
                    'subtotal' => $line['subtotal'],
                ]);
            }

            if ($isEwallet && $wallet) {
                $ringkasanItem = collect($lineItems)
                    ->map(fn (array $line): string => "{$line['product']->nama_produk} x{$line['jumlah']}")
                    ->implode(', ');

                $wallet->transactions()->create([
                    'order_id' => $order->getKey(),
                    'jenis' => JenisTransaksi::BelanjaKoperasi,
                    'nominal' => $totalHarga,
                    'status' => StatusTransaksi::Success,
                    'keterangan' => "Belanja Kopontren {$order->kodePesanan()} - {$ringkasanItem}",
                ]);
            }

            return $order;
        });
    }

    public function updateStatus(
        Order $order,
        StatusPesanan $tujuan,
        ?string $statusPengiriman = null,
        ?string $catatanAdmin = null,
    ): void {
        DB::transaction(function () use ($order, $tujuan, $statusPengiriman, $catatanAdmin) {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->getKey());
            $from = $locked->status;
            $normalizedNote = is_string($catatanAdmin) && trim($catatanAdmin) !== '' ? trim($catatanAdmin) : null;
            $requestedShipping = is_string($statusPengiriman) && trim($statusPengiriman) !== '' ? trim($statusPengiriman) : null;

            if (! $this->canTransition($from, $tujuan, $locked, $requestedShipping)) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status pesanan tidak valid.',
                ]);
            }

            $updates = ['status' => $tujuan];

            if ($from === StatusPesanan::Pending && $tujuan === StatusPesanan::Diproses) {
                if ($requestedShipping !== null && $requestedShipping !== 'disiapkan') {
                    throw ValidationException::withMessages([
                        'status_pengiriman' => 'Pesanan baru disetujui harus berada pada tahap Disetujui & Disiapkan.',
                    ]);
                }

                if (! $locked->stok_dikurangi) {
                    $this->deductStockForOrder($locked);
                    $updates['stok_dikurangi'] = true;
                }

                $updates['status_pengiriman'] = 'disiapkan';
                $updates['riwayat_status'] = $locked->appendStatusHistory(
                    'disiapkan',
                    Order::SHIPPING_STATUSES['disiapkan'],
                    $normalizedNote,
                );
            } elseif ($from === StatusPesanan::Diproses && $tujuan === StatusPesanan::Diproses) {
                $expectedSubStage = Order::expectedStepForPickup($locked->metode_pengambilan);

                if ($locked->effectiveShippingStatus() !== 'disiapkan' || $requestedShipping !== $expectedSubStage) {
                    throw ValidationException::withMessages([
                        'status_pengiriman' => 'Tahapan pengiriman tidak valid untuk metode pengambilan pesanan ini.',
                    ]);
                }

                $updates['status_pengiriman'] = $requestedShipping;
                $updates['riwayat_status'] = $locked->appendStatusHistory(
                    $requestedShipping,
                    Order::SHIPPING_STATUSES[$requestedShipping],
                    $normalizedNote,
                );
            } elseif ($tujuan === StatusPesanan::Selesai) {
                if ($requestedShipping !== null && $requestedShipping !== 'selesai') {
                    throw ValidationException::withMessages([
                        'status_pengiriman' => 'Status pengiriman tidak valid untuk pesanan selesai.',
                    ]);
                }

                $updates['status_pengiriman'] = 'selesai';
                $updates['riwayat_status'] = $locked->appendStatusHistory(
                    'selesai',
                    Order::SHIPPING_STATUSES['selesai'],
                    $normalizedNote,
                );
            } elseif ($tujuan === StatusPesanan::Dibatalkan) {
                if ($requestedShipping !== null && $requestedShipping !== 'ditolak') {
                    throw ValidationException::withMessages([
                        'status_pengiriman' => 'Status pengiriman tidak valid untuk pesanan dibatalkan.',
                    ]);
                }

                $this->refund($locked);

                $cancelLabel = $from === StatusPesanan::Diproses ? 'Dibatalkan Admin' : 'Ditolak';
                $updates['status_pengiriman'] = 'ditolak';
                $updates['riwayat_status'] = $locked->appendStatusHistory(
                    'ditolak',
                    $cancelLabel,
                    $normalizedNote,
                );
            }

            if ($normalizedNote !== null) {
                $updates['catatan_admin'] = $normalizedNote;
            }

            $locked->update($updates);
        });
    }

    private function deductStockForOrder(Order $order): void
    {
        $order->loadMissing('items');

        $productIds = $order->items
            ->pluck('product_id')
            ->unique()
            ->sort()
            ->values()
            ->all();

        $products = Product::query()
            ->whereIn('id', $productIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($order->items as $item) {
            $product = $products->get($item->product_id);

            if (! $product || ! $product->is_active) {
                throw ValidationException::withMessages([
                    'status' => 'Produk pada pesanan ini sudah tidak tersedia atau dinonaktifkan.',
                ]);
            }

            if ($product->stok < $item->jumlah) {
                throw ValidationException::withMessages([
                    'status' => "Stok {$product->nama_produk} tidak mencukupi untuk menyetujui pesanan (tersisa {$product->stok}).",
                ]);
            }
        }

        foreach ($order->items as $item) {
            $products->get($item->product_id)->decrement('stok', $item->jumlah);
        }
    }

    private function canTransition(StatusPesanan $from, StatusPesanan $to, Order $order, ?string $statusPengiriman): bool
    {
        if ($from === StatusPesanan::Diproses && $to === StatusPesanan::Diproses) {
            return $statusPengiriman !== null
                && $order->effectiveShippingStatus() === 'disiapkan'
                && in_array($statusPengiriman, ['dalam_pengantaran', 'siap_diambil', 'diantar_asrama'], true);
        }

        return match ($from) {
            StatusPesanan::Pending => in_array($to, [StatusPesanan::Diproses, StatusPesanan::Dibatalkan], true),
            StatusPesanan::Diproses => in_array($to, [StatusPesanan::Selesai, StatusPesanan::Dibatalkan], true),
            StatusPesanan::Selesai, StatusPesanan::Dibatalkan => false,
        };
    }

    private function refund(Order $order): void
    {
        $order->loadMissing('items');

        $paidWalletTransactions = $order->transactions()
            ->where('jenis', JenisTransaksi::BelanjaKoperasi->value)
            ->where('status', StatusTransaksi::Success->value)
            ->get();

        if ($paidWalletTransactions->isNotEmpty()) {
            $wallet = Wallet::query()
                ->where('user_id', $order->user_id)
                ->lockForUpdate()
                ->first();

            if ($wallet) {
                $wallet->increment('saldo', $order->total_harga);
            }

            $order->transactions()
                ->where('jenis', JenisTransaksi::BelanjaKoperasi->value)
                ->where('status', StatusTransaksi::Success->value)
                ->update([
                    'status' => StatusTransaksi::Failed->value,
                    'keterangan' => "Pesanan {$order->kodePesanan()} dibatalkan - dana dikembalikan",
                ]);
        }

        if ($order->stok_dikurangi) {
            foreach ($order->items as $item) {
                Product::query()->whereKey($item->product_id)->increment('stok', $item->jumlah);
            }
        }
    }
}
