<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'firstname',
        'lastname',
        'address1',
        'address2',
        'city',
        'province_id',
        'zipcode',
        'country_id',
        'address_type',
        'is_default',
        'company_name',
        'phone',
        'fax',
        'email',
        'ship_id',
        'spire_address_id',
    ];

    protected $table = 'addresses';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function contacts()
    {
        return $this->hasMany(CustomerContact::class);
    }

    public function isFromSpire(): bool
    {
        return !empty($this->spire_address_id);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

}
