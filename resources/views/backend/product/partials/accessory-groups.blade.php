@php
    $accInitialGroupCount = isset($accessoryGroups) ? $accessoryGroups->count() : 0;
@endphp
{{-- Product accessories: groups with items (optional photo, name, USD price). --}}
<div class="accordion-item mb-2 overflow-hidden">
    <h2 class="accordion-header" id="heading-product-accessories">
        <button class="accordion-button border-1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-product-accessories" aria-expanded="false" aria-controls="collapse-product-accessories">
            <span class="d-flex align-items-center gap-2">
                <i class="icon-mdi-puzzle-outline text-primary"></i>
                <span>Product accessories</span>
            </span>
        </button>
    </h2>
    <div id="collapse-product-accessories" class="accordion-collapse border-1 collapse" aria-labelledby="heading-product-accessories">
        <div class="accordion-body p-4">
            <p class="text-muted small mb-3">
                Shoppers pick one item per group. Optional <strong>item photo</strong> appears on the storefront tile. Prices are in <strong>USD</strong>.
            </p>
            <div id="acc-groups-container">
                @php $gIdx = 0; @endphp
                @foreach($accessoryGroups ?? [] as $group)
                    <div class="acc-group-card border p-3 mb-3" data-acc-group="{{ $gIdx }}">
                        <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
                            <div class="flex-grow-1" style="min-width:200px;">
                                <label class="form-label small text-muted mb-1">Group name</label>
                                <input type="text" class="form-control form-control-sm acc-group-name-input" name="acc_groups[{{ $gIdx }}][name]" value="{{ $group->name }}" placeholder="e.g. Battery capacity">
                            </div>
                            <div class="flex-shrink-0" style="min-width:180px;">
                                <label class="form-label small text-muted mb-1">Selection type</label>
                                <select class="form-select form-select-sm" name="acc_groups[{{ $gIdx }}][selection_type]">
                                    <option value="single" {{ ($group->selection_type ?? 'single') === 'single' ? 'selected' : '' }}>Single choice (Radio)</option>
                                    <option value="multiple" {{ ($group->selection_type ?? 'single') === 'multiple' ? 'selected' : '' }}>Multiple choice (Checkbox)</option>
                                </select>
                            </div>
                            <button type="button" class="btn btn-outline-danger btn-sm acc-remove-group mt-3 mt-sm-4">
                                <i class="icon-mdi-delete-outline"></i> Remove group
                            </button>
                        </div>
                        <div class="acc-items-container">
                            @php $iIdx = 0; @endphp
                            @foreach($group->items as $item)
                                <div class="acc-item-row border p-3 mb-3 bg-light">
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-2">
                                            <label class="form-label small text-muted mb-0">Item photo</label>
                                            <input type="file" class="form-control form-control-sm acc-item-image-input" name="acc_groups[{{ $gIdx }}][items][{{ $iIdx }}][item_image]" accept="image/jpeg,image/png,image/webp,image/gif">
                                            <input type="hidden" class="acc-item-image-existing" name="acc_groups[{{ $gIdx }}][items][{{ $iIdx }}][item_image_existing]" value="{{ $item->item_image ?? '' }}">
                                            <div class="acc-item-image-preview mt-1">
                                                @if(!empty($item->item_image))
                                                    <img src="{{ asset('storage/uploads/product-accessories/'.$item->item_image) }}" alt="" class="img-thumbnail acc-item-preview-img" style="max-height:52px;max-width:100%;">
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small text-muted mb-0">Item name</label>
                                            <input type="text" class="form-control form-control-sm" name="acc_groups[{{ $gIdx }}][items][{{ $iIdx }}][name]" value="{{ $item->item_name }}" placeholder="e.g. 12 hr battery">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label small text-muted mb-0">Price (USD)</label>
                                            <input type="number" step="0.01" min="0" class="form-control form-control-sm" name="acc_groups[{{ $gIdx }}][items][{{ $iIdx }}][price]" value="{{ $item->price }}">
                                        </div>
                                        <div class="col-md-1">
                                            <label class="form-label small text-muted mb-1 d-block text-center">Default</label>
                                            <div class="form-check d-flex justify-content-center">
                                                <input type="checkbox" class="form-check-input" name="acc_groups[{{ $gIdx }}][items][{{ $iIdx }}][is_default]" value="1" {{ $item->is_default ? 'checked' : '' }}>
                                            </div>
                                        </div>
                                        <div class="col-md-2 text-md-end">
                                            <button type="button" class="btn btn-soft-secondary btn-sm acc-remove-item mt-3 mt-md-0">
                                                <i class="icon-mdi-close"></i> Remove item
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @php $iIdx++; @endphp
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-sm acc-add-item mt-1">
                            <i class="icon-mdi-plus"></i> Add item
                        </button>
                    </div>
                    @php $gIdx++; @endphp
                @endforeach
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm" id="acc-add-group">
                <i class="icon-mdi-folder-plus-outline me-1"></i> Add accessory group
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
const AdminProductAccessories = {
    groupSeq: {{ (int) $accInitialGroupCount }},

    itemRowHtml(g, i) {
        const base = 'acc_groups[' + g + '][items][' + i + ']';

        return '' +
            '<div class="acc-item-row border p-3 mb-3 bg-light">' +
            '<div class="row g-2 align-items-end">' +
            '<div class="col-md-2">' +
            '<label class="form-label small text-muted mb-0">Item photo</label>' +
            '<input type="file" class="form-control form-control-sm acc-item-image-input" name="' + base + '[item_image]" accept="image/jpeg,image/png,image/webp,image/gif">' +
            '<input type="hidden" class="acc-item-image-existing" name="' + base + '[item_image_existing]" value="">' +
            '<div class="acc-item-image-preview mt-1"></div>' +
            '</div>' +
            '<div class="col-md-4">' +
            '<label class="form-label small text-muted mb-0">Item name</label>' +
            '<input type="text" class="form-control form-control-sm" name="' + base + '[name]" value="" placeholder="Item name">' +
            '</div>' +
            '<div class="col-md-1">' +
            '<label class="form-label small text-muted mb-0">Price (USD)</label>' +
            '<input type="number" step="0.01" min="0" class="form-control form-control-sm" name="' + base + '[price]" value="0">' +
            '</div>' +
            '<div class="col-md-1">' +
            '<label class="form-label small text-muted mb-1 d-block text-center">Default</label>' +
            '<div class="form-check d-flex justify-content-center">' +
            '<input type="checkbox" class="form-check-input" name="' + base + '[is_default]" value="1">' +
            '</div>' +
            '</div>' +
            '<div class="col-md-2 text-md-end">' +
            '<button type="button" class="btn btn-soft-secondary btn-sm acc-remove-item mt-3 mt-md-0"><i class="icon-mdi-close"></i> Remove item</button>' +
            '</div>' +
            '</div>' +
            '</div>';
    },

    groupCardHtml(g) {
        return '' +
            '<div class="acc-group-card border p-3 mb-3" data-acc-group="' + g + '">' +
            '<div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">' +
            '<div class="flex-grow-1" style="min-width:200px;">' +
            '<label class="form-label small text-muted mb-1">Group name</label>' +
            '<input type="text" class="form-control form-control-sm acc-group-name-input" name="acc_groups[' + g + '][name]" value="" placeholder="e.g. Monitor size">' +
            '</div>' +
            '<div class="flex-shrink-0" style="min-width:180px;">' +
            '<label class="form-label small text-muted mb-1">Selection type</label>' +
            '<select class="form-select form-select-sm" name="acc_groups[' + g + '][selection_type]">' +
            '<option value="single" selected>Single choice (Radio)</option>' +
            '<option value="multiple">Multiple choice (Checkbox)</option>' +
            '</select>' +
            '</div>' +
            '<button type="button" class="btn btn-outline-danger btn-sm acc-remove-group mt-3 mt-sm-4">' +
            '<i class="icon-mdi-delete-outline"></i> Remove group</button>' +
            '</div>' +
            '<div class="acc-items-container"></div>' +
            '<button type="button" class="btn btn-outline-secondary btn-sm acc-add-item mt-1">' +
            '<i class="icon-mdi-plus"></i> Add item</button>' +
            '</div>';
    },

    nextItemIndex($group) {
        return $group.find('.acc-item-row').length;
    },

    init() {
        const self = this;

        $('#acc-add-group').on('click', function (e) {
            e.preventDefault();
            const g = self.groupSeq++;
            $('#acc-groups-container').append(self.groupCardHtml(g));
        });

        $('#acc-groups-container').on('click', '.acc-add-item', function (e) {
            e.preventDefault();
            const $card = $(this).closest('.acc-group-card');
            const g = parseInt($card.data('acc-group'), 10);
            const i = self.nextItemIndex($card);
            const $row = $(self.itemRowHtml(g, i));
            $card.find('.acc-items-container').append($row);
        });

        $('#acc-groups-container').on('click', '.acc-remove-item', function (e) {
            e.preventDefault();
            $(this).closest('.acc-item-row').remove();
        });

        $('#acc-groups-container').on('click', '.acc-remove-group', function (e) {
            e.preventDefault();
            $(this).closest('.acc-group-card').remove();
        });

        $('#acc-groups-container').on('change', '.acc-item-image-input', function () {
            const input = this;
            const $preview = $(input).closest('.col-md-2').find('.acc-item-image-preview');
            $preview.empty();
            if (!input.files || !input.files[0]) {
                return;
            }
            const reader = new FileReader();
            reader.onload = function (ev) {
                $preview.html('<img src="' + ev.target.result + '" alt="" class="img-thumbnail acc-item-preview-img" style="max-height:52px;max-width:100%;">');
            };
            reader.readAsDataURL(input.files[0]);
            $(input).siblings('.acc-item-image-existing').val('');
        });
    }
};

$(() => AdminProductAccessories.init());
</script>
@endpush
