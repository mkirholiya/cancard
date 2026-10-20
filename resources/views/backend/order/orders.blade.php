@extends('admin.adminmaster')

@push('styles')
    <style>
        .orders-stat-card {
            border-radius: 10px;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .orders-stat-card:hover {
            transform: translateY(-1px);
        }

        .orders-stat-icon {
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }

        #orders-datatable {
            font-size: 13px;
        }

        #orders-datatable thead th {
            background-color: #f8fafc !important;
            color: #475569;
            font-weight: 600;
            font-size: 12.5px;
            text-transform: none;
            letter-spacing: normal;
            padding: 10px 12px !important;
            vertical-align: middle;
            border-bottom: 1px solid #e2e8f0 !important;
            white-space: nowrap;
        }

        #orders-datatable tbody td {
            padding: 8px 12px !important;
            vertical-align: middle;
            color: #1e293b;
            border-color: #f1f5f9;
        }

        #orders-datatable tbody tr:hover {
            background-color: #f8fafc;
        }

        #orders-datatable .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
            letter-spacing: .02em;
        }

        .dataTables_wrapper .dataTables_length label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.82rem;
            color: #000000;
            margin-bottom: 0;
            font-weight: 500;
        }

        .dataTables_wrapper .dataTables_length select {
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            padding: 4px 8px;
            font-size: 0.82rem;
            color: #0f172a;
            background-color: #fff;
            height: 32px;
            cursor: pointer;
        }

        .dataTables_wrapper .dataTables_info {
            font-size: 0.82rem;
            color: #000000;
            padding-top: 0 !important;
        }

        .orders-table-wrapper {
            width: 100%;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
        }

        .orders-table-wrapper::-webkit-scrollbar {
            height: 6px;
        }

        .orders-table-wrapper::-webkit-scrollbar-track {
            background: #f8fafc;
        }

        .orders-table-wrapper::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .orders-table-wrapper::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        #orders-datatable {
            min-width: 920px;
            width: 100% !important;
            font-size: 13px;
        }

        @media (max-width: 767.98px) {
            .orders-stat-card {
                flex: 1 1 calc(50% - 0.5rem) !important;
                min-width: 140px;
            }

            #orders-datatable thead th {
                padding: 8px 10px !important;
                font-size: 12px;
            }

            #orders-datatable tbody td {
                padding: 7px 10px !important;
                font-size: 12px;
            }

            .dataTables_wrapper .dataTables_paginate .pagination {
                justify-content: center;
                flex-wrap: wrap;
                gap: 2px;
            }
        }
    </style>
@endpush

@section('admincontent')
    <div class="container-fluid">
        {{-- Header Banner with Metric Counters (No padding, matches page background) --}}
        <div class="row mb-3">
            <div class="col-12">
                <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                            style="width: 2.25rem; height: 2.25rem; background: rgba(9, 88, 163, 0.1); color: #0958a3;">
                            <i class="icon-mdi-cart-outline font-size-16"></i>
                        </span>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark font-size-15">Orders</h6>
                            <span>Manage customer orders</span>
                        </div>
                    </div>

                    {{-- Metric Badges --}}
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <!-- Total Orders -->
                        <div class="orders-stat-card d-flex align-items-center gap-2 px-3 py-2 border bg-white"
                            style="min-width: 130px;">
                            <span class="orders-stat-icon" style="background: rgba(9, 88, 163, 0.12); color: #0958a3;">
                                <i class="icon-mdi-shopping-outline"></i>
                            </span>
                            <div>
                                <div style="color: #000000; font-size: .65rem;   letter-spacing: .05em;">
                                    Total Orders</div>
                                <div class="fw-bold font-size-14 text-dark mt-0.5">
                                    {{ number_format($stats['total'] ?? 0) }}</div>
                            </div>
                        </div>

                        <!-- Completed Orders -->
                        <div class="orders-stat-card d-flex align-items-center gap-2 px-3 py-2 border bg-white"
                            style="min-width: 130px;">
                            <span class="orders-stat-icon" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                                <i class="icon-mdi-check-circle-outline"></i>
                            </span>
                            <div>
                                <div style="color: #000000; font-size: .65rem;   letter-spacing: .05em;">
                                    Completed</div>
                                <div class="fw-bold font-size-14 text-dark mt-0.5">
                                    {{ number_format($stats['completed'] ?? 0) }}</div>
                            </div>
                        </div>

                        <!-- Processing Orders -->
                        <div class="orders-stat-card d-flex align-items-center gap-2 px-3 py-2 border bg-white"
                            style="min-width: 130px;">
                            <span class="orders-stat-icon" style="background: rgba(14, 165, 233, 0.12); color: #0ea5e9;">
                                <i class="icon-mdi-clock-outline"></i>
                            </span>
                            <div>
                                <div style="color: #000000; font-size: .65rem;   letter-spacing: .05em;">
                                    Processing</div>
                                <div class="fw-bold font-size-14 text-dark mt-0.5">
                                    {{ number_format($stats['processing'] ?? 0) }}</div>
                            </div>
                        </div>

                        <!-- Pending Orders -->
                        <div class="orders-stat-card d-flex align-items-center gap-2 px-3 py-2 border bg-white"
                            style="min-width: 130px;">
                            <span class="orders-stat-icon" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                                <i class="icon-mdi-clock-outline"></i>
                            </span>
                            <div>
                                <div style="color: #000000; font-size: .65rem;   letter-spacing: .05em;">
                                    Pending</div>
                                <div class="fw-bold font-size-14 text-dark mt-0.5">
                                    {{ number_format($stats['pending'] ?? 0) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Orders Card -->
        <div class="row">
            <div class="col-12">
                <div class="card border shadow-sm" style="border-radius: .75rem; background: #ffffff;">

                    {{-- Filters Toolbar --}}
                    <div class="p-3 bg-white border-bottom">
                        <div class="row g-2 align-items-center">
                            <!-- Search Input -->
                            <div class="col-12 col-md-4 col-lg-3">
                                <div class="position-relative">
                                    <span class="position-absolute top-50 start-0 translate-middle-y ps-3 text-muted">
                                        <i class="icon-mdi-magnify font-size-15"></i>
                                    </span>
                                    <input type="text" class="form-control ps-5" id="order-search"
                                        placeholder="Search orders"
                                        style="border-radius: 6px; border-color: #cbd5e1; height: 36px; font-size: 0.85rem;">
                                </div>
                            </div>

                            <!-- Order Status Filter -->
                            <div class="col-6 col-md-3 col-lg-2">
                                <select class="form-select" id="status-filter"
                                    style="border-radius: 6px; border-color: #cbd5e1; height: 36px; font-size: 0.85rem;">
                                    <option value="all">Order Status</option>
                                    @foreach (\App\Models\OrderStatus::optionsForSelect() as $code => $label)
                                        <option value="{{ $code }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Payment Status Filter -->
                            <div class="col-6 col-md-3 col-lg-2">
                                <select class="form-select" id="payment-status-filter"
                                    style="border-radius: 6px; border-color: #cbd5e1; height: 36px; font-size: 0.85rem;">
                                    <option value="all">Payment Status</option>
                                    <option value="succeeded">Paid</option>
                                    <option value="pending">Pending</option>
                                    <option value="failed">Failed</option>
                                </select>
                            </div>

                            <!-- Date Range Picker -->
                            <div class="col-12 col-md-5 col-lg-3">
                                <div class="input-group" style="height: 36px;">

                                    <input type="text" class="form-control border-end-0 text-center" id="start-date"
                                        placeholder="Start Date" style="border-color: #cbd5e1; font-size: 0.85rem;"
                                        readonly>
                                    <span class="input-group-text bg-light border-start-0 border-end-0 text-muted"
                                        style="border-color: #cbd5e1;">to</span>
                                    <input type="text" class="form-control border-start-0 text-center" id="end-date"
                                        placeholder="End Date" style="border-color: #cbd5e1; font-size: 0.85rem;" readonly>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="col-12 col-md-3 col-lg-2 d-flex align-items-center gap-2">
                                <button type="button"
                                    class="btn btn-primary d-flex align-items-center justify-content-center gap-1 flex-grow-1"
                                    id="filter-btn"
                                    style="background: #0958a3; border-color: #0958a3; height: 36px; border-radius: 6px; font-weight: 600; font-size: 0.85rem;">
                                    <i class="icon-mdi-filter-variant font-size-14"></i>
                                    <span>Filter</span>
                                </button>
                                <button type="button"
                                    class="btn d-flex align-items-center justify-content-center gap-1 px-2.5"
                                    id="export-orders-btn"
                                    title="Export orders to Excel (.xlsx)"
                                    style="background: #107c41; border-color: #107c41; color: #ffffff; height: 36px; border-radius: 6px; font-weight: 600; font-size: 0.85rem;">
                                    <i class="icon-mdi-download font-size-14"></i>
                                    <span>Export</span>
                                </button>
                                
                            </div>
                        </div>
                    </div>

                    <!-- Orders Table Container -->
                    <div class="orders-table-wrapper table-responsive">
                        <table id="orders-datatable" class="table table-hover align-middle mb-0 nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Order No</th>
                                    <th>Customer Name</th>
                                    <th>Email</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Payment Type</th>
                                    <th>Payment Status</th>
                                    <th>Total</th>
                                    <th class="text-center" style="width: 80px;">Action</th>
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
                            d.payment_status = $('#payment-status-filter').val();
                            d.start_date = $('#start-date').val();
                            d.end_date = $('#end-date').val();
                            const customSearch = $('#order-search').val();
                            if (customSearch) {
                                d.search = {
                                    value: customSearch
                                };
                            }
                        }
                    },
                    columns: [{
                            data: 'orderno',
                            name: 'orderno',
                            render: (data) => data
                        },
                        {
                            data: 'name',
                            name: 'name',
                            render: (data) => {
                                return `<span class="text-nowrap" style="color: #000000;">${data || '—'}</span>`;
                            }
                        },

                        {
                            data: 'email',
                            name: 'email',
                            render: (data) => {
                                return `<span class="text-nowrap" style="color: #000000;">${data || '—'}</span>`;
                            }
                        },
                        {
                            data: 'date',
                            name: 'date',
                            render: (data) => {
                                return `<span class="text-nowrap font-size-12" style="color: #000000;">${data}</span>`;
                            }
                        },
                        {
                            data: 'status',
                            name: 'status',
                            render: (data) => {
                                const status = (data || '').toLowerCase();
                                const map = {
                                    completed: 'badge-soft-success',
                                    delivered: 'badge-soft-success',
                                    processing: 'badge-soft-info',
                                    shipped: 'badge-soft-primary',
                                    cancelled: 'badge-soft-danger',
                                    failed: 'badge-soft-danger',
                                    refunded: 'badge-soft-warning',
                                    pending: 'badge-soft-warning'
                                };
                                const cls = map[status] || 'badge-soft-secondary';
                                return `<span class="badge ${cls} font-size-11 text-nowrap">${data}</span>`;
                            }
                        },
                        {
                            data: 'payment_type',
                            name: 'payment_type',
                            render: (data) => {
                                if (!data || data === '-') {
                                    return '<span class="text-muted">—</span>';
                                }
                                const isPO = data.toLowerCase().includes('purchase');
                                const cls = isPO ? 'badge-soft-secondary' : 'badge-soft-info';
                                return `<span class="badge ${cls} font-size-11 text-nowrap">${data}</span>`;
                            }
                        },
                        {
                            data: 'payment_status',
                            name: 'payment_status',
                            render: (data) => {
                                if (!data || data === '-') {
                                    return '<span class="text-muted">—</span>';
                                }
                                const status = data.toLowerCase().trim();
                                let label = data.replace(/_/g, ' ').replace(/\b\w/g, l => l
                                    .toUpperCase());
                                if (status === 'requires_payment_method' || label ===
                                    'Requires Payment Method' || status === 'requires payment method') {
                                    label = 'Pending';
                                }
                                let cls = 'badge-soft-warning';
                                if (['succeeded', 'success', 'paid'].includes(status)) {
                                    cls = 'badge-soft-success';
                                } else if (['failed', 'payment_failed', 'canceled', 'cancelled']
                                    .includes(status)) {
                                    cls = 'badge-soft-danger';
                                } else if (['processing'].includes(status)) {
                                    cls = 'badge-soft-info';
                                } else if (['pending', 'requires_payment_method',
                                        'requires payment method'
                                    ].includes(status) || label === 'Pending') {
                                    cls = 'badge-soft-warning';
                                }
                                return `<span class="badge ${cls} font-size-11 text-nowrap">${label}</span>`;
                            }
                        },
                        {
                            data: 'total',
                            name: 'total',
                            render: (data) => {
                                return `<span class="fw-bold text-dark text-nowrap">${data}</span>`;
                            }
                        },
                        {
                            data: 'actions',
                            name: 'actions',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        }
                    ],
                    order: [
                        [0, 'desc']
                    ],
                    pageLength: {{ config('app.pagination_size', 10) }},
                    responsive: false,
                    language: {
                        lengthMenu: "Show _MENU_ orders",
                        info: "Showing _START_ to _END_ of _TOTAL_ orders",
                        infoEmpty: "Showing 0 orders",
                        infoFiltered: "(filtered from _MAX_ total)",
                        paginate: {
                            previous: "<i class='icon-mdi-chevron-left'>",
                            next: "<i class='icon-mdi-chevron-right'>"
                        },
                        processing: '<div class="spinner-border spinner-border-sm text-primary" role="status"><span class="visually-hidden">Loading…</span></div>'
                    },
                    drawCallback() {
                        $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
                    },
                    dom: "<'row'<'col-sm-12'tr>>" +
                        "<'row align-items-center px-3 py-3 gy-2'<'col-12 col-md-6 d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-3'l i><'col-12 col-md-6 d-flex justify-content-center justify-content-md-end'p>>"
                });
            },

            bindEvents() {
                $('#filter-btn').on('click', () => this.table.draw());
                $('#export-orders-btn').on('click', () => {
                    const params = new URLSearchParams();
                    const status = $('#status-filter').val();
                    const paymentStatus = $('#payment-status-filter').val();
                    const startDate = $('#start-date').val();
                    const endDate = $('#end-date').val();
                    const customSearch = $('#order-search').val();

                    if (status && status !== 'all') params.append('status', status);
                    if (paymentStatus && paymentStatus !== 'all') params.append('payment_status', paymentStatus);
                    if (startDate) params.append('start_date', startDate);
                    if (endDate) params.append('end_date', endDate);
                    if (customSearch) params.append('search', customSearch);

                    const qs = params.toString();
                    window.location.href = "{{ route('admin.orders.export') }}" + (qs ? '?' + qs : '');
                });

                let searchTimer;
                $('#order-search').on('input keyup', e => {
                    clearTimeout(searchTimer);
                    searchTimer = setTimeout(() => {
                        this.table.draw();
                    }, 350);
                });

                $('#status-filter, #payment-status-filter').on('change', () => {
                    this.table.draw();
                });

                $('#reset-filters').on('click', () => {
                    $('#status-filter').val('all');
                    $('#payment-status-filter').val('all');
                    $('#start-date').val('');
                    $('#end-date').val('');
                    $('#order-search').val('');
                    this.table.search('').draw();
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

        $(() => {
            OrderTable.init();
        });
    </script>
@endpush
