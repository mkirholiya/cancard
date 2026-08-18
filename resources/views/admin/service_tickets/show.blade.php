@extends('admin.adminmaster')

@section('title', 'Ticket #' . $ticket->ticket_number)

@section('admincontent')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="icon-mdi-view-dashboard-outline me-1"></i>Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.service-tickets.index') }}">Service Tickets</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $ticket->ticket_number }}</li>
                </ol>
            </nav>
            <h4 class="mb-0 font-size-18 fw-bold">Ticket Details: {{ $ticket->ticket_number }}</h4>
        </div>
    </div>
</div>

<div class="row">
    <!-- Left Column: Conversation Timeline & Reply -->
    <div class="col-xl-8 col-lg-8">
        <div class="card">
            <div class="card-header bg-light d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0"><i class="icon-mdi-forum-outline me-2"></i> Ticket Correspondence</h5>
                <a href="{{ route('admin.service-tickets.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="icon-mdi-arrow-left me-1"></i> Back to List
                </a>
            </div>
            
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="icon-mdi-check-all me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Timeline Stream -->
                <div class="pe-3" style="max-height: 600px; overflow-y: auto;">
                    
                    <!-- Original Message -->
                    <div class="mb-4 p-3 border rounded-3 bg-light">
                        <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
                            <div>
                                <h6 class="mb-0 fw-semibold text-primary">{{ $ticket->contact_name }}</h6>
                                <small class="text-muted">Ticket Owner | {{ $ticket->email }}</small>
                            </div>
                            <small class="text-muted">{{ $ticket->created_at->format('M d, Y H:i') }}</small>
                        </div>
                        <h5 class="fw-bold mb-3">{{ $ticket->subject }}</h5>
                        <p class="mb-0" style="white-space: pre-line; line-height: 1.6;">{{ $ticket->description }}</p>
                        
                        <!-- Initial Attachment -->
                        @if(!empty($ticket->file_path))
                            @foreach($ticket->file_path as $filePath)
                                @php
                                    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                    $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                    $isVid = in_array($ext, ['mp4', 'mov', 'avi', 'webm']);
                                    $fileName = basename($filePath);
                                @endphp
                                <div class="mt-3 border rounded-3 p-2 bg-white me-2" style="display: inline-block; max-width: 100%;">
                                    @if($isImg)
                                        <div class="mb-2 text-center bg-dark" style="max-height: 250px; overflow: hidden; border-radius: 4px;">
                                            <img src="{{ asset('storage/' . $filePath) }}" alt="Attachment" style="max-height: 250px; max-width: 100%; object-fit: contain;">
                                        </div>
                                    @elseif($isVid)
                                        <div class="mb-2 text-center bg-dark" style="max-height: 250px; overflow: hidden; border-radius: 4px;">
                                            <video controls preload="metadata" style="max-height: 250px; max-width: 100%;">
                                                <source src="{{ asset('storage/' . $filePath) }}" type="video/{{ $ext === 'mov' ? 'mp4' : $ext }}">
                                            </video>
                                        </div>
                                    @endif
                                    <a href="{{ asset('storage/' . $filePath) }}" target="_blank" class="btn btn-sm btn-link text-decoration-none">
                                        <i class="icon-mdi-download me-1"></i> Download {{ $fileName }}
                                    </a>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <!-- Conversation Replies -->
                    @foreach($ticket->responses as $response)
                        @php
                            $isSystem = str_starts_with($response->message, '===') && str_ends_with($response->message, '===');
                        @endphp
                        
                        @if($isSystem)
                            <div class="text-center my-3 text-muted small bg-light py-2 rounded-3 border border-dashed">
                                <i class="icon-mdi-cog-outline me-1"></i> {{ str_replace('===', '', $response->message) }}
                            </div>
                        @else
                            <div class="mb-3 p-3 border rounded-3 {{ $response->sender_type === 'admin' ? 'bg-soft-primary border-primary border-opacity-25' : 'bg-white' }}" style="{{ $response->sender_type === 'admin' ? 'background-color: #f1f8ff;' : '' }}">
                                <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                                    <div>
                                        <h6 class="mb-0 fw-semibold text-dark">{{ $response->sender_name }}</h6>
                                        <span class="badge {{ $response->sender_type === 'admin' ? 'bg-primary' : 'bg-secondary' }} font-size-10 mt-1">
                                            {{ $response->sender_type === 'admin' ? 'Support Specialist (You)' : 'Customer' }}
                                        </span>
                                    </div>
                                    <small class="text-muted">{{ $response->created_at->format('M d, Y H:i') }}</small>
                                </div>
                                <p class="mb-0" style="white-space: pre-line; line-height: 1.5;">{{ $response->message }}</p>

                                <!-- Reply Attachment -->
                                @if(!empty($response->file_path))
                                    @foreach($response->file_path as $filePath)
                                        @php
                                            $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                            $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                            $isVid = in_array($ext, ['mp4', 'mov', 'avi', 'webm']);
                                            $fileName = basename($filePath);
                                        @endphp
                                        <div class="mt-3 border rounded-3 p-2 bg-white me-2" style="display: inline-block; max-width: 100%;">
                                            @if($isImg)
                                                <div class="mb-2 text-center bg-dark" style="max-height: 250px; overflow: hidden; border-radius: 4px;">
                                                    <img src="{{ asset('storage/' . $filePath) }}" alt="Attachment" style="max-height: 250px; max-width: 100%; object-fit: contain;">
                                                </div>
                                            @elseif($isVid)
                                                <div class="mb-2 text-center bg-dark" style="max-height: 250px; overflow: hidden; border-radius: 4px;">
                                                    <video controls preload="metadata" style="max-height: 250px; max-width: 100%;">
                                                        <source src="{{ asset('storage/' . $filePath) }}" type="video/{{ $ext === 'mov' ? 'mp4' : $ext }}">
                                                    </video>
                                                </div>
                                            @endif
                                            <a href="{{ asset('storage/' . $filePath) }}" target="_blank" class="btn btn-sm btn-link text-decoration-none">
                                                <i class="icon-mdi-download me-1"></i> Download {{ $fileName }}
                                            </a>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        @endif
                    @endforeach

                </div>

                <!-- Admin Reply Form -->
                <div class="border-top pt-4 mt-4">
                    <h5 class="fw-semibold text-dark mb-3"><i class="icon-mdi-reply me-1 text-primary"></i> Post Response</h5>
                    <form action="{{ route('admin.service-tickets.reply', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <textarea name="message" class="form-control" rows="5" placeholder="Compose support response..." required></textarea>
                        </div>
                        
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="btn_toggle_admin_dropzone">
                                <i class="mdi mdi-paperclip me-1 text-primary"></i> Attach File(s)
                            </button>
                            <button type="submit" class="btn btn-primary px-4"><i class="icon-mdi-send me-1"></i> Submit Response</button>
                        </div>

                        <div id="admin_dropzone_wrapper" class="mb-3" style="display: none;">
                            <div class="dropzone dz-clickable" id="adminReplyDropzone">
                                <div class="dz-message d-flex flex-column align-items-center py-2">
                                    <i class="mdi mdi-cloud-upload-outline text-primary fs-2 mb-1"></i>
                                    <span class="fw-semibold text-dark small">Drag & drop files here or click to browse</span>
                                    <span class="text-muted fs-11 mt-1">Images, Videos, PDF, ZIP</span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- Right Column: Specs & Settings -->
    <div class="col-xl-4 col-lg-4">
        
        <!-- Assignment Panel -->
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0"><i class="icon-mdi-account-circle me-1"></i> Assigned Sub-Admin</h5>
            </div>
            <div class="card-body">
                @if($isSuperAdmin)
                    <div id="assign-ticket-panel">
                        <label for="assigned_to" class="form-label font-size-13 text-muted mb-1">Select Sub-Admin to assign ticket:</label>
                        <select id="assigned_to"
                                class="form-select mb-3"
                                data-assign-url="{{ route('admin.service-tickets.assign', $ticket->id) }}"
                                data-csrf="{{ csrf_token() }}">
                            <option value="">-- Unassigned --</option>
                            @foreach($subAdmins as $adminUser)
                                <option value="{{ $adminUser->id }}" {{ $ticket->assigned_to == $adminUser->id ? 'selected' : '' }}>
                                    {{ $adminUser->name }} ({{ $adminUser->email }})
                                </option>
                            @endforeach
                        </select>
                        <button type="button" id="btn-assign-ticket" class="btn btn-primary btn-sm w-100">
                            <i class="icon-mdi-account-check me-1"></i> Update Assignment
                        </button>
                    </div>
                @else
                    <div class="text-center py-2">
                        @if($ticket->assignedAdmin)
                            <span class="badge bg-info text-dark font-size-13 py-2 px-3">
                                <i class="icon-mdi-account-check me-1"></i> Assigned to Me
                            </span>
                        @else
                            <span class="badge bg-light text-muted font-size-13 border py-2 px-3">Unassigned</span>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Status Panel -->
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">Ticket Status Management</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    @php
                        $badgeClass = 'bg-secondary';
                        if ($ticket->status === 'Open') $badgeClass = 'bg-primary';
                        elseif ($ticket->status === 'In Progress') $badgeClass = 'bg-warning text-dark';
                        elseif ($ticket->status === 'Pending Customer') $badgeClass = 'bg-danger';
                        elseif ($ticket->status === 'Resolved') $badgeClass = 'bg-success';
                    @endphp
                    <span class="badge {{ $badgeClass }} font-size-14 py-2 px-3">
                        {{ $ticket->status }}
                    </span>
                </div>

                <form action="{{ route('admin.service-tickets.status', $ticket->id) }}" method="POST" class="border-top pt-3">
                    @csrf
                    <div class="mb-3">
                        <label for="status" class="form-label">Update Status</label>
                        <select name="status" class="form-select mb-3">
                            <option value="Open" {{ $ticket->status === 'Open' ? 'selected' : '' }}>Open</option>
                            <option value="In Progress" {{ $ticket->status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Pending Customer" {{ $ticket->status === 'Pending Customer' ? 'selected' : '' }}>Pending Customer</option>
                            <option value="Resolved" {{ $ticket->status === 'Resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="Closed" {{ $ticket->status === 'Closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm w-100"><i class="icon-mdi-update me-1"></i> Save Status</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Ticket Specs -->
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">Equipment & Contact Info</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0 font-size-13">
                    <tbody>
                        <tr>
                            <th class="ps-0" style="width: 110px;">Product</th>
                            <td class="pe-0 fw-semibold">{{ $ticket->product_name }}</td>
                        </tr>
                        @if(!empty($ticket->manufacture))
                        <tr>
                            <th class="ps-0">Manufacture</th>
                            <td class="pe-0 fw-semibold">{{ $ticket->manufacture }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th class="ps-0">Serial Number</th>
                            <td class="pe-0 font-monospace">{{ $ticket->serial_number }}</td>
                        </tr>
                        <tr class="border-top">
                            <th class="ps-0 pt-2">Contact Name</th>
                            <td class="pe-0 pt-2">{{ $ticket->contact_name }}</td>
                        </tr>
                        <tr>
                            <th class="ps-0">Email</th>
                            <td class="pe-0">{{ $ticket->email }}</td>
                        </tr>
                        <tr>
                            <th class="ps-0">Phone</th>
                            <td class="pe-0">{{ $ticket->phone }}</td>
                        </tr>
                        <tr>
                            <th class="ps-0">Company</th>
                            <td class="pe-0">{{ $ticket->company_name }}</td>
                        </tr>
                        <tr class="border-top">
                            <th class="ps-0 pt-2" colspan="2">Service Address Location</th>
                        </tr>
                        <tr>
                            <td class="ps-0 pe-0" colspan="2" style="white-space: pre-line; line-height: 1.4; color: #666;">{{ $ticket->service_address }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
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
