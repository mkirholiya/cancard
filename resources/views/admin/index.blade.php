@extends('admin.adminmaster')

@section('admincontent')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h3 class="">Dashboard</h3>
                </div>
            </div>
        </div>
        <div class="row">
            <!-- Stats Cards -->
            <div class="col-xl-3 col-md-6">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="mb-2">{{ $totalCustomers }}</h5>
                                <p class="text-muted mb-0 font-size-13">Total Customers</p>
                            </div>
                            <div class="avatar-sm bg-primary bg-soft rounded flex-shrink-0">
                                <i class="icon-bx-user text-primary font-size-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="mb-2">{{ $totalOrders }}</h5>
                                <p class="text-muted mb-0 font-size-13">Total Orders</p>
                            </div>
                            <div class="avatar-sm bg-success bg-soft rounded flex-shrink-0">
                                <i class="icon-bx-cart text-success font-size-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="mb-2">{{ formatAmount($totalRevenue) }}</h5>
                                <p class="text-muted mb-0 font-size-13">Total Revenue</p>
                            </div>
                            <div class="avatar-sm bg-warning bg-soft rounded flex-shrink-0">
                                <i class="icon-bx-dollar text-warning font-size-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="mb-2">{{ $pendingQuotes }}</h5>
                                <p class="text-muted mb-0 font-size-13">Pending Quotes</p>
                            </div>
                            <div class="avatar-sm bg-info bg-soft rounded flex-shrink-0">
                                <i class="icon-bx-file text-info font-size-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="card-title mb-0">Quick Actions</h5>
                                <p class="text-muted mb-0 font-size-13">Common tasks and shortcuts</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-3 col-md-6 mb-3">
                                <a href="{{ route('allcustomers') }}" class="quick-action-card">
                                    <div class="action-card">
                                        <div class="action-icon bg-primary bg-soft">
                                            <i class="icon-bx-user text-primary"></i>
                                        </div>
                                        <div class="action-content">
                                            <h6 class="mb-1">View Customers</h6>
                                            <p class="text-muted mb-0 font-size-12">Manage customer accounts</p>
                                        </div>
                                        <div class="action-arrow">
                                            <i class="icon-bx-right-arrow-alt"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <a href="{{ route('adminorders') }}" class="quick-action-card">
                                    <div class="action-card">
                                        <div class="action-icon bg-success bg-soft">
                                            <i class="icon-bx-cart text-success"></i>
                                        </div>
                                        <div class="action-content">
                                            <h6 class="mb-1">View Orders</h6>
                                            <p class="text-muted mb-0 font-size-12">Track and manage orders</p>
                                        </div>
                                        <div class="action-arrow">
                                            <i class="icon-bx-right-arrow-alt"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <a href="{{ route('adminmyquotes') }}" class="quick-action-card">
                                    <div class="action-card">
                                        <div class="action-icon bg-warning bg-soft">
                                            <i class="icon-bx-chat text-warning"></i>
                                        </div>
                                        <div class="action-content">
                                            <h6 class="mb-1">View Quotes</h6>
                                            <p class="text-muted mb-0 font-size-12">Review customer quotes</p>
                                        </div>
                                        <div class="action-arrow">
                                            <i class="icon-bx-right-arrow-alt"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <a href="{{ route('allproduct') }}" class="quick-action-card">
                                    <div class="action-card">
                                        <div class="action-icon bg-info bg-soft">
                                            <i class="icon-bx-box text-info"></i>
                                        </div>
                                        <div class="action-content">
                                            <h6 class="mb-1">View Products</h6>
                                            <p class="text-muted mb-0 font-size-12">Manage product inventory</p>
                                        </div>
                                        <div class="action-arrow">
                                            <i class="icon-bx-right-arrow-alt"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
        /* Stats Cards */
        .stats-card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .stats-card:nth-child(1) {
            border-left-color: #0d6efd;
        }

        .stats-card:nth-child(2) {
            border-left-color: #198754;
        }

        .stats-card:nth-child(3) {
            border-left-color: #ffc107;
        }

        .stats-card:nth-child(4) {
            border-left-color: #0dcaf0;
        }

        .avatar-sm {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Quick Actions */
        .quick-action-card {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .quick-action-card:hover {
            text-decoration: none;
            color: inherit;
        }

        .action-card {
            padding: 1.5rem;
            border: 1px solid #e9ecef;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            background: #fff;
            position: relative;
            overflow: hidden;
        }

        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #0d6efd, #0dcaf0);
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        .quick-action-card:hover .action-card::before {
            transform: translateX(0);
        }

        .quick-action-card:hover .action-card {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            border-color: #0d6efd;
            transform: translateY(-2px);
        }

        .action-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 20px;
            transition: all 0.3s ease;
        }

        .quick-action-card:hover .action-icon {
            transform: scale(1.1);
        }

        .action-content h6 {
            font-weight: 600;
            color: #495057;
            transition: color 0.3s ease;
        }

        .quick-action-card:hover .action-content h6 {
            color: #0d6efd;
        }

        .action-arrow {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            color: #adb5bd;
            transition: all 0.3s ease;
        }

        .quick-action-card:hover .action-arrow {
            color: #0d6efd;
            transform: translateX(3px);
        }
        </style>
    </div>
@endsection
