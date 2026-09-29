
@php
    if (\Illuminate\Support\Facades\Auth::check()) {
        \App\Models\Cart::syncSessionCartToUser(\Illuminate\Support\Facades\Auth::id(), Session::getId());
    }
    $cartItems = \App\Models\Cart::with('product')
        ->forUserOrSession()
        ->get();

    \App\Services\ProductLinePricingService::hydrateAndAttachLinePricing($cartItems, auth()->guest());

    $subtotal = 0.0;
    foreach ($cartItems as $item) {
        $subtotal += (float) ($item->line_subtotal_usd ?? 0);
    }

    $totalamount = $subtotal;
    $discount_amount = 0;
    $coupon_name = '';

    if (Session::has('coupon')) {
        $coupon_name = session('coupon.coupon_name');
        $discount_amount = session('coupon.discount_amount');
        $totalamount = session('coupon.total_amount');
    }
@endphp

@if($cartItems->count() > 0)
    <!-- CART ITEMS -->
    <div class="flex-grow-1 mt-3" style="max-height: 200px; overflow-y: auto;">
        @foreach ($cartItems as $item)
            @php
                $qtyPct = (float) ($item->qty_discount_percent_applied ?? 0);
            @endphp

            <div class="media{{ $loop->last ? '': ' border-bottom mb-3' }}" data-cartproduct="{{ $item->product->id }}">
                <!-- IMAGE -->
                <img src="{{ url('storage/uploads/product/' . $item->product->productimage) }}"
                    alt="{{ $item->product->productname }}"
                    class="rounded mr-3 border" style="width:56px;height:56px;object-fit:cover">
                <!-- CONTENT -->
                <div class="media-body">
                    <div class="d-flex justify-content-between">
                        <a href="{{ url('product/' . $item->product->slug) }}" class="mb-1 small pr-4 cart-item-text">
                            {{ $item->product->productname }}
                            @if ($item->optionname)
                                <br><small class="text-muted">{{ $item->optionname }}</small>
                            @endif
                        </a>
                        <div class="d-flex align-items-center flex-shrink-0">
                            @auth
                            <a href="#" class="small pr-2 save-for-later-btn" data-id="{{ $item->id }}" title="Save for later">
                                <i class="icon-heart-o text-primary"></i>
                            </a>
                            @endauth
                            <a href="#" class="small pr-3 remove-cartitem" data-row-id="{{ $item->id }}" data-removeproduct="{{ $item->product->id }}" aria-label="Remove {{ $item->product->productname }} from cart" title="Remove {{ $item->product->productname }} from cart">
                                <i class="icon-trash-alt text-danger" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pb-2">
                        <div class="small text-success">
                            {{ formatAmount($item->unit_price_effective ?? 0) }}
                            <i class="icon-times"></i> {{ $item->qty }}
                            @if($qtyPct > 0)
                                <div class="text-muted" style="font-size:0.75rem;">Volume {{ rtrim(rtrim(number_format($qtyPct, 2, '.', ''), '0'), '.') }}% off</div>
                            @endif
                        </div>
                        <strong class="small">{{ formatAmount($item->line_subtotal_usd ?? 0) }}</strong>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- SUMMARY -->
    <div class="pt-3">
        <div class="d-flex justify-content-between mb-3">
            <span class="small text-muted">Subtotal</span>
            <strong>{{ formatAmount($subtotal) }}</strong>
        </div>

        @if(Session::has('coupon') && !empty($discount_amount) && $discount_amount > 0)
            @php
                $subtotalAfterDiscount = max(0, (float)$subtotal - (float)$discount_amount);
            @endphp
            <div class="d-flex justify-content-between mb-2">
                <span class="small">
                    Discount
                    @if(!empty($coupon_name))
                        <span class="badge badge-light border ml-1 text-dark" style="font-size:10px;">{{ $coupon_name }}</span>
                    @endif
                    <span class="text-success font-weight-bold ml-1">(-{{ formatAmount($discount_amount) }})</span>
                </span>
                <strong class="small">{{ formatAmount($subtotalAfterDiscount) }}</strong>
            </div>
        @endif

        <div class="d-flex justify-content-between mb-3">
            <span class="small font-weight-bold">Total</span>
            <strong class="text-primary">{{ formatAmount($totalamount) }}</strong>
        </div>

        <a href="{{ route('cart') }}" class="btn btn-outline-primary btn-block rounded-pill">
            View Cart
        </a>

        <a href="{{ route('checkout') }}" class="btn btn-primary btn-block rounded-pill">
            Proceed to checkout
        </a>
    </div>
@else
    <!-- EMPTY CART -->
    <div class="text-center my-auto p-5">
        <i class="icon-shopping-cart text-muted mb-3" style="font-size:4rem; color: #bababa !important;"></i>
        <p class="mb-3">Your cart is empty!</p>
        <a href="{{ route('cart') }}" class="btn btn-primary rounded-pill">Shop now</a>
    </div>
@endif
