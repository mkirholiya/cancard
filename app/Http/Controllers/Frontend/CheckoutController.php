<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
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
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Jobs\SendOrderEmailJob;
use App\Services\GooglePlaceService;
use App\Services\ShippingService;
use App\Services\TaxService;

class CheckoutController extends Controller
{
    protected $googlePlaceService;
    protected $shippingService;
    protected $taxService;

    public function __construct(GooglePlaceService $googlePlaceService, ShippingService $shippingService, TaxService $taxService = null)
    {
        $this->googlePlaceService = $googlePlaceService;
        $this->shippingService = $shippingService;
        $this->taxService = $taxService;
    }

    /**
     * Get shipping rates for the checkout
     */
    public function getShippingRates(Request $request)
    {
        try {
            // Clear previous shipping amount when recalculating
            Session::forget('shipping_amount');

            $sessionid = Session::getId();
            $cartItems = Cart::where('sessionid', $sessionid)->get();

            if ($cartItems->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No items in cart'
                ], 400);
            }

            $shippingAddress = $this->getShippingAddressFromRequest($request);

            // Get dynamic origin address based on destination country
            $destinationCountry = $shippingAddress['country'] ?? 'CA';
            $fromAddress = $this->shippingService->getShippingOriginAddress($destinationCountry);

            $packages = $this->shippingService->createPackagesFromCart($cartItems->toArray());
            $shipmentData = $this->shippingService->createShipmentData(
                $fromAddress,
                $this->shippingService->formatAddress((object) $shippingAddress),
                $packages
            );

            // Get rates from ShipEngine
            $rates = $this->shippingService->getShippingRates($shipmentData);
            $rateResponse = $rates['rate_response']['rates'] ?? [];

            // Store complete shipping API response in cache for 10 hours
            $cacheKey = 'shipping_rates_' . md5(json_encode($shippingAddress) . $sessionid);
            $shippingApiResponse = [
                'success' => true,
                'rates' => $rateResponse,
                'address' => $shippingAddress,
                'calculated_at' => now()->toISOString()
            ];
            Cache::put($cacheKey, $shippingApiResponse, 36000); // 10 hours = 36000 seconds

            // Store cache key in session for later retrieval during checkout
            Session::put('shipping_rates_cache_key', $cacheKey);

            return response()->json([
                'success' => true,
                'rates' => $rateResponse
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to calculate shipping rates: ' . $e->getMessage()
            ], 500);
        }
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
                    'firstname' => $address->firstname,
                    'lastname' => $address->lastname,
                    'address1' => $address->address1,
                    'address2' => $address->address2,
                    'city' => $address->city,
                    'zipcode' => $address->zipcode,
                    'country_id' => $address->country_id,
                    'province_id' => $address->province_id,
                    'country' => $this->getCountryCode($address), // Add country code
                ];
            }
        }

        // Check if same as billing
        if ($request->same_as_billing) {
            // Get billing address
            if ($user && $request->billing_address_id) {
                $address = Address::find($request->billing_address_id);
                if ($address) {
                    return [
                        'firstname' => $address->firstname,
                        'lastname' => $address->lastname,
                        'address1' => $address->address1,
                        'address2' => $address->address2,
                        'city' => $address->city,
                        'zipcode' => $address->zipcode,
                        'country_id' => $address->country_id,
                        'province_id' => $address->province_id,
                        'country' => $this->getCountryCode($address), // Add country code
                    ];
                }
            } else {
                return [
                    'firstname' => $request->bfirstname,
                    'lastname' => $request->blastname,
                    'address1' => $request->bstreetaddress1,
                    'address2' => $request->bstreetaddress2,
                    'city' => $request->bcity,
                    'zipcode' => $request->bpostcode,
                    'country_id' => $request->bcountry_id,
                    'province_id' => $request->bprovince_id,
                    'country' => $this->getCountryCodeFromId($request->bcountry_id), // Add country code
                ];
            }
        }

        // Use shipping form fields
        return [
            'firstname' => $request->sfirstname ?? '',
            'lastname' => $request->slastname ?? '',
            'address1' => $request->sstreetaddress1,
            'address2' => $request->sstreetaddress2,
            'city' => $request->scity,
            'zipcode' => $request->spostcode,
            'country_id' => $request->scountry_id,
            'province_id' => $request->sprovince_id,
            'country' => $this->getCountryCodeFromId($request->scountry_id), // Add country code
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
    private function getCartSubTotal()
    {
        $sessionid = Session::getId();
        $cartitems = Cart::with('product')->where('sessionid', $sessionid)->get();

        $subtotalamount = 0;
        foreach ($cartitems as $item) {
            if ($item->optionid != null || $item->optionid != '') {
                $itemoptiondetail = Productoptions::findorfail($item->optionid);
                if ($itemoptiondetail) {
                    $item->optionname = $itemoptiondetail->optionname;
                    // Add option price to base product price instead of replacing
                    $baseProduct = Product::find($item->productid);
                    $item->product->price = $baseProduct->price + $itemoptiondetail->price;
                    if ($itemoptiondetail->discountprice) {
                        $item->product->discountprice = $baseProduct->discountprice + $itemoptiondetail->discountprice;
                    } else {
                        $item->product->discountprice = $baseProduct->discountprice + $itemoptiondetail->price;
                    }
                }
            }
            // Use authenticated user pricing logic (checkout is only for logged-in users)
            $price = $item->product->discountprice ?: $item->product->price;
            $subtotalamount += $price * $item->qty;
        }
        return $subtotalamount;
    }

    /**
     * Calculate shipping amount securely on server side
     *
     * @param object $shipping
     * @return float
     */
    private function calculateShippingAmount($shipping)
    {
        // Get selected rate_id from form request (submitted with the form)
        $selectedRateId = request()->input('shipping_rate');

        if ($selectedRateId) {
            // Extract actual rate_id from HTML id (remove "rate_" prefix)
            $actualRateId = str_replace('rate_', '', $selectedRateId);

            // Try to use the cache key that was stored in session during rate calculation
            // This ensures we use the exact same cache key that was used to store the rates
            $cacheKey = Session::get('shipping_rates_cache_key');

            if (!$cacheKey) {
                // Fallback: reconstruct cache key if not in session
                $sessionid = Session::getId();
                $shippingAddressFromRequest = $this->getShippingAddressFromRequest(request());
                $cacheKey = 'shipping_rates_' . md5(json_encode($shippingAddressFromRequest) . $sessionid);
            }

            // Get complete shipping API response from cache
            $shippingApiResponse = Cache::get($cacheKey);

            if ($shippingApiResponse && isset($shippingApiResponse['rates'])) {
                // Find the selected rate in the cached API response
                foreach ($shippingApiResponse['rates'] as $rate) {
                    if ($rate['rate_id'] === $actualRateId) {
                        // Return the amount from the cached API response
                        return (float) $rate['shipping_amount']['amount'];
                    }
                }
            }
        }

        // Fallback to real-time calculation if no rate found in cache
        try {
            $sessionid = Session::getId();
            $cartItems = Cart::where('sessionid', $sessionid)->get();

            if ($cartItems->isEmpty()) {
                return 0;
            }

            // Get dynamic origin address based on destination country
            $destinationCountry = $shipping->country_id ?? 'CA';
            $fromAddress = $this->shippingService->getShippingOriginAddress($destinationCountry);

            $packages = $this->shippingService->createPackagesFromCart($cartItems->toArray());
            $shipmentData = $this->shippingService->createShipmentData(
                $fromAddress,
                $this->shippingService->formatAddress($shipping),
                $packages
            );

            // Get rates from ShipEngine
            $rates = $this->shippingService->getShippingRates($shipmentData);
            $rateResponse = $rates['rate_response']['rates'] ?? [];

            // Return the first (cheapest) rate or 0 if no rates available
            return !empty($rateResponse) ? $rateResponse[0]['shipping_amount']['amount'] : 0;

        } catch (\Exception $e) {
            // Return 0 shipping on failure to not block checkout
            return 0;
        }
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

            $response = $taxController->calculateTax($request);
            $responseData = json_decode($response->getContent(), true);
            $taxAmount = $responseData['tax_amount'] ?? 0;

            // Use fallback tax if API returns zero or fails
            if ($taxAmount == 0) {
                $fallbackRate = env('TAX_FALLBACK_RATE', 0.13);
                if ($fallbackRate > 0) {
                    $taxAmount = round($amount * $fallbackRate, 2);
                }
            }

            return $taxAmount;

        } catch (\Exception $e) {
            // Use fallback tax when API fails
            $fallbackRate = env('TAX_FALLBACK_RATE', 0.13);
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
        $cartitems = Cart::with('product')->where('sessionid', $sessionid)->get();

        foreach ($cartitems as $item) {
            $item->optionname = '';
            if ($item->optionid != null || $item->optionid != '') {
                $itemoptiondetail = Productoptions::findorfail($item->optionid);
                if ($itemoptiondetail) {
                    $item->optionname = $itemoptiondetail->optionname;
                    // Add option price to base product price instead of replacing
                    $baseProduct = Product::find($item->productid);
                    $item->product->price = $baseProduct->price + $itemoptiondetail->price;
                    if ($itemoptiondetail->discountprice) {
                        $item->product->discountprice = $baseProduct->discountprice + $itemoptiondetail->discountprice;
                    } else {
                        $item->product->discountprice = $baseProduct->discountprice + $itemoptiondetail->price;
                    }
                }
            }
        }
        return $cartitems;
    }
    public function checkoutdetail(Request $request)
    {
        $cartitems = $this->getCartItems();

        if ($cartitems->count() === 0) {
            return redirect()->route('cart')->with('alerterror', 'Empty Shopping cart');
        }

        $customerdata = Auth::user();
        $cartSubTotal = $this->getCartSubTotal();

        // Build cart totals with coupon handling
        if (Session::has('coupon')) {
            $coupon = Session::get('coupon');
            $carttotals = [
                'subtotal' => $cartSubTotal,
                'coupon_name' => $coupon['coupon_name'],
                'coupon_discount' => $coupon['coupon_discount'],
                'discount_amount' => $coupon['discount_amount'],
                'total_amount' => $coupon['total_amount'],
            ];
        } else {
            $carttotals = [
                'subtotal' => $cartSubTotal,
                'total_amount' => $cartSubTotal,
            ];
        }

        // Calculate tax for display (will be recalculated during order processing)
        $taxAmount = 0;
        $taxAddress = null;

        // Use billing_address_id from request if provided, otherwise use default address
        if ($customerdata && $request->billing_address_id) {
            $taxAddress = $customerdata->addresses()->find($request->billing_address_id);
        } elseif ($customerdata && $default_address = $customerdata->addresses()->where('is_default', 1)->first()) {
            $taxAddress = $default_address;
        }

        if ($taxAddress) {
            try {
                $taxAmount = $this->calculateTaxAmount($carttotals['total_amount'], $taxAddress);
            } catch (\Exception $e) {
                $taxAmount = 0;
            }
        }
        $carttotals['tax_amount'] = $taxAmount;
        $carttotals['total_with_tax'] = $carttotals['total_amount'] + $taxAmount;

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

        return view('frontend.checkout', compact('cartitems', 'carttotals', 'customerdata', 'payment_methods', 'addresses', 'billingAddresses', 'default_address', 'billingAddr', 'shippingAddr', 'countries'));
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
        try {
            return DB::transaction(function () use ($request) {

                /* ------------------------------
                | Validate shipping calculation
                ------------------------------*/

                // Check if shipping amount is present in session (allow zero or null)
                $shippingAmount = Session::get('shipping_amount', 0);

                /* ------------------------------
                | Validate cart and amounts
                ------------------------------*/

                // Check if cart has items
                $cartItems = $this->getCartItems();
                if (empty($cartItems) || count($cartItems) === 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Your cart is empty. Please add items before checkout.'
                    ]);
                }

                // Check cart subtotal
                $subtotal = $this->getCartSubTotal();
                if ($subtotal <= 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid cart total. Please check your cart items.'
                    ]);
                }

                // Calculate final amount with coupon
                $coupon = Session::get('coupon', []);
                $finalAmount = $subtotal;
                if (!empty($coupon)) {
                    $finalAmount = $coupon['total_amount'];
                }

                // Check final amount is not zero
                if ($finalAmount <= 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Order amount cannot be zero. Please check your cart and apply valid discounts.'
                    ]);
                }

                /* ------------------------------
                | Base data
                ------------------------------*/
                $user = Auth::user();
                $userid = $user ? $user->id : null;

                /* ------------------------------
                | SECURE: Validate amounts before processing
                ------------------------------*/

                // Get billing address for tax calculation
                if ($userid && $request->billing_address_id) {
                    $billing = Address::find($request->billing_address_id);
                } else {
                    $billing = (object) [
                        'firstname' => $request->bfirstname,
                        'lastname' => $request->blastname,
                        'address1' => $request->bstreetaddress1,
                        'address2' => $request->bstreetaddress2,
                        'city' => $request->bcity,
                        'zipcode' => $request->bpostcode,
                        'country_id' => $request->bcountry_id,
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
                    // Ensure firstname/lastname are set for display purposes
                    if ($shipping && !$shipping->firstname) {
                        $shipping->firstname = $billing->firstname;
                        $shipping->lastname = $billing->lastname;
                    }
                } else {
                    $shipping = (object) [
                        'firstname' => '',
                        'lastname' => '',
                        'address1' => $request->sstreetaddress1,
                        'address2' => $request->sstreetaddress2,
                        'city' => $request->scity,
                        'zipcode' => $request->spostcode,
                        'country_id' => $request->scountry_id,
                        'province_id' => $request->sprovince_id,
                    ];
                }

                // Validate and calculate all amounts securely
                $validatedAmounts = $this->validateAndCalculateAmounts($subtotal, $billing, $shipping, $coupon);

                // Check coupon availability with locking
                if (!empty($coupon)) {
                    if (!$this->checkCouponAvailabilityWithLock($coupon['coupon_name'])) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Coupon is no longer available or has exceeded usage limit'
                        ], 400);
                    }
                }

                /* ------------------------------
                | Purchase document
                ------------------------------*/
                $purchasedoc = null;
                if ($request->hasFile('purchasedoc')) {
                    $purchasedoc = 'ci' . uniqid() . '.' . $request->purchasedoc->getClientOriginalExtension();
                    $request->purchasedoc->storeAs('uploads/orders', $purchasedoc, 'public');
                }

                /* ------------------------------
                | Order number
                ------------------------------*/
                $nextId = (Order::max('id') ?? 0) + 1;
                $orderno = '#1' . str_pad($nextId, 8, '0', STR_PAD_LEFT);

                /* ------------------------------
                | Save addresses (form only)
                ------------------------------*/
                if ($userid && !$request->billing_address_id && $billing->address1) {
                    // Remove default from all billing addresses for this user
                    Address::where('user_id', $userid)
                        ->where('address_type', 'billing')
                        ->update(['is_default' => 0]);

                    // Create new billing address as default
                    Address::create([
                        'user_id' => $userid,
                        'firstname' => $billing->firstname,
                        'lastname' => $billing->lastname,
                        'address1' => $billing->address1,
                        'address2' => $billing->address2,
                        'city' => $billing->city,
                        'zipcode' => $billing->zipcode,
                        'country_id' => $billing->country_id,
                        'province_id' => $billing->province_id,
                        'address_type' => 'billing',
                        'is_default' => 1,
                    ]);
                }

                if (
                    $userid &&
                    !$request->same_as_billing &&
                    !$request->shipping_address_id &&
                    !empty($shipping->address1)
                ) {
                    // Remove default from all shipping addresses for this user
                    Address::where('user_id', $userid)
                        ->where('address_type', 'shipping')
                        ->update(['is_default' => 0]);

                    // Create new shipping address as default
                    Address::create([
                        'user_id' => $userid,
                        'firstname' => $shipping->firstname ?? '',
                        'lastname' => $shipping->lastname ?? '',
                        'address1' => $shipping->address1,
                        'address2' => $shipping->address2,
                        'city' => $shipping->city,
                        'zipcode' => $shipping->zipcode,
                        'country_id' => $shipping->country_id ?? $shipping->country,
                        'province_id' => $shipping->province_id,
                        'address_type' => 'shipping',
                        'is_default' => 1,
                    ]);
                }

                /* ------------------------------
                | Payment
                ------------------------------*/
                $paymentId = null;

                if ($request->payment_type === 'ONLINE' && $request->stripeToken) {
                    \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

                    try {
                        // SECURE: Use validated total amount instead of client-provided amount
                        $charge = \Stripe\Charge::create([
                            'amount' => $validatedAmounts['total_amount'] * 100,
                            'currency' => 'usd',
                            'source' => $request->stripeToken,
                            'description' => 'Order Payment - ' . $orderno,
                        ]);

                        $paymentId = OrderPayment::insertPaymentResponse(
                            $userid,
                            'SUCCESS',
                            $charge->getLastResponse()->json
                        );
                    } catch (\Exception $e) {
                        OrderPayment::insertPaymentResponse($userid, 'FAILED', $e->getMessage());
                        return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
                    }
                }

                /* ------------------------------
                | Contact info
                ------------------------------*/
                $phoneno = $user->phoneno ?? $request->phoneno ?? '';
                $email = $request->email ?? $user->email ?? '';

                /* ------------------------------
                | Resolve country names
                ------------------------------*/
                $bcountry_name = '';
                $scountry_name = '';

                if ($billing->country_id) {
                    $country = Country::find($billing->country_id);
                    $bcountry_name = $country ? $country->title : $billing->country_id;
                }

                // Handle shipping country - check for both country_id and country properties
                if (isset($shipping->country_id) && $shipping->country_id) {
                    $country = Country::find($shipping->country_id);
                    $scountry_name = $country ? $country->title : $shipping->country_id;
                } elseif (isset($shipping->country) && $shipping->country) {
                    if (is_numeric($shipping->country)) {
                        $country = Country::find($shipping->country);
                        $scountry_name = $country ? $country->title : $shipping->country;
                    } else {
                        $scountry_name = $shipping->country;
                    }
                }

                /* ------------------------------
                | Create order
                ------------------------------*/

                $orderId = Order::insertGetId([
                    'user_id' => $userid,
                    'orderno' => $orderno,
                    'payment_id' => $paymentId,
                    'phone' => $phoneno,
                    'email' => $email,
                    'companyname' => $request->companyname,
                    'ordernotes' => $request->ordernotes,

                    'bfirstname' => $billing->firstname,
                    'blastname' => $billing->lastname,
                    'bstreetaddress1' => $billing->address1,
                    'bstreetaddress2' => $billing->address2,
                    'bcity' => $billing->city,
                    'bpostcode' => $billing->zipcode,
                    'bcountry' => $bcountry_name,

                    'sstreetaddress1' => $shipping->address1,
                    'sstreetaddress2' => $shipping->address2,
                    'scity' => $shipping->city,
                    'spostcode' => $shipping->zipcode,
                    'scountry' => $scountry_name,

                    'payment_type' => $paymentId ? 'Online Paid' : $request->payment_type,
                    'purchaseno' => $request->purchaseno,
                    'purchasedoc' => $purchasedoc,

                    'couponcode' => $coupon['coupon_name'] ?? null,
                    'discountamount' => $validatedAmounts['discount_amount'],

                    'currency' => 'CAD',
                    'subtotal' => $validatedAmounts['subtotal'],
                    'tax' => $validatedAmounts['tax_amount'],
                    'shipping' => $validatedAmounts['shipping_amount'],
                    'totalamount' => $validatedAmounts['total_amount'],

                    // Shipping details as single JSON column - encode array to JSON string
                    'shipping_details' => json_encode($this->getSelectedShippingDetails()),

                    'invoice_no' => 'CC' . mt_rand(10000000, 99999999),
                    'order_date' => now()->format('d F Y'),
                    'order_month' => now()->format('F'),
                    'order_year' => now()->format('Y'),
                    'status' => $paymentId ? 'processing' : 'pending',
                    'created_at' => now(),
                ]);

                /* ------------------------------
                | Order items
                ------------------------------*/
                foreach ($this->getCartItems() as $item) {
                    OrderItem::create([
                        'order_id' => $orderId,
                        'product_id' => $item->productid,
                        'productname' => $item->product->productname,
                        'optionname' => $item->optionname,
                        'qty' => $item->qty,
                        'price' => $item->product->discountprice ?? $item->product->price,
                    ]);
                }

                /* ------------------------------
                | Cleanup + response
                ------------------------------*/

                // Increment coupon usage counter if coupon was used
                if (!empty($coupon['coupon_name'])) {
                    $this->incrementCouponCounters($coupon['coupon_name']);
                }

                Session::forget('coupon');
                // Clear shipping cache for this session
                $sessionid = Session::getId();
                Cache::forget('shipping_rates_' . md5(json_encode([]) . $sessionid));
                Session::forget('tax_amount');
                Cart::where('sessionid', Session::getId())->delete();

                // Send order email notifications
                try {
                    // Get order details for email
                    $order = Order::find($orderId);
                    $orderItems = OrderItem::where('order_id', $orderId)->get();
                    $orderPayment = OrderPayment::find($order->payment_id ?? null);

                    // Send to admin
                    SendOrderEmailJob::dispatch($order, $orderItems, $orderPayment, 0);

                    // Send to customer
                    SendOrderEmailJob::dispatch($order, $orderItems, $orderPayment, 1);
                } catch (\Exception $e) {
                    // Log email error but don't fail the order
                    \Log::error('Order email failed: ' . $e->getMessage());
                }

                session()->flash('order_id', $orderId);

                return response()->json([
                    'success' => true,
                    'message' => 'Your order has been placed successfully',
                    'redirect' => route('order.success'),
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
     * Get state code for TaxJar
     */
    private function getStateCode($address)
    {
        return optional(
            \App\Models\Province::find($address->province_id)
        )->title ?? '';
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
