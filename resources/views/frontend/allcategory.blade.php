@extends('layouts.frontend')
@section('title', 'ID Card printers, Plastic Card Embossers, Metal Tag Embossers, PVC Cards, Medication Carts, Procedure
    Carts, Work station on wheels')
@section('description', 'CANCARD INC. for professional guidance and top-notch offerings encompassing Metal tag and plate
    embossers, Plastic card embossers, Label printers, ID printers, card solutions, Tags, Patient ID wristbands, medication
    carts, procedure carts, computer workstations, multi-factor authentication, and beyond. Count on our extensive
    three-decade expertise for impeccably printed ID cards, embossers, carts, tags, and tailored project advice dating back
    to 1989')
@section('content')

    <!-- Registration Benefits Banner -->
    <section class="py-4"
        style="background: linear-gradient(135deg, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.5)), url({{ URL::asset('frontend/img/slide2.jpg') }}); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="text-white">
                        <h1 class="mb-1 font-weight-bold text-white h4"><i class="fas fa-gift mr-2 text-warning"></i>Register to access these great benefits!</h1>
                        <p class="text-white small mb-2">Cancard offers collaborative solutions to an unique and diverse markets it serves, focusing attention on the specific needs and requirements of each client.</p>
                        <div class="row">
                            <div class="col-6">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-check-circle mr-2 text-success small"></i>
                                    <span class="small">Discount pricing</span>
                                </div>
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-check-circle mr-2 text-success small"></i>
                                    <span class="small">Quick quotes and ordering</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-check-circle mr-2 text-success small"></i>
                                    <span class="small">Track your orders</span>
                                </div>
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-check-circle mr-2 text-success small"></i>
                                    <span class="small">and more...</span>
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
                <!-- Category Listing -->
                <div class="col-12 col-md-12">
                    <div class="my-4">
                        <!-- Results Count -->
                        {{-- <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <span class="results-count">
                                    <i class="fa fa-th-large mr-2"></i>{{ count($allcategories) }} Categories Found
                                </span>
                            </div>
                        </div> --}}
                        <div class="row">
                            @foreach ($allcategories as $appcategory)
                                <div class="col-12 col-md-3 mb-3">
                                    <div class="card h-100 p-3 rounded-lg">
                                        <a href="{{ route('categorydetail', $appcategory->slug) }}"
                                            class="text-decoration-none rounded-lg overflow-hidden px-2">
                                            <?php $exists = Storage::disk('public')->exists('/uploads/category/' . $appcategory->categoryimage); ?>
                                            @if ($exists && $appcategory->categoryimage != null)
                                                <img src="{{ asset('storage/uploads/category/' . $appcategory->categoryimage) }}"
                                                    class="card-img-top" alt="{{ $appcategory->name }}"
                                                    style="height: 200px; object-fit: cover;" />
                                            @else
                                                <img src="{{ asset('assets/images/product-default.jpg') }}" class="card-img-top"
                                                    alt="{{ $appcategory->name }}"
                                                    style="height: 200px; object-fit: cover;" />
                                            @endif
                                        </a>
                                        <div class="card-body py-2 px-2">
                                            <a href="{{ route('categorydetail', $appcategory->slug) }}">
                                                <h6 class="card-title mb-2 text-center">{{ $appcategory->name }}</h6>
                                            </a>
                                            <p class="card-text text-muted small text-center">
                                                {{ Str::limit($appcategory->shortdescription, 80) }}</p>
                                        </div>
                                        <div class="card-footer bg-transparent border-0 px-2 py-2 text-center">
                                            <a href="{{ route('categorydetail', $appcategory->slug) }}"
                                                class="btn btn-primary rounded-pill px-3">
                                                View Products
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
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
