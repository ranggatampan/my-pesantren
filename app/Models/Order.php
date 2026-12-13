<?php

namespace App\Models;

use App\Enums\StatusPesanan;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'tipe_pembeli',
    'nama_pemesan',
    'no_hp_pemesan',
    'santri_id',
    'nama_santri_tujuan',
    'metode_pengambilan',
    'alamat_pengiriman',
    'latitude',
    'longitude',
    'jarak_km',
    'subtotal',
    'ongkir',
    'promo_ongkir_label',
    'total_harga',
    'metode_pembayaran',
    'bukti_pembayaran',
    'stok_dikurangi',
    'status',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'jarak_km' => 'float',
            'subtotal' => 'integer',
            'ongkir' => 'integer',
            'total_harga' => 'integer',
            'stok_dikurangi' => 'boolean',
            'status' => StatusPesanan::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function kodePesanan(): string
    {
        return 'INV-'.str_pad((string) $this->getKey(), 6, '0', STR_PAD_LEFT);
    }

    public function pemesanLabel(): string
    {
        return $this->nama_pemesan ?: $this->user?->name ?: 'Pembeli Umum';
    }

    public function tipePembeliLabel(): string
    {
        return match ($this->tipe_pembeli) {
            'umum' => 'Umum',
            'titip_santri' => 'Titip Santri',
            default => 'Wali Santri',
        };
    }

    public function pengambilanLabel(): string
    {
        return match ($this->metode_pengambilan) {
            'delivery' => 'Delivery',
            'asrama' => 'Antar ke Asrama',
            default => 'Ambil di Pondok',
        };
    }

    public function googleMapsUrl(): ?string
    {
        if ($this->latitude === null || $this->longitude === null) {
            return null;
        }

        return sprintf('https://www.google.com/maps?q=%s,%s', $this->latitude, $this->longitude);
    }
}
