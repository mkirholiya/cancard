<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'title',
        'group_name',
        'value',
        'details',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    /**
     * Fixed group options for the add/edit setting form (select dropdown).
     *
     * @return string[]
     */
    public static function formGroupNames(): array
    {
        $builtInGroups = ['general', 'security', 'tax_shipping', 'orders', 'shop_messages'];
        $dbGroups = static::distinctGroupNames()->all();

        return array_values(array_unique(array_merge($builtInGroups, $dbGroups)));
    }

    /**
     * Distinct group_name values as stored in the database (defines tabs / filter groups).
     */
    public static function distinctGroupNames(): Collection
    {
        return static::query()
            ->whereNotNull('group_name')
            ->where('group_name', '!=', '')
            ->select('group_name')
            ->distinct()
            ->orderBy('group_name')
            ->pluck('group_name');
    }

    /**
     * Display label: underscores → spaces, ucwords.
     */
    public static function groupLabel(?string $groupName): string
    {
        if ($groupName === null || $groupName === '') {
            return '—';
        }

        $labels = [
            'general' => 'General Settings',
            'security' => 'Security & Verification',
            'tax_shipping' => 'Tax & Shipping',
            'orders' => 'Orders',
            'shop_messages' => 'Shop Messages',
        ];

        return $labels[$groupName] ?? ucwords(str_replace('_', ' ', $groupName));
    }
}
