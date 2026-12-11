<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;
use Auth;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Customertype;
use App\Models\Application;
use App\Models\Customerpricing;
use DB;
use Session;
use Illuminate\Support\Facades\Hash;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Support\Facades\Storage;
use App\Models\Address;
use App\Models\Country;
use App\Models\CustomerContact;
use App\Models\CustomerCommunication;
use App\Models\Province;
use App\Models\CreditApproval;
use App\Http\Requests\Backend\CustomerRequest;
use App\Notifications\CreditApprovedCustomerNotification;
use App\Notifications\CustomerWelcomeNotification;
use App\Mail\CustomerWelcomeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Services\DeviceService;
use App\Services\SpireService;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CustomersExport;

class CustomerController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:admin.customers.index,admin', ['only' => ['customerlist']]);
        $this->middleware('permission:admin.customers.show|admin.customers.edit,admin', ['only' => ['editcustomer', 'customerProfileView']]);
        $this->middleware('permission:admin.customers.create,admin', ['only' => ['addcustomer', 'storecustomer']]);
        $this->middleware('permission:admin.customers.edit,admin', ['only' => [
            'updatecustomer',
            'toggleStatus',
            'loginAsUser',
            'syncSpireCustomers',
            'syncSingleCustomerSpireContacts',
            'storeCustomerContact',
            'updateCustomerContact',
            'destroyCustomerContact',
            'storeCustomerAddress',
            'updateCustomerAddress',
            'destroyCustomerAddress',
            'setDefaultCustomerAddress',
            'syncSingleCustomerSpireCommunications',
            'storeCustomerCommunication',
            'updateCustomerCommunication',
            'destroyCustomerCommunication',
        ]]);
        $this->middleware('permission:admin.customers.export,admin', ['only' => ['exportcustomers']]);
        $this->middleware('permission:admin.credit-approvals.index|admin.customers.index,admin', ['only' => ['creditApprovalList']]);
        $this->middleware('permission:admin.credit-approvals.edit|admin.customers.edit,admin', ['only' => ['creditApprovalAction', 'toggleCreditApprove']]);
        $this->middleware('permission:admin.customer-pricing.import,admin', ['only' => ['customerpricingimport', 'customerpricingimportprocess']]);
        $this->middleware('permission:admin.customer-pricing.edit|admin.customers.edit,admin', ['only' => ['customerpricing', 'updatecustomerpricing']]);
        $this->middleware('permission:admin.customer-import.import,admin', ['only' => ['customerimport', 'customerimportprocess']]);
    }

    public function customerlist(Request $request)
    {
        if ($request->ajax()) {
            $adminUser = Auth::guard('admin')->user() ?: auth()->user();
            $query = User::with('orders', 'addresses', 'applications')->visibleToAdmin($adminUser);

            // Global Search
            if ($request->has('search') && !empty($request->search['value'])) {
                $search = trim($request->search['value']);
                $query->where(function($q) use ($search) {
                    $q->where('users.name', 'like', "%$search%")
                    ->orWhere('users.email', 'like', "%$search%")
                    ->orWhere('users.phoneno', 'like', "%$search%")
                    ->orWhere('users.company', 'like', "%$search%")
                    ->orWhere('users.customerno', 'like', "%$search%")
                    ->orWhere('users.customer_id', 'like', "%$search%")
                    ->orWhereHas('addresses', function($addr) use ($search) {
                        $addr->where('firstname', 'like', "%$search%")
                            ->orWhere('lastname', 'like', "%$search%")
                            ->orWhere(DB::raw("CONCAT(firstname, ' ', lastname)"), 'like', "%$search%");
                    })
                    ->orWhereHas('orders', function($order) use ($search) {
                        $order->where('orderno', 'like', "%$search%");
                    });
                });
            }

            // Status Filter
            if ($request->has('status') && $request->status !== 'all' && $request->status !== null && $request->status !== '') {
                $query->where('users.status', $request->status);
            }

            // Date Filters
            if (!empty($request->start_date)) {
                $query->whereDate('users.created_at', '>=', $request->start_date);
            }
            if (!empty($request->end_date)) {
                $query->whereDate('users.created_at', '<=', $request->end_date);
            }

            // Total Counts
            $recordsTotal = User::visibleToAdmin($adminUser)->count();
            $recordsFiltered = $query->count();

            // Ordering
            $sortableColumns = [
                0 => 'users.name',
                1 => 'users.customerno',
                2 => 'users.phoneno',
                3 => 'users.email',
                4 => 'users.status',
                5 => 'users.is_credit_approve',
                6 => DB::raw('(SELECT totalamount FROM orders WHERE orders.user_id = users.id ORDER BY id DESC LIMIT 1)'),
                7 => DB::raw('(SELECT created_at FROM orders WHERE orders.user_id = users.id ORDER BY id DESC LIMIT 1)'),
                8 => 'users.last_login',
                9 => 'users.company',
                10 => 'users.customer_id',
                11 => 'users.account_type',
                12 => 'users.created_at',
                13 => 'users.industry_type',
                14 => 'users.posttitle',
                15 => 'users.currency',
                16 => 'users.marketing_check',
                17 => 'users.parent_name',
                18 => 'users.segment',
                19 => 'users.city',
                20 => 'users.province',
                21 => 'users.spire_salesperson',
                22 => 'users.spire_last_invoice',
                23 => 'users.products_sold',
                24 => 'users.target_product',
                25 => 'users.plan_notes',
                26 => 'users.username',
            ];

            $orderColIndex = $request->input('order.0.column');
            $orderDir = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

            if ($orderColIndex !== null && isset($sortableColumns[$orderColIndex])) {
                $query->orderBy($sortableColumns[$orderColIndex], $orderDir);
            } else {
                $query->orderBy('users.id', 'DESC');
            }

            // Pagination - ensure length is not zero to avoid MariaDB OFFSET error
            $start = isset($request->start) ? (int)$request->start : 0;
            $length = isset($request->length) && (int)$request->length > 0 ? (int)$request->length : 10;

            $users = $query->limit($length)
                        ->offset($start)
                        ->get();

            $canEdit = $adminUser ? $adminUser->can('admin.customers.edit') : false;
            $canLoginAs = $adminUser ? $adminUser->can('admin.customers.edit') : false;

            $targetProductIds = $users->flatMap(function ($user) {
                return collect([$user->target_product, $user->products_sold])->flatMap(function ($storedProducts) {
                    $products = json_decode((string) $storedProducts, true);

                    return is_array($products)
                        ? array_filter($products, function ($productId) {
                            return ctype_digit((string) $productId);
                        })
                        : [];
                });
            })->unique()->values();
            $targetProductNames = $targetProductIds->isNotEmpty()
                ? Product::whereIn('id', $targetProductIds)->pluck('productname', 'id')
                : collect();
            $formatProducts = function ($storedValue) use ($targetProductNames) {
                $products = json_decode((string) $storedValue, true);
                if (!is_array($products)) {
                    return $storedValue;
                }

                return collect($products)->map(function ($product) use ($targetProductNames) {
                    $product = (string) $product;
                    return ctype_digit($product)
                        ? ($targetProductNames[(int) $product] ?? null)
                        : $product;
                })->filter()->unique()->implode(', ');
            };

            $data = [];
            foreach ($users as $user) {
                $latest_order = $user->orders->sortByDesc('id')->first();
                $industryTypes = $user->applications->pluck('applicationname')->filter()->implode(', ');

                $data[] = [
                    'id'                => $user->id,
                    'name'              => $user->name,
                    'username'          => $user->username,
                    'email'             => $user->email,
                    'phone'             => $user->phoneno,
                    'customer_number'   => $user->customer_id,
                    'customerno'        => $user->customerno,
                    'company_name'      => $user->company,
                    'user_type'         => $user->account_type,
                    'last_ordered_at'   => $latest_order ? formatDate($latest_order->created_at) : null,
                    'last_order_amount' => $latest_order ? formatAmount($latest_order->totalamount, '$', false) : null,
                    'last_order_raw'    => $latest_order ? (float)$latest_order->totalamount : null,
                    'created_at'        => formatDate($user->created_at),
                    'industry_type'     => $industryTypes !== '' ? $industryTypes : null,
                    'title'             => $user->posttitle,
                    'currency'          => $user->currency,
                    'marketing_check'   => $user->marketing_check,
                    'last_login'        => $user->last_login ? formatDate($user->last_login) : null,
                    'parent_name'       => $user->parent_name,
                    'segment'           => $user->segment,
                    'city'              => $user->city,
                    'province'          => $user->province,
                    'salesperson'       => $user->spire_salesperson,
                    'salesperson_code'  => $user->salesperson_code,
                    'last_invoice'      => $user->spire_last_invoice ? \Carbon\Carbon::parse($user->spire_last_invoice)->format('Y-m-d') : null,
                    'products_sold'     => $formatProducts($user->products_sold),
                    'target_product'    => $formatProducts($user->target_product),
                    'plan_notes'        => $user->plan_notes,
                    'status'                  => $user->status,
                    'is_credit_approve'        => $user->isCreditApproved(),
                    'toggle_status_url'        => route('customer.toggle.status', $user->id),
                    'toggle_credit_url'        => route('customer.toggle.credit', $user->id),
                    'view_profile_url'         => route('customer.profile.view', $user->id),
                    'edit_url'                 => route('editcustomer', $user->id),
                    'can_edit'                 => $canEdit,
                    'login_as_url'             => route('admin.customer.login-as', $user->id),
                    'can_login_as'             => $canLoginAs,
                ];
            }

            return response()->json([
                'draw' => intval($request->draw),
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $data
            ]);
        }

        return view('backend.customer.customerlist');
    }

    public function exportcustomers(Request $request)
    {
        $fileName = 'Customers_' . date('Ymd_His') . '.xlsx';

        return Excel::download(
            new CustomersExport($request, Auth::guard('admin')->user()),
            $fileName,
            \Maatwebsite\Excel\Excel::XLSX
        );
    }

    public function syncSpireCustomers(SpireService $spireService)
    {
        try {
            $customerStats = $spireService->syncCustomerNumbers();
            $contactStats  = $spireService->syncCustomerContacts();
            $commStats     = $spireService->syncCustomerCommunications();
            $stats         = array_merge($customerStats, $contactStats, [
                'communications_synced' => $commStats['communications'],
                'notes_synced'          => $commStats['notes'],
            ]);
        } catch (\Throwable $e) {
            Log::error('Spire customer sync failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Spire sync failed: ' . $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => "Spire sync complete. {$stats['inserted']} new customer(s), {$stats['linked']} existing customer(s) linked, {$stats['updated']} updated, {$stats['addresses_saved']} address(es), {$stats['contacts_saved']} contact(s), {$stats['emails_filled']} email(s) filled from contacts, {$stats['communications_synced']} communication(s), {$stats['notes_synced']} note(s) synced.",
            'stats'   => $stats,
        ]);
    }


    public function addcustomer(){
        $customertypes=Customertype::latest()->get();
        $applications=Application::where('status', '1')->latest()->get();
        return view('backend.customer.addcustomer',compact('customertypes','applications'));
    }
    /**
     * Generate a cryptographically secure random temporary password.
     * Guaranteed to contain uppercase, lowercase, numbers, and special characters.
     */
    protected function generateSecureTemporaryPassword(int $length = 14): string
    {
        $upper = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $lower = 'abcdefghjkmnpqrstuvwxyz';
        $numbers = '23456789';
        $special = '!@#$%&*?';

        $chars = [
            $upper[random_int(0, strlen($upper) - 1)],
            $upper[random_int(0, strlen($upper) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $numbers[random_int(0, strlen($numbers) - 1)],
            $numbers[random_int(0, strlen($numbers) - 1)],
            $special[random_int(0, strlen($special) - 1)],
            $special[random_int(0, strlen($special) - 1)],
        ];

        $all = $upper . $lower . $numbers . $special;
        while (count($chars) < $length) {
            $chars[] = $all[random_int(0, strlen($all) - 1)];
        }

        shuffle($chars);
        return implode('', $chars);
    }

    public function storecustomer(CustomerRequest $request){
        $sendWelcomeEmail = $request->boolean('send_welcome_email', true);

        if($request['customertype']!=''){
            $customertype=$request['customertype'];
        }
        else{
            $customertype=NULL;
        }
        if($request['discount']!=''){
            $discount=$request['discount'];
        }
        else{
            $discount=NULL;
        }
        if($request['status']!=''){
            $status=$request['status'];
        }
        else{
            $status=0;
        }

        $encodedProducts = [];
        foreach (['target_product', 'products_sold'] as $productField) {
            $rawProducts = $request->input($productField, []);
            if (is_array($rawProducts)) {
                $legacyProducts = [];
                $selectedProductIds = [];
                foreach ($rawProducts as $productValue) {
                    $productValue = (string) $productValue;
                    if (strpos($productValue, 'legacy:') === 0) {
                        $legacyValue = trim(substr($productValue, 7));
                        if ($legacyValue !== '') {
                            $legacyProducts[] = $legacyValue;
                        }
                    } elseif (ctype_digit($productValue)) {
                        $selectedProductIds[] = (int) $productValue;
                    }
                }

                $validProductIds = Product::whereIn('id', array_unique($selectedProductIds))
                    ->pluck('id')
                    ->map(function ($id) {
                        return (string) $id;
                    })
                    ->all();

                $combined = array_values(array_unique(array_merge($validProductIds, $legacyProducts)));
                $encodedProducts[$productField] = !empty($combined)
                    ? json_encode($combined, JSON_UNESCAPED_UNICODE)
                    : null;
            } else {
                $encodedProducts[$productField] = $rawProducts !== '' ? $rawProducts : null;
            }
        }

        // Create user with a temporary placeholder password
        $user = User::create([
            'email' => $request['email'],
            'name' => $request['name'],
            'customerno' => $request['customerno'],
            'phoneno' => $request['phoneno'],
            'company' => $request->filled('company') ? $request['company'] : $request['name'],
            'city' => $request['city'],
            'province' => $request['province'],
            'customertype' => $customertype,
            'parent_name' => $request['parent_name'],
            'segment' => $request['segment'],
            'products_sold' => $encodedProducts['products_sold'],
            'target_product' => $encodedProducts['target_product'],
            'plan_notes' => $request['plan_notes'],
            'status' => $status,
            'password' => Hash::make(Str::random(32)),
            'discount' => $discount,
            'is_credit_approve' => $request->boolean('is_credit_approve') ? 'approved' : 'none',
        ]);

        if ($request->filled('customerno')) {
            $customerCode = trim((string) $request['customerno']);
            if ($customerCode !== '' && !User::where('username', $customerCode)->exists()) {
                $user->username = $customerCode;
            }
        }

        $user->email_verified_at = now();
        $user->save();

        // Create billing address
        if (!empty($request['bill_address1']) || !empty($request['bill_firstname'])) {
            Address::create([
                'user_id' => $user->id,
                'firstname' => $request['bill_firstname'],
                'lastname' => $request['bill_lastname'],
                'address1' => $request['bill_address1'],
                'address2' => $request['bill_address2'],
                'city' => $request['bill_city'],
                'province_id' => $request['bill_state'],
                'zipcode' => $request['bill_zipcode'],
                'country_id' => $request['bill_country'],
                'address_type' => 'billing',
                'is_default' => 1,
            ]);
        }

        // Create shipping address if provided
        if (!empty($request['ship_address1']) || !empty($request['ship_firstname'])) {
            Address::create([
                'user_id' => $user->id,
                'firstname' => $request['ship_firstname'],
                'lastname' => $request['ship_lastname'],
                'address1' => $request['ship_address1'],
                'address2' => $request['ship_address2'],
                'city' => $request['ship_city'],
                'province_id' => $request['ship_state'],
                'zipcode' => $request['ship_zipcode'],
                'country_id' => $request['ship_country'],
                'address_type' => 'shipping',
                'is_default' => 0,
            ]);
        }

        // Attach applications (industry types)
        if ($request->has('applications') && is_array($request->applications)) {
            $user->applications()->attach($request->applications);
        }

        // Send welcome email with password reset link only if enabled
        if ($sendWelcomeEmail) {
            try {
                $user->sendNewAccountSetPasswordNotification();
            } catch (\Throwable $e) {
                Log::error('Failed to send customer welcome email', [
                    'user_id' => $user->id,
                    'customer_email' => $user->email,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Customer added successfully',
                'redirect_url' => route('allcustomers')
            ]);
        }

        $notification = array(
          'message'=> 'Customer added successfully',
           'alert-type' =>'success'
        );

        return redirect()->route('allcustomers')->with($notification);
    }

    public function updatecustomer(CustomerRequest $request, $id = null){
        $customerid = $id ?: ($request->id ?: $request->cid);

        if(isset($request['new_password']) && !empty($request['new_password'])){
            User::findorfail($customerid)->update([
                'password' => Hash::make($request['new_password']),
                'temporary_password_expires_at' => null,
            ]);
        }

        $user = User::findorfail($customerid);

        // Name and customer code (Spire customer no / ID) are read-only on the edit page.
        $updateData = [
            'email' => $request['email'],
        ];

        if ($request->has('phoneno')) {
            $updateData['phoneno'] = $request['phoneno'];
        }
        if ($request->has('company')) {
            $updateData['company'] = $request['company'];
        }
        if ($request->has('city')) {
            $updateData['city'] = $request['city'];
        }
        if ($request->has('province')) {
            $updateData['province'] = $request['province'];
        }
        if ($request->has('parent_name')) {
            $updateData['parent_name'] = $request['parent_name'];
        }
        if ($request->has('segment')) {
            $updateData['segment'] = $request['segment'];
        }
        foreach (['target_product', 'products_sold'] as $productField) {
            if (!$request->boolean($productField . '_present')) {
                continue;
            }

            $legacyProducts = [];
            $selectedProductIds = [];
            foreach ((array) $request->input($productField, []) as $productValue) {
                $productValue = (string) $productValue;
                if (strpos($productValue, 'legacy:') === 0) {
                    $legacyValue = trim(substr($productValue, 7));
                    if ($legacyValue !== '') {
                        $legacyProducts[] = $legacyValue;
                    }
                } elseif (ctype_digit($productValue)) {
                    $selectedProductIds[] = (int) $productValue;
                }
            }

            $validProductIds = Product::whereIn('id', array_unique($selectedProductIds))
                ->pluck('id')
                ->map(function ($id) {
                    return (string) $id;
                })
                ->all();

            $updateData[$productField] = json_encode(
                array_values(array_unique(array_merge($validProductIds, $legacyProducts))),
                JSON_UNESCAPED_UNICODE
            );
        }
        if ($request->has('plan_notes')) {
            $updateData['plan_notes'] = $request['plan_notes'];
        }
        if ($request->has('customertype')) {
            $updateData['customertype'] = !empty($request['customertype']) ? $request['customertype'] : null;
        }
        if ($request->has('discount')) {
            $updateData['discount'] = !empty($request['discount']) ? $request['discount'] : null;
        }
        if ($request->has('status')) {
            $updateData['status'] = $request['status'];
        }
        if ($request->has('is_credit_approve')) {
            $isApproved = $request->boolean('is_credit_approve');
            $updateData['is_credit_approve'] = $isApproved ? 'approved' : 'revoked';
            if ($isApproved) {
                $updateData['credit_revoked_at'] = null;
                if (!$user->isCreditApproved()) {
                    try {
                        $user->notify(new CreditApprovedCustomerNotification($user));
                    } catch (\Exception $e) {
                        Log::error('Failed sending credit approval email notification to customer', [
                            'user_id' => $user->id,
                            'error'   => $e->getMessage(),
                        ]);
                    }
                }
            } else {
                $updateData['credit_revoked_at'] = now();
            }
        }

        $user->update($updateData);

        // Update or create billing address if present in request
        if ($request->has('bill_firstname') || $request->has('bill_address1')) {
            Address::updateOrCreate(
                [
                    'user_id' => $customerid,
                    'address_type' => 'billing',
                ],
                [
                    'firstname'   => $request['bill_firstname'] ?? '',
                    'lastname'    => $request['bill_lastname'] ?? '',
                    'address1'    => $request['bill_address1'] ?? '',
                    'address2'    => $request['bill_address2'] ?? '',
                    'city'        => $request['bill_city'] ?? '',
                    'province_id' => $request['bill_state'] ?? '',
                    'zipcode'     => $request['bill_zipcode'] ?? '',
                    'country_id'  => $request['bill_country'] ?? '',
                    'is_default'  => 1,
                ]
            );
        }

        // Update or create shipping address if present in request
        if ($request->has('ship_firstname') || $request->has('ship_address1')) {
            Address::updateOrCreate(
                [
                    'user_id' => $customerid,
                    'address_type' => 'shipping',
                ],
                [
                    'firstname'   => $request['ship_firstname'] ?? '',
                    'lastname'    => $request['ship_lastname'] ?? '',
                    'address1'    => $request['ship_address1'] ?? '',
                    'address2'    => $request['ship_address2'] ?? '',
                    'city'        => $request['ship_city'] ?? '',
                    'province_id' => $request['ship_state'] ?? '',
                    'zipcode'     => $request['ship_zipcode'] ?? '',
                    'country_id'  => $request['ship_country'] ?? '',
                    'is_default'  => 0,
                ]
            );
        }

        // Update applications (industry types)
        if ($request->has('applications')) {
            if (is_array($request->applications)) {
                $user->applications()->sync($request->applications);
            } else {
                $user->applications()->detach();
            }
        }

        if ($request->ajax()) {
            $msg = 'Customer updated successfully';
            if ($request->has('bill_firstname') || $request->has('ship_firstname') || $request->has('bill_address1') || $request->has('ship_address1')) {
                $msg = 'Addresses updated successfully';
            } elseif ($request->filled('new_password')) {
                $msg = 'Password updated successfully';
            }
            return response()->json([
                'success'  => true,
                'message'  => $msg,
                'customer' => $user
            ]);
        }

        $notification = array(
          'message'=> 'Customer updated successfully',
           'alert-type' =>'success'
        );

        return redirect()->route('allcustomers')->with($notification);
    }
    public function editcustomer($id, SpireService $spireService){
        $customerdetails= User::with('orders','applications')->visibleToAdmin(Auth::guard('admin')->user())->findorfail($id);
        $customertypes=Customertype::latest()->get();
        $applications=Application::where('status', '1')->latest()->get();
        $customerApplications = $customerdetails->applications->pluck('id')->toArray();
        $parseStoredProducts = function ($storedValue) {
            $values = json_decode((string) $storedValue, true);
            if (!is_array($values)) {
                $legacyValue = trim((string) $storedValue);
                return [[], $legacyValue !== '' ? [$legacyValue] : []];
            }

            $productIds = array_values(array_filter($values, function ($value) {
                return ctype_digit((string) $value);
            }));
            $legacyValues = array_values(array_filter($values, function ($value) {
                return !ctype_digit((string) $value);
            }));

            return [$productIds, $legacyValues];
        };
        [$selectedTargetProductIds, $legacyTargetProducts] = $parseStoredProducts($customerdetails->target_product);
        [$selectedSoldProductIds, $legacySoldProducts] = $parseStoredProducts($customerdetails->products_sold);
        $selectedTargetProducts = Product::whereIn('id', $selectedTargetProductIds)
            ->orderBy('productname')
            ->get(['id', 'productname']);
        $selectedSoldProducts = Product::whereIn('id', $selectedSoldProductIds)
            ->orderBy('productname')
            ->get(['id', 'productname']);
        $billingAddresses = Address::where('user_id', $id)
            ->where('address_type', 'billing')
            ->orderByDesc('is_default')
            ->orderBy('id')
            ->get();
        $shippingAddresses = Address::where('user_id', $id)
            ->where('address_type', 'shipping')
            ->orderByDesc('is_default')
            ->orderBy('id')
            ->get();
        $billingAddress = $billingAddresses->first();
        $shippingAddress = $shippingAddresses->first();
        $customerContacts = CustomerContact::where('user_id', $id)
            ->orderByRaw("CASE WHEN address_type = 'billing' THEN 0 ELSE 1 END")
            ->orderBy('ship_id')
            ->orderBy('id')
            ->get();
        $countries = Country::orderByRaw("status = 'active' DESC")->orderBy('title')->get();
        $provinces = Province::orderBy('title')->get();
        $countryNames = $countries->pluck('title', 'id')->toArray();
        $provinceNames = $provinces->pluck('title', 'id')->toArray();
        [$communications, $notes] = $this->loadCustomerCommunications($customerdetails);

        return view('backend.customer.editcustomer',compact(
            'customerdetails',
            'customertypes',
            'applications',
            'customerApplications',
            'billingAddress',
            'shippingAddress',
            'billingAddresses',
            'shippingAddresses',
            'customerContacts',
            'countries',
            'provinces',
            'countryNames',
            'provinceNames',
            'selectedTargetProducts',
            'legacyTargetProducts',
            'selectedSoldProducts',
            'legacySoldProducts',
            'communications',
            'notes'
        ));
    }

    public function syncSingleCustomerSpireContacts($id, SpireService $spireService)
    {
        $user = User::visibleToAdmin(Auth::guard('admin')->user())->findOrFail($id);

        try {
            $stats = $spireService->syncCustomerContacts($user);
        } catch (\Throwable $e) {
            Log::error('Single customer Spire contact sync failed', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => "Synced {$stats['addresses_saved']} address(es) and {$stats['contacts_saved']} contact(s) from Spire" . ($stats['emails_filled'] ? ", and filled in the customer's email from Spire contacts." : '.'),
            'stats'   => $stats,
        ]);
    }

    public function storeCustomerContact(Request $request, $id)
    {
        $user = User::visibleToAdmin(Auth::guard('admin')->user())->findOrFail($id);
        $data = $this->validateCustomerContact($request);

        $contact = CustomerContact::create([
            'user_id'          => $user->id,
            'address_id'       => null,
            'spire_contact_id' => null,
            'spire_address_id' => null,
            'address_type'     => $data['address_type'] ?? 'billing',
            'ship_id'          => $data['ship_id'] ?? null,
            'name'             => $data['name'],
            'contact_type'     => $data['contact_type'] ?? null,
            'phone'            => $data['phone'] ?? null,
            'cell'             => $data['cell'] ?? null,
            'fax'              => $data['fax'] ?? null,
            'email'            => $data['email'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Contact added successfully.',
            'contact' => $contact,
        ]);
    }

    public function updateCustomerContact(Request $request, $id, $contactId)
    {
        $user    = User::visibleToAdmin(Auth::guard('admin')->user())->findOrFail($id);
        $contact = CustomerContact::where('user_id', $user->id)->findOrFail($contactId);

        if ($contact->isFromSpire()) {
            return response()->json([
                'success' => false,
                'message' => 'Contacts imported from Spire are read-only. Update them in Spire and sync again.',
            ], 422);
        }

        $data = $this->validateCustomerContact($request);

        $contact->update([
            'address_type' => $data['address_type'] ?? 'billing',
            'ship_id'      => $data['ship_id'] ?? null,
            'name'         => $data['name'],
            'contact_type' => $data['contact_type'] ?? null,
            'phone'        => $data['phone'] ?? null,
            'cell'         => $data['cell'] ?? null,
            'fax'          => $data['fax'] ?? null,
            'email'        => $data['email'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Contact updated successfully.',
            'contact' => $contact->fresh(),
        ]);
    }

    public function destroyCustomerContact($id, $contactId)
    {
        $user    = User::visibleToAdmin(Auth::guard('admin')->user())->findOrFail($id);
        $contact = CustomerContact::where('user_id', $user->id)->findOrFail($contactId);

        if ($contact->isFromSpire()) {
            return response()->json([
                'success' => false,
                'message' => 'Contacts imported from Spire cannot be deleted here; they would be re-imported on the next sync.',
            ], 422);
        }

        $contact->delete();

        return response()->json([
            'success' => true,
            'message' => 'Contact deleted successfully.',
        ]);
    }

    protected function validateCustomerContact(Request $request): array
    {
        return $request->validate([
            'name'         => 'required|string|max:255',
            'contact_type' => 'nullable|string|max:100',
            'address_type' => 'nullable|in:billing,shipping',
            'ship_id'      => 'nullable|string|max:100',
            'phone'        => 'nullable|string|max:50',
            'cell'         => 'nullable|string|max:50',
            'fax'          => 'nullable|string|max:50',
            'email'        => 'nullable|email|max:255',
        ]);
    }

    public function storeCustomerAddress(Request $request, $id)
    {
        $user = User::visibleToAdmin(Auth::guard('admin')->user())->findOrFail($id);
        $data = $this->validateCustomerAddress($request);

        $address = DB::transaction(function () use ($user, $data) {
            $hasExistingOfType = Address::where('user_id', $user->id)
                ->where('address_type', $data['address_type'])
                ->exists();

            $isDefault = !empty($data['is_default']) || !$hasExistingOfType ? 1 : 0;

            if ($isDefault) {
                Address::where('user_id', $user->id)
                    ->where('address_type', $data['address_type'])
                    ->update(['is_default' => 0]);
            }

            return Address::create([
                'user_id'      => $user->id,
                'address_type' => $data['address_type'],
                'firstname'    => $data['firstname'] ?? null,
                'lastname'     => $data['lastname'] ?? null,
                'company_name' => $data['company_name'] ?? null,
                'ship_id'      => $data['ship_id'] ?? null,
                'address1'     => $data['address1'],
                'address2'     => $data['address2'] ?? null,
                'city'         => $data['city'],
                'province_id'  => $data['province_id'] ?? null,
                'zipcode'      => $data['zipcode'],
                'country_id'   => $data['country_id'],
                'phone'        => $data['phone'] ?? null,
                'fax'          => $data['fax'] ?? null,
                'email'        => $data['email'] ?? null,
                'is_default'   => $isDefault,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => ucfirst($address->address_type) . ' address added successfully.',
            'address' => $address,
        ]);
    }

    public function updateCustomerAddress(Request $request, $id, $addressId)
    {
        $user    = User::visibleToAdmin(Auth::guard('admin')->user())->findOrFail($id);
        $address = Address::where('user_id', $user->id)->findOrFail($addressId);
        $data    = $this->validateCustomerAddress($request);

        DB::transaction(function () use ($user, $address, $data) {
            $isDefault = !empty($data['is_default']) ? 1 : (int) $address->is_default;

            if (!empty($data['is_default'])) {
                Address::where('user_id', $user->id)
                    ->where('address_type', $data['address_type'])
                    ->where('id', '!=', $address->id)
                    ->update(['is_default' => 0]);
                $isDefault = 1;
            } elseif ($address->address_type !== $data['address_type']) {
                $isDefault = 0;
            }

            $address->update([
                'address_type' => $data['address_type'],
                'firstname'    => $data['firstname'] ?? null,
                'lastname'     => $data['lastname'] ?? null,
                'company_name' => $data['company_name'] ?? null,
                'ship_id'      => $data['ship_id'] ?? null,
                'address1'     => $data['address1'],
                'address2'     => $data['address2'] ?? null,
                'city'         => $data['city'],
                'province_id'  => $data['province_id'] ?? null,
                'zipcode'      => $data['zipcode'],
                'country_id'   => $data['country_id'],
                'phone'        => $data['phone'] ?? null,
                'fax'          => $data['fax'] ?? null,
                'email'        => $data['email'] ?? null,
                'is_default'   => $isDefault,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => ucfirst($address->address_type) . ' address updated successfully.',
            'address' => $address->fresh(),
        ]);
    }

    public function destroyCustomerAddress($id, $addressId)
    {
        $user    = User::visibleToAdmin(Auth::guard('admin')->user())->findOrFail($id);
        $address = Address::where('user_id', $user->id)->findOrFail($addressId);
        $type    = $address->address_type;
        $wasDef  = (int) $address->is_default === 1;

        DB::transaction(function () use ($user, $address, $type, $wasDef) {
            $address->delete();

            if ($wasDef) {
                $next = Address::where('user_id', $user->id)
                    ->where('address_type', $type)
                    ->orderBy('id')
                    ->first();
                if ($next) {
                    $next->update(['is_default' => 1]);
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => ucfirst($type) . ' address deleted successfully.',
        ]);
    }

    public function setDefaultCustomerAddress($id, $addressId)
    {
        $user    = User::visibleToAdmin(Auth::guard('admin')->user())->findOrFail($id);
        $address = Address::where('user_id', $user->id)->findOrFail($addressId);

        DB::transaction(function () use ($user, $address) {
            Address::where('user_id', $user->id)
                ->where('address_type', $address->address_type)
                ->update(['is_default' => 0]);
            $address->update(['is_default' => 1]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Default ' . $address->address_type . ' address updated.',
        ]);
    }

    protected function validateCustomerAddress(Request $request): array
    {
        return $request->validate([
            'address_type' => 'required|in:billing,shipping',
            'firstname'    => 'nullable|string|max:255',
            'lastname'     => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'ship_id'      => 'nullable|string|max:100',
            'address1'     => 'required|string|max:255',
            'address2'     => 'nullable|string|max:255',
            'city'         => 'required|string|max:255',
            'province_id'  => 'nullable|string|max:255',
            'zipcode'      => 'required|string|max:70',
            'country_id'   => 'required|string|max:255',
            'phone'        => 'nullable|string|max:50',
            'fax'          => 'nullable|string|max:50',
            'email'        => 'nullable|email|max:255',
            'is_default'   => 'nullable|boolean',
        ]);
    }

    function csvToArray($filename = '', $delimiter = ',')
    {
        if (!file_exists($filename) || !is_readable($filename))
            return false;

        $header = null;
        $data = array();
        if (($handle = fopen($filename, 'r')) !== false)
        {
            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false)
            {
                if (!$header)
                    $header = $row;
                else
                    $data[] = array_combine($header, $row);
            }
            fclose($handle);
        }

        return $data;
    }

    public function customerimport(){
        return view('backend.customer.importcustomer');
    }
    public function customerimportprocess(Request $request)
    {
        //$file = public_path('file/test.csv');
        $this->validate(request(), [
            'customercsv' => ['required',function ($attribute, $value, $fail) {
                if (!in_array($value->getClientOriginalExtension(), ['csv'])) {
                    $fail('Incorrect File Format.');
                }
            }]
        ]);

       $file = $request->file('customercsv');
        $filename = 'cif'.hexdec(uniqid()).'.'.request()->customercsv->getClientOriginalExtension();
         $request->customercsv->storeAs('uploads/files',$filename,config('filesystems.default', 'public'));
         $exists = Storage::disk()->exists('/uploads/files/'.$filename);
                $currentfile = Storage::disk()->path('/uploads/files/'.$filename);

         if (!$exists)
             return redirect()->back()->withErrors(['msg' => 'Something went wrong please try again']);
           // return false;

        $header = null;
        $customerArr = array();
        $delimiter=',';
        if (($handle = fopen($currentfile, 'r')) !== false)
        {
            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false)
            {
                if (!$header)
                    $header = $row;
                else
                    $customerArr[] = array_combine($header, $row);
            }
            fclose($handle);
        }

        $data = [];
        for ($i = 0; $i < count($customerArr); $i ++)
        {
            $users = User::where('email', '=', $customerArr[$i]['Email'])->first();
            if ($users === null) {
                $data[] = [
                  'name' => $customerArr[$i]['Name'],
                  'email' => $customerArr[$i]['Email'],
                  'password' => Hash::make($customerArr[$i]['Password']),
              ];
            }

            //User::firstOrCreate($customerArr[$i]);
        }
        //print_r($data);
       // exit;
        DB::table('users')->insert($data);
         $notification = array(
          'message'=> 'Customers added sucessfully',
           'alert-type' =>'success'
        );

        return redirect()->back()->with($notification);
    }

    public function customerpricing($id){
        $customerdetails= User::findorfail($id);
        $customertypes=Customertype::latest()->get();
        $customerpricing=Customerpricing::where('customerid',$id)->get();
        $products=Product::latest()->get();
        return view('backend.customer.customerpricing',compact('customerdetails','customertypes','products','customerpricing'));
    }
    public function updatecustomerpricing($id,Request $request){
        Customerpricing::where('customerid', $request['cid'])->delete();
        foreach ($request['price'] as $key =>$value) {
            //echo $key.' -'.$value;
            if($value!=''){

                Customerpricing::insert([
                    'productid' => $key,
                    'customerid' => $request['cid'],
                    'price'=>$value,
                    'discountprice'=>$request['discountprice'][$key],
                ]);
            }
        }
        $notification = array(
          'message'=> 'Customers Price Updated Successfully',
           'alert-type' =>'success'
        );

        return redirect()->back()->with($notification);
    }


    public function customerpricingimport(){
        $customers=User::orderBy('name')->get();
        return view('backend.customer.importproductprice',compact('customers'));
    }
    public function customerpricingimportprocess(Request $request)
    {
        //$file = public_path('file/test.csv');
        $this->validate(request(), [
            'productpricingcsv' => ['required',function ($attribute, $value, $fail) {
                if (!in_array($value->getClientOriginalExtension(), ['csv'])) {
                    $fail('Incorrect File Format.');
                }
            }],
            'customerid' => ['required'],
        ]);
        $customerid=$request->customerid;
        $file = $request->file('productpricingcsv');
        $filename = 'cif'.hexdec(uniqid()).'.'.request()->productpricingcsv->getClientOriginalExtension();
         $request->productpricingcsv->storeAs('uploads/files',$filename,config('filesystems.default', 'public'));
         $exists = Storage::disk()->exists('/uploads/files/'.$filename);
                $currentfile = Storage::disk()->path('/uploads/files/'.$filename);

         if (!$exists)
             return redirect()->back()->withErrors(['msg' => 'Something went wrong please try again']);
           // return false;

        $header = null;
        $customerArr = array();
        $delimiter=',';
        if (($handle = fopen($currentfile, 'r')) !== false)
        {
            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false)
            {
                if (!$header)
                    $header = $row;
                else
                    $customerArr[] = array_combine($header, $row);
            }
            fclose($handle);
        }


        $data = [];
        $invalidrows = [];
        for ($i = 0; $i < count($customerArr); $i ++)
        {
            if(!array_key_exists("price",$customerArr[0])){
             return redirect()->back()->withErrors(['msg' => 'Price column missing']);
         }
            //$users = User::where('email', '=', $customerArr[$i]['Email'])->first();
            $product= DB::table('products')->where('id', '=', $customerArr[$i]['id'])->first();
            if ($product) {
                $validator = Validator::make ($customerArr[$i], [
                    'price'=>'required|numeric|min:0',
                    'discountprice'=>'numeric',
                ]);
                if ($validator->fails()) {
                  $invalidrows[]=$i+1;
                }
                else{
                    if(array_key_exists("discountprice",$customerArr[$i])){
                       if($customerArr[$i]['discountprice']!='')
                        {
                           $discount=$customerArr[$i]['discountprice'];
                           if($discount==0){
                               $discount=null;
                           }

                            $user = Customerpricing::updateOrCreate(
                                [
                                    'productid'    => $customerArr[$i]['id'],
                                    'customerid'  => $customerid,
                                ],
                                [
                                    'price'=>$customerArr[$i]['price'],
                                    'discountprice'=>$discount
                            ]);
                        }
                        else{
                             $user = Customerpricing::updateOrCreate(
                                [
                                    'productid'    => $customerArr[$i]['id'],
                                    'customerid'  => $customerid,
                                ],
                                [
                                    'price'=>$customerArr[$i]['price'],
                            ]);
                        }
                    }
                    else{
                          $user = Customerpricing::updateOrCreate(
                                [
                                    'productid'    => $customerArr[$i]['id'],
                                    'customerid'  => $customerid,
                                ],
                                [
                                    'price'=>$customerArr[$i]['price'],
                            ]);
                    }

                }

            }
            else{
                $invalidrows[]=$i+1;
            }

            //User::firstOrCreate($customerArr[$i]);
        }
        $invalidrowstext='';
        if(count($invalidrows)>0){
            $invalidrowstext = implode(', ', $invalidrows);
        }
       // echo '<pre>';
       // print_r($invalidrows);echo '-------<br>';
       // print_r($data);
       //exit;
        //DB::table('users')->insert($data);
         $notification = array(
          'message'=> 'Prices Updated Successfully. ',
          'invalidrows'=> $invalidrowstext,
           'alert-type' =>'success'
        );

        return redirect()->back()->with($notification);
    }


    public function search(Request $request)
    {
        $query = User::query();

        if ($request->filled('ids')) {
            $ids = (array) $request->input('ids');
            $customers = $query->whereIn('id', $ids)
                ->get(['id', 'email as name']);

            return response()->json(['data' => $customers]);
        }

        $term = $request->input('q');

        $customers = $query->when($term, function ($q) use ($term) {
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->select('id', 'email as name')
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => $customers->items(),
            'pagination' => [
                'more' => $customers->hasMorePages()
            ]
        ]);
    }

    /**
     * Toggle customer status via AJAX
     */
    public function toggleStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:0,1',
        ]);

        $user = User::findOrFail($id);
        $user->status = (int) $request->status;
        $user->save();

        $label = $user->status === 1 ? 'Active' : 'Inactive';

        return response()->json([
            'success' => true,
            'status'  => $user->status,
            'message' => "Customer status updated to {$label} successfully.",
        ]);
    }

    /**
     * Toggle credit approval via AJAX
     */
    public function toggleCreditApprove(Request $request, $id)
    {
        $request->validate([
            'is_credit_approve' => 'required',
        ]);

        $user = User::findOrFail($id);
        $val = $request->input('is_credit_approve');

        if ($val === '1' || $val === 1 || $val === true || $val === 'approved') {
            $user->is_credit_approve = 'approved';
            $user->credit_revoked_at = null; // reset red flag and revoke date
            $label = 'Approved';

            CreditApproval::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'status'            => 'approved',
                    'approved_at'       => now(),
                    'credit_revoked_at' => null,
                ]
            );

            try {
                $user->notify(new CreditApprovedCustomerNotification($user));
            } catch (\Exception $e) {
                Log::error('Failed sending credit approval email notification to customer', [
                    'user_id' => $user->id,
                    'error'   => $e->getMessage(),
                ]);
            }
        } else {
            $user->is_credit_approve = 'revoked';
            $user->credit_revoked_at = now(); // set revoke date (red flag)
            $label = 'Revoked';

            CreditApproval::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'status'            => 'revoked',
                    'credit_revoked_at' => now(),
                ]
            );
        }
        $user->save();

        return response()->json([
            'success'           => true,
            'is_credit_approve' => $user->is_credit_approve === 'approved',
            'status'            => $user->is_credit_approve,
            'credit_revoked_at' => $user->credit_revoked_at ? formatDate($user->credit_revoked_at) : null,
            'message'           => "Credit approval {$label} successfully.",
        ]);
    }

    /**
     * Display credit approval requests and management list.
     */
    public function creditApprovalList(Request $request)
    {
        if ($request->ajax()) {
            $query = CreditApproval::with(['user.orders', 'order']);

            // Status filter
            $status = $request->input('status');
            if (!empty($status) && $status !== 'all') {
                if ($status === 'revoked' || $status === 'disabled') {
                    $query->where(function ($q) {
                        $q->where('credit_approvals.status', 'revoked')
                          ->orWhereNotNull('credit_approvals.credit_revoked_at');
                    });
                } else {
                    $query->where('credit_approvals.status', $status);
                }
            }

            // Date filter
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $startDate = \Carbon\Carbon::parse($request->input('start_date'))->startOfDay();
                $endDate = \Carbon\Carbon::parse($request->input('end_date'))->endOfDay();
                $query->whereBetween('credit_approvals.created_at', [$startDate, $endDate]);
            } elseif ($request->filled('start_date')) {
                $startDate = \Carbon\Carbon::parse($request->input('start_date'))->startOfDay();
                $query->where('credit_approvals.created_at', '>=', $startDate);
            } elseif ($request->filled('end_date')) {
                $endDate = \Carbon\Carbon::parse($request->input('end_date'))->endOfDay();
                $query->where('credit_approvals.created_at', '<=', $endDate);
            }

            // Global search
            $searchVal = $request->input('search.value') ?: $request->input('custom_search');
            if (!empty($searchVal)) {
                $search = $searchVal;
                $query->where(function ($q) use ($search) {
                    $q->where('credit_approvals.company_name', 'like', "%{$search}%")
                      ->orWhere('credit_approvals.email', 'like', "%{$search}%")
                      ->orWhere('credit_approvals.phone', 'like', "%{$search}%")
                      ->orWhere('credit_approvals.title', 'like', "%{$search}%")
                      ->orWhere('credit_approvals.role', 'like', "%{$search}%")
                      ->orWhere('credit_approvals.billing_address', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($uq) use ($search) {
                          $uq->where('users.name', 'like', "%{$search}%")
                             ->orWhere('users.email', 'like', "%{$search}%")
                             ->orWhere('users.phoneno', 'like', "%{$search}%")
                             ->orWhere('users.company', 'like', "%{$search}%")
                             ->orWhere('users.customerno', 'like', "%{$search}%")
                             ->orWhere('users.customer_id', 'like', "%{$search}%");
                      });
                });
            }

            $recordsTotal = CreditApproval::count();
            $recordsFiltered = $query->count();

            // Sorting
            $sortableColumns = [
                0 => 'user_id',
                1 => 'company_name',
                2 => 'email',
                3 => 'order_id',
                4 => 'status',
                5 => 'credit_revoked_at',
                6 => 'updated_at',
            ];

            $orderColIndex = $request->input('order.0.column');
            $orderDir = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

            if ($orderColIndex !== null && isset($sortableColumns[$orderColIndex])) {
                $query->orderBy($sortableColumns[$orderColIndex], $orderDir);
            } else {
                $query->orderByRaw("CASE WHEN credit_approvals.status = 'pending' THEN 1 ELSE 2 END ASC")
                      ->orderBy('credit_approvals.updated_at', 'desc');
            }

            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            if ($length <= 0) $length = 10;

            $approvals = $query->offset($start)->limit($length)->get();

            $data = [];
            foreach ($approvals as $approval) {
                $user = $approval->user;
                $latestOrder = $approval->order ?: ($user ? $user->orders->sortByDesc('id')->first() : null);

                $data[] = [
                    'id'                => $approval->id,
                    'user_id'           => $approval->user_id,
                    'name'              => $user ? $user->name : '—',
                    'customerno'        => $user ? ($user->customerno ?: ($user->customer_id ?: '—')) : '—',
                    'company'           => $approval->company_name ?: ($user ? $user->company : '—'),
                    'title'             => $approval->title ?: '—',
                    'role'              => $approval->role ?: '—',
                    'email'             => $approval->email ?: ($user ? $user->email : '—'),
                    'phone'             => $approval->phone ?: ($user ? $user->phoneno : '—'),
                    'billing_address'   => $approval->billing_address ?: '—',
                    'status'            => $approval->status,
                    'has_revoke_flag'   => $approval->hasRevokeFlag() || ($user && $user->hasCreditRevokeFlag()),
                    'credit_revoked_at' => ($approval->credit_revoked_at ?: ($user ? $user->credit_revoked_at : null)) ? formatDate($approval->credit_revoked_at ?: $user->credit_revoked_at) : null,
                    'latest_order_no'   => $latestOrder ? $latestOrder->orderno : null,
                    'latest_order_total'=> $latestOrder ? formatAmount($latestOrder->totalamount, '$', false) : null,
                    'latest_order_url'  => $latestOrder ? route('orderdetail', $latestOrder->id) : null,
                    'updated_at'        => formatDate($approval->updated_at),
                    'profile_url'       => $user ? route('customer.profile.view', $user->id) : '#',
                    'action_url'        => route('admin.credit-approvals.action', $approval->user_id),
                ];
            }

            $stats = [
                'total'    => $recordsTotal,
                'pending'  => CreditApproval::where('status', 'pending')->count(),
                'approved' => CreditApproval::where('status', 'approved')->count(),
                'rejected' => CreditApproval::where('status', 'rejected')->count(),
                'revoked'  => CreditApproval::where(function ($q) {
                    $q->where('status', 'revoked')
                      ->orWhereNotNull('credit_revoked_at');
                })->count(),
            ];

            return response()->json([
                'draw'            => intval($request->draw),
                'recordsTotal'    => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data'            => $data,
                'stats'           => $stats,
            ]);
        }

        $pendingCount  = CreditApproval::where('status', 'pending')->count();
        $approvedCount = CreditApproval::where('status', 'approved')->count();
        $rejectedCount = CreditApproval::where('status', 'rejected')->count();
        $revokedCount  = CreditApproval::where(function ($q) {
            $q->where('status', 'revoked')
              ->orWhereNotNull('credit_revoked_at');
        })->count();
        $totalCount    = CreditApproval::count();

        return view('backend.customer.credit_approvals', compact(
            'pendingCount',
            'approvedCount',
            'rejectedCount',
            'revokedCount',
            'totalCount'
        ));
    }

    /**
     * Approve or revoke customer credit approval.
     */
    public function creditApprovalAction(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,revoke,reject,disable',
        ]);

        $user = User::findOrFail($id);

        if ($request->action === 'approve') {
            $user->is_credit_approve = 'approved';
            $user->credit_revoked_at = null; // reset red flag and revoke date
            $label = 'approved';

            CreditApproval::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'status'            => 'approved',
                    'approved_at'       => now(),
                    'credit_revoked_at' => null,
                ]
            );

            try {
                $user->notify(new CreditApprovedCustomerNotification($user));
            } catch (\Exception $e) {
                Log::error('Failed sending credit approval email notification to customer', [
                    'user_id' => $user->id,
                    'error'   => $e->getMessage(),
                ]);
            }
        } elseif ($request->action === 'reject') {
            $user->is_credit_approve = 'rejected';
            $label = 'rejected';

            CreditApproval::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'status' => 'rejected',
                ]
            );
        } elseif (in_array($request->action, ['disable', 'revoke'], true)) {
            $user->is_credit_approve = 'revoked';
            $user->credit_revoked_at = now(); // set revoke date (red flag)
            $label = 'disabled';

            CreditApproval::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'status'            => 'revoked',
                    'credit_revoked_at' => now(),
                ]
            );
        }

        $user->save();

        $creditApproval = $user->creditApproval;

        return response()->json([
            'success'           => true,
            'status'            => $user->is_credit_approve,
            'credit_revoked_at' => ($creditApproval && $creditApproval->credit_revoked_at ? formatDate($creditApproval->credit_revoked_at) : ($user->credit_revoked_at ? formatDate($user->credit_revoked_at) : null)),
            'message'           => "Credit approval for {$user->name} has been {$label} successfully.",
        ]);
    }

    /**
     * View Customer Profile page (read-only, with all tabs)
     */
    public function customerProfileView($id, SpireService $spireService)
    {
        $customerdetails   = User::with('addresses', 'orders', 'applications')->visibleToAdmin(Auth::guard('admin')->user())->findOrFail($id);
        $billingAddresses  = Address::where('user_id', $id)->where('address_type', 'billing')->orderByDesc('is_default')->orderBy('id')->get();
        $shippingAddresses = Address::where('user_id', $id)->where('address_type', 'shipping')->orderByDesc('is_default')->orderBy('id')->get();
        $billingAddress    = $billingAddresses->first();
        $shippingAddress   = $shippingAddresses->first();
        $customerContacts  = CustomerContact::where('user_id', $id)
            ->orderByRaw("CASE WHEN address_type = 'billing' THEN 0 ELSE 1 END")
            ->orderBy('ship_id')
            ->orderBy('id')
            ->get();
        $countries         = Country::orderByRaw("status = 'active' DESC")->orderBy('title')->get();
        $provinces         = Province::orderBy('title')->get();
        $countryNames      = $countries->pluck('title', 'id')->toArray();
        $provinceNames     = $provinces->pluck('title', 'id')->toArray();
        $totalOrders       = $customerdetails->orders->count();
        $totalSpent        = $customerdetails->orders->sum('totalamount');
        $latestOrder       = $customerdetails->orders->sortByDesc('id')->first();

        $profileProductIds = collect([$customerdetails->products_sold, $customerdetails->target_product])
            ->flatMap(function ($storedProducts) {
                $products = json_decode((string) $storedProducts, true);

                return is_array($products)
                    ? array_filter($products, fn ($productId) => ctype_digit((string) $productId))
                    : [];
            })->unique()->values();
        $profileProductNames = $profileProductIds->isNotEmpty()
            ? Product::whereIn('id', $profileProductIds)->pluck('productname', 'id')
            : collect();
        $formatProfileProducts = function ($storedValue) use ($profileProductNames) {
            if ($storedValue === null || $storedValue === '') {
                return null;
            }
            $products = json_decode((string) $storedValue, true);
            if (!is_array($products)) {
                return (string) $storedValue;
            }

            $formatted = collect($products)->map(function ($product) use ($profileProductNames) {
                $product = (string) $product;

                return ctype_digit($product)
                    ? ($profileProductNames[(int) $product] ?? null)
                    : $product;
            })->filter()->unique()->implode(', ');

            return $formatted !== '' ? $formatted : null;
        };
        $productsSoldLabel  = $formatProfileProducts($customerdetails->products_sold);
        $targetProductLabel = $formatProfileProducts($customerdetails->target_product);

        [$communications, $notes] = $this->loadCustomerCommunications($customerdetails);

        return view('backend.customer.customerprofile', compact(
            'customerdetails',
            'billingAddress',
            'shippingAddress',
            'billingAddresses',
            'shippingAddresses',
            'customerContacts',
            'countries',
            'provinces',
            'countryNames',
            'provinceNames',
            'totalOrders',
            'totalSpent',
            'latestOrder',
            'productsSoldLabel',
            'targetProductLabel',
            'communications',
            'notes'
        ));
    }

    /**
     * Load locally stored communications and notes for a customer
     * (manual entries + rows imported via "Sync from Spire").
     *
     * @return array{0: \Illuminate\Support\Collection, 1: \Illuminate\Support\Collection}
     */
    private function loadCustomerCommunications(User $customerdetails): array
    {
        $records = CustomerCommunication::where('user_id', $customerdetails->id)
            ->orderByRaw('communicated_at IS NULL')
            ->orderByDesc('communicated_at')
            ->orderByDesc('id')
            ->get();

        return [
            $records->where('type', CustomerCommunication::TYPE_COMMUNICATION)->values(),
            $records->where('type', CustomerCommunication::TYPE_NOTE)->values(),
        ];
    }

    public function syncSingleCustomerSpireCommunications($id, SpireService $spireService)
    {
        $user = User::visibleToAdmin(Auth::guard('admin')->user())->findOrFail($id);

        try {
            $stats = $spireService->syncCustomerCommunications($user);
        } catch (\Throwable $e) {
            Log::error('Single customer Spire communication sync failed', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => "Synced {$stats['communications']} communication(s) and {$stats['notes']} note(s) from Spire.",
            'stats'   => $stats,
        ]);
    }

    public function storeCustomerCommunication(Request $request, $id)
    {
        $user = User::visibleToAdmin(Auth::guard('admin')->user())->findOrFail($id);
        $data = $this->validateCustomerCommunication($request);
        $admin = Auth::guard('admin')->user();

        $record = CustomerCommunication::create($this->buildCommunicationAttributes($data) + [
            'user_id'                => $user->id,
            'spire_communication_id' => null,
            'email_id'               => null,
            'sent_by'                => $admin->name ?? $admin->email ?? null,
            'created_by'             => $admin->id ?? null,
        ]);

        return response()->json([
            'success'       => true,
            'message'       => $this->communicationLabel($record->type) . ' added successfully.',
            'communication' => $record,
        ]);
    }

    public function updateCustomerCommunication(Request $request, $id, $communicationId)
    {
        $user   = User::visibleToAdmin(Auth::guard('admin')->user())->findOrFail($id);
        $record = CustomerCommunication::where('user_id', $user->id)->findOrFail($communicationId);

        if ($record->isFromSpire()) {
            return response()->json([
                'success' => false,
                'message' => 'Records imported from Spire are read-only. Update them in Spire and sync again.',
            ], 422);
        }

        $data = $this->validateCustomerCommunication($request);
        $record->update($this->buildCommunicationAttributes($data));

        return response()->json([
            'success'       => true,
            'message'       => $this->communicationLabel($record->type) . ' updated successfully.',
            'communication' => $record->fresh(),
        ]);
    }

    public function destroyCustomerCommunication($id, $communicationId)
    {
        $user   = User::visibleToAdmin(Auth::guard('admin')->user())->findOrFail($id);
        $record = CustomerCommunication::where('user_id', $user->id)->findOrFail($communicationId);

        if ($record->isFromSpire()) {
            return response()->json([
                'success' => false,
                'message' => 'Records imported from Spire cannot be deleted here; they would be re-imported on the next sync.',
            ], 422);
        }

        $label = $this->communicationLabel($record->type);
        $record->delete();

        return response()->json([
            'success' => true,
            'message' => $label . ' deleted successfully.',
        ]);
    }

    protected function validateCustomerCommunication(Request $request): array
    {
        return $request->validate([
            'type'            => 'required|in:' . implode(',', CustomerCommunication::TYPES),
            'subject'         => 'required|string|max:255',
            'body'            => 'required|string|max:65000',
            'recipient_to'    => 'nullable|string|max:1000',
            'communicated_at' => 'nullable|date',
            'due_date'        => 'nullable|date',
        ]);
    }

    protected function buildCommunicationAttributes(array $data): array
    {
        $isNote = $data['type'] === CustomerCommunication::TYPE_NOTE;

        $recipients = null;
        if (!$isNote && !empty($data['recipient_to'])) {
            $to = collect(preg_split('/[,;]+/', $data['recipient_to']))
                ->map(fn ($email) => trim($email))
                ->filter()
                ->map(fn ($email) => ['name' => null, 'email' => $email])
                ->values()
                ->all();
            $recipients = $to !== [] ? ['to' => $to] : null;
        }

        $meta = ($isNote && !empty($data['due_date']))
            ? ['due_date' => \Carbon\Carbon::parse($data['due_date'])->format('Y-m-d')]
            : null;

        return [
            'type'            => $data['type'],
            'subject'         => $data['subject'],
            'body'            => $data['body'],
            'recipients'      => $recipients,
            'meta'            => $meta,
            'communicated_at' => !empty($data['communicated_at'])
                ? \Carbon\Carbon::parse($data['communicated_at'])
                : now(),
        ];
    }

    protected function communicationLabel(string $type): string
    {
        return $type === CustomerCommunication::TYPE_NOTE ? 'Note' : 'Communication';
    }

    /**
     * Admin Impersonation: Log in as a customer on the storefront web guard.
     */
    public function loginAsUser(Request $request, $id)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            abort(403, 'Unauthorized. Admin session required.');
        }

        if (!$admin->can('admin.customers.edit')) {
            abort(403, 'You do not have permission to log in as a customer.');
        }

        $user = User::findOrFail($id);

        // If another customer is currently logged in/impersonated, destroy that customer's session first
        if (Auth::guard('web')->check() || session()->has('impersonated_by_admin')) {
            $prevUser = Auth::guard('web')->user();
            Auth::guard('web')->logout();

            session()->forget([
                'impersonated_by_admin',
                'impersonator_admin_name',
                'device_verified',
                'user_currency',
                'current_device_id',
                'current_device_uuid',
                'cart',
                'cart_count',
            ]);

            if ($prevUser) {
                Log::info("Admin [{$admin->id} - {$admin->name}] ended impersonation for Customer [{$prevUser->id} - {$prevUser->email}] to switch to Customer [{$user->id} - {$user->email}].");
            }
        }

        // Authenticate on web guard
        Auth::guard('web')->login($user);

        // Record impersonation session variables
        session([
            'impersonated_by_admin'   => $admin->id,
            'impersonator_admin_name' => $admin->name,
            'device_verified'         => true,
            'password_hash_web'       => $user->getAuthPassword(),
        ]);

        if ($user->currency) {
            session(['user_currency' => $user->currency]);
        }
        Log::info("Admin [{$admin->id} - {$admin->name}] logged in as Customer [{$user->id} - {$user->email}]");

        return redirect()->route('orders')->with('success', 'Logged in as ' . ($user->name ?: $user->email) . ' (Admin Impersonation)');
    }

    /**
     * Exit admin impersonation and return to admin customer list.
     */
    public function exitImpersonation(Request $request)
    {
        Auth::guard('web')->logout();

        session()->forget([
            'impersonated_by_admin',
            'impersonator_admin_name',
            'device_verified',
            'user_currency',
            'current_device_id',
            'current_device_uuid',
            'password_hash_web',
            'cart',
            'cart_count',
        ]);

        if (Auth::guard('admin')->check()) {
            return redirect()->route('allcustomers')->with('success', 'Exited customer impersonation and returned to Admin panel.');
        }

        return redirect()->route('homepage')->with('info', 'Customer session ended.');
    }
}

