@extends('layouts.service')

@section('title', 'Dashboard')
@section('page_title', 'Service Tickets Overview')

@push('styles')
<style>
    .metric-card {
        border-radius: 12px;
        border: 1px solid var(--border);
        box-shadow: var(--card-shadow);
        background-color: #ffffff;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        position: relative;
        overflow: hidden;
        transition: var(--transition);
    }
    
    .metric-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
    }
    
    .metric-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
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
        font-size: 1rem;
        font-weight: 700;
        margin: 0;
        line-height: 1;
        color: var(--text-main);
    }
    
    .metric-label {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin: 0;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        overflow-x: auto;
        padding-bottom: 5px;
    }

    .filter-btn {
        background-color: #ffffff;
        border: 1px solid var(--border);
        padding: 8px 16px;
        border-radius: 9999px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
        white-space: nowrap;
    }

    .filter-btn:hover, .filter-btn.active {
        background-color: var(--primary);
        color: #ffffff;
        border-color: var(--primary);
    }
    
    .table-tickets th {
        font-weight: 600;
        color: var(--primary);
        border-top: none;
        border-bottom: 2px solid var(--border);
        padding: 16px 20px;
        font-size: 0.9rem;
    }
    
    .table-tickets td {
        padding: 16px 20px;
        vertical-align: middle;
        font-size: 0.9rem;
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
        font-weight: 600;
        color: var(--text-main);
    }
    
    .ticket-num {
        font-size: 0.8rem;
        color: var(--text-muted);
        font-family: monospace;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<!-- Metrics Grid -->
<div class="row mb-4">
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="metric-card">
            <div class="metric-icon bg-icon-total">
                <i class="fas fa-ticket-alt"></i>
            </div>
            <div>
                <h3 class="metric-value">{{ $metrics['total'] }}</h3>
                <p class="metric-label">Total Requests</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="metric-card">
            <div class="metric-icon bg-icon-open">
                <i class="fas fa-folder-open"></i>
            </div>
            <div>
                <h3 class="metric-value">{{ $metrics['open'] }}</h3>
                <p class="metric-label">Active / Open</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="metric-card">
            <div class="metric-icon bg-icon-resolved">
                <i class="fas fa-check-double"></i>
            </div>
            <div>
                <h3 class="metric-value">{{ $metrics['resolved'] }}</h3>
                <p class="metric-label">Resolved / Closed</p>
            </div>
        </div>
    </div>
</div>

<!-- Tickets Section -->
<div class="portal-card">
    <div class="portal-card-header">
        <h3 class="portal-card-title">My Service Support History</h3>
        <a href="{{ route('service.tickets.create') }}" class="btn-portal btn-sm">
            <i class="fas fa-plus"></i> Submit New Ticket
        </a>
    </div>
    <div class="portal-card-body p-0">
        
        <!-- Filter Tabs -->
        @php
            $currentStatus = request('status', 'all');
        @endphp
        <div class="px-4 pt-4">
            <div class="filter-tabs">
                <a href="{{ route('service.dashboard', ['status' => 'all']) }}" class="filter-btn {{ $currentStatus === 'all' ? 'active' : '' }}" style="text-decoration: none;">All Tickets</a>
                <a href="{{ route('service.dashboard', ['status' => 'open']) }}" class="filter-btn {{ $currentStatus === 'open' ? 'active' : '' }}" style="text-decoration: none;">Open</a>
                <a href="{{ route('service.dashboard', ['status' => 'inprogress']) }}" class="filter-btn {{ $currentStatus === 'inprogress' ? 'active' : '' }}" style="text-decoration: none;">In Progress</a>
                <a href="{{ route('service.dashboard', ['status' => 'pendingcustomer']) }}" class="filter-btn {{ $currentStatus === 'pendingcustomer' ? 'active' : '' }}" style="text-decoration: none;">Pending Reply</a>
                <a href="{{ route('service.dashboard', ['status' => 'resolved']) }}" class="filter-btn {{ $currentStatus === 'resolved' ? 'active' : '' }}" style="text-decoration: none;">Resolved</a>
                <a href="{{ route('service.dashboard', ['status' => 'closed']) }}" class="filter-btn {{ $currentStatus === 'closed' ? 'active' : '' }}" style="text-decoration: none;">Closed</a>
            </div>
        </div>

        <!-- Tickets Table -->
        <div class="table-responsive">
            <table class="table table-tickets mb-0">
                <thead>
                    <tr>
                        <th>Ticket ID</th>
                        <th>Subject</th>
                        <th>Product & Serial</th>
                        <th>Date Submitted</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        @php
                            $statusSlug = strtolower(str_replace(' ', '', $ticket->status));
                        @endphp
                        <tr class="ticket-row" data-status="{{ $statusSlug }}" onclick="window.location.href='{{ route('service.tickets.show', $ticket->id) }}'">
                            <td>
                                <span class="ticket-num">{{ $ticket->ticket_number }}</span>
                            </td>
                            <td>
                                <div class="ticket-subj">{{ $ticket->subject }}</div>
                                <span class="text-muted small d-block d-md-none">Submited on {{ $ticket->created_at->format('M d, Y') }}</span>
                            </td>
                            <td>
                                <div>{{ $ticket->product_name }}</div>
                                <div class="text-muted small">S/N: {{ $ticket->serial_number }}</div>
                            </td>
                            <td>
                                <div>{{ $ticket->created_at->format('M d, Y') }}</div>
                                <div class="text-muted small">{{ $ticket->created_at->format('H:i') }}</div>
                            </td>
                            <td>
                                <span class="badge-status status-{{ $statusSlug }}">
                                    {{ $ticket->status }}
                                </span>
                            </td>
                            <td class="text-right" onclick="event.stopPropagation();">
                                <a href="{{ route('service.tickets.show', $ticket->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted mb-3">
                                    <i class="fas fa-ticket-alt fa-3x mb-3 text-white-50"></i>
                                    <p class="mb-0">No service tickets found under your email.</p>
                                </div>
                                <a href="{{ route('service.tickets.create') }}" class="btn-portal">
                                    <i class="fas fa-plus"></i> Create Your First Ticket
                                </a>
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
@endsection
