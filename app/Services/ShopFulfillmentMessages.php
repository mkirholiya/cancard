<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Setting;

/**
 * Store-wide copy for delivery / warranty hints.
 * Admins edit these under Application settings → section "Shop messages".
 * Empty or whitespace values hide the matching row on the storefront (no fallback text).
 */
class ShopFulfillmentMessages
{
    /**
     * Raw trimmed text from settings, or null when the row is missing or value is empty.
     */
    private static function adminTextOrNull(string $key): ?string
    {
        $row = Setting::where('key', $key)->first();
        if ($row === null || $row->value === null) {
            return null;
        }
        $t = trim((string) $row->value);

        return $t === '' ? null : $t;
    }

    /**
     * Delivery-time line for the product card, or null to hide that row entirely.
     */
    /**
     * Backorder / longer delivery copy (shop_delivery_backorder_message), or null if unset.
     */
    public static function backorderDeliveryOrNull(): ?string
    {
        return static::adminTextOrNull('shop_delivery_backorder_message');
    }

    public static function deliveryLineForProductOrNull(Product $product): ?string
    {
        if ($product->isOutOfStock()) {
            return static::adminTextOrNull('shop_delivery_out_of_stock_message');
        }

        if ($product->isStockTracked()
            && (int) $product->stock_quantity === 0
            && $product->allowsBackorders()) {
            return static::backorderDeliveryOrNull();
        }

        return static::adminTextOrNull('shop_delivery_instant_message');
    }

    public static function securePaymentsOrNull(): ?string
    {
        return static::adminTextOrNull('shop_secure_payments_message');
    }

    public static function warrantyOrNull(): ?string
    {
        return static::adminTextOrNull('shop_warranty_message');
    }
}
