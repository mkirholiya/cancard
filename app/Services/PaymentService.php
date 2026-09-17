<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderPayment;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session as StripeSession;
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

    /**
     * Create or retrieve a Stripe Checkout Session URL for the order.
     *
     * @throws \Exception
     */
    public function createStripeCheckoutSession(Order $order): string
    {
        // 1. If payment link already exists in the model, return it immediately (never recreate)
        if (!empty($order->stripe_payment_link)) {
            return $order->stripe_payment_link;
        }

        // 2. Double check fresh record from database to prevent duplicate creations
        $fresh = Order::where('id', $order->id)->first(['stripe_payment_link', 'stripe_session_id', 'status']);
        if ($fresh && !empty($fresh->stripe_payment_link)) {
            $order->stripe_payment_link = $fresh->stripe_payment_link;
            $order->stripe_session_id   = $fresh->stripe_session_id;
            return $fresh->stripe_payment_link;
        }

        // 3. Do not create new payment link if order is already paid/processing
        if (!in_array($order->status, ['pending', 'awaiting_payment'])) {
            throw new \Exception('This order is already processed or paid.');
        }

        if (empty(config('services.stripe.secret'))) {
            throw new \RuntimeException('Stripe secret key is not configured.');
        }

        try {
            $amountInCents = (int) round($order->totalamount * 100);
            $currency      = strtolower($order->currency ?? 'cad');

            $session = StripeSession::create([
                'payment_method_types' => ['card'],
                'line_items'           => [[
                    'price_data' => [
                        'currency'     => $currency,
                        'product_data' => [
                            'name'        => 'Order ' . $order->orderno,
                            'description' => 'Payment for CanCard Order #' . $order->orderno,
                        ],
                        'unit_amount'  => $amountInCents,
                    ],
                    'quantity'   => 1,
                ]],
                'mode'                 => 'payment',
                'customer_email'       => $order->email,
                'client_reference_id'  => (string) $order->id,
                'metadata'             => [
                    'order_id' => (string) $order->id,
                    'order_no' => (string) $order->orderno,
                ],
                'success_url'          => route('order.payment.stripe-success', ['orderId' => $order->id]) . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url'           => route('orderdetail', $order->id),
            ]);

            $order->update([
                'stripe_session_id'   => $session->id,
                'stripe_payment_link' => $session->url,
            ]);

            Log::info('Stripe Payment Link created ONCE for order', [
                'order_id'   => $order->id,
                'session_id' => $session->id,
                'url'        => $session->url,
            ]);

            return $session->url;

        } catch (ApiErrorException $e) {
            Log::error('Stripe Checkout Session creation failed', [
                'order_id' => $order->id,
                'error'    => $e->getMessage(),
            ]);
            throw new \Exception('Unable to create Stripe payment link: ' . $e->getMessage());
        }
    }

    /**
     * Confirm a Stripe Checkout Session payment and update the order.
     *
     * @throws \Exception
     */
    public function confirmStripeCheckoutSession(Order $order, string $sessionId): array
    {
        try {
            $session = StripeSession::retrieve([
                'id'     => $sessionId,
                'expand' => ['payment_intent.payment_method'],
            ]);

            if ($session->payment_status !== 'paid') {
                throw new \Exception('Payment session has not been completed. Status: ' . $session->payment_status);
            }

            $intent   = $session->payment_intent;
            $intentId = is_object($intent) ? $intent->id : $intent;
            $pmId     = null;
            if (is_object($intent)) {
                if (is_object($intent->payment_method)) {
                    $pmId = $intent->payment_method->id;
                } else {
                    $pmId = $intent->payment_method;
                }
            }

            $paymentId = OrderPayment::recordPaymentIntent(
                (int) ($order->user_id ?? 0),
                $intentId ?? ('cs_' . $session->id),
                'succeeded',
                ($session->amount_total ?? ($order->totalamount * 100)) / 100,
                strtoupper($session->currency ?? ($order->currency ?? 'cad')),
                $pmId,
                $session->toArray()
            );

            $order->update([
                'payment_id'        => $paymentId,
                'payment_intent_id' => $intentId,
                'stripe_status'     => 'succeeded',
                'stripe_session_id' => $session->id,
                'payment_type'      => 'Online Paid',
                'status'            => resolveOrderStatusFromSetting('default_online_order_status', 'processing'),
            ]);

            Log::info('Stripe Checkout Session payment confirmed', [
                'order_id'   => $order->id,
                'session_id' => $session->id,
                'payment_id' => $paymentId,
            ]);

            return [
                'success'    => true,
                'payment_id' => $paymentId,
                'status'     => 'succeeded',
            ];

        } catch (\Exception $e) {
            Log::error('Stripe Checkout Session confirmation failed', [
                'order_id'   => $order->id,
                'session_id' => $sessionId,
                'error'      => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
