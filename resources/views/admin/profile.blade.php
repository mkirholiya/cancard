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
                                            <i class="fas fa-shield-alt me-2"></i>Two-Factor Authentication
                                        </h4>

                                        <div class="text-center mb-3">
                                            @if(Auth::user()->two_factor_secret)
                                                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                                <p class="text-success mb-0">2FA is Enabled</p>
                                                <small class="text-muted">Your account is protected</small>
                                            @else
                                                <i class="fas fa-exclamation-triangle fa-2x text-warning mb-2"></i>
                                                <p class="text-warning mb-0">2FA is Disabled</p>
                                                <small class="text-muted">Enable for extra security</small>
                                            @endif
                                        </div>

                                        <div class="d-grid">
                                            <button type="button" class="btn btn-primary" onclick="open2FAModal()">
                                                <i class="fas fa-cog me-2"></i>
                                                {{ Auth::user()->two_factor_secret ? 'Manage 2FA' : 'Enable 2FA' }}
                                            </button>
                                        </div>

                                        @if(Auth::user()->two_factor_secret)
                                            <div class="mt-3 text-center">
                                                <small class="text-muted">
                                                    <i class="fas fa-info-circle me-1"></i>
                                                    Use authenticator app to login
                                                </small>
                                            </div>
                                        @endif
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

<!-- 2FA Management Modal -->
<div class="modal fade" id="twoFactorModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-mobile-alt me-2"></i>Two-Factor Authentication
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Initial state -->
                <div id="twoFactorInitial">
                    @if(Auth::user()->two_factor_secret)
                        <div class="text-center mb-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h6 class="text-success">2FA is Enabled</h6>
                            <p class="text-muted small">Your admin account is protected with two-factor authentication</p>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="showDisable2FAModal()">
                                <i class="fas fa-times me-1"></i>Disable 2FA
                            </button>
                            <button type="button" class="btn btn-outline-info btn-sm" onclick="showRecoveryCodesModal()">
                                <i class="fas fa-key me-1"></i>Recovery Codes
                            </button>
                        </div>
                    @else
                        <div class="text-center mb-4">
                            <i class="fas fa-shield-alt fa-3x text-warning mb-3"></i>
                            <h6 class="text-warning">2FA is Disabled</h6>
                            <p class="text-muted small">Enable two-factor authentication for extra security</p>
                        </div>

                        <button type="button" class="btn btn-primary btn-block" onclick="setup2FA()">
                            <i class="fas fa-plus me-1"></i>Enable 2FA
                        </button>
                    @endif
                </div>

                <!-- Setup state -->
                <div id="twoFactorSetup" style="display: none;">
                    <div class="text-center mb-4">
                        <h6 class="font-weight-bold">Setup Two-Factor Authentication</h6>
                        <p class="text-muted small">Scan the QR code with your authenticator app</p>
                    </div>

                    <div class="text-center mb-3">
                        <div id="qrCode" class="mb-3"></div>
                        <div id="secretKey" class="alert alert-info small" style="display: none;"></div>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="showSecretKey()">
                            <i class="fas fa-eye me-1"></i>Show Secret Key
                        </button>
                    </div>

                    <form id="enable2FAForm">
                        @csrf
                        <div class="form-group">
                            <label class="control-label small font-weight-bold">Verification Code</label>
                            <input type="text" name="code" class="form-control text-center" placeholder="Enter 6-digit code" maxlength="6" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" onclick="cancel2FASetup()">Cancel</button>
                            <button type="submit" class="btn btn-success">Enable 2FA</button>
                        </div>
                    </form>
                </div>

                <!-- Recovery codes state -->
                <div id="twoFactorRecovery" style="display: none;">
                    <div class="text-center mb-4">
                        <h6 class="font-weight-bold">Recovery Codes</h6>
                        <p class="text-muted small">Save these codes in a safe place</p>
                    </div>

                    <div id="recoveryCodes" class="alert alert-warning small"></div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" onclick="backTo2FAInitial()">Back</button>
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="showRegenerateModal()">Regenerate</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Disable 2FA Confirmation Modal -->
<div class="modal fade" id="disable2FAModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2 text-warning"></i>Disable 2FA
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="disable2FAForm">
                @csrf
                <div class="modal-body">
                    <p>Are you sure you want to disable two-factor authentication? This will make your account less secure.</p>

                    <div class="form-group">
                        <label for="disablePassword" class="form-label">Enter your login password to confirm:</label>
                        <input type="password" class="form-control" id="disablePassword" name="password" required autocomplete="current-password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Disable 2FA</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Recovery Codes Modal -->
<div class="modal fade" id="recoveryCodesModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-key me-2"></i>View Recovery Codes
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="recoveryCodesForm">
                @csrf
                <div class="modal-body">
                    <p>Please enter your password to view your recovery codes:</p>

                    <div class="form-group">
                        <label for="recoveryPassword" class="form-label">Password:</label>
                        <input type="password" class="form-control" id="recoveryPassword" name="password" required autocomplete="current-password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">View Codes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Regenerate Codes Modal -->
<div class="modal fade" id="regenerateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-sync me-2 text-warning"></i>Regenerate Recovery Codes
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="regenerateForm">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Warning:</strong> Are you sure you want to regenerate recovery codes? Old codes will be invalid.
                    </div>

                    <div class="form-group">
                        <label for="regeneratePassword" class="form-label">Enter your password to confirm:</label>
                        <input type="password" class="form-control" id="regeneratePassword" name="password" required autocomplete="current-password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Regenerate Codes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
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

// Make functions globally available
window.open2FAModal = function() {
    $('#twoFactorModal').modal('show');
}

window.setup2FA = function() {
    $.ajax({
        url: '{{ route("admin.2fa.generate") }}',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            $('#secretKey').text('Secret Key: ' + response.secretKey);

            // Generate QR Code using qrcode-generator library
            var qr = qrcode(0, 'M');
            qr.addData(response.qrCodeUrl);
            qr.make();
            $('#qrCode').html(qr.createImgTag(5));

            $('#twoFactorInitial').hide();
            $('#twoFactorSetup').show();
        },
        error: function() {
            toastr.error('Error generating 2FA setup. Please try again.');
        }
    });
}

window.showSecretKey = function() {
    $('#secretKey').toggle();
}

window.cancel2FASetup = function() {
    $('#twoFactorSetup').hide();
    $('#twoFactorInitial').show();
    $('#qrCode').html('');
    $('#secretKey').hide();
}

window.showDisable2FAModal = function() {
    $('#twoFactorModal').modal('hide');
    $('#disable2FAModal').modal('show');
}

window.showRecoveryCodesModal = function() {
    $('#twoFactorModal').modal('hide');
    $('#recoveryCodesModal').modal('show');
}

window.showRegenerateModal = function() {
    $('#twoFactorModal').modal('hide');
    $('#regenerateModal').modal('show');
}

window.backTo2FAInitial = function() {
    $('#twoFactorRecovery').hide();
    $('#twoFactorInitial').show();
}

$(document).ready(function() {
    // Handle 2FA enable form submission
    $(document).on('submit', '#enable2FAForm', function(e) {
        e.preventDefault();

        $.ajax({
            url: '{{ route("admin.2fa.enable") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function() {
                toastr.success('2FA enabled successfully!');
                location.reload();
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    var errorMessages = [];
                    for (var field in errors) {
                        errorMessages.push(errors[field][0]);
                    }
                    toastr.error('Error: ' + errorMessages.join(', '));
                } else {
                    toastr.error('Error enabling 2FA. Please try again.');
                }
            }
        });
    });

    // Handle disable 2FA form submission
    $(document).on('submit', '#disable2FAForm', function(e) {
        e.preventDefault();

        $.ajax({
            url: '{{ route("admin.2fa.disable") }}',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                $('#disable2FAModal').modal('hide');
                toastr.success(response.success || '2FA disabled successfully!');

                // Wait a moment before reloading to ensure server has processed
                setTimeout(function() {
                    location.reload();
                }, 1500);
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    var response = xhr.responseJSON;
                    if (response.error) {
                        toastr.error(response.error);
                    } else if (response.errors) {
                        var errorMessages = [];
                        for (var field in response.errors) {
                            errorMessages.push(response.errors[field][0]);
                        }
                        toastr.error('Error: ' + errorMessages.join(', '));
                    }
                } else {
                    toastr.error('Error disabling 2FA. Please try again.');
                }
            }
        });
    });

    // Handle recovery codes form submission
    $(document).on('submit', '#recoveryCodesForm', function(e) {
        e.preventDefault();

        $.ajax({
            url: '{{ route("admin.2fa.recovery") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function() {
                $('#recoveryCodesModal').modal('hide');
                $('#recoveryCodes').html('Please visit the 2FA setup page to view your recovery codes.');
                $('#twoFactorInitial').hide();
                $('#twoFactorRecovery').show();
                $('#twoFactorModal').modal('show');
                toastr.success('Recovery codes loaded successfully!');
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    var errorMessages = [];
                    for (var field in errors) {
                        errorMessages.push(errors[field][0]);
                    }
                    toastr.error('Error: ' + errorMessages.join(', '));
                } else {
                    toastr.error('Error retrieving recovery codes. Please try again.');
                }
            }
        });
    });

    // Handle regenerate codes form submission
    $(document).on('submit', '#regenerateForm', function(e) {
        e.preventDefault();

        $.ajax({
            url: '{{ route("admin.2fa.recovery") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function() {
                $('#regenerateModal').modal('hide');
                toastr.success('Recovery codes regenerated successfully!');
                backTo2FAInitial();
                $('#twoFactorModal').modal('show');
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    var errorMessages = [];
                    for (var field in errors) {
                        errorMessages.push(errors[field][0]);
                    }
                    toastr.error('Error: ' + errorMessages.join(', '));
                } else {
                    toastr.error('Error regenerating codes. Please try again.');
                }
            }
        });
    });
});
</script>
@endpush
