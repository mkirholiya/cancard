<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    use HasFactory;

    protected $table = 'refunds';

    protected $fillable = [
        'order_id',
        'payment_id',
        'stripe_refund_id',
        'amount',
        'type',
        'status',
        'reason',
        'notes',
        'processed_by',
        'processed_at',
        'stripe_response',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
        'amount'       => 'decimal:2',
    ];

    public const TYPES = [
        'full'    => 'Full Refund',
        'partial' => 'Partial Refund',
        'offline' => 'Offline / Manual Refund',
    ];

    public const STATUSES = [
        'pending'   => 'Pending',
        'succeeded' => 'Succeeded',
        'failed'    => 'Failed',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function payment()
    {
        return $this->belongsTo(OrderPayment::class, 'payment_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'processed_by');
    }
}
