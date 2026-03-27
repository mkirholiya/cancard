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
    @php
        $productgallery = $productgallery ?? collect();
        $productoptions = $productoptions ?? collect();
        $relatedproducts = $relatedproducts ?? collect();
        $user_reviews = $user_reviews ?? [];
        $product_rating = $product_rating ?? '';
        $applications = $applications ?? collect();
        $isOOS = $productdetails->isOutOfStock();
        $isLowStock = $productdetails->isStockTracked() && !$isOOS && $productdetails->stock_quantity <= 5;
        $maxQty = $productdetails->isStockTracked() ? $productdetails->stock_quantity : null;
        if ($productdetails->productimagealttext != '') {
            $imgtitle = $productdetails->productimagealttext;
        } elseif ($productdetails->metatitle != '') {
            $imgtitle = $productdetails->metatitle;
        } else {
            $imgtitle = $productdetails->productname;
        }

        $galleryImageUrls = [];
        if ($productgallery->isEmpty()) {
            $pexists = Storage::disk('public')->exists('/uploads/product/' . $productdetails->productimage);
            if ($pexists && $productdetails->productimage != null) {
                $u = asset('storage/uploads/product/' . $productdetails->productimage);
                $galleryImageUrls[] = ['src' => $u, 'src_full' => $u];
            } else {
                $u = asset('frontend/img/public/images/defaultproduct.jpg');
                $galleryImageUrls[] = ['src' => $u, 'src_full' => $u];
            }
        } else {
            foreach ($productgallery as $productimg) {
                $gexists = Storage::disk('public')->exists('/uploads/product/' . $productimg->imagename);
                if ($gexists && $productimg->imagename != null) {
                    $u = asset('storage/uploads/product/' . $productimg->imagename);
                    $galleryImageUrls[] = ['src' => $u, 'src_full' => $u];
                }
            }
            if (count($galleryImageUrls) === 0) {
                $u = asset('frontend/img/public/images/defaultproduct.jpg');
                $galleryImageUrls[] = ['src' => $u, 'src_full' => $u];
            }
        }
        $useGallerySlider = count($galleryImageUrls) > 1;

        $longDescPlain = trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode($productdetails->longdescription ?? '', ENT_QUOTES, 'UTF-8'))));
        $hasLongDescription = $longDescPlain !== '';
    @endphp

    <div class="container mt-4 metal-tag-detail-page">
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
                                <div class="sidebar-subtitle">• {{ optional($productdetails->category)->name }} <br>• {{ $productdetails->shape }}</div>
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
                                        <div class="ps-product--gallery">
                                            @if ($useGallerySlider)
                                                <div class="product-slider magnify-container metal-tag-slider--multi">
                                                    @foreach ($galleryImageUrls as $g)
                                                        <div class="slide">
                                                            <div class="magnify-wrapper d-flex align-items-center justify-content-center">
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
                                                <div class="metal-tag-gallery-thumbs d-flex justify-content-center flex-wrap p-3">
                                                    @foreach ($galleryImageUrls as $g)
                                                        <div class="p-2 cursor-pointer thumbnail-item">
                                                            <img class="img-fluid" src="{{ $g['src'] }}" alt="{{ $imgtitle }}" />
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                @php $g0 = $galleryImageUrls[0]; @endphp
                                                <div class="magnify-result"></div>
                                                <div class="metal-tag-feature-frame">
                                                    <div class="magnify-wrapper metal-tag-feature-magnify d-flex align-items-center justify-content-center w-100">
                                                        <img class="magnify-image metal-tag-feature-image__img"
                                                            src="{{ $g0['src'] }}"
                                                            data-magnify-src="{{ $g0['src_full'] }}"
                                                            alt="{{ $imgtitle }}" />
                                                        <div class="magnify-lens"></div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="ps-product__info">
                                            <h2 class="card-title h4 pt-0 text-primary font-weight-bold">{{ $productdetails->productname }}</h2>
                                            <p class="text-muted mb-2">SKU: {{ $productdetails->productsku }}</p>

                                            <div class="show_rating mb-2" role="button" style="font-size: 22px;">
                                                @if (!empty($product_rating))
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
                                            @if ($product_rating)
                                                <p class="small text-muted mb-2">
                                                    {{ number_format((float) $product_rating, 1, '.', '') }} rating
                                                    <strong>{{ count($user_reviews) }} review{{ count($user_reviews) == 1 ? '' : 's' }}</strong>
                                                </p>
                                            @endif

                                            <div class="text-muted mb-3">{!! $productdetails->shortdescription !!}</div>

                                            @if ($isOOS)
                                                <p class="small text-muted mb-3 product-stock-note" role="status">
                                                    <i class="fas fa-box-open mr-1 text-secondary" aria-hidden="true"></i>
                                                    Currently unavailable — check back soon or contact us for alternatives.
                                                </p>
                                            @elseif ($isLowStock)
                                                <p class="small text-muted mb-3 product-stock-note" role="status">
                                                    <i class="fas fa-info-circle mr-1 text-secondary" aria-hidden="true"></i>
                                                    Low inventory: only {{ (int) $productdetails->stock_quantity }} left in stock.
                                                </p>
                                            @elseif ($productdetails->isStockTracked())
                                                <p class="small text-muted mb-3 product-stock-note" role="status">
                                                    <i class="fas fa-check-circle mr-1 text-secondary" aria-hidden="true"></i>
                                                    In stock
                                                </p>
                                            @endif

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
                                                                    <span class="text-danger font-weight-bold">{{ formatAmount($productdetails->discountprice) }}</span>
                                                                    <span class="text-muted ml-2 small" style="text-decoration: line-through;">{{ formatAmount($productdetails->price) }}</span>
                                                                @else
                                                                    <span class="font-weight-bold">{{ formatAmount($productdetails->price) }}</span>
                                                                @endif
                                                            @endif
                                                        </h5>
                                                    @endif
                                                </div>
                                            </div>

                                            <form method="post" id="productaddtocart" class="needs-validation" novalidate style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="pid" id="pid" value="{{ $productdetails->id }}">

                                                @if (!$productoptions->isEmpty())
                                                    <div class="form-group">
                                                        <label class="font-weight-bold small" for="productoptionid">Option</label>
                                                        <select required name="optionid" id="productoptionid" class="form-control" onchange="productoptionprice()">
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

                                                <div class="form-group row align-items-center mb-3">
                                                    <label class="col-md-2 col-form-label font-weight-bold">Qty</label>
                                                    <div class="col-md-4">
                                                        <input class="form-control" type="number" name="qty" id="qty" value="1"
                                                            min="1"
                                                            @if ($maxQty !== null) max="{{ $maxQty }}" @endif
                                                            @if ($isOOS) disabled @endif
                                                            required>
                                                        <div class="invalid-feedback">Please enter a valid quantity.</div>
                                                    </div>
                                                </div>

                                                <div class="mb-4">
                                                    <div class="bg-light p-2 rounded-xl mb-2">
                                                        <strong>Material:</strong> {{ optional($productdetails->category)->name }}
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

                                                <div class="d-flex flex-wrap align-items-center mb-3">
                                                    @if (!$productdetails->hideprice)
                                                        @if ($isOOS)
                                                            <button type="button" class="btn rounded-sm btn-outline-secondary mr-2 mb-2" disabled>Unavailable</button>
                                                        @else
                                                            <button type="button" class="btn rounded-sm btn-primary mr-2 mb-2 add-cart" data-id="{{ $productdetails->id }}"
                                                                onclick="addToCart({{ $productdetails->id }}, ($('#qty').val() || 1))">
                                                                <i class="fas fa-shopping-cart"></i> Add to cart
                                                            </button>
                                                        @endif
                                                        <button type="button" class="btn rounded-sm btn-primary mr-2 mb-2" onclick="addToQuote()">Get A Quote</button>
                                                    @else
                                                        <button type="button" class="btn rounded-sm btn-primary mr-2 mb-2" onclick="addToQuote()">
                                                            Get A Quote
                                                        </button>
                                                    @endif
                                                    <button type="button"
                                                        class="btn rounded-sm btn-outline-secondary mb-2 toggle-favorite"
                                                        data-product="{{ $productdetails->id }}"
                                                        title="{{ auth()->check() ? ($productdetails->favorite ? 'Remove from favorites' : 'Add to favorites') : 'Add to favorites' }}"
                                                        aria-label="{{ auth()->check() ? ($productdetails->favorite ? 'Remove from favorites' : 'Add to favorites') : 'Add to favorites' }}">
                                                        <i class="{{ auth()->check() && $productdetails->favorite ? 'fas text-danger' : 'far' }} fa-heart favorite-icon"></i>
                                                    </button>
                                                </div>

                                                @if ($productdetails->englishbrochure != '' || $productdetails->frenchbrochure != '')
                                                    <div class="download-btn-block mb-3 d-flex flex-wrap">
                                                        <?php $bren = Storage::disk('public')->exists('/uploads/product/brochure/en/' . $productdetails->englishbrochure); ?>
                                                        @if ($bren && $productdetails->englishbrochure != null)
                                                            <a href="{{ asset('storage/uploads/product/brochure/en/' . $productdetails->englishbrochure) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-sm mr-2 mb-2">
                                                                <i class="fas fa-file-pdf mr-1"></i> English brochure
                                                            </a>
                                                        @endif
                                                        <?php $bfr = Storage::disk('public')->exists('/uploads/product/brochure/fr/' . $productdetails->frenchbrochure); ?>
                                                        @if ($bfr && $productdetails->frenchbrochure != null)
                                                            <a href="{{ asset('storage/uploads/product/brochure/fr/' . $productdetails->frenchbrochure) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-sm mb-2">
                                                                <i class="fas fa-file-pdf mr-1"></i> French brochure
                                                            </a>
                                                        @endif
                                                    </div>
                                                @endif
                                            </form>

                                            @if ($productdetails->applications != null)
                                                @php
                                                    $appIds = array_values(array_unique(array_filter(array_map('intval', explode(',', $productdetails->applications)))));
                                                    $appNames = $applications->whereIn('id', $appIds)->pluck('applicationname')->filter()->values();
                                                @endphp
                                                @if ($appNames->isNotEmpty())
                                                    <div class="border-top pt-3 mt-3">
                                                        <p class="small mb-0"><span class="font-weight-bold">Tags:</span> <span class="text-muted">{{ $appNames->implode(', ') }}</span></p>
                                                    </div>
                                                @endif
                                            @endif

                                            <div class="border-top pt-3 mt-3">
                                                @php
                                                    $site_url = route('productdetail', $productdetails->slug);
                                                    $site_title = 'Cancard';
                                                    $sharemetadescription = urlencode($productdetails->metadescription);
                                                @endphp
                                                <h6 class="mb-2 font-weight-bold">Share this product</h6>
                                                <ul class="list-unstyled d-flex flex-wrap mb-0">
                                                    <li class="mr-2 mb-2">
                                                        <a class="text-primary" href="http://www.facebook.com/sharer.php?u={{ $site_url }}" target="_blank" rel="noopener" title="Facebook">
                                                            <span class="fa-stack"><i class="fas fa-circle fa-stack-2x"></i><i class="fab fa-facebook-f fa-stack-1x fa-inverse"></i></span>
                                                        </a>
                                                    </li>
                                                    <li class="mr-2 mb-2">
                                                        <a class="text-primary" href="http://www.linkedin.com/shareArticle?mini=true&amp;url={{ $site_url }}" target="_blank" rel="noopener" title="LinkedIn">
                                                            <span class="fa-stack"><i class="fas fa-circle fa-stack-2x"></i><i class="fab fa-linkedin-in fa-stack-1x fa-inverse"></i></span>
                                                        </a>
                                                    </li>
                                                    <li class="mr-2 mb-2">
                                                        <a class="text-primary" href="https://twitter.com/share?url={{ $site_url }}&amp;text={{ $sharemetadescription }}&amp;hashtags=Cancard" title="Twitter">
                                                            <span class="fa-stack"><i class="fas fa-circle fa-stack-2x"></i><i class="fab fa-x-twitter fa-stack-1x fa-inverse"></i></span>
                                                        </a>
                                                    </li>
                                                    <li class="mb-2">
                                                        <a class="text-primary" href="mailto:?Subject={{ $site_title }}&amp;Body=I saw this and thought of you! {{ $site_url }}" title="Email">
                                                            <span class="fa-stack"><i class="fas fa-circle fa-stack-2x"></i><i class="fa fa-envelope fa-stack-1x fa-inverse"></i></span>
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
                                            <a class="nav-link active" id="metal-desc-tab" data-toggle="tab" href="#metal-desc-content" role="tab">Description</a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" id="metal-review-tab" data-toggle="tab" href="#metal-review-content" role="tab">Ratings &amp; reviews</a>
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
                                                        <p class="text-muted small mb-0"><i class="fa fa-info-circle mr-1" aria-hidden="true"></i>This product has no description yet.</p>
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
                                                                <div><strong>{{ ucwords(trim(($rev->name ?? '') . ' ' . ($rev->lname ?? ''))) }}</strong></div>
                                                                @for ($i = 1; $i <= 5; $i++)
                                                                    @if (($rev->star_rating ?? 0) >= $i)
                                                                        <i class="fa fa-star text-warning" style="font-size:18px;"></i>
                                                                    @else
                                                                        <i class="far fa-star text-secondary" style="font-size:18px;"></i>
                                                                    @endif
                                                                @endfor
                                                                <div class="text-muted mt-1">{{ $rev->comments ?? '' }}</div>
                                                                <div class="text-right small text-muted">On {{ formatDate($rev->created_at ?? '') }}</div>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <p class="text-muted small mb-0"><i class="fa fa-info-circle mr-1" aria-hidden="true"></i>This product has no reviews yet.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if ($productdetails->rplist != '' && $relatedproducts->count() > 0)
                            <section class="relatedproductsection mt-4">
                                <h3 class="mb-3 text-center h5 font-weight-bold">Related products</h3>
                                <div class="text-center mb-3">
                                    <img class="mb-2" width="80" height="4" src="{{ asset('assets/images/line.png') }}" alt="">
                                </div>
                                <div class="related-products-slider metal-tag-related-slider">
                                    @foreach ($relatedproducts as $relatedproduct)
                                        <div class="px-2">
                                            <div class="card h-100 shadow-sm">
                                                <a href="{{ route('productdetail', $relatedproduct->slug) }}">
                                                    <?php $re = Storage::disk('public')->exists('/uploads/product-thumbnail/' . $relatedproduct->productimage); ?>
                                                    @if ($re && $relatedproduct->productimage != null)
                                                        <img class="img-fluid" src="{{ asset('storage/uploads/product-thumbnail/' . $relatedproduct->productimage) }}" alt="{{ $relatedproduct->productname }}" />
                                                    @else
                                                        <img class="img-fluid" src="{{ asset('storage/uploads/product/' . $relatedproduct->productimage) }}" alt="{{ $relatedproduct->productname }}" />
                                                    @endif
                                                </a>
                                                <div class="card-body text-center py-2">
                                                    <h4 class="card-title h6 mb-0">{{ $relatedproduct->productname }}</h4>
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
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <style>
        .metal-tag-feature-frame {
            width: 100%;
            height: 420px;
            max-height: 480px;
            min-height: 280px;
            border: 1px solid #e9ecf3;
            border-radius: 12px;
            padding: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .metal-tag-feature-magnify {
            min-height: 0;
        }
        .metal-tag-feature-image__img {
            max-width: 100%;
            max-height: 380px;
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
            border: 1px solid #eee;
            border-radius: 0.25rem;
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
        .metal-tag-detail-page .slick-list { padding-bottom: 22px; }
        .metal-tag-detail-page .slick-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1;
            background: rgba(255, 255, 255, 0.9);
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
        .metal-tag-detail-page .arrow-prev { left: 10px; }
        .metal-tag-detail-page .arrow-next { right: 10px; }
        .metal-tag-detail-page .slick-arrow:hover { background: #103178; color: #fff; }
        .metal-tag-detail-page .magnify-wrapper {
            position: relative;
            display: inline-block;
            cursor: crosshair;
            width: 100%;
        }
        .metal-tag-detail-page .magnify-lens {
            position: absolute;
            border: 2px solid #fff;
            border-radius: 50%;
            width: 100px;
            height: 100px;
            display: none;
            pointer-events: none;
            box-shadow: 0 0 0 1px #333, 0 0 3px rgba(0,0,0,0.3);
        }
        .metal-tag-detail-page .magnify-result {
            position: absolute;
            top: 0;
            right: -320px;
            width: 300px;
            height: 300px;
            border: 1px solid #ddd;
            background: #fff;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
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
        .metal-tag-detail-page .card {
            border-radius: 18px !important;
            border: 1px solid #e5e7eb;
            overflow: hidden;
        }
        .metal-tag-detail-page .bg-gradient {
            background: linear-gradient(130deg, #dbeafe, #e2e8f0);
            border-radius: 14px !important;
        }
        .metal-tag-detail-page .rounded-xl { border-radius: 12px !important; }
        .metal-tag-detail-page .rounded-sm { border-radius: 9px !important; }
        .detail-sidebar { margin-bottom: 20px; }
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
        .sidebar-variant-grid { display: grid; gap: 16px; }
        .variant-control { display: flex; flex-direction: column; gap: 6px; }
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
        }
        body { background: #f8fafc; }
        @media (max-width: 576px) {
            .metal-tag-feature-frame {
                height: 300px;
                max-height: 340px;
                padding: 0.75rem;
            }
            .metal-tag-feature-image__img {
                max-height: 260px;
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
    <script>
        $(function () {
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
                    prevArrow: '<button type="button" class="arrow-prev"><i class="fas fa-chevron-left"></i></button>',
                    nextArrow: '<button type="button" class="arrow-next"><i class="fas fa-chevron-right"></i></button>',
                    responsive: [
                        { breakpoint: 1200, settings: { slidesToShow: 3, slidesToScroll: 1 } },
                        { breakpoint: 992, settings: { slidesToShow: 2, slidesToScroll: 1 } },
                        { breakpoint: 576, settings: { slidesToShow: 1, slidesToScroll: 1, centerMode: true, centerPadding: '40px' } }
                    ]
                });
            }

            $page.find('.ps-product__info .show_rating').on('click', function () {
                $('#metal-review-tab').tab('show');
                var $t = $('#metal-review-tab');
                if ($t.length) {
                    $('html, body').animate({ scrollTop: $t.offset().top - 80 }, 600);
                }
            });

            function initMetalMagnify() {
                $page.find('.magnify-wrapper').each(function () {
                    var wrapper = $(this);
                    var img = wrapper.find('.magnify-image');
                    var lens = wrapper.find('.magnify-lens');
                    var result = $page.find('.magnify-result').first();

                    wrapper.off('.metalMag');
                    wrapper.on('mouseenter.metalMag', function () {
                        var magnifySrc = img.data('magnify-src') || img.attr('src');
                        result.html('<img src="' + magnifySrc + '" alt="" />');
                        result.show();
                        lens.show();
                    });
                    wrapper.on('mouseleave.metalMag', function () {
                        lens.hide();
                        result.hide();
                    });
                    wrapper.on('mousemove.metalMag', function (e) {
                        if (!img[0]) return;
                        var rect = img[0].getBoundingClientRect();
                        var x = e.pageX - rect.left - window.pageXOffset;
                        var y = e.pageY - rect.top - window.pageYOffset;
                        var lensW = lens.width();
                        var lensH = lens.height();
                        var imgW = img.width();
                        var imgH = img.height();
                        var lensX = Math.min(Math.max(x - lensW / 2, 0), imgW - lensW);
                        var lensY = Math.min(Math.max(y - lensH / 2, 0), imgH - lensH);
                        lens.css({ left: lensX + 'px', top: lensY + 'px' });
                        var zoomLevel = 2.5;
                        var resultImg = result.find('img');
                        resultImg.css({
                            width: (imgW * zoomLevel) + 'px',
                            height: (imgH * zoomLevel) + 'px',
                            left: -(lensX * zoomLevel) + 'px',
                            top: -(lensY * zoomLevel) + 'px'
                        });
                    });
                });
            }

            var $main = $page.find('.product-slider.metal-tag-slider--multi');
            if ($main.length) {
                $main.slick({
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    arrows: true,
                    fade: true,
                    prevArrow: '<button type="button" class="arrow-prev"><i class="fas fa-chevron-left"></i></button>',
                    nextArrow: '<button type="button" class="arrow-next"><i class="fas fa-chevron-right"></i></button>',
                    responsive: [{ breakpoint: 768, settings: { arrows: true } }]
                });

                $page.find('.metal-tag-gallery-thumbs').addClass('static-thumbnails');

                $page.find('.thumbnail-item').on('click', function () {
                    var idx = $(this).index();
                    $main.slick('slickGoTo', idx);
                });
                $page.find('.thumbnail-item').eq(0).addClass('active-thumb');
                $main.on('beforeChange', function (event, slick, currentSlide, nextSlide) {
                    $page.find('.thumbnail-item').removeClass('active-thumb');
                    $page.find('.thumbnail-item').eq(nextSlide).addClass('active-thumb');
                });

                $main.on('afterChange', function () {
                    initMetalMagnify();
                });
            }

            initMetalMagnify();
        });
    </script>
    <script>
        $(document).on('click', '.metal-tag-detail-page .toggle-favorite', function () {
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
@endpush
