{{-- Volume discount tiers only. unit_multiplier lives in General next to Vendor. --}}
@php
    $p = $product ?? null;
    $tierRows = old('qty_discount_tiers');
    if ($tierRows === null && $p) {
        $tierRows = $p->qty_discount_tiers;
    }
    if (!is_array($tierRows)) {
        $tierRows = [];
    }
    if (count($tierRows) === 0) {
        $tierRows = [['min_qty' => '', 'percent' => '']];
    }
@endphp

<div class="row g-3">
    <div class="col-12">
        <div class="table-responsive border bg-white">
            <table class="table table-sm align-middle mb-0" id="qty-discount-tiers-table">
                <thead class="table-light">
                    <tr>
                        <th>Min. quantity</th>
                        <th>Discount %</th>
                        <th class="text-end"></th>
                    </tr>
                </thead>
                <tbody id="qty-discount-tiers-tbody">
                    @foreach ($tierRows as $idx => $row)
                        <tr class="qty-discount-tier-row">
                            <td>
                                <input type="number" name="qty_discount_tiers[{{ $idx }}][min_qty]" class="form-control form-control-sm tier-min-qty" min="1" step="1" value="{{ $row['min_qty'] ?? '' }}" placeholder="e.g. 10">
                            </td>
                            <td>
                                <input type="number" name="qty_discount_tiers[{{ $idx }}][percent]" class="form-control form-control-sm tier-percent" min="0" max="100" step="0.01" value="{{ $row['percent'] ?? '' }}" placeholder="e.g. 5">
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger js-remove-qty-tier" title="Remove tier">&times;</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <button type="button" class="btn btn-sm btn-soft-secondary mt-2" id="js-add-qty-tier">
            <i class="icon-mdi-plus"></i> Add tier
        </button>
        @error('qty_discount_tiers')
            <span class="text-danger small d-block mt-1">{{ $message }}</span>
        @enderror
    </div>
</div>
