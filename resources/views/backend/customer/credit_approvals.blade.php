@extends('admin.adminmaster')

@section('title', 'Credit Approvals | Cancard Admin')

@push('styles')
<style>
    .dataTables_length label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.82rem;
        color: #64748b;
        margin-bottom: 0;
        font-weight: 500;
    }
    .dataTables_length select {
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        padding: 4px 8px;
        font-size: 0.82rem;
        color: #0f172a;
        background-color: #fff;
    }
    .dataTables_filter {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        margin-bottom: 0;
    }
    .dataTables_filter label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.82rem;
        color: #64748b;
        margin-bottom: 0;
        font-weight: 500;
    }
    .dataTables_filter input {
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        padding: 4px 10px;
        font-size: 0.82rem;
        color: #0f172a;
        background-color: #fff;
        outline: none;
        height: 32px;
        margin-left: 4px;
        transition: border-color 0.15s ease-in-out;
    }
    .dataTables_filter input:focus {
        border-color: #0958a3;
        box-shadow: 0 0 0 2px rgba(9, 88, 163, 0.15);
    }
    .dataTables_info {
        font-size: 0.8rem;
        color: #64748b;
        padding-top: 8px !important;
    }
    .dataTables_paginate {
        padding-top: 8px !important;
    }
    .dataTables_paginate .pagination {
        gap: 4px;
        margin-bottom: 0;
    }
    .dataTables_paginate .page-link {
        border-radius: 6px !important;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 0.8rem;
        padding: 4px 10px;
        background: #fff;
        transition: all 0.15s ease;
    }
    .dataTables_paginate .page-item.active .page-link {
        background-color: #0958a3;
        border-color: #0958a3;
        color: #fff;
        font-weight: 600;
    }
    .dataTables_paginate .page-link:hover {
        background-color: #f1f5f9;
        border-color: #cbd5e1;
        color: #0f172a;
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
    .badge-red-flag {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #f87171;
        font-weight: 700;
        letter-spacing: 0.3px;
    }
    .table-responsive {
        min-height: 280px;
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
</style>
@endpush

@section('admincontent')
<div class="container-fluid">

        <!-- Header & Filter Card -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px; background: #ffffff;">
            <div class="card-body p-3 px-4">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div>
                        <h4 class="mb-1 fw-bold text-dark font-size-18 d-flex align-items-center">
                            <i class="icon-mdi-credit-card-check-outline text-primary"></i>
                            Credit Approvals
                        </h4>
                        <p class="text-muted mb-0">Manage customer Purchase Order credit eligibility, pending requests, and revocation records.</p>
                    </div>

                    <!-- Status Filter Dropdown in place of counts -->
                    <div class="d-flex align-items-center gap-2">
                        <label class="mb-0 text-muted fw-semibold text-nowrap" for="credit-status-filter">Filter:</label>
                        <select class="form-select" id="credit-status-filter" style="border-radius:6px; border-color:#cbd5e1; height:38px; font-size:0.85rem; min-width:190px;">
                            <option value="all">All Records</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Requests</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="revoked" {{ request('status') === 'revoked' ? 'selected' : '' }}>Disabled (Revoked)</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- DataTable Card -->
        <div class="card shadow-sm border-0" style="border-radius: 12px; background: #ffffff;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="credit-approvals-table" class="table align-middle table-nowrap dt-responsive mb-0 w-100" style="font-size:0.85rem;">
                        <thead class="table-light text-muted text-uppercase" style="font-size:0.75rem; letter-spacing:0.5px;">
                            <tr>
                                <th>Customer</th>
                                <th>Company</th>
                                <th>Contact &amp; Address</th>
                                <th>Latest Order</th>
                                <th>Credit Status</th>
                                <th class="text-end" style="min-width:130px;">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
<script>
$(function () {
    'use strict';

    const table = $('#credit-approvals-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.credit-approvals.index') }}",
            data: function (d) {
                d.status = $('#credit-status-filter').val();
            }
        },
        columns: [
            /* 0: Customer */
            {
                data: 'name',
                name: 'users.name',
                render: function (data, type, row) {
                    return `<div>
                        <a href="${row.profile_url}" class="fw-bold text-dark text-decoration-none hover-primary">${data}</a>
                        <div class="small text-muted font-size-11">#${row.customerno}</div>
                    </div>`;
                }
            },
            /* 1: Company */
            {
                data: 'company',
                name: 'company_name',
                render: function (data, type, row) {
                    let html = `<span class="fw-semibold text-secondary">${data || '—'}</span>`;
                    if (row.title && row.title !== '—') {
                        html += `<div class="small text-muted font-size-11"><i class="mdi mdi-briefcase-outline me-1"></i>${row.title}</div>`;
                    }
                    if (row.role && row.role !== '—') {
                        html += `<div class="small text-primary font-size-11"><i class="mdi mdi-account-badge-outline me-1"></i>${row.role}</div>`;
                    }
                    return html;
                }
            },
            /* 2: Contact & Address */
            {
                data: 'email',
                name: 'email',
                render: function (data, type, row) {
                    return `<div>
                        <div><i class="icon-mdi-email-outline text-muted me-1"></i>${data}</div>
                        <div class="text-muted small"><i class="icon-mdi-phone-outline text-muted me-1"></i>${row.phone}</div>
                        <div class="text-muted small mt-1" style="max-width:260px; white-space:normal; font-size:11px; line-height:1.25;">${row.billing_address}</div>
                    </div>`;
                }
            },
            /* 3: Latest Order */
            {
                data: 'latest_order_no',
                orderable: false,
                render: function (data, type, row) {
                    if (!data) return `<span class="text-muted">—</span>`;
                    return `<div>
                        <a href="${row.latest_order_url}" class="badge bg-light text-primary border text-decoration-none">${data}</a>
                        <div class="small fw-semibold text-dark mt-1">${row.latest_order_total || ''}</div>
                    </div>`;
                }
            },
            /* 4: Credit Status */
            {
                data: 'status',
                name: 'status',
                render: function (data, type, row) {
                    if (data === 'approved') {
                        return `<span class="badge badge-soft-success px-2 py-1"><i class="mdi mdi-check-circle me-1"></i>Approved</span>`;
                    } else if (data === 'pending') {
                        return `<span class="badge badge-soft-warning px-2 py-1"><i class="mdi mdi-clock-outline me-1"></i>Pending Review</span>`;
                    } else if (data === 'rejected') {
                        return `<span class="badge badge-soft-secondary px-2 py-1"><i class="mdi mdi-close-circle me-1"></i>Rejected</span>`;
                    } else if (data === 'revoked' || row.has_revoke_flag) {
                        return `<span class="badge badge-soft-danger px-2 py-1"><i class="mdi mdi-cancel me-1"></i>Disabled</span>` + (row.credit_revoked_at ? `<br><span class="small text-muted font-size-11">Date: ${row.credit_revoked_at}</span>` : '');
                    }
                    return `<span class="badge bg-light text-muted border px-2 py-1">None</span>`;
                }
            },
            /* 5: Actions */
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-end',
                render: function (data, type, row) {
                    const safeName = $('<div>').text(row.name || '').html();

                    return `<div class="dropdown d-inline-block">
                        <button type="button" class="btn btn-sm btn-light border dropdown-toggle d-inline-flex align-items-center gap-1 font-size-12 px-2 py-1 shadow-none"
                                data-bs-toggle="dropdown" data-toggle="dropdown" aria-expanded="false" style="border-color:#cbd5e1 !important; border-radius:6px; font-weight:500;">
                            <span>Actions</span> <i class="mdi mdi-chevron-down font-size-13"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm py-1 border shadow-sm" style="min-width:145px; border-radius:8px; border-color:#e2e8f0; font-size:0.83rem;">
                            <li>
                                <a class="dropdown-item btn-action-approve text-success d-flex align-items-center" href="javascript:void(0);"
                                   data-id="${row.id}" data-name="${safeName}" data-url="${row.action_url}">
                                    Approve
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item text-primary d-flex align-items-center" href="${row.profile_url}">
                                    View Customer
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item btn-action-reject text-warning d-flex align-items-center" href="javascript:void(0);"
                                   data-id="${row.id}" data-name="${safeName}" data-url="${row.action_url}">
                                    Reject
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1 border-light"></li>
                            <li>
                                <a class="dropdown-item btn-action-disable text-danger d-flex align-items-center" href="javascript:void(0);"
                                   data-id="${row.id}" data-name="${safeName}" data-url="${row.action_url}">
                                    Disable
                                </a>
                            </li>
                        </ul>
                    </div>`;
                }
            }
        ],
        order: [[4, 'asc']],
        dom: "<'row p-3 align-items-center'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row p-3 align-items-center border-top'<'col-sm-12 col-md-6'i><'col-sm-12 col-md-6'p>>",
        language: {
            search: "Search:",
            searchPlaceholder: "Search records...",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ credit records",
            infoEmpty: "No credit records found",
            emptyTable: "No credit approval records found matching criteria",
            paginate: {
                previous: "<i class='icon-chevron-left'>",
                next: "<i class='icon-chevron-right'>"
            },
            processing: '<div class="spinner-border spinner-border-sm text-primary" role="status"><span class="visually-hidden">Loading…</span></div>'
        }
    });

    // Filter dropdown change
    $('#credit-status-filter').on('change', function () {
        table.draw();
    });

    // Handle Approve Action
    $(document).on('click', '.btn-action-approve', function (e) {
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
                    success: function (res) {
                        if (res.success) {
                            toastr.success(res.message);
                            table.draw(false);
                        } else {
                            toastr.error(res.message || 'Action failed.');
                        }
                    },
                    error: function () {
                        toastr.error('Failed to perform approval.');
                    }
                });
            }
        });
    });

    // Handle Reject Action
    $(document).on('click', '.btn-action-reject', function (e) {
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
                    success: function (res) {
                        if (res.success) {
                            toastr.warning(res.message);
                            table.draw(false);
                        } else {
                            toastr.error(res.message || 'Action failed.');
                        }
                    },
                    error: function () {
                        toastr.error('Failed to reject credit request.');
                    }
                });
            }
        });
    });

    // Handle Disable Action (user will no longer see credit request button)
    $(document).on('click', '.btn-action-disable', function (e) {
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
                    success: function (res) {
                        if (res.success) {
                            toastr.warning(res.message);
                            table.draw(false);
                        } else {
                            toastr.error(res.message || 'Action failed.');
                        }
                    },
                    error: function () {
                        toastr.error('Failed to disable credit.');
                    }
                });
            }
        });
    });

});
</script>
@endpush
