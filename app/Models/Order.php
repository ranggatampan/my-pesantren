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
    'status_pengiriman',
    'catatan_admin',
    'riwayat_status',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    public const SHIPPING_STATUSES = [
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'disiapkan' => 'Disetujui & Disiapkan',
        'dalam_pengantaran' => 'Kurir Menuju Alamat',
        'siap_diambil' => 'Siap Diambil di Pondok',
        'diantar_asrama' => 'Diantar ke Asrama',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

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
            'riwayat_status' => 'array',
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

    public function effectiveShippingStatus(): string
    {
        if ($this->status_pengiriman) {
            return $this->status_pengiriman;
        }

        return match ($this->status) {
            StatusPesanan::Pending => 'menunggu_verifikasi',
            StatusPesanan::Diproses => 'disiapkan',
            StatusPesanan::Selesai => 'selesai',
            StatusPesanan::Dibatalkan => 'ditolak',
        };
    }

    public function shippingStatusLabel(): string
    {
        $effective = $this->effectiveShippingStatus();

        $history = $this->riwayat_status;

        if ($effective === 'ditolak' && is_array($history) && $history !== []) {
            $last = $history[array_key_last($history)];

            if (is_array($last) && ! empty($last['label'])) {
                return (string) $last['label'];
            }
        }

        return self::SHIPPING_STATUSES[$effective] ?? $this->status->label();
    }

    public static function expectedStepForPickup(?string $metodePengambilan): string
    {
        return match ($metodePengambilan) {
            'delivery' => 'dalam_pengantaran',
            'asrama' => 'diantar_asrama',
            default => 'siap_diambil',
        };
    }

    /**
     * @return array<int, array{status: string, label: string, catatan: ?string, timestamp: string}>
     */
    public function appendStatusHistory(string $statusPengiriman, ?string $label = null, ?string $catatan = null): array
    {
        $history = is_array($this->riwayat_status) ? $this->riwayat_status : [];
        $history[] = [
            'status' => $statusPengiriman,
            'label' => $label ?? (self::SHIPPING_STATUSES[$statusPengiriman] ?? $statusPengiriman),
            'catatan' => $catatan,
            'timestamp' => now()->toIso8601String(),
        ];

        return $history;
    }

    public static function normalizePhone(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if ($digits === null || $digits === '') {
            return null;
        }

        if (str_starts_with($digits, '620')) {
            $digits = '62'.substr($digits, 3);
        } elseif (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        return $digits;
    }

    public static function parseInvoiceId(string $kodeInvoice): ?int
    {
        if (preg_match('/^(?:INV-)?0*(\d+)$/i', trim($kodeInvoice), $matches) !== 1) {
            return null;
        }

        $id = (int) $matches[1];

        return $id > 0 ? $id : null;
    }

    public function whatsappNotifyUrl(): ?string
    {
        $phone = self::normalizePhone($this->no_hp_pemesan ?: $this->santri?->no_hp);

        if (! $phone) {
            return null;
        }

        $lines = [
            "Assalamu'alaikum {$this->pemesanLabel()},",
            "Update pesanan Kopontren Pondok Pesantren Al-Hamdan *{$this->kodePesanan()}*:",
            "Status terbaru: *{$this->shippingStatusLabel()}*",
        ];

        if ($this->catatan_admin) {
            $lines[] = "Catatan Admin: {$this->catatan_admin}";
        }

        $lines[] = 'Lacak progres pesanan Anda di: '.route('landing').'#kopontren';

        return 'https://wa.me/'.$phone.'?text='.rawurlencode(implode("\n", $lines));
    }

    /**
     * @return array<int, array{key: string, label: string, completed: bool, current: bool, rejected: bool, timestamp: ?string, catatan: ?string}>
     */
    public function trackingTimeline(): array
    {
        $effective = $this->effectiveShippingStatus();
        $historyByStatus = collect(is_array($this->riwayat_status) ? $this->riwayat_status : [])
            ->keyBy('status');

        $thirdStepKey = self::expectedStepForPickup($this->metode_pengambilan);
        $thirdStepLabel = self::SHIPPING_STATUSES[$thirdStepKey];

        if ($effective === 'ditolak') {
            $rejectedEntry = $historyByStatus->get('ditolak');
            $rejectedLabel = is_array($rejectedEntry) && ! empty($rejectedEntry['label'])
                ? (string) $rejectedEntry['label']
                : $this->shippingStatusLabel();

            return [
                [
                    'key' => 'menunggu_verifikasi',
                    'label' => 'Pesanan Dibuat',
                    'completed' => true,
                    'current' => false,
                    'rejected' => false,
                    'timestamp' => $historyByStatus->get('menunggu_verifikasi')['timestamp'] ?? $this->created_at?->toIso8601String(),
                    'catatan' => null,
                ],
                [
                    'key' => 'ditolak',
                    'label' => $rejectedLabel,
                    'completed' => true,
                    'current' => true,
                    'rejected' => true,
                    'timestamp' => $rejectedEntry['timestamp'] ?? $this->updated_at?->toIso8601String(),
                    'catatan' => $this->catatan_admin ?: ($rejectedEntry['catatan'] ?? null),
                ],
            ];
        }

        $steps = [
            ['key' => 'menunggu_verifikasi', 'label' => 'Menunggu Verifikasi'],
            ['key' => 'disiapkan', 'label' => 'Disetujui & Disiapkan'],
            ['key' => $thirdStepKey, 'label' => $thirdStepLabel],
            ['key' => 'selesai', 'label' => 'Selesai'],
        ];

        $orderIndex = array_search($effective, array_column($steps, 'key'), true);
        $currentIndex = $orderIndex === false ? 0 : $orderIndex;

        return array_map(function (array $step, int $index) use ($currentIndex, $historyByStatus): array {
            $entry = $historyByStatus->get($step['key']);

            return [
                'key' => $step['key'],
                'label' => $step['label'],
                'completed' => $index <= $currentIndex,
                'current' => $index === $currentIndex,
                'rejected' => false,
                'timestamp' => is_array($entry) ? ($entry['timestamp'] ?? null) : null,
                'catatan' => is_array($entry) ? ($entry['catatan'] ?? null) : null,
            ];
        }, $steps, array_keys($steps));
    }
}
