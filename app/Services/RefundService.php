<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\Refund;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\ApiErrorException;
use Stripe\Refund as StripeRefund;
use Stripe\Stripe;

class RefundService
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Issue a full Stripe refund for an order.
     *
     * @throws \Exception
     */
    public function issueFullRefund(Order $order, string $reason = 'requested_by_customer'): Refund
    {
        return $this->issueStripeRefund($order, null, $reason, 'full');
    }

    /**
     * Issue a partial Stripe refund for an order.
     *
     * @throws \Exception
     */
    public function issuePartialRefund(Order $order, float $amount, string $reason = 'requested_by_customer'): Refund
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Refund amount must be greater than zero.');
        }

        if ($amount > $order->totalamount) {
            throw new \InvalidArgumentException('Refund amount cannot exceed the order total.');
        }

        return $this->issueStripeRefund($order, $amount, $reason, 'partial');
    }

    /**
     * Record an offline/manual refund (no Stripe API call).
     */
    public function issueOfflineRefund(Order $order, float $amount, string $notes = ''): Refund
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Refund amount must be greater than zero.');
        }

        $refund = Refund::create([
            'order_id'     => $order->id,
            'payment_id'   => $order->payment_id,
            'amount'       => $amount,
            'type'         => 'offline',
            'status'       => 'succeeded',
            'reason'       => 'Offline / manual refund',
            'notes'        => $notes,
            'processed_by' => Auth::guard('admin')->id(),
            'processed_at' => now(),
        ]);

        $this->updateOrderRefundStatus($order, $amount);

        Log::info('Offline refund recorded', [
            'order_id'  => $order->id,
            'refund_id' => $refund->id,
            'amount'    => $amount,
        ]);

        return $refund;
    }

    /**
     * Handle a Stripe charge.refunded webhook event.
     * Idempotent: skips if already processed.
     */
    public function handleChargeRefunded(array $chargeData): void
    {
        $chargeId = $chargeData['id'] ?? null;
        if (!$chargeId) {
            return;
        }

        // Find order via payment intent
        $intentId = $chargeData['payment_intent'] ?? null;
        if (!$intentId) {
            return;
        }

        $order = Order::where('payment_intent_id', $intentId)->first();
        if (!$order) {
            Log::warning('RefundService: order not found for intent', ['intent_id' => $intentId]);
            return;
        }

        foreach ($chargeData['refunds']['data'] ?? [] as $refundData) {
            $stripeRefundId = $refundData['id'];

            // Idempotency check
            if (Refund::where('stripe_refund_id', $stripeRefundId)->exists()) {
                continue;
            }

            $refund = Refund::create([
                'order_id'        => $order->id,
                'payment_id'      => $order->payment_id,
                'stripe_refund_id' => $stripeRefundId,
                'amount'          => $refundData['amount'] / 100,
                'type'            => $this->inferRefundType($order, $refundData['amount'] / 100),
                'status'          => $refundData['status'] === 'succeeded' ? 'succeeded' : 'failed',
                'reason'          => $refundData['reason'] ?? null,
                'stripe_response' => json_encode($refundData),
                'processed_at'    => now(),
            ]);

            if ($refund->status === 'succeeded') {
                $this->updateOrderRefundStatus($order, $refund->amount);
            }
        }
    }

    /**
     * Core Stripe refund logic.
     *
     * @throws \Exception
     */
    private function issueStripeRefund(Order $order, ?float $amount, string $reason, string $type): Refund
    {
        if (empty(config('services.stripe.secret'))) {
            throw new \RuntimeException('Stripe secret key is not configured.');
        }

        if (!$order->payment_intent_id) {
            throw new \RuntimeException('No Stripe Payment Intent found for this order.');
        }

        // Validate reason against Stripe's allowed values
        $allowedReasons = ['duplicate', 'fraudulent', 'requested_by_customer'];
        if (!in_array($reason, $allowedReasons)) {
            $reason = 'requested_by_customer';
        }

        try {
            $params = [
                'payment_intent' => $order->payment_intent_id,
                'reason'         => $reason,
                'metadata'       => [
                    'order_id' => $order->id,
                    'order_no' => $order->orderno,
                ],
            ];

            if ($amount !== null) {
                $params['amount'] = (int) round($amount * 100);
            }

            $stripeRefund = StripeRefund::create($params);

            $refund = Refund::create([
                'order_id'        => $order->id,
                'payment_id'      => $order->payment_id,
                'stripe_refund_id' => $stripeRefund->id,
                'amount'          => $stripeRefund->amount / 100,
                'type'            => $type,
                'status'          => $stripeRefund->status === 'succeeded' ? 'succeeded' : 'pending',
                'reason'          => $reason,
                'stripe_response' => json_encode($stripeRefund->toArray()),
                'processed_by'    => Auth::guard('admin')->id(),
                'processed_at'    => now(),
            ]);

            if ($refund->status === 'succeeded') {
                $this->updateOrderRefundStatus($order, $refund->amount);
            }

            Log::info('Stripe refund issued', [
                'order_id'        => $order->id,
                'stripe_refund_id' => $stripeRefund->id,
                'amount'          => $refund->amount,
                'type'            => $type,
            ]);

            return $refund;

        } catch (ApiErrorException $e) {
            Log::error('Stripe refund failed', [
                'order_id' => $order->id,
                'error'    => $e->getMessage(),
            ]);
            throw new \Exception('Stripe refund failed: ' . $e->getMessage());
        }
    }

    /**
     * Update order status after a successful refund.
     */
    private function updateOrderRefundStatus(Order $order, float $refundedAmount): void
    {
        $totalRefunded = (float) $order->refunds()->where('status', 'succeeded')->sum('amount')
            + $refundedAmount;

        $newStatus = $totalRefunded >= $order->totalamount ? 'refunded' : $order->status;

        $order->update(['status' => $newStatus]);
    }

    /**
     * Infer whether this webhook refund is full or partial.
     */
    private function inferRefundType(Order $order, float $amount): string
    {
        return abs($amount - $order->totalamount) < 0.01 ? 'full' : 'partial';
    }
}
