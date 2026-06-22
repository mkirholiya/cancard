<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class ServiceUser extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'service_users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'phone_updates',
        'company_name',
        'service_address',
        'remember_token',
    ];

    /**
     * Get the tickets for the service user.
     */
    public function tickets()
    {
        return $this->hasMany(ServiceTicket::class, 'service_user_id');
    }
}
