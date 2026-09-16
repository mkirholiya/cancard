@extends('layouts.frontend')
@section('content')
    <main class="main-container profilearea bg-light">
        <div class="myaccount-wrap py-4">
            <div class="container">
                <div class="myaccount-content-block row">
                    <div class="col-md-3">
                        @include('frontend.myaccount.leftsidebar')
                    </div>
                    <div class="col-md-9">
                        <div class="right-con address-profile-con">
                            <!-- Page Header -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h2 class="h4 mb-1 text-dark font-weight-bold pt-0">
                                            <i class="icon-bx-user mr-2 text-primary"></i>My Profile
                                        </h2>
                                        <small class="text-muted">Manage your personal information</small>
                                    </div>
                                </div>
                            </div>

                            <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                                <div class="card-body">
                                    @if (session()->has('message'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            {{ session()->get('message') }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif
                                    @if (session()->has('error'))
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            {{ session()->get('error') }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif
                                    <form method="post" id="profile-form" action="{{ route('profile.update', $customerdata->id) }}" >
                                        @csrf
                                        @method('PUT')
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="form-row">
                                                    <div class="col-md-6">
                                                        <label class="profile_label font-weight-bold text-muted">Full Name * </label>
                                                        <input type="text" class="input_field form-control form-control-sm" name="name"
                                                            id="name" value="{{ $customerdata['name'] }}">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="profile_label font-weight-bold text-muted">Title/Role * </label>
                                                        <input type="text" class="input_field form-control form-control-sm" name="posttitle"
                                                            id="posttitle" value="{{ $customerdata['posttitle'] }}">
                                                    </div>
                                                </div>
        
                                                <div class="form-row">
                                                    <div class="col-md-12">
                                                        <label class="profile_label font-weight-bold text-muted">Company Name * </label>
                                                        <input type="text" class="input_field form-control form-control-sm" name="company"
                                                            id="company" value="{{ $customerdata['company'] }}">
                                                    </div>
                                                </div>
        
                                                <div class="form-row">
                                                    <div class="col-md-12">
                                                        <label class="profile_label font-weight-bold text-muted">Industry Type </label>
                                                        <select class="input_field form-control form-control-sm select2-multiple" name="applications[]" multiple>
                                                            @foreach($applications as $application)
                                                            <option value="{{$application->id}}" {{ in_array($application->id, $customerApplications ?? []) ? 'selected' : '' }}>{{$application->applicationname}}</option>
                                                            @endforeach
                                                        </select>
                                                        <small class="text-muted">Select multiple industries as needed</small>
                                                    </div>
                                                </div>
        
                                                <div class="form-row">
                                                    <div class="col-md-6">
                                                        <label class="profile_label font-weight-bold text-muted">Phone Number * </label>
                                                        <input type="text" class="input_field form-control form-control-sm" name="phoneno"
                                                            id="phoneno" value="{{ $customerdata['phoneno'] }}">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="profile_label font-weight-bold text-muted">Fax Number </label>
                                                        <input type="text" class="input_field form-control form-control-sm" name="fax"
                                                            id="fax" value="{{ $customerdata['fax'] }}">
                                                    </div>
                                                </div>
        
                                                <div class="form-row">
                                                    <div class="col-md-12">
                                                        <label class="profile_label font-weight-bold text-muted">Email Address * </label>
                                                        <input type="email" class="input_field form-control form-control-sm" name="email"
                                                            id="email" value="{{ $customerdata['email'] }}">
                                                    </div>
                                                </div>
        
                                                <div class="submit-savechanges p-0 mt-4">
                                                    <button class="btn btn-primary update-profile-btn">
                                                        Update Profile
                                                    </button>
                                                </div>

                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('styles')
<link href="{{ asset('backend/assets/libs/select2/css/select2.min.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script type="text/javascript" src="{{ asset('backend/assets/libs/select2/js/select2.min.js') }}"></script>
    {!! JsValidator::formRequest('App\Http\Requests\Frontend\ProfileRequest', '#profile-form') !!}

<script>
    function fetchProvince(value, selectedProvince) {
        var country = value;
        $.ajax({
            url: "{{ route('frontend.countries.provinces.index', ':country') }}".replace(':country', country),
            type: 'GET',
            success: function(data) {
                $("#province").empty().append('<option value="">Select Province</option>');
                $.each(data, function(key, value) {
                    var selected = (selectedProvince && selectedProvince == value.id) ? 'selected' : '';
                    $("#province").append('<option value="' + value.id + '" ' + selected + '>' + value.title +
                        '</option>');
                });
            }
        });
    }

    $('#profile-form').submit(function(e) {
        e.preventDefault();

        var form = $(this);
        var submitBtn = form.find('button[type="submit"]');

        // Prevent duplicate submissions
        if (form.data('submitted')) {
            return false;
        }
        form.data('submitted', true);

        if (!form.valid()) {
            form.data('submitted', false);
            return;
        }

        $.ajax({
            url: form.attr('action'),
            type: form.attr('method'),
            data: new FormData(form[0]),
            processData: false,
            contentType: false,
            beforeSend: function() {
                submitBtn.attr('disabled', true);
            },
            success: function(response) {
                // Handle success response
                if (response.success) {
                    toastr.success(response.success);

                    setTimeout(() => {
                        location.reload();
                    }, 2000);

                } else {
                    toastr.error(response.success);
                }
            },
            error: function(response) {
                // Handle error response
                if (response.error) {
                    $.each(response.error, function(key, value) {
                        toastr.error(value);
                    });
                }
            },
            complete: function() {
                submitBtn.attr('disabled', false);
                form.data('submitted', false);
            }
        });
    });


    $(document).ready(function() {
        // Initialize Select2 with default theme
        $('.select2-multiple').select2({
            width: '100%'
        });

        // Load provinces on page load
        var currentCountry = $('#country').val();
        var currentProvince = "{{ $customerdata['province'] }}";
        if (currentCountry) {
            fetchProvince(currentCountry, currentProvince);
        }
    });

    $('#country').change(function() {
        fetchProvince($(this).val());
    });
</script>
@endpush

<style>
    .bg-light {
        background-color: #f8f9fa !important;
    }

    .page-header {
        background: white;
        padding: 1.5rem;
        border-radius: 8px;
        box-shadow: 0 1px 6px rgba(0,0,0,0.04);
        margin-bottom: 1.5rem;
    }

    .btn {
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0,0,0,0.12);
    }

    .update-profile-btn {
        padding: 0.75rem 2rem;
        font-size: 1rem;
    }

    .input_field {
        border-radius: 6px;
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .input_field:focus {
        border-color: var(--blue-600);
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
    }

    .profile_label {
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }
</style>
