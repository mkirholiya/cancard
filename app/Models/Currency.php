<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasFactory;

    protected $fillable = [
        'currency_name',
        'exchange_rate',
        'currency_symbol',
        'decimal_numbers',
        'code',
        'status',
        'is_default',
        'sort_order',
        'description',
        'metadata'
    ];

    protected $casts = [
        'exchange_rate' => 'decimal:4',
        'decimal_numbers' => 'integer',
        'is_default' => 'boolean',
        'sort_order' => 'integer',
        'metadata' => 'array',
    ];

    /**
     * Scope a query to only include active currencies.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include default currencies.
     */
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    /**
     * Scope a query to order currencies by sort_order then currency_name.
     */
    public function scopeOrdered($query)
    {
        return $query->orderByRaw('(sort_order IS NULL), sort_order ASC')->orderBy('currency_name', 'asc');
    }

    /**
     * Format amount with currency symbol and decimal places.
     *
     * @param float $amount
     * @return string
     */
    public function formatAmount($amount)
    {
        return $this->currency_symbol . number_format($amount, $this->decimal_numbers);
    }

    /**
     * Convert amount from base currency to this currency.
     *
     * @param float $amount
     * @return float
     */
    public function convertAmount($amount)
    {
        return $amount * $this->exchange_rate;
    }

    /**
     * Get default currency.
     *
     * @return static|null
     */
    public static function getDefault()
    {
        return static::default()->active()->first();
    }
}
