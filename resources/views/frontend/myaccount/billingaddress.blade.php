@extends('layouts.frontend')
@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <main class="main-container billingaddressarea bg-light">
        <div class="myaccount-wrap py-4">
            <div class="container">
                <div class="myaccount-content-block row">
                    <div class="col-md-3">
                        @include('frontend.myaccount.leftsidebar')
                    </div>
                    <div class="col-md-9">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-4">
                                    <i class="fas fa-credit-card mr-3 text-primary fa-2x"></i>
                                    <h2 class="card-title mb-0 pt-0 h4">Billing Address</h2>
                                </div>
                                @if(session()->has('message'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <i class="fas fa-check-circle mr-2"></i>{{ session()->get('message') }}
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                @endif
                                @if(session()->has('error'))
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ session()->get('error') }}
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                @endif
                                <form method="post" action="{{route('billingaddress.update')}}" id="billing-address-form">
                                    @csrf
                                    <input type="hidden" name="address_type" value="billing">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="firstname" class="control-label">
                                                    First Name*
                                                </label>
                                                <input type="text" class="form-control" id="firstname" name="firstname"
                                                       value="{{ $billingAddress ? $billingAddress->firstname : '' }}" required>
                                                @if ($errors->has('firstname'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('firstname') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="lastname" class="control-label">
                                                    Last Name*
                                                </label>
                                                <input type="text" class="form-control" id="lastname" name="lastname"
                                                       value="{{ $billingAddress ? $billingAddress->lastname : '' }}" required>
                                                @if ($errors->has('lastname'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('lastname') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="address1" class="control-label">
                                                    Address Line 1*
                                                </label>
                                                <input type="text" class="form-control" id="address1" name="address1"
                                                       value="{{ $billingAddress ? $billingAddress->address1 : '' }}" required>
                                                @if ($errors->has('address1'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('address1') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="address2" class="control-label">
                                                    Address Line 2 (Optional)
                                                </label>
                                                <input type="text" class="form-control" id="address2" name="address2"
                                                       value="{{ $billingAddress ? $billingAddress->address2 : '' }}">
                                                @if ($errors->has('address2'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('address2') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="country" class="control-label">
                                                    Country*
                                                </label>
                                                <select class="form-control" id="country" name="country_id"
                                                        required>
                                                    <option value="">Select Country</option>
                                                    @foreach($countries as $country)
                                                        <option value="{{ $country->id }}" {{ ($billingAddress && $billingAddress->country_id == $country->id) ? 'selected' : '' }}>{{ $country->title }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="province" class="control-label">
                                                    Province/State*
                                                </label>
                                                <select class="form-control" id="province" name="province_id" required>
                                                    <option value="">Select Province</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="city" class="control-label">
                                                    City*
                                                </label>
                                                <input type="text" class="form-control" id="city" name="city"
                                                       value="{{ $billingAddress ? $billingAddress->city : '' }}" required>
                                                @if ($errors->has('city'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('city') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="zipcode" class="control-label">
                                                    Postal Code/Zipcode*
                                                </label>
                                                <input type="text" class="form-control" id="zipcode" name="zipcode"
                                                       value="{{ $billingAddress ? $billingAddress->zipcode : '' }}" required>
                                                <div class="text-danger" id="error_zipcode" style="display: none;">
                                                    Please enter valid zipcode
                                                </div>
                                                @if ($errors->has('zipcode'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('zipcode') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group mt-4">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save mr-2"></i>Save Billing Address
                                        </button>
                                        <a href="{{route('addresses')}}" class="btn btn-outline-secondary ml-2">
                                            <i class="fas fa-arrow-left mr-2"></i>Back to Addresses
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

{!! JsValidator::formRequest('App\Http\Requests\Frontend\AddressRequest', '#billing-address-form') !!}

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
                    // Set the selected province after loading
                    $("#province").val("{{ $billingAddress ? $billingAddress->province_id : '' }}");
                },
                error: function() {
                    $("#province").html('<option value="">Error loading provinces</option>');
                }
            });
        });

        $(document).ready(function(){
            // Load provinces for the current country
            var selectedCountry = $("#country").val();
            if (selectedCountry) {
                $('#country').trigger('change');
            }
        });

        $(document).on('submit', '#billing-address-form', function(e) {
            e.preventDefault();

            if (!$(this).valid()) return;

            $.ajax({
                type: 'POST',
                url: $(this).attr('action'),
                data: $(this).serialize(),
                success: function(response) {
                    toastr.success(response.message);
                    setTimeout(() => {
                        window.location.reload();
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
@endsection
