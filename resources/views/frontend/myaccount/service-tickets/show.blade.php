@extends('layouts.frontend')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" />
<style>
    .dropzone.dz-clickable {
        border: 2px dashed var(--accent);
        border-radius: 10px;
        background-color: #f8fafc;
        padding: 20px 14px;
        transition: var(--transition);
    }
    .dropzone.dz-clickable:hover {
        border-color: var(--primary);
        background-color: #eff6ff;
    }
    .dropzone .dz-message {
        margin: 0.8em 0;
    }
    .dropzone .dz-preview .dz-image {
        border-radius: 6px;
    }
    .dropzone .dz-preview .dz-remove {
        color: var(--danger);
        font-weight: 600;
        font-size: 0.78rem;
        margin-top: 4px;
        text-decoration: none;
        cursor: pointer;
    }
    .dropzone .dz-preview .dz-remove:hover {
        text-decoration: underline;
        color: #dc2626;
    }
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
        padding-right: 12px;
        margin-bottom: 24px;
        max-height: 520px;
        overflow-y: auto;
    }
    
    .timeline-stream::-webkit-scrollbar {
        width: 6px;
    }
    
    .timeline-stream::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    
    .timeline-stream::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    
    .timeline-stream::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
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
        border-radius: 10px;
        border: 1px solid var(--border);
        box-shadow: var(--card-shadow);
        background-color: #ffffff;
        padding: 16px 18px;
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

    .file-dropzone-container {
        border: 2px dashed var(--border);
        border-radius: 10px;
        background-color: #f8fafc;
        padding: 16px 14px;
        text-align: center;
        transition: var(--transition);
        cursor: pointer;
        position: relative;
    }
    .file-dropzone-container:hover, .file-dropzone-container.dragover {
        border-color: var(--accent);
        background-color: #eff6ff;
    }
    .file-dropzone-icon {
        font-size: 1.5rem;
        color: var(--accent);
        margin-bottom: 2px;
    }
    .file-dropzone-text {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-main);
    }
    .file-dropzone-hint {
        font-size: 0.75rem;
        color: var(--text-muted);
    }
    .file-list-staging {
        margin-top: 10px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .file-staging-item {
        display: flex;
        align-items: center;
        padding: 6px 10px;
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 6px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.04);
        transition: var(--transition);
    }
    .file-staging-item:hover {
        border-color: #cbd5e1;
        background-color: #f8fafc;
    }
    .file-staging-thumb {
        width: 34px;
        height: 34px;
        border-radius: 4px;
        overflow: hidden;
        margin-right: 10px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: var(--text-muted);
        flex-shrink: 0;
    }
    .file-staging-info {
        flex-grow: 1;
        min-width: 0;
        padding-right: 8px;
        text-align: left;
    }
    .file-staging-name {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--text-main);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .file-staging-size {
        font-size: 0.7rem;
        color: var(--text-muted);
    }
    .file-staging-remove {
        background: #fee2e2;
        color: var(--danger);
        border: none;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition);
        flex-shrink: 0;
    }
    .file-staging-remove:hover {
        background: var(--danger);
        color: #ffffff;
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
@endpush

@section('content')
<main class="main-container bg-light py-4">
    <div class="container">
        <div class="row">
            @if(Auth::check())
            <div class="col-md-3">
                @include('frontend.myaccount.leftsidebar')
            </div>
            
            <div class="col-md-9">
            @else
            <div class="col-12 col-lg-10 mx-auto">
            @endif
                <!-- Page Header -->
                <div class="page-header mb-4 bg-white p-3 rounded shadow-sm">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                        <div>
                            <h2 class="h4 mb-1 text-dark font-weight-bold pt-0">
                                Ticket #{{ $ticket->ticket_number }}
                            </h2>
                            <small class="text-muted">Viewing service request updates and conversation</small>
                        </div>
                        @auth
                        <a href="{{ route('service-ticket.index') }}" class="btn btn-outline-secondary rounded-pill btn-sm px-3">
                            <i class="icon-arrow-left mr-1"></i> Dashboard
                        </a>
                        @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill btn-sm px-3">
                            <i class="icon-user mr-1"></i> Log In
                        </a>
                        @endauth
                    </div>
                </div>

                <div class="ticket-container">
                    <!-- Left Column: Conversational Stream -->
                    <div>
                        <h5 class="mb-3 text-dark font-weight-bold">
                            <i class="icon-comments mr-2 text-primary"></i> Conversation History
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
                                        @if(!empty($ticket->file_path))
                                            @foreach($ticket->file_path as $filePath)
                                                @php
                                                    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                                    $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                                    $isVid = in_array($ext, ['mp4', 'mov', 'avi', 'webm']);
                                                    $fileName = basename($filePath);
                                                @endphp
                                                <div class="attachment-box mt-3 mr-2">
                                                    @if($isImg)
                                                        <div class="media-preview-container">
                                                            <img src="{{ asset('storage/' . $filePath) }}" alt="Attachment Preview">
                                                        </div>
                                                    @elseif($isVid)
                                                        <div class="media-preview-container">
                                                            <video controls preload="metadata">
                                                                <source src="{{ asset('storage/' . $filePath) }}" type="video/{{ $ext === 'mov' ? 'mp4' : $ext }}">
                                                            </video>
                                                        </div>
                                                    @endif
                                                    <a href="{{ asset('storage/' . $filePath) }}" target="_blank" class="attachment-preview">
                                                        <i class="icon {{ $isImg ? 'icon-image text-info' : ($isVid ? 'icon-video text-warning' : 'icon-file-alt text-secondary') }}"></i>
                                                        <span>Download {{ $fileName }}</span>
                                                        <i class="icon-download ml-auto text-muted"></i>
                                                    </a>
                                                </div>
                                            @endforeach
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
                                                @if(!empty($response->file_path))
                                                    @foreach($response->file_path as $filePath)
                                                        @php
                                                            $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                                            $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                                            $isVid = in_array($ext, ['mp4', 'mov', 'avi', 'webm']);
                                                            $fileName = basename($filePath);
                                                        @endphp
                                                        <div class="attachment-box mt-3 mr-2">
                                                            @if($isImg)
                                                                <div class="media-preview-container">
                                                                    <img src="{{ asset('storage/' . $filePath) }}" alt="Attachment Preview">
                                                                </div>
                                                            @elseif($isVid)
                                                                <div class="media-preview-container">
                                                                    <video controls preload="metadata">
                                                                        <source src="{{ asset('storage/' . $filePath) }}" type="video/{{ $ext === 'mov' ? 'mp4' : $ext }}">
                                                                    </video>
                                                                </div>
                                                            @endif
                                                            <a href="{{ asset('storage/' . $filePath) }}" target="_blank" class="attachment-preview">
                                                                <i class="icon {{ $isImg ? 'icon-image text-info' : ($isVid ? 'icon-video text-warning' : 'icon-file-alt text-secondary') }}"></i>
                                                                <span>Download {{ $fileName }}</span>
                                                                <i class="icon-download ml-auto text-muted"></i>
                                                            </a>
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        @endif

                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Reply Form Box -->
                        @auth
                        <div class="reply-form-card mb-4">
                            @if($ticket->status === 'Closed')
                                <div class="alert alert-warning text-center p-2 mb-2 small" style="border-radius: 6px;">
                                    <i class="icon-exclamation-triangle mr-1"></i> This ticket is currently <strong>Closed</strong>. Submitting a new reply will automatically reopen it.
                                </div>
                            @endif
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="font-weight-bold text-dark" style="font-size: 0.95rem;"><i class="icon-reply mr-1 text-primary"></i> Post a Reply</span>
                                <button type="button" class="btn btn-sm btn-light text-secondary font-weight-600 py-1 px-2 border" id="btn_toggle_reply_dropzone" style="font-size: 0.82rem; border-radius: 6px; background-color: #f8fafc;">
                                    <i class="icon-paperclip mr-1 text-primary"></i> Attach File(s)
                                </button>
                            </div>
                            <form id="ticket-reply-form" action="{{ route('service-ticket.reply', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group mb-2">
                                    <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="2" placeholder="Write your message here..." style="border-radius: 8px; font-size: 0.92rem; min-height: 52px; resize: vertical;">{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback d-block" style="font-size: 0.82rem; color: #dc3545; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div id="reply_dropzone_wrapper" class="mb-2" style="display: none;">
                                    <div class="dropzone dz-clickable py-2 px-3" id="replyDropzone" style="min-height: 70px;">
                                        <div class="dz-message d-flex align-items-center justify-content-center m-0">
                                            <i class="icon-cloud-upload-alt text-primary mr-2" style="font-size: 1.2rem;"></i>
                                            <span class="font-weight-bold text-dark small">Drag & drop attachments or click to browse</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-end mt-2">
                                    <button type="submit" class="btn btn-primary btn-sm px-4" style="width: auto; margin: 0; padding: 6px 20px; font-weight: 600; border-radius: 6px;">
                                        <i class="icon-paper-plane mr-1"></i> Submit Reply
                                    </button>
                                </div>
                            </form>
                        </div>
                        @else
                        <div class="card border-0 shadow-sm mb-4 p-4 text-center" style="border-radius: 10px; background-color: #ffffff;">
                            <div class="py-2">
                                <i class="icon-lock text-muted mb-2" style="font-size: 2rem;"></i>
                                <h6 class="font-weight-bold text-dark mb-1">Need to login to reply</h6>
                                <p class="text-muted small mb-3">You need to log in to your account to reply or attach files to this ticket.</p>
                                <a href="{{ route('login') }}" class="btn btn-primary btn-sm rounded-pill px-4 font-weight-bold">
                                    <i class="icon-user mr-1"></i> Log In to Reply
                                </a>
                            </div>
                        </div>
                        @endauth
                    </div>

                    <!-- Right Column: Info & Details Sidebar -->
                    <div>
                        <h5 class="mb-3 text-dark font-weight-bold"><i class="icon-info-circle mr-2 text-primary"></i> Ticket Information</h5>
                        
                        <div class="portal-card">
                            <div class="portal-card-body">
                                <div class="text-center pb-3 border-bottom">
                                    <span class="badge-status status-{{ strtolower(str_replace(' ', '', $ticket->status)) }} mb-2">
                                        {{ $ticket->status }}
                                    </span>
                                    <h6 class="text-dark m-0 font-weight-bold">{{ $ticket->ticket_number }}</h6>
                                    <small class="text-muted">Created {{ $ticket->created_at->diffForHumans() }}</small>
                                </div>
                                
                                     @if(!empty($ticket->customer_no ?: $ticket->reference_no))
                                     <li class="specs-item">
                                         <span class="specs-label">Customer No</span>
                                         <span class="specs-value font-mono">{{ $ticket->customer_no ?: $ticket->reference_no }}</span>
                                     </li>
                                     @endif
                                     <li class="specs-item">
                                         <span class="specs-label">Product Name</span>
                                         <span class="specs-value text-dark font-weight-bold">{{ $ticket->product_name }}</span>
                                     </li>
                                     @if(!empty($ticket->manufacture))
                                     <li class="specs-item">
                                         <span class="specs-label">Manufacturer</span>
                                         <span class="specs-value text-dark font-weight-bold">{{ $ticket->manufacture }}</span>
                                     </li>
                                     @endif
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
                                        <span class="specs-value small">{!! nl2br(e($ticket->location ?: $ticket->service_address)) !!}</span>
                                    </li>
                                    @if(!empty($ticket->ship_to))
                                    <li class="specs-item">
                                        <span class="specs-label">Ship to Address</span>
                                        <span class="specs-value small">{!! nl2br(e($ticket->ship_to)) !!}</span>
                                    </li>
                                    @endif
                                    @if(!empty($ticket->tracking_no))
                                    <li class="specs-item">
                                        <span class="specs-label">Tracking No</span>
                                        <span class="specs-value font-mono">{{ $ticket->tracking_no }}</span>
                                    </li>
                                    @endif
                                    @if(!empty($ticket->tracking_company))
                                    <li class="specs-item">
                                        <span class="specs-label">Tracking Company</span>
                                        <span class="specs-value">{{ $ticket->tracking_company }}</span>
                                    </li>
                                    @endif
                                </ul>

                                @if($ticket->status !== 'Closed')
                                    <div class="pt-4 border-top mt-3 text-center">
                                        @auth
                                        <form action="{{ route('service-ticket.close', $ticket->id) }}" method="POST" id="close-ticket-form">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-block rounded-pill btn-sm">
                                                <i class="icon-check mr-1"></i> Mark as Resolved / Closed
                                            </button>
                                        </form>
                                        @else
                                        <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-block rounded-pill btn-sm">
                                            <i class="icon-lock mr-1"></i> Log In to Close Ticket
                                        </a>
                                        @endauth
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
@auth
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\ServicePortal\TicketReplyRequest', '#ticket-reply-form') !!}
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
<script>
    Dropzone.autoDiscover = false;

    $(document).ready(function() {
        $('#btn_toggle_reply_dropzone').on('click', function(e) {
            e.preventDefault();
            $('#reply_dropzone_wrapper').slideToggle(200);
        });

        if ($('#replyDropzone').length) {
            const replyDropzone = new Dropzone("#replyDropzone", {
                url: "{{ route('service-ticket.upload-attachment') }}",
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                paramName: "file",
                maxFilesize: 30, // MB
                acceptedFiles: "image/*,image/webp,.webp,image/svg+xml,.svg,video/*,application/pdf,application/zip,.doc,.docx",
                addRemoveLinks: true,
                dictRemoveFile: "Remove file",
                init: function() {
                    this.on("addedfile", function(file) {
                        $('#reply_dropzone_wrapper').show();
                    });

                    this.on("success", function(file, response) {
                        if (response && response.file_path) {
                            file.uploadedPath = response.file_path;
                            const hiddenInput = $('<input>', {
                                type: 'hidden',
                                name: 'file_attachment[]',
                                value: response.file_path,
                                id: 'reply_dz_input_' + file.upload.uuid
                            });
                            $('#replyDropzone').closest('form').append(hiddenInput);
                        }
                    });

                    this.on("removedfile", function(file) {
                        if (file.upload && file.upload.uuid) {
                            $('#reply_dz_input_' + file.upload.uuid).remove();
                        }
                    });

                    this.on("error", function(file, errorMessage) {
                        let msg = "Error uploading file";
                        if (typeof errorMessage === "string") {
                            msg = errorMessage;
                        } else if (errorMessage && errorMessage.errors) {
                            msg = Object.values(errorMessage.errors).flat().join("\n");
                        } else if (errorMessage && errorMessage.message) {
                            msg = errorMessage.message;
                        }
                        
                        if (file.previewElement) {
                            const errorNode = file.previewElement.querySelector("[data-dz-errormessage]");
                            if (errorNode) {
                                errorNode.textContent = msg;
                            }
                        }
                    });
                }
            });
        }
    });
</script>
@endauth

<script>
    $(document).ready(function() {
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

        // Auto-scroll conversation history stream to the bottom (latest reply)
        const $timeline = $('.timeline-stream');
        if ($timeline.length) {
            $timeline.scrollTop($timeline[0].scrollHeight);
        }
    });
</script>
@endpush
