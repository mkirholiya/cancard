{{-- Requires $productdetails; show only when product has accessory groups and price is visible. --}}
@if (($accessoryGroups ?? collect())->count() > 0 && !$productdetails->hideprice)
    <div id="product-configuration-estimate" class="product-configuration-estimate card border-0 shadow-sm mb-4 text-dark">
        <div class="product-configuration-estimate__accent" aria-hidden="true"></div>
        <div class="card-body p-4">
            <div class="d-flex align-items-start mb-3">
                <div class="product-configuration-estimate__icon flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center text-white">
                    <i class="mdi mdi-tag-multiple-outline" aria-hidden="true"></i>
                </div>
                <div class="pl-3 min-width-0 flex-grow-1">
                    <div class="text-uppercase text-muted small font-weight-bold product-configuration-estimate__eyebrow">Your configuration</div>
                    <div class="d-flex flex-wrap align-items-baseline justify-content-between gap-2">
                        <span class="mb-0 text-muted small">Estimated price per unit</span>
                        <span class="mb-0 font-weight-bold text-primary h4" id="cfg-unit-total" translate="no">—</span>
                    </div>
                </div>
            </div>
            <p class="text-muted small mb-3 product-configuration-estimate__meta" id="cfg-base-options-meta"></p>
            <div class="product-configuration-estimate__lines rounded p-3 mb-0">
                <div class="d-flex align-items-center mb-2 text-muted small font-weight-bold">
                    <i class="mdi mdi-format-list-bulleted mr-2" aria-hidden="true"></i>
                    <span>What&rsquo;s included in this total</span>
                </div>
                <ul class="list-unstyled mb-0 text-secondary small" id="cfg-accessory-lines"></ul>
            </div>
            <div class="mt-3 pt-3 border-top text-muted small d-none product-configuration-estimate__qty-row" id="cfg-qty-total-row">
                <div class="d-flex justify-content-between align-items-baseline">
                    <span>Quantity <span id="cfg-qty-label">1</span> · Line total</span>
                    <span class="font-weight-bold text-dark" id="cfg-line-total" translate="no">—</span>
                </div>
            </div>
        </div>
    </div>

    @include('frontend.partials.product-delivery-options-card')

    @once
        @push('scripts')
            <script>
                window.refreshProductConfigurationEstimate = function () {
                    var $form = $('#productaddtocart');
                    var $panel = $('#product-configuration-estimate');
                    if (!$form.length || !$panel.length || typeof formatAmount !== 'function') {
                        return;
                    }
                    var baseSale = parseFloat($form.attr('data-config-base-sale'), 10);
                    var baseOrig = parseFloat($form.attr('data-config-base-original'), 10);
                    if (!isFinite(baseSale)) {
                        baseSale = 0;
                    }
                    if (!isFinite(baseOrig)) {
                        baseOrig = baseSale;
                    }
                    var opt = 0;
                    var optLabel = '';
                    if ($('#productoptionid').length) {
                        var $opt = $('#productoptionid option:selected');
                        opt = parseFloat($opt.attr('data-price'), 10);
                        if (!isFinite(opt)) {
                            opt = 0;
                        }
                        optLabel = $.trim($opt.text() || '');
                    }
                    var acc = 0;
                    var accLines = [];
                    $form.find('.product-accessory-pill-rail').each(function () {
                        var $rail = $(this);
                        var $pills = $rail.find('.product-accessory-pill--active');
                        if (!$pills.length) {
                            return;
                        }
                        $pills.each(function () {
                            var $pill = $(this);
                            var p = parseFloat($pill.attr('data-item-price'), 10);
                            if (!isFinite(p)) {
                                p = 0;
                            }
                            acc += p;
                            var gName = ($rail.attr('data-group-name') || '').toString().trim();
                            var iName = ($pill.attr('data-item-name') || '').toString().trim();
                            if (!iName) {
                                iName = $.trim($pill.clone().children().remove().end().text());
                            }
                            if (gName || iName) {
                                accLines.push({ g: gName, n: iName, p: p });
                            }
                        });
                    });
                    var addons = opt + acc;
                    var unitSale = baseSale + addons;
                    var unitOrig = baseOrig + addons;
                    if ($('#productdiscountprice').length) {
                        $('#productdiscountprice').html(formatAmount(unitSale));
                    }
                    if ($('#productprice').length) {
                        if ($('#productdiscountprice').length) {
                            $('#productprice').html(formatAmount(unitOrig));
                        } else {
                            $('#productprice').html(formatAmount(unitSale));
                        }
                    }
                    $('#cfg-unit-total').text(formatAmount(unitSale));
                    $('#cfg-base-options-meta').text(
                        'Base ' + formatAmount(baseSale) + ' · Options & add-ons ' + formatAmount(addons)
                    );
                    var $ul = $('#cfg-accessory-lines').empty();
                    var lineClass = 'd-flex justify-content-between align-items-baseline py-2 cfg-estimate__line';
                    if ($('#productoptionid').length && opt > 0 && optLabel) {
                        $ul.append(
                            $('<li/>')
                                .addClass(lineClass)
                                .append(
                                    $('<span/>').addClass('pr-2').text('Product option — ' + optLabel),
                                    $('<span/>').addClass('text-nowrap font-weight-bold text-dark').text('+' + formatAmount(opt))
                                )
                        );
                    }
                    accLines.forEach(function (row) {
                        var label = row.g ? row.g + ' — ' + row.n : row.n;
                        var priceTxt = row.p > 0 ? '+' + formatAmount(row.p) : 'Included';
                        $ul.append(
                            $('<li/>')
                                .addClass(lineClass)
                                .append(
                                    $('<span/>').addClass('pr-2').text(label),
                                    $('<span/>').addClass('text-nowrap font-weight-bold').addClass(row.p > 0 ? 'text-dark' : 'text-success').text(priceTxt)
                                )
                        );
                    });
                    if (!$ul.children().length) {
                        $ul.append($('<li/>').addClass('text-muted py-2').text('No optional add-ons selected.'));
                    }
                    var qty = parseInt($('#qty').val(), 10);
                    if (!isFinite(qty) || qty < 1) {
                        qty = 1;
                    }
                    var $qtyRow = $('#cfg-qty-total-row');
                    if (qty > 1) {
                        $('#cfg-qty-label').text(qty);
                        $('#cfg-line-total').text(formatAmount(unitSale * qty));
                        $qtyRow.removeClass('d-none');
                    } else {
                        $qtyRow.addClass('d-none');
                    }
                };
            </script>
        @endpush
    @endonce
@endif
