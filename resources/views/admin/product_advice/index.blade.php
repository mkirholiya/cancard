@extends('admin.adminmaster')
@section('admincontent')

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Product Requests</h4>
                    <div class="page-title-right">
                        @can('admin.productadvice.create')
                            <a href="{{ route('allcustomers')}}" class="btn btn-primary waves-effect waves-light" id="addproductadvice">Add New</a>
                        @endcan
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
                                    <option value="pending">Pending</option>
                                    <option value="completed">Completed</option>
                                    <option value="rejected">Rejected</option>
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

                        <div class="table-responsive">
                            <table id="requests-datatable" class="table table-bordered dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Phone Number</th>
                                        <th>Company Name</th>
                                        <th>Business Name</th>
                                        <th>Email</th>
                                        <th>Message</th>
                                        <th>Image</th>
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
    </div>

    @include('partials.backend.productadvicemodal')

@endsection

@push('scripts')

<script>
const RequestTable = {
    table: null,

    init() {
        this.initTable();
        this.bindEvents();
        this.setDatePicker();
    },

    initTable() {
        this.table = $('#requests-datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.productadvice.index') }}",
                data: d => {
                    d.status = $('#status-filter').val();
                    d.start_date = $('#start-date').val();
                    d.end_date = $('#end-date').val();
                }
            },
            columns: [
                { data: 'name', name: 'name' },
                { data: 'phone_number', name: 'phone_number' },
                { data: 'company_name', name: 'company_name' },
                { data: 'business_name', name: 'business_name' },
                { data: 'email', name: 'email' },
                { data: 'message', name: 'message' },
                {
                    data: 'image',
                    render: data => data ? `<img src="${data}" width="50" />` : '-'
                },
                {
                    data: 'status',
                    render: data => {
                        const map = {
                            pending: 'badge-soft-primary',
                            completed: 'badge-soft-success',
                            rejected: 'badge-soft-danger'
                        };
                        return `<span class="badge ${map[data] || 'badge-soft-secondary'}">${data}</span>`;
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

        $(document).on('click', '.deleteproductadvice', function (e) {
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
                        url: '/admin/productadvice/' + $(this).data('id'),
                        data: {
                            _method: 'DELETE',
                            _token: '{{ csrf_token() }}'
                        },
                        success: data => {
                            if (data.success) {
                                toastr.success(data.message);
                                RequestTable.table.draw();
                            } else {
                                toastr.error(data.message);
                            }
                        }
                    });
                }
            });
        });

        $(document).on('click', '.editproductadvice', function (e) {
            e.preventDefault();

            const id = $(this).data('id');
            $('#editModalLabel').text('Edit Product Request');
            // Fill modal fields
            $('#edit-id').val(id);
            $('#edit-name').val($(this).data('name'));
            $('#edit-phone-number').val($(this).data('phone_number'));
            $('#edit-company-name').val($(this).data('company_name'));
            $('#edit-business-name').val($(this).data('business_name'));
            $('#edit-email').val($(this).data('email'));
            $('#edit-message').val($(this).data('message'));
            $('#edit-status').val($(this).data('status'));
            $('#edit-image-preview').attr('src', $(this).data('image') ? $(this).data('image') : '{{asset('assets/images/default.jpg')}}');

            // Set form action URL
            $('#edit-productadvice-form').attr('action', '/admin/productadvice/' + id);

            // Show modal
            $('#editProductAdviceModal').modal('show');
        });

        // Add new product advice
        $(document).on('click', '#addproductadvice', function (e) {
            e.preventDefault();
            $('#editModalLabel').text('Add Product Request');
            // Clear fields
            $('#edit-id').val('');
            $('#edit-name').val('');
            $('#edit-email').val('');
            $('#edit-message').val('');
            $('#edit-image').val('');
            $('#edit-status').val('pending');
            $('#edit-image-preview').attr('src', '{{asset('assets/images/default.jpg')}}');

            // Reset file input
            $('#edit-image').val('');

            // Set form action to STORE endpoint
            $('#edit-productadvice-form').attr('action', '/admin/productadvice');

            // Show modal
            $('#editProductAdviceModal').modal('show');
        });

        $('#editProductAdviceModal').on('hidden.bs.modal', function () {
            $('#edit-productadvice-form').removeClass('was-validated');
            $('#edit-productadvice-form').find('.invalid-tooltip').tooltip('dispose');
            $('#edit-productadvice-form').find('.is-invalid').removeClass('is-invalid');
        });

        $(document).on('submit', '#edit-productadvice-form', function (e) {
            e.preventDefault();

            let formData = new FormData(this);
            let id = $('#edit-id').val();
            if (id) {
                formData.append('_method', 'PUT');
            }

            $.ajax({
                url: '/admin/productadvice/' + id,
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                cache: false,
                beforeSend: () => {
                    toastr.info('Saving...');
                },
                success: res => {
                    if (res.success) {
                        toastr.success(res.message);
                        $('#edit-productadvice-form').trigger('reset');
                        $('#editProductAdviceModal').modal('hide');
                        RequestTable.table.draw(false);
                    } else {
                        toastr.error(res.message || 'Something went wrong');
                    }
                },
                error: xhr => {
                    toastr.error('Validation failed');
                }
            });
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
    RequestTable.init();
});
</script>
@endpush
