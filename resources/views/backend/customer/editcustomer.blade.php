@extends('admin.adminmaster')
@section('admincontent')
<div class="container-fluid">

    @php
        $name     = $customerdetails->name ?? $customerdetails->email ?? 'Unknown';
        $initials = collect(explode(' ', trim($name)))->filter()->map(fn($p) => strtoupper($p[0]))->take(2)->implode('');
        $statusMap = [0 => ['badge-soft-danger','Inactive'], 1 => ['badge-soft-success','Active'], 2 => ['badge-soft-warning','Pending']];
        [$statusCls, $statusLbl] = $statusMap[$customerdetails->status] ?? ['badge-soft-secondary','Unknown'];

        // Calculate stats
        $totalOrders = $customerdetails->orders->count();
        $totalSpent  = $customerdetails->orders->sum('totalamount');
        $latestOrder = $customerdetails->orders->sortByDesc('id')->first();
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
                                <li class="breadcrumb-item">
                                    <a href="{{ route('customer.profile.view', $customerdetails->id) }}" class="text-white-50 text-decoration-none" style="font-size:.82rem;">
                                        {{ $name }}
                                    </a>
                                </li>
                                <li class="breadcrumb-item text-white active" style="font-size:.82rem;">Edit</li>
                            </ol>
                        </nav>

                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('customer.profile.view', $customerdetails->id) }}"
                               class="btn btn-sm text-white d-flex align-items-center gap-1"
                               style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);backdrop-filter:blur(4px);border-radius:.45rem;padding:.3rem .9rem;">
                                <i class="mdi mdi-eye-outline font-size-15"></i>
                                <span>View Profile</span>
                            </a>
                            <a href="{{ route('customerpricing', $customerdetails->id) }}"
                               class="btn btn-sm text-white d-flex align-items-center gap-1"
                               style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);backdrop-filter:blur(4px);border-radius:.45rem;padding:.3rem .9rem;">
                                <i class="mdi mdi-tag-outline font-size-15"></i>
                                <span>Pricing</span>
                            </a>
                        </div>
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
                                @if($customerdetails->account_type == 2)
                                    <span class="badge bg-white text-dark border-0" style="background:rgba(255,255,255,.15)!important;color:#fff!important;">Corporate</span>
                                @elseif($customerdetails->account_type == 0)
                                    <span class="badge bg-white text-dark border-0" style="background:rgba(255,255,255,.15)!important;color:#fff!important;">Individual</span>
                                @endif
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
                    <ul class="nav nav-tabs nav-tabs-custom border-0 mb-0 px-3" id="editTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="tab-basic" data-bs-toggle="tab" href="#pane-basic" role="tab">
                                <i class="mdi mdi-account-edit-outline me-1"></i> Basic Info
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-address" data-bs-toggle="tab" href="#pane-address" role="tab">
                                <i class="mdi mdi-map-marker-outline me-1"></i> Address
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-password" data-bs-toggle="tab" href="#pane-password" role="tab">
                                <i class="mdi mdi-lock-outline me-1"></i> Password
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
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- ─── Alerts ─────────────────────────────────────────────────────── --}}
    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3 mb-0" role="alert">
            <strong>{{ $message }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (count($errors) > 0)
        <div class="alert alert-danger alert-dismissible fade show mt-3 mb-0" role="alert">
            <strong>Whoops!</strong> There were some problems with your input.
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ─── Tab Content ────────────────────────────────────────────────── --}}
    <div class="row">
        <div class="col-12">
            <div class="tab-content" id="editTabContent">

                {{-- ══ TAB 1: Basic Info ══════════════════════════════════ --}}
                <div class="tab-pane fade show active" id="pane-basic" role="tabpanel">
                    <div class="card border shadow-sm" style="border-top:none;border-radius:0 0 .75rem .75rem;">
                        <div class="card-body p-4">
                            <form action="{{ route('updatecustomer', $customerdetails->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="cid" value="{{ $customerdetails->id }}">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="name">Name</label>
                                            <input id="name" name="name" type="text" class="form-control"
                                                value="{{ $customerdetails->name }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="email">Email</label>
                                            <input id="email" name="email" type="email" class="form-control"
                                                value="{{ $customerdetails->email }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="phoneno">Phone No</label>
                                            <input id="phoneno" name="phoneno" type="text" class="form-control"
                                                value="{{ $customerdetails->phoneno }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="company">Company Name</label>
                                            <input id="company" name="company" type="text" class="form-control"
                                                value="{{ $customerdetails->company }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="customer_id">Customer ID</label>
                                            <input id="customer_id" name="customer_id" type="text" class="form-control bg-light"
                                                value="{{ $customerdetails->customer_id }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="customerno">Customer No</label>
                                            <input id="customerno" name="customerno" type="text" class="form-control"
                                                value="{{ $customerdetails->customerno }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Customer Type</label>
                                            <select id="customertype" class="form-select" name="customertype">
                                                <option value="">None</option>
                                                @foreach ($customertypes as $customertype)
                                                    <option value="{{ $customertype->id }}"
                                                        {{ $customerdetails->customertype == $customertype->id ? 'selected' : '' }}>
                                                        {{ $customertype->ctname }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Industry Type</label>
                                            <select id="applications" class="form-select select2-multiple" name="applications[]" multiple>
                                                @foreach($applications as $application)
                                                    <option value="{{ $application->id }}"
                                                        {{ in_array($application->id, $customerApplications ?? []) ? 'selected' : '' }}>
                                                        {{ $application->applicationname }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="discount">Discount (%)</label>
                                            <input id="discount" name="discount" type="text" class="form-control"
                                                value="{{ $customerdetails->discount }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Status</label>
                                            <select class="form-select" name="status">
                                                <option value="0" {{ $customerdetails->status == 0 ? 'selected' : '' }}>Inactive</option>
                                                <option value="1" {{ $customerdetails->status == 1 ? 'selected' : '' }}>Active</option>
                                                <option value="2" {{ $customerdetails->status == 2 ? 'selected' : '' }}>Pending</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex gap-2 pt-2 mt-3 border-top">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="mdi mdi-content-save-outline me-1"></i> Save Changes
                                    </button>
                                    <a href="{{ route('allcustomers') }}" class="btn btn-outline-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- ══ TAB 2: Address ════════════════════════════════════ --}}
                <div class="tab-pane fade" id="pane-address" role="tabpanel">
                    <div class="card border shadow-sm" style="border-top:none;border-radius:0 0 .75rem .75rem;">
                        <div class="card-body p-4">
                            <form action="{{ route('updatecustomer', $customerdetails->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="cid" value="{{ $customerdetails->id }}">
                                {{-- preserve other required fields --}}
                                <input type="hidden" name="name" value="{{ $customerdetails->name }}">
                                <input type="hidden" name="email" value="{{ $customerdetails->email }}">
                                <input type="hidden" name="status" value="{{ $customerdetails->status }}">
                                <div class="row g-4">
                                    {{-- Billing --}}
                                    <div class="col-md-6">
                                        <h6 class="fw-semibold mb-3 d-flex align-items-center gap-2">
                                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                                  style="width:1.8rem;height:1.8rem;background:rgba(9,88,163,.1);color:#0958a3;">
                                                <i class="mdi mdi-credit-card-outline font-size-14"></i>
                                            </span>
                                            Billing Address
                                        </h6>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="bill_firstname">First Name</label>
                                            <input id="bill_firstname" name="bill_firstname" type="text" class="form-control"
                                                value="{{ $billingAddress->firstname ?? '' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="bill_lastname">Last Name</label>
                                            <input id="bill_lastname" name="bill_lastname" type="text" class="form-control"
                                                value="{{ $billingAddress->lastname ?? '' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="bill_address1">Address Line 1</label>
                                            <input id="bill_address1" name="bill_address1" type="text" class="form-control"
                                                value="{{ $billingAddress->address1 ?? '' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="bill_address2">Address Line 2</label>
                                            <input id="bill_address2" name="bill_address2" type="text" class="form-control"
                                                value="{{ $billingAddress->address2 ?? '' }}">
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-sm-6">
                                                <label class="form-label fw-semibold" for="bill_city">City</label>
                                                <input id="bill_city" name="bill_city" type="text" class="form-control"
                                                    value="{{ $billingAddress->city ?? '' }}">
                                            </div>
                                            <div class="col-sm-6">
                                                <label class="form-label fw-semibold" for="bill_state">State / Province</label>
                                                <input id="bill_state" name="bill_state" type="text" class="form-control"
                                                    value="{{ $billingAddress->province_id ?? '' }}">
                                            </div>
                                            <div class="col-sm-6">
                                                <label class="form-label fw-semibold" for="bill_zipcode">Zip / Postal</label>
                                                <input id="bill_zipcode" name="bill_zipcode" type="text" class="form-control"
                                                    value="{{ $billingAddress->zipcode ?? '' }}">
                                            </div>
                                            <div class="col-sm-6">
                                                <label class="form-label fw-semibold" for="bill_country">Country</label>
                                                <input id="bill_country" name="bill_country" type="text" class="form-control"
                                                    value="{{ $billingAddress->country_id ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Shipping --}}
                                    <div class="col-md-6">
                                        <h6 class="fw-semibold mb-3 d-flex align-items-center gap-2">
                                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                                  style="width:1.8rem;height:1.8rem;background:rgba(52,195,143,.12);color:#34c38f;">
                                                <i class="mdi mdi-truck-outline font-size-14"></i>
                                            </span>
                                            Shipping Address
                                        </h6>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="ship_firstname">First Name</label>
                                            <input id="ship_firstname" name="ship_firstname" type="text" class="form-control"
                                                value="{{ $shippingAddress->firstname ?? '' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="ship_lastname">Last Name</label>
                                            <input id="ship_lastname" name="ship_lastname" type="text" class="form-control"
                                                value="{{ $shippingAddress->lastname ?? '' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="ship_address1">Address Line 1</label>
                                            <input id="ship_address1" name="ship_address1" type="text" class="form-control"
                                                value="{{ $shippingAddress->address1 ?? '' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="ship_address2">Address Line 2</label>
                                            <input id="ship_address2" name="ship_address2" type="text" class="form-control"
                                                value="{{ $shippingAddress->address2 ?? '' }}">
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-sm-6">
                                                <label class="form-label fw-semibold" for="ship_city">City</label>
                                                <input id="ship_city" name="ship_city" type="text" class="form-control"
                                                    value="{{ $shippingAddress->city ?? '' }}">
                                            </div>
                                            <div class="col-sm-6">
                                                <label class="form-label fw-semibold" for="ship_state">State / Province</label>
                                                <input id="ship_state" name="ship_state" type="text" class="form-control"
                                                    value="{{ $shippingAddress->province_id ?? '' }}">
                                            </div>
                                            <div class="col-sm-6">
                                                <label class="form-label fw-semibold" for="ship_zipcode">Zip / Postal</label>
                                                <input id="ship_zipcode" name="ship_zipcode" type="text" class="form-control"
                                                    value="{{ $shippingAddress->zipcode ?? '' }}">
                                            </div>
                                            <div class="col-sm-6">
                                                <label class="form-label fw-semibold" for="ship_country">Country</label>
                                                <input id="ship_country" name="ship_country" type="text" class="form-control"
                                                    value="{{ $shippingAddress->country_id ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex gap-2 pt-3 mt-3 border-top">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="mdi mdi-content-save-outline me-1"></i> Save Changes
                                    </button>
                                    <a href="{{ route('allcustomers') }}" class="btn btn-outline-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- ══ TAB 3: Password ══════════════════════════════════ --}}
                <div class="tab-pane fade" id="pane-password" role="tabpanel">
                    <div class="card border shadow-sm" style="border-top:none;border-radius:0 0 .75rem .75rem;">
                        <div class="card-body p-4">
                            <form action="{{ route('updatecustomer', $customerdetails->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="cid" value="{{ $customerdetails->id }}">
                                <input type="hidden" name="name" value="{{ $customerdetails->name }}">
                                <input type="hidden" name="email" value="{{ $customerdetails->email }}">
                                <input type="hidden" name="status" value="{{ $customerdetails->status }}">
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="metatitlepwd">New Password</label>
                                            <input id="metatitlepwd" name="new_password" type="password" class="form-control"
                                                placeholder="Leave blank to keep current">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="metatitlecpwd">Confirm New Password</label>
                                            <input id="metatitlecpwd" name="new_password_confirmation" type="password" class="form-control">
                                        </div>
                                        <div class="d-flex gap-2 pt-2 mt-3 border-top">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="mdi mdi-lock-reset me-1"></i> Update Password
                                            </button>
                                            <a href="{{ route('allcustomers') }}" class="btn btn-outline-secondary">Cancel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- ══ TAB 4: Order History ══════════════════════════════ --}}
                <div class="tab-pane fade" id="pane-orders" role="tabpanel">
                    <div class="card border shadow-sm" style="border-top:none;border-radius:0 0 .75rem .75rem;">
                        <div class="card-body p-4">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                <select class="form-select form-select-sm" id="orders-status-filter" style="width:auto;min-width:130px;">
                                    <option value="all">All Status</option>
                                    @foreach(\App\Models\OrderStatus::optionsForSelect() as $code => $label)
                                    <option value="{{ $code }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="input-group input-group-sm" style="width:auto;">
                                    <span class="input-group-text bg-white text-muted"><i class="mdi mdi-calendar-range"></i></span>
                                    <input type="text" class="form-control" id="orders-start-date" placeholder="Start" style="width:90px;" readonly>
                                    <span class="input-group-text bg-white text-muted">&ndash;</span>
                                    <input type="text" class="form-control" id="orders-end-date" placeholder="End" style="width:90px;" readonly>
                                </div>
                                <button class="btn btn-primary btn-sm" id="orders-filter-btn">
                                    <i class="mdi mdi-filter-variant me-1"></i> Filter
                                </button>
                                <button class="btn btn-outline-secondary btn-sm" id="orders-reset-btn">Reset</button>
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

                {{-- ══ TAB 5: Quotes ═════════════════════════════════════ --}}
                <div class="tab-pane fade" id="pane-quotes" role="tabpanel">
                    <div class="card border shadow-sm" style="border-top:none;border-radius:0 0 .75rem .75rem;">
                        <div class="card-body p-4">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                <select class="form-select form-select-sm" id="quotes-status-filter" style="width:auto;min-width:130px;">
                                    <option value="all">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="quoted">Quoted</option>
                                </select>
                                <div class="input-group input-group-sm" style="width:auto;">
                                    <span class="input-group-text bg-white text-muted"><i class="mdi mdi-calendar-range"></i></span>
                                    <input type="text" class="form-control" id="quotes-start-date" placeholder="Start" style="width:90px;" readonly>
                                    <span class="input-group-text bg-white text-muted">&ndash;</span>
                                    <input type="text" class="form-control" id="quotes-end-date" placeholder="End" style="width:90px;" readonly>
                                </div>
                                <button class="btn btn-primary btn-sm" id="quotes-filter-btn">
                                    <i class="mdi mdi-filter-variant me-1"></i> Filter
                                </button>
                                <button class="btn btn-outline-secondary btn-sm" id="quotes-reset-btn">Reset</button>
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

            </div>{{-- /tab-content --}}
        </div>
    </div>

</div>

@include('partials.backend.quotemodal')
@endsection

@push('scripts')
<script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\QuoteRequest', '#uploadQuoteForm') !!}
<script>
    const customerId    = '{{ $customerdetails->id }}';
    const customerEmail = '{{ $customerdetails->email }}';

    /* ─── Orders DataTable ──────────────────────────────────────────── */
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
                    render: id => `<a href="/admin/orderdetail/${id}" class="btn btn-sm btn-primary">View</a>`
                }
            ],
            order: [[3, 'desc']], responsive: true, pageLength: 10,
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

    /* ─── Quotes DataTable ──────────────────────────────────────────── */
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
                order: [[3, 'desc']], pageLength: 10, responsive: true,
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
            $('#uploadQuoteModal').on('shown.bs.modal', () => $('#uploadQuoteForm').validate().resetForm());

            $('#uploadQuoteForm').on('submit', (e) => {
                e.preventDefault();
                if (!$(e.target).valid()) return;
                const form = $(e.target), submitBtn = form.find('button[type="submit"]');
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
                        } else toastr.error(res.message || 'An error occurred.');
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
                    icon: 'warning', showCancelButton: true, confirmButtonText: 'Yes, delete it!'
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

    /* ─── Lazy-init DataTables on tab switch ───────────────────────── */
    $(() => {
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
