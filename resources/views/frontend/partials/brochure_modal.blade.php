<!-- Brochure Request Modal -->
<div class="modal fade" id="brochureModal" tabindex="-1" aria-labelledby="brochureModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem; overflow: hidden;">
            <div class="modal-body p-0">
                <div class="row no-gutters">
                    <!-- Left Sidebar - Brand/Info -->
                    <div class="col-md-5 d-none d-md-flex flex-column justify-content-center align-items-center text-white p-4" 
                         style="background: linear-gradient(135deg, #045fac 0%, #103178 100%);">
                        <div class="mb-3 text-center">
                            <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="icon-mdi-file-pdf-box text-primary" style="font-size: 2.25rem;"></i>
                            </div>
                            <h5 class="font-weight-bold mb-1 text-white">Digital Brochure</h5>
                            <p class="opacity-75 small mb-0" style="line-height: 1.4;">
                                Download the complete product specifications and features.
                            </p>
                        </div>
                        <div class="mt-3 pt-3 border-top border-white-50 w-100">
                            <div class="d-flex align-items-center mb-2 small">
                                <i class="icon-mdi-check-circle-outline mr-2 opacity-75"></i>
                                <span>Technical Specifications</span>
                            </div>
                            <div class="d-flex align-items-center mb-2 small">
                                <i class="icon-mdi-check-circle-outline mr-2 opacity-75"></i>
                                <span>Feature Highlights</span>
                            </div>
                            <div class="d-flex align-items-center small">
                                <i class="icon-mdi-check-circle-outline mr-2 opacity-75"></i>
                                <span>Installation Guide</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side - Form -->
                    <div class="col-md-7 p-4 position-relative">
                        <button type="button" class="close position-absolute" data-dismiss="modal" aria-label="Close" style="top: 1rem; right: 1rem; z-index: 10;">
                            <span aria-hidden="true" style="font-size: 1.25rem;">&times;</span>
                        </button>
                        
                        <div class="mb-3">
                            <h5 class="font-weight-bold mb-1 text-dark">Request Brochure</h5>
                            <p class="text-muted small mb-0">The PDF brochure will be sent to your email instantly.</p>
                        </div>

                        <form id="brochureRequestForm">
                            @csrf
                            <input type="hidden" name="product_id" id="modal_product_id">
                            <input type="hidden" name="lang" id="modal_lang">
                            
                            <div id="brochure-alert" class="alert d-none mb-3 py-2 small shadow-sm" style="border-radius: 0.5rem;"></div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-2">
                                        <label for="user_name" class="small font-weight-bold text-dark mb-1">Full Name*</label>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light border-right-0" style="border-radius: 0.4rem 0 0 0.4rem;"><i class="icon-mdi-account-outline"></i></span>
                                            </div>
                                            <input type="text" name="name" id="user_name" class="form-control border-left-0 pl-0" placeholder="John Doe" style="border-radius: 0 0.4rem 0.4rem 0; height: 38px;">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group mb-2">
                                        <label for="user_email" class="small font-weight-bold text-dark mb-1">Email*</label>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light border-right-0" style="border-radius: 0.4rem 0 0 0.4rem;"><i class="icon-mdi-email-outline"></i></span>
                                            </div>
                                            <input type="email" name="email" id="user_email" class="form-control border-left-0 pl-0" placeholder="john@company.com" style="border-radius: 0 0.4rem 0.4rem 0; height: 38px;">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label for="user_contact" class="small font-weight-bold text-dark mb-1">Phone</label>
                                        <div class="input-group input-group-sm">
                                            <input type="text" name="contact_no" id="user_contact" class="form-control" placeholder="+1..." style="border-radius: 0.4rem; height: 38px;">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="user_company" class="small font-weight-bold text-dark mb-1">Company</label>
                                        <div class="input-group input-group-sm">
                                            <input type="text" name="company_name" id="user_company" class="form-control" placeholder="Company Ltd" style="border-radius: 0.4rem; height: 38px;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block font-weight-bold shadow-sm" id="btnSendBrochure" 
                                    style="height: 42px; border-radius: 0.4rem; font-size: 0.95rem; transition: all 0.3s;">
                                <span class="spinner-border spinner-border-sm d-none mr-1" role="status" aria-hidden="true"></span>
                                Send Brochure
                            </button>
                        </form>
                        
                        <div class="mt-3 text-center">
                            <p class="text-muted mb-0" style="font-size: 0.65rem;">
                                <i class="icon-mdi-lock-outline mr-1"></i> Data secure & private.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    #brochureModal .modal-dialog {
        max-width: 650px;
    }
    #brochureModal .btn-primary {
        background-color: #045fac;
        border-color: #045fac;
        box-shadow: 0 4px 14px 0 rgba(4, 95, 172, 0.3);
    }
    #brochureModal .btn-primary:hover {
        background-color: #034d8c;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(4, 95, 172, 0.4);
    }
    #brochureModal .form-control:focus {
        border-color: #045fac;
        box-shadow: none;
        background-color: #fff;
    }
    #brochureModal .input-group-text {
        border-color: #ced4da;
        color: #6b7280;
    }
    #brochureModal .form-control:focus + .input-group-prepend .input-group-text,
    #brochureModal .input-group:focus-within .input-group-text {
        border-color: #045fac;
        background-color: #f8fafc !important;
        color: #045fac;
    }
    #brochureModal .opacity-75 { opacity: 0.75; }
    #brochureModal .help-block.error-help-block {
        font-size: 0.7rem;
        color: #dc3545;
        margin-top: 2px;
        font-weight: 500;
    }
</style>

{!! JsValidator::formRequest('App\Http\Requests\Frontend\BrochureRequest', '#brochureRequestForm') !!}

<script>
    $(document).ready(function() {
        $('.btn-request-brochure').on('click', function(e) {
            e.preventDefault();
            var productId = $(this).data('product-id');
            var lang = $(this).data('lang');
            var langText = lang === 'en' ? 'English' : 'French';

            $('#modal_product_id').val(productId);
            $('#modal_lang').val(lang);
            
            $('#brochure-alert').addClass('d-none').removeClass('alert-success alert-danger');
            $('#brochureRequestForm')[0].reset();
            $('#brochureModal').modal('show');
        });

        // Use JsValidator's submitHandler for AJAX submission
        var brochureValidator = $('#brochureRequestForm').data('validator');
        if (brochureValidator) {
            brochureValidator.settings.submitHandler = function (form) {
                sendBrochureAjax(form);
                return false;
            };
        }

        function sendBrochureAjax(form) {
            var $btn = $('#btnSendBrochure');
            var $spinner = $btn.find('.spinner-border');
            var $form = $(form);

            $btn.prop('disabled', true);
            $spinner.removeClass('d-none');
            $('#brochure-alert').addClass('d-none');

            $.ajax({
                url: "{{ route('product.send.brochure') }}",
                type: "POST",
                data: $form.serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#brochure-alert').text(response.message).addClass('alert-success').removeClass('d-none');
                        setTimeout(function() {
                            $('#brochureModal').modal('hide');
                        }, 2500);
                    } else {
                        $('#brochure-alert').text(response.message).addClass('alert-danger').removeClass('d-none');
                    }
                },
                error: function(xhr) {
                    var message = 'Something went wrong. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    $('#brochure-alert').text(message).addClass('alert-danger').removeClass('d-none');
                },
                complete: function() {
                    $btn.prop('disabled', false);
                    $spinner.addClass('d-none');
                }
            });
        }
    });
</script>
