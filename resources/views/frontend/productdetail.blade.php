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
    <?php $exists = Storage::disk('public')->exists('/uploads/product-thumbnail/' . $productdetails->productimage); ?>
    @if ($exists && $productdetails->productimage != null)
        <meta property="og:image" content="{{ asset('storage/uploads/product-thumbnail/' . $productdetails->productimage) }}" />
    @else
        <meta property="og:image" content="{{ asset('storage/uploads/product/' . $productdetails->productimage) }}" />
    @endif
    <meta property="og:url" content="{{ route('productdetail', $productdetails->slug) }}" />
    <meta property="og:description" content="{{ $productdetails->metadescription }}" />

    <script type="application/ld+json">
    @php
        // Clean and prepare manual JSON-LD
        $manualJsonLd = '';
        if (!empty($productdetails->manual_json_ld)) {
            $manualJsonLd = $productdetails->manual_json_ld;

            // Clean up the JSON string
            if (is_string($manualJsonLd)) {
                // Remove extra quotes and whitespace
                $manualJsonLd = trim($manualJsonLd, " \t\n\r");

                // Fix if JSON is wrapped in extra quotes
                if ((substr($manualJsonLd, 0, 1) === '"' && substr($manualJsonLd, -1) === '"') ||
                    (substr($manualJsonLd, 0, 1) === "'" && substr($manualJsonLd, -1) === "'")) {
                    $manualJsonLd = substr($manualJsonLd, 1, -1);
                }

                // Fix escaped newlines and quotes
                $manualJsonLd = str_replace(['\r\n', '\\"'], ["", '"'], $manualJsonLd);
            } else {
                $manualJsonLd = json_encode($manualJsonLd);
            }
        }
    @endphp

    @if(!empty($manualJsonLd))

        @if(!Request::is('product/*'))
            {!! $manualJsonLd !!}
        @endif

    @else
        {!! json_encode([
            "@context" => "https://schema.org",
            "@type" => "Product",
            "name" => $productdetails->productname,
            "image" => asset('storage/uploads/product/'.$productdetails->productimage),
            "description" => strip_tags(html_entity_decode($productdetails->shortdescription)),
            "brand" => [
                "@type" => "Organization",
                "name" => "Cancard"
            ]
        ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
    @endif
</script>
@stop

@section('content')
    <div class="container pt-4 pb-5">
        <div class="myprocancard mainheader">
            <div class="ps-page--product ps-page--product1">
                <div class="container">
                    <div class="ps-page__content">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <div class="ps-product--detail bg-white rounded">
                                    <div class="row">
                                        <div class="col-12 col-xl-6">
                                            <div class="ps-product--gallery">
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
                                                        <?php $exists = Storage::disk('public')->exists('/uploads/product/' . $productdetails->productimage); ?>
                                                        @if ($exists && $productdetails->productimage != null)
                                                            <div class="slide">
                                                                <div class="magnify-wrapper">
                                                                    <img class="img-fluid magnify-image"
                                                                        src="{{ asset('storage/uploads/product/' . $productdetails->productimage) }}"
                                                                        data-magnify-src="{{ asset('storage/uploads/product/' . $productdetails->productimage) }}"
                                                                        alt="{{ $imgtitle }}" />
                                                                    <div class="magnify-lens"></div>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <div class="slide">
                                                                <div class="magnify-wrapper">
                                                                    <img class="img-fluid magnify-image"
                                                                        src="{{ asset('frontend/img/public/images/defaultproduct.jpg') }}"
                                                                        data-magnify-src="{{ asset('frontend/img/public/images/defaultproduct.jpg') }}"
                                                                        alt="{{ $imgtitle }}">
                                                                    <div class="magnify-lens"></div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @else
                                                        @foreach ($productgallery as $productimg)
                                                            <?php $exists = Storage::disk('public')->exists('/uploads/product/' . $productimg->imagename); ?>
                                                            @if ($exists && $productimg->imagename != null)
                                                                <div class="slide">
                                                                    <div class="magnify-wrapper">
                                                                        <img class="img-fluid magnify-image"
                                                                            src="{{ asset('storage/uploads/product/' . $productimg->imagename) }}"
                                                                            data-magnify-src="{{ asset('storage/uploads/product/' . $productimg->imagename) }}"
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

                                                <!-- Thumbnail Slider -->
                                                <div class="d-flex justify-content-center flex-wrap p-3">
                                                    @if ($productgallery->isEmpty())
                                                        <?php $exists = Storage::disk('public')->exists('/uploads/product/' . $productdetails->productimage); ?>
                                                        @if ($exists && $productdetails->productimage != null)
                                                            <div class="p-2 cursor-pointer thumbnail-item">
                                                                <img class="img-fluid"
                                                                    src="{{ asset('storage/uploads/product/' . $productdetails->productimage) }}"
                                                                    alt="{{ $imgtitle }}" />
                                                            </div>
                                                        @else
                                                            <div class="p-2 cursor-pointer thumbnail-item">
                                                                <img class="img-fluid"
                                                                    src="{{ asset('frontend/img/public/images/defaultproduct.jpg') }}"
                                                                    alt="{{ $imgtitle }}">
                                                            </div>
                                                        @endif
                                                    @else
                                                        @foreach ($productgallery as $productimg)
                                                            <?php $exists = Storage::disk('public')->exists('/uploads/product/' . $productimg->imagename); ?>
                                                            @if ($exists && $productimg->imagename != null)
                                                                <div class="p-2 cursor-pointer thumbnail-item">
                                                                    <img class="img-fluid"
                                                                        src="{{ asset('storage/uploads/product/' . $productimg->imagename) }}"
                                                                        alt="{{ $imgtitle }}" />
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-xl-6">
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

                                                <div class="ps-product__desc">
                                                    {!! $productdetails->shortdescription !!}
                                                </div>
                                                <div class="ps-product__meta my-4">
                                                    @if (!$productoptions->isEmpty())
                                                        @php
                                                            $productdetails->price = $productoptions[0]->price;
                                                            $productdetails->discountprice =
                                                                $productoptions[0]->discountprice;
                                                        @endphp
                                                    @endif
                                                    @auth

                                                        @if (!$productdetails->hideprice)
                                                            @if ($productdetails->discountprice != '')
                                                                <span class="ps-product__price sale text-primary h3" id="productdiscountprice" translate="no">
                                                                    {{ formatAmount($productdetails->discountprice) }}
                                                                </span>
                                                                <span class="ps-product__del text-decoration-line-through h4 text-secondary" id="productprice" translate="no">
                                                                    {{ formatAmount($productdetails->price) }}
                                                                </span>
                                                            @else
                                                                <span class="ps-product__price sale text-decoration-line-through h4 text-secondary" id="productprice" translate="no">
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
                                                                <span class="ps-product__price sale text-primary h3" id="productprice" translate="no">
                                                                    {{ formatAmount($displayPrice) }}
                                                                </span>
                                                            @else
                                                                <span class="ps-product__price sale text-primary h3" id="productdiscountprice" translate="no">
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
                                                        novalidate>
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
                                                                        data-discountprice="{{ $productoption->discountprice }}">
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
                                                                    min="1" required>
                                                                <div class="invalid-feedback">
                                                                    Please enter a valid quantity.
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="detailactionbtn d-flex gap-3">
                                                            @auth
                                                                @if (!$productdetails->hideprice)
                                                                    <button type="button" class="btn btn-primary btn-lg px-4 mr-2"
                                                                        onclick="addToCart({{ $productdetails->id }}, $('#qty').val() || 1)">
                                                                        <i class="fas fa-shopping-bag me-2"></i> Add to Cart
                                                                    </button>
                                                                @endif
                                                            @endauth
                                                            @guest
                                                                @if (!$productdetails->hideprice)
                                                                    <button type="button" class="btn btn-primary btn-lg px-4 mr-2"
                                                                        onclick="addToCart({{ $productdetails->id }}, $('#qty').val() || 1)">
                                                                        <i class="fas fa-shopping-bag me-2"></i> Add to Cart
                                                                    </button>
                                                                @endif
                                                            @endguest
                                                            <button type="button" class="btn btn-primary btn-lg px-4"
                                                                onclick="addToQuote()">
                                                                Get A Quote
                                                            </button>
                                                        </div>
                                                        <div class="mt-3 d-flex">
                                                            <a href="{{ route('cart') }}" class="text-primary text-decoration-none" id="go-to-cart" data-productdetailid="{{ $productdetails->id }}" style="display: {{ $globalcartitems->contains('productid', $productdetails->id) ? 'block' : 'none' }};">
                                                                <i class="fas fa-shopping-cart me-1"></i> Go to cart
                                                            </a>
                                                            <a href="{{ route('requestquotelist') }}" class="text-primary text-decoration-none ml-4" id="go-to-my-quotes" style="display: {{ $globalquoteitems->contains('productid', $productdetails->id) ? 'block' : 'none' }};">
                                                                <i class="fas fa-file-alt me-1"></i> Go to my quotes
                                                            </a>
                                                        </div>
                                                        @if ($productdetails->englishbrochure != '' || $productdetails->frenchbrochure != '')
                                                            <div class="download-btn-block mt-4 d-flex gap-2">
                                                                <?php $exists = Storage::disk('public')->exists('/uploads/product/brochure/en/' . $productdetails->englishbrochure); ?>
                                                                @if ($exists && $productdetails->englishbrochure != null)
                                                                    <a href="{{ asset('storage/uploads/product/brochure/en/' . $productdetails->englishbrochure) }}"
                                                                        target="_blank" class="btn btn-outline-primary">
                                                                        <i class="fas fa-file-pdf me-2"></i> English Brochure
                                                                    </a>
                                                                @endif
                                                                <?php $exists = Storage::disk('public')->exists('/uploads/product/brochure/fr/' . $productdetails->frenchbrochure); ?>
                                                                @if ($exists && $productdetails->frenchbrochure != null)
                                                                    <a href="{{ asset('storage/uploads/product/brochure/fr/' . $productdetails->frenchbrochure) }}"
                                                                        target="_blank" class="btn btn-outline-primary">
                                                                        <i class="fas fa-file-pdf me-2"></i> French Brochure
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
                                                <h5 class="mb-3">Share This Product:</h5>
                                                <ul class="ps-social ps-social--color list-unstyled d-flex gap-2">
                                                    <!-- Facebook Social Media -->
                                                    <li>
                                                        <a class="ps-social__link facebook"
                                                            href="http://www.facebook.com/sharer.php?u=<?= $site_url ?>"
                                                            target="_blank" tittle="Facebook">
                                                            <span class="fa-stack lead">
                                                                <i class="fas fa-circle fa-stack-2x"></i>
                                                                <i class="fab fa-facebook-f fa-stack-1x fa-inverse"></i>
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li class="ps-social__linkedin">
                                                        <a class="ps-social__link linkedin"
                                                            href="http://www.linkedin.com/shareArticle?mini=true&amp;url=<?= $site_url ?>"
                                                            target="_blank" tittle="Linkedin">
                                                            <span class="fa-stack lead">
                                                                <i class="fas fa-circle fa-stack-2x"></i>
                                                                <i class="fab fa-linkedin-in fa-stack-1x fa-inverse"></i>
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="ps-social__link twitter"
                                                            href="https://twitter.com/share?url=<?= $site_url ?>&amp;text=<?= $sharemetadescription ?>;hashtags=Cancard"
                                                            tittle="Twitter">
                                                            <span class="fa-stack lead">
                                                                <i class="fas fa-circle fa-stack-2x"></i>
                                                                <i class="fab fa-x-twitter fa-stack-1x fa-inverse"></i>
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li class="ps-social__email">
                                                        <a class="ps-social__link envelope"
                                                            href="mailto:?Subject=<?= $site_title ?>&amp;Body=I%20saw%20this%20and%20thought%20of%20you!%20 <?= $site_url ?>"
                                                            tittle="Email">
                                                            <span class="fa-stack lead">
                                                                <i class="fas fa-circle fa-stack-2x"></i>
                                                                <i class="fa fa-envelope fa-stack-1x fa-inverse"></i>
                                                            </span>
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
                                                                {!! $productdetails->longdescription !!}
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
                                                       <p class="alert alert-info"><i class="fa fa-info-circle"></i> This product has no reviews yet. </p></div>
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
                                                    <?php $exists = Storage::disk('public')->exists('/uploads/product-thumbnail/' . $relatedproduct->productimage); ?>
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
                                                            src="{{ asset('storage/uploads/product-thumbnail/' . $relatedproduct->productimage) }}"
                                                            alt="{{ $imgtitle }}" />
                                                    @else
                                                        <img class="img-fluid"
                                                            src="{{ asset('storage/uploads/product/' . $relatedproduct->productimage) }}"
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
        $(document).ready(function() {
            // Initialize main product slider
            $('.product-slider').slick({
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

            // Don't initialize thumbnail slider as slick - keep it static
            $('.d-flex.justify-content-center.flex-wrap').addClass('static-thumbnails');

            // Handle thumbnail clicks
            $('.thumbnail-item').on('click', function() {
                var slideIndex = $(this).index();
                $('.product-slider').slick('slickGoTo', slideIndex);
            });

            // Set initial active thumbnail
            $('.thumbnail-item').eq(0).addClass('active-thumb');

            // Update active thumbnail on slide change
            $('.product-slider').on('beforeChange', function(event, slick, currentSlide, nextSlide) {
                $('.thumbnail-item').removeClass('active-thumb');
                $('.thumbnail-item').eq(nextSlide).addClass('active-thumb');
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

                    wrapper.on('mouseenter', function() {
                        currentMagnifyWrapper = wrapper;
                        currentLens = lens;
                        currentResult = result;
                        currentImg = img;

                        const magnifySrc = img.data('magnify-src') || img.attr('src');
                        result.html('<img src="' + magnifySrc + '" />');
                        result.show();
                        lens.show();
                    });

                    wrapper.on('mouseleave', function() {
                        lens.hide();
                        result.hide();
                        currentMagnifyWrapper = null;
                        currentLens = null;
                        currentResult = null;
                        currentImg = null;
                    });

                    wrapper.on('mousemove', function(e) {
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

            // Re-initialize when slider changes
            $('.product-slider').on('afterChange', function() {
                initMagnify();
            });
        });
    </script>
@endpush



@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <style>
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

        .static-thumbnails .thumbnail-item img {
            width: 80px;
            height: 80px;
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
