<!-- Modal -->
<div class="modal fade" id="editProductAdviceModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Product Request</h5>
                <a type="button" class="btn close font-size-18 p-0 m-0" data-bs-dismiss="modal" aria-label="Close" style="height: 22px; line-height: 6px;">
                    <span aria-hidden="true"><i class="icon-mdi-close"></i></span>
                </a>
            </div>
            <div class="modal-body">
                <form method="POST" id="edit-productadvice-form" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="form-label mb-1" for="edit-image">Suggested Product Image</label>
                                <input type="file" class="form-control" id="edit-image" name="image" accept="image/*">
                                <div>
                                    <img id="edit-image-preview" class="img-fluid w-100 py-2" src="{{asset('assets/images/default.jpg')}}" alt="Image Preview">
                                </div>
                                <p class="text-muted">Leave empty to keep the existing image</p>
                                <button type="button" class="btn btn-primary" id="search-product">
                                    <span class="search-text">Search Product</span>
                                    <span class="search-loading" style="display:none;">
                                        <i class="icon-mdi-loading mdi-spin"></i> Searching...
                                    </span>
                                </button>
                                <div id="google-shopping-links" style="display:none;" class="mt-2">
                                    <small class="text-muted">Search on:</small><br>
                                    <a href="#" id="google-shopping-link" target="_blank" class="btn btn-sm btn-outline-success me-1">
                                        <i class="icon-mdi-shopping"></i> Google Shopping
                                    </a>
                                    <a href="#" id="google-search-link" target="_blank" class="btn btn-sm btn-outline-info">
                                        <i class="icon-mdi-google"></i> Google Search
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">

                            <input type="hidden" name="id" id="edit-id">
                            <div class="form-group mb-2">
                                <label class="form-label mb-1" for="edit-name">Name</label>
                                <input type="text" class="form-control" id="edit-name" name="name">
                            </div>
                            <div class="form-group mb-2">
                                <label class="form-label mb-1" for="edit-phone-number">Phone Number</label>
                                <input type="text" class="form-control" id="edit-phone-number" name="phone_number">
                            </div>
                            <div class="form-group mb-2">
                                <label class="form-label mb-1" for="edit-company-name">Company Name</label>
                                <input type="text" class="form-control" id="edit-company-name" name="company_name">
                            </div>
                            <div class="form-group mb-2">
                                <label class="form-label mb-1" for="edit-business-name">Business Name</label>
                                <input type="text" class="form-control" id="edit-business-name" name="business_name">
                            </div>
                            <div class="form-group mb-2">
                                <label class="form-label mb-1" for="edit-email">Email</label>
                                <input type="text" class="form-control" id="edit-email" name="email">
                            </div>
                            <div class="form-group mb-2">
                                <label class="form-label mb-1" for="edit-message">Message</label>
                                <textarea class="form-control" id="edit-message" name="message"></textarea>
                            </div>

                            {{-- product url --}}
                            <div class="form-group mb-2">
                                <label class="form-label mb-1" for="edit-product_url">Product URL</label>
                                <input type="text" class="form-control" id="edit-product_url" name="product_url" placeholder="Product URL for customer">
                            </div>

                            <div class="form-group mb-2">
                                <label class="form-label mb-1" for="edit-status">Status</label>
                                <select class="form-select" id="edit-status" name="status">
                                    <option value="pending">Pending</option>
                                    <option value="completed">Completed</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- End of Modal -->

@push('scripts')
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\ProductAdviceRequest', '#edit-productadvice-form', [], '#editProductAdviceModal') !!}
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
$(document).ready(function() {
    // Handle image preview
    $('#edit-image').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#edit-image-preview').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        }
    });

    $('#editProductAdviceModal').on('hidden.bs.modal', function(e) {
        $('#edit-productadvice-form').trigger('reset');
        $('#edit-image-preview').attr('src', '{{asset('assets/images/default.jpg')}}');
        $('#google-shopping-links').hide();
    });
});

$('#search-product').on('click', function () {
    const file = $('#edit-image')[0].files[0];
    const previewSrc = $('#edit-image-preview').attr('src');

    if (!file && previewSrc === '{{asset("assets/images/default.jpg")}}') {
        toastr.info('Please select an image first.');
        return;
    }

    // Show loading state
    $('.search-text').hide();
    $('.search-loading').show();
    $('#search-product').prop('disabled', true);

    const formData = new FormData();

    if (file) {
        // Use newly uploaded file
        formData.append('image', file);
        sendToOpenAI(formData);
    } else if (previewSrc && previewSrc !== '{{asset("assets/images/default.jpg")}}') {
        // Convert existing preview image to blob
        fetch(previewSrc)
            .then(res => res.blob())
            .then(blob => {
                formData.append('image', blob, 'existing-image.jpg');
                sendToOpenAI(formData);
            })
            .catch(error => {
                console.error('Error converting image:', error);
                toastr.error('Failed to process existing image. Please upload a new image.');
                resetSearchButton();
            });
    } else {
        toastr.info('Please select an image first.');
        resetSearchButton();
    }
});

function sendToOpenAI(formData) {
    console.log('Sending to OpenAI...');

    fetch('/openai/image-recognition', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.success) {
            $('#edit-product_url').val(data.product_url);
            if (data.product_name) {
                $('#edit-name').val(data.product_name);

                // Show Google Shopping links and set URLs
                const productName = encodeURIComponent(data.product_name);
                $('#google-shopping-link').attr('href', `https://www.google.com/search?tbm=shop&q=${productName}`);
                $('#google-search-link').attr('href', `https://www.google.com/search?q=${productName}+buy`);
                $('#google-shopping-links').show();
            }
            toastr.success('Product recognized successfully!');
        } else {
            toastr.success(data.message || 'Failed to recognize product from image.');
        }
    })
    .catch(error => {
        toastr.error('Failed to recognize product from image. Please try again.');
    })
    .finally(() => {
        resetSearchButton();
    });
}

function resetSearchButton() {
    // Reset loading state
    $('.search-text').show();
    $('.search-loading').hide();
    $('#search-product').prop('disabled', false);
}
</script>
@endpush
