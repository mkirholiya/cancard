@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">

    {{-- ═══ Modern Header Banner ══════════════════════════════════════════ --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card border shadow-sm overflow-hidden" style="border-radius:.75rem; background: #ffffff;">
                <div class="position-relative" style="padding:1.25rem 1.5rem;">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="d-inline-flex align-items-center justify-content-center"
                                  style="width: 2.75rem; height: 2.75rem; background: rgba(9, 88, 163, 0.1); color: #0958a3;">
                                <i class="icon-mdi-account-plus-outline font-size-22"></i>
                            </span>
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <h4 class="mb-0 fw-bold" style="font-size:1.35rem; letter-spacing:-.01em; color: #0f172a;">
                                        Add New Customer
                                    </h4>
                                    <span class="badge badge-soft-primary" style="font-size:.72rem;">New Registration</span>
                                </div>
                                <p class="text-muted small mb-0 mt-0.5">
                                    Create a customer profile, configure contact information, shipping/billing destinations, and credit permissions.
                                </p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('allcustomers') }}"
                               class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1"
                               style="border-radius:6px; font-weight: 500; height: 36px; padding: 0 14px;">
                                <i class="icon-mdi-arrow-left font-size-14"></i>
                                <span>Back to Customers</span>
                            </a>
                            <button type="button" class="btn btn-sm btn-primary d-flex align-items-center gap-1 trigger-submit-btn"
                                    style="border-radius:6px; font-weight: 600; height: 36px; padding: 0 16px; background: #0958a3; border-color: #0958a3;">
                                <i class="icon-mdi-content-save-outline font-size-14"></i>
                                <span>Save Customer</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ Alerts ════════════════════════════════════════════════════════ --}}
    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="border-radius:.5rem;">
            <i class="icon-mdi-check-circle-outline me-1"></i>
            <strong>{{ $message }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert" style="border-radius:.5rem;">
            <div class="fw-bold d-flex align-items-center gap-1 mb-1">
                <i class="icon-mdi-alert-circle-outline"></i>
                <span>Please correct the following errors:</span>
            </div>
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ═══ Main Form ═════════════════════════════════════════════════════ --}}
    <form id="customer-form" action="{{ route('storecustomer') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">

            {{-- ── Left Primary Column ────────────────────────────────── --}}
            <div class="col-lg-8 mt-0">

                {{-- 1. Contact & Identity Information --}}
                <div class="card border shadow-sm mb-3" style="border-radius:.75rem;">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center gap-2">
                        <span class="rounded d-inline-flex align-items-center justify-content-center"
                              style="width:1.75rem;height:1.75rem;background:rgba(9,88,163,.1);color:#0958a3;">
                            <i class="icon-mdi-account-details-outline font-size-14"></i>
                        </span>
                        <div>
                            <h6 class="mb-0 fw-bold" style="color:#0f172a; font-size:.95rem;">Contact & Profile Information</h6>
                            <small class="text-muted">Primary identity, direct communication, and company details</small>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold small text-secondary">
                                    Full Name <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                        <i class="icon-mdi-account-outline"></i>
                                    </span>
                                    <input id="name" name="name" type="text"
                                           class="form-control border-start-0 ps-0"
                                           style="border-color:#cbd5e1;"
                                           placeholder="e.g. John Doe"
                                           value="{{ old('name') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold small text-secondary">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                        <i class="icon-mdi-email-outline"></i>
                                    </span>
                                    <input id="email" name="email" type="email"
                                           class="form-control border-start-0 ps-0"
                                           style="border-color:#cbd5e1;"
                                           placeholder="e.g. customer@example.com"
                                           value="{{ old('email') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="phoneno" class="form-label fw-semibold small text-secondary">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                        <i class="icon-mdi-phone-outline"></i>
                                    </span>
                                    <input id="phoneno" name="phoneno" type="text"
                                           class="form-control border-start-0 ps-0"
                                           style="border-color:#cbd5e1;"
                                           placeholder="e.g. +1 (555) 000-0000"
                                           value="{{ old('phoneno') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="company" class="form-label fw-semibold small text-secondary">Company Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                        <i class="icon-mdi-domain"></i>
                                    </span>
                                    <input id="company" name="company" type="text"
                                           class="form-control border-start-0 ps-0"
                                           style="border-color:#cbd5e1;"
                                           placeholder="e.g. Acme Corporation"
                                           value="{{ old('company') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. Address Details --}}
                <div class="card border shadow-sm mb-3" style="border-radius:.75rem;">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded d-inline-flex align-items-center justify-content-center"
                                  style="width:1.75rem;height:1.75rem;background:rgba(16,185,129,.1);color:#10b981;">
                                <i class="icon-map-marker font-size-14"></i>
                            </span>
                            <div>
                                <h6 class="mb-0 fw-bold" style="color:#0f172a; font-size:.95rem;">Address Information</h6>
                                <small class="text-muted">Billing and shipping destinations</small>
                            </div>
                        </div>
                        <button type="button" id="copy-billing-to-shipping"
                                class="btn btn-sm btn-light border d-flex align-items-center gap-1 text-primary"
                                style="border-radius:6px; font-weight:600; font-size:.78rem; padding: 4px 10px;">
                            <i class="icon-mdi-content-copy font-size-13"></i>
                            <span>Copy Billing to Shipping</span>
                        </button>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">

                            {{-- Billing Address --}}
                            <div class="col-md-6 border-end-md">
                                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                    <span class="badge badge-soft-primary rounded-pill p-1 px-2 d-flex align-items-center gap-1" style="font-size:.75rem;">
                                        <i class="icon-mdi-credit-card-outline"></i>
                                        <span>Billing Address</span>
                                    </span>
                                </div>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label for="bill_firstname" class="form-label small text-secondary mb-1">First Name</label>
                                        <input id="bill_firstname" name="bill_firstname" type="text"
                                               class="form-control form-control-sm" style="border-color:#cbd5e1;"
                                               value="{{ old('bill_firstname') }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="bill_lastname" class="form-label small text-secondary mb-1">Last Name</label>
                                        <input id="bill_lastname" name="bill_lastname" type="text"
                                               class="form-control form-control-sm" style="border-color:#cbd5e1;"
                                               value="{{ old('bill_lastname') }}">
                                    </div>
                                    <div class="col-12">
                                        <label for="bill_address1" class="form-label small text-secondary mb-1">Address Line 1</label>
                                        <input id="bill_address1" name="bill_address1" type="text"
                                               class="form-control form-control-sm" style="border-color:#cbd5e1;"
                                               placeholder="Street address, P.O. box"
                                               value="{{ old('bill_address1') }}">
                                    </div>
                                    <div class="col-12">
                                        <label for="bill_address2" class="form-label small text-secondary mb-1">Address Line 2</label>
                                        <input id="bill_address2" name="bill_address2" type="text"
                                               class="form-control form-control-sm" style="border-color:#cbd5e1;"
                                               placeholder="Apartment, suite, unit, building"
                                               value="{{ old('bill_address2') }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="bill_city" class="form-label small text-secondary mb-1">City</label>
                                        <input id="bill_city" name="bill_city" type="text"
                                               class="form-control form-control-sm" style="border-color:#cbd5e1;"
                                               value="{{ old('bill_city') }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="bill_state" class="form-label small text-secondary mb-1">State / Province</label>
                                        <input id="bill_state" name="bill_state" type="text"
                                               class="form-control form-control-sm" style="border-color:#cbd5e1;"
                                               value="{{ old('bill_state') }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="bill_zipcode" class="form-label small text-secondary mb-1">Zip / Postal Code</label>
                                        <input id="bill_zipcode" name="bill_zipcode" type="text"
                                               class="form-control form-control-sm" style="border-color:#cbd5e1;"
                                               value="{{ old('bill_zipcode') }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="bill_country" class="form-label small text-secondary mb-1">Country</label>
                                        <input id="bill_country" name="bill_country" type="text"
                                               class="form-control form-control-sm" style="border-color:#cbd5e1;"
                                               value="{{ old('bill_country') }}">
                                    </div>
                                </div>
                            </div>

                            {{-- Shipping Address --}}
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                    <span class="badge badge-soft-success rounded-pill p-1 px-2 d-flex align-items-center gap-1" style="font-size:.75rem;">
                                        <i class="icon-mdi-truck-outline"></i>
                                        <span>Shipping Address</span>
                                    </span>
                                </div>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label for="ship_firstname" class="form-label small text-secondary mb-1">First Name</label>
                                        <input id="ship_firstname" name="ship_firstname" type="text"
                                               class="form-control form-control-sm" style="border-color:#cbd5e1;"
                                               value="{{ old('ship_firstname') }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="ship_lastname" class="form-label small text-secondary mb-1">Last Name</label>
                                        <input id="ship_lastname" name="ship_lastname" type="text"
                                               class="form-control form-control-sm" style="border-color:#cbd5e1;"
                                               value="{{ old('ship_lastname') }}">
                                    </div>
                                    <div class="col-12">
                                        <label for="ship_address1" class="form-label small text-secondary mb-1">Address Line 1</label>
                                        <input id="ship_address1" name="ship_address1" type="text"
                                               class="form-control form-control-sm" style="border-color:#cbd5e1;"
                                               placeholder="Street address, P.O. box"
                                               value="{{ old('ship_address1') }}">
                                    </div>
                                    <div class="col-12">
                                        <label for="ship_address2" class="form-label small text-secondary mb-1">Address Line 2</label>
                                        <input id="ship_address2" name="ship_address2" type="text"
                                               class="form-control form-control-sm" style="border-color:#cbd5e1;"
                                               placeholder="Apartment, suite, unit, building"
                                               value="{{ old('ship_address2') }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="ship_city" class="form-label small text-secondary mb-1">City</label>
                                        <input id="ship_city" name="ship_city" type="text"
                                               class="form-control form-control-sm" style="border-color:#cbd5e1;"
                                               value="{{ old('ship_city') }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="ship_state" class="form-label small text-secondary mb-1">State / Province</label>
                                        <input id="ship_state" name="ship_state" type="text"
                                               class="form-control form-control-sm" style="border-color:#cbd5e1;"
                                               value="{{ old('ship_state') }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="ship_zipcode" class="form-label small text-secondary mb-1">Zip / Postal Code</label>
                                        <input id="ship_zipcode" name="ship_zipcode" type="text"
                                               class="form-control form-control-sm" style="border-color:#cbd5e1;"
                                               value="{{ old('ship_zipcode') }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="ship_country" class="form-label small text-secondary mb-1">Country</label>
                                        <input id="ship_country" name="ship_country" type="text"
                                               class="form-control form-control-sm" style="border-color:#cbd5e1;"
                                               value="{{ old('ship_country') }}">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- 3. Security Credentials --}}
                <div class="card border shadow-sm mb-3" style="border-radius:.75rem;">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center gap-2">
                        <span class="rounded d-inline-flex align-items-center justify-content-center"
                              style="width:1.75rem;height:1.75rem;background:rgba(245,158,11,.1);color:#f59e0b;">
                            <i class="icon-mdi-shield-key-outline font-size-14"></i>
                        </span>
                        <div>
                            <h6 class="mb-0 fw-bold" style="color:#0f172a; font-size:.95rem;">Password & Security</h6>
                            <small class="text-muted">Account login credentials</small>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="p-2 px-3 mb-3" style="background:#f8fafc; border:1px solid #e2e8f0; font-size:.82rem; color:#475569;">
                            <i class="icon-mdi-information-outline text-primary me-1"></i>
                            <strong>Note:</strong> If left empty, default password <code>customer123$</code> will automatically be assigned.
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="new_password" class="form-label fw-semibold small text-secondary">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                        <i class="icon-mdi-lock-outline"></i>
                                    </span>
                                    <input id="new_password" name="new_password" type="password"
                                           class="form-control border-start-0 border-end-0 ps-0"
                                           style="border-color:#cbd5e1;"
                                           placeholder="Enter password (min 6 characters)">
                                    <button type="button" class="input-group-text bg-white border-start-0 toggle-password-btn text-muted"
                                            style="border-color:#cbd5e1;" data-target="#new_password">
                                        <i class="icon-mdi-eye-outline"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="new_password_confirmation" class="form-label fw-semibold small text-secondary">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                        <i class="icon-mdi-lock-outline"></i>
                                    </span>
                                    <input id="new_password_confirmation" name="new_password_confirmation" type="password"
                                           class="form-control border-start-0 border-end-0 ps-0"
                                           style="border-color:#cbd5e1;"
                                           placeholder="Confirm entered password">
                                    <button type="button" class="input-group-text bg-white border-start-0 toggle-password-btn text-muted"
                                            style="border-color:#cbd5e1;" data-target="#new_password_confirmation">
                                        <i class="icon-mdi-eye-outline"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ── Right Sidebar Column ───────────────────────────────── --}}
            <div class="col-lg-4 mt-0">

                {{-- 1. Account Settings & Categorization --}}
                <div class="card border shadow-sm mb-3" style="border-radius:.75rem;">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center gap-2">
                        <span class="rounded d-inline-flex align-items-center justify-content-center"
                              style="width:1.75rem;height:1.75rem;background:rgba(9,88,163,.1);color:#0958a3;">
                            <i class="icon-mdi-cog-outline font-size-14"></i>
                        </span>
                        <div>
                            <h6 class="mb-0 fw-bold" style="color:#0f172a; font-size:.95rem;">Account Settings</h6>
                            <small class="text-muted">Classification & status</small>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label for="customerno" class="form-label fw-semibold small text-secondary">Customer No / Code</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                    #
                                </span>
                                <input id="customerno" name="customerno" type="text"
                                       class="form-control border-start-0 ps-0"
                                       style="border-color:#cbd5e1;"
                                       placeholder="e.g. CUST-1002"
                                       value="{{ old('customerno') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="customertype" class="form-label fw-semibold small text-secondary">Customer Type</label>
                            <select id="customertype" class="form-select" name="customertype" style="border-color:#cbd5e1;">
                                <option value="">None (Standard)</option>
                                @foreach($customertypes as $customertype)
                                    <option value="{{ $customertype->id }}" {{ old('customertype') == $customertype->id ? 'selected' : '' }}>
                                        {{ $customertype->ctname }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="applications" class="form-label fw-semibold small text-secondary">Industry Types</label>
                            <select id="applications" class="form-select select2-multiple" name="applications[]" multiple style="border-color:#cbd5e1;">
                                @foreach($applications as $application)
                                    <option value="{{ $application->id }}" {{ in_array($application->id, old('applications', [])) ? 'selected' : '' }}>
                                        {{ $application->applicationname }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Select all applicable sectors</small>
                        </div>

                        <div class="mb-3">
                            <label for="discount" class="form-label fw-semibold small text-secondary">Default Discount (%)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                    <i class="icon-mdi-percent-outline"></i>
                                </span>
                                <input id="discount" name="discount" type="number" step="0.01" min="0" max="100"
                                       class="form-control border-start-0 ps-0"
                                       style="border-color:#cbd5e1;"
                                       placeholder="0.00"
                                       value="{{ old('discount') }}">
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold small text-secondary">Account Status <span class="text-danger">*</span></label>
                            <select class="form-select" name="status" style="border-color:#cbd5e1;">
                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>🟢 Active</option>
                                <option value="2" {{ old('status') == '2' ? 'selected' : '' }}>🟡 Pending</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>🔴 Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- 2. Credit Approval Card --}}
                <div class="card border shadow-sm mb-3" style="border-radius:.75rem;">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center gap-2">
                        <span class="rounded d-inline-flex align-items-center justify-content-center"
                              style="width:1.75rem;height:1.75rem;background:rgba(9,88,163,.1);color:#0958a3;">
                            <i class="icon-credit-card font-size-14"></i>
                        </span>
                        <div>
                            <h6 class="mb-0 fw-bold" style="color:#0f172a; font-size:.95rem;">Credit Approval</h6>
                            <small class="text-muted">Purchase Order terms</small>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 p-3"
                             style="background:#f8fafc; border:1px solid #e2e8f0;">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" role="switch"
                                       id="credit-approve-toggle"
                                       name="is_credit_approve"
                                       value="1"
                                       style="width:2.5em; height:1.3em; cursor:pointer;"
                                       {{ old('is_credit_approve') ? 'checked' : '' }}>
                            </div>
                            <div>
                                <span id="credit-approve-label"
                                      class="badge {{ old('is_credit_approve') ? 'badge-soft-success' : 'badge-soft-warning' }}"
                                      style="font-size:.78rem;">
                                    {{ old('is_credit_approve') ? 'Credit Approved' : 'Pending Approval' }}
                                </span>
                                <div class="small text-muted mt-1" id="credit-approve-hint" style="line-height:1.3;">
                                    @if(old('is_credit_approve'))
                                        Customer can pay via Purchase Order.
                                    @else
                                        Customer must pay via card at checkout.
                                    @endif
                                </div>
                            </div>
                        </div>
                        <p class="small text-muted mt-2 mb-0" style="font-size:.78rem;">
                            Approved accounts can checkout using Purchase Order (PO) numbers without immediate card billing.
                        </p>
                    </div>
                </div>

                {{-- 3. Sticky Action Buttons --}}
                <div class="card border shadow-sm" style="border-radius:.75rem; position: sticky; top: 80px;">
                    <div class="card-body p-3">
                        <button type="submit" class="btn btn-primary w-100 py-2 d-flex align-items-center justify-content-center gap-2 mb-2"
                                style="font-weight: 600; border-radius: 6px; background: #0958a3; border-color: #0958a3;">
                            <i class="icon-mdi-content-save-outline font-size-16"></i>
                            <span>Save Customer</span>
                        </button>
                        <a href="{{ route('allcustomers') }}" class="btn btn-light border w-100 py-2 d-flex align-items-center justify-content-center gap-1"
                           style="border-radius: 6px; font-weight: 500; color: #475569;">
                            <i class="icon-mdi-close font-size-14"></i>
                            <span>Cancel</span>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </form>

</div>
@endsection

@push('scripts')
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\CustomerRequest', '#customer-form') !!}
<script>
    $(function () {
        // Init Select2 if loaded
        if ($.fn.select2) {
            $('.select2-multiple').select2({
                placeholder: "Select industry types",
                width: '100%'
            });
        }

        // Header Save Customer button triggers form submit
        $('.trigger-submit-btn').on('click', function () {
            $('#customer-form').trigger('submit');
        });

        // Form AJAX submission
        $('#customer-form').on('submit', function (e) {
            e.preventDefault();

            // Check if form is valid before submitting
            if (typeof $(this).valid === 'function' && !$(this).valid()) {
                return false;
            }

            var $form = $(this);
            var $submitBtn = $form.find('button[type="submit"]');
            var $headerBtn = $('.trigger-submit-btn');
            var origSubmitHtml = $submitBtn.html();
            var origHeaderHtml = $headerBtn.html();

            $submitBtn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i> Saving...');
            $headerBtn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i> Saving...');

            var formData = new FormData(this);
            var url = $form.attr('action');

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    if (response.success) {
                        toastr.success(response.message);
                        if (response.redirect_url) {
                            setTimeout(function () {
                                window.location.href = response.redirect_url;
                            }, 1200);
                        } else {
                            $submitBtn.prop('disabled', false).html(origSubmitHtml);
                            $headerBtn.prop('disabled', false).html(origHeaderHtml);
                        }
                    } else {
                        toastr.error(response.message || 'Failed to add customer');
                        $submitBtn.prop('disabled', false).html(origSubmitHtml);
                        $headerBtn.prop('disabled', false).html(origHeaderHtml);
                    }
                },
                error: function (xhr) {
                    $submitBtn.prop('disabled', false).html(origSubmitHtml);
                    $headerBtn.prop('disabled', false).html(origHeaderHtml);

                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function (key, value) {
                            toastr.error(Array.isArray(value) ? value[0] : value);
                        });
                    } else {
                        toastr.error(xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred while saving.');
                    }
                }
            });
        });

        // Credit Approval Switch UI update
        $('#credit-approve-toggle').on('change', function () {
            const approved = $(this).is(':checked');
            $('#credit-approve-label')
                .removeClass('badge-soft-success badge-soft-warning')
                .addClass(approved ? 'badge-soft-success' : 'badge-soft-warning')
                .text(approved ? 'Credit Approved' : 'Pending Approval');
            $('#credit-approve-hint')
                .text(approved
                    ? 'Customer can pay via Purchase Order.'
                    : 'Customer must pay via card at checkout.');
        });

        // Copy Billing to Shipping helper button
        $('#copy-billing-to-shipping').on('click', function () {
            $('#ship_firstname').val($('#bill_firstname').val());
            $('#ship_lastname').val($('#bill_lastname').val());
            $('#ship_address1').val($('#bill_address1').val());
            $('#ship_address2').val($('#bill_address2').val());
            $('#ship_city').val($('#bill_city').val());
            $('#ship_state').val($('#bill_state').val());
            $('#ship_zipcode').val($('#bill_zipcode').val());
            $('#ship_country').val($('#bill_country').val());

            if (typeof toastr !== 'undefined') {
                toastr.success('Billing address copied to shipping address!');
            }
        });

        // Password Show/Hide Toggle
        $('.toggle-password-btn').on('click', function () {
            const target = $(this).data('target');
            const input = $(target);
            const icon = $(this).find('i');

            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('icon-mdi-eye-outline').addClass('icon-mdi-eye-off-outline');
            } else {
                input.attr('type', 'password');
                icon.removeClass('icon-mdi-eye-off-outline').addClass('icon-mdi-eye-outline');
            }
        });
    });
</script>
@endpush
