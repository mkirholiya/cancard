<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderStatus extends Model
{
    use HasFactory;

    protected $table = 'order_statuses';

    protected $fillable = [
        'code',
        'label',
        'badge_color',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Labels keyed by code for dropdowns (DB first, then Order constants).
     */
    public static function optionsForSelect(): array
    {
        $fromDb = static::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('label')
            ->pluck('label', 'code')
            ->all();

        if (! empty($fromDb)) {
            return $fromDb;
        }

        return Order::ORDER_STATUSES;
    }
}
