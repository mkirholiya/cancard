<div class="row">
    @if(!empty($correction) && strtolower($correction) !== strtolower($searchterm))
        <div class="col-12 py-2 px-3 mb-2 bg-light border-bottom text-muted" style="font-size: 13px;">
            <span>Showing results for <strong class="text-dark">{{ $correction }}</strong></span>
            <span class="mx-1">&bull;</span>
            <a href="{{ route('product.search', ['search' => $searchterm, 'exact' => 1]) }}" class="text-info font-weight-bold" style="text-decoration: underline;">Search instead for <em>{{ $searchterm }}</em></a>
        </div>
    @endif
    @forelse ($products as $item)
        <div class="col-12 col-lg-6">
            <a class="ps-product__image search-result-item text-decoration-none" href="{{ route('productdetail', $item->slug) }}">
                <div class="ps-product ps-product--horizontal">
                    <div class="ps-product__thumbnail">
                        <?php $exists = Storage::disk()->exists('/uploads/product-thumbnail/' . $item->productimage);
                        if ($item->productimagealttext != '') {
                            $imgtitle = $item->productimagealttext;
                        } elseif ($item->metatitle != '') {
                            $imgtitle = $item->metatitle;
                        } else {
                            $imgtitle = $item->productname;
                        }
                        ?>
                        @if ($exists && $item->productimage != null)
                            <img class=""
                                src="{{ Storage::disk()->url('uploads/product-thumbnail/' . $item->productimage) }}"
                                alt="{{ $imgtitle }}" />
                        @else
                            <img class="" src="{{ Storage::disk()->url('uploads/product/' . $item->productimage) }}"
                                alt="{{ $imgtitle }}" />
                        @endif
                    </div>
                    <div class="ps-product__content">
                        <div class="d-flex align-items-center mb-1 flex-wrap" style="gap: 4px;">
                            @if ($item->istopproduct == '1')
                                <span class="badge badge-primary text-white" style="font-size: 10px; padding: 2px 6px; border-radius: 4px; background-color: #0b5cab;">Featured</span>
                            @endif
                            @if (!empty($item->category))
                                <span class="badge badge-light text-muted border" style="font-size: 9.5px; padding: 1.5px 5px; border-radius: 3px;">{{ $item->category->name }}</span>
                            @endif
                        </div>
                        <p class="small mb-0 font-weight-medium text-dark line-clamp-2">
                            {{ $item->productname }}
                        </p>
                        @if ($item->hideprice == 0 && auth('web')->check())
                            <div class="ps-product__meta mt-1">
                                <span class="ps-product__price font-weight-bold text-primary" translate="no">{{ formatAmount($item->price) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12 col-lg-12 text-center py-4">
            <div class="my-2">
                <img src="{{ asset('assets/images/search.png') }}"
                    class="img-fluid not-found-image"
                    alt="Not Found Icon">
            </div>

            <h5 class="text-danger mb-1 font-weight-bold">No Products Found</h5>
            <p class="text-muted small mb-3">
                Could not find anything matching "{{ $searchterm }}".
            </p>

            <a href="{{ route('contactus') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                Request Product
            </a>
        </div>
    @endforelse
</div>
@if($products->count() > 0)
    <div class="ps-result__viewall px-3 py-2 d-flex justify-content-between align-items-center bg-light border-top">
        <span class="text-muted small" style="font-size: 12px;">
            Press <kbd class="px-1.5 py-0.5 bg-white border rounded text-dark font-weight-normal" style="font-size: 11px;">Enter &crarr;</kbd> to view all
        </span>
        <a href="#" class="font-weight-bold text-primary d-inline-flex align-items-center" style="font-size: 13px;" onclick="document.getElementById('searchform').submit(); return false;">
            View all results <i class="icon-arrow-right ml-1"></i>
        </a>
    </div>
@endif
