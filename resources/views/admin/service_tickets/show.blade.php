@extends('admin.adminmaster')

@section('title', 'Service Ticket #' . $ticket->ticket_number)

@section('admincontent')
<!-- Top Header & Breadcrumbs -->
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1 font-size-13">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.service-tickets.index') }}">Service Tickets</a></li>
                        <li class="breadcrumb-item active" aria-current="page">#{{ $ticket->ticket_number }}</li>
                    </ol>
                </nav>
                <div class="d-flex align-items-center gap-2">
                    <h4 class="mb-0 font-size-20 fw-bold text-dark">Ticket #{{ $ticket->ticket_number }}</h4>
                    @php
                        $statusBadgeClass = 'bg-secondary';
                        if ($ticket->status === 'Open') $statusBadgeClass = 'bg-primary';
                        elseif ($ticket->status === 'In Progress') $statusBadgeClass = 'bg-warning text-dark';
                        elseif ($ticket->status === 'Pending') $statusBadgeClass = 'bg-danger';
                        elseif ($ticket->status === 'Resolved') $statusBadgeClass = 'bg-success';
                        elseif ($ticket->status === 'Closed') $statusBadgeClass = 'bg-secondary';
                    @endphp
                    <span class="badge {{ $statusBadgeClass }} font-size-12 px-3 py-1 rounded-pill">
                        {{ $ticket->status }}
                    </span>
                </div>
            </div>
            <div>
                <a href="{{ route('admin.service-tickets.index') }}" class="btn btn-secondary waves-effect waves-light">
                    <i class="icon-mdi-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Correspondence Stream & Reply Composer -->
    <div class="col-xl-8 col-lg-7">
        
        <!-- Ticket Correspondence Card -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0 font-size-16 fw-semibold text-dark">
                    <i class="icon-mdi-forum-outline me-2 text-primary"></i> Ticket Correspondence
                </h5>
                <span class="text-muted font-size-12">Submitted on {{ $ticket->created_at->format('M d, Y \a\t H:i') }}</span>
            </div>
            
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        <i class="icon-mdi-check-all me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Conversation Stream -->
                <div class="ticket-conversation-stream pe-1" style="max-height: 650px; overflow-y: auto;">
                    
                    <!-- Original Ticket Customer Request -->
                    <div class="card border mb-4 shadow-none" style="border-radius: 8px; background-color: #f8fafc;">
                        <div class="card-header bg-light py-2 px-3 d-flex align-items-center justify-content-between border-bottom">
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-xs rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px;">
                                    {{ strtoupper(substr($ticket->contact_name, 0, 1)) }}
                                </div>
                                <div>
                                    <h6 class="mb-0 font-size-14 fw-bold text-dark">{{ $ticket->contact_name }}</h6>
                                    <span class="text-muted font-size-11">Customer | {{ $ticket->email }}</span>
                                </div>
                            </div>
                            <span class="badge bg-light text-secondary border font-size-11">{{ $ticket->created_at->format('M d, Y H:i') }}</span>
                        </div>
                        <div class="card-body p-3">
                            <h6 class="fw-bold text-dark mb-2 font-size-15">{{ $ticket->subject }}</h6>
                            <p class="mb-0 text-dark" style="white-space: pre-line; line-height: 1.6;">{{ $ticket->description }}</p>
                            
                            <!-- Initial Attachments -->
                            @if(!empty($ticket->file_path))
                                <div class="mt-3 pt-3 border-top">
                                    <span class="font-size-12 fw-semibold text-muted d-block mb-2">Attachments:</span>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($ticket->file_path as $filePath)
                                            @php
                                                $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                                $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                                $isVid = in_array($ext, ['mp4', 'mov', 'avi', 'webm']);
                                                $fileName = basename($filePath);
                                            @endphp
                                            <div class="border rounded-3 p-2 bg-white" style="max-width: 280px;">
                                                @if($isImg)
                                                    <div class="mb-2 text-center bg-light" style="height: 140px;">
                                                        <img src="{{ asset('storage/' . $filePath) }}" alt="Attachment" style="height: 100%; width: 100%; object-fit: cover;">
                                                    </div>
                                                @elseif($isVid)
                                                    <div class="mb-2 text-center bg-dark" style="height: 140px;">
                                                        <video controls preload="metadata" style="height: 100%; width: 100%;">
                                                            <source src="{{ asset('storage/' . $filePath) }}" type="video/{{ $ext === 'mov' ? 'mp4' : $ext }}">
                                                        </video>
                                                    </div>
                                                @endif
                                                <a href="{{ asset('storage/' . $filePath) }}" target="_blank" class="btn btn-sm btn-light border text-truncate w-100 font-size-12" title="{{ $fileName }}">
                                                    <i class="icon-mdi-download me-1 text-primary"></i> {{ $fileName }}
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Conversation Replies -->
                    @foreach($ticket->responses as $response)
                        @php
                            $isSystem = str_starts_with($response->message, '===') && str_ends_with($response->message, '===');
                        @endphp
                        
                        @if($isSystem)
                            <div class="text-center my-3">
                                <span class="badge bg-light text-muted font-size-11 border border-dashed py-2 px-3 rounded-pill">
                                    <i class="icon-mdi-cog-outline me-1"></i> {{ str_replace('===', '', $response->message) }}
                                </span>
                            </div>
                        @else
                            <div class="card border mb-3 shadow-none" style="border-radius: 8px; {{ $response->sender_type === 'admin' ? 'background-color: #f0f7ff; border-color: #bae6fd !important;' : 'background-color: #ffffff;' }}">
                                <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between border-bottom bg-transparent">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-xs rounded-circle {{ $response->sender_type === 'admin' ? 'bg-info text-dark' : 'bg-secondary text-white' }} d-flex align-items-center justify-content-center fw-bold" style="width: 30px; height: 30px;">
                                            {{ strtoupper(substr($response->sender_name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <h6 class="mb-0 font-size-13 fw-bold text-dark">{{ $response->sender_name }}</h6>
                                            <span class="badge {{ $response->sender_type === 'admin' ? 'bg-primary' : 'bg-secondary' }} font-size-10">
                                                {{ $response->sender_type === 'admin' ? 'Support Specialist (Admin)' : 'Customer' }}
                                            </span>
                                        </div>
                                    </div>
                                    <small class="text-muted font-size-11">{{ $response->created_at->format('M d, Y H:i') }}</small>
                                </div>
                                <div class="card-body p-3">
                                    <p class="mb-0 text-dark" style="white-space: pre-line; line-height: 1.5;">{{ $response->message }}</p>

                                    <!-- Reply Attachments -->
                                    @if(!empty($response->file_path))
                                        <div class="mt-3 pt-2 border-top">
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach($response->file_path as $filePath)
                                                    @php
                                                        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                                        $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                                        $isVid = in_array($ext, ['mp4', 'mov', 'avi', 'webm']);
                                                        $fileName = basename($filePath);
                                                    @endphp
                                                    <div class="border rounded p-2 bg-white" style="max-width: 260px;">
                                                        @if($isImg)
                                                            <div class="mb-2 text-center bg-light" style="height: 120px;">
                                                                <img src="{{ asset('storage/' . $filePath) }}" alt="Attachment" style="height: 100%; width: 100%; object-fit: cover;">
                                                            </div>
                                                        @elseif($isVid)
                                                            <div class="mb-2 text-center bg-dark" style="height: 120px;">
                                                                <video controls preload="metadata" style="height: 100%; width: 100%;">
                                                                    <source src="{{ asset('storage/' . $filePath) }}" type="video/{{ $ext === 'mov' ? 'mp4' : $ext }}">
                                                                </video>
                                                            </div>
                                                        @endif
                                                        <a href="{{ asset('storage/' . $filePath) }}" target="_blank" class="btn btn-sm btn-light border text-truncate w-100 font-size-12" title="{{ $fileName }}">
                                                            <i class="icon-mdi-download me-1 text-primary"></i> {{ $fileName }}
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endforeach

                </div>

                <!-- Admin Response Form -->
                <div class="border-top pt-3 mt-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="fw-bold text-dark mb-0 font-size-14"><i class="icon-mdi-reply me-1 text-primary"></i> Post Response</h6>
                    </div>
                    <form id="admin-ticket-reply-form" action="{{ route('admin.service-tickets.reply', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <textarea name="message" class="form-control form-control-sm @error('message') is-invalid @enderror" rows="2" placeholder="Type your response to the customer..." style="resize: vertical; min-height: 70px;">{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <button type="button" class="btn btn-sm btn-light border text-secondary" id="btn_toggle_admin_dropzone">
                                <i class="icon-mdi-paperclip me-1 text-primary"></i> Attach File
                            </button>
                            <button type="submit" class="btn btn-primary btn-sm px-3 fw-semibold">
                                <i class="icon-mdi-send me-1"></i> Send Response
                            </button>
                        </div>

                        <div id="admin_dropzone_wrapper" class="mt-2" style="display: none;">
                            <div class="dropzone dz-clickable py-2" id="adminReplyDropzone" style="padding: 10px !important;">
                                <div class="dz-message d-flex align-items-center justify-content-center gap-2 py-1">
                                    <i class="icon-mdi-cloud-upload-outline text-primary font-size-20"></i>
                                    <span class="fw-semibold text-dark font-size-12">Drag & drop files here or click to browse</span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- Right Sidebar: Management & Equipment Details -->
    <div class="col-xl-4 col-lg-5">
        
        <!-- Assignment Panel -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 font-size-15 fw-semibold text-dark">
                    <i class="icon-mdi-account-circle me-2 text-primary"></i> Assigned to
                </h5>
            </div>
            <div class="card-body p-3">
                @if($isSuperAdmin)
                    <div id="assign-ticket-panel">
                        <label for="assigned_to" class="form-label font-size-12 text-muted mb-2">Assign Admin Specialist:</label>
                        <select id="assigned_to"
                                class="form-select form-select-sm mb-3"
                                data-assign-url="{{ route('admin.service-tickets.assign', $ticket->id) }}"
                                data-csrf="{{ csrf_token() }}">
                            <option value="">Unassigned</option>
                            @foreach($subAdmins as $adminUser)
                                <option value="{{ $adminUser->id }}" {{ $ticket->assigned_to == $adminUser->id ? 'selected' : '' }}>
                                    {{ $adminUser->name }} ({{ $adminUser->email }})
                                </option>
                            @endforeach
                        </select>
                        <button type="button" id="btn-assign-ticket" class="btn btn-primary btn-sm w-100 fw-semibold">
                            <i class="icon-mdi-account-check me-1"></i> Update Assignment
                        </button>
                    </div>
                @else
                    <div class="text-center py-2">
                        @if($ticket->assignedAdmin)
                            <span class="badge bg-info text-dark font-size-13 py-2 px-3 rounded-pill">
                                <i class="icon-mdi-account-check me-1"></i> Assigned to Me
                            </span>
                        @else
                            <span class="badge bg-light text-muted font-size-13 border py-2 px-3 rounded-pill">Unassigned</span>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Status Management Panel -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 font-size-15 fw-semibold text-dark">
                    <i class="icon-mdi-flag-outline me-2 text-primary"></i> Status Management
                </h5>
            </div>
            <div class="card-body p-3">
                <form action="{{ route('admin.service-tickets.status', $ticket->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="status" class="form-label font-size-12 text-muted mb-2">Update Ticket Status:</label>
                        <select name="status" class="form-select form-select-sm mb-3">
                            <option value="Open" {{ $ticket->status === 'Open' ? 'selected' : '' }}>Open</option>
                            <option value="In Progress" {{ $ticket->status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Pending" {{ $ticket->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Resolved" {{ $ticket->status === 'Resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="Closed" {{ $ticket->status === 'Closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                            <i class="icon-mdi-update me-1"></i> Save Status
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Equipment & Contact Info -->
        <div class="card border-0 shadow-sm" style="border-radius: 10px;">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 font-size-15 fw-semibold text-dark">
                    <i class="icon-mdi-information-outline me-2 text-primary"></i> Equipment & Contact Specs
                </h5>
            </div>
            <div class="card-body p-3">
                <table class="table table-borderless table-sm mb-0 font-size-13">
                    <tbody>
                        <tr>
                            <td class="ps-0 text-muted" style="width: 120px;">Customer No:</td>
                            <td class="pe-0 font-monospace text-dark">{{ ($ticket->customer_no ?: $ticket->reference_no) ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="ps-0 text-muted" style="width: 120px;">Created By:</td>
                            <td class="pe-0 fw-semibold text-dark">{{ $ticket->created_by ?: (optional($ticket->user)->name ?: $ticket->contact_name) }}</td>
                        </tr>
                        <tr>
                            <td class="ps-0 text-muted" style="width: 120px;">Product:</td>
                            <td class="pe-0 fw-semibold text-dark">{{ $ticket->product_name }}</td>
                        </tr>
                        @if(!empty($ticket->manufacture))
                        <tr>
                            <td class="ps-0 text-muted">Manufacturer:</td>
                            <td class="pe-0 fw-semibold text-dark">{{ $ticket->manufacture }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="ps-0 text-muted">Serial #:</td>
                            <td class="pe-0 font-monospace text-dark">{{ $ticket->serial_number ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="ps-0 text-muted">P O No:</td>
                            <td class="pe-0 font-monospace text-dark">{{ $ticket->po_no ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="ps-0 text-muted">Work Order:</td>
                            <td class="pe-0 font-monospace text-dark">{{ $ticket->work_order_no ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="ps-0 text-muted">Case No:</td>
                            <td class="pe-0 font-monospace text-dark">{{ $ticket->case_no ?: '-' }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="ps-0 pt-2 text-muted">Contact:</td>
                            <td class="pe-0 pt-2 fw-semibold text-dark">{{ $ticket->contact_name }}</td>
                        </tr>
                        <tr>
                            <td class="ps-0 text-muted">Email:</td>
                            <td class="pe-0"><a href="mailto:{{ $ticket->email }}" class="text-primary text-decoration-none">{{ $ticket->email }}</a></td>
                        </tr>
                        <tr>
                            <td class="ps-0 text-muted">Phone:</td>
                            <td class="pe-0"><a href="tel:{{ $ticket->phone }}" class="text-dark text-decoration-none">{{ $ticket->phone ?: '-' }}</a></td>
                        </tr>
                        <tr>
                            <td class="ps-0 text-muted">Company:</td>
                            <td class="pe-0 text-dark">{{ $ticket->company_name ?: '-' }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="ps-0 pt-2 text-muted" colspan="2">Location:</td>
                        </tr>
                        <tr>
                            <td class="ps-0 pe-0 text-dark" colspan="2" style="white-space: pre-line; line-height: 1.4;">{{ $ticket->location ?: ($ticket->service_address ?: '-') }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="ps-0 pt-2 text-muted" colspan="2">Ship To Address:</td>
                        </tr>
                        <tr>
                            <td class="ps-0 pe-0 text-dark" colspan="2" style="white-space: pre-line; line-height: 1.4;">{{ $ticket->ship_to ?: '-' }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="ps-0 pt-2 text-muted">Tracking No:</td>
                            <td class="pe-0 pt-2 font-monospace text-dark">{{ $ticket->tracking_no ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="ps-0 text-muted">Tracking Co:</td>
                            <td class="pe-0 text-dark">{{ $ticket->tracking_company ?: '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\ServicePortal\TicketReplyRequest', '#admin-ticket-reply-form') !!}
<div aria-live="polite" aria-atomic="true" class="position-fixed top-0 end-0 p-3" style="z-index: 1090;" id="assign-toast-container"></div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" />
<style>
    .dropzone.dz-clickable {
        border: 2px dashed #0d6efd !important;
        border-radius: 8px !important;
        background-color: #f8fafc !important;
        padding: 16px !important;
    }
    .dropzone.dz-clickable:hover {
        background-color: #eff6ff !important;
    }
    .dropzone .dz-preview .dz-image {
        border-radius: 6px;
    }
    .dropzone .dz-preview .dz-remove {
        color: #dc3545;
        font-weight: 600;
        font-size: 0.78rem;
        margin-top: 4px;
        text-decoration: none;
        cursor: pointer;
    }
    .dropzone .dz-preview .dz-remove:hover {
        text-decoration: underline;
        color: #bb2d3b;
    }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
<script>
    // --- Assign ticket via AJAX ---
    (function () {
        function showAssignToast(type, message) {
            const colors = {
                success : { bg: '#198754', icon: 'mdi-check-circle-outline' },
                warning : { bg: '#ffc107', icon: 'mdi-alert-outline' },
                error   : { bg: '#dc3545', icon: 'mdi-alert-circle-outline' },
            };
            const cfg    = colors[type] || colors.error;
            const textCl = type === 'warning' ? 'text-dark' : 'text-white';
            const id     = 'toast-' + Date.now();
            const html   = `
            <div id="${id}" class="toast align-items-center border-0 ${textCl}" role="alert"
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
            const el    = document.getElementById(id);
            const toast = new bootstrap.Toast(el);
            toast.show();
            el.addEventListener('hidden.bs.toast', () => el.remove());
        }

        document.addEventListener('DOMContentLoaded', function () {
            const btn    = document.getElementById('btn-assign-ticket');
            const select = document.getElementById('assigned_to');
            if (!btn || !select) return;

            btn.addEventListener('click', function () {
                const url  = select.dataset.assignUrl;
                const csrf = select.dataset.csrf;
                const val  = select.value;

                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Assigning...';

                fetch(url, {
                    method : 'POST',
                    headers: {
                        'Content-Type'    : 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN'    : csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept'          : 'application/json',
                    },
                    body: new URLSearchParams({ assigned_to: val, _token: csrf }),
                })
                .then(r => r.json())
                .then(data => {
                    showAssignToast(data.status, data.message);
                })
                .catch(() => showAssignToast('error', 'An error occurred. Please try again.'))
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="icon-mdi-account-check me-1"></i> Update Assignment';
                });
            });
        });
    })();

    Dropzone.autoDiscover = false;

    document.addEventListener('DOMContentLoaded', function() {
        const btnToggleAdminDz = document.getElementById('btn_toggle_admin_dropzone');
        const adminDzWrapper = document.getElementById('admin_dropzone_wrapper');
        const dropzoneEl = document.getElementById('adminReplyDropzone');

        if (btnToggleAdminDz && adminDzWrapper) {
            btnToggleAdminDz.addEventListener('click', function(e) {
                e.preventDefault();
                if (adminDzWrapper.style.display === 'none' || adminDzWrapper.style.display === '') {
                    adminDzWrapper.style.display = 'block';
                } else {
                    adminDzWrapper.style.display = 'none';
                }
            });
        }

        if (dropzoneEl) {
            const adminDropzone = new Dropzone("#adminReplyDropzone", {
                url: "{{ route('admin.service-tickets.upload-attachment') }}",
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
                        if (adminDzWrapper) adminDzWrapper.style.display = 'block';
                    });

                    this.on("success", function(file, response) {
                        if (response && response.file_path) {
                            file.uploadedPath = response.file_path;
                            const hiddenInput = document.createElement('input');
                            hiddenInput.type = 'hidden';
                            hiddenInput.name = 'file_attachment[]';
                            hiddenInput.value = response.file_path;
                            hiddenInput.id = 'admin_dz_input_' + file.upload.uuid;
                            dropzoneEl.closest('form').appendChild(hiddenInput);
                        }
                    });

                    this.on("removedfile", function(file) {
                        if (file.upload && file.upload.uuid) {
                            const input = document.getElementById('admin_dz_input_' + file.upload.uuid);
                            if (input) input.remove();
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
@endpush
