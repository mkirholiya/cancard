@extends('layouts.frontend')

@section('content')
<main class="main-container bg-light py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                @include('frontend.myaccount.leftsidebar')
            </div>
            
            <div class="col-md-9">
                <!-- Page Header -->
                <div class="page-header mb-4 ">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                        <div>
                            <h2 class="h4 mb-0 pt-0 text-dark font-weight-bold">
                                <i class="icon-ticket-alt mr-2 text-primary"></i>Service Tickets
                            </h2>
                            <small class="text-muted">Manage your support tickets</small>
                        </div>
                        
                        <a href="{{ route('service-ticket.create') }}" class="btn btn-primary btn-sm text-white header-service-tickets-btn">
                            <i class="icon-plus mr-1"></i>
                            New Ticket
                        </a>
                    </div>
                </div>
                <!-- Tickets Card -->
                <div class="portal-card">
                    <div class="portal-card-body p-0">
                        <!-- Filter Tabs -->
                        @php
                            $currentStatus = request('status', 'all');
                        @endphp
                        <div class="px-4 pt-3">
                            <div class="">
                                <a href="{{ route('service-ticket.index', ['status' => 'all']) }}" class="filter-btn {{ $currentStatus === 'all' ? 'active' : '' }}" style="text-decoration: none;">All Tickets</a>
                                <a href="{{ route('service-ticket.index', ['status' => 'open']) }}" class="filter-btn {{ $currentStatus === 'open' ? 'active' : '' }}" style="text-decoration: none;">Open</a>
                                <a href="{{ route('service-ticket.index', ['status' => 'inprogress']) }}" class="filter-btn {{ $currentStatus === 'inprogress' ? 'active' : '' }}" style="text-decoration: none;">In Progress</a>
                                <a href="{{ route('service-ticket.index', ['status' => 'pending']) }}" class="filter-btn {{ $currentStatus === 'pending' ? 'active' : '' }}" style="text-decoration: none;">Pending</a>
                                <a href="{{ route('service-ticket.index', ['status' => 'resolved']) }}" class="filter-btn {{ $currentStatus === 'resolved' ? 'active' : '' }}" style="text-decoration: none;">Resolved</a>
                                <a href="{{ route('service-ticket.index', ['status' => 'closed']) }}" class="filter-btn {{ $currentStatus === 'closed' ? 'active' : '' }}" style="text-decoration: none;">Closed</a>
                            </div>
                        </div>

                        <!-- Tickets Table -->
                        <div class="table-responsive mt-2">
                            <table class="table table-tickets mb-0">
                                <thead>
                                    <tr>
                                        <th>Ticket ID</th>
                                        <th>Subject</th>
                                        <th>Product & Serial</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($tickets as $ticket)
                                        @php
                                            $statusSlug = strtolower(str_replace(' ', '', $ticket->status));
                                        @endphp
                                        <tr class="ticket-row" data-status="{{ $statusSlug }}" onclick="window.location.href='{{ route('service-ticket.show', $ticket->id) }}'">
                                            <td>
                                                <span class="ticket-num font-weight-bold">#{{ $ticket->ticket_number }}</span>
                                            </td>
                                            <td>
                                                <div class="ticket-subj font-weight-bold text-dark text-truncate" style="max-width: 260px;" title="{{ $ticket->subject }}">{{ Str::limit($ticket->subject, 45) }}</div>
                                                <span class="text-muted small d-block d-md-none">Submitted on {{ $ticket->created_at->format('M d, Y') }}</span>
                                            </td>
                                            <td>
                                                <div class="text-dark text-truncate" style="max-width: 220px;" title="{{ $ticket->product_name }}">{{ Str::limit($ticket->product_name, 35) }}</div>
                                                <div class="text-muted small">{{ $ticket->serial_number }}</div>
                                            </td>
                                            <td class="text-nowrap">
                                                <div class="text-dark">{{ $ticket->created_at->format('M d, Y') }}</div>
                                                <div class="text-muted small">{{ $ticket->created_at->format('H:i') }}</div>
                                            </td>
                                            <td>
                                                <span class="badge-status status-{{ $statusSlug }}">
                                                    {{ $ticket->status }}
                                                </span>
                                            </td>
                                            <td class="text-right text-nowrap" onclick="event.stopPropagation();">
                                                <a href="{{ route('service-ticket.show', $ticket->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 mr-1">
                                                    View
                                                </a>
                                                <a href="{{ route('service-ticket.show', $ticket->id) }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                                                    Edit
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <div class="text-muted mb-3">
                                                    <i class="icon-ticket-alt fa-3x mb-3 text-secondary opacity-50"></i>
                                                    <p class="mb-0">You have no tickets in this category.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination Links -->
                        <div class="px-4 py-3 d-flex justify-content-center border-top">
                            {!! $tickets->links('pagination::bootstrap-4') !!}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

<style>
    :root {
        --primary: #0f2e5a;
        --primary-light: #1e4d8c;
        --accent: #2563eb;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --border: #e2e8f0;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        --transition: all 0.25s ease;
    }

    .metric-card {
        border-radius: 12px;
        border: 1px solid var(--border);
        box-shadow: var(--card-shadow);
        background-color: #ffffff;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
        overflow: hidden;
        transition: var(--transition);
    }
    
    .metric-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
    }
    
    .metric-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    
    .bg-icon-total {
        background-color: rgba(15, 46, 90, 0.1);
        color: var(--primary);
    }
    
    .bg-icon-open {
        background-color: rgba(37, 99, 235, 0.1);
        color: var(--accent);
    }
    
    .bg-icon-resolved {
        background-color: rgba(16, 185, 129, 0.1);
        color: var(--success);
    }
    
    .metric-value {
        font-size: 1.25rem;
        font-weight: 700;
        margin: 0;
        line-height: 1.2;
        color: var(--text-main);
    }
    
    .metric-label {
        font-size: 0.8rem;
        color: var(--text-muted);
        margin: 0;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
        overflow-x: auto;
        padding-bottom: 8px;
    }

    .filter-btn {
        background-color: #ffffff;
        border: 1px solid var(--border);
        padding: 6px 14px;
        border-radius: 9999px;
        font-size: 0.85rem;
        font-weight: 500;
        color: var(--text-muted);
        cursor: pointer;
        transition: var(--transition);
        white-space: nowrap;
    }

    .filter-btn:hover, .filter-btn.active {
        background-color: var(--primary);
        color: #ffffff;
        border-color: var(--primary);
    }
    
    .portal-card {
        background-color: #ffffff;
        border-radius: 12px;
        border: 1px solid var(--border);
        box-shadow: var(--card-shadow);
        margin-bottom: 24px;
        overflow: hidden;
        transition: var(--transition);
    }

    .portal-card:hover {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
    }

    .table-tickets th {
        font-weight: 600;
        color: var(--primary);
        border-top: none;
        border-bottom: 2px solid var(--border);
        padding: 14px 20px;
        font-size: 0.88rem;
    }
    
    .table-tickets td {
        padding: 14px 20px;
        vertical-align: middle;
        font-size: 0.88rem;
        border-bottom: 1px solid var(--border);
        color: var(--text-main);
    }
    
    .ticket-row {
        cursor: pointer;
        transition: var(--transition);
    }
    
    .ticket-row:hover {
        background-color: rgba(241, 245, 249, 0.5);
    }
    
    .ticket-subj {
        font-size: 0.92rem;
    }
    
    .ticket-num {
        font-size: 0.85rem;
        color: var(--text-muted);
        font-family: monospace;
    }

    /* Status Badges */
    .badge-status {
        padding: 4px 10px;
        border-radius: 9999px;
        font-weight: 600;
        font-size: 0.75rem;
        letter-spacing: 0.3px;
        display: inline-flex;
        align-items: center;
        white-space: nowrap;
        gap: 6px;
    }

    .badge-status::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
    }

    .status-open {
        background-color: rgba(37, 99, 235, 0.1);
        color: #2563eb;
    }
    .status-open::before {
        background-color: #2563eb;
        animation: pulse-blue 1.5s infinite;
    }

    .status-inprogress {
        background-color: rgba(245, 158, 11, 0.1);
        color: #d97706;
    }
    .status-inprogress::before {
        background-color: #d97706;
    }

    .status-pending {
        background-color: rgba(239, 68, 68, 0.1);
        color: #dc2626;
    }
    .status-pending::before {
        background-color: #dc2626;
        animation: pulse-red 1.5s infinite;
    }

    .status-resolved {
        background-color: rgba(16, 185, 129, 0.1);
        color: #059669;
    }
    .status-resolved::before {
        background-color: #059669;
    }

    .status-closed {
        background-color: rgba(100, 116, 139, 0.1);
        color: #475569;
    }
    .status-closed::before {
        background-color: #475569;
    }

    @keyframes pulse-blue {
        0% { transform: scale(0.9); opacity: 0.8; }
        50% { transform: scale(1.3); opacity: 1; }
        100% { transform: scale(0.9); opacity: 0.8; }
    }

    @keyframes pulse-red {
        0% { transform: scale(0.9); opacity: 0.8; }
        50% { transform: scale(1.3); opacity: 1; }
        100% { transform: scale(0.9); opacity: 0.8; }
    }
</style>
@endsection
