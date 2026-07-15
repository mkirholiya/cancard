@extends('admin.adminmaster')

@section('title', 'Ticket #' . $ticket->ticket_number)

@section('admincontent')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Ticket Details: {{ $ticket->ticket_number }}</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.service-tickets.index') }}">Service Tickets</a></li>
                    <li class="breadcrumb-item active">{{ $ticket->ticket_number }}</li>
                </ol>
            </div>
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
                        @if($ticket->file_path)
                            @php
                                $ext = strtolower(pathinfo($ticket->file_path, PATHINFO_EXTENSION));
                                $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                $isVid = in_array($ext, ['mp4', 'mov', 'avi', 'webm']);
                                $fileName = basename($ticket->file_path);
                            @endphp
                            <div class="mt-3 border rounded-3 p-2 bg-white" style="display: inline-block; max-width: 100%;">
                                @if($isImg)
                                    <div class="mb-2 text-center bg-dark" style="max-height: 250px; overflow: hidden; border-radius: 4px;">
                                        <img src="{{ asset('storage/' . $ticket->file_path) }}" alt="Attachment" style="max-height: 250px; max-width: 100%; object-fit: contain;">
                                    </div>
                                @elseif($isVid)
                                    <div class="mb-2 text-center bg-dark" style="max-height: 250px; overflow: hidden; border-radius: 4px;">
                                        <video controls preload="metadata" style="max-height: 250px; max-width: 100%;">
                                            <source src="{{ asset('storage/' . $ticket->file_path) }}" type="video/{{ $ext === 'mov' ? 'mp4' : $ext }}">
                                        </video>
                                    </div>
                                @endif
                                <a href="{{ asset('storage/' . $ticket->file_path) }}" target="_blank" class="btn btn-sm btn-link text-decoration-none">
                                    <i class="icon-mdi-download me-1"></i> Download {{ $fileName }}
                                </a>
                            </div>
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
                                @if($response->file_path)
                                    @php
                                        $ext = strtolower(pathinfo($response->file_path, PATHINFO_EXTENSION));
                                        $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                        $isVid = in_array($ext, ['mp4', 'mov', 'avi', 'webm']);
                                        $fileName = basename($response->file_path);
                                    @endphp
                                    <div class="mt-3 border rounded-3 p-2 bg-white" style="display: inline-block; max-width: 100%;">
                                        @if($isImg)
                                            <div class="mb-2 text-center bg-dark" style="max-height: 250px; overflow: hidden; border-radius: 4px;">
                                                <img src="{{ asset('storage/' . $response->file_path) }}" alt="Attachment" style="max-height: 250px; max-width: 100%; object-fit: contain;">
                                            </div>
                                        @elseif($isVid)
                                            <div class="mb-2 text-center bg-dark" style="max-height: 250px; overflow: hidden; border-radius: 4px;">
                                                <video controls preload="metadata" style="max-height: 250px; max-width: 100%;">
                                                    <source src="{{ asset('storage/' . $response->file_path) }}" type="video/{{ $ext === 'mov' ? 'mp4' : $ext }}">
                                                </video>
                                            </div>
                                        @endif
                                        <a href="{{ asset('storage/' . $response->file_path) }}" target="_blank" class="btn btn-sm btn-link text-decoration-none">
                                            <i class="icon-mdi-download me-1"></i> Download {{ $fileName }}
                                        </a>
                                    </div>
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
                        
                        <div class="row align-items-center">
                            <div class="col-md-7 mb-3 mb-md-0">
                                <label for="file_attachment" class="form-label text-muted small">Optional File Attachment (Max 5MB)</label>
                                <input type="file" name="file_attachment" id="file_attachment" class="form-control" accept="image/*,video/*,application/pdf,application/zip">
                            </div>
                            <div class="col-md-5 text-end pt-3">
                                <button type="submit" class="btn btn-primary px-4"><i class="icon-mdi-send me-1"></i> Submit Response</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- Right Column: Specs & Settings -->
    <div class="col-xl-4 col-lg-4">
        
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
