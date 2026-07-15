{{--
    Expects $productdetails (Product model).
    Rows backed by settings are omitted when admin text is empty (icon + copy hidden).
--}}
@isset($productdetails)
    @php
        $deliveryLine = \App\Services\ShopFulfillmentMessages::deliveryLineForProductOrNull($productdetails);
        $secureLine = \App\Services\ShopFulfillmentMessages::securePaymentsOrNull();
        $warrantyLine = \App\Services\ShopFulfillmentMessages::warrantyOrNull();
    @endphp
    <div class="product-delivery-options-card card border-0 shadow-sm mb-3" role="region"
        aria-labelledby="product-delivery-options-heading">
        <div class="product-delivery-options-card__head card-body py-2 px-3 border-bottom">
            <h2 class="h6 mb-0 font-weight-bold text-dark d-flex align-items-center" id="product-delivery-options-heading">
                <span
                    class="product-delivery-options-card__title-icon rounded-circle d-inline-flex align-items-center justify-content-center mr-2 text-white bg-primary"
                    aria-hidden="true">
                    <i class="icon-mdi-truck-outline"></i>
                </span>
                Delivery options
            </h2>
            <p class="small text-muted mb-0 mt-2">Shipping, secure checkout, and availability for this product.</p>
        </div>
        <ul class="list-group list-group-flush product-delivery-options-card__list mb-0" role="list">
            @if ($deliveryLine !== null)
                <li class="list-group-item d-flex align-items-start py-2 px-3">
                    <span class="product-delivery-options-card__row-icon text-secondary mr-3 flex-shrink-0"
                        aria-hidden="true">
                        <i class="icon-mdi-truck-delivery-outline"></i>
                    </span>
                    <span class="small text-muted">{{ $deliveryLine }}</span>
                </li>
            @endif
            @if ($secureLine !== null)
                <li class="list-group-item d-flex align-items-start py-2 px-3">
                    <span class="product-delivery-options-card__row-icon text-secondary mr-3 flex-shrink-0"
                        aria-hidden="true">
                        <i class="icon-mdi-lock-outline"></i>
                    </span>
                    <span class="small text-muted">{{ $secureLine }}</span>
                </li>
            @endif
            <li
                class="list-group-item d-flex align-items-start py-2 px-3 product-delivery-options-card__row product-delivery-options-card__row--stock">
                <span class="product-delivery-options-card__row-icon text-secondary mr-3 flex-shrink-0"
                    aria-hidden="true">
                    <i class="icon-mdi-package-variant"></i>
                </span>
                <span class="small text-muted">
                    @if ($productdetails->isOutOfStock())
                        <span class="text-danger font-weight-bold">Out of stock</span>
                    @elseif ($productdetails->isStockTracked() && (int) $productdetails->stock_quantity === 0 && $productdetails->allowsBackorders())
                        <span class="text-info font-weight-bold">Out of stock (temporarily)</span>
                    @else
                        <span class="text-success font-weight-bold">In stock</span>
                    @endif
                </span>
            </li>
            @if ($warrantyLine !== null)
                <li class="list-group-item d-flex align-items-start py-2 px-3">
                    <span class="product-delivery-options-card__row-icon text-secondary mr-3 flex-shrink-0"
                        aria-hidden="true">
                        <i class="icon-mdi-shield-check-outline"></i>
                    </span>
                    <span class="small text-muted">{{ $warrantyLine }}</span>
                </li>
            @endif
        </ul>
    </div>
@endisset
