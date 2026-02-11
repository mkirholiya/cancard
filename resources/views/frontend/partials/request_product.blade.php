{{-- <!-- Trigger Button -->
<a href="#" data-toggle="modal" data-target="#requestProductModal"
   class="btn btn-primary text-white py-1 px-2 mt-1">
    Request Product
</a> --}}

@push('styles')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endpush

<!-- Modal -->
<div class="modal fade" id="requestProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-xl modal-content-custom">
            <div class="modal-header bg-primary text-white border-0 modal-header-custom">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <i class="fas fa-box-open fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0 font-weight-bold text-white modal-title-custom">Request New Product</h5>
                        <small class="opacity-90">Get personalized product recommendations</small>
                    </div>
                </div>
                <button type="button" class="btn btn-link text-white p-0 close-btn-custom" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><i class="fa fa-times"></i></span>
                </button>
            </div>

            <div class="modal-body p-4 modal-body-custom">
                <form method="post" action="{{ route('product.request') }}" id="requestProductForm" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="name" class="form-label mb-1 fw-semibold text-secondary form-label-custom">Your Name *</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-end-0 input-group-prepend-custom">
                                            <i class="fas fa-user text-muted"></i>
                                        </span>
                                    </div>
                                    <input class="form-control border-left-0 pl-0 input-group-append-custom" type="text" name="name" id="name" placeholder="Enter your full name" required class="input-control-custom">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="company_name" class="form-label mb-1 fw-semibold text-secondary form-label-custom">Company Name (optional)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-end-0 input-group-prepend-custom">
                                            <i class="fas fa-building text-muted"></i>
                                        </span>
                                    </div>
                                    <input class="form-control border-left-0 pl-0 input-group-append-custom" type="text" name="company_name" id="company_name" placeholder="Enter company name" class="input-control-custom">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="business_name" class="form-label mb-1 fw-semibold text-secondary form-label-custom">Business Name (optional)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-end-0 input-group-prepend-custom">
                                            <i class="fas fa-briefcase text-muted"></i>
                                        </span>
                                    </div>
                                    <input class="form-control border-left-0 pl-0 input-group-append-custom" type="text" name="business_name" id="business_name" placeholder="Enter business name" class="input-control-custom">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row" style="display: none !important;">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="phone_number" class="form-label mb-1 fw-semibold text-secondary form-label-custom">Phone Number *</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-end-0 input-group-prepend-custom">
                                            <i class="fas fa-phone text-muted"></i>
                                        </span>
                                    </div>
                                    <input class="form-control border-left-0 pl-0 rounded-0" type="text" name="phone_number" id="phone_number" placeholder="Enter phone number" class="input-control-with-append">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-primary input-group-append-custom" id="submit-mobile-otp" class="input-append-custom">
                                            <i class="fas fa-paper-plane mr-1"></i>
                                            <span>Send OTP</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3 otp-field">
                                <label for="mobile_otp" class="form-label mb-1 fw-semibold text-secondary form-label-custom">Mobile OTP *</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-end-0 input-group-prepend-custom">
                                            <i class="fas fa-key text-muted"></i>
                                        </span>
                                    </div>
                                    <input class="form-control border-left-0 pl-0 input-group-append-custom" type="text" name="mobile_otp" id="mobile_otp" placeholder="Enter mobile OTP" class="input-control-custom">
                                </div>
                            </div>
                        </div>
                    </div>

                    @guest
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="email" class="form-label mb-1 fw-semibold text-secondary form-label-custom">Email Address *</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-white border-end-0 input-group-prepend-custom">
                                                <i class="fas fa-envelope text-muted"></i>
                                            </span>
                                        </div>
                                        <input class="form-control border-left-0 pl-0 rounded-0" type="email" name="email" id="email" placeholder="Enter email address" required class="input-control-with-append">
                                        <div class="input-group-append input-group-append-custom">
                                            <button type="button" class="btn btn-outline-primary input-group-append-custom" id="submit-email-otp" class="input-append-custom">
                                                <i class="fas fa-paper-plane mr-1"></i>
                                                <span>Send OTP</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3 otp-field">
                                    <label for="otp" class="form-label mb-1 fw-semibold text-secondary form-label-custom">Verify OTP *</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-white border-end-0 input-group-prepend-custom">
                                                <i class="fas fa-shield-alt text-muted"></i>
                                            </span>
                                        </div>
                                        <input type="text" class="form-control border-left-0 pl-0 input-group-append-custom" name="otp" id="otp" placeholder="Enter OTP received to your email" required class="input-control-custom">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                    @endguest

                    <div class="form-group mb-3">
                        <label for="message" class="form-label mb-1 fw-semibold text-secondary form-label-custom">
                            <i class="fas fa-comment-dots text-muted mr-1"></i>
                            Your Message *
                        </label>
                        <textarea class="form-control" name="message" id="message" rows="3" placeholder="Tell us about your product requirements..." required class="textarea-custom"></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="image" class="form-label mb-1 fw-semibold text-secondary form-label-custom">
                            <i class="fas fa-image mr-1"></i>
                            Upload Image (optional)
                        </label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="image" name="image" accept="image/*">
                            <label class="custom-file-label" for="image" class="custom-file-label-custom">Choose file...</label>
                        </div>
                        <small class="form-text text-muted">Supported formats: JPG, PNG, GIF, WebP (Max size: 5MB)</small>
                    </div>

                    <div class="form-group mb-3">
                        <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}" data-callback="onSubmit2"></div>
                        <input type="hidden" name="g-recaptcha-response-2" id="g-recaptcha-response-2">
                    </div>

                    <div class="alert alert-light border-0 bg-soft-warning rounded-lg mb-3 alert-custom">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle mr-2 text-primary"></i>
                            <small class="mb-0 text-secondary">
                                By submitting this form, you agree to Cancard's
                                <a target="_blank" href="{{ route('privacypolicy') }}" class="fw-semibold text-primary text-decoration-none">Privacy Policy</a>
                                and <a target="_blank" href="{{ route('termsandconditions') }}" class="fw-semibold text-primary text-decoration-none">Terms of Service</a>.
                            </small>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light px-4 mr-2" data-dismiss="modal" class="btn-cancel-custom">
                            Cancel
                        </button>
                        <button type="submit" id="submit-button" class="btn btn-primary px-4 rounded-pill" class="btn-submit-custom">
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            <span class="btn-text">Submit Request</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
{!! JsValidator::formRequest('App\Http\Requests\Frontend\ProductAdviceRequest', '#requestProductForm', []) !!}

<script>
    $(document).ready(function() {
        // Handle custom file input label update
        $('#image').on('change', function() {
            const fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').addClass("selected").html(fileName || 'Choose file...');
        });

        // Handle mobile OTP
        $(document).on('click', '#submit-mobile-otp', function() {
            const phoneNumber = $('#phone_number').val();
            if (!phoneNumber) {
                toastr.info('Please enter phone number.');
                return;
            }

            const $btn = $(this);
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>Sending...');

            // Send OTP via AJAX
            $.ajax({
                url: '{{ route('send.otp', 'mobile') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    phone_number: phoneNumber,
                    otp_type: 'mobile'
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success('OTP sent to your mobile number');
                        $('#mobile_otp').focus();
                    } else {
                        toastr.error(response.message || 'Failed to send OTP. Please try again.');
                    }
                },
                error: function(xhr) {
                    const errorMsg = xhr.responseJSON?.message || 'An error occurred. Please try again.';
                    toastr.error(errorMsg);
                },
                complete: function() {
                    $btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i><span>Send OTP</span>');
                }
            });
        });

        // Handle email OTP
        $(document).on('click', '#submit-email-otp', function() {
            const email = $('#email').val();

            if (!email) {
                toastr.info('Please enter email.');
                return;
            }

            const $btn = $(this);
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>Sending...');

            // Send OTP via AJAX
            $.ajax({
                url: '{{ route('send.otp') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    email: email,
                    otp_type: 'email'
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success('OTP sent to your email');
                        $('#otp').focus();
                    } else {
                        toastr.error(response.message || 'Failed to send OTP. Please try again.');
                    }
                },
                error: function(xhr) {
                    const errorMsg = xhr.responseJSON?.message || 'An error occurred. Please try again.';
                    toastr.error(errorMsg);
                },
                complete: function() {
                    $btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i><span>Send OTP</span>');
                }
            });
        });

    });

    // Handle form submission
    $('#requestProductForm').on('submit', function(e) {
        e.preventDefault();
        const $form = $(this);
        const $btn = $form.find('button[type="submit"]');
        if ($form.valid()) {
            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: new FormData(this),
                contentType: false,
                processData: false,
                beforeSend: () => {
                    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>Sending...');
                },
                success: (res) => {
                    if (res.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Request Submitted!',
                            text: res.message,
                            confirmButtonColor: '#007bff'
                        });

                        $('#requestProductForm')[0].reset();
                        $form.find('.is-invalid').removeClass('is-invalid');
                        $form.find('.invalid-feedback').remove();
                        $('.custom-file-label').text('Choose file...');
                        $('#requestProductModal').modal('hide');
                    } else {
                        toastr.error(res.message || 'Something went wrong');
                    }
                    $btn.prop('disabled', false).html('<span class="btn-text">Submit Request</span>');
                },
                error: (xhr) => {
                    const response = xhr.responseJSON;
                    if (response && response.errors) {
                        // Display all validation errors
                        Object.values(response.errors).forEach(error => {
                            toastr.error(Array.isArray(error) ? error[0] : error);
                        });
                    } else {
                        toastr.error(response?.message || 'Something went wrong');
                    }
                    $btn.prop('disabled', false).html('<span class="btn-text">Submit Request</span>');
                },
                complete: () => {
                    $btn.prop('disabled', false).html('<span class="btn-text">Submit Request</span>');
                },
            });
        }
    });

    // Reset form when modal is closed
    $('#requestProductModal').on('hidden.bs.modal', function () {
        $('#requestProductForm')[0].reset();
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        $('.custom-file-label').text('Choose file...');
    });
</script>

<script>
    function onSubmit2(token) {
        document.getElementById('g-recaptcha-response-2').value = token;
    }
</script>
@endpush

