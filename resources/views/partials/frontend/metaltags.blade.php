<form id="metalTagsFilterForm" class="metal-tags-listing" action="{{ request()->url() }}">
    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-md-3 d-md-block">
            @csrf
            <div class="card shadow-sm metal-tags-sidebar">
                <div class="metal-tags-sidebar__header">
                    <div class="d-flex align-items-center">
                        <div class="metal-tags-sidebar__icon-wrap mr-2">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="4" y1="21" x2="4" y2="14"></line>
                                <line x1="4" y1="10" x2="4" y2="3"></line>
                                <line x1="12" y1="21" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12" y2="3"></line>
                                <line x1="20" y1="21" x2="20" y2="16"></line>
                                <line x1="20" y1="12" x2="20" y2="3"></line>
                                <line x1="1" y1="14" x2="7" y2="14"></line>
                                <line x1="9" y1="8" x2="15" y2="8"></line>
                                <line x1="17" y1="16" x2="23" y2="16"></line>
                            </svg>
                        </div>
                        <h5 class="mb-0 metal-tags-sidebar__title">Filters</h5>
                    </div>
                    <a href="javascript:void(0)" class="metal-tags-sidebar__clear-btn" id="clearAllFilters" title="Reset all filters">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                            <path d="M3 3v5h5"/>
                        </svg>
                        <span>Clear all</span>
                    </a>
                </div>
                <div class="card-body metal-tags-sidebar__body">

                    {{-- Categories --}}
                    <div class="metal-tags-filter-group">
                        <div class="metal-tags-filter-group__header">
                            <span class="metal-tags-filter-group__title">Categories</span>
                        </div>
                        <div id="categoryFilters" class="metal-tags-filter-list">
                            <label class="metal-tags-filter-item" for="categoryAll">
                                <input type="checkbox" class="metal-tags-filter-checkbox select-all-checkbox"
                                    data-filter-type="category" data-value="{{ $allFilters['categories'] ? implode(',', $allFilters['categories']) : '' }}"
                                    id="categoryAll"
                                    {{ empty($allFilters['categories']) || empty(array_diff($allFilters['categories'], request('category', []))) ? 'checked' : '' }}>
                                <span class="metal-tags-filter-item__label">All</span>
                            </label>
                            @foreach ($categories as $category)
                                <label class="metal-tags-filter-item {{ ($categoryCounts[$category->id] ?? 0) == 0 ? 'is-disabled' : '' }}" for="category{{ $category->id }}">
                                    <input type="checkbox" class="metal-tags-filter-checkbox item-checkbox"
                                        data-filter-type="category" name="category[]" value="{{ $category->id }}"
                                        id="category{{ $category->id }}"
                                        {{ in_array($category->id, request('category', [])) ? 'checked' : '' }}
                                        {{ ($categoryCounts[$category->id] ?? 0) == 0 ? 'disabled' : '' }}>
                                    <span class="metal-tags-filter-item__label" title="{{ $category->name }}">{{ $category->name }}</span>
                                    <span class="metal-tags-filter-item__count">{{ $categoryCounts[$category->id] ?? 0 }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Shape --}}
                    @if ($shapes && $shapes->filter()->count() > 0)
                        <div class="metal-tags-filter-group">
                            <div class="metal-tags-filter-group__header">
                                <span class="metal-tags-filter-group__title">Shape</span>
                            </div>
                            <div id="shapeFilters" class="metal-tags-filter-list">
                                <label class="metal-tags-filter-item" for="shapeAll">
                                    <input type="checkbox" class="metal-tags-filter-checkbox select-all-checkbox"
                                        data-filter-type="shape" data-value="{{ $allFilters['shapes'] ? implode(',', $allFilters['shapes']) : '' }}" id="shapeAll"
                                        {{ empty($allFilters['shapes']) || empty(array_diff($allFilters['shapes'], request('shape', []))) ? 'checked' : '' }}>
                                    <span class="metal-tags-filter-item__label">All</span>
                                </label>
                                @foreach ($shapes as $shape)
                                    @if (!empty($shape))
                                    <label class="metal-tags-filter-item {{ ($shapeCounts[$shape] ?? 0) == 0 ? 'is-disabled' : '' }}" for="shape{{ md5($shape) }}">
                                        <input type="checkbox" class="metal-tags-filter-checkbox item-checkbox"
                                            data-filter-type="shape" name="shape[]" value="{{ $shape }}"
                                            id="shape{{ md5($shape) }}"
                                            {{ in_array($shape, request('shape', [])) ? 'checked' : '' }}
                                            {{ ($shapeCounts[$shape] ?? 0) == 0 ? 'disabled' : '' }}>
                                        <span class="metal-tags-filter-item__label" title="{{ $shape }}">{{ $shape }}</span>
                                        <span class="metal-tags-filter-item__count">{{ $shapeCounts[$shape] ?? 0 }}</span>
                                    </label>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Anodizing --}}
                    @if ($anodizing && $anodizing->filter()->count() > 0)
                        <div class="metal-tags-filter-group">
                            <div class="metal-tags-filter-group__header">
                                <span class="metal-tags-filter-group__title">Anodizing</span>
                            </div>
                            <div id="anodizingFilters" class="metal-tags-filter-list">
                                <label class="metal-tags-filter-item" for="anodizingAll">
                                    <input type="checkbox" class="metal-tags-filter-checkbox select-all-checkbox"
                                        data-filter-type="anodizing" data-value="{{ $allFilters['anodizing'] ? implode(',', $allFilters['anodizing']) : '' }}"
                                        id="anodizingAll"
                                        {{ empty($allFilters['anodizing']) || empty(array_diff($allFilters['anodizing'], request('anodizing', []))) ? 'checked' : '' }}>
                                    <span class="metal-tags-filter-item__label">All</span>
                                </label>
                                @foreach ($anodizing as $anodizingOption)
                                    @if (!empty($anodizingOption))
                                        <label class="metal-tags-filter-item {{ ($anodizingCounts[$anodizingOption] ?? 0) == 0 ? 'is-disabled' : '' }}" for="anodizing{{ md5($anodizingOption) }}">
                                            <input type="checkbox" class="metal-tags-filter-checkbox item-checkbox"
                                                data-filter-type="anodizing" name="anodizing[]"
                                                value="{{ $anodizingOption }}"
                                                id="anodizing{{ md5($anodizingOption) }}"
                                                {{ in_array($anodizingOption, request('anodizing', [])) ? 'checked' : '' }}
                                                {{ ($anodizingCounts[$anodizingOption] ?? 0) == 0 ? 'disabled' : '' }}>
                                            <span class="metal-tags-filter-item__label" title="{{ $anodizingOption }}">{{ $anodizingOption }}</span>
                                            <span class="metal-tags-filter-item__count">{{ $anodizingCounts[$anodizingOption] ?? 0 }}</span>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Holes --}}
                    @if ($holes && $holes->filter()->count() > 0)
                        <div class="metal-tags-filter-group">
                            <div class="metal-tags-filter-group__header">
                                <span class="metal-tags-filter-group__title"># of Holes</span>
                            </div>
                            <div id="holeFilters" class="metal-tags-filter-list">
                                <label class="metal-tags-filter-item" for="holesAll">
                                    <input type="checkbox" class="metal-tags-filter-checkbox select-all-checkbox"
                                        data-filter-type="holes" data-value="{{ $allFilters['holes'] ? implode(',', $allFilters['holes']) : '' }}" id="holesAll"
                                        {{ empty($allFilters['holes']) || empty(array_diff($allFilters['holes'], request('holes', []))) ? 'checked' : '' }}>
                                    <span class="metal-tags-filter-item__label">All</span>
                                </label>
                                @foreach ($holes as $hole)
                                    @if (!empty($hole))
                                        <label class="metal-tags-filter-item {{ ($holeCounts[$hole] ?? 0) == 0 ? 'is-disabled' : '' }}" for="holes{{ md5($hole) }}">
                                            <input type="checkbox" class="metal-tags-filter-checkbox item-checkbox"
                                                data-filter-type="holes" name="holes[]" value="{{ $hole }}"
                                                id="holes{{ md5($hole) }}"
                                                {{ in_array($hole, request('holes', [])) ? 'checked' : '' }}
                                                {{ ($holeCounts[$hole] ?? 0) == 0 ? 'disabled' : '' }}>
                                            <span class="metal-tags-filter-item__label">{{ $hole }}</span>
                                            <span class="metal-tags-filter-item__count">{{ $holeCounts[$hole] ?? 0 }}</span>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Scoring --}}
                    @if ($scoring && $scoring->filter()->count() > 0)
                        <div class="metal-tags-filter-group">
                            <div class="metal-tags-filter-group__header">
                                <span class="metal-tags-filter-group__title">Scoring</span>
                            </div>
                            <div id="scoringFilters" class="metal-tags-filter-list">
                                <label class="metal-tags-filter-item" for="scoringAll">
                                    <input type="checkbox" class="metal-tags-filter-checkbox select-all-checkbox"
                                        data-filter-type="scoring" data-value="{{ $allFilters['scoring'] ? implode(',', $allFilters['scoring']) : '' }}"
                                        id="scoringAll"
                                        {{ empty($allFilters['scoring']) || empty(array_diff($allFilters['scoring'], request('scoring', []))) ? 'checked' : '' }}>
                                    <span class="metal-tags-filter-item__label">All</span>
                                </label>
                                @foreach ($scoring as $scoringOption)
                                    @if (!empty($scoringOption))
                                        <label class="metal-tags-filter-item {{ ($scoringCounts[$scoringOption] ?? 0) == 0 ? 'is-disabled' : '' }}" for="scoring{{ md5($scoringOption) }}">
                                            <input type="checkbox" class="metal-tags-filter-checkbox item-checkbox"
                                                data-filter-type="scoring" name="scoring[]"
                                                value="{{ $scoringOption }}" id="scoring{{ md5($scoringOption) }}"
                                                {{ in_array($scoringOption, request('scoring', [])) ? 'checked' : '' }}
                                                {{ ($scoringCounts[$scoringOption] ?? 0) == 0 ? 'disabled' : '' }}>
                                            <span class="metal-tags-filter-item__label" title="{{ $scoringOption }}">{{ $scoringOption }}</span>
                                            <span class="metal-tags-filter-item__count">{{ $scoringCounts[$scoringOption] ?? 0 }}</span>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="metal-tags-toolbar bg-white mb-4">
                <div id="resultCount" class="metal-tags-toolbar__count">
                    <span class="metal-tags-toolbar__count-badge">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
                        <span class="metal-tags-toolbar__count-num">{{ $products->total() }}</span>
                    </span>
                    <span class="metal-tags-toolbar__count-text">products available</span>
                </div>
                <div class="metal-tags-toolbar__controls">
                    <div class="metal-tags-toolbar__control-group">
                        <label for="per_page" class="metal-tags-toolbar__label">Show</label>
                        <div class="metal-tags-toolbar__select-wrap">
                            <select name="per_page" id="per_page" class="metal-tags-toolbar__select">
                                <option value="12" {{ $perPage == 12 ? 'selected' : '' }}>12</option>
                                <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                            </select>
                            <svg class="metal-tags-toolbar__select-arrow" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </div>
                    </div>
                    <div class="metal-tags-toolbar__control-group">
                        <label for="sortorder" class="metal-tags-toolbar__label">Sort by</label>
                        <div class="metal-tags-toolbar__select-wrap">
                            <select name="sortorder" id="sortorder" class="metal-tags-toolbar__select metal-tags-toolbar__select--sort">
                                <option value="created_at__desc" {{ $sortorder == 'created_at__desc' ? 'selected' : '' }}>Newest</option>
                                <option value="price__asc" {{ $sortorder == 'price__asc' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price__desc" {{ $sortorder == 'price__desc' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="productname__asc" {{ $sortorder == 'productname__asc' ? 'selected' : '' }}>Name: A-Z</option>
                            </select>
                            <svg class="metal-tags-toolbar__select-arrow" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </div>
                    </div>
                </div>
            </div>

            <div id="activeChips" class="mb-4"></div>
            <div id="productGrid" class="row">
                @foreach ($products as $product)
                    @php
                        $listOOS = $product->isOutOfStock();
                        $listLow = $product->isStockTracked() && !$listOOS && (int) $product->stock_quantity <= 5;

                        if ($product->productimagealttext != '') {
                            $imgtitle = $product->productimagealttext;
                        } elseif ($product->metatitle != '') {
                            $imgtitle = $product->metatitle;
                        } else {
                            $imgtitle = $product->productname;
                        }

                        $legacyImagePath = 'uploads/products/' . $product->image;
                        $thumbPath = 'uploads/product-thumbnail/' . $product->productimage;
                        $productPath = 'uploads/product/' . $product->productimage;

                        if ($product->image && Storage::disk()->exists($legacyImagePath)) {
                            $imgSrc = Storage::disk()->url($legacyImagePath);
                        } elseif ($product->productimage && Storage::disk()->exists($thumbPath)) {
                            $imgSrc = Storage::disk()->url($thumbPath);
                        } elseif ($product->productimage && Storage::disk()->exists($productPath)) {
                            $imgSrc = Storage::disk()->url($productPath);
                        } else {
                            $imgSrc = asset('assets/images/product-default.jpg');
                        }

                        $hasDiscount = auth()->check() && $product->discountprice != '' && $product->discountprice !== null;
                        $salePrice = $hasDiscount ? $product->discountprice : null;
                        $mrpPrice = $product->price;
                        $guestPrice = !empty($product->price) ? $product->price : $product->discountprice;
                        $offPct = ($hasDiscount && $mrpPrice > 0)
                            ? round((($mrpPrice - $salePrice) / $mrpPrice) * 100)
                            : 0;
                    @endphp
                    <div class="col-6 col-md-4 mb-3">
                        <div class="pc metal-tag-pc {{ $listOOS ? 'pc--oos' : '' }}">
                            {{-- Wishlist Floating Pill --}}
                            <button type="button" class="pc__wish toggle-favorite" data-product="{{ $product->id }}"
                                    title="{{ $product->favorite ? 'Remove from wishlist' : 'Add to wishlist' }}">
                                <i class="{{ $product->favorite ? 'fas text-danger' : 'far' }} icon-heart-o favorite-icon"></i>
                            </button>

                            {{-- Media Container --}}
                            <a href="{{ route('productdetail', $product->slug) }}" class="pc__media">
                                @if ($listOOS)
                                    <span class="pc__oos-badge">Out of stock</span>
                                @endif

                                <img class="pc__img" src="{{ $imgSrc }}" alt="{{ $imgtitle }}" loading="lazy">

                                @if ($listLow)
                                    <span class="pc__low-chip">{{ (int) $product->stock_quantity }} left</span>
                                @endif
                            </a>

                            {{-- Body --}}
                            <div class="pc__body">
                                {{-- SKU & Shape row --}}
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    @if($product->productsku)
                                        <span class="pc__sku text-muted small"><strong class="text-secondary font-weight-600">SKU:</strong> {{ $product->productsku }}</span>
                                    @else
                                        <span></span>
                                    @endif
                                    @if($product->shape)
                                        <span class="pc__meta-chip-shape">{{ $product->shape }}</span>
                                    @endif
                                </div>

                                {{-- Title --}}
                                <a href="{{ route('productdetail', $product->slug) }}" class="pc__name" title="{{ $product->productname }}">
                                    {{ $product->productname }}
                                </a>

                                {{-- Specs Pill (Holes & Anodizing) --}}
                                @if($product->holes || $product->anodizing)
                                <div class="pc__specs-row mt-1 mb-2">
                                    @if($product->holes)
                                        <span class="pc__spec-pill">{{ $product->holes }} {{ (int)$product->holes === 1 ? 'hole' : 'holes' }}</span>
                                    @endif
                                    @if($product->anodizing)
                                        <span class="pc__spec-pill">{{ $product->anodizing }}</span>
                                    @endif
                                </div>
                                @endif

                                {{-- Price Row --}}
                                @if (!$product->hideprice)
                                <div class="pc__price {{ $listOOS ? 'pc__price--oos' : '' }}">
                                    @if (!auth()->check())
                                        <span class="pc__price-val">{{ formatAmount($guestPrice) }}</span>
                                    @else
                                        @if ($hasDiscount)
                                            <div class="pc__price-row">
                                                <span class="pc__price-sale">{{ formatAmount($salePrice) }}</span>
                                                <span class="pc__price-was">{{ formatAmount($mrpPrice) }}</span>
                                            </div>
                                        @else
                                            <span class="pc__price-val">{{ formatAmount($mrpPrice) }}</span>
                                        @endif
                                    @endif
                                </div>
                                @endif

                                {{-- In-cart indicator --}}
                                @if(isset($globalcartitems) && $globalcartitems->contains('productid', $product->id))
                                <a href="{{ route('cart') }}" class="pc__incart" data-storeproduct="{{ $product->id }}">
                                    <i class="icon-check-circle mr-1"></i>In your cart
                                </a>
                                @endif
                            </div>

                            {{-- CTA Strip --}}
                            <div class="pc__cta">
                                @if ($product->hideprice)
                                    <a href="{{ route('productdetail', $product->slug) }}" class="pc__btn-cart pc__btn-cart--full">
                                        View Details
                                    </a>
                                @else
                                    @if ($listOOS)
                                        <span class="pc__btn-oos">Out of Stock</span>
                                    @else
                                        <button type="button" class="pc__btn-cart add-cart"
                                            data-id="{{ $product->id }}" onclick="addToCart({{ $product->id }}, 1)">
                                            <i class="icon-shopping-cart mr-2"></i>Add to cart
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($products->hasPages())
                <nav aria-label="Page navigation" class="mt-4">
                    @php
                        $queryParams = request()->query();
                        unset($queryParams['page']);
                        $queryString = http_build_query($queryParams);
                    @endphp
                    {!! $products->appends($queryParams)->onEachSide(2)->links('pagination::bootstrap-custom', ['rounded' => true]) !!}
                </nav>
            @endif
        </div>
    </div>
</form>
