<?php

namespace App\Services;

use App\Jobs\SendOrderEmailJob;
use App\Models\Order;
use App\Models\OrderPayment;
use Illuminate\Support\Facades\Log;

class WebhookService
{
    protected RefundService $refundService;

    public function __construct(RefundService $refundService)
    {
        $this->refundService = $refundService;
    }

    /**
     * Dispatch a verified Stripe event to the appropriate handler.
     * Returns false if the event type is unrecognised.
     */
    public function handleEvent(\Stripe\Event $event): bool
    {
        Log::info('Stripe webhook received', [
            'event_id'   => $event->id,
            'event_type' => $event->type,
        ]);

        switch ($event->type) {
            case 'payment_intent.succeeded':
                $this->handlePaymentIntentSucceeded($event->data->object);
                break;

            case 'payment_intent.payment_failed':
                $this->handlePaymentIntentFailed($event->data->object);
                break;

            case 'charge.refunded':
                $this->handleChargeRefunded($event->data->object);
                break;

            default:
                Log::debug('Stripe webhook: unhandled event type', ['type' => $event->type]);
                return false;
        }

        return true;
    }

    // -------------------------------------------------------------------------
    // Event handlers
    // -------------------------------------------------------------------------

    private function handlePaymentIntentSucceeded(\Stripe\PaymentIntent $intent): void
    {
        $order = $this->findOrderByIntent($intent->id);
        if (!$order) {
            return;
        }

        // Idempotency: skip if already processing/completed
        if (! in_array($order->status, ['pending', 'awaiting_payment'], true)) {
            Log::info('Webhook: payment_intent.succeeded already handled', ['order_id' => $order->id]);
            return;
        }

        // Upsert payment record
        $payment = OrderPayment::where('payment_intent_id', $intent->id)->first();
        if (!$payment) {
            $paymentId = OrderPayment::recordPaymentIntent(
                $order->user_id,
                $intent->id,
                $intent->status,
                $intent->amount_received / 100,
                strtoupper($intent->currency),
                is_object($intent->payment_method) ? $intent->payment_method->id : $intent->payment_method,
                $intent->toArray()
            );
        } else {
            $payment->update([
                'stripe_status' => $intent->status,
                'txn_status'    => $intent->status,
            ]);
            $paymentId = $payment->id;
        }

        $order->update([
            'payment_id'        => $paymentId,
            'payment_intent_id' => $intent->id,
            'stripe_status'     => $intent->status,
            'payment_type'      => 'Online Paid',
            'status'            => resolveOrderStatusFromSetting('default_online_order_status', 'processing'),
        ]);

        // Send order confirmation emails
        try {
            $orderItems   = $order->order_items()->with('product')->get();
            $orderPayment = OrderPayment::find($paymentId);
            SendOrderEmailJob::dispatch($order, $orderItems, $orderPayment, 0); // admin
            SendOrderEmailJob::dispatch($order, $orderItems, $orderPayment, 1); // customer
        } catch (\Exception $e) {
            Log::error('Webhook: order email dispatch failed', [
                'order_id' => $order->id,
                'error'    => $e->getMessage(),
            ]);
        }

        Log::info('Webhook: payment_intent.succeeded handled', ['order_id' => $order->id]);
    }

    private function handlePaymentIntentFailed(\Stripe\PaymentIntent $intent): void
    {
        $order = $this->findOrderByIntent($intent->id);
        if (!$order) {
            return;
        }

        $lastError = $intent->last_payment_error;
        $reason    = $lastError ? ($lastError->message ?? 'Payment failed') : 'Payment failed';

        // Update or create payment record
        $payment = OrderPayment::where('payment_intent_id', $intent->id)->first();
        if ($payment) {
            $payment->update([
                'stripe_status' => 'payment_failed',
                'txn_status'    => 'payment_failed',
            ]);
        } else {
            OrderPayment::recordPaymentIntent(
                $order->user_id,
                $intent->id,
                'payment_failed',
                $order->totalamount,
                strtoupper($intent->currency ?? $order->currency ?? 'cad'),
                null,
                ['reason' => $reason]
            );
        }

        $order->update([
            'payment_intent_id' => $intent->id,
            'stripe_status'     => 'payment_failed',
            'status'            => 'pending',
        ]);

        Log::warning('Webhook: payment_intent.payment_failed handled', [
            'order_id' => $order->id,
            'reason'   => $reason,
        ]);
    }

    private function handleChargeRefunded(\Stripe\Charge $charge): void
    {
        try {
            $this->refundService->handleChargeRefunded($charge->toArray());
        } catch (\Exception $e) {
            Log::error('Webhook: charge.refunded handler error', [
                'charge_id' => $charge->id,
                'error'     => $e->getMessage(),
            ]);
        }
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    private function findOrderByIntent(string $intentId): ?Order
    {
        $order = Order::where('payment_intent_id', $intentId)->first();

        if (!$order) {
            Log::warning('Webhook: order not found for payment intent', ['intent_id' => $intentId]);
        }

        return $order;
    }
}
