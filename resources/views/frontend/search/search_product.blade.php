<div class="row">
    @forelse ($products as $item)
        <div class="col-12 col-lg-6">
            <a class="ps-product__image" href="{{ route('productdetail', $item->slug) }}">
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
                        <p class="small mb-0">
                            {{ $item->productname }}
                        </p>
                        @if ($item->hideprice == 0 && auth('web')->check())
                            <div class="ps-product__meta">
                                <span class="ps-product__price" translate="no">{{ formatAmount($item->price) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12 col-lg-12 text-center">
            <div class="my-2">
                <img src="{{ asset('assets/images/search.png') }}"
                    class="img-fluid not-found-image"
                    alt="Not Found Icon">
            </div>

            <h4 class="text-danger mb-0">No Product Found</h4>
            <p class="text-muted">
            Did not find? Submit a request for a product you are looking for!
            </p>

            <a href="{{ route('contactus') }}" class="btn btn-danger mb-4 rounded-pill text-white px-3">
                Request Product
            </a>
        </div>
    @endforelse
</div>
<div class="ps-result__viewall p-1">
    <a href="#" onclick="document.getElementById('searchform').submit();">View all results</a>
</div>
