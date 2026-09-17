@extends('admin.adminmaster')

@section('title', 'Service Tickets Support')

@section('admincontent')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18 fw-bold">Service Tickets Support</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="icon-mdi-view-dashboard-outline me-1"></i>Dashboard</a></li>
                    <li class="breadcrumb-item active">Service Tickets</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Status Counts KPI Cards -->
<div class="row mb-4">
    <div class="col-xl">
        <div class="card border-0 shadow-sm mb-3 mb-xl-0 cursor-pointer stat-card" data-status="">
            <div class="card-body p-3 text-center">
                <span class="text-muted font-size-12 fw-semibold text-uppercase d-block mb-1">Total</span>
                <h4 class="mb-0 fw-bold text-dark">{{ number_format($counts['total'] ?? 0) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-xl">
        <div class="card border-0 shadow-sm mb-3 mb-xl-0 cursor-pointer stat-card" data-status="Open">
            <div class="card-body p-3 text-center">
                <span class="text-primary font-size-12 fw-semibold text-uppercase d-block mb-1">Open</span>
                <h4 class="mb-0 fw-bold text-primary">{{ number_format($counts['open'] ?? 0) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-xl">
        <div class="card border-0 shadow-sm mb-3 mb-xl-0 cursor-pointer stat-card" data-status="In Progress">
            <div class="card-body p-3 text-center">
                <span class="text-warning font-size-12 fw-semibold text-uppercase d-block mb-1">In Progress</span>
                <h4 class="mb-0 fw-bold text-warning">{{ number_format($counts['inprogress'] ?? 0) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-xl">
        <div class="card border-0 shadow-sm mb-3 mb-xl-0 cursor-pointer stat-card" data-status="Pending">
            <div class="card-body p-3 text-center">
                <span class="text-danger font-size-12 fw-semibold text-uppercase d-block mb-1">Pending</span>
                <h4 class="mb-0 fw-bold text-danger">{{ number_format($counts['pending'] ?? 0) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-xl">
        <div class="card border-0 shadow-sm mb-3 mb-xl-0 cursor-pointer stat-card" data-status="Resolved">
            <div class="card-body p-3 text-center">
                <span class="text-success font-size-12 fw-semibold text-uppercase d-block mb-1">Resolved</span>
                <h4 class="mb-0 fw-bold text-success">{{ number_format($counts['resolved'] ?? 0) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-xl">
        <div class="card border-0 shadow-sm mb-3 mb-xl-0 cursor-pointer stat-card" data-status="Closed">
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
                            <select class="form-select form-select-sm" id="status-filter" style="min-width: 140px;">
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
                                <select class="form-select form-select-sm" id="assigned-filter" style="min-width: 160px;">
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

                        <button type="button" class="btn btn-light btn-sm text-secondary border px-2" id="btn-reset-filters">
                            <i class="icon-mdi-refresh me-1"></i> Reset Filters
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                        <i class="icon-mdi-check-all me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="service-tickets-datatable" class="table table-bordered table-striped dt-responsive nowrap w-100 align-middle font-size-13">
                        <thead class="table-light">
                            <tr>
                                <th class="text-nowrap">Ticket #</th>
                                <th>Contact Name</th>
                                <th>Email</th>
                                <th>Company</th>
                                <th>Product Name</th>
                                <th>Serial Number</th>
                                <th>Subject</th>
                                <th class="text-nowrap">Date</th>
                                <th>Status</th>
                                <th>Assigned to</th>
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
            { data: 'contact_name', name: 'contact_name' },
            { data: 'email', name: 'email' },
            { data: 'company_name', name: 'company_name' },
            { data: 'product_name', name: 'product_name' },
            { data: 'serial_number', name: 'serial_number' },
            { data: 'subject', name: 'subject' },
            { data: 'created_at', name: 'created_at', className: 'text-nowrap' },
            { data: 'status', name: 'status' },
            { data: 'assigned_to', name: 'assigned_to' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-center text-nowrap' }
        ],
        order: [[7, 'desc']],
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
});
</script>
@endpush
