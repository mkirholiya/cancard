{{-- ======================== ADD TESTIMONIAL MODAL ======================== --}}
<div class="modal fade" id="addTestimonialModal" tabindex="-1" aria-labelledby="addTestimonialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="addTestimonialModalLabel">
                    <i class="icon-bx-plus-circle me-1 text-primary"></i> Add New Testimonial
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="add-testimonial-form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="rating" id="add-rating" value="5">

                <div class="modal-body">
                    <div class="row g-3">

                        {{-- Customer Name --}}
                        <div class="col-md-6">
                            <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" id="add-customer-name" class="form-control" placeholder="e.g. John Smith">
                        </div>

                        {{-- Rating --}}
                        <div class="col-md-6">
                            <label class="form-label">Rating <span class="text-danger">*</span></label>
                            <div class="star-rating mt-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="mdi {{ $i <= 5 ? 'icon-mdi-star' : 'icon-mdi-star-outline' }} star fs-4" data-rating="{{ $i }}"></i>
                                @endfor
                            </div>
                        </div>

                        {{-- Customer Image --}}
                        <div class="col-md-6">
                            <label class="form-label">Customer Photo</label>
                            <input type="file" name="customer_image" id="add-customer-image" class="form-control" accept="image/*">
                            <div id="add-image-preview" class="mt-2" style="display:none;">
                                <img src="" alt="Preview" width="70" height="70" class="rounded-circle border">
                            </div>
                        </div>

                        {{-- Display Order --}}
                        <div class="col-md-3">
                            <label class="form-label">Display Order</label>
                            <input type="number" name="order" id="add-order" class="form-control" value="0" min="0">
                        </div>

                        {{-- Status --}}
                        <div class="col-md-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" id="add-status" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        {{-- Review Text (TinyMCE) --}}
                        <div class="col-12">
                            <label class="form-label">Review Text <span class="text-danger">*</span></label>
                            <textarea name="review_text" id="add-review-text" class="form-control"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="icon-bx-save me-1"></i> Save Testimonial
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- ======================== EDIT TESTIMONIAL MODAL ======================== --}}
<div class="modal fade" id="editTestimonialModal" tabindex="-1" aria-labelledby="editTestimonialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="editTestimonialModalLabel">
                    <i class="icon-bx-edit me-1 text-primary"></i> Edit Testimonial
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="edit-testimonial-form" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit-testimonial-id">
                <input type="hidden" name="rating" id="edit-rating" value="5">

                <div class="modal-body">
                    <div class="row g-3">

                        {{-- Customer Name --}}
                        <div class="col-md-6">
                            <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" id="edit-customer-name" class="form-control" placeholder="e.g. John Smith">
                        </div>

                        {{-- Rating --}}
                        <div class="col-md-6">
                            <label class="form-label">Rating <span class="text-danger">*</span></label>
                            <div class="star-rating mt-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="icon-mdi-star-outline star fs-4" data-rating="{{ $i }}"></i>
                                @endfor
                            </div>
                        </div>

                        {{-- Customer Image --}}
                        <div class="col-md-6">
                            <label class="form-label">Customer Photo</label>
                            <input type="file" name="customer_image" id="edit-customer-image" class="form-control" accept="image/*">
                            <div id="edit-image-preview" class="mt-2" style="display:none;">
                                <img id="edit-current-image" src="" alt="Current Photo" width="70" height="70" class="rounded-circle border">
                            </div>
                        </div>

                        {{-- Display Order --}}
                        <div class="col-md-3">
                            <label class="form-label">Display Order</label>
                            <input type="number" name="order" id="edit-order" class="form-control" min="0">
                        </div>

                        {{-- Status --}}
                        <div class="col-md-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" id="edit-status" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        {{-- Review Text (TinyMCE) --}}
                        <div class="col-12">
                            <label class="form-label">Review Text <span class="text-danger">*</span></label>
                            <textarea name="review_text" id="edit-review-text" class="form-control"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="icon-bx-save me-1"></i> Update Testimonial
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    .star-rating {
        color: #ffc107;
        cursor: pointer;
    }
    .star-rating .icon-mdi-star {
        color: #ffc107;
    }
    .star-rating .icon-mdi-star-outline {
        color: #c8c8c8;
    }
    .star-rating .star:hover,
    .star-rating .star:hover ~ .star {
        color: #ffc107;
    }
</style>
@endpush

@push('scripts')
{{-- TinyMCE --}}
<script src="https://cdn.tiny.cloud/1/{{ env('TINYMCE_API_KEY') }}/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
const tinyConfig = {
    plugins: 'lists link autolink',
    toolbar: 'bold italic underline | bullist numlist | link | removeformat',
    menubar: false,
    height: 220,
    branding: false,
    promotion: false,
    statusbar: false,
    content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 14px; }'
};

$('#addTestimonialModal').on('shown.bs.modal', function () {
    if (!tinymce.get('add-review-text')) {
        tinymce.init(Object.assign({ selector: '#add-review-text' }, tinyConfig));
    }
});

$('#addTestimonialModal').on('hidden.bs.modal', function () {
    if (tinymce.get('add-review-text')) {
        tinymce.get('add-review-text').destroy();
    }
});

$('#editTestimonialModal').on('shown.bs.modal', function () {
    if (!tinymce.get('edit-review-text')) {
        tinymce.init(Object.assign({ selector: '#edit-review-text' }, tinyConfig, {
            init_instance_callback: function (editor) {
                const content = $('#editTestimonialModal').data('pending-content') || '';
                editor.setContent(content);
                $('#editTestimonialModal').removeData('pending-content');
            }
        }));
    }
});

$('#editTestimonialModal').on('hidden.bs.modal', function () {
    if (tinymce.get('edit-review-text')) {
        tinymce.get('edit-review-text').destroy();
    }
});
</script>
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\TestimonialRequest', '#add-testimonial-form', [], '#addTestimonialModal') !!}
{!! JsValidator::formRequest('App\Http\Requests\Backend\TestimonialRequest', '#edit-testimonial-form', [], '#editTestimonialModal') !!}
@endpush
