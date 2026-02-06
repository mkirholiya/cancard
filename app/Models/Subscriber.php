<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'status'
    ];

    protected $table = 'newsletter';

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Scope a query to only include active subscriberes.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
