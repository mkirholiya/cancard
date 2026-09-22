<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PickupOutlet extends Model
{
    use HasFactory;

    protected $table = 'pickup_outlets';

    protected $fillable = [
        'name',
        'address',
        'city',
        'state',
        'postcode',
        'country',
        'phone',
        'email',
        'operating_hours',
        'instructions',
        'status',
        'is_default',
    ];

    protected $casts = [
        'status'     => 'boolean',
        'is_default' => 'boolean',
    ];

    /**
     * Mutator to handle both boolean and string status values cleanly.
     */
    public function setStatusAttribute($value)
    {
        $this->attributes['status'] = in_array($value, [1, true, '1', 'active', 'Active'], true) ? 1 : 0;
    }

    /**
     * Scope query to only include active outlets.
     */
    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->where('status', 1)->orWhere('status', 'active');
        });
    }

    /**
     * Get single-line formatted address.
     */
    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->address,
            $this->city,
            $this->state,
            $this->postcode,
            $this->country,
        ]);

        return implode(', ', $parts);
    }

    /**
     * Relationship to orders placed for this outlet.
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'pickup_outlet_id');
    }
}
