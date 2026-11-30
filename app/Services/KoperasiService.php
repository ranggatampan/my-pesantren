<?php

namespace App\Services;

use App\Enums\JenisTransaksi;
use App\Enums\StatusPesanan;
use App\Enums\StatusTransaksi;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KoperasiService
{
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
                'total_harga' => $subtotal,
                'status' => StatusPesanan::Pending,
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

    public function updateStatus(Order $order, StatusPesanan $tujuan): void
    {
        DB::transaction(function () use ($order, $tujuan) {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->getKey());

            if (! $this->canTransition($locked->status, $tujuan)) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status pesanan tidak valid.',
                ]);
            }

            if ($tujuan === StatusPesanan::Dibatalkan) {
                $this->refund($locked);
            }

            $locked->update(['status' => $tujuan]);
        });
    }

    private function canTransition(StatusPesanan $from, StatusPesanan $to): bool
    {
        return match ($from) {
            StatusPesanan::Pending => in_array($to, [StatusPesanan::Diproses, StatusPesanan::Dibatalkan], true),
            StatusPesanan::Diproses => in_array($to, [StatusPesanan::Selesai, StatusPesanan::Dibatalkan], true),
            StatusPesanan::Selesai, StatusPesanan::Dibatalkan => false,
        };
    }

    private function refund(Order $order): void
    {
        $order->loadMissing('items');

        $wallet = Wallet::query()
            ->where('user_id', $order->user_id)
            ->lockForUpdate()
            ->first();

        if ($wallet) {
            $wallet->increment('saldo', $order->total_harga);
        }

        foreach ($order->items as $item) {
            Product::query()->whereKey($item->product_id)->increment('stok', $item->jumlah);
        }

        $order->transactions()
            ->where('jenis', JenisTransaksi::BelanjaKoperasi->value)
            ->where('status', StatusTransaksi::Success->value)
            ->update([
                'status' => StatusTransaksi::Failed->value,
                'keterangan' => "Pesanan {$order->kodePesanan()} dibatalkan - dana dikembalikan",
            ]);
    }
}
