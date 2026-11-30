<?php

namespace App\Enums;

enum StatusTagihan: string
{
    case BelumDibayar = 'belum_dibayar';
    case Lunas = 'lunas';

    public function label(): string
    {
        return match ($this) {
            self::BelumDibayar => 'Belum dibayar',
            self::Lunas => 'Lunas',
        };
    }
}
