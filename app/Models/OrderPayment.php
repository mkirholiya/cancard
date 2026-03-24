<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderPayment extends Model
{
    use HasFactory;

    protected $table = 'order_payment';

    protected $fillable = [
        'user_id',
        'payment_method',
        'txn_id',
        'txn_status',
        'payment_intent_id',
        'stripe_status',
        'stripe_payment_method',
        'amount',
        'currency',
        'response_string',
        'txn_datetime',
    ];

    protected $casts = [
        'txn_datetime' => 'datetime',
        'amount'       => 'decimal:2',
    ];

    public function order()
    {
        return $this->hasOne(Order::class, 'payment_id');
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class, 'payment_id');
    }

    /**
     * Legacy helper: record a raw charge response (kept for backward compat).
     */
    public static function insertPaymentResponse($userId, $paymentStatus, $pgResponse)
    {
        $insertData = [
            'user_id'        => $userId,
            'payment_method' => 'Stripe',
            'response_string' => json_encode($pgResponse),
            'txn_status'     => $paymentStatus,
        ];

        if ($paymentStatus === 'SUCCESS') {
            $insertData['txn_id']       = $pgResponse['id'] ?? null;
            $insertData['amount']       = isset($pgResponse['amount_captured'])
                ? $pgResponse['amount_captured'] / 100
                : null;
            $insertData['txn_status']   = $pgResponse['status'] ?? 'succeeded';
            $insertData['txn_datetime'] = now();
        }

        return self::insertGetId($insertData);
    }

    /**
     * Record a Payment Intent response.
     */
    public static function recordPaymentIntent(
        int $userId,
        string $intentId,
        string $stripeStatus,
        float $amount,
        string $currency = 'CAD',
        ?string $paymentMethod = null,
        ?array $rawResponse = null
    ): int {
        return self::insertGetId([
            'user_id'               => $userId,
            'payment_method'        => 'Stripe',
            'txn_id'                => $intentId,
            'txn_status'            => $stripeStatus,
            'payment_intent_id'     => $intentId,
            'stripe_status'         => $stripeStatus,
            'stripe_payment_method' => $paymentMethod,
            'amount'                => $amount,
            'currency'              => strtoupper($currency),
            'response_string'       => json_encode($rawResponse),
            'txn_datetime'          => now(),
        ]);
    }
}
