<?php

namespace Database\Seeders;

use App\Models\PricingSetting;
use Illuminate\Database\Seeder;

class PricingSettingSeeder extends Seeder
{
    public function run(): void
    {
        $rates = [
            ['key' => 'diamond_rate_per_carat', 'label' => 'Diamond Rate (per carat)', 'value' => 50000],
            ['key' => 'metal_rate_gold', 'label' => 'Gold Rate (per gram)', 'value' => 6500],
            ['key' => 'metal_rate_platinum', 'label' => 'Platinum Rate (per gram)', 'value' => 3200],
            ['key' => 'metal_rate_silver', 'label' => 'Silver Rate (per gram)', 'value' => 85],
            ['key' => 'stone_rate_ruby', 'label' => 'Ruby Rate (per carat)', 'value' => 8000],
            ['key' => 'stone_rate_emerald', 'label' => 'Emerald Rate (per carat)', 'value' => 12000],
            ['key' => 'stone_rate_sapphire', 'label' => 'Sapphire Rate (per carat)', 'value' => 10000],
            ['key' => 'stone_rate_other', 'label' => 'Other Gemstone Rate (per carat)', 'value' => 5000],
        ];

        foreach ($rates as $rate) {
            PricingSetting::updateOrCreate(['key' => $rate['key']], $rate);
        }
    }
}