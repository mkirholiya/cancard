@extends('admin.adminmaster')

@section('admincontent')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Customers</h4>
                    <div class="page-title-right">
                        @can('admin.customers.create')
                            <a href="{{ route('addcustomer') }}" class="btn btn-primary waves-effect waves-light">Add Customer</a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select class="form-select" id="status-filter">
                                    <option value="all">All Status</option>
                                    <option value="2">Pending</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Register Date Range</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="start-date" placeholder="Start Date"
                                        readonly>
                                    <span class="input-group-text bg-white">to</span>
                                    <input type="text" class="form-control" id="end-date" placeholder="End Date"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="button" class="btn btn-primary px-4 me-2" id="filter-btn">Filter</button>
                                <button type="button" class="btn btn-secondary px-4" id="reset-filters">Reset</button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="user-datatable" class="table table-bordered dt-responsive  nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Customer No</th>
                                        <th>Company Name</th>
                                        <th>Country</th>
                                        <th>Province</th>
                                        <th>User Type</th>
                                        <th>Last Ordered On</th>
                                        <th>Last Order Amount</th>
                                        <th>Register Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div>
@endsection

@push('scripts')
    <script>
        // delete users
        $(document).on('click', '.deletecustomer', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var url = "/admin/customer/delete/" + id;
            var token = "{{ csrf_token() }}";

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: { _token: token },
                        success: function(response) {
                            if (response.success) {

                                toastr.success(response.message);
                                UserTable.table.ajax.reload();
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            toastr.error('Something went wrong!');
                        }
                    });
                }
            });
        });

    </script>
    <script>
        const UserTable = {
            table: null,

            init() {
                this.initTable();
                this.bindEvents();
                this.setDatePicker();
            },

            initTable() {
                this.table = $('#user-datatable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('allcustomers') }}",
                        data: d => {
                            d.status = $('#status-filter').val();
                            d.start_date = $('#start-date').val();
                            d.end_date = $('#end-date').val();
                        }
                    },
                    columns: [
                        {
                            data: 'username'
                        },
                        {
                            data: 'email'
                        },
                        {
                            data: 'phone'
                        },
                        {
                            data: 'customer_number'
                        },
                        {
                            data: 'company_name'
                        },
                        {
                            data: 'country'
                        },
                        {
                            data: 'province'
                        },
                        {
                            data: 'user_type',
                            render: d => d == 2 ? 'Corporate' : d == 0 ? 'Individual' : ''
                        },

                        {
                            data: 'last_ordered_at',
                            render: d => d || ''
                        },

                        {
                            data: 'last_order_amount',
                            render: d => d ? '$' + parseFloat(d).toFixed(2) : ''
                        },

                        {
                            data: 'created_at',
                            render: d => d || ''
                        },

                        {
                            data: 'status',
                            render: d => {
                                const pending = d == 2;
                                if (pending) return `<span class="badge badge-soft-warning">Pending</span>`;

                                const active = d == 1;
                                return `<span class="badge badge-soft-${active ? 'success':'danger'}">
                                ${active ? 'Active' : 'Inactive'}
                                </span>`;
                            }
                        },

                        {
                            data: 'actions',
                            orderable: false,
                            searchable: false,
                            render: d => d
                        }
                    ],
                    order: [
                        [2, 'desc']
                    ],
                    pageLength: {{ config('app.pagination_size') }},
                    responsive: true,
                    language: {
                        paginate: {
                            previous: "<i class='fa fa-chevron-left'>",
                            next: "<i class='fa fa-chevron-right'>"
                        }
                    },
                    drawCallback() {
                        $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
                    },
                    dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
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
            },

            setDatePicker() {
                $('#start-date').datepicker({
                    format: 'yyyy-mm-dd',
                    autoclose: true,
                    endDate: '0d'
                });

                $('#end-date').datepicker({
                    format: 'yyyy-mm-dd',
                    autoclose: true,
                    endDate: '0d'
                }).on('changeDate', function () {
                    // Update start-date max date when end-date changes
                    $('#start-date').datepicker('setEndDate', $(this).val());
                });
            }
        };

        $(() => {
            UserTable.init();
        });
    </script>
@endpush
