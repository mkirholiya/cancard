<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quoteitem extends Model
{
    use HasFactory;
    //use Sluggable;

    protected $guarded = [];
    protected $table = 'quoteitems';

    public function product()
    {
        return $this->belongsTo(Product::class, 'productid');
    }

    public function quote()
    {
        return $this->belongsTo(Quote::class, 'quoteid');
    }

}
