@extends('admin.adminmaster')
@section('admincontent')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Edit Customer</h4>
                    <div class="page-title-right">
                        @can('admin.customers.index')
                            <a href="{{ route('allcustomers') }}" class="btn btn-primary waves-effect waves-light">View All</a>
                        @endcan
                        <a href="{{ route('customerpricing', $customerdetails->id) }}"
                            class="btn btn-primary waves-effect waves-light"><i class="mdi mdi-plus me-1"></i> Custom
                            Pricing</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->
        <form action="{{ route('updatecustomer', $customerdetails->id) }}" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="error message">
                                @if ($message = Session::get('success'))
                                    <div class="alert alert-success alert-block">
                                        <button type="button" class="close" data-dismiss="alert">x</button>
                                        <strong>{{ $message }}</strong>
                                    </div>
                                @endif
                                @if (count($errors) > 0)
                                    <div class="alert alert-danger">
                                        <strong>Whoops!</strong> There were some problems with your input.<br><br>
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                            <h4 class="card-title">Basic Information</h4>
                            <p class="card-title-desc">Fill all information below</p>
                            <input type="hidden" name="cid" value="{{ $customerdetails->id }}">
                            {{ csrf_field() }}
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="email">Email</label>
                                        <input id="email" name="email" type="email" class="form-control"
                                            value="{{ $customerdetails->email }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="name">Name</label>
                                        <input id="name" name="name" type="text" class="form-control"
                                            value="{{ $customerdetails->name }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="phoneno">Phone No</label>
                                        <input id="phoneno" name="phoneno" type="text" class="form-control"
                                            value="{{ $customerdetails->phoneno }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="company">Company Name</label>
                                        <input id="company" name="company" type="text" class="form-control"
                                            value="{{ $customerdetails->company }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="company">Customer ID</label>
                                        <input id="customer_id" name="customer_id" type="text" class="form-control"
                                            value="{{ $customerdetails->customer_id }}" readonly>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="customerno">Customer No</label>
                                        <input id="customerno" name="customerno" type="text" class="form-control"
                                            value="{{ $customerdetails->customerno }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="control-label">Customer Type</label>
                                        <select id="customertype" class="form-select" name="customertype">
                                            <option value="">None</option>
                                            @foreach ($customertypes as $customertype)
                                                <option value="{{ $customertype->id }}"
                                                    {{ $customerdetails->customertype == $customertype->id ? 'selected' : '' }}>
                                                    {{ $customertype->ctname }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="control-label">Industry Type</label>
                                        <select id="applications" class="form-select select2-multiple" name="applications[]" multiple>
                                            @foreach($applications as $application)
                                            <option value="{{$application->id}}" {{ in_array($application->id, $customerApplications ?? []) ? 'selected' : '' }}>{{$application->applicationname}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="discount">Discount</label>
                                        <input id="discount" name="discount" type="text" class="form-control"
                                            value="{{ $customerdetails->discount }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="control-label">Status</label>
                                        <select class="form-select select2" name="status">
                                            <option value="0" {{ $customerdetails->status == 0 ? 'selected' : '' }}>
                                                Inactive</option>
                                            <option value="1" {{ $customerdetails->status == 1 ? 'selected' : '' }}>
                                                Active</option>
                                            <option value="2" {{ $customerdetails->status == 2 ? 'selected' : '' }}>
                                                Pending</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-primary waves-effect waves-light">Save
                                    Changes</button>
                                <button type="button" class="btn btn-secondary waves-effect waves-light">Cancel</button>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Address Information</h4>
                            <p class="card-title-desc">Fill all information below</p>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="bill_address1">Billing Address 1</label>
                                        <input id="bill_address1" name="bill_address1" type="text"
                                            class="form-control" value="{{ $billingAddress ? $billingAddress->address1 : '' }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="bill_address2">Billing Address 2</label>
                                        <input id="bill_address2" name="bill_address2" type="text"
                                            class="form-control" value="{{ $billingAddress ? $billingAddress->address2 : '' }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="bill_city">City </label>
                                        <input id="bill_city" name="bill_city" type="text" class="form-control"
                                            value="{{ $billingAddress ? $billingAddress->city : '' }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="bill_state">State</label>
                                        <input id="bill_state" name="bill_state" type="text" class="form-control"
                                            value="{{ $billingAddress ? $billingAddress->province_id : '' }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="bill_zipcode">Zipcode</label>
                                        <input id="bill_zipcode" name="bill_zipcode" type="text" class="form-control"
                                            value="{{ $billingAddress ? $billingAddress->zipcode : '' }}">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="ship_address1">Shipping Address 1</label>
                                        <input id="ship_address1" name="ship_address1" type="text"
                                            class="form-control" value="{{ $shippingAddress ? $shippingAddress->address1 : '' }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="ship_address2">Shipping Address 2</label>
                                        <input id="ship_address2" name="ship_address2" type="text"
                                            class="form-control" value="{{ $shippingAddress ? $shippingAddress->address2 : '' }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="ship_city">City </label>
                                        <input id="ship_city" name="ship_city" type="text" class="form-control"
                                            value="{{ $shippingAddress ? $shippingAddress->city : '' }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="ship_state">State</label>
                                        <input id="ship_state" name="ship_state" type="text" class="form-control"
                                            value="{{ $shippingAddress ? $shippingAddress->province_id : '' }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="ship_zipcode">Zipcode</label>
                                        <input id="ship_zipcode" name="ship_zipcode" type="text" class="form-control"
                                            value="{{ $shippingAddress ? $shippingAddress->zipcode : '' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-primary waves-effect waves-light">
                                    Save Changes
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Reset Password</h4>
                            <p class="card-title-desc">Fill all information below</p>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="metatitlepwd">New Password</label>
                                        <input id="metatitlepwd" name="new_password" type="password" class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <label for="metatitlecpwd">Confirm New Password</label>
                                        <input id="metatitlecpwd" name="new_password_confirmation" type="password"
                                            class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-primary waves-effect waves-light">
                                    Save Changes
                                </button>
                                <button type="submit" class="btn btn-secondary waves-effect waves-light">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <!-- Orders Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Purchase History</h4>
                        <p class="card-title-desc">
                            List of all orders placed by
                            <strong>{{ $customerdetails->email }}</strong>
                        </p>
                        <!-- Filters -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select class="form-select" id="status-filter">
                                    <option value="all">All Status</option>
                                    @foreach(\App\Models\OrderStatus::optionsForSelect() as $code => $label)
                                    <option value="{{ $code }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Date Range</label>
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

                        <div>
                            <table id="customer-orders-datatable" class="table table-bordered dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Order #</th>
                                        <th>Total Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be loaded via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->

        <!-- Quote Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">User Quotes</h4>
                        <p class="card-title-desc">
                            List of all quotes by
                            <strong>{{ $customerdetails->email }}</strong>
                        </p>
                        <!-- Filters -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select class="form-select" id="status-filter">
                                    <option value="all">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="quoted">Quoted</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Date Range</label>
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

                        <div>
                            <table id="quote-datatable" class="table table-bordered dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Items</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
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
    {{-- Modal --}}
    @include('partials.backend.quotemodal')
    <!-- end row -->
@endsection
@push('scripts')
    <script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
    {!! JsValidator::formRequest('App\Http\Requests\Backend\QuoteRequest', '#uploadQuoteForm') !!}
    <script>
        $(document).ready(function() {
            var customerId = '{{ $customerdetails->id }}';
            var table = $('#customer-orders-datatable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '/admin/customer/' + customerId + '/orders',
                    type: 'GET',
                    data: d => {
                        d.status = $('#status-filter').val();
                        d.start_date = $('#start-date').val();
                        d.end_date = $('#end-date').val();
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'orderno',
                        name: 'orderno',
                        orderable: false
                    },
                    {
                        data: 'total_amount',
                        name: 'total_amount',
                        orderable: false,
                        className: 'text-end'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        className: 'text-center'
                    },
                    {
                        data: 'date',
                        name: 'created_at'
                    }
                ],
                order: [
                    [0, 'desc']
                ],
                responsive: true,
                pageLength: 10,
                language: {
                    paginate: {
                        previous: "<i class='mdi mdi-chevron-left'>",
                        next: "<i class='mdi mdi-chevron-right'>"
                    }
                },
                drawCallback: function() {
                    $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
                }
            });

            $('#filter-btn').on('click', () => table.draw());

            $('#reset-filters').on('click', () => {
                $('#status-filter').val('all');
                $('#start-date').val('');
                $('#end-date').val('');
                $('#search-input').val('');
                table.search('').draw();
            });
        });
    </script>
    <script>

        var customerEmail = '{{ $customerdetails->email }}';
        const quoteTable = {
            table: null,

            init() {
                this.initTable();
                this.bindEvents();
                this.setDatePicker();
            },
            initTable() {
                this.table = $('#quote-datatable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '/admin/customer/' + customerEmail + '/quotes',
                        data: d => {
                            d.status = $('#status-filter').val();
                            d.start_date = $('#start-date').val();
                            d.end_date = $('#end-date').val();
                        }
                    },
                    columns: [
                        { data: 'quoteno', name: 'quoteno' },
                        { data: 'fullname', name: 'fullname' },
                        { data: 'products', name: 'products' },
                        { data: 'created_at', render: d => d || '' },
                        { data: 'status', name: 'status' },
                        { data: 'actions', name: 'actions', orderable: false, searchable: false }
                    ],
                    order: [[2, 'desc']],
                    pageLength: 10,
                    responsive: true,
                    language: {
                        paginate: {
                            previous: "<i class='mdi mdi-chevron-left'>",
                            next: "<i class='mdi mdi-chevron-right'>"
                        }
                    },
                    drawCallback() {
                        $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
                    },
                    dom:
                        "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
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
                    $('#search-input').val('');
                    this.table.search('').draw();
                });

                // set quote info in modal
                $(document).on('click', '.upload-quote-btn', function () {
                    $('#quote_id').val($(this).data('quote-id'));
                    $('#uploadQuoteModalLabel').text(
                        'Upload Quote File - ' + $(this).data('quote-number')
                    );
                });

                // reset validation on open
                $('#uploadQuoteModal').on('shown.bs.modal', function () {
                    $('#uploadQuoteForm').validate().resetForm();
                });

                $('#search-input').on('keyup', e => {
                    this.table.search(e.target.value).draw();
                });

                $('#start-date').on('change', e => {
                    $('#end-date').attr('min', e.target.value);
                });

                $('#end-date').on('change', e => {
                    $('#start-date').attr('max', e.target.value);
                });

                // upload quote
                $('#uploadQuoteForm').on('submit', function (e) {
                    e.preventDefault();
                    if (!$(this).valid()) return;

                    const form = $(this);
                    const submitBtn = form.find('button[type="submit"]');
                    const data = new FormData(this);

                    $.ajax({
                        url: form.attr('action'),
                        type: 'POST',
                        data,
                        processData: false,
                        contentType: false,
                        beforeSend() {
                            submitBtn.prop('disabled', true)
                                .html('<i class="fa fa-spinner fa-spin me-1"></i> Sending...');
                        },
                        success(res) {
                            if (res.success) {
                                $('#uploadQuoteModal').modal('hide');
                                toastr.success('Quote file uploaded and sent successfully!');
                                form[0].reset();
                                quoteTable.table.ajax.reload();
                            } else {
                                toastr.error(res.message || 'An error occurred.');
                            }
                        },
                        error(xhr) {
                            toastr.error(xhr.responseJSON?.message || 'An error occurred.');
                        },
                        complete() {
                            submitBtn.prop('disabled', false).html('Upload');
                        }
                    });
                });

                $('#uploadQuoteModal').on('hidden.bs.modal', function () {
                    $('#uploadQuoteForm')[0].reset();
                });

                // delete quote
                $(document).on('click', '.deleteaction', function (e) {
                    e.preventDefault();
                    const id = $(this).data('id');

                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, delete it!'
                    }).then(result => {
                        if (!result.isConfirmed) return;

                        $.ajax({
                            url: '/admin/deletequote/' + id,
                            type: 'POST',
                            data: {
                                _method: 'DELETE',
                                _token: '{{ csrf_token() }}'
                            },
                            success(res) {
                                if (res.success) {
                                    toastr.success(res.message);
                                    quoteTable.table.ajax.reload();
                                } else {
                                    toastr.error(res.message);
                                }
                            },
                            error() {
                                toastr.error('Something went wrong!');
                            }
                        });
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

        $(()=>{
            quoteTable.init();
        })

    </script>

@endpush
