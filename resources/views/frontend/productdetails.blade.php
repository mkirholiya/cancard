@extends('layouts.frontend')
@section('title', $productdetails->metatitle != '' ? $productdetails->metatitle : $productdetails->productname)

@section('metakeywords', $productdetails->metakeywords ?? '')

@section('sourcelink')
    @if ($productdetails->sourcelink != '')
        {{ $productdetails->sourcelink }}
    @endif
@stop

@section('description', $productdetails->metadescription ?? '')

@section('robots')
    <meta name="robots" content="noindex, follow" />
@stop

@section('sharingmetatag')
    @if ($productdetails->metatitle != '')
        <meta property="og:title" content="{{ $productdetails->metatitle }}" />
    @else
        <meta property="og:title" content="{{ $productdetails->productname }}" />
    @endif
    <?php $exists = Storage::disk('public')->exists('/uploads/product-thumbnail/' . $productdetails->productimage); ?>
    @if ($exists && $productdetails->productimage != null)
        <meta property="og:image"
            content="{{ asset('storage/uploads/product-thumbnail/' . $productdetails->productimage) }}" />
    @else
        <meta property="og:image" content="{{ asset('storage/uploads/product/' . $productdetails->productimage) }}" />
    @endif
    <meta property="og:url" content="{{ route('productdetail', $productdetails->slug) }}" />
    <meta property="og:description" content="{{ $productdetails->metadescription }}" />

    @if (!empty($productdetails->manual_json_ld) && !Request::is('product/*'))
        {!! $productdetails->manual_json_ld !!}
    @else
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Product",
            "name": {!! json_encode($productdetails->productname) !!},
            "image": {!! json_encode(asset('storage/uploads/product/'.$productdetails->productimage)) !!},
            "description": {!! json_encode(strip_tags(html_entity_decode($productdetails->shortdescription))) !!},
            "brand": {
                "@type": "Organization",
                "name": "Cancard"
            }
        }
        </script>
    @endif
@stop

@section('content')
    <div class="container mt-4">
        <div class="row pb-4 pt-2">
            <div class="col-md-12">
                <p class="mb-2">
                    Home / Metal Tags / {{ $productdetails->productname }}
                </p>
                <div class="row">
                    <div class="col-md-3">
                        <aside id="detailSidebar" class="detail-sidebar">
                            <div class="sidebar-card">
                                <h3>Product Options</h3>
                                <div class="sidebar-subtitle">• {{ $productdetails->category->name }} <br>• {{ $productdetails->shape }}</div>
                                <div class="variant-grid sidebar-variant-grid">
                                    <label class="variant-control">
                                        <span>Color</span>
                                        <select class="variant-select" data-variant-key="color">
                                            <option value="{{ $productdetails->anodizing }}">{{ $productdetails->anodizing ? $productdetails->anodizing : 'No Color' }}</option>
                                        </select>
                                    </label>
                                    <label class="variant-control">
                                        <span>Hole Count</span>
                                        <select class="variant-select" data-variant-key="holes">
                                            <option value="{{ $productdetails->holes ?? 'No Holes' }}" selected>{{ $productdetails->holes ?? 'No Holes' }}</option>
                                        </select>
                                    </label>
                                    <label class="variant-control">
                                        <span>Height</span>
                                        <select class="variant-select" data-variant-key="height">
                                            <option value="{{ $productdetails->height ?? '0.5' }}" selected>{{ $productdetails->height ?? '0.5' }}</option>
                                        </select>
                                    </label>
                                    <label class="variant-control">
                                        <span>Width</span>
                                        <select class="variant-select" data-variant-key="width">
                                            <option value="{{ $productdetails->width ?? '3.49' }}" selected>{{ $productdetails->width ?? '3.49' }}</option>
                                        </select>
                                    </label>
                                    <label class="variant-control">
                                        <span>Thickness</span>
                                        <select class="variant-select" data-variant-key="thickness">
                                            <option value="{{ $productdetails->thickness ?? '0.016' }}" selected>{{ $productdetails->thickness ?? '0.016' }}</option>
                                        </select>
                                    </label>
                                </div>
                            </div>
                        </aside>
                    </div>
                    <div class="col-md-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="">
                                            <div class="">
                                                {{-- <div class="badge bg-soft-danger text-danger rounded-pill position-absolute mr-3">
                                                    11% OFF
                                                </div> --}}
                                                @if($productdetails->productimage)
                                                    <img src="{{ asset('storage/uploads/product/' . $productdetails->productimage) }}" alt="{{ $productdetails->productname }}" class="img-fluid w-100">
                                                @else
                                                    <div class="product-image bg-gradient text-center p-5 mb-3">
                                                        <h5 class="py-5">{{ $productdetails->shape }}<br>{{ $productdetails->category->name }}</h5>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="">
                                            <div class=" mb-4">
                                                <h2 class="card-title h4 pt-0">{{ $productdetails->productname }}</h2>
                                                <p class="text-muted mb-2">SKU: {{ $productdetails->productsku }} </p>
                                                {{-- <div class="mb-3">
                                                    <span class="text-muted">
                                                        <i class="fa fa-star text-warning"></i>
                                                        <i class="fa fa-star text-warning"></i>
                                                        <i class="fa fa-star text-warning"></i>
                                                        <i class="fa fa-star text-warning"></i>
                                                        <i class="far fa-star text-muted"></i>
                                                    </span>
                                                    <span class="text-muted">(128 reviews)</span>
                                                </div> --}}
                                                <p class="text-muted mb-3">{!! $productdetails->shortdescription !!}</p>

                                                <div class="row align-items-center mb-3">
                                                    <div class="col">
                                                        @if (!$productdetails->hideprice)
                                                            <h5>
                                                                @if (!auth()->check())
                                                                    @php
                                                                        $displayPrice = !empty($productdetails->price) ? $productdetails->price : $productdetails->discountprice;
                                                                    @endphp
                                                                    <span class="font-weight-bold">{{ formatAmount($displayPrice) }}</span>
                                                                @else
                                                                    @if ($productdetails->discountprice != '')
                                                                        <span
                                                                            class="text-danger font-weight-bold">{{ formatAmount($productdetails->discountprice) }}</span>
                                                                        <span class="text-muted ml-2 small"
                                                                            style="text-decoration: line-through;">{{ formatAmount($productdetails->price) }}</span>
                                                                    @else
                                                                        <span class="font-weight-bold">{{ formatAmount($productdetails->price) }}</span>
                                                                    @endif
                                                                @endif
                                                            </h5>
                                                        @endif
                                                    </div>
                                                </div>
                                                <form method="post" id="productaddtocart" style="display:inline;">
                                                    @csrf
                                                    <div class="form-group row align-items-center mb-4">
                                                        <label class="col-md-2 col-form-label font-weight-bold">Qty</label>
                                                        <div class="col-md-3">
                                                            <input class="form-control form-control" type="number"
                                                                name="qty" id="qty" value="1"
                                                                min="1" required>
                                                            <div class="invalid-feedback">
                                                                Please enter a valid quantity.
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="mb-4">
                                                        <div class="bg-light p-2 rounded-xl mb-2">
                                                            <strong>Material:</strong> {{ $productdetails->category->name }}
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6 pr-md-0">
                                                                <div class="bg-light p-2 rounded-xl mb-1">
                                                                    <strong>Shape:</strong> {{ $productdetails->shape }}
                                                                </div>
                                                                <div class="bg-light p-2 rounded-xl mb-1">
                                                                    <strong>Color:</strong> {{ $productdetails->anodizing }}
                                                                </div>
                                                                <div class="bg-light p-2 rounded-xl mb-1">
                                                                    <strong>Dimensions:</strong> {{ $productdetails->width }} x {{ $productdetails->height }} {{ $productdetails->size_unit }}
                                                                </div>
                                                                <div class="bg-light p-2 rounded-xl mb-1">
                                                                    <strong>Scoring:</strong> {{ $productdetails->scoring }}
                                                                </div>
                                                                
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="bg-light p-2 rounded-xl mb-1">
                                                                    <strong>Thickness:</strong> {{ $productdetails->thickness }}
                                                                </div>
                                                                <div class="bg-light p-2 rounded-xl mb-1">
                                                                    <strong>Hole Count:</strong> {{ $productdetails->holes }}
                                                                </div>
                                                                <div class="bg-light p-2 rounded-xl mb-1">
                                                                    <strong>Hole/Slot Spec:</strong> {{ $productdetails->holes }}
                                                                </div>
                                                                <div class="bg-light p-2 rounded-xl mb-1">
                                                                    <strong>Weight:</strong> {{ $productdetails->weight }} {{ $productdetails->weight_unit }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex">
                                                        @if(!$productdetails->hideprice)
                                                            <button type="button" class="btn rounded-sm btn-primary mr-2 add-cart" data-id="{{ $productdetails->id }}" onclick="addToCart({{ $productdetails->id }}, (qty.value ? qty.value : 1))">
                                                                <i class="fas fa-shopping-cart"></i> Add to cart
                                                            </button>
                                                        @else
                                                            <input type="hidden" name="pid" id="pid" value="{{ $productdetails->id }}">
                                                            <button type="button" class="btn rounded-sm btn-primary mr-2" onclick="addToQuote()">
                                                                Get A Quote
                                                            </button>

                                                        @endif

                                                        <button class="btn rounded-sm btn-outline-secondary add-wishlist toggle-favorite" data-product="{{ $productdetails->id }}">
                                                            <i class="{{ $productdetails->favorite ? 'fas text-danger' : 'far' }} fa-heart favorite-icon"></i>
                                                        </button>
                                                    </div>
                                                </form>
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
    </div>
@endsection

@push('styles')
    <style>
        /* Parent boxes - 18px */
        .card {
            border-radius: 18px !important;
            border: 1px solid #e5e7eb;
        }

        /* Child boxes - 14px */
        .bg-gradient {
            background: linear-gradient(130deg, #dbeafe, #e2e8f0);
            border-radius: 14px !important;
        }

        /* Super child boxes - 12px */
        .rounded-xl {
            border-radius: 12px !important;
        }

        .rounded-sm {
            border-radius: 9px !important;
        }

        /* Buttons - 9px */
        .btn .rouded-sm {
            border-radius: 9px !important;
        }

        /* Sidebar Styles */
        .detail-sidebar {
            margin-bottom: 20px;
        }

        .sidebar-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .sidebar-card h3 {
            margin: 0 0 8px 0;
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
        }

        .sidebar-subtitle {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 20px;
            line-height: 1.4;
        }

        .sidebar-variant-grid {
            display: grid;
            gap: 16px;
        }

        .variant-control {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .variant-control span {
            font-size: 13px;
            font-weight: 500;
            color: #374151;
        }

        .variant-select {
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: white;
            font-size: 14px;
            color: #1f2937;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .variant-select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Special cases */
        .rounded-pill {
            border-radius: 16px;
        }

        .position-absolute {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 10;
        }

        body {
            background: #f8fafc;
        }

        /* Reset container and layout elements */
        .container {
            border-radius: 0;
        }

        .row {
            border-radius: 0;
        }

        .col-md-6,
        .col-md-12 {
            border-radius: 0;
        }

        .card {
            overflow: hidden;
        }
    </style>
@endpush

@push('scripts')
<script>
$(document).on('click', '.toggle-favorite', function () {
    @if (!auth()->check())
        return toastr.error('Please login to add items to favorites');
    @endif

    const $button = $(this);
    const $icon   = $button.find('.favorite-icon');
    const productId = $button.data('product');
    const isAdding  = !$icon.hasClass('fas');

    const url = (
        isAdding
            ? '{{ route("favorite.add", "") }}/'
            : '{{ route("favorite.remove", "") }}/'
    ) + productId;

    $.post(url, { _token: '{{ csrf_token() }}' })
        .done(response => {
            if (!response?.success) return;

            $icon.toggleClass('fas far text-danger');
            toastr.success(
                isAdding ? 'Product added to favorites' : 'Product removed from favorites'
            );
        })
        .fail(xhr =>
            toastr.error(xhr.responseJSON?.message || 'Favorite action failed')
        );
});
</script>
@endpush
