@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Profile Information</h4>


                                </div>
                            </div>
                        </div>
                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <x-jet-validation-errors class="mb-4" />
                                      @if (session('status'))
                                            <div class="mb-4 font-medium text-sm text-green-600">
                                                {{ session('status') }}
                                            </div>
                                        @endif


                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Admin Info</h4>

                                        <form method="post" action="{{route('admin.profile.update')}}" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="formrow-firstname-input" class="form-label">Name</label>
                                                        <input type="text" class="form-control" name="name" id="formrow-firstname-input" value="{{ Auth::user()->name }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Email</label>
                                                        @if(Auth::user()->hasRole('superadmin'))
                                                            <input type="email" class="form-control" name="email" id="formrow-email-input" value="{{ Auth::user()->email }}">
                                                            <small class="text-muted"><i class="icon-info-circle me-1"></i>Changing your email requires OTP verification sent to the new email. Your current login email remains active until confirmed.</small>
                                                            @if(Auth::user()->pending_email)
                                                                <div class="alert alert-warning py-2 px-3 small mt-2">
                                                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                                                        <div>
                                                                            <i class="icon-clock me-1 text-warning"></i>
                                                                            Pending verification: <strong>{{ Auth::user()->pending_email }}</strong>
                                                                            <div class="text-muted" style="font-size: 11px;">Current login: <strong>{{ Auth::user()->email }}</strong></div>
                                                                        </div>
                                                                        <div>
                                                                            <button type="button" class="btn btn-sm btn-primary" onclick="openVerifyNewEmailModal()">
                                                                                <i class="icon-shield-check me-1"></i>Verify OTP
                                                                            </button>
                                                                            <a href="{{ route('admin.profile.cancel-email') }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Cancel pending email change?')">
                                                                                <i class="icon-times me-1"></i>Cancel
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @else
                                                            <input type="email" class="form-control" name="email" id="formrow-email-input" value="{{ Auth::user()->email }}" readonly>
                                                            <small class="text-muted"><i class="icon-lock me-1"></i>Only Super Admin can change email address.</small>
                                                        @endif
                                                    </div>
                                                </div>

                                            </div>

                                            <div>
                                                <button type="submit" class="btn btn-primary w-md">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- end card body -->
                                </div>
                                <!-- end card -->
                            </div>
                            <!-- end col -->
                            <div class="col-xl-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Change Password</h4>

                                        <form method="post" action="{{route('admin.password.update')}}" enctype="multipart/form-data">
                                            @csrf

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="formrow-password-input" class="form-label">Current Password</label>
                                                        <input type="password" name="currentpassword" class="form-control" id="formrow-password-input" required="">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-password-input" class="form-label">New Password</label>
                                                        <input type="password" name="password" class="form-control" id="formrow-password-input" required="">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-password-input" class="form-label">Confirm Password</label>
                                                        <input type="password" name="password_confirmation" class="form-control" id="formrow-password-input" required="">
                                                    </div>
                                                </div>


                                            </div>

                                            <div>
                                                <button type="submit" class="btn btn-primary w-md">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- end card body -->
                                </div>
                                <!-- end card -->
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <!-- end page title -->
</div>

<!-- Verify New Email Modal -->
<div class="modal fade" id="verifyNewEmailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="icon-envelope me-2 text-primary"></i>Verify New Email Address
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.profile.verify-email') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info small mb-3">
                        <i class="icon-info-circle me-1"></i>
                        A 6-digit verification code has been dispatched to:
                        <strong>{{ Auth::user()->pending_email }}</strong>
                        <div class="mt-1 text-muted" style="font-size: 11px;">
                            Your current login email (<strong>{{ Auth::user()->email }}</strong>) remains active until this code is verified. If you entered a wrong email by mistake, click Cancel below.
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label fw-bold">Enter 6-Digit Verification Code</label>
                        <input type="text"
                               name="code"
                               class="form-control text-center font-monospace fs-4"
                               placeholder="••••••"
                               maxlength="6"
                               required
                               autocomplete="off">
                    </div>

                    <div class="text-center">
                        <button type="button" class="btn btn-link btn-sm text-decoration-none" onclick="resendNewEmailOtp()">
                            <i class="icon-sync me-1"></i>Resend Code
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="{{ route('admin.profile.cancel-email') }}" class="btn btn-outline-danger" onclick="return confirm('Cancel pending email change?')">
                        <i class="icon-times me-1"></i>Cancel Change
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="icon-check me-1"></i>Confirm &amp; Update Email
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/toastr@2.1.4/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastr@2.1.4/toastr.min.css">
<script>
toastr.options = {
    "closeButton": true,
    "progressBar": true,
    "positionClass": "toast-top-right",
    "showDuration": "300",
    "hideDuration": "1000",
    "timeOut": "5000",
    "extendedTimeOut": "1000"
};

window.openVerifyNewEmailModal = function() {
    $('#verifyNewEmailModal').modal('show');
};

window.resendNewEmailOtp = function() {
    $.ajax({
        url: '{{ route("admin.profile.resend-email-otp") }}',
        type: 'POST',
        data: { _token: '{{ csrf_token() }}' },
        success: function(response) {
            toastr.success(response.message || 'Verification code resent.');
        },
        error: function(xhr) {
            toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Failed to resend verification code.');
        }
    });
};

@if(session('open_email_verify_modal'))
    $(document).ready(function() {
        $('#verifyNewEmailModal').modal('show');
    });
@endif
</script>
@endpush
