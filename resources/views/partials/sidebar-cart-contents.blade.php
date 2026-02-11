
@php
    $cartItems = \App\Models\Cart::with('product')
        ->where('sessionid', Session::getId())
        ->get();

    $subtotal = 0;
    foreach ($cartItems as $item) {
        if (!auth()->check()) {
            $price = !empty($item->product->price) ? $item->product->price : $item->product->discountprice;
        } else {
            $price = $item->product->getCustomerDiscountPrice() ?: $item->product->getCustomerPrice();
        }
        $subtotal += $price * $item->qty;
    }
    $subtotal = $subtotal ?? 0;

    // Check for coupon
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
                if (!auth()->check()) {
                    $price = !empty($item->product->price) ? $item->product->price : $item->product->discountprice;
                } else {
                    $price = $item->product->getCustomerDiscountPrice() ?: $item->product->getCustomerPrice();
                }
                $lineTotal = $price * $item->qty;
            @endphp

            <div class="media{{ $loop->last ? '': ' border-bottom mb-3' }}" data-cartproduct="{{ $item->product->id }}">
                <!-- IMAGE -->
                <img src="{{ url('storage/uploads/product/' . $item->product->productimage) }}"
                    class="rounded mr-3 border" style="width:56px;height:56px;object-fit:cover">
                <!-- CONTENT -->
                <div class="media-body">
                    <div class="d-flex justify-content-between">
                        <a href="{{ url('product/' . $item->product->slug) }}" class="mb-1 small pr-4 cart-item-text">
                            {{ $item->product->productname }}
                        </a>
                        <a href="#" class="small pr-3 remove-cartitem" data-row-id="{{ $item->id }}" data-removeproduct="{{ $item->product->id }}">
                            <i class="fa fa-trash-alt text-danger"></i>
                        </a>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pb-2">
                        <div class="small text-success">
                            @if (!auth()->check())
                                @php
                                    $displayPrice = !empty($item->product->price) ? $item->product->price : $item->product->discountprice;
                                @endphp
                                {{ formatAmount($displayPrice) }}
                            @else
                                @if ($item->product->getCustomerDiscountPrice())
                                    <span>{{ formatAmount($item->product->getCustomerDiscountPrice()) }}</span>
                                @else
                                    {{ formatAmount($item->product->getCustomerPrice()) }}
                                @endif
                            @endif
                            <i class="fa fa-times"></i> {{ $item->qty }}
                        </div>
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

        @if(Session::has('coupon'))
            <div class="d-flex justify-content-between mb-2 text-success">
                <span class="small">Coupon ({{ $coupon_name }})</span>
                <strong class="small">-{{ formatAmount($discount_amount) }}</strong>
            </div>
        @endif

        <div class="d-flex justify-content-between mb-3">
            <span class="small font-weight-bold">Total</span>
            <strong class="text-primary">{{ formatAmount($totalamount) }}</strong>
        </div>

        <a href="{{ route('cart') }}" class="btn btn-outline-primary btn-block rounded-pill">
            View Cart
        </a>

        <a href="{{ route('checkout') }}" class="btn btn-primary btn-block rounded-pill mb-2">
            Proceed to checkout
        </a>
    </div>
@else
    <!-- EMPTY CART -->
    <div class="text-center my-auto p-5">
        <i class="fa fa-shopping-cart text-muted mb-3" style="font-size:4rem; color: #bababa !important;"></i>
        <p class="mb-3">Your cart is empty!</p>
        <a href="{{ route('store') }}" class="btn btn-primary rounded-pill">Shop now</a>
    </div>
@endif
