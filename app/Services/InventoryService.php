<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InventoryService
{
    /**
     * Whether a product has stock tracking enabled.
     * Products with stock_quantity = NULL are treated as always available.
     */
    public function isTracked(Product $product): bool
    {
        return !is_null($product->stock_quantity);
    }

    /**
     * Check if a product has sufficient stock without locking the row.
     * Safe for read-only checks (cart page, product page).
     */
    public function isInStock(Product $product, int $qty = 1): bool
    {
        return $product->isInStock($qty);
    }

    /**
     * Tracked products with backorders may sell below zero on-hand.
     */
    public function allowsBackorders(Product $product): bool
    {
        return $product->allowsBackorders();
    }

    /**
     * Validate stock for all cart items before checkout.
     * Returns an array of error messages; empty array = all good.
     *
     * Groups qty by product_id so multi-option carts are handled correctly.
     */
    public function validateCartStock(Collection $cartItems): array
    {
        $errors = [];

        // Group total requested qty per product
        $qtyByProduct = [];
        foreach ($cartItems as $item) {
            $pid = $item->productid;
            $qtyByProduct[$pid] = ($qtyByProduct[$pid] ?? 0) + $item->qty;
        }

        foreach ($qtyByProduct as $productId => $totalQty) {
            $product = Product::find($productId);

            if (!$product) {
                $errors[] = 'One or more products in your cart are no longer available.';
                continue;
            }

            if ((int) $product->status !== 1) {
                $errors[] = "\"{$product->productname}\" is no longer available for purchase.";
                continue;
            }

            if (!$this->isTracked($product)) {
                continue;
            }

            if ($product->allowsBackorders()) {
                continue;
            }

            if ($product->stock_quantity === 0) {
                $errors[] = "\"{$product->productname}\" is out of stock.";
            } elseif ($product->stock_quantity < $totalQty) {
                $errors[] = "Only {$product->stock_quantity} unit(s) of \"{$product->productname}\" available (you requested {$totalQty}).";
            }
        }

        return $errors;
    }

    /**
     * Remove or trim cart lines so the session cart matches current product status and stock.
     * Handles admin marking OOS / inactive and other buyers taking stock while items sat in cart.
     * For the same product on multiple cart rows (e.g. options), quantities share one stock pool.
     *
     * @return string[] Human-readable messages (empty if nothing changed)
     */
    /**
     * Remove cart rows with quantity less than 1 (invalid / tampered requests).
     *
     * @return int Rows deleted
     */
    public function removeNonPositiveCartLines(?string $sessionId = null, ?int $userId = null): int
    {
        return (int) Cart::forUserOrSession($userId, $sessionId)->where('qty', '<', 1)->delete();
    }

    public function reconcileCartForAvailability(?string $sessionId = null, ?int $userId = null): array
    {
        $messages = [];

        $removedInvalid = $this->removeNonPositiveCartLines($sessionId, $userId);
        if ($removedInvalid > 0) {
            $messages[] = 'Items with invalid quantity were removed from your cart.';
        }

        $items = Cart::with('product')->forUserOrSession($userId, $sessionId)->orderBy('id')->get();

        foreach ($items as $item) {
            $product = $item->product;

            if (!$product || (int) $product->status !== 1) {
                $name = $product->productname ?? 'A product';
                $messages[] = $product
                    ? "\"{$name}\" is no longer available and was removed from your cart."
                    : 'An unavailable item was removed from your cart.';
                $item->delete();
            }
        }

        $items = Cart::with('product')->forUserOrSession($userId, $sessionId)->orderBy('id')->get();

        $linesByProduct = [];
        foreach ($items as $line) {
            $product = $line->product;
            if (!$product || (int) $product->status !== 1) {
                continue;
            }
            if (!$this->isTracked($product)) {
                continue;
            }
            if ($product->allowsBackorders()) {
                continue;
            }
            $pid = (int) $line->productid;
            if (!isset($linesByProduct[$pid])) {
                $linesByProduct[$pid] = ['pool' => (int) $product->stock_quantity, 'lines' => []];
            }
            $linesByProduct[$pid]['lines'][] = $line;
        }

        foreach ($linesByProduct as $pid => $bundle) {
            $pool  = $bundle['pool'];
            $lines = $bundle['lines'];
            $name  = $lines[0]->product->productname ?? 'Product';

            if ($pool <= 0) {
                foreach ($lines as $line) {
                    $line->delete();
                }
                $messages[] = "\"{$name}\" is out of stock and was removed from your cart.";
                continue;
            }

            foreach ($lines as $line) {
                if ($pool <= 0) {
                    $messages[] = "Some \"{$name}\" line items were removed — not enough stock for your full cart.";
                    $line->delete();
                    continue;
                }

                $want = (int) $line->qty;
                if ($want > $pool) {
                    $messages[] = "Quantity for \"{$name}\" was adjusted to match available stock ({$pool} unit(s) left across your cart).";
                    $line->update(['qty' => $pool]);
                    $pool = 0;
                } else {
                    $pool -= $want;
                }
            }
        }

        return array_values(array_unique($messages));
    }

    /**
     * Atomically decrement stock for a product.
     *
     * Uses SELECT ... FOR UPDATE to lock the row, preventing race conditions
     * when stock is low (including the qty = 1 case).
     *
     * MUST be called inside a DB::transaction() on the caller side,
     * or this method wraps its own transaction when called standalone.
     *
     * Throws InsufficientStockException if stock would go negative.
     */
    public function decrementStock(int $productId, int $qty): void
    {
        DB::transaction(function () use ($productId, $qty) {
            /** @var Product|null $product */
            $product = Product::lockForUpdate()->find($productId);

            if (!$product || is_null($product->stock_quantity)) {
                // Untracked product — nothing to do
                return;
            }

            if ((int) $product->status !== 1) {
                throw new InsufficientStockException(
                    "\"{$product->productname}\" is no longer available for purchase.",
                    $productId,
                    0,
                    $qty
                );
            }

            if (!$product->allowsBackorders() && $product->stock_quantity < $qty) {
                throw new InsufficientStockException(
                    $product->stock_quantity === 0
                        ? "\"{$product->productname}\" is out of stock."
                        : "Only {$product->stock_quantity} unit(s) of \"{$product->productname}\" available.",
                    $productId,
                    $product->stock_quantity,
                    $qty
                );
            }

            $onHand = (int) $product->stock_quantity;
            $deduct = $this->onHandUnitsToDeduct($product, $qty);
            $newQty = $onHand - $deduct;

            Product::where('id', $productId)->update([
                'stock_quantity' => $newQty,
            ]);

            if ($product->allowsBackorders() && $deduct < $qty) {
                Log::info("InventoryService: product #{$productId} '{$product->productname}' — sold {$qty} unit(s), deducted {$deduct} from on-hand (backorder for " . ($qty - $deduct) . ').');
            } elseif ($newQty === 0) {
                Log::info("InventoryService: product #{$productId} '{$product->productname}' is now out of stock (on hand).");
            }
        });
    }

    /**
     * Decrement stock for every item in an order.
     * Wraps all decrements in a single transaction with row-level locks.
     * Throws InsufficientStockException on the first stock failure.
     */
    public function decrementOrderStock(iterable $orderItems): void
    {
        DB::transaction(function () use ($orderItems) {
            foreach ($orderItems as $item) {
                $productId = $item->product_id ?? $item->productid;
                $qty       = (int) $item->qty;

                $product = Product::lockForUpdate()->find($productId);

                if (!$product || is_null($product->stock_quantity)) {
                    continue;
                }

                if ((int) $product->status !== 1) {
                    throw new InsufficientStockException(
                        "\"{$product->productname}\" is no longer available for purchase.",
                        (int) $productId,
                        0,
                        $qty
                    );
                }

                if (!$product->allowsBackorders() && $product->stock_quantity < $qty) {
                    throw new InsufficientStockException(
                        $product->stock_quantity === 0
                            ? "\"{$product->productname}\" is out of stock."
                            : "Only {$product->stock_quantity} unit(s) of \"{$product->productname}\" available.",
                        (int) $productId,
                        $product->stock_quantity,
                        $qty
                    );
                }

                $onHand = (int) $product->stock_quantity;
                $deduct = $this->onHandUnitsToDeduct($product, $qty);
                $newQty = $onHand - $deduct;

                Product::where('id', $productId)->update([
                    'stock_quantity' => $newQty,
                ]);

                if ($product->allowsBackorders() && $deduct < $qty) {
                    Log::info("InventoryService: product #{$productId} '{$product->productname}' — order line qty {$qty}, deducted {$deduct} from on-hand (backorder for " . ($qty - $deduct) . ').');
                } elseif ($newQty === 0) {
                    Log::info("InventoryService: product #{$productId} '{$product->productname}' is now out of stock (on hand).");
                }
            }
        });
    }

    /**
     * Units to remove from on-hand stock. For backorder-allowed products, never exceed on hand
     * (DB column is unsigned — cannot store negative inventory).
     */
    private function onHandUnitsToDeduct(Product $product, int $qty): int
    {
        $onHand = (int) $product->stock_quantity;
        if ($product->allowsBackorders()) {
            return min($qty, max(0, $onHand));
        }

        return $qty;
    }

    /**
     * Restore stock when an order is cancelled / refunded.
     * Safe to call multiple times (idempotent at the DB level).
     */
    public function incrementStock(int $productId, int $qty): void
    {
        DB::transaction(function () use ($productId, $qty) {
            $product = Product::lockForUpdate()->find($productId);

            if (!$product || is_null($product->stock_quantity)) {
                return;
            }

            Product::where('id', $productId)->update([
                'stock_quantity' => $product->stock_quantity + $qty,
            ]);
        });
    }

    /**
     * Restore stock for every item in an order (e.g. on cancellation).
     */
    public function restoreOrderStock(iterable $orderItems): void
    {
        DB::transaction(function () use ($orderItems) {
            foreach ($orderItems as $item) {
                $productId = $item->product_id ?? $item->productid;
                $qty       = (int) $item->qty;

                $product = Product::lockForUpdate()->find($productId);

                if (!$product || is_null($product->stock_quantity)) {
                    continue;
                }

                Product::where('id', $productId)->update([
                    'stock_quantity' => $product->stock_quantity + $qty,
                ]);
            }
        });
    }
}
