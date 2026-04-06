{{--
    Expects $productdetails (Product model).
    Rows backed by settings are omitted when admin text is empty (icon + copy hidden).
--}}
@php
    use App\Services\ShopFulfillmentMessages;
    $deliveryLine = ShopFulfillmentMessages::deliveryLineForProductOrNull($productdetails);
    $secureLine = ShopFulfillmentMessages::securePaymentsOrNull();
    $warrantyLine = ShopFulfillmentMessages::warrantyOrNull();
@endphp
<div class="card h-100 rounded-md product-delivery-options-card mb-3">
    <div class="card-body small text-muted">
        <h6 class="text-dark font-weight-bold mb-3">Delivery options</h6>
        <ul class="list-unstyled mb-0 product-delivery-options-card__list">
            @if ($deliveryLine !== null)
                <li class="d-flex mb-3 product-delivery-options-card__row">
                    <span class="text-secondary mt-0 mr-2 product-delivery-options-card__icon" aria-hidden="true">
                        <i class="mdi mdi-truck-delivery-outline" aria-hidden="true"></i>
                    </span>
                    <span>{{ $deliveryLine }}</span>
                </li>
            @endif
            @if ($secureLine !== null)
                <li class="d-flex mb-3 product-delivery-options-card__row">
                    <span class="text-secondary mt-0 mr-2 product-delivery-options-card__icon" aria-hidden="true">
                        <i class="mdi mdi-lock-outline" aria-hidden="true"></i>
                    </span>
                    <span>{{ $secureLine }}</span>
                </li>
            @endif
            <li class="d-flex mb-3 product-delivery-options-card__row product-delivery-options-card__row--stock">
                <span class="text-secondary mt-0 mr-2 product-delivery-options-card__icon" aria-hidden="true">
                    <i class="fas fa-box"></i>
                </span>
                <span>
                    @if ($productdetails->isOutOfStock())
                        <span class="text-danger">Out of stock</span>
                    @elseif ($productdetails->isStockTracked() && (int) $productdetails->stock_quantity === 0 && $productdetails->allowsBackorders())
                        <span class="text-info">Out of stock (temporarily)</span>
                    @else
                        <span class="text-success">In stock</span>
                    @endif
                </span>
            </li>
            @if ($warrantyLine !== null)
                <li class="d-flex mb-3 product-delivery-options-card__row">
                    <span class="text-secondary mt-0 mr-2 product-delivery-options-card__icon" aria-hidden="true">
                        <i class="mdi mdi-shield-check-outline" aria-hidden="true"></i>
                    </span>
                    <span>{{ $warrantyLine }}</span>
                </li>
            @endif
        </ul>
    </div>
</div>
