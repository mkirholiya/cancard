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
            'device_verification_enabled' => [
                'title' => 'Device Verification (Email OTP)',
                'value' => '1',
                'group_name' => 'security',
                'details' => 'Require a 6-digit email verification code when customers log in from an unrecognized browser or device. When disabled, device verification is unavailable and users log in directly.',
            ],
            'brochure_lead_capture' => [
                'title' => 'Brochure Lead Capture Modal',
                'value' => '1',
                'group_name' => 'general',
                'details' => 'Prompt visitors with a lead capture contact form prior to downloading equipment and card brochures. When disabled, brochures download directly.',
            ],
            'shipping_fallback_rate' => [
                'title' => 'Fallback Flat Shipping Rate',
                'value' => '15.00',
                'group_name' => 'tax_shipping',
                'details' => 'Flat shipping charge ($) applied during checkout when dynamic courier rates are unavailable.',
            ],
            'shipping_rate_multiplier' => [
                'title' => 'Shipping Rate Multiplier',
                'value' => '1.5',
                'group_name' => 'tax_shipping',
                'details' => 'Factor multiplied with carrier shipping quotes to cover packaging, handling, and fuel fees.',
            ],
            'free_shipping_threshold' => [
                'title' => 'Free Shipping Threshold',
                'value' => '',
                'group_name' => 'tax_shipping',
                'details' => 'Minimum cart order subtotal ($) to qualify for free shipping. Leave blank if disabled.',
            ],
            'tax_fallback_rate' => [
                'title' => 'Fallback Tax Rate',
                'value' => '0.13',
                'group_name' => 'tax_shipping',
                'details' => 'Default fallback tax rate applied when location-specific taxes cannot be calculated (e.g. 0.13 for 13%).',
            ],
            'default_offline_order_status' => [
                'title' => 'Default Offline Order Status',
                'value' => 'pending',
                'group_name' => 'orders',
                'details' => 'Initial status code assigned to manually created offline or invoice-based orders.',
            ],
            'default_online_order_status' => [
                'title' => 'Default Online Order Status',
                'value' => 'processing',
                'group_name' => 'orders',
                'details' => 'Initial status code assigned to orders placed online through the checkout system.',
            ],
            'shop_delivery_backorder_message' => [
                'title' => 'Backorder Delivery Message',
                'value' => 'This item is currently in high demand. Expect delivery within 14–21 business days.',
                'group_name' => 'shop_messages',
                'details' => 'Notice displayed to customers when an item is currently on backorder.',
            ],
            'shop_warranty_message' => [
                'title' => 'Warranty Message',
                'value' => '',
                'group_name' => 'shop_messages',
                'details' => 'Product guarantee and manufacturer warranty terms notice displayed on product pages.',
            ],
            'shop_delivery_instant_message' => [
                'title' => 'In-Stock Delivery Message',
                'value' => 'In-stock orders usually ship within 5-7 business days.',
                'group_name' => 'shop_messages',
                'details' => 'Estimated delivery time displayed for available in-stock inventory items.',
            ],
            'shop_delivery_out_of_stock_message' => [
                'title' => 'Out of Stock Delivery Note',
                'value' => 'This item is not available to ship while out of stock.',
                'group_name' => 'shop_messages',
                'details' => 'Notice shown when an item is sold out and unavailable for immediate shipment.',
            ],
            'shop_secure_payments_message' => [
                'title' => 'Secure Payments Notice',
                'value' => 'Secure checkout with trusted payment methods.',
                'group_name' => 'shop_messages',
                'details' => 'Security reassurance displayed during the checkout payment step.',
            ],
        ];

        foreach ($settings as $key => $meta) {
            $raw = $meta['value'];
            $existing = Setting::where('key', $key)->first();
            $val = $existing !== null ? $existing->value : ($raw === '' ? null : $raw);

            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'title' => $meta['title'] ?? null,
                    'group_name' => $meta['group_name'],
                    'value' => $val,
                    'details' => $meta['details'] ?? null,
                    'is_default' => true,
                ]
            );
        }
    }
}
