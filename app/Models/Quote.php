<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    use HasFactory;
    //use Sluggable;
    public $timestamps = true;
    protected $guarded = [];
    protected $table = 'quotes';

    protected $fillable = [
        'quoteno',
        'firstname',
        'lastname',
        'email',
        'phone',
        'company_name',
        'message',
        'quote_file',
        'status',
    ];

    public function quoteItems()
    {
        return $this->hasMany(Quoteitem::class, 'quoteid');
    }

}
