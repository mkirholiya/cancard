@php
    if (\Illuminate\Support\Facades\Auth::check()) {
        \App\Models\Cart::syncSessionCartToUser(\Illuminate\Support\Facades\Auth::id(), Session::getId());
    }
    $cartItems = \App\Models\Cart::with('product')
        ->forUserOrSession()
        ->get();

    \App\Services\ProductLinePricingService::hydrateAndAttachLinePricing($cartItems, auth()->guest());

    $subtotal = 0.0;
    $totalQty = 0;
    foreach ($cartItems as $item) {
        $subtotal += (float) ($item->line_subtotal_usd ?? 0);
        $totalQty += (int) $item->qty;
    }

    $totalamount = $subtotal;
    $discount_amount = 0;
    $coupon_name = '';

    if (Session::has('coupon')) {
        $coupon_name = session('coupon.coupon_name');
        $discount_amount = session('coupon.discount_amount');
        $totalamount = session('coupon.total_amount');
    }

    $freeThreshold = function_exists('getSetting') ? (float) getSetting('free_shipping_threshold', 'float', 0) : 0;
@endphp

<div class="mini-cart-container">
    <!-- MINI CART HEADER -->
    <div class="mini-cart-header">
        <h5 class="mini-cart-header-title">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width: 22px; height: 22px; color: #0958a3;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"></path>
            </svg>
            <span>Shopping Cart</span>
            @if($totalQty > 0)
                <span class="mini-cart-count-badge">{{ $totalQty }} {{ $totalQty === 1 ? 'item' : 'items' }}</span>
            @endif
        </h5>
        <button type="button" class="mini-cart-close-btn" id="close-sidebar" aria-label="Close shopping cart">
            &times;
        </button>
    </div>

    @if($cartItems->count() > 0)
        <!-- FREE SHIPPING THRESHOLD (IF CONFIGURED) -->
        @if($freeThreshold > 0)
            @php
                $shippingPct = min(100, round(($subtotal / $freeThreshold) * 100));
                $remainingForFree = max(0, $freeThreshold - $subtotal);
            @endphp
            <div class="mini-cart-shipping-notice">
                <div class="mini-cart-shipping-text">
                    @if($subtotal >= $freeThreshold)
                        <i class="icon-check-circle text-success mr-1"></i>
                        <span>You've unlocked <strong>FREE Shipping</strong>!</span>
                    @else
                        <i class="icon-truck mr-1 text-primary"></i>
                        <span>Add <strong>{{ formatAmount($remainingForFree) }}</strong> more for <strong>FREE Shipping</strong></span>
                    @endif
                </div>
                <div class="mini-cart-progress-wrap">
                    <div class="mini-cart-progress-bar {{ $subtotal >= $freeThreshold ? 'unlocked' : '' }}" style="width: {{ $shippingPct }}%;"></div>
                </div>
            </div>
        @endif

        <!-- CART ITEMS LIST -->
        <div class="mini-cart-items-list">
            @foreach ($cartItems as $item)
                @php
                    $prod = $item->product;
                    $prodName = $prod ? $prod->productname : 'Product';
                    $prodUrl = $prod ? url('product/' . $prod->slug) : '#';
                    $qtyPct = (float) ($item->qty_discount_percent_applied ?? 0);

                    $thumbnailPath = $prod ? 'uploads/product-thumbnail/' . $prod->productimage : '';
                    $productPath = $prod ? 'uploads/product/' . $prod->productimage : '';
                    if ($prod && !empty($prod->productimage) && \Illuminate\Support\Facades\Storage::disk()->exists($thumbnailPath)) {
                        $imageSrc = \Illuminate\Support\Facades\Storage::disk()->url($thumbnailPath);
                    } elseif ($prod && !empty($prod->productimage) && \Illuminate\Support\Facades\Storage::disk()->exists($productPath)) {
                        $imageSrc = \Illuminate\Support\Facades\Storage::disk()->url($productPath);
                    } else {
                        $imageSrc = asset('frontend/img/no-image-placeholder.svg');
                    }
                @endphp

                <div class="mini-cart-item-card" data-cartproduct="{{ $prod ? $prod->id : '' }}">
                    <!-- Thumbnail -->
                    <a href="{{ $prodUrl }}" class="mini-cart-item-thumb">
                        <img src="{{ $imageSrc }}" alt="{{ $prodName }}" loading="lazy">
                    </a>

                    <!-- Details -->
                    <div class="mini-cart-item-info">
                        <div class="mini-cart-item-title-row">
                            <a href="{{ $prodUrl }}" class="mini-cart-item-title" title="{{ $prodName }}">
                                {{ $prodName }}
                            </a>
                            <div class="mini-cart-item-actions">
                                @auth
                                <a href="#" class="mini-cart-action-btn save-for-later-btn" data-id="{{ $item->id }}" title="Save for later" aria-label="Save for later">
                                    <i class="icon-heart-o"></i>
                                </a>
                                @endauth
                                <a href="#" class="mini-cart-action-btn remove-cartitem" data-row-id="{{ $item->id }}" data-removeproduct="{{ $prod ? $prod->id : '' }}" title="Remove item" aria-label="Remove {{ $prodName }} from cart">
                                    <i class="icon-trash-alt"></i>
                                </a>
                            </div>
                        </div>

                        @if(!empty($item->optionname))
                            <div class="mini-cart-item-meta">
                                Option: {{ $item->optionname }}
                            </div>
                        @endif

                        @if(!empty($item->accessories_label))
                            <div class="mini-cart-item-meta">
                                Accessories: {{ $item->accessories_label }}
                            </div>
                        @endif

                        @if($qtyPct > 0)
                            <div>
                                <span class="mini-cart-tier-badge">Volume {{ rtrim(rtrim(number_format($qtyPct, 2, '.', ''), '0'), '.') }}% off</span>
                            </div>
                        @endif

                        <!-- Pricing & Qty row -->
                        <div class="mini-cart-item-pricing-row">
                            <span class="mini-cart-qty-price-label">
                                {{ formatAmount($item->unit_price_effective ?? 0) }} &nbsp;x {{ $item->qty }}
                            </span>
                            <span class="mini-cart-line-subtotal">
                                {{ formatAmount($item->line_subtotal_usd ?? 0) }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- MINI CART FOOTER (SUMMARY & CTAs) -->
        <div class="mini-cart-footer">
            <div class="mini-cart-summary-line">
                <span>Subtotal</span>
                <strong>{{ formatAmount($subtotal) }}</strong>
            </div>

            @if(Session::has('coupon') && !empty($discount_amount) && $discount_amount > 0)
                @php
                    $subtotalAfterDiscount = max(0, (float)$subtotal - (float)$discount_amount);
                @endphp
                <div class="mini-cart-summary-line text-success">
                    <span>
                        Discount
                        @if(!empty($coupon_name))
                            <span class="badge badge-light border ml-1 text-dark" style="font-size: 10px;">{{ $coupon_name }}</span>
                        @endif
                        <strong class="ml-1">(-{{ formatAmount($discount_amount) }})</strong>
                    </span>
                    <strong>{{ formatAmount($subtotalAfterDiscount) }}</strong>
                </div>
            @endif

            <div class="mini-cart-summary-total">
                <span>Total</span>
                <span class="mini-cart-total-amount">{{ formatAmount($totalamount) }}</span>
            </div>

            <p class="mini-cart-subtext"><small>Shipping & taxes calculated at checkout</small></p>

            <a href="{{ route('checkout') }}" class="mini-cart-btn-checkout">
                <span>Proceed to Checkout</span>
                <i class="icon-arrow-right"></i>
            </a>

            <a href="{{ route('cart') }}" class="mini-cart-btn-viewcart">
                <i class="icon-cart-empty"></i>
                <span>View Shopping Cart</span>
            </a>

            <div class="mini-cart-trust-badge">
                <i class="icon-lock mr-1"></i>
                <span>Secure Checkout</span>
            </div>
        </div>
    @else
        <!-- EMPTY CART STATE -->
        <div class="mini-cart-empty-box">
            <div class="mini-cart-empty-icon-wrap">
                <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
            </div>
            <h6 class="font-weight-bold mb-1" style="color: #0f172a; font-size: 1.1rem;">Your Cart is Empty</h6>
            <p class="text-muted small mb-4" style="max-width: 230px; line-height: 1.45;">Looks like you haven't added any products to your cart yet.</p>
            <a href="{{ route('cart') }}" class="btn btn-primary rounded-pill px-4 py-2 font-weight-semibold" style="background: #0958a3; border-color: #0958a3; font-size: 0.9rem;">
                Shop now
            </a>
        </div>
    @endif
</div>
