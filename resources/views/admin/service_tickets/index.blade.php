@extends('admin.adminmaster')

@section('title', 'Service Tickets Support')

@section('admincontent')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="icon-mdi-view-dashboard-outline me-1"></i>Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Service Tickets</li>
                </ol>
            </nav>
            <h4 class="mb-0 font-size-18 fw-bold">Service Tickets Support</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body border-bottom">
                <form action="{{ route('admin.service-tickets.index') }}" method="GET" class="row gy-2 gx-3 align-items-center">
                    <div class="col-sm-auto">
                        <label class="visually-hidden" for="search-input">Search</label>
                        <input type="text" name="search" class="form-control" id="search-input" placeholder="Ticket #, subject, contact name, email..." value="{{ request('search') }}" style="min-width: 280px;">
                    </div>
                    
                    <div class="col-sm-auto">
                        <label class="visually-hidden" for="status-filter">Status</label>
                        <select name="status" class="form-select" id="status-filter">
                            <option value="">All Statuses</option>
                            <option value="Open" {{ request('status') === 'Open' ? 'selected' : '' }}>Open</option>
                            <option value="In Progress" {{ request('status') === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Pending Customer" {{ request('status') === 'Pending Customer' ? 'selected' : '' }}>Pending Customer</option>
                            <option value="Resolved" {{ request('status') === 'Resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="Closed" {{ request('status') === 'Closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>

                    @if($isSuperAdmin)
                        <div class="col-sm-auto">
                            <label class="visually-hidden" for="assigned-filter">Assigned Sub-Admin</label>
                            <select name="assigned_to" class="form-select" id="assigned-filter">
                                <option value="">All Assigned Admins</option>
                                <option value="unassigned" {{ request('assigned_to') === 'unassigned' ? 'selected' : '' }}>Unassigned</option>
                                @foreach($subAdmins as $adminUser)
                                    <option value="{{ $adminUser->id }}" {{ request('assigned_to') == $adminUser->id ? 'selected' : '' }}>
                                        {{ $adminUser->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="col-sm-auto">
                        <button type="submit" class="btn btn-primary"><i class="icon-mdi-magnify mr-1"></i> Filter</button>
                        @if(request('search') || request('status') || request('assigned_to'))
                            <a href="{{ route('admin.service-tickets.index') }}" class="btn btn-secondary"><i class="icon-mdi-close mr-1"></i> Clear</a>
                        @endif
                    </div>
                </form>
            </div>
            
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="icon-mdi-check-all me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-sm align-middle text-nowrap w-100">
                        <thead class="table-light">
                            <tr>
                                <th>Ticket #</th>
                                <th>Contact Name</th>
                                <th>Email</th>
                                <th>Company</th>
                                <th>Product Name</th>
                                <th>Serial Number</th>
                                <th>Subject</th>
                                <th>Date Created</th>
                                <th>Status</th>
                                <th>Assigned Sub-Admin</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tickets as $ticket)
                                @php
                                    $badgeClass = 'bg-secondary';
                                    if ($ticket->status === 'Open') $badgeClass = 'bg-primary';
                                    elseif ($ticket->status === 'In Progress') $badgeClass = 'bg-warning text-dark';
                                    elseif ($ticket->status === 'Pending Customer') $badgeClass = 'bg-danger';
                                    elseif ($ticket->status === 'Resolved') $badgeClass = 'bg-success';
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.service-tickets.show', $ticket->id) }}" class="fw-bold">
                                            {{ $ticket->ticket_number }}
                                        </a>
                                    </td>
                                    <td>{{ $ticket->contact_name }}</td>
                                    <td>{{ $ticket->email }}</td>
                                    <td>{{ $ticket->company_name }}</td>
                                    <td>{{ $ticket->product_name }}</td>
                                    <td class="font-monospace">{{ $ticket->serial_number }}</td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 240px;" title="{{ $ticket->subject }}">
                                            {{ $ticket->subject }}
                                        </div>
                                    </td>
                                    <td>{{ $ticket->created_at->format('Y-m-d H:i') }}</td>
                                    <td>
                                        <span class="badge {{ $badgeClass }} font-size-11">
                                            {{ $ticket->status }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($isSuperAdmin)
                                            <select
                                                class="form-select form-select-sm py-0 font-size-12 assign-ticket-select"
                                                style="min-width: 140px;"
                                                data-ticket-id="{{ $ticket->id }}"
                                                data-assign-url="{{ route('admin.service-tickets.assign', $ticket->id) }}"
                                                data-csrf="{{ csrf_token() }}">
                                                <option value="">-- Unassigned --</option>
                                                @foreach($subAdmins as $adminUser)
                                                    <option value="{{ $adminUser->id }}" {{ $ticket->assigned_to == $adminUser->id ? 'selected' : '' }}>
                                                        {{ $adminUser->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @else
                                            @if($ticket->assignedAdmin)
                                                <span class="badge bg-info text-dark font-size-11">
                                                    <i class="icon-mdi-account-check me-1"></i> {{ $ticket->assignedAdmin->name }}
                                                </span>
                                            @else
                                                <span class="badge bg-light text-muted font-size-11 border">Unassigned</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.service-tickets.show', $ticket->id) }}" class="btn btn-outline-primary btn-sm py-0 px-2 waves-effect waves-light">View / Edit</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center py-5 text-muted">
                                        <i class="icon-mdi-tools d-block mb-3 font-size-28 text-muted"></i>
                                        No tickets found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    {!! $tickets->links('pagination::bootstrap-4') !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Toast container --}}
<div aria-live="polite" aria-atomic="true" class="position-fixed top-0 end-0 p-3" style="z-index: 1090;" id="assign-toast-container"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    /**
     * Show a Bootstrap 5 toast for ticket assignment feedback.
     * @param {'success'|'warning'|'error'} type
     * @param {string} message
     */
    function showAssignToast(type, message) {
        const colors = {
            success : { bg: '#198754', icon: 'mdi-check-circle-outline' },
            warning : { bg: '#ffc107', icon: 'mdi-alert-outline' },
            error   : { bg: '#dc3545', icon: 'mdi-alert-circle-outline' },
        };
        const cfg    = colors[type] || colors.error;
        const textCl = type === 'warning' ? 'text-dark' : 'text-white';
        const id     = 'toast-' + Date.now();

        const html = `
        <div id="${id}" class="toast align-items-center border-0 ${textCl}" role="alert" aria-live="assertive"
             style="background-color:${cfg.bg}; min-width:260px;"
             data-bs-autohide="true" data-bs-delay="3500">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2">
                    <i class="mdi ${cfg.icon} fs-5"></i>
                    <span>${message}</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>`;

        const container = document.getElementById('assign-toast-container');
        container.insertAdjacentHTML('beforeend', html);
        const el = document.getElementById(id);
        const toast = new bootstrap.Toast(el);
        toast.show();
        el.addEventListener('hidden.bs.toast', () => el.remove());
    }

    // Delegate change event for all assign selects
    document.querySelectorAll('.assign-ticket-select').forEach(function (select) {
        select.addEventListener('change', function () {
            const url    = this.dataset.assignUrl;
            const csrf   = this.dataset.csrf;
            const value  = this.value;
            const prev   = this.dataset.prev || this.querySelector('option[selected]')?.value || '';

            // Optimistically mark current value as "prev" for revert on error
            this.dataset.prev = value;

            fetch(url, {
                method : 'POST',
                headers: {
                    'Content-Type' : 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN' : csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept'       : 'application/json',
                },
                body: new URLSearchParams({ assigned_to: value, _token: csrf }),
            })
            .then(r => r.json())
            .then(data => {
                showAssignToast(data.status, data.message);
                if (data.status === 'error') {
                    // Revert selection on hard error
                    select.value = prev;
                }
            })
            .catch(() => {
                showAssignToast('error', 'An error occurred. Please try again.');
                select.value = prev;
            });
        });
    });
});
</script>
@endpush
