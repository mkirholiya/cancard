@extends('layouts.frontend')

@section('title', $categorydetail->metatitle ?: $categorydetail->name)

@section('metakeywords', $categorydetail->metakeywords ?? '')

@section('description', $categorydetail->metadescription ?? '')

@section('banner_image', $categorydetail->banner ? ($categorydetail->banner && Storage::disk()->exists('uploads/categorybanner/' . $categorydetail->banner) ? Storage::disk()->url('uploads/categorybanner/' . $categorydetail->banner) : asset('storage/uploads/categorybanner/' . $categorydetail->banner)) : '')

@section('sharingmetatag')
<script type="application/ld+json">
@php
    // Clean and prepare manual JSON-LD
    $manualJsonLd = '';
    if (!empty($categorydetail->manual_json_ld)) {
        $manualJsonLd = $categorydetail->manual_json_ld;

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
    {!! $manualJsonLd !!}
@else
    {
        "@context": "https://schema.org",
        "@type": "Category",
        "name": "{{ $categorydetail->name }}",
        "image": "{{ asset('storage/uploads/categorybanner/'.$categorydetail->banner) }}",
        "description": "{{ strip_tags($categorydetail->description) }}",
        "brand": {
            "@type": "Organization",
            "name": "Cancard"
        }
    }
@endif
</script>@endsection

@section('content')

@php
    $storageDisk = config('filesystems.default', 'public');
    $defaultProductImage = asset('assets/images/product-default.jpg');
    $bannerImage = $categorydetail->banner && Storage::disk()->exists('uploads/categorybanner/' . $categorydetail->banner)
        ? Storage::disk()->url('uploads/categorybanner/' . $categorydetail->banner)
        : asset('frontend/img/slide3.jpg');
    $bannerAlt = $categorydetail->banneralttext
        ?: ($categorydetail->metatitle ?: $categorydetail->name);
@endphp

<!-- Category Banner -->
<section class="hero-banner text-white"
    style="background: linear-gradient(rgba(0,0,0,.5), rgba(0,0,0,.5)),
           url('{{ $bannerImage }}');
           background-size: cover;
           background-position: center;
           min-height: 260px;">
    <div class="container h-100 d-flex flex-column justify-content-center">
        @include('frontend.body.breadcrumbs')

        <h1 class="font-weight-bold mb-2">
            {{ $categorydetail->name }}
        </h1>

        @if($categorydetail->shortdescription)
            <p class="lead mb-0">
                {{ $categorydetail->shortdescription }}
            </p>
        @endif
    </div>
</section>

<!-- Category Description -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                {!! $categorydetail->description !!}
            </div>
        </div>
    </div>
</section>

<!-- Product Listing -->
<section class="py-5">
    <div class="container">
        <div class="row">

            @foreach($productlist as $product)
                @php
                    $productImgAlt = $product->productimagealttext
                        ?: ($product->metatitle ?: $product->productname);

                    $thumbnailPath = 'uploads/product-thumbnail/' . $product->productimage;
                    $fallbackPath  = 'uploads/product/' . $product->productimage;
                    if ($product->productimage && Storage::disk()->exists($thumbnailPath)) {
                        $productImage = Storage::disk()->url($thumbnailPath);
                    } elseif ($product->productimage && Storage::disk()->exists($fallbackPath)) {
                        $productImage = Storage::disk()->url($fallbackPath);
                    } else {
                        $productImage = $defaultProductImage;
                    }
                @endphp

                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm product-card">
                        <a href="{{ route('productdetail', ['slug' => $product->slug]) }}">
                            <img src="{{ $productImage }}" class="card-img-top img-fluid" alt="{{ $productImgAlt }}" width="300" height="300">
                        </a>

                        <div class="card-body text-center">
                            <h6 class="card-title mb-0">
                                {{ $product->productname }}
                            </h6>
                        </div>
                        <div class="bg-transparent border-0 text-center pb-4">
                            <a href="{{ route('productdetail', ['slug' => $product->slug]) }}" class="btn btn-primary rounded-pill px-4">
                                View Product
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        <!-- Pagination -->
        <div class="row">
            <div class="col-12 d-flex justify-content-center mt-4">
                {!! $productlist->onEachSide(2)->links('pagination::bootstrap-custom', ['rounded' => true]) !!}
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
@if(isset($categoryFaqs) && count($categoryFaqs) > 0)
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="text-center mb-4">Frequently Asked Questions</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="accordion" id="faqAccordion">
                    @foreach ($categoryFaqs as $index => $faq)
                        <div class="card mb-3">
                            <div class="card-header" id="faqHeading{{ $index }}">
                                <h5 class="mb-0">
                                    <button class="btn btn-link w-100 text-left text-decoration-none"
                                            type="button"
                                            data-toggle="collapse"
                                            data-target="#faqCollapse{{ $index }}"
                                            aria-expanded="false"
                                            aria-controls="faqCollapse{{ $index }}">
                                        <span class="faq-number mr-2 text-primary font-weight-bold">Q{{ $index + 1 }}</span>
                                        {{ $faq->question }}
                                        <i class="icon-plus float-right faq-toggle-icon"></i>
                                    </button>
                                </h5>
                            </div>
                            <div id="faqCollapse{{ $index }}"
                                 class="collapse"
                                 aria-labelledby="faqHeading{{ $index }}"
                                 data-parent="#faqAccordion">
                                <div class="card-body">
                                    <p class="mb-0">{{ $faq->answer }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

@endsection

@push('styles')
<style>
    .hero-banner {
        display: flex;
        align-items: center;
    }

    .product-card img {
        transition: transform .3s ease;
    }

    .product-card:hover img {
        transform: scale(1.05);
    }

    nav[aria-label="breadcrumb"] a,
    .breadcrumb-item.active,
    .breadcrumb-item + .breadcrumb-item::before {
        color: #fff !important;
    }
    .product-card {
        overflow: hidden;
    }

    /* FAQ Accordion Styles */
    .accordion .card {
        border: 1px solid #e3e6f0;
        border-radius: 8px;
    }

    .accordion .card-header {
        background-color: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
        border-radius: 8px 8px 0 0 !important;
    }

    .accordion .btn-link {
        color: #3a3a3a;
        font-weight: 500;
        font-size: 16px;
        padding: 15px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .accordion .btn-link:hover {
        color: #007bff;
        text-decoration: none;
    }

    .accordion .btn-link.collapsed {
        color: #3a3a3a;
    }

    .faq-number {
        min-width: 30px;
        font-size: 14px;
    }

    .faq-toggle-icon {
        font-size: 12px;
        margin-left: auto;
        transition: all 0.3s ease;
    }

    .accordion .card-body {
        padding: 20px;
        background-color: #fff;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    $(document).on('show.bs.collapse', '[data-parent="#faqAccordion"]', function() {
        var $button = $('[data-target="#' + $(this).attr('id') + '"]');
        var $icon = $button.find('.faq-toggle-icon');
        $icon.removeClass('icon-plus').addClass('icon-minus');
    });

    $(document).on('hide.bs.collapse', '[data-parent="#faqAccordion"]', function() {
        var $button = $('[data-target="#' + $(this).attr('id') + '"]');
        var $icon = $button.find('.faq-toggle-icon');
        $icon.removeClass('icon-minus').addClass('icon-plus');
    });
});
</script>
@endpush
