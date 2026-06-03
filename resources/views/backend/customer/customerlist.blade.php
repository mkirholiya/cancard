@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">

    {{-- ═══ SaaS Hero Card ═══════════════════════════════════════════════ --}}
    <div class="row mb-0">
        <div class="col-12">
            <div class="card border-0 shadow-sm mb-0 overflow-hidden" style="border-radius:.75rem .75rem 0 0;">
                {{-- Gradient Banner --}}
                <div class="position-relative" style="background:#0958a3;padding:1.5rem 1.75rem 4.5rem;">

                    {{-- Top bar: breadcrumb left, actions right --}}
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0" style="--bs-breadcrumb-divider-color:rgba(255,255,255,.5);">
                                <li class="breadcrumb-item text-white active" style="font-size:.82rem;">
                                    <i class="mdi mdi-account-group-outline me-1"></i>Customers
                                </li>
                            </ol>
                        </nav>

                        @can('admin.customers.create')
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('addcustomer') }}"
                               class="btn btn-sm text-white d-flex align-items-center gap-1"
                               style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);backdrop-filter:blur(4px);border-radius:.45rem;padding:.3rem .9rem;">
                                <i class="mdi mdi-account-plus-outline font-size-15"></i>
                                <span>Add Customer</span>
                            </a>
                        </div>
                        @endcan
                    </div>

                    {{-- Title + Description row --}}
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-circle border border-3 flex-shrink-0"
                             style="width:4rem;height:4rem;background:rgba(255,255,255,.15);border-color:rgba(255,255,255,.4)!important;color:#fff;font-size:1.5rem;font-weight:700;">
                            <i class="mdi mdi-account-group"></i>
                        </div>
                        <div>
                            <h4 class="mb-1 text-white fw-bold" style="font-size:1.4rem;letter-spacing:-.01em;">
                                Customers
                            </h4>
                            <p class="text-white-50 mb-0" style="font-size:.85rem;">
                                Manage and monitor all customer accounts.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Stats strip that overlaps the gradient --}}
                <div class="px-4 pb-0" style="margin-top:-2.6rem; margin-bottom:1.5rem;">
                    <div class="row g-3">
                        <div class="col-6 col-sm-3">
                            <div class="card border shadow-none mb-0" style="border-radius:.6rem;">
                                <div class="card-body py-3 px-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                              style="width:2.2rem;height:2.2rem;background:rgba(80,86,232,.1);color:#5056e8;">
                                            <i class="mdi mdi-account-group font-size-16"></i>
                                        </span>
                                        <div>
                                            <div class="fw-bold font-size-16 lh-1" id="stat-total">—</div>
                                            <div class="text-muted font-size-11 mt-1">Total</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="card border shadow-none mb-0" style="border-radius:.6rem;">
                                <div class="card-body py-3 px-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                              style="width:2.2rem;height:2.2rem;background:rgba(52,195,143,.12);color:#34c38f;">
                                            <i class="mdi mdi-account-check font-size-16"></i>
                                        </span>
                                        <div>
                                            <div class="fw-bold font-size-16 lh-1" id="stat-active">—</div>
                                            <div class="text-muted font-size-11 mt-1">Active</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="card border shadow-none mb-0" style="border-radius:.6rem;">
                                <div class="card-body py-3 px-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                              style="width:2.2rem;height:2.2rem;background:rgba(241,180,76,.15);color:#f1b44c;">
                                            <i class="mdi mdi-clock-outline font-size-16"></i>
                                        </span>
                                        <div>
                                            <div class="fw-bold font-size-16 lh-1" id="stat-pending">—</div>
                                            <div class="text-muted font-size-11 mt-1">Pending</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="card border shadow-none mb-0" style="border-radius:.6rem;">
                                <div class="card-body py-3 px-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                              style="width:2.2rem;height:2.2rem;background:rgba(244,106,106,.15);color:#f46a6a;">
                                            <i class="mdi mdi-account-off font-size-16"></i>
                                        </span>
                                        <div>
                                            <div class="fw-bold font-size-16 lh-1" id="stat-inactive">—</div>
                                            <div class="text-muted font-size-11 mt-1">Inactive</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ─── Filter + Table Card ──────────────────────────────────────────── --}}
    <div class="row">
        <div class="col-12">
            <div class="card border shadow-sm" style="border-top:none;border-radius:0 0 .75rem .75rem;">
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
                        return `<span class="badge bg-light border font-size-12 fw-semibold px-2 py-1"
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
                            return `<span class="text-muted d-flex align-items-center gap-1">No&nbsp;orders</span>`;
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
