<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_produk', 'kategori', 'deskripsi', 'harga', 'satuan', 'ikon', 'badge', 'stok', 'is_active'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'stok' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeTersedia(Builder $query): void
    {
        $query->where('is_active', true)->where('stok', '>', 0);
    }

    /**
     * @return array{id: int, name: string, category: string, description: string, price: int, unit: string, badge: ?string, icon: string, stok: int, tint_from: string, tint_to: string}
     */
    public function toLandingCard(): array
    {
        $palettes = [
            'coffee' => ['#F4E8D6', '#D9BC92'],
            'droplet' => ['#FBEBC6', '#E9C06A'],
            'wheat' => ['#E7F2E4', '#BFD9BC'],
            'palette' => ['#F0E4DC', '#C9A392'],
            'shopping-bag' => ['#E6F1EC', '#BCD7CA'],
        ];

        $icon = $this->ikon ?: 'shopping-bag';
        [$tintFrom, $tintTo] = $palettes[$icon] ?? $palettes['shopping-bag'];

        return [
            'id' => $this->id,
            'name' => $this->nama_produk,
            'category' => $this->kategori ?: 'Produk Kopontren',
            'description' => $this->deskripsi ?: 'Produk resmi koperasi Pondok Pesantren Al-Hikmah.',
            'price' => $this->harga,
            'unit' => $this->satuan ?: 'pcs',
            'badge' => $this->badge,
            'icon' => $icon,
            'stok' => $this->stok,
            'tint_from' => $tintFrom,
            'tint_to' => $tintTo,
        ];
    }
}
