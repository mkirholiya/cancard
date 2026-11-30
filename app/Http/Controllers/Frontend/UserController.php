<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\RegisterRequest;
use App\Notifications\NewCustomerRegisteredNotification;
use App\Services\AdminNotifier;
use App\Http\Requests\Frontend\LoginValidation;
use App\Http\Requests\Frontend\ProfileRequest;
use App\Http\Requests\Frontend\AddressRequest;
use App\Http\Requests\Frontend\BillingAddressRequest;
use App\Mail\RegisterMail;
use App\Mail\NewsletterMail;
use App\Notifications\CustomerRegisteredMailNotification;
use App\Notifications\NewsletterSubscribedNotification;
use Illuminate\Support\Facades\Notification;
use App\Models\Country;
use App\Models\Province;
use App\Models\Subscriber;
use App\Services\ProductAccessoryService;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Quote;
use App\Models\Quoteitem;
use App\Models\Category;
use App\Models\Product;
use App\Models\Productoptions;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Auth;
use DB;
use Mail;
use Stripe\ShippingRate;
use Validator;
use App\Models\OrderPayment;
use App\Models\PaymentSetting;
use App\Models\Address;
use App\Models\Cart;
use App\Models\POupload;
use App\Models\UserDevice;
use App\Services\DeviceService;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    protected function validator(array $data)
    {
        return Validator::make(
            $data,
            [
                'phoneno' => 'required|phone',
                'customer_id' => 'required',
                'company' => 'required',
                'email' => 'required|email|max:255|unique:users',
                'password' => 'required|confirmed|min:10|regex:/[A-Z]/|regex:/[0-9]/|regex:/[@$!%*#?&]/',
            ],
            [
                'password.regex' => 'The password must be at least 10 characters and contain at least one uppercase character, one number, and one special character.',
                'posttitle.required' => 'The Title field is required.',
            ]
        );
    }
    protected function create(array $data)
    {
        $pass = Hash::make(trim($data['password']));
        return User::create([
            'customer_id' => $data['customer_id'],
            'name' => $data['name'],
            'phoneno' => $data['phoneno'],
            'company' => $data['company'],
            'posttitle' => $data['posttitle'],
            'email' => $data['email'],
            //'password' => bcrypt($data['password']),
            'password' => $pass,
            'status' => 2,
        ]);
    }

    public function myorders(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }
            return redirect()->route('login');
        }

        // Legacy DataTables fallback
        if ($request->ajax() && $request->has('draw')) {
            $baseQuery = Order::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
            });

            $totalRecords = (clone $baseQuery)->count();
            $query = clone $baseQuery;

            $searchValue = trim($request->input('search.value', ''));
            if ($searchValue !== '') {
                $cleanSearch = ltrim($searchValue, '#');
                $query->where(function ($q) use ($searchValue, $cleanSearch) {
                    $q->where('orderno', 'like', '%' . $searchValue . '%')
                      ->orWhere('orderno', 'like', '%' . $cleanSearch . '%')
                      ->orWhere('purchaseno', 'like', '%' . $searchValue . '%')
                      ->orWhere('status', 'like', '%' . $searchValue . '%')
                      ->orWhere('totalamount', 'like', '%' . $searchValue . '%')
                      ->orWhere('order_date', 'like', '%' . $searchValue . '%')
                      ->orWhere('created_at', 'like', '%' . $searchValue . '%');
                });
            }

            $recordsFiltered = (clone $query)->count();

            $orderColIdx = $request->input('order.0.column');
            $orderDir    = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

            if ($orderColIdx == 0) {
                $query->orderBy('id', $orderDir);
            } elseif ($orderColIdx == 1) {
                $query->orderBy('orderno', $orderDir);
            } elseif ($orderColIdx == 2) {
                $query->orderBy('purchaseno', $orderDir);
            } elseif ($orderColIdx == 3) {
                $query->orderBy('status', $orderDir);
            } elseif ($orderColIdx == 4) {
                $query->orderBy('stripe_status', $orderDir);
            } elseif ($orderColIdx == 5) {
                $query->orderBy('totalamount', $orderDir);
            } else {
                $query->orderBy('id', 'desc');
            }

            $start  = max(0, intval($request->input('start', 0)));
            $length = intval($request->input('length', 10));

            if ($length > 0) {
                $orders = $query->skip($start)->take($length)->get();
            } else {
                $orders = $query->get();
            }

            $data = [];
            foreach ($orders as $order) {
                $rawDate = $order->order_date ?: $order->created_at;
                $dateFormatted = $rawDate ? formatDate($rawDate) : '-';
                $orderNumberClean = !empty($order->orderno) ? ltrim($order->orderno, '#') : $order->id;
                $status = $order->status ?: 'Pending';
                $statusLower = strtolower(str_replace([' ', '_', '-'], '', $status));

                $badgeClass = 'badge-soft-info';
                if (in_array($statusLower, ['completed', 'delivered'])) {
                    $badgeClass = 'badge-soft-success';
                } elseif (in_array($statusLower, ['pending', 'underreview', 'requestedreturn'])) {
                    $badgeClass = 'badge-soft-warning';
                } elseif (in_array($statusLower, ['cancelled', 'notdelivered', 'failed', 'declined'])) {
                    $badgeClass = 'badge-soft-danger';
                } elseif (in_array($statusLower, ['processing', 'shipped', 'received'])) {
                    $badgeClass = 'badge-soft-primary';
                } elseif (in_array($statusLower, ['returned', 'refunded'])) {
                    $badgeClass = 'badge-soft-secondary';
                }

                $isPaid = (!empty($order->stripe_status) && in_array(strtolower($order->stripe_status), ['succeeded', 'success'], true))
                    || !empty($order->payment_id)
                    || (strtolower($order->payment_type ?? '') === 'online paid');

                $paymentBadge = $isPaid
                    ? '<span class="badge badge-soft-success status-badge">Success</span>'
                    : '<span class="badge badge-soft-warning status-badge">Pending</span>';

                $data[] = [
                    'date'           => '<span class="text-nowrap">' . e($dateFormatted) . '</span>',
                    'orderno'        => '<span class="font-weight-bold text-nowrap">#' . e($orderNumberClean) . '</span>',
                    'purchaseno'     => '<span class="text-nowrap">' . e($order->purchaseno ?: '-') . '</span>',
                    'status'         => '<span class="badge ' . $badgeClass . ' status-badge">' . e(ucfirst($status)) . '</span>',
                    'payment_status' => $paymentBadge,
                    'totalamount'    => '<span class="text-nowrap font-weight-bold text-primary">' . formatAmount($order->totalamount) . '</span>',
                    'action'         => '<a href="' . route('orderdetail', $order->id) . '" class="btn btn-sm btn-outline-primary action-btn"><i class="icon-eye mr-1"></i>View</a>',
                ];
            }

            return response()->json([
                'draw'            => intval($request->input('draw')),
                'recordsTotal'    => $totalRecords,
                'recordsFiltered' => $recordsFiltered,
                'data'            => $data,
            ]);
        }

        // Base Query for User Orders
        $baseQuery = Order::with(['order_items.product', 'payment'])
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
            });

        // Search Filter
        $search = trim($request->input('search', ''));
        if ($search !== '') {
            $cleanSearch = ltrim($search, '#');
            $baseQuery->where(function ($q) use ($search, $cleanSearch) {
                $q->where('orderno', 'like', '%' . $search . '%')
                  ->orWhere('orderno', 'like', '%' . $cleanSearch . '%')
                  ->orWhere('purchaseno', 'like', '%' . $search . '%')
                  ->orWhere('status', 'like', '%' . $search . '%')
                  ->orWhereHas('order_items', function ($itemQ) use ($search) {
                      $itemQ->where('productname', 'like', '%' . $search . '%')
                            ->orWhereHas('product', function ($pq) use ($search) {
                                $pq->where('productname', 'like', '%' . $search . '%');
                            });
                  });
            });
        }

        // Status Tabs: orders, not_shipped, cancelled, buy_again
        $statusTab = $request->input('tab', 'orders');
        if ($statusTab === 'not_shipped') {
            $baseQuery->whereIn('status', ['pending', 'processing', 'awaiting_payment', 'underreview', 'received']);
        } elseif ($statusTab === 'cancelled') {
            $baseQuery->whereIn('status', ['cancelled', 'notdelivered', 'failed', 'declined']);
        }

        // Time Period Filter
        $timeFilter = $request->input('time_filter', 'all');
        if ($timeFilter === '3months') {
            $baseQuery->where('created_at', '>=', now()->subMonths(3));
        } elseif (is_numeric($timeFilter) && strlen($timeFilter) === 4) {
            $baseQuery->where(function ($q) use ($timeFilter) {
                $q->whereYear('created_at', $timeFilter)
                  ->orWhereYear('order_date', $timeFilter);
            });
        }

        // Available order years for dropdown
        $availableYears = Order::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
            })
            ->selectRaw('DISTINCT YEAR(created_at) as yr')
            ->orderBy('yr', 'desc')
            ->pluck('yr')
            ->filter()
            ->values();

        $orders = $baseQuery->orderBy('id', 'desc')->paginate(10)->withQueryString();
        $totalOrders = $orders->total();

        // Buy Again items when on buy_again tab
        $buyAgainProducts = collect();
        if ($statusTab === 'buy_again') {
            $orderItems = DB::table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where(function ($q) use ($user) {
                    $q->where('orders.user_id', $user->id)
                      ->orWhere('orders.email', $user->email);
                })
                ->whereNotIn('orders.status', ['cancelled', 'declined', 'failed'])
                ->orderByDesc('orders.id')
                ->select('order_items.product_id', 'order_items.qty', 'orders.orderno', 'orders.order_date', 'orders.id as order_id')
                ->limit(200)
                ->get();

            $pids = $orderItems->pluck('product_id')->unique()->filter()->values();
            if ($pids->isNotEmpty()) {
                $products = Product::whereIn('id', $pids)->where('status', 1)->get();
                foreach ($products as $p) {
                    $itemMeta = $orderItems->firstWhere('product_id', $p->id);
                    if ($itemMeta) {
                        $itemMeta->last_qty = max(1, (int) ($itemMeta->qty ?? 1));
                    }
                    $p->buy_again_meta = $itemMeta;
                    $buyAgainProducts->push($p);
                }
            }
        }

        return view('frontend.myaccount.orders', compact(
            'orders',
            'totalOrders',
            'search',
            'statusTab',
            'timeFilter',
            'availableYears',
            'buyAgainProducts'
        ));
    }


    public function orderdetail(Request $request, $id)
    {
        if (Auth::check()) {
            $user = Auth::user();
        } else {
            return redirect()->route('login');
        }

        // Get order and ensure it belongs to the current user (by user_id or email)
        $order = Order::where('id', $id)
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
            })
            ->first();

        if (!$order) {
            return redirect()->route('orders')->with('error', 'Order not found or access denied');
        }

        // Keep order associated with current user if email matches
        if ($order->user_id !== $user->id && $order->email === $user->email) {
            $order->user_id = $user->id;
            $order->save();
        }

        $orderitems = OrderItem::with(['product'])
            ->where('order_id', $id)
            ->get();

        $orderpaymentdetail = null;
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
                app(\App\Services\PaymentService::class)->createStripeCheckoutSession($order);
                $order->refresh();
            } catch (\Exception $e) {
                \Log::warning('Deferred frontend stripe link generation: ' . $e->getMessage());
            }
        }

        return view('frontend.myaccount.orderdetail', compact('order', 'orderitems', 'orderpaymentdetail'));
    }

    public function invoice($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        $order = Order::where('id', $id)
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
            })
            ->with('order_items')
            ->first();

        if (!$order) {
            return redirect()->route('orders')->with('error', 'Invoice not found or access denied');
        }

        // PO orders: Invoice should ONLY be visible after payment
        $isPO = ($order->payment_type === 'Purchase Order') || !empty($order->purchaseno) || !empty($order->purchasedoc);
        $isPaid = (!empty($order->stripe_status) && strtolower($order->stripe_status) === 'succeeded')
            || !empty($order->payment_id);

        if ($isPO && !$isPaid) {
            return redirect()->route('orderdetail', $order->id)->with('error', 'The invoice will be available once payment has been completed.');
        }

        $orderData = $order->toArray();
        $orderData['name'] = $order->user ? $order->user->name : ($order->bfirstname . ' ' . $order->blastname);

        return view('frontend.myaccount.invoice', ['order' => $orderData]);
    }
    /**
     * Summary of myquotes
     * @param Request $request
     */
    public function myquotes(Request $request)
    {
        $user = auth()->user();
        $search = $request->search;

        $quotelist = Quote::where('email', $user->email)
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->whereRaw("CONCAT(firstname,' ',lastname) LIKE ?", ["%{$search}%"])
                    ->orWhere('quoteno', 'like', "%{$search}%")
                    ->orWhereHas('quoteItems.product', function ($p) use ($search) {
                        $p->where('productname', 'like', "%{$search}%");
                    });
                });
            })
            ->with('quoteItems.product')
            ->latest()
            ->paginate(10);

        return view('frontend.myaccount.myquotes', compact('quotelist'));
    }

    public function myquotedetail(Request $request, $id)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $userid = $user->id;
        } else {
            return redirect()->route('login');
        }
        $quote = Quote::where('id', $id)->first();
        $quoteitems = array();
        //quotelist=array();
        if ($quote) {
            $quoteids = array();
            $quoteitems = DB::table('quoteitems')
                ->join('products', 'quoteitems.productid', '=', 'products.id')
                ->Where('quoteitems.quoteid', $id)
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
                if ($item->optionid != null || $item->optionid != '') {
                    $itemoptiondetail = Productoptions::findorfail($item->optionid);
                    if ($itemoptiondetail) {
                        $item->optionname = $itemoptiondetail->optionname;
                    }

                }
            }
            ProductAccessoryService::attachAccessoryLabelsToQuoteRows($quoteitems);
        }
        return view('frontend.myaccount.myquotedetail', compact('quote', 'quoteitems'));
    }
    public function subscribe(Request $request)
    {
        $request->validate(
            ['email' => 'required|email|unique:newsletter,email'],
            ['email.unique' => 'This email is already subscribed to our newsletter.']
        );

        $newsletter = Subscriber::create([
            'email'  => $request->email,
            'status' => 1,
        ]);

        Notification::route('mail', config('mail.admin_email'))->notify(new NewsletterSubscribedNotification([
            'email' => $newsletter->email,
        ]));

        return response()->json([
            'success' => 'Thank you for subscribing for our newsletter',
        ]);
    }

    public function ajaxlogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = implode('<br>', $validator->errors()->all());
            return response()->json(['errors' => $errors]);
        }

        $email = $request->email;
        $password = $request->password;

        $user = User::where('email', $email)
            ->orWhere('customer_id', $email)
            ->first();

        if (!$user) {
            return response()->json(['errors' => 'User email and password do not match']);
        }

        if (!Hash::check($password, $user->password)) {
            return response()->json(['errors' => 'User email and password do not match']);
        }

        if ($user->status != 1) {
            $state = (int) $user->status === 2
                ? 'pending approval. Our team will review your registration and contact you once it is approved'
                : 'inactive. Please contact our team for assistance';
            return response()->json([
                'errors' => "Your account is {$state}."
            ]);
        }

        if ($user->hasExpiredTemporaryPassword() && Hash::check($password, $user->password)) {
            return response()->json([
                'errors' => 'Your temporary password has expired after 30 days. Please use the password reset flow to set a new password.',
                'password_expired' => true,
                'reset_url' => route('password.request'),
            ]);
        }

        $previousSessionId = Session::getId();

        $auth = Auth::attempt(['email' => $email, 'password' => $password]) ||
            Auth::attempt(['customer_id' => $email, 'password' => $password]);

        if (!$auth) {
            return response()->json(['errors' => 'User email and password do not match']);
        }

        // Update last_login timestamp
        $user->update(['last_login' => now()]);

        Cart::mergeGuestSessionInto($previousSessionId, Session::getId(), Auth::id());

        // Set user's currency preference in session
        if ($user->currency) {
            session(['user_currency' => $user->currency]);
        }

        $deviceService = app(DeviceService::class);
        $deviceResult = $deviceService->findOrCreateDevice($user, $request);
        $device = $deviceResult['device'];
        $isNewDevice = $deviceResult['is_new'];
        $deviceUuid = $deviceResult['device_uuid'];

        $deviceCookie = cookie(
            DeviceService::COOKIE_NAME,
            $deviceUuid,
            DeviceService::COOKIE_LIFETIME_MINUTES
        );

        $isVerificationEnabled = DeviceService::isDeviceVerificationEnabled();

        if ($isVerificationEnabled && $isNewDevice) {
            session([
                'device_verified' => false,
                'pending_device_id' => $device->id,
                'current_device_uuid' => $deviceUuid,
            ]);

            return response()->json([
                'success' => 'New device detected. Please verify your device to continue.',
                'device_verification_required' => true,
                'redirecturl' => route('device.verify'),
            ])->withCookie($deviceCookie);
        }

        if (!$isVerificationEnabled && !$device->is_verified) {
            $device->update([
                'is_verified' => true,
                'trusted_at' => now(),
                'last_used_at' => now(),
                'session_id' => Session::getId(),
            ]);
        }

        session([
            'device_verified' => true,
            'current_device_id' => $device->id,
            'current_device_uuid' => $device->device_uuid,
        ]);

        return response()->json([
            'success' => 'Login successful',
            'redirecturl' => route('orders'),
        ])->withCookie($deviceCookie);
    }

    /**
     * Generate a unique customer ID
     */
    public function getCustomerId()
    {
        $customer_id = "CI" . rand(100, 999999999);
        $customerdata = User::where('customer_id', $customer_id)->first();
        if ($customerdata) {
            return $this->getCustomerId();
        }
        return $customer_id;
    }

    public function register(RegisterRequest $request)
    {
        // Add customer_id to the request
        $customer_id = $this->getCustomerId();

        $userFullName = trim((string)$request->fullname ?: ((string)$request->bill_firstname . ' ' . (string)$request->bill_lastname));
        if (empty($userFullName)) {
            $userFullName = (string)$request->email;
        }
        
        // Handle address fields that may not be provided
        $bill_country = '';
        $bill_state = '';
        $ship_country = '';
        $ship_state = '';
        
        if (!empty($request->bill_country)) {
            $c = Country::find($request->bill_country);
            $bill_country = $c ? ($c->title ?? '') : '';
        }
        
        if (!empty($request->bill_state)) {
            $p = Province::find($request->bill_state);
            $bill_state = $p ? ($p->title ?? '') : '';
        }
        
        // if same as billing is checked then ship country and state will be same as billing
        if ($request->same_as_billing == 'on' || $request->same_as_billing == 1 || empty($request->ship_address1)) {
            $ship_country = $bill_country;
            $ship_state = $bill_state;
        } else {
            if (!empty($request->ship_country)) {
                $sc = Country::find($request->ship_country);
                $ship_country = $sc ? ($sc->title ?? '') : '';
            }
            if (!empty($request->ship_state)) {
                $sp = Province::find($request->ship_state);
                $ship_state = $sp ? ($sp->title ?? '') : '';
            }
        }

        DB::beginTransaction();
        try {
            // Create the user
            $user = User::create([
                'customer_id' => $customer_id,
                'account_type' => $request->account_type ?: '2',
                'name' => $userFullName,
                'phoneno' => !empty($request->phoneno) ? $request->phoneno : null,
                'company' => !empty($request->company) ? $request->company : 'N/A',
                'posttitle' => !empty($request->posttitle) ? $request->posttitle : null,
                'email' => $request->email,
                'password' => Hash::make(trim($request->password)),
                'status' => 2,
                'terms_check' => 1,
                'marketing_check' => $request->marketing_check ? 1 : 0,
                'country_id' => !empty($request->bill_country) ? $request->bill_country : null,
                'province_id' => !empty($request->bill_state) ? $request->bill_state : null,
            ]);

            $user->email_verified_at = now();
            $user->save();

            // Attach multiple applications to user
            if ($request->industry_type && is_array($request->industry_type)) {
                $user->applications()->attach($request->industry_type);
            }

            // Create billing address only if address fields are provided
            if (!empty($request->bill_address1)) {
                Address::create([
                    'user_id' => $user->id,
                    'firstname' => $request->bill_firstname ?: $userFullName,
                    'lastname' => $request->bill_lastname ?? '',
                    'address1' => $request->bill_address1 ?? '',
                    'address2' => $request->bill_address2 ?? '',
                    'city' => $request->bill_city ?? '',
                    'province_id' => $bill_state,
                    'zipcode' => $request->bill_zipcode ?? '',
                    'country_id' => $bill_country,
                    'address_type' => 'billing',
                    'is_default' => 1,
                ]);
            }

            // Create shipping address if different from billing and if address fields are provided
            if (($request->same_as_billing != 'on' && $request->same_as_billing != 1) && 
                !empty($request->ship_address1)) {
                $shipFirstname = $request->bill_firstname ?: $userFullName;
                $shipLastname = $request->bill_lastname ?? '';
                $shipFullName = trim($shipFirstname . ' ' . $shipLastname);
                
                Address::create([
                    'user_id' => $user->id,
                    'firstname' => $shipFullName,
                    'lastname' => '',
                    'address1' => $request->ship_address1 ?? '',
                    'address2' => $request->ship_address2 ?? '',
                    'city' => $request->ship_city ?? '',
                    'province_id' => $ship_state,
                    'zipcode' => $request->ship_zipcode ?? '',
                    'country_id' => $ship_country,
                    'address_type' => 'shipping',
                    'is_default' => 0,
                ]);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'error'   => $e->getMessage(),
                ], 422);
            }
            return back()->withErrors(['error' => $e->getMessage()]);
        }

        // Prepare email details (corporate address from billing fields for mail templates)
        $corporateaddress = trim(implode(', ', array_filter([
            $request->bill_address1,
            $request->bill_address2,
            $request->bill_city,
            $bill_state,
            $request->bill_zipcode,
            $bill_country,
        ])));

        $emailData = [
            'customer_id' => $customer_id,
            'name' => $user->name,
            'email' => $user->email,
            'phoneno' => $user->phoneno,
            'company' => $user->company,
            'posttitle' => $user->posttitle,
            'corporateaddress' => $corporateaddress,
        ];

        try {
            // Send emails
            Notification::route('mail', env('ADMIN_EMAIL'))->notify(new CustomerRegisteredMailNotification(array_merge($emailData, ['sendtocustomer' => 0])));
            $user->notify(new CustomerRegisteredMailNotification(array_merge($emailData, ['sendtocustomer' => 1])));
        } catch (\Exception $ex) {
            info($ex->getMessage());
        }

        try {
            AdminNotifier::notifyAllActive(new NewCustomerRegisteredNotification(
                (int) $user->id,
                (string) $user->name,
                (string) $user->email,
                (string) $customer_id
            ));
        } catch (\Exception $ex) {
            \Log::warning('Admin notification (new registration) failed: '.$ex->getMessage());
        }

        // Auto-verify and register the user's first device by default
        $deviceCookie = null;
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('user_devices')) {
                $deviceService = app(DeviceService::class);
                $deviceResult = $deviceService->findOrCreateDevice($user, $request);
                $device = $deviceResult['device'];
                $deviceUuid = $deviceResult['device_uuid'];

                session([
                    'device_verified'     => true,
                    'current_device_id'   => $device->id,
                    'current_device_uuid' => $deviceUuid,
                ]);

                $deviceCookie = cookie(
                    DeviceService::COOKIE_NAME,
                    $deviceUuid,
                    DeviceService::COOKIE_LIFETIME_MINUTES
                );
                \Illuminate\Support\Facades\Cookie::queue($deviceCookie);
            }
        } catch (\Exception $e) {
            \Log::warning('Device tracking skipped: ' . $e->getMessage());
        }

        $successMessage = 'Registration received. Our team will review your account and contact you once it is approved.';

        if ($request->ajax() || $request->expectsJson()) {
            $jsonResp = response()->json([
                'success'  => $successMessage,
                'message'  => $successMessage,
                'redirect' => route('login'),
            ]);
            return $deviceCookie ? $jsonResp->withCookie($deviceCookie) : $jsonResp;
        }
        $redirectResp = redirect()->route('login')->with('notification', $successMessage);
        return $deviceCookie ? $redirectResp->withCookie($deviceCookie) : $redirectResp;
    }

    public function customlogin(LoginValidation $request)
    {
        $wantsJson = $request->wantsStorefrontLoginJson();

        $email = $request->email;
        $password = $request->password;

        $user = User::where('email', $email)
            ->orWhere('customer_id', $email)
            ->first();

        if (!$user) {
            if ($wantsJson) {
                return response()->json([
                    'success' => false,
                    'message' => 'User email and password do not match.',
                ], 422);
            }

            return back()->withErrors('User email and password do not match')->withInput();
        }

        if (!Hash::check($password, $user->password)) {
            if ($wantsJson) {
                return response()->json([
                    'success' => false,
                    'message' => 'User email and password do not match.',
                ], 422);
            }

            return back()->withErrors('User email and password do not match')->withInput();
        }

        if ((int) $user->status !== 1) {
            $isPending = (int) $user->status === 2;
            $msg = $isPending
                ? 'Your account is pending approval. Our team will review your registration and contact you once it is approved.'
                : 'Your account is inactive. Please contact our team for assistance.';

            if ($wantsJson) {
                return response()->json([
                    'success' => false,
                    'pending_approval' => $isPending,
                    'message' => $msg,
                ], 422);
            }

            if ($isPending) {
                return back()->with('notification', $msg)->withInput();
            }

            return back()->withErrors($msg)->withInput();
        }

        if ($user->hasExpiredTemporaryPassword()) {
            $expiredMsg = 'Your temporary password has expired after 30 days. Please use the password reset flow to set a new password.';
            if ($wantsJson) {
                return response()->json([
                    'success' => false,
                    'password_expired' => true,
                    'reset_url' => route('password.request'),
                    'message' => $expiredMsg,
                ], 422);
            }

            return redirect()->route('password.request')->withErrors(['email' => $expiredMsg])->withInput();
        }

        $previousSessionId = Session::getId();

        Auth::login($user, $request->boolean('remember'));

        // Update last_login timestamp
        $user->update(['last_login' => now()]);

        Cart::mergeGuestSessionInto($previousSessionId, Session::getId(), $user->id);

        if ($user->currency) {
            session(['user_currency' => $user->currency]);
        }

        $deviceService = app(DeviceService::class);
        $deviceResult = $deviceService->findOrCreateDevice($user, $request);
        $device = $deviceResult['device'];
        $isNewDevice = $deviceResult['is_new'];
        $deviceUuid = $deviceResult['device_uuid'];

        $deviceCookie = cookie(
            DeviceService::COOKIE_NAME,
            $deviceUuid,
            DeviceService::COOKIE_LIFETIME_MINUTES
        );

        $isVerificationEnabled = DeviceService::isDeviceVerificationEnabled();

        if ($isVerificationEnabled && $isNewDevice) {
            session([
                'device_verified' => false,
                'pending_device_id' => $device->id,
                'current_device_uuid' => $deviceUuid,
            ]);

            if ($wantsJson) {
                return response()->json([
                    'success' => true,
                    'device_verification_required' => true,
                    'message' => 'New device detected. Please verify your device to continue.',
                    'redirect_url' => route('device.verify'),
                ])->withCookie($deviceCookie);
            }

            return redirect()->route('device.verify')
                ->with('warning', 'New device detected. Please request a verification code to authorize this device.')
                ->withCookie($deviceCookie);
        }

        if (!$isVerificationEnabled && !$device->is_verified) {
            $device->update([
                'is_verified' => true,
                'trusted_at' => now(),
                'last_used_at' => now(),
                'session_id' => Session::getId(),
            ]);
        }

        session([
            'device_verified' => true,
            'current_device_id' => $device->id,
            'current_device_uuid' => $device->device_uuid,
        ]);

        if ($wantsJson) {
            $redirectUrl = Session::pull('url.intended', route('orders'));

            return response()->json([
                'success' => true,
                'message' => 'You have signed in successfully.',
                'redirect_url' => $redirectUrl,
            ])->withCookie($deviceCookie);
        }

        return redirect()->intended('orders')->withCookie($deviceCookie);
    }

    public function CustomerProfile()
    {
        $customerdata = Auth::user();
        $countries = Country::active()->get();
        $provinces = Province::active()->get();
        $applications = Application::where('status', '1')->latest()->get();
        $customerApplications = $customerdata->applications->pluck('id')->toArray();
        return view('frontend.myaccount.profile', compact('customerdata', 'countries', 'provinces', 'applications', 'customerApplications'));
    }

    public function CustomerProfileUpdate(ProfileRequest $request, User $user)
    {
        $user->name = $request->name;
        $user->phoneno = $request->phoneno;
        $user->posttitle = $request->posttitle;
        $user->company = $request->company;
        // $user->corporateaddress = $request->corporateaddress;
        $user->office_no = $request->officeno;
        $user->alt_email = $request->alt_email;
        // $user->address2 = $request->address2;
        $user->save();
        // Update applications (industry types)
        if ($request->has('applications') && is_array($request->applications)) {
            $user->applications()->sync($request->applications);
        } else {
            $user->applications()->detach();
        }

        $user = Auth::user();

        $notification = array(
            'message' => "Profile Updated Successfully",
            'action' => 'success'
        );

        if ($request->ajax()) {
            return response()->json(['success' => "Profile Updated Successfully"]);
        }

        return redirect()->route('profile')->with($notification);
    }

    public function CustomerAddress($id = null)
    {
        $userId = auth()->id();

        $billingAddresses = Address::where('user_id', $userId)
            ->where('address_type', 'billing')
            ->orderBy('is_default', 'desc')
            ->get();

        $shippingAddresses = Address::where('user_id', $userId)
            ->where('address_type', 'shipping')
            ->orderBy('is_default', 'desc')
            ->get();

        $editAddressId = null;

        // If an ID is provided, verify it belongs to the current user
        if ($id) {
            $address = Address::where('id', $id)
                ->where('user_id', $userId)
                ->first();

            if (!$address) {
                abort(404, 'Address not found.');
            }

            $editAddressId = $id;
        }

        return view('frontend.myaccount.addresses', compact('billingAddresses', 'shippingAddresses', 'editAddressId'));
    }
    public function CustomerBillingAddress()
    {
        $customerdata = Auth::user();
        $countries = Country::active()->orderBy('title')->get();
        $billingAddress = Address::where('user_id', $customerdata->id)
            ->where('address_type', 'billing')
            ->first();
        return view('frontend.myaccount.billingaddress', compact('customerdata', 'countries', 'billingAddress'));
    }
    public function CustomerBillingAddressUpdate(AddressRequest $request)
    {
        $userid = Auth::user()->id;

        // Use updateOrCreate to prevent duplicate addresses
        Address::updateOrCreate(
            ['user_id' => $userid, 'address_type' => 'billing'],
            [
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,
                'address1' => $request->address1,
                'address2' => $request->address2,
                'city' => $request->city,
                'province_id' => $request->province_id ?? $request->province,
                'zipcode' => $request->zipcode,
                'country_id' => $request->country_id ?? $request->country,
                'is_default' => 1
            ]
        );

        $notification = array(
            'message' => "Billing Address Updated Successfully",
            'action' => 'success'
        );
        return redirect()->route('billingaddress')->with($notification);
    }

    public function CustomerMoreAddress(AddressRequest $request)
    {
        $address = new Address;
        $address->user_id = auth()->id();
        $address->firstname = $request->firstname ?? '';
        $address->lastname = $request->lastname ?? '';
        $address->address1 = $request->address1;
        $address->address2 = $request->address2;
        $address->city = $request->city;
        $address->country_id = $request->country_id ?? $request->country;
        $address->province_id = $request->province_id ?? $request->province;
        $address->zipcode = $request->zipcode;
        $address->address_type = $request->address_type ?? 'shipping';
        $address->is_default = 0;
        $address->save();

        if ($request->ajax()) {
            return response()->json(['message' => 'New Address Added Successfully']);
        }

        return redirect()->back()->with('message', 'New Address Added Successfully');
    }

    public function AddShippingCustomerMoreAddress()
    {
        $customerdata = Auth::user();
        $countries = Country::active()->orderBy('title')->get();
        echo view('frontend.myaccount.addaddresses', compact('customerdata', 'countries'))->render();
    }

    public function editCustomerMoreAddress()
    {
        $id = request()->id;
        $address = Address::find($id);
        $countries = Country::active()->orderBy('title')->get();
        echo view('frontend.myaccount.editaddresses', compact('address', 'countries'))->render();
    }

    public function updateCustomerMoreAddress(Request $request)
    {
        // Validate using AddressRequest rules which includes ZipCodeRule
        $validated = $request->validate([
            'id' => 'required|integer|exists:addresses,id',
            'address1' => 'required|string|max:255',
            'address2' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'country_id' => 'required|integer|exists:countries,id',
            'province_id' => 'required|integer|exists:provinces,id',
            'zipcode' => ['required', 'string', 'max:20', new \App\Rules\ZipCodeRule($request->country_id)],
            'address_type' => 'required|in:billing,shipping',
            'firstname' => 'nullable|string|max:255',
            'lastname' => 'nullable|string|max:255',
        ]);

        $address = Address::find($request->id);

        // Verify address belongs to current user
        if ($address->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access');
        }

        $address->firstname = $request->firstname ?? $address->firstname;
        $address->lastname = $request->lastname ?? $address->lastname;
        $address->address1 = $request->address1;
        $address->address2 = $request->address2;
        $address->city = $request->city;
        $address->country_id = $request->country_id;
        $address->province_id = $request->province_id;
        $address->zipcode = $request->zipcode;
        $address->address_type = $request->address_type;
        $address->save();

        if ($request->ajax()) {
            return response()->json(['message' => 'Address Updated Successfully']);
        }

        return redirect()->route('addresses')->with('message', 'Address Updated Successfully');
    }

    public function deleteCustomerMoreAddress($id)
    {
        $address = Address::findOrFail($id);
        $userid = Auth::user()->id;

        // Check if address belongs to user
        if ($address->user_id != $userid) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }
            return redirect()->back()->with('error', 'Unauthorized access');
        }

        // Check if address is default
        if ($address->is_default == 1) {
            // Count other addresses of same type
            $otherAddresses = Address::where('user_id', $userid)
                ->where('address_type', $address->address_type)
                ->where('id', '!=', $id)
                ->count();

            // If no other addresses, cannot delete
            if ($otherAddresses == 0) {
                if (request()->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Cannot delete the only ' . $address->address_type . ' address. Please set another address as default first.'
                    ], 400);
                }
                return redirect()->back()->with('error', 'Cannot delete the only ' . $address->address_type . ' address. Please set another address as default first.');
            }

            // Set first other address as default
            $newDefault = Address::where('user_id', $userid)
                ->where('address_type', $address->address_type)
                ->where('id', '!=', $id)
                ->first();

            if ($newDefault) {
                $newDefault->is_default = 1;
                $newDefault->save();
            }
        }

        $address->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Address Deleted Successfully'
            ]);
        }

        return redirect()->back()->with('message', 'Address Deleted Successfully');
    }
    public function CustomerShippingAddress()
    {
        $customerdata = Auth::user();
        $shippingAddress = Address::where('user_id', $customerdata->id)
            ->where('address_type', 'shipping')
            ->first();
        return view('frontend.myaccount.shippingaddress', compact('customerdata', 'shippingAddress'));
    }
    public function CustomerShippingAddressUpdate(AddressRequest $request)
    {
        $userid = Auth::user()->id;

        // Get or create shipping address
        $shippingAddress = Address::where('user_id', $userid)
            ->where('address_type', 'shipping')
            ->first();

        if (!$shippingAddress) {
            $shippingAddress = new Address();
            $shippingAddress->user_id = $userid;
            $shippingAddress->address_type = 'shipping';
            $shippingAddress->is_default = 1;
        }

        // Update address fields
        $shippingAddress->firstname = $request->firstname;
        $shippingAddress->lastname = $request->lastname;
        $shippingAddress->address1 = $request->address1;
        $shippingAddress->address2 = $request->address2;
        $shippingAddress->city = $request->city;
        $shippingAddress->zipcode = $request->zipcode;
        $shippingAddress->country = $request->country;
        $shippingAddress->province = $request->province;
        $shippingAddress->save();

        $notification = array(
            'message' => "Shipping Address Updated Successfully",
            'action' => 'success'
        );
        return redirect()->route('shippingaddress')->with($notification);
    }

    public function security(Request $request, DeviceService $deviceService)
    {
        $customerdata = Auth::user();
        $currentDevice = $deviceService->getCurrentUserDevice($customerdata, $request);
        $devices = UserDevice::where('user_id', $customerdata->id)
            ->orderByDesc('is_verified')
            ->orderByDesc('last_used_at')
            ->get();
        $isDeviceVerificationEnabled = DeviceService::isDeviceVerificationEnabled();

        return view('frontend.myaccount.security', compact('customerdata', 'devices', 'currentDevice', 'isDeviceVerificationEnabled'));
    }

    public function showDeviceVerify(Request $request, DeviceService $deviceService)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        // If device verification is globally disabled, redirect directly to orders
        if (!DeviceService::isDeviceVerificationEnabled()) {
            session([
                'device_verified' => true,
            ]);
            return redirect()->route('orders')->with('info', 'Device verification is currently unavailable or disabled.');
        }

        $device = $deviceService->getCurrentUserDevice($user, $request);

        if (!$device) {
            $deviceResult = $deviceService->findOrCreateDevice($user, $request);
            $device = $deviceResult['device'];
        }

        if ($device && $device->is_verified) {
            session([
                'device_verified' => true,
                'current_device_id' => $device->id,
                'current_device_uuid' => $device->device_uuid,
            ]);
            return redirect()->route('orders')->withCookie(cookie(
                DeviceService::COOKIE_NAME,
                $device->device_uuid,
                DeviceService::COOKIE_LIFETIME_MINUTES
            ));
        }

        $otpSent = $deviceService->hasActiveOtp($user, $device);
        
        // Automatically send OTP if not already sent
        if (!$otpSent) {
            $deviceService->sendDeviceVerificationOtp($user, $device);
            $otpSent = true;
        }
        
        $resendSeconds = $deviceService->getActiveOtpRemainingSeconds($user, $device);

        return response()->view('frontend.auth.device_verify', compact('user', 'device', 'otpSent', 'resendSeconds'))
            ->withCookie(cookie(
                DeviceService::COOKIE_NAME,
                $device->device_uuid,
                DeviceService::COOKIE_LIFETIME_MINUTES
            ));
    }

    public function verifyDeviceOtp(Request $request, DeviceService $deviceService)
    {
        // If device verification is globally disabled, complete verification immediately
        if (!DeviceService::isDeviceVerificationEnabled()) {
            session([
                'device_verified' => true,
            ]);
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Device verification is currently disabled.',
                    'redirect_url' => route('orders'),
                ]);
            }
            return redirect()->route('orders');
        }

        $request->validate([
            'otp' => 'required|string|min:4|max:10',
        ], [
            'otp.required' => 'Please enter the verification code sent to your email.',
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $device = $deviceService->getCurrentUserDevice($user, $request);
        if (!$device) {
            return back()->withErrors(['otp' => 'Device session not found. Please log in again.']);
        }

        $result = $deviceService->verifyDeviceOtp($user, $device, $request->otp);

        if (!$result['success']) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                ], 422);
            }

            return back()->withErrors(['otp' => $result['message']]);
        }

        Cart::syncSessionCartToUser($user->id, Session::getId());

        $deviceCookie = cookie(
            DeviceService::COOKIE_NAME,
            $device->device_uuid,
            DeviceService::COOKIE_LIFETIME_MINUTES
        );

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Device verified successfully.',
                'redirect_url' => route('orders'),
            ])->withCookie($deviceCookie);
        }

        return redirect()->intended(route('orders'))
            ->with('success', 'Device verified successfully! Welcome back.')
            ->withCookie($deviceCookie);
    }

    public function sendDeviceOtp(Request $request, DeviceService $deviceService)
    {
        if (!DeviceService::isDeviceVerificationEnabled()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Device verification is currently disabled.',
                ]);
            }
            return redirect()->route('orders')->with('info', 'Device verification is currently disabled.');
        }

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $device = $deviceService->getCurrentUserDevice($user, $request);
        if (!$device) {
            $deviceResult = $deviceService->findOrCreateDevice($user, $request);
            $device = $deviceResult['device'];
        }

        $result = $deviceService->sendDeviceVerificationOtp($user, $device);

        if (!$result['success']) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json($result, 429);
            }
            return back()->withErrors(['otp' => $result['message']])
                ->with('resend_seconds', $result['seconds_left'] ?? 60);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($result);
        }

        return back()->with('status', $result['message'])
            ->with('resend_seconds', $result['seconds_left'] ?? 60);
    }

    public function resendDeviceOtp(Request $request, DeviceService $deviceService)
    {
        return $this->sendDeviceOtp($request, $deviceService);
    }

    public function removeOtherDevices(Request $request, DeviceService $deviceService)
    {
        $user = Auth::user();
        $currentDevice = $deviceService->getCurrentUserDevice($user, $request);

        $count = $deviceService->removeOtherDevices($user, $currentDevice);

        return back()->with('success', "All other devices ({$count}) have been logged out and removed successfully.");
    }

    public function removeSingleDevice(Request $request, $id, DeviceService $deviceService)
    {
        $user = Auth::user();
        $currentDevice = $deviceService->getCurrentUserDevice($user, $request);

        $removed = $deviceService->removeSingleDevice($user, (int) $id, $currentDevice);

        if ($removed) {
            return back()->with('success', 'Device removed and logged out successfully.');
        }

        return back()->with('error', 'Unable to remove this device or device not found.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate(
            [
                'new_password' => 'required_with:confirm_password|same:confirm_password|min:10|regex:/[A-Z]/|regex:/[0-9]/|regex:/[@$!%*#?&]/',
                'confirm_password' => 'required|min:10|regex:/[A-Z]/|regex:/[0-9]/|regex:/[@$!%*#?&]/',
            ],
            [
                'new_password.regex' => 'The password must be at least 10 characters and contain at least one uppercase character, one number, and one special character.',
                'confirm_password.regex' => 'The password must be at least 10 characters and contain at least one uppercase character, one number, and one special character.',
            ]
        );
        $user = User::find($request->user_id);
        if (!empty($user)) {
            if (Hash::check($request['current_password'], $user->password)) {
                $user->password = Hash::make(trim($request['new_password']));
                $user->temporary_password_expires_at = null;
                $user->save();
                return redirect()->route('user.logout')->with('message', 'Password Changed Successfully');
            } else {
                return redirect()->back()->with('message', 'You have enter the wrong password');
            }
        } else {
            return redirect()->back()->with('message', 'User Not Found');
        }
    }

    public function paymentsetting()
    {
        return redirect()->route('orders');
    }

    public function addpaymentsetting(Request $request)
    {

        $is_default = ($request->set_default == 1) ? 1 : 0;

        if ($request->set_default == 1) {
            $affected = DB::table('payment_setting')->update(array('set_default' => 0));
        }

        $payment = new PaymentSetting;
        $payment->user_id = $request->input('user_id');
        $payment->name = $request->input('name');
        $payment->card_number = $request->input('card_number');
        $payment->cvv = $request->input('cvv');
        $payment->expiration_month = $request->input('expiration_month');
        $payment->expiration_year = $request->input('expiration_year');
        $payment->set_default = $is_default;
        $payment->save();
        return redirect()->back()->with('message', 'Payment Details Added Successfully');

    }

    public function editpayment($id)
    {
        return redirect()->route('orders');
    }


    public function updatepayment(Request $request)
    {
        $is_default = ($request->set_default == 1) ? 1 : 0;

        if ($request->set_default == 1) {
            $affected = DB::table('payment_setting')->update(array('set_default' => 0));
        }

        $payment = PaymentSetting::find($request->id);
        $payment->name = $request->name;
        $payment->card_number = $request->card_number;
        $payment->cvv = $request->cvv;
        $payment->expiration_month = $request->expiration_month;
        $payment->expiration_year = $request->expiration_year;
        $payment->set_default = $is_default;
        $payment->save();
        return redirect()->route('paymentsetting')->with('message', 'Payment Details Updated Successfully');

    }

    public function deletepayment($id)
    {
        $student = PaymentSetting::where('id', $id)->delete();
        return redirect()->back()->with('message', 'Payment Details Deleted Successfully');

    }

    public function setDefaultCustomerAddress($id)
    {
        $user = Auth::user();
        $userid = $user->id;

        // Get the address being set as default
        $address = DB::table('addresses')->where('id', $id)->where('user_id', $userid)->first();

        if ($address) {
            // Reset default for addresses of the same type only
            DB::table('addresses')
                ->where('user_id', $userid)
                ->where('address_type', $address->address_type)
                ->update(array('is_default' => 0));

            // Set selected address as default for its type
            DB::table('addresses')->where('id', $id)->update(array('is_default' => 1));
        }

        return redirect()->back()->with('message', 'Address Set Default Successfully');
    }

    public function uploadPo(Request $request)
    {
        $user = Auth::user();
        $userid = $user->id;
        // $fileName = time().'.'.$request->po_file->extension();
        // $request->po_file->move(public_path('frontend/po_uploads'), $fileName);

        $purchasedoc = null;
        if ($request->hasFile('po_file')) {
            $purchasedoc = 'ci' . hexdec(uniqid()) . '.' . request()->po_file->getClientOriginalExtension();
            $request->po_file->storeAs('uploads/orders/', $purchasedoc, config('filesystems.default', 'public'));
        }

        $PO = new POUpload();
        $PO->user_id = $userid;
        $PO->pdf = $purchasedoc;
        $PO->status = 0;
        $PO->save();

        /*try {
            $details=[
                    'customer_id' => $request->customer_id,
                    'name' => $request->name,
                    'email' => $user->email,
                    'phoneno' => $user->phoneno,
                    'company' => $user->company,
                    'posttitle' => $user->posttitle,
                    'sendtocustomer' => 0,
                    'corporateaddress' => $user->corporateaddress,
                 ];
                Mail::to(env('ADMIN_EMAIL'))->send(new \App\Mail\RegisterMail($details));
                $details=[
                    'customer_id' => $request->customer_id,
                    'name' => $request->name,
                    'email' => $user->email,
                    'phoneno' => $user->phoneno,
                    'company' => $user->company,
                    'posttitle' => $user->posttitle,
                    'corporateaddress' => $user->corporateaddress,
                    'sendtocustomer' => 1,
                 ];
                Mail::to($request->email)->send(new \App\Mail\RegisterMail($details));

            } catch (Exception $ex) {
                 return response()->json(['success' => 'Registration succesfull. Once we approve you can login and check our products']);
            }*/

        return redirect()->back()->with('success_message', 'PO Updated Successfully');
    }
}
