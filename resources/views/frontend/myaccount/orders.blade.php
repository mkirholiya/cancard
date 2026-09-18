@extends('layouts.frontend')
@section('content')

<main class="main-container myorderhere bg-light pt-2">
    <div class="myaccount-wrap py-3">
        <div class="container">
            <div class="myaccount-content-block row">
                <div class="col-md-3">
                    @include('frontend.myaccount.leftsidebar')
                </div>
                <div class="col-md-9">
                    <div class="right-con addresses-con">

                        <!-- Flash Messages -->
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert" style="border-radius: 8px;">
                                <i class="icon-times-circle mr-2"></i>{{ session('error') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="border-radius: 8px;">
                                <i class="icon-check-circle mr-2"></i>{{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <!-- Amazon-Style Orders Header Bar -->
                        <div class="amazon-page-header d-flex flex-wrap align-items-center justify-content-between mb-2">
                            <div>
                                <h1 class="amazon-main-title mb-0 pb-0 h5">Your Orders</h1>
                                <p class="text-muted small mb-0">Track packages, view details, and buy items again</p>
                            </div>
                            <div class="amazon-search-container mt-2 mt-md-0">
                                <form action="{{ route('orders') }}" method="GET" class="amazon-search-form d-flex align-items-center">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-white border-right-0 text-muted" style="border-radius: 6px 0 0 6px; border-color: #888c8c;">
                                                <i class="icon-search" style="font-size: 13px;"></i>
                                            </span>
                                        </div>
                                        <input type="text" name="search" value="{{ $search ?? '' }}"
                                               class="form-control amazon-search-input border-left-0"
                                               placeholder="Search all orders"
                                               style="border-color: #888c8c; height: 38px; font-size: 13px;">
                                        <div class="input-group-append">
                                            <button class="btn btn-dark amazon-search-btn font-weight-500" type="submit"
                                                    style="border-radius: 0 6px 6px 0; background: #303333; border-color: #303333; font-size: 13px; padding: 0 16px;">
                                                Search Orders
                                            </button>
                                        </div>
                                    </div>
                                    @if(!empty($search))
                                        <a href="{{ route('orders') }}" class="btn btn-link btn-sm text-danger ml-2 p-0 text-nowrap" title="Clear search">
                                            <i class="icon-times"></i> Clear
                                        </a>
                                    @endif
                                </form>
                            </div>
                        </div>

                        <!-- Amazon-Style Tabs -->
                        <div class="amazon-tabs-wrapper mb-3 border-bottom">
                            <ul class="nav amazon-nav-tabs">
                                <li class="nav-item">
                                    <a class="nav-link {{ ($statusTab ?? 'orders') === 'orders' ? 'active' : '' }}"
                                       href="{{ route('orders', array_merge(request()->except(['tab', 'page']), ['tab' => 'orders'])) }}">
                                        Orders
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ ($statusTab ?? '') === 'buy_again' ? 'active' : '' }}"
                                       href="{{ route('orders', array_merge(request()->except(['tab', 'page']), ['tab' => 'buy_again'])) }}">
                                        Buy Again
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ ($statusTab ?? '') === 'not_shipped' ? 'active' : '' }}"
                                       href="{{ route('orders', array_merge(request()->except(['tab', 'page']), ['tab' => 'not_shipped'])) }}">
                                        Not Yet Shipped
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ ($statusTab ?? '') === 'cancelled' ? 'active' : '' }}"
                                       href="{{ route('orders', array_merge(request()->except(['tab', 'page']), ['tab' => 'cancelled'])) }}">
                                        Cancelled Orders
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <!-- Orders Count and Time Period Filter -->
                        @if(($statusTab ?? 'orders') !== 'buy_again')
                        <div class="amazon-filter-row d-flex flex-wrap align-items-center justify-content-between mb-3 text-muted small">
                            <div>
                                <span class="font-weight-bold text-dark">{{ $totalOrders ?? 0 }} {{ ($totalOrders ?? 0) === 1 ? 'order' : 'orders' }}</span> placed in
                                <div class="d-inline-block ml-1">
                                    <select class="amazon-time-select form-control form-control-sm d-inline-block w-auto"
                                            onchange="window.location.href = this.value;">
                                        <option value="{{ route('orders', array_merge(request()->query(), ['time_filter' => '3months', 'page' => 1])) }}"
                                                {{ ($timeFilter ?? '') === '3months' ? 'selected' : '' }}>
                                            past 3 months
                                        </option>
                                        @foreach(($availableYears ?? []) as $yr)
                                            <option value="{{ route('orders', array_merge(request()->query(), ['time_filter' => $yr, 'page' => 1])) }}"
                                                    {{ ($timeFilter ?? '') == $yr ? 'selected' : '' }}>
                                                {{ $yr }}
                                            </option>
                                        @endforeach
                                        <option value="{{ route('orders', array_merge(request()->query(), ['time_filter' => 'all', 'page' => 1])) }}"
                                                {{ ($timeFilter ?? 'all') === 'all' ? 'selected' : '' }}>
                                            all time
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Tab: Buy Again Products View -->
                        @if(($statusTab ?? '') === 'buy_again')
                            @if(isset($buyAgainProducts) && $buyAgainProducts->isNotEmpty())
                                <div class="row pt-1">
                                    @foreach($buyAgainProducts as $bProduct)
                                        @php
                                            $bExists = !empty($bProduct->productimage) && Storage::disk()->exists('uploads/product-thumbnail/' . $bProduct->productimage);
                                            $bImgSrc = ($bExists && $bProduct->productimage)
                                                ? Storage::disk()->url('uploads/product-thumbnail/' . $bProduct->productimage)
                                                : (!empty($bProduct->productimage) ? Storage::disk()->url('uploads/product/' . $bProduct->productimage) : asset('frontend/img/no-image-placeholder.svg'));
                                            $bMeta = $bProduct->buy_again_meta ?? null;
                                            $bQty = max(1, (int) ($bMeta->last_qty ?? $bMeta->qty ?? 1));
                                        @endphp
                                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                                            <div class="amazon-item-card h-100 d-flex flex-column justify-content-between p-3 border rounded bg-white shadow-sm">
                                                <div class="text-center mb-2">
                                                    <a href="{{ route('productdetail', $bProduct->slug) }}" class="d-inline-block">
                                                        <img src="{{ $bImgSrc }}" alt="{{ $bProduct->productname }}" class="amazon-buyagain-img" style="width: 100px; height: 100px; object-fit: contain;">
                                                    </a>
                                                </div>
                                                <div class="flex-grow-1 mb-2">
                                                    <a href="{{ route('productdetail', $bProduct->slug) }}" class="amazon-product-title font-weight-500 d-block mb-1" title="{{ $bProduct->productname }}">
                                                        {{ $bProduct->productname }}
                                                    </a>
                                                    @if($bMeta && !empty($bMeta->orderno))
                                                        <small class="text-muted d-block" style="font-size: 11px;">
                                                            Purchased in {{ $bMeta->orderno }}
                                                        </small>
                                                    @endif
                                                    <div class="font-weight-bold text-dark mt-1" style="font-size: 13px;">
                                                        {{ formatAmount($bProduct->discountprice ?: $bProduct->price) }}
                                                    </div>
                                                </div>
                                                <button type="button"
                                                        class="amazon-buy-again-btn w-100"
                                                        data-product-id="{{ $bProduct->id }}"
                                                        data-qty="{{ $bQty }}">
                                                    <svg class="amazon-buy-again-icon mr-1" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
                                                        <path d="M21 3v5h-5"></path>
                                                        <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path>
                                                        <path d="M3 21v-5h5"></path>
                                                        <rect x="9" y="10" width="6" height="6" rx="1"></rect>
                                                        <path d="M10.5 10V8.5a1.5 1.5 0 0 1 3 0V10"></path>
                                                    </svg>
                                                    Buy It Again
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="amazon-empty-state text-center py-5 bg-white rounded border">
                                    <div class="empty-icon-circle mb-3 mx-auto">
                                        <i class="icon-redo" style="font-size: 28px; color: #565959;"></i>
                                    </div>
                                    <h5 class="font-weight-bold text-dark mb-2">No products available for Buy Again yet</h5>
                                    <p class="text-muted small mb-4">When you place orders, previously purchased items will appear here for fast reordering.</p>
                                    <a href="{{ route('store') }}" class="btn amazon-btn-yellow font-weight-500 px-4">
                                        Start Shopping
                                    </a>
                                </div>
                            @endif

                        <!-- Main Orders List View -->
                        @else
                            @if(isset($orders) && $orders->count() > 0)
                                @foreach($orders as $order)
                                    @php
                                        $rawDate = $order->order_date ?: $order->created_at;
                                        $placedDate = $rawDate ? \Carbon\Carbon::parse($rawDate)->format('d F Y') : '-';
                                        $orderNumberClean = !empty($order->orderno) ? ltrim($order->orderno, '#') : $order->id;

                                        // Recipient name
                                        $recipientName = trim(($order->sfirstname . ' ' . $order->slastname)) ?: trim(($order->bfirstname . ' ' . $order->blastname));
                                        if (empty($recipientName)) {
                                            $recipientName = auth()->user()->name ?: 'Customer';
                                        }

                                        // Status logic
                                        $status = strtolower($order->status ?: 'pending');
                                        $isDelivered = in_array($status, ['delivered', 'completed']);
                                        $isShipped = in_array($status, ['shipped']);
                                        $isCancelled = in_array($status, ['cancelled', 'declined', 'failed']);
                                        $isPending = in_array($status, ['pending', 'awaiting_payment', 'underreview', 'received']);
                                        $isProcessing = in_array($status, ['processing']);

                                        // Delivery / Status Headline
                                        if ($isDelivered) {
                                            $delivDate = $order->delivered_date ?: $order->updated_at;
                                            $statusHeadline = 'Delivered ' . ($delivDate ? \Carbon\Carbon::parse($delivDate)->format('d F') : '');
                                            $statusSubtext = 'Package was handed to resident';
                                        } elseif ($isShipped) {
                                            $shipDate = $order->shipped_date ?: $order->updated_at;
                                            $statusHeadline = 'Shipped ' . ($shipDate ? \Carbon\Carbon::parse($shipDate)->format('d F') : '');
                                            $statusSubtext = !empty($order->trackingdetails) ? $order->trackingdetails : 'Your package is on its way';
                                        } elseif ($isProcessing) {
                                            $statusHeadline = 'Preparing for shipment';
                                            $statusSubtext = 'We are processing your order items';
                                        } elseif ($isCancelled) {
                                            $statusHeadline = 'Cancelled';
                                            $statusSubtext = 'This order has been cancelled';
                                        } else {
                                            $statusHeadline = 'Order Placed';
                                            $statusSubtext = 'We have received your order and are verifying details';
                                        }

                                        // Return Window Calculation (e.g. 10 days after delivery/order)
                                        $baseReturnDate = $order->delivered_date ?: ($order->order_date ?: $order->created_at);
                                        $returnCloseDate = $baseReturnDate ? \Carbon\Carbon::parse($baseReturnDate)->addDays(10) : now();
                                        $isReturnClosed = now()->gt($returnCloseDate);
                                        $returnText = '';

                                        // Invoice checks
                                        $hasUploadedInvoice = $order->invoice_type == 1 && !empty($order->invoice_uploaded_file);
                                        $hasSystemInvoice = $order->invoice_type == 2;
                                        $isPaid = (!empty($order->stripe_status) && in_array(strtolower($order->stripe_status), ['succeeded', 'success'], true))
                                            || !empty($order->payment_id)
                                            || (strtolower($order->payment_type ?? '') === 'online paid');
                                        $isPO = ($order->payment_type === 'Purchase Order') || !empty($order->purchaseno) || !empty($order->purchasedoc);
                                        $isPendingPO = $isPO && !$isPaid;

                                        // Tracking URL
                                        $hasTracking = !empty($order->trackingurl);
                                    @endphp

                                    <!-- Amazon Order Card -->
                                    <div class="amazon-order-card mb-4">
                                        <!-- Card Header -->
                                        <div class="amazon-order-header d-flex flex-wrap justify-content-between align-items-center">
                                            <!-- Left Details (Order Placed, Total, Ship To) -->
                                            <div class="amazon-header-left d-flex flex-wrap align-items-center">
                                                <!-- Order Placed -->
                                                <div class="amazon-header-col mr-4 mr-md-5 mb-2 mb-md-0">
                                                    <span class="a-label">ORDER PLACED</span>
                                                    <span class="a-value">{{ $placedDate }}</span>
                                                </div>

                                                <!-- Total -->
                                                <div class="amazon-header-col mr-4 mr-md-5 mb-2 mb-md-0">
                                                    <span class="a-label">TOTAL</span>
                                                    <span class="a-value font-weight-bold">{{ formatAmount($order->totalamount) }}</span>
                                                </div>

                                                <!-- Ship To with Popover -->
                                                <div class="amazon-header-col mb-2 mb-md-0 position-relative ship-to-container">
                                                    <span class="a-label">SHIP TO</span>
                                                    <div class="dropdown">
                                                        <a href="javascript:void(0)" class="a-ship-to-link dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            {{ $recipientName }}&nbsp;▾
                                                        </a>
                                                        <div class="dropdown-menu amazon-ship-popover p-3 shadow border" style="min-width: 260px; border-radius: 8px;">
                                                            <h6 class="font-weight-bold text-dark mb-1" style="font-size: 13px;">{{ $recipientName }}</h6>
                                                            <div class="text-muted small mb-0" style="line-height: 1.4;">
                                                                {{ $order->sstreetaddress1 ?: $order->bstreetaddress1 }}
                                                                @if($order->sstreetaddress2 || $order->bstreetaddress2)
                                                                    <br>{{ $order->sstreetaddress2 ?: $order->bstreetaddress2 }}
                                                                @endif
                                                                <br>{{ $order->scity ?: $order->bcity }}, {{ $order->spostcode ?: $order->bpostcode }}
                                                                <br>{{ $order->scountry ?: $order->bcountry }}
                                                                @if(!empty($order->phone))
                                                                    <br><span class="mt-1 d-inline-block">Phone: {{ $order->phone }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Right Details (Order #, View Order Details, Invoice) -->
                                            <div class="amazon-header-right text-md-right mt-2 mt-md-0">
                                                <div class="a-order-number-line mb-1">
                                                    <span class="a-label text-muted">ORDER # {{ $orderNumberClean }}</span>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-md-end flex-wrap" style="gap: 8px;">
                                                    <a href="{{ route('orderdetail', $order->id) }}" class="amazon-view-details-pill">
                                                        View order details
                                                    </a>

                                                    <!-- Invoice Dropdown / Link -->
                                                    <div class="dropdown d-inline-block">
                                                        <a href="javascript:void(0)" class="amazon-invoice-link dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            Invoice <i class="icon-angle-down ml-1" style="font-size: 10px;"></i>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-right shadow-sm border" style="border-radius: 6px; font-size: 13px;">
                                                            @if($isPendingPO)
                                                                <span class="dropdown-item text-muted disabled" style="cursor: not-allowed;">
                                                                    <i class="icon-clock mr-2"></i>Invoice (Pending Payment)
                                                                </span>
                                                            @elseif($hasUploadedInvoice)
                                                                <a class="dropdown-item" href="{{ Storage::disk()->url('uploads/invoice_file/' . $order->invoice_uploaded_file) }}" target="_blank">
                                                                    <i class="icon-file-invoice mr-2 text-success"></i>Download Tax Invoice
                                                                </a>
                                                            @elseif($hasSystemInvoice || $isPaid)
                                                                <a class="dropdown-item" href="{{ route('invoice', $order->id) }}" target="_blank">
                                                                    <i class="icon-file-invoice mr-2 text-success"></i>View Tax Invoice
                                                                </a>
                                                            @else
                                                                <a class="dropdown-item" href="{{ route('orderdetail', $order->id) }}">
                                                                    <i class="icon-file-invoice mr-2 text-primary"></i>View Order Summary
                                                                </a>
                                                            @endif
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="{{ route('orderdetail', $order->id) }}">
                                                                <i class="icon-print mr-2 text-muted"></i>Printable Order Summary
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Card Body -->
                                        <div class="amazon-order-body">
                                            <!-- Delivery / Status Headline -->
                                            <div class="amazon-status-section mb-3">
                                                <h3 class="amazon-delivery-title mb-0">
                                                    {{ $statusHeadline }}
                                                </h3>
                                                <p class="amazon-delivery-subtitle text-muted mb-0">
                                                    {{ $statusSubtext }}
                                                </p>
                                            </div>

                                            <!-- Content Grid: Products (Left) + Actions (Right) -->
                                            <div class="amazon-card-content d-flex flex-column flex-lg-row justify-content-between align-items-stretch">
                                                <!-- Left: Ordered Products Items -->
                                                <div class="amazon-products-list flex-grow-1 pr-lg-4 mb-3 mb-lg-0">
                                                    @if($order->order_items && $order->order_items->count() > 0)
                                                        <div class="d-flex flex-wrap amazon-items-row" style="gap: 24px;">
                                                            @foreach($order->order_items as $item)
                                                                @php
                                                                    $hasProduct = $item->product && !empty($item->product->slug);
                                                                    $prodImg = $hasProduct ? $item->product->productimage : null;
                                                                    $existsThumb = !empty($prodImg) && Storage::disk()->exists('uploads/product-thumbnail/' . $prodImg);
                                                                    $imgSrc = ($existsThumb && $prodImg)
                                                                        ? Storage::disk()->url('uploads/product-thumbnail/' . $prodImg)
                                                                        : (!empty($prodImg) ? Storage::disk()->url('uploads/product/' . $prodImg) : asset('frontend/img/no-image-placeholder.svg'));
                                                                    $productTitle = $hasProduct ? $item->product->productname : ($item->productname ?: 'Ordered Item');
                                                                    $productUrl = $hasProduct ? route('productdetail', $item->product->slug) : route('orderdetail', $order->id);
                                                                @endphp
                                                                <div class="amazon-product-col d-flex flex-column justify-content-between" style="width: 155px; max-width: 100%;">
                                                                    <div>
                                                                        <!-- Product Image -->
                                                                        <div class="amazon-item-image-wrapper mb-2 text-center">
                                                                            <a href="{{ $productUrl }}" class="d-inline-block">
                                                                                <img src="{{ $imgSrc }}" alt="{{ $productTitle }}" class="amazon-product-thumb">
                                                                            </a>
                                                                        </div>

                                                                        <!-- Product Title (Truncated 2-line link) -->
                                                                        <a href="{{ $productUrl }}" class="amazon-product-link font-weight-500 d-block mb-1" title="{{ $productTitle }}">
                                                                            {{ Str::limit($productTitle, 38) }}
                                                                        </a>

                                                                        <!-- Return Window Note / Qty -->
                                                                        {{--<div class="amazon-return-note text-muted mb-2">
                                                                            {{ $returnText }}
                                                                        </div>--}}
                                                                    </div>

                                                                    <!-- Buy It Again Yellow Pill Button -->
                                                                    @if($hasProduct)
                                                                        <button type="button"
                                                                                class="amazon-buy-again-btn w-100"
                                                                                data-product-id="{{ $item->product_id }}"
                                                                                data-qty="{{ max(1, (int)$item->qty) }}">
                                                                            <svg class="amazon-buy-again-icon mr-1" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
                                                                                <path d="M21 3v5h-5"></path>
                                                                                <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path>
                                                                                <path d="M3 21v-5h5"></path>
                                                                                <rect x="9" y="10" width="6" height="6" rx="1"></rect>
                                                                                <path d="M10.5 10V8.5a1.5 1.5 0 0 1 3 0V10"></path>
                                                                            </svg>
                                                                            Buy It Again
                                                                        </button>
                                                                    @else
                                                                        <a href="{{ route('orderdetail', $order->id) }}" class="btn btn-sm btn-outline-secondary amazon-btn-pill w-100 font-weight-500">
                                                                            View item
                                                                        </a>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <div class="p-3 bg-light rounded text-muted small">
                                                            <i class="icon-info-circle mr-1"></i> No individual line items available for this order.
                                                            <a href="{{ route('orderdetail', $order->id) }}" class="ml-2 font-weight-500 text-primary">View order summary</a>
                                                        </div>
                                                    @endif
                                                </div>

                                                <!-- Right: Action Buttons Column -->
                                                <div class="amazon-actions-col flex-shrink-0" style="width: 230px; max-width: 100%;">
                                                    <div class="d-flex flex-column" style="gap: 8px;">
                                                        <!-- Primary Action: Get product support -->
                                                        <a href="{{ route('service-ticket.create') }}" class="amazon-btn-yellow text-center text-decoration-none">
                                                            Get product support
                                                        </a>

                                                        <!-- Secondary Action: Track package -->
                                                        @if($hasTracking)
                                                            <a href="{{ $order->trackingurl }}" target="_blank" class="amazon-btn-white text-center text-decoration-none">
                                                                Track package
                                                            </a>
                                                        @else
                                                            {{--<a href="{{ route('orderdetail', $order->id) }}" class="amazon-btn-white text-center text-decoration-none">
                                                                Track package
                                                            </a>--}}
                                                        @endif

                                                        <!-- If Purchase Order Pending Payment -->
                                                        @if($isPendingPO)
                                                            <a href="{{ !empty($order->stripe_payment_link) ? $order->stripe_payment_link : route('order.pay-stripe', $order->id) }}"
                                                               class="amazon-btn-yellow text-center text-decoration-none"
                                                               style="background: #f59e0b; border-color: #d97706; color: #111;">
                                                                <i class="icon-credit-card mr-1"></i> Pay Now
                                                            </a>
                                                        @endif

                                                        <!-- View order details shortcut -->
                                                        <a href="{{ route('orderdetail', $order->id) }}" class="amazon-btn-white text-center text-decoration-none" style="font-size: 12px; padding: 6px 14px;">
                                                            View order details
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                <!-- Pagination Links -->
                                @if($orders->hasPages())
                                    <div class="amazon-pagination-container d-flex justify-content-center mt-4">
                                        {!! $orders->links('pagination::bootstrap-4') !!}
                                    </div>
                                @endif
                            @else
                                <!-- Empty State -->
                                <div class="amazon-empty-state text-center py-5 bg-white rounded border">
                                    <div class="empty-icon-circle mb-3 mx-auto">
                                        <i class="icon-box-open" style="font-size: 32px; color: #565959;"></i>
                                    </div>
                                    <h5 class="font-weight-bold text-dark mb-2">
                                        @if(!empty($search))
                                            No orders match "{{ $search }}"
                                        @else
                                            No orders placed yet
                                        @endif
                                    </h5>
                                    <p class="text-muted small mb-4">
                                        @if(!empty($search))
                                            Try checking for spelling errors or searching by order number or PO.
                                        @else
                                            Your order history and tracking will appear here once you place an order.
                                        @endif
                                    </p>
                                    @if(!empty($search))
                                        <a href="{{ route('orders') }}" class="btn amazon-btn-white font-weight-500 px-4 mr-2">
                                            View all orders
                                        </a>
                                    @endif
                                    <a href="{{ route('store') }}" class="btn amazon-btn-yellow font-weight-500 px-4">
                                        <i class="icon-shopping-bag mr-1"></i> Start Shopping
                                    </a>
                                </div>
                            @endif
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection

@push('styles')
<style>
/* ==========================================================
   AMAZON STYLE ORDERS PAGE STYLES
   ========================================================== */
.dropdown-toggle:after {
    content: "";
    display: none;
}
/* Main Container & Base */
.myorderhere {
    background-color: #f7f8f8 !important;
    min-height: 80vh;
}

.amazon-main-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: #0f1111;
    letter-spacing: -0.3px;
}

/* Amazon Search Form */
.amazon-search-container {
    min-width: 280px;
}

.amazon-search-input:focus {
    border-color: #e77600 !important;
    box-shadow: 0 0 0 3px rgba(228, 121, 17, 0.25) !important;
}

/* Amazon Nav Tabs */
.amazon-tabs-wrapper {
    border-bottom: 1px solid #d5d9d9 !important;
}

.amazon-nav-tabs {
    border-bottom: none;
    gap: 20px;
}

.amazon-nav-tabs .nav-link {
    border: none;
    background: transparent;
    color: #565959;
    font-size: 14px;
    font-weight: 500;
    padding: 8px 4px 10px 4px;
    position: relative;
    transition: color 0.15s ease;
    text-decoration: none;
}

.amazon-nav-tabs .nav-link:hover {
    color: #0f1111;
}

.amazon-nav-tabs .nav-link.active {
    color: #0f1111;
    font-weight: 700;
    background: transparent;
    border: none;
}

.amazon-nav-tabs .nav-link.active::after {
    content: '';
    position: absolute;
    bottom: -1px;
    left: 0;
    right: 0;
    height: 3px;
    background-color: #e77600;
    border-radius: 3px 3px 0 0;
}

/* Filter Row & Select */
.amazon-time-select {
    height: 30px;
    font-size: 12px;
    border-radius: 6px;
    border-color: #d5d9d9;
    background-color: #f0f2f2;
    color: #0f1111;
    font-weight: 500;
    padding: 2px 24px 2px 8px;
    box-shadow: 0 1px 2px rgba(15, 17, 17, 0.15);
    cursor: pointer;
}

.amazon-time-select:focus {
    border-color: #e77600;
    box-shadow: 0 0 0 3px rgba(228, 121, 17, 0.2);
}

/* Amazon Order Card */
.amazon-order-card {
    background-color: #ffffff;
    border: 1px solid #d5d9d9;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    transition: box-shadow 0.2s ease;
}

.amazon-order-card:hover {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

/* Card Header */
.amazon-order-header {
    background-color: #f0f2f2;
    border-bottom: 1px solid #d5d9d9;
    padding: 14px 18px;
    color: #565959;
    font-size: 13px;
}

.a-label {
    display: block;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #565959;
    font-weight: 500;
    line-height: 1.2;
    margin-bottom: 2px;
}

.a-value {
    display: block;
    font-size: 13px;
    color: #0f1111;
    line-height: 1.3;
}

.a-ship-to-link {
    color: #007185;
    font-size: 13px;
    text-decoration: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
}

.a-ship-to-link:hover {
    color: #c7511f;
    text-decoration: underline;
}

.amazon-ship-popover {
    font-size: 13px;
    color: #0f1111;
}

/* View Details Pill Button in Header */
.amazon-view-details-pill {
    display: inline-block;
    padding: 3px 12px;
    font-size: 12px;
    font-weight: 500;
    color: #007185;
    background-color: #ffffff;
    border: 1px solid #d5d9d9;
    border-radius: 8px;
    text-decoration: none;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    transition: all 0.15s ease;
}

.amazon-view-details-pill:hover {
    color: #c7511f;
    background-color: #f7fafa;
    border-color: #b0b4b4;
    text-decoration: none;
}

.amazon-invoice-link {
    color: #007185;
    font-size: 12px;
    font-weight: 500;
    text-decoration: none;
    padding: 3px 6px;
    cursor: pointer;
}

.amazon-invoice-link:hover {
    color: #c7511f;
    text-decoration: underline;
}

/* Card Body */
.amazon-order-body {
    padding: 18px 20px;
    background-color: #ffffff;
}

.amazon-delivery-title {
    font-size: 18px;
    font-weight: 700;
    color: #0f1111;
    line-height: 1.25;
}

.amazon-delivery-subtitle {
    font-size: 13px;
    color: #565959;
    margin-top: 2px;
}

/* Ordered Products Items */
.amazon-item-image-wrapper {
    width: 100px;
    height: 100px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #fff;
    border-radius: 6px;
    margin: 0 auto 8px auto;
}

.amazon-product-thumb {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    transition: transform 0.2s ease;
}

.amazon-product-thumb:hover {
    transform: scale(1.04);
}

.amazon-product-link {
    color: #007185;
    font-size: 13px;
    line-height: 1.35;
    text-decoration: none;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    min-height: 35px;
}

.amazon-product-link:hover {
    color: #c7511f;
    text-decoration: underline;
}

.amazon-return-note {
    font-size: 12px;
    line-height: 1.3;
    color: #565959;
    min-height: 32px;
}

/* Amazon Buttons */
.amazon-buy-again-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background-color: #ffd814;
    border: 1px solid #fcd200;
    border-radius: 9999px;
    padding: 6px 14px;
    font-size: 12px;
    font-weight: 500;
    color: #0f1111;
    box-shadow: 0 2px 5px 0 rgba(213, 217, 217, 0.5);
    cursor: pointer;
    text-decoration: none;
    transition: all 0.15s ease;
    white-space: nowrap;
}

.amazon-buy-again-btn:hover {
    background-color: #f7ca00;
    border-color: #f2c200;
    color: #0f1111;
    box-shadow: 0 2px 5px 0 rgba(213, 217, 217, 0.8);
    text-decoration: none;
}

.amazon-buy-again-btn:active {
    background-color: #f0b800;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.15);
}

.amazon-buy-again-icon {
    flex-shrink: 0;
}

/* Action Buttons Column */
.amazon-btn-yellow {
    display: block;
    background-color: #ffd814;
    border: 1px solid #fcd200;
    border-radius: 9999px;
    padding: 7px 16px;
    font-size: 13px;
    font-weight: 500;
    color: #0f1111 !important;
    box-shadow: 0 2px 5px 0 rgba(213, 217, 217, 0.5);
    transition: all 0.15s ease;
    text-decoration: none;
}

.amazon-btn-yellow:hover {
    background-color: #f7ca00;
    border-color: #f2c200;
    box-shadow: 0 2px 5px 0 rgba(213, 217, 217, 0.8);
    text-decoration: none;
}

.amazon-btn-white {
    display: block;
    background-color: #ffffff;
    border: 1px solid #d5d9d9;
    border-radius: 9999px;
    padding: 7px 16px;
    font-size: 13px;
    font-weight: 500;
    color: #0f1111 !important;
    box-shadow: 0 2px 5px 0 rgba(213, 217, 217, 0.3);
    transition: all 0.15s ease;
    text-decoration: none;
}

.amazon-btn-white:hover {
    background-color: #f7fafa;
    border-color: #c7cbcb;
    box-shadow: 0 2px 5px 0 rgba(213, 217, 217, 0.5);
    text-decoration: none;
}

/* Empty State */
.amazon-empty-state {
    padding: 48px 24px;
    border-radius: 8px;
    border: 1px solid #d5d9d9;
}

.empty-icon-circle {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background-color: #f0f2f2;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Pagination Styling */
.amazon-pagination-container .pagination {
    gap: 4px;
}

.amazon-pagination-container .page-item .page-link {
    color: #0f1111;
    border: 1px solid #d5d9d9;
    border-radius: 6px;
    padding: 6px 12px;
    font-size: 13px;
    font-weight: 500;
    background-color: #ffffff;
}

.amazon-pagination-container .page-item.active .page-link {
    background-color: #e77600;
    border-color: #e77600;
    color: #ffffff;
}

.amazon-pagination-container .page-item.disabled .page-link {
    color: #999;
    background-color: #f7f8f8;
    border-color: #e3e6e6;
}

@media (max-width: 991.98px) {
    .amazon-actions-col {
        width: 100% !important;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #f0f2f2;
    }
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // "Buy It Again" AJAX Add to Cart handler
    $(document).on('click', '.amazon-buy-again-btn', function(e) {
        e.preventDefault();
        var $btn = $(this);
        var productId = $btn.data('product-id');
        var qty = parseInt($btn.data('qty'), 10) || 1;

        if ($btn.prop('disabled')) {
            return;
        }

        var originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm mr-1" role="status" aria-hidden="true"></span> Adding...');

        $.ajax({
            url: "{{ url('/cart/data/store') }}/" + productId,
            type: "POST",
            dataType: "json",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                qty: qty
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message || 'Item added to your cart');

                    // Temporary visual feedback
                    $btn.html('<i class="icon-check mr-1 text-success"></i> Added!');
                    setTimeout(function() {
                        $btn.prop('disabled', false).html(originalHtml);
                    }, 1800);

                    // Update global cart counts
                    if (typeof refreshcart === 'function' && response.cartCount !== undefined) {
                        refreshcart({ cartCount: response.cartCount });
                    }
                    if ($('#cartitemcount').length && response.cartCount !== undefined) {
                        $('#cartitemcount').text(response.cartCount);
                    }

                    // Refresh mini cart if present
                    $.ajax({
                        url: "{{ route('cart.mini') }}",
                        type: "GET",
                        dataType: 'json',
                        success: function(mini) {
                            var html = mini.html || mini.carts;
                            if (html && $('#minicartresults').length) {
                                $('#minicartresults').html(html);
                            }
                        }
                    });

                    if (response.redirect) {
                        window.location.href = response.redirect;
                    }
                } else {
                    $btn.prop('disabled', false).html(originalHtml);
                    if (response.redirect) {
                        window.location.href = response.redirect;
                    } else {
                        toastr.warning(response.message || 'Could not add item to cart');
                    }
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html(originalHtml);
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error adding item to cart';
                toastr.error(msg);
            }
        });
    });
});
</script>
@endpush