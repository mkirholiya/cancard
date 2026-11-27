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
    .credit-toggle:not(:checked),
    .status-toggle:not(:checked) {
        background-color: #dc3545;
        border-color: #dc3545;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='3' fill='%23fff'/%3e%3c/svg%3e");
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

                            <div class="d-flex align-items-center gap-1 flex-wrap">
                                <h4 class="mb-0 fw-bold" style="font-size:1.35rem; letter-spacing:-.01em; color: #0f172a;">
                                    Customers
                                </h4>
                                @can('admin.customers.create')
                                <a href="{{ route('addcustomer') }}" class="btn btn-sm btn-primary d-flex align-items-center gap-1 ms-2" >
                                    <i class="icon-mdi-account-plus-outline font-size-13"></i>
                                    <span>Add</span>
                                </a>
                                @endcan
                                @can('admin.customers.edit')
                                <button type="button" id="sync-spire-btn"
                                   class="btn btn-sm btn-info d-flex align-items-center gap-1 ms-1"
                                   title="Update Spire customer numbers for customers matched by email">
                                    <i class="icon-mdi-refresh font-size-13"></i>
                                    <span>Spire Sync</span>
                                </button>
                                @endcan
                                @can('admin.customers.export')
                                <button type="button" id="export-customers-btn"
                                   class="btn btn-success d-flex align-items-center gap-1 ms-1"
                                   title="Export customers to Excel (.xlsx)">
                                    Export
                                </button>
                                @endcan
                            </div>
                        </div>

                        {{-- Right: Stats Widget (Compact Modern Cards) --}}
                        <div class="d-flex flex-wrap align-items-center gap-1 ms-md-auto">
                            <!-- Total Customers -->
                            <div class="d-flex align-items-center gap-1"
                                 style="border-radius: 8px; min-width:80px;">
                                <span class="d-inline-flex align-items-center justify-content-center rounded"
                                      style="width: 1.8rem; height: 1.8rem; background: rgba(9, 88, 163, 0.1); color: #0958a3;">
                                    <i class="icon-mdi-account-group "></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.65rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Total</div>
                                    <div class="fw-bold font-size-13 mt-0.5" id="stat-total" style="color: #0f172a; line-height:1.2;">—</div>
                                </div>
                            </div>

                            <!-- Active Customers -->
                            <div class="d-flex align-items-center gap-1"
                                 style="border-radius: 8px; min-width:80px;">
                                <span class="d-inline-flex align-items-center justify-content-center rounded"
                                      style="width: 1.8rem; height: 1.8rem; background: rgba(16, 185, 129, 0.1); color: #10b981;">
                                    <i class="icon-mdi-account-check "></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.65rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Active</div>
                                    <div class="fw-bold font-size-13 mt-0.5" id="stat-active" style="color: #0f172a; line-height:1.2;">—</div>
                                </div>
                            </div>

                            <!-- Pending Customers -->
                            <div class="d-flex align-items-center gap-1"
                                 style="border-radius: 8px; min-width:80px;">
                                <span class="d-inline-flex align-items-center justify-content-center rounded"
                                      style="width: 1.8rem; height: 1.8rem; background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                                    <i class="icon-mdi-clock-outline "></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.65rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Pending</div>
                                    <div class="fw-bold font-size-13 mt-0.5" id="stat-pending" style="color: #0f172a; line-height:1.2;">—</div>
                                </div>
                            </div>

                            <!-- Inactive Customers -->
                            <div class="d-flex align-items-center gap-1"
                                 style="border-radius: 8px; min-width:80px;">
                                <span class="d-inline-flex align-items-center justify-content-center rounded"
                                      style="width: 1.8rem; height: 1.8rem; background: rgba(239, 68, 68, 0.1); color: #ef4444;">
                                    <i class="icon-mdi-account-off "></i>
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
                        <input type="text" class="form-control ps-5" id="cust-search" placeholder="Search name, email, phone…" style="border-radius: 6px; border-color: #cbd5e1; height: 36px; ">
                    </div>

                    <!-- Filter Actions -->
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <!-- Status Select -->
                        <div class="d-flex align-items-center gap-1">
                            <select class="form-select" id="status-filter" style="border-radius: 6px; border-color: #cbd5e1; height: 36px; width: 140px; ">
                                <option value="all">All Statuses</option>
                                <option value="2">Pending</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <!-- Date Range -->
                        <div class="d-flex align-items-center gap-1 ms-lg-2">
                            <div class="input-group" style="width: auto;">
                                <span class="input-group-text bg-white border-end-0" style="border-color: #cbd5e1;"><i class="icon-mdi-calendar-range"></i></span>
                                <input type="text" class="form-control border-start-0 border-end-0" id="start-date" placeholder="Start" style="border-color: #cbd5e1; width: 85px; text-align: center; height: 36px; " readonly>
                                <span class="input-group-text bg-white border-start-0 border-end-0 text-muted" style="border-color: #cbd5e1;">–</span>
                                <input type="text" class="form-control border-start-0" id="end-date" placeholder="End" style="border-color: #cbd5e1; width: 85px; text-align: center; height: 36px; " readonly>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <button type="button" class="btn btn-sm btn-primary d-flex align-items-center gap-1 ms-lg-2 px-3" id="filter-btn" style="background: #0958a3; border-color: #0958a3; height: 36px; border-radius: 6px; font-weight: 600;">
                            <i class="icon-mdi-filter-variant "></i>
                            <span>Apply</span>
                        </button>
                        <button type="button" class="btn btn-sm btn-light border d-flex align-items-center gap-1 px-3" id="reset-filters" style="background: #ffffff; color: #475569; height: 36px; border-radius: 6px; font-weight: 500;">
                            Reset
                        </button>
                        <div class="dropdown">
                            <button type="button" class="btn btn-sm btn-light border d-flex align-items-center gap-1 px-3 dropdown-toggle"
                                id="column-picker-btn" data-bs-toggle="dropdown" aria-expanded="false"
                                style="background:#ffffff;color:#475569;height:36px;border-radius:6px;font-weight:500;">
                                <i class="icon-mdi-view-column-outline "></i>
                                Columns
                            </button>
                            <div class="dropdown-menu dropdown-menu-end p-2 customer-column-menu" aria-labelledby="column-picker-btn" style="min-width:240px;max-height:70vh;overflow-y:auto;">
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2 fw-semibold border-bottom mb-1 pb-2">
                                    <input type="checkbox" class="form-check-input" id="customer-column-toggle-all">
                                    Show all columns
                                </label>
                                <div class="small text-muted px-2 pb-1">Choose columns</div>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="0" checked>
                                    Customer Name
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="1" checked>
                                    Customer Code
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="2" checked>
                                    Phone
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="3" checked>
                                    Email
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="4" checked>
                                    Status
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="5" checked>
                                    Credit Approve?
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="6" checked>
                                    Last Order
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="7" checked>
                                    Order Date
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="8" checked>
                                    Last Login
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="9">
                                    Company
                                </label>
                                {{-- <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="10">
                                    Customer ID
                                </label> --}}
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="11">
                                    Account Type
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="12">
                                    Created Date
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="13">
                                    Industry Type
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="14">
                                    Title
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="15">
                                    Currency
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="16">
                                    Marketing Opt-in
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="17" checked>
                                    Parent
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="18" checked>
                                    Segment
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="19" checked>
                                    City
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="20" checked>
                                    Province
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="21" checked>
                                    Salesperson
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="22" checked>
                                    Last Invoice
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="23" checked>
                                    Products Sold
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="24" checked>
                                    Target Product
                                </label>
                                <label class="dropdown-item d-flex align-items-center gap-1 px-2">
                                    <input type="checkbox" class="form-check-input customer-column-toggle" data-column="25" checked>
                                    Plan / Notes
                                </label>
                            </div>
                        </div>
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
                                    <th>Credit<br> Approve?</th>
                                    <th>Last Order</th>
                                    <th>Order Date</th>
                                    <th>Last Login</th>
                                    <th>Company</th>
                                    {{-- <th>Customer ID</th> --}}
                                    <th>Account Type</th>
                                    <th>Created Date</th>
                                    <th>Industry Type</th>
                                    <th>Title</th>
                                    <th>Currency</th>
                                    <th>Marketing<br> Opt-in</th>
                                    <th>Parent</th>
                                    <th>Segment</th>
                                    <th>City</th>
                                    <th>Province</th>
                                    <th>Salesperson</th>
                                    <th>Last Invoice</th>
                                    <th>Products Sold</th>
                                    <th>Target Product</th>
                                    <th>Plan / Notes</th>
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
                        const nameClass = row.is_credit_approve ? 'text-body' : 'text-danger';
                        return `<div class="fw-semibold py-1 ${nameClass}">${self.esc(name)}</div>`;
                    }
                },
                /* 1 — Customer Code */
                {
                    data: 'customerno', name: 'customerno',
                    render(d, type, row) {
                        const code = row.customer_number || row.customerno || '';
                        if (!code) return '<span class="text-muted">—</span>';
                        return `<span class="badge bg-light border fw-semibold px-2 py-1"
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
                        return `<div class="form-check form-switch mb-0">
                            <input class="form-check-input credit-toggle" type="checkbox" role="switch"
                                id="credit-${row.id}"
                                data-id="${row.id}"
                                data-url="${row.toggle_credit_url}"
                                ${checked}
                                style="width:2.2em;height:1.15em;cursor:pointer;">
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
                        return `<span class="text-nowrap"><i class="icon-mdi-calendar-clock text-muted  me-1"></i>${self.esc(row.last_ordered_at)}</span>`;
                    }
                },
                /* 8 — Last Login */
                {
                    data: 'last_login', name: 'last_login',
                    render(d, type, row) {
                        if (!row.last_login) return '-';
                        return `<span class="text-nowrap"><i class="icon-mdi-login text-muted  me-1"></i>${self.esc(row.last_login)}</span>`;
                    }
                },
                /* 9 — Company */
                {
                    data: 'company_name', name: 'company',
                    visible: false,
                    render(d, type, row) {
                        return row.company_name ? self.esc(row.company_name) : '<span class="text-muted">—</span>';
                    }
                },
                /* 10 — Customer ID */
                // {
                //     data: 'customer_number', name: 'customer_id',
                //     visible: false,
                //     render(d, type, row) {
                //         return row.customer_number ? self.esc(row.customer_number) : '<span class="text-muted">—</span>';
                //     }
                // },
                /* 11 — Account Type */
                {
                    data: 'user_type', name: 'account_type',
                    visible: false,
                    render(d, type, row) {
                        if (row.user_type == null || row.user_type === '') {
                            return '<span class="text-muted">—</span>';
                        }
                        return String(row.user_type) === '2' ? 'Corporate' : 'Individual';
                    }
                },
                /* 12 — Created Date */
                {
                    data: 'created_at', name: 'created_at',
                    visible: false,
                    render(d, type, row) {
                        return row.created_at ? `<span class="text-nowrap">${self.esc(row.created_at)}</span>` : '<span class="text-muted">—</span>';
                    }
                },
                /* 13 — Industry Type */
                {
                    data: 'industry_type', name: 'industry_type',
                    visible: false,
                    render(d, type, row) {
                        return row.industry_type ? self.esc(row.industry_type) : '<span class="text-muted">—</span>';
                    }
                },
                /* 14 — Title */
                {
                    data: 'title', name: 'posttitle',
                    visible: false,
                    render(d, type, row) {
                        return row.title ? self.esc(row.title) : '<span class="text-muted">—</span>';
                    }
                },
                /* 15 — Currency */
                {
                    data: 'currency', name: 'currency',
                    visible: false,
                    render(d, type, row) {
                        return row.currency ? self.esc(row.currency) : '<span class="text-muted">—</span>';
                    }
                },
                /* 16 — Marketing Opt-in */
                {
                    data: 'marketing_check', name: 'marketing_check',
                    visible: false,
                    render(d, type, row) {
                        return row.marketing_check == null ? '<span class="text-muted">—</span>' : (parseInt(row.marketing_check, 10) === 1 ? 'Yes' : 'No');
                    }
                },
                /* 17 — Parent */
                {
                    data: 'parent_name', name: 'parent_name',
                    render(d, type, row) {
                        return row.parent_name ? self.esc(row.parent_name) : '<span class="text-muted">—</span>';
                    }
                },
                /* 18 — Segment */
                {
                    data: 'segment', name: 'segment',
                    render(d, type, row) {
                        return row.segment ? self.esc(row.segment) : '<span class="text-muted">—</span>';
                    }
                },
                /* 19 — City */
                {
                    data: 'city', name: 'city',
                    render(d, type, row) {
                        return row.city ? self.esc(row.city) : '<span class="text-muted">—</span>';
                    }
                },
                /* 20 — Province */
                {
                    data: 'province', name: 'province',
                    render(d, type, row) {
                        return row.province ? self.esc(row.province) : '<span class="text-muted">—</span>';
                    }
                },
                /* 21 — Salesperson */
                {
                    data: 'salesperson', name: 'salesperson',
                    render(d, type, row) {
                        return row.salesperson ? self.esc(row.salesperson) : '<span class="text-muted">—</span>';
                    }
                },
                /* 22 — Last Invoice */
                {
                    data: 'last_invoice', name: 'last_invoice',
                    render(d, type, row) {
                        return row.last_invoice ? self.esc(row.last_invoice) : '<span class="text-muted">—</span>';
                    }
                },
                /* 23 — Products Sold */
                {
                    data: 'products_sold', name: 'products_sold',
                    render(d, type, row) {
                        return row.products_sold
                            ? `<span class="d-inline-block text-truncate" style="max-width:15rem;" title="${self.esc(row.products_sold)}">${self.esc(row.products_sold)}</span>`
                            : '<span class="text-muted">—</span>';
                    }
                },
                /* 24 — Target Product */
                {
                    data: 'target_product', name: 'target_product',
                    render(d, type, row) {
                        return row.target_product ? self.esc(row.target_product) : '<span class="text-muted">—</span>';
                    }
                },
                /* 25 — Plan / Notes */
                {
                    data: 'plan_notes', name: 'plan_notes',
                    render(d, type, row) {
                        return row.plan_notes
                            ? `<span class="d-inline-block text-truncate" style="max-width:15rem;" title="${self.esc(row.plan_notes)}">${self.esc(row.plan_notes)}</span>`
                            : '<span class="text-muted">—</span>';
                    }
                },
                /* 26 — Actions */
                {
                    data: null, orderable: false, searchable: false, className: 'text-end',
                    render(d, type, row) {
                        let html = '<div class="d-flex gap-2 justify-content-end flex-nowrap align-items-center">';
                        if (row.can_login_as && row.login_as_url) {
                            html += `<a href="${row.login_as_url}" target="_blank" class="btn btn-sm btn-info" title="Login as ${self.esc(row.name || row.email)}" >
                                <span>Login&nbsp;as&nbsp;User</span>
                            </a>`;
                        }
                        html += `<a href="${row.view_profile_url}" class="btn btn-sm btn-success" title="View Profile" >View</a>`;
                        if (row.can_edit) {
                            html += `<a href="${row.edit_url}" class="btn btn-sm btn-primary" title="Edit">Edit</a>`;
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
            createdRow(row, data) {
                if (data.customerno) {
                    $(row).addClass('customer-number-row');
                    $(row).css('background-color', '#e8f5e9');
                    $(row).find('td').css('background-color', '#e8f5e9');
                }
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

        const columnPreferenceKey = 'customerListVisibleColumnsV3';
        const savedColumns = JSON.parse(localStorage.getItem(columnPreferenceKey) || '{}');
        const updateAllToggle = () => {
            const $toggles = $('.customer-column-toggle');
            const visibleCount = $toggles.filter(':checked').length;
            $('#customer-column-toggle-all')
                .prop('checked', visibleCount === $toggles.length)
                .prop('indeterminate', visibleCount > 0 && visibleCount < $toggles.length);
        };
        const saveColumnPreferences = () => {
            const preferences = {};
            $('.customer-column-toggle').each(function () {
                preferences[parseInt($(this).data('column'), 10)] = $(this).is(':checked');
            });
            localStorage.setItem(columnPreferenceKey, JSON.stringify(preferences));
        };

        $('.customer-column-toggle').each(function () {
            const column = parseInt($(this).data('column'), 10);
            const visible = Object.prototype.hasOwnProperty.call(savedColumns, column)
                ? !!savedColumns[column]
                : $(this).is(':checked');
            $(this).prop('checked', visible);
            CustomerList.table.column(column).visible(visible, false);
        });
        CustomerList.table.columns.adjust();
        updateAllToggle();

        $('.customer-column-menu').on('click', event => event.stopPropagation());

        $('.customer-column-toggle').on('change', function () {
            const column = parseInt($(this).data('column'), 10);
            CustomerList.table.column(column).visible($(this).is(':checked'), false);
            CustomerList.table.columns.adjust().draw(false);
            updateAllToggle();
            saveColumnPreferences();
        });

        $('#customer-column-toggle-all').on('change', function () {
            const visible = $(this).is(':checked');
            $('.customer-column-toggle').each(function () {
                const column = parseInt($(this).data('column'), 10);
                $(this).prop('checked', visible);
                CustomerList.table.column(column).visible(visible, false);
            });
            CustomerList.table.columns.adjust().draw(false);
            updateAllToggle();
            saveColumnPreferences();
        });

        $('#export-customers-btn').on('click', function () {
            const params = new URLSearchParams();
            const search = $('#cust-search').val();
            const status = $('#status-filter').val();
            const startDate = $('#start-date').val();
            const endDate = $('#end-date').val();

            if (search) params.set('search', search);
            if (status) params.set('status', status);
            if (startDate) params.set('start_date', startDate);
            if (endDate) params.set('end_date', endDate);

            window.location.href = "{{ route('admin.customers.export') }}" +
                (params.toString() ? '?' + params.toString() : '');
        });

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

$(document).on('click', '#sync-spire-btn', function () {
    const $btn = $(this);

    Swal.fire({
        title: 'Sync from Spire?',
        html: 'Customers with a matching email in Spire will have their customer number updated.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0958a3',
        cancelButtonColor: '#74788d',
        confirmButtonText: 'Yes, sync now',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
    }).then(result => {
        if (!result.isConfirmed) return;

        $btn.prop('disabled', true).find('span').text('Syncing...');

        $.ajax({
            url: "{{ route('customers.sync.spire') }}",
            type: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success(res) {
                if (res.success) {
                    const s = res.stats || {};
                    Swal.fire({
                        icon: 'success',
                        title: 'Spire Sync Complete',
                        html: `Spire records: <strong>${s.spire_records ?? 0}</strong><br>
                               Updated: <strong>${s.updated ?? 0}</strong><br>
                               Skipped (customer no. already set): <strong>${s.skipped ?? 0}</strong>`,
                        confirmButtonColor: '#0958a3',
                    });
                    if (CustomerList.table) {
                        CustomerList.table.draw(false);
                    }
                } else {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'error',
                        title: res.message || 'Something went wrong', showConfirmButton: false, timer: 3500 });
                }
            },
            error(xhr) {
                Swal.fire({ toast: true, position: 'top-end', icon: 'error',
                    title: xhr.responseJSON?.message || 'Server error. Please try again.',
                    showConfirmButton: false, timer: 4000 });
            },
            complete() {
                $btn.prop('disabled', false).find('span').text('Spire Sync');
            }
        });
    });
});

$(() => CustomerList.init());
</script>
@endpush
