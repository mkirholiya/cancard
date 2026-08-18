<form id="metalTagsFilterForm" class="metal-tags-listing" action="{{ request()->url() }}">
    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-md-3 d-md-block">
            @csrf
            <div class="card shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-dark font-weight-bold">Filters</h5>
                        <a href="javascript:void(0)" class="badge bg-soft-info badge-sm font-weight-normal border-0 rounded-sm"
                            id="clearAllFilters">Clear all</a>
                    </div>
                </div>
                <div class="card-body py-3">

                    <div class="mb-2">
                        <h6 class="font-weight-bold text-dark mb-0">Categories</h6>
                        <div id="categoryFilters" class="filter-list">
                            <div class="form-check mb-0">
                                <input type="checkbox" class="form-check-input select-all-checkbox"
                                    data-filter-type="category" data-value="{{ $allFilters['categories'] ? implode(',', $allFilters['categories']) : '' }}"
                                    id="categoryAll"
                                    {{ empty($allFilters['categories']) || empty(array_diff($allFilters['categories'], request('category', []))) ? 'checked' : '' }}>
                                <label class="form-check-label text-dark small" for="categoryAll">All</label>
                            </div>
                            @foreach ($categories as $category)
                                <div class="form-check mb-0">
                                    <input type="checkbox" class="form-check-input item-checkbox"
                                        data-filter-type="category" name="category[]" value="{{ $category->id }}"
                                        id="category{{ $category->id }}"
                                        {{ in_array($category->id, request('category', [])) ? 'checked' : '' }}
                                        {{ ($categoryCounts[$category->id] ?? 0) == 0 ? 'disabled' : '' }}>
                                    <label class="form-check-label text-dark small {{ ($categoryCounts[$category->id] ?? 0) == 0 ? 'text-muted' : '' }}"
                                        for="category{{ $category->id }}">
                                        {{ $category->name }}
                                        <span class="">({{ $categoryCounts[$category->id] ?? 0 }})</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if ($shapes && $shapes->filter()->count() > 0)
                        <div class="mb-2">
                            <h6 class="font-weight-bold text-dark mb-0">Shape</h6>
                            <div id="shapeFilters" class="filter-list">
                                <div class="form-check mb-0">
                                    <input type="checkbox" class="form-check-input select-all-checkbox"
                                        data-filter-type="shape" data-value="{{ $allFilters['shapes'] ? implode(',', $allFilters['shapes']) : '' }}" id="shapeAll"
                                        {{ empty($allFilters['shapes']) || empty(array_diff($allFilters['shapes'], request('shape', []))) ? 'checked' : '' }}>
                                    <label class="form-check-label text-dark small" for="shapeAll">All</label>
                                </div>
                                @foreach ($shapes as $shape)
                                    @if (!empty($shape))
                                    <div class="form-check mb-0">
                                        <input type="checkbox" class="form-check-input item-checkbox"
                                            data-filter-type="shape" name="shape[]" value="{{ $shape }}"
                                            id="shape{{ md5($shape) }}"
                                            {{ in_array($shape, request('shape', [])) ? 'checked' : '' }}
                                            {{ ($shapeCounts[$shape] ?? 0) == 0 ? 'disabled' : '' }}>
                                        <label class="form-check-label text-dark small {{ ($shapeCounts[$shape] ?? 0) == 0 ? 'text-muted' : '' }}"
                                            for="shape{{ md5($shape) }}">
                                            {{ $shape }}
                                            <span class="">({{ $shapeCounts[$shape] ?? 0 }})</span>
                                        </label>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($anodizing && $anodizing->filter()->count() > 0)
                        <div class="mb-2">
                            <h6 class="font-weight-bold text-dark mb-0">Anodizing</h6>
                            <div id="anodizingFilters" class="filter-list">
                                <div class="form-check mb-0">
                                    <input type="checkbox" class="form-check-input select-all-checkbox"
                                        data-filter-type="anodizing" data-value="{{ $allFilters['anodizing'] ? implode(',', $allFilters['anodizing']) : '' }}"
                                        id="anodizingAll"
                                        {{ empty($allFilters['anodizing']) || empty(array_diff($allFilters['anodizing'], request('anodizing', []))) ? 'checked' : '' }}>
                                    <label class="form-check-label text-dark small" for="anodizingAll">All</label>
                                </div>
                                @foreach ($anodizing as $anodizingOption)
                                    @if (!empty($anodizingOption))
                                        <div class="form-check mb-0">
                                            <input type="checkbox" class="form-check-input item-checkbox"
                                                data-filter-type="anodizing" name="anodizing[]"
                                                value="{{ $anodizingOption }}"
                                                id="anodizing{{ md5($anodizingOption) }}"
                                                {{ in_array($anodizingOption, request('anodizing', [])) ? 'checked' : '' }}
                                                {{ ($anodizingCounts[$anodizingOption] ?? 0) == 0 ? 'disabled' : '' }}>
                                            <label class="form-check-label text-dark small {{ ($anodizingCounts[$anodizingOption] ?? 0) == 0 ? 'text-muted' : '' }}"
                                                for="anodizing{{ md5($anodizingOption) }}">
                                                {{ $anodizingOption }}
                                                <span class="">({{ $anodizingCounts[$anodizingOption] ?? 0 }})</span>
                                            </label>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($holes && $holes->filter()->count() > 0)
                        <div class="mb-2">
                            <h6 class="font-weight-bold text-dark mb-0"># of Holes</h6>
                            <div id="holeFilters" class="filter-list">
                                <div class="form-check mb-0">
                                    <input type="checkbox" class="form-check-input select-all-checkbox"
                                        data-filter-type="holes" data-value="{{ $allFilters['holes'] ? implode(',', $allFilters['holes']) : '' }}" id="holesAll"
                                        {{ empty($allFilters['holes']) || empty(array_diff($allFilters['holes'], request('holes', []))) ? 'checked' : '' }}>
                                    <label class="form-check-label text-dark small" for="holesAll">All</label>
                                </div>
                                @foreach ($holes as $hole)
                                    @if (!empty($hole))
                                        <div class="form-check mb-0">
                                            <input type="checkbox" class="form-check-input item-checkbox"
                                                data-filter-type="holes" name="holes[]" value="{{ $hole }}"
                                                id="holes{{ md5($hole) }}"
                                                {{ in_array($hole, request('holes', [])) ? 'checked' : '' }}
                                                {{ ($holeCounts[$hole] ?? 0) == 0 ? 'disabled' : '' }}>
                                            <label class="form-check-label text-dark small {{ ($holeCounts[$hole] ?? 0) == 0 ? 'text-muted' : '' }}"
                                                for="holes{{ md5($hole) }}">
                                                {{ $hole }}
                                                <span class="">({{ $holeCounts[$hole] ?? 0 }})</span>
                                            </label>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($scoring && $scoring->filter()->count() > 0)
                        <div class="mb-2">
                            <h6 class="font-weight-bold text-dark mb-0">Scoring</h6>
                            <div id="scoringFilters" class="filter-list">
                                <div class="form-check mb-0">
                                    <input type="checkbox" class="form-check-input select-all-checkbox"
                                        data-filter-type="scoring" data-value="{{ $allFilters['scoring'] ? implode(',', $allFilters['scoring']) : '' }}"
                                        id="scoringAll"
                                        {{ empty($allFilters['scoring']) || empty(array_diff($allFilters['scoring'], request('scoring', []))) ? 'checked' : '' }}>
                                    <label class="form-check-label text-dark small" for="scoringAll">All</label>
                                </div>
                                @foreach ($scoring as $scoringOption)
                                    @if (!empty($scoringOption))
                                        <div class="form-check mb-0">
                                            <input type="checkbox" class="form-check-input item-checkbox"
                                                data-filter-type="scoring" name="scoring[]"
                                                value="{{ $scoringOption }}" id="scoring{{ md5($scoringOption) }}"
                                                {{ in_array($scoringOption, request('scoring', [])) ? 'checked' : '' }}
                                                {{ ($scoringCounts[$scoringOption] ?? 0) == 0 ? 'disabled' : '' }}>
                                            <label class="form-check-label text-dark small {{ ($scoringCounts[$scoringOption] ?? 0) == 0 ? 'text-muted' : '' }}"
                                                for="scoring{{ md5($scoringOption) }}">
                                                {{ $scoringOption }}
                                                <span class="">({{ $scoringCounts[$scoringOption] ?? 0 }})</span>
                                            </label>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="bg-white rounded-lg shadow-sm border border-light p-3 mb-4 metal-tags-toolbar">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div id="resultCount" class="text-dark mb-2 mb-md-0">
                            <i class="icon-th-large mr-2 text-secondary"></i><strong>{{ $products->total() }}</strong>
                            <span class="text-muted font-weight-normal">products</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center justify-content-md-end">
                            <label for="per_page" class="text-dark mr-2 mb-0 small">Show</label>
                            <select name="per_page" id="per_page" class="form-control form-control-sm mr-3 rounded-sm"
                                style="width: auto; min-width: 80px;">
                                <option value="12" {{ $perPage == 12 ? 'selected' : '' }}>12</option>
                                <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                            </select>
                            <label for="sortorder" class="text-dark mr-2 mb-0 small">Sort by</label>
                            <select name="sortorder" id="sortorder" class="form-control form-control-sm rounded-sm"
                                style="width: auto; min-width: 150px;">
                                <option value="created_at__desc"
                                    {{ $sortorder == 'created_at__desc' ? 'selected' : '' }}>Newest</option>
                                <option value="price__asc" {{ $sortorder == 'price__asc' ? 'selected' : '' }}>Price:
                                    Low to High</option>
                                <option value="price__desc" {{ $sortorder == 'price__desc' ? 'selected' : '' }}>Price:
                                    High to Low</option>
                                <option value="productname__asc"
                                    {{ $sortorder == 'productname__asc' ? 'selected' : '' }}>Name: A-Z</option>
                            </select>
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
                    @endphp
                    <div class="col-6 col-md-4 mb-4">
                        <div class="card h-100 shadow-sm border-0 metal-tag-product-card">
                            <div class="card-body d-flex flex-column p-3">
                                <div class="mb-2 metal-tag-product-card__media position-relative rounded overflow-hidden">
                                    <?php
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
                                    ?>
                                    <a href="{{ route('productdetail', $product->slug) }}" class="d-block metal-tag-product-card__img-link">
                                        @if ($product->image && Storage::disk()->exists($legacyImagePath))
                                            <img src="{{ Storage::disk()->url($legacyImagePath) }}"
                                                alt="{{ $imgtitle }}" class="img-fluid w-100 metal-tag-product-card__img"
                                                style="height: 140px; object-fit: cover;">
                                        @else
                                            @if ($product->productimage && Storage::disk()->exists($thumbPath))
                                                <img class="w-100 metal-tag-product-card__img"
                                                    src="{{ Storage::disk()->url($thumbPath) }}"
                                                    alt="{{ $imgtitle }}"
                                                    style="height: 140px; object-fit: contain;">
                                            @elseif ($product->productimage && Storage::disk()->exists($productPath))
                                                <img class="w-100 metal-tag-product-card__img"
                                                    src="{{ Storage::disk()->url($productPath) }}"
                                                    alt="{{ $imgtitle }}"
                                                    style="height: 140px; object-fit: contain;">
                                            @else
                                                <img class="w-100 metal-tag-product-card__img"
                                                    src="{{ asset('assets/images/product-default.jpg') }}"
                                                    alt="{{ $imgtitle }}"
                                                    style="height: 140px; object-fit: contain;">
                                            @endif
                                        @endif
                                    </a>
                                    @if ($listOOS)
                                        <span class="badge badge-light border text-secondary metal-tag-stock-ribbon">Out of stock</span>
                                    @elseif ($listLow)
                                        <span class="badge badge-light border text-secondary metal-tag-stock-ribbon">{{ (int) $product->stock_quantity }} left</span>
                                    @endif
                                </div>
                                <h5 class="card-title mb-2" style="line-height: 1.35; font-size: 1rem;">
                                    <a href="{{ route('productdetail', $product->slug) }}" class="text-decoration-none text-dark font-weight-bold">{{ $product->productname }}</a>
                                </h5>
                                <div class="mb-2 flex-grow-0">
                                    <p class="card-text text-muted small mb-1 mb-0" style="line-height: 1.45;">
                                        <span class="text-dark">SKU</span> {{ $product->productsku }}
                                    </p>
                                    <p class="card-text text-muted small mb-0" style="line-height: 1.45;">
                                        @if ($product->shape)
                                            {{ $product->shape }}
                                        @endif
                                        @if ($product->holes)
                                            <span class="mx-1">·</span>{{ $product->holes }} holes
                                        @endif
                                    </p>
                                </div>
                                <div class="mt-auto pt-2 border-top border-light">
                                    @if (!$product->hideprice)
                                        <div class="mb-2">
                                            @if (!auth()->check())
                                                @php
                                                    $displayPrice = !empty($product->price) ? $product->price : $product->discountprice;
                                                @endphp
                                                <span class="font-weight-bold text-dark">{{ formatAmount($displayPrice) }}</span>
                                            @else
                                                @if ($product->discountprice != '')
                                                    <span class="text-danger font-weight-bold">{{ formatAmount($product->discountprice) }}</span>
                                                    <span class="text-muted ml-2 small" style="text-decoration: line-through;">{{ formatAmount($product->price) }}</span>
                                                @else
                                                    <span class="font-weight-bold text-dark">{{ formatAmount($product->price) }}</span>
                                                @endif
                                            @endif
                                        </div>
                                    @endif
                                    <div class="d-flex flex-wrap align-items-center" role="group">
                                        @if ($product->hideprice)
                                            <a href="{{ route('productdetail', $product->slug) }}" class="btn btn-sm btn-primary rounded-sm add-quote mr-1 mb-1" data-id="{{ $product->id }}">
                                                View product
                                            </a>
                                        @else
                                            @if ($listOOS)
                                                <a href="{{ route('productdetail', $product->slug) }}" class="btn btn-sm btn-outline-secondary rounded-sm mr-2 mb-1">View details</a>
                                            @else
                                                <button type="button" class="btn btn-sm btn-primary rounded-sm add-cart mr-2 mb-1"
                                                    data-id="{{ $product->id }}" onclick="addToCart({{ $product->id }}, 1)">
                                                    <i class="icon-shopping-cart mr-1"></i>Add to cart
                                                </button>
                                            @endif
                                        @endif

                                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-sm toggle-favorite mb-1" data-product="{{ $product->id }}">
                                            <i class="{{ $product->favorite ? 'fas text-danger' : 'far' }} icon-heart-o favorite-icon"></i>
                                        </button>
                                    </div>
                                </div>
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
