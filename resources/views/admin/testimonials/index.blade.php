@extends('admin.adminmaster')

@section('admincontent')

<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Testimonials</h4>
                <div class="page-title-right">
                    @can('admin.testimonials.create')
                        <button type="button" class="btn btn-primary waves-effect waves-light" id="addTestimonialBtn">
                            <i class="icon-bx-plus me-1"></i> Add New Testimonial
                        </button>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    {{-- Filters --}}
                    <div class="row mb-3 g-2">
                        <div class="col-md-3">
                            <label class="form-label mb-1">Status</label>
                            <select class="form-select" id="status-filter">
                                <option value="all">All Status</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label mb-1">Rating</label>
                            <select class="form-select" id="rating-filter">
                                <option value="all">All Ratings</option>
                                @for($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}">{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                                @endfor
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label mb-1">Date Range</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="start-date" placeholder="Start Date" readonly>
                                <span class="input-group-text bg-white">to</span>
                                <input type="text" class="form-control" id="end-date" placeholder="End Date" readonly>
                            </div>
                        </div>

                        <div class="col-md-3 d-flex align-items-end gap-2">
                            <button type="button" class="btn btn-primary px-4" id="filter-btn">
                                <i class="icon-bx-filter me-1"></i>Filter
                            </button>
                            <button type="button" class="btn btn-secondary px-4" id="reset-filters">
                                <i class="icon-bx-reset me-1"></i>Reset
                            </button>
                        </div>
                    </div>

                    {{-- Table --}}
                    <table id="testimonials-datatable" class="table table-bordered dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th width="50">Avatar</th>
                                <th>Customer Name</th>
                                <th>Rating</th>
                                <th>Review</th>
                                <th width="70">Order</th>
                                <th width="90">Status</th>
                                <th>Created At</th>
                                <th width="100">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>

</div>

@include('partials.backend.testimonialmodal')

@endsection

@push('styles')
<style>
    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #556ee6;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 600;
        font-size: 16px;
    }
</style>
@endpush

@push('scripts')
<script>
const TestimonialTable = {
    table: null,

    init() {
        this.initTable();
        this.bindEvents();
        this.initDatePicker();
    },

    initTable() {
        this.table = $('#testimonials-datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.testimonials.index') }}",
                data: d => {
                    d.status        = $('#status-filter').val();
                    d.rating_filter = $('#rating-filter').val();
                    d.start_date    = $('#start-date').val();
                    d.end_date      = $('#end-date').val();
                }
            },
            columns: [
                { data: 'avatar',        name: 'avatar',        orderable: false, searchable: false },
                { data: 'customer_name', name: 'customer_name' },
                { data: 'rating',        name: 'rating',        orderable: false, searchable: false },
                { data: 'review_text',   name: 'review_text',   orderable: false },
                { data: 'order',         name: 'order' },
                { data: 'status',        name: 'status',        orderable: false, searchable: false },
                { data: 'created_at',    name: 'created_at' },
                { data: 'actions',       name: 'actions',       orderable: false, searchable: false }
            ],
            order: [[4, 'asc']],
            pageLength: {{ config('app.pagination_size') }},
            responsive: true,
            language: {
                paginate: {
                    previous: "<i class='icon-mdi-chevron-left'>",
                    next: "<i class='icon-mdi-chevron-right'>"
                }
            },
            drawCallback() {
                $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
            }
        });
    },

    bindEvents() {
        $('#filter-btn').on('click', () => this.table.draw());

        $('#reset-filters').on('click', () => {
            $('#status-filter').val('all');
            $('#rating-filter').val('all');
            $('#start-date').val('');
            $('#end-date').val('');
            this.table.search('').draw();
        });

        $('#addTestimonialBtn').on('click', () => {
            $('#addTestimonialModal').modal('show');
        });

        $(document).on('click', '.edit-testimonial', function () {
            const btn = $(this);
            $('#edit-testimonial-id').val(btn.data('id'));
            $('#edit-customer-name').val(btn.data('name'));
            $('#edit-order').val(btn.data('order'));
            $('#edit-status').val(String(btn.data('status')));

            const rating = btn.data('rating');
            $('#edit-rating').val(rating);
            TestimonialTable.setStars('#editTestimonialModal .star', rating);

            const imageUrl = btn.data('image');
            if (imageUrl) {
                $('#edit-current-image').attr('src', imageUrl).show();
                $('#edit-image-preview').show();
            } else {
                $('#edit-image-preview').hide();
            }

            // Store review content so TinyMCE can pick it up once the modal is visible
            $('#editTestimonialModal').data('pending-content', btn.data('review') || '');

            $('#editTestimonialModal').modal('show');
        });

        $(document).on('click', '.delete-testimonial', function (e) {
            e.preventDefault();
            const id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "This testimonial will be permanently deleted.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it'
            }).then(result => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'POST',
                        url: '/admin/testimonials/' + id,
                        data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
                        success: res => {
                            if (res.success) {
                                toastr.success(res.message);
                                TestimonialTable.table.draw();
                            } else {
                                toastr.error(res.message);
                            }
                        },
                        error: () => toastr.error('Something went wrong.')
                    });
                }
            });
        });

        $(document).on('click', '#addTestimonialModal .star, #editTestimonialModal .star', function () {
            const modal   = $(this).closest('.modal');
            const rating  = $(this).data('rating');
            const inputId = modal.attr('id') === 'addTestimonialModal' ? '#add-rating' : '#edit-rating';
            $(inputId).val(rating);
            TestimonialTable.setStars(modal.find('.star'), rating);
        });

        $('#add-customer-image').on('change', function () {
            previewImage(this, '#add-image-preview img', '#add-image-preview');
        });

        $('#edit-customer-image').on('change', function () {
            previewImage(this, '#edit-current-image', '#edit-image-preview');
        });

        $(document).on('submit', '#add-testimonial-form', function (e) {
            e.preventDefault();
            const editor   = tinymce.get('add-review-text');
            const formData = new FormData(this);
            formData.set('review_text', editor ? editor.getContent() : $('#add-review-text').val());

            $.ajax({
                url: "{{ route('admin.testimonials.store') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: res => {
                    if (res.success) {
                        toastr.success(res.message);
                        $('#addTestimonialModal').modal('hide');
                        TestimonialTable.table.draw();
                    } else {
                        toastr.error(res.message);
                    }
                },
                error: xhr => TestimonialTable.handleErrors(xhr)
            });
        });

        $(document).on('submit', '#edit-testimonial-form', function (e) {
            e.preventDefault();
            const id     = $('#edit-testimonial-id').val();
            const editor  = tinymce.get('edit-review-text');
            const formData = new FormData(this);
            formData.set('review_text', editor ? editor.getContent() : $('#edit-review-text').val());

            $.ajax({
                url: '/admin/testimonials/' + id,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: res => {
                    if (res.success) {
                        toastr.success(res.message);
                        $('#editTestimonialModal').modal('hide');
                        TestimonialTable.table.draw();
                    } else {
                        toastr.error(res.message);
                    }
                },
                error: xhr => TestimonialTable.handleErrors(xhr)
            });
        });

        $('#addTestimonialModal').on('hidden.bs.modal', function () {
            $('#add-testimonial-form')[0].reset();
            TestimonialTable.setStars('#addTestimonialModal .star', 5);
            $('#add-rating').val(5);
            $('#add-image-preview').hide();
            // TinyMCE is destroyed by the modal listener in testimonialmodal partial
        });

        $('#editTestimonialModal').on('hidden.bs.modal', function () {
            $('#edit-testimonial-form')[0].reset();
            $('#edit-image-preview').hide();
            // TinyMCE is destroyed by the modal listener in testimonialmodal partial
        });
    },

    setStars(selector, rating) {
        $(selector).each(function () {
            const r = parseInt($(this).data('rating'));
            if (r <= rating) {
                $(this).removeClass('icon-mdi-star-outline').addClass('icon-mdi-star');
            } else {
                $(this).removeClass('icon-mdi-star').addClass('icon-mdi-star-outline');
            }
        });
    },

    handleErrors(xhr) {
        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
            $.each(xhr.responseJSON.errors, (field, messages) => {
                toastr.error(messages[0]);
            });
        } else {
            toastr.error('Something went wrong. Please try again.');
        }
    },

    initDatePicker() {
        $('#start-date, #end-date').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true
        });
    }
};

function previewImage(input, imgSelector, previewSelector) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            $(imgSelector).attr('src', e.target.result);
            $(previewSelector).show();
        };
        reader.readAsDataURL(input.files[0]);
    }
}

$(function () {
    TestimonialTable.init();
});
</script>
@endpush
