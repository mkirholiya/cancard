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

                                    <div class="d-inline-flex gap-1 ms-2">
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
                                                <input id="name" name="name" type="text" class="form-control border-start-0 ps-0"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $customerdetails->name }}" required>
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
                                                <input id="customerno" name="customerno" type="text" class="form-control border-start-0 ps-0"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $customerdetails->customerno }}" disabled>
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

                {{-- ══ TAB 2: Address ════════════════════════════════════ --}}
                <div class="tab-pane fade" id="pane-address" role="tabpanel">
                    <div class="card border shadow-sm" style="border-top:none;border-radius:0 0 .75rem .75rem;">
                        <div class="card-body p-4">
                            <form id="edit-address-form" action="{{ route('updatecustomer', $customerdetails->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="cid" value="{{ $customerdetails->id }}">
                                {{-- preserve other required fields --}}
                                <input type="hidden" name="name" value="{{ $customerdetails->name }}">
                                <input type="hidden" name="email" value="{{ $customerdetails->email }}">
                                <input type="hidden" name="status" value="{{ $customerdetails->status }}">



                                <div class="row g-4">
                                    {{-- Billing --}}
                                    <div class="col-md-6 border-end-md">
                                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                            <span class="badge badge-soft-primary rounded-pill p-1 px-2 d-flex align-items-center gap-1" style="font-size:.75rem;">
                                                <i class="icon-mdi-credit-card-outline"></i>
                                                <span>Billing Address</span>
                                            </span>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <label class="form-label small text-secondary mb-1" for="bill_firstname">First Name</label>
                                                <input id="bill_firstname" name="bill_firstname" type="text" class="form-control form-control-sm"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $billingAddress->firstname ?? '' }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small text-secondary mb-1" for="bill_lastname">Last Name</label>
                                                <input id="bill_lastname" name="bill_lastname" type="text" class="form-control form-control-sm"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $billingAddress->lastname ?? '' }}">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label small text-secondary mb-1" for="bill_address1">Address Line 1</label>
                                                <input id="bill_address1" name="bill_address1" type="text" class="form-control form-control-sm"
                                                       style="border-color:#cbd5e1;"
                                                       placeholder="Street address, P.O. box"
                                                       value="{{ $billingAddress->address1 ?? '' }}">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label small text-secondary mb-1" for="bill_address2">Address Line 2</label>
                                                <input id="bill_address2" name="bill_address2" type="text" class="form-control form-control-sm"
                                                       style="border-color:#cbd5e1;"
                                                       placeholder="Apartment, suite, unit, building"
                                                       value="{{ $billingAddress->address2 ?? '' }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small text-secondary mb-1" for="bill_city">City</label>
                                                <input id="bill_city" name="bill_city" type="text" class="form-control form-control-sm"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $billingAddress->city ?? '' }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small text-secondary mb-1" for="bill_state">State / Province</label>
                                                <input id="bill_state" name="bill_state" type="text" class="form-control form-control-sm"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $billingAddress->province_id ?? '' }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small text-secondary mb-1" for="bill_zipcode">Zip / Postal Code</label>
                                                <input id="bill_zipcode" name="bill_zipcode" type="text" class="form-control form-control-sm"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $billingAddress->zipcode ?? '' }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small text-secondary mb-1" for="bill_country">Country</label>
                                                <input id="bill_country" name="bill_country" type="text" class="form-control form-control-sm"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $billingAddress->country_id ?? '' }}">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Shipping --}}
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                            <span class="badge badge-soft-success rounded-pill p-1 px-2 d-flex align-items-center gap-1" style="font-size:.75rem;">
                                                <i class="icon-mdi-truck-outline"></i>
                                                <span>Shipping Address</span>
                                            </span>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <label class="form-label small text-secondary mb-1" for="ship_firstname">First Name</label>
                                                <input id="ship_firstname" name="ship_firstname" type="text" class="form-control form-control-sm"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $shippingAddress->firstname ?? '' }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small text-secondary mb-1" for="ship_lastname">Last Name</label>
                                                <input id="ship_lastname" name="ship_lastname" type="text" class="form-control form-control-sm"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $shippingAddress->lastname ?? '' }}">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label small text-secondary mb-1" for="ship_address1">Address Line 1</label>
                                                <input id="ship_address1" name="ship_address1" type="text" class="form-control form-control-sm"
                                                       style="border-color:#cbd5e1;"
                                                       placeholder="Street address, P.O. box"
                                                       value="{{ $shippingAddress->address1 ?? '' }}">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label small text-secondary mb-1" for="ship_address2">Address Line 2</label>
                                                <input id="ship_address2" name="ship_address2" type="text" class="form-control form-control-sm"
                                                       style="border-color:#cbd5e1;"
                                                       placeholder="Apartment, suite, unit, building"
                                                       value="{{ $shippingAddress->address2 ?? '' }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small text-secondary mb-1" for="ship_city">City</label>
                                                <input id="ship_city" name="ship_city" type="text" class="form-control form-control-sm"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $shippingAddress->city ?? '' }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small text-secondary mb-1" for="ship_state">State / Province</label>
                                                <input id="ship_state" name="ship_state" type="text" class="form-control form-control-sm"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $shippingAddress->province_id ?? '' }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small text-secondary mb-1" for="ship_zipcode">Zip / Postal Code</label>
                                                <input id="ship_zipcode" name="ship_zipcode" type="text" class="form-control form-control-sm"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $shippingAddress->zipcode ?? '' }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small text-secondary mb-1" for="ship_country">Country</label>
                                                <input id="ship_country" name="ship_country" type="text" class="form-control form-control-sm"
                                                       style="border-color:#cbd5e1;"
                                                       value="{{ $shippingAddress->country_id ?? '' }}">
                                            </div>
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

        // Copy Billing to Shipping in Edit view
        $('#copy-billing-to-shipping-edit').on('click', function () {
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

    // Address form submit
    $('#edit-address-form').on('submit', function (e) {
        e.preventDefault();
        submitCustomerEditForm($(this));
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
