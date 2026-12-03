@extends('admin.adminmaster')

@push('styles')
<style>
    #customer-add-page .card {
        border-radius: .75rem;
    }

    #customer-add-page .form-label {
        color: #334155 !important;
        margin-bottom: .4rem;
    }

    #customer-add-page .form-control,
    #customer-add-page .form-select {
        border-color: #cbd5e1 !important;
        border-radius: .45rem;
        min-height: 38px;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    #customer-add-page .form-control:focus,
    #customer-add-page .form-select:focus {
        border-color: #60a5fa !important;
        box-shadow: 0 0 0 .2rem rgba(9, 88, 163, .12);
    }

    #customer-add-page .select2-container {
        width: 100% !important;
    }

    #customer-add-page .select2-container--default .select2-selection--multiple {
        min-height: 38px;
        border: 1px solid #cbd5e1;
        border-radius: .45rem;
        padding: 2px 6px;
    }

    #customer-add-page .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #60a5fa;
        box-shadow: 0 0 0 .2rem rgba(9, 88, 163, .12);
    }

    #customer-add-page .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background: #eff6ff;
        border-color: #bfdbfe;
        border-radius: .35rem;
        color: #1e3a8a;
        margin-top: 3px;
    }

    #customer-add-page .customer-field-help {
        color: #64748b;
        display: block;
        font-size: .75rem;
        margin-top: .35rem;
    }

    #customer-add-page .form-actions {
        flex-wrap: wrap;
    }

    @media (max-width: 767.98px) {
        #customer-add-page > .container-fluid {
            padding-left: .5rem;
            padding-right: .5rem;
        }

        #customer-add-page .card-body {
            padding: 1rem !important;
        }

        #customer-add-page .border-end-md {
            border-right: 0 !important;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 1rem;
        }

        #customer-add-page .form-actions .btn {
            flex: 1 1 auto;
            justify-content: center;
        }
    }
</style>
@endpush

@section('admincontent')
<div id="customer-add-page">
<div class="container-fluid">

    {{-- ═══ SaaS Header Card ═════════════════════════════════════════════ --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card border shadow-sm mb-0 overflow-hidden" style="background: #ffffff;">
                <div class="position-relative" style="padding:1.25rem 1.5rem;">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold text-white flex-shrink-0"
                                  style="width: 3.25rem; height: 3.25rem; background: linear-gradient(135deg, #0958a3, #0284c7);">
                                <i class="icon-mdi-account-plus-outline font-size-22"></i>
                            </span>
                            <div class="d-flex flex-column gap-1">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <h4 class="mb-0 fw-bold" style="font-size:1.3rem; letter-spacing:-.01em; color: #0f172a;">
                                        Add New Customer
                                    </h4>
                                    <span class="badge badge-soft-primary" style="font-size:.72rem; padding: 0.2rem 0.5rem;">New Registration</span>
                                </div>
                                <p class="text-muted small mb-0">
                                    Create a customer profile, configure contact information, account classification, addresses, and credit permissions.
                                </p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <a href="{{ route('allcustomers') }}"
                               class="btn btn-sm btn-light border d-flex align-items-center gap-1"
                               style="border-radius:6px; font-weight: 500; height: 36px; padding: 0 14px; color: #475569;">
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
                <span>There were problems with your input:</span>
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

        {{-- 1. Basic Information (Aligned with Customer Edit) --}}
        <div class="card border shadow-sm mb-3">
            <div class="card-body p-4">
                <div class="row g-4">

                    {{-- Left: Customer & Contact --}}
                    <div class="col-md-6 border-end-md">
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                            <span class="rounded d-inline-flex align-items-center justify-content-center"
                                  style="width:1.6rem;height:1.6rem;background:rgba(9,88,163,.1);color:#0958a3;">
                                <i class="icon-mdi-account-details-outline font-size-13"></i>
                            </span>
                            <h6 class="mb-0 fw-bold" style="color:#0f172a; font-size:.9rem;">Customer & Contact</h6>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary" for="customerno">Customer</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                    #
                                </span>
                                <input id="customerno" name="customerno" type="text" class="form-control border-start-0 ps-0"
                                       style="border-color:#cbd5e1;"
                                       placeholder="e.g. CUST-1002"
                                       value="{{ old('customerno') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary" for="name">
                                Name <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                    <i class="icon-mdi-domain"></i>
                                </span>
                                <input id="name" name="name" type="text" class="form-control border-start-0 ps-0"
                                       style="border-color:#cbd5e1;"
                                       placeholder="e.g. Acme Corporation"
                                       value="{{ old('name') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary" for="parent_name">Parent</label>
                            <input id="parent_name" name="parent_name" type="text" class="form-control"
                                   style="border-color:#cbd5e1;"
                                   value="{{ old('parent_name') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary" for="email">
                                Email <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                    <i class="icon-mdi-email-outline"></i>
                                </span>
                                <input id="email" name="email" type="email" class="form-control border-start-0 ps-0"
                                       style="border-color:#cbd5e1;"
                                       placeholder="e.g. customer@example.com"
                                       value="{{ old('email') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary" for="phoneno">Phone</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                    <i class="icon-mdi-phone-outline"></i>
                                </span>
                                <input id="phoneno" name="phoneno" type="text" class="form-control border-start-0 ps-0"
                                       style="border-color:#cbd5e1;"
                                       placeholder="e.g. +1 (555) 000-0000"
                                       value="{{ old('phoneno') }}">
                            </div>
                        </div>

                        <div class="row g-2">
                            <div class="col-sm-6 mb-3">
                                <label class="form-label fw-semibold small text-secondary" for="city">City</label>
                                <input id="city" name="city" type="text" class="form-control"
                                       style="border-color:#cbd5e1;"
                                       value="{{ old('city') }}">
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label class="form-label fw-semibold small text-secondary" for="province">Prov</label>
                                <input id="province" name="province" type="text" class="form-control"
                                       style="border-color:#cbd5e1;"
                                       value="{{ old('province') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary" for="products_sold">Products Sold</label>
                            <input type="hidden" name="products_sold_present" value="1">
                            <select id="products_sold" name="products_sold[]" class="form-select" multiple
                                    data-placeholder="Type at least 2 characters to search products"
                                    style="border-color:#cbd5e1;">
                            </select>
                            <small class="customer-field-help">Select the products this customer has purchased.</small>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold small text-secondary" for="target_product">Target Product</label>
                            <input type="hidden" name="target_product_present" value="1">
                            <select id="target_product" name="target_product[]" class="form-select" multiple
                                    data-placeholder="Type at least 2 characters to search products"
                                    style="border-color:#cbd5e1;">
                            </select>
                            <small class="customer-field-help">Search by product name after typing at least 2 characters. You can select multiple products.</small>
                        </div>
                    </div>

                    {{-- Right: Account Classification --}}
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                            <span class="rounded d-inline-flex align-items-center justify-content-center"
                                  style="width:1.6rem;height:1.6rem;background:rgba(9,88,163,.1);color:#0958a3;">
                                <i class="icon-mdi-cog-outline font-size-13"></i>
                            </span>
                            <h6 class="mb-0 fw-bold" style="color:#0f172a; font-size:.9rem;">Account Classification</h6>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary" for="applications">Industry</label>
                            <select id="applications" class="form-select select2-multiple" name="applications[]" multiple style="border-color:#cbd5e1;">
                                @foreach($applications as $application)
                                    <option value="{{ $application->id }}" {{ in_array($application->id, old('applications', [])) ? 'selected' : '' }}>
                                        {{ $application->applicationname }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary" for="segment">Segment</label>
                            <select id="segment" name="segment" class="form-select" style="border-color:#cbd5e1;">
                                <option value="">Not selected</option>
                                @foreach(['Retail', 'Wholesale', 'Industrial'] as $segmentOption)
                                    <option value="{{ $segmentOption }}" {{ old('segment') === $segmentOption ? 'selected' : '' }}>
                                        {{ $segmentOption }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary" for="customertype">Customer Type</label>
                            <select id="customertype" class="form-select" name="customertype" style="border-color:#cbd5e1;">
                                <option value="">None (Standard)</option>
                                @foreach($customertypes as $customertype)
                                    <option value="{{ $customertype->id }}" {{ old('customertype') == $customertype->id ? 'selected' : '' }}>
                                        {{ $customertype->ctname }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold small text-secondary" for="discount">Discount (%)</label>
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
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold small text-secondary" for="status">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select id="status" class="form-select" name="status" style="border-color:#cbd5e1;">
                                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>🟢 Active</option>
                                    <option value="2" {{ old('status') == '2' ? 'selected' : '' }}>🟡 Pending</option>
                                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>🔴 Inactive</option>
                                </select>
                            </div>
                        </div>

                        {{-- Credit Approval Toggle --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary d-block">
                                Credit Approval
                                <span class="text-muted small fw-normal ms-1">- Purchase Order terms</span>
                            </label>
                            <div class="d-flex align-items-center gap-3 p-3"
                                 style="background:#f8fafc; border:1px solid #e2e8f0;">
                                <div class="form-check form-switch mb-0">
                                    <input type="hidden" name="is_credit_approve" value="0">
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
                                    <div class="small text-muted mt-1" id="credit-approve-hint">
                                        @if(old('is_credit_approve'))
                                            Customer can pay via Purchase Order.
                                        @else
                                            Customer must pay via card at checkout.
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold small text-secondary" for="plan_notes">Plan / Notes</label>
                            <textarea id="plan_notes" name="plan_notes" rows="3" class="form-control"
                                      style="border-color:#cbd5e1;">{{ old('plan_notes') }}</textarea>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- 2. Billing & Shipping Addresses --}}
        <div class="card border shadow-sm mb-3">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded d-inline-flex align-items-center justify-content-center"
                          style="width:1.75rem;height:1.75rem;background:rgba(16,185,129,.1);color:#10b981;">
                        <i class="icon-mdi-map-marker-outline font-size-14"></i>
                    </span>
                    <div>
                        <h6 class="mb-0 fw-bold" style="color:#0f172a; font-size:.95rem;">Billing & Shipping Addresses</h6>
                        <small class="text-muted">Optional initial billing and shipping destinations</small>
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
                            <span class="badge badge-soft-primary rounded-pill py-1 px-2.5 d-inline-flex align-items-center gap-1" style="font-size:.78rem;">
                                <i class="icon-mdi-credit-card-outline"></i>
                                <span>Billing Address</span>
                            </span>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <label for="bill_firstname" class="form-label fw-semibold small text-secondary">First Name</label>
                                <input id="bill_firstname" name="bill_firstname" type="text"
                                       class="form-control" style="border-color:#cbd5e1;"
                                       value="{{ old('bill_firstname') }}">
                            </div>
                            <div class="col-6">
                                <label for="bill_lastname" class="form-label fw-semibold small text-secondary">Last Name</label>
                                <input id="bill_lastname" name="bill_lastname" type="text"
                                       class="form-control" style="border-color:#cbd5e1;"
                                       value="{{ old('bill_lastname') }}">
                            </div>
                            <div class="col-12">
                                <label for="bill_address1" class="form-label fw-semibold small text-secondary">Address Line 1</label>
                                <input id="bill_address1" name="bill_address1" type="text"
                                       class="form-control" style="border-color:#cbd5e1;"
                                       placeholder="Street address, P.O. box"
                                       value="{{ old('bill_address1') }}">
                            </div>
                            <div class="col-12">
                                <label for="bill_address2" class="form-label fw-semibold small text-secondary">Address Line 2</label>
                                <input id="bill_address2" name="bill_address2" type="text"
                                       class="form-control" style="border-color:#cbd5e1;"
                                       placeholder="Apartment, suite, unit, building"
                                       value="{{ old('bill_address2') }}">
                            </div>
                            <div class="col-6">
                                <label for="bill_city" class="form-label fw-semibold small text-secondary">City</label>
                                <input id="bill_city" name="bill_city" type="text"
                                       class="form-control" style="border-color:#cbd5e1;"
                                       value="{{ old('bill_city') }}">
                            </div>
                            <div class="col-6">
                                <label for="bill_state" class="form-label fw-semibold small text-secondary">State / Province</label>
                                <input id="bill_state" name="bill_state" type="text"
                                       class="form-control" style="border-color:#cbd5e1;"
                                       value="{{ old('bill_state') }}">
                            </div>
                            <div class="col-6">
                                <label for="bill_zipcode" class="form-label fw-semibold small text-secondary">Zip / Postal Code</label>
                                <input id="bill_zipcode" name="bill_zipcode" type="text"
                                       class="form-control" style="border-color:#cbd5e1;"
                                       value="{{ old('bill_zipcode') }}">
                            </div>
                            <div class="col-6">
                                <label for="bill_country" class="form-label fw-semibold small text-secondary">Country</label>
                                <input id="bill_country" name="bill_country" type="text"
                                       class="form-control" style="border-color:#cbd5e1;"
                                       value="{{ old('bill_country') }}">
                            </div>
                        </div>
                    </div>

                    {{-- Shipping Address --}}
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                            <span class="badge badge-soft-success rounded-pill py-1 px-2.5 d-inline-flex align-items-center gap-1" style="font-size:.78rem;">
                                <i class="icon-mdi-truck-outline"></i>
                                <span>Shipping Address</span>
                            </span>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <label for="ship_firstname" class="form-label fw-semibold small text-secondary">First Name</label>
                                <input id="ship_firstname" name="ship_firstname" type="text"
                                       class="form-control" style="border-color:#cbd5e1;"
                                       value="{{ old('ship_firstname') }}">
                            </div>
                            <div class="col-6">
                                <label for="ship_lastname" class="form-label fw-semibold small text-secondary">Last Name</label>
                                <input id="ship_lastname" name="ship_lastname" type="text"
                                       class="form-control" style="border-color:#cbd5e1;"
                                       value="{{ old('ship_lastname') }}">
                            </div>
                            <div class="col-12">
                                <label for="ship_address1" class="form-label fw-semibold small text-secondary">Address Line 1</label>
                                <input id="ship_address1" name="ship_address1" type="text"
                                       class="form-control" style="border-color:#cbd5e1;"
                                       placeholder="Street address, P.O. box"
                                       value="{{ old('ship_address1') }}">
                            </div>
                            <div class="col-12">
                                <label for="ship_address2" class="form-label fw-semibold small text-secondary">Address Line 2</label>
                                <input id="ship_address2" name="ship_address2" type="text"
                                       class="form-control" style="border-color:#cbd5e1;"
                                       placeholder="Apartment, suite, unit, building"
                                       value="{{ old('ship_address2') }}">
                            </div>
                            <div class="col-6">
                                <label for="ship_city" class="form-label fw-semibold small text-secondary">City</label>
                                <input id="ship_city" name="ship_city" type="text"
                                       class="form-control" style="border-color:#cbd5e1;"
                                       value="{{ old('ship_city') }}">
                            </div>
                            <div class="col-6">
                                <label for="ship_state" class="form-label fw-semibold small text-secondary">State / Province</label>
                                <input id="ship_state" name="ship_state" type="text"
                                       class="form-control" style="border-color:#cbd5e1;"
                                       value="{{ old('ship_state') }}">
                            </div>
                            <div class="col-6">
                                <label for="ship_zipcode" class="form-label fw-semibold small text-secondary">Zip / Postal Code</label>
                                <input id="ship_zipcode" name="ship_zipcode" type="text"
                                       class="form-control" style="border-color:#cbd5e1;"
                                       value="{{ old('ship_zipcode') }}">
                            </div>
                            <div class="col-6">
                                <label for="ship_country" class="form-label fw-semibold small text-secondary">Country</label>
                                <input id="ship_country" name="ship_country" type="text"
                                       class="form-control" style="border-color:#cbd5e1;"
                                       value="{{ old('ship_country') }}">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- 3. Account Access & Welcome Email --}}
        <div class="card border shadow-sm mb-3">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center gap-2">
                <span class="rounded d-inline-flex align-items-center justify-content-center"
                      style="width:1.75rem;height:1.75rem;background:rgba(9,88,163,.1);color:#0958a3;">
                    <i class="icon-mdi-shield-check-outline font-size-14"></i>
                </span>
                <div>
                    <h6 class="mb-0 fw-bold" style="color:#0f172a; font-size:.95rem;">Account Access & Welcome Email</h6>
                    <small class="text-muted">Automated secure credentials & onboarding</small>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-start gap-3 p-3 mb-3" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:.5rem;">
                    <div class="form-check form-switch mb-0 mt-1">
                        <input class="form-check-input" type="checkbox" role="switch"
                               id="send_welcome_email"
                               name="send_welcome_email"
                               value="1"
                               style="width:2.5em; height:1.3em; cursor:pointer;"
                               {{ old('send_welcome_email', '1') == '1' ? 'checked' : '' }}>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <label for="send_welcome_email" class="form-label fw-bold mb-0 text-dark" style="cursor:pointer; font-size:.92rem;">
                                Send Welcome Email
                            </label>
                            <span id="welcome-email-status-badge" class="badge badge-soft-primary" style="font-size:.72rem;">
                                Enabled by default
                            </span>
                        </div>
                        <p class="small text-muted mb-0 mt-1" id="welcome-email-desc" style="line-height:1.45;">
                            When enabled, a secure temporary password is automatically generated and sent to the customer's email with login instructions.
                        </p>
                    </div>
                </div>

                <div class="border rounded p-3" style="background:#ffffff; border-color:#e2e8f0;">
                    <h6 class="fw-semibold text-secondary small mb-2 d-flex align-items-center gap-1">
                        <i class="icon-mdi-information-outline text-primary"></i>
                        Password Security Policy
                    </h6>
                    <ul class="text-muted small mb-0 ps-3" style="line-height:1.6;">
                        <li><strong>Automated & Confidential:</strong> A cryptographically strong temporary password is generated automatically. To protect customer privacy, administrators cannot view this password.</li>
                        <li><strong>30-Day Validity:</strong> The temporary password remains active for 30 days from customer creation. Once logged in, customers can set their permanent password in Account Security.</li>
                        <li><strong>Self-Service Recovery:</strong> If the temporary password expires after 30 days, or if the welcome email is unchecked, the customer can securely initialize/retrieve their credentials anytime using the <em>Forgot Password</em> flow.</li>
                    </ul>
                </div>

                <div class="d-flex gap-2 pt-3 mt-4 border-top form-actions">
                    <button type="submit" class="btn btn-primary px-4 py-2 d-flex align-items-center gap-1.5"
                            style="background: #0958a3; border-color: #0958a3; font-weight: 600; border-radius: 6px;">
                        <i class="icon-mdi-content-save-outline font-size-15"></i>
                        <span>Save Customer</span>
                    </button>
                    <a href="{{ route('allcustomers') }}" class="btn btn-light border px-3 py-2"
                       style="border-radius: 6px; font-weight: 500; color: #475569;">Cancel</a>
                </div>
            </div>
        </div>

    </form>

</div>
</div>
@endsection

@push('scripts')
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\CustomerRequest', '#customer-form') !!}
<script>
    $(function () {
        // Init Select2 for Industry
        if ($.fn.select2) {
            $('.select2-multiple').select2({
                placeholder: "Select industry",
                width: '100%'
            });

            const initProductSelect = selector => $(selector).select2({
                width: '100%',
                placeholder: $(selector).data('placeholder'),
                closeOnSelect: false,
                minimumInputLength: 2,
                ajax: {
                    url: "{{ route('products.search') }}",
                    dataType: 'json',
                    delay: 250,
                    data: params => ({
                        q: params.term,
                        page: params.page || 1
                    }),
                    processResults: response => ({
                        results: response.data.map(product => ({
                            id: product.id,
                            text: product.name
                        })),
                        pagination: {
                            more: response.pagination.more
                        }
                    })
                }
            });

            initProductSelect('#target_product');
            initProductSelect('#products_sold');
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

        // Send Welcome Email Switch UI update
        $('#send_welcome_email').on('change', function () {
            const checked = $(this).is(':checked');
            $('#welcome-email-status-badge')
                .removeClass('badge-soft-primary badge-soft-secondary')
                .addClass(checked ? 'badge-soft-primary' : 'badge-soft-secondary')
                .text(checked ? 'Will send credentials' : 'No email will be sent');
        });
    });
</script>
@endpush
