@extends('layouts.frontend')

@push('styles')
<link href="{{ asset('backend/assets/libs/select2/css/select2.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" />
<style>
    .dropzone.dz-clickable {
        border: 2px dashed var(--accent);
        border-radius: 12px;
        background-color: #f8fafc;
        padding: 24px 16px;
        transition: var(--transition);
    }
    .dropzone.dz-clickable:hover {
        border-color: var(--primary);
        background-color: #eff6ff;
    }
    .dropzone .dz-message {
        margin: 1em 0;
    }
    .dropzone .dz-preview .dz-image {
        border-radius: 8px;
    }
    .dropzone .dz-preview .dz-remove {
        color: var(--danger);
        font-weight: 600;
        font-size: 0.82rem;
        margin-top: 6px;
        text-decoration: none;
        cursor: pointer;
    }
    .dropzone .dz-preview .dz-remove:hover {
        text-decoration: underline;
        color: #dc2626;
    }
    :root {
        --primary: #0f2e5a;
        --primary-light: #1e4d8c;
        --accent: #2563eb;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --border: #e2e8f0;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        --transition: all 0.25s ease;
    }

    /* Premium Select2 Styling */
    .select2-container--default .select2-selection--single {
        border: 2px solid var(--border);
        border-radius: 8px;
        height: 48px;
        display: flex;
        align-items: center;
        padding: 0 12px;
        font-size: 0.95rem;
        transition: var(--transition);
        background-color: #ffffff;
    }
    
    .select2-container--default .select2-selection--single:focus,
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: var(--accent);
        outline: none;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }
    
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: var(--text-main);
        padding-left: 0;
        padding-right: 0;
        line-height: normal;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: var(--text-muted);
    }
    
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100%;
        right: 12px;
        top: 0;
        display: flex;
        align-items: center;
    }
    
    .select2-container,
    .select2-container--open,
    .select2-dropdown {
        z-index: 1020 !important;
    }
    
    .select2-results__option {
        padding: 10px 14px;
        font-size: 0.95rem;
    }
    
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: var(--accent) !important;
        color: #ffffff !important;
    }
    
    .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #f1f5f9;
        color: var(--text-main);
    }
    
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 2px solid var(--border);
        border-radius: 6px;
        padding: 8px 12px;
        outline: none;
    }
    
    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: var(--accent);
    }
    
    /* Handle bootstrap invalid state for select2 */
    .is-invalid + .select2-container--default .select2-selection--single {
        border-color: var(--danger) !important;
    }
    
    .is-invalid + .select2-container--default .select2-selection--single:focus {
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
    }

    .form-section-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary);
        border-bottom: 2px solid var(--border);
        padding-bottom: 8px;
        margin-bottom: 20px;
    }
    
    .form-group label {
        font-weight: 500;
        font-size: 0.9rem;
        color: var(--text-main);
        margin-bottom: 6px;
    }
    
    .form-control {
        border-radius: 8px;
        border: 2px solid var(--border);
        padding: 12px;
        font-size: 0.95rem;
        transition: var(--transition);
        height: auto;
    }
    
    .form-control:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }
    
    .file-dropzone-container {
        border: 2px dashed var(--border);
        border-radius: 10px;
        background-color: #f8fafc;
        padding: 24px 16px;
        text-align: center;
        transition: var(--transition);
        cursor: pointer;
        position: relative;
    }
    .file-dropzone-container:hover, .file-dropzone-container.dragover {
        border-color: var(--accent);
        background-color: #eff6ff;
    }
    .file-dropzone-icon {
        font-size: 2.2rem;
        color: var(--accent);
        margin-bottom: 6px;
    }
    .file-dropzone-text {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-main);
    }
    .file-dropzone-hint {
        font-size: 0.8rem;
        color: var(--text-muted);
    }
    .file-list-staging {
        margin-top: 14px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .file-staging-item {
        display: flex;
        align-items: center;
        padding: 8px 12px;
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        transition: var(--transition);
    }
    .file-staging-item:hover {
        border-color: #cbd5e1;
        background-color: #f8fafc;
    }
    .file-staging-thumb {
        width: 40px;
        height: 40px;
        border-radius: 6px;
        overflow: hidden;
        margin-right: 12px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: var(--text-muted);
        flex-shrink: 0;
    }
    .file-staging-info {
        flex-grow: 1;
        min-width: 0;
        padding-right: 10px;
        text-align: left;
    }
    .file-staging-name {
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--text-main);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .file-staging-size {
        font-size: 0.75rem;
        color: var(--text-muted);
    }
    .file-staging-remove {
        background: #fee2e2;
        color: var(--danger);
        border: none;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition);
        flex-shrink: 0;
    }
    .file-staging-remove:hover {
        background: var(--danger);
        color: #ffffff;
    }
    
    .required-star {
        color: var(--danger);
        font-weight: bold;
    }
    
    .profile-summary-box {
        background-color: #f8fafc;
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .portal-card {
        background-color: #ffffff;
        border-radius: 12px;
        border: 1px solid var(--border);
        box-shadow: var(--card-shadow);
        margin-bottom: 24px;
        overflow: hidden;
        transition: var(--transition);
    }

    .portal-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
        background-color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .portal-card-title {
        font-size: 1rem;
        font-weight: 600;
        margin: 0;
        color: var(--primary);
    }

    .portal-card-body {
        padding: 24px;
    }
</style>
@endpush

@section('content')
<main class="main-container bg-light py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                @include('frontend.myaccount.leftsidebar')
            </div>
            
            <div class="col-md-9">
                <div class="portal-card">
                    <div class="portal-card-body">
                        <form action="{{ route('service-ticket.store') }}" method="POST" enctype="multipart/form-data" id="ticket-form">
                            @csrf
                            <!-- Ticket Core Details Section -->
                            <h3 class="form-section-title mt-2">
                                <i class="icon-tools mr-2"></i> New Serivce Ticket
                            </h3>
                            
                            <div class="row">
                                <!-- Contact Details Sub-header -->
                                <div class="col-12 mb-2">
                                    <h5 class="text-primary font-weight-bold" style="font-size: 1.05rem;">
                                        <i class="icon-user mr-1"></i> Contact & Account Information
                                    </h5>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="created_by">Created By</label>
                                    <input type="text" name="created_by" id="created_by" class="form-control" value="{{ old('created_by', $user->name ?? '') }}" readonly style="background-color: #f8fafc;">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="customer_no">Customer No <span class="text-muted small font-weight-normal">(Optional)</span></label>
                                    <input type="text" name="customer_no" id="customer_no" class="form-control @error('customer_no') is-invalid @enderror" placeholder="e.g. CUST-2026-001" value="{{ old('customer_no', old('reference_no')) }}">
                                    @error('customer_no')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="contact_name">Contact Person Name <span class="required-star">*</span></label>
                                    <input type="text" name="contact_name" id="contact_name" class="form-control @error('contact_name') is-invalid @enderror" placeholder="Contact person full name" value="{{ old('contact_name', $user->name ?? '') }}" required>
                                    <small class="text-muted d-block mt-1 font-size-12">Provide contact name if different than account user.</small>
                                    @error('contact_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="email">Contact Person Email Id <span class="required-star">*</span></label>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="name@company.com" value="{{ old('email', $user->email ?? '') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="phone">Contact Phone <span class="text-muted small font-weight-normal">(Optional)</span></label>
                                    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="e.g. (555) 000-0000" value="{{ old('phone', $user->phoneno ?? '') }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="company_name">Company Name <span class="text-muted small font-weight-normal">(Optional)</span></label>
                                    <input type="text" name="company_name" id="company_name" class="form-control @error('company_name') is-invalid @enderror" placeholder="e.g. Acme Corp" value="{{ old('company_name', $user->company ?? '') }}">
                                    @error('company_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Equipment Details Sub-header -->
                                <div class="col-12 mt-3 mb-2 pt-2 border-top">
                                    <h5 class="text-primary font-weight-bold" style="font-size: 1.05rem;">
                                        <i class="icon-cogs mr-1"></i> Equipment & Order Information
                                    </h5>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="product_name">Product Name <span class="required-star">*</span></label>
                                    <input type="text" name="product_name" id="product_name" class="form-control @error('product_name') is-invalid @enderror" placeholder="e.g. Card Embosser / Printer" value="{{ old('product_name') }}" required>
                                    @error('product_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="manufacture">Manufacturer <span class="text-muted small font-weight-normal">(Optional)</span></label>
                                    <input type="text" name="manufacture" id="manufacture" class="form-control @error('manufacture') is-invalid @enderror" placeholder="e.g. Matica, Zebra" value="{{ old('manufacture') }}">
                                    @error('manufacture')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="serial_number">Product Serial No <span class="text-muted small font-weight-normal">(Optional)</span></label>
                                    <input type="text" name="serial_number" id="serial_number" class="form-control font-monospace @error('serial_number') is-invalid @enderror" placeholder="e.g. SN-84920482" value="{{ old('serial_number') }}">
                                    @error('serial_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="po_no">P O No: <span class="text-muted small font-weight-normal">(Optional)</span></label>
                                    <input type="text" name="po_no" id="po_no" class="form-control @error('po_no') is-invalid @enderror" placeholder="e.g. PO-98421" value="{{ old('po_no') }}">
                                    @error('po_no')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="work_order_no">Work Order No <span class="text-muted small font-weight-normal">(Optional)</span></label>
                                    <input type="text" name="work_order_no" id="work_order_no" class="form-control @error('work_order_no') is-invalid @enderror" placeholder="e.g. WO-4820" value="{{ old('work_order_no') }}">
                                    @error('work_order_no')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="case_no">Case No <span class="text-muted small font-weight-normal">(Optional)</span></label>
                                    <input type="text" name="case_no" id="case_no" class="form-control @error('case_no') is-invalid @enderror" placeholder="e.g. CASE-1092" value="{{ old('case_no') }}">
                                    @error('case_no')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Location & Shipping Details Sub-header -->
                                <div class="col-12 mt-3 mb-2 pt-2 border-top">
                                    <h5 class="text-primary font-weight-bold" style="font-size: 1.05rem;">
                                        <i class="icon-map-marker mr-1"></i> Location & Shipping Address
                                    </h5>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="location">Location <span class="required-star">*</span></label>
                                    <textarea name="location" id="location" class="form-control @error('location') is-invalid @enderror" rows="2" placeholder="Equipment site / location address" required>{{ old('location', $serviceAddress ?? '') }}</textarea>
                                    @error('location')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="ship_to">Ship to <span class="text-muted small font-weight-normal">(Optional)</span></label>
                                    <textarea name="ship_to" id="ship_to" class="form-control @error('ship_to') is-invalid @enderror" rows="2" placeholder="Shipping destination address (if different)">{{ old('ship_to') }}</textarea>
                                    @error('ship_to')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="tracking_no">Tracking No <span class="text-muted small font-weight-normal">(Optional)</span></label>
                                    <input type="text" name="tracking_no" id="tracking_no" class="form-control @error('tracking_no') is-invalid @enderror" placeholder="Tracking Number" value="{{ old('tracking_no') }}">
                                    @error('tracking_no')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="tracking_company">Tracking Company <span class="text-muted small font-weight-normal">(Optional)</span></label>
                                    <input type="text" name="tracking_company" id="tracking_company" class="form-control @error('tracking_company') is-invalid @enderror" placeholder="UPS, Fedex etc" value="{{ old('tracking_company') }}">
                                    @error('tracking_company')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Issue Details Sub-header -->
                                <div class="col-12 mt-3 mb-2 pt-2 border-top">
                                    <h5 class="text-primary font-weight-bold" style="font-size: 1.05rem;">
                                        <i class="icon-file-text mr-1"></i> Issue Details
                                    </h5>
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="subject">Request Subject <span class="required-star">*</span></label>
                                    <input type="text" name="subject" id="subject" class="form-control @error('subject') is-invalid @enderror" placeholder="Brief summary of the issue" value="{{ old('subject') }}" required>
                                    @error('subject')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="description">Detailed Description of Issue <span class="required-star">*</span></label>
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Please describe what happens, error messages, and any details to help diagnose the issue" required>{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 mb-4">
                                    <div class="d-flex align-items-center mb-2">
                                        <label class="font-weight-600 mb-0 mr-3">Supporting Files (Optional)</label>
                                        <button type="button" class="btn btn-outline-secondary btn-sm" id="btn_toggle_dropzone" style="border-radius: 20px; padding: 4px 14px; font-size: 0.85rem;">
                                            <i class="icon-paperclip mr-1 text-primary"></i> Attach File(s)
                                        </button>
                                    </div>
                                    
                                    <div id="dropzone_wrapper" style="display: none;" class="mt-2">
                                        <div class="dropzone dz-clickable" id="ticketDropzone">
                                            <div class="dz-message d-flex flex-column align-items-center">
                                                <i class="icon-cloud-upload-alt text-primary mb-2" style="font-size: 2.2rem;"></i>
                                                <span class="font-weight-bold text-dark h6 mb-1">Drag & drop files here or click to browse</span>
                                                <span class="text-muted small">Images, Videos, PDF, ZIP (Max 30MB each)</span>
                                            </div>
                                        </div>
                                    </div>
                                    @error('file_attachment')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Action Button -->
                                <div class="col-12 text-center mt-3">
                                    <button type="submit" class="btn btn-primary px-5" style="width: auto;">
                                        <i class="icon-check-circle mr-2"></i> Submit Service Request
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
<script>
    Dropzone.autoDiscover = false;

    $(document).ready(function() {
        $('#btn_toggle_dropzone').on('click', function(e) {
            e.preventDefault();
            $('#dropzone_wrapper').slideToggle(200);
        });

        if ($('#ticketDropzone').length) {
            const ticketDropzone = new Dropzone("#ticketDropzone", {
                url: "{{ route('service-ticket.upload-attachment') }}",
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                paramName: "file",
                maxFilesize: 30, // MB
                acceptedFiles: "image/*,image/webp,.webp,image/svg+xml,.svg,video/*,application/pdf,application/zip,.doc,.docx",
                addRemoveLinks: true,
                dictRemoveFile: "Remove file",
                init: function() {
                    this.on("addedfile", function(file) {
                        $('#dropzone_wrapper').show();
                    });

                    this.on("success", function(file, response) {
                        if (response && response.file_path) {
                            file.uploadedPath = response.file_path;
                            const hiddenInput = $('<input>', {
                                type: 'hidden',
                                name: 'file_attachment[]',
                                value: response.file_path,
                                id: 'dz_input_' + file.upload.uuid
                            });
                            $('#ticket-form').append(hiddenInput);
                        }
                    });

                    this.on("removedfile", function(file) {
                        if (file.upload && file.upload.uuid) {
                            $('#dz_input_' + file.upload.uuid).remove();
                        }
                    });

                    this.on("error", function(file, errorMessage) {
                        let msg = "Error uploading file";
                        if (typeof errorMessage === "string") {
                            msg = errorMessage;
                        } else if (errorMessage && errorMessage.errors) {
                            msg = Object.values(errorMessage.errors).flat().join("\n");
                        } else if (errorMessage && errorMessage.message) {
                            msg = errorMessage.message;
                        }
                        
                        if (file.previewElement) {
                            const errorNode = file.previewElement.querySelector("[data-dz-errormessage]");
                            if (errorNode) {
                                errorNode.textContent = msg;
                            }
                        }
                    });
                }
            });
        }
    });
</script>
<script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
{!! JsValidator::formRequest('App\Http\Requests\ServicePortal\TicketRequest', '#ticket-form') !!}
<script>
    $(document).ready(function() {
        $('#ticket-form').on('submit', function(e) {
            e.preventDefault();
            var $form = $(this);

            if ($form.valid()) {
                var $submitBtn = $form.find('button[type="submit"]');
                var originalBtnHtml = $submitBtn.html();

                $submitBtn.prop('disabled', true).html('<i class="icon-spinner spinner mr-2"></i> Submitting...');

                var formData = new FormData(this);
                var url = $form.attr('action');
                var type = $form.attr('method') || 'POST';

                $.ajax({
                    url: url,
                    type: type,
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val(),
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        if (response.success || response.status === 'success') {
                            toastr.success(response.message);
                            setTimeout(function() {
                                window.location.href = response.url;
                            }, 1000);
                        } else {
                            $submitBtn.prop('disabled', false).html(originalBtnHtml);
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        $submitBtn.prop('disabled', false).html(originalBtnHtml);

                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function(field, messages) {
                                var msg = Array.isArray(messages) ? messages.join(' ') : messages;
                                toastr.error(msg);
                                var $input = $form.find('[name="' + field + '"]');
                                if ($input.length) {
                                    $input.addClass('is-invalid');
                                }
                            });
                        } else {
                            var errorMsg = (xhr.responseJSON && xhr.responseJSON.message) 
                                ? xhr.responseJSON.message 
                                : 'An unexpected error occurred while submitting. Please try again.';
                            toastr.error(errorMsg);
                        }
                    }
                });
            }
        });
    });
</script>
@endpush
