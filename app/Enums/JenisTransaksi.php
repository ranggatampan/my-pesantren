<?php

namespace App\Enums;

enum JenisTransaksi: string
{
    case Topup = 'topup';
    case BayarSpp = 'bayar_spp';
    case BelanjaKoperasi = 'belanja_koperasi';
    case Donasi = 'donasi';

    public function label(): string
    {
        return match ($this) {
            self::Topup => 'Top-Up Saldo',
            self::BayarSpp => 'Pembayaran SPP',
            self::BelanjaKoperasi => 'Belanja Koperasi',
            self::Donasi => 'Donasi',
        };
    }
}
