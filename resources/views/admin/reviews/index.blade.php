@extends('admin.adminmaster')
@section('admincontent')

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Product Reviews</h4>
                    <div class="page-title-right">
                        {{-- @can('admin.reviews.create')
                            <a href="{{ route('allcustomers')}}" class="btn btn-primary waves-effect waves-light" id="addreview">Add New</a>
                        @endcan --}}
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label mb-1">Status</label>
                                <select class="form-select" id="status-filter">
                                    <option value="all">All Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>

                            <div class="col-md-5">
                                <label class="form-label mb-1">Date Range</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="start-date" placeholder="Start Date" readonly>
                                    <span class="input-group-text bg-white">to</span>
                                    <input type="text" class="form-control" id="end-date" placeholder="End Date" readonly>
                                </div>
                            </div>

                            <div class="col-md-3 d-flex align-items-end">
                                <button type="button" class="btn btn-primary px-4 me-2" id="filter-btn">Filter</button>
                                <button type="button" class="btn btn-secondary px-4" id="reset-filters">Reset</button>
                            </div>
                        </div>

                        <table id="reviews-datatable" class="table table-bordered dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>User</th>
                                    <th>Star Rating</th>
                                    <th>Comments</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.backend.reviewmodal')

@endsection

@push('scripts')

<script>
const ReviewTable = {
    table: null,

    init() {
        this.initTable();
        this.bindEvents();
        this.setDatePicker();
    },

    initTable() {
        this.table = $('#reviews-datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.reviews.index') }}",
                data: d => {
                    d.status = $('#status-filter').val();
                    d.start_date = $('#start-date').val();
                    d.end_date = $('#end-date').val();
                }
            },
            columns: [
                { data: 'product', name: 'product' },
                { data: 'user', name: 'user' },
                { data: 'star_rating', name: 'star_rating' },
                { data: 'comments', name: 'comments' },
                {
                    data: 'status',
                    render: data => {
                        const isActive = data === 'Active';
                        const statusClass = isActive ? 'badge-soft-success' : 'badge-soft-danger';
                        return `<span class="badge ${statusClass}">${isActive ? 'Active' : 'Inactive'}</span>`;
                    }
                },
                { data: 'created_at', name: 'created_at' },
                { data: 'actions', name: 'actions', orderable: false, searchable: false }
            ],
            order: [[5, 'desc']],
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
            $('#start-date').val('');
            $('#end-date').val('');
            this.table.search('').draw();
        });

        $(document).on('click', '.editreview', function (event) {

            const button = $(this);

            const id       = button.data('id');
            const product  = button.data('product');
            const user     = button.data('user');
            const rating   = button.data('rating');
            const comments = button.data('comments');
            const status   = button.data('status');
            const created  = button.data('created');

            $('#edit-id').val(id);
            $('#edit-product').val(product);
            $('#edit-user').val(user);
            $('#edit-rating').val(rating);
            $('#edit-comments').val(comments);
            $('#edit-status').val(status);
            $('#edit-created').val(created);

            // ⭐ set stars
            $('.star').removeClass('icon-mdi-star').addClass('icon-mdi-star-outline');
            for (let i = 1; i <= rating; i++) {
                $(`.star[data-rating="${i}"]`)
                    .removeClass('icon-mdi-star-outline')
                    .addClass('icon-mdi-star');
            }

            $('#editreviewModal').modal('show');
        });

        $(document).on('click', '.deletereview', function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: "You can't undo this.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it'
            }).then(result => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'POST',
                        url: '/admin/reviews/' + $(this).data('id'),
                        data: {
                            _method: 'DELETE',
                            _token: '{{ csrf_token() }}'
                        },
                        success: data => {
                            if (data.success) {
                                toastr.success(data.message);
                                ReviewTable.table.draw();
                            } else {
                                toastr.error(data.message);
                            }
                        }
                    });
                }
            });
        });

        $('.star').on('click', function() {
            const rating = $(this).data('rating');
            $('#edit-star_rating').val(rating);
            $('.star').removeClass('icon-mdi-star').addClass('icon-mdi-star-outline');

            for (let i = 1; i <= rating; i++) {
                $(`.star[data-rating="${i}"]`).removeClass('icon-mdi-star-outline').addClass('icon-mdi-star');
            }
        });

        $('#editreviewModal').on('hidden.bs.modal', function () {
            $('#edit-review-form').removeClass('was-validated');
            $('#edit-review-form').find('.invalid-tooltip').tooltip('dispose');
            $('#edit-review-form').find('.is-invalid').removeClass('is-invalid');
        });

        $(document).on('submit', '#edit-review-form', function (e) {
            e.preventDefault();

            if (!$(this).valid()) {
                return;
            }

            const id = $('#edit-id').val();
            const formData = new FormData(this);

            $.ajax({
                url: '/admin/reviews/' + id,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    toastr.success('Review updated successfully');
                    $('#editreviewModal').modal('hide');
                    $('#edit-review-form')[0].reset();
                    ReviewTable.table.draw();
                },
                error: function () {
                    toastr.error('Update failed');
                }
            });
        });

        $('#editreviewModal').on('hidden.bs.modal', function() {
            $('#edit-review-form').trigger('reset');
            $('.star').removeClass('icon-mdi-star').addClass('icon-mdi-star-outline');
            $('.star[data-rating="5"]').removeClass('icon-mdi-star-outline').addClass('icon-mdi-star');
            $('#edit-star_rating').val(5);
        });
    },

    setDatePicker() {
        $('#start-date').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true
        });

        $('#end-date').datepicker({
            format: 'yyyy-mm-dd',
            endDate: '0d',
            autoclose: true
        });
    }
};

$(function () {
    ReviewTable.init();
});
</script>
@endpush
