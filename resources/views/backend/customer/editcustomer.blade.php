@extends('admin.adminmaster')

@push('styles')
<style>
    #customer-edit-page .card {
        border-radius: .75rem;
    }

    #customer-edit-page .form-label {
        color: #334155 !important;
        margin-bottom: .4rem;
    }

    #customer-edit-page .form-control,
    #customer-edit-page .form-select {
        border-color: #cbd5e1 !important;
        border-radius: .45rem;
        min-height: 38px;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    #customer-edit-page .form-control:focus,
    #customer-edit-page .form-select:focus {
        border-color: #60a5fa !important;
        box-shadow: 0 0 0 .2rem rgba(9, 88, 163, .12);
    }

    #customer-edit-page .nav-tabs-custom .nav-link {
        border-radius: .5rem .5rem 0 0;
        color: #64748b;
        white-space: nowrap;
    }

    #customer-edit-page .nav-tabs-custom .nav-link.active {
        color: #0958a3;
    }

    #customer-edit-page .select2-container {
        width: 100% !important;
    }

    #customer-edit-page .select2-container--default .select2-selection--multiple {
        min-height: 38px;
        border: 1px solid #cbd5e1;
        border-radius: .45rem;
        padding: 2px 6px;
    }

    #customer-edit-page .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #60a5fa;
        box-shadow: 0 0 0 .2rem rgba(9, 88, 163, .12);
    }

    #customer-edit-page .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background: #eff6ff;
        border-color: #bfdbfe;
        border-radius: .35rem;
        color: #1e3a8a;
        margin-top: 3px;
    }

    #customer-edit-page .customer-field-help {
        color: #64748b;
        display: block;
        font-size: .75rem;
        margin-top: .35rem;
    }

    #customer-edit-page .form-actions {
        flex-wrap: wrap;
    }

    @media (max-width: 767.98px) {
        #customer-edit-page > .container-fluid {
            padding-left: .5rem;
            padding-right: .5rem;
        }

        #customer-edit-page #editTabs {
            flex-wrap: nowrap;
            overflow-x: auto;
            overflow-y: hidden;
        }

        #customer-edit-page #editTabs .nav-item {
            flex: 0 0 auto;
        }

        #customer-edit-page .tab-pane .card-body {
            padding: 1rem !important;
        }

        #customer-edit-page .border-end-md {
            border-right: 0 !important;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 1rem;
        }

        #customer-edit-page .form-actions .btn {
            flex: 1 1 auto;
            justify-content: center;
        }
    }
</style>
@endpush

@section('admincontent')
<div id="customer-edit-page">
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
            <div class="card border shadow-sm mb-0 overflow-hidden" style="border-radius:.75rem .75rem 0 0; background: #ffffff; border-bottom: none;">
                {{-- Clean Banner --}}
                <div class="position-relative border-bottom" style="padding:1.25rem 1.5rem;">
                    <div class="row align-items-center">
                        <!-- Left: Avatar, Name, Badges & Actions -->
                        <div class="col-lg-7 col-md-12 d-flex align-items-center gap-3 mb-2 mb-lg-0">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold text-white flex-shrink-0"
                                  style="width: 3.25rem; height: 3.25rem; background: linear-gradient(135deg, #0958a3, #0284c7); font-size: 1.15rem; letter-spacing: 0.5px;">
                                {{ $initials ?: 'CU' }}
                            </span>
                            <div class="d-flex flex-column gap-1">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <h4 class="mb-0 fw-bold" style="font-size:1.3rem; letter-spacing:-.01em; color: #0f172a;">
                                        {{ ucfirst($name) }}
                                    </h4>

                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('customer.profile.view', $customerdetails->id) }}"
                                           class="btn btn-xs btn-primary d-flex align-items-center gap-1"
                                           style="border-radius:.35rem; font-size:.75rem; color: #ffffff; font-weight: 600; background: #0958a3; border-color: #0958a3; padding: 3px 10px;">
                                            <i class="icon-mdi-eye-outline font-size-12"></i>
                                            <span>View Profile</span>
                                        </a>
                                        <a href="{{ route('customerpricing', $customerdetails->id) }}"
                                           class="btn btn-xs btn-success d-flex align-items-center gap-1"
                                           style="border-radius:.35rem; font-size:.75rem; color: #ffffff; font-weight: 600; background: #10b981; border-color: #10b981; padding: 3px 10px;">
                                            <i class="icon-mdi-tag-outline font-size-12"></i>
                                            <span>Pricing</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="badge {{ $statusCls }}" style="font-size:.72rem; padding: 0.2rem 0.5rem;">{{ $statusLbl }}</span>
                                    @if($customerdetails->account_type == 2)
                                        <span class="badge bg-light text-dark border" style="font-size:.72rem; padding: 0.2rem 0.5rem;">Corporate</span>
                                    @elseif($customerdetails->account_type == 0)
                                        <span class="badge bg-light text-dark border" style="font-size:.72rem; padding: 0.2rem 0.5rem;">Individual</span>
                                    @endif
                                    @if($customerdetails->company)
                                        <span style="font-size:.78rem; color: #64748b;">
                                            <i class="icon-mdi-domain me-1"></i>{{ $customerdetails->company }}
                                        </span>
                                    @endif
                                    @if($customerdetails->email)
                                        <span style="font-size:.78rem; color: #64748b;">
                                            <i class="icon-mdi-email-outline me-1"></i>{{ $customerdetails->email }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Right: Stats Widgets -->
                        <div class="col-lg-5 col-md-12 d-flex flex-wrap align-items-center gap-2 justify-content-lg-end">
                            <!-- Orders Count -->
                            <div class="d-flex align-items-center gap-2 px-2.5 py-1.5" style="border-radius: 8px; min-width:95px; border: 1px solid #f1f5f9; background:#fafafa;">
                                <span class="d-inline-flex align-items-center justify-content-center rounded" style="width: 1.8rem; height: 1.8rem; background: rgba(9, 88, 163, 0.08); color: #0958a3;">
                                    <i class="icon-mdi-cart-outline font-size-14"></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.62rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Orders</div>
                                    <div class="fw-bold font-size-13 mt-0.5" style="color: #0f172a; line-height:1.2;">{{ $totalOrders }}</div>
                                </div>
                            </div>

                            <!-- Total Spent -->
                            <div class="d-flex align-items-center gap-2 px-2.5 py-1.5" style="border-radius: 8px; min-width:95px; border: 1px solid #f1f5f9; background:#fafafa;">
                                <span class="d-inline-flex align-items-center justify-content-center rounded" style="width: 1.8rem; height: 1.8rem; background: rgba(16, 185, 129, 0.08); color: #10b981;">
                                    <i class="icon-mdi-currency-usd font-size-14"></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.62rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Spent</div>
                                    <div class="fw-bold font-size-13 mt-0.5" style="color: #0f172a; line-height:1.2;">{{ $totalSpent > 0 ? '$'.number_format($totalSpent,2) : '—' }}</div>
                                </div>
                            </div>

                            <!-- Last Order -->
                            <div class="d-flex align-items-center gap-2 px-2.5 py-1.5" style="border-radius: 8px; min-width:95px; border: 1px solid #f1f5f9; background:#fafafa;">
                                <span class="d-inline-flex align-items-center justify-content-center rounded" style="width: 1.8rem; height: 1.8rem; background: rgba(245, 158, 11, 0.08); color: #f59e0b;">
                                    <i class="icon-mdi-calendar-check-outline font-size-14"></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.62rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Last Order</div>
                                    <div class="fw-bold font-size-13 mt-0.5" style="color: #0f172a; line-height:1.2;">
                                        {{ $latestOrder ? \Carbon\Carbon::parse($latestOrder->created_at)->format('M d, Y') : '—' }}
                                    </div>
                                </div>
                            </div>

                            <!-- Member Since -->
                            <div class="d-flex align-items-center gap-2 px-2.5 py-1.5" style="border-radius: 8px; min-width:95px; border: 1px solid #f1f5f9; background:#fafafa;">

                                <div style="color: #64748b; font-size:.62rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Member Since
                                    {{ $customerdetails->created_at ? $customerdetails->created_at->format('M d, Y') : '—' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modern Tabs Navigation --}}
                <div class="px-3 pt-2 bg-white">
                    <ul class="nav nav-tabs nav-tabs-custom border-0 mb-0" id="editTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active py-2.5 px-3 fw-semibold d-inline-flex align-items-center gap-1.5" id="tab-basic" data-bs-toggle="tab" href="#pane-basic" role="tab">
                                <i class="icon-mdi-account-edit-outline font-size-16"></i>
                                <span>Basic Information</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2.5 px-3 fw-semibold d-inline-flex align-items-center gap-1.5" id="tab-address" data-bs-toggle="tab" href="#pane-address" role="tab">
                                <i class="icon-mdi-map-marker-outline font-size-16"></i>
                                <span>Addresses</span>
                                <span class="badge badge-soft-primary ms-1">{{ ($billingAddresses->count() + $shippingAddresses->count()) }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2.5 px-3 fw-semibold d-inline-flex align-items-center gap-1.5" id="tab-contacts" data-bs-toggle="tab" href="#pane-contacts" role="tab">
                                <i class="icon-mdi-account-group-outline font-size-16"></i>
                                <span>Contacts</span>
                                <span class="badge badge-soft-primary ms-1">{{ $customerContacts->count() }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2.5 px-3 fw-semibold d-inline-flex align-items-center gap-1.5" id="tab-password" data-bs-toggle="tab" href="#pane-password" role="tab">
                                <i class="icon-mdi-lock-outline font-size-16"></i>
                                <span>Password</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2.5 px-3 fw-semibold d-inline-flex align-items-center gap-1.5" id="tab-orders" data-bs-toggle="tab" href="#pane-orders" role="tab">
                                <i class="icon-mdi-cart-outline font-size-16"></i>
                                <span>Order History</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2.5 px-3 fw-semibold d-inline-flex align-items-center gap-1.5" id="tab-quotes" data-bs-toggle="tab" href="#pane-quotes" role="tab">
                                <i class="icon-mdi-file-document-outline font-size-16"></i>
                                <span>Quotes</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- ─── Alerts ─────────────────────────────────────────────────────── --}}
    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3 mb-0" role="alert" style="border-radius:.5rem;">
            <i class="icon-mdi-check-circle-outline me-1"></i>
            <strong>{{ $message }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible fade show mt-3 mb-0" role="alert" style="border-radius:.5rem;">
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

    {{-- ─── Tab Content ────────────────────────────────────────────────── --}}
    <div class="row">
        <div class="col-12">
            <div class="tab-content" id="editTabContent">

                {{-- ══ TAB 1: Basic Info ══════════════════════════════════ --}}
                <div class="tab-pane fade show active" id="pane-basic" role="tabpanel">
                    <div class="card border shadow-sm" style="border-top:none;border-radius:0 0 .75rem .75rem;">
                        <div class="card-body p-4">
                            <form id="edit-basic-form" action="{{ route('updatecustomer', $customerdetails->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="cid" value="{{ $customerdetails->id }}">

                                <div class="row g-4">
                                    {{-- Left: Contact & Profile --}}
                                    <div class="col-md-6 border-end-md">
                                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                            <span class="rounded d-inline-flex align-items-center justify-content-center"
                                                  style="width:1.6rem;height:1.6rem;background:rgba(9,88,163,.1);color:#0958a3;">
                                                <i class="icon-mdi-account-details-outline font-size-13"></i>
                                            </span>
                                            <h6 class="mb-0 fw-bold" style="color:#0f172a; font-size:.9rem;">Identity & Contact</h6>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small text-secondary" for="name">
                                                Full Name <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                                    <i class="icon-mdi-account-outline"></i>
                                                </span>
                                                <input id="name" name="name" type="text" class="form-control border-start-0 ps-0 bg-light"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $customerdetails->name }}" readonly>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small text-secondary" for="email">
                                                Email Address <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                                    <i class="icon-mdi-email-outline"></i>
                                                </span>
                                                <input id="email" name="email" type="email" class="form-control border-start-0 ps-0"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $customerdetails->email }}" required>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small text-secondary" for="phoneno">Phone Number</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                                    <i class="icon-mdi-phone-outline"></i>
                                                </span>
                                                <input id="phoneno" name="phoneno" type="text" class="form-control border-start-0 ps-0"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $customerdetails->phoneno }}">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small text-secondary" for="company">Company Name</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                                    <i class="icon-mdi-domain"></i>
                                                </span>
                                                <input id="company" name="company" type="text" class="form-control border-start-0 ps-0"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $customerdetails->company }}">
                                            </div>
                                        </div>

                                        <div class="row g-2">
                                            <div class="col-sm-6 mb-3">
                                                <label class="form-label fw-semibold small text-secondary" for="city">City</label>
                                                <input id="city" name="city" type="text" class="form-control"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $customerdetails->city }}">
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label class="form-label fw-semibold small text-secondary" for="province">Province</label>
                                                <input id="province" name="province" type="text" class="form-control"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $customerdetails->province }}">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small text-secondary" for="spire_salesperson">Salesperson</label>
                                            <input id="spire_salesperson" type="text" class="form-control bg-light"
                                                   style="border-color:#cbd5e1;"
                                                   value="{{ $customerdetails->spire_salesperson }}" readonly>
                                            <small class="customer-field-help">Synced from Spire.</small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small text-secondary" for="customer_id">Customer ID</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                                    <i class="icon-mdi-identifier"></i>
                                                </span>
                                                <input id="customer_id" name="customer_id" type="text" class="form-control border-start-0 ps-0 bg-light"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $customerdetails->customer_id }}" readonly>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small text-secondary" for="target_product">Target Product</label>
                                            <input type="hidden" name="target_product_present" value="1">
                                            <select id="target_product" name="target_product[]" class="form-select" multiple
                                                    data-placeholder="Type at least 2 characters to search products"
                                                    style="border-color:#cbd5e1;">
                                                @foreach($selectedTargetProducts as $product)
                                                    <option value="{{ $product->id }}" selected>{{ $product->productname }}</option>
                                                @endforeach
                                                @foreach($legacyTargetProducts as $legacyTargetProduct)
                                                    <option value="legacy:{{ $legacyTargetProduct }}" selected>{{ $legacyTargetProduct }}</option>
                                                @endforeach
                                            </select>
                                            <small class="customer-field-help">Search by product name after typing at least 2 characters. You can select multiple products.</small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small text-secondary" for="products_sold">Products Sold</label>
                                            <input type="hidden" name="products_sold_present" value="1">
                                            <select id="products_sold" name="products_sold[]" class="form-select" multiple
                                                    data-placeholder="Type at least 2 characters to search products"
                                                    style="border-color:#cbd5e1;">
                                                @foreach($selectedSoldProducts as $product)
                                                    <option value="{{ $product->id }}" selected>{{ $product->productname }}</option>
                                                @endforeach
                                                @foreach($legacySoldProducts as $legacyProduct)
                                                    <option value="legacy:{{ $legacyProduct }}" selected>{{ $legacyProduct }}</option>
                                                @endforeach
                                            </select>
                                            <small class="customer-field-help">Select the products this customer has purchased.</small>
                                        </div>


                                    </div>

                                    {{-- Right: Classification & Terms --}}
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                            <span class="rounded d-inline-flex align-items-center justify-content-center"
                                                  style="width:1.6rem;height:1.6rem;background:rgba(9,88,163,.1);color:#0958a3;">
                                                <i class="icon-mdi-cog-outline font-size-13"></i>
                                            </span>
                                            <h6 class="mb-0 fw-bold" style="color:#0f172a; font-size:.9rem;">Account Classification</h6>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small text-secondary" for="customerno">Customer Code / Number</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                                    #
                                                </span>
                                                <input id="customerno" type="text" class="form-control border-start-0 ps-0 bg-light"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $customerdetails->customerno }}" readonly>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small text-secondary">Customer Type</label>
                                            <select id="customertype" class="form-select" name="customertype" style="border-color:#cbd5e1;">
                                                <option value="">None (Standard)</option>
                                                @foreach ($customertypes as $customertype)
                                                    <option value="{{ $customertype->id }}"
                                                        {{ $customerdetails->customertype == $customertype->id ? 'selected' : '' }}>
                                                        {{ $customertype->ctname }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small text-secondary" for="parent_name">Parent</label>
                                            <input id="parent_name" name="parent_name" type="text" class="form-control"
                                                   style="border-color:#cbd5e1;"
                                                   value="{{ $customerdetails->parent_name }}">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small text-secondary">Industry Types</label>
                                            <select id="applications" class="form-select select2-multiple" name="applications[]" multiple style="border-color:#cbd5e1;">
                                                @foreach($applications as $application)
                                                    <option value="{{ $application->id }}"
                                                        {{ in_array($application->id, $customerApplications ?? []) ? 'selected' : '' }}>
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
                                                    <option value="{{ $segmentOption }}"
                                                        {{ $customerdetails->segment === $segmentOption ? 'selected' : '' }}>
                                                        {{ $segmentOption }}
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
                                                    <input id="discount" name="discount" type="number" step="0.01" class="form-control border-start-0 ps-0"
                                                           style="border-color:#cbd5e1;"
                                                           value="{{ $customerdetails->discount }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <label class="form-label fw-semibold small text-secondary">Status <span class="text-danger">*</span></label>
                                                <select class="form-select" name="status" style="border-color:#cbd5e1;">
                                                    <option value="1" {{ $customerdetails->status == 1 ? 'selected' : '' }}>🟢 Active</option>
                                                    <option value="2" {{ $customerdetails->status == 2 ? 'selected' : '' }}>🟡 Pending</option>
                                                    <option value="0" {{ $customerdetails->status == 0 ? 'selected' : '' }}>🔴 Inactive</option>
                                                </select>
                                            </div>
                                        </div>

                                        {{-- Credit Approval Toggle (Form Submit) --}}
                                        <div class="mb-2">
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
                                                           {{ $customerdetails->is_credit_approve === 'approved' ? 'checked' : '' }}>
                                                </div>
                                                <div>
                                                    <span id="credit-approve-label"
                                                          class="badge {{ $customerdetails->is_credit_approve === 'approved' ? 'badge-soft-success' : 'badge-soft-warning' }}"
                                                          style="font-size:.78rem;">
                                                        {{ $customerdetails->is_credit_approve === 'approved' ? 'Credit Approved' : 'Pending Approval' }}
                                                    </span>
                                                    <div class="small text-muted mt-1" id="credit-approve-hint">
                                                        @if($customerdetails->is_credit_approve === 'approved')
                                                            Customer can pay via Purchase Order.
                                                        @else
                                                            Customer must pay via card at checkout.
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small text-secondary" for="plan_notes">Plan / Notes</label>
                                            <textarea id="plan_notes" name="plan_notes" rows="3" class="form-control"
                                                      style="border-color:#cbd5e1;">{{ $customerdetails->plan_notes }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex gap-2 pt-3 mt-3 border-top form-actions">
                                    <button type="submit" class="btn btn-primary px-4 py-2 d-flex align-items-center gap-1.5"
                                            style="background: #0958a3; border-color: #0958a3; font-weight: 600; border-radius: 6px;">
                                        <i class="icon-mdi-content-save-outline font-size-15"></i>
                                        <span>Save Changes</span>
                                    </button>
                                    <a href="{{ route('allcustomers') }}" class="btn btn-light border px-3 py-2"
                                       style="border-radius: 6px; font-weight: 500; color: #475569;">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- ══ TAB 2: Addresses & Contacts ══════════════════════════ --}}
                <div class="tab-pane fade" id="pane-address" role="tabpanel">
                    <div class="card border shadow-sm" style="border-top:none;border-radius:0 0 .75rem .75rem;">
                        <div class="card-body p-4">

                            {{-- Toolbar --}}
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-3 border-bottom">
                                <div>
                                    <h6 class="mb-0 fw-bold" style="color:#0f172a;">Billing & Shipping Addresses</h6>
                                    <small class="text-muted">Manage billing and shipping addresses or sync from Spire.</small>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 btn-open-address-modal"
                                            data-type="billing">
                                        <i class="icon-mdi-plus font-size-14"></i>
                                        <span>Add Billing Address</span>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1 btn-open-address-modal"
                                            data-type="shipping">
                                        <i class="icon-mdi-plus font-size-14"></i>
                                        <span>Add Shipping Address</span>
                                    </button>
                                    @if(!empty($customerdetails->customerno))
                                        <button type="button"
                                                class="btn btn-sm btn-info d-inline-flex align-items-center gap-1 btn-sync-customer-spire-contacts"
                                                data-url="{{ route('admin.customer.sync.spire.contacts', $customerdetails->id) }}"
                                                data-hash="#pane-address">
                                            <i class="icon-mdi-refresh font-size-14"></i>
                                            <span>Sync from Spire</span>
                                        </button>
                                    @endif
                                </div>
                            </div>

                            {{-- Billing & Shipping Columns --}}
                            <div class="row g-4">
                                {{-- Billing Addresses --}}
                                <div class="col-lg-6 border-end-md">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="badge badge-soft-primary rounded-pill py-1 px-2.5 d-inline-flex align-items-center gap-1" style="font-size:.78rem;">
                                            <i class="icon-mdi-credit-card-outline"></i>
                                            <span>Billing Addresses ({{ $billingAddresses->count() }})</span>
                                        </span>
                                    </div>

                                    @if($billingAddresses->isEmpty())
                                        <div class="border rounded-3 p-3 text-muted small bg-light">
                                            No billing address added yet. Click <strong>Add Billing Address</strong> above to create one.
                                        </div>
                                    @else
                                        <div class="d-flex flex-column gap-2">
                                            @foreach($billingAddresses as $addr)
                                                @php
                                                    $provLabel = $provinceNames[$addr->province_id] ?? $addr->province_id;
                                                    $countryLabel = $countryNames[$addr->country_id] ?? $addr->country_id;
                                                    $fullName = trim(($addr->firstname ?? '') . ' ' . ($addr->lastname ?? ''));
                                                @endphp
                                                <div class="border rounded-3 p-3 position-relative" style="background:#ffffff;">
                                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                                        <div class="d-flex flex-wrap align-items-center gap-1">
                                                            @if((int) $addr->is_default === 1)
                                                                <span class="badge badge-soft-success">Default</span>
                                                            @endif
                                                            @if($addr->spire_address_id)
                                                                <span class="badge badge-soft-info">Spire</span>
                                                            @endif
                                                            @if($addr->company_name)
                                                                <strong class="text-dark">{{ $addr->company_name }}</strong>
                                                            @elseif($fullName !== '')
                                                                <strong class="text-dark">{{ $fullName }}</strong>
                                                            @endif
                                                        </div>
                                                        <div class="d-inline-flex gap-1 flex-shrink-0">
                                                            @if((int) $addr->is_default !== 1)
                                                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 btn-default-address"
                                                                        style="font-size:.72rem;"
                                                                        data-url="{{ route('admin.customer.addresses.default', [$customerdetails->id, $addr->id]) }}"
                                                                        title="Set as Default">
                                                                    Default
                                                                </button>
                                                            @endif
                                                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 btn-edit-address"
                                                                    data-address='@json($addr)'
                                                                    data-update-url="{{ route('admin.customer.addresses.update', [$customerdetails->id, $addr->id]) }}"
                                                                    title="Edit Address">
                                                                <i class="icon-pencil-alt"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-delete-address"
                                                                    data-url="{{ route('admin.customer.addresses.destroy', [$customerdetails->id, $addr->id]) }}"
                                                                    title="Delete Address">
                                                                <i class="icon-mdi-delete-outline"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    @if($addr->company_name && $fullName !== '')
                                                        <div class="small fw-semibold text-secondary">{{ $fullName }}</div>
                                                    @endif
                                                    <div class="small text-body mt-1">
                                                        @if($addr->address1)<div>{{ $addr->address1 }}</div>@endif
                                                        @if($addr->address2)<div>{{ $addr->address2 }}</div>@endif
                                                        <div>
                                                            {{ implode(', ', array_filter([$addr->city, $provLabel, $addr->zipcode])) }}
                                                            @if($countryLabel) &middot; {{ $countryLabel }} @endif
                                                        </div>
                                                    </div>
                                                    @if($addr->phone || $addr->fax || $addr->email)
                                                        <div class="small text-muted mt-1 pt-1 border-top d-flex flex-wrap gap-3">
                                                            @if($addr->phone)<span><i class="icon-mdi-phone-outline me-1"></i>{{ $addr->phone }}</span>@endif
                                                            @if($addr->fax)<span><strong>Fax:</strong> {{ $addr->fax }}</span>@endif
                                                            @if($addr->email)<span><i class="icon-mdi-email-outline me-1"></i>{{ $addr->email }}</span>@endif
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                {{-- Shipping Addresses --}}
                                <div class="col-lg-6">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="badge badge-soft-success rounded-pill py-1 px-2.5 d-inline-flex align-items-center gap-1" style="font-size:.78rem;">
                                            <i class="icon-mdi-truck-outline"></i>
                                            <span>Shipping Addresses ({{ $shippingAddresses->count() }})</span>
                                        </span>
                                    </div>

                                    @if($shippingAddresses->isEmpty())
                                        <div class="border rounded-3 p-3 text-muted small bg-light">
                                            No shipping address added yet. Click <strong>Add Shipping Address</strong> above to create one.
                                        </div>
                                    @else
                                        <div class="d-flex flex-column gap-2">
                                            @foreach($shippingAddresses as $addr)
                                                @php
                                                    $provLabel = $provinceNames[$addr->province_id] ?? $addr->province_id;
                                                    $countryLabel = $countryNames[$addr->country_id] ?? $addr->country_id;
                                                    $fullName = trim(($addr->firstname ?? '') . ' ' . ($addr->lastname ?? ''));
                                                @endphp
                                                <div class="border rounded-3 p-3 position-relative" style="background:#ffffff;">
                                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                                        <div class="d-flex flex-wrap align-items-center gap-1">
                                                            @if((int) $addr->is_default === 1)
                                                                <span class="badge badge-soft-success">Default</span>
                                                            @endif
                                                            @if($addr->spire_address_id)
                                                                <span class="badge badge-soft-info">Spire</span>
                                                            @endif
                                                            @if($addr->ship_id)
                                                                <span class="badge bg-light text-dark border">{{ $addr->ship_id }}</span>
                                                            @endif
                                                            @if($addr->company_name)
                                                                <strong class="text-dark">{{ $addr->company_name }}</strong>
                                                            @elseif($fullName !== '')
                                                                <strong class="text-dark">{{ $fullName }}</strong>
                                                            @endif
                                                        </div>
                                                        <div class="d-inline-flex gap-1 flex-shrink-0">
                                                            @if((int) $addr->is_default !== 1)
                                                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 btn-default-address"
                                                                        style="font-size:.72rem;"
                                                                        data-url="{{ route('admin.customer.addresses.default', [$customerdetails->id, $addr->id]) }}"
                                                                        title="Set as Default">
                                                                    Default
                                                                </button>
                                                            @endif
                                                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 btn-edit-address"
                                                                    data-address='@json($addr)'
                                                                    data-update-url="{{ route('admin.customer.addresses.update', [$customerdetails->id, $addr->id]) }}"
                                                                    title="Edit Address">
                                                                <i class="icon-pencil-alt"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-delete-address"
                                                                    data-url="{{ route('admin.customer.addresses.destroy', [$customerdetails->id, $addr->id]) }}"
                                                                    title="Delete Address">
                                                                <i class="icon-mdi-delete-outline"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    @if($addr->company_name && $fullName !== '')
                                                        <div class="small fw-semibold text-secondary">{{ $fullName }}</div>
                                                    @endif
                                                    <div class="small text-body mt-1">
                                                        @if($addr->address1)<div>{{ $addr->address1 }}</div>@endif
                                                        @if($addr->address2)<div>{{ $addr->address2 }}</div>@endif
                                                        <div>
                                                            {{ implode(', ', array_filter([$addr->city, $provLabel, $addr->zipcode])) }}
                                                            @if($countryLabel) &middot; {{ $countryLabel }} @endif
                                                        </div>
                                                    </div>
                                                    @if($addr->phone || $addr->fax || $addr->email)
                                                        <div class="small text-muted mt-1 pt-1 border-top d-flex flex-wrap gap-3">
                                                            @if($addr->phone)<span><i class="icon-mdi-phone-outline me-1"></i>{{ $addr->phone }}</span>@endif
                                                            @if($addr->fax)<span><strong>Fax:</strong> {{ $addr->fax }}</span>@endif
                                                            @if($addr->email)<span><i class="icon-mdi-email-outline me-1"></i>{{ $addr->email }}</span>@endif
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- ══ TAB 2B: Contacts ══════════════════════════════════ --}}
                <div class="tab-pane fade" id="pane-contacts" role="tabpanel">
                    <div class="card border shadow-sm" style="border-top:none;border-radius:0 0 .75rem .75rem;">
                        <div class="card-body p-4">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-3 border-bottom">
                                <div>
                                    <h6 class="mb-0 fw-bold" style="color:#0f172a;">Contacts ({{ $customerContacts->count() }})</h6>
                                    <small class="text-muted">Contacts imported from Spire for this customer.</small>
                                </div>
                                @if(!empty($customerdetails->customerno))
                                    <button type="button"
                                            class="btn btn-sm btn-info d-inline-flex align-items-center gap-1 btn-sync-customer-spire-contacts"
                                            data-url="{{ route('admin.customer.sync.spire.contacts', $customerdetails->id) }}"
                                            data-hash="#pane-contacts">
                                        <i class="icon-mdi-refresh font-size-14"></i>
                                        <span>Sync from Spire</span>
                                    </button>
                                @endif
                            </div>

                            @if($customerContacts->isEmpty())
                                <div class="text-center text-muted py-5">
                                    <i class="icon-mdi-account-group-outline font-size-18 d-block mb-2"></i>
                                    No contacts imported yet.
                                </div>
                            @else
                                <div class="table-responsive border rounded-3">
                                    <table class="table table-sm align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Name</th>
                                                <th>Contact Type</th>
                                                <th>Phone</th>
                                                <th>Cellphone</th>
                                                <th>Fax</th>
                                                <th>Email</th>
                                                <th>Address</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($customerContacts as $contact)
                                                <tr>
                                                    <td class="fw-semibold">{{ $contact->name ?: '—' }}</td>
                                                    <td>
                                                        @if($contact->contact_type)
                                                            <span class="badge bg-light text-dark border">{{ $contact->contact_type }}</span>
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $contact->phone ?: '—' }}</td>
                                                    <td>{{ $contact->cell ?: '—' }}</td>
                                                    <td>{{ $contact->fax ?: '—' }}</td>
                                                    <td>
                                                        @if($contact->email)
                                                            <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($contact->address_type === 'shipping')
                                                            <span class="badge badge-soft-success">Shipping{{ $contact->ship_id ? ' · ' . $contact->ship_id : '' }}</span>
                                                        @else
                                                            <span class="badge badge-soft-primary">Billing</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- ══ TAB 3: Password ══════════════════════════════════ --}}
                <div class="tab-pane fade" id="pane-password" role="tabpanel">
                    <div class="card border shadow-sm" style="border-top:none;border-radius:0 0 .75rem .75rem;">
                        <div class="card-body p-4">
                            <form id="edit-password-form" action="{{ route('updatecustomer', $customerdetails->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="cid" value="{{ $customerdetails->id }}">
                                <input type="hidden" name="name" value="{{ $customerdetails->name }}">
                                <input type="hidden" name="email" value="{{ $customerdetails->email }}">
                                <input type="hidden" name="status" value="{{ $customerdetails->status }}">

                                <div class="row">
                                    <div class="col-md-6 col-lg-5">
                                        <div class="p-2.5 px-3 mb-3" style="background:#f8fafc; border:1px solid #e2e8f0; font-size:.82rem; color:#475569;">
                                            <i class="icon-mdi-information-outline text-primary me-1"></i>
                                            Leave password fields blank if you do not wish to change the customer's password.
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small text-secondary" for="metatitlepwd">New Password</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                                    <i class="icon-mdi-lock-outline"></i>
                                                </span>
                                                <input id="metatitlepwd" name="new_password" type="password"
                                                       class="form-control border-start-0 border-end-0 ps-0"
                                                       style="border-color:#cbd5e1;"
                                                       placeholder="Enter new password">
                                                <button type="button" class="input-group-text bg-white border-start-0 toggle-password-btn text-muted"
                                                        style="border-color:#cbd5e1;" data-target="#metatitlepwd">
                                                    <i class="icon-mdi-eye-outline"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small text-secondary" for="metatitlecpwd">Confirm New Password</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted" style="border-color:#cbd5e1;">
                                                    <i class="icon-mdi-lock-check-outline"></i>
                                                </span>
                                                <input id="metatitlecpwd" name="new_password_confirmation" type="password"
                                                       class="form-control border-start-0 border-end-0 ps-0"
                                                       style="border-color:#cbd5e1;"
                                                       placeholder="Confirm new password">
                                                <button type="button" class="input-group-text bg-white border-start-0 toggle-password-btn text-muted"
                                                        style="border-color:#cbd5e1;" data-target="#metatitlecpwd">
                                                    <i class="icon-mdi-eye-outline"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="d-flex gap-2 pt-2 mt-3 border-top form-actions">
                                            <button type="submit" class="btn btn-primary d-flex align-items-center gap-1.5"
                                                    style="background: #0958a3; border-color: #0958a3; font-weight: 600; border-radius: 6px;">
                                                <i class="icon-mdi-lock-reset font-size-15"></i>
                                                <span>Update Password</span>
                                            </button>
                                            <a href="{{ route('allcustomers') }}" class="btn btn-light border"
                                               style="border-radius: 6px; font-weight: 500; color: #475569;">Cancel</a>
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
                                <select class="form-select form-select-sm" id="orders-status-filter" style="width:auto;min-width:130px; border-color: #cbd5e1; height: 36px; border-radius: 6px;">
                                    <option value="all">All Status</option>
                                    @foreach(\App\Models\OrderStatus::optionsForSelect() as $code => $label)
                                    <option value="{{ $code }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="input-group" style="width:auto;">
                                    <span class="input-group-text bg-white text-muted border-end-0" style="border-color: #cbd5e1;"><i class="icon-mdi-calendar-range"></i></span>
                                    <input type="text" class="form-control border-start-0 border-end-0" id="orders-start-date" placeholder="Start" style="border-color: #cbd5e1; width:85px; text-align:center; height:36px;" readonly>
                                    <span class="input-group-text bg-white text-muted border-start-0 border-end-0" style="border-color: #cbd5e1;">&ndash;</span>
                                    <input type="text" class="form-control border-start-0" id="orders-end-date" placeholder="End" style="border-color: #cbd5e1; width:85px; text-align:center; height:36px;" readonly>
                                </div>
                                <button class="btn btn-primary d-flex align-items-center gap-1 px-3" id="orders-filter-btn"
                                        style="background: #0958a3; border-color: #0958a3; height: 36px; border-radius: 6px; font-weight: 600;">
                                    <i class="icon-mdi-filter-variant font-size-14"></i>
                                    <span>Filter</span>
                                </button>
                                <button class="btn btn-light border px-3" id="orders-reset-btn"
                                        style="height: 36px; border-radius: 6px; font-weight: 500; color: #475569;">Reset</button>
                            </div>
                            <div class="table-responsive">
                                <table id="customer-orders-datatable" class="table table-bordered dt-responsive nowrap w-100 align-middle">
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
                                <select class="form-select form-select-sm" id="quotes-status-filter" style="width:auto;min-width:130px; border-color: #cbd5e1; height: 36px; border-radius: 6px;">
                                    <option value="all">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="quoted">Quoted</option>
                                </select>
                                <div class="input-group" style="width:auto;">
                                    <span class="input-group-text bg-white text-muted border-end-0" style="border-color: #cbd5e1;"><i class="icon-mdi-calendar-range"></i></span>
                                    <input type="text" class="form-control border-start-0 border-end-0" id="quotes-start-date" placeholder="Start" style="border-color: #cbd5e1; width:85px; text-align:center; height:36px;" readonly>
                                    <span class="input-group-text bg-white text-muted border-start-0 border-end-0" style="border-color: #cbd5e1;">&ndash;</span>
                                    <input type="text" class="form-control border-start-0" id="quotes-end-date" placeholder="End" style="border-color: #cbd5e1; width:85px; text-align:center; height:36px;" readonly>
                                </div>
                                <button class="btn btn-primary d-flex align-items-center gap-1 px-3" id="quotes-filter-btn"
                                        style="background: #0958a3; border-color: #0958a3; height: 36px; border-radius: 6px; font-weight: 600;">
                                    <i class="icon-mdi-filter-variant font-size-14"></i>
                                    <span>Filter</span>
                                </button>
                                <button class="btn btn-light border px-3" id="quotes-reset-btn"
                                        style="height: 36px; border-radius: 6px; font-weight: 500; color: #475569;">Reset</button>
                            </div>
                            <div class="table-responsive">
                                <table id="quote-datatable" class="table table-bordered dt-responsive nowrap w-100 align-middle">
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

{{-- ─── Add / Edit Billing or Shipping Address Modal ─────────────────── --}}
<div class="modal fade" id="customerAddressModal" tabindex="-1" aria-labelledby="customerAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="customer-address-modal-form" method="POST" action="{{ route('admin.customer.addresses.store', $customerdetails->id) }}">
                @csrf
                <input type="hidden" name="_method" id="addr_form_method" value="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="customerAddressModalLabel">Add Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="addr_type">Address Type <span class="text-danger">*</span></label>
                            <select id="addr_type" name="address_type" class="form-select form-select-sm" required>
                                <option value="billing">Billing Address</option>
                                <option value="shipping">Shipping Address</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="addr_ship_id">Ship ID / Location Code</label>
                            <input id="addr_ship_id" name="ship_id" type="text" class="form-control form-control-sm" placeholder="Optional (e.g. MAIN, WHSE)">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="addr_firstname">First Name</label>
                            <input id="addr_firstname" name="firstname" type="text" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="addr_lastname">Last Name</label>
                            <input id="addr_lastname" name="lastname" type="text" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small" for="addr_company_name">Company Name</label>
                            <input id="addr_company_name" name="company_name" type="text" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small" for="addr_address1">Address Line 1 <span class="text-danger">*</span></label>
                            <input id="addr_address1" name="address1" type="text" class="form-control form-control-sm" placeholder="Street address, P.O. box" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small" for="addr_address2">Address Line 2</label>
                            <input id="addr_address2" name="address2" type="text" class="form-control form-control-sm" placeholder="Apartment, suite, unit, building">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="addr_city">City <span class="text-danger">*</span></label>
                            <input id="addr_city" name="city" type="text" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="addr_zipcode">Zip / Postal Code <span class="text-danger">*</span></label>
                            <input id="addr_zipcode" name="zipcode" type="text" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="addr_country_id">Country <span class="text-danger">*</span></label>
                            <select id="addr_country_id" name="country_id" class="form-select form-select-sm" required>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}">{{ $country->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="addr_province_id">State / Province</label>
                            <select id="addr_province_id" name="province_id" class="form-select form-select-sm">
                                <option value="">Select State / Province</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small" for="addr_phone">Phone</label>
                            <input id="addr_phone" name="phone" type="text" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small" for="addr_fax">Fax</label>
                            <input id="addr_fax" name="fax" type="text" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small" for="addr_email">Email</label>
                            <input id="addr_email" name="email" type="email" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="addr_is_default" name="is_default">
                                <label class="form-check-label small fw-semibold" for="addr_is_default">
                                    Set as default address
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary px-3" id="addr_modal_save_btn" style="background:#0958a3;border-color:#0958a3;">
                        Save Address
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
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
                paginate: { previous: "<i class='icon-mdi-chevron-left'>", next: "<i class='icon-mdi-chevron-right'>" }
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
                    { data: 'total_items', name: 'total_items', orderable: false },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'status', name: 'status', orderable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
                ],
                order: [[3, 'desc']], responsive: true, pageLength: 10,
                language: {
                    paginate: { previous: "<i class='icon-mdi-chevron-left'>", next: "<i class='icon-mdi-chevron-right'>" }
                },
                drawCallback() { $('.dataTables_paginate > .pagination').addClass('pagination-rounded'); }
            });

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
                    beforeSend: () => submitBtn.prop('disabled', true).html('<i class="icon-spinner fa-spin me-1"></i>Sending…'),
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

        $('#tab-orders').on('shown.bs.tab', () => {
            if (!ordersInit) { initOrdersTable(); ordersInit = true; }
            else ordersTable.columns.adjust().responsive.recalc();
        });
        $('#tab-quotes').on('shown.bs.tab', () => {
            if (!quotesInit) { quoteTable.init(); quotesInit = true; }
            else quoteTable.table.columns.adjust().responsive.recalc();
        });

        if (window.location.hash === '#pane-address' || window.location.hash === '#pane-contacts') {
            const tabId = window.location.hash === '#pane-contacts' ? 'tab-contacts' : 'tab-address';
            const targetTab = document.getElementById(tabId);
            if (targetTab && window.bootstrap && bootstrap.Tab) {
                new bootstrap.Tab(targetTab).show();
            } else {
                $('#' + tabId).trigger('click');
            }
        }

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

    /* ─── Credit Approval Switch (UI update only, submitted with form) ── */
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

    /* ─── AJAX Form Submissions ────────────────────────────────────── */
    function submitCustomerEditForm($form, onSuccess) {
        var $btn = $form.find('button[type="submit"]');
        var origHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i> Saving...');

        var formData = new FormData($form[0]);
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
                $btn.prop('disabled', false).html(origHtml);
                if (response.success) {
                    toastr.success(response.message);
                    if (typeof onSuccess === 'function') {
                        onSuccess(response);
                    }
                } else {
                    toastr.error(response.message || 'Failed to update customer');
                }
            },
            error: function (xhr) {
                $btn.prop('disabled', false).html(origHtml);
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function (key, value) {
                        toastr.error(Array.isArray(value) ? value[0] : value);
                    });
                } else {
                    toastr.error(xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred while updating.');
                }
            }
        });
    }

    // Basic Info form submit
    $('#edit-basic-form').on('submit', function (e) {
        e.preventDefault();
        if (typeof $(this).valid === 'function' && !$(this).valid()) {
            return false;
        }
        submitCustomerEditForm($(this), function (res) {
            if (res.customer && res.customer.name) {
                $('.card h4.fw-bold').first().text(res.customer.name);
            }
        });
    });

    /* ─── Billing & Shipping Address CRUD + Spire Contact Sync ────── */
    const allProvinces = @json($provinces->map(fn($p) => ['id' => (string) $p->id, 'country_id' => (string) $p->country_id, 'title' => $p->title])->values());
    const storeAddressUrl = "{{ route('admin.customer.addresses.store', $customerdetails->id) }}";

    function populateProvinceOptions(countryVal, selectedProvince) {
        const $prov = $('#addr_province_id');
        $prov.empty().append('<option value="">Select State / Province</option>');

        const matching = allProvinces.filter(p => p.country_id === String(countryVal || ''));
        matching.forEach(p => {
            $prov.append($('<option>', { value: p.id, text: p.title }));
        });

        if (selectedProvince !== null && selectedProvince !== undefined && String(selectedProvince) !== '') {
            const selStr = String(selectedProvince);
            if ($prov.find(`option[value="${selStr.replace(/"/g, '\\"')}"]`).length === 0) {
                $prov.append($('<option>', { value: selStr, text: selStr }));
            }
            $prov.val(selStr);
        }
    }

    function ensureCountryOption(countryVal) {
        const $country = $('#addr_country_id');
        if (countryVal !== null && countryVal !== undefined && String(countryVal) !== '') {
            const cStr = String(countryVal);
            if ($country.find(`option[value="${cStr.replace(/"/g, '\\"')}"]`).length === 0) {
                $country.append($('<option>', { value: cStr, text: cStr }));
            }
            $country.val(cStr);
        } else {
            $country.val($country.find('option:first').val());
        }
    }

    $('#addr_country_id').on('change', function () {
        populateProvinceOptions($(this).val(), '');
    });

    function reloadOnAddressesTab() {
        if (window.location.hash === '#pane-address') {
            window.location.reload();
        } else {
            window.location.hash = '#pane-address';
            window.location.reload();
        }
    }

    $(document).on('click', '.btn-open-address-modal', function () {
        const type = $(this).data('type') || 'billing';
        const $form = $('#customer-address-modal-form');
        $form[0].reset();
        $form.attr('action', storeAddressUrl);
        $('#addr_form_method').val('POST');
        $('#addr_type').val(type);
        $('#customerAddressModalLabel').text(type === 'shipping' ? 'Add Shipping Address' : 'Add Billing Address');
        ensureCountryOption('1');
        populateProvinceOptions($('#addr_country_id').val(), '');
        $('#customerAddressModal').modal('show');
    });

    $(document).on('click', '.btn-edit-address', function () {
        const addr = $(this).data('address') || {};
        const updateUrl = $(this).data('update-url');
        const $form = $('#customer-address-modal-form');
        $form[0].reset();
        $form.attr('action', updateUrl);
        $('#addr_form_method').val('PUT');
        $('#customerAddressModalLabel').text(addr.address_type === 'shipping' ? 'Edit Shipping Address' : 'Edit Billing Address');

        $('#addr_type').val(addr.address_type || 'billing');
        $('#addr_ship_id').val(addr.ship_id || '');
        $('#addr_firstname').val(addr.firstname || '');
        $('#addr_lastname').val(addr.lastname || '');
        $('#addr_company_name').val(addr.company_name || '');
        $('#addr_address1').val(addr.address1 || '');
        $('#addr_address2').val(addr.address2 || '');
        $('#addr_city').val(addr.city || '');
        $('#addr_zipcode').val(addr.zipcode || '');
        $('#addr_phone').val(addr.phone || '');
        $('#addr_fax').val(addr.fax || '');
        $('#addr_email').val(addr.email || '');
        $('#addr_is_default').prop('checked', parseInt(addr.is_default, 10) === 1);

        ensureCountryOption(addr.country_id || '1');
        populateProvinceOptions($('#addr_country_id').val(), addr.province_id || '');
        $('#customerAddressModal').modal('show');
    });

    $('#customer-address-modal-form').on('submit', function (e) {
        e.preventDefault();
        const $form = $(this);
        submitCustomerEditForm($form, function () {
            $('#customerAddressModal').modal('hide');
            setTimeout(reloadOnAddressesTab, 350);
        });
    });

    $(document).on('click', '.btn-default-address', function () {
        const url = $(this).data('url');
        $.ajax({
            url: url,
            type: 'POST',
            data: { _method: 'PATCH', _token: '{{ csrf_token() }}' },
            success: res => {
                if (res.success) {
                    toastr.success(res.message);
                    setTimeout(reloadOnAddressesTab, 300);
                } else {
                    toastr.error(res.message || 'Could not update default address.');
                }
            },
            error: xhr => toastr.error(xhr.responseJSON?.message || 'Could not update default address.')
        });
    });

    $(document).on('click', '.btn-delete-address', function () {
        const url = $(this).data('url');
        Swal.fire({
            title: 'Delete Address?',
            text: 'Are you sure you want to remove this address?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            confirmButtonText: 'Yes, delete'
        }).then(result => {
            if (!result.isConfirmed) return;
            $.ajax({
                url: url,
                type: 'POST',
                data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
                success: res => {
                    if (res.success) {
                        toastr.success(res.message);
                        setTimeout(reloadOnAddressesTab, 300);
                    } else {
                        toastr.error(res.message || 'Could not delete address.');
                    }
                },
                error: xhr => toastr.error(xhr.responseJSON?.message || 'Could not delete address.')
            });
        });
    });

    $(document).on('click', '.btn-sync-customer-spire-contacts', function () {
        const $btn = $(this);
        const targetHash = $btn.data('hash') || '#pane-address';
        const origHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i> Syncing...');
        $.ajax({
            url: $btn.data('url'),
            type: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: res => {
                if (res.success) {
                    toastr.success(res.message);
                    setTimeout(() => {
                        window.location.hash = targetHash;
                        window.location.reload();
                    }, 400);
                } else {
                    $btn.prop('disabled', false).html(origHtml);
                    toastr.error(res.message || 'Sync failed.');
                }
            },
            error: xhr => {
                $btn.prop('disabled', false).html(origHtml);
                toastr.error(xhr.responseJSON?.message || 'Spire sync failed.');
            }
        });
    });

    // Password form submit
    $('#edit-password-form').on('submit', function (e) {
        e.preventDefault();
        var pwd = $('#metatitlepwd').val();
        var cpwd = $('#metatitlecpwd').val();
        if (!pwd) {
            toastr.warning('Please enter a new password to update.');
            return false;
        }
        if (pwd.length < 6) {
            toastr.error('Password must be at least 6 characters.');
            return false;
        }
        if (pwd !== cpwd) {
            toastr.error('Password confirmation does not match.');
            return false;
        }
        submitCustomerEditForm($(this), function () {
            $('#metatitlepwd').val('');
            $('#metatitlecpwd').val('');
        });
    });
</script>
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\CustomerRequest', '#edit-basic-form') !!}
@endpush
