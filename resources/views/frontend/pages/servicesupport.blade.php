@extends('layouts.frontend')
@section('title', 'Service Support and Maintenance')
@section('description', 'Experience comprehensive support and maintenance services for metal tag embossers, plastic card
    embossers, ID card printers, Capsa medication carts, procedure carts, and workstations on wheels. Our expertise includes
    metal tag embosser repair and maintenance, plastic card embosser repair and maintenance, ID card printer repair and
    maintenance, Capsa medication carts repair and maintenance, procedure carts repair and maintenance, and workstations on
    wheels repair and maintenance. Keep your essential equipment functioning at its best with our dedicated solutions')
@push('styles')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endpush
@section('content')
    <!-- Datetime picker -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

    <section class="hero-banner py-5 text-center" style="background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url({{ URL::asset('frontend/img/service-support-banner.webp') }}); background-size: cover; background-position: center;">
        <div class="py-4">
            <h1 class="ps-banner__title text-white mb-0"><b>Service & Support</b></h1>
            <p class="service-heading-1">Cancard offers and supports complete hardware service coverage</p>
        </div>
    </section>

    <div class="container pb-5">
        <div class="container main">
            <div class="service-program">
                <h2 class="text-center mb-5">Service Program</h2>
                <div class="row text-center">
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body">
                                <div class="mb-3">
                                    <img src="{{ URL::asset('frontend/img/maintenance.jpeg') }}" width="100" height="100"
                                        class="img-fluid rounded-circle" alt="Preventive Maintenance">
                                </div>
                                <h3 class="h5 font-weight-bold">Preventive Maintenance</h3>
                                <p>Periodic inspection and preventive maintenance.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body">
                                <div class="mb-3">
                                    <img src="{{ URL::asset('frontend/img/Responsive-services.jpeg') }}" width="100"
                                        height="100" class="img-fluid rounded-circle" alt="Break Fix">
                                </div>
                                <h3 class="h5 font-weight-bold">Break Fix</h3>
                                <p>Responsive service on all products and services we sell.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body">
                                <div class="mb-3">
                                    <img src="{{ URL::asset('frontend/img/Thier-party.jpeg') }}" width="100" height="100"
                                        class="img-fluid rounded-circle" alt="Third Party Agent">
                                </div>
                                <h3 class="h5 font-weight-bold">Third Party Agent</h3>
                                <p>Providing services on all qualified third party equipment.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-light">
        <div class="container">
            <div class="service-contact py-5">
                <div class="container">
                    <div class="text-center mb-5">
                        <h2>For Service, contact us</h2>
                        <p class="text-muted">Fill out the form below and our team will get back to you shortly</p>
                    </div>
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <form id="service-support-form" method="POST" action="{{ route('servicesupportrequest') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-10 mx-auto">
                                        <div class="row">
                                            <!-- Full Name -->
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                                <input class="form-control @error('fullname') is-invalid @enderror"
                                                    type="text" name="fullname" placeholder="Your name"
                                                    value="{{ old('fullname') }}" required>
                                                @error('fullname')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Email -->
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                                <input class="form-control @error('email') is-invalid @enderror" type="email"
                                                    name="email" placeholder="Your email" value="{{ old('email') }}" required>
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Company Name -->
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                                <input class="form-control @error('company_name') is-invalid @enderror"
                                                    type="text" name="company_name" placeholder="Company Name"
                                                    value="{{ old('company_name') }}" required>
                                                @error('company_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Address -->
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Address (Service Location) <span class="text-danger">*</span></label>
                                                <input class="form-control @error('address') is-invalid @enderror"
                                                    type="text" name="address" placeholder="Service Location"
                                                    value="{{ old('address') }}" required>
                                                @error('address')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Phone -->
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Phone Number</label>
                                                <input class="form-control @error('phoneno') is-invalid @enderror"
                                                    type="text" name="phoneno" placeholder="Phone Number"
                                                    value="{{ old('phoneno') }}">
                                                @error('phoneno')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Product Name -->
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                                <input class="form-control @error('product_name') is-invalid @enderror"
                                                    type="text" name="product_name" placeholder="Product Name"
                                                    value="{{ old('product_name') }}" required>
                                                @error('product_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Product Type -->
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Product Type <span class="text-danger">*</span></label>
                                                <input class="form-control @error('product_type') is-invalid @enderror"
                                                    type="text" name="product_type" placeholder="Product Type"
                                                    value="{{ old('product_type') }}" required>
                                                @error('product_type')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>



                                            <!-- Service Type -->
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Service Type <span class="text-danger">*</span></label>
                                                <select class="custom-select @error('service_type') is-invalid @enderror"
                                                    name="service_type" id="service_type" required>
                                                    <option value="">Select Service Type</option>
                                                    <option value="Remote" {{ old('service_type') == 'Remote' ? 'selected' : '' }}>Remote</option>
                                                    <option value="Onsite" {{ old('service_type') == 'Onsite' ? 'selected' : '' }}>Onsite</option>
                                                </select>
                                                @error('service_type')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Visit Date -->
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Tentative Visit Date</label>
                                                <div class="input-group">
                                                    <input class="form-control datepicker @error('visit_date') is-invalid @enderror"
                                                        type="text" name="visit_date" placeholder="Select date"
                                                        value="{{ old('visit_date') }}" readonly autocomplete="off"
                                                        data-provide="datepicker" data-date-format="yyyy-mm-dd"
                                                        data-date-start-date="0d" data-date-autoclose="true">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text"><i class="fa fa-calendar-alt"></i></span>
                                                    </div>
                                                    @error('visit_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Issue -->
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Issue <span class="text-danger">*</span></label>
                                                <textarea class="form-control @error('issue') is-invalid @enderror"
                                                    name="issue" placeholder="Please describe the issue"
                                                    rows="3" required>{{ old('issue') }}</textarea>
                                                @error('issue')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Message -->
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Additional Information</label>
                                                <textarea class="form-control @error('message') is-invalid @enderror"
                                                    name="message" placeholder="Any additional information"
                                                    rows="3">{{ old('message') }}</textarea>
                                                @error('message')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- File Upload -->
                                            <div class="col-12 mb-4">
                                                <label class="form-label">Upload Supporting Files</label>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input @error('product_image') is-invalid @enderror"
                                                        id="product_image" name="product_image">
                                                    <label class="custom-file-label" for="product_image">Choose file (JPG, JPEG, PNG, WebP - Max 2MB)</label>
                                                    @error('product_image')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <small class="form-text text-muted">Accepted formats: jpg, jpeg, png, webp - Max size: 2MB</small>
                                            </div>

                                            <!-- Recaptcha -->
                                            <div class="col-12 mb-4">
                                                <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                                                @error('g-recaptcha-response')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Terms and Conditions -->
                                            <div class="col-12 mb-4">
                                                <div class="form-check">
                                                    <input class="form-check-input @error('acceptance') is-invalid @enderror"
                                                        type="checkbox" name="acceptance" id="acceptance" value="1" required>
                                                    <label class="form-check-label" for="acceptance">
                                                        I have read and agree to the
                                                        <a href="{{ route('termsandconditions') }}" target="_blank" class="text-primary">
                                                            Terms and Conditions *
                                                        </a>
                                                    </label>
                                                    @error('acceptance')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Submit Button -->
                                            <div class="col-12 text-center">
                                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                                    Submit Request
                                                </button>
                                            </div>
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
    <div class="">
        <div class="container">
            <div class="service-agreement py-5">
                <div class="container">
                    <h2 class="text-center mb-5 pt-0">Service Agreement</h2>
                    <div class="row">
                        <!-- Comprehensive Plan -->
                        <div class="col-lg-4 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center p-4">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                                        <i class="fas fa fa-hands-holding fa-2x text-white"></i>
                                    </div>
                                    <h4 class="h5 font-weight-bold mb-4">COMPREHENSIVE</h4>
                                    <ul class="list-unstyled text-left">

                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>3 Scheduled preventative maintenance inspections annually, Labour and travel costs included.
                                        </li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Cleaning, Lubricating and minor adjustments</li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Minor parts replacement if necessary (example Flex cables, springs, Screws) during
                                            inspection visit.</li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Report any noticeable worn major components on work order.</li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Maintain a journal log of all service calls by machine. This journal is reviewed
                                            periodically and significant trends will be discussed with client.</li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Emergency service requests will be performed on a demand basis including Labour and travel.
                                        </li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Unlimited unscheduled emergency calls.</li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Unlimited Telephone support.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Limited Plan -->
                        <div class="col-lg-4 mb-4">
                            <div class="card h-100 border-0 shadow">
                                <div class="card-body text-center p-4">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                                        <i class="fas fa-check-circle fa-2x text-white"></i>
                                    </div>
                                    <h4 class="h5 font-weight-bold mb-4">LIMITED</h4>

                                    <ul class="list-unstyled text-left">
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i> 3 Scheduled preventative maintenance inspections</li>

                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>3 Scheduled preventative maintenance inspections annually, Labour and travel costs included.
                                        </li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Cleaning, Lubricating and minor adjustments</li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Minor parts replacement if necessary (example Flex cables, springs, Screws) during
                                            inspection visit.</li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Report any noticeable worn major components on work order.</li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Maintain a journal log of all service calls by machine. This journal is reviewed
                                            periodically and significant trends will be discussed with client.</li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Emergency service requests will be performed on a demand basis including Labour and travel.
                                        </li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Limited to one unscheduled emergency call between pm inspections visits.</li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Additional emergency requests will be billed at our current published rate.</li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Unlimited Telephone support.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Inspection Only -->
                        <div class="col-lg-4 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center p-4">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                                        <i class="fas fa-glasses fa-2x text-white"></i>
                                    </div>
                                    <h4 class="h5 font-weight-bold mb-4">INSPECTION ONLY</h4>
                                    <ul class="list-unstyled text-left">
                                        <li class="mb-3"><i class="fas fa-check-circle text-success mr-2"></i> 3 Scheduled inspections annually</li>

                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>3 Scheduled preventative maintenance inspections annually, Labour and travel costs included.
                                        </li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Cleaning, Lubricating and minor adjustments</li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Minor parts replacement if necessary (example Flex cables, springs, Screws) during
                                            inspection visit.</li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Report any noticeable worn major components on work order.</li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Maintain a journal log of all service calls by machine. This journal is reviewed
                                            periodically and significant trends will be discussed with client.</li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-times-circle text-muted mr-2"></i>Major components such as Main logic boards, control boards, motors are not covered under
                                            this agreement.
                                        </li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Emergency service calls will be billed at our current published rates.</li>
                                        <li class="d-flex align-items-baseline mb-2"><i class="fas fa-times-circle text-muted mr-2"></i>Our agreement will not cover damage due to neglect or abuse.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script>
        $(document).ready(function() {
            // Initialize datepicker
            $(".datepicker").datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true,
                orientation: 'bottom auto',
                todayBtn: 'linked',
                clearBtn: true
            });

            // Update file input label with selected file name
            $("#product_image").on('change', function() {
                var fileName = $(this).val().split('\\').pop();
                if (fileName) {
                    $(this).next('.custom-file-label').html(fileName);
                } else {
                    $(this).next('.custom-file-label').html('Choose file (JPG, JPEG, PNG, WebP - Max 2MB)');
                }
            });

            // Form validation feedback
            $('input, select, textarea').on('invalid', function(e) {
                $(this).addClass('is-invalid');
            });
        });
    </script>
    <script src="https://www.google.com/recaptcha/api.js"></script>
    <!-- Laravel Javascript Validation -->
    {!! JsValidator::formRequest('App\Http\Requests\ServiceSupportRequest', '#service-support-form')->ignore(
        ':hidden.custom-hide',
    ) !!}
@endsection
