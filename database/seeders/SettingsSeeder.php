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
            'shipping_fallback_rate' => [
                'title' => 'Shipping fallback rate',
                'value' => '15.00',
                'group_name' => 'tax_shipping',
            ],
            'shipping_rate_multiplier' => [
                'title' => 'Shipping rate multiplier',
                'value' => '1.5',
                'group_name' => 'tax_shipping',
            ],
            'free_shipping_threshold' => [
                'title' => 'Free shipping threshold',
                'value' => '',
                'group_name' => 'tax_shipping',
            ],
            'tax_fallback_rate' => [
                'title' => 'Tax fallback rate',
                'value' => '0.13',
                'group_name' => 'tax_shipping',
            ],
            'default_offline_order_status' => [
                'title' => 'Default offline order status',
                'value' => 'pending',
                'group_name' => 'orders',
            ],
            'default_online_order_status' => [
                'title' => 'Default online order status',
                'value' => 'processing',
                'group_name' => 'orders',
            ],
            'shop_delivery_instant_message' => [
                'title' => 'In-stock / fast delivery message',
                'value' => 'In-stock orders usually ship within 2–3 business days.',
                'group_name' => 'shop_messages',
            ],
            'shop_delivery_backorder_message' => [
                'title' => 'Backorder / longer delivery message',
                'value' => 'Items not currently in stock are fulfilled when inventory arrives — expect a longer delivery window.',
                'group_name' => 'shop_messages',
            ],
            'shop_delivery_out_of_stock_message' => [
                'title' => 'Out of stock delivery note',
                'value' => 'This item is not available to ship while out of stock.',
                'group_name' => 'shop_messages',
            ],
            'shop_secure_payments_message' => [
                'title' => 'Secure payments message',
                'value' => 'Secure checkout with trusted payment methods.',
                'group_name' => 'shop_messages',
            ],
            'shop_warranty_message' => [
                'title' => 'Warranty message',
                'value' => 'Warranty terms apply as published with your product documentation.',
                'group_name' => 'shop_messages',
            ],
        ];

        foreach ($settings as $key => $meta) {
            $raw = $meta['value'];
            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'title' => $meta['title'],
                    'group_name' => $meta['group_name'],
                    'value' => $raw === '' ? null : $raw,
                    'is_default' => true,
                ]
            );
        }

        Setting::where('key', 'shop_delivery_instock_message')->delete();
    }
}
