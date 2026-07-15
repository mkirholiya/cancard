@extends('admin.adminmaster')
@section('admincontent')

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Orders</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-3">
                        {{-- <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" class="form-control" id="search-input" placeholder="Search...">
                        </div> --}}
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

                    <!-- Orders Table -->
                    <div class="table-responsive">
                        <table id="orders-datatable" class="table table-bordered dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Order NO</th>
                                    <th>Email</th>
                                    <th>Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be loaded via AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div> <!-- end col -->
    </div> <!-- end row -->
</div>

@endsection

@push('scripts')
<script>
    const OrderTable = {
        table: null,

        init() {
            this.initTable();
            this.bindEvents();
            this.setDatePicker();
        },

        initTable() {
            this.table = $('#orders-datatable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('adminorders') }}",
                    data: d => {
                        d.status = $('#status-filter').val();
                        d.start_date = $('#start-date').val();
                        d.end_date = $('#end-date').val();
                    }
                },
                columns: [
                    { data: 'orderno', name: 'orderno' },
                    { data: 'email', name: 'email' },
                    { data: 'name', name: 'name' },
                    { data: 'date', name: 'date' },
                    {
                        data: 'status',
                        name: 'status',
                        render: (data) => {
                            const status = data.toLowerCase();
                            const map = {
                                completed: 'badge-soft-success',
                                processing: 'badge-soft-info',
                                cancelled: 'badge-soft-danger',
                                refunded: 'badge-soft-warning'
                            };
                            const cls = map[status] || 'badge-soft-primary';
                            return `<span class="badge ${cls} font-size-12">${data}</span>`;
                        }
                    },
                    { data: 'total', name: 'total' },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false }
                ],
                order: [[2, 'desc']],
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

            $('#search-input').on('keyup', e => {
                this.table.search(e.target.value).draw();
            });

            $('#start-date').on('change', e => {
                $('#end-date').attr('min', e.target.value);
            });

            $('#end-date').on('change', e => {
                $('#start-date').attr('max', e.target.value);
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
        OrderTable.init();
    })

</script>
@endpush
