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
                            <div class="col-xl-4">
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
                                                        <input type="email" class="form-control" name="email" id="formrow-email-input" value="{{ Auth::user()->email }}">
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
                            <div class="col-xl-4">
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
                            <div class="col-xl-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">
                                            <i class="icon-shield-alt me-2 text-primary"></i>Company 2FA Security
                                        </h4>

                                        @php
                                            $is2faActive = !empty(Auth::user()->two_factor_confirmed_at) || !empty(Auth::user()->two_factor_secret);
                                        @endphp

                                        <div class="text-center mb-3">
                                            @if($is2faActive)
                                                <i class="icon-check-circle fa-2x text-success mb-2"></i>
                                                <p class="text-success fw-bold mb-1">Company 2FA is Active</p>
                                                <small class="text-muted d-block">Logins are verified via your company email:</small>
                                                <span class="badge bg-soft-primary text-primary mt-1 font-size-12 px-2 py-1">{{ Auth::user()->email }}</span>
                                            @else
                                                <i class="icon-exclamation-triangle fa-2x text-warning mb-2"></i>
                                                <p class="text-warning fw-bold mb-1">2FA is Disabled</p>
                                                <small class="text-muted d-block">Protect your account with email OTP verification:</small>
                                                <span class="badge bg-soft-secondary text-secondary mt-1 font-size-12 px-2 py-1">{{ Auth::user()->email }}</span>
                                            @endif
                                        </div>

                                        <div class="d-grid mt-3">
                                            @if($is2faActive)
                                                <button type="button" class="btn btn-outline-danger" onclick="openDisable2FAModal()">
                                                    <i class="icon-times me-2"></i>Disable 2FA
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-primary" onclick="startEnable2FA()">
                                                    <i class="icon-shield-check me-2"></i>Enable Company 2FA
                                                </button>
                                            @endif
                                        </div>

                                        <div class="mt-3 text-center">
                                            <small class="text-muted">
                                                <i class="icon-info-circle me-1"></i>
                                                A 6-digit OTP code will be sent to your registered @cancard.com inbox whenever you sign in.
                                            </small>
                                        </div>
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

<!-- Enable Company 2FA Modal -->
<div class="modal fade" id="enableCompany2FAModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="icon-shield-check me-2 text-primary"></i>Enable Company 2FA
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="enableCompany2FAForm">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info small mb-3">
                        <i class="icon-info-circle me-1"></i>
                        A 6-digit verification code has been dispatched to your authorized company email:
                        <strong>{{ Auth::user()->email }}</strong>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label fw-bold">Enter 6-Digit Verification Code</label>
                        <input type="text"
                               name="code"
                               id="enable2FACodeInput"
                               class="form-control text-center font-monospace fs-4"
                               placeholder="••••••"
                               maxlength="6"
                               required
                               autocomplete="off">
                    </div>

                    <div class="text-center">
                        <button type="button" class="btn btn-link btn-sm text-decoration-none" onclick="resendEnableCode()">
                            <i class="icon-sync me-1"></i>Resend Code
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="btnSubmitEnable2FA" class="btn btn-success">
                        <i class="icon-check me-1"></i>Confirm &amp; Enable 2FA
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Disable 2FA Confirmation Modal -->
<div class="modal fade" id="disable2FAModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="icon-exclamation-triangle me-2 text-warning"></i>Disable Two-Factor Authentication
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="disable2FAForm">
                @csrf
                <div class="modal-body">
                    <p class="text-muted small">Are you sure you want to disable two-factor authentication? Sign-ins will no longer require email OTP verification.</p>

                    <div class="form-group mb-3">
                        <label for="disablePassword" class="form-label fw-bold">Enter your account password to confirm:</label>
                        <input type="password" class="form-control" id="disablePassword" name="password" required autocomplete="current-password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="btnSubmitDisable2FA" class="btn btn-danger">
                        <i class="icon-times me-1"></i>Disable 2FA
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

window.openDisable2FAModal = function() {
    $('#disablePassword').val('');
    $('#disable2FAModal').modal('show');
};

window.startEnable2FA = function() {
    var btn = event ? $(event.target).closest('button') : null;
    if (btn) btn.prop('disabled', true);

    $.ajax({
        url: '{{ route("admin.2fa.generate") }}',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (btn) btn.prop('disabled', false);
            toastr.success(response.message || 'Verification code sent to your company email.');
            $('#enable2FACodeInput').val('');
            $('#enableCompany2FAModal').modal('show');
            setTimeout(function() {
                $('#enable2FACodeInput').focus();
            }, 500);
        },
        error: function(xhr) {
            if (btn) btn.prop('disabled', false);
            var msg = 'Failed to generate verification code. Please try again.';
            if (xhr.responseJSON && (xhr.responseJSON.error || xhr.responseJSON.message)) {
                msg = xhr.responseJSON.error || xhr.responseJSON.message;
            }
            toastr.error(msg);
        }
    });
};

window.resendEnableCode = function() {
    $.ajax({
        url: '{{ route("admin.2fa.generate") }}',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            toastr.success(response.message || 'A new verification code has been dispatched.');
        },
        error: function(xhr) {
            var msg = 'Failed to resend code. Please try again.';
            if (xhr.responseJSON && (xhr.responseJSON.error || xhr.responseJSON.message)) {
                msg = xhr.responseJSON.error || xhr.responseJSON.message;
            }
            toastr.error(msg);
        }
    });
};

$(document).ready(function() {
    // Handle Enable 2FA form submission
    $('#enableCompany2FAForm').on('submit', function(e) {
        e.preventDefault();
        var submitBtn = $('#btnSubmitEnable2FA');
        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span> Verifying...');

        $.ajax({
            url: '{{ route("admin.2fa.enable") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                submitBtn.prop('disabled', false).html('<i class="icon-check me-1"></i>Confirm &amp; Enable 2FA');
                $('#enableCompany2FAModal').modal('hide');
                toastr.success(response.success || 'Company 2FA enabled successfully!');
                setTimeout(function() {
                    location.reload();
                }, 1200);
            },
            error: function(xhr) {
                submitBtn.prop('disabled', false).html('<i class="icon-check me-1"></i>Confirm &amp; Enable 2FA');
                var msg = 'Invalid verification code. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    msg = xhr.responseJSON.error;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    var msgs = [];
                    for (var k in xhr.responseJSON.errors) {
                        msgs.push(xhr.responseJSON.errors[k][0]);
                    }
                    msg = msgs.join(', ');
                }
                toastr.error(msg);
            }
        });
    });

    // Handle Disable 2FA form submission
    $('#disable2FAForm').on('submit', function(e) {
        e.preventDefault();
        var submitBtn = $('#btnSubmitDisable2FA');
        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span> Disabling...');

        $.ajax({
            url: '{{ route("admin.2fa.disable") }}',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                submitBtn.prop('disabled', false).html('<i class="icon-times me-1"></i>Disable 2FA');
                $('#disable2FAModal').modal('hide');
                toastr.success(response.success || '2FA disabled successfully.');
                setTimeout(function() {
                    location.reload();
                }, 1200);
            },
            error: function(xhr) {
                submitBtn.prop('disabled', false).html('<i class="icon-times me-1"></i>Disable 2FA');
                var msg = 'Failed to disable 2FA. Please verify your password.';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    msg = xhr.responseJSON.error;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    var msgs = [];
                    for (var k in xhr.responseJSON.errors) {
                        msgs.push(xhr.responseJSON.errors[k][0]);
                    }
                    msg = msgs.join(', ');
                }
                toastr.error(msg);
            }
        });
    });
});
</script>
@endpush
