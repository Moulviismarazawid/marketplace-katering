<?php

namespace Database\Seeders;

use App\Models\MarketplaceSettings;
use Illuminate\Database\Seeder;

class MarketplaceSettingsSeeder extends Seeder
{
    public function run(): void
    {
        MarketplaceSettings::updateOrCreate(
            ['key' => 'fee_percent'],
            ['value' => 12]
        );
    }
}
