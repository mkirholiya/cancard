<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\InsufficientStockException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\PaymentRequest;
use App\Http\Requests\Frontend\PurchaseOrderRequest;
use App\Jobs\SendOrderEmailJob;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Services\InventoryService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class PaymentController extends Controller
{
    protected PaymentService $paymentService;
    protected InventoryService $inventoryService;

    public function __construct(PaymentService $paymentService, InventoryService $inventoryService)
    {
        $this->middleware(['auth:sanctum,web', 'verified']);
        $this->paymentService   = $paymentService;
        $this->inventoryService = $inventoryService;
    }

    /**
     * Step 2 – Show the payment form for a pending order.
     */
    public function show(int $orderId)
    {
        $order = $this->findUserOrder($orderId);

        if (!$order) {
            return redirect()->route('orders')->with('alerterror', 'Order not found.');
        }

        if ($order->status !== 'pending') {
            return redirect()->route('orderdetail', $orderId)
                ->with('alerterror', 'This order has already been processed.');
        }

        $stripeKey        = config('services.stripe.key');
        $isCreditApproved = (bool) auth()->user()->is_credit_approve;

        return view('frontend.payment', compact('order', 'stripeKey', 'isCreditApproved'));
    }

    /**
     * Create a Stripe Payment Intent and return the client secret.
     */
    public function createIntent(Request $request, int $orderId)
    {
        $order = $this->findUserOrder($orderId);

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found.'], 404);
        }

        if ($order->payment_type === 'Purchase Order') {
            return response()->json(['success' => false, 'message' => 'This order is set to Purchase Order payment.'], 400);
        }

        if ($order->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Order is already paid.'], 400);
        }

        try {
            // Reuse existing intent if still valid
            if ($order->payment_intent_id) {
                $intent = $this->paymentService->retrievePaymentIntent($order->payment_intent_id);
                if (in_array($intent->status, ['requires_payment_method', 'requires_confirmation', 'requires_action'])) {
                    return response()->json([
                        'success'       => true,
                        'client_secret' => $intent->client_secret,
                    ]);
                }
            }

            $intent = $this->paymentService->createPaymentIntent($order);

            return response()->json([
                'success'       => true,
                'client_secret' => $intent->client_secret,
            ]);

        } catch (\Exception $e) {
            Log::error('PaymentController::createIntent error', [
                'order_id' => $orderId,
                'error'    => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Confirm a successful payment after Stripe.js resolves.
     * Called by the frontend once the Payment Intent status is "succeeded".
     */
    public function confirm(PaymentRequest $request)
    {
        $orderId   = $request->validated()['order_id'];
        $intentId  = $request->validated()['payment_intent_id'];

        $order = $this->findUserOrder($orderId);

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found.'], 404);
        }

        if (! in_array($order->status, ['pending', 'awaiting_payment'], true)) {
            return response()->json([
                'success'  => true,
                'message'  => 'Payment already confirmed.',
                'redirect' => route('order.success'),
            ]);
        }

        try {
            DB::transaction(function () use ($order, $intentId) {
                $this->paymentService->confirmPayment($order, $intentId);

                // Deduct stock — locked row-by-row to prevent race conditions
                $orderItems = $order->order_items()->with('product')->get();
                $this->inventoryService->decrementOrderStock($orderItems);
            });

            // Payment confirmed — now safe to clear the cart
            Cart::where('sessionid', Session::getId())->delete();

            // Send emails
            try {
                $orderItems   = $order->order_items()->with('product')->get();
                $orderPayment = OrderPayment::find($order->fresh()->payment_id);
                SendOrderEmailJob::dispatch($order->fresh(), $orderItems, $orderPayment, 0);
                SendOrderEmailJob::dispatch($order->fresh(), $orderItems, $orderPayment, 1);
            } catch (\Exception $e) {
                Log::error('PaymentController: email dispatch failed', ['error' => $e->getMessage()]);
            }

            session()->flash('order_id', $orderId);

            return response()->json([
                'success'  => true,
                'message'  => 'Payment successful.',
                'redirect' => route('order.success'),
            ]);

        } catch (InsufficientStockException $e) {
            Log::warning('PaymentController::confirm stock error', [
                'order_id'   => $orderId,
                'product_id' => $e->productId,
                'available'  => $e->available,
                'requested'  => $e->requested,
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);

        } catch (\Exception $e) {
            Log::error('PaymentController::confirm error', [
                'order_id'  => $orderId,
                'intent_id' => $intentId,
                'error'     => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Handle a failed payment notification from the frontend.
     */
    public function failed(Request $request, int $orderId)
    {
        $order = $this->findUserOrder($orderId);

        if ($order && $order->payment_intent_id) {
            try {
                $this->paymentService->recordFailure(
                    $order,
                    $order->payment_intent_id,
                    $request->input('error_message', 'Payment declined')
                );
            } catch (\Exception $e) {
                Log::error('PaymentController::failed error', ['error' => $e->getMessage()]);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Payment was not completed. Please try again.',
        ]);
    }

    /**
     * Complete a Purchase Order payment.
     * Called via AJAX from the payment page when the user selects "Purchase Order".
     */
    public function processPurchaseOrder(PurchaseOrderRequest $request)
    {

        $order = $this->findUserOrder((int) $request->order_id);

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found.'], 404);
        }

        if (!in_array($order->status, ['pending', 'awaiting_payment'])) {
            return response()->json([
                'success'  => true,
                'message'  => 'Order already processed.',
                'redirect' => route('order.success'),
            ]);
        }

        try {
            $updateData = [
                'payment_type' => 'Purchase Order',
                'purchaseno'   => $request->purchaseno,
                // PO is an offline payment method; align with checkout non-card orders (not card / Stripe).
                'status'       => resolveOrderStatusFromSetting('default_offline_order_status', 'pending'),
            ];

            if ($request->hasFile('purchasedoc')) {
                $filename = 'ci' . uniqid() . '.' . $request->purchasedoc->getClientOriginalExtension();
                $request->purchasedoc->storeAs('uploads/orders', $filename, config('filesystems.default', 'public'));
                $updateData['purchasedoc'] = $filename;
            }

            DB::transaction(function () use ($order, $updateData) {
                $order->update($updateData);

                // Deduct stock with row-level lock
                $orderItems = $order->order_items()->with('product')->get();
                $this->inventoryService->decrementOrderStock($orderItems);
            });

            // PO confirmed — clear cart now
            Cart::where('sessionid', Session::getId())->delete();

            // Send confirmation emails
            try {
                $orderItems = $order->order_items()->with('product')->get();
                SendOrderEmailJob::dispatch($order->fresh(), $orderItems, null, 0);
                SendOrderEmailJob::dispatch($order->fresh(), $orderItems, null, 1);
            } catch (\Exception $e) {
                Log::error('PO email dispatch failed', ['error' => $e->getMessage()]);
            }

            session()->flash('order_id', $order->id);

            return response()->json([
                'success'  => true,
                'message'  => 'Your order has been placed successfully.',
                'redirect' => route('order.success'),
            ]);

        } catch (InsufficientStockException $e) {
            Log::warning('PaymentController::processPurchaseOrder stock error', [
                'order_id'   => $request->order_id,
                'product_id' => $e->productId,
                'available'  => $e->available,
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);

        } catch (\Exception $e) {
            Log::error('PaymentController::processPurchaseOrder error', [
                'order_id' => $request->order_id,
                'error'    => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Could not process order: ' . $e->getMessage(),
            ], 500);
        }
    }

    // -------------------------------------------------------------------------

    private function findUserOrder(int $orderId): ?Order
    {
        return Order::where('id', $orderId)
            ->where('user_id', Auth::id())
            ->first();
    }
}
