<?php

namespace Database\Seeders;

use App\Models\PsbSetting;
use Illuminate\Database\Seeder;

class PsbSettingSeeder extends Seeder
{
    public function run(): void
    {
        PsbSetting::query()->firstOrCreate([], PsbSetting::defaults());
    }
}
