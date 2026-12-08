@extends('admin.adminmaster')

@push('styles')
<style>
    #customer-profile-page .card {
        border-radius: .75rem;
    }

    #customer-profile-page .nav-tabs-custom .nav-link {
        border-radius: .5rem .5rem 0 0;
        color: #64748b;
        white-space: nowrap;
    }

    #customer-profile-page .nav-tabs-custom .nav-link.active {
        color: #0958a3;
    }

    #customer-profile-page .nav-tabs-custom .nav-item .nav-link::after {
        bottom: 0;
        height: 2px;
        background: #0958a3;
    }

    #customer-profile-page .profile-field-label {
        color: #0f172a;
        font-weight: 600;
    }

    @media (max-width: 767.98px) {
        #customer-profile-page > .container-fluid {
            padding-left: .5rem;
            padding-right: .5rem;
        }

        #customer-profile-page #profileTabs {
            flex-wrap: nowrap;
            overflow-x: auto;
            overflow-y: hidden;
        }

        #customer-profile-page #profileTabs .nav-item {
            flex: 0 0 auto;
        }
    }
</style>
@endpush

@section('admincontent')
<div id="customer-profile-page">
<div class="container-fluid">

    @php
        $name     = $customerdetails->name ?? $customerdetails->email ?? 'Unknown';
        $initials = collect(explode(' ', trim($name)))->filter()->map(fn($p) => strtoupper($p[0]))->take(2)->implode('');
        $statusMap = [0 => ['badge-soft-danger','Inactive','#ef4444','rgba(239,68,68,.2)'], 1 => ['badge-soft-success','Active','#10b981','rgba(16,185,129,.2)'], 2 => ['badge-soft-warning','Pending','#f59e0b','rgba(245,158,11,.2)']];
        [$statusCls, $statusLbl, $statusDotColor, $statusDotRing] = $statusMap[$customerdetails->status] ?? ['badge-soft-secondary','Unknown','#94a3b8','rgba(148,163,184,.2)'];
    @endphp

    {{-- ═══ Unified Customer Profile Card ════════════════════════════════ --}}
    <div class="row">
        <div class="col-12">
            <div class="card border shadow-sm overflow-hidden" style="border-radius:.75rem; background: #ffffff;">
                {{-- Clean White Banner --}}
                <div class="position-relative border-bottom" style="padding:1.25rem 1.5rem;">

                    {{-- Compact layout --}}
                    <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
                        <!-- Left: Avatar, Name, Badges & Actions -->
                        <div class="d-flex align-items-center gap-3 min-w-0">
                            <div class="d-flex flex-column gap-1 min-w-0">
                                <div class="d-flex align-items-center gap-2 flex-wrap flex-md-nowrap">
                                    <h4 class="mb-0 fw-bold d-inline-flex align-items-center gap-2 text-nowrap" style="font-size:1.3rem; letter-spacing:-.01em; color: #0f172a;">
                                        <span>{{ ucfirst($name) }}</span>
                                        <span class="d-inline-block rounded-circle flex-shrink-0"
                                              style="width:10px; height:10px; background:{{ $statusDotColor }}; box-shadow: 0 0 0 3px {{ $statusDotRing }};"
                                              title="{{ $statusLbl }}"
                                              aria-label="{{ $statusLbl }}"></span>
                                    </h4>

                                    <div class="d-inline-flex align-items-center gap-1 ms-1 flex-nowrap flex-shrink-0">
                                        @can('admin.customers.edit')
                                        <a href="{{ route('editcustomer', $customerdetails->id) }}"
                                           class="btn btn-xs d-inline-flex align-items-center gap-1 text-nowrap"
                                           style="border-radius:.35rem; font-size:.75rem; color: #ffffff; font-weight: 600; background: #0958a3; border-color: #0958a3; padding: 3px 10px;">
                                            <i class="icon-mdi-pencil-outline font-size-12"></i>
                                            <span>Edit</span>
                                        </a>
                                        <a href="{{ route('admin.customer.login-as', $customerdetails->id) }}"
                                           target="_blank"
                                           class="btn btn-xs d-inline-flex align-items-center gap-1 text-nowrap"
                                           style="border-radius:.35rem; font-size:.75rem; color: #ffffff; font-weight: 600; background: #0ea5e9; border-color: #0ea5e9; padding: 3px 10px;"
                                           title="Login as {{ $customerdetails->name ?? $customerdetails->email }}">
                                            <i class="icon-sign-in-alt font-size-12"></i>
                                            <span>Login</span>
                                        </a>
                                        <a href="{{ route('customerpricing', $customerdetails->id) }}"
                                           class="btn btn-xs d-inline-flex align-items-center gap-1 text-nowrap"
                                           style="border-radius:.35rem; font-size:.75rem; color: #ffffff; font-weight: 600; background: #10b981; border-color: #10b981; padding: 3px 10px;">
                                            <i class="icon-mdi-tag-outline font-size-12"></i>
                                            <span>Pricing</span>
                                        </a>
                                        @endcan
                                        <a href="{{ route('allcustomers') }}"
                                           class="btn btn-xs d-inline-flex align-items-center gap-1 text-nowrap"
                                           style="border-radius:.35rem; font-size:.75rem; color: #ffffff; font-weight: 600; background: #64748b; border-color: #64748b; padding: 3px 10px;">
                                            <i class="icon-mdi-arrow-left font-size-12"></i>
                                            <span>Back</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    @if($customerdetails->account_type == 2)
                                        <span class="badge bg-light text-dark border" style="font-size:.72rem; padding: 0.2rem 0.5rem;">Corporate</span>
                                    @elseif($customerdetails->account_type == 0)
                                        <span class="badge bg-light text-dark border" style="font-size:.72rem; padding: 0.2rem 0.5rem;">Individual</span>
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
                        <div class="d-flex flex-wrap flex-xl-nowrap align-items-center gap-3 ms-xl-auto flex-shrink-0">
                            <!-- Orders Count -->
                            <div class="d-flex align-items-center gap-2 text-nowrap">
                                <span class="d-inline-flex align-items-center justify-content-center rounded flex-shrink-0"
                                      style="width: 1.8rem; height: 1.8rem; background: rgba(9, 88, 163, 0.1); color: #0958a3;">
                                    <i class="icon-mdi-cart-outline"></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.65rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Orders</div>
                                    <div class="fw-bold font-size-13 mt-0.5" style="color: #0f172a; line-height:1.2;">{{ $totalOrders }}</div>
                                </div>
                            </div>

                            <!-- Total Spent -->
                            <div class="d-flex align-items-center gap-2 text-nowrap">
                                <span class="d-inline-flex align-items-center justify-content-center rounded flex-shrink-0"
                                      style="width: 1.8rem; height: 1.8rem; background: rgba(16, 185, 129, 0.1); color: #10b981;">
                                    <i class="icon-mdi-currency-usd"></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.65rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Spent</div>
                                    <div class="fw-bold font-size-13 mt-0.5" style="color: #0f172a; line-height:1.2;">{{ $totalSpent > 0 ? '$'.number_format($totalSpent,2) : '—' }}</div>
                                </div>
                            </div>

                            <!-- Last Order -->
                            <div class="d-flex align-items-center gap-2 text-nowrap">
                                <span class="d-inline-flex align-items-center justify-content-center rounded flex-shrink-0"
                                      style="width: 1.8rem; height: 1.8rem; background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                                    <i class="icon-mdi-calendar-check-outline"></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.65rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Last Order</div>
                                    <div class="fw-bold font-size-13 mt-0.5" style="color: #0f172a; line-height:1.2;">
                                        {{ $latestOrder ? \Carbon\Carbon::parse($latestOrder->created_at)->format('M d, Y') : '—' }}
                                    </div>
                                </div>
                            </div>

                            <!-- Member Since -->
                            <div class="d-flex align-items-center gap-2 text-nowrap">
                                <span class="d-inline-flex align-items-center justify-content-center rounded flex-shrink-0"
                                      style="width: 1.8rem; height: 1.8rem; background: rgba(6, 182, 212, 0.1); color: #06b6d4;">
                                    <i class="icon-mdi-clock-outline"></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.65rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Member Since</div>
                                    <div class="fw-bold font-size-13 mt-0.5" style="color: #0f172a; line-height:1.2;">
                                        {{ $customerdetails->created_at ? $customerdetails->created_at->format('M d, Y') : '—' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Tabs inside the card --}}
                <div class="px-3 pt-2 bg-white">
                    <ul class="nav nav-tabs nav-tabs-custom border-0 mb-0" id="profileTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active py-2.5 px-3 fw-semibold d-inline-flex align-items-center gap-1.5" id="tab-overview" data-bs-toggle="tab" href="#pane-overview" role="tab">
                                <i class="icon-mdi-account-edit-outline font-size-16"></i>
                                <span>Basic Information</span>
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
                        <li class="nav-item">
                            <a class="nav-link py-2.5 px-3 fw-semibold d-inline-flex align-items-center gap-1.5" id="tab-address" data-bs-toggle="tab" href="#pane-address" role="tab">
                                <i class="icon-mdi-map-marker-outline font-size-16"></i>
                                <span>Addresses</span>
                                <span class="badge badge-soft-primary ms-1">{{ (isset($billingAddresses) ? $billingAddresses->count() : 0) + (isset($shippingAddresses) ? $shippingAddresses->count() : 0) }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2.5 px-3 fw-semibold d-inline-flex align-items-center gap-1.5" id="tab-contacts" data-bs-toggle="tab" href="#pane-contacts" role="tab">
                                <i class="icon-mdi-account-group-outline font-size-16"></i>
                                <span>Contacts</span>
                                <span class="badge badge-soft-primary ms-1">{{ isset($customerContacts) ? $customerContacts->count() : 0 }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2.5 px-3 fw-semibold d-inline-flex align-items-center gap-1.5" id="tab-communications" data-bs-toggle="tab" href="#pane-communications" role="tab">
                                <i class="icon-mdi-email-outline font-size-16"></i>
                                <span>Communications</span>
                                <span class="badge badge-soft-primary ms-1">{{ count($communications) }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2.5 px-3 fw-semibold d-inline-flex align-items-center gap-1.5" id="tab-notes" data-bs-toggle="tab" href="#pane-notes" role="tab">
                                <i class="icon-mdi-file-document-outline font-size-16"></i>
                                <span>Notes</span>
                                <span class="badge badge-soft-primary ms-1">{{ count($notes) }}</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Tab Content --}}
                <div class="card-body p-0">
                    <div class="tab-content" id="profileTabContent">

                        {{-- ══ TAB 1: Overview ══════════════════════════════════════ --}}
                        <div class="tab-pane fade show active" id="pane-overview" role="tabpanel">
                            <div class="p-4">
                            <div class="row g-4">
                                {{-- Contact Info --}}
                                <div class="col-md-6 border-end-md">
                                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                        <span class="rounded d-inline-flex align-items-center justify-content-center"
                                              style="width:1.6rem;height:1.6rem;background:rgba(9,88,163,.1);color:#0958a3;">
                                            <i class="icon-mdi-account-details-outline font-size-13"></i>
                                        </span>
                                        <h6 class="mb-0 fw-bold" style="color:#0f172a; font-size:.9rem;">Contact Information</h6>
                                    </div>
                                    <table class="table table-sm table-borderless mb-0">
                                        <tbody>
                                            
                                            <tr>
                                                <td class="profile-field-label">Customer</td>
                                                <td>
                                                    @if($customerdetails->username)
                                                        <span class="fw-semibold">{{ $customerdetails->username }}</span>
                                                    @else —
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="profile-field-label" style="width:40%">Name</td>
                                                <td>{{ $customerdetails->company ?: ($customerdetails->name ?? '—') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="profile-field-label">Parent</td>
                                                <td>{{ $customerdetails->parent_name ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="profile-field-label">Email</td>
                                                <td>
                                                    @if($customerdetails->email)
                                                        <a href="mailto:{{ $customerdetails->email }}">{{ $customerdetails->email }}</a>
                                                    @else —
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="profile-field-label">Phone</td>
                                                <td>
                                                    @if($customerdetails->phoneno)
                                                        <a href="tel:{{ $customerdetails->phoneno }}">{{ $customerdetails->phoneno }}</a>
                                                    @else —
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="profile-field-label">City</td>
                                                <td>{{ $customerdetails->city ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="profile-field-label">Prov</td>
                                                <td>{{ $customerdetails->province ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="profile-field-label">Website</td>
                                                <td>{{ $customerdetails->website ?? '—' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                {{-- Account Info --}}
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                        <span class="rounded d-inline-flex align-items-center justify-content-center"
                                              style="width:1.6rem;height:1.6rem;background:rgba(9,88,163,.1);color:#0958a3;">
                                            <i class="icon-mdi-cog-outline font-size-13"></i>
                                        </span>
                                        <h6 class="mb-0 fw-bold" style="color:#0f172a; font-size:.9rem;">Account Details</h6>
                                    </div>
                                    <table class="table table-sm table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="profile-field-label" style="width:40%">Lead</td>
                                                <td>{{ $customerdetails->spire_salesperson ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="profile-field-label">Segment</td>
                                                <td>{{ $customerdetails->segment ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="profile-field-label">Last Invoice</td>
                                                <td>{{ $customerdetails->spire_last_invoice ? \Carbon\Carbon::parse($customerdetails->spire_last_invoice)->format('Y-m-d') : '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="profile-field-label">Account Type</td>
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
                                                <td class="profile-field-label">Status</td>
                                                <td><span class="badge {{ $statusCls }}">{{ $statusLbl }}</span></td>
                                            </tr>
                                            <tr>
                                                <td class="profile-field-label">Member Since</td>
                                                <td>{{ $customerdetails->created_at ? $customerdetails->created_at->format('M d, Y') : '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="profile-field-label">Discount</td>
                                                <td>{{ $customerdetails->discount ? $customerdetails->discount.'%' : '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="profile-field-label">Currency</td>
                                                <td>{{ $customerdetails->currency ?? '—' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                {{-- Products & Plan --}}
                                <div class="col-12">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="profile-field-label" style="width:20%">Products Sold</td>
                                                <td>{{ $productsSoldLabel ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="profile-field-label">Target Product</td>
                                                <td>{{ $targetProductLabel ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="profile-field-label">Plan / Notes</td>
                                                <td>{{ $customerdetails->plan_notes ?? '—' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                {{-- Applications / Industry --}}
                                @if($customerdetails->applications && $customerdetails->applications->count())
                                <div class="col-12">
                                    <div class="d-flex align-items-center gap-2 mb-2 pb-2 border-bottom">
                                        <span class="rounded d-inline-flex align-items-center justify-content-center"
                                              style="width:1.6rem;height:1.6rem;background:rgba(9,88,163,.1);color:#0958a3;">
                                            <i class="icon-mdi-label-outline font-size-13"></i>
                                        </span>
                                        <h6 class="mb-0 fw-bold" style="color:#0f172a; font-size:.9rem;">Industry</h6>
                                    </div>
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

                        {{-- ══ TAB 2: Order History ═══════════════════════════════ --}}
                        <div class="tab-pane fade" id="pane-orders" role="tabpanel">
                            <div class="p-4">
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
                                        <i class="icon-mdi-filter-variant me-1"></i> Filter
                                    </button>
                                    <button class="btn btn-outline-secondary" id="orders-reset-btn">
                                        <i class="icon-mdi-backspace-outline me-1"></i> Reset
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

                        {{-- ══ TAB 3: Quotes ══════════════════════════════════════ --}}
                        <div class="tab-pane fade" id="pane-quotes" role="tabpanel">
                            <div class="p-4">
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
                                        <i class="icon-mdi-filter-variant me-1"></i> Filter
                                    </button>
                                    <button class="btn btn-outline-secondary" id="quotes-reset-btn">
                                        <i class="icon-mdi-backspace-outline me-1"></i> Reset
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

                        @php
                            $canEditCustomerComms = auth('admin')->user() && auth('admin')->user()->can('admin.customers.edit');
                        @endphp

                        {{-- ══ TAB 4: Addresses ══════════════════════════════════ --}}
                        <div class="tab-pane fade" id="pane-address" role="tabpanel">
                            <div class="p-4">
                                @include('backend.customer.partials.addresses-pane', [
                                    'billingAddresses'  => $billingAddresses ?? collect(),
                                    'shippingAddresses' => $shippingAddresses ?? collect(),
                                    'editable'          => $canEditCustomerComms,
                                ])
                            </div>
                        </div>

                        {{-- ══ TAB 5: Contacts ═══════════════════════════════════ --}}
                        <div class="tab-pane fade" id="pane-contacts" role="tabpanel">
                            <div class="p-4">
                                @include('backend.customer.partials.contacts-pane', [
                                    'contacts' => $customerContacts ?? collect(),
                                    'editable' => $canEditCustomerComms,
                                ])
                            </div>
                        </div>

                        <div class="tab-pane fade" id="pane-communications" role="tabpanel">
                            <div class="p-4">
                                @include('backend.customer.partials.communications-pane', [
                                    'type'     => \App\Models\CustomerCommunication::TYPE_COMMUNICATION,
                                    'records'  => $communications,
                                    'editable' => $canEditCustomerComms,
                                ])
                            </div>
                        </div>

                        <div class="tab-pane fade" id="pane-notes" role="tabpanel">
                            <div class="p-4">
                                @include('backend.customer.partials.communications-pane', [
                                    'type'     => \App\Models\CustomerCommunication::TYPE_NOTE,
                                    'records'  => $notes,
                                    'editable' => $canEditCustomerComms,
                                ])
                            </div>
                        </div>

                    </div>{{-- /tab-content --}}
                </div>{{-- /card-body --}}
            </div>{{-- /card --}}
        </div>
    </div>

</div>
</div>

{{-- Quote modal (for uploading quote files) --}}
@include('partials.backend.quotemodal')

@can('admin.customers.edit')
    @include('backend.customer.partials.addresses-modal')
    @include('backend.customer.partials.communications-modal')
    @include('backend.customer.partials.contacts-modal')
@endcan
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
                    render: (id) => `<a href="/admin/orderdetail/${id}" class="btn btn-sm btn-outline-primary"><i class="icon-mdi-eye"></i></a>`
                }
            ],
            order: [[3, 'desc']],
            responsive: true, pageLength: 10,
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
                    paginate: { previous: "<i class='icon-mdi-chevron-left'>", next: "<i class='icon-mdi-chevron-right'>" }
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
                    beforeSend: () => submitBtn.prop('disabled', true).html('<i class="icon-spinner fa-spin me-1"></i>Sending…'),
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

        $('.comm-select').on('click', function () {
            const group = $(this).data('group');

            $(`.comm-select[data-group="${group}"]`).removeClass('active').attr('aria-selected', 'false');
            $(this).addClass('active').attr('aria-selected', 'true');
            $(`.comm-detail[data-group="${group}"]`).addClass('d-none');
            $($(this).data('target')).removeClass('d-none');
        });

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
