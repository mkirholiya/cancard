@extends('admin.adminmaster')
@section('admincontent')

@php
    $statusMap = [
        'succeeded' => ['color' => 'success',   'icon' => 'bx-check-circle'],
        'pending'   => ['color' => 'warning',   'icon' => 'bx-time-five'],
        'failed'    => ['color' => 'danger',    'icon' => 'bx-x-circle'],
        'cancelled' => ['color' => 'danger',    'icon' => 'bx-x-circle'],
        'refunded'  => ['color' => 'dark',      'icon' => 'bx-revision'],
    ];
    $orderSm = $statusMap[$order->status] ?? ['color' => 'secondary', 'icon' => 'bx-circle'];
@endphp

{{-- ─── PAGE-SCOPED STYLES ──────────────────────────────────── --}}
@push('styles')
<style>
/* ── Card headers ────────────────────────────────── */
.rf-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    background: #fff;
    border-bottom: 1px solid rgba(0,0,0,.07);
}
.rf-card-header-title {
    display: flex;
    align-items: center;
    font-size: 13px;
    font-weight: 600;
    color: #343a40;
    letter-spacing: .3px;
    margin: 0;
}
.rf-card-header-title i {
    font-size: 16px;
    margin-right: 8px;
    color: #556ee6;
    flex-shrink: 0;
}

/* ── Meta rows (key / value pairs) ───────────────── */
.rf-meta { padding: 9px 0; font-size: 13px; }
.rf-meta + .rf-meta { border-top: 1px solid rgba(0,0,0,.06); }
.rf-meta-label { color: #74788d; font-weight: 500; }
.rf-meta-value { font-weight: 600; color: #343a40; }
.rf-meta-total .rf-meta-label,
.rf-meta-total .rf-meta-value { font-size: 14px; font-weight: 700; }

/* ── Status badge ────────────────────────────────── */
.rf-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: .3px;
}

/* ── Form labels ─────────────────────────────────── */
.rf-label {
    font-size: 12px;
    font-weight: 600;
    color: #74788d;
    margin-bottom: 5px;
    display: block;
    letter-spacing: .2px;
}

/* ── Divider ─────────────────────────────────────── */
.rf-divider { border-color: #eff2f7; margin: 0; }

/* ── Summary amounts ─────────────────────────────── */
.rf-amount-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
    padding: 8px 16px;
    border-bottom: 1px solid #eff2f7;
    color: #495057;
}
.rf-amount-row:last-child { border-bottom: none; }
.rf-amount-row.total-row {
    background: #f8f9fe;
    font-weight: 700;
    font-size: 14px;
    color: #343a40;
}
.rf-amount-row.refundable-row {
    background: #f0fdf4;
    font-weight: 700;
    color: #1a7f64;
}
.rf-amount-row.refunded-row {
    color: #dc3545;
    font-weight: 600;
}
.rf-amount-label { color: inherit; }

/* ── Refund history table ────────────────────────── */
.rf-history-table th {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .5px;
    text-transform: uppercase;
    color: #74788d;
    background: #f8f9fa;
    padding: 9px 12px;
    border-bottom: 2px solid #eff2f7;
}
.rf-history-table td {
    font-size: 13px;
    vertical-align: middle;
    padding: 9px 12px;
    border-color: #eff2f7;
    color: #495057;
}
.rf-history-table tbody tr:hover { background: #f8f9fe; }

/* ── Sidebar sticky ──────────────────────────────── */
.rf-sidebar { position: sticky; top: 80px; }

/* ── Info code blocks ────────────────────────────── */
.rf-code {
    display: inline-block;
    font-size: 11px;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    padding: 1px 6px;
    font-family: 'Courier New', monospace;
    color: #495057;
    word-break: break-all;
}
</style>
@endpush

<div class="container-fluid">

    {{-- ─── PAGE HEADER ──────────────────────────────────────── --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">

                <div class="d-flex align-items-center">
                    <div>
                        <h4 class="mb-0 font-size-18">
                            Refund&nbsp;<span class="text-primary">&mdash;&nbsp;{{ $order->orderno }}</span>
                        </h4>
                        <p class="text-muted mb-0 mt-1" style="font-size:12px;">
                            <i class="bx bx-calendar mr-1"></i>
                            Order placed {{ formatDate($order->created_at) }}
                            @if($order->bfirstname)
                                &nbsp;&bull;&nbsp;
                                <i class="bx bx-user mr-1"></i>
                                {{ $order->bfirstname }} {{ $order->blastname }}
                            @endif
                        </p>
                    </div>
                    <span class="rf-status-badge badge-soft-{{ $orderSm['color'] }} ml-3">
                        <i class="bx {{ $orderSm['icon'] }}"></i>
                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                    </span>
                </div>

                <div class="page-title-right d-flex align-items-center" style="gap:8px;">
                    <a href="{{ route('admin.refunds.index') }}"
                       class="btn btn-light btn-sm waves-effect">
                        <i class="bx bx-list-ul mr-1"></i> All Refunds
                    </a>
                    <a href="{{ route('adminorderdetail', $order->id) }}"
                       class="btn btn-light btn-sm waves-effect">
                        <i class="bx bx-arrow-back mr-1"></i> Back to Order
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- ─── Flash Messages ──────────────────────────────────── --}}
    @if(session('alertsuccess'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="mdi mdi-check-circle mr-2"></i>{{ session('alertsuccess') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif
    @if(session('alerterror'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="mdi mdi-alert-circle mr-2"></i>{{ session('alerterror') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <div class="row">

        {{-- ─── LEFT — Sidebar info ──────────────────────────── --}}
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="rf-sidebar">

                {{-- ── Order Summary ── --}}
                <div class="card mb-4">
                    <div class="rf-card-header">
                        <h6 class="rf-card-header-title">
                            <i class="bx bx-receipt"></i> Order Summary
                        </h6>
                        <span class="badge badge-soft-{{ $orderSm['color'] }} font-size-11">
                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                        </span>
                    </div>

                    {{-- key / value meta --}}
                    <div class="card-body pb-2">
                        <div class="rf-meta d-flex justify-content-between">
                            <span class="rf-meta-label">Order No</span>
                            <span class="rf-meta-value">
                                <a href="{{ route('adminorderdetail', $order->id) }}" class="text-primary">
                                    {{ $order->orderno }}
                                </a>
                            </span>
                        </div>
                        <div class="rf-meta d-flex justify-content-between">
                            <span class="rf-meta-label">Date</span>
                            <span class="rf-meta-value">{{ formatDate($order->created_at) }}</span>
                        </div>
                        <div class="rf-meta d-flex justify-content-between">
                            <span class="rf-meta-label">Currency</span>
                            <span class="rf-meta-value">USD</span>
                        </div>
                        @if($order->payment_type)
                        <div class="rf-meta d-flex justify-content-between">
                            <span class="rf-meta-label">Payment Type</span>
                            <span class="rf-meta-value">{{ $order->payment_type }}</span>
                        </div>
                        @endif
                    </div>

                    <hr class="rf-divider">

                    {{-- amount breakdown --}}
                    <div class="rf-amount-row">
                        <span class="rf-amount-label">Subtotal</span>
                        <span>${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="rf-amount-row">
                        <span class="rf-amount-label">Tax</span>
                        <span>${{ number_format($order->tax, 2) }}</span>
                    </div>
                    <div class="rf-amount-row">
                        <span class="rf-amount-label">Shipping</span>
                        <span>${{ number_format($order->shipping, 2) }}</span>
                    </div>
                    @if($order->discountamount > 0)
                    <div class="rf-amount-row" style="color:#198754; font-weight:600;">
                        <span>Discount</span>
                        <span>-${{ number_format($order->discountamount, 2) }}</span>
                    </div>
                    @endif
                    <div class="rf-amount-row total-row">
                        <span>Order Total</span>
                        <span>${{ number_format($order->totalamount, 2) }}</span>
                    </div>
                    @if($totalRefunded > 0)
                    <div class="rf-amount-row refunded-row">
                        <span>Already Refunded</span>
                        <span>-${{ number_format($totalRefunded, 2) }}</span>
                    </div>
                    @endif
                    <div class="rf-amount-row refundable-row">
                        <span>Refundable Balance</span>
                        <span>${{ number_format($refundable, 2) }}</span>
                    </div>
                </div>

                {{-- ── Customer ── --}}
                @if($order->user)
                <div class="card mb-4">
                    <div class="rf-card-header">
                        <h6 class="rf-card-header-title">
                            <i class="bx bx-user"></i> Customer
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="rf-meta d-flex justify-content-between">
                            <span class="rf-meta-label">Name</span>
                            <span class="rf-meta-value">{{ $order->user->name }}</span>
                        </div>
                        <div class="rf-meta d-flex justify-content-between">
                            <span class="rf-meta-label">Email</span>
                            <span class="rf-meta-value" style="word-break:break-all;">{{ $order->user->email }}</span>
                        </div>
                        @if($order->user->phoneno)
                        <div class="rf-meta d-flex justify-content-between">
                            <span class="rf-meta-label">Phone</span>
                            <span class="rf-meta-value">{{ $order->user->phoneno }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                {{-- ── Payment Method ── --}}
                @if($payment)
                <div class="card mb-4">
                    <div class="rf-card-header">
                        <h6 class="rf-card-header-title">
                            <i class="bx bx-credit-card"></i> Payment Method
                        </h6>
                        @php
                            $pStatus = $payment->stripe_status ?? $payment->txn_status ?? '';
                            $pBadge  = $pStatus === 'succeeded' ? 'success' : ($pStatus === 'failed' ? 'danger' : 'warning');
                        @endphp
                        @if($pStatus)
                        <span class="badge badge-soft-{{ $pBadge }} font-size-11">
                            {{ ucfirst($pStatus) }}
                        </span>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="rf-meta d-flex justify-content-between">
                            <span class="rf-meta-label">Method</span>
                            <span class="rf-meta-value">{{ $payment->payment_method ?? 'Stripe' }}</span>
                        </div>
                        @if($payment->payment_intent_id)
                        <div class="rf-meta">
                            <div class="rf-meta-label mb-1">Intent ID</div>
                            <span class="rf-code">{{ $payment->payment_intent_id }}</span>
                        </div>
                        @endif
                        @if($payment->txn_id)
                        <div class="rf-meta">
                            <div class="rf-meta-label mb-1">Transaction ID</div>
                            <span class="rf-code">{{ $payment->txn_id }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                {{-- ── Refund History ── --}}
                @if($refunds->count())
                <div class="card">
                    <div class="rf-card-header">
                        <h6 class="rf-card-header-title">
                            <i class="bx bx-revision"></i> Refund History
                        </h6>
                        <span class="badge badge-soft-secondary font-size-11">
                            {{ $refunds->count() }} {{ $refunds->count() === 1 ? 'entry' : 'entries' }}
                        </span>
                    </div>
                    <div class="table-responsive">
                        <table class="table rf-history-table mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($refunds as $r)
                                @php
                                    $rBadge = $r->status === 'succeeded' ? 'success'
                                            : ($r->status === 'failed' ? 'danger' : 'warning');
                                    $rType  = \App\Models\Refund::TYPES[$r->type] ?? ucfirst($r->type);
                                @endphp
                                <tr>
                                    <td>{{ $r->created_at->format('M d, Y') }}</td>
                                    <td>{{ $rType }}</td>
                                    <td class="font-weight-600">${{ number_format($r->amount, 2) }}</td>
                                    <td>
                                        <span class="badge badge-soft-{{ $rBadge }}">
                                            {{ ucfirst($r->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif

            </div>{{-- rf-sidebar --}}
        </div>

        {{-- ─── RIGHT — Refund Form ───────────────────────────── --}}
        <div class="col-xl-8 col-lg-7">

            @if($refundable <= 0)

                {{-- Fully refunded notice --}}
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="bx bx-check-shield text-success" style="font-size:56px;"></i>
                        <h5 class="mt-3 mb-1">Fully Refunded</h5>
                        <p class="text-muted mb-4">
                            This order has been fully refunded. No further refund actions are available.
                        </p>
                        <a href="{{ route('adminorderdetail', $order->id) }}"
                           class="btn btn-primary waves-effect waves-light">
                            <i class="bx bx-arrow-back mr-1"></i> Back to Order
                        </a>
                    </div>
                </div>

            @elseif(!$payment || !$payment->payment_intent_id)

                {{-- Offline-only notice + form --}}
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="mdi mdi-alert mr-2"></i>
                    <strong>No Stripe payment found.</strong>
                    Only offline / manual refunds are available for this order.
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>

                <div class="card">
                    <div class="rf-card-header">
                        <h6 class="rf-card-header-title">
                            <i class="bx bx-money"></i> Issue Offline Refund
                        </h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.refund.process', $order->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="refund_type" value="offline">

                            <div class="form-group">
                                <label class="rf-label">Refund Amount (USD)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">$</span>
                                    </div>
                                    <input type="number" name="refund_amount" step="0.01" min="0.01"
                                        max="{{ $refundable }}"
                                        class="form-control @error('refund_amount') is-invalid @enderror"
                                        value="{{ old('refund_amount', number_format($refundable, 2)) }}" required>
                                    @error('refund_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="text-muted">Maximum refundable: <strong>${{ number_format($refundable, 2) }}</strong></small>
                            </div>

                            <div class="form-group">
                                <label class="rf-label">Reason (visible to customer)</label>
                                <input type="text" name="refund_reason"
                                    class="form-control @error('refund_reason') is-invalid @enderror"
                                    value="{{ old('refund_reason') }}"
                                    placeholder="e.g. Cheque / Bank transfer issued">
                                @error('refund_reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label class="rf-label">Internal Notes</label>
                                <textarea name="refund_notes" class="form-control" rows="3"
                                    placeholder="Optional notes visible only to admins…">{{ old('refund_notes') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-warning btn-block waves-effect waves-light">
                                <i class="mdi mdi-check mr-1"></i> Record Offline Refund
                            </button>
                        </form>
                    </div>
                </div>

            @else

                {{-- Full Stripe refund form --}}
                <div class="card">
                    <div class="rf-card-header">
                        <h6 class="rf-card-header-title">
                            <i class="mdi mdi-cash-refund" style="font-size:16px; margin-right:8px; color:#556ee6;"></i>
                            Process Refund
                        </h6>
                        <span class="text-muted" style="font-size:12px;">
                            Refundable: <strong class="text-success">${{ number_format($refundable, 2) }}</strong>
                        </span>
                    </div>
                    <div class="card-body">

                        <form action="{{ route('admin.refund.process', $order->id) }}" method="POST" id="refund-form">
                            @csrf

                            {{-- ── Refund Type ── --}}
                            <div class="form-group">
                                <label class="rf-label">Refund Type</label>
                                <div class="border rounded" style="padding: 4px 12px;">
                                    <div class="custom-control custom-radio py-2" style="border-bottom:1px solid #eff2f7;">
                                        <input class="custom-control-input" type="radio" name="refund_type"
                                            id="type_full" value="full"
                                            {{ old('refund_type', 'full') === 'full' ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-500" for="type_full">
                                            Full Refund
                                            <span class="text-muted ml-1" style="font-size:12px;">
                                                (${{ number_format($refundable, 2) }} returned to customer)
                                            </span>
                                        </label>
                                    </div>
                                    <div class="custom-control custom-radio py-2" style="border-bottom:1px solid #eff2f7;">
                                        <input class="custom-control-input" type="radio" name="refund_type"
                                            id="type_partial" value="partial"
                                            {{ old('refund_type') === 'partial' ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-500" for="type_partial">
                                            Partial Refund
                                            <span class="text-muted ml-1" style="font-size:12px;">
                                                (specify amount below)
                                            </span>
                                        </label>
                                    </div>
                                    <div class="custom-control custom-radio py-2">
                                        <input class="custom-control-input" type="radio" name="refund_type"
                                            id="type_offline" value="offline"
                                            {{ old('refund_type') === 'offline' ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-500" for="type_offline">
                                            Offline / Manual Refund
                                            <span class="text-muted ml-1" style="font-size:12px;">
                                                (no Stripe charge, record only)
                                            </span>
                                        </label>
                                    </div>
                                </div>
                                @error('refund_type')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- ── Amount (partial / offline only) ── --}}
                            <div id="amount-section" class="form-group d-none">
                                <label class="rf-label">Refund Amount (USD)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">$</span>
                                    </div>
                                    <input type="number" name="refund_amount" id="refund_amount"
                                        step="0.01" min="0.01" max="{{ $refundable }}"
                                        class="form-control @error('refund_amount') is-invalid @enderror"
                                        value="{{ old('refund_amount') }}" placeholder="e.g. 25.00">
                                    @error('refund_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="text-muted">Maximum: <strong>${{ number_format($refundable, 2) }}</strong></small>
                            </div>

                            {{-- ── Stripe Reason ── --}}
                            <div id="stripe-reason-section" class="form-group">
                                <label class="rf-label">Stripe Reason</label>
                                <select name="stripe_reason"
                                    class="form-control @error('stripe_reason') is-invalid @enderror">
                                    <option value="requested_by_customer"
                                        {{ old('stripe_reason', 'requested_by_customer') === 'requested_by_customer' ? 'selected' : '' }}>
                                        Requested by Customer
                                    </option>
                                    <option value="duplicate"
                                        {{ old('stripe_reason') === 'duplicate' ? 'selected' : '' }}>
                                        Duplicate
                                    </option>
                                    <option value="fraudulent"
                                        {{ old('stripe_reason') === 'fraudulent' ? 'selected' : '' }}>
                                        Fraudulent
                                    </option>
                                </select>
                                @error('stripe_reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- ── Reason (partial / offline only) ── --}}
                            <div id="reason-section" class="form-group d-none">
                                <label class="rf-label">Reason (visible to customer)</label>
                                <input type="text" name="refund_reason"
                                    class="form-control @error('refund_reason') is-invalid @enderror"
                                    value="{{ old('refund_reason') }}"
                                    placeholder="Brief reason for the refund">
                                @error('refund_reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- ── Internal Notes ── --}}
                            <div class="form-group">
                                <label class="rf-label">Internal Notes</label>
                                <textarea name="refund_notes" class="form-control" rows="3"
                                    placeholder="Optional notes visible only to admins…">{{ old('refund_notes') }}</textarea>
                            </div>

                            <hr class="rf-divider my-4">

                            <div class="alert alert-warning mb-4" style="font-size:13px;">
                                <i class="mdi mdi-alert mr-1"></i>
                                <strong>Irreversible action.</strong>
                                Stripe refunds cannot be undone. Please verify the amount before proceeding.
                            </div>

                            <button type="submit" class="btn btn-danger btn-block waves-effect waves-light" id="refund-submit">
                                <i class="mdi mdi-cash-refund mr-1"></i> Process Refund
                            </button>

                        </form>
                    </div>
                </div>

            @endif
        </div>

    </div>
</div>

@push('scripts')
<script>
(function () {
    const typeInputs         = document.querySelectorAll('input[name="refund_type"]');
    const amountSection      = document.getElementById('amount-section');
    const reasonSection      = document.getElementById('reason-section');
    const stripeReasonSec    = document.getElementById('stripe-reason-section');

    function toggleSections() {
        const sel = document.querySelector('input[name="refund_type"]:checked');
        if (!sel) return;
        const isPartial  = sel.value === 'partial';
        const isOffline  = sel.value === 'offline';
        const isOnline   = sel.value === 'full' || isPartial;

        if (amountSection)   amountSection.classList.toggle('d-none', !(isPartial || isOffline));
        if (reasonSection)   reasonSection.classList.toggle('d-none', sel.value === 'full');
        if (stripeReasonSec) stripeReasonSec.classList.toggle('d-none', isOffline);
    }

    typeInputs.forEach(el => el.addEventListener('change', toggleSections));
    toggleSections();

    const form = document.getElementById('refund-form');
    if (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm('Are you sure you want to process this refund? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    }
})();
</script>
@endpush

@endsection
