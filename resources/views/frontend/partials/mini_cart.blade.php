<ul class="ps-cart__items">
    @forelse($cartItems as $item)
    <li class="ps-cart__item">
        <div class="ps-product--mini-cart">
            @php
                $slug = $item->product ? $item->product->slug : '#';
                $prodUrl = $item->product ? route('productdetail', $slug) : '#';
                $prodName = $item->product ? $item->product->productname : 'Product';
                $imagePath = $item->product ? 'storage/uploads/product/' . $item->product->productimage : '';
                $thumbnailPath = $item->product ? 'storage/uploads/product-thumbnail/' . $item->product->productimage : '';
                $image = (!empty($thumbnailPath) && file_exists(public_path($thumbnailPath))) ? $thumbnailPath : ((!empty($imagePath) && file_exists(public_path($imagePath))) ? $imagePath : 'frontend/img/no-image-placeholder.svg');
            @endphp
            <a class="ps-product__thumbnail" href="{{ $prodUrl }}">
                <img src="{{ asset($image) }}" alt="{{ $prodName }}">
            </a>
            <div class="ps-product__content">
                <a class="ps-product__name" href="{{ $prodUrl }}">
                    {{ $prodName }}
                </a>
                <p class="ps-product__meta">
                    <span class="ps-product__price">{{ formatAmount($item->unit_price_effective ?? 0) }}</span>
                    <span> <i class="icon-times"></i> {{ $item->qty }}</span>
                    @if((float)($item->qty_discount_percent_applied ?? 0) > 0)
                        <span class="d-block small text-success" style="font-size:0.75rem;">Volume off · {{ formatAmount($item->line_subtotal_usd ?? 0) }}</span>
                    @endif
                </p>
            </div>
            <div class="d-flex flex-column align-items-end ml-1">
                @auth
                <a href="#" class="save-for-later-btn text-muted mb-1" data-id="{{ $item->id }}" title="Save for later" style="font-size:0.85rem;line-height:1;">
                    <i class="icon-heart-o"></i>
                </a>
                @endauth
                <a class="ps-product__remove remove-cart-item" data-id="{{ $item->id }}" href="javascript:void(0);">
                    <i class="icon-cross"></i>
                </a>
            </div>
        </div>
    </li>
    @empty
    <li class="text-center p-4">
        <p class="mb-2 text-muted">Your cart is empty</p>
        <a href="{{ route('cart') }}" class="btn btn-sm btn-primary rounded-pill px-3">Shop now</a>
    </li>
    @endforelse
</ul>
@if(count($cartItems) > 0)
<div class="ps-cart__footer">
    <div class="ps-cart__total">
        <p>Total:<span>{{ formatAmount($cartItems->sum(function ($item) {
            return (float) ($item->line_subtotal_usd ?? 0);
        })) }}</span></p>
    </div>
    <div class="ps-cart__action">
        <a class="ps-btn ps-btn--outline" href="{{ route('cart') }}">View Cart</a>
        <a class="ps-btn" href="{{ route('checkout') }}">Checkout</a>
    </div>
</div>
@endif
