<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAdvice extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone_number',
        'company_name',
        'business_name',
        'message',
        'email',
        'status',
        'image',
    ];
}
