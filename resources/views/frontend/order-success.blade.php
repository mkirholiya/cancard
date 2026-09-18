@extends('layouts.frontend')
@section('content')
<div class="maininnerpage">
    <!-- Hero Section -->
    <section class="hero-banner py-5 text-center position-relative" style="background: linear-gradient(135deg, rgba(9, 88, 163, 0.9), rgba(35, 69, 123, 0.9)), url('{{ asset('frontend/img/contact-us.jpg') }}'); background-size: cover; background-position: center; min-height: 400px; display: flex; align-items: center;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="thank-you-icon mb-4">
                        <div class="success-circle mx-auto" style="width: 100px; height: 100px; background: #28a745; border-radius: 50%; display: flex; align-items: center; justify-content: center; animation: scaleIn 0.6s ease-out;">
                            <i class="icon-check text-white" style="font-size: 48px;"></i>
                        </div>
                    </div>
                    <h1 class="text-white mb-3" style="font-size: 3rem; font-weight: 700; animation: fadeInUp 0.8s ease-out;">Order Confirmed!</h1>
                    <p class="lead text-white mb-4" style="font-size: 1.25rem; animation: fadeInUp 1s ease-out;">Thank you for your order</p>
                    <p class="text-white mb-0" style="animation: fadeInUp 1.2s ease-out;">We've received your order and will process it shortly.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Order Details Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Order Summary Card -->
                    <div class="card border-0 shadow-lg mb-4" style="border-radius: 15px;">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <h5 class="text-muted mb-2">Order Information</h5>
                                    <div class="order-info">
                                        <p class="mb-2"><strong>Order Number:</strong> <span class="text-primary">{{ $order->orderno ?? 'N/A' }}</span></p>
                                        <p class="mb-2"><strong>Order Date:</strong> <span>{{ $order->created_at ? formatDate($order->created_at) : 'N/A' }}</span></p>
                                        <p class="mb-0"><strong>Email:</strong> <span>{{ $order->email ?? 'N/A' }}</span></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-muted mb-2">Payment Method</h5>
                                    <div class="payment-info">
                                        <p class="mb-0">
                                            @if(isset($order->payment_type) && $order->payment_type == 'Purchase Order')
                                                <i class="icon-file-invoice text-primary mr-2"></i>Purchase Order
                                            @elseif($order->payment_id && isset($order->payment) && $order->payment->payment_type == 'Purchase Order')
                                                <i class="icon-file-invoice text-primary mr-2"></i>Purchase Order
                                            @else
                                                <i class="icon-credit-card text-primary mr-2"></i>Online Payment
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Amount Breakdown -->
                    <div class="card border-0 shadow-lg mb-4" style="border-radius: 15px;">
                        <div class="card-body p-4">
                            <h5 class="text-muted mb-4">Order Summary</h5>
                            <div class="amount-breakdown">
                                <div class="row mb-2">
                                    <div class="col-8">Subtotal:</div>
                                    <div class="col-4 text-right">${{ $order->subtotal ? number_format($order->subtotal, 2) : '0.00' }}</div>
                                </div>
                                @if($order->totalamount && $order->totalamount > $order->subtotal)
                                <div class="row mb-2">
                                    <div class="col-8">Tax:</div>
                                    <div class="col-4 text-right">${{ number_format($order->tax, 2) }}</div>
                                </div>
                                @endif
                                <div class="row mb-2">
                                    <div class="col-8">Shipping:</div>
                                    <div class="col-4 text-right">${{ $order->shipping ? number_format($order->shipping, 2) : '0.00' }}</div>
                                </div>

                                @php
                                    $orderDiscount = (float) (!empty($order->discountamount) ? $order->discountamount : ($order->coupon_discount ?? 0));
                                    $subtotalAfterDiscount = max(0, (float)$order->subtotal - $orderDiscount);
                                @endphp
                                @if($orderDiscount > 0)
                                <div class="row mb-2">
                                    <div class="col-8">
                                        Discounted
                                        @if(!empty($order->couponcode))
                                            <span class="badge badge-light border ml-1 text-dark" style="font-size:11px;">{{ $order->couponcode }}</span>
                                        @endif
                                        <span class="text-success font-weight-bold ml-1">(-${{ number_format($orderDiscount, 2) }})</span>:
                                    </div>
                                    <div class="col-4 text-right font-weight-bold">${{ number_format($subtotalAfterDiscount, 2) }}</div>
                                </div>
                                @endif
                                <div class="row pt-3 border-top">
                                    <div class="col-8"><strong>Total Amount:</strong></div>
                                    <div class="col-4 text-right"><strong class="text-success h5">${{ $order->totalamount ? number_format($order->totalamount, 2) : '0.00' }}</strong></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Cards -->
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 border-0 shadow-sm" style="border-radius: 15px; transition: transform 0.3s ease;">
                                <div class="card-body p-4 text-center">
                                    <i class="icon-list-alt mb-3" style="font-size: 48px; color: var(--blue-600);"></i>
                                    <h4 class="mb-3" style="color: var(--blue-900);">View Orders</h4>
                                    <p class="text-muted mb-4">Track and manage all your orders in one place</p>
                                    <a href="{{ route('orders') }}" class="btn btn-primary px-4" style="border-radius: 25px; background: var(--blue-600); border: none;">
                                        My Orders <i class="icon-arrow-right ml-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 border-0 shadow-sm" style="border-radius: 15px; transition: transform 0.3s ease;">
                                <div class="card-body p-4 text-center">
                                    <i class="icon-shopping-bag mb-3" style="font-size: 48px; color: var(--blue-600);"></i>
                                    <h4 class="mb-3" style="color: var(--blue-900);">Continue Shopping</h4>
                                    <p class="text-muted mb-4">Explore more healthcare & industrial solutions</p>
                                    <a href="{{ route('store') }}" class="btn btn-outline-primary px-4" style="border-radius: 25px; border: 2px solid var(--blue-600); color: var(--blue-600);">
                                        Shop More <i class="icon-shopping-cart ml-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Email Confirmation Notice -->
                    <div class="alert alert-info border-0 shadow-sm mt-4" style="border-radius: 15px; background: linear-gradient(135deg, #e3f2fd, #f3e5f5);">
                        <div class="d-flex align-items-center">
                            <i class="icon-envelope text-info mr-3" style="font-size: 24px;"></i>
                            <div>
                                <h6 class="mb-1">Order Confirmation Email Sent</h6>
                                <p class="mb-0 text-muted">We've sent a detailed order confirmation to <strong>{{ $order->email ?? 'your email address' }}</strong>. Please check your inbox.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
@keyframes scaleIn {
    0% {
        transform: scale(0);
        opacity: 0;
    }
    50% {
        transform: scale(1.1);
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

@keyframes fadeInUp {
    0% {
        transform: translateY(30px);
        opacity: 0;
    }
    100% {
        transform: translateY(0);
        opacity: 1;
    }
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
}

.btn-primary:hover {
    background: var(--blue-700) !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.btn-outline-primary:hover {
    background: var(--blue-600) !important;
    color: white !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.success-circle {
    box-shadow: 0 10px 30px rgba(40, 167, 69, 0.3);
}

.order-info p, .payment-info p {
    font-size: 14px;
    line-height: 1.6;
}

.amount-breakdown .row {
    font-size: 15px;
}

@media (max-width: 768px) {
    .hero-banner h1 {
        font-size: 2rem !important;
    }

    .hero-banner .lead {
        font-size: 1.1rem !important;
    }
}
</style>
@endsection
