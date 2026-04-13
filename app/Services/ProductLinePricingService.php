<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;

/**
 * Per-line quantity tiers (admin-configured on Product) applied to the resolved unit price
 * (options + accessories already merged on the cart line's product snapshot).
 */
class ProductLinePricingService
{
    /**
     * Hydrate each cart line (options, customer pricing, accessories) and attach tier-aware USD fields.
     *
     * @param iterable<int, Cart> $items
     */
    public static function hydrateAndAttachLinePricing(iterable $items, bool $isGuest): void
    {
        foreach ($items as $item) {
            CartLineHydrationService::hydrateSaleLine($item);
            $pf = self::computeForHydratedLine($item, $isGuest);
            $item->line_subtotal_usd = $pf['line_subtotal_usd'];
            $item->unit_price_effective = $pf['unit_price_effective'];
            $item->qty_discount_percent_applied = $pf['qty_discount_percent'];
            $item->unit_price_before_qty_discount = $pf['unit_price_before_qty_discount'];
        }
    }

    /**
     * @return array{
     *   unit_price_before_qty_discount: float,
     *   qty_discount_percent: float,
     *   unit_price_effective: float,
     *   line_subtotal_usd: float
     * }
     */
    public static function computeForHydratedLine(Cart $item, bool $isGuest): array
    {
        $unitBase = self::resolveUnitBaseUsd($item, $isGuest);

        $product = Product::query()->find($item->productid);
        $pct = $product ? $product->resolveQuantityDiscountPercent((int) $item->qty) : 0.0;
        $pct = max(0.0, min(100.0, $pct));

        $unitEffective = round($unitBase * (1 - $pct / 100), 2);
        $lineSubtotal = round($unitEffective * (int) $item->qty, 2);

        return [
            'unit_price_before_qty_discount' => round($unitBase, 2),
            'qty_discount_percent' => $pct,
            'unit_price_effective' => $unitEffective,
            'line_subtotal_usd' => $lineSubtotal,
        ];
    }

    public static function resolveUnitBaseUsd(Cart $item, bool $isGuest): float
    {
        if (!$item->product) {
            return 0.0;
        }

        if ($isGuest) {
            return (float) $item->product->price;
        }

        $dp = $item->product->discountprice;

        return (float) (($dp !== null && $dp !== '') ? $dp : $item->product->price);
    }
}
