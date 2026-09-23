<div class="row">
    <div class="col-md-12">
        <label class="form-label font-weight-bold">Street address *</label>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <input class="form-control mb-2" type="text" name="sstreetaddress1" id="sstreetaddress1"
                        placeholder="House number and street name" value="">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <input class="form-control" type="text" name="sstreetaddress2" id="sstreetaddress2"
                        placeholder="Apartment, suite, unit, etc. (optional)" value="">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-md-6">
        <div class="form-group">
            <label class="form-label font-weight-bold">Country *</label>
            <select class="form-control" id="s_country" name="scountry_id">
                <option value="">Select Country</option>
                @foreach($countries as $country)
                    <option value="{{ $country->id }}" data-iso="{{ strtoupper($country->iso_code ?? '') }}">{{ $country->title }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="form-group">
            <label class="form-label font-weight-bold">Province/State *</label>
            <select class="form-control" id="s_province" name="sprovince_id">
                <option value="">Select Province</option>
            </select>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label class="form-label font-weight-bold">City *</label>
            <input class="form-control" type="text" name="scity" id="scity" value="">
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="form-group">
            <label class="form-label font-weight-bold d-inline-flex align-items-center">
                Postal code *
                <a href="javascript:void(0);" class="text-info ml-1 postcode-tooltip-trigger"
                   data-toggle="tooltip"
                   data-html="true"
                   data-placement="top"
                   data-trigger="click hover"
                   title="<div class='text-left py-1'><div><strong>Canada:</strong> A1A 2B2</div><div><strong>USA:</strong> 12345</div></div>"
                   style="text-decoration: none; cursor: pointer;">
                    <i class="icon-info-circle" style="font-size: 15px;"></i>
                </a>
            </label>
            <input class="form-control" type="text" name="spostcode" id="spostcode" value="">
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Check if Google Geocode API is configured
    var googleGeocodeEnabled = '{{ config("services.google.geocode_api_key") }}' !== '';

    // Handle country change for shipping form
    $(document).on('change', '#s_country', function(event, selectedProvinceId) {
        $('#spostcode').val('');

        var countryId = $(this).val();
        var provinceSelect = $('#s_province');

        if (countryId) {
            // Show processing status
            provinceSelect.prop('disabled', true).html('<option value="">Processing...</option>');

            // Load provinces via AJAX using existing API route
            $.ajax({
                url: '/api/provinces',
                method: 'GET',
                data: { country_id: countryId },
                success: function(response) {
                    provinceSelect.html('<option value="">Select Province</option>');
                    if (response && response.length > 0) {
                        $.each(response, function(key, province) {
                            var selected = (province.id == selectedProvinceId) ? ' selected' : '';
                            var iso = (province.iso_code || '').replace(/"/g, '&quot;');
                            provinceSelect.append('<option value="' + province.id + '" data-iso="' + iso + '"' + selected + '>' + province.title + '</option>');
                        });
                    } else {
                        provinceSelect.append('<option value="">No provinces available</option>');
                    }
                },
                error: function(xhr, status, error) {
                    provinceSelect.html('<option value="">Error loading provinces</option>');
                },
                complete: function() {
                    provinceSelect.prop('disabled', false);
                }
            });
        } else {
            provinceSelect.prop('disabled', false).html('<option value="">Select Province</option>');
        }
    });

    // Google Places Autocomplete functionality
    if (googleGeocodeEnabled) {
        var shippingAddressTimeout;
        var shippingPredictions = [];

        // Function to get place predictions with improved debouncing
        function getShippingPredictions(input) {
            clearTimeout(shippingAddressTimeout);

            // Don't search if input is too short or empty
            if (input.length < 3) {
                hideShippingSuggestions();
                return;
            }

            // Debounce: wait 800ms after user stops typing
            shippingAddressTimeout = setTimeout(function() {
                $.ajax({
                    url: '{{ route("checkout.place-predictions") }}',
                    method: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        input: input
                    },
                    success: function(response) {
                        if (response.success && response.predictions) {
                            shippingPredictions = response.predictions;
                            showShippingSuggestions(response.predictions);
                        } else {
                            hideShippingSuggestions();
                        }
                    },
                    error: function(xhr, status, error) {
                        hideShippingSuggestions();
                    }
                });
            }, 800); // 800ms debounce delay
        }

        // Function to get place details when prediction is selected
        function getShippingPlaceDetails(placeId) {
            $.ajax({
                url: '{{ route("checkout.place-details") }}',
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    place_id: placeId
                },
                success: function(response) {
                    if (response.success && response.data) {
                        var data = response.data;

                        // Auto-fill form fields with new simplified response
                        if (data.streetaddress1) {
                            $('input[name="sstreetaddress1"]').val(data.streetaddress1);
                        }

                        if (data.streetaddress2) {
                            $('input[name="sstreetaddress2"]').val(data.streetaddress2);
                        } else {
                            $('input[name="sstreetaddress2"]').val('');
                        }

                        if (data.city) {
                            $('input[name="scity"]').val(data.city);
                        }

                        if (data.postcode) {
                            $('input[name="spostcode"]').val(data.postcode);
                        }

                        // Set country if available
                        if (data.country_id) {
                            // Pass province ID as event data when triggering country change
                            $('#s_country').val(data.country_id).trigger('change', [data.province_id]);

                            // Set postal code after country change (country change clears it)
                            if (data.postcode) {
                                $('input[name="spostcode"]').val(data.postcode).trigger('input');
                            }
                        }

                        hideShippingSuggestions();
                    }
                },
                error: function(xhr, status, error) {
                    hideShippingSuggestions();
                }
            });
        }

        // Function to show suggestions dropdown
        function showShippingSuggestions(predictions) {
            var $street1 = $('input[name="sstreetaddress1"]');
            var suggestionsHtml = '<div class="shipping-address-suggestions" style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ddd; border-top: none; max-height: 200px; overflow-y: auto; z-index: 1000;">';

            predictions.forEach(function(prediction) {
                suggestionsHtml += '<div class="suggestion-item" data-place-id="' + prediction.place_id + '" style="padding: 10px; cursor: pointer; border-bottom: 1px solid #eee;">' + prediction.description + '</div>';
            });

            suggestionsHtml += '</div>';

            // Remove existing suggestions
            $('.shipping-address-suggestions').remove();

            // Add new suggestions
            $street1.parent().css('position', 'relative');
            $street1.parent().append(suggestionsHtml);

            // Handle click on suggestions
            $('.suggestion-item').click(function() {
                var placeId = $(this).data('place-id');
                getShippingPlaceDetails(placeId);
            });
        }

        // Function to hide suggestions
        function hideShippingSuggestions() {
            $('.shipping-address-suggestions').remove();
        }

        // Add autocomplete listeners to shipping address fields
        $('input[name="sstreetaddress1"]').on('input', function() {
            var input = $(this).val();
            if (input.length >= 3) {
                getShippingPredictions(input);
            } else {
                hideShippingSuggestions();
            }
        });

        // Hide suggestions when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('input[name="sstreetaddress1"], .shipping-address-suggestions').length) {
                hideShippingSuggestions();
            }
        });
    } else {
        console.log('Shipping: Google Places API not configured, autocomplete disabled');
    }
});
</script>
