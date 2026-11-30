<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case WaliSantri = 'wali_santri';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::WaliSantri => 'Wali Santri',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Admin => 'admin.dashboard',
            self::WaliSantri => 'parent.dashboard',
        };
    }
}
