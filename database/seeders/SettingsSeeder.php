<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $settings = [
            'shipping_fallback_rate' => '15.00',
            'shipping_rate_multiplier' => '1.5',
            'free_shipping_threshold' => '',
            'tax_fallback_rate' => '0.13',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value === '' ? null : $value,
                    'is_default' => true,
                ]
            );
        }
    }
}
