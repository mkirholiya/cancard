@extends('layouts.frontend')
@section('title', $productdetails->metatitle != '' ? $productdetails->metatitle : $productdetails->productname)

@section('metakeywords', $productdetails->metakeywords ?? '')

@section('sourcelink')
    @if ($productdetails->sourcelink != '')
        {{ $productdetails->sourcelink }}
    @endif
@stop

@section('description', $productdetails->metadescription ?? '')

@section('sharingmetatag')
    @if ($productdetails->metatitle != '')
        <meta property="og:title" content="{{ $productdetails->metatitle }}" />
    @else
        <meta property="og:title" content="{{ $productdetails->productname }}" />
    @endif
    @php
        $defaultProductImage = asset('assets/images/product-default.jpg');
        $thumbPath = 'uploads/product-thumbnail/' . $productdetails->productimage;
        $productPath = 'uploads/product/' . $productdetails->productimage;
        if ($productdetails->productimage && Storage::disk()->exists($thumbPath)) {
            $ogImage = Storage::disk()->url($thumbPath);
        } elseif ($productdetails->productimage && Storage::disk()->exists($productPath)) {
            $ogImage = Storage::disk()->url($productPath);
        } else {
            $ogImage = $defaultProductImage;
        }
    @endphp
    <meta property="og:image" content="{{ $ogImage }}" />
    <meta property="og:url" content="{{ route('productdetail', $productdetails->slug) }}" />
    <meta property="og:description" content="{{ $productdetails->metadescription }}" />

    @if(!empty($productdetails->manual_json_ld) && !Request::is('product/*'))
        {!! $productdetails->manual_json_ld !!}
    @else
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Product",
            "name": {!! json_encode($productdetails->productname) !!},
            "image": {!! json_encode($ogImage) !!},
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
    @php
        $defaultProductImage = asset('assets/images/product-default.jpg');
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
        $isLowStock = $productdetails->isStockTracked() && ! $isOOS && $productdetails->stock_quantity <= 5;
        $maxQty = $productdetails->isStockTracked() ? max(0, (int) $productdetails->stock_quantity) : null;
    @endphp
    <div class="container pt-4 pb-5">
        <div class="myprocancard mainheader">
            <div class="ps-page--product ps-page--product1">
                <div class="container">
                    <div class="ps-page__content">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <div class="ps-product--detail bg-white rounded product-detail-has-sticky-gallery">
                                    <div class="row product-detail-main-row">
                                        <div class="col-12 col-xl-5 product-detail-gallery-col">
                                            <div class="product-detail-gallery-sticky px-xl-3">
                                            <div class="ps-product--gallery product-feature-gallery">
                                                @if ($isOOS)
                                                    <div class="mb-2">
                                                        <span class="badge badge-secondary font-weight-normal">Out of stock</span>
                                                    </div>
                                                @endif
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
                                                <div class="product-slider magnify-container">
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
                                                        @php $hasGalleryImage = false; @endphp
                                                        @foreach ($productgallery as $productimg)
                                                            <?php $exists = Storage::disk()->exists('/uploads/product/' . $productimg->imagename); ?>
                                                            @if ($exists && $productimg->imagename != null)
                                                                @php $hasGalleryImage = true; @endphp
                                                                <div class="slide">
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
                                                        @if (!$hasGalleryImage)
                                                            <div class="slide">
                                                                <div class="magnify-wrapper">
                                                                    <img class="img-fluid magnify-image"
                                                                        src="{{ $defaultProductImage }}"
                                                                        data-magnify-src="{{ $defaultProductImage }}"
                                                                        alt="{{ $imgtitle }}">
                                                                    <div class="magnify-lens"></div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endif
                                                </div>

                                                <!-- Magnified Result Display -->
                                                <div class="magnify-result"></div>

                                                @if ($showGalleryThumbnails)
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
                                                        @php $hasGalleryThumb = false; @endphp
                                                        @foreach ($productgallery as $productimg)
                                                            <?php $exists = Storage::disk()->exists('/uploads/product/' . $productimg->imagename); ?>
                                                            @if ($exists && $productimg->imagename != null)
                                                                @php $hasGalleryThumb = true; @endphp
                                                                <div class="p-2 cursor-pointer thumbnail-item">
                                                                    <img class="img-fluid"
                                                                        src="{{ Storage::disk()->url('uploads/product/' . $productimg->imagename) }}"
                                                                        alt="{{ $imgtitle }}" />
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                        @if (!$hasGalleryThumb)
                                                            <div class="p-2 cursor-pointer thumbnail-item">
                                                                <img class="img-fluid" src="{{ $defaultProductImage }}" alt="{{ $imgtitle }}">
                                                            </div>
                                                        @endif
                                                    @endif
                                                </div>
                                                @endif
                                            </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-xl-7">
                                            <div class="ps-product__info">
                                                @include('frontend.body.breadcrumbs')
                                                <h1 class="h2 font-weight-bold p-0 text-primary">{{ $productdetails->productname }}</h1>

                                                <div class="show_rating mb-3" role="button" style="font-size: 24px !important;">
                                                    @if (empty($product_rating))
                                                        {{-- <i class="far fa-star text-secondary"></i>
                                                        <i class="far fa-star text-secondary"></i>
                                                        <i class="far fa-star text-secondary"></i>
                                                        <i class="far fa-star text-secondary"></i>
                                                        <i class="far fa-star text-secondary"></i> --}}
                                                    @else
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            @if (round($product_rating - 0.25) >= $i)
                                                                <i class="fa fa-star text-warning"></i>
                                                            @elseif(round($product_rating + 0.25) >= $i)
                                                                <i class="fa fa-star-half text-warning"></i>
                                                            @else
                                                                <i class="far fa-star text-secondary"></i>
                                                            @endif
                                                        @endfor
                                                    @endif

                                                </div>
                                                @if($product_rating)
                                                    <p>
                                                        {{ number_format((float)$product_rating, 1, '.', '') }} rating <b>{{ count($user_reviews) }} review{{ count($user_reviews) == 1 ? '' : 's' }}</b>
                                                    </p>
                                                @endif

                                                <div class="ps-product__desc" id="product_description">
                                                    {!! $productdetails->shortdescription !!}
                                                </div>
                                                <div class="ps-product__meta my-4">
                                                    @if (!$productoptions->isEmpty())
                                                        @php
                                                            $productdetails->price;
                                                            $productdetails->discountprice;
                                                        @endphp
                                                    @endif
                                                    @auth

                                                        @if (!$productdetails->hideprice)
                                                            @if ($productdetails->discountprice != '')
                                                                <span class="ps-product__price sale text-primary h3" id="productdiscountprice" translate="no" data-price="{{ $productdetails->discountprice }}">
                                                                    {{ formatAmount($productdetails->discountprice) }}
                                                                </span>
                                                                <span class="ps-product__del text-decoration-line-through h4 text-secondary" id="productprice" translate="no" data-price="{{ $productdetails->price }}">
                                                                    {{ formatAmount($productdetails->price) }}
                                                                </span>
                                                            @else
                                                                <span class="ps-product__price sale h4" id="productprice" data-base-price="{{ $productdetails->price }}" translate="no" data-price="{{ $productdetails->price }}">
                                                                    {{ formatAmount($productdetails->price) }}
                                                                </span>
                                                            @endif
                                                        @else
                                                            <div class="hidepricenotice">Please contact us for price</div>
                                                        @endif
                                                    @endauth
                                                    @guest
                                                        @if (!$productdetails->hideprice)
                                                            @if (!empty($productdetails->price))
                                                                @php
                                                                    $displayPrice = !empty($productdetails->price) ? $productdetails->price : $productdetails->discountprice;
                                                                @endphp
                                                                <span class="ps-product__price sale text-primary h3" id="productprice" translate="no" data-price="{{ $displayPrice }}">
                                                                    {{ formatAmount($displayPrice) }}
                                                                </span>
                                                            @else
                                                                <span class="ps-product__price sale text-primary h3" id="productdiscountprice" translate="no" data-price="{{ $productdetails->discountprice }}">
                                                                    {{ formatAmount($productdetails->discountprice) }}
                                                                </span>
                                                            @endif
                                                        @else
                                                            <div class="hidepricenotice">Please contact us for price</div>
                                                        @endif
                                                    @endguest
                                                </div>
                                                <div class="ps-product__variations mt-4">
                                                    <form method="post" id="productaddtocart" class="needs-validation"
                                                        novalidate
                                                        data-stock-tracked="{{ $productdetails->isStockTracked() ? '1' : '0' }}"
                                                        data-max-qty="{{ $maxQty !== null ? $maxQty : '' }}">
                                                        @csrf
                                                        <input type="hidden" name="pid" id="pid"
                                                            value="{{ $productdetails->id }}">
                                                        @if (!$productoptions->isEmpty())
                                                            <select required="" name="optionid" id="productoptionid"
                                                                onchange="productoptionprice()">
                                                                @foreach ($productoptions as $productoption)
                                                                    @php
                                                                        $isselected = '';
                                                                    @endphp
                                                                    <option value="{{ $productoption->id }}"
                                                                        data-price="{{ $productoption->price }}"
                                                                        data-discountprice="{{ $productoption->discountprice }}"
                                                                        data-option_description="{{ $productoption->option_description }}"

                                                                        >
                                                                        {{ $productoption->optionname }}</option>
                                                                @endforeach
                                                            </select> <br><br>
                                                        @endif

                                                        <div class="form-group row align-items-center mb-4">
                                                            <label
                                                                class="col-md-1 col-form-label font-weight-bold">Qty</label>
                                                            <div class="col-md-3">
                                                                <input class="form-control form-control" type="number"
                                                                    name="qty" id="qty" value="1"
                                                                    min="1"
                                                                    @if ($maxQty !== null && !$isOOS) max="{{ $maxQty }}" @endif
                                                                    required>
                                                                <div class="invalid-feedback">
                                                                    Please enter a valid quantity.
                                                                </div>
                                                            </div>
                                                        </div>

                                                        @if ($isLowStock)
                                                            <p class="small text-muted mb-2 product-stock-note" role="status">
                                                                <i class="fas fa-info-circle mr-1 text-secondary" aria-hidden="true"></i>
                                                                Low inventory: only {{ (int) $productdetails->stock_quantity }} left in stock.
                                                            </p>
                                                        @endif

                                                        <div class="detailactionbtn d-flex flex-wrap align-items-center gap-2">
                                                            @auth
                                                                @if (!$productdetails->hideprice)
                                                                    @if ($isOOS)
                                                                        <button type="button" class="btn btn-secondary px-3 mr-2" disabled>
                                                                            <i class="fas fa-shopping-bag me-1"></i> Unavailable
                                                                        </button>
                                                                    @else
                                                                        <button type="button" class="btn btn-primary px-3 mr-2"
                                                                            onclick="addToCart({{ $productdetails->id }}, $('#qty').val() || 1)">
                                                                            <i class="fas fa-shopping-bag me-1"></i> Add to Cart
                                                                        </button>
                                                                    @endif
                                                                @endif
                                                            @endauth
                                                            @guest
                                                                @if (!$productdetails->hideprice)
                                                                    @if ($isOOS)
                                                                        <button type="button" class="btn btn-secondary px-3 mr-2" disabled>
                                                                            <i class="fas fa-shopping-bag me-1"></i> Unavailable
                                                                        </button>
                                                                    @else
                                                                        <button type="button" class="btn btn-primary px-3 mr-2"
                                                                            onclick="addToCart({{ $productdetails->id }}, $('#qty').val() || 1)">
                                                                            <i class="fas fa-shopping-bag me-1"></i> Add to Cart
                                                                        </button>
                                                                    @endif
                                                                @endif
                                                            @endguest

                                                            <button type="button" class="btn btn-primary px-3"
                                                                onclick="addToQuote()">
                                                                Get A Quote
                                                            </button>
                                                            <button type="button"
                                                                class="btn btn-outline-secondary px-3 toggle-favorite ml-2 rounded-pill"
                                                                data-product="{{ $productdetails->id }}"
                                                                title="{{ auth()->check() ? ($productdetails->favorite ? 'Remove from favorites' : 'Add to favorites') : 'Add to favorites' }}"
                                                                aria-label="{{ auth()->check() ? ($productdetails->favorite ? 'Remove from favorites' : 'Add to favorites') : 'Add to favorites' }}">
                                                                <i class="{{ auth()->check() && $productdetails->favorite ? 'fas text-danger' : 'far' }} fa-heart favorite-icon"></i>
                                                            </button>
                                                        </div>

                                                        @if ($productdetails->englishbrochure != '' || $productdetails->frenchbrochure != '')
                                                            <div class="download-btn-block mt-4 d-flex gap-2">
                                                                <?php $exists = Storage::disk()->exists('/uploads/product/brochure/en/' . $productdetails->englishbrochure); ?>
                                                                @if ($exists && $productdetails->englishbrochure != null)
                                                                    <a href="{{ Storage::disk()->url('uploads/product/brochure/en/' . $productdetails->englishbrochure) }}"
                                                                        target="_blank" class="btn btn-outline-primary">
                                                                        <i class="fas fa-file-pdf me-2"></i> English Brochure
                                                                    </a>
                                                                @endif
                                                                <?php $exists = Storage::disk()->exists('/uploads/product/brochure/fr/' . $productdetails->frenchbrochure); ?>
                                                                @if ($exists && $productdetails->frenchbrochure != null)
                                                                    <a href="{{ Storage::disk()->url('uploads/product/brochure/fr/' . $productdetails->frenchbrochure) }}"
                                                                        target="_blank" class="btn btn-outline-primary btn-sm">
                                                                        <i class="fas fa-file-pdf me-1"></i> French Brochure
                                                                    </a>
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
                                                            <i class="fab fa-facebook-f"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="product-detail-share-link linkedin"
                                                            href="http://www.linkedin.com/shareArticle?mini=true&amp;url=<?= $site_url ?>"
                                                            target="_blank" title="LinkedIn" aria-label="Share on LinkedIn">
                                                            <i class="fab fa-linkedin-in"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="product-detail-share-link twitter"
                                                            href="https://twitter.com/share?url=<?= $site_url ?>&amp;text=<?= $sharemetadescription ?>;hashtags=Cancard"
                                                            title="X (Twitter)" aria-label="Share on X">
                                                            <i class="fab fa-x-twitter"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="product-detail-share-link envelope"
                                                            href="mailto:?Subject=<?= $site_title ?>&amp;Body=I%20saw%20this%20and%20thought%20of%20you!%20 <?= $site_url ?>"
                                                            title="Email" aria-label="Share by email">
                                                            <i class="fa fa-envelope"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ps-product__content mt-5">
                                        <ul class="nav nav-tabs nav-fill border-bottom-0" id="productContentTabs"
                                            role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link active mr-2" id="description-tab"
                                                    data-toggle="tab" href="#description-content" role="tab"
                                                    aria-controls="description-content" aria-selected="true">
                                                    <i class="fas fa-align-left me-2"></i> Description
                                                </a>
                                            </li>

                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link" id="review-tab" data-toggle="tab"
                                                    href="#review-content" role="tab" aria-controls="review-content"
                                                    aria-selected="false">
                                                    <i class="fas fa-star me-2"></i> Ratings & Reviews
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
                                                                    <p class="text-muted small mb-0"><i class="fa fa-info-circle mr-1" aria-hidden="true"></i>This product has no description yet.</p>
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
                                                                        <i class="fa fa-star text-warning"
                                                                            style="font-size: 20px;"></i>
                                                                    @else
                                                                        <i class="far fa-star text-secondary"
                                                                            style="font-size: 20px;"></i>
                                                                    @endif
                                                                @endfor
                                                                <div class="text-muted">{{ $review->comments }}</div>
                                                                <div class="text-right">On
                                                                    {{ formatDate($review->created_at) }}
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <p class="text-muted small mb-0"><i class="fa fa-info-circle mr-1" aria-hidden="true"></i>This product has no reviews yet.</p>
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
                                                            alt="{{ $imgtitle }}" />
                                                    @else
                                                        <img class="img-fluid"
                                                            src="{{ Storage::disk()->url('uploads/product/' . $relatedproduct->productimage) }}"
                                                            alt="{{ $imgtitle }}" />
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
                        </div>
                    </section>
                @endif
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script>
        window.productDetailGalleryUsesSlick = false;
        const ProductDetailPage = {
            init() {
                this.initGallery();
                this.initQtyStockCap();
            },
            initGallery() {
                const $slider = $('.product-slider');
                if (!$slider.length) {
                    return;
                }
                const slideCount = $slider.find('.slide').length;
                const $thumbs = $('#product-gallery-thumbnails');

                if (slideCount > 1) {
                    $slider.slick({
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        arrows: true,
                        fade: true,
                        prevArrow: '<button type="button" class="arrow-prev"><i class="fas fa-chevron-left"></i></button>',
                        nextArrow: '<button type="button" class="arrow-next"><i class="fas fa-chevron-right"></i></button>',
                        responsive: [
                            {
                                breakpoint: 768,
                                settings: {
                                    arrows: true
                                }
                            }
                        ]
                    });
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
                    window.productDetailGalleryUsesSlick = true;
                } else {
                    $slider.addClass('product-slider--single');
                    window.productDetailGalleryUsesSlick = false;
                }
            },
            initQtyStockCap() {
                const $form = $('#productaddtocart');
                if (!$form.length) {
                    return;
                }
                const tracked = String($form.data('stockTracked')) === '1';
                const maxQty = parseInt($form.data('maxQty'), 10);
                if (!tracked || !Number.isFinite(maxQty) || maxQty < 1) {
                    return;
                }
                const $qty = $('#qty');
                $qty.on('change input', function() {
                    const v = parseInt($(this).val(), 10);
                    if (!Number.isFinite(v)) {
                        return;
                    }
                    if (v > maxQty) {
                        toastr.error('Maximum available quantity is ' + maxQty + '.');
                        $(this).val(maxQty);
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
            const isAdding = !$icon.hasClass('fas');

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
                    $icon.toggleClass('fas far text-danger');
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
                prevArrow: '<button type="button" class="arrow-prev"><i class="fas fa-chevron-left"></i></button>',
                nextArrow: '<button type="button" class="arrow-next"><i class="fas fa-chevron-right"></i></button>',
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
                        if (!currentLens || !currentResult || !currentImg) return;

                        const rect = img[0].getBoundingClientRect();
                        const x = e.pageX - rect.left - window.pageXOffset;
                        const y = e.pageY - rect.top - window.pageYOffset;

                        // Prevent lens from going outside the image
                        const lensWidth = currentLens.width();
                        const lensHeight = currentLens.height();
                        const imgWidth = img.width();
                        const imgHeight = img.height();

                        let lensX = x - lensWidth / 2;
                        let lensY = y - lensHeight / 2;

                        if (lensX < 0) lensX = 0;
                        if (lensY < 0) lensY = 0;
                        if (lensX > imgWidth - lensWidth) lensX = imgWidth - lensWidth;
                        if (lensY > imgHeight - lensHeight) lensY = imgHeight - lensHeight;

                        currentLens.css({
                            'left': lensX + 'px',
                            'top': lensY + 'px'
                        });

                        // Calculate zoom ratio
                        const resultImg = currentResult.find('img');
                        const zoomLevel = 2.5; // Adjust zoom level as needed

                        const bgX = -(lensX * zoomLevel);
                        const bgY = -(lensY * zoomLevel);

                        resultImg.css({
                            'width': (imgWidth * zoomLevel) + 'px',
                            'height': (imgHeight * zoomLevel) + 'px',
                            'left': bgX + 'px',
                            'top': bgY + 'px'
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
        });
    </script>
@endpush



@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <style>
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

        @media (min-width: 768px) {
            .product-feature-gallery .product-slider {
                max-width: 90%;
            }
        }

        @media (min-width: 1200px) {
            .product-feature-gallery .product-slider {
                max-width: 80%;
            }
        }

        .product-feature-gallery .magnify-result {
            right: -300px;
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
            margin-bottom: 1rem;
            border: 1px solid #eee;
            border-radius: 0.25rem;
            overflow: hidden;
        }

        .product-slider .slick-slide img {
            width: 100%;
            margin: 0 auto;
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
            padding-bottom: 22px;
        }

        .slick-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1;
            background: rgba(255, 255, 255, 0.8);
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            color: #333;
            font-size: 16px;
            cursor: pointer;
            display: flex !important;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
        }

        .arrow-prev {
            left: 10px;
        }

        .arrow-next {
            right: 10px;
        }

        .slick-arrow:hover {
            background: #103178;
            color: #fff;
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
        .magnify-wrapper {
            position: relative;
            display: inline-block;
            cursor: crosshair;
            width:100%;
        }

        .magnify-lens {
            position: absolute;
            border: 2px solid #fff;
            border-radius: 50%;
            cursor: none;
            width: 100px;
            height: 100px;
            display: none;
            pointer-events: none;
            box-shadow: 0 0 0 1px #333, 0 0 3px rgba(0,0,0,0.3);
            background-repeat: no-repeat;
        }

        .magnify-result {
            position: absolute;
            top: 0;
            right: -320px;
            width: 300px;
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
