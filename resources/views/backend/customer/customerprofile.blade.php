@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">

    @php
        $name     = $customerdetails->name ?? $customerdetails->email ?? 'Unknown';
        $initials = collect(explode(' ', trim($name)))->filter()->map(fn($p) => strtoupper($p[0]))->take(2)->implode('');
        $statusMap = [0 => ['badge-soft-danger','Inactive'], 1 => ['badge-soft-success','Active'], 2 => ['badge-soft-warning','Pending']];
        [$statusCls, $statusLbl] = $statusMap[$customerdetails->status] ?? ['badge-soft-secondary','Unknown'];
    @endphp

    {{-- ═══ Unified Customer Profile Card ════════════════════════════════ --}}
    <div class="row">
        <div class="col-12">
            <div class="card border shadow-sm overflow-hidden" style="border-radius:.75rem; background: #ffffff;">
                {{-- Clean White Banner --}}
                <div class="position-relative border-bottom" style="padding:1.25rem 1.5rem;">

                    {{-- Compact layout --}}
                    <div class="row align-items-center">
                        <!-- Left: Avatar, Name, Badges & Actions -->
                        <div class="col-lg-6 col-md-12 d-flex align-items-center gap-3 mb-2 mb-lg-0">
                            <div class="d-flex flex-column gap-1">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <h4 class="mb-0 fw-bold" style="font-size:1.25rem; letter-spacing:-.01em; color: #0f172a;">
                                        {{ ucfirst($name) }}
                                    </h4>

                                    @can('admin.customers.edit')
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.customer.login-as', $customerdetails->id) }}"
                                           target="_blank"
                                           class="btn btn-primary d-flex align-items-center gap-1"
                                           title="Login as {{ $customerdetails->name ?? $customerdetails->email }}">
                                            <span>Login&nbsp;as&nbsp;User</span>
                                        </a>
                                        <a href="{{ route('editcustomer', $customerdetails->id) }}"
                                           class="btn btn-primary d-flex align-items-center gap-1"
                                           style="border-radius:.3rem; color: #ffffff; font-weight: 600; background: #0958a3; border-color: #0958a3;">
                                            <i class="icon-mdi-pencil-outline font-size-12"></i>
                                            <span>Edit</span>
                                        </a>
                                        <a href="{{ route('customerpricing', $customerdetails->id) }}"
                                           class="btn btn-success d-flex align-items-center gap-1"
                                           style="border-radius:.3rem; color: #ffffff; font-weight: 600; background: #10b981; border-color: #10b981;">
                                            <i class="icon-mdi-tag-outline font-size-12"></i>
                                            <span>Pricing</span>
                                        </a>
                                    </div>
                                    @endcan
                                    <a href="{{ route('allcustomers') }}"
                                        class="btn btn-success d-flex align-items-center gap-1"
                                        style="border-radius:.3rem; color: #ffffff; font-weight: 600; background: #10b981; border-color: #10b981;">
                                        <i class="icon-mdi-arrow-left font-size-14"></i> <span>Back</span>
                                    </a>
                                </div>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="badge {{ $statusCls }}" style="font-size:.7rem; padding: 0.15rem 0.4rem;">{{ $statusLbl }}</span>
                                    @if($customerdetails->company)
                                        <span style="font-size:.75rem; color: #64748b;">
                                            <i class="icon-mdi-domain me-1"></i>{{ $customerdetails->company }}
                                        </span>
                                    @endif
                                    @if($customerdetails->email)
                                        <span style="font-size:.75rem; color: #64748b;">
                                            <i class="icon-mdi-email-outline me-1"></i>{{ $customerdetails->email }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Right: Stats Widgets -->
                        <div class="col-lg-6 col-md-12 d-flex flex-wrap align-items-center gap-2 justify-content-lg-end">
                            <!-- Orders Count -->
                            <div class="d-flex align-items-center gap-2 px-2.5 py-1" style="border-radius: 8px; min-width:90px; border: 1px solid #f1f5f9;">
                                <span class="d-inline-flex align-items-center justify-content-center rounded" style="width: 1.6rem; height: 1.6rem; background: rgba(9, 88, 163, 0.08); color: #0958a3;">
                                    <i class="icon-mdi-cart-outline font-size-13"></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.6rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Orders</div>
                                    <div class="fw-bold font-size-12 mt-0.5" style="color: #0f172a; line-height:1.2;">{{ $totalOrders }}</div>
                                </div>
                            </div>

                            <!-- Total Spent -->
                            <div class="d-flex align-items-center gap-2 px-2.5 py-1" style="border-radius: 8px; min-width:90px; border: 1px solid #f1f5f9;">
                                <span class="d-inline-flex align-items-center justify-content-center rounded" style="width: 1.6rem; height: 1.6rem; background: rgba(16, 185, 129, 0.08); color: #10b981;">
                                    <i class="icon-mdi-currency-usd font-size-13"></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.6rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Spent</div>
                                    <div class="fw-bold font-size-12 mt-0.5" style="color: #0f172a; line-height:1.2;">{{ $totalSpent > 0 ? '$'.number_format($totalSpent,2) : '—' }}</div>
                                </div>
                            </div>

                            <!-- Last Order -->
                            <div class="d-flex align-items-center gap-2 px-2.5 py-1" style="border-radius: 8px; min-width:90px; border: 1px solid #f1f5f9;">
                                <span class="d-inline-flex align-items-center justify-content-center rounded" style="width: 1.6rem; height: 1.6rem; background: rgba(245, 158, 11, 0.08); color: #f59e0b;">
                                    <i class="icon-mdi-calendar-check-outline font-size-13"></i>
                                </span>
                                <div>
                                    <div style="color: #64748b; font-size:.6rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Last Order</div>
                                    <div class="fw-bold font-size-12 mt-0.5" style="color: #0f172a; line-height:1.2;">
                                        {{ $latestOrder ? \Carbon\Carbon::parse($latestOrder->created_at)->format('M d, Y') : '—' }}
                                    </div>
                                </div>
                            </div>

                            <!-- Member Since -->
                            <div class="d-flex align-items-center gap-2 px-2.5 py-1" style="border-radius: 8px; min-width:90px; border: 1px solid #f1f5f9;">

                                <div>
                                    <div style="color: #64748b; font-size:.6rem; text-transform:uppercase; letter-spacing:.05em; line-height:1; font-weight: 600;">Member Since</div>
                                    <div class="fw-bold font-size-12 mt-0.5" style="color: #0f172a; line-height:1.2;">
                                        {{ $customerdetails->created_at ? $customerdetails->created_at->format('M d, Y') : '—' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Tabs inside the card --}}
                <div class="px-1 pt-3 pb-0 border-bottom">
                    <ul class="nav nav-tabs nav-tabs-custom border-0 mb-0 px-3" id="profileTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="tab-overview" data-bs-toggle="tab" href="#pane-overview" role="tab">
                                <i class="icon-mdi-account-details-outline me-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-orders" data-bs-toggle="tab" href="#pane-orders" role="tab">
                                <i class="icon-mdi-cart-outline me-1"></i> Order History
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-quotes" data-bs-toggle="tab" href="#pane-quotes" role="tab">
                                <i class="icon-mdi-file-document-outline me-1"></i> Quotes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-address" data-bs-toggle="tab" href="#pane-address" role="tab">
                                <i class="icon-mdi-map-marker-outline me-1"></i> Addresses
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-contacts" data-bs-toggle="tab" href="#pane-contacts" role="tab">
                                <i class="icon-mdi-account-group-outline me-1"></i> Contacts
                                <span class="badge badge-soft-primary ms-1">{{ isset($customerContacts) ? $customerContacts->count() : 0 }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-communications" data-bs-toggle="tab" href="#pane-communications" role="tab">
                                <i class="icon-mdi-email-outline me-1"></i> Communications
                                <span class="badge badge-soft-primary ms-1">{{ count($communications) }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-notes" data-bs-toggle="tab" href="#pane-notes" role="tab">
                                <i class="icon-mdi-file-document-outline me-1"></i> Notes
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
                                <div class="col-md-6">
                                    <h6 class="fw-semibold text-uppercase text-muted font-size-11 mb-3 letter-spacing-1">
                                        <i class="icon-mdi-account-circle-outline me-1"></i> Contact Information
                                    </h6>
                                    <table class="table table-sm table-borderless mb-0">
                                        <tbody>
                                            
                                            <tr>
                                                <td class="text-muted fw-semibold">Customer</td>
                                                <td>
                                                    @if($customerdetails->username)
                                                        <span class="fw-semibold">{{ $customerdetails->username }}</span>
                                                    @else —
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold" style="width:40%">Name</td>
                                                <td>{{ $customerdetails->company ?: ($customerdetails->name ?? '—') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Parent</td>
                                                <td>{{ $customerdetails->parent_name ?? '—' }}</td>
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
                                                <td class="text-muted fw-semibold">City</td>
                                                <td>{{ $customerdetails->city ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Prov</td>
                                                <td>{{ $customerdetails->province ?? '—' }}</td>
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
                                        <i class="icon-mdi-badge-account-outline me-1"></i> Account Details
                                    </h6>
                                    <table class="table table-sm table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="text-muted fw-semibold" style="width:40%">Lead</td>
                                                <td>{{ $customerdetails->spire_salesperson ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Segment</td>
                                                <td>{{ $customerdetails->segment ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Last Invoice</td>
                                                <td>{{ $customerdetails->spire_last_invoice ? \Carbon\Carbon::parse($customerdetails->spire_last_invoice)->format('Y-m-d') : '—' }}</td>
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
                                {{-- Products & Plan --}}
                                <div class="col-12">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="text-muted fw-semibold" style="width:20%">Products Sold</td>
                                                <td>{{ $productsSoldLabel ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Target Product</td>
                                                <td>{{ $targetProductLabel ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Plan / Notes</td>
                                                <td>{{ $customerdetails->plan_notes ?? '—' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                {{-- Applications / Industry --}}
                                @if($customerdetails->applications && $customerdetails->applications->count())
                                <div class="col-12">
                                    <h6 class="fw-semibold text-uppercase text-muted font-size-11 mb-2 letter-spacing-1">
                                        <i class="icon-mdi-label-outline me-1"></i> Industry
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

                        {{-- ══ TAB 4: Addresses ══════════════════════════════════ --}}
                        <div class="tab-pane fade" id="pane-address" role="tabpanel">
                            <div class="p-4">
                            <div class="row g-4">
                                {{-- Billing --}}
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-4 h-100">
                                        <div class="d-flex align-items-center gap-2 mb-3">
                                            <span class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:2rem;height:2rem;">
                                                <i class="icon-mdi-credit-card-outline font-size-14 text-white"></i>
                                            </span>
                                            <h6 class="mb-0 fw-semibold">Billing Addresses ({{ isset($billingAddresses) ? $billingAddresses->count() : ($billingAddress ? 1 : 0) }})</h6>
                                        </div>
                                        @if(isset($billingAddresses) && $billingAddresses->isNotEmpty())
                                            <div class="d-flex flex-column gap-2">
                                                @foreach($billingAddresses as $addr)
                                                    @php
                                                        $provLabel = $provinceNames[$addr->province_id] ?? $addr->province_id;
                                                        $countryLabel = $countryNames[$addr->country_id] ?? $addr->country_id;
                                                        $fullName = trim(($addr->firstname ?? '').' '.($addr->lastname ?? ''));
                                                    @endphp
                                                    <div class="border rounded-2 p-2.5 small">
                                                        <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                                                            @if((int) $addr->is_default === 1)<span class="badge badge-soft-success">Default</span>@endif
                                                            @if($addr->spire_address_id)<span class="badge badge-soft-info">Spire</span>@endif
                                                            @if($addr->company_name)<strong>{{ $addr->company_name }}</strong>@elseif($fullName !== '')<strong>{{ $fullName }}</strong>@endif
                                                        </div>
                                                        @if($addr->company_name && $fullName !== '')<div class="text-secondary">{{ $fullName }}</div>@endif
                                                        @if($addr->address1)<div>{{ $addr->address1 }}</div>@endif
                                                        @if($addr->address2)<div>{{ $addr->address2 }}</div>@endif
                                                        <div>
                                                            {{ implode(', ', array_filter([$addr->city, $provLabel, $addr->zipcode])) }}
                                                            @if($countryLabel) &middot; {{ $countryLabel }} @endif
                                                        </div>
                                                        @if($addr->phone || $addr->fax || $addr->email)
                                                            <div class="text-muted mt-1 pt-1 border-top d-flex flex-wrap gap-3">
                                                                @if($addr->phone)<span><i class="icon-mdi-phone-outline me-1"></i>{{ $addr->phone }}</span>@endif
                                                                @if($addr->fax)<span><strong>Fax:</strong> {{ $addr->fax }}</span>@endif
                                                                @if($addr->email)<span><i class="icon-mdi-email-outline me-1"></i>{{ $addr->email }}</span>@endif
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-muted mb-0"><i class="icon-mdi-information-outline me-1"></i>No billing address on file.</p>
                                        @endif
                                    </div>
                                </div>
                                {{-- Shipping --}}
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-4 h-100">
                                        <div class="d-flex align-items-center gap-2 mb-3">
                                            <span class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:2rem;height:2rem;">
                                                <i class="icon-mdi-truck-outline font-size-14 text-white"></i>
                                            </span>
                                            <h6 class="mb-0 fw-semibold">Shipping Addresses ({{ isset($shippingAddresses) ? $shippingAddresses->count() : ($shippingAddress ? 1 : 0) }})</h6>
                                        </div>
                                        @if(isset($shippingAddresses) && $shippingAddresses->isNotEmpty())
                                            <div class="d-flex flex-column gap-2">
                                                @foreach($shippingAddresses as $addr)
                                                    @php
                                                        $provLabel = $provinceNames[$addr->province_id] ?? $addr->province_id;
                                                        $countryLabel = $countryNames[$addr->country_id] ?? $addr->country_id;
                                                        $fullName = trim(($addr->firstname ?? '').' '.($addr->lastname ?? ''));
                                                    @endphp
                                                    <div class="border rounded-2 p-2.5 small">
                                                        <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                                                            @if((int) $addr->is_default === 1)<span class="badge badge-soft-success">Default</span>@endif
                                                            @if($addr->spire_address_id)<span class="badge badge-soft-info">Spire</span>@endif
                                                            @if($addr->ship_id)<span class="badge bg-light text-dark border">{{ $addr->ship_id }}</span>@endif
                                                            @if($addr->company_name)<strong>{{ $addr->company_name }}</strong>@elseif($fullName !== '')<strong>{{ $fullName }}</strong>@endif
                                                        </div>
                                                        @if($addr->company_name && $fullName !== '')<div class="text-secondary">{{ $fullName }}</div>@endif
                                                        @if($addr->address1)<div>{{ $addr->address1 }}</div>@endif
                                                        @if($addr->address2)<div>{{ $addr->address2 }}</div>@endif
                                                        <div>
                                                            {{ implode(', ', array_filter([$addr->city, $provLabel, $addr->zipcode])) }}
                                                            @if($countryLabel) &middot; {{ $countryLabel }} @endif
                                                        </div>
                                                        @if($addr->phone || $addr->fax || $addr->email)
                                                            <div class="text-muted mt-1 pt-1 border-top d-flex flex-wrap gap-3">
                                                                @if($addr->phone)<span><i class="icon-mdi-phone-outline me-1"></i>{{ $addr->phone }}</span>@endif
                                                                @if($addr->fax)<span><strong>Fax:</strong> {{ $addr->fax }}</span>@endif
                                                                @if($addr->email)<span><i class="icon-mdi-email-outline me-1"></i>{{ $addr->email }}</span>@endif
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-muted mb-0"><i class="icon-mdi-information-outline me-1"></i>No shipping address on file.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>

                        {{-- ══ TAB 5: Contacts ═══════════════════════════════════ --}}
                        <div class="tab-pane fade" id="pane-contacts" role="tabpanel">
                            <div class="p-4">
                                @if(!isset($customerContacts) || $customerContacts->isEmpty())
                                    <div class="text-center text-muted py-5">
                                        <i class="icon-mdi-account-group-outline font-size-18 d-block mb-2"></i>
                                        No contacts found for this customer.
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

                        <div class="tab-pane fade" id="pane-communications" role="tabpanel">
                            <div class="p-3">
                                @if($communicationsError)
                                    <div class="alert alert-warning mb-0">{{ $communicationsError }}</div>
                                @elseif(count($communications) === 0)
                                    <div class="text-center  py-5">
                                        <i class="icon-mdi-email-outline font-size-18 d-block mb-2"></i>
                                        No communications found for this customer.
                                    </div>
                                @else
                                    <div class="row g-3">
                                        <div class="col-lg-4">
                                            <div class="list-group" id="customer-communications-list" role="list" style="max-height: 36rem; overflow-y: auto;">
                                                @foreach($communications as $index => $record)
                                                    @php
                                                        $email = is_array($record['email'] ?? null) ? $record['email'] : [];
                                                        $subject = $email['subject'] ?? $record['subject'] ?? '(No subject)';
                                                        $body = $email['body'] ?? $record['body'] ?? '';
                                                        $sent = $email['sent'] ?? $record['created'] ?? null;
                                                        $recipients = is_array($email['to'] ?? null) ? $email['to'] : [];
                                                        $firstRecipient = $recipients[0] ?? null;
                                                        $recipientLabel = is_array($firstRecipient)
                                                            ? ($firstRecipient['name'] ?? $firstRecipient['email'] ?? '')
                                                            : (string) $firstRecipient;
                                                    @endphp
                                                    <button type="button"
                                                            class="list-group-item list-group-item-action text-start communication-select{{ $index === 0 ? ' active' : '' }}"
                                                            data-communication-index="{{ $index }}"
                                                            aria-controls="communication-detail-{{ $index }}"
                                                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                                            <strong class="text-truncate">{{ $subject }}</strong>
                                                            <small class=" text-nowrap">{{ $sent ? \Carbon\Carbon::parse($sent)->format('M j') : '' }}</small>
                                                        </div>
                                                        <div class="small  text-truncate">
                                                            {{ $record['recordType'] ?? 'Communication' }}
                                                            @if($recipientLabel) · {{ $recipientLabel }} @endif
                                                        </div>
                                                        <div class="small  mt-1">{{ \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $body), 90) }}</div>
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>

                                        <div class="col-lg-8">
                                            <div class="border rounded h-100" id="customer-communication-detail">
                                                <div class="text-center text-muted py-5 d-none" id="communication-empty-detail">
                                                    Select a communication to view its details.
                                                </div>
                                                @foreach($communications as $index => $record)
                                                    @php
                                                        $email = is_array($record['email'] ?? null) ? $record['email'] : [];
                                                        $note = is_array($record['note'] ?? null) ? $record['note'] : [];
                                                        $subject = $email['subject'] ?? $note['subject'] ?? $record['subject'] ?? '(No subject)';
                                                        $body = $email['body'] ?? $note['body'] ?? $record['body'] ?? '';
                                                        $recordType = $record['recordType'] ?? 'Communication';
                                                        $recipients = [
                                                            'To' => $email['to'] ?? [],
                                                            'CC' => $email['cc'] ?? [],
                                                            'BCC' => $email['bcc'] ?? [],
                                                        ];
                                                    @endphp
                                                    <article class="communication-detail{{ $index === 0 ? '' : ' d-none' }}" id="communication-detail-{{ $index }}" data-communication-detail="{{ $index }}">
                                                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                                            <div>
                                                                <h5 class="mb-1">{{ $subject }}</h5>
                                                                @if(!empty($email['sent']))
                                                                    <div class="small text-muted">{{ \Carbon\Carbon::parse($email['sent'])->format('M j, Y g:i A') }}</div>
                                                                @elseif(!empty($record['created']))
                                                                    <div class="small text-muted">{{ \Carbon\Carbon::parse($record['created'])->format('M j, Y g:i A') }}</div>
                                                                @endif
                                                            </div>
                                                            @if($recordType === 'MAIL')
                                                                <button type="button" class="btn btn-primary btn-sm flex-shrink-0">Reply</button>
                                                            @endif
                                                        </div>

                                                        <dl class="row small border-top border-bottom py-3 mb-3">
                                                            @foreach($recipients as $label => $people)
                                                                @if(is_array($people) && count($people))
                                                                    <dt class="col-sm-2 text-muted">{{ $label }}</dt>
                                                                    <dd class="col-sm-10 mb-2">
                                                                        @foreach($people as $person)
                                                                            <span class="d-block">
                                                                                @if(is_array($person))
                                                                                    @if(!empty($person['name'])){{ $person['name'] }} @endif
                                                                                    {{ $person['email'] ?? '' }}
                                                                                @else
                                                                                    {{ $person }}
                                                                                @endif
                                                                            </span>
                                                                        @endforeach
                                                                    </dd>
                                                                @endif
                                                            @endforeach
                                                            @if(!empty($email['sentBy']))
                                                                <dt class="col-sm-2 text-muted">Sent by</dt>
                                                                <dd class="col-sm-10 mb-2">{{ $email['sentBy'] }}</dd>
                                                            @endif
                                                            @if(!empty($email['id']))
                                                                <dt class="col-sm-2 text-muted">Email ID</dt>
                                                                <dd class="col-sm-10 mb-0">{{ $email['id'] }}</dd>
                                                            @endif
                                                        </dl>

                                                        <div class="communication-body" style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $body }}</div>

                                                        @if(!empty($note['dueDate']) || !empty($note['completedDate']) || !empty($note['attention']) || !empty($note['displayType']) || !empty($note['groupType']) || !empty($note['qty']) || !empty($note['assignedTo']['username']))
                                                            <dl class="row small border-top mt-3 pt-3 mb-0">
                                                                @foreach(['Due date' => 'dueDate', 'Completed' => 'completedDate', 'Attention' => 'attention', 'Display type' => 'displayType', 'Group type' => 'groupType', 'Quantity' => 'qty'] as $label => $field)
                                                                    @if(!empty($note[$field]))
                                                                        <dt class="col-sm-3 text-muted">{{ $label }}</dt>
                                                                        <dd class="col-sm-9">{{ $note[$field] }}</dd>
                                                                    @endif
                                                                @endforeach
                                                                @if(!empty($note['assignedTo']['username']))
                                                                    <dt class="col-sm-3 text-muted">Assigned to</dt>
                                                                    <dd class="col-sm-9">{{ $note['assignedTo']['username'] }}</dd>
                                                                @endif
                                                            </dl>
                                                        @endif
                                                    </article>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="tab-pane fade" id="pane-notes" role="tabpanel">
                            <div class="p-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">Customer Notes</h5>
                                    <button type="button" class="btn btn-primary btn-sm">
                                        <i class="icon-mdi-plus me-1"></i> Add New Note
                                    </button>
                                </div>
                                @if($communicationsError)
                                    <div class="alert alert-warning mb-0">{{ $communicationsError }}</div>
                                @else
                                    <div class="row g-3">
                                        <div class="col-lg-4">
                                            <div class="list-group" id="customer-notes-list" role="list" style="max-height: 36rem; overflow-y: auto;">
                                                @forelse($notes as $index => $record)
                                                    @php
                                                        $note = is_array($record['note'] ?? null) ? $record['note'] : [];
                                                        $subject = $note['subject'] ?? $record['subject'] ?? '(No subject)';
                                                        $body = $note['body'] ?? $record['body'] ?? '';
                                                    @endphp
                                                    <button type="button"
                                                            class="list-group-item list-group-item-action text-start note-select{{ $index === 0 ? ' active' : '' }}"
                                                            data-note-index="{{ $index }}"
                                                            aria-controls="note-detail-{{ $index }}"
                                                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                                            <strong class="text-truncate">{{ $subject }}</strong>
                                                            <small class="text-nowrap">{{ !empty($record['created']) ? \Carbon\Carbon::parse($record['created'])->format('M j') : '' }}</small>
                                                        </div>
                                                        <div class="small mt-1">{{ \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $body), 90) }}</div>
                                                    </button>
                                                @empty
                                                    <div class="list-group-item text-muted">No notes found for this customer.</div>
                                                @endforelse
                                            </div>
                                        </div>

                                        <div class="col-lg-8">
                                            <div class="border rounded p-3 p-md-4 h-100" id="customer-note-detail">
                                                @if(count($notes) === 0)

                                                @else
                                                    @foreach($notes as $index => $record)
                                                        @php
                                                            $note = is_array($record['note'] ?? null) ? $record['note'] : [];
                                                            $subject = $note['subject'] ?? $record['subject'] ?? '(No subject)';
                                                            $body = $note['body'] ?? $record['body'] ?? '';
                                                        @endphp
                                                        <article class="note-detail{{ $index === 0 ? '' : ' d-none' }}" id="note-detail-{{ $index }}" data-note-detail="{{ $index }}">
                                                            <div class="mb-3">
                                                                <span class="badge badge-soft-primary mb-2">NOTE</span>
                                                                <h5 class="mb-1">{{ $subject }}</h5>
                                                                @if(!empty($record['created']))
                                                                    <div class="small text-muted">{{ \Carbon\Carbon::parse($record['created'])->format('M j, Y g:i A') }}</div>
                                                                @endif
                                                            </div>
                                                            <div style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $body }}</div>
                                                            @if(!empty($note['dueDate']) || !empty($note['completedDate']) || !empty($note['attention']) || !empty($note['displayType']) || !empty($note['groupType']) || !empty($note['qty']) || !empty($note['assignedTo']['username']))
                                                                <dl class="row small border-top mt-3 pt-3 mb-0">
                                                                    @foreach(['Due date' => 'dueDate', 'Completed' => 'completedDate', 'Attention' => 'attention', 'Display type' => 'displayType', 'Group type' => 'groupType', 'Quantity' => 'qty'] as $label => $field)
                                                                        @if(!empty($note[$field]))
                                                                            <dt class="col-sm-3 text-muted">{{ $label }}</dt>
                                                                            <dd class="col-sm-9">{{ $note[$field] }}</dd>
                                                                        @endif
                                                                    @endforeach
                                                                    @if(!empty($note['assignedTo']['username']))
                                                                        <dt class="col-sm-3 text-muted">Assigned to</dt>
                                                                        <dd class="col-sm-9">{{ $note['assignedTo']['username'] }}</dd>
                                                                    @endif
                                                                </dl>
                                                            @endif
                                                        </article>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>{{-- /tab-content --}}
                </div>{{-- /card-body --}}
            </div>{{-- /card --}}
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

        $('.communication-select').on('click', function () {
            const index = $(this).attr('data-communication-index');

            $('.communication-select').removeClass('active').attr('aria-selected', 'false');
            $(this).addClass('active').attr('aria-selected', 'true');
            $('.communication-detail').addClass('d-none');
            $('#communication-detail-' + index).removeClass('d-none');
            $('#communication-empty-detail').addClass('d-none');
        });

        $('.note-select').on('click', function () {
            const index = $(this).attr('data-note-index');

            $('.note-select').removeClass('active').attr('aria-selected', 'false');
            $(this).addClass('active').attr('aria-selected', 'true');
            $('.note-detail').addClass('d-none');
            $('#note-detail-' + index).removeClass('d-none');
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
