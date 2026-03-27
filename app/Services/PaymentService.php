<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderPayment;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\ApiErrorException;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class PaymentService
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Create a Stripe Payment Intent for the given order.
     *
     * @throws \Exception
     */
    public function createPaymentIntent(Order $order): PaymentIntent
    {
        if (empty(config('services.stripe.secret'))) {
            throw new \RuntimeException('Stripe secret key is not configured.');
        }

        try {
            $amountInCents = (int) round($order->totalamount * 100);
            $currency      = strtolower($order->currency ?? 'cad');

            $intent = PaymentIntent::create([
                'amount'               => $amountInCents,
                'currency'             => $currency,
                'description'          => 'Order ' . $order->orderno,
                'metadata'             => [
                    'order_id'  => $order->id,
                    'order_no'  => $order->orderno,
                    'user_id'   => $order->user_id,
                ],
                'automatic_payment_methods' => ['enabled' => true],
            ]);

            // Persist the intent ID on the order immediately
            $order->update([
                'payment_intent_id' => $intent->id,
                'stripe_status'     => $intent->status,
            ]);

            Log::info('PaymentIntent created', [
                'order_id'  => $order->id,
                'intent_id' => $intent->id,
                'amount'    => $amountInCents,
            ]);

            return $intent;

        } catch (ApiErrorException $e) {
            Log::error('Stripe PaymentIntent creation failed', [
                'order_id' => $order->id,
                'error'    => $e->getMessage(),
            ]);
            throw new \Exception('Unable to initialise payment: ' . $e->getMessage());
        }
    }

    /**
     * Retrieve an existing Payment Intent from Stripe.
     *
     * @throws \Exception
     */
    public function retrievePaymentIntent(string $intentId): PaymentIntent
    {
        try {
            return PaymentIntent::retrieve($intentId);
        } catch (ApiErrorException $e) {
            Log::error('Stripe PaymentIntent retrieval failed', [
                'intent_id' => $intentId,
                'error'     => $e->getMessage(),
            ]);
            throw new \Exception('Unable to retrieve payment: ' . $e->getMessage());
        }
    }

    /**
     * Confirm a Payment Intent and update the order + payment record accordingly.
     *
     * Called after the frontend confirms the payment via Stripe.js and the
     * client receives a `payment_intent.succeeded` signal (or webhook fires).
     *
     * @throws \Exception
     */
    public function confirmPayment(Order $order, string $intentId): array
    {
        try {
            $intent = $this->retrievePaymentIntent($intentId);

            if ($intent->status !== 'succeeded') {
                throw new \Exception('Payment has not succeeded. Status: ' . $intent->status);
            }

            // Record in order_payment table
            $charge   = $intent->latest_charge ?? null;
            $pmId     = is_object($intent->payment_method)
                ? $intent->payment_method->id
                : $intent->payment_method;

            $paymentId = OrderPayment::recordPaymentIntent(
                $order->user_id,
                $intent->id,
                $intent->status,
                $intent->amount_received / 100,
                strtoupper($intent->currency),
                $pmId,
                $intent->toArray()
            );

            // Update order status
            $order->update([
                'payment_id'        => $paymentId,
                'payment_intent_id' => $intent->id,
                'stripe_status'     => $intent->status,
                'payment_type'      => 'Online Paid',
                'status'            => resolveOrderStatusFromSetting('default_online_order_status', 'processing'),
            ]);

            Log::info('Payment confirmed', [
                'order_id'   => $order->id,
                'intent_id'  => $intent->id,
                'payment_id' => $paymentId,
            ]);

            return [
                'success'    => true,
                'payment_id' => $paymentId,
                'status'     => $intent->status,
            ];

        } catch (\Exception $e) {
            Log::error('Payment confirmation failed', [
                'order_id'  => $order->id,
                'intent_id' => $intentId,
                'error'     => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Mark an order's payment as failed.
     */
    public function recordFailure(Order $order, string $intentId, string $reason = ''): void
    {
        $paymentId = OrderPayment::recordPaymentIntent(
            $order->user_id,
            $intentId,
            'payment_failed',
            $order->totalamount,
            strtoupper($order->currency ?? 'cad'),
            null,
            ['reason' => $reason]
        );

        $order->update([
            'payment_id'        => $paymentId,
            'payment_intent_id' => $intentId,
            'stripe_status'     => 'payment_failed',
            'status'            => 'pending',
        ]);

        Log::warning('Payment failed recorded', [
            'order_id'  => $order->id,
            'intent_id' => $intentId,
            'reason'    => $reason,
        ]);
    }
}
