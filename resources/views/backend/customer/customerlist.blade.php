@extends('admin.adminmaster')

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
        height: 32px;
        cursor: pointer;
    }
    .dataTables_info {
        font-size: 0.82rem;
        color: #64748b;
        padding-top: 0 !important;
    }
</style>
@endpush

@section('admincontent')
<div class="container-fluid">

    {{-- ═══ Unified Customer List Card ═══════════════════════════════════ --}}
    <div class="row">
        <div class="col-12">
            <div class="card border shadow-sm overflow-hidden" style="border-radius:.75rem; background: #ffffff;">
                {{-- Clean White Banner --}}
                <div class="position-relative border-bottom" style="padding:1.25rem 1.5rem;">
                    
                    {{-- Compact layout --}}
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        
                        {{-- Left: Breadcrumb, Title & Add Button --}}
                        <div class="d-flex flex-column gap-1">
                            
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h4 class="mb-0 fw-bold" style="font-size:1.35rem; letter-spacing:-.01em; color: #0f172a;">
                                    Customers
                                </h4>
                                @can('admin.customers.create')
                                <a href="{{ route('addcustomer') }}"
                                   class="btn btn-sm btn-primary d-flex align-items-center gap-1 ms-2"
                                   style="border-radius:.35rem; padding:.25rem .75rem; font-size:.78rem; background: #0958a3; border-color: #0958a3;">
                                    <i class="icon-mdi-account-plus-outline font-size-13"></i>
                                    <span>Add Customer</span>
                                </a>
                                @endcan
                            </div>
                        </div>

                        {{-- Right: Stats Widget (Compact Modern Cards) --}}
                        <div class="d-flex flex-wrap align-items-center gap-2 ms-md-auto">
                            <!-- Total Customers -->
                            <div class="d-flex align-items-center gap-2 px-3 py-1.5" 
                                 style="border-radius: 8px; min-width:100px;">
                                <span class="d-inline-flex align-items-center justify-content-center rounded" 
                                      style="width: 1.8rem; height: 1.8rem; background: rgba(9, 88, 163, 0.1); color: #0958a3;">
                                    <i class="icon-mdi-account-group font-size-14"></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.65rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Total</div>
                                    <div class="fw-bold font-size-13 mt-0.5" id="stat-total" style="color: #0f172a; line-height:1.2;">—</div>
                                </div>
                            </div>
                            
                            <!-- Active Customers -->
                            <div class="d-flex align-items-center gap-2 px-3 py-1.5" 
                                 style="border-radius: 8px; min-width:100px;">
                                <span class="d-inline-flex align-items-center justify-content-center rounded" 
                                      style="width: 1.8rem; height: 1.8rem; background: rgba(16, 185, 129, 0.1); color: #10b981;">
                                    <i class="icon-mdi-account-check font-size-14"></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.65rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Active</div>
                                    <div class="fw-bold font-size-13 mt-0.5" id="stat-active" style="color: #0f172a; line-height:1.2;">—</div>
                                </div>
                            </div>

                            <!-- Pending Customers -->
                            <div class="d-flex align-items-center gap-2 px-3 py-1.5" 
                                 style="border-radius: 8px; min-width:100px;">
                                <span class="d-inline-flex align-items-center justify-content-center rounded" 
                                      style="width: 1.8rem; height: 1.8rem; background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                                    <i class="icon-mdi-clock-outline font-size-14"></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.65rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Pending</div>
                                    <div class="fw-bold font-size-13 mt-0.5" id="stat-pending" style="color: #0f172a; line-height:1.2;">—</div>
                                </div>
                            </div>

                            <!-- Inactive Customers -->
                            <div class="d-flex align-items-center gap-2 px-3 py-1.5" 
                                 style="border-radius: 8px; min-width:100px;">
                                <span class="d-inline-flex align-items-center justify-content-center rounded" 
                                      style="width: 1.8rem; height: 1.8rem; background: rgba(239, 68, 68, 0.1); color: #ef4444;">
                                    <i class="icon-mdi-account-off font-size-14"></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.65rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Inactive</div>
                                    <div class="fw-bold font-size-13 mt-0.5" id="stat-inactive" style="color: #0f172a; line-height:1.2;">—</div>
                                </div>
                            </div>
                        </div>

                    </div>
                    
                </div>

                {{-- Filters --}}
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-3 px-3" style="background: #ffffff;">
                    <!-- Search Box -->
                    <div class="position-relative flex-grow-1" style="max-width: 320px;">
                        <span class="position-absolute top-50 start-0 translate-middle-y ps-3 text-muted">
                            <i class="icon-mdi-magnify font-size-16"></i>
                        </span>
                        <input type="text" class="form-control ps-5" id="cust-search" placeholder="Search name, email, phone…" style="border-radius: 6px; border-color: #cbd5e1; height: 36px; font-size: 0.85rem;">
                    </div>
                    
                    <!-- Filter Actions -->
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <!-- Status Select -->
                        <div class="d-flex align-items-center gap-2">
                            <select class="form-select" id="status-filter" style="border-radius: 6px; border-color: #cbd5e1; height: 36px; width: 140px; font-size: 0.85rem;">
                                <option value="all">All Statuses</option>
                                <option value="2">Pending</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <!-- Date Range -->
                        <div class="d-flex align-items-center gap-2 ms-lg-2">
                            <div class="input-group" style="width: auto;">
                                <span class="input-group-text bg-white border-end-0" style="border-color: #cbd5e1;"><i class="icon-mdi-calendar-range"></i></span>
                                <input type="text" class="form-control border-start-0 border-end-0" id="start-date" placeholder="Start" style="border-color: #cbd5e1; width: 85px; text-align: center; height: 36px; font-size: 0.85rem;" readonly>
                                <span class="input-group-text bg-white border-start-0 border-end-0 text-muted" style="border-color: #cbd5e1;">–</span>
                                <input type="text" class="form-control border-start-0" id="end-date" placeholder="End" style="border-color: #cbd5e1; width: 85px; text-align: center; height: 36px; font-size: 0.85rem;" readonly>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <button type="button" class="btn btn-sm btn-primary d-flex align-items-center gap-1 ms-lg-2 px-3" id="filter-btn" style="background: #0958a3; border-color: #0958a3; height: 36px; border-radius: 6px; font-weight: 600;">
                            <i class="icon-mdi-filter-variant font-size-14"></i>
                            <span>Apply</span>
                        </button>
                        <button type="button" class="btn btn-sm btn-light border d-flex align-items-center gap-1 px-3" id="reset-filters" style="background: #ffffff; color: #475569; height: 36px; border-radius: 6px; font-weight: 500;">
                            Reset
                        </button>
                    </div>
                </div>

                {{-- Table --}}
                <div class="p-3">
                    <div class="table-responsive border rounded-3">
                        <table id="user-datatable" class="table align-middle mb-0 dt-responsive nowrap w-100">
                            <thead class="table-light">
                                <tr>
                                    <th>Customer Name</th>
                                    <th>Customer Code</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Credit Approve?</th>
                                    <th>Last Order</th>
                                    <th>Order Date</th>
                                    <th>Last Login</th>
                                    <th class="text-end">Actions</th>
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
const CustomerList = {
    table: null,
    stats: { total: 0, active: 0, pending: 0, inactive: 0 },

    /* ── helpers ── */
    esc(s) {
        if (s == null || s === '') return '';
        return String(s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;')
            .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    },

    initials(name) {
        if (!name) return '?';
        const parts = name.trim().split(/\s+/);
        return parts.length >= 2
            ? (parts[0][0] + parts[parts.length - 1][0]).toUpperCase()
            : name.substring(0, 2).toUpperCase();
    },

    avatarColor(name) {
        const palette = [
            '#4f46e5','#0891b2','#059669','#d97706',
            '#dc2626','#7c3aed','#db2777','#0284c7'
        ];
        let h = 0;
        for (let i = 0; i < (name || '').length; i++) h = name.charCodeAt(i) + ((h << 5) - h);
        return palette[Math.abs(h) % palette.length];
    },

    statusBadge(status) {
        const map = {
            '2': ['badge-soft-warning', 'Pending'],
            '1': ['badge-soft-success', 'Active'],
            '0': ['badge-soft-danger',  'Inactive'],
        };
        const [cls, lbl] = map[status] ?? ['badge-soft-secondary', 'Unknown'];
        return `<span class="badge ${cls}">${lbl}</span>`;
    },

    /* ── init ── */
    init() {
        this.initTable();
        this.bindEvents();
        this.setDatePicker();
        this.loadStats();
    },

    loadStats() {
        $.getJSON("{{ route('allcustomers') }}", { draw: 1, start: 0, length: 0, status: 'all' }, data => {
            $('#stat-total').text(data.recordsTotal ?? '—');
        });
        $.getJSON("{{ route('allcustomers') }}", { draw: 1, start: 0, length: 0, status: '1' }, data => {
            $('#stat-active').text(data.recordsFiltered ?? '—');
        });
        $.getJSON("{{ route('allcustomers') }}", { draw: 1, start: 0, length: 0, status: '2' }, data => {
            $('#stat-pending').text(data.recordsFiltered ?? '—');
        });
        $.getJSON("{{ route('allcustomers') }}", { draw: 1, start: 0, length: 0, status: '0' }, data => {
            $('#stat-inactive').text(data.recordsFiltered ?? '—');
        });
    },

    initTable() {
        const self = this;
        this.table = $('#user-datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('allcustomers') }}",
                data: d => {
                    d.status     = $('#status-filter').val();
                    d.start_date = $('#start-date').val();
                    d.end_date   = $('#end-date').val();
                    d.search     = { value: $('#cust-search').val() };
                }
            },
            columns: [
                /* 0 — Customer Name */
                {
                    data: 'name', name: 'name',
                    render(d, type, row) {
                        const name = row.name || '';
                        return `<div class="fw-semibold py-1">${self.esc(name)}</div>`;
                    }
                },
                /* 1 — Customer Code */
                {
                    data: 'customerno', name: 'customerno',
                    render(d, type, row) {
                        const code = row.customer_number || row.customerno || '';
                        if (!code) return '<span class="text-muted">—</span>';
                        return `<span class="badge bg-light border font-size-12 fw-semibold px-2 py-1"
                            style="letter-spacing:.03em;">${self.esc(code)}</span>`;
                    }
                },
                /* 2 — Phone */
                {
                    data: 'phone', name: 'phoneno',
                    render(d, type, row) {
                        if (!row.phone) return '<span class="text-muted">—</span>';
                        return `<a href="tel:${self.esc(row.phone)}" class="d-flex align-items-center gap-1 text-body text-decoration-none">
                            <i class="icon-mdi-phone-outline text-primary"></i>
                            <span>${self.esc(row.phone)}</span>
                        </a>`;
                    }
                },
                /* 3 — Email */
                {
                    data: 'email', name: 'email',
                    render(d, type, row) {
                        if (!row.email) return '<span class="text-muted">—</span>';
                        return `<a href="mailto:${self.esc(row.email)}" class="d-flex align-items-center gap-1 text-body text-decoration-none">
                            <i class="icon-mdi-email-outline text-primary"></i>
                            <span class="text-truncate d-inline-block" style="max-width:14rem;">${self.esc(row.email)}</span>
                        </a>`;
                    }
                },
                /* 4 — Status toggle */
                {
                    data: 'status', name: 'status',
                    render(d, type, row) {
                        const isActive  = parseInt(row.status) === 1;
                        const isPending = parseInt(row.status) === 2;

                        if (isPending) {
                            return `<span class="badge badge-soft-warning">Pending</span>`;
                        }

                        const checked = isActive ? 'checked' : '';
                        return `<div class="form-check form-switch mb-0">
                            <input class="form-check-input status-toggle" type="checkbox" role="switch"
                                id="toggle-${row.id}"
                                data-id="${row.id}"
                                data-url="${row.toggle_status_url}"
                                data-current="${row.status}"
                                ${checked}
                                style="width:2.2em;height:1.15em;cursor:pointer;">
                        </div>`;
                    }
                },
                /* 5 — Credit Approved toggle */
                {
                    data: 'is_credit_approve', name: 'is_credit_approve',
                    render(d, type, row) {
                        const approved = row.is_credit_approve;
                        const checked  = approved ? 'checked' : '';
                        return `<div class="d-flex align-items-center gap-2">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input credit-toggle" type="checkbox" role="switch"
                                    id="credit-${row.id}"
                                    data-id="${row.id}"
                                    data-url="${row.toggle_credit_url}"
                                    ${checked}
                                    style="width:2.2em;height:1.15em;cursor:pointer;">
                            </div>
                            <span class="badge ${approved ? 'badge-soft-success' : 'badge-soft-warning'} credit-badge-${row.id}">
                                ${approved ? 'Approved' : 'Pending'}
                            </span>
                        </div>`;
                    }
                },
                /* 6 — Last Order (amount) */
                {
                    data: 'last_order_amount', name: 'last_order_amount',
                    render(d, type, row) {
                        if (!row.last_order_amount && !row.last_ordered_at) {
                            return `<span class="text-muted d-flex align-items-center gap-1">No&nbsp;orders</span>`;
                        }
                        return `<div class="fw-semibold text-success">${self.esc(row.last_order_amount || '—')}</div>`;
                    }
                },
                /* 7 — Order Date */
                {
                    data: 'last_ordered_at', name: 'last_ordered_at',
                    render(d, type, row) {
                        if (!row.last_ordered_at) return '<span class="text-muted">—</span>';
                        return `<span class="text-nowrap"><i class="icon-mdi-calendar-clock text-muted font-size-14 me-1"></i>${self.esc(row.last_ordered_at)}</span>`;
                    }
                },
                /* 8 — Last Login */
                {
                    data: 'last_login', name: 'last_login',
                    render(d, type, row) {
                        if (!row.last_login) return '<span class="text-muted">Never</span>';
                        return `<span class="text-nowrap"><i class="icon-mdi-login text-muted font-size-14 me-1"></i>${self.esc(row.last_login)}</span>`;
                    }
                },
                /* 9 — Actions */
                {
                    data: null, orderable: false, searchable: false, className: 'text-end',
                    render(d, type, row) {
                        let html = '<div class="d-flex gap-1 justify-content-end flex-nowrap align-items-center">';
                        if (row.can_login_as && row.login_as_url) {
                            html += `<a href="${row.login_as_url}" target="_blank" class="btn btn-sm btn-primary" title="Login as ${self.esc(row.name || row.email)}" >
                                <span>Login&nbsp;as&nbsp;User</span>
                            </a>`;
                        }
                        html += `<a href="${row.view_profile_url}" class="btn btn-sm btn-primary" title="View Profile" >View</a>`;
                        if (row.can_edit) {
                            html += `<a href="${row.edit_url}" class="btn btn-sm btn-outline-secondary" title="Edit" style="font-size: 0.78rem; padding: 0.25rem 0.65rem;">Edit</a>`;
                        }
                        html += '</div>';
                        return html;
                    }
                },
            ],
            order: [],
            lengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],
            pageLength: 10,
            responsive: true,
            language: {
                lengthMenu: "Show _MENU_ records",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                paginate: {
                    previous: "<i class='icon-chevron-left'>",
                    next: "<i class='icon-chevron-right'>"
                },
                processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading…</span></div>',
            },
            drawCallback() {
                $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
            },
            dom: "<'row'<'col-sm-12'tr>>" +
                 "<'row align-items-center px-3 py-3 '<'col-sm-12 col-md-6 d-flex flex-wrap align-items-center gap-3'l i><'col-sm-12 col-md-6 d-flex justify-content-md-end'p>>"
        });
    },

    bindEvents() {
        $('#filter-btn').on('click', () => this.table.draw());

        let searchTimeout;
        $('#cust-search').on('input keyup', () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => this.table.draw(), 300);
        });

        $('#status-filter').on('change', () => this.table.draw());

        $('#start-date, #end-date').on('change changeDate', () => this.table.draw());

        $('#reset-filters').on('click', () => {
            $('#status-filter').val('all');
            $('#start-date').val('');
            $('#end-date').val('');
            $('#cust-search').val('');
            if ($.fn.datepicker) {
                $('#start-date, #end-date').datepicker('update', '');
            }
            // Reset DataTable order to default (latest by ID), clear search, reset to page 1
            this.table.order([]).search('').page('first').draw();
        });

        /* ── Status toggle ── */
        $(document).on('change', '.status-toggle', function () {
            const $el      = $(this);
            const id       = $el.data('id');
            const url      = $el.data('url');
            const newState = $el.is(':checked') ? 1 : 0;
            const newLabel = newState === 1 ? 'Active' : 'Inactive';

            // Revert immediately; we restore on success
            $el.prop('checked', !$el.prop('checked'));

            Swal.fire({
                title: 'Change Status?',
                html: `Set this customer to <strong>${newLabel}</strong>?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: newState === 1 ? '#34c38f' : '#f46a6a',
                cancelButtonColor:  '#74788d',
                confirmButtonText:  `Yes, mark ${newLabel}`,
                cancelButtonText:   'Cancel',
                reverseButtons: true,
            }).then(result => {
                if (!result.isConfirmed) return;

                $.ajax({
                    url,
                    type: 'POST',
                    data: {
                        _method: 'PATCH',
                        _token: '{{ csrf_token() }}',
                        status: newState,
                    },
                    success(res) {
                        if (res.success) {
                            // apply new state
                            $el.prop('checked', newState === 1);
                            $el.data('current', newState);

                            const isActive  = newState === 1;
                            const badgeCls  = isActive ? 'badge-soft-success' : 'badge-soft-danger';
                            const badgeTxt  = isActive ? 'Active' : 'Inactive';
                            $el.closest('.form-check').find('label')
                                .html(`<span class="badge ${badgeCls}">${badgeTxt}</span>`);

                            Swal.fire({
                                toast: true, position: 'top-end', icon: 'success',
                                title: res.message, showConfirmButton: false, timer: 3000,
                                timerProgressBar: true,
                            });

                            CustomerList.loadStats();
                        } else {
                            Swal.fire({ toast: true, position: 'top-end', icon: 'error',
                                title: res.message || 'Something went wrong', showConfirmButton: false, timer: 3500 });
                        }
                    },
                    error() {
                        Swal.fire({ toast: true, position: 'top-end', icon: 'error',
                            title: 'Server error. Please try again.', showConfirmButton: false, timer: 3500 });
                    }
                });
            });
        });

        /* ── Credit Approval toggle ── */
        $(document).on('change', '.credit-toggle', function () {
            const $el      = $(this);
            const id       = $el.data('id');
            const url      = $el.data('url');
            const newVal   = $el.is(':checked') ? 1 : 0;
            const newLabel = newVal === 1 ? 'Approved' : 'Pending';

            // Revert immediately; restore on success
            $el.prop('checked', !$el.prop('checked'));

            Swal.fire({
                title: 'Change Credit Approval?',
                html: `Set credit approval to <strong>${newLabel}</strong> for this customer?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: newVal === 1 ? '#34c38f' : '#f46a6a',
                cancelButtonColor:  '#74788d',
                confirmButtonText:  `Yes, mark ${newLabel}`,
                cancelButtonText:   'Cancel',
                reverseButtons: true,
            }).then(result => {
                if (!result.isConfirmed) return;

                $.ajax({
                    url,
                    type: 'POST',
                    data: {
                        _method:           'PATCH',
                        _token:            '{{ csrf_token() }}',
                        is_credit_approve: newVal,
                    },
                    success(res) {
                        if (res.success) {
                            $el.prop('checked', res.is_credit_approve);
                            const approved = res.is_credit_approve;
                            $(`.credit-badge-${id}`)
                                .removeClass('badge-soft-success badge-soft-warning')
                                .addClass(approved ? 'badge-soft-success' : 'badge-soft-warning')
                                .text(approved ? 'Approved' : 'Pending');
                            Swal.fire({
                                toast: true, position: 'top-end', icon: 'success',
                                title: res.message, showConfirmButton: false, timer: 3000,
                                timerProgressBar: true,
                            });
                        } else {
                            Swal.fire({ toast: true, position: 'top-end', icon: 'error',
                                title: res.message || 'Something went wrong', showConfirmButton: false, timer: 3500 });
                        }
                    },
                    error() {
                        Swal.fire({ toast: true, position: 'top-end', icon: 'error',
                            title: 'Server error. Please try again.', showConfirmButton: false, timer: 3500 });
                    }
                });
            });
        });
    },

    setDatePicker() {
        $('#start-date').datepicker({
            format: 'yyyy-mm-dd', autoclose: true, endDate: '0d'
        }).on('changeDate', function () {
            CustomerList.table.draw();
        });
        $('#end-date').datepicker({
            format: 'yyyy-mm-dd', autoclose: true, endDate: '0d'
        }).on('changeDate', function () {
            $('#start-date').datepicker('setEndDate', $(this).val());
            CustomerList.table.draw();
        });
    }
};

$(() => CustomerList.init());
</script>
@endpush
