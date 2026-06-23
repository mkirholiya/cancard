@extends('layouts.frontend')

@push('styles')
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

    /* Ticket Details Layout */
    .ticket-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }
    
    @media (max-width: 991.98px) {
        .ticket-container {
            grid-template-columns: 1fr;
        }
    }
    
    /* Specs Sidebar Card */
    .specs-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .specs-item {
        display: flex;
        flex-direction: column;
        padding: 12px 0;
        border-bottom: 1px solid var(--border);
    }
    
    .specs-item:last-child {
        border-bottom: none;
    }
    
    .specs-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .specs-value {
        font-weight: 500;
        color: var(--text-main);
        font-size: 0.95rem;
        word-break: break-all;
    }
    
    /* Timeline / Comments Stream */
    .timeline-stream {
        position: relative;
        padding-left: 20px;
        margin-bottom: 30px;
    }
    
    .timeline-stream::before {
        content: '';
        position: absolute;
        left: 0;
        top: 5px;
        bottom: 5px;
        width: 2px;
        background-color: var(--border);
    }
    
    .timeline-bubble {
        position: relative;
        margin-bottom: 24px;
    }
    
    .timeline-bubble::before {
        content: '';
        position: absolute;
        left: -24px;
        top: 15px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: var(--border);
        border: 2px solid #ffffff;
    }
    
    .bubble-wrapper {
        border-radius: 12px;
        border: 1px solid var(--border);
        box-shadow: var(--card-shadow);
        background-color: #ffffff;
        overflow: hidden;
        transition: var(--transition);
    }
    
    .bubble-wrapper.admin-reply {
        background-color: #f0f7ff;
        border-color: rgba(37, 99, 235, 0.15);
    }
    
    .bubble-wrapper.admin-reply::after {
        background-color: var(--accent);
    }
    
    .timeline-bubble.admin-reply::before {
        background-color: var(--accent);
    }

    .bubble-wrapper.system-reply {
        background-color: #f1f5f9;
        border-style: dashed;
        color: var(--text-muted);
    }

    .bubble-wrapper.system-reply .bubble-body {
        padding: 12px 20px;
        font-style: italic;
        text-align: center;
    }
    
    .bubble-header {
        padding: 12px 20px;
        border-bottom: 1px solid var(--border);
        background-color: rgba(0,0,0,0.01);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .bubble-wrapper.admin-reply .bubble-header {
        background-color: rgba(37, 99, 235, 0.03);
        border-bottom-color: rgba(37, 99, 235, 0.1);
    }
    
    .sender-name {
        font-weight: 600;
        font-size: 0.9rem;
        color: var(--text-main);
    }
    
    .sender-badge {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        padding: 2px 8px;
        border-radius: 4px;
        letter-spacing: 0.5px;
    }
    
    .badge-user {
        background-color: rgba(15, 46, 90, 0.1);
        color: var(--primary);
    }
    
    .badge-admin {
        background-color: var(--accent);
        color: #ffffff;
    }
    
    .reply-time {
        font-size: 0.8rem;
        color: var(--text-muted);
    }
    
    .bubble-body {
        padding: 20px;
        line-height: 1.6;
        color: var(--text-main);
    }
    
    /* Attachment styling */
    .attachment-box {
        margin-top: 15px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background-color: #ffffff;
        overflow: hidden;
        max-width: 100%;
        display: inline-block;
    }
    
    .attachment-preview {
        padding: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none !important;
        color: var(--text-main) !important;
        font-weight: 500;
        font-size: 0.85rem;
        background-color: #f8fafc;
    }

    .attachment-preview:hover {
        background-color: #f1f5f9;
    }
    
    .media-preview-container {
        border-bottom: 1px solid var(--border);
        background-color: #000000;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
    }
    
    .media-preview-container img {
        max-width: 100%;
        max-height: 300px;
        object-fit: contain;
    }
    
    .media-preview-container video {
        max-width: 100%;
        max-height: 300px;
    }
    
    /* Comment reply form */
    .reply-form-card {
        border-radius: 12px;
        border: 1px solid var(--border);
        box-shadow: var(--card-shadow);
        background-color: #ffffff;
        padding: 24px;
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

    .portal-card-body {
        padding: 24px;
    }

    .custom-file {
        position: relative;
        display: inline-block;
        width: 100%;
        height: auto;
        margin-bottom: 0;
    }
    
    .custom-file-input {
        position: relative;
        z-index: 2;
        width: 100%;
        height: auto;
        margin: 0;
        opacity: 0;
        cursor: pointer;
    }
    
    .custom-file-label {
        position: absolute;
        top: 0;
        right: 0;
        left: 0;
        z-index: 1;
        height: auto;
        padding: 12px;
        line-height: 1.5;
        color: var(--text-muted);
        background-color: #ffffff;
        border: 2px dashed var(--border);
        border-radius: 8px;
        transition: var(--transition);
        text-align: center;
        font-weight: 500;
        cursor: pointer;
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

    .status-pendingcustomer {
        background-color: rgba(239, 68, 68, 0.1);
        color: #dc2626;
    }
    .status-pendingcustomer::before {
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
@endpush

@section('content')
<main class="main-container bg-light py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                @include('frontend.myaccount.leftsidebar')
            </div>
            
            <div class="col-md-9">
                <!-- Page Header -->
                <div class="page-header mb-4 bg-white p-3 rounded shadow-sm">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h2 class="h4 mb-1 text-dark font-weight-bold">
                                Ticket #{{ $ticket->ticket_number }}
                            </h2>
                            <small class="text-muted">Viewing service request updates and conversation</small>
                        </div>
                        <a href="{{ route('service-ticket.index') }}" class="btn btn-outline-secondary rounded-pill btn-sm px-3">
                            <i class="fas fa-arrow-left mr-1"></i> Dashboard
                        </a>
                    </div>
                </div>

                <div class="ticket-container">
                    <!-- Left Column: Conversational Stream -->
                    <div>
                        <h5 class="mb-3 text-dark font-weight-bold">
                            <i class="fas fa-comments mr-2 text-primary"></i> Conversation History
                        </h5>
                        
                        <div class="timeline-stream">
                            <!-- Initial Ticket Request as the First Bubble -->
                            <div class="timeline-bubble">
                                <div class="bubble-wrapper">
                                    <div class="bubble-header">
                                        <div>
                                            <span class="sender-name">{{ $ticket->contact_name }}</span>
                                        </div>
                                        <span class="reply-time">{{ $ticket->created_at->format('M d, Y H:i') }}</span>
                                    </div>
                                    <div class="bubble-body">
                                        <h6 class="mb-2 font-weight-bold text-primary">{{ $ticket->subject }}</h6>
                                        {!! nl2br(e($ticket->description)) !!}
                                        
                                        <!-- Initial Attachment -->
                                        @if($ticket->file_path)
                                            @php
                                                $ext = strtolower(pathinfo($ticket->file_path, PATHINFO_EXTENSION));
                                                $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                                $isVid = in_array($ext, ['mp4', 'mov', 'avi', 'webm']);
                                                $fileName = basename($ticket->file_path);
                                            @endphp
                                            <div class="attachment-box mt-3">
                                                @if($isImg)
                                                    <div class="media-preview-container">
                                                        <img src="{{ asset('storage/' . $ticket->file_path) }}" alt="Attachment Preview">
                                                    </div>
                                                @elseif($isVid)
                                                    <div class="media-preview-container">
                                                        <video controls preload="metadata">
                                                            <source src="{{ asset('storage/' . $ticket->file_path) }}" type="video/{{ $ext === 'mov' ? 'mp4' : $ext }}">
                                                        </video>
                                                    </div>
                                                @endif
                                                <a href="{{ asset('storage/' . $ticket->file_path) }}" target="_blank" class="attachment-preview">
                                                    <i class="fas {{ $isImg ? 'fa-image text-info' : ($isVid ? 'fa-video text-warning' : 'fa-file-alt text-secondary') }} fa-lg"></i>
                                                    <span>Download {{ $fileName }}</span>
                                                    <i class="fas fa-download ml-auto text-muted"></i>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- List of Responses -->
                            @foreach($ticket->responses as $response)
                                @php
                                    $isSystem = str_starts_with($response->message, '===') && str_ends_with($response->message, '===');
                                @endphp
                                <div class="timeline-bubble {{ $response->sender_type === 'admin' ? 'admin-reply' : '' }}">
                                    <div class="bubble-wrapper {{ $isSystem ? 'system-reply' : ($response->sender_type === 'admin' ? 'admin-reply' : '') }}">
                                        
                                        @if($isSystem)
                                            <div class="bubble-body">
                                                {{ str_replace('===', '', $response->message) }}
                                            </div>
                                        @else
                                            <div class="bubble-header">
                                                <div>
                                                    <span class="sender-name">{{ $response->sender_name }}</span>
                                                    @if($response->sender_type === 'admin')
                                                    <span class="sender-badge {{ $response->sender_type === 'admin' ? 'badge-admin' : 'badge-user' }} ml-2">
                                                        Support Specialist
                                                    </span>
                                                    @endif
                                                </div>
                                                <span class="reply-time">{{ $response->created_at->format('M d, Y H:i') }}</span>
                                            </div>
                                            <div class="bubble-body">
                                                {!! nl2br(e($response->message)) !!}

                                                <!-- Reply Attachment -->
                                                @if($response->file_path)
                                                    @php
                                                        $ext = strtolower(pathinfo($response->file_path, PATHINFO_EXTENSION));
                                                        $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                                        $isVid = in_array($ext, ['mp4', 'mov', 'avi', 'webm']);
                                                        $fileName = basename($response->file_path);
                                                    @endphp
                                                    <div class="attachment-box mt-3">
                                                        @if($isImg)
                                                            <div class="media-preview-container">
                                                                <img src="{{ asset('storage/' . $response->file_path) }}" alt="Attachment Preview">
                                                            </div>
                                                        @elseif($isVid)
                                                            <div class="media-preview-container">
                                                                <video controls preload="metadata">
                                                                    <source src="{{ asset('storage/' . $response->file_path) }}" type="video/{{ $ext === 'mov' ? 'mp4' : $ext }}">
                                                                </video>
                                                            </div>
                                                        @endif
                                                        <a href="{{ asset('storage/' . $response->file_path) }}" target="_blank" class="attachment-preview">
                                                            <i class="fas {{ $isImg ? 'fa-image text-info' : ($isVid ? 'fa-video text-warning' : 'fa-file-alt text-secondary') }} fa-lg"></i>
                                                            <span>Download {{ $fileName }}</span>
                                                            <i class="fas fa-download ml-auto text-muted"></i>
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif

                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Reply Form Box -->
                        <div class="reply-form-card mb-4">
                            @if($ticket->status === 'Closed')
                                <div class="alert alert-warning text-center p-3 mb-3">
                                    <i class="fas fa-exclamation-triangle mr-2"></i> This ticket is currently <strong>Closed</strong>. Submitting a new reply will automatically reopen this ticket.
                                </div>
                            @endif
                            <h6 class="text-dark mb-3 font-weight-bold"><i class="fas fa-reply mr-2 text-primary"></i> Post a Reply</h6>
                            <form action="{{ route('service-ticket.reply', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group mb-3">
                                    <textarea name="message" class="form-control" rows="4" placeholder="Write your message here..." required></textarea>
                                </div>
                                
                                <div class="row align-items-center">
                                    <div class="col-md-7 mb-3 mb-md-0">
                                        <div class="custom-file" style="max-width: 320px;">
                                            <input type="file" name="file_attachment" id="file_attachment" class="custom-file-input" accept="image/*,video/*,application/pdf,application/zip">
                                            <label class="custom-file-label text-left small text-truncate" id="file_label" for="file_attachment" style="padding: 12px 14px; border-color: var(--border);">
                                                <i class="fas fa-paperclip mr-1 text-primary"></i> Attach file (Max 5MB)
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-5 text-right">
                                        <button type="submit" class="btn btn-primary" style="width: auto; margin: 0; padding: 10px 30px;">
                                            <i class="fas fa-paper-plane mr-2"></i> Submit Reply
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Right Column: Info & Details Sidebar -->
                    <div>
                        <h5 class="mb-3 text-dark font-weight-bold"><i class="fas fa-info-circle mr-2 text-primary"></i> Ticket Information</h5>
                        
                        <div class="portal-card">
                            <div class="portal-card-body">
                                <div class="text-center pb-3 border-bottom">
                                    <span class="badge-status status-{{ strtolower(str_replace(' ', '', $ticket->status)) }} mb-2">
                                        {{ $ticket->status }}
                                    </span>
                                    <h6 class="text-dark m-0 font-weight-bold">{{ $ticket->ticket_number }}</h6>
                                    <small class="text-muted">Created {{ $ticket->created_at->diffForHumans() }}</small>
                                </div>
                                
                                <ul class="specs-list">
                                    <li class="specs-item">
                                        <span class="specs-label">Product Name</span>
                                        <span class="specs-value text-dark font-weight-bold">{{ $ticket->product_name }}</span>
                                    </li>
                                    <li class="specs-item">
                                        <span class="specs-label">Serial Number</span>
                                        <span class="specs-value font-mono">{{ $ticket->serial_number }}</span>
                                    </li>
                                    <li class="specs-item">
                                        <span class="specs-label">Contact Person</span>
                                        <span class="specs-value">{{ $ticket->contact_name }}</span>
                                    </li>
                                    <li class="specs-item">
                                        <span class="specs-label">Phone</span>
                                        <span class="specs-value">{{ $ticket->phone }}</span>
                                    </li>
                                    <li class="specs-item">
                                        <span class="specs-label">Company</span>
                                        <span class="specs-value">{{ $ticket->company_name }}</span>
                                    </li>
                                    <li class="specs-item">
                                        <span class="specs-label">Service Location</span>
                                        <span class="specs-value small">{!! nl2br(e($ticket->service_address)) !!}</span>
                                    </li>
                                </ul>

                                @if($ticket->status !== 'Closed')
                                    <div class="pt-4 border-top mt-3 text-center">
                                        <form action="{{ route('service-ticket.close', $ticket->id) }}" method="POST" id="close-ticket-form">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-block rounded-pill btn-sm">
                                                <i class="fas fa-check mr-1"></i> Mark as Resolved / Closed
                                            </button>
                                        </form>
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

@push('scripts')
<script>
    $(document).ready(function() {
        // Update file name in input label
        $('#file_attachment').on('change', function() {
            let file = $(this).val().split('\\').pop();
            if (file) {
                $('#file_label').html('<i class="fas fa-file-alt mr-2 text-success"></i> ' + file);
            } else {
                $('#file_label').html('<i class="fas fa-paperclip mr-1 text-primary"></i> Attach file (Max 5MB)');
            }
        });

        // Close ticket sweetalert confirmation if Swal is defined
        $('#close-ticket-form').on('submit', function(e) {
            e.preventDefault();
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Close Ticket?',
                    text: 'Are you sure you want to mark this request as Closed/Resolved?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: 'var(--danger)',
                    cancelButtonColor: 'var(--text-muted)',
                    confirmButtonText: 'Yes, Close It',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            } else {
                if (confirm('Are you sure you want to mark this request as Closed/Resolved?')) {
                    this.submit();
                }
            }
        });
    });
</script>
@endpush
