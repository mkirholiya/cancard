@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">

    {{-- ─── Page Header ──────────────────────────────────────────────── --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h4 class="mb-1 font-size-18">Customers</h4>
                    <p class="text-muted mb-0">Manage and monitor all customer accounts.</p>
                </div>
                <div class="page-title-right d-flex flex-wrap gap-2">
                    @can('admin.customers.create')
                        <a href="{{ route('addcustomer') }}" class="btn btn-primary">
                            <i class="mdi mdi-account-plus-outline me-1"></i> Add Customer
                        </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    {{-- ─── Stats Chips ────────────────────────────────────────────────── --}}
    <div class="row g-3 mb-3" id="customer-stats-row">
        <div class="col-6 col-sm-3">
            <div class="card shadow-sm border mb-0">
                <div class="card-body py-3 px-3 d-flex align-items-center gap-3">
                    <span class="rounded d-inline-flex align-items-center justify-content-center flex-shrink-0"
                          style="width:2.6rem;height:2.6rem;background:rgba(80,86,232,.12);color:#5056e8;">
                        <i class="mdi mdi-account-group font-size-18"></i>
                    </span>
                    <div>
                        <div class="fw-bold font-size-16" id="stat-total">—</div>
                        <div class="text-muted font-size-12">Total</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-3">
            <div class="card shadow-sm border mb-0">
                <div class="card-body py-3 px-3 d-flex align-items-center gap-3">
                    <span class="rounded d-inline-flex align-items-center justify-content-center flex-shrink-0"
                          style="width:2.6rem;height:2.6rem;background:rgba(52,195,143,.15);color:#34c38f;">
                        <i class="mdi mdi-account-check font-size-18"></i>
                    </span>
                    <div>
                        <div class="fw-bold font-size-16" id="stat-active">—</div>
                        <div class="text-muted font-size-12">Active</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-3">
            <div class="card shadow-sm border mb-0">
                <div class="card-body py-3 px-3 d-flex align-items-center gap-3">
                    <span class="rounded d-inline-flex align-items-center justify-content-center flex-shrink-0"
                          style="width:2.6rem;height:2.6rem;background:rgba(241,180,76,.15);color:#f1b44c;">
                        <i class="mdi mdi-clock-outline font-size-18"></i>
                    </span>
                    <div>
                        <div class="fw-bold font-size-16" id="stat-pending">—</div>
                        <div class="text-muted font-size-12">Pending</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-3">
            <div class="card shadow-sm border mb-0">
                <div class="card-body py-3 px-3 d-flex align-items-center gap-3">
                    <span class="rounded d-inline-flex align-items-center justify-content-center flex-shrink-0"
                          style="width:2.6rem;height:2.6rem;background:rgba(244,106,106,.15);color:#f46a6a;">
                        <i class="mdi mdi-account-off font-size-18"></i>
                    </span>
                    <div>
                        <div class="fw-bold font-size-16" id="stat-inactive">—</div>
                        <div class="text-muted font-size-12">Inactive</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ─── Filter + Table Card ──────────────────────────────────────────── --}}
    <div class="row">
        <div class="col-12">
            <div class="card border shadow-sm">
                <div class="card-body p-0">

                    {{-- Filters --}}
                    <div class="px-3 py-2 border-bottom bg-light">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <select class="form-select form-select-sm" id="status-filter" style="width:auto;min-width:130px;">
                                <option value="all">All Statuses</option>
                                <option value="2">Pending</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            <div class="input-group input-group-sm" style="width:auto;">
                                <span class="input-group-text bg-white text-muted"><i class="mdi mdi-calendar-range"></i></span>
                                <input type="text" class="form-control" id="start-date" placeholder="Start date" style="width:100px;" readonly>
                                <span class="input-group-text bg-white text-muted">&ndash;</span>
                                <input type="text" class="form-control" id="end-date" placeholder="End date" style="width:100px;" readonly>
                            </div>
                            <div class="input-group input-group-sm" style="width:auto;">
                                <span class="input-group-text bg-white text-muted"><i class="mdi mdi-magnify"></i></span>
                                <input type="text" class="form-control" id="cust-search" placeholder="Search name, email, phone…" style="width:200px;">
                            </div>
                            <button type="button" class="btn btn-primary btn-sm" id="filter-btn">
                                <i class="mdi mdi-filter-variant me-1"></i> Filter
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="reset-filters">
                                Reset
                            </button>
                        </div>
                    </div>

                    {{-- Table --}}
                    <div class="table-responsive border rounded-3">
                        <table id="user-datatable" class="table align-middle mb-0 dt-responsive nowrap w-100">
                            <thead class="table-light">
                                <tr>
                                    <th>Customer Name</th>
                                    <th>Customer Code</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th style="width:9rem;">Status</th>
                                    <th style="width:9rem;">Last Order</th>
                                    <th style="width:9rem;">Order Date</th>
                                    <th class="text-end" style="width:8rem;">Actions</th>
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
                /* 1 — Customer Name */
                {
                    data: null, name: 'name',
                    render(d, type, row) {
                        const name = row.name || row.username || '';
                        return `<div class="fw-semibold py-1">${self.esc(name)}</div>`;
                    }
                },
                /* 2 — Customer Code */
                {
                    data: null, orderable: false,
                    render(d, type, row) {
                        const code = row.customer_number || row.customerno || '';
                        if (!code) return '<span class="text-muted">—</span>';
                        return `<span class="badge bg-light text-dark border font-size-12 fw-semibold px-2 py-1"
                            style="letter-spacing:.03em;">${self.esc(code)}</span>`;
                    }
                },
                /* 3 — Phone */
                {
                    data: null, orderable: false,
                    render(d, type, row) {
                        if (!row.phone) return '<span class="text-muted">—</span>';
                        return `<a href="tel:${self.esc(row.phone)}" class="d-flex align-items-center gap-1 text-body text-decoration-none">
                            <i class="mdi mdi-phone-outline text-primary"></i>
                            <span>${self.esc(row.phone)}</span>
                        </a>`;
                    }
                },
                /* 4 — Email */
                {
                    data: null, orderable: false,
                    render(d, type, row) {
                        if (!row.email) return '<span class="text-muted">—</span>';
                        return `<a href="mailto:${self.esc(row.email)}" class="d-flex align-items-center gap-1 text-body text-decoration-none">
                            <i class="mdi mdi-email-outline text-primary"></i>
                            <span class="text-truncate d-inline-block" style="max-width:14rem;">${self.esc(row.email)}</span>
                        </a>`;
                    }
                },
                /* 5 — Status toggle */
                {
                    data: null, name: 'status',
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
                /* 6 — Last Order (amount) */
                {
                    data: null, orderable: false,
                    render(d, type, row) {
                        if (!row.last_order_amount && !row.last_ordered_at) {
                            return `<span class="text-muted d-flex align-items-center gap-1"><i class="mdi mdi-cart-off"></i> No&nbsp;orders</span>`;
                        }
                        return `<div class="fw-semibold text-success">${self.esc(row.last_order_amount || '—')}</div>`;
                    }
                },
                /* 7 — Order Date */
                {
                    data: null, orderable: false,
                    render(d, type, row) {
                        if (!row.last_ordered_at) return '<span class="text-muted">—</span>';
                        return `<span class="text-nowrap"><i class="mdi mdi-calendar-clock text-muted font-size-14 me-1"></i>${self.esc(row.last_ordered_at)}</span>`;
                    }
                },
                /* 8 — Actions */
                {
                    data: null, orderable: false, searchable: false, className: 'text-end',
                    render(d, type, row) {
                        let html = '<div class="d-flex gap-1 justify-content-end flex-nowrap">';
                        html += `<a href="${row.view_profile_url}" class="btn btn-sm btn-primary" title="View Profile">View</a>`;
                        if (row.can_edit) {
                            html += `<a href="${row.edit_url}" class="btn btn-sm btn-outline-secondary" title="Edit">Edit</a>`;
                        }
                        html += '</div>';
                        return html;
                    }
                },
            ],
            order: [[0, 'asc']],
            pageLength: {{ config('app.pagination_size') }},
            responsive: true,
            language: {
                paginate: {
                    previous: "<i class='fa fa-chevron-left'>",
                    next: "<i class='fa fa-chevron-right'>"
                },
                processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading…</span></div>',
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

        $('#cust-search').on('keyup', () => this.table.draw());

        $('#reset-filters').on('click', () => {
            $('#status-filter').val('all');
            $('#start-date').val('');
            $('#end-date').val('');
            $('#cust-search').val('');
            this.table.draw();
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
    },

    setDatePicker() {
        $('#start-date').datepicker({
            format: 'yyyy-mm-dd', autoclose: true, endDate: '0d'
        });
        $('#end-date').datepicker({
            format: 'yyyy-mm-dd', autoclose: true, endDate: '0d'
        }).on('changeDate', function () {
            $('#start-date').datepicker('setEndDate', $(this).val());
        });
    }
};

$(() => CustomerList.init());
</script>
@endpush
