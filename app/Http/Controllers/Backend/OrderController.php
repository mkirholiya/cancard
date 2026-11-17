<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\QuoteRequest;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Quote;
use App\Models\Quoteitem;
use App\Models\Category;
use App\Models\Product;
use App\Models\Productoptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Auth;
use DB;
use Validator;
use App\Models\OrderPayment;
use App\Models\OrderStatus;
use App\Services\ProductAccessoryService;
use App\Services\PaymentService;
use App\Mail\OrderPaymentLinkMail;
use Illuminate\Support\Facades\Notification;
use App\Notifications\OrderShippedNotification;
use App\Notifications\POOrderNotification;
use App\Notifications\QuoteFileReadyNotification;
use App\Notifications\OrderPaymentLinkNotification;
use Mail;
use App\Exports\OrdersExport;
use App\Exports\QuotesExport;
use Maatwebsite\Excel\Facades\Excel;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.orders.index')->only(['myorders', 'customerOrders', 'customerQuotes']);
        $this->middleware('permission:admin.orders.export|admin.orders.index')->only(['exportOrders']);
        $this->middleware('permission:admin.orders.show|admin.orders.edit|admin.orders.index')->only(['orderdetail', 'orderInvoice']);
        $this->middleware('permission:admin.orders.edit')->only([
            'orderupdate',
            'adminOrderInvoiceTypeUpdate',
            'updatetrackingdetails',
            'sendPaymentLink',
            'getStripePaymentLink',
        ]);

        $this->middleware('permission:admin.quotes.index')->only(['myquotes']);
        $this->middleware('permission:admin.quotes.export|admin.quotes.index')->only(['exportQuotes']);
        $this->middleware('permission:admin.quotes.show|admin.quotes.edit|admin.quotes.index')->only(['myquotedetail']);
        $this->middleware('permission:admin.quotes.upload|admin.quotes.edit')->only(['uploadQuote']);
        $this->middleware('permission:admin.quotes.delete')->only(['deletequote']);
    }

    public function customerOrders(Request $request, $customerId)
    {
        if ($request->ajax()) {
            $query = Order::with('user')->where('user_id', $customerId)->select('orders.*');

            // Filter by status
            if ($request->has('status') && $request->status != 'all') {
                $query->where('status', $request->status);
            }

            // Filter by date range
            if ($request->has('start_date') && !empty($request->start_date)) {
                $query->whereDate('created_at', '>=', $request->start_date);
            }
            if ($request->has('end_date') && !empty($request->end_date)) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }

            // Search by order number or email
            if ($request->has('search') && !empty($request->search['value'])) {
                $search = $request->search['value'];
                $query->where(function ($q) use ($search) {
                    $q->where('orderno', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            }

            // Handle sorting
            if ($request->has('order')) {
                $columns = ['id', 'orderno', 'total_amount', 'status', 'created_at'];
                $column = $columns[$request->input('order.0.column')];
                $dir = $request->input('order.0.dir');
                $query->orderBy($column, $dir);
            } else {
                $query->latest('id');
            }

            $totalData = $query->count();
            $limit = $request->input('length');
            $start = $request->input('start');
            $orders = $query->offset($start)
                ->limit($limit)
                ->get();

            $data = [];
            foreach ($orders as $order) {
                $notesBadge = !empty($order->ordernotes) ? ' <span class="badge badge-soft-warning ms-1" title="' . e($order->ordernotes) . '"><i class="icon-mdi-comment-text-outline"></i> Note</span>' : '';
                $nestedData['id'] = $order->id;
                $nestedData['orderno'] = '<a target="_blank" href="' . route('adminorderdetail', $order->id) . '">' . $order->orderno . '</a>' . $notesBadge;
                $nestedData['total_amount'] = '$' . number_format($order->totalamount, 2);
                $badgeClass = $this->getStatusBadge($order->status);
                $nestedData['status'] = '<span class="badge bg-' . $badgeClass . '">' . e(ucfirst($order->status)) . '</span>';
                $nestedData['date'] = formatDate($order->created_at);
                $data[] = $nestedData;
            }

            $json_data = [
                'draw' => intval($request->input('draw')),
                'recordsTotal' => intval($totalData),
                'recordsFiltered' => intval($totalData),
                'data' => $data,
            ];

            return response()->json($json_data);
        }
    }

    public function customerQuotes(Request $request)
    {
        if ($request->ajax()) {
            $query = Quote::where('email', $request->email)->with(['quoteItems.product'])->select('quotes.*');

            // Search by user name or email
            if ($request->has('search') && !empty($request->search['value'])) {
                $search = $request->search['value'];
                $query->where(DB::raw("CONCAT(firstname, ' ', lastname)"), 'like', '%' . $search . '%');
            }

            // Filter by status
            if ($request->has('status') && $request->status != 'all') {
                $query->where('status', $request->status);
            }

            // Filter by date range
            if ($request->has('start_date') && !empty($request->start_date)) {
                $query->whereDate('created_at', '>=', $request->start_date);
            }
            if ($request->has('end_date') && !empty($request->end_date)) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }

            // Get total records count
            $totalRecords = $query->count();

            // Apply pagination
            $quotes = $query->orderBy('id', 'DESC')
                ->skip($request->start)
                ->take($request->length)
                ->get();
            $data = [];
            foreach ($quotes as $quote) {
                $products = '';
                foreach ($quote->quoteItems as $item) {
                    $products .= optional($item->product)->productname ?? 'N/A' . '<br>';
                }

                $actionButtons = '<div class="d-flex gap-2">';
                if (Auth::guard('admin')->user()->can('admin.quotes.edit')) {
                    $actionButtons .= '<a href="' . route('adminmyquotedetail', $quote->id) . '" class="btn btn-sm btn-success">
                            <i class="icon-mdi-pencil"></i>
                        </a>';
                }
                if (Auth::guard('admin')->user()->can('admin.quotes.delete')) {
                    $actionButtons .= '<a href="' . route('deletequote', $quote->id) . '" class="btn btn-sm btn-danger deleteaction">
                            <i class="icon-mdi-delete"></i>
                        </a>';
                }
                if (Auth::guard('admin')->user()->can('admin.quotes.upload')) {
                    if ($quote->status == 'pending') {
                        $actionButtons .= '<a href="javascript:void(0)"
                            class="btn btn-sm btn-info upload-quote-btn" data-bs-toggle="modal"
                            data-bs-target="#uploadQuoteModal"
                            data-quote-id="' . $quote->id . '"
                            data-quote-number="' . $quote->quoteno . '">
                            <i class="icon-mdi-upload"></i>
                        </a>';
                    } else {
                        // storage/app/public/quotea/$quote->quot_file
                           $fileUrl = \Illuminate\Support\Facades\Storage::disk()->url('' . $quote->quote_file);

                            $actionButtons .= '<a href="' . $fileUrl . '"
                                class="btn btn-sm btn-secondary" download>
                                    <i class="icon-mdi-download"></i>
                                </a>';
                    }
                }
                $actionButtons .= '</div>';
                $data[] = [
                    'quoteno' => $quote->quoteno,
                    'fullname' => $quote->firstname . ' ' . $quote->lastname,
                    'products' => $products,
                    'status' =>  '<span class="badge font-size-12 badge-soft-' . ($quote->status == 'pending' ? 'danger' : 'success') . '">' . ucfirst($quote->status) . '</span>',
                    'created_at' => formatDate($quote->created_at),
                    'actions' => $actionButtons
                ];
            }

            return response()->json([
                'draw' => intval($request->draw),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $data
            ]);
        }

        return view('backend.order.myquotes');
    }

    protected function getStatusBadge(?string $status): string
    {
        static $fromDb;

        if ($fromDb === null) {
            $fromDb = array_change_key_case(
                OrderStatus::query()->pluck('badge_color', 'code')->all(),
                CASE_LOWER
            );
        }

        $code = strtolower((string) $status);
        $color = $fromDb[$code] ?? null;

        if ($color !== null && $color !== '') {
            return $color;
        }

        return 'secondary';
    }

    public function myorders(Request $request)
    {
        if ($request->ajax()) {
            $query = Order::with(['user', 'payment'])->select('orders.*');

            // Search by user name or email or payment fields
            if ($request->has('search') && !empty($request->search['value'])) {
                $search = $request->search['value'];
                $query->where(function ($q) use ($search) {
                    $q->where('orderno', 'like', '%' . $search . '%')
                        ->orWhere(DB::raw('CONCAT(bfirstname, " ", blastname)'), 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('payment_type', 'like', '%' . $search . '%')
                        ->orWhere('stripe_status', 'like', '%' . $search . '%');
                });
            }

            // Filter by status
            if ($request->has('status') && $request->status != 'all') {
                $query->where('status', $request->status);
            }

            // Filter by payment status
            if ($request->filled('payment_status') && $request->payment_status != 'all') {
                $pStatus = $request->payment_status;
                if ($pStatus === 'succeeded') {
                    $query->where(function ($q) {
                        $q->where('stripe_status', 'succeeded')
                          ->orWhereHas('payment', function ($pq) {
                              $pq->where('stripe_status', 'succeeded')
                                ->orWhere('txn_status', 'succeeded');
                          });
                    });
                } elseif ($pStatus === 'failed') {
                    $query->where(function ($q) {
                        $q->whereIn('stripe_status', ['failed', 'payment_failed'])
                          ->orWhereHas('payment', function ($pq) {
                              $pq->whereIn('stripe_status', ['failed', 'payment_failed'])
                                ->orWhereIn('txn_status', ['failed', 'FAILED', 'payment_failed']);
                          });
                    });
                } elseif (in_array($pStatus, ['requires_action', 'pending'])) {
                    $query->where(function ($q) {
                        $q->where('stripe_status', 'like', 'requires_%')
                          ->orWhere('stripe_status', 'pending');
                    });
                } else {
                    $query->where('stripe_status', $pStatus);
                }
            }

            // Filter by date range
            if ($request->has('start_date') && !empty($request->start_date)) {
                $query->whereDate('created_at', '>=', $request->start_date);
            }
            if ($request->has('end_date') && !empty($request->end_date)) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }

            // Handle sorting (latest order on top)
            if ($request->has('order') && $request->filled('order.0.column')) {
                $columns = [
                    0 => 'id',
                    1 => 'bfirstname',
                    2 => 'email',
                    3 => 'created_at',
                    4 => 'status',
                    5 => 'payment_type',
                    6 => 'stripe_status',
                    7 => 'totalamount',
                ];
                $columnIndex = (int) $request->input('order.0.column');
                $dir = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
                if ($columnIndex === 0) {
                    $query->orderBy('id', $dir);
                } elseif ($columnIndex === 3) {
                    $query->orderBy('created_at', $dir)->orderBy('id', $dir);
                } elseif (isset($columns[$columnIndex])) {
                    $query->orderBy($columns[$columnIndex], $dir)->orderBy('id', 'desc');
                } else {
                    $query->orderBy('id', 'desc');
                }
            } else {
                $query->orderBy('id', 'desc');
            }

            // Get total records count
            $totalRecords = $query->count();

            // Apply pagination
            if ($request->filled('start')) {
                $query->skip((int) $request->start);
            }
            if ($request->filled('length') && (int) $request->length > 0) {
                $query->take((int) $request->length);
            }
            $orders = $query->get();

            $data = [];
            foreach ($orders as $order) {
                $notesBadge = !empty($order->ordernotes) ? '<span class="badge badge-soft-warning font-size-11 text-nowrap" title="' . e($order->ordernotes) . '">Note</span>' : '';
                $newBadge = ($order->status == 'pending') ? '<span class="badge badge-soft-success font-size-11 text-nowrap">New</span>' : '';
                $tags = array_filter([$newBadge, $notesBadge]);
                $tagsHtml = !empty($tags) ? '<div class="d-flex align-items-center gap-1 mt-1 flex-nowrap text-nowrap">' . implode('', $tags) . '</div>' : '';

                $paymentStatus = $order->stripe_status ?: optional($order->payment)->stripe_status ?: optional($order->payment)->txn_status;
                if ($paymentStatus && in_array(strtolower(trim($paymentStatus)), ['requires_payment_method', 'requires payment method'])) {
                    $paymentStatus = 'Pending';
                }
                $paymentType = $order->payment_type ?: (optional($order->payment)->payment_method ?? null);

                $customerName = trim($order->bfirstname . ' ' . $order->blastname) ?: (optional($order->user)->name ?: '—');

                $data[] = [
                    'orderno'        => '<div><span class="fw-bold font-size-12" style="color: #000000;">' . e($order->orderno) . '</span>' . $tagsHtml . '</div>',
                    'name'           => $customerName,
                    'customer_name'  => $customerName,
                    'email'          => $order->email,
                    'date'           => formatDate($order->created_at),
                    'status'         => ucfirst($order->status),
                    'payment_type'   => $paymentType ?: '-',
                    'payment_status' => $paymentStatus ?: '-',
                    'total'          => '$' . number_format($order->totalamount, 2),
                    'actions'        => '<div class="d-flex justify-content-center">' .
                        '<a href="' . route('adminorderdetail', $order->id) . '" class="btn btn-sm btn-light border d-inline-flex align-items-center gap-1 shadow-sm" style="border-radius: 6px; padding: 4px 8px; color: #0958a3;" title="View Order">' .
                        '<i class="icon-mdi-pencil font-size-13"></i></a></div>'
                ];
            }

            return response()->json([
                'draw' => intval($request->draw),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $data
            ]);
        }

        $stats = [
            'total'      => Order::count(),
            'processing' => Order::where('status', 'processing')->count(),
            'completed'  => Order::where('status', 'completed')->count(),
            'pending'    => Order::where('status', 'pending')->count(),
        ];

        return view('backend.order.orders', compact('stats'));
    }

    /**
     * Export orders to XLSX using Maatwebsite Excel.
     */
    public function exportOrders(Request $request)
    {
        $fileName = 'Orders_' . date('Ymd_His') . '.xlsx';
        return Excel::download(new OrdersExport($request), $fileName, \Maatwebsite\Excel\Excel::XLSX);
    }
    public function orderupdate($id, Request $request)
    {
        $orderdetail = Order::findOrFail($id);
        $orderdetail->status = $request->status;
        $orderdetail->spier_order_number = $request->spier_order_number;
        $orderdetail->purchaseno = $request->po_no;
        $orderdetail->totalamount = $request->price;
        if ($request->has('ordernotes')) {
            $orderdetail->ordernotes = $request->ordernotes;
        }
        $status = $request->status;
        $purchasedoc = $request->purchasedoc ?? null;
        $email = $request->email;

        // Record cancellation timestamp automatically
        if ($status === 'cancelled' && !$orderdetail->cancel_date) {
            $orderdetail->cancel_date = now()->format('d F Y');
        }

        $orderdetail->save();

        // Send email notification when order is shipped
        if ($status == 'shipped' && $orderdetail->wasChanged('status')) {
            try {
                Notification::route('mail', $orderdetail->email)->notify(new OrderShippedNotification($orderdetail));
            } catch (\Exception $e) {
                \Log::error('Failed to send shipped order email: ' . $e->getMessage());
            }
        }

        if (!empty($purchasedoc) && $status == 'cancelled') {
            $details = [
                'name' => 'name',
                'purchasedoc' => $purchasedoc,
                'email' => $email,
                'phoneno' => 'phone',
                'sendtocustomer' => 1,
            ];
            Notification::route('mail', $email)->notify(new POOrderNotification($details));
        }
        $notification = array(
            'message' => "Order Status Updated Successfully",
            'action' => 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function adminOrderInvoiceTypeUpdate($id, Request $request)
    {
        $validateData = $request->validate(
            [
                'invoice_type' => 'required',
                'invoice_file' => 'nullable|mimes:pdf',

            ]
        );

        $invoice_fileName = '';
        if ($request->hasFile('invoice_file')) {
            // Storage::disk()->delete('/uploads/invoice_file/' . $oldbanner);
            $invoice_fileName = 'Invoice_' . $id . '.' . request()->invoice_file->getClientOriginalExtension();
            $request->invoice_file->storeAs('uploads/invoice_file', $invoice_fileName, config('filesystems.default', 'public'));
        }

        $orderdetail = Order::find($id);
        $orderdetail->invoice_type = $request->invoice_type;
        $orderdetail->invoice_uploaded_file = $invoice_fileName;
        $orderdetail->save();
        $notification = array(
            'message' => "Order Invoice created Successfully",
            'action' => 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function updatetrackingdetails($id, Request $request)
    {
        // return $request;
        // die;
        $orderdetail = Order::find($id);
        $orderdetail->trackingno = $request->trackingno;
        $orderdetail->trackingurl = $request->trackingurl;
        $orderdetail->trackingdetails = $request->trackingdetails;
        $orderdetail->ship_via = $request->ship_via;
        $orderdetail->fob = $request->fob;
        $orderdetail->terms = $request->terms;
        $orderdetail->sls_rep = $request->sls_rep;
        $orderdetail->um = $request->um;
        $orderdetail->save();
        $notification = array(
            'message' => "Order tracking info Updated Successfully",
            'action' => 'success'
        );
        return redirect()->back()->with($notification);
    }
    public function orderdetail($id, Request $request)
    {
        $order = Order::with('pickupOutlet')->find($id);
        $orderpaymentdetail = null;

        if ($order) {
            $orderitems = OrderItem::with(['product'])
                ->where('order_id', $id)
                ->get();

            if (!empty($order->payment_id)) {
                $orderpaymentdetail = OrderPayment::find($order->payment_id);
            }
            if (empty($orderpaymentdetail) && !empty($order->payment_intent_id)) {
                $orderpaymentdetail = OrderPayment::where('payment_intent_id', $order->payment_intent_id)
                    ->orWhere('txn_id', $order->payment_intent_id)
                    ->latest()
                    ->first();
            }

            // Ensure single Stripe payment link exists for pending PO orders
            if ($order->payment_type === 'Purchase Order' && in_array($order->status, ['pending', 'awaiting_payment']) && empty($order->stripe_payment_link)) {
                try {
                    $orderModelForLink = Order::find($id);
                    if ($orderModelForLink) {
                        $order->stripe_payment_link = app(PaymentService::class)->createStripeCheckoutSession($orderModelForLink);
                    }
                } catch (\Exception $e) {
                    \Log::warning('Deferred stripe link generation: ' . $e->getMessage());
                }
            }
        }

        // Refund data
        $orderModel      = \App\Models\Order::find($id);
        $refunds         = $orderModel ? $orderModel->refunds()->orderByDesc('created_at')->get() : collect();
        $totalRefunded   = $refunds->where('status', 'succeeded')->sum('amount');
        $isRefundable    = $orderModel && $orderModel->isRefundable();
        $refundInitiated = $refunds->isNotEmpty();

        $statusMeta = ['color' => 'secondary', 'icon' => 'bx-circle'];
        if ($order) {
            $statusRow = OrderStatus::query()
                ->where('code', strtolower((string) $order->status))
                ->first();
            if ($statusRow) {
                $statusMeta['color'] = $statusRow->badge_color ?: 'secondary';
                $statusMeta['icon'] = $statusRow->icon ?: 'bx-circle';
            }
        }

        return view('backend.order.orderdetail', compact(
            'order',
            'orderitems',
            'orderpaymentdetail',
            'refunds',
            'totalRefunded',
            'isRefundable',
            'refundInitiated',
            'statusMeta'
        ));
    }
    public function myquotes(Request $request)
    {
        if ($request->ajax()) {
            $query = Quote::with(['quoteItems.product'])->select('quotes.*');

            // Search by user name or email
            if ($request->has('search') && !empty($request->search['value'])) {
                $search = $request->search['value'];
                $query->where(DB::raw("CONCAT(firstname, ' ', lastname)"), 'like', '%' . $search . '%');
            }

            // Filter by status
            if ($request->has('status') && $request->status != 'all') {
                $query->where('status', $request->status);
            }

            // Filter by date range
            if ($request->has('start_date') && !empty($request->start_date)) {
                $query->whereDate('created_at', '>=', $request->start_date);
            }
            if ($request->has('end_date') && !empty($request->end_date)) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }

            // Get total records count
            $totalRecords = $query->count();

            // Apply pagination
            $quotes = $query->orderBy('id', 'DESC')
                ->skip($request->start)
                ->take($request->length)
                ->get();
            $data = [];
            foreach ($quotes as $quote) {
                $products = '';
                foreach ($quote->quoteItems as $item) {
                    $products .= optional($item->product)->productname ?? 'N/A' . '<br>';
                }

                $actionButtons = '<div class="d-flex gap-2">';
                if (Auth::guard('admin')->user()->can('admin.quotes.edit')) {
                    $actionButtons .= '<a href="' . route('adminmyquotedetail', $quote->id) . '" class="btn btn-sm btn-success">
                            <i class="icon-mdi-pencil"></i>
                        </a>';
                }
                if (Auth::guard('admin')->user()->can('admin.quotes.delete')) {
                    $actionButtons .= '<a data-id="' . $quote->id . '" href="javascript:void(0)" class="btn btn-sm btn-danger deleteaction">
                        <i class="icon-mdi-delete"></i>
                    </a>';
                }
                if (Auth::guard('admin')->user()->can('admin.quotes.upload')) {
                    if ($quote->status == 'pending') {
                        $actionButtons .= '<a href="javascript:void(0)"
                            class="btn btn-sm btn-info upload-quote-btn" data-bs-toggle="modal"
                            data-bs-target="#uploadQuoteModal"
                            data-quote-id="' . $quote->id . '"
                            data-quote-number="' . $quote->quoteno . '">
                            <i class="icon-mdi-upload"></i>
                        </a>';
                    } else {
                        // storage/app/public/quotea/$quote->quot_file
                           $fileUrl = \Illuminate\Support\Facades\Storage::disk()->url('' . $quote->quote_file);

                            $actionButtons .= '<a href="' . $fileUrl . '"
                                class="btn btn-sm btn-secondary" download>
                                    <i class="icon-mdi-download"></i>
                                </a>';
                    }
                }
                $actionButtons .= '</div>';
                $data[] = [
                    'quoteno' => $quote->quoteno,
                    'fullname' => $quote->firstname . ' ' . $quote->lastname,
                    'products' => $products,
                    'status' =>  '<span class="badge font-size-12 badge-soft-' . ($quote->status == 'pending' ? 'danger' : 'success') . '">' . ucfirst($quote->status) . '</span>',
                    'created_at' => formatDate($quote->created_at),
                    'actions' => $actionButtons
                ];
            }

            return response()->json([
                'draw' => intval($request->draw),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $data
            ]);
        }

        return view('backend.order.myquotes');
    }

    /**
     * Export quotes to XLSX using Maatwebsite Excel.
     */
    public function exportQuotes(Request $request)
    {
        $fileName = 'Quotes_' . date('Ymd_His') . '.xlsx';
        return Excel::download(new QuotesExport($request), $fileName, \Maatwebsite\Excel\Excel::XLSX);
    }

    public function myquotedetail(Request $request, $id)
    {
        $quote = Quote::find($id);
        if (!$quote) {
            return redirect()->route('adminmyquotes')->with('message', 'Quote not found.')->with('alert-type', 'error');
        }

        $quoteitems = DB::table('quoteitems')
            ->join('products', 'quoteitems.productid', '=', 'products.id')
            ->where('quoteitems.quoteid', $id)
            ->select(
                'products.slug',
                'products.productname',
                'products.productimage',
                'quoteitems.id',
                'quoteitems.productid',
                'quoteitems.qty',
                'quoteitems.optionid',
                'quoteitems.accessories_json'
            )
            ->get();

        foreach ($quoteitems as $item) {
            $item->optionname = '';
            if ($item->optionid !== null && $item->optionid !== '') {
                $itemoptiondetail = Productoptions::find($item->optionid);
                if ($itemoptiondetail) {
                    $item->optionname = $itemoptiondetail->optionname;
                }
            }
        }
        ProductAccessoryService::attachAccessoryLabelsToQuoteRows($quoteitems);

        $quoteFileLinks = [];
        if (!empty($quote->quote_file)) {
            $raw = $quote->quote_file;
            $paths = is_array($raw) ? $raw : json_decode($raw, true);
            if (!is_array($paths)) {
                $paths = [$raw];
            }
            $disk = Storage::disk('public');
            foreach ($paths as $path) {
                $path = is_string($path) ? trim($path) : '';
                if ($path === '') {
                    continue;
                }
                if ($disk->exists($path)) {
                    $quoteFileLinks[] = [
                        'url' => $disk->url($path),
                        'name' => basename($path),
                    ];
                }
            }
        }

        return view('backend.order.myquotedetail', compact('quote', 'quoteitems', 'quoteFileLinks'));
    }
    public function deletequote($id)
    {
        $quote = Quote::findOrFail($id);

        // Delete quote files if they exist
        if ($quote->quote_file) {
            $filePaths = json_decode($quote->quote_file, true);
            if (is_array($filePaths)) {
                foreach ($filePaths as $filePath) {
                    $fullPath = storage_path('app/public/' . $filePath);
                    if (file_exists($fullPath)) {
                        unlink($fullPath);
                    }
                }
            } else {
                // Handle legacy single file (backward compatibility)
                $fullPath = storage_path('app/public/' . $quote->quote_file);
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }
        }

        Quoteitem::where('quoteid', $id)->delete();
        $quote->delete();

        return response()->json([
            'success' => true,
            'message' => 'Quote deleted successfully'
        ]);
    }

    /**
     * Upload quote file and send email to customer
     */
    public function uploadQuote(QuoteRequest $request)
    {
        $quote = Quote::findOrFail($request->quote_id);

        // Handle multiple file uploads
        if ($request->hasFile('quote_files')) {
            $filePaths = [];
            $uploadedFiles = $request->file('quote_files');

            // Filter out empty file inputs and process only actual files
            foreach ($uploadedFiles as $index => $file) {
                if ($file && $file->isValid()) {
                    $fileName = 'quote_' . time() . '_' . $quote->id . '_' . ($index + 1) . '.' . $file->getClientOriginalExtension();

                    // Store the file in storage/app/public/quotes
                    $file->storeAs('public/quotes', $fileName);
                    $filePaths[] = 'quotes/' . $fileName;
                }
            }

            // Only proceed if at least one file was uploaded
            if (empty($filePaths)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid files were uploaded.'
                ], 400);
            }

            // Update quote with file paths as JSON
            $quote->update([
                'quote_file' => json_encode($filePaths),
                'status' => 'quoted',
            ]);

            $details = [
                'quote' => $quote,
                'message' => $request->message ?? '',
                'file_paths' => $filePaths,
                'quote_number' => $quote->quoteno,
            ];

            try {
                // Send email to customer
                Notification::route('mail', $quote->email)->notify(new QuoteFileReadyNotification($details, false));
                // Send to admin
                Notification::route('mail', env('ADMIN_EMAIL'))->notify(new QuoteFileReadyNotification($details, true));
            } catch (\Exception $e) {
                \Log::error('Quote upload error: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Quote submitted successfully!'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No files were uploaded.'
        ], 400);
    }


    public function orderInvoice($id)
    {
        $orderModel = Order::with(['order_items', 'user'])->findOrFail($id);
        $order = $orderModel->toArray();
        $order['name'] = $orderModel->user ? $orderModel->user->name : trim(($orderModel->bfirstname ?? '') . ' ' . ($orderModel->blastname ?? ''));
        return view('backend.order.orderinvoice', compact('order'));
    }

    /**
     * Send Stripe payment link to customer via email.
     */
    public function sendPaymentLink(Request $request, $id, PaymentService $paymentService)
    {
        $order = Order::findOrFail($id);

        if (!in_array($order->status, ['pending', 'awaiting_payment'])) {
            return response()->json([
                'success' => false,
                'message' => 'This order is already processed or paid.',
            ], 400);
        }

        try {
            $paymentLink = $paymentService->createStripeCheckoutSession($order);

            Notification::route('mail', $order->email)->notify(new OrderPaymentLinkNotification($order, $paymentLink));

            return response()->json([
                'success'      => true,
                'message'      => 'Payment link sent successfully to ' . $order->email,
                'payment_link' => $paymentLink,
            ]);

        } catch (\Exception $e) {
            \Log::error('OrderController::sendPaymentLink failed', [
                'order_id' => $id,
                'error'    => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to send payment link: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get or create Stripe payment link for copying.
     */
    public function getStripePaymentLink(Request $request, $id, PaymentService $paymentService)
    {
        $order = Order::findOrFail($id);

        try {
            $paymentLink = $paymentService->createStripeCheckoutSession($order);

            return response()->json([
                'success'      => true,
                'payment_link' => $paymentLink,
            ]);

        } catch (\Exception $e) {
            \Log::error('OrderController::getStripePaymentLink failed', [
                'order_id' => $id,
                'error'    => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to generate payment link: ' . $e->getMessage(),
            ], 500);
        }
    }
}
