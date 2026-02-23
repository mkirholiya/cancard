<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageReview extends Model
{
    use HasFactory;

    protected $table = 'reviews';

    protected $fillable = [
        'customer_name',
        'rating',
        'review_text',
        'customer_image',
        'status',
        'order'
    ];

    protected $casts = [
        'rating' => 'integer',
        'status' => 'boolean',
        'order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Scope to get only active reviews
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Scope to order by the custom order field
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc')->orderBy('created_at', 'desc');
    }
}
