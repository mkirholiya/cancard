@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">

    @php
        $name     = $customerdetails->name ?? $customerdetails->email ?? 'Unknown';
        $initials = collect(explode(' ', trim($name)))->filter()->map(fn($p) => strtoupper($p[0]))->take(2)->implode('');
        $statusMap = [0 => ['badge-soft-danger','Inactive'], 1 => ['badge-soft-success','Active'], 2 => ['badge-soft-warning','Pending']];
        [$statusCls, $statusLbl] = $statusMap[$customerdetails->status] ?? ['badge-soft-secondary','Unknown'];
    @endphp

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
                                <li class="breadcrumb-item">
                                    <a href="{{ route('allcustomers') }}" class="text-white-50 text-decoration-none" style="font-size:.82rem;">
                                        <i class="mdi mdi-account-group-outline me-1"></i>Customers
                                    </a>
                                </li>
                                <li class="breadcrumb-item text-white active" style="font-size:.82rem;">{{ $name }}</li>
                            </ol>
                        </nav>

                        @can('admin.customers.edit')
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('editcustomer', $customerdetails->id) }}"
                               class="btn btn-sm text-white d-flex align-items-center gap-1"
                               style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);backdrop-filter:blur(4px);border-radius:.45rem;padding:.3rem .9rem;">
                                <i class="mdi mdi-pencil-outline font-size-15"></i>
                                <span>Edit</span>
                            </a>
                            <a href="{{ route('customerpricing', $customerdetails->id) }}"
                               class="btn btn-sm text-white d-flex align-items-center gap-1"
                               style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);backdrop-filter:blur(4px);border-radius:.45rem;padding:.3rem .9rem;">
                                <i class="mdi mdi-tag-outline font-size-15"></i>
                                <span>Pricing</span>
                            </a>
                        </div>
                        @endcan
                    </div>

                    {{-- Avatar + Name row --}}
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-circle border border-3 flex-shrink-0"
                             style="width:4rem;height:4rem;background:rgba(255,255,255,.15);border-color:rgba(255,255,255,.4)!important;color:#fff;font-size:1.25rem;font-weight:700;letter-spacing:.03em;">
                            {{ $initials ?: '?' }}
                        </div>
                        <div>
                            <h4 class="mb-1 text-white fw-bold" style="font-size:1.2rem;letter-spacing:-.01em;">
                                {{ $name }}
                            </h4>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="badge {{ $statusCls }}">{{ $statusLbl }}</span>
                                @if($customerdetails->company)
                                    <span class="text-white-50" style="font-size:.82rem;">
                                        <i class="mdi mdi-domain me-1"></i>{{ $customerdetails->company }}
                                    </span>
                                @endif
                                @if($customerdetails->email)
                                    <span class="text-white-50" style="font-size:.82rem;">
                                        <i class="mdi mdi-email-outline me-1"></i>{{ $customerdetails->email }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Stats strip that overlaps the gradient --}}
                <div class="px-4 pb-0" style="margin-top:-2.6rem;">
                    <div class="row g-3">
                        <div class="col-6 col-sm-3">
                            <div class="card border shadow-none mb-0" style="border-radius:.6rem;">
                                <div class="card-body py-3 px-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                              style="width:2rem;height:2rem;background:rgba(9,88,163,.1);color:#0958a3;">
                                            <i class="mdi mdi-cart-outline font-size-15"></i>
                                        </span>
                                        <div>
                                            <div class="fw-bold font-size-16 lh-1">{{ $totalOrders }}</div>
                                            <div class="text-muted font-size-11 mt-1">Orders</div>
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
                                              style="width:2rem;height:2rem;background:rgba(52,195,143,.12);color:#34c38f;">
                                            <i class="mdi mdi-currency-usd font-size-15"></i>
                                        </span>
                                        <div>
                                            <div class="fw-bold font-size-16 lh-1">{{ $totalSpent > 0 ? '$'.number_format($totalSpent,2) : '—' }}</div>
                                            <div class="text-muted font-size-11 mt-1">Total Spent</div>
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
                                              style="width:2rem;height:2rem;background:rgba(241,180,76,.15);color:#f1b44c;">
                                            <i class="mdi mdi-calendar-check-outline font-size-15"></i>
                                        </span>
                                        <div>
                                            <div class="fw-bold font-size-14 lh-1">
                                                {{ $latestOrder ? \Carbon\Carbon::parse($latestOrder->created_at)->format('M d, Y') : '—' }}
                                            </div>
                                            <div class="text-muted font-size-11 mt-1">Last Order</div>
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
                                              style="width:2rem;height:2rem;background:rgba(80,86,232,.1);color:#5056e8;">
                                            <i class="mdi mdi-clock-outline font-size-15"></i>
                                        </span>
                                        <div>
                                            <div class="fw-bold font-size-14 lh-1">
                                                {{ $customerdetails->created_at ? $customerdetails->created_at->format('M d, Y') : '—' }}
                                            </div>
                                            <div class="text-muted font-size-11 mt-1">Member Since</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tabs inside the card --}}
                <div class="px-1 pt-3 pb-0">
                    <ul class="nav nav-tabs nav-tabs-custom border-0 mb-0 px-3" id="profileTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="tab-overview" data-bs-toggle="tab" href="#pane-overview" role="tab">
                                <i class="mdi mdi-account-details-outline me-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-orders" data-bs-toggle="tab" href="#pane-orders" role="tab">
                                <i class="mdi mdi-cart-outline me-1"></i> Order History
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-quotes" data-bs-toggle="tab" href="#pane-quotes" role="tab">
                                <i class="mdi mdi-file-document-outline me-1"></i> Quotes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-address" data-bs-toggle="tab" href="#pane-address" role="tab">
                                <i class="mdi mdi-map-marker-outline me-1"></i> Addresses
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- ─── Tab Content ────────────────────────────────────────────────── --}}
    <div class="row">
        <div class="col-12">
            <div class="tab-content" id="profileTabContent">

                {{-- ══ TAB 1: Overview ══════════════════════════════════════ --}}
                <div class="tab-pane fade show active" id="pane-overview" role="tabpanel">
                    <div class="card border shadow-sm" style="border-top:none;border-radius:0 0 .75rem .75rem;">
                        <div class="card-body">
                            <div class="row g-4">
                                {{-- Contact Info --}}
                                <div class="col-md-6">
                                    <h6 class="fw-semibold text-uppercase text-muted font-size-11 mb-3 letter-spacing-1">
                                        <i class="mdi mdi-account-circle-outline me-1"></i> Contact Information
                                    </h6>
                                    <table class="table table-sm table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="text-muted fw-semibold" style="width:40%">Full Name</td>
                                                <td>{{ $customerdetails->name ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Username</td>
                                                <td>{{ $customerdetails->username ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Email</td>
                                                <td>
                                                    @if($customerdetails->email)
                                                        <a href="mailto:{{ $customerdetails->email }}">{{ $customerdetails->email }}</a>
                                                    @else —
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Phone</td>
                                                <td>
                                                    @if($customerdetails->phoneno)
                                                        <a href="tel:{{ $customerdetails->phoneno }}">{{ $customerdetails->phoneno }}</a>
                                                    @else —
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Company</td>
                                                <td>{{ $customerdetails->company ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Website</td>
                                                <td>{{ $customerdetails->website ?? '—' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                {{-- Account Info --}}
                                <div class="col-md-6">
                                    <h6 class="fw-semibold text-uppercase text-muted font-size-11 mb-3 letter-spacing-1">
                                        <i class="mdi mdi-badge-account-outline me-1"></i> Account Details
                                    </h6>
                                    <table class="table table-sm table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="text-muted fw-semibold" style="width:40%">Customer ID</td>
                                                <td>
                                                    @if($customerdetails->customer_id)
                                                        <span class="badge bg-light text-dark border fw-semibold">{{ $customerdetails->customer_id }}</span>
                                                    @else —
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Customer No</td>
                                                <td>{{ $customerdetails->customerno ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Account Type</td>
                                                <td>
                                                    @if($customerdetails->account_type == 2)
                                                        <span class="badge badge-soft-info">Corporate</span>
                                                    @elseif($customerdetails->account_type == 0)
                                                        <span class="badge badge-soft-secondary">Individual</span>
                                                    @else —
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Status</td>
                                                <td><span class="badge {{ $statusCls }}">{{ $statusLbl }}</span></td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Member Since</td>
                                                <td>{{ $customerdetails->created_at ? $customerdetails->created_at->format('M d, Y') : '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Discount</td>
                                                <td>{{ $customerdetails->discount ? $customerdetails->discount.'%' : '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Currency</td>
                                                <td>{{ $customerdetails->currency ?? '—' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                {{-- Applications / Industry --}}
                                @if($customerdetails->applications && $customerdetails->applications->count())
                                <div class="col-12">
                                    <h6 class="fw-semibold text-uppercase text-muted font-size-11 mb-2 letter-spacing-1">
                                        <i class="mdi mdi-label-outline me-1"></i> Industry Types
                                    </h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($customerdetails->applications as $app)
                                            <span class="badge badge-soft-primary px-3 py-2">{{ $app->applicationname }}</span>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ══ TAB 2: Order History ═══════════════════════════════ --}}
                <div class="tab-pane fade" id="pane-orders" role="tabpanel">
                    <div class="card border shadow-sm border-top-0 rounded-top-0">
                        <div class="card-body">
                            <div class="row g-3 mb-3 align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold mb-1">Status</label>
                                    <select class="form-select" id="orders-status-filter">
                                        <option value="all">All Status</option>
                                        @foreach(\App\Models\OrderStatus::optionsForSelect() as $code => $label)
                                        <option value="{{ $code }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold mb-1">Date Range</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="orders-start-date" placeholder="Start" readonly>
                                        <span class="input-group-text bg-white text-muted">–</span>
                                        <input type="text" class="form-control" id="orders-end-date" placeholder="End" readonly>
                                    </div>
                                </div>
                                <div class="col-md-4 d-flex gap-2">
                                    <button class="btn btn-primary" id="orders-filter-btn">
                                        <i class="mdi mdi-filter-variant me-1"></i> Filter
                                    </button>
                                    <button class="btn btn-outline-secondary" id="orders-reset-btn">
                                        <i class="mdi mdi-backspace-outline me-1"></i> Reset
                                    </button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="customer-orders-datatable" class="table table-bordered dt-responsive nowrap w-100">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Order #</th>
                                            <th>Total Amount</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th class="text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ══ TAB 3: Quotes ══════════════════════════════════════ --}}
                <div class="tab-pane fade" id="pane-quotes" role="tabpanel">
                    <div class="card border shadow-sm border-top-0 rounded-top-0">
                        <div class="card-body">
                            <div class="row g-3 mb-3 align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold mb-1">Status</label>
                                    <select class="form-select" id="quotes-status-filter">
                                        <option value="all">All Status</option>
                                        <option value="pending">Pending</option>
                                        <option value="quoted">Quoted</option>
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold mb-1">Date Range</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="quotes-start-date" placeholder="Start" readonly>
                                        <span class="input-group-text bg-white text-muted">–</span>
                                        <input type="text" class="form-control" id="quotes-end-date" placeholder="End" readonly>
                                    </div>
                                </div>
                                <div class="col-md-4 d-flex gap-2">
                                    <button class="btn btn-primary" id="quotes-filter-btn">
                                        <i class="mdi mdi-filter-variant me-1"></i> Filter
                                    </button>
                                    <button class="btn btn-outline-secondary" id="quotes-reset-btn">
                                        <i class="mdi mdi-backspace-outline me-1"></i> Reset
                                    </button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="quote-datatable" class="table table-bordered dt-responsive nowrap w-100">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Quote #</th>
                                            <th>Name</th>
                                            <th>Items</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ══ TAB 4: Addresses ══════════════════════════════════ --}}
                <div class="tab-pane fade" id="pane-address" role="tabpanel">
                    <div class="card border shadow-sm border-top-0 rounded-top-0">
                        <div class="card-body">
                            <div class="row g-4">
                                {{-- Billing --}}
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-4 h-100">
                                        <div class="d-flex align-items-center gap-2 mb-3">
                                            <span class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:2rem;height:2rem;">
                                                <i class="mdi mdi-credit-card-outline font-size-14 text-white"></i>
                                            </span>
                                            <h6 class="mb-0 fw-semibold">Billing Address</h6>
                                        </div>
                                        @if($billingAddress)
                                            <address class="mb-0 text-body">
                                                @if($billingAddress->firstname || $billingAddress->lastname)
                                                    <strong>{{ trim(($billingAddress->firstname ?? '').' '.($billingAddress->lastname ?? '')) }}</strong><br>
                                                @endif
                                                @if($billingAddress->address1) {{ $billingAddress->address1 }}<br> @endif
                                                @if($billingAddress->address2) {{ $billingAddress->address2 }}<br> @endif
                                                @if($billingAddress->city || $billingAddress->province_id || $billingAddress->zipcode)
                                                    {{ implode(', ', array_filter([$billingAddress->city, $billingAddress->province_id, $billingAddress->zipcode])) }}<br>
                                                @endif
                                                @if($billingAddress->country_id) {{ $billingAddress->country_id }} @endif
                                            </address>
                                        @else
                                            <p class="text-muted mb-0"><i class="mdi mdi-information-outline me-1"></i>No billing address on file.</p>
                                        @endif
                                    </div>
                                </div>
                                {{-- Shipping --}}
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-4 h-100">
                                        <div class="d-flex align-items-center gap-2 mb-3">
                                            <span class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:2rem;height:2rem;">
                                                <i class="mdi mdi-truck-outline font-size-14 text-white"></i>
                                            </span>
                                            <h6 class="mb-0 fw-semibold">Shipping Address</h6>
                                        </div>
                                        @if($shippingAddress)
                                            <address class="mb-0 text-body">
                                                @if($shippingAddress->firstname || $shippingAddress->lastname)
                                                    <strong>{{ trim(($shippingAddress->firstname ?? '').' '.($shippingAddress->lastname ?? '')) }}</strong><br>
                                                @endif
                                                @if($shippingAddress->address1) {{ $shippingAddress->address1 }}<br> @endif
                                                @if($shippingAddress->address2) {{ $shippingAddress->address2 }}<br> @endif
                                                @if($shippingAddress->city || $shippingAddress->province_id || $shippingAddress->zipcode)
                                                    {{ implode(', ', array_filter([$shippingAddress->city, $shippingAddress->province_id, $shippingAddress->zipcode])) }}<br>
                                                @endif
                                                @if($shippingAddress->country_id) {{ $shippingAddress->country_id }} @endif
                                            </address>
                                        @else
                                            <p class="text-muted mb-0"><i class="mdi mdi-information-outline me-1"></i>No shipping address on file.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>{{-- /tab-content --}}
        </div>
    </div>

</div>

{{-- Quote modal (for uploading quote files) --}}
@include('partials.backend.quotemodal')
@endsection

@push('scripts')
<script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\QuoteRequest', '#uploadQuoteForm') !!}

<script>
    const customerId    = '{{ $customerdetails->id }}';
    const customerEmail = '{{ $customerdetails->email }}';

    /* ══════════════════════════════════════════════
       Orders DataTable
    ══════════════════════════════════════════════ */
    let ordersTable = null;

    function initOrdersTable() {
        ordersTable = $('#customer-orders-datatable').DataTable({
            processing: true, serverSide: true,
            ajax: {
                url: '/admin/customer/' + customerId + '/orders',
                data: d => {
                    d.status     = $('#orders-status-filter').val();
                    d.start_date = $('#orders-start-date').val();
                    d.end_date   = $('#orders-end-date').val();
                }
            },
            columns: [
                { data: 'orderno', name: 'orderno' },
                { data: 'total_amount', name: 'total_amount', orderable: false, className: 'text-end' },
                { data: 'status', name: 'status', orderable: false, className: 'text-center' },
                { data: 'date', name: 'created_at' },
                {
                    data: 'id', orderable: false, searchable: false, className: 'text-end',
                    render: (id) => `<a href="/admin/orderdetail/${id}" class="btn btn-sm btn-outline-primary"><i class="mdi mdi-eye"></i></a>`
                }
            ],
            order: [[3, 'desc']],
            responsive: true, pageLength: 10,
            language: {
                paginate: { previous: "<i class='mdi mdi-chevron-left'>", next: "<i class='mdi mdi-chevron-right'>" }
            },
            drawCallback() { $('.dataTables_paginate > .pagination').addClass('pagination-rounded'); }
        });

        $('#orders-filter-btn').on('click', () => ordersTable.draw());
        $('#orders-reset-btn').on('click', () => {
            $('#orders-status-filter').val('all');
            $('#orders-start-date, #orders-end-date').val('');
            ordersTable.draw();
        });

        ['orders-start-date', 'orders-end-date'].forEach(id => {
            $('#' + id).datepicker({ format: 'yyyy-mm-dd', autoclose: true, endDate: '0d' });
        });
    }

    /* ══════════════════════════════════════════════
       Quotes DataTable
    ══════════════════════════════════════════════ */
    const quoteTable = {
        table: null,

        init() {
            this.table = $('#quote-datatable').DataTable({
                processing: true, serverSide: true,
                ajax: {
                    url: '/admin/customer/' + customerEmail + '/quotes',
                    data: d => {
                        d.status     = $('#quotes-status-filter').val();
                        d.start_date = $('#quotes-start-date').val();
                        d.end_date   = $('#quotes-end-date').val();
                    }
                },
                columns: [
                    { data: 'quoteno', name: 'quoteno' },
                    { data: 'fullname', name: 'fullname' },
                    { data: 'products', name: 'products' },
                    { data: 'created_at', render: d => d || '' },
                    { data: 'status', name: 'status' },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
                ],
                order: [[3, 'desc']],
                pageLength: 10, responsive: true,
                language: {
                    paginate: { previous: "<i class='mdi mdi-chevron-left'>", next: "<i class='mdi mdi-chevron-right'>" }
                },
                drawCallback() { $(".dataTables_paginate > .pagination").addClass("pagination-rounded"); },
                dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                     "<'row'<'col-sm-12'tr>>" +
                     "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
            });

            this.bindEvents();
        },

        bindEvents() {
            $('#quotes-filter-btn').on('click', () => this.table.draw());
            $('#quotes-reset-btn').on('click', () => {
                $('#quotes-status-filter').val('all');
                $('#quotes-start-date, #quotes-end-date').val('');
                this.table.draw();
            });
            ['quotes-start-date', 'quotes-end-date'].forEach(id => {
                $('#' + id).datepicker({ format: 'yyyy-mm-dd', autoclose: true, endDate: '0d' });
            });

            $(document).on('click', '.upload-quote-btn', function () {
                $('#quote_id').val($(this).data('quote-id'));
                $('#uploadQuoteModalLabel').text('Upload Quote File - ' + $(this).data('quote-number'));
            });

            $('#uploadQuoteModal').on('shown.bs.modal', function () {
                $('#uploadQuoteForm').validate().resetForm();
            });

            $('#uploadQuoteForm').on('submit', (e) => {
                e.preventDefault();
                if (!$(e.target).valid()) return;
                const form      = $(e.target);
                const submitBtn = form.find('button[type="submit"]');
                $.ajax({
                    url: form.attr('action'), type: 'POST',
                    data: new FormData(e.target), processData: false, contentType: false,
                    beforeSend: () => submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i>Sending…'),
                    success: res => {
                        if (res.success) {
                            $('#uploadQuoteModal').modal('hide');
                            toastr.success('Quote file uploaded successfully!');
                            $(e.target).trigger('reset');
                            quoteTable.table.ajax.reload();
                        } else {
                            toastr.error(res.message || 'An error occurred.');
                        }
                    },
                    error: xhr => toastr.error(xhr.responseJSON?.message || 'An error occurred.'),
                    complete: () => submitBtn.prop('disabled', false).html('Upload')
                });
            });

            $('#uploadQuoteModal').on('hidden.bs.modal', () => $('#uploadQuoteForm')[0].reset());

            $(document).on('click', '.deleteaction', function (e) {
                e.preventDefault();
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure?', text: "You won't be able to revert this!",
                    icon: 'warning', showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!'
                }).then(result => {
                    if (!result.isConfirmed) return;
                    $.ajax({
                        url: '/admin/deletequote/' + id, type: 'POST',
                        data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
                        success: res => {
                            if (res.success) { toastr.success(res.message); quoteTable.table.ajax.reload(); }
                            else toastr.error(res.message);
                        },
                        error: () => toastr.error('Something went wrong!')
                    });
                });
            });
        }
    };

    /* ══════════════════════════════════════════════
       Init on DOM ready + lazy-init on tab switch
    ══════════════════════════════════════════════ */
    $(() => {
        // Lazy init DataTables so hidden tabs don't break column widths
        let ordersInit = false, quotesInit = false;

        $('#tab-orders').on('shown.bs.tab', () => {
            if (!ordersInit) { initOrdersTable(); ordersInit = true; }
            else ordersTable.columns.adjust().responsive.recalc();
        });

        $('#tab-quotes').on('shown.bs.tab', () => {
            if (!quotesInit) { quoteTable.init(); quotesInit = true; }
            else quoteTable.table.columns.adjust().responsive.recalc();
        });
    });
</script>
@endpush
