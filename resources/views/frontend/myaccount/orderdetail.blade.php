@extends('layouts.frontend')
@section('content')

@php
use Illuminate\Support\Facades\Storage;

$statusConfig = [
    'pending'          => ['color' => 'warning',   'icon' => 'fa-clock',         'label' => 'Pending'],
    'processing'       => ['color' => 'info',       'icon' => 'fa-cog',           'label' => 'Processing'],
    'awaiting_payment' => ['color' => 'secondary',  'icon' => 'fa-credit-card',   'label' => 'Awaiting Payment'],
    'shipped'          => ['color' => 'primary',    'icon' => 'fa-shipping-fast', 'label' => 'Shipped'],
    'delivered'        => ['color' => 'success',    'icon' => 'fa-box',           'label' => 'Delivered'],
    'completed'        => ['color' => 'success',    'icon' => 'fa-check-circle',  'label' => 'Completed'],
    'cancelled'        => ['color' => 'danger',     'icon' => 'fa-times-circle',  'label' => 'Cancelled'],
    'refunded'         => ['color' => 'dark',       'icon' => 'fa-undo',          'label' => 'Refunded'],
];
$sc = $statusConfig[strtolower($order->status)] ?? ['color' => 'secondary', 'icon' => 'fa-circle', 'label' => ucfirst($order->status)];

$hasInvoice      = $order->invoice_type == 1 && !empty($order->invoice_uploaded_file);
$hasSystemInvoice = $order->invoice_type == 2;
$hasTracking     = !empty($order->trackingurl);
$isPO            = $order->payment_type === 'Purchase Order';
$isOnlinePaid    = $order->payment_type === 'Online Paid';
$hasPODoc        = $isPO && !empty($order->purchasedoc) && Storage::disk()->exists('/uploads/orders/' . $order->purchasedoc);
@endphp


<main class="main-container profilearea od-page">
    <div class="myaccount-wrap py-4">
        <div class="container">
            <div class="myaccount-content-block row">

                {{-- ── Sidebar ── --}}
                <div class="col-md-3">
                    @include('frontend.myaccount.leftsidebar')
                </div>

                {{-- ── Main ── --}}
                <div class="col-md-9">

                    {{-- ── Page Header ── --}}
                    <div class="od-header-card">
                        <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap:12px;">
                            <div>
                                <h1 class="od-order-no">
                                    Order <span>{{ $order->orderno }}</span>
                                </h1>
                                <p class="od-order-meta">
                                    <i class="fas fa-calendar-alt"></i>
                                    Placed on {{ formatDate($order->order_date) }}
                                    &nbsp;&bull;&nbsp;
                                    <span class="od-status-pill badge-{{ $sc['color'] }}" style="display:inline-flex; vertical-align:middle;">
                                        <i class="fas {{ $sc['icon'] }}"></i>
                                        {{ $sc['label'] }}
                                    </span>
                                </p>
                            </div>
                            <div class="d-flex flex-wrap align-items-center" style="gap:8px;">
                                @if($hasTracking)
                                    <a href="{{ $order->trackingurl }}" target="_blank"
                                       class="od-action-btn btn btn-outline-info btn-sm">
                                        <i class="fas fa-truck"></i> Track Package
                                    </a>
                                @endif
                                @if($hasInvoice)
                                    <a href="{{ Storage::disk()->url('uploads/invoice_file/' . $order->invoice_uploaded_file) }}"
                                       target="_blank"
                                       class="od-action-btn btn btn-outline-success btn-sm">
                                        <i class="fas fa-file-invoice"></i> Invoice
                                    </a>
                                @elseif($hasSystemInvoice)
                                    <a href="{{ route('invoice', $order->id) }}"
                                       class="od-action-btn btn btn-outline-success btn-sm">
                                        <i class="fas fa-file-invoice"></i> Invoice
                                    </a>
                                @endif
                                <a href="{{ route('orders') }}"
                                   class="od-action-btn btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-arrow-left"></i> My Orders
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- ── Flash messages ── --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    <div class="row">

                        {{-- ── Left column ── --}}
                        <div class="col-lg-8">

                            {{-- ── Order Items ── --}}
                            <div class="od-card">
                                <div class="od-card-header">
                                    <h6 class="od-card-header-title">
                                        <i class="fas fa-shopping-cart"></i> Order Items
                                    </h6>
                                    <span class="badge badge-light border"
                                          style="font-size:12px; font-weight:600; color:#495057;">
                                        {{ $orderitems->count() }} {{ $orderitems->count() === 1 ? 'item' : 'items' }}
                                    </span>
                                </div>
                                <div class="table-responsive">
                                    <table class="table od-items-table">
                                        <thead>
                                            <tr>
                                                <th style="width:68px;">Image</th>
                                                <th>Product</th>
                                                <th class="text-center" style="width:70px;">Qty</th>
                                                <th class="text-right" style="width:100px;">Unit Price</th>
                                                <th class="text-right" style="width:110px;">Row Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($orderitems as $item)
                                            @php
                                                $hasProduct = $item->product && $item->product->slug;
                                                $reviewCheck = $hasProduct
                                                    ? App\Models\Review::where('user_id', auth()->id())
                                                        ->where('product_id', $item->product_id)->first()
                                                    : null;
                                                $canReview = $hasProduct
                                                    && in_array($order->status, ['shipped', 'delivered'])
                                                    && !$reviewCheck;
                                            @endphp
                                            <tr>
                                                <td>
                                                    @if($hasProduct)
                                                        <a href="{{ route('productdetail', $item->product->slug) }}">
                                                            <img src="{{ Storage::disk()->url('uploads/product/' . $item->product->productimage) }}"
                                                                 alt="{{ $item->product->productname }}"
                                                                 class="od-product-img">
                                                        </a>
                                                    @else
                                                        <img src="{{ asset('images/no-product-image.png') }}"
                                                             alt="Product unavailable"
                                                             class="od-product-img"
                                                             style="opacity:.4;">
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="od-product-name">
                                                        @if($hasProduct)
                                                            <a href="{{ route('productdetail', $item->product->slug) }}">
                                                                {{ $item->product->productname }}
                                                            </a>
                                                        @else
                                                            {{ $item->product ? $item->product->productname : 'Product unavailable' }}
                                                            <small class="text-muted d-block" style="font-weight:400;">(no longer available)</small>
                                                        @endif
                                                    </div>
                                                    @if(!empty($item->optionname))
                                                        <div class="od-product-option">
                                                            <i class="fas fa-tag" style="font-size:10px;"></i>
                                                            {{ $item->optionname }}
                                                        </div>
                                                    @endif
                                                    @if (!empty($item->accessories_json))
                                                        @php $accFe = json_decode($item->accessories_json, true); @endphp
                                                        @if (is_array($accFe) && count($accFe) > 0)
                                                            <div class="od-product-option small text-muted mt-1">
                                                                @foreach ($accFe as $ar)
                                                                    @if (is_array($ar))
                                                                        @php $arP = isset($ar['price']) ? (float) $ar['price'] : 0; @endphp
                                                                        <div><i class="fas fa-puzzle-piece" style="font-size:10px;"></i> {{ ($ar['group_name'] ?? '') !== '' ? ($ar['group_name'] ?? '').' — ' : '' }}{{ $ar['item_name'] ?? '' }}@if($arP > 0) <span class="text-nowrap">(+{{ formatAmount($arP) }})</span>@endif</div>
                                                                    @endif
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    @endif
                                                    @if($canReview)
                                                        <button type="button"
                                                                class="od-review-btn btn btn-outline-warning btn-sm"
                                                                data-toggle="modal"
                                                                data-target="#reviewModal"
                                                                data-product-id="{{ $item->product_id }}">
                                                            <i class="fas fa-star"></i> Write a Review
                                                        </button>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <span class="od-qty-badge">{{ $item->qty }}</span>
                                                </td>
                                                <td class="text-right" style="color:#74788d;">
                                                    @php
                                                        $oiPct = (float) ($item->qty_discount_percent ?? 0);
                                                        $oiBefore = isset($item->unit_price_before_qty_discount) ? (float) $item->unit_price_before_qty_discount : 0.0;
                                                    @endphp
                                                    @if($oiPct > 0 && $oiBefore > 0)
                                                        <div class="small text-muted text-decoration-line-through">{{ formatAmount($oiBefore) }}</div>
                                                        <div>{{ formatAmount($item->price) }}</div>
                                                        <div class="small text-success">Volume {{ rtrim(rtrim(number_format($oiPct, 2, '.', ''), '0'), '.') }}% off</div>
                                                    @else
                                                        {{ formatAmount($item->price) }}
                                                    @endif
                                                </td>
                                                <td class="text-right" style="font-weight:700; color:#1a2332;">
                                                    {{ formatAmount($item->price * $item->qty) }}
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">
                                                    <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                                                    No items found for this order.
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- ── Addresses ── --}}
                            <div class="od-card">
                                <div class="od-card-header">
                                    <h6 class="od-card-header-title">
                                        <i class="fas fa-map-marker-alt"></i> Shipping &amp; Billing
                                    </h6>
                                </div>
                                <div class="od-card-body">
                                    <div class="row">
                                        <div class="col-sm-6 od-address-block mb-3 mb-sm-0">
                                            <div class="od-address-type">Billing Address</div>
                                            <div class="od-address-name">{{ $order->bfirstname }} {{ $order->blastname }}</div>
                                            <address class="mt-1">
                                                {{ $order->bstreetaddress1 }}
                                                @if(!empty($order->bstreetaddress2))
                                                    <br>{{ $order->bstreetaddress2 }}
                                                @endif
                                                <br>{{ $order->bcity }}@if(!empty($order->bpostcode)), {{ $order->bpostcode }}@endif
                                                <br>{{ $order->bcountry }}
                                                @if(!empty($order->email))
                                                    <br><i class="fas fa-envelope" style="font-size:11px; color:#74788d;"></i>
                                                    <span style="font-size:13px;">{{ $order->email }}</span>
                                                @endif
                                            </address>
                                        </div>
                                        <div class="col-sm-6 od-address-block pl-sm-4">
                                            <div class="od-address-type">Shipping Address</div>
                                            <div class="od-address-name">{{ $order->sfirstname }} {{ $order->slastname }}</div>
                                            <address class="mt-1">
                                                {{ $order->sstreetaddress1 }}
                                                @if(!empty($order->sstreetaddress2))
                                                    <br>{{ $order->sstreetaddress2 }}
                                                @endif
                                                <br>{{ $order->scity }}@if(!empty($order->spostcode)), {{ $order->spostcode }}@endif
                                                <br>{{ $order->scountry }}
                                            </address>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>{{-- /col-lg-8 --}}

                        {{-- ── Right column — Summary ── --}}
                        <div class="col-lg-4">

                            {{-- ── Order Summary ── --}}
                            <div class="od-card">
                                <div class="od-card-header">
                                    <h6 class="od-card-header-title">
                                        <i class="fas fa-receipt"></i> Order Summary
                                    </h6>
                                </div>
                                <div class="od-card-body">
                                    <div class="od-summary-row">
                                        <span>Subtotal</span>
                                        <strong>{{ formatAmount($order->subtotal) }}</strong>
                                    </div>
                                    @if(!empty($order->discountamount) && $order->discountamount > 0)
                                    <div class="od-summary-row discount">
                                        <span>
                                            Discount
                                            @if(!empty($order->couponcode))
                                                <span class="badge badge-light border ml-1" style="font-size:11px; color:#495057;">
                                                    {{ $order->couponcode }}
                                                </span>
                                            @endif
                                        </span>
                                        <strong>-{{ formatAmount($order->discountamount) }}</strong>
                                    </div>
                                    @endif
                                    @if(!empty($order->tax) && $order->tax > 0)
                                    <div class="od-summary-row">
                                        <span>Tax</span>
                                        <strong>{{ formatAmount($order->tax) }}</strong>
                                    </div>
                                    @endif
                                    @if(!empty($order->shipping) && $order->shipping > 0)
                                    <div class="od-summary-row">
                                        <span>Shipping</span>
                                        <strong>{{ formatAmount($order->shipping) }}</strong>
                                    </div>
                                    @endif
                                    <hr class="od-divider my-2">
                                    <div class="od-summary-row total">
                                        <span>Total</span>
                                        <span class="text-primary">{{ formatAmount($order->totalamount) }}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- ── Payment Info ── --}}
                            <div class="od-card">
                                <div class="od-card-header">
                                    <h6 class="od-card-header-title">
                                        <i class="fas fa-credit-card"></i> Payment
                                    </h6>
                                </div>
                                <div class="od-card-body">
                                    <div class="od-info-row">
                                        <span class="od-info-label">Type</span>
                                        <span class="od-info-value">{{ $order->payment_type ?? '—' }}</span>
                                    </div>

                                    @if($isPO && !empty($order->purchaseno))
                                    <div class="od-info-row">
                                        <span class="od-info-label">PO Number</span>
                                        <span class="od-info-value od-code">{{ $order->purchaseno }}</span>
                                    </div>
                                    @endif

                                    @if($hasPODoc)
                                    <div class="od-info-row">
                                        <span class="od-info-label">Document</span>
                                        <a href="{{ Storage::disk()->url('uploads/orders/' . $order->purchasedoc) }}"
                                           target="_blank"
                                           class="btn btn-outline-primary btn-sm od-action-btn"
                                           style="font-size:12px; padding:4px 12px;">
                                            <i class="fas fa-file-pdf"></i> View
                                        </a>
                                    </div>
                                    @endif

                                    @if($isOnlinePaid && !empty($orderpaymentdetail))
                                    @if(!empty($orderpaymentdetail->payment_method))
                                    <div class="od-info-row">
                                        <span class="od-info-label">Method</span>
                                        <span class="od-info-value">{{ $orderpaymentdetail->payment_method }}</span>
                                    </div>
                                    @endif
                                    @if(!empty($orderpaymentdetail->txn_id))
                                    <div class="od-info-row">
                                        <span class="od-info-label">Transaction</span>
                                        <span class="od-info-value od-code">{{ $orderpaymentdetail->txn_id }}</span>
                                    </div>
                                    @endif
                                    @if(!empty($orderpaymentdetail->stripe_status))
                                    <div class="od-info-row">
                                        <span class="od-info-label">Status</span>
                                        @php
                                            $ps = $orderpaymentdetail->stripe_status;
                                            $pb = $ps === 'succeeded' ? 'success' : ($ps === 'failed' ? 'danger' : 'warning');
                                        @endphp
                                        <span class="badge badge-{{ $pb }}" style="font-size:12px;">
                                            {{ ucfirst($ps) }}
                                        </span>
                                    </div>
                                    @endif
                                    @endif
                                </div>
                            </div>

                            {{-- ── Need help? ── --}}
                            <div class="od-card">
                                <div class="od-card-body" style="text-align:center; padding:20px;">
                                    <i class="fas fa-headset" style="font-size:28px; color:#005dab; margin-bottom:8px;"></i>
                                    <p class="mb-2" style="font-size:14px; font-weight:600; color:#1a2332;">Need help with this order?</p>
                                    <p class="mb-3" style="font-size:13px; color:#74788d; line-height:1.5;">
                                        Contact our support team and we'll be happy to assist you.
                                    </p>
                                    <a href="{{ route('contactus') }}"
                                       class="btn btn-outline-primary btn-sm od-action-btn" style="justify-content:center; width:100%;">
                                        <i class="fas fa-envelope"></i> Contact Support
                                    </a>
                                </div>
                            </div>

                        </div>{{-- /col-lg-4 --}}

                    </div>{{-- /row --}}
                </div>{{-- /col-md-9 --}}
            </div>{{-- /row --}}
        </div>{{-- /container --}}
    </div>
</main>

{{-- ── Review Modal ──────────────────────────────────────── --}}
<div class="modal fade" id="reviewModal" tabindex="-1" role="dialog" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius:12px; border:none; overflow:hidden;">
            <div class="modal-header" style="background:#005dab; color:#fff; border:none;">
                <h5 class="modal-title" id="reviewModalLabel" style="font-weight:700; font-size:15px;">
                    <i class="fas fa-star mr-2"></i> Write a Review
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity:.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('reviews.store') }}" method="POST" id="review-form">
                @csrf
                <div class="modal-body" style="padding:24px;">
                    <input type="hidden" name="order_id"   id="order_id"   value="{{ $order->id }}">
                    <input type="hidden" name="product_id" id="product_id" value="">
                    <input type="hidden" name="star_rating" id="star_rating">

                    <div class="form-group">
                        <label class="form-label font-weight-bold mb-2" style="font-size:13px; color:#74788d; letter-spacing:.3px; text-transform:uppercase;">
                            Rating
                        </label>
                        <div class="d-flex" id="star-rating-wrapper" style="gap:6px;">
                            @for($s = 1; $s <= 5; $s++)
                            <button type="button"
                                    class="btn btn-outline-warning star-btn"
                                    data-value="{{ $s }}"
                                    style="width:44px; height:44px; padding:0; border-radius:8px; font-size:18px;">
                                <i class="far fa-star"></i>
                            </button>
                            @endfor
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label class="form-label font-weight-bold mb-2" for="comments" style="font-size:13px; color:#74788d; letter-spacing:.3px; text-transform:uppercase;">
                            Your Review
                        </label>
                        <textarea class="form-control" id="comments" name="comments" rows="4"
                            style="border-radius:8px; font-size:14px; resize:none;"
                            placeholder="Share your experience with this product…" required></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="padding:16px 24px; border-top:1px solid #f0f2f5;">
                    <button type="button" class="btn btn-light od-action-btn" data-dismiss="modal">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary od-action-btn">
                        <i class="fas fa-paper-plane"></i> Submit Review
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
{!! JsValidator::formRequest('App\Http\Requests\Frontend\ReviewRequest', '#review-form', [], '#reviewModal') !!}
<script>
$(function () {

    // ── Star rating ───────────────────────────────────────
    $('#star-rating-wrapper').on('click', '.star-btn', function () {
        const val = parseInt($(this).data('value'));
        $('#star_rating').val(val);
        $('#star-rating-wrapper .star-btn').each(function (i) {
            const active = i < val;
            $(this)
                .toggleClass('btn-warning',         active)
                .toggleClass('btn-outline-warning', !active)
                .find('i')
                .toggleClass('fas', active)
                .toggleClass('far', !active);
        });
    });

    // ── Pass product_id into modal ────────────────────────
    $('.od-review-btn').on('click', function () {
        const pid = $(this).data('product-id');
        if (pid) $('#product_id').val(pid);
    });

    // ── Review AJAX submit ────────────────────────────────
    $('#review-form').on('submit', function (e) {
        e.preventDefault();
        if (!$('#star_rating').val()) {
            toastr.error('Please select a star rating.');
            return;
        }
        const $btn = $(this).find('button[type="submit"]');
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Submitting…');

        $.ajax({
            type: 'POST',
            url:  $(this).attr('action'),
            data: {
                product_id:  $('#product_id').val(),
                order_id:    $('#order_id').val(),
                star_rating: $('#star_rating').val(),
                comments:    $('#comments').val(),
                _token:      '{{ csrf_token() }}'
            },
            success: function (r) {
                if (r.success) {
                    toastr.success(r.message);
                    $('#reviewModal').modal('hide');
                    setTimeout(() => location.reload(), 1800);
                } else {
                    toastr.error(r.message);
                }
            },
            error: function (xhr) {
                toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
            },
            complete: function () {
                $btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> Submit Review');
            }
        });
    });
});
</script>
@endpush

@push('styles')

    <style>
    /* ── Page shell ──────────────────────────────────────── */
    .od-page { background: #f0f2f5; min-height: 100vh; }

    /* ── Cards ───────────────────────────────────────────── */
    .od-card {
        background: #fff;
        border: 1px solid #e9edf2;
        border-radius: 10px;
        box-shadow: 0 1px 6px rgba(0,0,0,.05);
        margin-bottom: 20px;
        overflow: hidden;
    }
    .od-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px;
        border-bottom: 1px solid #f0f2f5;
        background: #fff;
    }
    .od-card-header-title {
        font-size: 14px;
        font-weight: 700;
        color: #1a2332;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .od-card-header-title i { color: #005dab; }
    .od-card-body { padding: 20px; }

    /* ── Status pill ─────────────────────────────────────── */
    .od-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .2px;
    }

    /* ── Page header card ────────────────────────────────── */
    .od-header-card {
        background: #fff;
        border: 1px solid #e9edf2;
        border-radius: 10px;
        box-shadow: 0 1px 6px rgba(0,0,0,.05);
        padding: 20px 24px;
        margin-bottom: 20px;
    }
    .od-order-no {
        font-size: 20px;
        font-weight: 800;
        color: #1a2332;
        margin: 0;
        line-height: 1.3;
    }
    .od-order-no span { color: #005dab; }
    .od-order-meta {
        font-size: 13px;
        color: #74788d;
        margin: 3px 0 0;
    }
    .od-order-meta i { margin-right: 4px; }

    /* ── Items table ─────────────────────────────────────── */
    .od-items-table { margin-bottom: 0; }
    .od-items-table thead th {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .6px;
        text-transform: uppercase;
        color: #74788d;
        background: #f8f9fb;
        border-bottom: 2px solid #e9edf2;
        padding: 10px 14px;
        white-space: nowrap;
    }
    .od-items-table tbody td {
        font-size: 13.5px;
        vertical-align: middle;
        padding: 13px 14px;
        border-color: #f0f2f5;
        color: #343a40;
    }
    .od-items-table tbody tr:hover { background: #fafbfd; }
    .od-product-img {
        width: 52px;
        height: 52px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e9edf2;
    }
    .od-product-name {
        font-weight: 600;
        color: #1a2332;
        font-size: 14px;
        line-height: 1.3;
    }
    .od-product-name a { color: #1a2332; text-decoration: none; }
    .od-product-name a:hover { color: #005dab; }
    .od-product-option {
        font-size: 12px;
        color: #74788d;
        margin-top: 2px;
    }
    .od-qty-badge {
        display: inline-block;
        min-width: 30px;
        text-align: center;
        padding: 3px 9px;
        background: #f0f2f5;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        color: #495057;
    }

    /* ── Summary section ─────────────────────────────────── */
    .od-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 9px 0;
        font-size: 14px;
        border-bottom: 1px solid #f0f2f5;
        color: #495057;
    }
    .od-summary-row:last-child { border-bottom: none; }
    .od-summary-row.total {
        font-size: 16px;
        font-weight: 800;
        color: #1a2332;
        padding-top: 12px;
    }
    .od-summary-row.discount { color: #198754; }

    /* ── Address block ───────────────────────────────────── */
    .od-address-block + .od-address-block {
        border-left: 1px solid #f0f2f5;
    }
    .od-address-type {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .8px;
        text-transform: uppercase;
        color: #a6b0cf;
        margin-bottom: 8px;
    }
    .od-address-name { font-size: 14px; font-weight: 700; color: #1a2332; }
    address {
        font-size: 13.5px;
        line-height: 1.75;
        color: #495057;
        margin-bottom: 0;
    }

    /* ── Info row (payment details) ──────────────────────── */
    .od-info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 8px 0;
        font-size: 13.5px;
        border-bottom: 1px solid #f0f2f5;
        color: #495057;
    }
    .od-info-row:last-child { border-bottom: none; }
    .od-info-label { color: #74788d; font-weight: 500; white-space: nowrap; margin-right: 12px; }
    .od-info-value { font-weight: 600; color: #1a2332; text-align: right; word-break: break-all; }
    .od-code {
        font-size: 12px;
        font-family: 'Courier New', monospace;
        background: #f8f9fb;
        border: 1px solid #e9edf2;
        border-radius: 4px;
        padding: 1px 6px;
    }

    /* ── Action buttons ──────────────────────────────────── */
    .od-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 600;
        padding: 8px 18px;
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .od-action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,.12);
    }

    /* ── Review button ───────────────────────────────────── */
    .od-review-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 20px;
        padding: 3px 11px;
        margin-top: 5px;
    }

    /* ── Empty / divider ─────────────────────────────────── */
    .od-divider { border-color: #f0f2f5; margin: 0; }

    /* ── Responsive ──────────────────────────────────────── */
    @media (max-width: 576px) {
        .od-header-card { padding: 16px; }
        .od-order-no { font-size: 16px; }
        .od-address-block + .od-address-block {
            border-left: none;
            border-top: 1px solid #f0f2f5;
            padding-top: 16px;
            margin-top: 4px;
        }
    }
    </style>
@endpush
