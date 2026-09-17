<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditApproval extends Model
{
    use HasFactory;

    protected $table = 'credit_approvals';

    protected $fillable = [
        'user_id',
        'order_id',
        'company_name',
        'email',
        'phone',
        'title',
        'billing_address',
        'role',
        'status',
        'approved_at',
        'credit_revoked_at',
        'notes',
    ];

    protected $casts = [
        'approved_at'       => 'datetime',
        'credit_revoked_at' => 'datetime',
    ];

    /**
     * Relationship to User (1-to-1 inverse)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relationship to Order (optional initial triggering order)
     */
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function isNone(): bool
    {
        return empty($this->status) || $this->status === 'none';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isRevoked(): bool
    {
        return in_array($this->status, ['revoked', 'disabled'], true);
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function hasRevokeFlag(): bool
    {
        return !is_null($this->credit_revoked_at);
    }
}
