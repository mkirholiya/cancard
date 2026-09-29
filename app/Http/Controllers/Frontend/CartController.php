<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\AddToCartRequest;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Productoptions;
use App\Models\Customerpricing;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\SavedForLaterItem;
use App\Models\Favorite;
use App\Models\Address;
use App\Services\CartLineHydrationService;
use App\Services\InventoryService;
use App\Services\ProductAccessoryService;
use App\Services\ProductLinePricingService;
use App\Services\TaxService;
use Illuminate\Support\Facades\Log;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use Illuminate\Pagination\LengthAwarePaginator;


class CartController extends Controller
{
    /** Saved for later & Buy again listings on the cart page (per page). */
    private const CART_AUX_PER_PAGE = 8;

    protected $taxService;
    protected InventoryService $inventoryService;

    public function __construct(TaxService $taxService, InventoryService $inventoryService)
    {
        $this->taxService       = $taxService;
        $this->inventoryService = $inventoryService;
    }
    public function getCartCount()
    {
        $sessionid = Session::getId();
        if (Auth::check()) {
            Cart::syncSessionCartToUser(Auth::id(), $sessionid);
        }
        $cartCount = Cart::forUserOrSession()->sum('qty');
        return response()->json(['count' => $cartCount]);
    }

    public function getMiniCart()
    {
        $sessionid = Session::getId();
        if (Auth::check()) {
            Cart::syncSessionCartToUser(Auth::id(), $sessionid);
        }
        $cartItems = Cart::with('product')
            ->forUserOrSession()
            ->get();

        ProductLinePricingService::hydrateAndAttachLinePricing($cartItems, Auth::guest());

        $cartCount = $cartItems->sum('qty');
        $html = view('frontend.partials.mini_cart', compact('cartItems'))->render();

        return response()->json([
            'html' => $html,
            'count' => $cartCount
        ]);
    }

    public function getCartContents()
    {
        $sessionid = Session::getId();
        if (Auth::check()) {
            Cart::syncSessionCartToUser(Auth::id(), $sessionid);
        }
        return view('partials.sidebar-cart-contents')->render();
    }

    public function removeFromCart($id)
    {
        $cartItem = Cart::findOrFail($id);

        // Check if the cart item belongs to the current user or current session
        if (Cart::userOwnsItem($cartItem)) {
            $cartItem->delete();
            $cartCount = Cart::forUserOrSession()->sum('qty');
            if ($cartCount < 1) {
                Session::forget('coupon');
            } else {
                $this->recalculateCoupon();
            }

            return response()->json([
                'success' => 'Item removed from cart',
                'count' => $cartCount
            ]);
        }

        return response()->json(['message' => 'Unauthorized action'], 403);
    }

    public function updateCartItem(Request $request, $id)
    {
        $request->validate([
            'qty' => 'required|integer|min:1|max:100000',
        ]);

        $cartItem = Cart::findOrFail($id);

        // Check if the cart item belongs to the current user or current session
        if (Cart::userOwnsItem($cartItem)) {
            $qty = (int) $request->qty;
            $product = Product::find($cartItem->productid);
            if ($product && $this->inventoryService->isTracked($product) && !$product->allowsBackorders()) {
                $othersQty = (int) Cart::forUserOrSession()
                    ->where('productid', $product->id)
                    ->where('id', '!=', $cartItem->id)
                    ->sum('qty');
                $cap = (int) $product->stock_quantity - $othersQty;
                if ($cap < 1) {
                    $cartItem->delete();
                    $cartCount = Cart::forUserOrSession()->sum('qty');
                    if ($cartCount < 1) {
                        Session::forget('coupon');
                    } else {
                        $this->recalculateCoupon();
                    }
                    return response()->json([
                        'success' => 'Item out of stock and removed',
                        'count' => $cartCount,
                    ]);
                }
                $qty = min($qty, $cap);
            }

            $cartItem->update(['qty' => $qty]);
            $this->recalculateCoupon();

            return response()->json([
                'success' => 'Cart updated successfully',
                'count' => Cart::forUserOrSession()->sum('qty')
            ]);
        }

        return response()->json(['message' => 'Unauthorized action'], 403);
    }

    public function AddToCart(AddToCartRequest $request, $id)
    {
        $sessionid = Session::getId();
        $userId = Auth::check() ? Auth::id() : null;
        if ($userId) {
            Cart::syncSessionCartToUser($userId, $sessionid);
        }
        $this->inventoryService->removeNonPositiveCartLines($sessionid, $userId);
        $qty = (int) $request->validated()['qty'];
        if (Session::has('coupon')) {
            Session::forget('coupon');
        }
        $productoption = '';
        $product = Product::findOrFail($id);
        if ($product) {
            if ((int) $product->status !== 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'This product is not available for purchase.',
                ]);
            }

            $accResult = ProductAccessoryService::validateForCart((int) $id, $request->input('accessories_json'));
            if (!$accResult['ok']) {
                return response()->json([
                    'success' => false,
                    'error' => $accResult['message'],
                ]);
            }
            $accCanon = $accResult['canonical'];

            if (isset($request->optionid)) {
                $productoption = Productoptions::findOrFail($request->optionid);
                if ($productoption) {

                } else {
                    return response()->json(['message' => 'Something went wrong. Pease try again']);
                }
            }

            $checkcartitem = $this->findMatchingCartRow($sessionid, (int) $id, $request->optionid ?? null, $accCanon);

            // --- Stock availability check (respects allow_backorders) ---
            if ($this->inventoryService->isTracked($product) && !$product->allowsBackorders()) {
                $existingCartQty = Cart::forUserOrSession($userId, $sessionid)
                    ->where('productid', $id)
                    ->sum('qty');
                $requestedQty = $existingCartQty + $qty;

                if ($product->stock_quantity === 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Sorry, this product is out of stock.',
                    ]);
                }

                if ($requestedQty > $product->stock_quantity) {
                    $canAdd = $product->stock_quantity - $existingCartQty;
                    if ($canAdd <= 0) {
                        return response()->json([
                            'success' => false,
                            'message' => "You already have the maximum available quantity ({$product->stock_quantity}) in your cart.",
                        ]);
                    }

                    return response()->json([
                        'success' => false,
                        'message' => "Only {$product->stock_quantity} unit(s) available. You can add {$canAdd} more.",
                    ]);
                }
            }
            // --- End stock check ---

            if ($checkcartitem) {

                $itemqty = (int) $checkcartitem->qty + $qty;
                $checkcartitem->update([
                    'qty' => $itemqty,
                    'userid' => $userId ?? $checkcartitem->userid,
                    'sessionid' => $sessionid,
                ]);
                $cartCount = Cart::forUserOrSession($userId, $sessionid)->sum('qty');
                return response()->json([
                    'success' => true,
                    'message' => 'Item added to Cart',
                    'cartCount' => $cartCount,
                    'redirect' => route('cart')
                ]);
            } else {
                if ($productoption) {
                    $optionid = $request->optionid;
                } else {
                    $optionid = null;
                }
                Cart::create([
                    'productid' => $id,
                    'sessionid' => $sessionid,
                    'userid' => $userId,
                    'qty' => $qty,
                    'optionid' => $optionid,
                    'accessories_json' => $accCanon,
                ]);

                $cartCount = Cart::forUserOrSession($userId, $sessionid)->sum('qty');
                return response()->json([
                    'success' => true,
                    'message' => 'Item added to Cart',
                    'cartCount' => $cartCount,
                    'redirect' => route('cart')
                ]);
            }

        } else {
            return response()->json(['message' => 'Something went wrong. Pease try again']);
        }
    } // end mehtod


    // Mini Cart Section
    public function GetCartProduct()
    {
        $sessionid = Session::getId();
        $userId = Auth::check() ? Auth::id() : null;
        if ($userId) {
            Cart::syncSessionCartToUser($userId, $sessionid);
        }

        $removedInvalid = $this->inventoryService->removeNonPositiveCartLines($sessionid, $userId);
        if ($removedInvalid > 0) {
            Session::flash('stock_warning', 'Items with invalid quantity were removed from your cart.');
        }

        $cartitems = Cart::with('product')
            ->forUserOrSession($userId, $sessionid)
            ->get();

        $sumByProduct = [];
        foreach ($cartitems as $it) {
            $pid = (int) $it->productid;
            $sumByProduct[$pid] = ($sumByProduct[$pid] ?? 0) + (int) $it->qty;
        }

        $subtotalamount = 0;
        $isGuest = Auth::guest();
        foreach ($cartitems as $item) {
            CartLineHydrationService::hydrateSaleLine($item);
            $pf = ProductLinePricingService::computeForHydratedLine($item, $isGuest);
            $item->line_subtotal_usd = $pf['line_subtotal_usd'];
            $item->qty_discount_percent_applied = $pf['qty_discount_percent'];
            $item->unit_price_before_qty_discount = $pf['unit_price_before_qty_discount'];
            $item->unit_price_effective = $pf['unit_price_effective'];

            $p = $item->product;
            $item->includes_backorder_qty = $p
                && $p->isStockTracked()
                && $p->allowsBackorders()
                && (int) ($sumByProduct[(int) $p->id] ?? 0) > (int) $p->stock_quantity;

            $subtotalamount += $pf['line_subtotal_usd'];
        }

        $this->recalculateCoupon($subtotalamount, $cartitems);

        $savedItems = $this->getSavedForLaterItems();
        $buyAgainProducts = Auth::check() ? $this->getBuyAgainPaginator() : collect();

        return view('frontend.cart', compact('cartitems', 'savedItems', 'buyAgainProducts'));
    } // end method
    public function getcartitems()
    {
        $cartitems = Cart::with('product')->forUserOrSession()->get();

        foreach ($cartitems as $item) {
            CartLineHydrationService::hydrateSaleLine($item);
        }

        return $cartitems;
    }

    public function clearcart()
    {
        Cart::clearForUserOrSession();
        Session::forget('coupon');
        return redirect()->route('cart');
    } // end method
    public function removecartitem(Request $request, $id)
    {
        $cartItem = Cart::find($id);
        if ($cartItem && Cart::userOwnsItem($cartItem)) {
            $cartItem->delete();
        }
        $cartCount = (int) Cart::forUserOrSession()->sum('qty');
        if ($cartCount < 1) {
            Session::forget('coupon');
        } else {
            $this->recalculateCoupon();
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success'    => 'Successfully Removed from Your Cart',
                'cartCount'  => $cartCount,
                'cart_empty' => $cartCount < 1,
            ]);
        }

        return redirect()->route('cart');
    } // end method

    public function getTotals(Request $request)
    {
        $sessionid = Session::getId();
        $userId = Auth::check() ? Auth::id() : null;
        if ($userId) {
            Cart::syncSessionCartToUser($userId, $sessionid);
        }

        // Check if tax should be shown (default to false for cart page)
        $showTax = $request->get('show_tax', false);

        $subtotalamount = 0;

        // Use the same cart items with modified prices as GetCartProduct method
        $cartitems = Cart::with('product')
            ->forUserOrSession($userId, $sessionid)
            ->get();

        $isGuest = Auth::guest();
        foreach ($cartitems as $item) {
            CartLineHydrationService::hydrateSaleLine($item);
            $pf = ProductLinePricingService::computeForHydratedLine($item, $isGuest);
            $subtotalamount += $pf['line_subtotal_usd'];
        }

        $this->recalculateCoupon($subtotalamount, $cartitems);

        $totalamount = $subtotalamount;
        $taxamount = 0;

        // Calculate tax using Tax service
        if ($this->taxService->isConfigured()) {

            // Handle both address ID and individual address parameters
            $taxData = [];

            if ($request->has('address_id') && $request->input('address_id')) {
                // Get address from database using address ID
                $address = Address::find($request->input('address_id'));
                if ($address) {
                    $taxData = [
                        'to_country' => $this->getCountryCode($address->country_id),
                        'to_zip' => $address->zipcode ?? '',
                        'to_state' => $this->getStateCode($address->province_id),
                        'to_city' => $address->city ?? '',
                        'to_street' => $address->address1 ?? '',
                        'amount' => $subtotalamount,
                        'shipping' => 0,
                    ];
                }
            } elseif ($request->has('to_country')) {
                // Use individual address parameters
                $taxData = [
                    'to_country' => $request->input('to_country'),
                    'to_zip' => $request->input('to_zip', ''),
                    'to_state' => $request->input('to_state', ''),
                    'to_city' => $request->input('to_city', ''),
                    'to_street' => $request->input('to_street', ''),
                    'amount' => $subtotalamount,
                    'shipping' => 0,
                ];
            }

            if (!empty($taxData)) {
                $lineItems = [];
                foreach ($cartitems as $cartitem) {
                    CartLineHydrationService::hydrateSaleLine($cartitem);
                    $pf = ProductLinePricingService::computeForHydratedLine($cartitem, $isGuest);
                    $product = Product::find($cartitem->productid);
                    if ($product) {
                        $lineItems[] = [
                            'id' => $cartitem->id,
                            'quantity' => $cartitem->qty,
                            'unit_price' => $pf['unit_price_effective'],
                            'description' => $product->productname,
                        ];
                    }
                }
                $taxData['line_items'] = $lineItems;

                $taxResult = $this->taxService->calculateTax($taxData);

                if ($taxResult && isset($taxResult['amount_to_collect'])) {
                    $taxamount = (float) $taxResult['amount_to_collect'];
                }
            } else {
                // No address data provided for tax calculation
            }
        }

        // Matches cart.blade.php: shipping/tax are finalized at checkout (shown even when coupon applies).
        $cartShippingTaxNotice = '
                <div class="d-flex justify-content-between mb-2 text-muted small">
                    <span>Shipping &amp; Tax</span>
                    <span>Calculated at checkout</span>
                </div>';

        // Check for coupon
        if (Session::has('coupon')) {
            $couponname = session('coupon.coupon_name');
            $discount_amount = session('coupon.discount_amount');
            $subtotalAfterDiscount = max(0, (float)$subtotalamount - (float)$discount_amount);
            $totalamount = $subtotalAfterDiscount + $taxamount;

            $couponBadge = !empty($couponname) ? '<span class="badge badge-light border ml-1 text-dark" style="font-size:11px;">' . e($couponname) . '</span>' : '';

            $totals_html = '
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <strong>' . formatAmount($subtotalamount) . '</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>
                        Discount ' . $couponBadge . ' <span class="text-success font-weight-bold ml-1">(-' . formatAmount($discount_amount) . ')</span>
                    </span>
                    <strong>' . formatAmount($subtotalAfterDiscount) . '</strong>
                </div>' .
                ($showTax ? '
                <div class="d-flex justify-content-between mb-2">
                    <span>Tax</span>
                    <strong>' . formatAmount($taxamount) . '</strong>
                </div>' : '') .
                $cartShippingTaxNotice . '
                <hr>
                <div class="d-flex justify-content-between font-weight-bold">
                    <span>Total Amount</span>
                    <span class="text-primary">' . formatAmount($totalamount) . '</span>
                </div>';
        } else {
            $totalamount = $subtotalamount + $taxamount;
            $totals_html = '
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <strong>' . formatAmount($subtotalamount) . '</strong>
                </div>' .
                ($showTax ? '
                <div class="d-flex justify-content-between mb-2">
                    <span>Tax</span>
                    <strong>' . formatAmount($taxamount) . '</strong>
                </div>' : '') .
                $cartShippingTaxNotice . '
                <hr>
                <div class="d-flex justify-content-between font-weight-bold">
                    <span>Total Amount</span>
                    <span class="text-primary">' . formatAmount($totalamount) . '</span>
                </div>';
        }

        return response()->json([
            'success' => true,
            'totals_html' => $totals_html,
            'tax_amount' => $taxamount
        ]);
    } // end method

    /**
     * Get country code from country ID
     */
    private function getCountryCode($countryId)
    {
        if (is_numeric($countryId)) {
            $country = \App\Models\Country::find($countryId);
            if ($country) {
                // Map common country titles to ISO codes
                $countryMap = [
                    'Canada' => 'CA',
                    'USA' => 'US',
                    'UAE' => 'AE',
                    'Mexico' => 'MX',
                    'India' => 'IN',
                    'United States' => 'US',
                ];

                $title = trim($country->title);
                return isset($countryMap[$title]) ? $countryMap[$title] : $title;
            }
        }
        return $countryId ?? 'US';
    }

    /**
     * Get state code from province ID
     */
    private function getStateCode($provinceId)
    {
        $province = \App\Models\Province::find($provinceId);

        return Str::of($province ? $province->iso_code : '')
            ->after('-');
    }

    public function updatecart(Request $request)
    {
        $sessionid = Session::getId();
        $userId = Auth::check() ? Auth::id() : null;
        if ($userId) {
            Cart::syncSessionCartToUser($userId, $sessionid);
        }
        $itemqty   = $request->quantity ?? [];

        foreach ($itemqty as $key => $value) {
            $checkcartitem = Cart::forUserOrSession($userId, $sessionid)->where('id', $key)->first();
            if (!$checkcartitem) {
                continue;
            }

            $qty = min(100000, max(1, (int) $value));

            $product = Product::find($checkcartitem->productid);
            if ($product && $this->inventoryService->isTracked($product) && !$product->allowsBackorders()) {
                $othersQty = (int) Cart::forUserOrSession($userId, $sessionid)
                    ->where('productid', $product->id)
                    ->where('id', '!=', $checkcartitem->id)
                    ->sum('qty');
                $cap = (int) $product->stock_quantity - $othersQty;
                if ($cap < 1) {
                    $checkcartitem->delete();
                    continue;
                }
                $qty = min($qty, $cap);
            }

            $checkcartitem->update(['qty' => $qty]);
        }

        $reconcileMsgs = $this->inventoryService->reconcileCartForAvailability($sessionid, $userId);
        $this->recalculateCoupon();
        $warning       = !empty($reconcileMsgs) ? implode(' ', $reconcileMsgs) : null;

        if ($request->ajax()) {
            return response()->json([
                'success'  => true,
                'redirect' => route('cart'),
                'message'  => $warning,
            ]);
        }

        if ($warning) {
            return redirect()->route('cart')->with('stock_warning', $warning);
        }

        return redirect()->route('cart');
    } // end method


    public function AddMiniCart()
    {
        $sessionid = Session::getId();
        $userId = Auth::check() ? Auth::id() : null;
        if ($userId) {
            Cart::syncSessionCartToUser($userId, $sessionid);
        }

        $minicarthtml = '<ul class="ps-cart__items">';
        $cartQuery = DB::table('cart')
            ->join('products', 'cart.productid', '=', 'products.id');

        if ($userId) {
            $cartQuery->where(function ($q) use ($userId, $sessionid) {
                $q->where('cart.userid', $userId)
                  ->orWhere(function ($sub) use ($sessionid) {
                      $sub->where('cart.sessionid', $sessionid)->whereNull('cart.userid');
                  });
            });
        } else {
            $cartQuery->where('cart.sessionid', $sessionid)->whereNull('cart.userid');
        }

        $cartitems = $cartQuery
            ->select('products.id', 'products.slug', 'products.productname', 'products.price', 'products.productimage', 'products.productimagealttext', 'products.discountprice', 'cart.id', 'cart.qty', 'cart.optionid', 'products.id as pid')
            ->get();

        foreach ($cartitems as $item) {
            //$image=Storage::url('uploads/product/'.$item->productimage);
            $optiondetailhtml = '';
            $item = $this->customerpricing($item);
            if ($item->optionid != null || $item->optionid != '') {
                //echo $item->optionid;exit;
                $itemoptiondetail = Productoptions::findorfail($item->optionid);
                if ($itemoptiondetail) {
                    $optionname = $itemoptiondetail->optionname;
                    $optionprice = $itemoptiondetail->price;
                    $optionfinalprice = $this->getoptionfinalprice($itemoptiondetail->id);
                    $optiondetailhtml = '<p class="ps-product__meta"> <span class="ps-product__price">Option : ' . $optionname . '</span></p>';
                    $optiondetailhtml .= '<p class="ps-product__meta"> <span class="ps-product__price" translate="no">$' . $optionfinalprice . '</span><span> X ' . $item->qty . '</span></p>';
                } else {

                }
            }
            $image = url('storage/uploads/product/' . $item->productimage);
            $minicarthtml = $minicarthtml . '<li class="ps-cart__item">
                                            <div class="ps-product--mini-cart"><a class="ps-product__thumbnail" href="#"><img src="' . $image . '" alt="' . $item->productimagealttext . '" /></a>
                                                <div class="ps-product__content"><a class="ps-product__name" href="#">' . $item->productname . '</a>';
            if ($optiondetailhtml == '') {
                $minicarthtml = $minicarthtml . '<p class="ps-product__meta"> <span class="ps-product__price" translate="no">$';
                if ($item->product->discountprice > 0) {
                    $minicarthtml = $minicarthtml . $item->product->discountprice;
                } else {
                    $minicarthtml = $minicarthtml . $item->product->price;
                }
                $minicarthtml = $minicarthtml . '</span><span> X ' . $item->qty . '</span></p>';
            } else {
                $minicarthtml = $minicarthtml . $optiondetailhtml;
            }
            $minicarthtml = $minicarthtml . '</div><a class="ps-product__remove" href="javascript: void(0)"><i class="icon-cross"></i></a>
                                            </div>
                                        </li>';

        }
        if ($cartitems->count() <= 0) {
            $minicarthtml = $minicarthtml . '<li>No products in cart</li>';

        } else {
            //<div class="ps-cart__total"><span>Subtotal </span><span>$399</span></div>
            $minicarthtml = $minicarthtml . '<div class="ps-cart__footer"><a class="ps-btn ps-btn--outline" href="' . route("cart") . '">View Cart</a><a class="ps-btn ps-btn--warning" href="' . route("checkout") . '">Checkout</a></div>';
        }
        $minicarthtml = $minicarthtml . '</ul>';

        return response()->json(array(
            'carts' => $minicarthtml,
            'cartitemcount' => $cartitems->count(),
            //'cartTotal' => round($cartTotal),

        ));
    } // end method
    public function getoptionfinalprice($id)
    {
        $optiondetail = Productoptions::findorfail($id);
        if ($optiondetail) {
            if ($optiondetail->discountprice > 0 && $optiondetail->discountprice != null) {
                return $optiondetail->discountprice;
            } else {
                return $optiondetail->price;
            }
        } else {
            return 'Invalid Option';
        }

    }

    public function CouponApply(Request $request)
    {
        $rawCode = (string) $request->input('coupon_name', '');
        $normalizedCode = strtoupper(preg_replace('/\s+/', '', $rawCode));

        if ($normalizedCode === '') {
            return response()->json(['success' => false, 'message' => 'Please enter a coupon code.']);
        }

        $coupon = Coupon::whereRaw('LOWER(coupon_name) = ?', [strtolower($normalizedCode)])->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Invalid coupon code.']);
        }

        // Check if coupon is active
        if (!$coupon->status) {
            return response()->json(['success' => false, 'message' => 'Coupon is not active.']);
        }

        $now = Carbon::now();

        if ($coupon->start_date && $now->lt(Carbon::parse($coupon->start_date)->startOfDay())) {
            return response()->json(['success' => false, 'message' => 'Coupon is not yet valid.']);
        }

        if ($coupon->coupon_validity && $now->gt(Carbon::parse($coupon->coupon_validity)->endOfDay())) {
            return response()->json(['success' => false, 'message' => 'Coupon has expired.']);
        }

        // Check usage limit
        $usageLimit = isset($coupon->usage_limit) ? $coupon->usage_limit : 1;

        // If coupon_count is null or 0, it means unlimited usage up to usage_limit
        if (!$coupon->coupon_count) {
            $maxUses = $usageLimit;
        } else {
            $maxUses = $coupon->coupon_count * $usageLimit;
        }

        if ($coupon->used_count >= $maxUses) {
            return response()->json(['success' => false, 'message' => 'Coupon usage limit reached.']);
        }

        // Get cart items and total
        $cartItems = $this->getcartitems();
        $totalAmount = $this->CartSubTotal();

        // Check minimum spend
        if ($coupon->minimum_spend && $totalAmount < $coupon->minimum_spend) {
            return response()->json(['success' => false, 'message' => "Minimum spend of \${$coupon->minimum_spend} required."]);
        }

        $restrictedProductIds = array_filter(array_map('intval', (array) $coupon->products));
        $restrictedCategoryIds = array_filter(array_map('intval', (array) $coupon->categories));
        $restrictedUserIds = array_filter(array_map('intval', (array) $coupon->users));

        // Check product restrictions
        if (!empty($restrictedProductIds)) {
            $validProducts = false;
            foreach ($cartItems as $item) {
                if (!$item->product) {
                    continue;
                }
                if (in_array((int) $item->product->id, $restrictedProductIds, true)) {
                    $validProducts = true;
                    break;
                }
            }
            if (!$validProducts) {
                return response()->json(['success' => false, 'message' => 'Coupon not applicable to these products.']);
            }
        }

        // Check category restrictions
        if (!empty($restrictedCategoryIds)) {
            $validCategories = false;
            foreach ($cartItems as $item) {
                if ($item->product && in_array((int) $item->product->category_id, $restrictedCategoryIds, true)) {
                    $validCategories = true;
                    break;
                }
            }
            if (!$validCategories) {
                return response()->json(['success' => false, 'message' => 'Coupon not applicable to these categories.']);
            }
        }

        // Check user restrictions
        if (!empty($restrictedUserIds)) {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Login required to use this coupon.']);
            }
            if (!in_array((int) Auth::id(), $restrictedUserIds, true)) {
                return response()->json(['success' => false, 'message' => 'Coupon not applicable to your account.']);
            }
        }

        // Calculate discount based on type
        $discountAmount = 0;
        if ($coupon->discount_type === 'percentage') {
            $discountAmount = $totalAmount * ($coupon->coupon_discount / 100);
            // Apply maximum discount limit if set
            if ($coupon->maximum_discount_amount && $discountAmount > $coupon->maximum_discount_amount) {
                $discountAmount = $coupon->maximum_discount_amount;
            }
        } elseif ($coupon->discount_type === 'fixed') {
            $discountAmount = $coupon->coupon_discount;
            // Ensure discount doesn't exceed total amount
            if ($discountAmount > $totalAmount) {
                $discountAmount = $totalAmount;
            }
        }

        $finalAmount = $totalAmount - $discountAmount;

        // Store coupon in session
        Session::put('coupon', [
            'coupon_name' => $coupon->coupon_name,
            'discount_type' => $coupon->discount_type,
            'coupon_discount' => $coupon->coupon_discount,
            'maximum_discount_amount' => $coupon->maximum_discount_amount,
            'allow_free_shipping' => $coupon->allow_free_shipping,
            'discount_amount' => round($discountAmount, 2),
            'total_amount' => round($finalAmount, 2),
            'subtotal' => round($totalAmount, 2)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Coupon applied successfully.',
        ]);
    }

    public function couponCalculation()
    {
        if (Session::has('coupon')) {
            $coupon = session()->get('coupon');
            return response()->json([
                'subtotal' => $coupon['subtotal'],
                'coupon_name' => $coupon['coupon_name'],
                'discount_type' => $coupon['discount_type'],
                'coupon_discount' => $coupon['coupon_discount'],
                'discount_amount' => $coupon['discount_amount'],
                'total_amount' => $coupon['total_amount'],
                'allow_free_shipping' => $coupon['allow_free_shipping'] ?? false,
            ]);
        } else {
            $subtotal = $this->CartSubTotal();
            return response()->json([
                'subtotal' => $subtotal,
                'total_amount' => $subtotal,
            ]);
        }
    }


    // Remove Coupon
    public function CouponRemove()
    {
        Session::forget('coupon');
        return response()->json([
            'success' => true,
            'message' => 'Coupon removed successfully.',
        ]);
    }

    public function CartSubTotal()
    {
        $sessionid = Session::getId();
        $cartitems = Cart::with('product')->forUserOrSession()->get();
        $subtotalamount = 0;
        $isGuest = Auth::guest();
        foreach ($cartitems as $item) {
            CartLineHydrationService::hydrateSaleLine($item);
            $pf = ProductLinePricingService::computeForHydratedLine($item, $isGuest);
            $subtotalamount += $pf['line_subtotal_usd'];
        }

        return $subtotalamount;
    }

    /// remove mini cart
    public function removeMiniCart($rowId)
    {
        $cart = Cart::find($rowId);
        if ($cart && Cart::userOwnsItem($cart)) {
            $cart->delete();
        }
        return response()->json(['success' => 'Product Remove from Cart']);

    } // end mehtod

    public function customerpricing($product)
    {
        if (Auth::check()) {
            $userid = auth::user()->getId();
            $customerpricing = Customerpricing::where('customerid', $userid)->get();
            // print_r($customerpricing);exit;
            foreach ($customerpricing as $customerprice) {
                // Handle both Cart items, Product objects, and DB query results
                $productId = isset($product->productid) ? $product->productid : (isset($product->pid) ? $product->pid : $product->id);
                if ($customerprice->productid == $productId) {
                    // Update the correct object properties
                    if (isset($product->product)) {
                        // It's a Cart item, update the product relationship
                        $product->product->price = $customerprice->price;
                        $product->product->discountprice = $customerprice->discountprice;
                    } else {
                        // It's a Product object or DB query result, update directly
                        $product->price = $customerprice->price;
                        $product->discountprice = $customerprice->discountprice;
                    }
                    // print_r($topproduct);
                    break;
                }
            }
        }

        return $product;

    }

    // Save for Later Methods
    public function saveForLater($id)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Please login to save items for later']);
        }

        $cartItem = Cart::findOrFail($id);

        // Check if the cart item belongs to the current user or session
        if (!Cart::userOwnsItem($cartItem)) {
            return response()->json(['message' => 'Unauthorized action'], 403);
        }

        $userId = Auth::id();

        // Check if item is already saved for later
        $existingSavedItem = SavedForLaterItem::where('user_id', $userId)
            ->where('product_id', $cartItem->productid)
            ->where('option_id', $cartItem->optionid)
            ->first();

        if ($existingSavedItem) {
            return response()->json(['message' => 'Item already added to saved for later']);
        }

        // Create saved for later item
        SavedForLaterItem::create([
            'user_id' => $userId,
            'product_id' => $cartItem->productid,
            'option_id' => $cartItem->optionid,
            'qty' => $cartItem->qty,
        ]);

        // Remove from cart
        $cartItem->delete();

        return response()->json([
            'success' => 'Item saved for later',
            'cartCount' => Cart::forUserOrSession()->sum('qty')
        ]);
    }

    public function moveToCart($id)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Please login to move items to cart']);
        }

        $savedItem = SavedForLaterItem::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $sessionid = Session::getId();
        $userId = Auth::id();

        // Check if item already exists in cart for this user
        $existingCartItem = Cart::forUserOrSession($userId, $sessionid)
            ->where('productid', $savedItem->product_id)
            ->where('optionid', $savedItem->option_id)
            ->first();

        if ($existingCartItem) {
            // Update quantity if exists
            $existingCartItem->update([
                'qty' => $existingCartItem->qty + $savedItem->qty,
                'userid' => $userId,
                'sessionid' => $sessionid,
            ]);
        } else {
            // Add to cart
            Cart::create([
                'productid' => $savedItem->product_id,
                'sessionid' => $sessionid,
                'userid' => $userId,
                'qty' => $savedItem->qty,
                'optionid' => $savedItem->option_id,
            ]);
        }

        // Remove from saved for later
        $savedItem->delete();

        return response()->json([
            'success' => 'Item moved to cart',
            'cartCount' => Cart::forUserOrSession($userId, $sessionid)->sum('qty')
        ]);
    }

    public function getSavedForLaterItems()
    {
        if (!Auth::check()) {
            return collect();
        }

        $userId = Auth::id();

        $savedForLaterQuery = function () use ($userId) {
            return DB::table('saved_for_later_items')
                ->join('products', 'saved_for_later_items.product_id', '=', 'products.id')
                ->where('saved_for_later_items.user_id', $userId)
                ->select(
                    'saved_for_later_items.id',
                    'saved_for_later_items.product_id as pid',
                    'saved_for_later_items.qty',
                    'saved_for_later_items.option_id',
                    'products.slug',
                    'products.productname',
                    'products.price',
                    'products.productimage',
                    'products.productimagealttext',
                    'products.discountprice',
                    'products.stock_quantity',
                    'products.allow_backorders',
                    'products.hideprice'
                );
        };

        // Dedicated page name so ?page= from elsewhere does not empty this list on /cart.
        $savedItems = $savedForLaterQuery()->paginate(self::CART_AUX_PER_PAGE, ['*'], 'saved_page');

        if ($savedItems->total() > 0 && $savedItems->isEmpty()) {
            $savedItems = $savedForLaterQuery()->paginate(self::CART_AUX_PER_PAGE, ['*'], 'saved_page', 1);
        }

        foreach ($savedItems as $item) {
            $item->optionname = '';
            if ($item->option_id != null && $item->option_id != '') {
                $itemoptiondetail = Productoptions::find($item->option_id);
                if ($itemoptiondetail) {
                    $item->optionname = $itemoptiondetail->optionname;
                    $item->price = $itemoptiondetail->price;
                    $item->discountprice = $itemoptiondetail->discountprice;
                }
            }
            $item = $this->customerpricing($item);
        }

        $pagePids = $savedItems->pluck('pid')->unique()->filter()->values();
        $favoritedKeys = [];
        if ($pagePids->isNotEmpty()) {
            $favoritedKeys = Favorite::where('user_id', $userId)
                ->whereIn('product_id', $pagePids)
                ->pluck('product_id')
                ->flip()
                ->all();
        }
        foreach ($savedItems as $item) {
            $item->favorited = isset($favoritedKeys[$item->pid]);
        }

        return $savedItems;
    }

    /**
     * Distinct products from the customer's past orders (newest purchase first), paginated.
     */
    public function getBuyAgainPaginator(): LengthAwarePaginator
    {
        $userId = Auth::id();
        $excludeStatuses = ['cancelled', 'returned', 'refunded'];

        $rows = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.user_id', $userId)
            ->whereNotIn('orders.status', $excludeStatuses)
            ->orderByDesc('orders.id')
            ->select(
                'order_items.product_id',
                'order_items.qty',
                'orders.orderno',
                'orders.order_date',
                'orders.id as order_id'
            )
            ->limit(500)
            ->get();

        $metaByProduct = [];
        foreach ($rows as $r) {
            $pid = (int) $r->product_id;
            if (isset($metaByProduct[$pid])) {
                continue;
            }
            $metaByProduct[$pid] = (object) [
                'last_qty'   => max(1, (int) $r->qty),
                'orderno'    => $r->orderno,
                'order_date' => $r->order_date,
                'order_id'   => $r->order_id,
            ];
        }

        if ($metaByProduct === []) {
            return new LengthAwarePaginator(collect(), 0, self::CART_AUX_PER_PAGE, 1, [
                'path'     => request()->url(),
                'pageName' => 'buy_page',
            ]);
        }

        $ids = array_keys($metaByProduct);
        $products = Product::with('favorite')
            ->where('status', 1)
            ->whereIn('id', $ids)
            ->get();

        $orderedList = collect();
        foreach ($ids as $pid) {
            $product = $products->firstWhere('id', $pid);
            if (!$product) {
                continue;
            }
            $product->buy_again_meta = $metaByProduct[$pid];
            $this->customerpricing($product);
            $orderedList->push($product);
        }

        $total = $orderedList->count();
        $perPage = self::CART_AUX_PER_PAGE;
        $lastPage = max(1, (int) ceil($total / $perPage));
        $currentPage = max(1, (int) request()->input('buy_page', 1));
        if ($currentPage > $lastPage) {
            $currentPage = $lastPage;
        }
        $items = $orderedList->slice(($currentPage - 1) * $perPage, $perPage)->values();

        return new LengthAwarePaginator($items, $total, $perPage, $currentPage, [
            'path'     => request()->url(),
            'pageName' => 'buy_page',
        ]);
    }

    public function removeSavedForLaterItem($id)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Unauthorized action'], 403);
        }

        $savedItem = SavedForLaterItem::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $savedItem->delete();

        return response()->json(['success' => 'Item removed from saved for later']);
    }

    // Favorite Methods
    public function addToFavorites($product_id)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Please login to add items to favorites']);
        }

        $userId = Auth::id();
        $product = Product::findOrFail($product_id);

        // Check if already favorited
        $existingFavorite = Favorite::where('user_id', $userId)
            ->where('product_id', $product_id)
            ->first();

        if ($existingFavorite) {
            return response()->json(['message' => 'Product already in favorites']);
        }

        // Add to favorites
        Favorite::create([
            'user_id' => $userId,
            'product_id' => $product_id,
        ]);

        return response()->json(['success' => 'Product added to favorites']);
    }

    public function removeFromFavorites($product_id)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Please login to remove items from favorites'], 403);
        }

        $userId = Auth::id();

        $favorite = Favorite::where('user_id', $userId)
            ->where('product_id', $product_id)
            ->first();

        if (!$favorite) {
            return response()->json(['message' => 'Product not found in favorites']);
        }

        $favorite->delete();

        return response()->json(['success' => 'Product removed from favorites']);
    }

    public function checkFavorite($product_id)
    {
        if (!Auth::check()) {
            return response()->json(['favorited' => false]);
        }

        $userId = Auth::id();
        $isFavorited = Favorite::where('user_id', $userId)
            ->where('product_id', $product_id)
            ->exists();

        return response()->json(['favorited' => $isFavorited]);
    }

    public function getFavorites()
    {
        $products = Product::whereHas('favorite', function ($query) {
            $query->where('user_id', auth()->id());
        })
            ->with('favorite')
            ->orderByDesc('created_at')
            ->paginate(12);

        // Apply customer pricing manually
        foreach ($products as $key => $product) {
            $products[$key] = $this->customerpricing($product);
        }

        return view('frontend.myaccount.favorites', compact('products'));
    }

    /**
     * Match cart row by product, option, and accessory selection (canonical JSON or null).
     */
    private function findMatchingCartRow(string $sessionid, int $productId, $optionId, ?string $accessoriesCanonical)
    {
        $userId = Auth::check() ? Auth::id() : null;

        $q = Cart::query()->where('productid', $productId);

        if ($userId) {
            $q->where(function ($sub) use ($userId, $sessionid) {
                $sub->where('userid', $userId);
                if (!empty($sessionid)) {
                    $sub->orWhere(function ($s2) use ($sessionid) {
                        $s2->where('sessionid', $sessionid)->whereNull('userid');
                    });
                }
            });
        } else {
            $q->where('sessionid', $sessionid)->whereNull('userid');
        }

        if ($optionId !== null && $optionId !== '') {
            $q->where('optionid', $optionId);
        } else {
            $q->where(function ($qq) {
                $qq->whereNull('optionid')->orWhere('optionid', '');
            });
        }

        if ($accessoriesCanonical === null || $accessoriesCanonical === '') {
            $q->where(function ($qq) {
                $qq->whereNull('accessories_json')->orWhere('accessories_json', '');
            });
        } else {
            $q->where('accessories_json', $accessoriesCanonical);
        }

        return $q->first();
    }

    /**
     * Re-validate and recalculate the active coupon against current cart subtotal and items.
     * Removes coupon if conditions (expiry, status, min spend, product/category/user restrictions) are no longer met.
     */
    private function recalculateCoupon(?float $subtotal = null, $cartItems = null): void
    {
        if (!Session::has('coupon')) {
            return;
        }

        $items = $cartItems ?? $this->getcartitems();
        $subtotalAmount = $subtotal ?? $this->CartSubTotal();

        if ($items->isEmpty() || $subtotalAmount <= 0) {
            Session::forget('coupon');
            return;
        }

        $couponCode = session('coupon.coupon_name');
        if (empty($couponCode)) {
            Session::forget('coupon');
            return;
        }

        $coupon = Coupon::whereRaw('LOWER(coupon_name) = ?', [strtolower($couponCode)])->first();

        if (!$coupon || !$coupon->status) {
            Session::forget('coupon');
            return;
        }

        $now = Carbon::now();
        if ($coupon->start_date && $now->lt(Carbon::parse($coupon->start_date)->startOfDay())) {
            Session::forget('coupon');
            return;
        }

        if ($coupon->coupon_validity && $now->gt(Carbon::parse($coupon->coupon_validity)->endOfDay())) {
            Session::forget('coupon');
            return;
        }

        // Check minimum spend
        if ($coupon->minimum_spend && $subtotalAmount < $coupon->minimum_spend) {
            Session::forget('coupon');
            return;
        }

        $restrictedProductIds = array_filter(array_map('intval', (array) $coupon->products));
        $restrictedCategoryIds = array_filter(array_map('intval', (array) $coupon->categories));
        $restrictedUserIds = array_filter(array_map('intval', (array) $coupon->users));

        // Check product restrictions
        if (!empty($restrictedProductIds)) {
            $validProducts = false;
            foreach ($items as $item) {
                if ($item->product && in_array((int) $item->product->id, $restrictedProductIds, true)) {
                    $validProducts = true;
                    break;
                }
            }
            if (!$validProducts) {
                Session::forget('coupon');
                return;
            }
        }

        // Check category restrictions
        if (!empty($restrictedCategoryIds)) {
            $validCategories = false;
            foreach ($items as $item) {
                if ($item->product && in_array((int) $item->product->category_id, $restrictedCategoryIds, true)) {
                    $validCategories = true;
                    break;
                }
            }
            if (!$validCategories) {
                Session::forget('coupon');
                return;
            }
        }

        // Check user restrictions
        if (!empty($restrictedUserIds)) {
            if (!Auth::check() || !in_array((int) Auth::id(), $restrictedUserIds, true)) {
                Session::forget('coupon');
                return;
            }
        }

        // Recalculate discount
        $discountAmount = 0;
        if ($coupon->discount_type === 'percentage') {
            $discountAmount = $subtotalAmount * ($coupon->coupon_discount / 100);
            if ($coupon->maximum_discount_amount && $discountAmount > $coupon->maximum_discount_amount) {
                $discountAmount = $coupon->maximum_discount_amount;
            }
        } elseif ($coupon->discount_type === 'fixed') {
            $discountAmount = min($coupon->coupon_discount, $subtotalAmount);
        }

        $finalAmount = max(0, $subtotalAmount - $discountAmount);

        Session::put('coupon', [
            'coupon_name' => $coupon->coupon_name,
            'discount_type' => $coupon->discount_type,
            'coupon_discount' => $coupon->coupon_discount,
            'maximum_discount_amount' => $coupon->maximum_discount_amount,
            'allow_free_shipping' => $coupon->allow_free_shipping,
            'discount_amount' => round($discountAmount, 2),
            'total_amount' => round($finalAmount, 2),
            'subtotal' => round($subtotalAmount, 2)
        ]);
    }
}
