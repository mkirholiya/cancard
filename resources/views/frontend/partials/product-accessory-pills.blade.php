{{-- Expects: $accessoryGroups, $productdetails --}}
@if ($accessoryGroups->count() > 0)
    <input type="hidden" name="accessories_json" id="accessories_json" value="[]">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0 font-weight-bold text-dark">Accessories</h2>
        <button type="button" class="btn btn-link btn-sm text-muted p-0 js-reset-all-accessories" style="font-size: 0.75rem; text-decoration: underline; display: none;">Reset All</button>
    </div>

    @foreach ($accessoryGroups as $accGroup)
        <div class="form-group product-accessory-group mb-0 {{ $loop->last ? '' : 'product-accessory-group--bordered' }}">
            <div class="product-accessory-group__head mb-2 d-flex justify-content-between align-items-end">
                <h3 class="h6 mb-0 font-weight-bold text-dark product-accessory-group__title" id="acc-group-label-{{ $accGroup->id }}">
                    {{ $accGroup->name }}
                </h3>
                <button type="button" class="btn btn-link btn-sm text-primary p-0 js-clear-accessory-group" data-group-id="{{ $accGroup->id }}" style="font-size: 0.7rem; display: none;">Clear</button>
            </div>
            <div class="product-accessory-pill-rail position-relative"
                 data-group-id="{{ $accGroup->id }}"
                 data-group-name="{{ e($accGroup->name) }}"
                 data-selection-type="{{ $accGroup->selection_type ?? 'single' }}"
                 role="{{ ($accGroup->selection_type ?? 'single') === 'multiple' ? 'group' : 'radiogroup' }}"
                 aria-labelledby="acc-group-label-{{ $accGroup->id }}">
                <div class="js-product-accessory-slider product-accessory-pill-slider">
                    @foreach ($accGroup->items as $accItem)
                        @php
                            $accDisk = \Illuminate\Support\Facades\Storage::disk('public');
                            $itemImgSrc = '';
                            if (!empty($accItem->item_image) && $accDisk->exists('uploads/product-accessories/'.$accItem->item_image)) {
                                $itemImgSrc = asset('storage/uploads/product-accessories/'.$accItem->item_image);
                            }
                            $hasThumb = $itemImgSrc !== '';
                            $accRadioId = 'acc_radio_'.$accGroup->id.'_'.$accItem->id;
                        @endphp
                        @php
                            $isMultiple = ($accGroup->selection_type ?? 'single') === 'multiple';
                            $inputType = $isMultiple ? 'checkbox' : 'radio';
                            $inputName = $isMultiple ? 'accessory_opt_'.$accGroup->id.'[]' : 'accessory_opt_'.$accGroup->id;
                            $pillClass = $isMultiple ? 'product-accessory-pill--checkbox' : 'product-accessory-pill--radio';
                        @endphp
                        <div class="product-accessory-pill-slide">
                            <label for="{{ $accRadioId }}"
                                class="product-accessory-pill {{ $pillClass }} mb-0"
                                data-item-id="{{ $accItem->id }}"
                                data-item-name="{{ e($accItem->item_name) }}"
                                data-item-price="{{ number_format((float) $accItem->price, 2, '.', '') }}"
                                data-product-gallery-id=""
                                data-accessory-img-src="{{ e($itemImgSrc) }}"
                                data-accessory-img-zoom="{{ e($itemImgSrc) }}">
                                <input type="{{ $inputType }}"
                                    name="{{ $inputName }}"
                                    id="{{ $accRadioId }}"
                                    class="product-accessory-radio sr-only"
                                    value="{{ $accItem->id }}">
                                <span class="product-accessory-pill__inner d-flex align-items-center">
                                    @if ($hasThumb)
                                        <span class="product-accessory-pill__thumb-wrap flex-shrink-0">
                                            <img src="{{ e($itemImgSrc) }}" alt="{{ e(Str::limit($accItem->item_name, 120)) }}" class="product-accessory-pill__img" loading="lazy" title="Click to enlarge">
                                        </span>
                                    @endif
                                    <span class="product-accessory-pill__text-col min-width-0 flex-grow-1 {{ $hasThumb ? 'pl-2' : '' }}">
                                        <span class="product-accessory-pill__name d-block">{{ Str::limit($accItem->item_name, 64) }}</span>
                                        @if (!$productdetails->hideprice)
                                            <span class="product-accessory-pill__price d-block">
                                                @if ((float) $accItem->price > 0)
                                                    +{{ formatAmount($accItem->price) }}
                                                @endif
                                            </span>
                                        @endif
                                    </span>
                                </span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
@endif
