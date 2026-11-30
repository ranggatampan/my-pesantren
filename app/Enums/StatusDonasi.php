<?php

namespace App\Enums;

enum StatusDonasi: string
{
    case Pending = 'pending';
    case Success = 'success';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu',
            self::Success => 'Berhasil',
        };
    }
}
