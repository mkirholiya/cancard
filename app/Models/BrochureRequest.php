<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrochureRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'name',
        'email',
        'contact_no',
        'company_name',
        'lang',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
