<!-- Modal Header -->
<div class="modal-header">
    <h4 class="modal-title">Add Address</h4>
    <button type="button" class="close" data-dismiss="modal" style="font-size: 20px;padding: 15px 20px;">&times;</button>
</div>

<!-- Modal body -->
<div class="modal-body">
    <form action="{{ route('add.more.address') }}" id="address-form" method="POST">
        <div class="card-body bg-white">
            @csrf
            <input type="hidden" name="user_id" value="{{ $customerdata->id }}">

            <div class="form-row row">
                <div class="col-12 form-group mb-3">
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="address_type" id="address_type_billing" value="billing">
                            <label class="form-check-label" for="address_type_billing">Billing Address</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="address_type" id="address_type_shipping" value="shipping" checked>
                            <label class="form-check-label" for="address_type_shipping">Shipping Address</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-row row">
                <div class="col-6 form-group mb-3">
                    <label class="control-label" for="firstname">First Name*</label> <input autocomplete="off"
                        class="form-control card-num" placeholder="Enter First Name" name="firstname" id="firstname"
                        type="text">
                </div>
                <div class="col-6 form-group mb-3">
                    <label class="control-label" for="lastname">Last Name*</label> <input autocomplete="off"
                        class="form-control card-num" placeholder="Enter Last Name" name="lastname" id="lastname"
                        type="text">
                </div>
            </div>

            <div class="form-row row">
                <div class="col-md-6 form-group mb-3">
                    <label class="control-label" for="address1">Address Line 1*</label> <input autocomplete="off"
                        class="form-control card-num" placeholder="Enter Address Line 1" name="address1" id="address1"
                        type="text">
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label class="control-label font-12" for="address2">Address Line 2(Optional)</label> <input
                        autocomplete="off" class="form-control card-cvc" placeholder="Enter Address Line 2"
                        type="text" name="address2" id="address2">
                </div>
            </div>

            <div class="form-row">

                <div class="col-6 form-group mb-3">
                    <label class="control-label font-12" for="country">Country*</label>
                    <select name="country_id" id="country" class="form-control">
                        <option value="">Select Country</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}">{{ $country->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 form-group mb-3">
                    <label class="control-label font-12" for="province">Province/State*</label>
                    <select name="province_id" id="province" class="form-control">
                        <option value="">Select Province</option>
                    </select>
                </div>
                <div class="col-6 form-group mb-3">
                    <label class="control-label font-12" for="city">City*</label> <input autocomplete="off"
                        class="form-control card-cvc" placeholder="Enter City" type="text"
                        name="city" id="city">
                </div>
                <div class="col-md-6 mb-2">
                    <label class="control-label font-12" for="zipcode">Postal Code/Zipcode*</label> <input
                        autocomplete="off" class="form-control card-cvc" placeholder="Enter Zipcode/Postal Code"
                        type="text" name="zipcode" id="zipcode">
                </div>
            </div>

            <hr>

            <div class="text-right float-right">
                <button type="submit" class="btn btn-primary mr-2">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </form>
</div>

{!! JsValidator::formRequest('App\Http\Requests\Frontend\AddressRequest', '#address-form') !!}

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
                $.each(response, function(index, province) {
                    options += '<option value="' + province.id + '">' + province.title + '</option>';
                });
                $("#province").html(options);
            },
            error: function() {
                $("#province").html('<option value="">Error loading provinces</option>');
            }
        });
    });

    $(document).on('submit', '#address-form', function(e) {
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
                    window.location.reload();
                }, 2000);
            },
            error: function(response) {
                console.log(response);
                var errors = response.responseJSON.errors;
                for (var field in errors) {
                    toastr.error(errors[field][0]);
                }
            }
        });
    });
</script>

