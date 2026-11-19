<!-- Modal Header -->
<div class="modal-header">
    <h4 class="modal-title">Edit Address</h4>
    <button type="button" class="close" data-dismiss="modal" style="font-size: 20px;padding: 15px 20px;">&times;</button>
</div>

<!-- Modal body -->
<div class="modal-body">
    <form action="{{ route('update.more.addresses') }}" method="POST" id="edit-address-form">
        @csrf
        <input type="hidden" name="id" value="{{ $address->id }}">

        <div class="form-row row">
            <div class="col-12 form-group">
                <div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="address_type"
                            id="edit_address_type_billing" value="billing"
                            {{ $address->address_type == 'billing' ? 'checked' : '' }}>
                        <label class="form-check-label" for="edit_address_type_billing">Billing Address</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="address_type"
                            id="edit_address_type_shipping" value="shipping"
                            {{ $address->address_type == 'shipping' ? 'checked' : '' }}>
                        <label class="form-check-label" for="edit_address_type_shipping">Shipping Address</label>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="form-row row">
                <div class="col-6 form-group">
                    <label class="control-label" for="firstname">First Name*</label> <input autocomplete="off"
                        class="form-control card-num" placeholder="Enter First Name" name="firstname" id="firstname"
                        type="text" value="{{$address->firstname}}">
                </div>
                <div class="col-6 form-group">
                    <label class="control-label" for="lastname">Last Name*</label> <input autocomplete="off"
                        class="form-control card-num" placeholder="Enter Last Name" name="lastname" id="lastname"
                        type="text" value="{{$address->lastname}}">
                </div>
            </div> --}}
        <div class="form-row">
            <div class="col-md-6 form-group">
                <label class="control-label" for="address1">Address Line 1*</label> <input autocomplete="off"
                    class="form-control card-num" placeholder="Enter Address Line 1" name="address1" id="address1"
                    type="text" value="{{ $address->address1 }}" required>
            </div>
            <div class="col-md-6 form-group">
                <label class="control-label font-12" for="address2">Address Line 2(Optional)</label> <input
                    autocomplete="off" class="form-control card-cvc" placeholder="Enter Address Line 2" type="text"
                    name="address2" id="address2" value="{{ $address->address2 }}">
            </div>
        </div>

        <div class="form-row">
            <div class="col-6 form-group">
                <label class="control-label font-12" for="country">Country*</label>
                <select name="country_id" id="country" class="form-control" required>
                    <option value="">Select Country</option>
                    @foreach ($countries as $country)
                        @if ($address->country_id == $country->id)
                            <option value="{{ $country->id }}" selected>{{ $country->title }}</option>
                        @else
                            <option value="{{ $country->id }}">{{ $country->title }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="col-6 form-group">
                <label class="control-label font-12" for="province">Province/State*</label>
                <select name="province_id" id="province" class="form-control" required>
                    <option value="">Select Province</option>
                </select>
            </div>
            <div class="col-6 form-group">
                <label class="control-label font-12" for="city">City*</label> <input autocomplete="off"
                    class="form-control card-cvc" placeholder="Enter City" type="text" name="city" id="city"
                    value="{{ $address->city }}" required>
            </div>
            <div class="col-md-6 mb-2">
                <label class="control-label font-12" for="zipcode">Postal Code/Zipcode*</label> <input
                    autocomplete="off" class="form-control card-cvc" placeholder="Enter Zipcode/Postal Code"
                    type="text" name="zipcode" id="zipcode" value="{{ $address->zipcode }}" required>
                <span style="color: red;display: none;" id="error_zipcode">Please enter valid Zipcode/Postal Code</span>
            </div>
        </div>

        <hr>

        <div class="text-right float-right">
            <button type="submit" class="btn btn-primary mr-2">Update</button>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>
    </form>
</div>

{!! JsValidator::formRequest('App\Http\Requests\Frontend\AddressRequest', '#edit-address-form') !!}

<script>
    $(document).on('change', '#country', function() {
        let country_id = $(this).val();

        $.ajax({
            type: 'GET',
            url: "/api/provinces?country_id=" + country_id,
            beforeSend: function() {
                $("#province").html('<option value="">Loading...</option>');
            },
            success: function(response) {
                var options = '<option value="">Select Province</option>';
                var currentProvinceId = "{{ $address->province_id }}";

                $.each(response, function(index, province) {
                    var selected = (province.id == currentProvinceId) ? 'selected' : '';
                    options += '<option value="' + province.id + '" ' + selected + '>' +
                        province.title + '</option>';
                });
                $("#province").html(options);
            },
            error: function() {
                $("#province").html('<option value="">Error loading provinces</option>');
            }
        });
    });

    $(document).ready(function() {
        // Load provinces for the current country
        var selectedCountry = $("#country").val();
        if (selectedCountry) {
            $('#country').trigger('change');
        }
    });

    $(document).on('submit', '#edit-address-form', function(e) {
        e.preventDefault();

        if (!$(this).valid()) return;

        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(response) {
                toastr.success(response.message);
                $('#myModal').modal('hide');
                setTimeout(() => {
                    window.location.href = "{{ route('addresses') }}";
                }, 2000);
            },
            error: function(response) {
                console.log(response)

                var errors = response.responseJSON.errors;
                for (var field in errors) {
                    toastr.error(errors[field][0]);
                }
            }
        });
    });
</script>
