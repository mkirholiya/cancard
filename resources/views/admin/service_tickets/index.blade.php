@extends('admin.adminmaster')

@section('title', 'Service Tickets')

@push('styles')
    <style>
        #service-tickets-datatable {
            font-size: 13px;
        }

        #service-tickets-datatable thead th {
            background-color: #f8fafc !important;
            color: #475569;
            font-weight: 600;
            font-size: 12.5px;
            text-transform: none;
            letter-spacing: normal;
            padding: 10px 12px !important;
            vertical-align: middle;
            border-bottom: 1px solid #e2e8f0 !important;
            white-space: nowrap;
        }

        #service-tickets-datatable tbody td {
            padding: 8px 12px !important;
            vertical-align: middle;
            color: #1e293b;
            border-color: #f1f5f9;
        }

        #service-tickets-datatable tbody tr:hover {
            background-color: #f8fafc;
        }

        .dataTables_wrapper .dataTables_length label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: #64748b;
            font-weight: 400;
            margin-bottom: 0;
        }

        .dataTables_wrapper .dataTables_length select {
            width: auto;
            border-radius: 6px;
            border-color: #cbd5e1;
            padding: 4px 28px 4px 8px;
            font-size: 0.85rem;
        }

        .dataTables_wrapper .dataTables_info {
            font-size: 0.85rem;
            color: #64748b;
            padding-top: 0;
        }

        .dataTables_wrapper .dataTables_paginate {
            padding-top: 0;
        }
    </style>
@endpush

@section('admincontent')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h4 class="mb-0 font-size-18 fw-bold">Service Tickets</h4>
            <div class="page-title-right d-flex align-items-center gap-2">
                <button type="button" class="btn btn-primary waves-effect waves-light px-3" data-bs-toggle="modal" data-bs-target="#addTicketModal">
                    Add Ticket
                </button>
                <ol class="breadcrumb m-0 d-none d-md-flex">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Service Tickets</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Status Counts KPI Cards -->
<div class="row mb-4">
    <div class="col-xl">
        <div role="button" class="card border-0 shadow-sm mb-3 mb-xl-0 cursor-pointer stat-card" data-status="">
            <div class="card-body p-3 text-center">
                <span class="text-muted font-size-12 fw-semibold text-uppercase d-block mb-1">Total</span>
                <h4 class="mb-0 fw-bold text-dark">{{ number_format($counts['total'] ?? 0) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-xl">
        <div role="button" class="card border-0 shadow-sm mb-3 mb-xl-0 cursor-pointer stat-card" data-status="Open">
            <div class="card-body p-3 text-center">
                <span class="text-primary font-size-12 fw-semibold text-uppercase d-block mb-1">Open</span>
                <h4 class="mb-0 fw-bold text-primary">{{ number_format($counts['open'] ?? 0) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-xl">
        <div role="button" class="card border-0 shadow-sm mb-3 mb-xl-0 cursor-pointer stat-card" data-status="In Progress">
            <div class="card-body p-3 text-center">
                <span class="text-warning font-size-12 fw-semibold text-uppercase d-block mb-1">In Progress</span>
                <h4 class="mb-0 fw-bold text-warning">{{ number_format($counts['inprogress'] ?? 0) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-xl">
        <div role="button" class="card border-0 shadow-sm mb-3 mb-xl-0 cursor-pointer stat-card" data-status="Pending">
            <div class="card-body p-3 text-center">
                <span class="text-danger font-size-12 fw-semibold text-uppercase d-block mb-1">Pending</span>
                <h4 class="mb-0 fw-bold text-danger">{{ number_format($counts['pending'] ?? 0) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-xl">
        <div role="button" class="card border-0 shadow-sm mb-3 mb-xl-0 cursor-pointer stat-card" data-status="Resolved">
            <div class="card-body p-3 text-center">
                <span class="text-success font-size-12 fw-semibold text-uppercase d-block mb-1">Resolved</span>
                <h4 class="mb-0 fw-bold text-success">{{ number_format($counts['resolved'] ?? 0) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-xl">
        <div role="button" class="card border-0 shadow-sm mb-3 mb-xl-0 cursor-pointer stat-card" data-status="Closed">
            <div class="card-body p-3 text-center">
                <span class="text-secondary font-size-12 fw-semibold text-uppercase d-block mb-1">Closed</span>
                <h4 class="mb-0 fw-bold text-secondary">{{ number_format($counts['closed'] ?? 0) }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Main Table Card -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="card-title mb-0 font-size-16 fw-semibold">
                        <i class="icon-mdi-format-list-bulleted me-1 text-primary"></i> Service Tickets List
                    </h5>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <div class="d-flex align-items-center gap-1">
                            <label for="status-filter" class="form-label mb-0 font-size-13 text-muted text-nowrap">Status:</label>
                            <select class="form-select" id="status-filter" style="min-width: 140px;">
                                <option value="">All Statuses</option>
                                <option value="Open" {{ request('status') === 'Open' ? 'selected' : '' }}>Open</option>
                                <option value="In Progress" {{ request('status') === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Resolved" {{ request('status') === 'Resolved' ? 'selected' : '' }}>Resolved</option>
                                <option value="Closed" {{ request('status') === 'Closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                        </div>

                        @if($isSuperAdmin)
                            <div class="d-flex align-items-center gap-1">
                                <label for="assigned-filter" class="form-label mb-0 font-size-13 text-muted text-nowrap">Assigned to:</label>
                                <select class="form-select" id="assigned-filter" style="min-width: 160px;">
                                    <option value="">All Admins</option>
                                    <option value="unassigned" {{ request('assigned_to') === 'unassigned' ? 'selected' : '' }}>Unassigned</option>
                                    @foreach($subAdmins as $adminUser)
                                        <option value="{{ $adminUser->id }}" {{ request('assigned_to') == $adminUser->id ? 'selected' : '' }}>
                                            {{ $adminUser->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <button type="button" class="btn btn-light text-secondary border px-2" id="btn-reset-filters">
                            <i class="icon-mdi-refresh me-1"></i> Reset
                        </button>

                        <button type="button" class="btn text-white px-3 d-flex align-items-center gap-1" id="btn-export-tickets" title="Download Excel (.xlsx)" style="background: #107c41; border-color: #107c41; font-weight: 500;">
                            <i class="icon-mdi-download font-size-14"></i>
                            <span>Export XLSX</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div id="ajax-alert-container"></div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                        <i class="icon-mdi-check-all me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive" style="min-height: 380px;">
                    <table id="service-tickets-datatable" class="table table-hover align-middle mb-0 nowrap w-100 font-size-13">
                        <thead class="table-light">
                            <tr>
                                <th class="text-nowrap">Ticket #</th>
                                <th class="text-nowrap">Age</th>
                                <th class="text-nowrap">Customer No</th>
                                <th class="text-nowrap">Created By</th>
                                <th class="text-nowrap">Contact Person</th>
                                <th class="text-nowrap">Email</th>
                                <th class="text-nowrap">Company</th>
                                <th class="text-nowrap">Product Name</th>
                                <th class="text-nowrap">Serial No</th>
                                <th class="text-nowrap">PO No</th>
                                <th>Location</th>
                                <th>Ship to</th>
                                <th class="text-nowrap">Work Order No</th>
                                <th class="text-nowrap">Case No</th>
                                <th>Subject</th>
                                <th class="text-nowrap">Date</th>
                                <th class="text-nowrap">Status</th>
                                <th class="text-nowrap">Assigned to</th>
                                <th class="text-center text-nowrap">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loaded via DataTables Server-Side AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Ticket Modal -->
<div class="modal fade" id="addTicketModal" tabindex="-1" aria-labelledby="addTicketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form id="add-ticket-modal-form" action="{{ route('admin.service-tickets.store') }}" method="POST" class="modal-content border-0 shadow" style="max-height: 90vh;">
            @csrf
            <div class="modal-header bg-light py-3 border-bottom flex-shrink-0">
                <div class="d-flex align-items-center gap-2">
                    <i class="icon-mdi-tools text-primary font-size-18"></i>
                    <h5 class="modal-title font-size-16 fw-semibold text-dark" id="addTicketModalLabel">Add Service Ticket</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 overflow-auto" style="max-height: calc(90vh - 130px);">
                <div id="modal-error-alert" class="alert alert-danger d-none mb-3">
                    <ul class="mb-0 ps-3" id="modal-error-list"></ul>
                </div>

                <!-- Row 1: Created By & Reference No -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="modal_created_by" class="form-label fw-semibold font-size-13 mb-1">
                            Created By <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="modal_created_by" name="created_by" value="{{ $admin->name ?? '' }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="modal_customer_no" class="form-label fw-semibold font-size-13 mb-1">
                            Customer No 
                        </label>
                        <input type="text" class="form-control" id="modal_customer_no" name="customer_no" placeholder="e.g. CUST-2026-001">
                    </div>
                </div>

                <!-- Row 2: Contact Person Name & Contact Email -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="modal_contact_name" class="form-label fw-semibold font-size-13 mb-1">
                            Contact Person Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="modal_contact_name" name="contact_name" placeholder="Full Name" required>
                    </div>

                    <div class="col-md-6">
                        <label for="modal_email" class="form-label fw-semibold font-size-13 mb-1">
                            Contact Person Email Id <span class="text-danger">*</span>
                        </label>
                        <input type="email" class="form-control" id="modal_email" name="email" placeholder="name@company.com" required>
                    </div>
                </div>

                <!-- Row 2.5: Phone & Company Name -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="modal_phone" class="form-label fw-semibold font-size-13 mb-1">
                            Contact Phone 
                        </label>
                        <input type="text" class="form-control" id="modal_phone" name="phone" placeholder="e.g. (555) 000-0000">
                    </div>

                    <div class="col-md-6">
                        <label for="modal_company_name" class="form-label fw-semibold font-size-13 mb-1">
                            Company Name 
                        </label>
                        <input type="text" class="form-control" id="modal_company_name" name="company_name" placeholder="e.g. Acme Corp">
                    </div>
                </div>

                <!-- Row 3: Product Name & Manufacturer -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="modal_product_name" class="form-label fw-semibold font-size-13 mb-1">
                            Product Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="modal_product_name" name="product_name" placeholder="e.g. Card Embosser / Printer" required>
                    </div>

                    <div class="col-md-6">
                        <label for="modal_manufacture" class="form-label fw-semibold font-size-13 mb-1">
                            Manufacturer 
                        </label>
                        <input type="text" class="form-control" id="modal_manufacture" name="manufacture" placeholder="e.g. Matica, Zebra">
                    </div>
                </div>

                <!-- Row 3.5: Product Serial No & P O No -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="modal_serial_number" class="form-label fw-semibold font-size-13 mb-1">
                            Product Serial No 
                        </label>
                        <input type="text" class="form-control font-monospace" id="modal_serial_number" name="serial_number" placeholder="e.g. SN-84920482">
                    </div>

                    <div class="col-md-6">
                        <label for="modal_po_no" class="form-label fw-semibold font-size-13 mb-1">
                            P O No: 
                        </label>
                        <input type="text" class="form-control" id="modal_po_no" name="po_no" placeholder="e.g. PO-98421">
                    </div>
                </div>

                <!-- Row 4: Location & Ship to -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="modal_location" class="form-label fw-semibold font-size-13 mb-1">
                            Location <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="modal_location" name="location" rows="2" placeholder="Equipment site / location address" required></textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="modal_ship_to" class="form-label fw-semibold font-size-13 mb-1">
                            Ship to
                        </label>
                        <textarea class="form-control" id="modal_ship_to" name="ship_to" rows="2" placeholder="Shipping destination address"></textarea>
                    </div>
                </div>

                <!-- Row 4.5: Tracking No & Tracking Company -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="modal_tracking_no" class="form-label fw-semibold font-size-13 mb-1">
                            Tracking No 
                        </label>
                        <input type="text" class="form-control" id="modal_tracking_no" name="tracking_no" placeholder="Tracking Number">
                    </div>

                    <div class="col-md-6">
                        <label for="modal_tracking_company" class="form-label fw-semibold font-size-13 mb-1">
                            Tracking Company 
                        </label>
                        <input type="text" class="form-control" id="modal_tracking_company" name="tracking_company" placeholder="UPS, Fedex etc">
                    </div>
                </div>

                <!-- Row 5: Work Order No & Case No -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="modal_work_order_no" class="form-label fw-semibold font-size-13 mb-1">
                            Work Order No 
                        </label>
                        <input type="text" class="form-control" id="modal_work_order_no" name="work_order_no" placeholder="e.g. WO-4820">
                    </div>

                    <div class="col-md-6">
                        <label for="modal_case_no" class="form-label fw-semibold font-size-13 mb-1">
                            Case No 
                        </label>
                        <input type="text" class="form-control" id="modal_case_no" name="case_no" placeholder="e.g. CASE-1092">
                    </div>
                </div>

                <!-- Row 6: Subject -->
                <div class="row g-3 mb-3">
                    <div class="col-12">
                        <label for="modal_subject" class="form-label fw-semibold font-size-13 mb-1">
                            Subject <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="modal_subject" name="subject" placeholder="Summary of ticket / request" required>
                    </div>
                </div>

                <!-- Collapsible Additional Details -->
                <div class="border-top pt-3 mt-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="modal_assigned_to" class="form-label font-size-12 text-muted mb-1">Assign to Admin</label>
                            <select class="form-select" id="modal_assigned_to" name="assigned_to">
                                <option value="">Unassigned</option>
                                @foreach($allActiveAdmins as $adminUser)
                                    <option value="{{ $adminUser->id }}">{{ $adminUser->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="modal_status" class="form-label font-size-12 text-muted mb-1">Status</label>
                            <select class="form-select" id="modal_status" name="status">
                                <option value="Open" selected>Open</option>
                                <option value="In Progress">In Progress</option>
                                <option value="Pending">Pending</option>
                                <option value="Resolved">Resolved</option>
                                <option value="Closed">Closed</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="modal_description" class="form-label font-size-12 text-muted mb-1">Notes / Issue Description</label>
                            <textarea class="form-control" id="modal_description" name="description" rows="2" placeholder="Initial diagnostics, service notes..."></textarea>
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch mt-1">
                                <input class="form-check-input" type="checkbox" id="modal_notify_customer" name="notify_customer" value="1" checked>
                                <label class="form-check-label font-size-12 text-muted" for="modal_notify_customer">
                                    Send email notification to Contact Person
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light py-2 flex-shrink-0">
                <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary px-4" id="modal-submit-btn">
                    <i class="icon-mdi-check me-1"></i> Create Ticket
                </button>
            </div>
        </form>
    </div>
</div>
<!-- Edit Ticket Modal -->
<div class="modal fade" id="editTicketModal" tabindex="-1" aria-labelledby="editTicketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form id="edit-ticket-modal-form" method="POST" class="modal-content border-0 shadow" style="max-height: 90vh;">
            @csrf
            <input type="hidden" id="edit_ticket_id" name="ticket_id" value="">
            <div class="modal-header bg-light py-3 border-bottom flex-shrink-0">
                <div class="d-flex align-items-center gap-2">
                    <i class="icon-mdi-pencil text-primary font-size-18"></i>
                    <h5 class="modal-title font-size-16 fw-semibold text-dark" id="editTicketModalLabel">
                        Edit Service Ticket <span id="edit_modal_ticket_number" class="text-primary font-monospace ms-1"></span>
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 overflow-auto" style="max-height: calc(90vh - 130px);">
                <div id="edit-modal-error-alert" class="alert alert-danger d-none mb-3">
                    <ul class="mb-0 ps-3" id="edit-modal-error-list"></ul>
                </div>

                <!-- Row 1: Created By & Customer No -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="edit_modal_created_by" class="form-label fw-semibold font-size-13 mb-1">
                            Created By <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="edit_modal_created_by" name="created_by" required>
                    </div>

                    <div class="col-md-6">
                        <label for="edit_modal_customer_no" class="form-label fw-semibold font-size-13 mb-1">
                            Customer No
                        </label>
                        <input type="text" class="form-control" id="edit_modal_customer_no" name="customer_no" placeholder="e.g. CUST-2026-001">
                    </div>
                </div>

                <!-- Row 2: Contact Person Name & Contact Email -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="edit_modal_contact_name" class="form-label fw-semibold font-size-13 mb-1">
                            Contact Person Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="edit_modal_contact_name" name="contact_name" placeholder="Full Name" required>
                    </div>

                    <div class="col-md-6">
                        <label for="edit_modal_email" class="form-label fw-semibold font-size-13 mb-1">
                            Contact Person Email Id <span class="text-danger">*</span>
                        </label>
                        <input type="email" class="form-control" id="edit_modal_email" name="email" placeholder="name@company.com" required>
                    </div>
                </div>

                <!-- Row 2.5: Phone & Company Name -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="edit_modal_phone" class="form-label fw-semibold font-size-13 mb-1">
                            Contact Phone
                        </label>
                        <input type="text" class="form-control" id="edit_modal_phone" name="phone" placeholder="e.g. (555) 000-0000">
                    </div>

                    <div class="col-md-6">
                        <label for="edit_modal_company_name" class="form-label fw-semibold font-size-13 mb-1">
                            Company Name
                        </label>
                        <input type="text" class="form-control" id="edit_modal_company_name" name="company_name" placeholder="e.g. Acme Corp">
                    </div>
                </div>

                <!-- Row 3: Product Name & Manufacturer -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="edit_modal_product_name" class="form-label fw-semibold font-size-13 mb-1">
                            Product Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="edit_modal_product_name" name="product_name" placeholder="e.g. Card Embosser / Printer" required>
                    </div>

                    <div class="col-md-6">
                        <label for="edit_modal_manufacture" class="form-label fw-semibold font-size-13 mb-1">
                            Manufacturer
                        </label>
                        <input type="text" class="form-control" id="edit_modal_manufacture" name="manufacture" placeholder="e.g. Matica, Zebra">
                    </div>
                </div>

                <!-- Row 3.5: Product Serial No & P O No -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="edit_modal_serial_number" class="form-label fw-semibold font-size-13 mb-1">
                            Product Serial No
                        </label>
                        <input type="text" class="form-control font-monospace" id="edit_modal_serial_number" name="serial_number" placeholder="e.g. SN-84920482">
                    </div>

                    <div class="col-md-6">
                        <label for="edit_modal_po_no" class="form-label fw-semibold font-size-13 mb-1">
                            P O No:
                        </label>
                        <input type="text" class="form-control" id="edit_modal_po_no" name="po_no" placeholder="e.g. PO-98421">
                    </div>
                </div>

                <!-- Row 4: Location & Ship to -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="edit_modal_location" class="form-label fw-semibold font-size-13 mb-1">
                            Location <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="edit_modal_location" name="location" rows="2" placeholder="Equipment site / location address" required></textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="edit_modal_ship_to" class="form-label fw-semibold font-size-13 mb-1">
                            Ship to
                        </label>
                        <textarea class="form-control" id="edit_modal_ship_to" name="ship_to" rows="2" placeholder="Shipping destination address"></textarea>
                    </div>
                </div>

                <!-- Row 4.5: Tracking No & Tracking Company -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="edit_modal_tracking_no" class="form-label fw-semibold font-size-13 mb-1">
                            Tracking No
                        </label>
                        <input type="text" class="form-control" id="edit_modal_tracking_no" name="tracking_no" placeholder="Tracking Number">
                    </div>

                    <div class="col-md-6">
                        <label for="edit_modal_tracking_company" class="form-label fw-semibold font-size-13 mb-1">
                            Tracking Company
                        </label>
                        <input type="text" class="form-control" id="edit_modal_tracking_company" name="tracking_company" placeholder="UPS, Fedex etc">
                    </div>
                </div>

                <!-- Row 5: Work Order No & Case No -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="edit_modal_work_order_no" class="form-label fw-semibold font-size-13 mb-1">
                            Work Order No
                        </label>
                        <input type="text" class="form-control" id="edit_modal_work_order_no" name="work_order_no" placeholder="e.g. WO-4820">
                    </div>

                    <div class="col-md-6">
                        <label for="edit_modal_case_no" class="form-label fw-semibold font-size-13 mb-1">
                            Case No
                        </label>
                        <input type="text" class="form-control" id="edit_modal_case_no" name="case_no" placeholder="e.g. CASE-1092">
                    </div>
                </div>

                <!-- Row 6: Subject -->
                <div class="row g-3 mb-3">
                    <div class="col-12">
                        <label for="edit_modal_subject" class="form-label fw-semibold font-size-13 mb-1">
                            Subject <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="edit_modal_subject" name="subject" placeholder="Summary of ticket / request" required>
                    </div>
                </div>

                <!-- Row 7: Status & Assignee -->
                <div class="border-top pt-3 mt-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="edit_modal_status" class="form-label font-size-12 text-muted mb-1">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="edit_modal_status" name="status" required>
                                <option value="Open">Open</option>
                                <option value="In Progress">In Progress</option>
                                <option value="Pending">Pending</option>
                                <option value="Resolved">Resolved</option>
                                <option value="Closed">Closed</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="edit_modal_assigned_to" class="form-label font-size-12 text-muted mb-1">Assign to Admin</label>
                            <select class="form-select" id="edit_modal_assigned_to" name="assigned_to">
                                <option value="">Unassigned</option>
                                @foreach($allActiveAdmins as $adminUser)
                                    <option value="{{ $adminUser->id }}">{{ $adminUser->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light py-2 flex-shrink-0">
                <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary px-4" id="edit-modal-submit-btn">
                    <i class="icon-mdi-check me-1"></i> Update Ticket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    if ($.fn.DataTable.isDataTable('#service-tickets-datatable')) {
        $('#service-tickets-datatable').DataTable().destroy();
    }

    var table = $('#service-tickets-datatable').DataTable({
        destroy: true,
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.service-tickets.index') }}",
            data: function (d) {
                d.status = $('#status-filter').val();
                d.assigned_to = $('#assigned-filter').val();
            }
        },
        columns: [
            { data: 'ticket_number', name: 'ticket_number', className: 'text-nowrap' },
            { data: 'age', name: 'created_at', className: 'text-nowrap' },
            { data: 'reference_no', name: 'reference_no', className: 'text-nowrap font-monospace' },
            { data: 'created_by', name: 'created_by', className: 'text-nowrap' },
            { data: 'contact_name', name: 'contact_name', className: 'text-nowrap' },
            { data: 'email', name: 'email', className: 'text-nowrap' },
            { data: 'company_name', name: 'company_name', className: 'text-nowrap' },
            { data: 'product_name', name: 'product_name' },
            { data: 'serial_number', name: 'serial_number', className: 'text-nowrap' },
            { data: 'po_no', name: 'po_no', className: 'text-nowrap' },
            { data: 'location', name: 'location' },
            { data: 'ship_to', name: 'ship_to' },
            { data: 'work_order_no', name: 'work_order_no', className: 'text-nowrap font-monospace' },
            { data: 'case_no', name: 'case_no', className: 'text-nowrap font-monospace' },
            { data: 'subject', name: 'subject' },
            { data: 'created_at', name: 'created_at', className: 'text-nowrap' },
            { data: 'status', name: 'status', className: 'text-nowrap' },
            { data: 'assigned_to', name: 'assigned_to', className: 'text-nowrap' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-center text-nowrap' }
        ],
        order: [[1, 'asc']],
        responsive: false,
        autoWidth: false,
        pageLength: 10,
        drawCallback: function() {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
        }
    });

    // Refresh table when status or assigned_to filters change (server-side filter)
    $('#status-filter, #assigned-filter').on('change', function() {
        table.draw();
    });

    // Stat cards click filter handler
    $('.stat-card').on('click', function() {
        var statusVal = $(this).data('status');
        $('#status-filter').val(statusVal).trigger('change');
    });

    // Reset filters button
    $('#btn-reset-filters').on('click', function() {
        $('#status-filter').val('');
        if ($('#assigned-filter').length) {
            $('#assigned-filter').val('');
        }
        table.search('').draw();
    });

    // Export service tickets to Excel (.xlsx)
    $('#btn-export-tickets').on('click', function() {
        var $btn = $(this);
        var originalHtml = $btn.html();
        var params = new URLSearchParams();
        var status = $('#status-filter').val();
        var assignedTo = $('#assigned-filter').length ? $('#assigned-filter').val() : '';
        var searchVal = table.search();

        if (status) params.append('status', status);
        if (assignedTo) params.append('assigned_to', assignedTo);
        if (searchVal) params.append('search', searchVal);

        var qs = params.toString();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Exporting...');
        window.location.href = "{{ route('admin.service-tickets.export') }}" + (qs ? '?' + qs : '');

        setTimeout(function() {
            $btn.prop('disabled', false).html(originalHtml);
        }, 2000);
    });

    // Handle Add Ticket Modal Form Submit via AJAX
    $('#add-ticket-modal-form').on('submit', function(e) {
        e.preventDefault();

        var $form = $(this);
        var $submitBtn = $('#modal-submit-btn');
        var $errAlert = $('#modal-error-alert');
        var $errList = $('#modal-error-list');

        $errAlert.addClass('d-none');
        $errList.empty();
        $submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Creating...');

        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function(response) {
                $submitBtn.prop('disabled', false).html('<i class="icon-mdi-check me-1"></i> Create Ticket');
                
                // Hide modal
                var modalEl = document.getElementById('addTicketModal');
                var modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (modalInstance) {
                    modalInstance.hide();
                }

                // Reset form fields except created_by
                var createdByVal = $('#modal_created_by').val();
                $form[0].reset();
                $('#modal_created_by').val(createdByVal);
                $('#modal_notify_customer').prop('checked', true);

                // Show success alert above table
                var alertHtml = '<div class="alert alert-success alert-dismissible fade show mb-3" role="alert">' +
                    '<i class="icon-mdi-check-all me-2"></i> ' + (response.message || 'Ticket created successfully!') +
                    ' <a href="' + response.redirect_url + '" class="alert-link ms-2"><i class="icon-mdi-eye me-1"></i>View Ticket</a>' +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                    '</div>';
                $('#ajax-alert-container').html(alertHtml);

                // Reload DataTables table
                table.ajax.reload(null, false);
            },
            error: function(xhr) {
                $submitBtn.prop('disabled', false).html('<i class="icon-mdi-check me-1"></i> Create Ticket');
                
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function(field, messages) {
                        $.each(messages, function(i, msg) {
                            $errList.append('<li>' + msg + '</li>');
                        });
                    });
                    $errAlert.removeClass('d-none');
                } else {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'An error occurred while creating the ticket. Please try again.';
                    $errList.append('<li>' + msg + '</li>');
                    $errAlert.removeClass('d-none');
                }
            }
        });
    });

    // Handle Click on Edit Ticket Button - Open Modal with filled data
    $(document).on('click', '.btn-edit-ticket', function(e) {
        e.preventDefault();
        var ticketId = $(this).data('id');
        var $btn = $(this);
        var originalHtml = $btn.html();

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

        $.ajax({
            url: "{{ url('admin/service-tickets') }}/" + ticketId + "/edit",
            method: 'GET',
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function(response) {
                $btn.prop('disabled', false).html(originalHtml);

                if (response.status === 'success' && response.ticket) {
                    var t = response.ticket;
                    $('#edit_ticket_id').val(t.id);
                    $('#edit_modal_ticket_number').text('#' + t.ticket_number);
                    $('#edit_modal_created_by').val(t.created_by || '');
                    $('#edit_modal_customer_no').val(t.customer_no || t.reference_no || '');
                    $('#edit_modal_contact_name').val(t.contact_name || '');
                    $('#edit_modal_email').val(t.email || '');
                    $('#edit_modal_phone').val(t.phone || '');
                    $('#edit_modal_company_name').val(t.company_name || '');
                    $('#edit_modal_product_name').val(t.product_name || '');
                    $('#edit_modal_manufacture').val(t.manufacture || '');
                    $('#edit_modal_serial_number').val(t.serial_number || '');
                    $('#edit_modal_po_no').val(t.po_no || '');
                    $('#edit_modal_location').val(t.location || '');
                    $('#edit_modal_ship_to').val(t.ship_to || '');
                    $('#edit_modal_tracking_no').val(t.tracking_no || '');
                    $('#edit_modal_tracking_company').val(t.tracking_company || '');
                    $('#edit_modal_work_order_no').val(t.work_order_no || '');
                    $('#edit_modal_case_no').val(t.case_no || '');
                    $('#edit_modal_subject').val(t.subject || '');
                    $('#edit_modal_status').val(t.status || 'Open');
                    $('#edit_modal_assigned_to').val(t.assigned_to || '');

                    $('#edit-modal-error-alert').addClass('d-none');
                    $('#edit-modal-error-list').empty();

                    var editModal = new bootstrap.Modal(document.getElementById('editTicketModal'));
                    editModal.show();
                } else {
                    alert(response.message || 'Unable to retrieve ticket details.');
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html(originalHtml);
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error loading ticket details.';
                alert(msg);
            }
        });
    });

    // Handle Edit Ticket Modal Form Submit via AJAX
    $('#edit-ticket-modal-form').on('submit', function(e) {
        e.preventDefault();

        var $form = $(this);
        var ticketId = $('#edit_ticket_id').val();
        var $submitBtn = $('#edit-modal-submit-btn');
        var $errAlert = $('#edit-modal-error-alert');
        var $errList = $('#edit-modal-error-list');

        $errAlert.addClass('d-none');
        $errList.empty();
        $submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Updating...');

        $.ajax({
            url: "{{ url('admin/service-tickets') }}/" + ticketId + "/update",
            method: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function(response) {
                $submitBtn.prop('disabled', false).html('<i class="icon-mdi-check me-1"></i> Update Ticket');

                // Hide modal
                var modalEl = document.getElementById('editTicketModal');
                var modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (modalInstance) {
                    modalInstance.hide();
                }

                // Show success alert above table
                var alertHtml = '<div class="alert alert-success alert-dismissible fade show mb-3" role="alert">' +
                    '<i class="icon-mdi-check-all me-2"></i> ' + (response.message || 'Ticket updated successfully!') +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                    '</div>';
                $('#ajax-alert-container').html(alertHtml);

                // Reload DataTables table
                table.ajax.reload(null, false);
            },
            error: function(xhr) {
                $submitBtn.prop('disabled', false).html('<i class="icon-mdi-check me-1"></i> Update Ticket');

                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function(field, messages) {
                        $.each(messages, function(i, msg) {
                            $errList.append('<li>' + msg + '</li>');
                        });
                    });
                    $errAlert.removeClass('d-none');
                } else {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'An error occurred while updating the ticket.';
                    $errList.append('<li>' + msg + '</li>');
                    $errAlert.removeClass('d-none');
                }
            }
        });
    });
});
</script>
@endpush
