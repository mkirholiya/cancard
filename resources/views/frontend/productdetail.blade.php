@extends('layouts.frontend')
@section('title', $productdetails->metatitle != '' ? $productdetails->metatitle : $productdetails->productname)

@section('metakeywords', $productdetails->metakeywords ?? '')

@section('sourcelink')
    @if ($productdetails->sourcelink != '')
        {{ $productdetails->sourcelink }}
    @endif
@stop

@section('description', $productdetails->metadescription ?? '')

@section('banner_image', Storage::disk()->url('uploads/product/' . $productdetails->productimage))

@section('content')
    @php
        $gallerySlideCount = 0;
        if ($productgallery->isEmpty()) {
            $gallerySlideCount = 1;
        } else {
            foreach ($productgallery as $productimg) {
                if (Storage::disk()->exists('/uploads/product/' . $productimg->imagename) && $productimg->imagename != null) {
                    $gallerySlideCount++;
                }
            }
            if ($gallerySlideCount === 0) {
                $gallerySlideCount = 1;
            }
        }
        $showGalleryThumbnails = $gallerySlideCount > 1;
        $isOOS = $productdetails->isOutOfStock();
        $isLowStock = $productdetails->isStockTracked()
            && ! $isOOS
            && (int) $productdetails->stock_quantity > 0
            && (int) $productdetails->stock_quantity <= 5;
        $maxQty = null;
        if ($productdetails->isStockTracked() && ! $productdetails->allowsBackorders()) {
            $maxQty = max(0, (int) $productdetails->stock_quantity);
        }
        $cartQtyCap = 100000;
        $qtyInputMax = $cartQtyCap;
        if (! $isOOS && $maxQty !== null && $maxQty >= 1) {
            $qtyInputMax = min($cartQtyCap, $maxQty);
        }
        $accessoryGalleryPriority = $accessoryGalleryPriority ?? [];
        $productGalleryAccessoryMeta = $productGalleryAccessoryMeta ?? [];
        $productHasAccessoryGroups = ($accessoryGroups ?? collect())->count() > 0;
        $backorderStockNote = $productdetails->isStockTracked()
            && (int) $productdetails->stock_quantity === 0
            && $productdetails->allowsBackorders();
        $backorderStockMessage = $backorderStockNote
            ? \App\Services\ShopFulfillmentMessages::backorderDeliveryOrNull()
            : null;
    @endphp
    <div class="container pt-3 pb-5">
        <div class="myprocancard mainheader">
            <div class="ps-page--product ps-page--product1">
                <div class="container">
                    <div class="ps-page__content">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <div class="product-detail-breadcrumb mb-3">
                                    @include('frontend.body.breadcrumbs')
                                </div>
                                <div class="ps-product--detail bg-white rounded product-detail-has-sticky-gallery {{ $productHasAccessoryGroups ? 'product-detail--has-accessories' : '' }}">
                                    <div class="row product-detail-main-row">
                                        <div class="col-12 col-xl-4 product-detail-gallery-col">
                                            <div class="product-detail-gallery-sticky px-xl-3">
                                            <div class="ps-product--gallery product-feature-gallery {{ $productHasAccessoryGroups ? 'product-feature-gallery--accessory-locked' : '' }} position-relative">
                                                <?php
                                                if ($productdetails->productimagealttext != '') {
                                                    $imgtitle = $productdetails->productimagealttext;
                                                } elseif ($productdetails->metatitle != '') {
                                                    $imgtitle = $productdetails->metatitle;
                                                } else {
                                                    $imgtitle = $productdetails->productname;
                                                }
                                                ?>

                                                <!-- Main Slider with Magnify Feature -->
                                                <div class="product-slider magnify-container {{ $productHasAccessoryGroups ? 'product-slider--accessory-locked' : '' }}">
                                                    @if ($productgallery->isEmpty())
                                                        <?php $exists = Storage::disk()->exists('/uploads/product/' . $productdetails->productimage); ?>
                                                        @if ($exists && $productdetails->productimage != null)
                                                            <div class="slide">
                                                                <div class="magnify-wrapper">
                                                                    <img class="img-fluid magnify-image"
                                                                        src="{{ Storage::disk()->url('uploads/product/' . $productdetails->productimage) }}"
                                                                        data-magnify-src="{{ Storage::disk()->url('uploads/product/' . $productdetails->productimage) }}"
                                                                        alt="{{ $imgtitle }}" />
                                                                    <div class="magnify-lens"></div>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <div class="slide">
                                                                <div class="magnify-wrapper">
                                                                    <img class="img-fluid magnify-image"
                                                                        src="{{ asset('assets/images/product-default.jpg') }}"
                                                                        data-magnify-src="{{ asset('assets/images/product-default.jpg') }}"
                                                                        alt="{{ $imgtitle }}">
                                                                    <div class="magnify-lens"></div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @else
                                                        @foreach ($productgallery as $productimg)
                                                            <?php $exists = Storage::disk()->exists('/uploads/product/' . $productimg->imagename); ?>
                                                            @if ($exists && $productimg->imagename != null)
                                                                <div class="slide" data-product-gallery-id="{{ $productimg->id }}">
                                                                    <div class="magnify-wrapper">
                                                                        <img class="img-fluid magnify-image"
                                                                            src="{{ Storage::disk()->url('uploads/product/' . $productimg->imagename) }}"
                                                                            data-magnify-src="{{ Storage::disk()->url('uploads/product/' . $productimg->imagename) }}"
                                                                            alt="{{ $imgtitle }}" />
                                                                        <div class="magnify-lens"></div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                </div>

                                                <!-- Magnified Result Display -->
                                                <div class="magnify-result"></div>

                                                @if ($showGalleryThumbnails && !$productHasAccessoryGroups)
                                                <!-- Thumbnail Slider -->
                                                <div id="product-gallery-thumbnails" class="d-flex justify-content-center flex-wrap p-3 product-gallery-thumbnails">
                                                    @if ($productgallery->isEmpty())
                                                        <?php $exists = Storage::disk()->exists('/uploads/product/' . $productdetails->productimage); ?>
                                                        @if ($exists && $productdetails->productimage != null)
                                                            <div class="p-2 cursor-pointer thumbnail-item">
                                                                <img class="img-fluid"
                                                                    src="{{ Storage::disk()->url('uploads/product/' . $productdetails->productimage) }}"
                                                                    alt="{{ $imgtitle }}" />
                                                            </div>
                                                        @else
                                                            <div class="p-2 cursor-pointer thumbnail-item">
                                                                <img class="img-fluid"
                                                                    src="{{ asset('assets/images/product-default.jpg') }}"
                                                                    alt="{{ $imgtitle }}">
                                                            </div>
                                                        @endif
                                                    @else
                                                        @foreach ($productgallery as $productimg)
                                                            <?php $exists = Storage::disk()->exists('/uploads/product/' . $productimg->imagename); ?>
                                                            @if ($exists && $productimg->imagename != null)
                                                                <div class="p-2 cursor-pointer thumbnail-item">
                                                                    <img class="img-fluid"
                                                                        src="{{ Storage::disk()->url('uploads/product/' . $productimg->imagename) }}"
                                                                        alt="{{ $imgtitle }}" />
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                </div>
                                                @endif
                                                @if ($productHasAccessoryGroups)
                                                <div class="ps-product__meta p-2 text-center d-none d-xl-block" style="position: absolute; bottom: 0; left: 0; right: 0; z-index: 10; background: rgba(255,255,255,0.85);">
                                                    @auth
                                                        @if (!$productdetails->hideprice)
                                                            <span class="text-muted small d-block mb-1">Estimated price</span>
                                                            @if ($productdetails->discountprice != '')
                                                                <span class="ps-product__price sale text-primary h4 font-weight-bold product-discount-price-dynamic" translate="no" data-price="{{ $productdetails->discountprice }}">
                                                                    {{ formatAmount($productdetails->discountprice) }}
                                                                </span>
                                                                <span class="ps-product__del text-decoration-line-through text-secondary small ml-2 product-price-dynamic" translate="no" data-price="{{ $productdetails->price }}">
                                                                    {{ formatAmount($productdetails->price) }}
                                                                </span>
                                                            @else
                                                                <span class="ps-product__price sale text-primary h4 font-weight-bold product-price-dynamic" data-base-price="{{ $productdetails->price }}" translate="no" data-price="{{ $productdetails->price }}">
                                                                    {{ formatAmount($productdetails->price) }}
                                                                </span>
                                                            @endif
                                                        @endif
                                                    @endauth

                                                    @guest
                                                        @if (!$productdetails->hideprice)
                                                            <span class="text-muted small d-block mb-1">Estimated price</span>
                                                            @if ($productdetails->discountprice != '')
                                                                <span class="ps-product__price sale text-primary h4 font-weight-bold product-discount-price-dynamic" translate="no" data-price="{{ $productdetails->discountprice }}">
                                                                    {{ formatAmount($productdetails->discountprice) }}
                                                                </span>
                                                                <span class="ps-product__del text-decoration-line-through text-secondary small ml-2 product-price-dynamic" translate="no" data-price="{{ $productdetails->price }}">
                                                                    {{ formatAmount($productdetails->price) }}
                                                                </span>
                                                            @else
                                                                <span class="ps-product__price sale text-primary h4 font-weight-bold product-price-dynamic" data-base-price="{{ $productdetails->price }}" translate="no" data-price="{{ $productdetails->price }}">
                                                                    {{ formatAmount($productdetails->price) }}
                                                                </span>
                                                            @endif
                                                        @endif
                                                    @endguest
                                                </div>
                                                @endif
                                            </div>

                                            </div>
                                        </div>
                                        <div class="col-12 col-xl-8">
                                            <div class="row align-items-start">
                                                <div class="col-12 col-lg-12 pr-lg-3">
                                                    <div class="ps-product__info">
                                                <h1 class="h2 font-weight-bold p-0 text-primary mb-2">{{ $productdetails->productname }}</h1>

                                                <div class="show_rating mb-3" role="button" tabindex="0" aria-label="View ratings and reviews" style="font-size: 24px !important;">
                                                    @if (empty($product_rating))
                                                        {{-- <i class="icon-mdi-star-outline text-secondary"></i> ... --}}
                                                    @else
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
                                                @if($product_rating)
                                                    <p>
                                                        {{ number_format((float)$product_rating, 1, '.', '') }} rating <b>{{ count($user_reviews) }} review{{ count($user_reviews) == 1 ? '' : 's' }}</b>
                                                    </p>
                                                @endif

                                                <div class="ps-product__desc mb-3">
                                                    {!! $productdetails->shortdescription !!}
                                                </div>

                                                <div class="ps-product__meta my-4 p-2 rounded d-block {{ $productHasAccessoryGroups ? 'd-xl-none' : '' }}">
                                                    @if (!$productoptions->isEmpty())
                                                        @php
                                                            $productdetails->price;
                                                            $productdetails->discountprice;
                                                        @endphp
                                                    @endif
                                                    @auth

                                                        @if (!$productdetails->hideprice)
                                                            <span class="text-muted small d-block mb-1">Estimated price</span>
                                                            @if ($productdetails->discountprice != '')
                                                                <span class="ps-product__price sale text-primary h3 product-discount-price-dynamic" translate="no" data-price="{{ $productdetails->discountprice }}">
                                                                    {{ formatAmount($productdetails->discountprice) }}
                                                                </span>
                                                                <span class="ps-product__del text-decoration-line-through h4 text-secondary product-price-dynamic" translate="no" data-price="{{ $productdetails->price }}">
                                                                    {{ formatAmount($productdetails->price) }}
                                                                </span>
                                                            @else
                                                                <span class="ps-product__price sale h4 product-price-dynamic" data-base-price="{{ $productdetails->price }}" translate="no" data-price="{{ $productdetails->price }}">
                                                                    {{ formatAmount($productdetails->price) }}
                                                                </span>
                                                            @endif
                                                        @else
                                                            <div class="hidepricenotice">Please contact us for price</div>
                                                        @endif
                                                    @endauth
                                                    @guest
                                                        @if (!$productdetails->hideprice)
                                                            <span class="text-muted small d-block mb-1">Estimated price</span>
                                                            @if (!empty($productdetails->price))
                                                                @php
                                                                    $displayPrice = !empty($productdetails->price) ? $productdetails->price : $productdetails->discountprice;
                                                                @endphp
                                                                <span class="ps-product__price sale text-primary h3 product-price-dynamic" translate="no" data-price="{{ $displayPrice }}">
                                                                    {{ formatAmount($displayPrice) }}
                                                                </span>
                                                            @else
                                                                <span class="ps-product__price sale text-primary h3 product-discount-price-dynamic" translate="no" data-price="{{ $productdetails->discountprice }}">
                                                                    {{ formatAmount($productdetails->discountprice) }}
                                                                </span>
                                                            @endif
                                                        @else
                                                            <div class="hidepricenotice">Please contact us for price</div>
                                                        @endif
                                                    @endguest
                                                </div>

                                                <div class="ps-product__variations mt-4">
                                                    @php
                                                        $cfgBaseSale = ($productdetails->discountprice != '' && $productdetails->discountprice !== null)
                                                            ? (float) $productdetails->discountprice
                                                            : (float) $productdetails->price;
                                                        $cfgBaseOrig = (float) $productdetails->price;
                                                    @endphp
                                                    <form method="post" id="productaddtocart" class="needs-validation"
                                                        novalidate
                                                        data-stock-tracked="{{ $productdetails->isStockTracked() ? '1' : '0' }}"
                                                        data-qty-cap="{{ $cartQtyCap }}"
                                                        data-max-qty="{{ $maxQty !== null ? $maxQty : '' }}"
                                                        data-config-base-sale="{{ $cfgBaseSale }}"
                                                        data-config-base-original="{{ $cfgBaseOrig }}">
                                                        @csrf
                                                        <input type="hidden" name="pid" id="pid"
                                                            value="{{ $productdetails->id }}">
                                                        @if (!$productoptions->isEmpty())
                                                            <div class="form-group mb-4">
                                                                <label class="font-weight-bold text-dark mb-2 d-block" for="productoptionid">Product option</label>
                                                                <select required="" name="optionid" id="productoptionid" class="form-control"
                                                                    onchange="productoptionprice(); if (typeof window.refreshProductConfigurationEstimate === 'function') { window.refreshProductConfigurationEstimate(); }">
                                                                    @foreach ($productoptions as $productoption)
                                                                        @php
                                                                            $isselected = '';
                                                                        @endphp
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

                                                        @php $accessoryGroups = $accessoryGroups ?? collect(); @endphp
                                                        @if ($accessoryGroups->count() > 0)
                                                            <div class="product-accessory-panel card border-0 shadow-sm mb-3 overflow-hidden">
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

                                                        <div class="form-group row align-items-center mb-4">
                                                            <label for="qty"
                                                                class="col-md-1 col-form-label font-weight-bold">Qty</label>
                                                            <div class="col-md-3">
                                                                <input class="form-control form-control" type="number"
                                                                    name="qty" id="qty" value="1"
                                                                    min="1"
                                                                    max="{{ $qtyInputMax }}"
                                                                    step="1"
                                                                    inputmode="numeric"
                                                                    required>
                                                                <div class="invalid-feedback">
                                                                    Please enter a valid quantity.
                                                                </div>
                                                            </div>
                                                        </div>

                                                        @if ($isLowStock)
                                                            <p class="small text-muted mb-2 product-stock-note" role="status">
                                                                <i class="icon-mdi-information-outline mr-1 text-secondary" aria-hidden="true"></i>
                                                                Low inventory: only {{ (int) $productdetails->stock_quantity }} left in stock.
                                                            </p>
                                                        @elseif ($backorderStockMessage !== null)
                                                            <p class="small text-muted mb-2 product-stock-note" role="status">
                                                                <i class="icon-mdi-information-outline mr-1 text-info" aria-hidden="true"></i>
                                                                {{ $backorderStockMessage }}
                                                            </p>
                                                        @endif

                                                        @php
                                                            $unitPackLabel = $productdetails->unitPackagingLabel();
                                                        @endphp
                                                        @include('frontend.partials.product-volume-offers', [
                                                            'productdetails' => $productdetails,
                                                        ])
                                                        @if ($unitPackLabel)
                                                            <p class="small text-muted mb-2 product-unit-pack-label" role="note">{{ $unitPackLabel }}</p>
                                                        @endif
                                                        <div class="detailactionbtn d-flex flex-wrap align-items-center gap-2">
                                                            @auth
                                                                @if (!$productdetails->hideprice)
                                                                    @if ($isOOS)
                                                                        <button type="button" class="btn btn-secondary rounded-pill px-3 mr-2" disabled>
                                                                            <i class="icon-mdi-shopping-outline me-1" aria-hidden="true"></i> Out of Stock
                                                                        </button>
                                                                    @else
                                                                        <button type="button" class="btn btn-primary rounded-pill px-3 mr-2"
                                                                            onclick="addToCart({{ $productdetails->id }}, $('#qty').val() || 1)">
                                                                            <i class="icon-mdi-shopping-outline me-1" aria-hidden="true"></i> Add to Cart
                                                                        </button>
                                                                    @endif
                                                                @endif
                                                            @endauth
                                                            @guest
                                                                @if (!$productdetails->hideprice)
                                                                    @if ($isOOS)
                                                                        <button type="button" class="btn btn-secondary rounded-pill px-3 mr-2" disabled>
                                                                            <i class="icon-mdi-shopping-outline me-1" aria-hidden="true"></i> Out of Stock
                                                                        </button>
                                                                    @else
                                                                        <button type="button" class="btn btn-primary rounded-pill px-3 mr-2"
                                                                            onclick="addToCart({{ $productdetails->id }}, $('#qty').val() || 1)">
                                                                            <i class="icon-mdi-shopping-outline me-1" aria-hidden="true"></i> Add to Cart
                                                                        </button>
                                                                    @endif
                                                                @endif
                                                            @endguest

                                                            <button type="button" class="btn btn-primary rounded-pill px-3"
                                                                onclick="addToQuote()">
                                                                <i class="icon-mdi-comment-question-outline me-1" aria-hidden="true"></i> Get a Quote
                                                            </button>
                                                            <button type="button"
                                                                class="btn btn-outline-secondary toggle-favorite ml-2 rounded-pill"
                                                                data-product="{{ $productdetails->id }}"
                                                                title="{{ auth()->check() ? ($productdetails->favorite ? 'Remove from favorites' : 'Add to favorites') : 'Add to favorites' }}"
                                                                aria-label="{{ auth()->check() ? ($productdetails->favorite ? 'Remove from favorites' : 'Add to favorites') : 'Add to favorites' }}">
                                                                <i class="favorite-icon mdi small {{ auth()->check() && $productdetails->favorite ? 'icon-mdi-heart text-danger' : 'icon-mdi-heart-outline' }}" aria-hidden="true"></i>
                                                            </button>
                                                        </div>

                                                        @if ($productdetails->englishbrochure != '' || $productdetails->frenchbrochure != '')
                                                            <div class="download-btn-block mt-4 d-flex gap-2">
                                                                @php
                                                                    $leadCapture = getSetting('brochure_lead_capture', null, '1') == '1';
                                                                @endphp

                                                                <?php $exists = Storage::disk()->exists('/uploads/product/brochure/en/' . $productdetails->englishbrochure); ?>
                                                                @if ($exists && $productdetails->englishbrochure != null)
                                                                    @if($leadCapture)
                                                                        <button type="button" class="btn btn-primary rounded-pill px-3 btn-request-brochure" data-product-id="{{ $productdetails->id }}" data-lang="en">
                                                                            <i class="icon-mdi-file-pdf-box me-2" aria-hidden="true"></i> English Brochure
                                                                        </button>
                                                                    @else
                                                                        <a href="{{ Storage::disk()->url('uploads/product/brochure/en/' . $productdetails->englishbrochure) }}" target="_blank" class="btn btn-primary rounded-pill px-3">
                                                                            <i class="icon-mdi-file-pdf-box me-2" aria-hidden="true"></i> English Brochure
                                                                        </a>
                                                                    @endif
                                                                @endif

                                                                <?php $exists = Storage::disk()->exists('/uploads/product/brochure/fr/' . $productdetails->frenchbrochure); ?>
                                                                @if ($exists && $productdetails->frenchbrochure != null)
                                                                    @if($leadCapture)
                                                                        <button type="button" class="btn btn-primary rounded-pill px-3 btn-request-brochure" data-product-id="{{ $productdetails->id }}" data-lang="fr">
                                                                            <i class="icon-mdi-file-pdf-box me-1" aria-hidden="true"></i> French Brochure
                                                                        </button>
                                                                    @else
                                                                        <a href="{{ Storage::disk()->url('uploads/product/brochure/fr/' . $productdetails->frenchbrochure) }}" target="_blank" class="btn btn-primary rounded-pill px-3">
                                                                            <i class="icon-mdi-file-pdf-box me-1" aria-hidden="true"></i> French Brochure
                                                                        </a>
                                                                    @endif
                                                                @endif
                                                            </div>
                                                        @endif

                                                    </form>
                                                </div>

                                            </div>
                                            @if ($productdetails->applications != null || $productdetails->productsku != null)
                                            <div class="ps-product__type mt-4 pt-3 border-top">
                                                <ul class="ps-product__list list-unstyled mb-0">
                                                    @if ($productdetails->applications != null)
                                                        <li> <span class="ps-list__title">Tags: </span>

                                                            @foreach ($applications as $application)
                                                                @php
                                                                    $isselected = '';
                                                                @endphp
                                                                @foreach (explode(',', $productdetails->applications) as $info)
                                                                    @if ($info == $application->id)
                                                                        <a class="ps-list__text"
                                                                            href="#">{{ $application->applicationname }}</a>
                                                                    @endif
                                                                @endforeach
                                                            @endforeach
                                                        </li>
                                                    @endif
                                                    @if ($productdetails->productsku != null)
                                                        <li> <span class="ps-list__title">SKU: </span><a
                                                                class="ps-list__text"
                                                                href="#">{{ $productdetails->productsku }}</a>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                            @endif
                                            <div class="ps-product__social mt-4 pt-3 border-top">
                                                @php
                                                    $site_url = route('productdetail', $productdetails->slug);
                                                    $site_title = 'Cancard';
                                                    $sharemetadescription = urlencode($productdetails->metadescription);
                                                @endphp
                                                <h6 class="mb-2 text-muted">Share this product</h6>
                                                <ul class="ps-social ps-social--color list-unstyled d-flex align-items-center flex-wrap mb-0" style="gap: 0.5rem;">
                                                    <li>
                                                        <a class="product-detail-share-link facebook"
                                                            href="http://www.facebook.com/sharer.php?u=<?= $site_url ?>"
                                                            target="_blank" title="Facebook" aria-label="Share on Facebook">
                                                            <i class="icon-mdi-facebook" aria-hidden="true"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="product-detail-share-link linkedin"
                                                            href="http://www.linkedin.com/shareArticle?mini=true&amp;url=<?= $site_url ?>"
                                                            target="_blank" title="LinkedIn" aria-label="Share on LinkedIn">
                                                            <i class="icon-mdi-linkedin" aria-hidden="true"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="product-detail-share-link twitter"
                                                            href="https://twitter.com/share?url=<?= $site_url ?>&amp;text=<?= $sharemetadescription ?>;hashtags=Cancard"
                                                            title="X (Twitter)" aria-label="Share on X">
                                                            <i class="icon-mdi-twitter" aria-hidden="true"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="product-detail-share-link envelope"
                                                            href="mailto:?Subject=<?= $site_title ?>&amp;Body=I%20saw%20this%20and%20thought%20of%20you!%20 <?= $site_url ?>"
                                                            title="Email" aria-label="Share by email">
                                                            <i class="icon-mdi-email-outline" aria-hidden="true"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 ps-product__content mt-5">
                                        <ul class="nav nav-tabs nav-fill border-bottom-0" id="productContentTabs"
                                            role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link active mr-2" id="description-tab"
                                                    data-toggle="tab" href="#description-content" role="tab"
                                                    aria-controls="description-content" aria-selected="true">
                                                    <i class="icon-mdi-format-align-left me-2" aria-hidden="true"></i> Description
                                                </a>
                                            </li>

                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link" id="review-tab" data-toggle="tab"
                                                    href="#review-content" role="tab" aria-controls="review-content"
                                                    aria-selected="false">
                                                    <i class="icon-mdi-star-outline me-2" aria-hidden="true"></i> Ratings & Reviews
                                                </a>
                                            </li>
                                        </ul>
                                        <div class="tab-content pt-3 rounded" id="productContent">
                                            <div class="tab-pane fade show active" id="description-content"
                                                role="tabpanel" aria-labelledby="description-tab">
                                                <div class="ps-document card p-4">
                                                    <div class="row row-reverse">
                                                        <div class="col-md-12">
                                                            <div class="table-responsive">
                                                                @if ($productdetails->longdescription != '')
                                                                    {!! $productdetails->longdescription !!}
                                                                @else
                                                                    <p class="text-muted small mb-0"><i class="icon-mdi-information-outline mr-1" aria-hidden="true"></i>This product has no description yet.</p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="review-content" role="tabpanel"
                                                aria-labelledby="review-tab">
                                                <div class="ps-document card p-4">
                                                    <!-- <div class="row row-reverse"> -->
                                                    @if (!empty($user_reviews) && count($user_reviews) > 0)
                                                        @foreach ($user_reviews as $review)
                                                            <div class="border-bottom mb-4 pb-3">
                                                                <div><b>{{ ucwords($review->name . $review->lname) }}</b>
                                                                </div>
                                                                @for ($i = 1; $i <= 5; $i++)
                                                                    @if ($review->star_rating >= $i)
                                                                        <i class="icon-mdi-star text-warning" style="font-size: 20px;" aria-hidden="true"></i>
                                                                    @else
                                                                        <i class="icon-mdi-star-outline text-secondary" style="font-size: 20px;" aria-hidden="true"></i>
                                                                    @endif
                                                                @endfor
                                                                <div class="text-muted">{{ $review->comments }}</div>
                                                                <div class="text-right">On
                                                                    {{ formatDate($review->created_at) }}
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <p class="text-muted small mb-0"><i class="icon-mdi-information-outline mr-1" aria-hidden="true"></i>This product has no reviews yet.</p>
                                                    @endif

                                                    <!-- </div> -->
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
                @php
                    $rplists = explode(',', $productdetails->rplist);

                @endphp
                @if ($productdetails->rplist != '')
                    <section class="relatedproductsection mt-5">
                        <div class="container">
                            <h2 class="mb-0 lh-1 text-center">Related Products</h2>
                            <div class="text-center mb-4">
                                <img class="mb-2" width="800" height="1" src="{{ asset('assets/images/line.png') }}" alt="Explore Categories" style="width: 80px; height: 4px;">
                            </div>
                            <div class="related-products-slider">
                                @foreach ($relatedproducts as $relatedproduct)
                                    <div class="px-2">
                                        <div class="card h-100 shadow-sm">
                                            <div class="ps-blog__thumbnail">
                                                <a href="{{ route('productdetail', $relatedproduct->slug) }}">
                                                    <?php $exists = Storage::disk()->exists('/uploads/product-thumbnail/' . $relatedproduct->productimage); ?>
                                                    <?php
                                                    if ($relatedproduct->productimagealttext != '') {
                                                        $imgtitle = $relatedproduct->productimagealttext;
                                                    } elseif ($relatedproduct->metatitle != '') {
                                                        $imgtitle = $relatedproduct->metatitle;
                                                    } else {
                                                        $imgtitle = $relatedproduct->productname;
                                                    }
                                                    ?>
                                                    @if ($exists && $relatedproduct->productimage != null)
                                                        <img class="img-fluid"
                                                            src="{{ Storage::disk()->url('uploads/product-thumbnail/' . $relatedproduct->productimage) }}"
                                                            alt="{{ $imgtitle }}" width="300" height="300" />
                                                    @else
                                                        <img class="img-fluid"
                                                            src="{{ Storage::disk()->url('uploads/product/' . $relatedproduct->productimage) }}"
                                                            alt="{{ $imgtitle }}" width="300" height="300" />
                                                    @endif
                                                </a>
                                            </div>
                                            <div class="card-body text-center">
                                                <h5 class="card-title h6">{{ $relatedproduct->productname }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </section>
                @endif
            </div>
        </div>
    </div>
    @include('frontend.partials.brochure_modal')
@endsection
@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
    @php
        $productDetailGalleryIdToSlideIndex = [];
        $__pdSlide = 0;
        if (isset($productgallery) && $productgallery->isNotEmpty()) {
            foreach ($productgallery as $productimg) {
                if (\Illuminate\Support\Facades\Storage::disk()->exists('/uploads/product/' . $productimg->imagename) && $productimg->imagename != null) {
                    $productDetailGalleryIdToSlideIndex[(string) $productimg->id] = $__pdSlide;
                    $__pdSlide++;
                }
            }
        }
    @endphp
    <script>
        window.productDetailGalleryIdToSlideIndex = @json($productDetailGalleryIdToSlideIndex);
        window.accessoryGalleryPriority = @json($accessoryGalleryPriority ?? []);
        window.productGalleryAccessoryMeta = @json($productGalleryAccessoryMeta ?? []);
        window.productDetailGalleryUsesSlick = false;



        function accessoryGalleryNormKey(s) {
            return String(s || '').trim().toLowerCase();
        }
        function accessoryGalleryNormMap(obj) {
            const out = {};
            if (!obj || typeof obj !== 'object') {
                return out;
            }
            Object.keys(obj).forEach(function (k) {
                const nk = accessoryGalleryNormKey(k);
                if (nk) {
                    out[nk] = accessoryGalleryNormKey(obj[k]);
                }
            });
            return out;
        }
        function accessoryGallerySelectionMap($form) {
            const map = {};
            if (!$form || !$form.length) {
                return map;
            }
            $form.find('.product-accessory-pill-rail').each(function () {
                const g = $(this).attr('data-group-name');
                const $pill = $(this).find('.product-accessory-pill--active');
                const item = $pill.attr('data-item-name');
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
            for (let i = 0; i < meta.length; i++) {
                const t = meta[i].tags;
                if (t && typeof t === 'object' && Object.keys(t).length > 0) {
                    return true;
                }
            }
            return false;
        }
        function accessoryGalleryResolveTagsPriority($form) {
            const meta = window.productGalleryAccessoryMeta || [];
            if (!meta.length || !accessoryGalleryMetaHasTags(meta)) {
                return null;
            }
            const selected = accessoryGalleryNormMap(accessoryGallerySelectionMap($form));
            if (Object.keys(selected).length === 0) {
                return null;
            }

            // Match when every tag *defined on the slide* equals the shopper's pick for that group.
            // (Admin "Any" omits a group from JSON — do not require Monitor when the slide only tags Battery.)
            let best = null;
            let bestScore = -1;
            for (let i = 0; i < meta.length; i++) {
                const entry = meta[i];
                const tags = accessoryGalleryNormMap(entry.tags || {});
                const tagKeys = Object.keys(tags);
                if (tagKeys.length === 0) {
                    continue;
                }
                let allMatch = true;
                for (let j = 0; j < tagKeys.length; j++) {
                    const k = tagKeys[j];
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

        const ProductDetailPage = {
            init() {
                this.initGallery();
                this.initQtyStockCap();
                this.initAccessoriesJson();
                this.initAccessoryPillSliders();
                this.initAccessoryPillImageLightbox();
                if (typeof window.refreshProductConfigurationEstimate === 'function') {
                    window.refreshProductConfigurationEstimate();
                }
            },
            mfpReady() {
                return typeof window.jQuery !== 'undefined'
                    && $.magnificPopup
                    && typeof $.magnificPopup.open === 'function';
            },
            initAccessoryPillImageLightbox() {
                if (!this.mfpReady()) {
                    return;
                }
                $(document).off('click.accAccessoryMfp', '.product-accessory-pill__img').on('click.accAccessoryMfp', '.product-accessory-pill__img', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (typeof e.stopImmediatePropagation === 'function') {
                        e.stopImmediatePropagation();
                    }
                    const $img = $(this);
                    const $rail = $img.closest('.product-accessory-pill-rail');
                    const items = [];
                    let $accImgs = $rail.find('.slick-slide:not(.slick-cloned) .product-accessory-pill__img');
                    if (!$accImgs.length) {
                        $accImgs = $rail.find('.product-accessory-pill__img');
                    }
                    $accImgs.each(function () {
                        const $i = $(this);
                        const src = $i.attr('src');
                        if (src) {
                            items.push({ src: src, title: $i.attr('alt') || '' });
                        }
                    });
                    if (!items.length) {
                        return;
                    }
                    const clickSrc = $img.attr('src');
                    let index = 0;
                    for (let i = 0; i < items.length; i++) {
                        if (items[i].src === clickSrc) {
                            index = i;
                            break;
                        }
                    }
                    $.magnificPopup.open({
                        items: items,
                        type: 'image',
                        gallery: { enabled: items.length > 1 },
                        index: index,
                        mainClass: 'mfp-img-mobile',
                        image: {
                            tError: '<a href="%url%">The image</a> could not be loaded.',
                        },
                    });
                });
            },
            initAccessoryPillSliders() {
                if (typeof $.fn.slick !== 'function') {
                    return;
                }
                const adjustAccessoryPillArrows = ($slider) => {
                    if (!$slider || !$slider.length || !$slider.hasClass('slick-initialized')) {
                        return;
                    }
                    const $list = $slider.find('.slick-list');
                    const $track = $slider.find('.slick-track');
                    if (!$list.length || !$track.length) {
                        return;
                    }

                    const listW = Math.floor($list.width());
                    const trackW = Math.floor($track.width());

                    // Only show arrows if the track is wider than the container
                    // Added a bit more buffer and an explicit check for item count
                    const needsArrows = (trackW > listW + 8) && ($slider.find('.product-accessory-pill-slide').length > 2);

                    if (needsArrows) {
                        $slider.removeClass('product-accessory-pill-slider--no-arrows');
                    } else {
                        $slider.addClass('product-accessory-pill-slider--no-arrows');
                    }
                };
                if (!window.__cancardAccPillNavResizeBound) {
                    window.__cancardAccPillNavResizeBound = true;
                    let pillResizeTimer;
                    $(window).on('resize orientationchange', function () {
                        clearTimeout(pillResizeTimer);
                        pillResizeTimer = setTimeout(function () {
                            $('.js-product-accessory-slider.slick-initialized').each(function () {
                                adjustAccessoryPillArrows($(this));
                            });
                        }, 150);
                    });
                }
                $('.js-product-accessory-slider').each(function () {
                    const $el = $(this);
                    if ($el.hasClass('slick-initialized')) {
                        return;
                    }
                    const $slides = $el.children('.product-accessory-pill-slide');
                    const n = $slides.length;
                    if (n < 1) {
                        return;
                    }

                    // For 2 or fewer items, check if they already fit. If so, don't initialize slick to keep it clean.
                    if (n <= 2) {
                        let totalWidth = 0;
                        $slides.each(function() { totalWidth += $(this).outerWidth(true); });
                        if (totalWidth > 0 && totalWidth <= $el.width() + 10) {
                            $el.addClass('product-accessory-pill-slider--no-arrows');
                            return;
                        }
                    }

                    $el.on('init reInit breakpoint setPosition', function () {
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
                    setTimeout(function () {
                        adjustAccessoryPillArrows($el);
                    }, 0);
                });
            },
            initAccessoriesJson() {
                const ensureDefaultAccessoryRadios = ($form) => {
                    if (!$form || !$form.length) {
                        return;
                    }
                    $form.find('.product-accessory-pill-rail').each(function () {
                        const $rail = $(this);
                        const $group = $rail.closest('.product-accessory-group');
                        const $clearBtn = $group.find('.js-clear-accessory-group');

                        let isDifferent = false;
                        $rail.find('.product-accessory-radio').each(function() {
                            const isChecked = $(this).prop('checked');
                            const isDefault = $(this).attr('data-is-default') === '1';
                            const $pill = $(this).closest('.product-accessory-pill');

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
                };
                const sync = () => {
                    if (!$('#accessories_json').length) {
                        return;
                    }
                    const sel = [];
                    const $form = $('#accessories_json').closest('form');
                    $form.find('.product-accessory-pill-rail').each(function () {
                        const gid = $(this).data('group-id');
                        $(this).find('.product-accessory-pill--active').each(function () {
                            const iid = $(this).data('item-id');
                            if (gid && iid) {
                                sel.push({ group_id: parseInt(gid, 10), item_id: parseInt(iid, 10) });
                            }
                        });
                    });
                    $('#accessories_json').val(JSON.stringify(sel));
                };
                const goGallery = ($pill) => {
                    if (!$pill || !$pill.length || !$pill.closest('.ps-page--product1').length) {
                        return;
                    }
                    const meta = window.productGalleryAccessoryMeta || [];
                    const tagMode = accessoryGalleryMetaHasTags(meta);
                    const map = window.productDetailGalleryIdToSlideIndex || {};
                    const $form = $('#accessories_json').closest('form');
                    let pgId = '';
                    let imgSrc = '';
                    let imgZoom = '';
                    const tagHit = accessoryGalleryResolveTagsPriority($form);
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
                    const $slider = $('.product-feature-gallery .product-slider');
                    if (!$slider.length) {
                        return;
                    }
                    if (pgId && Object.prototype.hasOwnProperty.call(map, String(pgId)) && $slider.hasClass('slick-initialized')) {
                        const slideIndex = map[String(pgId)];
                        $slider.slick('slickGoTo', slideIndex);

                        // Update thumbnail focus even when thumbnails are hidden
                        const $thumbs = $('#product-gallery-thumbnails');
                        if ($thumbs.length && $thumbs.find('.thumbnail-item').length > 0) {
                            $thumbs.find('.thumbnail-item').removeClass('active-thumb');
                            $thumbs.find('.thumbnail-item').eq(slideIndex).addClass('active-thumb');
                        }
                        return;
                    }
                    if (tagMode) {
                        return;
                    }
                    if ($slider.hasClass('slick-initialized')) {
                        $slider.slick('slickGoTo', 0);
                        return;
                    }
                    if (imgSrc) {
                        let $img = $slider.find('.slick-slide.slick-active .magnify-image');
                        if (!$img.length) {
                            $img = $slider.find('.magnify-image').first();
                        }
                        if ($img.length) {
                            $img.attr('src', imgSrc).attr('data-magnify-src', imgZoom || imgSrc);
                            if (typeof window.refreshProductDetailMagnify === 'function') {
                                window.refreshProductDetailMagnify();
                            }
                        }
                    }
                };
                const updateResetAllVisibility = () => {
                    const $radios = $('#productaddtocart .product-accessory-radio');
                    let isDifferent = false;
                    $radios.each(function() {
                        const isChecked = $(this).prop('checked');
                        const isDefault = $(this).attr('data-is-default') === '1';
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
                };
                $(document).on('change', '#productaddtocart .product-accessory-radio', function () {
                    const $radio = $(this);
                    const $pill = $radio.closest('.product-accessory-pill');
                    const $rail = $pill.closest('.product-accessory-pill-rail');
                    const $group = $pill.closest('.product-accessory-group');

                    const selectionType = $rail.data('selection-type') || 'single';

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

                    let isDifferent = false;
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

                    sync();
                    goGallery($pill);
                    updateResetAllVisibility();
                    if (typeof window.refreshProductConfigurationEstimate === 'function') {
                        window.refreshProductConfigurationEstimate();
                    }
                });

                $(document).on('click', '.js-clear-accessory-group', function(e) {
                    e.preventDefault();
                    const $group = $(this).closest('.product-accessory-group');
                    const $rail = $group.find('.product-accessory-pill-rail');

                    $rail.find('.product-accessory-radio').each(function() {
                        const isDefault = $(this).attr('data-is-default') === '1';
                        $(this).prop('checked', isDefault);
                        const $pill = $(this).closest('.product-accessory-pill');
                        if (isDefault) {
                            $pill.addClass('product-accessory-pill--active');
                        } else {
                            $pill.removeClass('product-accessory-pill--active');
                        }
                    });
                    $(this).hide();

                    sync();
                    const $firstActiveInGroup = $rail.find('.product-accessory-pill--active').first();
                    goGallery($firstActiveInGroup.length ? $firstActiveInGroup : null);
                    updateResetAllVisibility();
                    if (typeof window.refreshProductConfigurationEstimate === 'function') {
                        window.refreshProductConfigurationEstimate();
                    }
                });

                $(document).on('click', '.js-reset-all-accessories', function(e) {
                    e.preventDefault();
                    window.location.reload();
                });
                const $form = $('#accessories_json').closest('form');
                ensureDefaultAccessoryRadios($form);
                sync();
                updateResetAllVisibility();
                const $firstActive = $form.find('.product-accessory-pill--active').first();
                if ($firstActive.length) {
                    goGallery($firstActive);
                }
            },
            initGallery() {
                const $slider = $('.product-slider');
                if (!$slider.length) {
                    return;
                }
                const slideCount = $slider.find('.slide').length;
                const $thumbs = $('#product-gallery-thumbnails');

                // Check if product has accessories
                const hasAccessories = $('.product-accessory-pill').length > 0;

                if (slideCount > 1) {
                    const slickOptions = {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        arrows: true,
                        fade: true,
                        prevArrow: '<button type="button" class="arrow-prev"><i class="icon-mdi-chevron-left" aria-hidden="true"></i></button>',
                        nextArrow: '<button type="button" class="arrow-next"><i class="icon-mdi-chevron-right" aria-hidden="true"></i></button>',
                        responsive: [
                            {
                                breakpoint: 768,
                                settings: {
                                    arrows: true
                                }
                            }
                        ]
                    };

                    // If accessories exist, disable swipe/drag/arrows; gallery advances only via accessory picks
                    if (hasAccessories) {
                        slickOptions.swipe = false;
                        slickOptions.draggable = false;
                        slickOptions.touchMove = false;
                        slickOptions.swipeToSlide = false;
                        slickOptions.arrows = false;
                        slickOptions.accessibility = false;
                        slickOptions.keyboard = false;
                        slickOptions.responsive = [
                            {
                                breakpoint: 768,
                                settings: {
                                    arrows: false,
                                    swipe: false,
                                    draggable: false,
                                    touchMove: false
                                }
                            }
                        ];

                        if ($thumbs.length) {
                            $thumbs.hide();
                        }
                    } else {
                        // Show thumbnails and enable click navigation for products without accessories
                        $thumbs.show();
                        $thumbs.addClass('static-thumbnails');
                        $thumbs.find('.thumbnail-item').on('click', function() {
                            const slideIndex = $(this).index();
                            $slider.slick('slickGoTo', slideIndex);
                        });
                        $thumbs.find('.thumbnail-item').eq(0).addClass('active-thumb');
                        $slider.on('beforeChange', function(event, slick, currentSlide, nextSlide) {
                            $thumbs.find('.thumbnail-item').removeClass('active-thumb');
                            $thumbs.find('.thumbnail-item').eq(nextSlide).addClass('active-thumb');
                        });
                    }

                    $slider.slick(slickOptions);
                    window.productDetailGalleryUsesSlick = true;
                } else {
                    $slider.addClass('product-slider--single');
                    window.productDetailGalleryUsesSlick = false;

                    // Hide thumbnails for single slide products with accessories
                    if (hasAccessories) {
                        $thumbs.hide();
                    } else {
                        $thumbs.show();
                    }
                }
            },
            initQtyStockCap() {
                const $form = $('#productaddtocart');
                if (!$form.length) {
                    return;
                }
                const tracked = String($form.data('stockTracked')) === '1';
                const maxQty = parseInt($form.data('maxQty'), 10);
                const cap = parseInt($form.data('qtyCap'), 10) || 100000;
                const $qty = $('#qty');
                if (!$qty.length) {
                    return;
                }
                $qty.on('change input', function() {
                    if (typeof window.refreshProductConfigurationEstimate === 'function') {
                        window.refreshProductConfigurationEstimate();
                    }
                    const v = parseInt($(this).val(), 10);
                    if (!Number.isFinite(v)) {
                        return;
                    }
                    let limit = cap;
                    if (tracked && Number.isFinite(maxQty) && maxQty >= 1) {
                        limit = Math.min(maxQty, cap);
                    }
                    if (v > limit) {
                        toastr.error(limit === cap && (!tracked || !Number.isFinite(maxQty) || maxQty < 1)
                            ? ('Maximum quantity per line is ' + cap + '.')
                            : ('Maximum available quantity is ' + limit + '.'));
                        $(this).val(limit);
                        if (typeof window.refreshProductConfigurationEstimate === 'function') {
                            window.refreshProductConfigurationEstimate();
                        }
                    }
                });
            }
        };
        $(function() {
            ProductDetailPage.init();
        });
    </script>
    <script>
        $(document).on('click', '.ps-product--detail .toggle-favorite', function () {
            @guest
                return toastr.error('Please login to add this product to your favorites.');
            @endguest

            const $button = $(this);
            const $icon = $button.find('.favorite-icon');
            const productId = $button.data('product');
            const isAdding = $icon.hasClass('icon-mdi-heart-outline');

            const url = (
                isAdding
                    ? '{{ route("favorite.add", "") }}/'
                    : '{{ route("favorite.remove", "") }}/'
            ) + productId;

            $.post(url, { _token: '{{ csrf_token() }}' })
                .done(function (response) {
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
                .fail(function (xhr) {
                    toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Favorite action failed');
                });
        });
    </script>
    <script>
        $(document).ready(function() {
            // Initialize related products slider
            $('.related-products-slider').slick({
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
                responsive: [
                    {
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
        });

        $(document).ready(function() {
            $('.ps-product__info .show_rating').click(function() {
                $('#review-tab').tab('show');
                // scroll to review-tab
                $('html, body').animate({
                    scrollTop: $('#review-tab').offset().top
                }, 1000);
            });
        });

        // Magnify Glass Functionality
        $(document).ready(function() {
            let currentMagnifyWrapper = null;
            let currentLens = null;
            let currentResult = null;
            let currentImg = null;

            function initMagnify() {
                $('.magnify-wrapper').each(function() {
                    const wrapper = $(this);
                    const img = wrapper.find('.magnify-image');
                    const lens = wrapper.find('.magnify-lens');
                    const result = $('.magnify-result');

                    wrapper.off('.pdMagnify');

                    wrapper.on('mouseenter.pdMagnify', function() {
                        currentMagnifyWrapper = wrapper;
                        currentLens = lens;
                        currentResult = result;
                        currentImg = img;

                        const magnifySrc = img.data('magnify-src') || img.attr('src');
                        result.html('<img src="' + magnifySrc + '" />');
                        result.show();
                        lens.show();
                    });

                    wrapper.on('mouseleave.pdMagnify', function() {
                        lens.hide();
                        result.hide();
                        currentMagnifyWrapper = null;
                        currentLens = null;
                        currentResult = null;
                        currentImg = null;
                    });

                    wrapper.on('mousemove.pdMagnify', function(e) {
                        if (!currentLens || !currentResult || !currentImg || !img[0]) return;

                        const imgEl = img[0];
                        const wrapEl = wrapper[0];
                        if (!wrapEl || !imgEl.naturalWidth || !imgEl.naturalHeight) return;

                        const imgRect = imgEl.getBoundingClientRect();
                        const wrapRect = wrapEl.getBoundingClientRect();
                        const x = e.clientX - imgRect.left;
                        const y = e.clientY - imgRect.top;

                        const dispW = imgEl.offsetWidth;
                        const dispH = imgEl.offsetHeight;
                        if (!dispW || !dispH) return;

                        const lensW = Math.min(currentLens.outerWidth(), dispW);
                        const lensH = Math.min(currentLens.outerHeight(), dispH);

                        let lensX = x - lensW / 2;
                        let lensY = y - lensH / 2;
                        lensX = Math.max(0, Math.min(lensX, dispW - lensW));
                        lensY = Math.max(0, Math.min(lensY, dispH - lensH));

                        const lensPosLeft = (imgRect.left - wrapRect.left) + lensX;
                        const lensPosTop = (imgRect.top - wrapRect.top) + lensY;

                        currentLens.css({
                            left: lensPosLeft + 'px',
                            top: lensPosTop + 'px'
                        });

                        const resEl = currentResult[0];
                        const resW = resEl ? resEl.clientWidth : currentResult.width();
                        const resH = resEl ? resEl.clientHeight : currentResult.height();
                        if (!resW || !resH) return;

                        /* Map the lens rectangle on the displayed image 1:1 into the result panel */
                        const imgRW = (resW / lensW) * dispW;
                        const imgRH = (resH / lensH) * dispH;
                        const left = -(lensX / dispW) * imgRW;
                        const top = -(lensY / dispH) * imgRH;

                        const resultImg = currentResult.find('img');
                        resultImg.css({
                            width: imgRW + 'px',
                            height: imgRH + 'px',
                            left: left + 'px',
                            top: top + 'px'
                        });
                    });
                });
            }

            // Initialize magnify on page load
            initMagnify();

            // Re-initialize when slider changes (multi-image gallery only)
            if (window.productDetailGalleryUsesSlick) {
                $('.product-slider').on('afterChange', function() {
                    initMagnify();
                });
            }

            window.refreshProductDetailMagnify = initMagnify;
        });
    </script>
@endpush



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

        /* Sticky gallery needs a tall left column (row align-items: stretch) */
        .product-detail-main-row {
            align-items: stretch;
        }

        @media (min-width: 1200px) {
            .product-detail-gallery-col {
                align-self: stretch;
            }

            .product-detail-gallery-sticky {
                position: -webkit-sticky;
                position: sticky;
                top: 9.5rem;
                z-index: 4;
            }

            .product-detail-has-sticky-gallery {
                overflow: visible;
            }
        }

        /* Full-width main image on small screens; inset only from md up */
        .product-feature-gallery .product-slider {
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
        }

        .product-feature-gallery .magnify-result {
            right: -500px;
        }

        .product-slider--single .slide {
            display: block;
        }

        .product-detail-share-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 50%;
            color: #fff !important;
            font-size: 0.875rem;
            line-height: 1;
            transition: opacity 0.2s ease;
        }

        .product-detail-share-link .mdi {
            font-size: 1.1rem;
            line-height: 1;
        }

        .product-detail-share-link:hover {
            color: #fff !important;
            opacity: 0.9;
        }

        .product-stock-note {
            border-left: 3px solid #e2e8f0;
            padding-left: 10px;
        }

        .product-detail-share-link.facebook { background-color: #1877f2; }
        .product-detail-share-link.linkedin { background-color: #0a66c2; }
        .product-detail-share-link.twitter { background-color: #000; }
        .product-detail-share-link.envelope { background-color: #6c757d; }

        /* Product Gallery Styles - Bootstrap Compatible */
        .product-slider {
            margin-bottom: 0;
            border: none;
            border-radius: 0;
            overflow: hidden;
        }

        .product-slider .slick-slide img {
            width: 100%;
            margin: 0 auto;
            display: block;
        }

        /* Static Thumbnail Styles - Bootstrap Compatible */
        .static-thumbnails .thumbnail-item {
            cursor: pointer;
            transition: all 0.3s ease;
            opacity: 0.7;
            border: 2px solid transparent;
            border-radius: 0.25rem;
        }

        .static-thumbnails .thumbnail-item:hover {
            opacity: 1;
            border-color: #eaeaea;
        }

        .static-thumbnails .thumbnail-item.active-thumb {
            opacity: 1;
            border-color: #045fac;
            box-shadow: 0 0 10px rgba(4, 95, 172, 0.3);
        }

        .product-gallery-thumbnails {
            padding: 0.75rem !important;
        }

        .product-gallery-thumbnails .thumbnail-item {
            padding: 0.35rem !important;
        }

        .product-gallery-thumbnails .thumbnail-item img {
            width: 64px;
            height: 64px;
            max-width: 64px;
            max-height: 64px;
            object-fit: cover;
        }

        /* Slick Carousel Styles - Bootstrap Compatible */
        .slick-list {
            padding-bottom: 0;
        }

        .product-slider .slick-arrow,
        .related-products-slider .slick-arrow,
        .arrow-prev,
        .arrow-next,
        .slick-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            width: 36px !important;
            height: 36px !important;
            min-width: 36px !important;
            min-height: 36px !important;
            max-width: 36px !important;
            max-height: 36px !important;
            padding: 0 !important;
            margin: 0 !important;
            background: rgba(255, 255, 255, 0.9) !important;
            border: 1px solid rgba(0, 0, 0, 0.08) !important;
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

        .arrow-prev {
            left: 10px !important;
        }

        .arrow-next {
            right: 10px !important;
        }

        .product-slider .slick-arrow:hover,
        .related-products-slider .slick-arrow:hover,
        .arrow-prev:hover,
        .arrow-next:hover,
        .slick-arrow:hover {
            background: #103178 !important;
            color: #fff !important;
            border-color: #103178 !important;
            box-shadow: 0 4px 10px rgba(16, 49, 120, 0.3) !important;
        }

        .slick-arrow i,
        .arrow-prev i,
        .arrow-next i {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            line-height: 1 !important;
            font-size: 18px !important;
        }

        .slick-dots {
            display: flex;
            justify-content: center;
            list-style: none;
            padding: 0;
            margin: 15px 0 0;
        }

        .slick-dots li {
            margin: 0 3px;
        }

        .slick-dots button {
            width: 10px;
            height: 10px;
            padding: 0;
            border: none;
            border-radius: 50%;
            background: #ccc;
            text-indent: -9999px;
            cursor: pointer;
        }

        .slick-dots .slick-active button {
            background: #103178;
        }

        /* Tab Styles - Bootstrap Compatible */
        .ps-product__desc p {
            margin-bottom: 0.25rem;
        }

        /* Magnify Glass Styles - Custom (No Bootstrap Equivalent) */
        .product-feature-gallery .magnify-image {
            cursor: crosshair;
        }

        .magnify-wrapper {
            position: relative;
            display: block;
            cursor: crosshair;
            width:100%;
        }

        .magnify-lens {
            position: absolute;
            border: 2px solid rgba(255, 255, 255, 0.95);
            border-radius: 3px;
            cursor: none;
            width: 100px;
            height: 72px;
            display: none;
            pointer-events: none;
            box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.35), 0 2px 10px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.12);
            box-sizing: border-box;
        }

        .magnify-result {
            position: absolute;
            top: 0;
            right: -320px;
            width: 500px;
            height: 300px;
            border: 1px solid #ddd;
            background-color: #fff;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
            display: none;
            z-index: 1000;
            border-radius: 0.25rem;
            overflow: hidden;
        }

        .magnify-result img {
            position: absolute;
            max-width: none;
        }

        /* Responsive Styles - Bootstrap Compatible */
        @media (max-width: 1200px) {
            .magnify-result {
                right: -280px;
                width: 260px;
                height: 260px;
            }
        }

        @media (max-width: 992px) {
            .magnify-result {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                right: auto;
                width: 350px;
                height: 350px;
                z-index: 9999;
            }
        }

        @media (max-width: 576px) {
            .magnify-result {
                width: 280px;
                height: 280px;
            }

            .magnify-lens {
                width: 80px;
                height: 80px;
            }
        }
    </style>
@endpush
