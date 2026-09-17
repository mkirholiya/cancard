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
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <h2 class="h4 mb-1 text-dark font-weight-bold pt-0">
                                        <i class="icon-box-open mr-2 text-primary"></i>My Orders
                                    </h2>
                                    <small class="text-muted">View and track your order history</small>
                                </div>
                            </div>
                        </div>

                        <!-- Flash Messages -->
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert" style="border-radius: 8px;">
                                <i class="icon-times-circle mr-2"></i>{{ session('error') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="border-radius: 8px;">
                                <i class="icon-check-circle mr-2"></i>{{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                            <div class="card-body">
                                @if(($totalOrders ?? 0) === 0)
                                    <div class="text-center py-5 bg-white rounded">
                                        <i class="icon-clipboard-list fa-3x text-muted mb-3 d-block opacity-50"></i>
                                        <h5 class="text-muted mb-2 font-weight-bold">No orders yet</h5>
                                        <small class="text-muted mb-4 d-block">Your order history will appear here once you make a purchase</small>
                                        <a href="{{ route('store') }}" class="btn btn-primary btn-sm px-3 py-2">
                                            <i class="icon-shopping-bag mr-1"></i>Start Shopping
                                        </a>
                                    </div>
                                @else
                                    <div class="orders-table-wrapper">
                                        <table id="orders-table" class="table table-hover orders-table w-100">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th class="text-nowrap">Date</th>
                                                    <th class="text-nowrap">Order ID</th>
                                                    <th class="text-nowrap">PO</th>
                                                    <th class="text-nowrap">Order Status</th>
                                                    <th class="text-nowrap">Payment Status</th>
                                                    <th class="text-nowrap">Total</th>
                                                    <th class="text-nowrap text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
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
@if(($totalOrders ?? 0) > 0)
<link rel="stylesheet" href="{{ asset('backend/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endif
<style>
.bg-light {
    background-color: #f8f9fa !important;
}

/* DataTables Top Controls */
.dataTables_wrapper .dataTables_length {
    margin-bottom: 0.5rem;
}

.dataTables_wrapper .dataTables_length label {
    font-size: 0.875rem;
    color: #495057;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    margin-bottom: 0;
}

.dataTables_wrapper .dataTables_length select {
    height: 36px;
    border-radius: 6px;
    border: 1px solid #ced4da;
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
    margin: 0 0.5rem;
    outline: none;
    transition: border-color 0.2s;
}

.dataTables_wrapper .dataTables_length select:focus {
    border-color: #0f2e5a;
    box-shadow: 0 0 0 0.2rem rgba(15, 46, 90, 0.15);
}

.dataTables_wrapper .dataTables_filter {
    margin-bottom: 0.5rem;
    text-align: right;
}

.dataTables_wrapper .dataTables_filter label {
    font-size: 0.875rem;
    color: #495057;
    margin-bottom: 0;
    width: 100%;
    max-width: 280px;
    position: relative;
    display: inline-block;
}

.dataTables_wrapper .dataTables_filter input {
    height: 38px;
    border-radius: 6px;
    border: 1px solid #ced4da;
    padding: 0.375rem 0.75rem 0.375rem 2.2rem;
    font-size: 0.875rem;
    width: 100% !important;
    background-color: #ffffff;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236c757d' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: 10px center;
    background-size: 14px 14px;
    outline: none;
    transition: all 0.2s ease;
}

.dataTables_wrapper .dataTables_filter input:focus {
    border-color: #0f2e5a;
    box-shadow: 0 0 0 0.2rem rgba(15, 46, 90, 0.15);
    background-color: #fff;
}

/* Layout & Horizontal Scroll Container Fixes */
.myaccount-content-block > .col-md-9 {
    min-width: 0;
    max-width: 100%;
}

.addresses-con {
    min-width: 0;
    max-width: 100%;
}

.addresses-con .card {
    max-width: 100%;
    overflow: hidden;
}

.addresses-con .card-body {
    max-width: 100%;
}

.orders-table-wrapper {
    width: 100%;
    max-width: 100%;
    min-width: 0;
}

.dataTables_wrapper {
    width: 100%;
    max-width: 100%;
}

.dataTables_wrapper .table-responsive {
    width: 100%;
    max-width: 100%;
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch;
    margin-bottom: 0.5rem;
    padding-bottom: 6px;
}

/* Custom scrollbar for better visibility and touch response */
.dataTables_wrapper .table-responsive::-webkit-scrollbar {
    height: 6px;
}

.dataTables_wrapper .table-responsive::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
}

.dataTables_wrapper .table-responsive::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}

.dataTables_wrapper .table-responsive::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* Orders Table */
.orders-table {
    border-collapse: separate;
    border-spacing: 0;
    width: 100% !important;
    min-width: 620px;
    margin-top: 0.5rem !important;
    margin-bottom: 0.5rem !important;
}

.orders-table thead th,
.orders-table tbody td {
    white-space: nowrap !important;
}

.orders-table thead th {
    background-color: #f8f9fa;
    color: #495057;
    font-weight: 600;
    font-size: 0.85rem;
    border-top: 1px solid #e9ecef;
    border-bottom: 2px solid #e9ecef;
    padding: 0.75rem 1rem;
    vertical-align: middle;
}

.orders-table tbody td {
    padding: 0.85rem 1rem;
    vertical-align: middle;
    font-size: 0.875rem;
    border-top: 1px solid #f1f5f9;
}

.orders-table tbody tr {
    transition: background-color 0.15s ease;
}

.orders-table tbody tr:hover {
    background-color: #f8fafc;
}

.status-badge {
    font-size: 0.75rem;
    padding: 0.35rem 0.65rem;
    border-radius: 50px;
    font-weight: 600;
    letter-spacing: 0.3px;
    text-transform: capitalize;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.status-badge.badge-soft-primary,
.status-badge.badge-primary {
    background-color: rgba(15, 46, 90, 0.1) !important;
    color: #0f2e5a !important;
    border: 1px solid rgba(15, 46, 90, 0.18) !important;
}

.status-badge.badge-soft-success,
.status-badge.badge-success {
    background-color: rgba(16, 185, 129, 0.12) !important;
    color: #059669 !important;
    border: 1px solid rgba(16, 185, 129, 0.22) !important;
}

.status-badge.badge-soft-warning,
.status-badge.badge-warning {
    background-color: rgba(245, 158, 11, 0.14) !important;
    color: #b45309 !important;
    border: 1px solid rgba(245, 158, 11, 0.25) !important;
}

.status-badge.badge-soft-danger,
.status-badge.badge-danger {
    background-color: rgba(239, 68, 68, 0.12) !important;
    color: #dc2626 !important;
    border: 1px solid rgba(239, 68, 68, 0.22) !important;
}

.status-badge.badge-soft-info,
.status-badge.badge-info {
    background-color: rgba(14, 165, 233, 0.12) !important;
    color: #0284c7 !important;
    border: 1px solid rgba(14, 165, 233, 0.22) !important;
}

.status-badge.badge-soft-secondary,
.status-badge.badge-secondary {
    background-color: rgba(100, 116, 139, 0.12) !important;
    color: #475569 !important;
    border: 1px solid rgba(100, 116, 139, 0.22) !important;
}

.action-btn {
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.8125rem;
    padding: 0.3rem 0.75rem;
    transition: all 0.2s ease;
}

.action-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(15, 46, 90, 0.15);
}

.dataTables_processing {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(255, 255, 255, 0.95);
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    padding: 0.75rem 1.5rem;
    z-index: 100;
}

/* ==========================================================
   Modern Pagination & Footer Controls Styling
   ========================================================== */
.dataTables_wrapper .dataTables_info {
    font-size: 0.875rem !important;
    color: #64748b !important;
    padding: 0 !important;
    margin: 0 !important;
    line-height: 36px !important;
    font-weight: 400;
}

.dataTables_wrapper .dataTables_paginate {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    margin: 0 !important;
    padding: 0 !important;
}

.dataTables_wrapper .dataTables_paginate ul.pagination {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 5px !important;
    margin: 0 !important;
    padding: 0 !important;
    list-style: none !important;
    border: none !important;
}

.dataTables_wrapper .dataTables_paginate .page-item {
    margin: 0 !important;
    padding: 0 !important;
    display: inline-block !important;
}

.dataTables_wrapper .dataTables_paginate .page-item .page-link {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    height: 36px !important;
    min-width: 36px !important;
    width: auto !important;
    max-width: none !important;
    padding: 0 12px !important;
    margin: 0 !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    line-height: 1 !important;
    color: #475569 !important;
    background-color: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 6px !important;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04) !important;
    text-decoration: none !important;
    text-align: center !important;
    transition: all 0.2s ease !important;
    cursor: pointer !important;
}

.dataTables_wrapper .dataTables_paginate .page-item:hover:not(.disabled):not(.active) .page-link {
    background-color: #f8fafc !important;
    border-color: #cbd5e1 !important;
    color: var(--blue-600) !important;
}

.dataTables_wrapper .dataTables_paginate .page-item.active .page-link {
    background-color: var(--blue-600) !important;
    border-color: var(--blue-600) !important;
    color: #ffffff !important;
    font-weight: 600 !important;
    box-shadow: 0 2px 6px rgba(9, 88, 163, 0.25) !important;
}

.dataTables_wrapper .dataTables_paginate .page-item.disabled .page-link {
    background-color: #f8fafc !important;
    border-color: #e2e8f0 !important;
    color: #94a3b8 !important;
    cursor: not-allowed !important;
    opacity: 0.65 !important;
    pointer-events: none !important;
    box-shadow: none !important;
}

.dataTables_wrapper .dataTables_paginate .page-item.previous .page-link,
.dataTables_wrapper .dataTables_paginate .page-item.next .page-link {
    padding: 0 14px !important;
    font-weight: 500 !important;
}

@media (max-width: 767.98px) {
    .addresses-con .card-body {
        padding: 1rem 0.75rem !important;
    }
    .dataTables_wrapper .dataTables_filter {
        text-align: left;
        margin-top: 0.5rem;
    }
    .dataTables_wrapper .dataTables_filter label {
        max-width: 100%;
    }
    .dataTables_wrapper .dataTables_info {
        text-align: center !important;
        line-height: 1.5 !important;
        margin-bottom: 0.75rem !important;
    }
    .dataTables_wrapper .dataTables_paginate {
        justify-content: center !important;
        width: 100% !important;
    }
    .dataTables_wrapper .dataTables_paginate ul.pagination {
        justify-content: center !important;
    }
    .dataTables_wrapper .dataTables_paginate .page-item .page-link {
        height: 34px !important;
        min-width: 34px !important;
        padding: 0 10px !important;
        font-size: 0.8125rem !important;
    }
}
</style>
@endpush

@push('scripts')
@if(($totalOrders ?? 0) > 0)
<script src="{{ asset('backend/assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('backend/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script>
$(document).ready(function() {
    var ordersTable = $('#orders-table').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: {
            url: "{{ route('orders') }}",
            type: "GET",
            error: function(xhr, error, code) {
                console.error('DataTables error:', error, code);
            }
        },
        columns: [
            { data: 'date', name: 'created_at' },
            { data: 'orderno', name: 'orderno' },
            { data: 'purchaseno', name: 'purchaseno' },
            { data: 'status', name: 'status' },
            { data: 'payment_status', name: 'payment_status' },
            { data: 'totalamount', name: 'totalamount' },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center text-nowrap' }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            processing: '<div class="d-flex align-items-center justify-content-center py-2"><div class="spinner-border spinner-border-sm text-primary mr-2" role="status"></div><span class="text-muted font-weight-500">Loading orders...</span></div>',
            search: "_INPUT_",
            searchPlaceholder: "Search order no, PO, status...",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ orders",
            infoEmpty: "Showing 0 to 0 of 0 orders",
            infoFiltered: "(filtered from _MAX_ total)",
            zeroRecords: '<div class="text-center py-4 text-muted"><i class="icon-search fa-2x mb-2 d-block opacity-50"></i>No matching orders found</div>',
            emptyTable: '<div class="text-center py-4 text-muted"><i class="icon-clipboard-list fa-2x mb-2 d-block opacity-50"></i>No orders found</div>',
            paginate: {
                previous: '<i class="icon-angle-left mr-1"></i> Previous',
                next: 'Next <i class="icon-angle-right ml-1"></i>'
            }
        },
        dom: "<'row align-items-center justify-content-between '<'col-12 col-md-auto mb-2 mb-md-0'l><'col-12 col-md-auto'f>>" +
             "<'row'<'col-12 px-0'<'table-responsive'tr>>>" +
             "<'row align-items-center justify-content-between mt-3 pt-3 border-top'<'col-12 col-md-auto mb-2 mb-md-0'i><'col-12 col-md-auto'p>>",
        drawCallback: function() {
            $('.dataTables_paginate ul.pagination').removeClass('pagination-rounded');
        }
    });

    // Debounce search input for responsive AJAX requests
    var searchInput = $('div.dataTables_filter input');
    searchInput.unbind('input').unbind('keyup');
    var searchTimer = null;
    searchInput.on('input', function() {
        var val = this.value;
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            ordersTable.search(val).draw();
        }, 350);
    });
});
</script>
@endif
@endpush