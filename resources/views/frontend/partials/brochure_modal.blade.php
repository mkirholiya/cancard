<!-- Brochure Request Modal -->
<div class="modal fade" id="brochureModal" tabindex="-1" aria-labelledby="brochureModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1.5rem; overflow: hidden;">
            <div class="modal-body p-0">
                <div class="row no-gutters">
                    <div class="col-12 p-5 text-center">
                        <button type="button" class="close position-absolute" data-dismiss="modal" aria-label="Close" style="top: 1.5rem; right: 1.5rem; z-index: 10;">
                            <span aria-hidden="true" style="font-size: 1.5rem;">&times;</span>
                        </button>
                        
                        <div class="mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center bg-primary-light rounded-circle mb-3" style="width: 80px; height: 80px; background: rgba(4, 95, 172, 0.1);">
                                <i class="mdi mdi-email-fast-outline text-primary" style="font-size: 2.5rem;"></i>
                            </div>
                            <h3 class="font-weight-bold mb-2">Get the Brochure</h3>
                            <p class="text-muted">Enter your email to receive the <span id="modal_lang_text" class="font-weight-bold"></span> brochure for this product instantly.</p>
                        </div>

                        <form id="brochureRequestForm" class="text-left">
                            @csrf
                            <input type="hidden" name="product_id" id="modal_product_id">
                            <input type="hidden" name="lang" id="modal_lang">
                            
                            <div id="brochure-alert" class="alert d-none mb-4 py-2 small" style="border-radius: 0.75rem;"></div>

                            <div class="form-group mb-4">
                                <label for="user_email" class="small font-weight-bold text-uppercase tracking-wider text-muted mb-2 d-block">Email Address</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-right-0" style="border-radius: 0.75rem 0 0 0.75rem;">
                                            <i class="mdi mdi-email-outline text-muted"></i>
                                        </span>
                                    </div>
                                    <input type="email" name="email" id="user_email" class="form-control border-left-0 pl-0" 
                                           required placeholder="you@example.com" 
                                           style="border-radius: 0 0.75rem 0.75rem 0; height: 50px; font-size: 1rem;">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block font-weight-bold" id="btnSendBrochure" 
                                    style="height: 55px; border-radius: 0.75rem; font-size: 1.1rem; transition: all 0.2s;">
                                <span class="spinner-border spinner-border-sm d-none mr-2" role="status" aria-hidden="true"></span>
                                Send to My Email
                            </button>
                        </form>
                        
                        <p class="mt-4 small text-muted mb-0">
                            <i class="mdi mdi-shield-check-outline mr-1"></i> Your privacy is important to us.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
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
    }
    #brochureModal .input-group-text {
        border-color: #ced4da;
    }
    #brochureModal .form-control:focus + .input-group-prepend .input-group-text,
    #brochureModal .input-group:focus-within .input-group-text {
        border-color: #045fac;
    }
</style>

<script>
    $(document).ready(function() {
        $('.btn-request-brochure').on('click', function(e) {
            e.preventDefault();
            var productId = $(this).data('product-id');
            var lang = $(this).data('lang');
            var langText = lang === 'en' ? 'English' : 'French';

            $('#modal_product_id').val(productId);
            $('#modal_lang').val(lang);
            $('#modal_lang_text').text(langText);
            $('#brochure-alert').addClass('d-none').removeClass('alert-success alert-danger');
            $('#brochureRequestForm')[0].reset();
            $('#brochureModal').modal('show');
        });

        $('#brochureRequestForm').on('submit', function(e) {
            e.preventDefault();
            
            var $btn = $('#btnSendBrochure');
            var $spinner = $btn.find('.spinner-border');
            var $form = $(this);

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
        });
    });
</script>
