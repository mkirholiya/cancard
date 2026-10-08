<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\InsufficientStockException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\PaymentRequest;
use App\Http\Requests\Frontend\PurchaseOrderRequest;
use App\Jobs\SendOrderEmailJob;
use App\Models\Cart;
use App\Models\CreditApproval;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Services\InventoryService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Session;
use App\Notifications\CreditApprovalRequestNotification;
use App\Services\AdminNotifier;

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
        $isCreditApproved = auth()->user()->isCreditApproved();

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

        if ($order->status !== 'pending' && $order->status !== 'awaiting_payment') {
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
            Cart::clearForUserOrSession($order->user_id ?? Auth::id(), Session::getId());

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
                // Orders placed with Purchase Order are pending payment
                'status'       => 'pending',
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

            // Generate single Stripe payment link for this PO order once
            try {
                $this->paymentService->createStripeCheckoutSession($order->fresh());
            } catch (\Exception $e) {
                Log::warning('PaymentController::processPurchaseOrder stripe link creation error: ' . $e->getMessage());
            }

            // PO confirmed — clear cart now
            Cart::clearForUserOrSession($order->user_id ?? Auth::id(), Session::getId());

            // Send confirmation emails
            try {
                $orderItems = $order->order_items()->with('product')->get();
                SendOrderEmailJob::dispatch($order->fresh(), $orderItems, null, 0);
            } catch (\Exception $e) {
                Log::error('PaymentController::processPurchaseOrder mail error', ['error' => $e->getMessage()]);
            }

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

    /**
     * Redirect customer directly to Stripe Checkout for paying a pending PO order.
     */
    public function payNowStripe(int $orderId)
    {
        $order = Order::findOrFail($orderId);

        if (Auth::check() && !auth('admin')->check() && $order->user_id && $order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to order.');
        }

        if (!in_array($order->status, ['pending', 'awaiting_payment'])) {
            return redirect()->route('orderdetail', $order->id)
                ->with('error', 'This order is already processed or paid.');
        }

        try {
            $stripeUrl = $this->paymentService->createStripeCheckoutSession($order);
            return redirect()->away($stripeUrl);
        } catch (\Exception $e) {
            Log::error('PaymentController::payNowStripe failed', [
                'order_id' => $orderId,
                'error'    => $e->getMessage(),
            ]);

            return redirect()->route('orderdetail', $order->id)
                ->with('error', 'Unable to initiate Stripe payment: ' . $e->getMessage());
        }
    }

    /**
     * Return the Stripe payment link as JSON for clipboard copying.
     */
    public function getStripePaymentLink(int $orderId)
    {
        $order = Order::findOrFail($orderId);

        if (Auth::check() && !auth('admin')->check() && $order->user_id && $order->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            $stripeUrl = $this->paymentService->createStripeCheckoutSession($order);
            return response()->json([
                'success'      => true,
                'payment_link' => $stripeUrl,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handle return from Stripe Checkout upon successful payment.
     */
    public function stripeSuccess(Request $request, int $orderId)
    {
        $order = Order::findOrFail($orderId);

        $sessionId = $request->query('session_id');

        if ($sessionId && in_array($order->status, ['pending', 'awaiting_payment'])) {
            try {
                $this->paymentService->confirmStripeCheckoutSession($order, $sessionId);
            } catch (\Exception $e) {
                Log::error('PaymentController::stripeSuccess confirmation error', [
                    'order_id'   => $orderId,
                    'session_id' => $sessionId,
                    'error'      => $e->getMessage(),
                ]);
            }
        }

        $order->refresh();

        if (Auth::check() && Auth::id() === $order->user_id) {
            return redirect()->route('orderdetail', $order->id)
                ->with('success', 'Thank you! Your payment of $' . number_format($order->totalamount, 2) . ' ' . strtoupper($order->currency ?? 'CAD') . ' was processed successfully.');
        }

        return redirect()->route('order.success')
            ->with('success', 'Payment successful! Order #' . $order->orderno . ' has been updated to Processing.');
    }

    // -------------------------------------------------------------------------

    private function findUserOrder(int $orderId): ?Order
    {
        return Order::with('pickupOutlet')
            ->where('id', $orderId)
            ->where('user_id', Auth::id())
            ->first();
    }

    /**
     * Customer requests credit approval from the checkout payment page.
     * Information entered here is stored in credit_approvals table only
     * and does NOT alter customer profile.
     */
    public function requestCreditApproval(Request $request)
    {
        $validated = $request->validate([
            'order_id'        => 'required|integer|exists:orders,id',
            'company_name'    => 'required|string|max:255',
            'email'           => 'required|email|max:255',
            'phone'           => 'required|string|max:50',
            'title'           => 'nullable|string|max:100',
            'billing_address' => 'required|string|max:1000',
            'role'            => 'nullable|string|max:100',
        ]);

        $order = $this->findUserOrder((int) $validated['order_id']);
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found.'], 404);
        }

        /** @var \App\Models\User $user */
        $user = auth()->user();

        // Check if customer has a revoke flag (Red Flag indicator)
        $hasRevokeFlag = $user->hasCreditRevokeFlag();

        // 1. One user can have only a single credit approvals row (updateOrCreate by user_id)
        $creditApproval = CreditApproval::updateOrCreate(
            ['user_id' => $user->id],
            [
                'order_id'        => $order->id,
                'company_name'    => $validated['company_name'],
                'email'           => $validated['email'],
                'phone'           => $validated['phone'],
                'title'           => $validated['title'] ?? null,
                'billing_address' => $validated['billing_address'],
                'role'            => $validated['role'] ?? null,
                'status'          => 'pending',
            ]
        );

        // 2. Keep user credit status synced without modifying profile data (name, company, email, phone, address untouched)
        $user->is_credit_approve = 'pending';
        $user->save();

        // 3. Notification payload using credit approval application details
        $contactName = trim(($order->bfirstname ?? '') . ' ' . ($order->blastname ?? '')) ?: ($user->name ?? 'N/A');
        $details = [
            'user_id'         => $user->id,
            'credit_id'       => $creditApproval->id,
            'customerno'      => $user->customerno ?: $user->customer_id,
            'order_id'        => $order->id,
            'orderno'         => $order->orderno,
            'order_total'     => formatAmount($order->totalamount, 2) . ' ' . $order->currency,
            'real_email'      => $user->email,
            'real_name'       => $user->name,
            'company_name'    => $creditApproval->company_name,
            'contact_name'    => $contactName,
            'title'           => $creditApproval->title,
            'role'            => $creditApproval->role,
            'address'         => $creditApproval->billing_address,
            'billing_address' => $creditApproval->billing_address,
            'email'           => $creditApproval->email,
            'phone'           => $creditApproval->phone,
            'has_revoke_flag' => $hasRevokeFlag,
            'revoked_date'    => ($creditApproval->credit_revoked_at ?? $user->credit_revoked_at) ? formatDate($creditApproval->credit_revoked_at ?? $user->credit_revoked_at) : null,
        ];

        $notification = new CreditApprovalRequestNotification($details);

        // 4. Send via Database channel to all active admins
        try {
            AdminNotifier::notifyAllActive($notification);
        } catch (\Exception $e) {
            Log::error('AdminNotifier credit approval request error', ['error' => $e->getMessage()]);
        }

        // 5. Send via Email channel to sales@cancard.com
        try {
            Notification::route('mail', 'sales@cancard.com')->notify($notification);
        } catch (\Exception $e) {
            Log::error('Email notification credit approval request error to sales@cancard.com', ['error' => $e->getMessage()]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Credit approval request has been sent to sales@cancard.com. Our team will review your credit application. You can continue to buy via credit card.',
            'status'  => 'pending',
            'order_address' => [
                'name'    => $order->bfirstname . ' ' . $order->blastname,
                'address' => $order->bstreetaddress1 . ($order->bstreetaddress2 ? ', ' . $order->bstreetaddress2 : ''),
                'city'    => $order->bcity,
                'country' => $order->bcountry,
                'postcode'=> $order->bpostcode,
            ]
        ]);
    }
}
