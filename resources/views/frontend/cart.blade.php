@extends('layouts.frontend')

@section('robots')
<meta name="robots" content="follow, noindex">
@endsection

@section('content')

<div class="ps-shopping">

    <!-- HERO -->
    <section class="hero-banner py-5 text-center"
        style="background:linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),url({{ URL::asset('frontend/img/slide1.jpg') }});background-size:cover;background-position:center;">
        <div class="container">
            <h1 class="text-white font-weight-bold mb-1">Shopping cart</h1>
            <p class="text-light mb-0">Buy, check out, and manage your items here</p>
        </div>
    </section>

    <div class="container py-5">

        <div class="my-4">
            <div class="row">

                @if(session()->has('alertsuccess'))
                    <div class="col-12">
                        <div class="alert alert-success">
                            {{ session()->get('alertsuccess') }}
                        </div>
                    </div>
                @endif

                @if(session()->has('alerterror'))
                    <div class="col-12">
                        <div class="alert alert-danger">
                            {{ session()->get('alerterror') }}
                        </div>
                    </div>
                @endif

                @if(!$cartitems->isEmpty())

                <!-- CART TABLE -->
                <div class="col-12 col-md-7 col-lg-8 mb-4">

                        <div class="ps-shopping__grid">
                            @php $subtotalamount=0; $totalamount=0; @endphp

                            @foreach($cartitems as $cartitem)
                            <div class="cart-item-card mb-3 border rounded p-3" data-cart-id="{{$cartitem->id}}"
                                data-product-id="{{$cartitem->product->id}}"
                                data-price="{{$cartitem->product->price}}"
                                data-discount-price="{{$cartitem->product->discountprice}}"
                                data-weight="{{$cartitem->product->weight}}"
                                data-weight-unit="{{$cartitem->product->weight_unit}}"
                                data-length="{{$cartitem->product->length}}"
                                data-width="{{$cartitem->product->width}}"
                                data-height="{{$cartitem->product->height}}"
                                data-size-unit="{{$cartitem->product->size_unit}}">
                                <!-- First Row: Image, Title, Actions -->
                                <div class="row align-items-center mb-3">
                                    <!-- Product Image -->
                                    <div class="col-12 col-sm-4 col-md-3 text-center mb-2 mb-sm-0">
                                        <a href="{{route('productdetail',$cartitem->product->slug) }}">
                                            <?php
                                                $thumbnailPath = 'uploads/product-thumbnail/'.$cartitem->product->productimage;
                                                $productPath = 'uploads/product/'.$cartitem->product->productimage;
                                                $thumbnailExists = Storage::disk('public')->exists($thumbnailPath);
                                                $productExists = Storage::disk('public')->exists($productPath);
                                                $imgtitle = $cartitem->product->productimagealttext ?: $cartitem->product->productname;

                                                // Determine the correct image path
                                                if ($thumbnailExists) {
                                                    $imagePath = 'storage/'.$thumbnailPath;
                                                } elseif ($productExists) {
                                                    $imagePath = 'storage/'.$productPath;
                                                } else {
                                                    // Fallback to placeholder image
                                                    $imagePath = 'frontend/img/no-image-placeholder.svg';
                                                }
                                            ?>
                                            <img src="{{ asset($imagePath) }}"
                                                 alt="{{$imgtitle}}"
                                                 class="img-fluid rounded"
                                                 style="max-width:150px;"
                                                 onerror="this.src='{{ asset('frontend/img/no-image-placeholder.svg') }}'">
                                        </a>
                                    </div>

                                    <!-- Product Details with Actions -->
                                    <div class="col-12 col-sm-8 col-md-9 mb-2 mb-sm-0">
                                        <h6 class="mb-2">{{$cartitem->product->productname}}</h6>
                                        @if($cartitem->optionname!='')
                                            <small class="text-muted d-block mb-2">Option: {{$cartitem->optionname}}</small>
                                        @endif

                                        <!-- Action Buttons -->
                                        <div class="action-buttons">
                                            @if(Auth::check())
                                            <a href="javascript:void(0)" data-id="{{$cartitem->id}}"
                                               class="btn btn-sm btn-soft-danger text-danger save-for-later-btn" title="Save for later">
                                                <i class="far fa-heart"></i> Save for later
                                            </a>
                                            @endif
                                            <a href="javascript:void(0)" data-id="{{$cartitem->id}}"
                                               class="btn btn-sm btn-soft-danger text-danger remove-cart-item-btn">
                                                <i class="fa fa-times"></i> Delete
                                            </a>
                                        </div>
                                        <div class="row align-items-center mt-3">
                                            <!-- Price -->
                                            <div class="col-12 col-sm-4 col-md-5 mb-2 mb-sm-0 ">
                                                <div class="price-display">
                                                    @auth
                                                        @if($cartitem->product->discountprice!='')
                                                            <div class="text-primary font-weight-bold">
                                                                {{ formatAmount($cartitem->product->discountprice) }} <small class="text-muted text-decoration-line-through">{{ formatAmount($cartitem->product->price) }}</small>
                                                            </div>
                                                        @else
                                                            <div class="font-weight-bold">{{ formatAmount($cartitem->product->price) }}</div>
                                                        @endif
                                                    @else
                                                        <div class="font-weight-bold">{{ formatAmount($cartitem->product->price) }}</div>
                                                    @endauth
                                                </div>
                                            </div>

                                            <!-- Quantity -->
                                            <div class="col-12 col-sm-4 col-md-4 mb-2 mb-sm-0 text-center">
                                                <div class="quantity-display">
                                                    <div class="input-group input-group-sm mx-auto" style="max-width: 120px;">
                                                        <div class="input-group-prepend">
                                                            <button class="btn btn-outline-secondary qty-decrease" type="button"
                                                                data-cart-id="{{$cartitem->id}}"><i class="fa fa-minus"></i></button>
                                                        </div>
                                                        <input type="text" class="form-control text-center qty-input"
                                                        data-cart-id="{{$cartitem->id}}"
                                                        value="{{$cartitem->qty}}" min="1">
                                                        <div class="input-group-append">
                                                            <button class="btn btn-outline-secondary qty-increase" type="button"
                                                                data-cart-id="{{$cartitem->id}}"><i class="fa fa-plus"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Subtotal -->
                                            <div class="col-12 col-sm-4 col-md-3 text-center text-md-right">
                                                <div class="subtotal-display">
                                                    <div class="font-weight-bold item-subtotal" data-cart-id="{{$cartitem->id}}">
                                                        @auth
                                                            @if($cartitem->product->discountprice!='')
                                                                @php $subtotalamount += $cartitem->product->discountprice * $cartitem->qty; @endphp
                                                                {{ formatAmount($cartitem->product->discountprice * $cartitem->qty) }}
                                                            @else
                                                                @php $subtotalamount += $cartitem->product->price * $cartitem->qty; @endphp
                                                                {{ formatAmount($cartitem->product->price * $cartitem->qty) }}
                                                            @endif
                                                        @else
                                                            @php $subtotalamount += $cartitem->product->price * $cartitem->qty; @endphp
                                                            {{ formatAmount($cartitem->product->price * $cartitem->qty) }}
                                                        @endauth

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            @php $totalamount = $subtotalamount; @endphp
                        </div>

                            <!-- COUPON + ACTIONS (UNCHANGED LOGIC) -->
                            <div class="ps-shopping__footer d-flex flex-wrap justify-content-between align-items-center mt-4">

                                <div class="ps-shopping__coupon mb-2">

                                    <div id="removecoupondiv"
                                        style="{{ Session::has('coupon') ? '' : 'display:none' }}">
                                        <button class="btn btn-outline-danger btn-sm"
                                                type="button" id="remove-coupon-btn">
                                            Remove coupon
                                        </button>
                                    </div>

                                    <div id="couponField"
                                        style="{{ Session::has('coupon') ? 'display:none' : '' }}">
                                        <div class="input-group">
                                            <input class="form-control" type="text"
                                                   placeholder="Coupon code" id="coupon_name">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary"
                                                        type="button" id="apply-coupon-btn">
                                                    Apply
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="ps-shopping__button mb-2">
                                    <a class="btn btn-outline-danger btn-sm" href="{{ route('clearcart') }}">
                                        Clear All
                                    </a>
                                </div>

                            </div>
                </div>

                <!-- TOTALS -->
                <div class="col-12 col-md-5 col-lg-4">
                    <div class="card shadow-sm sticky-top" style="top:150px;">
                        <div class="card-header bg-light font-weight-bold">
                            Cart totals
                        </div>
                        <div class="card-body">

                            <div id="couponCalField">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal</span>
                                    <strong>{{ formatAmount($subtotalamount) }}</strong>
                                </div>

                                @if(Session::has('coupon'))
                                    @php
                                        $couponname      = session('coupon.coupon_name');
                                        $discount_amount = session('coupon.discount_amount');
                                        $totalamount     = session('coupon.total_amount');
                                    @endphp
                                    <div class="d-flex justify-content-between mb-2 text-success">
                                        <span>Coupon ({{ $couponname }})</span>
                                        <strong>- {{ formatAmount($discount_amount) }}</strong>
                                    </div>
                                @endif

                                <div class="d-flex justify-content-between mb-2 text-muted small">
                                    <span>Shipping &amp; Tax</span>
                                    <span>Calculated at checkout</span>
                                </div>

                                <hr>

                                <div class="d-flex justify-content-between font-weight-bold">
                                    <span>Total Amount</span>
                                    @if($totalamount <= 0)
                                        <span class="text-success">
                                            FREE
                                        </span>
                                    @else
                                        <span class="text-primary">{{ formatAmount($totalamount) }}</span>
                                    @endif
                                </div>

                                @if($totalamount <= 0)
                                    <div class="text-muted small mt-1">
                                        <i class="fa fa-info-circle mr-1"></i>
                                        Products are free. Shipping will be added at checkout.
                                    </div>
                                @endif
                            </div>

                            <a class="btn btn-primary btn-block mt-3" href="{{ route('checkout') }}">
                                Proceed to checkout
                            </a>
                            <a class="btn btn-link btn-block" href="{{ route('homepage') }}">
                                Continue Shopping
                            </a>

                        </div>
                    </div>
                </div>

                @else
                <!-- EMPTY CART -->
                <div class="col-12">
                    <div class="empty-cart-state">
                        <i class="fa fa-shopping-cart"></i>
                        <h3 class="mb-3">Your cart is empty</h3>
                        <p class="text-muted mb-4">Looks like you haven't added any items to your cart yet.</p>
                        <a class="btn btn-primary btn-lg rounded-pill" href="{{ route('store') }}">
                            Start Shopping
                        </a>
                    </div>
                </div>
                @endif
            </div>

            <!-- SAVED FOR LATER -->
            @if(Auth::check() && isset($savedItems) && !$savedItems->isEmpty())
            <div class="saved-for-later-section">
                <h4 class="mb-3">
                    <i class="fa fa-heart text-danger mr-2"></i> Saved for Later ({{ $savedItems->total() }} items)
                </h4>
                    <div class="row">
                        @foreach($savedItems as $savedItem)
                        <div class="col-lg-3 col-md-4 mb-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <div>
                                        <?php
                                            $thumbnailPath = 'uploads/product-thumbnail/'.$savedItem->productimage;
                                            $productPath = 'uploads/product/'.$savedItem->productimage;
                                            $thumbnailExists = Storage::disk('public')->exists($thumbnailPath);
                                            $productExists = Storage::disk('public')->exists($productPath);
                                            $imgtitle = $savedItem->productimagealttext ?: $savedItem->productname;

                                            // Determine the correct image path
                                            if ($thumbnailExists) {
                                                $imagePath = 'storage/'.$thumbnailPath;
                                            } elseif ($productExists) {
                                                $imagePath = 'storage/'.$productPath;
                                            } else {
                                                // Fallback to placeholder image
                                                $imagePath = 'frontend/img/no-image-placeholder.svg';
                                            }
                                        ?>
                                        <img src="{{ asset($imagePath) }}"
                                             class="mr-3 rounded img-fluid border mb-3"
                                             alt="{{$imgtitle}}"
                                             onerror="this.src='{{ asset('frontend/img/no-image-placeholder.svg') }}'">
                                        <div>
                                            <h6><a href="{{ route('productdetail',$savedItem->slug) }}">{{ $savedItem->productname }}</a></h6>
                                            <small class="text-muted">Qty: {{$savedItem->qty}}</small>
                                            <div class="mt-2">
                                                <button class="btn btn-sm btn-outline-primary move-to-cart-btn" data-id="{{$savedItem->id}}">
                                                    Move to cart
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger ml-2 remove-saved-btn" data-id="{{$savedItem->id}}">
                                                    Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    {!! $savedItems->onEachSide(2)->links('pagination::bootstrap-custom', ['rounded' => true]) !!}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* =========================================================
   CART PAGE ENHANCED STYLING
   ========================================================= */
.ps-shopping {
    background: #f8fafc;
    min-height: 100vh;
}

/* Hero Banner Enhancement */
.hero-banner {
    background: linear-gradient(rgba(9, 88, 163, 0.85), rgba(0, 55, 104, 0.8)),
                url('{{ URL::asset('frontend/img/slide1.jpg') }}');
    background-size: cover;
    background-position: center;
    position: relative;
    overflow: hidden;
}

.hero-banner::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 20% 80%, rgba(255,255,255,0.1) 0%, transparent 50%);
}

.hero-banner .container {
    position: relative;
    z-index: 1;
}

.hero-banner h1 {
    font-weight: 700;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    letter-spacing: -0.5px;
}

.hero-banner p {
    font-size: 1.1rem;
    opacity: 0.95;
}

/* Cart Area Container */
.cartarea {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    border-radius: 24px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
    margin: 30px auto;
    padding: 2rem;
    position: relative;
}

/* Cart Item Cards */
.cart-item-card {
    background: #ffffff;
    border: none;
    border-radius: 16px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.cart-item-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
}

/* Product Image Enhancement */
.cart-item-card img {
    border-radius: 12px;
    transition: transform 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

/* Product Title Styling */
.cart-item-card h6 {
    font-weight: 600;
    color: var(--dark-dark);
    margin-bottom: 0.5rem;
    line-height: 1.4;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.btn-soft-primary {
    background: rgba(9, 88, 163, 0.1);
    color: var(--blue-600);
    border: 1px solid rgba(9, 88, 163, 0.2);
    border-radius: 8px;
    padding: 0.4rem 0.8rem;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-soft-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s ease;
}

.btn-soft-primary:hover {
    transform: translateY(-2px);
}

.btn-link.text-danger {
    color: #dc3545;
    font-weight: 500;
    border-radius: 8px;
    padding: 0.4rem 0.8rem;
    transition: all 0.3s ease;
}

.btn-link.text-danger:hover {
    background: rgba(220, 53, 69, 0.1);
    color: #c82333;
    transform: translateY(-2px);
}

/* Price Display */
.price-display .font-weight-bold {
    font-size: 1.25rem;
    color: var(--blue-600);
    font-weight: 700;
}

.price-display .text-danger {
    font-size: 1.25rem;
    font-weight: 700;
}

.price-display small {
    font-size: 0.875rem;
    color: var(--gray-400);
    font-weight: 400;
}

/* Form Controls */
.form-control {
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: var(--blue-600);
    box-shadow: 0 0 0 0.2rem rgba(9, 88, 163, 0.25);
}

/* Quantity Input Styling */
.quantity-display .input-group {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.quantity-display .btn-outline-secondary {
    background: var(--gray-100);
    border: none;
    color: var(--text-color);
    transition: all 0.2s ease;
    border-radius: 0;
}

.quantity-display .btn-outline-secondary:hover {
    background: var(--blue-600);
    color: white;
}

.quantity-display .form-control {
    border: none;
    background: white;
    text-align: center;
    font-weight: 600;
    color: var(--dark-dark);
    border-radius: 0;
}

/* Subtotal Display */
.subtotal-display .font-weight-bold {
    font-size: 1.1rem;
    color: var(--dark-dark);
    font-weight: 600;
}

/* Cart Totals Card */
.card.shadow-sm.sticky-top {
    border: none;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.card-header.bg-light {
    background: var(--blue-600) !important;
    color: white;
    font-weight: 600;
    font-size: 1.1rem;
    border: none;
    padding: 1.2rem;
}

.card-body {
    padding: 1.5rem;
    background: white;
}

/* Coupon Section */
.ps-shopping__coupon .input-group {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.ps-shopping__coupon .form-control {
    border: none;
    padding: 0.8rem 1rem;
    font-size: 0.95rem;
    border-radius: 0;
}

.ps-shopping__coupon .btn-primary {
    background: var(--blue-600);
    border: none;
    font-weight: 500;
    transition: all 0.3s ease;
    border-radius: 0;
    padding: 0 1rem;
}

.ps-shopping__coupon .btn-primary:hover {
    background: var(--blue-700);
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(9, 88, 163, 0.3);
}

/* Clear All Button */
.btn-outline-danger {
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-weight: 500;
    transition: all 0.3s ease;
    border: 1px solid #dc3545;
}

.btn-outline-danger:hover {
    background: #dc3545;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.2);
    border-color: #dc3545;
}

/* Checkout Button */
.btn-block.btn-primary {
    background: var(--blue-600);
    border: none;
    border-radius: 12px;
    padding: 1rem;
    font-weight: 600;
    font-size: 1rem;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.btn-block.btn-primary:hover {
    background: var(--blue-700);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(9, 88, 163, 0.3);
}

/* Continue Shopping Button */
.btn-link.btn-block {
    color: var(--blue-600);
    font-weight: 500;
    text-decoration: none;
    padding: 0.8rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.btn-link.btn-block:hover {
    background: rgba(9, 88, 163, 0.1);
    text-decoration: none;
    transform: translateY(-1px);
}

/* Empty Cart State */
.empty-cart-state {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.empty-cart-state i {
    font-size: 4rem;
    color: var(--gray-300);
    margin-bottom: 1.5rem;
    opacity: 0.6;
}

/* Saved for Later Section */
.saved-for-later-section {
    margin-top: 3rem;
    padding: 2rem;
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.saved-for-later-section h4 {
    color: var(--dark-dark);
    font-weight: 600;
    margin-bottom: 1.5rem;
}

.saved-for-later-section .card {
    border: none;
    border-radius: 12px;
    transition: all 0.3s ease;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.saved-for-later-section .card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
}

.saved-for-later-section .card img {
    border-radius: 8px;
    transition: transform 0.3s ease;
}

.saved-for-later-section .card:hover img {
    transform: scale(1.05);
}

.saved-for-later-section .btn-outline-primary {
    border-radius: 8px;
    border: 1px solid var(--blue-600);
    color: var(--blue-600);
    transition: all 0.3s ease;
}

.saved-for-later-section .btn-outline-primary:hover {
    background: var(--blue-600);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(9, 88, 163, 0.3);
}

.saved-for-later-section .btn-outline-danger {
    border-radius: 8px;
    border: 1px solid #dc3545;
    color: #dc3545;
    transition: all 0.3s ease;
}

.saved-for-later-section .btn-outline-danger:hover {
    background: #dc3545;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
}

/* Responsive Design */
@media (max-width: 768px) {
    .cartarea {
        margin: 20px 10px;
        padding: 1rem;
        border-radius: 16px;
    }

    .cart-item-card {
        padding: 1rem;
        margin-bottom: 1rem;
    }

    .hero-banner h1 {
        font-size: 1.8rem;
    }

    .action-buttons {
        justify-content: center;
    }

    .card.shadow-sm.sticky-top {
        position: relative !important;
        top: 0 !important;
        margin-top: 1rem;
    }
}

@media (max-width: 576px) {
    .cart-item-card .row {
        text-align: center;
    }

    .cart-item-card .input-group {
        max-width: 120px;
        margin: 0 auto;
    }

    .btn-soft-primary, .btn-link {
        display: inline-block;
        margin: 2px;
        font-size: 0.8rem;
    }

    .cart-item-card .col-md-6:last-child {
        text-align: center !important;
        margin-top: 10px;
    }

    .hero-banner {
        padding: 2rem 1rem;
    }

    .hero-banner h1 {
        font-size: 1.5rem;
    }

    .hero-banner p {
        font-size: 1rem;
    }
}

/* Loading States */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* Animation for cart items */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.cart-item-card {
    animation: slideIn 0.4s ease-out;
}

/* Custom scrollbar for cart area */
.ps-shopping__content::-webkit-scrollbar {
    width: 6px;
}

.ps-shopping__content::-webkit-scrollbar-track {
    background: var(--gray-100);
    border-radius: 3px;
}

.ps-shopping__content::-webkit-scrollbar-thumb {
    background: var(--blue-400);
    border-radius: 3px;
}

.ps-shopping__content::-webkit-scrollbar-thumb:hover {
    background: var(--blue-500);
}
</style>
@endpush
@push('scripts')
<script>
$(document).ready(function() {
    // Store user auth status for JavaScript use
    var isAuthenticated = {{ auth()->check() ? '1' : '0' }};


    // Save for later functionality
    $(document).on('click', '.save-for-later-btn', function() {
        var cartId = $(this).data('id');
        var btn = $(this);

        $.ajax({
            url: '{{ route("cart.save-for-later", "") }}/' + cartId,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if(response.success) {
                    toastr.success('Item saved for later');
                    location.reload();
                } else {
                    toastr.error(response.message || 'Error saving item for later');
                }
            },
            error: function() {
                toastr.error('Error occurred while saving item for later');
            }
        });
    });

    // Apply coupon functionality
    $(document).on('click', '#apply-coupon-btn', function() {
        var couponCode = $('#coupon_name').val().trim();

        if(!couponCode) {
            toastr.warning('Please enter a coupon code');
            return;
        }

        $.ajax({
            url: '{{ route("coupon-apply") }}',
            type: 'POST',
            data: {
                coupon_name: couponCode,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if(response.success) {
                    toastr.success('Coupon applied successfully');
                    // Update UI without page reload
                    $('#couponField').hide();
                    $('#removecoupondiv').show();
                    $('#coupon_name').val('');
                    updateCartTotals();
                    // Refresh mini cart to show coupon
                    $('.cart-contents').load("{{ route('cart.contents') }}");
                } else {
                    console.log(response);
                    toastr.error(response.message || 'Error applying coupon');
                }
            },
            error: function() {
                toastr.error('Error occurred while applying coupon');
            }
        });
    });

    // Remove coupon functionality
    $(document).on('click', '#remove-coupon-btn', function() {
        $.ajax({
            url: '{{ route("coupon-remove") }}',
            type: 'GET',
            success: function(response) {
                if(response.success) {
                    toastr.success('Coupon removed successfully');
                    // Update UI without page reload
                    $('#removecoupondiv').hide();
                    $('#couponField').show();
                    updateCartTotals();
                    // Refresh mini cart to remove coupon display
                    $('.cart-contents').load("{{ route('cart.contents') }}");
                } else {
                    toastr.error(response.message || 'Error removing coupon');
                }
            },
            error: function() {
                toastr.error('Error occurred while removing coupon');
            }
        });
    });

    // Move to cart functionality
    $(document).on('click', '.move-to-cart-btn', function() {
        var savedId = $(this).data('id');
        var btn = $(this);

        $.ajax({
            url: '{{ route("cart.move-to-cart", "") }}/' + savedId,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if(response.success) {
                    toastr.success('Item moved to cart');
                    location.reload();
                } else {
                    toastr.error(response.message || 'Error moving item to cart');
                }
            },
            error: function() {
                toastr.error('Error occurred while moving item to cart');
            }
        });
    });

    // Remove saved for later item functionality
    $(document).on('click', '.remove-saved-btn', function (e) {
        e.preventDefault();

        const savedId = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: 'Do you want to remove this item from saved items?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("cart.remove-saved", ":id") }}'.replace(':id', savedId),
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        if (response.success) {
                            toastr.success('Item removed successfully');
                            location.reload();
                        } else {
                            toastr.error(response.message || 'Error removing saved item');
                        }
                    },
                    error: function () {
                        toastr.error('Error occurred while removing saved item');
                    }
                });
            }
        });
    });


    // Remove cart item functionality
    $(document).on('click', '.remove-cart-item-btn', function(e) {
        e.preventDefault();

        const cartId = $(this).data('id');
        const btn = $(this);
        const card = btn.closest('.cart-item-card');

        $.ajax({
            url: '{{ route("removecartitem", ":id") }}'.replace(':id', cartId),
            type: 'GET',
            data: {
                _token: '{{ csrf_token() }}'
            },
            beforeSend: function() {
                btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Deleting...');
            },
            success: function(response) {
                if(response.success) {
                    toastr.success(response.success);

                    // Get product ID from the cart item card before removing it
                    var productId = card.data('product-id');

                    // Remove corresponding data-storeproduct element from store page
                    $('[data-storeproduct="' + productId + '"]').remove();

                    card.fadeOut(300, function() {
                        $(this).remove();
                        updateCartTotals();
                        refreshcart(response);

                        // Check if cart is empty after removal
                        if($('.ps-shopping__grid .cart-item-card').length === 0) {
                            // Only 1 item left (which is being removed), show empty cart message
                            $('.ps-shopping__grid').closest('.col-md-8').hide();
                            $('.col-md-4').hide();
                            $('.row').append('<div class="col-12 text-center py-5"><div><i class="fa fa-shopping-cart text-muted display-2 text-soft-primary mb-4"></i></div><a class="btn btn-primary" href="{{ route("homepage") }}">Continue To Shopping</a></div>');
                        }
                    });

                    // Remove corresponding data-storeproduct element from store page
                    $('[data-storeproduct="' + productId + '"]').remove();
                } else {
                    toastr.error('Error removing item from cart');
                    btn.prop('disabled', false).html('<i class="fa fa-times"></i> Delete');
                }
            },
            error: function() {
                toastr.error('Error occurred while removing item');
                btn.prop('disabled', false).html('<i class="fa fa-times"></i> Delete');
            }
        });
    });

    // Update cart totals after item removal
    function updateCartTotals() {
        $.ajax({
            url: '{{ route("cart.get-totals") }}',
            type: 'GET',
            success: function(response) {
                if(response.success) {
                    $('#couponCalField').html(response.totals_html);
                }
            },
            error: function() {
                // Fallback: reload page if totals update fails
                location.reload();
            }
        });
    }

    // Quantity decrease functionality
    $(document).on('click', '.qty-decrease', function() {
        var cartId = $(this).data('cart-id');
        var input = $(this).closest('.input-group').find('.qty-input');
        var currentValue = parseInt(input.val()) || 1;
        var minValue = parseInt(input.attr('min')) || 1;

        if(currentValue > minValue) {
            var newValue = currentValue - 1;
            input.val(newValue);
            updateCartItemQuantity(cartId, newValue);
        }
    });

    // Quantity increase functionality
    $(document).on('click', '.qty-increase', function() {
        var cartId = $(this).data('cart-id');
        var input = $(this).closest('.input-group').find('.qty-input');
        var currentValue = parseInt(input.val()) || 1;
        var maxValue = parseInt(input.attr('max')) || 999;

        if(currentValue < maxValue) {
            var newValue = currentValue + 1;
            input.val(newValue);
            updateCartItemQuantity(cartId, newValue);
        }
    });

    // Manual quantity input change
    $(document).on('change', '.qty-input', function() {
        var cartId = $(this).data('cart-id');
        var newValue = parseInt($(this).val()) || 1;
        var minValue = parseInt($(this).attr('min')) || 1;

        if(newValue < minValue) {
            newValue = minValue;
            $(this).val(newValue);
        }

        updateCartItemQuantity(cartId, newValue);
    });

    // Update cart item quantity via AJAX
    function updateCartItemQuantity(cartId, quantity) {
        // Update item subtotal immediately for better UX
        var card = $('.cart-item-card[data-cart-id="' + cartId + '"]');
        var price = parseFloat(card.data('price'));
        var discountPrice = parseFloat(card.data('discount-price')) || 0;

        // Apply same auth/guest logic as Blade template
        var actualPrice;
        if (isAuthenticated == '1') {
            // For authenticated users: use discount price if available
            actualPrice = discountPrice > 0 ? discountPrice : price;
        } else {
            // For guest users: always use regular price
            actualPrice = price;
        }

        var newSubtotal = actualPrice * quantity;

        $('.item-subtotal[data-cart-id="' + cartId + '"]').text(formatAmount(newSubtotal));

        var formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('quantity[' + cartId + ']', quantity);

        $.ajax({
            url: '{{ route("updatecart") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function() {
                // Show loading state
                $('.qty-decrease, .qty-increase').prop('disabled', true);
            },
            success: function(response) {
                if(response.redirect) {
                    // If response contains redirect, reload the page
                    location.reload();
                } else {
                    // Update totals and cart count
                    updateCartTotals();
                    // Get updated cart count via AJAX
                    $.get('{{ route("cart.count") }}', function(data) {
                        refreshcart({cartCount: data.count});
                    });
                }
            },
            error: function() {
                toastr.error('Error updating quantity');
                location.reload(); // Fallback to page reload
            },
            complete: function() {
                // Re-enable buttons
                $('.qty-decrease, .qty-increase').prop('disabled', false);
            }
        });
    }

    // Format amount function (matching PHP formatAmount)
    function formatAmount(amount) {
        return '₹' + amount.toFixed(2);
    }
});
</script>
@endpush

