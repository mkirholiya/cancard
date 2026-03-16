@extends('layouts.frontend')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<main class="main-container addressarea bg-light">
    <div class="myaccount-wrap py-4">
        <div class="container">
            <div class="myaccount-content-block row">
                <div class="col-md-3">
                    @include('frontend.myaccount.leftsidebar')
                </div>
                <div class="col-md-9">
                    <div class="right-con addresses-con">
                        <!-- Page Header -->
                        <div class="page-header mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="h4 mb-1 text-dark font-weight-bold">
                                        <i class="fas fa-heart mr-2 text-danger"></i>My Favorites
                                    </h2>
                                    <small class="text-muted">Products you've saved for later</small>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                            <div class="card-body">
                                <div class="row">
                                    @if($products && $products->count() > 0)
                                        @foreach($products as $product)
                                            <div class="col-md-4 col-sm-6 mb-4">
                                                <div class="card h-100 product-card border-0 shadow-sm hover-lift" style="border-radius: 8px;">
                                                    <div class="product-image-container">
                                                        @if(!empty($product->productimage))
                                                            <img src="{{ asset('storage/uploads/product-thumbnail/'.$product->productimage) }}"
                                                                 alt="{{ $product->productimagealttext ?? $product->productname }}"
                                                                 class="card-img-top product-image">
                                                        @else
                                                            <img src="{{ asset('assets/images/product-default.jpg') }}"
                                                                 alt="{{ $product->productname }}"
                                                                 class="card-img-top product-image">
                                                        @endif
                                                        <div class="position-absolute end-0 top-0 m-2 d-flex flex-column gap-2">
                                                            <button type="button" class="btn btn-light remove-favorite border px-2 py-1 rounded-circle position-relative action-btn mb-2"
                                                                    data-product-id="{{ $product->id }}"
                                                                    title="Remove from favorites">
                                                                <i class="fas fa-heart text-danger"></i>
                                                            </button>
                                                            @if (!$product->hideprice && auth()->user())
                                                                <button type="button" class="btn btn-light border px-2 py-1 rounded-circle position-relative action-btn"
                                                                        data-product-id="{{ $product->id }}"
                                                                        title="Add to Cart"
                                                                        onclick="addToCart({{ $product->id }})">
                                                                    <i class="fas fa-shopping-cart text-primary"></i>
                                                                </button>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="card-body d-flex flex-column p-3">
                                                        <h6 class="card-title mb-2">
                                                            @if (in_array($product->catids, [96, 97, 98, 99]))
                                                                <a href="{{ route('productdetails', $product->slug) }}" class="text-decoration-none text-dark">
                                                                    {{ Str::limit($product->productname, 50) }}
                                                                </a>
                                                            @else
                                                                <a href="{{ route('productdetail', $product->slug) }}" class="text-decoration-none text-dark">
                                                                    {{ Str::limit($product->productname, 50) }}
                                                                </a>
                                                            @endif
                                                        </h6>
                                                        <div class="mt-auto">
                                                            @auth
                                                                @if(!$product->hideprice)
                                                                    <div class="product-price">
                                                                        @if($product->discountprice > 0)
                                                                            <span class="text-primary font-weight-bold">{{ formatAmount($product->discountprice) }}</span>
                                                                            <span class="text-muted text-decoration-line-through small">{{ formatAmount($product->price) }}</span>
                                                                        @else
                                                                            <span class="text-primary font-weight-bold">{{ formatAmount($product->price) }}</span>
                                                                        @endif
                                                                    </div>
                                                                @endif
                                                            @endauth
                                                        </div>
                                                    </div>
                                                    <div class="card-footer bg-transparent border-0 px-3 py-2">
                                                        <small class="text-muted">
                                                            <i class="far fa-clock mr-1"></i>
                                                            Added {{ $product->favorite->created_at->diffForHumans() }}
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach

                                        <div class="col-12">
                                            {{ $products->links() }}
                                        </div>
                                    @else
                                        <div class="col-12">
                                            <div class="text-center py-4 bg-white rounded">
                                                <i class="fas fa-heart fa-2x text-muted mb-3"></i>
                                                <h6 class="text-muted mb-2">No favorites yet</h6>
                                                <small class="text-muted mb-3 d-block">Start adding products to your favorites to see them here!</small>
                                                <a href="{{ route('store') }}" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-shopping-bag mr-1"></i>Browse Products
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('styles')
<style>
.bg-light {
    background-color: #f8f9fa !important;
}

.page-header {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    box-shadow: 0 1px 6px rgba(0,0,0,0.04);
    margin-bottom: 1.5rem;
}

.product-card {
    transition: all 0.3s ease;
    overflow: hidden;
}

.product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.08) !important;
}

.hover-lift {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.product-image-container {
    position: relative;
    overflow: hidden;
}

.product-image {
    height: 200px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image {
    transform: scale(1.05);
}

.action-btn {
    width: 36px !important;
    height: 36px !important;
    border-radius: 50% !important;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.action-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.empty-state {
    border-radius: 8px;
    transition: all 0.3s ease;
}

.empty-state:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}

.btn {
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
}

.card-title a:hover {
    color: var(--blue-600) !important;
}
</style>
@endpush
@push('scripts')
<script>
$(document).ready(function() {
    $(document).on('click', '.remove-favorite', function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');
        var button = $(this);

        Swal.fire({
            title: 'Remove from Favorites?',
            text: "Do you want to remove this item from your favorites?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, remove it!',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/favorite/remove/' + productId,
                    type: 'POST',
                    data: { '_token': '{{ csrf_token() }}' },
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Removing...',
                            text: 'Please wait while we remove the item.',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Removed!',
                                text: response.success,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                button.closest('.col-md-4').fadeOut(300, function() {
                                    $(this).remove();
                                    if ($('.product-card').length === 0) {
                                        location.reload();
                                    }
                                });
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message || 'Error removing from favorites',
                                icon: 'error'
                            });
                        }
                    },
                    error: function(xhr) {
                        var message = 'Error removing from favorites';
                        if (xhr.responseJSON && xhr.responseJSON.message) message = xhr.responseJSON.message;
                        Swal.fire({
                            title: 'Error!',
                            text: message,
                            icon: 'error'
                        });
                    }
                });
            }
        });
    });
});
</script>
@endpush

