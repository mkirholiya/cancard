<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDevice extends Model
{
    use HasFactory;

    protected $table = 'user_devices';

    protected $fillable = [
        'user_id',
        'device_uuid',
        'name',
        'device_type',
        'platform',
        'browser',
        'last_ip',
        'session_id',
        'last_country',
        'last_city',
        'is_verified',
        'trusted_at',
        'last_used_at',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'trusted_at' => 'datetime',
        'last_used_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeUnverified($query)
    {
        return $query->where('is_verified', false);
    }
}
