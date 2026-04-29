<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductAccessoryGroup;
use App\Models\ProductAccessoryItem;
use App\Models\Productoptions;

class ProductAccessoryService
{
    /**
     * Load groups that have at least one item (customer must choose one per group).
     */
    public static function groupsRequiringSelection(int $productId)
    {
        return ProductAccessoryGroup::query()
            ->where('product_id', $productId)
            ->whereHas('items')
            ->with(['items' => function ($q) {
                $q->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Validate POSTed JSON for add-to-cart. Returns canonical JSON string or null.
     *
     * @return array{ok:bool, canonical:?string, message:string}
     */
    public static function validateForCart(int $productId, $accessoriesInput): array
    {
        $groups = self::groupsRequiringSelection($productId);
        if ($groups->isEmpty()) {
            $empty = self::isEmptyPayload($accessoriesInput);
            if (!$empty) {
                return ['ok' => false, 'canonical' => null, 'message' => 'This product has no accessory options.'];
            }

            return ['ok' => true, 'canonical' => null, 'message' => ''];
        }

        $decoded = self::decodeSelections($accessoriesInput);
        if ($decoded === null) {
            return ['ok' => false, 'canonical' => null, 'message' => 'Invalid accessory selection.'];
        }

        $map = [];
        foreach ($decoded as $row) {
            if (!is_array($row)) {
                continue;
            }
            $gid = isset($row['group_id']) ? (int) $row['group_id'] : 0;
            $iid = isset($row['item_id']) ? (int) $row['item_id'] : 0;
            
            // Note: We used to check $gid > 0 && $iid > 0, but we'll be slightly more lenient
            // just in case, while still ensuring they aren't zero/null.
            if ($gid !== 0 && $iid !== 0) {
                if (!isset($map[$gid])) {
                    $map[$gid] = [];
                }
                if (!in_array($iid, $map[$gid])) {
                    $map[$gid][] = $iid;
                }
            }
        }

        foreach ($groups as $group) {
            if (!isset($map[$group->id])) {
                // If no selection is made for this group, we just skip it (it's optional)
                continue;
            }
            $selectedIids = $map[$group->id];
            $isMultiple = ($group->selection_type ?? 'single') === 'multiple';
            if (!$isMultiple && count($selectedIids) > 1) {
                return ['ok' => false, 'canonical' => null, 'message' => 'Only one option allowed for: ' . $group->name];
            }

            foreach ($selectedIids as $iid) {
                $item = $group->items->firstWhere('id', $iid);
                if (!$item) {
                    return ['ok' => false, 'canonical' => null, 'message' => 'Invalid accessory choice for: ' . $group->name];
                }
            }
        }

        foreach ($map as $gid => $iids) {
            if (!$groups->firstWhere('id', $gid)) {
                return ['ok' => false, 'canonical' => null, 'message' => 'Invalid accessory group.'];
            }
        }

        ksort($map, SORT_NUMERIC);
        $canonicalArr = [];
        foreach ($map as $gid => $iids) {
            sort($iids, SORT_NUMERIC);
            foreach ($iids as $iid) {
                $canonicalArr[] = ['group_id' => (int) $gid, 'item_id' => (int) $iid];
            }
        }

        return [
            'ok' => true,
            'canonical' => json_encode($canonicalArr),
            'message' => '',
        ];
    }

    /**
     * @return array{addon: float, lines: array<int, array<string, mixed>>}
     */
    public static function resolvePricing(int $productId, ?string $canonicalJson): array
    {
        if ($canonicalJson === null || $canonicalJson === '') {
            return ['addon' => 0.0, 'lines' => []];
        }
        $rows = json_decode($canonicalJson, true);
        if (!is_array($rows)) {
            return ['addon' => 0.0, 'lines' => []];
        }

        $addon = 0.0;
        $lines = [];
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $gid = isset($row['group_id']) ? (int) $row['group_id'] : 0;
            $iid = isset($row['item_id']) ? (int) $row['item_id'] : 0;
            // Support negative IDs if they ever occur, but normally IDs are positive.
            // Ensure we don't skip items just because they might have unusual IDs.
            if ($gid === 0 || $iid === 0) {
                continue;
            }
            $item = ProductAccessoryItem::query()
                ->where('id', $iid)
                ->whereHas('group', function ($q) use ($productId, $gid) {
                    $q->where('product_id', $productId)->where('id', $gid);
                })
                ->with(['group'])
                ->first();
            if (!$item) {
                continue;
            }
            $price = (float) $item->price;
            $addon += $price;
            $img = $item->product_gallery_id && $item->galleryImage
                ? $item->galleryImage->imagename
                : null;
            $lines[] = [
                'group_name' => $item->group ? $item->group->name : '',
                'item_name'  => $item->item_name,
                'price'      => $price,
                'image'      => $img,
            ];
        }

        return ['addon' => $addon, 'lines' => $lines];
    }

    /**
     * Snapshot for order_items.accessories_json (historical record).
     */
    public static function buildOrderSnapshot(int $productId, ?string $canonicalJson): ?string
    {
        $resolved = self::resolvePricing($productId, $canonicalJson);
        if (empty($resolved['lines'])) {
            return null;
        }

        return json_encode($resolved['lines']);
    }

    public static function formatLinesForDisplay(array $lines): string
    {
        if (empty($lines)) {
            return '';
        }
        $parts = [];
        foreach ($lines as $line) {
            $g = isset($line['group_name']) ? $line['group_name'] : '';
            $n = isset($line['item_name']) ? $line['item_name'] : '';
            if ($g !== '' && $n !== '') {
                $parts[] = $g . ': ' . $n;
            } elseif ($n !== '') {
                $parts[] = $n;
            }
        }

        return implode('; ', $parts);
    }

    /**
     * @param iterable<object> $rows DB rows with productid + optional accessories_json
     */
    /**
     * Human-readable configuration for order emails (options + accessory snapshot lines with add-on prices).
     */
    public static function orderItemConfigurationSummary(?string $optionName, ?string $accessoriesSnapshotJson): string
    {
        $parts = [];
        if ($optionName !== null && trim((string) $optionName) !== '') {
            $parts[] = 'Option: '.trim((string) $optionName);
        }
        if ($accessoriesSnapshotJson !== null && $accessoriesSnapshotJson !== '') {
            $rows = json_decode($accessoriesSnapshotJson, true);
            if (is_array($rows)) {
                foreach ($rows as $row) {
                    if (!is_array($row)) {
                        continue;
                    }
                    $g = isset($row['group_name']) ? trim((string) $row['group_name']) : '';
                    $n = isset($row['item_name']) ? trim((string) $row['item_name']) : '';
                    if ($n === '') {
                        continue;
                    }
                    $label = ($g !== '' ? $g.' — '.$n : $n);
                    $p = isset($row['price']) ? (float) $row['price'] : 0.0;
                    if ($p > 0) {
                        $label .= ' (+'.formatAmount($p).')';
                    } elseif ($p < 0) {
                        $label .= ' (-'.formatAmount(abs($p)).')';
                    }
                    $parts[] = $label;
                }
            }
        }

        if (empty($parts)) {
            return '—';
        }

        return implode(' · ', $parts);
    }

    public static function attachAccessoryLabelsToQuoteRows(iterable $rows): void
    {
        foreach ($rows as $item) {
            $item->accessories_label = '';
            if (empty($item->accessories_json)) {
                continue;
            }
            $pid = isset($item->productid) ? (int) $item->productid : 0;
            if ($pid < 1) {
                continue;
            }
            $resolved = self::resolvePricing($pid, $item->accessories_json);
            $item->accessories_label = self::formatLinesForDisplay($resolved['lines']);
        }
    }

    public static function appendToCartItem(Cart $item): void
    {
        $resolved = self::resolvePricing((int) $item->productid, $item->accessories_json);
        $addon = $resolved['addon'];
        if ($addon <= 0 && empty($resolved['lines'])) {
            $item->accessories_label = '';

            return;
        }

        if ($item->product) {
            $linePrice = (float) $item->product->price;
            $dp = $item->product->discountprice;
            $lineDisc = ($dp !== null && $dp !== '') ? (float) $dp : $linePrice;
            $item->product->price = $linePrice + $addon;
            $item->product->discountprice = $lineDisc + $addon;
        }

        $item->accessories_label = self::formatLinesForDisplay($resolved['lines']);
    }

    /**
     * Apply option + accessory pricing to a cart line (uses fresh base product from DB).
     */
    public static function enrichCartLine(Cart $item): void
    {
        $item->optionname = '';
        $item->accessories_label = '';

        $baseProduct = Product::find($item->productid);
        if (!$baseProduct || !$item->product) {
            return;
        }

        $item->product->price = $baseProduct->price;
        $item->product->discountprice = $baseProduct->discountprice;

        if ($item->optionid !== null && $item->optionid !== '') {
            $itemoptiondetail = Productoptions::find($item->optionid);
            if ($itemoptiondetail) {
                $item->optionname = $itemoptiondetail->optionname;
                $item->product->price = (float) $baseProduct->price + (float) $itemoptiondetail->price;
                if ($itemoptiondetail->discountprice) {
                    $item->product->discountprice = (float) $baseProduct->discountprice + (float) $itemoptiondetail->discountprice;
                } else {
                    $item->product->discountprice = (float) $baseProduct->discountprice + (float) $itemoptiondetail->price;
                }
            }
        }

        self::appendToCartItem($item);
    }

    /**
     * @param mixed $accessoriesInput
     */
    private static function isEmptyPayload($accessoriesInput): bool
    {
        if ($accessoriesInput === null || $accessoriesInput === '') {
            return true;
        }
        if (is_string($accessoriesInput)) {
            $t = trim($accessoriesInput);
            if ($t === '' || $t === '[]' || $t === 'null') {
                return true;
            }
            $d = json_decode($t, true);
            if (is_array($d) && count($d) === 0) {
                return true;
            }
        }
        if (is_array($accessoriesInput) && count($accessoriesInput) === 0) {
            return true;
        }

        return false;
    }

    /**
     * @param mixed $accessoriesInput
     * @return array|null
     */
    private static function decodeSelections($accessoriesInput)
    {
        if ($accessoriesInput === null || $accessoriesInput === '') {
            return [];
        }
        if (is_array($accessoriesInput)) {
            return $accessoriesInput;
        }
        if (!is_string($accessoriesInput)) {
            return null;
        }
        $decoded = json_decode($accessoriesInput, true);

        return is_array($decoded) ? $decoded : null;
    }
}
