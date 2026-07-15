@isset($productdetails)
    @php
        $raw = $productdetails->qty_discount_tiers ?? [];
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : [];
        }
        if (!is_array($raw)) {
            $raw = [];
        }
        $tiersRows = [];
        foreach ($raw as $t) {
            if (is_object($t)) {
                $t = (array) $t;
            }
            if (!is_array($t) || empty($t['min_qty'])) {
                continue;
            }
            $mq = (int) $t['min_qty'];
            $pc = isset($t['percent']) ? (float) $t['percent'] : 0.0;
            if ($mq < 1 || $pc <= 0) {
                continue;
            }
            $tiersRows[] = ['min_qty' => $mq, 'percent' => min(100.0, $pc)];
        }
        usort($tiersRows, function ($a, $b) {
            return $a['min_qty'] <=> $b['min_qty'];
        });
    @endphp
    @if (count($tiersRows) > 0)
        <div class="product-volume-offers card border-0 shadow-sm mb-3" role="region"
            aria-labelledby="product-volume-offers-heading">
            <div class="product-volume-offers__head card-body py-2 px-3 border-bottom">
                <h2 class="h6 mb-0 font-weight-bold text-dark d-flex align-items-center"
                    id="product-volume-offers-heading">
                    <span
                        class="product-volume-offers__icon rounded-circle d-inline-flex align-items-center justify-content-center mr-2 text-white bg-primary"
                        aria-hidden="true">
                        <i class="icon-mdi-percent"></i>
                    </span>
                    Offers
                </h2>
                <p class="small text-muted mb-0 mt-2">Volume discounts available for this product.</p>
            </div>
            <ul class="list-group list-group-flush product-volume-offers__list mb-0" role="list">
                @foreach ($tiersRows as $row)
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                        <span class="text-muted small">Buy {{ $row['min_qty'] }}+</span>
                        <span
                            class="font-weight-bold text-success small">{{ rtrim(rtrim(number_format($row['percent'], 2, '.', ''), '0'), '.') }}%
                            off unit price</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
@endisset
