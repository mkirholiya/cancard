@extends('admin.adminmaster')
@section('admincontent')

<div class="container-fluid">

    {{-- ── Page title ── --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Refunds</h4>
                <div class="page-title-right">
                    <a href="{{ route('adminorders') }}" class="btn btn-light waves-effect waves-light">
                        <i class="icon-bx-cart mr-1"></i> All Orders
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Main card ── --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    {{-- ── Filters ── --}}
                    <div class="row mb-3">
                        <div class="col-md-2">
                            <label class="form-label">Status</label>
                            <select class="form-select" id="status-filter">
                                <option value="all">All Statuses</option>
                                <option value="succeeded">Succeeded</option>
                                <option value="pending">Pending</option>
                                <option value="failed">Failed</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Type</label>
                            <select class="form-select" id="type-filter">
                                <option value="all">All Types</option>
                                <option value="full">Full Refund</option>
                                <option value="partial">Partial Refund</option>
                                <option value="offline">Offline / Manual</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date Range</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="start-date" placeholder="Start Date" readonly>
                                <span class="input-group-text bg-white">to</span>
                                <input type="text" class="form-control" id="end-date" placeholder="End Date" readonly>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="button" class="btn btn-primary px-4 me-2 mr-2" id="filter-btn">
                                Filter
                            </button>
                            <button type="button" class="btn btn-secondary px-4" id="reset-btn">
                                Reset
                            </button>
                        </div>
                    </div>

                    {{-- ── DataTable ── --}}
                    <div class="table-responsive">
                        <table id="refunds-datatable" class="table table-bordered dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Order</th>
                                    <th>Customer</th>
                                    <th>Type</th>
                                    <th>Amount (USD)</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>Notes</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    const RefundsTable = {
        table: null,

        init() {
            this.initTable();
            this.bindEvents();
            this.setDatePicker();
        },

        initTable() {
            this.table = $('#refunds-datatable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route("admin.refunds.index") }}',
                    data: d => {
                        d.status     = $('#status-filter').val();
                        d.type       = $('#type-filter').val();
                        d.start_date = $('#start-date').val();
                        d.end_date   = $('#end-date').val();
                    }
                },
                columns: [
                    { data: 'created_at' },
                    { data: 'order',   orderable: false },
                    { data: 'customer',orderable: false },
                    { data: 'type',    orderable: false },
                    { data: 'amount' },
                    { data: 'reason',  orderable: false },
                    { data: 'status',  orderable: false },
                    { data: 'notes',   orderable: false, render: d => `<span class="text-muted">${d}</span>` },
                    { data: 'actions', orderable: false, searchable: false },
                ],
                order: [[0, 'desc']],
                pageLength: {{ config('app.pagination_size', 25) }},
                responsive: true,
                language: {
                    paginate: {
                        previous: "<i class='icon-chevron-left'>",
                        next:     "<i class='icon-chevron-right'>"
                    },
                    emptyTable:     'No refunds found.',
                    zeroRecords:    'No refunds match the selected filters.',
                    processing:     '<i class="icon-bx-loader-alt bx-spin mr-1"></i> Loading…',
                },
                drawCallback() {
                    $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
                },
                dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                     "<'row'<'col-sm-12'tr>>" +
                     "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
            });
        },

        bindEvents() {
            $('#filter-btn').on('click', () => this.table.draw());

            $('#reset-btn').on('click', () => {
                $('#status-filter').val('all');
                $('#type-filter').val('all');
                $('#start-date').val('');
                $('#end-date').val('');
                this.table.search('').draw();
            });
        },

        setDatePicker() {
            $('#start-date').datepicker({
                format:    'yyyy-mm-dd',
                autoclose: true,
                endDate:   '0d'
            });

            $('#end-date').datepicker({
                format:    'yyyy-mm-dd',
                autoclose: true,
                endDate:   '0d'
            }).on('changeDate', function () {
                $('#start-date').datepicker('setEndDate', $(this).val());
            });
        }
    };

    $(() => RefundsTable.init());
</script>
@endpush
