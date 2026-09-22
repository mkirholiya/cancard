<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\CalculateTaxRequest;
use App\Http\Requests\Frontend\CheckoutRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPayment;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Productoptions;
use App\Models\PaymentSetting;
use App\Models\Address;
use App\Models\Country;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Exceptions\InsufficientStockException;
use App\Jobs\SendOrderEmailJob;
use App\Services\GooglePlaceService;
use App\Services\InventoryService;
use App\Services\ProductAccessoryService;
use App\Services\ProductLinePricingService;
use App\Services\ShippingService;
use App\Services\TaxService;

class CheckoutController extends Controller
{
    protected $googlePlaceService;
    protected $shippingService;
    protected $taxService;
    protected InventoryService $inventoryService;

    public function __construct(
        GooglePlaceService $googlePlaceService,
        ShippingService $shippingService,
        InventoryService $inventoryService,
        TaxService $taxService = null
    ) {
        $this->googlePlaceService = $googlePlaceService;
        $this->shippingService    = $shippingService;
        $this->inventoryService   = $inventoryService;
        $this->taxService         = $taxService;
    }

    /**
     * Get shipping rates for the checkout.
     * Returns real ShipEngine rates when available, falls back to a flat rate otherwise.
     */
    public function getShippingRates(Request $request)
    {
        $sessionid    = Session::getId();
        $fallbackRate = getSetting('shipping_fallback_rate', 'float', 15.0);
        $freeThreshold = getSetting('free_shipping_threshold', 'float', 0);

        /* ── cart ── */
        $cartQuery = Cart::query();
        if (Auth::check()) {
            $cartQuery->where(function ($q) use ($sessionid) {
                $q->where('sessionid', $sessionid)->orWhere('userid', Auth::id());
            });
        } else {
            $cartQuery->where('sessionid', $sessionid);
        }
        $cartItems = $cartQuery->get();
        if ($cartItems->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Your cart is empty.'], 400);
        }

        /* ── local pickup check ── */
        if ($request->input('delivery_method') === 'pickup') {
            Session::put('shipping_amount', 0);
            return response()->json([
                'success'       => true,
                'free_shipping' => true,
                'is_pickup'     => true,
                'message'       => 'Store pickup selected (Free shipping)',
            ]);
        }

        /* ── free-shipping threshold ── */
        $cartTotal = $this->getCartSubTotal();
        if ($freeThreshold > 0 && $cartTotal >= $freeThreshold) {
            Session::put('shipping_amount', 0);
            return response()->json([
                'success'       => true,
                'free_shipping' => true,
                'message'       => 'Free shipping on orders over $' . number_format($freeThreshold, 0) . '!',
            ]);
        }

        /* ── resolve shipping address ── */
        try {
            $shippingAddress = $this->getShippingAddressFromRequest($request);
        } catch (\Exception $e) {
            Log::warning('getShippingRates: address resolution failed – ' . $e->getMessage());
            return $this->fallbackShippingResponse($fallbackRate);
        }

        // Require at minimum a country and postal code
        if (empty($shippingAddress['country']) || empty($shippingAddress['zipcode'])) {
            return $this->fallbackShippingResponse($fallbackRate, 'Enter a complete address to see exact shipping rates.');
        }

        /* ── ShipEngine not configured ── */
        $apiKey    = config('services.shipengine.api_key');
        $carrierIds = config('services.shipengine.carrier_ids', []);

        if (empty($apiKey) || empty($carrierIds)) {
            Log::info('getShippingRates: ShipEngine not fully configured – using fallback rate.');
            return $this->fallbackShippingResponse($fallbackRate);
        }

        /* ── call ShipEngine ── */
        try {
            Session::forget('shipping_amount');

            $destinationCountry = $shippingAddress['country'] ?: 'CA';
            $fromAddress        = $this->shippingService->getShippingOriginAddress($destinationCountry);

            $packages     = $this->shippingService->createPackagesFromCart($cartItems->toArray());
            $shipmentData = $this->shippingService->createShipmentData(
                $fromAddress,
                $this->shippingService->formatAddress((object) $shippingAddress),
                $packages
            );

            $apiResponse  = $this->shippingService->getShippingRates($shipmentData);
            // Use only valid (not error/invalid) rates
            $rateResponse = $apiResponse['rate_response']['rates'] ?? [];
            // Filter out rates that don't have a shipping_amount
            $validRates = array_values(array_filter($rateResponse, function ($r) {
                return isset($r['shipping_amount']['amount']) && !isset($r['error_code']);
            }));

            if (empty($validRates)) {
                Log::info('getShippingRates: ShipEngine returned 0 valid rates – using fallback.', [
                    'address'      => $shippingAddress,
                    'raw_count'    => count($rateResponse),
                    'invalid_rates'=> $apiResponse['rate_response']['invalid_rates'] ?? [],
                ]);
                return $this->fallbackShippingResponse($fallbackRate, 'Standard shipping rate applied.');
            }

            // Sort by price ascending
            usort($validRates, fn($a, $b) => $a['shipping_amount']['amount'] <=> $b['shipping_amount']['amount']);

            // Cache rates for server-side validation at order submission
            $cacheKey = 'shipping_rates_' . md5(json_encode($shippingAddress) . $sessionid);
            Cache::put($cacheKey, [
                'success'        => true,
                'rates'          => $validRates,
                'address'        => $shippingAddress,
                'calculated_at'  => now()->toISOString(),
            ], 36000);
            Session::put('shipping_rates_cache_key', $cacheKey);

            return response()->json(['success' => true, 'rates' => $validRates]);

        } catch (\Exception $e) {
            Log::error('getShippingRates: ShipEngine exception – ' . $e->getMessage(), [
                'address' => $shippingAddress ?? [],
            ]);
            return $this->fallbackShippingResponse($fallbackRate, 'Standard shipping rate applied.');
        }
    }

    /** Return a standardised fallback-rate JSON response. */
    private function fallbackShippingResponse(float $rate, string $message = 'Standard shipping rate applied.'): \Illuminate\Http\JsonResponse
    {
        Session::put('shipping_amount', $rate);
        return response()->json([
            'success'       => true,
            'fallback_rate' => $rate,
            'message'       => $message,
        ]);
    }

    /**
     * Get shipping address from request
     */
    private function getShippingAddressFromRequest(Request $request)
    {
        $user = Auth::user();

        // Check if using saved shipping address
        if ($user && $request->shipping_address_id) {
            $address = Address::find($request->shipping_address_id);
            if ($address) {
                return [
                    'firstname'   => $address->firstname,
                    'lastname'    => $address->lastname,
                    'address1'   => $address->address1,
                    'address2'   => $address->address2,
                    'city'        => $address->city,
                    'zipcode'     => $address->zipcode,
                    'country_id'  => $address->country_id,
                    'province_id' => $address->province_id,
                    'country'     => $this->getCountryCode($address),
                    'state'       => $this->getStateCode($address),
                ];
            }
        }

        // Check if same as billing
        if ($request->same_as_billing) {
            if ($user && $request->billing_address_id) {
                $address = Address::find($request->billing_address_id);
                if ($address) {
                    return [
                        'firstname'   => $address->firstname,
                        'lastname'    => $address->lastname,
                        'address1'   => $address->address1,
                        'address2'   => $address->address2,
                        'city'        => $address->city,
                        'zipcode'     => $address->zipcode,
                        'country_id'  => $address->country_id,
                        'province_id' => $address->province_id,
                        'country'     => $this->getCountryCode($address),
                        'state'       => $this->getStateCode($address),
                    ];
                }
            }
            // same_as_billing with no saved address: JS copies billing form values
            // into s* fields before sending the AJAX request, so we read s* fields here.
            // Fall through to the s* fields block below.
        }

        // Use shipping form fields
        $tmpAddr = (object)[
            'country_id'  => $request->scountry_id,
            'province_id' => $request->sprovince_id,
        ];
        return [
            'firstname'   => $request->sfirstname ?? '',
            'lastname'    => $request->slastname  ?? '',
            'address1'   => $request->sstreetaddress1,
            'address2'   => $request->sstreetaddress2,
            'city'        => $request->scity,
            'zipcode'     => $request->spostcode,
            'country_id'  => $request->scountry_id,
            'province_id' => $request->sprovince_id,
            'country'     => $this->getCountryCodeFromId($request->scountry_id),
            'state'       => $this->getStateCode($tmpAddr),
        ];
    }

    /**
     * Get country code from country ID
     *
     * @param int $countryId
     * @return string
     */
    private function getCountryCodeFromId($countryId)
    {
        $country = Country::find($countryId);
        return $country ? $country->iso_code : 'CA';
    }

    /**
     * Get cart subtotal without instantiating CartController
     */
    /**
     * @param Collection|null $hydratedCartItems Lines from getCartItems() (with line_subtotal_usd). Omit to load cart.
     */
    private function getCartSubTotal(?Collection $hydratedCartItems = null): float
    {
        $items = $hydratedCartItems ?? $this->getCartItems();
        $subtotalamount = 0.0;
        foreach ($items as $item) {
            $subtotalamount += (float) ($item->line_subtotal_usd ?? 0);
        }

        return $subtotalamount;
    }

    /**
     * Calculate shipping amount securely on the server side.
     *
     * Priority:
     *  1. User-selected ShipEngine rate (from cache)
     *  2. Session-stored fallback amount (set when fallback was returned)
     *  3. Configured fallback rate
     */
    private function calculateShippingAmount($shipping): float
    {
        if (request()->input('delivery_method') === 'pickup') {
            return 0.0;
        }

        $fallbackRate = getSetting('shipping_fallback_rate', 'float', 15.0);

        $selectedRateId = request()->input('shipping_rate');

        if ($selectedRateId && $selectedRateId !== '0') {
            $actualRateId = str_replace('rate_', '', $selectedRateId);

            $cacheKey = Session::get('shipping_rates_cache_key');
            if (!$cacheKey) {
                $addr     = $this->getShippingAddressFromRequest(request());
                $cacheKey = 'shipping_rates_' . md5(json_encode($addr) . Session::getId());
            }

            $cached = Cache::get($cacheKey);
            if ($cached && isset($cached['rates'])) {
                foreach ($cached['rates'] as $rate) {
                    if (($rate['rate_id'] ?? '') === $actualRateId) {
                        return (float) $rate['shipping_amount']['amount'];
                    }
                }
            }
        }

        // If a fallback amount was stored in session (by fallbackShippingResponse), use it
        if (Session::has('shipping_amount')) {
            return (float) Session::get('shipping_amount');
        }

        return $fallbackRate;
    }

    /**
     * Validate and calculate final order amounts securely
     *
     * @param float $subtotal
     * @param object $billing
     * @param object $shipping
     * @param array $coupon
     * @return array
     */
    private function validateAndCalculateAmounts($subtotal, $billing, $shipping, $coupon)
    {
        // Recalculate subtotal from cart to ensure accuracy
        $serverSubtotal = $this->getCartSubTotal();

        // Validate subtotal matches server calculation
        if (abs($subtotal - $serverSubtotal) > 0.01) {
            throw new \Exception('Cart subtotal validation failed');
        }

        $totalAfterDiscount = $serverSubtotal;
        $discountAmount = 0;

        if (!empty($coupon)) {
            $couponModel = Coupon::where('coupon_name', $coupon['coupon_name'])
                ->where('status', 1)
                ->first();

            if (!$couponModel) {
                throw new \Exception('Invalid coupon');
            }

            // Use discount amount from session since we're using session-based amounts
            $discountAmount = $coupon['discount_amount'];
            $totalAfterDiscount = $serverSubtotal - $discountAmount;
        }

        // Calculate tax securely on server side
        $taxAmount = $this->calculateTaxAmount($totalAfterDiscount, $billing);

        // Calculate shipping securely on server side
        $shippingAmount = $this->calculateShippingAmount($shipping);

        // Calculate final total using server-calculated values
        $finalTotal = $totalAfterDiscount + $taxAmount + $shippingAmount;

        return [
            'subtotal' => $serverSubtotal,
            'discount_amount' => $discountAmount,
            'tax_amount' => $taxAmount,
            'shipping_amount' => $shippingAmount,
            'total_amount' => $finalTotal,
        ];
    }

    /**
     * Calculate coupon discount securely
     *
     * @param float $subtotal
     * @param object $coupon
     * @return float
     */
    private function calculateCouponDiscount($subtotal, $coupon)
    {
        if ($coupon->coupon_type === 'percentage') {
            return $subtotal * ($coupon->coupon_discount / 100);
        } elseif ($coupon->coupon_type === 'fixed') {
            return min($coupon->coupon_discount, $subtotal);
        }

        return 0;
    }

    /**
     * Calculate tax amount using TaxJar service
     *
     * @param float $amount
     * @param object $billing
     * @return float
     */
    private function calculateTaxAmount($amount, $billing)
    {
        try {
            // Use the same TaxController that the checkout page uses
            $taxController = new \App\Http\Controllers\Frontend\TaxController($this->taxService);

            // Create a mock request similar to what the frontend sends
            $request = new \Illuminate\Http\Request([
                '_token' => csrf_token(),
                'amount' => $amount,
                'shipping' => 0, // Shipping is handled separately
                'to_country' => $this->getCountryCode($billing),
                'to_zip' => $billing->zipcode ?? '',
                'to_state' => $this->getStateCode($billing),
                'to_city' => $billing->city ?? '',
                'to_street' => ($billing->address1 ?? '') . ' ' . ($billing->address2 ?? ''),
            ]);

            // Use address_id if available
            if (isset($billing->id)) {
                $request->merge(['address_id' => $billing->id]);
            }

            $response = $taxController->calculateTax(CalculateTaxRequest::fromHttpRequest($request));
            $responseData = json_decode($response->getContent(), true);
            $taxAmount = $responseData['tax_amount'] ?? 0;

            // Use fallback tax if API returns zero or fails
            if ($taxAmount == 0) {
                $fallbackRate = getSetting('tax_fallback_rate', 'float', 0.13);
                if ($fallbackRate > 0) {
                    $taxAmount = round($amount * $fallbackRate, 2);
                }
            }

            return $taxAmount;

        } catch (\Exception $e) {
            // Use fallback tax when API fails
            $fallbackRate = getSetting('tax_fallback_rate', 'float', 0.13);
            if ($fallbackRate > 0) {
                return round($amount * $fallbackRate, 2);
            }
            return 0;
        }
    }

    /**
     * Check if coupon availability with locking to prevent race conditions
     *
     * @param string $couponName
     * @return bool
     */
    private function checkCouponAvailabilityWithLock($couponName)
    {
        return DB::transaction(function () use ($couponName) {
            $coupon = Coupon::where('coupon_name', $couponName)
                ->lockForUpdate()
                ->first();

            if (!$coupon || $coupon->status != 1) {
                return false;
            }

            // Check if coupon is still valid
            if ($coupon->start_date && now()->lt($coupon->start_date)) {
                return false;
            }

            if ($coupon->coupon_validity && now()->gt($coupon->coupon_validity)) {
                return false;
            }

            // Check usage limit
            if ($coupon->coupon_limit && $coupon->coupon_used >= $coupon->coupon_limit) {
                return false;
            }

            return true;
        });
    }

    private function getCartItems()
    {
        $sessionid = Session::getId();
        $query = Cart::with('product');
        if (Auth::check()) {
            $query->where(function ($q) use ($sessionid) {
                $q->where('sessionid', $sessionid)->orWhere('userid', Auth::id());
            });
        } else {
            $query->where('sessionid', $sessionid);
        }
        $cartitems = $query->get();

        ProductLinePricingService::hydrateAndAttachLinePricing($cartitems, Auth::guest());

        return $cartitems;
    }
    public function checkoutdetail(Request $request)
    {
        $reconcileMsgs = $this->inventoryService->reconcileCartForAvailability(Session::getId());
        if (!empty($reconcileMsgs)) {
            Session::flash('stock_warning', implode(' ', $reconcileMsgs));
        }

        $cartitems = $this->getCartItems();

        if ($cartitems->count() === 0) {
            return redirect()->route('cart')->with('alerterror', 'Empty Shopping cart');
        }

        $customerdata = Auth::user();
        $cartSubTotal = $this->getCartSubTotal($cartitems);

        // Build cart totals with coupon handling
        if (Session::has('coupon')) {
            $coupon = Session::get('coupon');
            $carttotals = [
                'subtotal'        => $cartSubTotal,
                'coupon_name'     => $coupon['coupon_name'],
                'coupon_discount' => $coupon['coupon_discount'],
                'discount_amount' => $coupon['discount_amount'],
                'total_amount'    => $coupon['total_amount'],  // subtotal after coupon
            ];
        } else {
            $carttotals = [
                'subtotal'        => $cartSubTotal,
                'discount_amount' => 0,
                'total_amount'    => $cartSubTotal,
            ];
        }

        // Tax is calculated dynamically by JS; only pre-calculate if user has a default
        // billing address (so the display is not blank on load for returning users).
        $taxAmount  = 0;
        $taxAddress = null;

        if ($customerdata) {
            if ($request->billing_address_id) {
                $taxAddress = $customerdata->addresses()->find($request->billing_address_id);
            } else {
                // Use default billing address only if it exists
                $taxAddress = $customerdata->addresses()
                    ->where('address_type', 'billing')
                    ->where('is_default', 1)
                    ->first();
            }
        }

        if ($taxAddress) {
            try {
                $taxAmount = $this->calculateTaxAmount($carttotals['total_amount'], $taxAddress);
            } catch (\Exception $e) {
                $taxAmount = 0;
            }
        }
        $carttotals['tax_amount']      = $taxAmount;
        $carttotals['total_with_tax']  = $carttotals['total_amount'] + $taxAmount;

        // Prepare user data
        $payment_methods = [];
        $addresses = collect();
        $billingAddresses = collect();
        $default_address = null;
        $billingAddr = null;
        $shippingAddr = null;

        if ($customerdata) {
            // Payment settings - use direct query since relationship not defined
            $payment_methods = PaymentSetting::where('user_id', $customerdata->id)
                ->orderBy('set_default', 'DESC')
                ->get()
                ->toArray();

            // Use Eloquent relationships for addresses
            $addresses = $customerdata->addresses()
                ->orderBy('is_default', 'DESC')
                ->get();

            $billingAddresses = $customerdata->addresses()
                ->where('address_type', 'billing')
                ->orderBy('is_default', 'DESC')
                ->get();

            $default_address = $customerdata->addresses()
                ->where('is_default', 1)
                ->first();

            $billingAddr = $customerdata->addresses()
                ->where('address_type', 'billing')
                ->first();

            $shippingAddr = $customerdata->addresses()
                ->where('address_type', 'shipping')
                ->first();
        }

        $countries = Country::active()->orderBy('title')->get();
        $pickupOutlets = \App\Models\PickupOutlet::active()->orderBy('is_default', 'DESC')->orderBy('name')->get();

        return view('frontend.checkout', compact('cartitems', 'carttotals', 'customerdata', 'payment_methods', 'addresses', 'billingAddresses', 'default_address', 'billingAddr', 'shippingAddr', 'countries', 'pickupOutlets'));
    }

    public function getCheckoutSingleAddress(Request $request)
    {
        return Address::find($request->id);
    }

    public function getCheckoutShippingAddress(Request $request)
    {
        return Address::where('user_id', $request->id)->first();
    }
    public function getCheckoutSingle(Request $request)
    {
        return PaymentSetting::select('*')->where('id', $request->id)->first();
    }
    public function checkoutStore(CheckoutRequest $request)
    {
        $reconcileMsgs = $this->inventoryService->reconcileCartForAvailability(Session::getId());
        if (!empty($reconcileMsgs)) {
            Session::flash('stock_warning', implode(' ', $reconcileMsgs));
        }

        try {
            return DB::transaction(function () use ($request) {

                /* ------------------------------
                | Validate cart
                ------------------------------*/
                $cartItems = $this->getCartItems();
                if (empty($cartItems) || count($cartItems) === 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Your cart is empty. Please add items before checkout.',
                    ]);
                }

                $subtotal = $this->getCartSubTotal($cartItems);
                if ($subtotal <= 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid cart total. Please check your cart items.',
                    ]);
                }

                /* ------------------------------
                | Validate stock availability
                ------------------------------*/
                $stockErrors = $this->inventoryService->validateCartStock(collect($cartItems));
                if (!empty($stockErrors)) {
                    return response()->json([
                        'success' => false,
                        'message' => implode(' ', $stockErrors),
                    ]);
                }

                $coupon      = Session::get('coupon', []);
                $finalAmount = !empty($coupon) ? $coupon['total_amount'] : $subtotal;

                if ($finalAmount <= 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Order amount cannot be zero.',
                    ]);
                }

                /* ------------------------------
                | Base data
                ------------------------------*/
                $user   = Auth::user();
                $userid = $user ? $user->id : null;

                /* ------------------------------
                | Billing address
                ------------------------------*/
                if ($userid && $request->billing_address_id) {
                    $billing = Address::find($request->billing_address_id);
                } else {
                    $billing = (object) [
                        'firstname'   => $request->bfirstname,
                        'lastname'    => $request->blastname,
                        'address1'    => $request->bstreetaddress1,
                        'address2'    => $request->bstreetaddress2,
                        'city'        => $request->bcity,
                        'zipcode'     => $request->bpostcode,
                        'country_id'  => $request->bcountry_id,
                        'province_id' => $request->bprovince_id,
                    ];
                }

                /* ------------------------------
                | Shipping address
                ------------------------------*/
                if ($request->same_as_billing) {
                    $shipping = $billing;
                } elseif ($userid && $request->shipping_address_id) {
                    $shipping = Address::find($request->shipping_address_id);
                    if ($shipping && !$shipping->firstname) {
                        $shipping->firstname = $billing->firstname;
                        $shipping->lastname  = $billing->lastname;
                    }
                } else {
                    $shipping = (object) [
                        'firstname'   => '',
                        'lastname'    => '',
                        'address1'    => $request->sstreetaddress1,
                        'address2'    => $request->sstreetaddress2,
                        'city'        => $request->scity,
                        'zipcode'     => $request->spostcode,
                        'country_id'  => $request->scountry_id,
                        'province_id' => $request->sprovince_id,
                    ];
                }

                /* ------------------------------
                | Server-side amount validation
                ------------------------------*/
                $validatedAmounts = $this->validateAndCalculateAmounts($subtotal, $billing, $shipping, $coupon);

                if (!empty($coupon)) {
                    if (!$this->checkCouponAvailabilityWithLock($coupon['coupon_name'])) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Coupon is no longer available or has exceeded its usage limit.',
                        ], 400);
                    }
                }

                /* ------------------------------
                | Purchase document
                ------------------------------*/
                $purchasedoc = null;
                if ($request->hasFile('purchasedoc')) {
                    $purchasedoc = 'ci' . uniqid() . '.' . $request->purchasedoc->getClientOriginalExtension();
                    $request->purchasedoc->storeAs('uploads/orders', $purchasedoc, config('filesystems.default', 'public'));
                }

                /* ------------------------------
                | Order number
                ------------------------------*/
                $nextId  = (Order::max('id') ?? 0) + 1;
                $orderno = '#1' . str_pad($nextId, 8, '0', STR_PAD_LEFT);

                /* ------------------------------
                | Persist addresses (new form submissions)
                ------------------------------*/
                if ($userid && !$request->billing_address_id && !empty($billing->address1)) {
                    Address::where('user_id', $userid)->where('address_type', 'billing')
                        ->update(['is_default' => 0]);

                    Address::create([
                        'user_id'      => $userid,
                        'firstname'    => $billing->firstname,
                        'lastname'     => $billing->lastname,
                        'address1'     => $billing->address1,
                        'address2'     => $billing->address2,
                        'city'         => $billing->city,
                        'zipcode'      => $billing->zipcode,
                        'country_id'   => $billing->country_id,
                        'province_id'  => $billing->province_id,
                        'address_type' => 'billing',
                        'is_default'   => 1,
                    ]);
                }

                /* ------------------------------
                | Delivery method & Pickup details
                ------------------------------*/
                $deliveryMethod = $request->input('delivery_method', 'shipping');
                $pickupOutletId = $deliveryMethod === 'pickup' ? (int)$request->input('pickup_outlet_id') : null;
                $pickupOutlet   = $pickupOutletId ? \App\Models\PickupOutlet::find($pickupOutletId) : null;

                if ($userid && $deliveryMethod !== 'pickup' && !$request->same_as_billing && !$request->shipping_address_id && !empty($shipping->address1)) {
                    Address::where('user_id', $userid)->where('address_type', 'shipping')
                        ->update(['is_default' => 0]);

                    Address::create([
                        'user_id'      => $userid,
                        'firstname'    => $shipping->firstname ?? '',
                        'lastname'     => $shipping->lastname ?? '',
                        'address1'     => $shipping->address1,
                        'address2'     => $shipping->address2,
                        'city'         => $shipping->city,
                        'zipcode'      => $shipping->zipcode,
                        'country_id'   => $shipping->country_id ?? $shipping->country,
                        'province_id'  => $shipping->province_id,
                        'address_type' => 'shipping',
                        'is_default'   => 1,
                    ]);
                }

                /* ------------------------------
                | Resolve country names & Delivery info
                ------------------------------*/
                $bcountry_name = '';
                $scountry_name = '';

                if ($billing->country_id) {
                    $country       = Country::find($billing->country_id);
                    $bcountry_name = $country ? $country->title : $billing->country_id;
                }

                if (isset($shipping->country_id) && $shipping->country_id) {
                    $country       = Country::find($shipping->country_id);
                    $scountry_name = $country ? $country->title : $shipping->country_id;
                } elseif (isset($shipping->country) && $shipping->country) {
                    if (is_numeric($shipping->country)) {
                        $country       = Country::find($shipping->country);
                        $scountry_name = $country ? $country->title : $shipping->country;
                    } else {
                        $scountry_name = $shipping->country;
                    }
                }

                if ($deliveryMethod === 'pickup' && $pickupOutlet) {
                    $sfirstname          = 'Store Pickup';
                    $slastname           = $pickupOutlet->name;
                    $sstreetaddress1     = $pickupOutlet->address;
                    $sstreetaddress2     = '';
                    $scity               = $pickupOutlet->city;
                    $spostcode           = $pickupOutlet->postcode ?? '';
                    $scountry_name       = $pickupOutlet->country ?? 'CA';
                    $ship_via            = 'Store Pickup - ' . $pickupOutlet->name;
                    $finalShippingAmount = 0.0;
                    $shippingDetailsJson = json_encode([
                        'type'             => 'pickup',
                        'delivery_method'  => 'pickup',
                        'outlet_id'        => $pickupOutlet->id,
                        'pickup_outlet_id' => $pickupOutlet->id,
                        'outlet_name'      => $pickupOutlet->name,
                        'outlet_address'   => $pickupOutlet->full_address,
                        'phone'            => $pickupOutlet->phone,
                        'operating_hours'  => $pickupOutlet->operating_hours,
                        'instructions'     => $pickupOutlet->instructions,
                        'amount'           => 0,
                    ]);
                } else {
                    $sfirstname          = $shipping->firstname ?? '';
                    $slastname           = $shipping->lastname ?? '';
                    $sstreetaddress1     = $shipping->address1 ?? '';
                    $sstreetaddress2     = $shipping->address2 ?? '';
                    $scity               = $shipping->city ?? '';
                    $spostcode           = $shipping->zipcode ?? '';
                    $ship_via            = null;
                    $finalShippingAmount = $validatedAmounts['shipping_amount'];
                    $shippingDetailsJson = json_encode($this->getSelectedShippingDetails());
                }

                /* ------------------------------
                | Contact info
                ------------------------------*/
                $phoneno = $user->phoneno ?? $request->phoneno ?? '';
                $email   = $request->email ?? $user->email ?? '';

                /* ------------------------------
                | Create PENDING order (no payment yet)
                ------------------------------*/
                $orderId = Order::insertGetId([
                    'user_id'          => $userid,
                    'orderno'          => $orderno,
                    'payment_id'       => null,
                    'payment_type'     => $request->payment_type,
                    'phone'            => $phoneno,
                    'email'            => $email,
                    'companyname'      => $request->companyname,
                    'ordernotes'       => $request->ordernotes,

                    'delivery_method'  => $deliveryMethod,
                    'pickup_outlet_id' => $pickupOutletId,
                    'ship_via'         => $ship_via,

                    'bfirstname'       => $billing->firstname,
                    'blastname'        => $billing->lastname,
                    'bstreetaddress1'  => $billing->address1,
                    'bstreetaddress2'  => $billing->address2,
                    'bcity'            => $billing->city,
                    'bpostcode'        => $billing->zipcode,
                    'bcountry'         => $bcountry_name,

                    'sfirstname'       => $sfirstname,
                    'slastname'        => $slastname,
                    'sstreetaddress1'  => $sstreetaddress1,
                    'sstreetaddress2'  => $sstreetaddress2,
                    'scity'            => $scity,
                    'spostcode'        => $spostcode,
                    'scountry'         => $scountry_name,

                    'purchaseno'       => $request->purchaseno,
                    'purchasedoc'      => $purchasedoc,

                    'couponcode'       => $coupon['coupon_name'] ?? null,
                    'discountamount'   => $validatedAmounts['discount_amount'],

                    'currency'         => 'USD',
                    'subtotal'         => $validatedAmounts['subtotal'],
                    'tax'              => $validatedAmounts['tax_amount'],
                    'shipping'         => $finalShippingAmount,
                    'totalamount'      => $validatedAmounts['total_amount'],

                    'shipping_details' => $shippingDetailsJson,

                    'invoice_no'       => 'CC' . mt_rand(10000000, 99999999),
                    'order_date'       => now()->format('d F Y'),
                    'order_month'      => now()->format('F'),
                    'order_year'       => now()->format('Y'),
                    // Checkout always posts payment_type=ONLINE here; user chooses card vs PO on the payment step.
                    // Pre-pay status stays pending until PaymentService/Webhook (card) or processPurchaseOrder (PO).
                    'status'           => $request->payment_type === 'ONLINE'
                        ? 'pending'
                        : resolveOrderStatusFromSetting('default_offline_order_status', 'pending'),
                    'created_at'       => now(),
                ]);

                /* ------------------------------
                | Order items
                ------------------------------*/
                $orderItemsData = [];
                foreach ($cartItems as $item) {
                    $pct = (float) ($item->qty_discount_percent_applied ?? 0);
                    OrderItem::create([
                        'order_id'    => $orderId,
                        'product_id'  => $item->productid,
                        'productname' => $item->product->productname,
                        'optionname'  => $item->optionname,
                        'qty'         => $item->qty,
                        'price'       => $item->unit_price_effective,
                        'qty_discount_percent' => $pct > 0 ? $pct : null,
                        'unit_price_before_qty_discount' => $pct > 0 ? $item->unit_price_before_qty_discount : null,
                        'accessories_json' => ProductAccessoryService::buildOrderSnapshot(
                            (int) $item->productid,
                            $item->accessories_json
                        ),
                    ]);
                    $orderItemsData[] = $item;
                }

                /* ------------------------------
                | Deduct stock for confirmed orders (non-ONLINE payment)
                | ONLINE orders: stock deducted in PaymentController after payment succeeds
                ------------------------------*/
                if ($request->payment_type !== 'ONLINE') {
                    try {
                        $this->inventoryService->decrementOrderStock(
                            collect($orderItemsData)->map(fn($i) => (object)[
                                'product_id' => $i->productid,
                                'qty'        => $i->qty,
                            ])
                        );
                    } catch (InsufficientStockException $e) {
                        return response()->json([
                            'success' => false,
                            'message' => $e->getMessage(),
                        ]);
                    }
                }

                /* ------------------------------
                | Coupon cleanup
                ------------------------------*/
                if (!empty($coupon['coupon_name'])) {
                    $this->incrementCouponCounters($coupon['coupon_name']);
                }

                Session::forget('coupon');
                Cache::forget('shipping_rates_' . md5(json_encode([]) . Session::getId()));
                Session::forget('tax_amount');

                /* ------------------------------
                | For non-ONLINE orders: clear cart + send emails + redirect to success
                | For ONLINE orders: keep cart intact until payment is confirmed
                ------------------------------*/
                if ($request->payment_type !== 'ONLINE') {
                    // Cart is safe to clear now — order is fully confirmed without payment step
                    Cart::where('sessionid', Session::getId())->delete();

                    try {
                        $order      = Order::find($orderId);
                        $orderItems = OrderItem::where('order_id', $orderId)->get();
                        SendOrderEmailJob::dispatch($order, $orderItems, null, 0);
                        SendOrderEmailJob::dispatch($order, $orderItems, null, 1);
                    } catch (\Exception $e) {
                        \Log::error('Order email failed: ' . $e->getMessage());
                    }

                    session()->flash('order_id', $orderId);

                    return response()->json([
                        'success'  => true,
                        'order_id' => $orderId,
                        'message'  => 'Your order has been placed successfully.',
                        'redirect' => route('order.success'),
                    ]);
                }

                // ONLINE: cart stays intact until Stripe payment is confirmed.
                // PaymentController::confirm() and processPurchaseOrder() clear it on success.
                return response()->json([
                    'success'  => true,
                    'order_id' => $orderId,
                    'message'  => 'Redirecting to payment...',
                    'redirect' => route('checkout.payment', $orderId),
                ]);
            });

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Order failed: ' . $e->getMessage(),
            ], 500);
        }
    }


    public function orderemail($orderid)
    {
        $order = DB::table('orders')->Where('id', '=', $orderid)->first();
        $orderitems = array();
        if ($order) {
            $orderids = array();
            $orderitems = DB::table('order_items')
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->Where('order_items.order_id', $orderid)
                ->select('products.id', 'products.slug', 'products.productname', 'products.productimage', 'order_items.*')
                ->get();

        }
        $orderpaymentdetail = array();
        if ($order->payment_id != NULL) {
            $orderpaymentdetail = OrderPayment::find($order->payment_id);
        }
        try {
            $details = [
                'order' => $order,
                'orderitems' => $orderitems,
                'orderpaymentdetail' => $orderpaymentdetail,
                'sendtocustomer' => 0,
            ];
            Mail::to(env('ADMIN_EMAIL'))->send(new \App\Mail\OrderMail($details));
            $details = [
                'order' => $order,
                'orderitems' => $orderitems,
                'orderpaymentdetail' => $orderpaymentdetail,
                'sendtocustomer' => 1,
            ];
            Mail::to($order->email)->send(new \App\Mail\OrderMail($details));

        } catch (\Exception $ex) {
            // Debug via $ex->getMessage();
            info($ex->getMessage());
            // return redirect()->route('requestquotelist')->with($messagetype, $message);
        }
    }

    public function orderSuccess()
    {
        $orderId = session('order_id');

        if (!$orderId) {
            return view('frontend.pages.thankyou');
        }

        $order = Order::where('id', $orderId)
            ->where('user_id', Auth::id())
            ->first();

        return $order
            ? view('frontend.order-success', compact('order'))
            : view('frontend.pages.thankyou');
    }

    public function incrementCouponCounters($couponName)
    {
        if ($couponName) {
            $coupon = Coupon::where('coupon_name', $couponName)->first();
            if ($coupon) {
                $coupon->incrementLimitUsed();
            }
        }
    }

    /**
     * Get country code for TaxJar
     */
    private function getCountryCode($address)
    {
        if (isset($address->country_id)) {
            $country = Country::find($address->country_id);
            return $country ? $country->iso_code : 'US';
        }

        if (isset($address->bcountry)) {
            // Handle country name or ID
            if (is_numeric($address->bcountry)) {
                $country = Country::find($address->bcountry);
                return $country ? $country->iso_code : 'US';
            }
            // Try to find by name
            $country = Country::where('title', $address->bcountry)->first();
            return $country ? $country->iso_code : 'US';
        }

        return 'US'; // Default
    }


    /**
     * Get province/state ISO code (e.g. "ON", "NY") for TaxJar and ShipEngine.
     * Strips the country prefix from iso_code when present (e.g. "US-CA" → "CA").
     */
    private function getStateCode($address)
    {
        $provinceId = $address->province_id ?? null;
        if (!$provinceId) return '';

        $province = \App\Models\Province::find($provinceId);
        if (!$province) return '';

        $isoCode = $province->iso_code ?: $province->title;

        // Strip "XX-" country prefix so APIs receive just the state code (e.g. "CA", "ON")
        if (strpos($isoCode, '-') !== false) {
            return substr($isoCode, strpos($isoCode, '-') + 1);
        }

        return $isoCode;
    }

    /**
     * Get selected shipping details as JSON from cached API response
     */
    private function getSelectedShippingDetails()
    {
        $selectedRateId = request()->input('shipping_rate');
        if ($selectedRateId) {
            $actualRateId = str_replace('rate_', '', $selectedRateId);
            $sessionid = Session::getId();

            // Try to use the cache key that was stored in session during rate calculation
            $cacheKey = Session::get('shipping_rates_cache_key');

            if (!$cacheKey) {
                // Fallback: reconstruct cache key from current shipping address
                $shipping = $this->getShippingAddressFromRequest(request());
                $cacheKey = 'shipping_rates_' . md5(json_encode($shipping) . $sessionid);
            }


            // Try to get from cache
            $shippingApiResponse = Cache::get($cacheKey);


            if ($shippingApiResponse && isset($shippingApiResponse['rates'])) {
                foreach ($shippingApiResponse['rates'] as $rate) {
                    if ($rate['rate_id'] === $actualRateId) {
                        $shippingDetails = [
                            'service_name' => $rate['service_type']['name'] ?? $rate['service_type'] ?? 'Standard Shipping',
                            'delivery_days' => $rate['delivery_days'] ?? null,
                            'amount' => $rate['shipping_amount']['amount'],
                            'carrier_name' => $rate['carrier_name'] ?? null,
                            'service_code' => $rate['service_code'] ?? null,
                            'shipping_carrier_id' => $rate['shipping_carrier_id'] ?? null,
                            'rate_id' => $actualRateId
                        ];


                        return $shippingDetails;
                    }
                }
            }

        }

        return null;
    }

    /**
     * Get place predictions using Google Places Autocomplete API
     */
    public function getPlacePredictions(Request $request)
    {
        try {
            $input = $request->input('input');

            if (empty($input)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Input is required'
                ], 400);
            }

            // Check if Google Places API is configured
            if (empty(config('services.google.geocode_api_key'))) {
                return response()->json([
                    'success' => false,
                    'message' => 'Google Places API not configured'
                ], 400);
            }

            // Get place predictions
            $predictionsData = $this->googlePlaceService->getPlacePredictions($input);

            if ($predictionsData['status'] !== 'OK' && $predictionsData['status'] !== 'ZERO_RESULTS') {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to get predictions: ' . ($predictionsData['error_message'] ?? 'Unknown error')
                ], 400);
            }

            $predictions = $predictionsData['predictions'] ?? [];

            return response()->json([
                'success' => true,
                'predictions' => $predictions
            ]);

        } catch (\Exception $e) {
            Log::error('Place predictions error', [
                'error_message' => $e->getMessage(),
                'input' => $request->input('input'),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to get place predictions: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get place details using Google Places Details API
     */
    public function getPlaceDetails(Request $request)
    {
        try {
            $placeId = $request->input('place_id');

            if (empty($placeId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Place ID is required'
                ], 400);
            }

            // Check if Google Places API is configured
            if (empty(config('services.google.geocode_api_key'))) {
                return response()->json([
                    'success' => false,
                    'message' => 'Google Places API not configured'
                ], 400);
            }

            // Get place details
            $placeData = $this->googlePlaceService->getPlaceDetails($placeId);

            if ($placeData['status'] !== 'OK') {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to get place details: ' . ($placeData['error_message'] ?? 'Unknown error')
                ], 500);
            }

            // Parse address components
            $components = $this->googlePlaceService->parsePlaceDetails($placeData);

            return response()->json([
                'success' => true,
                'data' => $components
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to get place details: ' . $e->getMessage()
            ], 500);
        }
    }
}
