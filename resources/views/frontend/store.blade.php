@extends('layouts.frontend')

@if(request()->path() === 'store')
    @section('title', 'Cancard Online Store | Safety Gear, PPE & Industrial Supplies')
    @section('description', 'Browse Cancard\'s online store for quality safety products, PPE, industrial tools, healthcare gear, and workplace essentials—all in one place.')
@else
    @section('title', (isset($application->metatitle) && !empty($application->metatitle)) ? $application->metatitle : 'Best ID Card printers, Best Plastic Card Embossers, Best Metal Tag Embossers, Blank PVC Cards, Best
        Medication Carts, Best Procedure Carts, Best Work station on wheels')
    @section('description', (isset($application->metadescription) && !empty($application->metadescription)) ? $application->metadescription : 'Choose CANCARD INC. for expert advice and premium solutions spanning Metal tag and plate
        embossers, Plastic card embossers, Label printers, ID printers, card solutions, Tags, Patient ID wristbands, medication
        carts, procedure carts, computer workstations, multi-factor authentication, and more. Rely on our extensive thirty years
        of experience for flawlessly produced ID cards, embossers, carts, tags, and customized project guidance since 1989.')
@endif

@if (request()->is('store/products*'))
    @section('robots')
        <meta name="robots" content="noindex, follow">
    @endsection
@endif

@section('content')

    <section class="hero-banner py-5 text-center" style="background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url({{ URL::asset('frontend/img/estore-new-banner.jpg') }}); background-size: cover; background-position: center;">
        <div class="py-2">
            <h1 class="ps-banner__title text-white mb-0"><b>E-Store</b></h1>
            <p class="service-heading-1">Discover our complete range of healthcare and industrial products</p>
        </div>
    </section>

    <div class="container my-5">
        <section class="ps-section--blog container-fluid product-catogory-block prd-bg-white estorelisting">
            <div class="container py-2">
                <div class="row">
                    <!-- Sidebar -->
                    <div class="col-12 col-md-3 pr-md-0">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="d-flex align-items-center font-weight-bold mb-0">
                                <i class="fa fa-search mr-2"></i> Search Products
                            </h6>

                            <a href="{{ route('store') }}" class="text-sm text-primary">
                                Reset
                            </a>
                        </div>
                        <form method="post" action="{{ route('storesearch') }}" id="searchform">
                            @csrf
                            <div class="input-group  pb-3">
                                <input class="form-control rounded-pill-start border-right-0" type="text" placeholder="Search for products" name="search"
                                    id="searchinput" value="{!! !empty($searchterm) ? $searchterm : '' !!}">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary rounded-pill-end border-left-0" type="submit">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="ps-widget ps-widget--product">
                            <!-- Industry -->
                            <div class="mb-3">
                                <h6 class="d-flex align-items-center font-weight-bold mb-2">
                                    <i class="fa fa-industry mr-2"></i> Industry
                                </h6>
                                @foreach ($headerindustries as $headerindustry)
                                    <div class="card mb-2 rounded-lg">
                                        <a href="{{ route('storeindustry', $headerindustry->slug) }}"
                                            class="text-decoration-none  py-2 px-3 category-item {{ $headerindustry->id == $activeindustryid ? 'active' : '' }}">
                                            {{ $headerindustry->applicationname }}
                                        </a>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Products Accordion -->
                            <div>
                                <h6 class="d-flex align-items-center font-weight-bold mb-2">
                                    <i class="fa fa-th-large mr-2"></i> Categories
                                </h6>

                                <div id="productAccordion" role="tablist">
                                    @foreach ($headercategories as $category)
                                        @if ($category->parentid == null)
                                            @php
                                                $hasChildren = $headersubcategories->where('parentid', $category->id)->count() > 0;
                                            @endphp

                                            <div class="card mb-2 rounded-lg">
                                                <div class="py-2 px-3" role="tab" id="heading{{ $category->id }}">
                                                    <h6 class="mb-0">
                                                        <div class="d-flex justify-content-between align-items-center">

                                                            {{-- Category heading link --}}
                                                            <a href="{{ route('storecategory', $category->slug) }}"
                                                            class="text-dark text-decoration-none font-weight-normal">
                                                                {{ ucwords(strtolower($category->name)) }}
                                                            </a>

                                                            {{-- Dropdown icon only --}}
                                                            @if ($hasChildren)
                                                                <a href="#collapse{{ $category->id }}"
                                                                data-toggle="collapse"
                                                                aria-expanded="{{ $category->id == $activemaincategoryid ? 'true' : 'false' }}"
                                                                aria-controls="collapse{{ $category->id }}"
                                                                class="text-dark ml-2">
                                                                    <i class="fa fa-chevron-down"></i>
                                                                </a>
                                                            @endif

                                                        </div>
                                                    </h6>
                                                </div>

                                                @if ($hasChildren)
                                                    <div id="collapse{{ $category->id }}"
                                                        class="collapse {{ $category->id == $activemaincategoryid ? 'show' : '' }}"
                                                        role="tabpanel"
                                                        aria-labelledby="heading{{ $category->id }}"
                                                        data-parent="#productAccordion">

                                                        <div class="card-body p-0">
                                                            <ul class="list-group list-group-flush">
                                                                @foreach ($headersubcategories as $subcategory)
                                                                    @if ($subcategory->parentid == $category->id)
                                                                        <li class="list-group-item py-2 px-3 {{ $subcategory->id == $activesubcategoryid ? 'active' : '' }}">
                                                                            <a href="{{ route('storecategory', $subcategory->slug) }}"
                                                                            class="text-dark text-decoration-none">
                                                                                {{ ucwords(strtolower($subcategory->name)) }}
                                                                            </a>
                                                                        </li>
                                                                    @endif
                                                                @endforeach
                                                            </ul>
                                                        </div>

                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Product Listing -->
                    <div class="col-12 col-md-9">
                        <div class="pl-md-5">
                            <!-- Results Count -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <span class="results-count">
                                        <i class="fa fa-box mr-2"></i>{{ $productlist->total() }} Products Found
                                    </span>
                                </div>
                            </div>
                            <div class="row">
                                @foreach ($productlist as $product)
                                    <div class="col-12 col-md-6 col-lg-4 mb-3">
                                        <div class="card h-100 p-3 rounded-lg">
                                            <button type="button" class="btn btn-sm favorite-btn position-absolute end-0 mr-2 rounded-circle bg-white border toggle-favorite" data-product="{{ $product->id }}">
                                                <i class="{{ $product->favorite ? 'fas text-danger': 'far'}} fa-heart favorite-icon mt-1"></i>
                                            </button>
                                            <a href="{{ route('productdetail', $product->slug) }}" class="text-decoration-none rounded-lg overflow-hidden px-2">
                                                <?php
                                                $exists = Storage::disk('public')->exists('/uploads/product-thumbnail/' . $product->productimage);
                                                if ($product->productimagealttext != '') {
                                                    $imgtitle = $product->productimagealttext;
                                                } elseif ($product->metatitle != '') {
                                                    $imgtitle = $product->metatitle;
                                                } else {
                                                    $imgtitle = $product->productname;
                                                }
                                                ?>
                                                @if ($exists && $product->productimage != null)
                                                    <img src="{{ asset('storage/uploads/product-thumbnail/' . $product->productimage) }}"
                                                        class="card-img-top" alt="{{ $imgtitle }}" />
                                                @else
                                                    <img src="{{ asset('storage/uploads/product/' . $product->productimage) }}"
                                                        class="card-img-top" alt="{{ $imgtitle }}" />
                                                @endif
                                            </a>
                                            <div class="card-body py-2 px-2">
                                                <a href="{{ route('productdetail', $product->slug) }}">
                                                    <h6 class="card-title mb-2">{{ $product->productname }}</h6>
                                                </a>
                                                    @if (!$product->hideprice)
                                                        <h5>
                                                            @if (!auth()->check())
                                                                @php
                                                                    $displayPrice = !empty($product->price) ? $product->price : $product->discountprice;
                                                                @endphp
                                                                <span class="font-weight-bold">{{ formatAmount($displayPrice) }}</span>
                                                            @else
                                                                @if ($product->discountprice != '')
                                                                    <span
                                                                        class="text-danger font-weight-bold">{{ formatAmount($product->discountprice) }}</span>
                                                                    <span class="text-muted ml-2 small"
                                                                        style="text-decoration: line-through;">{{ formatAmount($product->price) }}</span>
                                                                @else
                                                                    <span class="font-weight-bold">{{ formatAmount($product->price) }}</span>
                                                                @endif
                                                            @endif
                                                        </h5>
                                                    @endif
                                            </div>
                                            <div class="card-footer bg-transparent border-0 px-2 py-2">
                                                <a href="{{ route('productdetail', $product->slug) }}"
                                                    class="btn btn-primary rounded-pill px-2">
                                                    View Product
                                                </a>
                                                @if (!$product->hideprice)
                                                    <button type="button" class="btn-add-to-cart btn btn-outline-primary rounded-pill border-lg" onclick="addToCart({{ $product->id }}, 1)">
                                                        <i class="fas fa-shopping-cart me-2"></i>
                                                    </button>
                                                @endif
                                            </div>
                                            @if($globalcartitems->contains('productid', $product->id))
                                                <a href="{{ route('cart') }}" class="text-primary" data-storeproduct="{{ $product->id }}">
                                                    Go to cart
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            {!! $productlist->onEachSide(2)->links('pagination::bootstrap-custom', ['rounded' => true]) !!}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

@endsection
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

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/store.css') }}">
@endpush
