@extends('admin.adminmaster')

@section('admincontent')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h4 class="mb-1 font-size-18">Customers</h4>
                        <p class="text-muted mb-0">Filter by status or registration date, then search the table.</p>
                    </div>
                    <div class="page-title-right">
                        @can('admin.customers.create')
                            <a href="{{ route('addcustomer') }}" class="btn btn-primary">
                                <i class="mdi mdi-account-plus-outline me-1"></i> Add customer
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card border shadow-sm">
                    <div class="card-body p-3">
                        <div class="rounded-3 border bg-light p-3 mb-3">
                            <div class="row g-3 align-items-end">
                                <div class="col-sm-6 col-lg-3">
                                    <label class="form-label fw-semibold mb-1" for="status-filter">Account status</label>
                                    <select class="form-select" id="status-filter">
                                        <option value="all">All statuses</option>
                                        <option value="2">Pending approval</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                                <div class="col-sm-6 col-lg-5">
                                    <label class="form-label fw-semibold mb-1">Registered between</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white text-muted"><i class="mdi mdi-calendar-range"></i></span>
                                        <input type="text" class="form-control" id="start-date" placeholder="Start date" readonly>
                                        <span class="input-group-text bg-white text-muted">–</span>
                                        <input type="text" class="form-control" id="end-date" placeholder="End date" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 d-flex flex-wrap gap-2">
                                    <button type="button" class="btn btn-primary" id="filter-btn">
                                        <i class="mdi mdi-filter-variant me-1"></i> Apply filters
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" id="reset-filters">
                                        <i class="mdi mdi-backspace-outline me-1"></i> Clear
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive border rounded-3">
                            <table id="user-datatable" class="table align-middle mb-0 dt-responsive nowrap w-100">
                                <thead class="table-light">
                                    <tr>
                                        <th>Customer</th>
                                        <th>Company</th>
                                        <th style="width: 11rem;">Last order</th>
                                        <th style="width: 9rem;">Member since</th>
                                        <th style="width: 9rem;">Status</th>
                                        <th class="text-end" style="width: 4.5rem;">Action</th>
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
        const UserTable = {
            table: null,

            escapeHtml(s) {
                if (s == null || s === '') {
                    return '';
                }
                return String(s)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            },

            userTypeLabel(t) {
                if (t == 2) {
                    return 'Corporate';
                }
                if (t == 0) {
                    return 'Individual';
                }
                return '';
            },

            statusBadge(status) {
                const pending = status == 2;
                if (pending) {
                    return '<span class="badge badge-soft-warning">Pending</span>';
                }
                const active = status == 1;
                return '<span class="badge badge-soft-' + (active ? 'success' : 'danger') + '">' +
                    (active ? 'Active' : 'Inactive') + '</span>';
            },

            iconTile(mdiClass) {
                return (
                    '<span class="rounded-3 bg-light text-primary border d-inline-flex align-items-center justify-content-center flex-shrink-0"' +
                    ' style="width:2.25rem;height:2.25rem;">' +
                    '<i class="mdi ' + mdiClass + ' font-size-18"></i></span>'
                );
            },

            init() {
                this.initTable();
                this.bindEvents();
                this.setDatePicker();
            },

            initTable() {
                const self = this;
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
                            data: null,
                            name: 'name',
                            render: (d, type, row) => {
                                const title = row.name || row.username || '';
                                const userLine = row.username && row.name && row.username !== row.name
                                    ? '<div class="text-muted">' + self.escapeHtml(row.username) + '</div>'
                                    : '';
                                const emailLine = row.email
                                    ? '<div class="d-flex align-items-center gap-1 mt-1"><i class="mdi mdi-email-outline text-muted"></i><span>' + self.escapeHtml(row.email) + '</span></div>'
                                    : '';
                                const custNo = row.customer_number
                                    ? '<div class="mt-2"><span class="badge bg-light text-body border">' + self.escapeHtml(row.customer_number) + '</span></div>'
                                    : '';
                                return (
                                    '<div class="d-flex align-items-start gap-2 py-1">' +
                                    '<div style="min-width:0">' +
                                    '<div class="fw-semibold">' + self.escapeHtml(title) + '</div>' +
                                    userLine +
                                    emailLine +
                                    custNo +
                                    '</div></div>'
                                );
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: (d, type, row) => {
                                const company = row.company_name
                                    ? '<div class="fw-semibold">' + self.escapeHtml(row.company_name) + '</div>'
                                    : '<span class="text-muted">—</span>';
                                const loc = [row.province, row.country].filter(Boolean).join(', ');
                                const locHtml = loc
                                    ? '<div class="d-flex align-items-start gap-1 mt-1"><i class="mdi mdi-map-marker text-muted"></i><span class="text-muted">' + self.escapeHtml(loc) + '</span></div>'
                                    : '';
                                const phoneLine = row.phone
                                    ? '<div class="d-flex align-items-center gap-1 mt-1"><i class="mdi mdi-phone-outline text-muted"></i><span>' + self.escapeHtml(row.phone) + '</span></div>'
                                    : '';
                                return (
                                    '<div class="d-flex align-items-start gap-2 py-1">' +
                                    '<div style="min-width:0">' + company + locHtml + phoneLine + '</div></div>'
                                );
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: (d, type, row) => {
                                if (!row.last_ordered_at && !row.last_order_amount) {
                                    return '<div class="d-flex align-items-center gap-2 text-muted py-1"><i class="mdi mdi-cart-outline font-size-20"></i><span>No orders yet</span></div>';
                                }
                                const amt = row.last_order_amount || '';
                                return (
                                    '<div class="d-flex align-items-start gap-2 py-1">' +
                                    self.iconTile('mdi-cart-outline') +
                                    '<div>' +
                                    '<div>' + self.escapeHtml(row.last_ordered_at || '') + '</div>' +
                                    (amt ? '<div class="text-muted mt-1">' + self.escapeHtml(amt) + '</div>' : '') +
                                    '</div></div>'
                                );
                            }
                        },
                        {
                            data: null,
                            name: 'created_at',
                            render: (d, type, row) => (
                                '<div class="d-flex align-items-start gap-2 py-1">' +
                                self.iconTile('mdi-calendar-outline') +
                                '<div>' + self.escapeHtml(row.created_at || '') + '</div></div>'
                            )
                        },
                        {
                            data: null,
                            name: 'status',
                            render: (d, type, row) => {
                                const typeLbl = self.userTypeLabel(row.user_type);
                                const typeHtml = typeLbl
                                    ? '<div class="mt-2"><span class="badge badge-soft-secondary">' + self.escapeHtml(typeLbl) + '</span></div>'
                                    : '';
                                return '<div class="py-1">' + self.statusBadge(row.status) + typeHtml + '</div>';
                            }
                        },
                        {
                            data: 'actions',
                            orderable: false,
                            searchable: false,
                            className: 'text-end',
                            render: d => d
                        }
                    ],
                    createdRow(row, data) {
                        if (parseInt(data.status, 10) === 2) {
                            $(row).addClass('bg-soft-success');
                        }
                    },
                    order: [
                        [3, 'desc']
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
                    dom: "<'row align-items-center px-3 pt-3'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row align-items-center px-3 pb-2'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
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
                    $('#start-date').datepicker('setEndDate', $(this).val());
                });
            }
        };

        $(() => {
            UserTable.init();
        });
    </script>
@endpush
