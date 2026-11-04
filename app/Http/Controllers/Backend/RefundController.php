<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\RefundRequest;
use App\Mail\RefundMail;
use App\Notifications\RefundProcessedNotification;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\OrderStatus;
use App\Models\Refund;
use App\Services\RefundService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class RefundController extends Controller
{
    protected RefundService $refundService;

    public function __construct(RefundService $refundService)
    {
        $this->middleware('permission:admin.refunds.index|admin.orders.edit')->only(['index']);
        $this->middleware('permission:admin.refunds.show|admin.refunds.index|admin.orders.edit')->only(['show']);
        $this->middleware('permission:admin.refunds.edit|admin.orders.edit')->only(['process']);
        $this->refundService = $refundService;
    }

    /**
     * List all refunds across all orders (DataTables server-side).
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Refund::with(['order:id,orderno,email,totalamount,status']);

            // Global search
            if (!empty($request->search['value'])) {
                $search = $request->search['value'];
                $query->where(function ($q) use ($search) {
                    $q->where('amount', 'like', "%{$search}%")
                      ->orWhere('reason', 'like', "%{$search}%")
                      ->orWhereHas('order', function ($o) use ($search) {
                          $o->where('orderno', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            }

            // Filters
            if ($request->status && $request->status !== 'all') {
                $query->where('status', $request->status);
            }
            if ($request->type && $request->type !== 'all') {
                $query->where('type', $request->type);
            }
            if (!empty($request->start_date)) {
                $query->whereDate('created_at', '>=', $request->start_date);
            }
            if (!empty($request->end_date)) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }

            $recordsTotal    = Refund::count();
            $recordsFiltered = $query->count();

            $start  = (int) ($request->start  ?? 0);
            $length = (int) ($request->length ?? 10);
            if ($length < 1) $length = 10;

            $refunds = $query->orderByDesc('created_at')->limit($length)->offset($start)->get();

            $data = $refunds->map(function ($r) {
                $typeLabel   = Refund::TYPES[$r->type]   ?? ucfirst($r->type);
                $statusLabel = Refund::STATUSES[$r->status] ?? ucfirst($r->status);

                $statusBadge = [
                    'succeeded' => 'success',
                    'failed'    => 'danger',
                    'pending'   => 'warning',
                ][$r->status] ?? 'secondary';

                $typeBadge = [
                    'full'    => 'primary',
                    'partial' => 'info',
                    'offline' => 'secondary',
                ][$r->type] ?? 'secondary';

                $orderLink = $r->order
                    ? '<a href="'.route('adminorderdetail', $r->order->id).'" class="text-primary font-weight-600">'
                      . e($r->order->orderno) . '</a>'
                    : '<span class="text-muted">—</span>';

                $action = $r->order
                    ? '<a href="'.route('admin.refund.show', $r->order->id).'"
                          class="btn btn-primary btn-sm waves-effect waves-light">
                           <i class="icon-mdi-eye mr-1"></i> View
                       </a>'
                    : '';

                return [
                    'created_at'   => $r->created_at->format('M d, Y'),
                    'order'        => $orderLink,
                    'customer'     => $r->order->email ?? '—',
                    'type'         => '<span class="badge badge-soft-'.$typeBadge.'">'.$typeLabel.'</span>',
                    'amount'       => '$'.number_format($r->amount, 2),
                    'reason'       => $r->reason ?: '—',
                    'status'       => '<span class="badge badge-soft-'.$statusBadge.'">'.$statusLabel.'</span>',
                    'notes'        => $r->notes ?: '—',
                    'actions'      => $action,
                ];
            });

            return response()->json([
                'draw'            => intval($request->draw),
                'recordsTotal'    => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data'            => $data,
            ]);
        }

        return view('backend.orders.refunds');
    }

    /**
     * Show the refund page for an order.
     */
    public function show(int $orderId)
    {
        $order = Order::with(['user', 'order_items.product', 'payment', 'refunds'])->findOrFail($orderId);

        $payment = $order->payment;
        $refunds  = $order->refunds()->orderByDesc('created_at')->get();

        $totalRefunded = $refunds->where('status', 'succeeded')->sum('amount');
        $refundable    = max(0, $order->totalamount - $totalRefunded);

        $statusMeta = ['color' => 'secondary', 'icon' => 'bx-circle'];
        $statusRow = OrderStatus::query()
            ->where('code', strtolower((string) $order->status))
            ->first();
        if ($statusRow) {
            $statusMeta['color'] = $statusRow->badge_color ?: 'secondary';
            $statusMeta['icon'] = $statusRow->icon ?: 'bx-circle';
        }

        return view('backend.orders.refund', compact(
            'order',
            'payment',
            'refunds',
            'totalRefunded',
            'refundable',
            'statusMeta'
        ));
    }

    /**
     * Process the refund submission.
     */
    public function process(RefundRequest $request, int $orderId)
    {
        $order = Order::with(['user', 'payment'])->findOrFail($orderId);

        $data       = $request->validated();
        $refundType = $data['refund_type'];
        $amount     = isset($data['refund_amount']) ? (float) $data['refund_amount'] : null;
        $reason     = $data['stripe_reason'] ?? 'requested_by_customer';
        $notes      = $data['refund_notes'] ?? '';

        try {
            switch ($refundType) {
                case 'full':
                    $refund = $this->refundService->issueFullRefund($order, $reason);
                    break;

                case 'partial':
                    $refund = $this->refundService->issuePartialRefund($order, $amount, $reason);
                    break;

                case 'offline':
                    $refund = $this->refundService->issueOfflineRefund($order, $amount, $notes);
                    break;

                default:
                    return redirect()->back()->with('alerterror', 'Invalid refund type.');
            }

            // Send refund notification emails
            $this->sendRefundEmails($order->fresh(), $refund);

            Log::info('Admin refund processed', [
                'order_id'  => $orderId,
                'type'      => $refundType,
                'amount'    => $refund->amount,
                'refund_id' => $refund->id,
            ]);

            return redirect()
                ->route('admin.refund.show', $orderId)
                ->with('alertsuccess', 'Refund of $' . number_format($refund->amount, 2) . ' processed successfully.');

        } catch (\Exception $e) {
            Log::error('Admin refund failed', [
                'order_id' => $orderId,
                'error'    => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('alerterror', 'Refund failed: ' . $e->getMessage());
        }
    }

    // -------------------------------------------------------------------------

    private function sendRefundEmails(Order $order, Refund $refund): void
    {
        try {
            $adminEmail    = config('mail.admin_email', env('ADMIN_EMAIL'));
            $customerEmail = $order->email;

            if ($adminEmail) {
                Notification::route('mail', $adminEmail)->notify(new RefundProcessedNotification($order, $refund, false));
            }

            if ($customerEmail) {
                Notification::route('mail', $customerEmail)->notify(new RefundProcessedNotification($order, $refund, true));
            }
        } catch (\Exception $e) {
            Log::error('RefundController: email send failed', ['error' => $e->getMessage()]);
        }
    }
}
