@extends('layouts.frontend')

@section('robots')
<meta name="robots" content="follow, noindex">
@endsection

@section('content')

<div class="ps-shopping">

    <!-- HERO -->
     {{--
        <section class="hero-banner py-5 text-center"
            style="background:linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),url({{ URL::asset('frontend/img/slide1.jpg') }});background-size:cover;background-position:center;">
            <div class="container">
                <h1 class="text-white font-weight-bold mb-1">Shopping cart</h1>
                <p class="text-light mb-0">Buy, check out, and manage your items here</p>
            </div>
        </section>
    --}}

    <div class="container py-4">

        <!-- PAGE HEADER & BREADCRUMBS -->
        <div class="my-0">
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

                        <div class="cart-lines-panel">
                            <div class="cart-lines-panel__head d-flex justify-content-between align-items-center">
                                <span class="cart-lines-panel__label">Order items</span>
                                <span class="badge badge-light border text-muted font-weight-normal">{{ $cartitems->count() }} {{ $cartitems->count() === 1 ? 'item' : 'items' }}</span>
                            </div>
                            <div class="cart-lines-wrap">
                            @php $subtotalamount=0; $totalamount=0; @endphp

                            @foreach($cartitems as $cartitem)
                            @php
                                $cartQtyCap = 100000;
                                $qtyMaxLine = null;
                                if ($cartitem->product->isStockTracked() && ! $cartitem->product->allowsBackorders()) {
                                    $othersQty = $cartitems->where('productid', $cartitem->productid)->where('id', '!=', $cartitem->id)->sum('qty');
                                    $cap       = (int) $cartitem->product->stock_quantity - (int) $othersQty;
                                    $qtyMaxLine = $cap >= 1 ? $cap : 1;
                                }
                                $qtyMaxEffective = $cartQtyCap;
                                if ($qtyMaxLine !== null) {
                                    $qtyMaxEffective = min($cartQtyCap, $qtyMaxLine);
                                }
                                $lineOOS = $cartitem->product->isOutOfStock();
                                $lineLow = !$lineOOS && $cartitem->product->isStockTracked() && (int) $cartitem->product->stock_quantity <= 5;
                                $thumbnailPath = 'uploads/product-thumbnail/'.$cartitem->product->productimage;
                                $productPath = 'uploads/product/'.$cartitem->product->productimage;
                                $thumbnailExists = Storage::disk()->exists($thumbnailPath);
                                $productExists = Storage::disk()->exists($productPath);
                                $imgtitle = $cartitem->product->productimagealttext ?: $cartitem->product->productname;
                                if ($thumbnailExists) {
                                    $imagePath = Storage::disk()->url($thumbnailPath);
                                } elseif ($productExists) {
                                    $imagePath = Storage::disk()->url($productPath);
                                } else {
                                    $imagePath = asset('frontend/img/no-image-placeholder.svg');
                                }
                            @endphp
                            <div class="cart-item-card cart-line-row"                                 data-cart-id="{{$cartitem->id}}"
                                data-product-id="{{$cartitem->product->id}}"
                                data-price="{{$cartitem->product->price}}"
                                data-discount-price="{{$cartitem->product->discountprice}}"
                                data-qty-tiers='@json($cartitem->product->qty_discount_tiers ?? [])'
                                data-stock-max="{{ $qtyMaxEffective }}"
                                data-weight="{{$cartitem->product->weight}}"
                                data-weight-unit="{{$cartitem->product->weight_unit}}"
                                data-length="{{$cartitem->product->length}}"
                                data-width="{{$cartitem->product->width}}"
                                data-height="{{$cartitem->product->height}}"
                                data-size-unit="{{$cartitem->product->size_unit}}">
                                <div class="cart-line-row__inner d-flex">
                                    <a href="{{ route('productdetail', $cartitem->product->slug) }}" class="cart-line-thumb flex-shrink-0">
                                        <img src="{{ $imagePath }}" alt="{{ $imgtitle }}" class="cart-line-thumb__img">
                                    </a>
                                    <div class="cart-line-body flex-grow-1 min-w-0">
                                        <div class="cart-line-header d-flex justify-content-between align-items-start">
                                            <div class="cart-line-header__main min-w-0 pr-md-2">
                                                <a href="{{ route('productdetail', $cartitem->product->slug) }}" class="cart-line-title">{{ $cartitem->product->productname }}</a>
                                                @if($cartitem->optionname != '')
                                                    <div class="cart-line-option text-muted small">Option: {{ $cartitem->optionname }}</div>
                                                @endif
                                                @if(!empty($cartitem->accessories_label))
                                                    <div class="cart-line-option text-muted small">Accessories: {{ $cartitem->accessories_label }}</div>
                                                @endif
                                                <div class="cart-line-badges mt-1">
                                                    @if($lineOOS)
                                                        <span class="cart-stock-badge cart-stock-badge--oos">Out of stock</span>
                                                    @elseif(!empty($cartitem->includes_backorder_qty))

                                                    @elseif($lineLow)
                                                        <span class="cart-stock-badge cart-stock-badge--low">{{ (int) $cartitem->product->stock_quantity }} left in stock</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="cart-line-actions text-md-right">
                                                <a href="javascript:void(0)" data-id="{{ $cartitem->id }}" class="cart-line-link cart-line-link--pill save-for-later-btn" title="Save for later">
                                                    <i class="icon-bookmark" aria-hidden="true"></i> <span class="cart-line-link__text"><span class="d-md-none">Save</span><span class="d-none d-md-inline">Save for later</span></span>
                                                </a>
                                                <a href="javascript:void(0)" data-id="{{ $cartitem->id }}" class="cart-line-link cart-line-link--pill cart-line-link--danger remove-cart-item-btn" title="Remove">
                                                    <i class="icon-trash-alt" aria-hidden="true"></i> <span class="cart-line-link__text">Remove</span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="cart-line-grid d-flex flex-wrap align-items-center">
                                            <div class="cart-line-price">
                                                @php
                                                    $pctLine = (float) ($cartitem->qty_discount_percent_applied ?? 0);
                                                    $unitEff = (float) ($cartitem->unit_price_effective ?? 0);
                                                    $unitBefore = (float) ($cartitem->unit_price_before_qty_discount ?? 0);
                                                @endphp
                                                @if ($pctLine > 0 && $unitEff >= 0)
                                                    <span class="cart-line-price__sale">{{ formatAmount($unitEff) }}</span>
                                                    @if ($unitBefore > $unitEff)
                                                        <span class="cart-line-price__was text-muted text-decoration-line-through small ml-1">{{ formatAmount($unitBefore) }}</span>
                                                    @endif
                                                    <div class="small text-success">Volume {{ rtrim(rtrim(number_format($pctLine, 2, '.', ''), '0'), '.') }}% off</div>
                                                @else
                                                    @auth
                                                        @if($cartitem->product->discountprice != '')
                                                            <span class="cart-line-price__sale">{{ formatAmount($cartitem->product->discountprice) }}</span>
                                                            <span class="cart-line-price__was text-muted text-decoration-line-through small ml-1">{{ formatAmount($cartitem->product->price) }}</span>
                                                        @else
                                                            <span class="cart-line-price__val">{{ formatAmount($cartitem->product->price) }}</span>
                                                        @endif
                                                    @else
                                                        <span class="cart-line-price__val">{{ formatAmount($cartitem->product->price) }}</span>
                                                    @endauth
                                                @endif
                                            </div>
                                            <div class="cart-line-qty">
                                                <div class="cart-qty-stepper" role="group" aria-label="Quantity">
                                                    <button type="button" class="cart-qty-stepper__btn qty-decrease" data-cart-id="{{ $cartitem->id }}" aria-label="Decrease quantity">−</button>
                                                    <input type="number" class="cart-qty-stepper__input qty-input"
                                                        data-cart-id="{{ $cartitem->id }}"
                                                        value="{{ min($cartitem->qty, $qtyMaxEffective) }}" min="1"
                                                        max="{{ $qtyMaxEffective }}"
                                                        inputmode="numeric" aria-label="Quantity">
                                                    <button type="button" class="cart-qty-stepper__btn qty-increase" data-cart-id="{{ $cartitem->id }}" aria-label="Increase quantity">+</button>
                                                </div>
                                            </div>
                                            <div class="cart-line-total text-md-right">
                                                <span class="text-muted small d-md-none mr-1">Line</span>
                                                <span class="font-weight-semibold item-subtotal text-dark" data-cart-id="{{ $cartitem->id }}">
                                                    @php $subtotalamount += (float) ($cartitem->line_subtotal_usd ?? 0); @endphp
                                                    {{ formatAmount($cartitem->line_subtotal_usd ?? 0) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            @php $totalamount = $subtotalamount; @endphp
                            </div>
                        </div>

                            <!-- Coupon + clear cart toolbar (same structure on all breakpoints; mobile stacks) -->
                            <div class="cart-toolbar mt-3">
                                <div class="cart-toolbar__coupon">
                                    <label class="cart-toolbar__label d-block mb-2" for="coupon_name">Promo code</label>
                                    <div id="removecoupondiv" class="cart-coupon-applied mb-0" style="{{ Session::has('coupon') ? '' : 'display:none' }}">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between cart-coupon-applied__inner">
                                            <span class="small text-success mb-0 mr-2"><i class="icon-check-circle mr-1"></i>Coupon applied</span>
                                            <button class="btn btn-sm btn-outline-danger rounded-pill flex-shrink-0" type="button" id="remove-coupon-btn">Remove coupon</button>
                                        </div>
                                    </div>
                                    <div id="couponField" class="cart-coupon-row" style="{{ Session::has('coupon') ? 'display:none' : '' }}">
                                        <input class="form-control cart-coupon-row__input" type="text" placeholder="Enter coupon code" id="coupon_name" autocomplete="off" aria-label="Coupon code">
                                        <button class="btn btn-primary cart-coupon-row__apply" type="button" id="apply-coupon-btn">Apply</button>
                                    </div>
                                </div>
                                <div class="cart-toolbar__actions">
                                    <span class="cart-toolbar__label d-block mb-2">Cart</span>
                                    <button type="button" class="btn btn-outline-secondary btn-block cart-toolbar__clear js-clear-cart-btn" id="clear-cart-btn">
                                        <i class="icon-trash-alt mr-2"></i>Clear cart
                                    </button>
                                </div>
                            </div>
                </div>

                <!-- TOTALS -->
                <div class="col-12 col-md-5 col-lg-4">
                    <div class="card shadow-sm sticky-top" style="top:150px;">
                        <div class="card-header bg-light font-weight-bold">
                            Cart Total
                        </div>
                        <div class="card-body">
                            <div id="couponCalField">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal</span>
                                    <strong>{{ formatAmount($subtotalamount) }}</strong>
                                </div>

                                @if(Session::has('coupon'))
                                    @php
                                        $couponname            = session('coupon.coupon_name');
                                        $discount_amount       = session('coupon.discount_amount');
                                        $subtotalAfterDiscount = max(0, (float)$subtotalamount - (float)$discount_amount);
                                        $totalamount           = session('coupon.total_amount');
                                    @endphp
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>
                                            Discount
                                            @if(!empty($couponname))
                                                <span class="badge badge-light border ml-1 text-dark" style="font-size:11px;">
                                                    {{ $couponname }}
                                                </span>
                                            @endif
                                            <span class="text-success font-weight-bold ml-1">(-{{ formatAmount($discount_amount) }})</span>
                                        </span>
                                        <strong>{{ formatAmount($subtotalAfterDiscount) }}</strong>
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
                                        <i class="icon-info-circle mr-1"></i>
                                        Products are free. Shipping will be added at checkout.
                                    </div>
                                @endif
                            </div>

                            <a class="btn btn-primary btn-block mt-3" href="{{ route('checkout') }}">
                                Proceed to checkout
                            </a>
                            <a class="btn btn-link btn-block border" href="{{ route('homepage') }}">
                                Continue Shopping
                            </a>

                        </div>
                    </div>
                </div>
                @else
                <!-- EMPTY CART STATE -->
                <div class="col-12">
                    <div class="mb-5">
                        <div class="cart-empty-state mx-auto text-center">
                            <div class="cart-empty-state__visual">
                                <span class="cart-empty-state__ring"></span>
                                <svg width="42" height="42" viewBox="0 0 24 24" fill="#0958a3" class="cart-empty-state__icon-svg" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16 7V6C16 3.79086 14.2091 2 12 2C9.79086 2 8 3.79086 8 6V7H4.5C3.67157 7 3 7.67157 3 8.5L3.7 18.8C3.78 20.05 4.82 21 6.07 21H17.93C19.18 21 20.22 20.05 20.3 18.8L21 8.5C21 7.67157 20.3284 7 19.5 7H16ZM10 6C10 4.89543 10.8954 4 12 4C13.1046 4 14 4.89543 14 6V7H10V6ZM9 10C9 10.5523 8.55228 11 8 11C7.44772 11 7 10.5523 7 10C7 9.44772 7.44772 9 8 9C8.55228 9 9 9.44772 9 10ZM17 10C17 10.5523 16.5523 11 16 11C15.4477 11 15 10.5523 15 10C15 9.44772 15.4477 9 16 9C16.5523 9 17 9.44772 17 10Z"/>
                                </svg>
                            </div>
                            <h2 class="cart-empty-state__title">Your cart is empty</h2>
                            <p class="cart-empty-state__lead text-muted">When you add products, they will show up here. <br>Browse the store to find what you need.</p>
                            <div class="cart-empty-state__actions d-flex justify-content-center">
                                <div class="cart-empty-actions-nav">
                                    <a href="{{ route('store') }}" class="cart-empty-nav-btn cart-empty-nav-btn--active">
                                        <i class="icon-store mr-1"></i>
                                        Browse the store
                                    </a>
                                    @guest
                                        <a href="{{ route('login') }}" class="cart-empty-nav-btn">
                                            <i class="icon-user mr-1"></i>
                                            Sign in
                                        </a>
                                    @else
                                        <a href="{{ route('homepage') }}" class="cart-empty-nav-btn">
                                            Back to home
                                        </a>
                                    @endguest
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            @auth
            @php
                $savedCount = isset($savedItems) && method_exists($savedItems, 'total') ? (int) $savedItems->total() : (isset($savedItems) ? count($savedItems) : 0);
                $buyAgainCount = isset($buyAgainProducts) && method_exists($buyAgainProducts, 'total') ? (int) $buyAgainProducts->total() : (isset($buyAgainProducts) ? count($buyAgainProducts) : 0);
                $showAuxSection = !$cartitems->isEmpty() || $savedCount > 0 || $buyAgainCount > 0;
                $defaultTab = ($savedCount > 0) ? 'saved' : (($buyAgainCount > 0) ? 'buyagain' : 'saved');
            @endphp

            @if($showAuxSection)
            <div class="cart-aux-wrapper mt-5 mb-4" id="cartAuxTabsSection">
                <div class="cart-aux-card">
                    <div class="cart-aux-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
                    <div class="mb-2 mb-md-0">
                        <h4 class="cart-aux-title font-weight-bold mb-1 d-flex align-items-center">
                            @if($defaultTab === 'buyagain')
                                Buy Again
                            @else
                                Saved Items &amp; Quick Reorder
                            @endif
                        </h4>
                        <p class="text-muted small mb-0">Quickly reorder past purchases or move saved items into your cart.</p>
                    </div>
                    <ul class="nav nav-pills cart-aux-nav" id="cartAuxTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $defaultTab === 'saved' ? 'active' : '' }}" id="cart-tab-saved-link" data-toggle="tab" href="#cart-tab-saved" role="tab" aria-controls="cart-tab-saved" aria-selected="{{ $defaultTab === 'saved' ? 'true' : 'false' }}">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1">
                                    <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                                </svg>
                                <span>Saved for later</span>
                                <span class="cart-aux-badge">{{ $savedCount }}</span>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $defaultTab === 'buyagain' ? 'active' : '' }}" id="cart-tab-buy-link" data-toggle="tab" href="#cart-tab-buyagain" role="tab" aria-controls="cart-tab-buyagain" aria-selected="{{ $defaultTab === 'buyagain' ? 'true' : 'false' }}">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1">
                                    <polyline points="1 4 1 10 7 10"></polyline>
                                    <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
                                </svg>
                                <span>Buy again</span>
                                <span class="cart-aux-badge">{{ $buyAgainCount }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
                    <div class="tab-content" id="cartAuxTabContent">
                        <!-- TAB 1: SAVED FOR LATER -->
                        <div class="tab-pane fade {{ $defaultTab === 'saved' ? 'show active' : '' }}" id="cart-tab-saved" role="tabpanel" aria-labelledby="cart-tab-saved-link">
                            @if(isset($savedItems) && !$savedItems->isEmpty())
                            <div class="row">
                                @foreach($savedItems as $savedItem)
                                @php
                                    $exists = Storage::disk()->exists('uploads/product-thumbnail/' . $savedItem->productimage);
                                    $imgtitle = $savedItem->productimagealttext ?: $savedItem->productname;
                                    $imgSrc = ($exists && $savedItem->productimage)
                                        ? Storage::disk()->url('uploads/product-thumbnail/' . $savedItem->productimage)
                                        : Storage::disk()->url('uploads/product/' . $savedItem->productimage);
                                    $sq = $savedItem->stock_quantity;
                                    $stockTracked = !is_null($sq);
                                    $allowsBoSaved = isset($savedItem->allow_backorders) ? (bool) $savedItem->allow_backorders : true;
                                    $isOOS = $stockTracked && (int) $sq === 0 && ! $allowsBoSaved;
                                    $isLow = !$isOOS && $stockTracked && (int) $sq <= 5;
                                    $hidePrice = !empty($savedItem->hideprice);
                                @endphp
                                <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                                    <div class="pc {{ $isOOS ? 'pc--oos' : '' }}">
                                        <button type="button" class="pc__wish toggle-favorite" data-product="{{ $savedItem->pid }}"
                                                title="{{ !empty($savedItem->favorited) ? 'Remove from wishlist' : 'Add to wishlist' }}">
                                            <i class="{{ !empty($savedItem->favorited) ? 'fas text-danger' : 'far' }} icon-heart-o favorite-icon"></i>
                                        </button>
                                        <a href="{{ route('productdetail', $savedItem->slug) }}" class="pc__media">
                                            @if($isOOS)
                                                <span class="pc__oos-badge">Out of stock</span>
                                            @else
                                                <span class="bedge bg-soft-success pc__qty-badge">Items: <strong>{{ $savedItem->qty }}</strong></span>
                                            @endif
                                            <img src="{{ $imgSrc }}" alt="{{ $imgtitle }}" class="pc__img" loading="lazy">
                                            @if($isLow)
                                                <span class="pc__low-chip">{{ (int) $sq }} left</span>
                                            @endif
                                        </a>
                                        <div class="pc__body">
                                            <a href="{{ route('productdetail', $savedItem->slug) }}" class="pc__name" title="{{ $savedItem->productname }}">
                                                {{ $savedItem->productname }}
                                            </a>
                                            @if($savedItem->optionname != '')
                                                <span class="pc__option-badge">{{ $savedItem->optionname }}</span>
                                            @endif

                                            @if (!$hidePrice)
                                            @php
                                                $hasDiscount = auth()->check() && $savedItem->discountprice != '' && $savedItem->discountprice !== null;
                                                $salePrice = $hasDiscount ? $savedItem->discountprice : null;
                                                $mrpPrice = $savedItem->price;
                                                $guestPrice = !empty($savedItem->price) ? $savedItem->price : $savedItem->discountprice;
                                                $offPct = ($hasDiscount && $mrpPrice > 0)
                                                    ? round((($mrpPrice - $salePrice) / $mrpPrice) * 100)
                                                    : 0;
                                            @endphp
                                            <div class="pc__price-wrap {{ $isOOS ? 'pc__price--oos' : '' }}">
                                                @guest
                                                    <span class="pc__price-val">{{ formatAmount($guestPrice) }}</span>
                                                @else
                                                    @if ($hasDiscount)
                                                        <div class="pc__price-row">
                                                            <span class="pc__price-sale">{{ formatAmount($salePrice) }}</span>
                                                            <span class="pc__price-was">{{ formatAmount($mrpPrice) }}</span>
                                                        </div>
                                                    @else
                                                        <span class="pc__price-val">{{ formatAmount($mrpPrice) }}</span>
                                                    @endif
                                                @endguest
                                            </div>
                                            @endif
                                        </div>
                                        <div class="pc__cta">
                                            @if($hidePrice)
                                                <a href="{{ route('productdetail', $savedItem->slug) }}" class="pc__btn-cart pc__btn-cart--full">View details</a>
                                            @elseif($isOOS)
                                                <span class="pc__btn-oos">Out of Stock</span>
                                            @else
                                                <button type="button" class="pc__btn-cart move-to-cart-btn" data-id="{{ $savedItem->id }}">
                                                    <i class="icon-mdi-refresh mr-1"></i>Move to cart
                                                </button>
                                            @endif
                                            <button type="button" class="pc__btn-del remove-saved-btn" data-id="{{ $savedItem->id }}" title="Remove item from saved">
                                                <i class="icon-trash-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @if($savedItems->hasPages())
                            <div class="mt-3">
                                {!! $savedItems->appends(request()->query())->onEachSide(2)->links('pagination::bootstrap-custom', ['rounded' => true]) !!}
                            </div>
                            @endif
                            @else
                            <div class="cart-aux-empty-box py-4 px-3 text-center">
                                <div class="cart-aux-empty-icon-wrap">
                                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                                    </svg>
                                </div>
                                <h6 class="cart-aux-empty-title font-weight-bold mb-1">No Items Saved for Later</h6>
                                <p class="cart-aux-empty-desc text-muted mx-auto mb-2 small">
                                    Keep items on hold without removing them from your account. While reviewing your shopping cart, click <strong>"Save for later"</strong> on any item to keep it here.
                                </p>
                            </div>
                            @endif
                        </div>

                        <!-- TAB 2: BUY AGAIN -->
                        <div class="tab-pane fade {{ $defaultTab === 'buyagain' ? 'show active' : '' }}" id="cart-tab-buyagain" role="tabpanel" aria-labelledby="cart-tab-buy-link">
                            @if(isset($buyAgainProducts) && !$buyAgainProducts->isEmpty())
                            <div class="row">
                                @foreach($buyAgainProducts as $buyProduct)
                                @php
                                    $meta = $buyProduct->buy_again_meta;
                                    $isOOS = $buyProduct->isOutOfStock();
                                    $isLow = !$isOOS && $buyProduct->isStockTracked() && (int) $buyProduct->stock_quantity <= 5;
                                    $exists = Storage::disk()->exists('uploads/product-thumbnail/' . $buyProduct->productimage);
                                    $imgtitle = $buyProduct->productimagealttext ?: $buyProduct->productname;
                                    $imgSrc = ($exists && $buyProduct->productimage)
                                        ? Storage::disk()->url('uploads/product-thumbnail/' . $buyProduct->productimage)
                                        : Storage::disk()->url('uploads/product/' . $buyProduct->productimage);
                                    $hidePrice = !empty($buyProduct->hideprice);
                                    $ordDate = $meta->order_date ? \Carbon\Carbon::parse($meta->order_date)->format('M j, Y') : '';
                                @endphp
                                <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                                    <div class="pc {{ $isOOS ? 'pc--oos' : '' }}">
                                        <button type="button" class="pc__wish toggle-favorite" data-product="{{ $buyProduct->id }}"
                                                title="{{ !empty($buyProduct->favorite) ? 'Remove from wishlist' : 'Add to wishlist' }}">
                                            <i class="{{ !empty($buyProduct->favorite) ? 'fas text-danger' : 'far' }} icon-heart-o favorite-icon"></i>
                                        </button>
                                        <a href="{{ route('productdetail', $buyProduct->slug) }}" class="pc__media">
                                            @if($isOOS)
                                                <span class="pc__oos-badge">Out of stock</span>
                                            @elseif(!empty($meta->last_qty))
                                                <span class="bedge bg-soft-success pc__qty-badge">Items: <strong>{{ $meta->last_qty }}</strong></span>
                                            @endif
                                            <img src="{{ $imgSrc }}" alt="{{ $imgtitle }}" class="pc__img" loading="lazy">
                                            @if($isLow)
                                                <span class="pc__low-chip">{{ (int) $buyProduct->stock_quantity }} left</span>
                                            @endif
                                        </a>
                                        <div class="pc__body">
                                            <a href="{{ route('productdetail', $buyProduct->slug) }}" class="pc__name" title="{{ $buyProduct->productname }}">
                                                {{ $buyProduct->productname }}
                                            </a>
                                            
                                            <div class="pc__order-meta">
                                                <span class="pc__order-num small">
                                                    <i class="icon-file-text mr-1 text-muted"></i>Order {{ $meta->orderno ?? '#' . $meta->order_id }}
                                                </span>
                                                @if($ordDate)
                                                    <span class="pc__meta-dot small">·</span>
                                                    <span class="pc__order-date small">{{ $ordDate }}</span>
                                                @endif
                                            </div>

                                            @if (!$hidePrice)
                                            @php
                                                $hasDiscount = $buyProduct->discountprice != '' && $buyProduct->discountprice !== null;
                                                $salePrice = $hasDiscount ? $buyProduct->discountprice : null;
                                                $mrpPrice = $buyProduct->price;
                                                $offPct = ($hasDiscount && $mrpPrice > 0)
                                                    ? round((($mrpPrice - $salePrice) / $mrpPrice) * 100)
                                                    : 0;
                                            @endphp
                                            <div class="pc__price-wrap {{ $isOOS ? 'pc__price--oos' : '' }}">
                                                @if ($hasDiscount)
                                                    <div class="pc__price-row">
                                                        <span class="pc__price-sale">{{ formatAmount($salePrice) }}</span>
                                                        <span class="pc__price-was">{{ formatAmount($mrpPrice) }}</span>
                                                    </div>
                                                @else
                                                    <span class="pc__price-val">{{ formatAmount($mrpPrice) }}</span>
                                                @endif
                                            </div>
                                            @endif
                                        </div>
                                        <div class="pc__cta">
                                            @if($hidePrice)
                                                <a href="{{ route('productdetail', $buyProduct->slug) }}" class="pc__btn-cart pc__btn-cart--full">View details</a>
                                            @elseif($isOOS)
                                                <span class="pc__btn-oos">Out of Stock</span>
                                            @else
                                                <button type="button" class="pc__btn-cart buy-again-add-cart" data-product-id="{{ $buyProduct->id }}" data-qty="{{ $meta->last_qty }}">
                                                    <i class="icon-thumbs-up mr-1"></i>Reorder
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @if($buyAgainProducts->hasPages())
                            <div class="mt-3">
                                {!! $buyAgainProducts->appends(request()->query())->onEachSide(2)->links('pagination::bootstrap-custom', ['rounded' => true]) !!}
                            </div>
                            @endif
                            @else
                            <div class="cart-aux-empty-box py-4 px-3 text-center">
                                <div class="cart-aux-empty-icon-wrap cart-aux-empty-icon-wrap--reorder">
                                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="1 4 1 10 7 10"></polyline>
                                        <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
                                    </svg>
                                </div>
                                <h6 class="cart-aux-empty-title font-weight-bold mb-1">No Reorder History Yet</h6>
                                <p class="cart-aux-empty-desc text-muted mx-auto mb-2 small">
                                    After placing your orders, items like printer ribbons, cards, and cleaning supplies will appear here so you can reorder with a single click.
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif
            @endauth

            @if($cartitems->isEmpty() && (!auth()->check() || (isset($showAuxSection) && !$showAuxSection)))
            <!-- POPULAR CATEGORIES DISCOVERY GRID -->
            <div class="cart-discovery-section mt-4 mb-2">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h5 class="font-weight-bold text-dark mb-1">Explore Popular Categories</h5>
                        <p class="text-muted small mb-0">Browse our core equipment, supplies, and ID card solutions</p>
                    </div>
                    <a href="{{ route('store') }}" class="btn btn-sm btn-link text-primary font-weight-bold p-0">View all products <i class="icon-arrow-right ml-1"></i></a>
                </div>
                <div class="row">
                    <div class="col-6 col-md-3 mb-3">
                        <a href="{{ url('/store?search=printer') }}" class="card cart-cat-card text-decoration-none h-100 p-3 text-center">
                            <div class="cart-cat-icon mb-2 mx-auto"><i class="icon-printer text-primary"></i></div>
                            <h6 class="font-weight-bold text-dark mb-1">ID Card Printers</h6>
                            <p class="text-muted small mb-0">Direct-to-card &amp; retransfer printers</p>
                        </a>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <a href="{{ url('/store?search=ribbon') }}" class="card cart-cat-card text-decoration-none h-100 p-3 text-center">
                            <div class="cart-cat-icon mb-2 mx-auto"><i class="icon-box text-primary"></i></div>
                            <h6 class="font-weight-bold text-dark mb-1">Ribbons &amp; Supplies</h6>
                            <p class="text-muted small mb-0">Color ribbons, monochrome &amp; laminates</p>
                        </a>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <a href="{{ url('/store?search=embosser') }}" class="card cart-cat-card text-decoration-none h-100 p-3 text-center">
                            <div class="cart-cat-icon mb-2 mx-auto"><i class="icon-credit-card text-primary"></i></div>
                            <h6 class="font-weight-bold text-dark mb-1">Card Embossers</h6>
                            <p class="text-muted small mb-0">Financial &amp; metal tag embosser units</p>
                        </a>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <a href="{{ url('/store?search=card') }}" class="card cart-cat-card text-decoration-none h-100 p-3 text-center">
                            <div class="cart-cat-icon mb-2 mx-auto"><i class="icon-id-card text-primary"></i></div>
                            <h6 class="font-weight-bold text-dark mb-1">Blank Cards &amp; Badges</h6>
                            <p class="text-muted small mb-0">Standard PVC, composite &amp; access cards</p>
                        </a>
                    </div>
                </div>
            </div>
            @endif

        </div>

    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/store.css') }}">
<style>
/* =========================================================
   CART PAGE ENHANCED STYLING
   ========================================================= */
.ps-shopping {
    background: #f8fafc;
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

/* Compact cart lines */
.cart-lines-panel {
    background: #fff;
    border: 1px solid #e9ecf3;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,.04);
}
.cart-lines-panel__head {
    padding: 0.65rem 1rem;
    background: #f8fafc;
    border-bottom: 1px solid #e9ecf3;
}
.cart-lines-panel__label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #64748b;
}
.cart-lines-wrap .cart-line-row {
    border-bottom: 1px solid #eef2f7;
}
.cart-lines-wrap .cart-line-row:last-child {
    border-bottom: none;
}
.cart-item-card.cart-line-row {
    background: #fff;
    border-radius: 0;
    padding: 0;
    margin-bottom: 0;
    box-shadow: none;
    overflow: visible;
}
.cart-item-card.cart-line-row:hover {
    transform: none;
    box-shadow: none;
    background: #fbfcfe;
}
.cart-line-thumb {
    width: 88px;
    min-height: 88px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px;
    border-right: 1px solid #eef2f7;
    background: #fafbfc;
}
.cart-line-thumb__img {
    max-width: 100%;
    max-height: 72px;
    width: auto;
    height: auto;
    object-fit: contain;
}
.cart-line-body {
    padding: 0.65rem 0.85rem 0.75rem;
}
.cart-line-title {
    font-size: 0.95rem;
    font-weight: 600;
    color: #1b2540;
    line-height: 1.35;
    text-decoration: none;
    display: block;
}
.cart-line-title:hover {
    color: #0958a3;
    text-decoration: none;
}
.cart-line-option {
    margin-top: 2px;
}
.cart-stock-badge {
    display: inline-block;
    font-size: 0.62rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    padding: 2px 7px;
    border-radius: 4px;
    line-height: 1.25;
}
.cart-stock-badge--oos {
    color: #b91c1c;
    background: #fef2f2;
    border: 1px solid #fecaca;
}
.cart-stock-badge--low {
    color: #92400e;
    background: #fffbeb;
    border: 1px solid #fde68a;
    text-transform: none;
    letter-spacing: 0.02em;
    font-weight: 600;
    font-size: 0.68rem;
}
.cart-stock-badge--backorder {
    color: #0c4a6e;
    background: #e0f2fe;
    border: 1px solid #7dd3fc;
    text-transform: none;
    letter-spacing: 0.02em;
    font-weight: 600;
    font-size: 0.68rem;
}
.cart-line-header {
    gap: 0.25rem;
}
.cart-line-actions {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    line-height: 1.5;
    flex-shrink: 0;
}
.cart-line-link {
    font-size: 0.75rem;
    font-weight: 500;
    color: #64748b;
    text-decoration: none;
    white-space: nowrap;
}
.cart-line-link--pill {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
}
.cart-line-link__text {
    font-weight: 600;
}
.cart-line-link:hover {
    color: #0958a3;
    text-decoration: none;
}
.cart-line-link--danger {
    color: #94a3b8;
}
.cart-line-link--danger:hover {
    color: #dc2626;
}
.cart-line-grid {
    gap: 0.75rem 1rem;
    border-top: 1px solid #f1f5f9;
}
.cart-line-price {
    flex: 1 1 120px;
    min-width: 100px;
}
.cart-line-price__val,
.cart-line-price__sale {
    font-size: 0.95rem;
    font-weight: 700;
    color: #111827;
}
.cart-line-price__sale {
    color: #b12704;
}
.cart-line-qty {
    flex: 0 0 auto;
}
.cart-qty-stepper {
    display: inline-flex;
    align-items: stretch;
    border: 1px solid #d8dee9;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
}
.cart-qty-stepper__btn {
    width: 36px;
    border: none;
    background: #f1f5f9;
    color: #334155;
    font-size: 1.1rem;
    font-weight: 600;
    line-height: 1;
    padding: 0;
    cursor: pointer;
    transition: background .15s, color .15s;
}
.cart-qty-stepper__btn:hover {
    background: #e2e8f0;
    color: #0958a3;
}
.cart-qty-stepper__btn:active {
    background: #cbd5e1;
}
.cart-qty-stepper__input {
    width: 44px;
    border: none;
    border-left: 1px solid #e2e8f0;
    border-right: 1px solid #e2e8f0;
    text-align: center;
    font-weight: 700;
    font-size: 0.9rem;
    color: #1e293b;
    padding: 0.35rem 0.15rem;
    -moz-appearance: textfield;
}
.cart-qty-stepper__input::-webkit-outer-spin-button,
.cart-qty-stepper__input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
.cart-qty-stepper__input:focus {
    outline: none;
    background: #f8fafc;
}

/* Coupon + clear toolbar */
.cart-toolbar {
    display: flex;
    flex-wrap: wrap;
    gap: 1.25rem;
    padding: 1rem 1.1rem;
    background: #fff;
    border: 1px solid #e9ecf3;
    border-radius: 12px;
    align-items: flex-end;
}
.cart-toolbar__coupon {
    flex: 1 1 220px;
    min-width: 200px;
}
.cart-toolbar__actions {
    flex: 0 0 auto;
    min-width: 160px;
}
.cart-toolbar__label {
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: #64748b;
}
.cart-coupon-row {
    display: flex;
    gap: 0;
    border: 1px solid #d8dee9;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
    max-width: 100%;
}
.cart-coupon-row__input {
    border: none !important;
    border-radius: 0 !important;
    padding: 0.55rem 0.85rem;
    font-size: 0.9rem;
    flex: 1 1 auto;
    min-width: 0;
}
.cart-coupon-row__input:focus {
    box-shadow: none !important;
}
.cart-coupon-row__apply {
    border-radius: 0 !important;
    padding-left: 1.15rem;
    padding-right: 1.15rem;
    font-weight: 600;
    white-space: nowrap;
}
.cart-coupon-applied__inner {
    padding: 0.35rem 0;
}
.cart-toolbar__clear {
    border-radius: 10px !important;
    font-weight: 600;
    font-size: 0.875rem;
    padding: 0.55rem 1rem;
}

/* =========================================================
   SAVED FOR LATER & BUY AGAIN - AUXILIARY SECTION
   ========================================================= */
.cart-aux-wrapper {
    margin-top: 0;
    margin-bottom: 2rem;
}

.cart-aux-title {
    font-size: 1.25rem;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.02em;
}

/* Modern Segmented Pill Tabs */
.cart-aux-nav {
    display: inline-flex;
    background: #f1f5f9;
    padding: 4px;
    border-radius: 50px;
    border: 1px solid #e2e8f0;
    gap: 4px;
}

.cart-aux-nav .nav-item {
    margin-bottom: 0;
}

.cart-aux-nav .nav-link {
    border-radius: 50px;
    color: #475569;
    font-size: 0.88rem;
    font-weight: 600;
    padding: 0.5rem 1.15rem;
    display: inline-flex;
    align-items: center;
    border: none;
    background: transparent;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    white-space: nowrap;
}

.cart-aux-nav .nav-link:hover {
    color: #0958a3;
    background: rgba(255, 255, 255, 0.6);
}

.cart-aux-nav .nav-link.active {
    background: #0958a3;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(9, 88, 163, 0.25);
}

.cart-aux-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    border-radius: 20px;
    font-size: 0.72rem;
    font-weight: 700;
    background: #e2e8f0;
    color: #334155;
    margin-left: 6px;
    transition: all 0.2s ease;
}

.cart-aux-nav .nav-link.active .cart-aux-badge {
    background: rgba(255, 255, 255, 0.25);
    color: #ffffff;
}

/* Card enclosure */
.cart-aux-card {
    background: #ffffff;
    border: 1px solid #e9ecf3;
    border-radius: 16px;
    box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.04);
    padding: 1.25rem 1.25rem 0.25rem;
    min-height: 180px;
}

.cart-aux-card .tab-pane:focus {
    outline: none;
}

/* Empty State Box */
.cart-aux-empty-box {
    padding: 3rem 1.5rem;
    text-align: center;
}

.cart-aux-empty-icon-wrap {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    border: 1.5px solid #bfdbfe;
    color: #0958a3;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.25rem;
    box-shadow: 0 6px 18px rgba(9, 88, 163, 0.1);
}

.cart-aux-empty-icon-wrap--reorder {
    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    border-color: #bbf7d0;
    color: #16a34a;
    box-shadow: 0 6px 18px rgba(22, 163, 74, 0.1);
}

.cart-aux-empty-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 0.4rem;
}

.cart-aux-empty-desc {
    max-width: 480px;
    font-size: 0.92rem;
    line-height: 1.55;
    color: #64748b;
}

.cart-aux-tip {
    font-size: 0.82rem;
    color: #64748b;
}
.pc__order-meta {
    line-height: 1.4;
}
.cart-line-total {
    flex: 1 1 100px;
    min-width: 90px;
    font-size: 0.95rem;
}
.font-weight-semibold {
    font-weight: 600;
}

/* Action Buttons (coupon area) */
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
    font-size: 0.95rem;
    letter-spacing: 0.02em;
    border: none;
    padding: 0.85rem 1.1rem;
}

.card-body {
    padding: 1.15rem 1.1rem 1.25rem;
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

/* =========================================================
   CART PAGE HEADER & EMPTY STATE – REFINED RETAIL LAYOUT
   ========================================================= */
.cart-page-header {
    margin-bottom: 1.25rem;
}
.cart-page-title {
    font-size: 1.85rem;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.025em;
}

/* =========================================================
   CART EMPTY STATE – CLEAN RETAIL SHOWCASE
   ========================================================= */
.cart-empty-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    box-shadow: 0 4px 18px -2px rgba(15, 23, 42, 0.04);
    padding: 3rem 2rem 2.5rem;
    margin-bottom: 1.5rem;
    transition: all 0.25s ease;
}

.cart-empty-card:hover {
    box-shadow: 0 8px 24px -2px rgba(15, 23, 42, 0.07);
}

.cart-empty-state {
    max-width: 520px;
    text-align: center;
    margin: 0 auto;
}

.cart-empty-state__visual {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 96px;
    height: 96px;
    margin: 0 auto 1.25rem;
}

.cart-empty-state__ring {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: #f0f6ff;
}

.cart-empty-state__icon-svg {
    position: relative;
    z-index: 1;
    display: block;
}

.cart-empty-state__title {
    font-size: 1.55rem;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.02em;
    margin-bottom: 0.5rem;
    line-height: 1.25;
}

.cart-empty-state__lead {
    font-size: 0.94rem;
    color: #64748b;
    line-height: 1.55;
    max-width: 440px;
    margin: 0 auto 1.5rem;
}

.cart-empty-state__actions {
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Segmented Pill Navigation for Empty Cart Actions (Identical to Saved / Buy Again tabs) */
.cart-empty-actions-nav {
    display: inline-flex;
    align-items: center;
    background: #f1f5f9;
    padding: 4px;
    border-radius: 50px;
    border: 1px solid #e2e8f0;
    gap: 4px;
    flex-shrink: 0;
}

.cart-empty-nav-btn {
    border-radius: 50px;
    color: #475569;
    font-size: 0.88rem;
    font-weight: 600;
    padding: 0.5rem 1.15rem;
    display: inline-flex;
    align-items: center;
    border: none;
    background: transparent;
    text-decoration: none !important;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    white-space: nowrap;
    cursor: pointer;
}

.cart-empty-nav-btn:hover {
    color: #0958a3;
    background: rgba(255, 255, 255, 0.7);
    text-decoration: none !important;
}

.cart-empty-nav-btn--active {
    background: #0958a3 !important;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(9, 88, 163, 0.25);
}

.cart-empty-nav-btn--active:hover {
    background: #074582 !important;
    color: #ffffff !important;
    transform: translateY(-1px);
}

/* Category Discovery Grid */
.cart-cat-card {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    background: #ffffff;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.cart-cat-card:hover {
    border-color: #bfdbfe;
    transform: translateY(-3px);
    box-shadow: 0 8px 24px -4px rgba(9, 88, 163, 0.12);
}
.cart-cat-icon {
    width: 52px;
    height: 52px;
    border-radius: 12px;
    background: #f0f7ff;
    border: 1px solid #e0f0fe;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}
.cart-cat-card h6 {
    transition: color 0.2s ease;
}
.cart-cat-card:hover h6 {
    color: #0958a3 !important;
}

@media (max-width: 767px) {
    .cart-empty-card {
        padding: 2.25rem 1.25rem 2rem;
    }
    .cart-empty-state__title {
        font-size: 1.35rem;
    }
    .cart-empty-actions-nav {
        width: 100%;
        flex-direction: column;
        border-radius: 12px;
        padding: 5px;
    }
    .cart-empty-nav-btn {
        width: 100%;
        justify-content: center;
        border-radius: 8px;
    }
    .cart-page-title {
        font-size: 1.5rem;
    }
}

/* Saved for later — same product cards as store listing */
.saved-for-later-section {
    background: #fff;
}
.saved-for-later-section__title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1b2540;
    letter-spacing: -0.02em;
}

/* Product card (.pc) — Saved for Later and Buy Again (Compact Height) */
.pc {
    position: relative;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    height: 100%;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05), 0 2px 5px -1px rgba(15, 23, 42, 0.03);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

.pc:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px -3px rgba(15, 23, 42, 0.08), 0 4px 8px rgba(9, 88, 163, 0.04);
    border-color: #cbd5e1;
}

/* Product Media / Gallery Area - Reduced Height */
.pc__media {
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    height: 125px;
    background: #ffffff;
    border-bottom: 1px solid #f1f5f9;
    overflow: hidden;
    flex-shrink: 0;
    text-decoration: none;
    padding: 10px 14px;
    transition: background 0.2s ease;
}

.pc:hover .pc__media {
    background: #ffffff;
}

.pc__img {
    max-height: 100px;
    width: auto;
    max-width: 100%;
    object-fit: contain;
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.pc:hover .pc__img {
    transform: scale(1.05);
}

/* Wishlist Heart Button - Compact */
.pc__wish {
    position: absolute;
    top: 8px;
    right: 8px;
    z-index: 5;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 5px rgba(15, 23, 42, 0.06);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 0.78rem;
    color: #94a3b8;
    padding: 0;
    transition: all 0.2s ease;
}

.pc__wish:hover {
    background: #ffffff;
    color: #ef4444;
    transform: scale(1.08);
    box-shadow: 0 3px 8px rgba(239, 68, 68, 0.2);
    border-color: #fecaca;
}

/* Floating Quantity Badge on Product Media */
.pc__qty-badge {
    position: absolute;
    top: 8px;
    left: 8px;
    z-index: 4;
    font-size: 0.67rem;
    font-weight: 500;
    color: #334155;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(4px);
    border: 1px solid #e2e8f0;
    padding: 2px 7px;
    border-radius: 6px;
    line-height: 1.25;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
    pointer-events: none;
    display: inline-flex;
    align-items: center;
}

.pc__qty-badge strong {
    font-weight: 700;
    color: #0f172a;
    margin-left: 2px;
}

.pc__oos-badge {
    position: absolute;
    top: 8px;
    left: 8px;
    z-index: 3;
    font-size: 0.6rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: #b91c1c;
    background: #fef2f2;
    border: 1px solid #fecaca;
    padding: 2px 6px;
    border-radius: 5px;
    line-height: 1.2;
    pointer-events: none;
}

.pc__low-chip {
    position: absolute;
    bottom: 6px;
    left: 8px;
    z-index: 2;
    font-size: 0.6rem;
    font-weight: 600;
    color: #92400e;
    background: #fffbeb;
    border: 1px solid #fde68a;
    padding: 1px 6px;
    border-radius: 5px;
    line-height: 1.2;
}

/* Card Body - Compact */
.pc__body {
    padding: 10px 14px 6px;
    flex: 1 1 auto;
    display: flex;
    flex-direction: column;
}

.pc__name {
    font-weight: 600;
    color: #0f172a;
    text-decoration: none;
    line-height: 1.35;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 2.38rem;
    margin-bottom: 0.3rem;
    transition: color 0.15s ease;
}

.pc__name:hover {
    color: #0958a3;
    text-decoration: none;
}

.pc__option-badge {
    font-size: 0.7rem;
    color: #64748b;
    background: #f1f5f9;
    padding: 1px 5px;
    border-radius: 4px;
    margin-bottom: 0.25rem;
    display: inline-block;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Order Meta (Buy Again) - Compact */
.pc__order-meta {
    color: #64748b;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.25rem;
    margin-bottom: 0.25rem;
    line-height: 1.25;
}

.pc__order-num {
    display: inline-flex;
    align-items: center;
    color: #475569;
    font-weight: 500;
}

.pc__meta-dot {
    color: #cbd5e1;
    font-weight: 700;
    margin: 0 1px;
}

.pc__order-date {
    color: #64748b;
}

/* Metadata Chips (Order info, Qty) */
.pc__meta-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.3rem;
    margin-bottom: 0.3rem;
}

.pc__meta-chip {
    font-size: 0.68rem;
    font-weight: 500;
    padding: 0.16rem 0.48rem;
    border-radius: 5px;
    display: inline-flex;
    align-items: center;
    line-height: 1.25;
}

.pc__meta-chip strong {
    font-weight: 700;
    margin-left: 2px;
}

.pc__meta-chip--qty {
    background: #f1f5f9;
    color: #334155;
    border: 1px solid #e2e8f0;
}

.pc__meta-chip--saved {
    background: #f8fafc;
    color: #334155;
    border: 1px solid #e2e8f0;
}

/* Price Section - Single Line Compact */
.pc__price-wrap {
    margin-top: auto;
    padding-top: 0.25rem;
}

.pc__price-row {
    display: flex;
    align-items: baseline;
    gap: 0.4rem;
    flex-wrap: wrap;
    line-height: 1.2;
}

.pc__price-val {
    font-size: 1.05rem;
    font-weight: 800;
    color: #0f172a;
    display: block;
    line-height: 1.2;
}

.pc__price-sale {
    font-size: 1.05rem;
    font-weight: 800;
    color: #0958a3;
    line-height: 1.2;
}

.pc__price-was {
    font-size: 0.8rem;
    color: #94a3b8;
    text-decoration: line-through;
    font-weight: 500;
    line-height: 1.2;
}

.pc__discount-pill {
    font-size: 0.65rem;
    font-weight: 700;
    color: #047857;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    padding: 1px 6px;
    border-radius: 999px;
    line-height: 1.2;
    white-space: nowrap;
}

.pc__price-mrp-row {
    display: flex;
    align-items: center;
    gap: 0.3rem;
    margin-top: 0.15rem;
}

.pc__price-mrp-label {
    font-size: 0.7rem;
    color: #94a3b8;
    font-weight: 500;
}

/* CTA Buttons - Same Line Action Bar */
.pc__cta {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0.55rem 12px 0.75rem;
    background: #ffffff;
    border-top: 1px solid #f1f5f9;
}

.pc__btn-cart {
    flex: 1 1 auto;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #0958a3;
    border: 1.5px solid #0958a3;
    border-radius: 7px;
    color: #ffffff !important;
    font-size: 0.82rem;
    font-weight: 600;
    height: 34px;
    padding: 0 0.65rem;
    cursor: pointer;
    text-decoration: none !important;
    box-shadow: 0 2px 6px rgba(9, 88, 163, 0.16);
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    white-space: nowrap;
}

.pc__btn-cart:hover {
    background: #074582;
    border-color: #074582;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(9, 88, 163, 0.25);
}

.pc__btn-cart--full {
    background: #0958a3;
    color: #ffffff !important;
}

.pc__btn-del {
    flex: 0 0 34px;
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #fef2f2;
    border: 1.5px solid #fee2e2;
    border-radius: 7px;
    color: #dc2626;
    font-size: 0.85rem;
    cursor: pointer;
    padding: 0;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}

.pc__btn-del i {
    color: inherit;
    font-size: 0.85rem;
    line-height: 1;
}

.pc__btn-del:hover {
    color: #dc3545 !important;
    border-color: #dc3545 !important;
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(220, 53, 69, 0.25);
}

.pc__btn-del:focus,
.pc__btn-del:active {
    background: #c82333 !important;
    border-color: #bd2130 !important;
    color: #ffffff !important;
    outline: none;
}

.pc__btn-oos {
    flex: 1 1 auto;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    border: 1.5px dashed #cbd5e1;
    border-radius: 7px;
    color: #94a3b8;
    font-size: 0.78rem;
    font-weight: 600;
    height: 34px;
    padding: 0 0.65rem;
    cursor: not-allowed;
    white-space: nowrap;
}

@media (max-width: 767px) {
    .pc__media {
        height: 115px;
        padding: 8px 10px;
    }
    .pc__img {
        max-height: 90px;
    }
}

/* Saved / Buy later responsive tweaks */
@media (max-width: 575px) {
    .cart-aux-card, .cart-aux-tabs__panes {
        padding: 0.85rem 0.5rem;
    }
    .cart-aux-card .pc__media, .cart-aux-tabs .pc__media {
        height: 105px;
    }
    .cart-aux-card .pc__body, .cart-aux-tabs .pc__body {
        padding: 8px 10px 4px;
    }
    .cart-aux-card .pc__body, .cart-aux-tabs .pc__body {
        padding: 10px 10px 6px;
    }
    .cart-aux-card .pc__cta, .cart-aux-tabs .pc__cta {
        padding: 6px 10px 10px;
    }
    .cart-aux-card .pc__name, .cart-aux-tabs .pc__name {
        font-size: 0.84rem;
        -webkit-line-clamp: 2;
    }
    .cart-aux-card .pc__btn-cart,
    .cart-aux-card .pc__btn-oos,
    .cart-aux-tabs .pc__btn-cart,
    .cart-aux-tabs .pc__btn-oos {
        padding: 6px 0;
        font-size: 0.78rem;
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .cartarea {
        margin: 20px 10px;
        padding: 1rem;
        border-radius: 16px;
    }

    .cart-lines-panel__head {
        padding: 0.5rem 0.75rem;
    }
    .cart-line-thumb {
        width: 58px;
        min-height: 58px;
        padding: 5px;
    }
    .cart-line-thumb__img {
        max-height: 48px;
    }
    .cart-line-body {
        padding: 0.45rem 0.5rem 0.5rem 0.55rem;
    }
    .cart-line-title {
        font-size: 0.84rem;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .cart-line-option {
        font-size: 0.72rem;
        margin-top: 1px;
    }
    .cart-line-badges {
        margin-top: 4px !important;
    }
    .cart-stock-badge {
        font-size: 0.55rem;
        padding: 1px 5px;
    }
    .cart-line-header {
        flex-direction: column;
        align-items: stretch !important;
    }
    .cart-line-header__main {
        padding-right: 0 !important;
    }
    .cart-line-actions {
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.35rem 0.5rem;
        width: 100%;
        max-width: 100%;
        margin-top: 0.35rem;
        padding-top: 0.5rem;
        border-top: 1px solid #eef2f7;
        text-align: left !important;
        line-height: 1.3;
    }
    .cart-line-link--pill {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        padding: 0.4rem 0.7rem;
        border-radius: 8px;
        font-size: 0.78rem !important;
        font-weight: 600 !important;
        border: 1px solid #dbe2ef;
        background: #f0f6fc;
        color: #0958a3 !important;
        flex: 1 1 auto;
        min-width: 0;
    }
    .cart-line-link--pill.cart-line-link--danger {
        flex: 1 1 auto;
        background: #fff5f5;
        border-color: #fecaca;
        color: #b91c1c !important;
    }
    .cart-line-link--pill:hover {
        background: #e1eef9 !important;
        color: #074a8c !important;
    }
    .cart-line-link--pill.cart-line-link--danger:hover {
        background: #ffe4e6 !important;
        color: #991b1b !important;
    }
    /* One horizontal row: price | qty | line total — less vertical stack */
    .cart-line-grid {
        flex-direction: row;
        flex-wrap: nowrap;
        align-items: center !important;
        justify-content: space-between;
        gap: 0.25rem 0.35rem;
    }
    .cart-line-price {
        flex: 0 1 auto;
        min-width: 0;
    }
    .cart-line-price__val,
    .cart-line-price__sale {
        font-size: 0.78rem;
    }
    .cart-line-price .small {
        font-size: 0.65rem !important;
    }
    .cart-line-qty {
        flex: 0 0 auto;
    }
    .cart-line-total {
        flex: 0 0 auto;
        text-align: right !important;
        min-width: 0;
    }
    .cart-line-total .item-subtotal,
    .cart-line-total .font-weight-semibold {
        font-size: 0.78rem;
    }
    .cart-line-total .text-muted.small {
        display: none;
    }

    /* Promo + clear: same as desktop, stacked with comfortable spacing */
    .cart-toolbar {
        flex-direction: column;
        align-items: stretch;
        flex-wrap: nowrap;
        gap: 1.15rem;
        padding: 1.15rem 1.05rem;
    }
    .cart-toolbar__coupon {
        flex: 1 1 auto;
        width: 100%;
        min-width: 0;
    }
    .cart-toolbar__actions {
        width: 100%;
        min-width: 0;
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
    .cart-qty-stepper__btn {
        width: 30px;
        font-size: 1rem;
    }
    .cart-qty-stepper__input {
        width: 34px;
        font-size: 0.8rem;
        padding: 0.25rem 0.1rem;
    }
    .btn-soft-primary, .btn-link {
        display: inline-block;
        margin: 2px;
        font-size: 0.8rem;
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

    .ps-shopping > .container.py-5 {
        padding-top: 1.5rem !important;
        padding-bottom: 1.5rem !important;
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

.cart-line-row {
    animation: slideIn 0.35s ease-out;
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

/* =========================================================
   CUSTOM SWEETALERT2 STYLING FOR CART MODALS
   ========================================================= */
.swal2-container.cart-swal-container {
    backdrop-filter: blur(4px) !important;
    -webkit-backdrop-filter: blur(4px) !important;
    background: rgba(15, 23, 42, 0.45) !important;
}

.cart-swal-popup {
    border-radius: 20px !important;
    padding: 2.25rem 2rem 2rem !important;
    box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25), 0 0 0 1px rgba(15, 23, 42, 0.06) !important;
    max-width: 420px !important;
    font-family: inherit !important;
    background: #ffffff !important;
    border: none !important;
    text-align: center !important;
}

.cart-swal-icon-danger {
    width: 68px !important;
    height: 68px !important;
    min-width: 68px !important;
    border-radius: 50% !important;
    background: #fef2f2 !important;
    border: 2px solid #fee2e2 !important;
    color: #dc2626 !important;
    margin: 0 auto 1.25rem !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.12) !important;
    line-height: 1 !important;
}

.cart-swal-icon-danger .swal2-icon-content {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: inherit !important;
}

.cart-swal-icon-danger svg {
    display: block !important;
    margin: 0 !important;
    stroke: #dc2626 !important;
}

.cart-swal-title {
    font-size: 1.35rem !important;
    font-weight: 700 !important;
    color: #0f172a !important;
    letter-spacing: -0.02em !important;
    margin: 0 0 0.5rem !important;
    padding: 0 !important;
    line-height: 1.3 !important;
}

.cart-swal-text {
    font-size: 0.92rem !important;
    color: #64748b !important;
    line-height: 1.55 !important;
    margin: 0 0 1.6rem !important;
    padding: 0 !important;
}

.cart-swal-actions {
    display: flex !important;
    gap: 0.75rem !important;
    justify-content: center !important;
    margin: 0 !important;
    width: 100% !important;
}

.cart-swal-btn {
    flex: 1 1 0 !important;
    min-height: 44px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 0.92rem !important;
    font-weight: 600 !important;
    border-radius: 10px !important;
    padding: 0.65rem 1.25rem !important;
    cursor: pointer !important;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
    outline: none !important;
    text-decoration: none !important;
}

.cart-swal-btn-cancel {
    background: #f1f5f9 !important;
    border: 1.5px solid #e2e8f0 !important;
    color: #475569 !important;
}

.cart-swal-btn-cancel:hover {
    background: #e2e8f0 !important;
    border-color: #cbd5e1 !important;
    color: #1e293b !important;
    transform: translateY(-1px) !important;
}

.cart-swal-btn-danger {
    background: #dc2626 !important;
    border: 1.5px solid #dc2626 !important;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.22) !important;
}

.cart-swal-btn-danger:hover {
    background: #b91c1c !important;
    border-color: #b91c1c !important;
    box-shadow: 0 6px 16px rgba(220, 38, 38, 0.32) !important;
    transform: translateY(-1px) !important;
    color: #ffffff !important;
}

.cart-swal-close-btn {
    top: 14px !important;
    right: 14px !important;
    color: #94a3b8 !important;
    font-size: 1.5rem !important;
    transition: color 0.2s ease !important;
}

.cart-swal-close-btn:hover {
    color: #334155 !important;
}
</style>
@endpush
@push('scripts')
<script>
$(document).ready(function() {
    // Store user auth status for JavaScript use
    var isAuthenticated = {{ auth()->check() ? '1' : '0' }};

    if ($('#cart-tab-buy-link').length && window.location.search.indexOf('cart_tab=buy') !== -1) {
        $('#cart-tab-buy-link').tab('show');
    }

    $(document).on('click', '.js-clear-cart-btn', function() {
        Swal.fire({
            title: 'Clear shopping cart?',
            text: 'All items will be removed from your cart. This action cannot be undone.',
            iconHtml: '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>',
            showCancelButton: true,
            confirmButtonText: 'Yes, clear cart',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            showCloseButton: true,
            focusCancel: true,
            buttonsStyling: false,
            customClass: {
                container: 'cart-swal-container',
                popup: 'cart-swal-popup',
                icon: 'cart-swal-icon-danger',
                title: 'cart-swal-title',
                htmlContainer: 'cart-swal-text',
                actions: 'cart-swal-actions',
                confirmButton: 'cart-swal-btn cart-swal-btn-danger',
                cancelButton: 'cart-swal-btn cart-swal-btn-cancel',
                closeButton: 'cart-swal-close-btn'
            }
        }).then(function(result) {
            if (result.isConfirmed) {
                try {
                    localStorage.setItem('cancard_cart_updated_at', Date.now().toString());
                } catch (e) {}
                window.location.href = '{{ route("clearcart") }}';
            }
        });
    });

    $(document).on('click', '.buy-again-add-cart', function() {
        var pid = $(this).data('product-id');
        var qty = parseInt($(this).data('qty'), 10) || 1;
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '{{ url("/cart/data/store") }}/' + pid,
            data: {
                _token: '{{ csrf_token() }}',
                Items: qty
            },
            success: function(data) {
                if (data.success) {
                    toastr.success(data.message || 'Added to cart');
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    }
                } else {
                    toastr.error(data.message || 'Could not add to cart');
                }
            },
            error: function(xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message)
                    ? xhr.responseJSON.message
                    : 'Could not add to cart';
                toastr.error(msg);
            }
        });
    });

    // Save for later: handled globally in layouts.frontend (.save-for-later-btn)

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
                if(response.success === true) {
                    toastr.success(response.message || 'Coupon applied successfully');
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
            error: function(e) {
                var msg = (e && e.responseJSON && e.responseJSON.message) ? e.responseJSON.message : 'Error occurred while applying coupon';
                toastr.error(msg);
            }
        });
    });

    // Remove coupon functionality
    $(document).on('click', '#remove-coupon-btn', function() {
        $.ajax({
            url: '{{ route("coupon-remove") }}',
            type: 'GET',
            success: function(response) {
                if(response.success === true) {
                    toastr.success(response.message || 'Coupon removed successfully');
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
            title: 'Remove saved item?',
            text: 'Are you sure you want to remove this item from your saved items?',
            iconHtml: '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>',
            showCancelButton: true,
            confirmButtonText: 'Yes, remove',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            showCloseButton: true,
            focusCancel: true,
            buttonsStyling: false,
            customClass: {
                container: 'cart-swal-container',
                popup: 'cart-swal-popup',
                icon: 'cart-swal-icon-danger',
                title: 'cart-swal-title',
                htmlContainer: 'cart-swal-text',
                actions: 'cart-swal-actions',
                confirmButton: 'cart-swal-btn cart-swal-btn-danger',
                cancelButton: 'cart-swal-btn cart-swal-btn-cancel',
                closeButton: 'cart-swal-close-btn'
            }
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
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            data: {
                _token: '{{ csrf_token() }}'
            },
            beforeSend: function() {
                btn.prop('disabled', true).html('<i class="icon-spinner fa-spin"></i> <span class="cart-line-link__text d-none d-md-inline">Removing…</span>');
            },
            success: function(response) {
                if(response.success) {
                    toastr.success(response.success);

                    if (response.cart_empty) {
                        location.reload();
                        return;
                    }

                    var productId = card.data('product-id');
                    $('[data-storeproduct="' + productId + '"]').remove();

                    card.fadeOut(300, function() {
                        $(this).remove();
                        updateCartTotals();
                        refreshcart(response);
                    });
                } else {
                    toastr.error('Error removing item from cart');
                    btn.prop('disabled', false).html('<i class="icon-trash-alt" aria-hidden="true"></i> <span class="cart-line-link__text">Remove</span>');
                }
            },
            error: function() {
                toastr.error('Error occurred while removing item');
                btn.prop('disabled', false).html('<i class="icon-trash-alt" aria-hidden="true"></i> <span class="cart-line-link__text">Remove</span>');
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
        var input = $(this).closest('.cart-qty-stepper').find('.qty-input');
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
        var card = $(this).closest('.cart-item-card');
        var cartId = $(this).data('cart-id');
        var input = $(this).closest('.cart-qty-stepper').find('.qty-input');
        var currentValue = parseInt(input.val(), 10) || 1;
        var maxValue = getQtyMaxForLine(card, input);

        if(currentValue < maxValue) {
            var newValue = currentValue + 1;
            input.val(newValue);
            updateCartItemQuantity(cartId, newValue);
        } else if (maxValue < 100000) {
            toastr.warning('Maximum available quantity for this item is ' + maxValue + '.');
        }
    });

    function getQtyMaxForLine(card, input) {
        var fromInput = parseInt(input.attr('max'), 10);
        if (!isNaN(fromInput) && fromInput > 0) {
            return fromInput;
        }
        var fromCard = parseInt(card.data('stock-max'), 10);
        if (!isNaN(fromCard) && fromCard > 0) {
            return fromCard;
        }
        return 100000;
    }

    // Manual quantity input change
    $(document).on('change', '.qty-input', function() {
        var card = $(this).closest('.cart-item-card');
        var cartId = $(this).data('cart-id');
        var newValue = parseInt($(this).val(), 10) || 1;
        var minValue = parseInt($(this).attr('min'), 10) || 1;
        var maxValue = getQtyMaxForLine(card, $(this));

        if(newValue < minValue) {
            newValue = minValue;
        }
        if(newValue > maxValue) {
            newValue = maxValue;
            toastr.warning('Quantity limited to ' + maxValue + ' available in stock.');
        }
        $(this).val(newValue);

        updateCartItemQuantity(cartId, newValue);
    });

    function qtyTierPercentFromCard(card, qty) {
        var raw = card.attr('data-qty-tiers');
        var tiers = [];
        try {
            tiers = raw ? JSON.parse(raw) : [];
        } catch (e) {
            tiers = [];
        }
        if (!Array.isArray(tiers) || !tiers.length) {
            return 0;
        }
        var best = 0;
        for (var i = 0; i < tiers.length; i++) {
            var t = tiers[i];
            if (!t) {
                continue;
            }
            var mq = parseInt(t.min_qty, 10) || 0;
            var p = parseFloat(t.percent) || 0;
            if (qty >= mq && mq >= 1 && p > best) {
                best = Math.min(100, p);
            }
        }
        return best;
    }

    // Update cart item quantity via AJAX
    function updateCartItemQuantity(cartId, quantity) {
        var card = $('.cart-item-card[data-cart-id="' + cartId + '"]');
        var price = parseFloat(card.data('price'));
        var discountPrice = parseFloat(card.data('discount-price')) || 0;

        var actualPrice;
        if (isAuthenticated == '1') {
            actualPrice = discountPrice > 0 ? discountPrice : price;
        } else {
            actualPrice = price;
        }

        var pct = qtyTierPercentFromCard(card, quantity);
        var unitAfter = actualPrice * (1 - pct / 100);
        var newSubtotal = unitAfter * quantity;

        $('.item-subtotal[data-cart-id="' + cartId + '"]').text(formatAmount(newSubtotal));

        var formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('quantity[' + cartId + ']', quantity);

        $.ajax({
            url: '{{ route("updatecart") }}',
            type: 'POST',
            data: formData,
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            processData: false,
            contentType: false,
            beforeSend: function() {
                // Show loading state
                $('.qty-decrease, .qty-increase').prop('disabled', true);
            },
            success: function(response) {
                if (response && response.message) {
                    toastr.warning(response.message);
                }
                location.reload();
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

    // Format amount function (matching PHP formatAmount / layout multi-currency)
    function formatAmount(amount) {
        if (typeof window.formatAmount === 'function' && window.formatAmount !== formatAmount) {
            return window.formatAmount(amount);
        }
        return '$' + parseFloat(amount).toFixed(2);
    }

    $(document).on('click', '.cart-aux-tabs .toggle-favorite', function(e) {
        e.preventDefault();
        @guest
        toastr.error('Please login to add items to favorites');
        return;
        @endguest

        var $button = $(this);
        var $icon = $button.find('.favorite-icon');
        var productId = $button.data('product');
        var isAdding = !$icon.hasClass('fas');

        var url = (isAdding
            ? '{{ route("favorite.add", "") }}/'
            : '{{ route("favorite.remove", "") }}/') + productId;

        $.post(url, { _token: '{{ csrf_token() }}' })
            .done(function(response) {
                if (!(response && response.success)) {
                    return;
                }
                $icon.toggleClass('fas far text-danger');
                $button.attr('title', isAdding ? 'Remove from wishlist' : 'Add to wishlist');
                toastr.success(isAdding ? 'Product added to favorites' : 'Product removed from favorites');
            })
            .fail(function(xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message)
                    ? xhr.responseJSON.message
                    : 'Favorite action failed';
                toastr.error(msg);
            });
    });

    // Auto-reload cart page if cart is updated from mini-cart or other tabs
    window.addEventListener('storage', function(e) {
        if (e.key === 'cancard_cart_updated_at') {
            location.reload();
        }
    });

    // Handle browser back/forward cache (bfcache)
    window.addEventListener('pageshow', function(event) {
        if (event.persisted || (window.performance && window.performance.getEntriesByType && window.performance.getEntriesByType('navigation')[0] && window.performance.getEntriesByType('navigation')[0].type === 'back_forward')) {
            window.location.reload();
        }
    });

    // Synchronize section title when switching tabs
    $('#cartAuxTabs a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
        var target = $(e.target).attr('href');
        if (target === '#cart-tab-buyagain') {
            $('.cart-aux-title').html('Buy Again');
        } else {
            $('.cart-aux-title').html('Saved Items &amp; Quick Reorder');
        }
    });
});
</script>
@endpush


