@extends('layouts.frontend')
@section('content')

<main class="main-container myorderhere bg-light">
    <div class="myaccount-wrap py-4">
        <div class="container">
            <div class="myaccount-content-block row">
                <div class="col-md-3">
                    @include('frontend.myaccount.leftsidebar')
                </div>
                <div class="col-md-9">
                    <div class="right-con addresses-con">
                        <!-- Page Header -->
                        <div class="page-header mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="h4 mb-1 text-dark font-weight-bold">
                                        <i class="icon-sticky-note mr-2 text-primary"></i>My Orders
                                    </h2>
                                    <small class="text-muted">View and track your order history</small>
                                </div>
                                @if($orderlist->isNotEmpty())
                                <form action="" method="POST" class="form-inline">
                                    @csrf
                                    <div class="input-group">
                                        <input type="text" placeholder="Search order, PO" id="search_order" name="search_order"
                                               class="form-control search-input">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary search-btn" type="submit">
                                                <i class="icon-search mr-1"></i>Search
                                            </button>
                                        </div>
                                    </div>
                                </form>
                                @endif
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                            <div class="card-body">
                                @if($orderlist->isEmpty())
                                    <div class="text-center py-4 bg-white rounded">
                                        <i class="icon-clipboard-list fa-2x text-muted mb-3"></i>
                                        <h6 class="text-muted mb-2">No orders yet</h6>
                                        <small class="text-muted mb-3 d-block">Your order history will appear here once you make a purchase</small>
                                        <a href="{{ route('store') }}" class="btn btn-primary btn-sm">
                                            <i class="icon-shopping-bag mr-1"></i>Start Shopping
                                        </a>
                                    </div>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-hover orders-table">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th class="text-nowrap">Date</th>
                                                    <th class="text-nowrap">Order ID</th>
                                                    <th class="text-nowrap">PO</th>
                                                    <th class="text-nowrap">Status</th>
                                                    <th class="text-nowrap">Total</th>
                                                    <th class="text-nowrap">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($orderlist as $order)
                                                <tr class="order-row">
                                                    <td class="text-nowrap">{{ formatDate($order->order_date) }}</td>
                                                    <td class="text-nowrap">
                                                        <span class="font-weight-bold">#{{ ltrim($order->orderno, '#') }}</span>
                                                    </td>
                                                    <td class="text-nowrap">{{ $order->purchaseno ?: '-' }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ $order->status == 'Completed' ? 'success' : ($order->status == 'Pending' ? 'warning' : 'info') }} status-badge">
                                                            {{ $order->status }}
                                                        </span>
                                                    </td>
                                                    <td class="text-nowrap font-weight-bold text-primary">{{ formatAmount($order->totalamount) }}</td>
                                                    <td class="text-nowrap">
                                                        <a href="{{route('orderdetail',$order->id)}}" class="btn btn-sm btn-outline-primary action-btn">
                                                            <i class="icon-eye mr-1"></i>Details
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    {!! $orderlist->onEachSide(2)->links('pagination::bootstrap-custom', ['rounded' => true]) !!}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('styles')
<style>
.bg-light {
    background-color: #f8f9fa !important;
}

.page-header {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    box-shadow: 0 1px 6px rgba(0,0,0,0.04);
    margin-bottom: 1.5rem;
}

.search-input {
    border-radius: 6px 0 0 6px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.search-input:focus {
    border-color: var(--blue-600);
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
}

.search-btn {
    border-radius: 0 6px 6px 0;
    font-weight: 500;
    transition: all 0.3s ease;
}

.search-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
}

.orders-table {
    border-radius: 8px;
    overflow: hidden;
}

.orders-table thead th {
    border-bottom: 2px solid #e9ecef;
    font-weight: 600;
    color: #495057;
    background-color: #f8f9fa;
}

.order-row {
    transition: all 0.2s ease;
}

.order-row:hover {
    background-color: #f8f9fa;
    transform: translateX(2px);
}

.status-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    border-radius: 50px;
    font-weight: 500;
}

.action-btn {
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.action-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
}

.empty-state {
    border-radius: 8px;
    transition: all 0.3s ease;
}

.empty-state:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}

.btn {
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
}

@media (max-width: 768px) {
    .page-header {
        padding: 1rem;
    }

    .page-header .form-inline {
        margin-top: 1rem;
        width: 100%;
    }

    .input-group {
        width: 100%;
    }
}
</style>
@endpush