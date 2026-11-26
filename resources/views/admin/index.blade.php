@extends('admin.adminmaster')

@push('styles')
    <style>
        /* Dashboard Styling */
        .dash-welcome-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            color: #0f172a;
            margin-bottom: 1rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        .dash-welcome-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .dash-welcome-sub {
            color: #64748b;
            font-size: 0.825rem;
            margin-bottom: 0;
        }

        .dash-date-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: #f8fafc;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            color: #475569;
            font-size: 0.775rem;
            font-weight: 500;
            border: 1px solid #e2e8f0;
        }

        /* KPI Stat Cards */
        .dash-stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.65rem 0.95rem;
            height: 100%;
            position: relative;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            text-decoration: none !important;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .dash-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px -3px rgba(15, 23, 42, 0.08);
            border-color: #cbd5e1;
        }

        .dash-stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.25rem;
        }

        .dash-stat-label {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 0.1rem;
        }

        .dash-stat-value {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.15;
            margin-bottom: 0;
        }

        .dash-stat-icon-wrap {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }

        .dash-stat-card:hover .dash-stat-icon-wrap {
            transform: scale(1.08);
        }

        .dash-stat-icon-blue {
            background-color: #eff6ff;
            color: #0958a3;
        }

        .dash-stat-icon-green {
            background-color: #ecfdf5;
            color: #10b981;
        }

        .dash-stat-icon-amber {
            background-color: #fffbeb;
            color: #f59e0b;
        }

        .dash-stat-icon-purple {
            background-color: #faf5ff;
            color: #8b5cf6;
        }

        .dash-stat-meta {
            display: flex;
            align-items: center;
            font-size: 0.82rem;
            color: #64748b;
            padding-top: 0.35rem;
            margin-top: 0.25rem;
            border-top: 1px solid #f1f5f9;
        }

        .dash-stat-meta-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.1rem 0.4rem;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.7rem;
            margin-right: 0.35rem;
        }

        .dash-badge-blue {
            background: #dbeafe;
            color: #1e40af;
        }

        .dash-badge-green {
            background: #d1fae5;
            color: #065f46;
        }

        .dash-badge-amber {
            background: #fef3c7;
            color: #92400e;
        }

        .dash-badge-purple {
            background: #ede9fe;
            color: #5b21b6;
        }

        /* Action Alert Callout - Compact */
        .dash-alert-callout {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-left: 4px solid #f59e0b;
            border-radius: 8px;
            padding: 0.55rem 0.95rem;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .dash-alert-callout .alert-text {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            color: #92400e;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .dash-alert-callout .alert-text i {
            font-size: 1.15rem;
            color: #f59e0b;
        }

        /* Dashboard Cards */
        .dash-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }

        .dash-card-header {
            padding: 0.85rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
            min-height: 58px;
        }

        .dash-card-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.15rem;
        }

        .dash-card-subtitle {
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 0;
        }

        .dash-card-body {
            padding: 1.15rem 1.25rem;
        }

        /* Clean Orders Table */
        .dash-orders-wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .dash-table {
            width: 100%;
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        @media (min-width: 1200px) {
            .dash-orders-wrapper {
                overflow-x: hidden !important;
            }
            .dash-table {
                table-layout: fixed;
            }
        }

        @media (max-width: 1199.98px) {
            .dash-table {
                min-width: 720px;
                table-layout: fixed;
            }
        }

        .dash-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 0.5rem 0.45rem;
            border-bottom: 1px solid #e2e8f0;
            border-top: none;
            white-space: nowrap;
        }

        .dash-table td {
            padding: 0.5rem 0.45rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            font-size: 0.85rem;
            white-space: nowrap;
        }

        .dash-table tbody tr:last-child td {
            border-bottom: none;
        }

        .dash-table tbody tr {
            transition: background-color 0.12s ease;
        }

        .dash-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .dash-order-id {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-weight: 600;
            color: #0958a3;
            text-decoration: none;
        }

        .dash-order-id:hover {
            text-decoration: underline;
            color: #064077;
        }

        .dash-avatar-initial {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #334155;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.72rem;
            margin-right: 0.5rem;
            flex-shrink: 0;
        }

        /* Status Badges */
        .dash-status-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.6rem;
            border-radius: 12px;
            font-size: 0.72rem;
            font-weight: 600;
            line-height: 1.2;
            text-transform: capitalize;
        }

        .dash-status-completed,
        .dash-status-delivered {
            background-color: #ecfdf5;
            color: #065f46;
        }

        .dash-status-pending {
            background-color: #fffbeb;
            color: #92400e;
        }

        .dash-status-processing {
            background-color: #eff6ff;
            color: #1e40af;
        }

        .dash-status-shipped {
            background-color: #f5f3ff;
            color: #5b21b6;
        }

        .dash-status-cancelled,
        .dash-status-refunded {
            background-color: #fef2f2;
            color: #991b1b;
        }

        /* Customer list item */
        .dash-user-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.68rem 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .dash-user-item:last-child {
            border-bottom: none;
        }

        .dash-user-info {
            display: flex;
            align-items: center;
            min-width: 0;
        }

        .dash-user-name {
            font-size: 0.8125rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.1rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .dash-user-email {
            font-size: 0.72rem;
            color: #64748b;
            margin-bottom: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .dash-user-date {
            font-size: 0.72rem;
            color: #64748b;
            white-space: nowrap;
            background: #f8fafc;
            padding: 0.15rem 0.45rem;
            border-radius: 4px;
            border: 1px solid #f1f5f9;
        }

        @media (max-width: 575.98px) {
            .dash-welcome-card {
                padding: 1rem 1.15rem;
            }

            .dash-welcome-title {
                font-size: 1.15rem;
            }

            .dash-card-header {
                padding: 0.75rem 1rem;
            }

            .dash-card-body {
                padding: 1rem 0.85rem;
            }
        }
    </style>
@endpush

@section('admincontent')
    <div class="container-fluid px-2 px-sm-3 px-md-4 py-3">

        <!-- Welcome Banner -->
        <div class="dash-welcome-card">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h1 class="dash-welcome-title">
                        Welcome back, {{ Auth::guard('admin')->user()->name ?? 'Administrator' }}!
                    </h1>
                    <p class="dash-welcome-sub">
                        Overview of performance, revenue, and active orders.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="dash-date-pill">
                        <i class="icon-bx-calendar"></i>
                        {{ now()->format('l, F j, Y') }}
                    </span>


                </div>
            </div>
        </div>

        @if (($pendingCreditCount ?? 0) > 0 || ($pendingQuotes ?? 0) > 0)
            <!-- Pending Action Callout -->
            <div class="dash-alert-callout">
                <div class="alert-text">
                    <i class="icon-bx-bell"></i>
                    <div>
                        <strong>Action Needed:</strong>
                        @if (($pendingCreditCount ?? 0) > 0)
                            <span class="badge bg-warning text-dark me-2">{{ $pendingCreditCount }} Credit
                                Approval{{ $pendingCreditCount > 1 ? 's' : '' }}</span>
                        @endif
                        @if (($pendingQuotes ?? 0) > 0)
                            <span class="badge bg-info text-white me-2">{{ $pendingQuotes }} Pending
                                Quote{{ $pendingQuotes > 1 ? 's' : '' }}</span>
                        @endif
                        requiring administrator review.
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @if (($pendingCreditCount ?? 0) > 0)
                        <a href="{{ route('admin.credit-approvals.index') }}"
                            class="btn btn-sm btn-warning text-dark font-weight-medium">
                            Review Credit Approvals &rarr;
                        </a>
                    @endif
                    @if (($pendingQuotes ?? 0) > 0)
                        <a href="{{ route('adminmyquotes') }}" class="btn btn-sm btn-outline-dark font-weight-medium">
                            Manage Quotes &rarr;
                        </a>
                    @endif
                </div>
            </div>
        @endif

        <!-- Row 1: KPI Stats Cards -->
        <div class="row g-3 mb-3">
            <!-- Total Customers -->
            <div class="col-xl-3 col-md-6">
                <a href="{{ route('allcustomers') }}" class="dash-stat-card">
                    <div>
                        <div class="dash-stat-top">
                            <div>
                                <div class="dash-stat-label">Total Customers</div>
                                <h3 class="dash-stat-value">{{ number_format($totalCustomers) }}</h3>
                            </div>
                            <div class="dash-stat-icon-wrap dash-stat-icon-blue">
                                <i class="icon-bx-user"></i>
                            </div>
                        </div>
                    </div>
                    <div class="dash-stat-meta">
                        <span class="dash-stat-meta-badge dash-badge-blue">
                            +{{ $thisMonthCustomers }}
                        </span>
                        <span>new this month</span>
                    </div>
                </a>
            </div>

            <!-- Total Orders -->
            <div class="col-xl-3 col-md-6">
                <a href="{{ route('adminorders') }}" class="dash-stat-card">
                    <div>
                        <div class="dash-stat-top">
                            <div>
                                <div class="dash-stat-label">Total Orders</div>
                                <h3 class="dash-stat-value">{{ number_format($totalOrders) }}</h3>
                            </div>
                            <div class="dash-stat-icon-wrap dash-stat-icon-green">
                                <i class="icon-bx-cart"></i>
                            </div>
                        </div>
                    </div>
                    <div class="dash-stat-meta">
                        <span class="dash-stat-meta-badge dash-badge-green">
                            {{ $thisMonthOrders }} orders
                        </span>
                        <span>recorded in {{ now()->format('M') }}</span>
                    </div>
                </a>
            </div>

            <!-- Total Revenue -->
            <div class="col-xl-3 col-md-6">
                <a href="{{ route('adminorders') }}" class="dash-stat-card">
                    <div>
                        <div class="dash-stat-top">
                            <div>
                                <div class="dash-stat-label">Total Revenue</div>
                                <h3 class="dash-stat-value">{{ formatAmount($totalRevenue) }}</h3>
                            </div>
                            <div class="dash-stat-icon-wrap dash-stat-icon-amber">
                                <i class="icon-bx-dollar"></i>
                            </div>
                        </div>
                    </div>
                    <div class="dash-stat-meta">
                        <span class="dash-stat-meta-badge dash-badge-amber">
                            Avg {{ formatAmount($avgOrderValue) }}
                        </span>
                        <span>per order</span>
                    </div>
                </a>
            </div>

            <!-- Pending Quotes & Approvals -->
            <div class="col-xl-3 col-md-6">
                <a href="{{ route('adminmyquotes') }}" class="dash-stat-card">
                    <div>
                        <div class="dash-stat-top">
                            <div>
                                <div class="dash-stat-label">Pending Quotes</div>
                                <h3 class="dash-stat-value">{{ number_format($pendingQuotes) }}</h3>
                            </div>
                            <div class="dash-stat-icon-wrap dash-stat-icon-purple">
                                <i class="icon-bx-chat"></i>
                            </div>
                        </div>
                    </div>
                    <div class="dash-stat-meta">
                        @if (($pendingCreditCount ?? 0) > 0)
                            <span class="dash-stat-meta-badge dash-badge-purple">
                                {{ $pendingCreditCount }} pending credit
                            </span>
                            <span>review needed</span>
                        @else
                            <span class="dash-stat-meta-badge dash-badge-purple">Active</span>
                            <span>quotes awaiting response</span>
                        @endif
                    </div>
                </a>
            </div>
        </div>

        <!-- Row 2: Charts Section -->
        <div class="row g-3 mb-3">
            <!-- Monthly Sales & Revenue Trend Chart -->
            <div class="col-xl-8">
                <div class="dash-card h-100 mb-0">
                    <div class="dash-card-header">
                        <div>
                            <h4 class="dash-card-title">Sales & Revenue Trend</h4>
                            <p class="dash-card-subtitle">Monthly revenue progression and order volume over recent months
                            </p>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-light text-dark font-weight-medium border px-2 py-1">
                                {{ now()->format('M Y') }}: {{ formatAmount($thisMonthRevenue) }}
                            </span>
                        </div>
                    </div>
                    <div class="dash-card-body py-2 px-3">
                        <div id="revenue-overview-chart" style="min-height: 200px;"></div>
                    </div>
                </div>
            </div>

            <!-- Order Status Breakdown Donut Chart -->
            <div class="col-xl-4">
                <div class="dash-card h-100 mb-0">
                    <div class="dash-card-header">
                        <div>
                            <h4 class="dash-card-title">Order Status Distribution</h4>
                            <p class="dash-card-subtitle">Current distribution of {{ $totalOrders }} orders</p>
                        </div>
                    </div>
                    <div class="dash-card-body py-2 px-3 d-flex flex-column justify-content-between">
                        <div id="order-status-donut" style="min-height: 155px;"></div>
                        <div class="row g-2 text-center pt-2 border-top mt-1">
                            <div class="col-4">
                                <div class="text-muted font-size-11">Pending</div>
                                <div class="fw-bold text-warning font-size-13">{{ $statusPending }}</div>
                            </div>
                            <div class="col-4">
                                <div class="text-muted font-size-11">Processing</div>
                                <div class="fw-bold text-primary font-size-13">{{ $statusProcessing }}</div>
                            </div>
                            <div class="col-4">
                                <div class="text-muted font-size-11">Completed</div>
                                <div class="fw-bold text-success font-size-13">{{ $statusCompleted + $statusShipped }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 3: Recent Orders & Newest Customers -->
        <div class="row g-3 align-items-stretch">
            <!-- Recent Orders Table -->
            <div class="col-xl-8">
                <div class="dash-card mb-0 h-100 d-flex flex-column">
                    <div class="dash-card-header">
                        <div>
                            <h4 class="dash-card-title">Recent Orders</h4>
                            <p class="dash-card-subtitle">Latest customer purchases across the storefront</p>
                        </div>
                        <a href="{{ route('adminorders') }}" class="btn btn-sm btn-outline-primary">
                            View All Orders &rarr;
                        </a>
                    </div>
                    <div class="p-0">
                        <div class="table-responsive dash-orders-wrapper">
                            <table class="dash-table">
                                <colgroup>
                                    <col style="width: 16%;">
                                    <col style="width: 26%;">
                                    <col style="width: 12%;">
                                    <col style="width: 14%;">
                                    <col style="width: 13%;">
                                    <col style="width: 12%;">
                                    <col style="width: 7%;">
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Payment</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentOrders->take(5) as $order)
                                        @php
                                            $custName =
                                                $order->companyname ?:
                                                trim($order->bfirstname . ' ' . $order->blastname);
                                            if (empty($custName)) {
                                                $custName = $order->user->name ?? 'Guest Customer';
                                            }
                                            $initial = strtoupper(substr($custName, 0, 1) ?: 'C');
                                            $statusSlug = strtolower(trim($order->status ?: 'pending'));
                                        @endphp
                                        <tr>
                                            <td>
                                                <a href="{{ route('adminorderdetail', $order->id) }}"
                                                    class="dash-order-id">
                                                    #{{ ltrim($order->orderno ?: (string) $order->id, '#') }}
                                                </a>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="dash-avatar-initial">{{ $initial }}</span>
                                                    <div class="text-truncate" style="max-width: 125px;">
                                                        <div class="fw-semibold text-truncate">{{ $custName }}</div>
                                                        <small
                                                            class="text-muted text-truncate d-block">{{ $order->email }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fw-bold text-dark font-size-12">
                                                {{ formatAmount($order->totalamount) }}
                                            </td>
                                            <td>
                                                <span class="text-capitalize text-muted font-size-11">
                                                    {{ str_replace('_', ' ', $order->payment_method ?: 'Credit Card') }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="dash-status-pill dash-status-{{ $statusSlug }}">
                                                    {{ ucfirst($order->status ?: 'Pending') }}
                                                </span>
                                            </td>
                                            <td class="text-muted font-size-11 whitespace-nowrap">
                                                {{ $order->created_at ? $order->created_at->format('M d, Y') : 'N/A' }}
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('adminorderdetail', $order->id) }}"
                                                    class="text-primary font-weight-semibold font-size-12"
                                                    title="View Order">
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">
                                                No recent orders found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Newest Customers -->
            <div class="col-xl-4">
                <div class="dash-card mb-0 h-100 d-flex flex-column">
                    <div class="dash-card-header">
                        <div>
                            <h4 class="dash-card-title">Newest Customers</h4>
                            <p class="dash-card-subtitle">Recently registered accounts</p>
                        </div>
                        <a href="{{ route('allcustomers') }}" class="btn btn-sm btn-link p-0 text-primary">All &rarr;</a>
                    </div>
                    <div class="dash-card-body px-3 py-1">
                        @forelse ($recentCustomers->take(5) as $user)
                            @php
                                $uName = trim($user->name . ' ' . ($user->lname ?? ''));
                                if (empty($uName)) {
                                    $uName = $user->company ?: 'Customer #' . $user->id;
                                }
                                $uInitial = strtoupper(substr($uName, 0, 1) ?: 'U');
                            @endphp
                            <div class="dash-user-item">
                                <div class="dash-user-info">
                                    <span class="dash-avatar-initial">{{ $uInitial }}</span>
                                    <div style="flex: 1; min-width: 0; max-width: 220px;">
                                        <div class="dash-user-name">{{ $uName }}</div>
                                        <div class="dash-user-email">{{ $user->email }}</div>
                                    </div>
                                </div>
                                <div class="dash-user-date">
                                    {{ $user->created_at ? $user->created_at->diffForHumans(null, true) : 'N/A' }}
                                </div>
                            </div>
                        @empty
                            <p class="text-muted small py-2 mb-0">No customers registered yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script src="{{ asset('backend/assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Revenue & Orders Trend Area Chart
            var chartLabels = @json($chartLabels);
            var chartRevenues = @json($chartRevenues);
            var chartOrderCounts = @json($chartOrderCounts);

            var revenueOptions = {
                chart: {
                    type: 'area',
                    height: 200,
                    toolbar: {
                        show: false
                    },
                    fontFamily: 'inherit'
                },
                series: [{
                    name: 'Revenue ($)',
                    data: chartRevenues
                }, {
                    name: 'Orders',
                    data: chartOrderCounts
                }],
                colors: ['#0958a3', '#10b981'],
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth',
                    width: [2.5, 2]
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.35,
                        opacityTo: 0.05,
                        stops: [0, 95, 100]
                    }
                },
                xaxis: {
                    categories: chartLabels,
                    labels: {
                        style: {
                            colors: '#64748b',
                            fontSize: '11px'
                        }
                    },
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    }
                },
                yaxis: [{
                    title: {
                        text: 'Revenue ($)',
                        style: {
                            color: '#0958a3',
                            fontSize: '11px',
                            fontWeight: 600
                        }
                    },
                    labels: {
                        formatter: function(val) {
                            return '$' + Number(val).toLocaleString(undefined, {
                                maximumFractionDigits: 0
                            });
                        },
                        style: {
                            colors: '#64748b',
                            fontSize: '11px'
                        }
                    }
                }, {
                    opposite: true,
                    title: {
                        text: 'Orders Count',
                        style: {
                            color: '#10b981',
                            fontSize: '11px',
                            fontWeight: 600
                        }
                    },
                    labels: {
                        formatter: function(val) {
                            return Math.round(val);
                        },
                        style: {
                            colors: '#64748b',
                            fontSize: '11px'
                        }
                    }
                }],
                grid: {
                    borderColor: '#f1f5f9',
                    strokeDashArray: 4
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                    fontSize: '12px',
                    markers: {
                        radius: 12
                    }
                },
                tooltip: {
                    shared: true,
                    intersect: false,
                    y: {
                        formatter: function(y, {
                            seriesIndex
                        }) {
                            if (seriesIndex === 0) {
                                return '$' + Number(y).toLocaleString(undefined, {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });
                            }
                            return Math.round(y) + ' orders';
                        }
                    }
                }
            };

            var revChartEl = document.querySelector("#revenue-overview-chart");
            if (revChartEl && typeof ApexCharts !== 'undefined') {
                var revChart = new ApexCharts(revChartEl, revenueOptions);
                revChart.render();
            }

            // Order Status Donut Chart
            var statusCounts = [
                {{ $statusPending }},
                {{ $statusProcessing }},
                {{ $statusCompleted + $statusShipped }},
                {{ $statusCancelled + $statusRefunded }}
            ];

            var donutOptions = {
                chart: {
                    type: 'donut',
                    height: 155,
                    fontFamily: 'inherit'
                },
                series: statusCounts,
                labels: ['Pending', 'Processing', 'Completed', 'Cancelled/Refunded'],
                colors: ['#f59e0b', '#0958a3', '#10b981', '#ef4444'],
                plotOptions: {
                    pie: {
                        donut: {
                            size: '68%',
                            labels: {
                                show: true,
                                name: {
                                    fontSize: '11px',
                                    color: '#64748b'
                                },
                                value: {
                                    fontSize: '18px',
                                    fontWeight: 700,
                                    color: '#0f172a',
                                    formatter: function(val) {
                                        return val;
                                    }
                                },
                                total: {
                                    show: true,
                                    label: 'Total Orders',
                                    fontSize: '10px',
                                    color: '#64748b',
                                    formatter: function(w) {
                                        return w.globals.seriesTotals.reduce(function(a, b) {
                                            return a + b;
                                        }, 0);
                                    }
                                }
                            }
                        }
                    }
                },
                dataLabels: {
                    enabled: false
                },
                legend: {
                    show: false
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + ' orders';
                        }
                    }
                }
            };

            var donutChartEl = document.querySelector("#order-status-donut");
            if (donutChartEl && typeof ApexCharts !== 'undefined') {
                var donutChart = new ApexCharts(donutChartEl, donutOptions);
                donutChart.render();
            }
        });
    </script>
@endpush
