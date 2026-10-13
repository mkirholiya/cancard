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

@section('banner_image', Storage::disk()->url('uploads/product/' . $productdetails->productimage))

@section('content')
    @php
        $productgallery = $productgallery ?? collect();
        $productoptions = $productoptions ?? collect();
        $accessoryGroups = $accessoryGroups ?? collect();
        $accessoryGalleryPriority = $accessoryGalleryPriority ?? [];
        $productGalleryAccessoryMeta = $productGalleryAccessoryMeta ?? [];
        $relatedproducts = $relatedproducts ?? collect();
        $user_reviews = $user_reviews ?? [];
        $product_rating = $product_rating ?? '';
        $applications = $applications ?? collect();
        $isOOS = $productdetails->isOutOfStock();
        $isLowStock =
            $productdetails->isStockTracked() &&
            !$isOOS &&
            (int) $productdetails->stock_quantity > 0 &&
            (int) $productdetails->stock_quantity <= 5;
        $backorderStockNote =
            $productdetails->isStockTracked() &&
            (int) $productdetails->stock_quantity === 0 &&
            $productdetails->allowsBackorders();
        $backorderStockMessage = $backorderStockNote
            ? \App\Services\ShopFulfillmentMessages::backorderDeliveryOrNull()
            : null;
        $maxQty = null;
        if ($productdetails->isStockTracked() && !$productdetails->allowsBackorders()) {
            $maxQty = max(0, (int) $productdetails->stock_quantity);
        }
        $cartQtyCap = 100000;
        $qtyInputMax = $cartQtyCap;
        if (! $isOOS && $maxQty !== null && $maxQty >= 1) {
            $qtyInputMax = min($cartQtyCap, $maxQty);
        }
        if ($productdetails->productimagealttext != '') {
            $imgtitle = $productdetails->productimagealttext;
        } elseif ($productdetails->metatitle != '') {
            $imgtitle = $productdetails->metatitle;
        } else {
            $imgtitle = $productdetails->productname;
        }

        $galleryImageUrls = [];
        if ($productgallery->isEmpty()) {
            $pexists = Storage::disk()->exists('/uploads/product/' . $productdetails->productimage);
            if ($pexists && $productdetails->productimage != null) {
                $u = Storage::disk()->url('uploads/product/' . $productdetails->productimage);
                $galleryImageUrls[] = ['src' => $u, 'src_full' => $u, 'gallery_id' => null];
            } else {
                $u = asset('assets/images/product-default.jpg');
                $galleryImageUrls[] = ['src' => $u, 'src_full' => $u, 'gallery_id' => null];
            }
        } else {
            foreach ($productgallery as $productimg) {
                $gexists = Storage::disk()->exists('/uploads/product/' . $productimg->imagename);
                if ($gexists && $productimg->imagename != null) {
                    $u = Storage::disk()->url('uploads/product/' . $productimg->imagename);
                    $galleryImageUrls[] = ['src' => $u, 'src_full' => $u, 'gallery_id' => (int) $productimg->id];
                }
            }
            if (count($galleryImageUrls) === 0) {
                $u = asset('assets/images/product-default.jpg');
                $galleryImageUrls[] = ['src' => $u, 'src_full' => $u, 'gallery_id' => null];
            }
        }
        $useGallerySlider = count($galleryImageUrls) > 1;
        $productHasAccessoryGroups = $accessoryGroups->count() > 0;

        $longDescPlain = trim(
            preg_replace(
                '/\s+/u',
                ' ',
                strip_tags(html_entity_decode($productdetails->longdescription ?? '', ENT_QUOTES, 'UTF-8')),
            ),
        );
        $hasLongDescription = $longDescPlain !== '';
    @endphp

    <div class="metal-tag-pdp-shell">
        <div class="container metal-tag-detail-page pt-3 pt-md-4 pb-4">
            <div class="row">
                <div class="col-12">
                    <nav class="metal-tag-breadcrumb-wrap" aria-label="Breadcrumb">
                        <ol class="breadcrumb metal-tag-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('homepage') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('allproductscategory') }}">Metal Tags</a></li>
                            <li class="breadcrumb-item active metal-tag-breadcrumb__current" aria-current="page">
                                {{ Str::limit($productdetails->productname, 64) }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="row pb-3 pb-md-4 pt-2">
                <div class="col-md-3">
                    <aside id="detailSidebar" class="detail-sidebar">
                        <div class="sidebar-card">
                            <h3>Product Options</h3>
                            <div class="sidebar-subtitle">• {{ optional($productdetails->category)->name }} <br>•
                                {{ $productdetails->shape }}</div>
                            <div class="variant-grid sidebar-variant-grid">
                                <label class="variant-control">
                                    <span>Color</span>
                                    <select class="variant-select" data-variant-key="color">
                                        <option value="{{ $productdetails->anodizing }}">
                                            {{ $productdetails->anodizing ? $productdetails->anodizing : 'No Color' }}</option>
                                    </select>
                                </label>
                                <label class="variant-control">
                                    <span>Hole Count</span>
                                    <select class="variant-select" data-variant-key="holes">
                                        <option value="{{ $productdetails->holes ?? 'No Holes' }}" selected>
                                            {{ $productdetails->holes ?? 'No Holes' }}</option>
                                    </select>
                                </label>
                                <label class="variant-control">
                                    <span>Height</span>
                                    <select class="variant-select" data-variant-key="height">
                                        <option value="{{ $productdetails->height ?? '0.5' }}" selected>
                                            {{ $productdetails->height ?? '0.5' }}</option>
                                    </select>
                                </label>
                                <label class="variant-control">
                                    <span>Width</span>
                                    <select class="variant-select" data-variant-key="width">
                                        <option value="{{ $productdetails->width ?? '3.49' }}" selected>
                                            {{ $productdetails->width ?? '3.49' }}</option>
                                    </select>
                                </label>
                                <label class="variant-control">
                                    <span>Thickness</span>
                                    <select class="variant-select" data-variant-key="thickness">
                                        <option value="{{ $productdetails->thickness ?? '0.016' }}" selected>
                                            {{ $productdetails->thickness ?? '0.016' }}</option>
                                    </select>
                                </label>
                            </div>
                        </div>
                    </aside>
                </div>
                <div class="col-md-9">
                    <div class="card metal-tag-detail-main-card border-0">
                        <div class="card-body metal-tag-main-card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="product-feature-gallery-sticky sticky-top">
                                        <div
                                            class="ps-product--gallery position-relative {{ $productHasAccessoryGroups && $useGallerySlider ? 'product-feature-gallery--accessory-locked' : '' }}">
                                        @if ($useGallerySlider)
                                            <div
                                                class="product-slider magnify-container metal-tag-slider--multi {{ $productHasAccessoryGroups ? 'product-slider--accessory-locked' : '' }}">
                                                @foreach ($galleryImageUrls as $g)
                                                    <div class="slide" data-product-gallery-id="{{ $g['gallery_id'] ?? '' }}">
                                                        <div
                                                            class="magnify-wrapper d-flex align-items-center justify-content-center">
                                                            <img class="magnify-image metal-tag-slide-img img-fluid"
                                                                src="{{ $g['src'] }}"
                                                                data-magnify-src="{{ $g['src_full'] }}"
                                                                alt="{{ $imgtitle }}" />
                                                            <div class="magnify-lens"></div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="magnify-result"></div>
                                            @if (!$productHasAccessoryGroups)
                                                <div
                                                    class="metal-tag-gallery-thumbs d-flex justify-content-center flex-wrap p-3">
                                                    @foreach ($galleryImageUrls as $g)
                                                        <div class="p-2 cursor-pointer thumbnail-item">
                                                            <img class="img-fluid" src="{{ $g['src'] }}"
                                                                alt="{{ $imgtitle }}" />
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        @else
                                            @php $g0 = $galleryImageUrls[0]; @endphp
                                            <div class="magnify-result"></div>
                                            <div class="metal-tag-feature-frame">
                                                <div
                                                    class="magnify-wrapper metal-tag-feature-magnify d-flex align-items-center justify-content-center w-100">
                                                    <img class="magnify-image metal-tag-feature-image__img"
                                                        src="{{ $g0['src'] }}" data-magnify-src="{{ $g0['src_full'] }}"
                                                        alt="{{ $imgtitle }}" />
                                                    <div class="magnify-lens"></div>
                                                </div>
                                            </div>
                                        @endif
                                        @if ($productHasAccessoryGroups)
                                        <div class="metal-tag-price-row metal-tag-price-row--below-gallery d-none d-md-block p-2 text-center" style="position: absolute; bottom: 0; left: 0; right: 0; z-index: 10; background: rgba(255,255,255,0.85);">
                                            @if (!$productdetails->hideprice)
                                                    <span class="metal-tag-price-label text-muted small d-block mb-1">Estimated price</span>
                                                    <h4 class="mb-0 text-primary font-weight-bold metal-tag-price-display">
                                                        @if (!auth()->check())
                                                            @php
                                                                $displayPrice = !empty($productdetails->price)
                                                                    ? $productdetails->price
                                                                    : $productdetails->discountprice;
                                                            @endphp
                                                            <span class="product-price-dynamic" translate="no">{{ formatAmount($displayPrice) }}</span>
                                                        @else
                                                            @if ($productdetails->discountprice != '')
                                                                <span class="product-discount-price-dynamic text-danger" translate="no">{{ formatAmount($productdetails->discountprice) }}</span>
                                                                <span class="product-price-dynamic text-muted ml-2 small"
                                                                    style="text-decoration: line-through;" translate="no">{{ formatAmount($productdetails->price) }}</span>
                                                            @else
                                                                <span class="product-price-dynamic" translate="no">{{ formatAmount($productdetails->price) }}</span>
                                                            @endif
                                                        @endif
                                                    </h4>
                                            @endif
                                        </div>
                                        @endif
                                        </div>
                                    </div>

                                </div>
                            <div class="col-md-6">
                                <div class="ps-product__info metal-tag-product-info">
                                    <h1 class="h4 mb-0 pt-0 text-primary font-weight-bold metal-tag-product-title">
                                        {{ $productdetails->productname }}</h1>
                                    <p class="metal-tag-sku-line mb-0">
                                        <span class="badge badge-secondary text-uppercase">SKU</span>
                                        <span class="text-monospace text-muted">{{ $productdetails->productsku }}</span>
                                    </p>

                                    <div class="show_rating metal-tag-rating-stars mb-2" role="button" tabindex="0"
                                        aria-label="View ratings and reviews">
                                        @if (!empty($product_rating))
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if (round($product_rating - 0.25) >= $i)
                                                    <i class="icon-mdi-star text-warning" aria-hidden="true"></i>
                                                @elseif(round($product_rating + 0.25) >= $i)
                                                    <i class="icon-mdi-star-half-full text-warning" aria-hidden="true"></i>
                                                @else
                                                    <i class="icon-mdi-star-outline text-secondary" aria-hidden="true"></i>
                                                @endif
                                            @endfor
                                        @endif
                                    </div>
                                    @if ($product_rating)
                                        <p class="small text-muted mb-2">
                                            {{ number_format((float) $product_rating, 1, '.', '') }} rating
                                            <strong>{{ count($user_reviews) }}
                                                review{{ count($user_reviews) == 1 ? '' : 's' }}</strong>
                                        </p>
                                    @endif

                                    <div class="ps-product__desc mb-3">
                                        <div class="text-muted metal-tag-short-desc">
                                            {!! $productdetails->shortdescription !!}
                                        </div>
                                    </div>

                                    @php $unitPackLabelMt = $productdetails->unitPackagingLabel(); @endphp
                                    @if ($unitPackLabelMt)
                                        <p class="small text-muted mb-3 product-unit-pack-label" role="note">
                                            {{ $unitPackLabelMt }}</p>
                                    @endif

                                    @if ($isOOS)
                                        <p class="small text-muted mb-3 product-stock-note" role="status">
                                            <i class="icon-mdi-package-variant-closed mr-1 text-secondary"
                                                aria-hidden="true"></i>
                                            Currently unavailable — check back soon or contact us for alternatives.
                                        </p>
                                    @elseif ($isLowStock)
                                        <p class="small text-muted mb-3 product-stock-note" role="status">
                                            <i class="icon-mdi-information-outline mr-1 text-secondary"
                                                aria-hidden="true"></i>
                                            Low inventory: only {{ (int) $productdetails->stock_quantity }} left in stock.
                                        </p>
                                    @elseif ($backorderStockNote)
                                        @if ($backorderStockMessage !== null)
                                            <p class="small text-muted mb-3 product-stock-note" role="status">
                                                <i class="icon-mdi-information-outline mr-1 text-info"
                                                    aria-hidden="true"></i>
                                                {{ $backorderStockMessage }}
                                            </p>
                                        @endif
                                    @elseif ($productdetails->isStockTracked())
                                        <p class="small text-muted mb-3 product-stock-note" role="status">
                                            <i class="icon-mdi-check-circle-outline mr-1 text-secondary"
                                                aria-hidden="true"></i>
                                            In stock
                                        </p>
                                    @endif

                                    <div class="row align-items-center mb-3 metal-tag-price-row d-flex {{ $productHasAccessoryGroups ? 'd-md-none' : '' }}">
                                        <div class="col">
                                            @if (!$productdetails->hideprice)
                                                <span class="metal-tag-price-label text-muted small d-block mb-1">Estimated price</span>
                                                <h5 class="mb-0 metal-tag-price-display">
                                                    @if (!auth()->check())
                                                        @php
                                                            $displayPrice = !empty($productdetails->price)
                                                                ? $productdetails->price
                                                                : $productdetails->discountprice;
                                                        @endphp
                                                        <span
                                                            class="font-weight-bold product-price-dynamic">{{ formatAmount($displayPrice) }}</span>
                                                    @else
                                                        @if ($productdetails->discountprice != '')
                                                            <span
                                                                class="text-danger font-weight-bold product-discount-price-dynamic">{{ formatAmount($productdetails->discountprice) }}</span>
                                                            <span class="text-muted ml-2 small product-price-dynamic"
                                                                style="text-decoration: line-through;">{{ formatAmount($productdetails->price) }}</span>
                                                        @else
                                                            <span
                                                                class="font-weight-bold product-price-dynamic">{{ formatAmount($productdetails->price) }}</span>
                                                        @endif
                                                    @endif
                                                </h5>
                                            @endif
                                        </div>
                                    </div>

                                    @php
                                        $cfgBaseSaleMt =
                                            $productdetails->discountprice != '' &&
                                            $productdetails->discountprice !== null
                                                ? (float) $productdetails->discountprice
                                                : (float) $productdetails->price;
                                        $cfgBaseOrigMt = (float) $productdetails->price;
                                    @endphp
                                    <form method="post" id="productaddtocart"
                                        class="needs-validation metal-tag-pdp-form" novalidate
                                        data-stock-tracked="{{ $productdetails->isStockTracked() ? '1' : '0' }}"
                                        data-qty-cap="{{ $cartQtyCap }}"
                                        data-max-qty="{{ $maxQty !== null ? $maxQty : '' }}"
                                        data-config-base-sale="{{ $cfgBaseSaleMt }}"
                                        data-config-base-original="{{ $cfgBaseOrigMt }}">
                                        @csrf
                                        <input type="hidden" name="pid" id="pid"
                                            value="{{ $productdetails->id }}">

                                        @if (!$productoptions->isEmpty())
                                            <div class="form-group metal-tag-form-group">
                                                <label class="metal-tag-field-label" for="productoptionid">Option</label>
                                                <select required name="optionid" id="productoptionid"
                                                    class="form-control metal-tag-form-control"
                                                    onchange="productoptionprice(); if (typeof window.refreshProductConfigurationEstimate === 'function') { window.refreshProductConfigurationEstimate(); }">
                                                    @foreach ($productoptions as $productoption)
                                                        <option value="{{ $productoption->id }}"
                                                            data-price="{{ $productoption->price }}"
                                                            data-discountprice="{{ $productoption->discountprice }}"
                                                            data-option_description="{{ $productoption->option_description }}">
                                                            {{ $productoption->optionname }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif

                                        @if ($accessoryGroups->count() > 0)
                                            <div
                                                class="product-accessory-panel card border-0 shadow-sm mb-3 overflow-hidden">
                                                <div class="product-accessory-panel__header position-relative">
                                                    <div class="card-body py-2 px-3">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <p class="mb-0 text-muted small">Use options below to configure your product</p>
                                                            <button type="button" class="btn btn-link btn-sm text-primary p-0 js-reset-all-accessories" style="font-size: 0.75rem; text-decoration: underline;">Reset all</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-body px-3 py-2">
                                                    @include('frontend.partials.product-accessory-pills', [
                                                        'accessoryGroups' => $accessoryGroups,
                                                        'productdetails' => $productdetails,
                                                    ])
                                                </div>
                                            </div>
                                        @endif

                                        @include('frontend.partials.product-configuration-estimate', [
                                            'accessoryGroups' => $accessoryGroups,
                                            'productdetails' => $productdetails,
                                        ])

                                        <div class="form-group row align-items-center mb-3 metal-tag-qty-row">
                                            <label class="col-12 col-md-auto col-form-label font-weight-bold mb-1 mb-md-0 pr-md-3"
                                                for="qty">Quantity</label>
                                            <div class="col-12 col-sm-5 col-md-4">
                                                <input class="form-control metal-tag-form-control" type="number"
                                                    name="qty" id="qty"
                                                    value="1" min="1" max="{{ $qtyInputMax }}" step="1" inputmode="numeric"
                                                    @if ($isOOS) disabled @endif required>
                                                <div class="invalid-feedback">Please enter a valid quantity.</div>
                                            </div>
                                        </div>

                                        <div class="mb-3 metal-tag-spec-section">
                                            <h3 class="metal-tag-spec-heading">Specifications</h3>
                                            <div class="metal-tag-spec-grid">
                                                <div class="metal-tag-spec-cell">
                                                    <span class="metal-tag-spec-label">Material</span>
                                                    <span class="metal-tag-spec-value">{{ optional($productdetails->category)->name }}</span>
                                                </div>
                                                <div class="metal-tag-spec-cell">
                                                    <span class="metal-tag-spec-label">Shape</span>
                                                    <span class="metal-tag-spec-value">{{ $productdetails->shape }}</span>
                                                </div>
                                                <div class="metal-tag-spec-cell">
                                                    <span class="metal-tag-spec-label">Color</span>
                                                    <span class="metal-tag-spec-value">{{ $productdetails->anodizing }}</span>
                                                </div>
                                                <div class="metal-tag-spec-cell">
                                                    <span class="metal-tag-spec-label">Dimensions</span>
                                                    <span class="metal-tag-spec-value">{{ $productdetails->width }} × {{ $productdetails->height }} {{ $productdetails->size_unit }}</span>
                                                </div>
                                                <div class="metal-tag-spec-cell">
                                                    <span class="metal-tag-spec-label">Scoring</span>
                                                    <span class="metal-tag-spec-value">{{ $productdetails->scoring }}</span>
                                                </div>
                                                <div class="metal-tag-spec-cell">
                                                    <span class="metal-tag-spec-label">Thickness</span>
                                                    <span class="metal-tag-spec-value">{{ $productdetails->thickness }}</span>
                                                </div>
                                                <div class="metal-tag-spec-cell">
                                                    <span class="metal-tag-spec-label">Hole count</span>
                                                    <span class="metal-tag-spec-value">{{ $productdetails->holes }}</span>
                                                </div>
                                                <div class="metal-tag-spec-cell">
                                                    <span class="metal-tag-spec-label">Hole / slot spec</span>
                                                    <span class="metal-tag-spec-value">{{ $productdetails->holes }}</span>
                                                </div>
                                                <div class="metal-tag-spec-cell metal-tag-spec-cell--full">
                                                    <span class="metal-tag-spec-label">Weight</span>
                                                    <span class="metal-tag-spec-value">{{ $productdetails->weight }} {{ $productdetails->weight_unit }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        @include('frontend.partials.product-delivery-options-card')
                                        @include('frontend.partials.product-volume-offers', [
                                            'productdetails' => $productdetails,
                                        ])
                                        <div class="detailactionbtn d-flex flex-wrap align-items-center">
                                            @auth
                                                @if (!$productdetails->hideprice)
                                                    @if ($isOOS)
                                                        <button type="button"
                                                            class="btn btn-secondary rounded-pill px-3 mr-2 mb-2"
                                                            disabled>
                                                            <i class="icon-mdi-shopping-outline mr-1" aria-hidden="true"></i>
                                                            Out of Stock
                                                        </button>
                                                    @else
                                                        <button type="button"
                                                            class="btn btn-primary rounded-pill px-3 mr-2 mb-2 add-cart"
                                                            data-id="{{ $productdetails->id }}"
                                                            onclick="addToCart({{ $productdetails->id }}, $('#qty').val() || 1)">
                                                            <i class="icon-mdi-shopping-outline mr-1" aria-hidden="true"></i>
                                                            Add to Cart
                                                        </button>
                                                    @endif
                                                @endif
                                            @endauth
                                            @guest
                                                @if (!$productdetails->hideprice)
                                                    @if ($isOOS)
                                                        <button type="button"
                                                            class="btn btn-secondary rounded-pill px-3 mr-2 mb-2"
                                                            disabled>
                                                            <i class="icon-mdi-shopping-outline mr-1" aria-hidden="true"></i>
                                                            Out of Stock
                                                        </button>
                                                    @else
                                                        <button type="button"
                                                            class="btn btn-primary rounded-pill px-3 mr-2 mb-2 add-cart"
                                                            data-id="{{ $productdetails->id }}"
                                                            onclick="addToCart({{ $productdetails->id }}, $('#qty').val() || 1)">
                                                            <i class="icon-mdi-shopping-outline mr-1" aria-hidden="true"></i>
                                                            Add to Cart
                                                        </button>
                                                    @endif
                                                @endif
                                            @endguest
                                            <button type="button" class="btn btn-primary rounded-pill px-3 mb-2 mr-2"
                                                onclick="addToQuote()">
                                                <i class="icon-mdi-comment-question-outline mr-1" aria-hidden="true"></i>
                                                Get a Quote
                                            </button>
                                            <button type="button"
                                                class="btn btn-outline-secondary toggle-favorite ml-2 rounded-pill mb-2"
                                                data-product="{{ $productdetails->id }}"
                                                title="{{ auth()->check() ? ($productdetails->favorite ? 'Remove from favorites' : 'Add to favorites') : 'Add to favorites' }}"
                                                aria-label="{{ auth()->check() ? ($productdetails->favorite ? 'Remove from favorites' : 'Add to favorites') : 'Add to favorites' }}">
                                                <i class="favorite-icon mdi small {{ auth()->check() && $productdetails->favorite ? 'icon-mdi-heart text-danger' : 'icon-mdi-heart-outline' }}"
                                                    aria-hidden="true"></i>
                                            </button>
                                        </div>

                                        @if ($productdetails->englishbrochure != '' || $productdetails->frenchbrochure != '')
                                            <div class="download-btn-block mt-3 d-flex flex-wrap">
                                                @php
                                                    $leadCapture = getSetting('brochure_lead_capture', null, '1') == '1';
                                                @endphp

                                                <?php $bren = Storage::disk()->exists('/uploads/product/brochure/en/' . $productdetails->englishbrochure); ?>
                                                @if ($bren && $productdetails->englishbrochure != null)
                                                    @if($leadCapture)
                                                        <button type="button" class="btn btn-primary rounded-pill px-3 btn-request-brochure mr-2 mb-2" data-product-id="{{ $productdetails->id }}" data-lang="en">
                                                            <i class="icon-mdi-file-pdf-box mr-2" aria-hidden="true"></i>English Brochure
                                                        </button>
                                                    @else
                                                        <a href="{{ Storage::disk()->url('uploads/product/brochure/en/' . $productdetails->englishbrochure) }}" target="_blank" class="btn btn-primary rounded-pill px-3 mr-2 mb-2">
                                                            <i class="icon-mdi-file-pdf-box mr-2" aria-hidden="true"></i>English Brochure
                                                        </a>
                                                    @endif
                                                @endif

                                                <?php $bfr = Storage::disk()->exists('/uploads/product/brochure/fr/' . $productdetails->frenchbrochure); ?>
                                                @if ($bfr && $productdetails->frenchbrochure != null)
                                                    @if($leadCapture)
                                                        <button type="button" class="btn btn-primary rounded-pill px-3 btn-request-brochure mr-2 mb-2" data-product-id="{{ $productdetails->id }}" data-lang="fr">
                                                            <i class="icon-mdi-file-pdf-box mr-1" aria-hidden="true"></i>French Brochure
                                                        </button>
                                                    @else
                                                        <a href="{{ Storage::disk()->url('uploads/product/brochure/fr/' . $productdetails->frenchbrochure) }}" target="_blank" class="btn btn-primary rounded-pill px-3 mr-2 mb-2">
                                                            <i class="icon-mdi-file-pdf-box mr-1" aria-hidden="true"></i>French Brochure
                                                        </a>
                                                    @endif
                                                @endif
                                            </div>
                                        @endif
                                    </form>

                                    @if ($productdetails->applications != null)
                                        @php
                                            $appIds = array_values(
                                                array_unique(
                                                    array_filter(
                                                        array_map(
                                                            'intval',
                                                            explode(',', $productdetails->applications),
                                                        ),
                                                    ),
                                                ),
                                            );
                                            $appNames = $applications
                                                ->whereIn('id', $appIds)
                                                ->pluck('applicationname')
                                                ->filter()
                                                ->values();
                                        @endphp
                                        @if ($appNames->isNotEmpty())
                                            <div class="border-top pt-3 mt-3">
                                                <p class="small mb-0"><span class="font-weight-bold">Tags:</span> <span
                                                        class="text-muted">{{ $appNames->implode(', ') }}</span></p>
                                            </div>
                                        @endif
                                    @endif

                                    <div class="border-top pt-2 mt-2 metal-tag-share-block">
                                        @php
                                            $site_url = route('productdetail', $productdetails->slug);
                                            $site_title = 'Cancard';
                                            $sharemetadescription = urlencode($productdetails->metadescription);
                                        @endphp
                                        <h2 class="h6 mb-2 font-weight-bold text-secondary">Share this product</h2>
                                        <ul class="list-unstyled d-flex align-items-center flex-wrap mb-0 metal-tag-share-list">
                                            <li>
                                                <a class="product-detail-share-link facebook"
                                                    href="http://www.facebook.com/sharer.php?u={{ $site_url }}"
                                                    target="_blank" rel="noopener" title="Facebook"
                                                    aria-label="Share on Facebook">
                                                    <i class="icon-mdi-facebook" aria-hidden="true"></i>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="product-detail-share-link linkedin"
                                                    href="http://www.linkedin.com/shareArticle?mini=true&amp;url={{ $site_url }}"
                                                    target="_blank" rel="noopener" title="LinkedIn"
                                                    aria-label="Share on LinkedIn">
                                                    <i class="icon-mdi-linkedin" aria-hidden="true"></i>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="product-detail-share-link twitter"
                                                    href="https://twitter.com/share?url={{ $site_url }}&amp;text={{ $sharemetadescription }}&amp;hashtags=Cancard"
                                                    title="Twitter" aria-label="Share on X" rel="noopener">
                                                    <i class="icon-mdi-twitter" aria-hidden="true"></i>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="product-detail-share-link envelope"
                                                    href="mailto:?Subject={{ $site_title }}&amp;Body=I saw this and thought of you! {{ $site_url }}"
                                                    title="Email" aria-label="Share by email">
                                                    <i class="icon-mdi-email-outline" aria-hidden="true"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top metal-tag-tabs">
                            <ul class="nav nav-tabs border-bottom-0" id="metalProductContentTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" id="metal-desc-tab" data-toggle="tab"
                                        href="#metal-desc-content" role="tab">Description</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="metal-review-tab" data-toggle="tab"
                                        href="#metal-review-content" role="tab">Ratings &amp; reviews</a>
                                </li>
                            </ul>
                            <div class="tab-content pt-3" id="metalProductTabContent">
                                <div class="tab-pane fade show active" id="metal-desc-content" role="tabpanel">
                                    <div class="card border">
                                        <div class="card-body">
                                            @if ($hasLongDescription)
                                                <div class="table-responsive">
                                                    {!! $productdetails->longdescription !!}
                                                </div>
                                            @else
                                                <p class="text-muted small mb-0"><i
                                                        class="icon-mdi-information-outline mr-1"
                                                        aria-hidden="true"></i>This product has no description yet.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="metal-review-content" role="tabpanel">
                                    <div class="card border">
                                        <div class="card-body">
                                            @if (!empty($user_reviews) && count($user_reviews) > 0)
                                                @foreach ($user_reviews as $review)
                                                    @php $rev = is_array($review) ? (object) $review : $review; @endphp
                                                    <div class="border-bottom mb-3 pb-3">
                                                        <div>
                                                            <strong>{{ ucwords(trim(($rev->name ?? '') . ' ' . ($rev->lname ?? ''))) }}</strong>
                                                        </div>
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            @if (($rev->star_rating ?? 0) >= $i)
                                                                <i class="icon-mdi-star text-warning metal-tag-review-star-icon"
                                                                    aria-hidden="true"></i>
                                                            @else
                                                                <i class="icon-mdi-star-outline text-secondary metal-tag-review-star-icon"
                                                                    aria-hidden="true"></i>
                                                            @endif
                                                        @endfor
                                                        <div class="text-muted mt-1">{{ $rev->comments ?? '' }}</div>
                                                        <div class="text-right small text-muted">On
                                                            {{ formatDate($rev->created_at ?? '') }}</div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <p class="text-muted small mb-0"><i
                                                        class="icon-mdi-information-outline mr-1"
                                                        aria-hidden="true"></i>This product has no reviews yet.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($productdetails->rplist != '' && $relatedproducts->count() > 0)
                    <section class="relatedproductsection metal-tag-related-section mt-3">
                        <h3 class="mb-3 text-center h5 font-weight-bold text-secondary">Related products</h3>
                        <div class="text-center mb-3">
                            <img class="mb-2" width="80" height="4"
                                src="{{ asset('assets/images/line.png') }}" alt="">
                        </div>
                        <div class="related-products-slider metal-tag-related-slider">
                            @foreach ($relatedproducts as $relatedproduct)
                                <div class="px-2">
                                    <div class="card h-100 shadow-sm metal-tag-related-card border-0">
                                        <a class="metal-tag-related-card__media d-block text-center bg-light"
                                            href="{{ route('productdetail', $relatedproduct->slug) }}">
                                            <?php $re = Storage::disk()->exists('/uploads/product-thumbnail/' . $relatedproduct->productimage); ?>
                                            @if ($re && $relatedproduct->productimage != null)
                                                <img class="img-fluid"
                                                    src="{{ Storage::disk()->url('uploads/product-thumbnail/' . $relatedproduct->productimage) }}"
                                                    alt="{{ $relatedproduct->productname }}" width="300" height="300" />
                                            @else
                                                <img class="img-fluid"
                                                    src="{{ Storage::disk()->url('uploads/product/' . $relatedproduct->productimage) }}"
                                                    alt="{{ $relatedproduct->productname }}" width="300" height="300" />
                                            @endif
                                        </a>
                                        <div class="card-body text-center py-3 px-2">
                                            <h4 class="card-title h6 mb-0 font-weight-bold metal-tag-related-card__title">
                                                {{ $relatedproduct->productname }}</h4>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>
        </div>
        </div>
    </div>
    @include('frontend.partials.brochure_modal')
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css" />
    <style>
        /* Accessory Slider Buttons Override */
        .slick-arrow.product-accessory-slider-btn {
            width: 2rem !important;
            height: 2rem !important;
            border-radius: 50% !important;
            padding: 0 !important;
            border: 1px solid #e2e8f0 !important;
            background: #fff !important;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08) !important;
            display: flex !important;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }
        .slick-arrow.product-accessory-slider-btn:before {
            content: "" !important;
        }
        .product-accessory-slider-btn--prev.slick-prev {
            left: -0.5rem !important;
            opacity: .9 !important;
        }
        .product-accessory-slider-btn--next.slick-next {
            right: -0.5rem !important;
            opacity: .9 !important;
        }
        .slick-arrow.product-accessory-slider-btn.slick-disabled {
            display: none !important;
        }
        .slick-arrow.product-accessory-slider-btn .icon-mdi-chevron-left,
        .slick-arrow.product-accessory-slider-btn .icon-mdi-chevron-right {
            color: #000 !important;
        }
        .slick-arrow.product-accessory-slider-btn:hover {
            background: #045fac !important;
            border-color: #045fac !important;
            opacity: 1 !important;
        }
        .slick-arrow.product-accessory-slider-btn:hover .icon-mdi-chevron-left,
        .slick-arrow.product-accessory-slider-btn:hover .icon-mdi-chevron-right {
            color: #fff !important;
        }

        .metal-tag-pdp-shell {
            background: #f8fafc;
            border-bottom: 1px solid #eef2f7;
        }

        .metal-tag-breadcrumb-wrap {
            margin-bottom: 0;
        }

        .metal-tag-detail-page .metal-tag-breadcrumb {
            background: transparent;
            padding: 0.35rem 0 0.5rem;
            margin-bottom: 0;
            font-size: 0.8125rem;
        }

        .metal-tag-detail-page .metal-tag-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
            color: #9ca3af;
        }

        .metal-tag-detail-page .metal-tag-breadcrumb a {
            color: #045fac;
            font-weight: 500;
        }

        .metal-tag-detail-page .metal-tag-breadcrumb a:hover {
            color: #034783;
            text-decoration: none;
        }

        .metal-tag-detail-page .metal-tag-breadcrumb__current {
            color: #4b5563;
            font-weight: 500;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .metal-tag-detail-page .metal-tag-main-card-body {
            padding: 1rem 1rem 1.25rem;
        }

        @media (min-width: 992px) {
            .metal-tag-detail-page .metal-tag-main-card-body {
                padding: 1.25rem 1.5rem 1.5rem;
            }
        }

        .metal-tag-detail-page .detailactionbtn {
            margin-bottom: 0.75rem;
        }

        .metal-tag-product-info {
            max-width: 36rem;
        }

        .metal-tag-product-title {
            letter-spacing: -0.02em;
            line-height: 1.3;
        }

        .metal-tag-sku-line {
            font-size: 0.875rem;
        }

        .metal-tag-sku-badge {
            display: inline-block;
            font-size: 0.6875rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            color: #6b7280;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            padding: 0.2rem 0.45rem;
            margin-right: 0.5rem;
            vertical-align: middle;
        }

        .metal-tag-rating-stars {
            font-size: 1.375rem;
            line-height: 1;
            cursor: pointer;
            outline: none;
            border-radius: 6px;
            padding: 0.15rem 0.25rem;
            margin-left: -0.25rem;
            transition: background-color 0.15s ease;
        }

        .metal-tag-rating-stars:hover,
        .metal-tag-rating-stars:focus {
            background-color: #fffbeb;
        }

        .metal-tag-rating-stars:focus {
            box-shadow: 0 0 0 3px rgba(4, 95, 172, 0.25);
        }

        .metal-tag-short-desc {
            font-size: 0.9375rem;
            line-height: 1.6;
        }

        .metal-tag-price-display {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #111827;
        }

        .metal-tag-price-display .small {
            font-size: 0.875rem !important;
            font-weight: 500;
        }

        .metal-tag-pdp-form {
            display: block;
        }

        .metal-tag-field-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #6b7280;
            margin-bottom: 0.35rem;
        }

        .metal-tag-form-control {
            border-radius: 8px;
            border-color: #d1d5db;
            min-height: 42px;
        }

        .metal-tag-form-control:focus {
            border-color: #045fac;
            box-shadow: 0 0 0 0.2rem rgba(4, 95, 172, 0.15);
        }

        .metal-tag-qty-row .col-form-label {
            font-size: 0.875rem;
        }

        .metal-tag-detail-page {
            --metal-tag-header-sticky-offset: 110px;
        }

        .metal-tag-spec-section {
            border-top: 1px solid #eef2f7;
            padding-top: 0.75rem;
            margin-bottom: 1rem !important;
        }

        .metal-tag-spec-heading {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #6b7280;
            margin: 0 0 0.35rem;
            line-height: 1.25;
        }

        .metal-tag-spec-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.25rem;
        }

        @media (min-width: 576px) {
            .metal-tag-spec-grid {
                grid-template-columns: 1fr 1fr;
                gap: 0.8rem;
            }
        }

        .metal-tag-spec-cell {
            display: flex;
            flex-direction: column;
            gap: 0.12rem;
            padding: 0.35rem 0.55rem;
            background: #f9fafb;
            border: 1px solid #eef2f7;
            border-radius: 10px;
        }

        .metal-tag-spec-cell--full {
            grid-column: 1 / -1;
        }

        .metal-tag-spec-label {
            font-size: 0.6875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #9ca3af;
            line-height: 1.25;
        }

        .metal-tag-spec-value {
            font-size: 0.875rem;
            font-weight: 500;
            color: #1f2937;
            word-break: break-word;
            line-height: 1.35;
        }

        .metal-tag-share-block .metal-tag-share-list li {
            margin-right: 0.5rem;
            margin-bottom: 0.25rem;
        }

        .metal-tag-detail-page .metal-tag-tabs-nav {
            border-bottom: 1px solid #e5e7eb;
            gap: 0.25rem;
        }

        .metal-tag-detail-page .metal-tag-tabs-nav .nav-item {
            margin-bottom: -1px;
        }

        .metal-tag-detail-page .metal-tag-tabs-nav .nav-link {
            border: 1px solid transparent;
            border-radius: 10px 10px 0 0;
            padding: 0.65rem 1.1rem;
            font-weight: 600;
            font-size: 0.875rem;
            color: #6b7280;
            transition: color 0.15s ease, background-color 0.15s ease, border-color 0.15s ease;
        }

        .metal-tag-detail-page .metal-tag-tabs-nav .nav-link:hover {
            color: #045fac;
            background: #f8fafc;
        }

        .metal-tag-detail-page .metal-tag-tabs-nav .nav-link.active {
            color: #045fac;
            background: #fff;
            border-color: #e5e7eb #e5e7eb #fff;
        }

        .metal-tag-detail-page .metal-tag-tabs-nav .nav-link:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(4, 95, 172, 0.2);
            z-index: 1;
        }

        .metal-tag-detail-page .metal-tag-tabs .tab-content .card {
            border-color: #e5e7eb;
            border-radius: 12px;
        }

        .metal-tag-review-star-icon {
            font-size: 1.125rem;
        }

        @media (min-width: 768px) {
            .detail-sidebar.detail-sidebar--sticky {
                position: sticky;
                top: var(--metal-tag-header-sticky-offset);
                align-self: flex-start;
                z-index: 1;
                max-height: calc(100vh - var(--metal-tag-header-sticky-offset) - 16px);
                overflow-y: auto;
            }

            .metal-tag-detail-page .product-feature-gallery-sticky {
                position: sticky;
                top: var(--metal-tag-header-sticky-offset);
                align-self: flex-start;
            }
        }

        @media (max-width: 767.98px) {
            .metal-tag-detail-page .product-feature-gallery-sticky {
                position: relative !important;
                top: auto !important;
                max-height: none !important;
                overflow: visible !important;
            }
        }

        .metal-tag-related-section .metal-tag-related-card {
            border-radius: 14px;
            overflow: hidden;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }

        .metal-tag-related-section .metal-tag-related-card:hover {
            box-shadow: 0 10px 24px -8px rgba(15, 23, 42, 0.12) !important;
            transform: translateY(-2px);
        }

        .metal-tag-related-card__media {
            padding: 0.75rem;
            min-height: 120px;
        }

        .metal-tag-related-card__media img {
            max-height: 140px;
            width: auto;
            margin: 0 auto;
            object-fit: contain;
        }

        .metal-tag-related-card__title {
            color: #374151;
            line-height: 1.35;
        }

        .metal-tag-feature-frame {
            width: 100%;
            height: 340px;
            border: 1px solid #e9ecf3;
            border-radius: 12px;
            padding: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            box-sizing: border-box;
        }

        .metal-tag-feature-magnify {
            min-height: 0;
        }

        .metal-tag-feature-image__img {
            max-width: 100%;
            max-height: calc(340px - 2rem - 2px);
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }

        .metal-tag-detail-page .ps-product--gallery {
            position: relative;
        }

        .metal-tag-detail-page .product-slider {
            margin-bottom: 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            background: #f8fafc;
        }

        .metal-tag-detail-page .product-slider .slide .magnify-wrapper {
            min-height: 380px;
            padding: 0.75rem;
        }

        .metal-tag-detail-page .metal-tag-slide-img {
            max-height: 380px;
            max-width: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            margin: 0 auto;
            display: block;
        }

        .metal-tag-detail-page .product-slider .slick-slide img {
            margin: 0 auto;
        }

        .metal-tag-detail-page .static-thumbnails .thumbnail-item {
            cursor: pointer;
            transition: all 0.3s ease;
            opacity: 0.7;
            border: 2px solid transparent;
            border-radius: 0.25rem;
        }

        .metal-tag-detail-page .static-thumbnails .thumbnail-item:hover {
            opacity: 1;
            border-color: #eaeaea;
        }

        .metal-tag-detail-page .static-thumbnails .thumbnail-item.active-thumb {
            opacity: 1;
            border-color: #045fac;
            box-shadow: 0 0 10px rgba(4, 95, 172, 0.3);
        }

        .metal-tag-detail-page .static-thumbnails .thumbnail-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
        }

        .metal-tag-detail-page .slick-list {
            padding-bottom: 0;
        }

        .metal-tag-detail-page .slick-arrow,
        .metal-tag-detail-page .arrow-prev,
        .metal-tag-detail-page .arrow-next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            background: rgba(255, 255, 255, 0.9) !important;
            border: 1px solid rgba(0, 0, 0, 0.08) !important;
            width: 36px !important;
            height: 36px !important;
            min-width: 36px !important;
            min-height: 36px !important;
            max-width: 36px !important;
            max-height: 36px !important;
            padding: 0 !important;
            margin: 0 !important;
            border-radius: 50% !important;
            color: #333 !important;
            font-size: 18px !important;
            line-height: 1 !important;
            cursor: pointer;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12) !important;
            transition: all 0.2s ease-in-out;
            outline: none !important;
            box-sizing: border-box !important;
            aspect-ratio: 1 / 1 !important;
        }

        .metal-tag-detail-page .arrow-prev {
            left: 10px !important;
        }

        .metal-tag-detail-page .arrow-next {
            right: 10px !important;
        }

        .metal-tag-detail-page .slick-arrow:hover,
        .metal-tag-detail-page .arrow-prev:hover,
        .metal-tag-detail-page .arrow-next:hover {
            background: #103178 !important;
            color: #fff !important;
            border-color: #103178 !important;
            box-shadow: 0 4px 10px rgba(16, 49, 120, 0.3) !important;
        }

        .metal-tag-detail-page .slick-arrow i,
        .metal-tag-detail-page .arrow-prev i,
        .metal-tag-detail-page .arrow-next i {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            line-height: 1 !important;
            font-size: 18px !important;
        }

        .metal-tag-detail-page .magnify-wrapper {
            position: relative;
            display: block;
            cursor: crosshair;
            width: 100%;
        }

        .metal-tag-detail-page .magnify-image {
            cursor: crosshair;
            display: block;
            width: 100%;
        }

        .metal-tag-detail-page .magnify-lens {
            position: absolute;
            border: 2px solid rgba(255, 255, 255, 0.95);
            border-radius: 3px;
            width: 100px;
            height: 100px;
            display: none;
            pointer-events: none;
            box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.35), 0 2px 10px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.12);
            box-sizing: border-box;
        }

        .metal-tag-detail-page .magnify-result {
            position: absolute;
            top: 0;
            right: -320px;
            width: 300px;
            height: 300px;
            border: 1px solid #ddd;
            background: #fff;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            display: none;
            z-index: 1000;
            border-radius: 0.25rem;
            overflow: hidden;
        }

        .metal-tag-detail-page .magnify-result img {
            position: absolute;
            max-width: none;
        }

        @media (max-width: 1200px) {
            .metal-tag-detail-page .magnify-result {
                right: -260px;
                width: 260px;
                height: 260px;
            }
        }

        @media (max-width: 992px) {
            .metal-tag-detail-page .magnify-result {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                right: auto;
                width: 320px;
                height: 320px;
                z-index: 9999;
            }
        }

        .product-stock-note {
            border-left: 3px solid #e2e8f0;
            padding-left: 10px;
        }

        .metal-tag-detail-page .metal-tag-detail-main-card {
            border-radius: 18px !important;
            border: 1px solid #e5e7eb !important;
            overflow: visible;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 12px -2px rgba(15, 23, 42, 0.06);
        }

        .metal-tag-detail-page .product-volume-offers {
            border-radius: 12px !important;
            border: 1px solid #e5e7eb !important;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
            overflow: hidden;
        }

        .metal-tag-detail-page .product-volume-offers__head {
            border-color: #eef2f7 !important;
        }

        .metal-tag-detail-page .product-volume-offers__icon {
            width: 2rem;
            height: 2rem;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .metal-tag-detail-page .product-volume-offers .list-group-item {
            border-color: #f1f5f9;
        }

        .metal-tag-detail-page .bg-gradient {
            background: linear-gradient(130deg, #dbeafe, #e2e8f0);
            border-radius: 14px !important;
        }

        .metal-tag-detail-page .rounded-xl {
            border-radius: 12px !important;
        }

        .metal-tag-detail-page .rounded-sm {
            border-radius: 9px !important;
        }

        .detail-sidebar {
            margin-bottom: 1rem;
        }

        .sidebar-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 1rem 1rem 1.1rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .sidebar-card h3 {
            margin: 0 0 6px 0;
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
        }

        .sidebar-subtitle {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 1rem;
            line-height: 1.4;
        }

        .sidebar-variant-grid {
            display: grid;
            gap: 12px;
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
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .variant-select:focus {
            border-color: #045fac;
            outline: none;
            box-shadow: 0 0 0 3px rgba(4, 95, 172, 0.15);
        }

        @media (max-width: 576px) {
            .metal-tag-feature-frame {
                height: 300px;
                max-height: 340px;
                padding: 0.75rem;
            }

            .metal-tag-feature-image__img {
                max-height: calc(300px - 1.5rem - 2px);
            }

            .metal-tag-detail-page .product-slider .slide .magnify-wrapper {
                min-height: 260px;
            }

            .metal-tag-detail-page .metal-tag-slide-img {
                max-height: 260px;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
    @php
        $metalTagGalleryIdToSlideIndex = [];
        $__mts = 0;
        if (isset($productgallery) && $productgallery->isNotEmpty()) {
            foreach ($productgallery as $__pimg) {
                if (
                    \Illuminate\Support\Facades\Storage::disk()->exists('/uploads/product/' . $__pimg->imagename) &&
                    $__pimg->imagename != null
                ) {
                    $metalTagGalleryIdToSlideIndex[(string) $__pimg->id] = $__mts;
                    $__mts++;
                }
            }
        }
    @endphp
    <script>
        window.metalTagGalleryIdToSlideIndex = @json($metalTagGalleryIdToSlideIndex);
    </script>
    <script>
        window.accessoryGalleryPriority = @json($accessoryGalleryPriority ?? []);
        window.productGalleryAccessoryMeta = @json($productGalleryAccessoryMeta ?? []);

        function accessoryGalleryNormKey(s) {
            return String(s || '').trim().toLowerCase();
        }

        function accessoryGalleryNormMap(obj) {
            var out = {};
            if (!obj || typeof obj !== 'object') {
                return out;
            }
            Object.keys(obj).forEach(function(k) {
                var nk = accessoryGalleryNormKey(k);
                if (nk) {
                    out[nk] = accessoryGalleryNormKey(obj[k]);
                }
            });
            return out;
        }

        function accessoryGallerySelectionMap($form) {
            var map = {};
            if (!$form || !$form.length) {
                return map;
            }
            $form.find('.product-accessory-pill-rail').each(function() {
                var g = $(this).attr('data-group-name');
                var $pill = $(this).find('.product-accessory-pill--active');
                var item = $pill.attr('data-item-name');
                if (g && item) {
                    map[g] = item;
                }
            });
            return map;
        }

        function accessoryGalleryMetaHasTags(meta) {
            if (!meta || !meta.length) {
                return false;
            }
            for (var i = 0; i < meta.length; i++) {
                var t = meta[i].tags;
                if (t && typeof t === 'object' && Object.keys(t).length > 0) {
                    return true;
                }
            }
            return false;
        }

        function accessoryGalleryResolveTagsPriority($form) {
            var meta = window.productGalleryAccessoryMeta || [];
            if (!meta.length || !accessoryGalleryMetaHasTags(meta)) {
                return null;
            }
            var selected = accessoryGalleryNormMap(accessoryGallerySelectionMap($form));
            if (Object.keys(selected).length === 0) {
                return null;
            }
            var best = null;
            var bestScore = -1;
            for (var i = 0; i < meta.length; i++) {
                var entry = meta[i];
                var tags = accessoryGalleryNormMap(entry.tags || {});
                var tagKeys = Object.keys(tags);
                if (tagKeys.length === 0) {
                    continue;
                }
                var allMatch = true;
                for (var j = 0; j < tagKeys.length; j++) {
                    var k = tagKeys[j];
                    if (!selected[k] || selected[k] !== tags[k]) {
                        allMatch = false;
                        break;
                    }
                }
                if (allMatch && tagKeys.length > bestScore) {
                    bestScore = tagKeys.length;
                    best = {
                        gallery_id: entry.id,
                        img_src: entry.img_src || '',
                        img_zoom: entry.img_zoom || entry.img_src || ''
                    };
                }
            }
            return best;
        }
    </script>
    <script>
        $(function() {
            var $page = $('.metal-tag-detail-page');
            if (!$page.length) return;

            var $related = $page.find('.metal-tag-related-slider');
            if ($related.length && $related.children().length) {
                $related.slick({
                    dots: true,
                    arrows: true,
                    infinite: true,
                    speed: 300,
                    slidesToShow: 4,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 3000,
                    prevArrow: '<button type="button" class="arrow-prev"><i class="icon-mdi-chevron-left" aria-hidden="true"></i></button>',
                    nextArrow: '<button type="button" class="arrow-next"><i class="icon-mdi-chevron-right" aria-hidden="true"></i></button>',
                    responsive: [{
                            breakpoint: 1200,
                            settings: {
                                slidesToShow: 3,
                                slidesToScroll: 1
                            }
                        },
                        {
                            breakpoint: 992,
                            settings: {
                                slidesToShow: 2,
                                slidesToScroll: 1
                            }
                        },
                        {
                            breakpoint: 576,
                            settings: {
                                slidesToShow: 1,
                                slidesToScroll: 1,
                                centerMode: true,
                                centerPadding: '40px'
                            }
                        }
                    ]
                });
            }

            $page.find('.ps-product__info .show_rating').on('click', function() {
                $('#metal-review-tab').tab('show');
                var $t = $('#metal-review-tab');
                if ($t.length) {
                    $('html, body').animate({
                        scrollTop: $t.offset().top - 80
                    }, 600);
                }
            }).on('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    $(this).trigger('click');
                }
            });

            function initMetalMagnify() {
                $page.find('.magnify-wrapper').each(function() {
                    var wrapper = $(this);
                    var img = wrapper.find('.magnify-image');
                    var lens = wrapper.find('.magnify-lens');
                    var result = $page.find('.magnify-result').first();

                    wrapper.off('.metalMag');
                    wrapper.on('mouseenter.metalMag', function() {
                        var magnifySrc = img.data('magnify-src') || img.attr('src');
                        result.html('<img src="' + magnifySrc + '" alt="" />');
                        result.show();
                        lens.show();
                    });
                    wrapper.on('mouseleave.metalMag', function() {
                        lens.hide();
                        result.hide();
                    });
                    wrapper.on('mousemove.metalMag', function(e) {
                        if (!img[0] || !wrapper[0]) return;
                        var imgEl = img[0];
                        var wrapEl = wrapper[0];
                        if (!imgEl.naturalWidth || !imgEl.naturalHeight) return;

                        var imgRect = imgEl.getBoundingClientRect();
                        var wrapRect = wrapEl.getBoundingClientRect();
                        var x = e.clientX - imgRect.left;
                        var y = e.clientY - imgRect.top;

                        var dispW = imgEl.offsetWidth;
                        var dispH = imgEl.offsetHeight;
                        if (!dispW || !dispH) return;

                        var lensW = Math.min(lens.outerWidth(), dispW);
                        var lensH = Math.min(lens.outerHeight(), dispH);

                        var lensX = x - lensW / 2;
                        var lensY = y - lensH / 2;
                        lensX = Math.max(0, Math.min(lensX, dispW - lensW));
                        lensY = Math.max(0, Math.min(lensY, dispH - lensH));

                        var lensPosLeft = (imgRect.left - wrapRect.left) + lensX;
                        var lensPosTop = (imgRect.top - wrapRect.top) + lensY;

                        lens.css({
                            left: lensPosLeft + 'px',
                            top: lensPosTop + 'px'
                        });

                        var resEl = result[0];
                        var resW = resEl ? resEl.clientWidth : result.width();
                        var resH = resEl ? resEl.clientHeight : result.height();
                        if (!resW || !resH) return;

                        var imgRW = (resW / lensW) * dispW;
                        var imgRH = (resH / lensH) * dispH;
                        var left = -(lensX / dispW) * imgRW;
                        var top = -(lensY / dispH) * imgRH;

                        result.find('img').css({
                            width: imgRW + 'px',
                            height: imgRH + 'px',
                            left: left + 'px',
                            top: top + 'px'
                        });
                    });
                });
            }

            var $main = $page.find('.product-slider.metal-tag-slider--multi');
            if ($main.length) {
                var accNavOnly = $page.find('.product-accessory-pill').length > 0;
                var slickOpts = {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    arrows: !accNavOnly,
                    fade: true,
                    prevArrow: '<button type="button" class="arrow-prev"><i class="icon-mdi-chevron-left" aria-hidden="true"></i></button>',
                    nextArrow: '<button type="button" class="arrow-next"><i class="icon-mdi-chevron-right" aria-hidden="true"></i></button>',
                    responsive: [{
                        breakpoint: 768,
                        settings: {
                            arrows: !accNavOnly
                        }
                    }]
                };
                if (accNavOnly) {
                    slickOpts.swipe = false;
                    slickOpts.draggable = false;
                    slickOpts.touchMove = false;
                    slickOpts.swipeToSlide = false;
                    slickOpts.accessibility = false;
                    slickOpts.keyboard = false;
                    slickOpts.responsive = [{
                        breakpoint: 768,
                        settings: {
                            arrows: false,
                            swipe: false,
                            draggable: false,
                            touchMove: false
                        }
                    }];
                }
                $main.slick(slickOpts);

                if (!accNavOnly) {
                    $page.find('.metal-tag-gallery-thumbs').addClass('static-thumbnails');
                    $page.find('.thumbnail-item').on('click', function() {
                        var idx = $(this).index();
                        $main.slick('slickGoTo', idx);
                    });
                    $page.find('.thumbnail-item').eq(0).addClass('active-thumb');
                    $main.on('beforeChange', function(event, slick, currentSlide, nextSlide) {
                        $page.find('.thumbnail-item').removeClass('active-thumb');
                        $page.find('.thumbnail-item').eq(nextSlide).addClass('active-thumb');
                    });
                }

                $main.on('afterChange', function() {
                    initMetalMagnify();
                });
            }

            initMetalMagnify();

            window.refreshMetalTagMagnify = initMetalMagnify;

            function metalTagMfpReady() {
                return typeof window.jQuery !== 'undefined' &&
                    $.magnificPopup &&
                    typeof $.magnificPopup.open === 'function';
            }

            function initMetalTagAccessoryPillImageLightbox() {
                if (!metalTagMfpReady()) {
                    return;
                }
                $(document).off('click.accAccessoryMfp', '.metal-tag-detail-page .product-accessory-pill__img').on(
                    'click.accAccessoryMfp', '.metal-tag-detail-page .product-accessory-pill__img',
                    function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        if (typeof e.stopImmediatePropagation === 'function') {
                            e.stopImmediatePropagation();
                        }
                        var $img = $(this);
                        var $rail = $img.closest('.product-accessory-pill-rail');
                        var items = [];
                        var $accImgs = $rail.find(
                            '.slick-slide:not(.slick-cloned) .product-accessory-pill__img');
                        if (!$accImgs.length) {
                            $accImgs = $rail.find('.product-accessory-pill__img');
                        }
                        $accImgs.each(function() {
                            var $i = $(this);
                            var src = $i.attr('src');
                            if (src) {
                                items.push({
                                    src: src,
                                    title: $i.attr('alt') || ''
                                });
                            }
                        });
                        if (!items.length) {
                            return;
                        }
                        var clickSrc = $img.attr('src');
                        var index = 0;
                        var j;
                        for (j = 0; j < items.length; j++) {
                            if (items[j].src === clickSrc) {
                                index = j;
                                break;
                            }
                        }
                        $.magnificPopup.open({
                            items: items,
                            type: 'image',
                            gallery: {
                                enabled: items.length > 1
                            },
                            index: index,
                            mainClass: 'mfp-img-mobile',
                            image: {
                                tError: '<a href="%url%">The image</a> could not be loaded.',
                            },
                        });
                    });
            }

            initMetalTagAccessoryPillImageLightbox();
        });

        function metalTagAccessoryGalleryFromPill($pill) {
            if (!$pill || !$pill.length || !$pill.closest('.metal-tag-detail-page').length) {
                return;
            }
            var meta = window.productGalleryAccessoryMeta || [];
            var tagMode = accessoryGalleryMetaHasTags(meta);
            var map = window.metalTagGalleryIdToSlideIndex || {};
            var $form = $('#accessories_json').closest('form');
            var pgId = '';
            var imgSrc = '';
            var imgZoom = '';
            var tagHit = accessoryGalleryResolveTagsPriority($form);
            if (tagMode) {
                if (tagHit && tagHit.gallery_id) {
                    pgId = String(tagHit.gallery_id);
                    imgSrc = tagHit.img_src || '';
                    imgZoom = tagHit.img_zoom || imgSrc;
                }
            } else {
                if (tagHit && tagHit.gallery_id) {
                    pgId = String(tagHit.gallery_id);
                    imgSrc = tagHit.img_src || '';
                    imgZoom = tagHit.img_zoom || imgSrc;
                }
                if (!pgId && !imgSrc && $pill && $pill.length) {
                    pgId = $pill.attr('data-product-gallery-id') || '';
                    imgSrc = $pill.attr('data-accessory-img-src') || '';
                    imgZoom = $pill.attr('data-accessory-img-zoom') || imgSrc;
                }
            }
            var $page = $('.metal-tag-detail-page');
            var $main = $page.find('.product-slider.metal-tag-slider--multi');
            var $featImg = $page.find('.metal-tag-feature-image__img');

            if (pgId && Object.prototype.hasOwnProperty.call(map, String(pgId)) && $main.length && $main.hasClass(
                    'slick-initialized')) {
                $main.slick('slickGoTo', map[String(pgId)]);
                return;
            }
            if (tagMode) {
                return;
            }
            if (imgSrc) {
                var $img = $main.length && $main.hasClass('slick-initialized') ?
                    $main.find('.slick-slide.slick-active .magnify-image').first() :
                    $();
                if (!$img.length && $main.length) {
                    $img = $main.find('.magnify-image').first();
                }
                if ($img.length) {
                    $img.attr('src', imgSrc).attr('data-magnify-src', imgZoom || imgSrc);
                    if (typeof window.refreshMetalTagMagnify === 'function') {
                        window.refreshMetalTagMagnify();
                    }
                } else if ($featImg.length) {
                    $featImg.attr('src', imgSrc).attr('data-magnify-src', imgZoom || imgSrc);
                    if (typeof window.refreshMetalTagMagnify === 'function') {
                        window.refreshMetalTagMagnify();
                    }
                }
            }
        }

        function ensureDefaultMetalTagAccessoryPills() {
            var $form = $('#productaddtocart');
            if (!$form.length) {
                return;
            }
            $form.find('.product-accessory-pill-rail').each(function() {
                var $rail = $(this);
                var $group = $rail.closest('.product-accessory-group');
                var $clearBtn = $group.find('.js-clear-accessory-group');

                var isDifferent = false;
                $rail.find('.product-accessory-radio').each(function() {
                    var isChecked = $(this).prop('checked');
                    var isDefault = $(this).attr('data-is-default') === '1';
                    var $pill = $(this).closest('.product-accessory-pill');

                    if (isChecked) {
                        $pill.addClass('product-accessory-pill--active');
                    } else {
                        $pill.removeClass('product-accessory-pill--active');
                    }

                    if (isChecked !== isDefault) {
                        isDifferent = true;
                    }
                });

                if (isDifferent) {
                    $clearBtn.show();
                } else {
                    $clearBtn.hide();
                }
            });
        }

        function updateResetAllVisibility() {
            var $radios = $('#productaddtocart .product-accessory-radio');
            var isDifferent = false;
            $radios.each(function() {
                var isChecked = $(this).prop('checked');
                var isDefault = $(this).attr('data-is-default') === '1';
                if (isChecked !== isDefault) {
                    isDifferent = true;
                    return false;
                }
            });
            if (isDifferent) {
                $('.js-reset-all-accessories').show();
            } else {
                $('.js-reset-all-accessories').hide();
            }
        }
        function syncProductAccessoriesJson() {
            if (!$('#accessories_json').length) {
                return;
            }
            var sel = [];
            var $form = $('#accessories_json').closest('form');
            $form.find('.product-accessory-pill-rail').each(function() {
                var gid = $(this).data('group-id');
                $(this).find('.product-accessory-pill--active').each(function() {
                    var iid = $(this).data('item-id');
                    if (gid && iid) {
                        sel.push({
                            group_id: parseInt(gid, 10),
                            item_id: parseInt(iid, 10)
                        });
                    }
                });
            });
            $('#accessories_json').val(JSON.stringify(sel));
        }
        $(document).on('change', '#productaddtocart .product-accessory-radio', function() {
            var $radio = $(this);
            var $pill = $radio.closest('.product-accessory-pill');
            var $rail = $pill.closest('.product-accessory-pill-rail');
            var $group = $pill.closest('.product-accessory-group');
            var selectionType = $rail.data('selection-type') || 'single';

            if (selectionType === 'single') {
                $rail.find('.product-accessory-pill').removeClass('product-accessory-pill--active');
                $pill.addClass('product-accessory-pill--active');
            } else {
                if ($radio.is(':checked')) {
                    $pill.addClass('product-accessory-pill--active');
                } else {
                    $pill.removeClass('product-accessory-pill--active');
                }
            }

            var isDifferent = false;
            $rail.find('.product-accessory-radio').each(function() {
                if ($(this).prop('checked') !== ($(this).attr('data-is-default') === '1')) {
                    isDifferent = true;
                    return false;
                }
            });

            if (isDifferent) {
                $group.find('.js-clear-accessory-group').show();
            } else {
                $group.find('.js-clear-accessory-group').hide();
            }

            syncProductAccessoriesJson();
            metalTagAccessoryGalleryFromPill($pill);
            updateResetAllVisibility();
            if (typeof window.refreshProductConfigurationEstimate === 'function') {
                window.refreshProductConfigurationEstimate();
            }
        });

        $(document).on('click', '.js-clear-accessory-group', function(e) {
            e.preventDefault();
            var $group = $(this).closest('.product-accessory-group');
            var $rail = $group.find('.product-accessory-pill-rail');

            $rail.find('.product-accessory-radio').each(function() {
                var isDefault = $(this).attr('data-is-default') === '1';
                $(this).prop('checked', isDefault);
                var $pill = $(this).closest('.product-accessory-pill');
                if (isDefault) {
                    $pill.addClass('product-accessory-pill--active');
                } else {
                    $pill.removeClass('product-accessory-pill--active');
                }
            });
            $(this).hide();

            syncProductAccessoriesJson();
            var $firstActiveInGroup = $rail.find('.product-accessory-pill--active').first();
            metalTagAccessoryGalleryFromPill($firstActiveInGroup.length ? $firstActiveInGroup : null);
            updateResetAllVisibility();
            if (typeof window.refreshProductConfigurationEstimate === 'function') {
                window.refreshProductConfigurationEstimate();
            }
        });

        $(document).on('click', '.js-reset-all-accessories', function(e) {
            e.preventDefault();
            window.location.reload();
        });

        function initProductAccessoryPillSliders() {
            if (typeof $.fn.slick !== 'function') {
                return;
            }

            function adjustAccessoryPillArrows($slider) {
                if (!$slider || !$slider.length || !$slider.hasClass('slick-initialized')) {
                    return;
                }
                var $list = $slider.find('.slick-list');
                var $track = $slider.find('.slick-track');
                if (!$list.length || !$track.length) {
                    return;
                }

                var listW = Math.floor($list.width());
                var trackW = Math.floor($track.width());

                // Only show arrows if the track is wider than the container
                // Added a bit more buffer and an explicit check for item count
                var needsArrows = (trackW > listW + 8) && ($slider.find('.product-accessory-pill-slide').length > 2);

                if (needsArrows) {
                    $slider.removeClass('product-accessory-pill-slider--no-arrows');
                } else {
                    $slider.addClass('product-accessory-pill-slider--no-arrows');
                }
            }
            if (!window.__cancardAccPillNavResizeBound) {
                window.__cancardAccPillNavResizeBound = true;
                var pillResizeTimer;
                $(window).on('resize orientationchange', function() {
                    clearTimeout(pillResizeTimer);
                    pillResizeTimer = setTimeout(function() {
                        $('.js-product-accessory-slider.slick-initialized').each(function() {
                            adjustAccessoryPillArrows($(this));
                        });
                    }, 150);
                });
            }
            $('.js-product-accessory-slider').each(function() {
                var $el = $(this);
                if ($el.hasClass('slick-initialized')) {
                    return;
                }
                var $slides = $el.children('.product-accessory-pill-slide');
                var n = $slides.length;
                if (n < 1) {
                    return;
                }

                // For 2 or fewer items, check if they already fit. If so, don't initialize slick to keep it clean.
                if (n <= 2) {
                    var totalWidth = 0;
                    $slides.each(function() { totalWidth += $(this).outerWidth(true); });
                    if (totalWidth > 0 && totalWidth <= $el.width() + 10) {
                        $el.addClass('product-accessory-pill-slider--no-arrows');
                        return;
                    }
                }

                $el.on('init reInit breakpoint setPosition', function() {
                    adjustAccessoryPillArrows($el);
                });
                $el.slick({
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    variableWidth: true,
                    infinite: false,
                    arrows: true,
                    prevArrow: '<button type="button" class="slick-prev product-accessory-slider-btn product-accessory-slider-btn--prev" aria-label="Previous accessories"><span class="icon-mdi-chevron-left" style="font-size: 1rem; color: #000; line-height: 1; display: block;"></span></button>',
                    nextArrow: '<button type="button" class="slick-next product-accessory-slider-btn product-accessory-slider-btn--next" aria-label="Next accessories"><span class="icon-mdi-chevron-right" style="font-size: 1rem; color: #000; line-height: 1; display: block;"></span></button>',
                    dots: false,
                });
                setTimeout(function() {
                    adjustAccessoryPillArrows($el);
                }, 0);
            });
        }

        $(function() {
            ensureDefaultMetalTagAccessoryPills();
            initProductAccessoryPillSliders();
            syncProductAccessoriesJson();
            var $fa = $('#accessories_json').closest('form').find('.product-accessory-pill--active').first();
            if ($fa.length) {
                metalTagAccessoryGalleryFromPill($fa);
            }
            updateResetAllVisibility();
            if (typeof window.refreshProductConfigurationEstimate === 'function') {
                window.refreshProductConfigurationEstimate();
            }
            $('#qty').on('change input', function() {
                var $form = $('#productaddtocart');
                var tracked = String($form.data('stock-tracked')) === '1';
                var maxStock = parseInt($form.data('max-qty'), 10);
                var cap = parseInt($form.data('qty-cap'), 10) || 100000;
                var v = parseInt($(this).val(), 10);
                if (Number.isFinite(v)) {
                    var limit = cap;
                    if (tracked && Number.isFinite(maxStock) && maxStock >= 1) {
                        limit = Math.min(maxStock, cap);
                    }
                    if (v > limit) {
                        toastr.error(limit === cap && (!tracked || !Number.isFinite(maxStock) || maxStock < 1)
                            ? ('Maximum quantity per line is ' + cap + '.')
                            : ('Maximum available quantity is ' + limit + '.'));
                        $(this).val(limit);
                    }
                }
                if (typeof window.refreshProductConfigurationEstimate === 'function') {
                    window.refreshProductConfigurationEstimate();
                }
            });
        });
    </script>
    <script>
        $(document).on('click', '.metal-tag-detail-page .toggle-favorite', function() {
            @guest
            return toastr.error('Please login to add this product to your favorites.');
        @endguest

        const $button = $(this);
        const $icon = $button.find('.favorite-icon');
        const productId = $button.data('product');
        const isAdding = $icon.hasClass('icon-mdi-heart-outline');

        const url = (
            isAdding ?
            '{{ route('favorite.add', '') }}/' :
            '{{ route('favorite.remove', '') }}/'
        ) + productId;

        $.post(url, {
            _token: '{{ csrf_token() }}'
        })
        .done(function(response) {
            if (!response || !response.success) {
                if (response && response.message) {
                    toastr.error(response.message);
                }
                return;
            }
            if (isAdding) {
                $icon.removeClass('icon-mdi-heart-outline').addClass('icon-mdi-heart text-danger');
            } else {
                $icon.removeClass('icon-mdi-heart text-danger').addClass('icon-mdi-heart-outline');
            }
            $button.attr('title', isAdding ? 'Remove from favorites' : 'Add to favorites');
            toastr.success(isAdding ? 'Product added to favorites' : 'Product removed from favorites');
        })
        .fail(function(xhr) {
            toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Favorite action failed');
        });
        });


    </script>
@endpush
