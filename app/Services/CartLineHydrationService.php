<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Customerpricing;
use App\Models\Product;
use App\Models\Productoptions;
use Illuminate\Support\Facades\Auth;

/**
 * Resolves option + customer-table + accessory pricing on a cart line (same rules as the cart page).
 */
class CartLineHydrationService
{
    public static function hydrateSaleLine(Cart $item): void
    {
        $item->optionname = '';
        if ($item->optionid !== null && $item->optionid !== '') {
            $opt = Productoptions::find($item->optionid);
            if ($opt) {
                $item->optionname = $opt->optionname;
                $base = Product::find($item->productid);
                if ($base && $item->product) {
                    $item->product->price = (float) $base->price + (float) $opt->price;
                    if ($opt->discountprice) {
                        $item->product->discountprice = (float) $base->discountprice + (float) $opt->discountprice;
                    } else {
                        $item->product->discountprice = (float) $base->discountprice + (float) $opt->price;
                    }
                }
            }
        } elseif ($item->product) {
            $base = Product::find($item->productid);
            if ($base) {
                $item->product->price = $base->price;
                $item->product->discountprice = $base->discountprice;
            }
        }

        self::applyCustomerTablePricing($item);
        ProductAccessoryService::appendToCartItem($item);
    }

    private static function applyCustomerTablePricing($item): void
    {
        if (!Auth::check()) {
            return;
        }
        $productId = isset($item->productid) ? (int) $item->productid : 0;
        if ($productId < 1 || !$item->product) {
            return;
        }
        $row = Customerpricing::where('customerid', Auth::id())->where('productid', $productId)->first();
        if (!$row) {
            return;
        }
        if (!is_null($row->price)) {
            $item->product->price = $row->price;
        }
        if (!is_null($row->discountprice)) {
            $item->product->discountprice = $row->discountprice;
        }
    }
}
