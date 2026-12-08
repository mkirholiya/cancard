<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerContact extends Model
{
    use HasFactory;

    protected $table = 'customer_contacts';

    protected $fillable = [
        'user_id',
        'address_id',
        'spire_contact_id',
        'spire_address_id',
        'address_type',
        'ship_id',
        'name',
        'contact_type',
        'phone',
        'cell',
        'fax',
        'email',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function isFromSpire(): bool
    {
        return $this->spire_contact_id !== null;
    }
}
