<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'coupon_name',
        'discount_type',
        'coupon_discount',
        'maximum_discount_amount',
        'allow_free_shipping',
        'start_date',
        'coupon_validity',
        'status',
        'products',
        'categories',
        'users',
        'minimum_spend',
        'usage_limit',
        'coupon_count',
        'used_count',
    ];

    protected $casts = [
        'allow_free_shipping' => 'boolean',
        'status' => 'boolean',
        'products' => 'array',
        'categories' => 'array',
        'users' => 'array',
        'start_date' => 'datetime',
        'coupon_validity' => 'datetime',
    ];

    /**
     * Check if coupon is currently valid
     */
    public function isValid()
    {
        if (!$this->status) {
            return false;
        }

        $now = Carbon::now();

        if ($this->start_date && $now->lt($this->start_date)) {
            return false;
        }

        if ($this->coupon_validity && $now->gt($this->coupon_validity)) {
            return false;
        }

        return true;
    }

    /**
     * Check if coupon has remaining usage
     */
    public function hasUsageRemaining()
    {
        $usageLimit = isset($this->usage_limit) ? $this->usage_limit : 1;

        // If coupon_count is null or 0, it means unlimited
        if (!$this->coupon_count) {
            $maxUses = $usageLimit;
        } else {
            $maxUses = $this->coupon_count * $usageLimit;
        }

        return $this->used_count < $maxUses;
    }

    /**
     * Calculate discount amount for given total
     */
    public function calculateDiscount($totalAmount)
    {
        $discountAmount = 0;

        if ($this->discount_type === 'percentage') {
            $discountAmount = $totalAmount * ($this->coupon_discount / 100);

            // Apply maximum discount limit if set
            if ($this->maximum_discount_amount && $discountAmount > $this->maximum_discount_amount) {
                $discountAmount = $this->maximum_discount_amount;
            }
        } elseif ($this->discount_type === 'fixed') {
            $discountAmount = $this->coupon_discount;

            // Ensure discount doesn't exceed total amount
            if ($discountAmount > $totalAmount) {
                $discountAmount = $totalAmount;
            }
        }

        return round($discountAmount, 2);
    }

    public function isActive(): bool
    {
        if (!$this->status) return false;

        try {
            $startDate = Carbon::createFromFormat('Y-m-d H:i:s', $this->start_date);
            $validityDate = Carbon::createFromFormat('Y-m-d H:i:s', $this->coupon_validity);
            return $startDate->isPast() && $validityDate->isFuture();
        } catch (\Exception $e) {
            return false;
        }
    }

    public function incrementLimitUsed(): void
    {
        $usageLimit = isset($this->usage_limit) ? $this->usage_limit : 1;

        // If coupon_count is null or 0, it means unlimited
        if (!$this->coupon_count) {
            $maxUses = $usageLimit;
        } else {
            $maxUses = $this->coupon_count * $usageLimit;
        }

        // Stop if total usage limit reached
        if ($this->used_count >= $maxUses) {
            return;
        }

        $this->increment('used_count');
        $this->refresh();
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function getCreatedAtFormattedAttribute()
    {
        return $this->created_at ? $this->created_at->format('m-d-Y') : null;
    }

    public function getUpdatedAtFormattedAttribute()
    {
        return $this->updated_at ? $this->updated_at->format('m-d-Y') : null;
    }

    public function getStartDateFormattedAttribute()
    {
        return $this->start_date ? $this->start_date->format('m-d-Y') : null;
    }

    public function getCouponValidityFormattedAttribute()
    {
        return $this->coupon_validity ? $this->coupon_validity->format('m-d-Y') : null;
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
