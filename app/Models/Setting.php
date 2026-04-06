<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'title',
        'group_name',
        'value',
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
        return ['general', 'tax_shipping', 'orders', 'shop_messages'];
    }

    /**
     * Generate a unique settings key from a human title (lowercase, underscores).
     */
    public static function uniqueKeyFromTitle(string $title): string
    {
        $base = Str::slug(trim($title), '_');
        if ($base === '') {
            $base = 'setting';
        }
        $key = $base;
        $i = 2;
        while (static::query()->where('key', $key)->exists()) {
            $key = $base . '_' . $i;
            $i++;
        }

        return $key;
    }

    /**
     * Admin-facing label when title is missing (legacy rows).
     */
    public function displayTitle(): string
    {
        if ($this->title !== null && $this->title !== '') {
            return (string) $this->title;
        }

        return ucwords(str_replace('_', ' ', (string) $this->key));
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

        return ucwords(str_replace('_', ' ', $groupName));
    }
}
