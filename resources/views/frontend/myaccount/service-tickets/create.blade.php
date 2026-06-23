@extends('layouts.frontend')

@push('styles')
<link href="{{ asset('backend/assets/libs/select2/css/select2.min.css') }}" rel="stylesheet">
<style>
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
    
    .select2-dropdown {
        border: 2px solid var(--border);
        border-radius: 8px;
        box-shadow: var(--card-shadow);
        overflow: hidden;
        z-index: 9999;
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
    
    .custom-file {
        position: relative;
        display: inline-block;
        width: 100%;
        height: auto;
        margin-bottom: 0;
    }
    
    .custom-file-input {
        position: relative;
        z-index: 2;
        width: 100%;
        height: auto;
        margin: 0;
        opacity: 0;
        cursor: pointer;
    }
    
    .custom-file-label {
        position: absolute;
        top: 0;
        right: 0;
        left: 0;
        z-index: 1;
        height: auto;
        padding: 12px;
        line-height: 1.5;
        color: var(--text-muted);
        background-color: #ffffff;
        border: 2px dashed var(--border);
        border-radius: 8px;
        transition: var(--transition);
        text-align: center;
        font-weight: 500;
        cursor: pointer;
    }
    
    .custom-file-label::after {
        display: none;
    }
    
    .custom-file-input:focus ~ .custom-file-label {
        border-color: var(--accent);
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
                                <i class="fas fa-tools mr-2"></i> New Serivce Ticket
                            </h3>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="product_name">Product <span class="required-star">*</span></label>
                                    <select name="product_name" id="product_name" class="form-control @error('product_name') is-invalid @enderror" data-placeholder="e.g., Tag Embosser" required>
                                        <option value=""></option>
                                        @if(old('product_name'))
                                            <option value="{{ old('product_name') }}" selected>{{ old('product_name') }}</option>
                                        @endif
                                    </select>
                                    @error('product_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    {{-- Other product details specification field --}}
                                    <div id="product_name_other_wrapper" class="mt-2" style="display: none;">
                                        <label for="product_name_other">Specify Other Product Details <span class="required-star">*</span></label>
                                        <input type="text" name="product_name_other" id="product_name_other" class="form-control @error('product_name_other') is-invalid @enderror" placeholder="Enter other product details" value="{{ old('product_name_other') }}" maxlength="255">
                                        @error('product_name_other')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="serial_number">Serial Number / Part number <span class="required-star">*</span></label>
                                    <input type="text" name="serial_number" id="serial_number" class="form-control @error('serial_number') is-invalid @enderror" placeholder="Serial Number / Part number" value="{{ old('serial_number') }}" required>
                                    @error('serial_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
                                    <label>Supporting Files (Images or Videos)</label>
                                    <div class="custom-file">
                                        <input type="file" name="file_attachment" id="file_attachment" class="custom-file-input @error('file_attachment') is-invalid @enderror" accept="image/*,video/*,application/pdf,application/zip">
                                        <label class="custom-file-label" id="file_label" for="file_attachment">
                                            <i class="fas fa-cloud-upload-alt mr-2 text-primary"></i> Choose image, video, PDF or zip (Max 5MB)
                                        </label>
                                        @error('file_attachment')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Action Button -->
                                <div class="col-12 text-center mt-3">
                                    <button type="submit" class="btn btn-primary px-5" style="width: auto;">
                                        <i class="fas fa-check-circle mr-2"></i> Submit Service Request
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
<script src="{{ asset('backend/assets/libs/select2/js/select2.min.js') }}"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2 with AJAX search
        $('#product_name').select2({
            placeholder: 'e.g., Tag Embosser',
            allowClear: true,
            width: '100%',
            ajax: {
                url: "{{ route('service-ticket.products.search') }}",
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function (data, params) {
                    params.page = params.page || 1;
                    return {
                        results: data.results,
                        pagination: {
                            more: data.pagination.more
                        }
                    };
                },
                cache: true
            },
            minimumInputLength: 0
        });

        function toggleProductOther() {
            if ($('#product_name').val() === 'Other') {
                $('#product_name_other_wrapper').show();
                $('#product_name_other').prop('required', true);
            } else {
                $('#product_name_other_wrapper').hide();
                $('#product_name_other').prop('required', false).val('');
                $('#product_name_other').removeClass('is-invalid');
                $('#product_name_other-error').remove();
            }
        }

        // Initialize toggle
        toggleProductOther();

        // Trigger validation and toggle on change
        $('#product_name').on('change', function() {
            toggleProductOther();
            if ($(this).valid) {
                $(this).valid();
            }
        });

        // Update file name in input label
        $('#file_attachment').on('change', function() {
            let file = $(this).val().split('\\').pop();
            if (file) {
                $('#file_label').html('<i class="fas fa-file-alt mr-2 text-success"></i> ' + file);
            } else {
                $('#file_label').html('<i class="fas fa-cloud-upload-alt mr-2 text-primary"></i> Choose image, video, PDF or zip (Max 5MB)');
            }
        });
    });
</script>
<script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
{!! JsValidator::formRequest('App\Http\Requests\ServicePortal\TicketRequest', '#ticket-form') !!}
<script>
    $(document).ready(function() {
        // Adjust JsValidator to not ignore our select2 hidden element
        if ($('#ticket-form').data('validator')) {
            var validator = $('#ticket-form').data('validator');
            validator.settings.ignore = ":hidden:not(#product_name), [contenteditable='true']";
            
            // Custom error placement for select2
            var originalErrorPlacement = validator.settings.errorPlacement;
            validator.settings.errorPlacement = function(error, element) {
                if (element.attr('id') === 'product_name') {
                    error.insertAfter(element.next('.select2-container'));
                } else {
                    originalErrorPlacement(error, element);
                }
            };
        }
    });
</script>
@endpush
