<?php

namespace App\Models;

use App\Enums\JenisTransaksi;
use App\Enums\StatusTransaksi;
use Database\Factories\TransactionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['wallet_id', 'tagihan_spp_id', 'order_id', 'donation_id', 'jenis', 'nominal', 'status', 'keterangan', 'metode_pembayaran', 'bukti_transfer'])]
class Transaction extends Model
{
    /** @use HasFactory<TransactionFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jenis' => JenisTransaksi::class,
            'status' => StatusTransaksi::class,
            'nominal' => 'integer',
        ];
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function tagihanSpp(): BelongsTo
    {
        return $this->belongsTo(TagihanSpp::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class);
    }

    public function isPending(): bool
    {
        return $this->status === StatusTransaksi::Pending;
    }
}
