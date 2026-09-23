@extends('layouts.frontend')
@section('title', 'Search Results - CANCARD INC.')
@section('description', 'Search results for products on CANCARD INC. Find ID card printers, plastic card embossers, metal tag embossers, PVC cards, and more.')
@section('content')

    <!-- Registration Benefits Banner -->
    <section class="py-4"
        style="background: linear-gradient(135deg, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.5)), url({{ URL::asset('frontend/img/slide2.jpg') }}); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="text-white">
                        @if($products->total() > 0)
                            <h4 class="mb-1 font-weight-bold text-white"><i class="icon-search mr-2 text-warning"></i>Search Results ({{ $products->total() }})</h4>
                            <p class="text-white small mb-2">Showing products matching "<span class="text-warning font-weight-semibold">{{ $searchterm }}</span>".</p>
                        @else
                            <h4 class="mb-1 font-weight-bold text-white"><i class="icon-search mr-2 text-warning"></i>Search: "{{ $searchterm }}"</h4>
                            <p class="text-white small mb-2">No direct matches found, but explore suggestions & recommended solutions below.</p>
                        @endif
                        <div class="row">
                            <div class="col-6">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="icon-check-circle mr-2 text-success small"></i>
                                    <span class="small">Quality products</span>
                                </div>
                                <div class="d-flex align-items-center mb-1">
                                    <i class="icon-check-circle mr-2 text-success small"></i>
                                    <span class="small">Expert guidance</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="icon-check-circle mr-2 text-success small"></i>
                                    <span class="small">Fast shipping</span>
                                </div>
                                <div class="d-flex align-items-center mb-1">
                                    <i class="icon-check-circle mr-2 text-success small"></i>
                                    <span class="small">30+ years experience</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="d-flex flex-column align-items-center gap-1">
                        <a href="{{ route('register') }}" class="btn btn-warning btn-sm px-3 mb-3">
                            <i class="icon-user-plus mr-1"></i>Register Now
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3 mb-1">
                            <i class="icon-sign-in-alt mr-1"></i>Login
                        </a>

                        <a href="{{ route('register') }}" class="text-white text-decoration-none small learn-more-link">
                            Learn More <i class="icon-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container my-3">
        <section>
            <div class="row">
                <!-- Search Results Listing -->
                <div class="col-12 col-md-12">
                    <div class="my-4">
                        <!-- Results Count -->
                        {{-- <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <span class="results-count">
                                    <i class="icon-search mr-2"></i>{{ count($products) }} Products Found
                                </span>
                            </div>
                        </div> --}}
                        @if(!empty($correction) && strtolower($correction) !== strtolower($searchterm))
                            <div class="typo-correction-notice mb-4 p-3 rounded border bg-light shadow-sm" style="font-size: 15px; border-left: 4px solid #007bff !important;">
                                <h6 class="text-dark mb-0">
                                    Showing results for <strong class="text-primary font-italic">{{ $correction }}</strong>
                                </h6>
                                <p class="small my-0">
                                    <a href="{{ route('product.search', ['search' => $searchterm, 'exact' => 1]) }}" class="text-info font-weight-bold" >
                                        <span class="text-muted">Search instead for </span>
                                        {{ $searchterm }}
                                    </a>
                                </p>
                            </div>
                        @endif

                        <div class="row">
                            @forelse($products as $product)
                                <div class="col-12 col-md-3 mb-3">
                                    <div class="card h-100 p-3 rounded-lg position-relative">
                                        @if($product->istopproduct == '1')
                                            <span class="badge badge-primary position-absolute text-white" style="top: 10px; left: 10px; z-index: 2; font-size: 11px; padding: 4px 8px; border-radius: 4px; background-color: #0b5cab;">Featured</span>
                                        @endif
                                        <a href="{{route('productdetail',$product->slug)}}"
                                            class="text-decoration-none rounded-lg overflow-hidden px-2">
                                            <?php
                                            $exists = Storage::disk()->exists('/uploads/product-thumbnail/'.$product->productimage);
                                            if($product->productimagealttext!='')
                                                $imgtitle=$product->productimagealttext;
                                            else if($product->metatitle!='')
                                                $imgtitle=$product->metatitle;
                                            else
                                                $imgtitle=$product->productname;
                                            ?>
                                            @if($exists && $product->productimage!=NULL)
                                                <img src="{{ Storage::disk()->url('uploads/product-thumbnail/'.$product->productimage) }}"
                                                    class="card-img-top" alt="{{$imgtitle}}" />
                                            @else
                                                <img src="{{ Storage::disk()->url('uploads/product/'.$product->productimage) }}"
                                                    class="card-img-top" alt="{{$imgtitle}}" />
                                            @endif
                                        </a>
                                        <div class="card-body py-2 px-2">
                                            <a href="{{route('productdetail',$product->slug)}}">
                                                <h6 class="card-title mb-2 text-center">{{ $product->productname }}</h6>
                                            </a>
                                        </div>
                                        <div class="card-footer bg-transparent border-0 px-2 py-2 text-center">
                                            <a href="{{route('productdetail',$product->slug)}}"
                                                class="btn btn-primary rounded-pill px-3">
                                                View Product
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 py-2">
                                    <div class="px-4 py-md-4 text-center position-relative overflow-hidden">
                                        <!-- Ambient Background Glow -->
                                        <h4 class="text-dark mb-2">
                                            No products found for <span class="search-highlight">"{{ $searchterm }}"</span>
                                        </h4>
                                        <p class="empty-state-lead text-muted mx-auto mb-4">
                                            We couldn&apos;t find any exact products matching your search criteria.
                                            @if(!empty($isExact))
                                                <br>
                                                <a href="{{ route('product.search', ['search' => $searchterm]) }}" class="text-primary font-weight-bold" >Try modifying your keywords.</a>
                                            @endif
                                        </p>

                                        <!-- Interactive Refined Search Bar -->
                                        <div class="empty-search-box-container mx-auto mb-4">
                                            <form method="POST" action="{{ route('product.search') }}" id="emptyStateSearchForm" class="position-relative">
                                                @csrf
                                                <div class="empty-search-input-wrap d-flex align-items-center">
                                                    <div class="empty-search-icon-left pl-3 text-muted">
                                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                                                    </div>
                                                    <input type="text" name="search" id="emptySearchInput" class="form-control empty-search-input border-0 bg-transparent px-3 py-3" placeholder="Try a different product name, model, or category..." value="{{ $searchterm }}" autocomplete="off" required>
                                                    <div class="empty-search-actions d-flex align-items-center pr-2">
                                                        <button type="button" class="btn btn-link empty-voice-btn p-2 mr-1 text-muted" id="emptyVoiceBtn" data-toggle="tooltip" data-placement="bottom" title="Search by voice" aria-label="Search by voice">
                                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" x2="12" y1="19" y2="22"/></svg>
                                                        </button>
                                                        <button class="btn btn-primary rounded-pill px-4 font-weight-bold empty-submit-btn d-flex align-items-center" type="submit">
                                                            <span>Search</span>
                                                            <svg class="ml-1" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>

                                            <!-- Quick Suggestion Keywords -->
                                            <div class="quick-keywords-row mt-3 d-flex align-items-center justify-content-center flex-wrap" style="gap: 8px;">
                                                <span class="text-muted small font-weight-bold text-uppercase mr-1" style="font-size: 11px; letter-spacing: 0.5px;">Quick Searches:</span>
                                                <a href="{{ route('product.search', ['search' => 'Printer']) }}" class="quick-tag-chip">Card Printers</a>
                                                <a href="{{ route('product.search', ['search' => 'Embosser']) }}" class="quick-tag-chip">Card Embossers</a>
                                                <a href="{{ route('product.search', ['search' => 'Ribbon']) }}" class="quick-tag-chip">Color Ribbons</a>
                                                <a href="{{ route('product.search', ['search' => 'Wristband']) }}" class="quick-tag-chip">Wristbands</a>
                                                <a href="{{ route('product.search', ['search' => 'Cart']) }}" class="quick-tag-chip">Med Carts</a>
                                                <a href="{{ route('product.search', ['search' => 'Cleaning']) }}" class="quick-tag-chip">Cleaning Kits</a>
                                            </div>
                                        </div>

                                        <!-- 3 Interactive Suggestion Cards Grid -->
                                        <div class="row text-left mt-5 mb-4 justify-content-center">
                                            <!-- Card 1 -->
                                            <div class="col-12 col-md-4 mb-3">
                                                <div class="h-100 p-4 rounded-xl suggestion-card-box suggestion-card-blue">
                                                    <div class="suggestion-card-header d-flex align-items-center mb-3">
                                                        <div class="suggestion-icon-wrap icon-wrap-blue mr-3 d-flex align-items-center justify-content-center">
                                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                <path d="m4.5 12.75 6 6 9-13.5"/>
                                                            </svg>
                                                        </div>
                                                        <h6 class="mb-0 font-weight-bold text-dark suggestion-card-title">Check Your Spelling</h6>
                                                    </div>
                                                    <p class="suggestion-card-text text-muted mb-3">
                                                        Check for minor typos, omit special characters, or try using broader keywords (e.g. search <em>"printer"</em> instead of a long serial code).
                                                    </p>
                                                    <div class="suggestion-tip-pill text-primary small font-weight-semibold">
                                                        <i class="icon-info-circle mr-1"></i> Tip: Use fewer, general terms
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card 2 -->
                                            <div class="col-12 col-md-4 mb-3">
                                                <div class="h-100 p-4 rounded-xl suggestion-card-box suggestion-card-green">
                                                    <div class="suggestion-card-header d-flex align-items-center mb-3">
                                                        <div class="suggestion-icon-wrap icon-wrap-green mr-3 d-flex align-items-center justify-content-center">
                                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                <rect width="7" height="7" x="3" y="3" rx="1"/>
                                                                <rect width="7" height="7" x="14" y="3" rx="1"/>
                                                                <rect width="7" height="7" x="14" y="14" rx="1"/>
                                                                <rect width="7" height="7" x="3" y="14" rx="1"/>
                                                            </svg>
                                                        </div>
                                                        <h6 class="mb-0 font-weight-bold text-dark suggestion-card-title">Browse Categories</h6>
                                                    </div>
                                                    <p class="suggestion-card-text text-muted mb-3">
                                                        Explore our structured catalog of card embossers, healthcare carts, patient wristbands, and certified printing supplies.
                                                    </p>
                                                    <a href="{{ route('allproductscategory') }}" class="suggestion-action-link text-success font-weight-bold small d-inline-flex align-items-center">
                                                        <span>Browse full catalog</span>
                                                        <svg class="ml-1" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                                    </a>
                                                </div>
                                            </div>

                                            <!-- Card 3 -->
                                            <div class="col-12 col-md-4 mb-3">
                                                <div class="h-100 p-4 rounded-xl suggestion-card-box suggestion-card-amber">
                                                    <div class="suggestion-card-header d-flex align-items-center mb-3">
                                                        <div class="suggestion-icon-wrap icon-wrap-amber mr-3 d-flex align-items-center justify-content-center">
                                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                                            </svg>
                                                        </div>
                                                        <h6 class="mb-0 font-weight-bold text-dark suggestion-card-title">Speak with a Specialist</h6>
                                                    </div>
                                                    <p class="suggestion-card-text text-muted mb-3">
                                                        Searching for a discontinued model, custom hardware configuration, or bulk contract pricing? Our team can source it.
                                                    </p>
                                                    <a href="tel:+18559491110" class="suggestion-action-link text-warning-dark font-weight-bold small d-inline-flex align-items-center">
                                                        <span>Call Toll-Free: 855-949-1110</span>
                                                        <svg class="ml-1" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Top Category Discovery Cloud -->
                                        @if(isset($categories) && $categories->count() > 0)
                                            <div class="empty-category-discovery pt-4 mt-2 border-top">
                                                <span class="discovery-section-label d-block text-muted font-weight-bold text-uppercase mb-3" style="font-size: 11.5px; letter-spacing: 0.8px;">
                                                    Explore Popular Products
                                                </span>
                                                <div class="d-flex flex-wrap justify-content-center" style="gap: 10px;">
                                                    @foreach($categories->where('parentid', null)->take(8) as $cat)
                                                        <a href="{{ route('categorydetail', $cat->slug) }}" class="category-pill-chip">
                                                            <span>{{ $cat->name }}</span>
                                                            <svg class="ml-1 cat-arrow-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Featured & Recommended Products Showcase -->
                                    @if(isset($featuredProducts) && $featuredProducts->count() > 0)
                                        <div class="featured-showcase-wrapper mt-5 pt-3">
                                            <div class="d-flex align-items-center justify-content-between mb-4 pb-2">
                                                <div>
                                                    <h4 class="font-weight-bold mb-1 text-dark d-flex align-items-center">
                                                        Recommended & Featured Solutions
                                                    </h4>
                                                    <p class="text-muted small mb-0">Top-rated industrial, healthcare, and card systems chosen by our customers</p>
                                                </div>
                                                <a href="{{ route('allproductscategory') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 font-weight-bold d-none d-sm-inline-flex align-items-center">
                                                    <span>View Full Catalog</span>
                                                    <i class="icon-arrow-right ml-1"></i>
                                                </a>
                                            </div>
                                            <div class="row">
                                                @foreach($featuredProducts as $product)
                                                    <div class="col-12 col-sm-6 col-md-3 mb-4">
                                                        <div class="card h-100 p-3 rounded-xl position-relative border featured-product-card">
                                                            <span class="badge badge-featured position-absolute text-white">
                                                                <span class="mr-1">&#9733;</span> Featured
                                                            </span>
                                                            <a href="{{ route('productdetail', $product->slug) }}" class="text-decoration-none rounded-lg overflow-hidden px-2 d-flex align-items-center justify-content-center featured-img-container" style="height: 175px;">
                                                                @php
                                                                    $exists = Storage::disk()->exists('/uploads/product-thumbnail/' . $product->productimage);
                                                                    $imgtitle = $product->productimagealttext ?: ($product->metatitle ?: $product->productname);
                                                                @endphp
                                                                @if($exists && $product->productimage != null)
                                                                    <img src="{{ Storage::disk()->url('uploads/product-thumbnail/' . $product->productimage) }}" class="card-img-top featured-card-img" alt="{{ $imgtitle }}" />
                                                                @else
                                                                    <img src="{{ Storage::disk()->url('uploads/product/' . $product->productimage) }}" class="card-img-top featured-card-img" alt="{{ $imgtitle }}" />
                                                                @endif
                                                            </a>
                                                            <div class="card-body py-3 px-2 text-center d-flex flex-column justify-content-between">
                                                                <a href="{{ route('productdetail', $product->slug) }}" class="text-decoration-none text-dark">
                                                                    <h6 class="card-title mb-2 font-weight-bold featured-prod-title" title="{{ $product->productname }}">{{ $product->productname }}</h6>
                                                                </a>
                                                            </div>
                                                            <div class="card-footer bg-transparent border-0 px-2 pb-2 pt-0 text-center">
                                                                <a href="{{ route('productdetail', $product->slug) }}" class="btn btn-outline-primary btn-sm rounded-pill px-4 font-weight-bold featured-view-btn d-inline-flex align-items-center justify-content-center w-100">
                                                                    <span>View Product</span>
                                                                    <i class="icon-arrow-right ml-1"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforelse
                        </div>
                        <!-- Pagination -->
                        @if($products->hasPages())
                            <div class="mt-4 d-flex justify-content-center">
                                {!! $products->onEachSide(2)->links('pagination::bootstrap-custom', ['rounded' => true]) !!}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </div>

@endsection
@push('styles')
    <style>
        .page-link {
            color: var(--blue-600);
        }

        .list-group-item.active {
            background-color: var(--blue-600);
        }

        .list-group-item.active a {
            color: #fff !important;
        }

        .category-item.active {
            background: linear-gradient(135deg, #e9f4ff 0%, #E6F3FF 100%);
            color: #0066cc;
        }

        .results-count {
            background: linear-gradient(135deg, #e9f4ff 0%, #E6F3FF 100%);
            color: #0066cc;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            border: 2px solid #e8f4f8;
            font-family: 'Inter', sans-serif;
        }

        /* Product tile hover effect */
        .card.h-100 {
            transition: all 0.25s ease;
        }

        .card.h-100:hover {
            background-color: #f8fbff;
            border-color: #0066cc;
            transform: translateY(-6px);
        }

        .card.h-100:hover .card-title {
            color: #0066cc;
        }

        .rounded-lg {
            border-radius: 1rem !important;
        }

        .rounded-xl {
            border-radius: 16px !important;
        }

        .learn-more-link .icon-arrow-right{
            transition: all 0.25s ease;
        }
        .learn-more-link:hover .icon-arrow-right {
            transform: translateX(3px);
        }

        /* -------------------------------------------------------------
           Impressive Empty Search State Styling
        ------------------------------------------------------------- */
        .empty-state-card {
            border-radius: 20px !important;
            border: 1px solid #e2e8f0;
            box-shadow: 0 12px 35px -8px rgba(11, 92, 171, 0.08), 0 2px 6px rgba(0, 0, 0, 0.02) !important;
            background: #ffffff;
        }

        .empty-state-ambient-glow {
            position: absolute;
            top: -120px;
            left: 50%;
            transform: translateX(-50%);
            width: 520px;
            height: 320px;
            background: radial-gradient(ellipse, rgba(11, 92, 171, 0.08) 0%, rgba(11, 92, 171, 0.015) 55%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* Animated Radar Pulse */
        .empty-radar-wrapper {
            position: relative;
            width: 86px;
            height: 86px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .radar-pulse {
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            border: 2px solid rgba(11, 92, 171, 0.4);
            pointer-events: none;
        }

        .radar-pulse-1 {
            animation: radarWave 2.8s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
        }

        .radar-pulse-2 {
            animation: radarWave 2.8s cubic-bezier(0.215, 0.61, 0.355, 1) infinite 1.4s;
        }

        @keyframes radarWave {
            0% {
                transform: scale(0.85);
                opacity: 0.85;
            }
            100% {
                transform: scale(1.65);
                opacity: 0;
            }
        }

        .radar-core-circle {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0b5cab 0%, #00458a 100%);
            color: #ffffff;
            box-shadow: 0 10px 24px -2px rgba(11, 92, 171, 0.42);
            z-index: 1;
        }

        .empty-radar-svg {
            animation: radarSway 4s ease-in-out infinite alternate;
        }

        @keyframes radarSway {
            0% {
                transform: rotate(-6deg) scale(0.97);
            }
            100% {
                transform: rotate(6deg) scale(1.03);
            }
        }

        /* Pill Badge */
        .empty-badge-pill {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 50px;
            padding: 5px 14px;
            font-size: 11.5px;
            font-weight: 700;
            color: #475569;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .empty-badge-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #ef4444;
            display: inline-block;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
            animation: dotBlink 2s infinite;
        }

        @keyframes dotBlink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        .empty-state-heading {
            font-size: 1.85rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        .search-highlight {
            color: #0b5cab;
            background: #eef6ff;
            padding: 2px 10px;
            border-radius: 8px;
            border: 1px solid #d0e4f7;
            display: inline-block;
        }

        .empty-state-lead {
            max-width: 640px;
            font-size: 15px;
            line-height: 1.6;
            color: #64748b;
        }

        /* Inline Refined Search Box */
        .empty-search-box-container {
            max-width: 600px;
        }

        .empty-search-input-wrap {
            background: #ffffff;
            border: 2px solid #e2e8f0;
            border-radius: 50px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            transition: all 0.25s ease;
        }

        .empty-search-input-wrap:focus-within {
            border-color: #0b5cab;
            box-shadow: 0 8px 25px rgba(11, 92, 171, 0.16);
        }

        .empty-search-input {
            font-size: 14.5px;
            font-weight: 500;
            color: #1e293b;
        }

        .empty-search-input:focus {
            box-shadow: none;
            outline: none;
        }

        .empty-voice-btn {
            color: #64748b;
            border-radius: 50%;
            transition: all 0.2s ease;
            text-decoration: none !important;
        }

        .empty-voice-btn:hover {
            color: #0b5cab;
            background: #eff6ff;
        }

        .empty-voice-btn.listening {
            color: #ef4444;
            background: #fee2e2;
            animation: micPulse 1.2s infinite;
        }

        @keyframes micPulse {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.6); }
            70% { box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        .empty-submit-btn {
            background: linear-gradient(135deg, #0b5cab 0%, #0052a3 100%);
            border: none;
            font-size: 14px;
            padding-top: 9px;
            padding-bottom: 9px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(11, 92, 171, 0.28);
        }

        .empty-submit-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(11, 92, 171, 0.38);
        }

        .quick-tag-chip {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #475569;
            font-size: 12.5px;
            font-weight: 500;
            padding: 4px 13px;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .quick-tag-chip:hover {
            background: #0b5cab;
            border-color: #0b5cab;
            color: #ffffff;
            text-decoration: none;
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(11, 92, 171, 0.2);
        }

        /* 3 Suggestion Cards */
        .suggestion-card-box {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
            background: #ffffff;
        }

        .suggestion-card-blue:hover {
            border-color: #93c5fd;
            transform: translateY(-4px);
            box-shadow: 0 12px 28px -6px rgba(37, 99, 235, 0.12);
        }

        .suggestion-card-green:hover {
            border-color: #86efac;
            transform: translateY(-4px);
            box-shadow: 0 12px 28px -6px rgba(16, 185, 129, 0.12);
        }

        .suggestion-card-amber:hover {
            border-color: #fde68a;
            transform: translateY(-4px);
            box-shadow: 0 12px 28px -6px rgba(245, 158, 11, 0.12);
        }

        .suggestion-icon-wrap {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            flex-shrink: 0;
        }

        .icon-wrap-blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .icon-wrap-green {
            background: #ecfdf5;
            color: #059669;
        }

        .icon-wrap-amber {
            background: #fffbeb;
            color: #d97706;
        }

        .suggestion-card-title {
            font-size: 15px;
            letter-spacing: -0.2px;
        }

        .suggestion-card-text {
            font-size: 13.5px;
            line-height: 1.55;
        }

        .suggestion-tip-pill {
            background: #eff6ff;
            padding: 4px 10px;
            border-radius: 6px;
            display: inline-block;
            font-size: 12px;
        }

        .suggestion-action-link {
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .suggestion-action-link:hover {
            text-decoration: underline;
            transform: translateX(2px);
        }

        .text-warning-dark {
            color: #b45309 !important;
        }

        /* Category discovery cloud */
        .category-pill-chip {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 50px;
            padding: 7px 16px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
        }

        .category-pill-chip:hover {
            background: #eef6ff;
            border-color: #0b5cab;
            color: #0b5cab;
            text-decoration: none;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(11, 92, 171, 0.1);
        }

        .category-pill-chip .cat-arrow-icon {
            transition: transform 0.2s ease;
        }

        .category-pill-chip:hover .cat-arrow-icon {
            transform: translateX(2px);
        }

        /* Support Assistance Banner */
        .support-callout-banner {
            background: linear-gradient(135deg, #f0f7ff 0%, #e8f2fc 100%);
            border: 1px solid #cce3f8;
            box-shadow: 0 4px 16px rgba(11, 92, 171, 0.05);
        }

        .support-callout-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(11, 92, 171, 0.12);
            flex-shrink: 0;
        }

        /* Featured Showcase Section */
        .featured-badge-star {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #0b5cab;
            color: #ffd700;
            font-size: 13px;
        }

        .featured-product-card {
            transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
            border-color: #edf2f7;
            background: #ffffff;
            border-radius: 16px !important;
        }

        .featured-product-card:hover {
            transform: translateY(-6px);
            border-color: #0b5cab;
            box-shadow: 0 16px 32px -4px rgba(11, 92, 171, 0.14);
        }

        .badge-featured {
            top: 12px;
            left: 12px;
            z-index: 2;
            font-size: 11px;
            padding: 5px 10px;
            border-radius: 6px;
            background: linear-gradient(135deg, #0b5cab 0%, #00458a 100%);
            font-weight: 600;
            box-shadow: 0 2px 6px rgba(11, 92, 171, 0.25);
        }

        .featured-card-img {
            max-height: 145px;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .featured-product-card:hover .featured-card-img {
            transform: scale(1.05);
        }

        .featured-prod-title {
            font-size: 14px;
            line-height: 1.35;
            height: 38px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            color: #1e293b;
            transition: color 0.2s ease;
        }

        .featured-product-card:hover .featured-prod-title {
            color: #0b5cab;
        }

        .featured-view-btn {
            transition: all 0.25s ease;
        }

        .featured-product-card:hover .featured-view-btn {
            background-color: #0b5cab;
            color: #ffffff;
            border-color: #0b5cab;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize voice search on empty state search bar if available
            if (typeof window.initVoiceSearch === 'function') {
                window.initVoiceSearch('#emptyVoiceBtn', '#emptySearchInput', '#emptyStateSearchForm');
            }
        });
    </script>
@endpush

