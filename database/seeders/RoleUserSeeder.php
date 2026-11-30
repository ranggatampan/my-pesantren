<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@alhikmah.sch.id'],
            [
                'name' => 'Administrator Pesantren',
                'password' => 'Admin#12345',
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ],
        );

        User::firstOrCreate(
            ['email' => 'wali@alhikmah.sch.id'],
            [
                'name' => 'Wali Santri Demo',
                'password' => 'Wali#12345',
                'role' => UserRole::WaliSantri,
                'email_verified_at' => now(),
            ],
        );
    }
}
