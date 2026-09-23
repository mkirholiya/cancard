<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Laravel\Scout\Searchable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    use Sluggable;
    use Searchable;

    protected $guarded = [];
    protected $table = 'products';
    protected $casts = [
        'manual_json_ld'               => 'array',
        'accessory_gallery_priority'   => 'array',
        'qty_discount_tiers'           => 'array',
        'weight'          => 'decimal:2',
        'length'          => 'decimal:2',
        'width'           => 'decimal:2',
        'height'          => 'decimal:2',
        'stock_quantity'  => 'integer',
        'unit_multiplier' => 'decimal:4',
        'allow_backorders' => 'boolean',
    ];

    /**
     * Whether this product has stock tracking enabled.
     * NULL stock_quantity means tracking is off — product is always available.
     */
    public function isStockTracked(): bool
    {
        return !is_null($this->stock_quantity);
    }

    /**
     * Whether customers may order above on-hand quantity (tracked products only).
     */
    public function allowsBackorders(): bool
    {
        return (bool) ($this->allow_backorders ?? true);
    }

    /**
     * True when the product is in stock (or stock tracking is disabled).
     */
    public function isInStock(int $qty = 1): bool
    {
        if (!$this->isStockTracked()) {
            return true;
        }

        if ($this->allowsBackorders()) {
            return true;
        }

        return $this->stock_quantity >= $qty;
    }

    /**
     * True when the product cannot be purchased (tracked, no stock, backorders off).
     */
    public function isOutOfStock(): bool
    {
        return $this->isStockTracked()
            && (int) $this->stock_quantity === 0
            && !$this->allowsBackorders();
    }

    /**
     * Best matching quantity-tier discount percent for a single cart line (0–100).
     */
    public function resolveQuantityDiscountPercent(int $lineQty): float
    {
        $tiers = $this->qty_discount_tiers;

        if ($tiers === null || $tiers === '') {
            return 0.0;
        }
        if (is_string($tiers)) {
            $decoded = json_decode($tiers, true);
            $tiers = is_array($decoded) ? $decoded : [];
        }
        if (!is_array($tiers) || $lineQty < 1) {
            return 0.0;
        }
        $best = 0.0;
        foreach ($tiers as $row) {
            if (is_object($row)) {
                $row = (array) $row;
            }
            if (!is_array($row)) {
                continue;
            }
            $min = isset($row['min_qty']) ? (int) $row['min_qty'] : 0;
            $pct = isset($row['percent']) ? (float) $row['percent'] : 0.0;
            if ($min >= 1 && $lineQty >= $min && $pct > $best) {
                $best = min(100.0, $pct);
            }
        }

        return $best;
    }

    /**
     * Admin number input display — decimal cast otherwise shows "1000.0000".
     */
    public static function formatUnitMultiplierInput($value): string
    {
        if ($value === null || $value === '') {
            return '1';
        }
        $m = (float) $value;
        if (abs($m - round($m)) < 0.0000001) {
            return (string) (int) round($m);
        }

        return rtrim(rtrim(number_format($m, 4, '.', ''), '0'), '.');
    }

    /**
     * Static label for listing / product detail only (not cart-dependent), e.g. "5,000 pcs / unit".
     */
    public function unitPackagingLabel(): ?string
    {
        $m = (float) ($this->unit_multiplier ?? 1);
        if ($m <= 1) {
            return null;
        }
        if (abs($m - round($m)) < 0.0000001) {
            $formatted = number_format((int) round($m), 0, '.', ',');
        } else {
            $formatted = rtrim(rtrim(number_format($m, 4, '.', ''), '0'), '.');
        }

        return $formatted . ' pcs / unit';
    }
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

    public function getCustomerPrice()
    {
        if (auth()->check()) {
            $customerPricing = Customerpricing::where('productid', $this->id)
                ->where('customerid', auth()->id())
                ->first();

            if ($customerPricing && !is_null($customerPricing->price)) {
                return $customerPricing->price;
            }
        }

        return $this->price;
    }

    public function productoption()
    {
        return $this->hasOne(Productoptions::class, 'productid', 'id');
    }

    public function getCustomerDiscountPrice()
    {
        if (auth()->check()) {
            $customerPricing = Customerpricing::where('productid', $this->id)
                ->where('customerid', auth()->id())
                ->first();

            if ($customerPricing && !is_null($customerPricing->discountprice)) {
                return $customerPricing->discountprice;
            }
        }

        return $this->discountprice;
    }

    public function getPriceAttribute($value)
    {
        // Only apply customer pricing if user is logged in
        if (auth()->check()) {
            $customerPricing = Customerpricing::where('productid', $this->attributes['id'])
                ->where('customerid', auth()->id())
                ->first();

            if ($customerPricing && !is_null($customerPricing->price)) {
                return $customerPricing->price;
            }
        }

        return $value;
    }

    public function getDiscountpriceAttribute($value)
    {
        // Only apply customer pricing if user is logged in
        if (auth()->check()) {
            $customerPricing = Customerpricing::where('productid', $this->attributes['id'])
                ->where('customerid', auth()->id())
                ->first();

            if ($customerPricing && !is_null($customerPricing->discountprice)) {
                return $customerPricing->discountprice;
            }
        }

        return $value;
    }



    public function quoteItems()
    {
        return $this->hasMany(Quoteitem::class, 'productid');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'catids');
    }

    public function favorite()
    {
        return $this->hasOne(\App\Models\Favorite::class)
            ->when(auth()->check(), function($query) {
                $query->where('user_id', auth()->id());
            });
    }

    public function isFavorited()
    {
        return $this->favorite()->exists();
    }

    public function getFavoriteAttribute()
    {
        if (!auth()->check()) {
            return null;
        }

        return $this->favorite()->first();
    }

    public function accessoryGroups()
    {
        return $this->hasMany(ProductAccessoryGroup::class, 'product_id')->orderBy('sort_order');
    }

    /**
     * Alias for productsku
     */
    public function getSkuAttribute(): ?string
    {
        return $this->productsku;
    }

    /**
     * Get the name of the index associated with the model.
     */
    public function searchableAs(): string
    {
        return 'products_index';
    }

    /**
     * Determine if the model should be searchable.
     */
    public function shouldBeSearchable(): bool
    {
        return (int) $this->status === 1;
    }

    /**
     * Get the indexable data array for the model.
     */
    public function toSearchableArray(): array
    {
        return [
            'id' => (int) $this->id,
            'productname' => (string) $this->productname,
            'productsku' => (string) $this->productsku,
            'producttags' => (string) $this->producttags,
            'shortdescription' => strip_tags((string) $this->shortdescription),
            'slug' => (string) $this->slug,
            'productimage' => (string) $this->productimage,
            'price' => (float) ($this->getRawOriginal('price') ?? 0),
            'discountprice' => (float) ($this->getRawOriginal('discountprice') ?? 0),
            'category_name' => $this->category ? (string) $this->category->name : '',
            'catids' => $this->catids,
            'status' => (int) $this->status,
            'istopproduct' => (int) ($this->istopproduct ?? 0),
            'order' => (int) ($this->order ?? 0),
        ];
    }
}
