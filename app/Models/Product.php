<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    use Sluggable;

    protected $guarded = [];
    protected $table = 'products';
    protected $casts = [
        'manual_json_ld'  => 'array',
        'weight'          => 'decimal:2',
        'length'          => 'decimal:2',
        'width'           => 'decimal:2',
        'height'          => 'decimal:2',
        'stock_quantity'  => 'integer',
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
     * True when the product is in stock (or stock tracking is disabled).
     */
    public function isInStock(int $qty = 1): bool
    {
        if (!$this->isStockTracked()) {
            return true;
        }

        return $this->stock_quantity >= $qty;
    }

    /**
     * True only when tracking is enabled AND stock_quantity === 0.
     */
    public function isOutOfStock(): bool
    {
        return $this->isStockTracked() && $this->stock_quantity === 0;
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
}
