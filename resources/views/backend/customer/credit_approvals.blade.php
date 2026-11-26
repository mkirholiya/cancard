@extends('admin.adminmaster')

@section('title', 'Credit Approvals | Cancard Admin')

@push('styles')
    <style>
        .credit-stat-card {
            border-radius: 10px;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .credit-stat-card:hover {
            transform: translateY(-1px);
        }

        .credit-stat-icon {
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }

        #credit-approvals-table {
            font-size: 13px;
        }

        #credit-approvals-table thead th {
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

        #credit-approvals-table tbody td {
            padding: 8px 12px !important;
            vertical-align: middle;
            color: #1e293b;
            border-color: #f1f5f9;
        }

        #credit-approvals-table tbody tr:hover {
            background-color: #f8fafc;
        }

        #credit-approvals-table .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
            letter-spacing: .02em;
        }

        .badge-soft-success {
            background-color: rgba(16, 185, 129, 0.12);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .badge-soft-warning {
            background-color: rgba(245, 158, 11, 0.12);
            color: #d97706;
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        .badge-soft-danger {
            background-color: rgba(239, 68, 68, 0.12);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .badge-soft-secondary {
            background-color: rgba(100, 116, 139, 0.12);
            color: #475569;
            border: 1px solid rgba(100, 116, 139, 0.2);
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

        .credit-table-wrapper {
            width: 100%;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
        }

        .credit-table-wrapper::-webkit-scrollbar {
            height: 6px;
        }

        .credit-table-wrapper::-webkit-scrollbar-track {
            background: #f8fafc;
        }

        .credit-table-wrapper::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .credit-table-wrapper::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        #credit-approvals-table {
            min-width: 920px;
            width: 100% !important;
            font-size: 13px;
        }

        #credit-approvals-table tbody td {
            padding: 8px 12px !important;
            vertical-align: middle;
            color: #1e293b;
            border-color: #f1f5f9;
            position: relative;
        }

        #credit-approvals-table .dropdown-menu {
            z-index: 1050 !important;
            margin-top: 4px;
        }

        .dropdown-item {
            font-size: 0.82rem;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .dropdown-item.btn-action-approve:hover {
            background-color: #ecfdf5 !important;
            color: #059669 !important;
        }

        .dropdown-item.btn-action-reject:hover {
            background-color: #fffbeb !important;
            color: #d97706 !important;
        }

        .dropdown-item.btn-action-disable:hover {
            background-color: #fef2f2 !important;
            color: #dc2626 !important;
        }

        @media (max-width: 767.98px) {
            .credit-stat-card {
                flex: 1 1 calc(50% - 0.5rem) !important;
                min-width: 140px;
            }

            #credit-approvals-table thead th {
                padding: 8px 10px !important;
                font-size: 12px;
            }

            #credit-approvals-table tbody td {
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
        {{-- Header Banner with Metric Counters --}}
        <div class="row mb-3">
            <div class="col-12">
                <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                            style="width: 2.25rem; height: 2.25rem; background: rgba(9, 88, 163, 0.1); color: #0958a3;">
                            <i class="icon-credit-card font-size-16"></i>
                        </span>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark font-size-15">Credit Approvals</h6>
                            <span>Manage Purchase Order credit eligibility</span>
                        </div>
                    </div>

                    {{-- Metric Badges --}}
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <!-- Total Requests -->
                        <div class="credit-stat-card d-flex align-items-center gap-2 px-3 py-2 border bg-white"
                            style="min-width: 100px;">
                            <span class="credit-stat-icon" style="background: rgba(9, 88, 163, 0.12); color: #0958a3;">
                                <i class="icon-mdi-file-document-outline"></i>
                            </span>
                            <div>
                                <div style="color: #000000; font-size: .65rem; letter-spacing: .05em;">Total</div>
                                <div class="fw-bold font-size-14 text-dark mt-0.5" id="stat-total">
                                    {{ number_format($totalCount ?? 0) }}</div>
                            </div>
                        </div>

                        <!-- Pending Review -->
                        <div class="credit-stat-card d-flex align-items-center gap-2 px-3 py-2 border bg-white"
                            style="min-width: 100px;">
                            <span class="credit-stat-icon" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                                <i class="icon-mdi-clock-outline"></i>
                            </span>
                            <div>
                                <div style="color: #000000; font-size: .65rem; letter-spacing: .05em;">Pending</div>
                                <div class="fw-bold font-size-14 text-dark mt-0.5" id="stat-pending">
                                    {{ number_format($pendingCount ?? 0) }}</div>
                            </div>
                        </div>

                        <!-- Approved -->
                        <div class="credit-stat-card d-flex align-items-center gap-2 px-3 py-2 border bg-white"
                            style="min-width: 100px;">
                            <span class="credit-stat-icon" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                                <i class="icon-mdi-check-circle-outline"></i>
                            </span>
                            <div>
                                <div style="color: #000000; font-size: .65rem; letter-spacing: .05em;">Approved</div>
                                <div class="fw-bold font-size-14 text-dark mt-0.5" id="stat-approved">
                                    {{ number_format($approvedCount ?? 0) }}</div>
                            </div>
                        </div>

                        <!-- Rejected -->
                        <div class="credit-stat-card d-flex align-items-center gap-2 px-3 py-2 border bg-white"
                            style="min-width: 100px;">
                            <span class="credit-stat-icon" style="background: rgba(100, 116, 139, 0.12); color: #64748b;">
                                <i class="icon-mdi-logout"></i>
                            </span>
                            <div>
                                <div style="color: #000000; font-size: .65rem; letter-spacing: .05em;">Rejected</div>
                                <div class="fw-bold font-size-14 text-dark mt-0.5" id="stat-rejected">
                                    {{ number_format($rejectedCount ?? 0) }}</div>
                            </div>
                        </div>

                        <!-- Disabled -->
                        <div class="credit-stat-card d-flex align-items-center gap-2 px-3 py-2 border bg-white"
                            style="min-width: 100px;">
                            <span class="credit-stat-icon" style="background: rgba(239, 68, 68, 0.12); color: #ef4444;">
                                <i class="icon-mdi-close"></i>
                            </span>
                            <div>
                                <div style="color: #000000; font-size: .65rem; letter-spacing: .05em;">Disabled</div>
                                <div class="fw-bold font-size-14 text-dark mt-0.5" id="stat-revoked">
                                    {{ number_format($revokedCount ?? 0) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Credit Approvals Card -->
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
                                    <input type="text" class="form-control ps-5" id="credit-search"
                                        placeholder="Search approvals..."
                                        style="border-radius: 6px; border-color: #cbd5e1; height: 36px; font-size: 0.85rem;">
                                </div>
                            </div>

                            <!-- Status Filter -->
                            <div class="col-6 col-md-3 col-lg-3">
                                <select class="form-select" id="credit-status-filter"
                                    style="border-radius: 6px; border-color: #cbd5e1; height: 36px; font-size: 0.85rem;">
                                    <option value="all">All Records</option>
                                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending
                                        Requests</option>
                                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>
                                        Approved</option>
                                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                                        Rejected</option>
                                    <option value="revoked" {{ request('status') === 'revoked' ? 'selected' : '' }}>Disabled
                                        (Revoked)</option>
                                </select>
                            </div>

                            <!-- Date Range Picker -->
                            <div class="col-12 col-md-5 col-lg-4">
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
                            <div class="col-12 col-md-3 col-lg-2 d-flex align-items-center gap-2 ms-auto">
                                <button type="button"
                                    class="btn btn-primary d-flex align-items-center justify-content-center gap-1 flex-grow-1"
                                    id="filter-btn"
                                    style="background: #0958a3; border-color: #0958a3; height: 36px; border-radius: 6px; font-weight: 600; font-size: 0.85rem;">
                                    <i class="icon-mdi-filter-variant font-size-14"></i>
                                    <span>Filter</span>
                                </button>
                                <button type="button"
                                    class="btn btn-light border d-flex align-items-center justify-content-center gap-1 px-3"
                                    id="reset-filters" title="Reset Filters"
                                    style="background: #ffffff; color: #475569; height: 36px; border-radius: 6px; font-size: 0.85rem;">
                                    <i class="icon-mdi-refresh font-size-14"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Credit Approvals Table Container -->
                    <div class="credit-table-wrapper table-responsive">
                        <table id="credit-approvals-table" class="table table-hover align-middle mb-0 nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Company</th>
                                    <th>Contact &amp; Address</th>
                                    <th>Latest Order</th>
                                    <th>Credit Status</th>
                                    <th class="text-center" style="min-width: 110px;">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const CreditTable = {
            table: null,

            init() {
                this.initTable();
                this.bindEvents();
                this.setDatePicker();
            },

            initTable() {
                this.table = $('#credit-approvals-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('admin.credit-approvals.index') }}",
                        data: d => {
                            d.status = $('#credit-status-filter').val();
                            d.start_date = $('#start-date').val();
                            d.end_date = $('#end-date').val();
                            const customSearch = $('#credit-search').val();
                            if (customSearch) {
                                d.search = {
                                    value: customSearch
                                };
                            }
                        },
                        dataSrc: json => {
                            if (json.stats) {
                                $('#stat-total').text(Number(json.stats.total || 0).toLocaleString());
                                $('#stat-pending').text(Number(json.stats.pending || 0).toLocaleString());
                                $('#stat-approved').text(Number(json.stats.approved || 0).toLocaleString());
                                $('#stat-rejected').text(Number(json.stats.rejected || 0).toLocaleString());
                                $('#stat-revoked').text(Number(json.stats.revoked || 0).toLocaleString());
                            }
                            return json.data;
                        }
                    },
                    columns: [
                        /* 0: Customer */
                        {
                            data: 'name',
                            name: 'users.name',
                            render: (data, type, row) => {
                                return `<div>
                                <a href="${row.profile_url}" class="fw-bold text-dark text-decoration-none hover-primary">${data || '—'}</a>
                                <div class="small text-muted font-size-11">#${row.customerno || '—'}</div>
                            </div>`;
                            }
                        },
                        /* 1: Company */
                        {
                            data: 'company',
                            name: 'company_name',
                            render: (data, type, row) => {
                                let html = `<span class="fw-semibold text-dark">${data || '—'}</span>`;
                                if (row.title && row.title !== '—') {
                                    html +=
                                        `<div class="small text-muted font-size-11"><i class="icon-mdi-briefcase-outline me-1"></i>${row.title}</div>`;
                                }
                                if (row.role && row.role !== '—') {
                                    html +=
                                        `<div class="small text-primary font-size-11"><i class="icon-mdi-account-badge-outline me-1"></i>${row.role}</div>`;
                                }
                                return html;
                            }
                        },
                        /* 2: Contact & Address */
                        {
                            data: 'email',
                            name: 'email',
                            render: (data, type, row) => {
                                return `<div>
                                <div><i class="icon-mdi-email-outline text-muted me-1"></i><span style="color: #000000;">${data || '—'}</span></div>
                                <div class="small mt-0.5" style="color: #000000;"><i class="icon-mdi-phone-outline text-muted me-1"></i>${row.phone || '—'}</div>
                                <div class="text-muted small mt-1" style="max-width:260px; white-space:normal; font-size:11px; line-height:1.25;">${row.billing_address || '—'}</div>
                            </div>`;
                            }
                        },
                        /* 3: Latest Order */
                        {
                            data: 'latest_order_no',
                            orderable: false,
                            render: (data, type, row) => {
                                if (!data) return `<span class="text-muted">—</span>`;
                                return `<div>
                                <a href="${row.latest_order_url || '#'}" class="badge bg-light text-primary border text-decoration-none font-size-11">${data}</a>
                                <div class="small fw-bold text-dark mt-1">${row.latest_order_total || ''}</div>
                            </div>`;
                            }
                        },
                        /* 4: Credit Status */
                        {
                            data: 'status',
                            name: 'status',
                            render: (data, type, row) => {
                                if (data === 'approved') {
                                    return `<span class="badge badge-soft-success font-size-11 px-2 py-1"><i class="icon-mdi-check-circle-outline me-1"></i>Approved</span>`;
                                } else if (data === 'pending') {
                                    return `<span class="badge badge-soft-warning font-size-11 px-2 py-1"><i class="icon-mdi-clock-outline me-1"></i>Pending Review</span>`;
                                } else if (data === 'rejected') {
                                    return `<span class="badge badge-soft-secondary font-size-11 px-2 py-1"><i class="icon-mdi-close-circle-outline me-1"></i>Rejected</span>`;
                                } else if (data === 'revoked' || row.has_revoke_flag) {
                                    let revDate = row.credit_revoked_at ?
                                        `<br><span class="small text-muted font-size-11">Date: ${row.credit_revoked_at}</span>` :
                                        '';
                                    return `<span class="badge badge-soft-danger font-size-11 px-2 py-1"><i class="icon-mdi-cancel me-1"></i>Disabled</span>` +
                                        revDate;
                                }
                                return `<span class="badge bg-light text-muted border font-size-11 px-2 py-1">None</span>`;
                            }
                        },
                        /* 5: Actions */
                        {
                            data: null,
                            orderable: false,
                            searchable: false,
                            className: 'text-center',
                            render: (data, type, row) => {
                                const safeName = $('<div>').text(row.name || '').html();

                                return `<div class="dropdown text-center">
                                <button type="button" class="btn btn-sm btn-light border dropdown-toggle d-inline-flex align-items-center gap-1 font-size-12 px-2.5 py-1 shadow-none"
                                        data-bs-toggle="dropdown" data-bs-boundary="viewport" data-boundary="viewport" aria-expanded="false" style="border-color:#cbd5e1 !important; border-radius:6px; font-weight:500;">
                                    <span>Actions</span> <i class="icon-mdi-chevron-down font-size-12"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm py-1 border" style="min-width:145px; border-radius:8px; border-color:#e2e8f0; font-size:0.83rem;">
                                    <li>
                                        <a class="dropdown-item btn-action-approve text-success d-flex align-items-center py-1.5 px-3" href="javascript:void(0);"
                                           data-id="${row.id}" data-name="${safeName}" data-url="${row.action_url}">
                                            <i class="icon-mdi-check-circle-outline me-2"></i> Approve
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item text-primary d-flex align-items-center py-1.5 px-3" href="${row.profile_url}">
                                            <i class="icon-mdi-account-outline me-2"></i> View Customer
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item btn-action-reject text-warning d-flex align-items-center py-1.5 px-3" href="javascript:void(0);"
                                           data-id="${row.id}" data-name="${safeName}" data-url="${row.action_url}">
                                            <i class="icon-mdi-close-circle-outline me-2"></i> Reject
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider my-1 border-light"></li>
                                    <li>
                                        <a class="dropdown-item btn-action-disable text-danger d-flex align-items-center py-1.5 px-3" href="javascript:void(0);"
                                           data-id="${row.id}" data-name="${safeName}" data-url="${row.action_url}">
                                            <i class="icon-mdi-cancel me-2"></i> Disable
                                        </a>
                                    </li>
                                </ul>
                            </div>`;
                            }
                        }
                    ],
                    order: [
                        [4, 'asc']
                    ],
                    pageLength: {{ config('app.pagination_size', 10) }},
                    responsive: false,
                    language: {
                        lengthMenu: "Show _MENU_ approvals",
                        info: "Showing _START_ to _END_ of _TOTAL_ approvals",
                        infoEmpty: "Showing 0 approvals",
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

                let searchTimer;
                $('#credit-search').on('input keyup', () => {
                    clearTimeout(searchTimer);
                    searchTimer = setTimeout(() => {
                        this.table.draw();
                    }, 350);
                });

                $('#credit-status-filter').on('change', () => {
                    this.table.draw();
                });

                $('#reset-filters').on('click', () => {
                    $('#credit-status-filter').val('all');
                    $('#start-date').val('');
                    $('#end-date').val('');
                    $('#credit-search').val('');
                    this.table.search('').draw();
                });

                $('#start-date').on('change', e => {
                    $('#end-date').attr('min', e.target.value);
                });

                $('#end-date').on('change', e => {
                    $('#start-date').attr('max', e.target.value);
                });

                // Smart dropup toggle if row is near bottom
                $(document).on('show.bs.dropdown', '#credit-approvals-table .dropdown', function() {
                    const $dropdown = $(this);
                    const $tr = $dropdown.closest('tr');
                    const $tbody = $tr.closest('tbody');
                    const totalRows = $tbody.children('tr').length;
                    const rowIndex = $tr.index();

                    if (totalRows > 2 && rowIndex >= totalRows - 2) {
                        $dropdown.addClass('dropup');
                    } else {
                        $dropdown.removeClass('dropup');
                    }
                });

                // Handle Approve Action
                $(document).on('click', '.btn-action-approve', function(e) {
                    e.preventDefault();
                    const $btn = $(this);
                    const name = $btn.data('name');
                    const url = $btn.data('url');

                    Swal.fire({
                        title: 'Approve Credit Approval?',
                        html: `Grant Purchase Order credit approval to <strong>${name}</strong>?<br><small class="text-muted">A notification email will be sent to the customer and any previous credit restrictions will be cleared.</small>`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#10b981',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Yes, Approve Credit'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: url,
                                type: 'POST',
                                data: {
                                    action: 'approve',
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(res) {
                                    if (res.success) {
                                        toastr.success(res.message);
                                        CreditTable.table.draw(false);
                                    } else {
                                        toastr.error(res.message || 'Action failed.');
                                    }
                                },
                                error: function() {
                                    toastr.error('Failed to perform approval.');
                                }
                            });
                        }
                    });
                });

                // Handle Reject Action
                $(document).on('click', '.btn-action-reject', function(e) {
                    e.preventDefault();
                    const $btn = $(this);
                    const name = $btn.data('name');
                    const url = $btn.data('url');

                    Swal.fire({
                        title: 'Reject Credit Request?',
                        html: `Are you sure you want to reject credit approval for <strong>${name}</strong>?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#f59e0b',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Yes, Reject'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: url,
                                type: 'POST',
                                data: {
                                    action: 'reject',
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(res) {
                                    if (res.success) {
                                        toastr.warning(res.message);
                                        CreditTable.table.draw(false);
                                    } else {
                                        toastr.error(res.message || 'Action failed.');
                                    }
                                },
                                error: function() {
                                    toastr.error('Failed to reject credit request.');
                                }
                            });
                        }
                    });
                });

                // Handle Disable Action
                $(document).on('click', '.btn-action-disable', function(e) {
                    e.preventDefault();
                    const $btn = $(this);
                    const name = $btn.data('name');
                    const url = $btn.data('url');

                    Swal.fire({
                        title: 'Disable Credit for Customer?',
                        html: `Are you sure you want to disable credit for <strong>${name}</strong>?<br><br><small class="text-danger fw-semibold">This user will no longer see the credit request button at checkout.</small>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Yes, Disable Credit'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: url,
                                type: 'POST',
                                data: {
                                    action: 'disable',
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(res) {
                                    if (res.success) {
                                        toastr.warning(res.message);
                                        CreditTable.table.draw(false);
                                    } else {
                                        toastr.error(res.message || 'Action failed.');
                                    }
                                },
                                error: function() {
                                    toastr.error('Failed to disable credit.');
                                }
                            });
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

        $(() => {
            CreditTable.init();
        });
    </script>
@endpush
