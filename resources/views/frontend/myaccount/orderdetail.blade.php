@extends('layouts.frontend')
@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <main class="main-container profilearea bg-light">
        <div class="myaccount-wrap py-4">
            <div class="container">
                <div class="myaccount-content-block row">
                    <div class="col-md-3">
                        @include('frontend.myaccount.leftsidebar')
                    </div>
                    <div class="col-md-9">
                        <div class="right-con orders-con row">
                            <div class="col-md-12">
                                <div class="card shadow-sm mb-4">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div>
                                                <h4 class="card-title mb-1">Order {{ $order->orderno }}</h4>
                                                <p class="text-muted mb-0">Placed on {{ formatDate($order->order_date) }}</p>
                                            </div>
                                            <div class="text-right">
                                                <span
                                                    class="badge badge-{{ $order->status == 'delivered' ? 'success' : ($order->status == 'shipped' ? 'info' : ($order->status == 'pending' ? 'warning' : 'secondary')) }} badge-lg">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </div>
                                        </div>

                                        <h5 class="mb-4"><i class="fas fa-shopping-cart mr-2"></i> Order Items</h5>
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Product</th>
                                                        <th>Name</th>
                                                        <th class="text-center">Quantity</th>
                                                        <th class="text-right">Price</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if($orderitems->count() > 0)
                                                        @foreach ($orderitems as $orderitem)
                                                            <tr>
                                                                <td>
                                                                    @if($orderitem->product && $orderitem->product->slug)
                                                                        <a href="{{ route('productdetail', $orderitem->product->slug) }}">
                                                                            <img src="{{ asset('storage/uploads/product/' . $orderitem->product->productimage) }}"
                                                                                alt="{{ $orderitem->product->productname }}"
                                                                                class="img-thumbnail"
                                                                                style="max-width: 60px; height: auto;">
                                                                        </a>
                                                                    @else
                                                                        <img src="{{ asset('images/no-product-image.png') }}"
                                                                            alt="Product not available"
                                                                            class="img-thumbnail"
                                                                            style="max-width: 60px; height: auto;">
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <h6 class="mb-1">
                                                                        @if($orderitem->product && $orderitem->product->slug)
                                                                            <a href="{{ route('productdetail', $orderitem->product->slug) }}"
                                                                                class="text-decoration-none">{{ $orderitem->product->productname }}</a>
                                                                        @else
                                                                            {{ $orderitem->product ? $orderitem->product->productname : 'Product not available' }}
                                                                            <small class="text-muted d-block">(Product no longer available)</small>
                                                                        @endif
                                                                    </h6>
                                                                        @if ($orderitem->optionname != '')
                                                                            <small class="text-muted">Option:
                                                                                {{ $orderitem->optionname }}</small>
                                                                        @endif

                                                                        @if($orderitem->product && $orderitem->product->slug)
                                                                            @php
                                                                                $reviewCheck = App\Models\Review::where(
                                                                                    'user_id',
                                                                                    auth()->id(),
                                                                                )
                                                                                    ->where('product_id', $orderitem->product_id)
                                                                                    ->first();
                                                                            @endphp
                                                                            @if (($order->status == 'shipped' || $order->status == 'delivered') && !$reviewCheck)
                                                                                <div class="mt-2">
                                                                                    <button type="button"
                                                                                        class="btn btn-sm btn-outline-primary"
                                                                                        data-toggle="modal"
                                                                                        data-target="#reviewModal">
                                                                                        <i class="fas fa-star mr-1"></i> Write Review
                                                                                    </button>
                                                                                </div>
                                                                            @endif
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center align-middle">
                                                                        <span
                                                                            class="badge badge-secondary">{{ $orderitem->qty }}</span>
                                                                    </td>
                                                                    <td class="text-right align-middle font-weight-bold">
                                                                        {{ formatAmount($orderitem->price) }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="card shadow-sm mb-4">
                                    <div class="card-body">
                                        <h5 class="card-title mb-4"><i class="fas fa-receipt mr-2"></i> Order Summary</h5>
                                        <div >
                                            <div >
                                                <div class="order-summary">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Sub Total:</span>
                                                        <strong>{{ formatAmount($order->subtotal) }}</strong>
                                                    </div>
                                                    @if ($order->discountamount != null)
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>Discount @if ($order->couponcode != null)
                                                                    ({{ $order->couponcode }})
                                                                @endif:</span>
                                                            <strong
                                                                class="text-success">-{{ formatAmount($order->discountamount) }}</strong>
                                                        </div>
                                                    @endif
                                                    @if ($order->tax != null && $order->tax > 0)
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>Tax:</span>
                                                            <strong>{{ formatAmount($order->tax) }}</strong>
                                                        </div>
                                                    @endif
                                                    @if ($order->shipping != null && $order->shipping > 0)
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>Shipping:</span>
                                                            <strong>{{ formatAmount($order->shipping) }}</strong>
                                                        </div>
                                                    @endif
                                                    <hr>
                                                    <div class="d-flex justify-content-between mb-3">
                                                        <h5 class="mb-0">Total:</h5>
                                                        <h5 class="mb-0 text-success">
                                                            {{ formatAmount($order->totalamount) }}</h5>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Payment Type:</span>
                                                        <strong>{{ $order->payment_type }}</strong>
                                                    </div>
                                                    @if ($order->payment_type == 'Purchase Order')
                                                        @if ($order->purchaseno != '')
                                                            <div class="d-flex justify-content-between mb-2">
                                                                <span>PO No:</span>
                                                                <strong>{{ $order->purchaseno }}</strong>
                                                            </div>
                                                        @endif
                                                        @if ($order->purchasedoc != '')
                                                            <?php $exists = Storage::disk('public')->exists('/uploads/orders/' . $order->purchasedoc); ?>
                                                            @if ($exists && $order->purchasedoc != null)
                                                                <div class="d-flex justify-content-between mb-2">
                                                                    <span>Purchase Order:</span>
                                                                    <a href="{{ asset('storage/uploads/orders/' . $order->purchasedoc) }}"
                                                                        target="_blank" class="btn btn-sm btn-outline-info">
                                                                        <i class="fas fa-file-pdf mr-1"></i> View Document
                                                                    </a>
                                                                </div>
                                                            @endif
                                                        @endif
                                                    @endif
                                                    @if (!empty($orderpaymentdetail) && $order->payment_type == 'Online Paid')
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>Payment Method:</span>
                                                            <strong>{{ $orderpaymentdetail->payment_method }}</strong>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>Transaction NO:</span>
                                                            <strong>{{ $orderpaymentdetail->txn_id }}</strong>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="card shadow-sm mb-4">
                                    <div class="card-body">
                                        <h5 class="card-title mb-4"><i class="fas fa-map-marker-alt mr-2"></i> Shipping & Billing Information</h5>
                                        <div class="row">
                                            <div class="col-md-6 mb-4">
                                                <h6 class="text-primary mb-3"><i class="fas fa-home mr-2"></i> Billing Address</h6>
                                                <address class="mb-0">
                                                    <strong>{{ $order->bfirstname }} {{ $order->blastname }}</strong><br/>
                                                    {{ $order->bstreetaddress1 }},
                                                    @if ($order->bstreetaddress2)
                                                        {{ $order->bstreetaddress2 }},
                                                    @endif
                                                    {{ $order->bcity }} {{ $order->bpostcode }},
                                                    {{ $order->bcountry }}<br/>
                                                    <i class="fas fa-envelope mr-1"></i> {{ $order->email }}
                                                </address>
                                            </div>
                                            <div class="col-md-6 mb-4">
                                                <h6 class="text-primary mb-3"><i class="fas fa-shipping-fast mr-2"></i> Shipping Address</h6>
                                                <address class="mb-0">
                                                    <strong>{{ $order->sfirstname }} {{ $order->slastname }}</strong><br/>
                                                    {{ $order->sstreetaddress1 }},
                                                    @if ($order->sstreetaddress2)
                                                        {{ $order->sstreetaddress2 }},
                                                    @endif
                                                    {{ $order->scity }} {{ $order->spostcode }},
                                                    {{ $order->scountry }}
                                                </address>
                                            </div>
                                        </div>
                                        <div class="row">
                                            @if (!empty($order->trackingurl))
                                                <div class="col-md-4 mb-3">
                                                    <a href="{{ $order->trackingurl }}" target="_blank"
                                                        class="btn btn-info btn-block">
                                                        <i class="fas fa-truck mr-2"></i> Track Package
                                                    </a>
                                                </div>
                                            @endif

                                            @if ($order->purchasedoc != '')
                                                <?php $exists = Storage::disk('public')->exists('/uploads/orders/' . $order->purchasedoc); ?>
                                                @if ($exists && $order->purchasedoc != null)
                                                @endif
                                            @endif

                                            <div class="col-md-4 mb-3">
                                                @if ($order->invoice_type == 1)
                                                    <a href="{{ asset('storage/uploads/invoice_file/' . $order->invoice_uploaded_file) }}"
                                                        target="_BLANK" class="btn btn-success btn-block">
                                                        <i class="fas fa-file-invoice mr-2"></i> View/Print Invoice
                                                    </a>
                                                @elseif($order->invoice_type == 2)
                                                    <a href="{{ route('invoice', $order->id) }}"
                                                        class="btn btn-success btn-block">
                                                        <i class="fas fa-file-invoice mr-2"></i> View/Print Invoice
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal -->
    @if (isset($orderitem))
        <div class="modal fade" id="reviewModal" tabindex="-1" role="dialog" aria-labelledby="reviewModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="reviewModalLabel">
                            <i class="fas fa-star mr-2"></i> Write a Review
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('reviews.store') }}" method="POST" id="review-form">
                        @csrf
                        <div class="modal-body">
                            <input type="hidden" name="order_id" id="order_id" value="{{ $order->id }}">
                            <input type="hidden" name="product_id" id="product_id"
                                value="{{ $orderitem->product_id }}">
                            <input type="hidden" name="star_rating" id="star_rating">
                            <div class="form-group">
                                <label class="form-label font-weight-bold" for="star_rating">
                                    <i class="fas fa-star text-warning mr-1"></i> Rating
                                </label>
                                <div class="btn-group btn-group-toggle w-100" id="star-rating-wrapper">
                                    <button type="button" class="btn btn-outline-warning" data-value="1">
                                        <i class="far fa-star"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-warning" data-value="2">
                                        <i class="far fa-star"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-warning" data-value="3">
                                        <i class="far fa-star"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-warning" data-value="4">
                                        <i class="far fa-star"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-warning" data-value="5">
                                        <i class="far fa-star"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label font-weight-bold" for="comments">
                                    <i class="fas fa-comment mr-1"></i> Your Review
                                </label>
                                <textarea class="form-control" id="comments" name="comments" rows="4"
                                    placeholder="Share your experience with this product..." required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                <i class="fas fa-times mr-1"></i> Close
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane mr-1"></i> Submit Review
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    {!! JsValidator::formRequest('App\Http\Requests\Frontend\ReviewRequest', '#review-form', [], '#reviewModal') !!}
    <script>
        $('#star-rating-wrapper button').on('click', function(e) {
            e.preventDefault();
            const value = parseInt($(this).attr('data-value'));
            $('#star_rating').val(value);

            $('#star-rating-wrapper button').each(function(index) {
                const buttonValue = parseInt($(this).attr('data-value'));
                if (buttonValue <= value) {
                    $(this).removeClass('btn-outline-warning').addClass('btn-warning');
                    $(this).find('i').removeClass('far').addClass('fas');
                } else {
                    $(this).removeClass('btn-warning').addClass('btn-outline-warning');
                    $(this).find('i').removeClass('fas').addClass('far');
                }
            });
        });

        $('#review-form').submit(function(e) {
            e.preventDefault();

            var form = $(this);
            var url = form.attr('action');
            var product_id = $('#product_id').val();
            var order_id = $('#order_id').val();
            var star_rating = $('#star_rating').val();
            var comments = $('#comments').val();

            if (!star_rating) {
                toastr.error('Please select a rating');
                return;
            }

            $.ajax({
                type: "POST",
                url: url,
                data: {
                    product_id: product_id,
                    order_id: order_id,
                    star_rating: star_rating,
                    comments: comments,
                    _token: '{{ csrf_token() }}'
                },
                beforeSend: function() {
                    form.find('button[type="submit"]').prop('disabled', true).html(
                        '<i class="fas fa-spinner fa-spin mr-1"></i> Submitting...');
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        $('#reviewModal').modal('hide');
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(response) {
                    toastr.error(response.responseJSON.message);
                },
                complete: function() {
                    form.find('button[type="submit"]').prop('disabled', false).html(
                        '<i class="fas fa-paper-plane mr-1"></i> Submit Review');
                }
            });
        });
    </script>
@endpush
