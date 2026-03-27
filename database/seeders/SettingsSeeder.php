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
            'shipping_fallback_rate' => ['value' => '15.00', 'group_name' => 'tax_shipping'],
            'shipping_rate_multiplier' => ['value' => '1.5', 'group_name' => 'tax_shipping'],
            'free_shipping_threshold' => ['value' => '', 'group_name' => 'tax_shipping'],
            'tax_fallback_rate' => ['value' => '0.13', 'group_name' => 'tax_shipping'],
            'default_offline_order_status' => ['value' => 'pending', 'group_name' => 'orders'],
            'default_online_order_status' => ['value' => 'processing', 'group_name' => 'orders'],
        ];

        foreach ($settings as $key => $meta) {
            $raw = $meta['value'];
            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'group_name' => $meta['group_name'],
                    'value' => $raw === '' ? null : $raw,
                    'is_default' => true,
                ]
            );
        }
    }
}
