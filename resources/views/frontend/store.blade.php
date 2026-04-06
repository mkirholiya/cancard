@extends('layouts.frontend')

@if(request()->path() === 'store')
    @section('title', 'Cancard Online Store | Safety Gear, PPE & Industrial Supplies')
    @section('description', 'Browse Cancard\'s online store for quality safety products, PPE, industrial tools, healthcare gear, and workplace essentials—all in one place.')
@else
    @section('title', (isset($application) &&  !empty(optional($application)->metatitle)) ? $application->metatitle : 'Best ID Card printers, Best Plastic Card Embossers, Best Metal Tag Embossers, Blank PVC Cards, Best
        Medication Carts, Best Procedure Carts, Best Work station on wheels')
    @section('description', (isset($application) && !empty(optional($application)->metadescription)) ? $application->metadescription : 'Choose CANCARD INC. for expert advice and premium solutions spanning Metal tag and plate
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
                                @php
                                    $isOOS  = $product->isOutOfStock();
                                    $isLow  = !$isOOS && $product->isStockTracked() && $product->stock_quantity <= 5;
                                    $exists = Storage::disk('public')->exists('uploads/product-thumbnail/' . $product->productimage);
                                    $imgtitle = $product->productimagealttext ?: ($product->metatitle ?: $product->productname);
                                    $imgSrc   = ($exists && $product->productimage)
                                        ? asset('storage/uploads/product-thumbnail/' . $product->productimage)
                                        : asset('storage/uploads/product/' . $product->productimage);
                                    $unitPackLabel = $product->unitPackagingLabel();
                                @endphp
                                <div class="col-6 col-md-4 col-lg-4 mb-4">
                                    <div class="pc {{ $isOOS ? 'pc--oos' : '' }}">

                                        {{-- ❤ Wishlist --}}
                                        <button class="pc__wish toggle-favorite" data-product="{{ $product->id }}"
                                                title="{{ $product->favorite ? 'Remove from wishlist' : 'Add to wishlist' }}">
                                            <i class="{{ $product->favorite ? 'fas text-danger' : 'far' }} fa-heart favorite-icon"></i>
                                        </button>

                                        {{-- Image --}}
                                        <a href="{{ route('productdetail', $product->slug) }}" class="pc__media">
                                            @if($isOOS)
                                                <span class="pc__oos-badge">Out of stock</span>
                                            @elseif($product->isStockTracked() && (int) $product->stock_quantity === 0 && $product->allowsBackorders())
                                                <span class="pc__oos-badge pc__oos-badge--backorder">Backorder</span>
                                            @endif
                                            <img src="{{ $imgSrc }}" alt="{{ $imgtitle }}" class="pc__img"
                                                 onerror="this.src='{{ asset('frontend/img/no-image-placeholder.svg') }}'">

                                            {{-- Low-stock amber chip --}}
                                            @if($isLow)
                                                <span class="pc__low-chip">{{ $product->stock_quantity }} left in stock</span>
                                            @endif
                                        </a>

                                        {{-- Body --}}
                                        <div class="pc__body">
                                            <a href="{{ route('productdetail', $product->slug) }}" class="pc__name">
                                                {{ $product->productname }}
                                            </a>
                                            @if ($unitPackLabel)
                                                <div class="pc__unit-label small text-muted mt-1 mb-0">{{ $unitPackLabel }}</div>
                                            @endif

                                            {{-- Price --}}
                                            @if (!$product->hideprice)
                                            @php
                                                $hasDiscount = auth()->check() && $product->discountprice != '';
                                                $salePrice   = $hasDiscount ? $product->discountprice : null;
                                                $mrpPrice    = $product->price;
                                                $guestPrice  = !empty($product->price) ? $product->price : $product->discountprice;
                                                $offPct      = ($hasDiscount && $mrpPrice > 0)
                                                    ? round((($mrpPrice - $salePrice) / $mrpPrice) * 100)
                                                    : 0;
                                            @endphp
                                            <div class="pc__price {{ $isOOS ? 'pc__price--oos' : '' }}">
                                                @if (!auth()->check())
                                                    <span class="pc__price-val">{{ formatAmount($guestPrice) }}</span>
                                                @else
                                                    @if ($hasDiscount)
                                                        <span class="pc__price-sale">{{ formatAmount($salePrice) }}</span>
                                                        <div class="pc__price-mrp-row">
                                                            <span class="pc__price-mrp-label">M.R.P:</span>
                                                            <span class="pc__price-was">{{ formatAmount($mrpPrice) }}</span>
                                                            <span class="pc__price-off">({{ $offPct }}% off)</span>
                                                        </div>
                                                    @else
                                                        <span class="pc__price-val">{{ formatAmount($mrpPrice) }}</span>
                                                    @endif
                                                @endif
                                            </div>
                                            @endif

                                            {{-- Already in cart indicator --}}
                                            @if($globalcartitems->contains('productid', $product->id))
                                            <a href="{{ route('cart') }}" class="pc__incart" data-storeproduct="{{ $product->id }}">
                                                <i class="fas fa-check-circle mr-1"></i>In your cart
                                            </a>
                                            @endif
                                        </div>

                                        {{-- CTA strip — no "View" button, full-width cart action --}}
                                        <div class="pc__cta">
                                            @if(!$product->hideprice)
                                                @if($isOOS)
                                                    <span class="pc__btn-oos">Out of Stock</span>
                                                @else
                                                    <button class="pc__btn-cart btn-add-to-cart" onclick="addToCart({{ $product->id }}, 1)">
                                                        <i class="fas fa-cart-plus mr-2"></i>Add to Cart
                                                    </button>
                                                @endif
                                            @else
                                                <a href="{{ route('productdetail', $product->slug) }}" class="pc__btn-cart pc__btn-cart--full">
                                                    View Details
                                                </a>
                                            @endif
                                        </div>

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
<style>
/* ════════════════════════════════════════════════════
   PRODUCT CARD — full redesign
   ════════════════════════════════════════════════════ */

/* ── Card shell ── */
.pc {
    position: relative;
    background: #fff;
    border: 1px solid #e9ecf3;
    border-radius: 16px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    height: 100%;
    transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
}

.pc:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 40px rgba(9,88,163,.11), 0 2px 8px rgba(0,0,0,.05);
    border-color: #aac8f0;
}

/* ── Wishlist pill ── */
.pc__wish {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 4;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: rgba(255,255,255,.93);
    border: 1px solid #e4eaf4;
    box-shadow: 0 2px 6px rgba(0,0,0,.09);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: .9rem;
    transition: transform .18s, box-shadow .18s;
    padding: 0;
}
.pc__wish:hover { transform: scale(1.15); box-shadow: 0 4px 12px rgba(0,0,0,.14); }

/* ── Media / image area ── */
.pc__media {
    display: block;
    position: relative;
    height: 210px;
    overflow: hidden;
    flex-shrink: 0;
    text-decoration: none;
}

.pc__img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 14px;
    transition: transform .32s ease;
}
.pc:hover .pc__img { transform: scale(1.06); }

/* ── OOS: small badge above image (top-left, under wishlist side) ── */
.pc__oos-badge {
    position: absolute;
    top: 8px;
    left: 8px;
    z-index: 3;
    font-size: .62rem;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: #b91c1c;
    background: #fef2f2;
    border: 1px solid #fecaca;
    padding: 2px 7px;
    border-radius: 4px;
    line-height: 1.25;
    pointer-events: none;
    box-shadow: 0 1px 2px rgba(0,0,0,.06);
}
.pc__oos-badge--backorder {
    color: #0c4a6e;
    background: #e0f2fe;
    border-color: #7dd3fc;
}

/* ── Low stock: subtle caption (not a loud chip) ── */
.pc__low-chip {
    position: absolute;
    bottom: 6px;
    right: 8px;
    left: auto;
    z-index: 2;
    font-size: .58rem;
    font-weight: 500;
    letter-spacing: .01em;
    text-transform: none;
    color: #6b7280;
    background: rgba(255, 255, 255, .9);
    padding: 2px 5px;
    border-radius: 3px;
    border: 0;
    box-shadow: none;
    line-height: 1.2;
    max-width: calc(100% - 16px);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* ── OOS card: same shell as in-stock; badge + footer state only ── */
.pc--oos { border-color: #e9ecf3; }

/* ── Body ── */
.pc__body {
    padding: 14px 14px 10px;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.pc__name {
    font-size: .87rem;
    font-weight: 600;
    color: #1b2540;
    text-decoration: none;
    line-height: 1.45;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: color .15s;
}
.pc__name:hover { color: #0958a3; text-decoration: none; }

/* ── Price ── */
.pc__price { margin-top: 4px; line-height: 1.4; }

.pc__price-val  { font-size: 1rem; font-weight: 700; color: #111827; display: block; }
.pc__price-sale { font-size: 1.05rem; font-weight: 700; color: #b12704; display: block; }

.pc__price-mrp-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 3px;
    margin-top: 2px;
}
.pc__price-mrp-label { font-size: .74rem; color: #6b7280; font-weight: 500; }
.pc__price-was       { font-size: .74rem; color: #6b7280; text-decoration: line-through; font-weight: 400; }
.pc__price-off       { font-size: .74rem; color: #007600; font-weight: 600; }

/* OOS price — struck and muted */
.pc__price--oos .pc__price-val,
.pc__price--oos .pc__price-sale {
    color: #b0b8c8;
    font-weight: 500;
}

/* ── In-cart indicator ── */
.pc__incart {
    font-size: .75rem;
    font-weight: 600;
    color: #059669;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    margin-top: 2px;
}
.pc__incart:hover { text-decoration: underline; color: #047857; }

/* ── CTA strip ── */
.pc__cta {
    padding: 10px 14px 14px;
    border-top: 1px solid #f1f4fb;
    margin-top: auto;
}

.pc__btn-cart {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    border: 1.5px solid #0958a3;
    border-radius: 9px;
    background: #fff;
    color: #0958a3;
    font-size: .82rem;
    font-weight: 600;
    padding: 8px 0;
    cursor: pointer;
    transition: background .18s, color .18s;
    letter-spacing: .2px;
    text-decoration: none;
}
.pc__btn-cart:hover { background: #0958a3; color: #fff; text-decoration: none; }
.pc__btn-cart--full { background: #0958a3; color: #fff; }
.pc__btn-cart--full:hover { background: #07408a; }

.pc__btn-oos {
    display: block;
    width: 100%;
    text-align: center;
    font-size: .78rem;
    font-weight: 600;
    color: #9ca3af;
    border: 1.5px dashed #d1d5db;
    border-radius: 9px;
    padding: 8px 0;
    background: #fafafa;
    cursor: default;
    letter-spacing: .2px;
}

/* ── Responsive ── */
@media (max-width: 767px) {
    .pc__media { height: 170px; }
    .pc__name  { font-size: .82rem; }
}
@media (max-width: 575px) {
    .pc__media { height: 150px; }
    .pc__btn-view { font-size: .75rem; padding: 7px 0; }
}
</style>
@endpush
