<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAccessoryItem extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'price' => 'decimal:2',
        'is_default' => 'boolean',
    ];

    public function group()
    {
        return $this->belongsTo(ProductAccessoryGroup::class, 'product_accessory_group_id');
    }

    public function galleryImage()
    {
        return $this->belongsTo(Productgallery::class, 'product_gallery_id');
    }
}
