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
                        <h4 class="mb-1 font-weight-bold text-white"><i class="fas fa-search mr-2 text-warning"></i>Search Results ({{ $products->total() }})</h4>
                        <p class="text-white small mb-2">Products matching your search criteria.</p>
                        <div class="row">
                            <div class="col-6">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-check-circle mr-2 text-success small"></i>
                                    <span class="small">Quality products</span>
                                </div>
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-check-circle mr-2 text-success small"></i>
                                    <span class="small">Expert guidance</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-check-circle mr-2 text-success small"></i>
                                    <span class="small">Fast shipping</span>
                                </div>
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-check-circle mr-2 text-success small"></i>
                                    <span class="small">30+ years experience</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="d-flex flex-column align-items-center gap-1">
                        <a href="{{ route('register') }}" class="btn btn-warning btn-sm px-3 mb-3">
                            <i class="fas fa-user-plus mr-1"></i>Register Now
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3 mb-1">
                            <i class="fas fa-sign-in-alt mr-1"></i>Login
                        </a>

                        <a href="{{ route('register') }}" class="text-white text-decoration-none small learn-more-link">
                            Learn More <i class="fas fa-arrow-right ml-1"></i>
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
                                    <i class="fa fa-search mr-2"></i>{{ count($products) }} Products Found
                                </span>
                            </div>
                        </div> --}}
                        <div class="row">
                            @forelse($products as $product)
                                <div class="col-12 col-md-3 mb-3">
                                    <div class="card h-100 p-3 rounded-lg">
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
                                                    class="card-img-top" alt="{{$imgtitle}}"
                                                    style="height: 200px; object-fit: cover;" />
                                            @else
                                                <img src="{{ Storage::disk()->url('uploads/product/'.$product->productimage) }}"
                                                    class="card-img-top" alt="{{$imgtitle}}"
                                                    style="height: 200px; object-fit: cover;" />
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
                                <div class="col-md-12">
                                    <div class="text-center py-5">
                                        <div class="mb-4">
                                            <i class="fas fa-search fa-3x text-muted"></i>
                                        </div>
                                        <h5 class="text-muted mb-3">No products found</h5>
                                        <p class="text-muted mb-4">We couldn't find any products matching your search criteria.</p>
                                        <div class="row justify-content-center">
                                            <div class="col-md-6">
                                                <div class="card border-0 bg-light px-5 py-4">
                                                    <div class="card-body">
                                                        <h6 class="card-title text-dark mb-3">
                                                            <i class="fas fa-lightbulb text-warning mr-2"></i>
                                                            Try these suggestions:
                                                        </h6>
                                                        <ul class="list-unstyled text-left text-muted small">
                                                            <li class="mb-2">
                                                                <i class="fas fa-check-circle text-success mr-2"></i>
                                                                Check your spelling and try different keywords
                                                            </li>
                                                            <li class="mb-2">
                                                                <i class="fas fa-check-circle text-success mr-2"></i>
                                                                Use more general terms or fewer keywords
                                                            </li>
                                                            <li class="mb-2">
                                                                <i class="fas fa-check-circle text-success mr-2"></i>
                                                                Browse our product categories instead
                                                            </li>
                                                        </ul>
                                                        <div class="mt-4">
                                                            <a href="{{ route('allproductscategory') }}" class="btn btn-primary rounded-pill">
                                                                <i class="fas fa-shopping-cart mr-1"></i>
                                                                Browse All Products
                                                            </a>
                                                            <a href="{{ route('contactus') }}" class="btn btn-outline-secondary rounded-pill ml-2">
                                                                <i class="fas fa-phone mr-1"></i>
                                                                Contact Support
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                        <!-- Pagination -->
                        {!! $products->onEachSide(2)->links('pagination::bootstrap-custom', ['rounded' => true]) !!}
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

        .learn-more-link .fa-arrow-right{
            transition: all 0.25s ease;

        }
        /* Learn More link hover effect */
        .learn-more-link:hover .fa-arrow-right {
            transform: translateX(3px);
        }
    </style>
@endpush
