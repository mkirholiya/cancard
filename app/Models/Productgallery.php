<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Productgallery extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    protected $casts = [
        'accessory_tags' => 'array',
    ];
}
