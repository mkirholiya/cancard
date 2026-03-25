<ul class="ps-cart__items">
    @forelse($cartItems as $item)
    <li class="ps-cart__item">
        <div class="ps-product--mini-cart">
            <a class="ps-product__thumbnail" href="{{ route('product.details', $item->product->slug) }}">
                @php
                    $imagePath = 'storage/uploads/product/' . $item->product->productimage;
                    $thumbnailPath = 'storage/uploads/product-thumbnail/' . $item->product->productimage;
                    $image = file_exists(public_path($thumbnailPath)) ? $thumbnailPath : $imagePath;
                @endphp
                <img src="{{ asset($image) }}" alt="{{ $item->product->productname }}">
            </a>
            <div class="ps-product__content">
                <a class="ps-product__name" href="{{ route('product.details', $item->product->slug) }}">
                    {{ $item->product->productname }}
                </a>
                <p class="ps-product__meta">
                    <span class="ps-product__price">
                        @if ($item->product->getCustomerDiscountPrice())
                            {{ formatAmount($item->product->getCustomerDiscountPrice()) }}
                        @else
                            {{ formatAmount($item->product->getCustomerPrice()) }}
                        @endif
                    </span>
                    <span> <i class="fa fa-times"></i> {{ $item->qty }}</span>
                </p>
            </div>
            <div class="d-flex flex-column align-items-end ml-1">
                @auth
                <a href="#" class="save-for-later-btn text-muted mb-1" data-id="{{ $item->id }}" title="Save for later" style="font-size:0.85rem;line-height:1;">
                    <i class="far fa-heart"></i>
                </a>
                @endauth
                <a class="ps-product__remove remove-cart-item" data-id="{{ $item->id }}">
                    <i class="icon-cross"></i>
                </a>
            </div>
        </div>
    </li>
    @empty
    <li class="text-center p-3">Your cart is empty</li>
    @endforelse
</ul>
@if(count($cartItems) > 0)
<div class="ps-cart__footer">
    <div class="ps-cart__total">
        <p>Total:<span>{{ formatAmount($cartItems->sum(function($item) {
            $price = $item->product->getCustomerDiscountPrice() ?: $item->product->getCustomerPrice();
            return $price * $item->qty;
        })) }}</span></p>
    </div>
    <div class="ps-cart__action">
        <a class="ps-btn ps-btn--outline" href="{{ route('cart') }}">View Cart</a>
        <a class="ps-btn" href="{{ route('checkout') }}">Checkout</a>
    </div>
</div>
@endif
