<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleUserSeeder::class);
        $this->call(KoperasiSeeder::class);
        $this->call(DonasiSeeder::class);
        $this->call(AcademicCalendar2027Seeder::class);

    }
}
