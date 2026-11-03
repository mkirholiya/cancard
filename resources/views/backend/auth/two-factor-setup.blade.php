@extends('admin.adminmaster')

@section('title', 'Two-Factor Authentication Setup')

@section('admincontent')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0 text-white">
                        <i class="icon-shield-check mr-2"></i>Two-Factor Authentication (2FA)
                    </h4>
                </div>
                <div class="card-body p-4">
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($enabled)
                        <div class="text-center mb-4">
                            <i class="icon-check-circle fa-3x text-success mb-3"></i>
                            <h5 class="text-success fw-bold">Company 2FA is Active</h5>
                            <p class="text-muted">Your admin account is protected with email verification codes sent to:</p>
                            <span class="badge bg-soft-primary text-primary fs-6 px-3 py-2">{{ $user->email }}</span>
                        </div>

                        <div class="d-flex justify-content-center mt-4">
                            <form action="{{ route('admin.2fa.disable') }}" method="POST" class="d-inline" style="max-width: 400px; width: 100%;">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="password" class="form-label fw-bold">Enter account password to disable 2FA:</label>
                                    <input type="password" name="password" id="password" class="form-control" required autocomplete="current-password">
                                </div>
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="icon-times mr-2"></i>Disable Two-Factor Authentication
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="text-center mb-4">
                            <i class="icon-shield-alt fa-3x text-warning mb-3"></i>
                            <h5 class="text-warning fw-bold">Company 2FA is Disabled</h5>
                            <p class="text-muted">Enable 2FA to verify every login via a 6-digit code sent to your company email:</p>
                            <span class="badge bg-soft-secondary text-secondary fs-6 px-3 py-2">{{ $user->email }}</span>
                        </div>

                        <div class="text-center" id="btnStartSection">
                            <button type="button" class="btn btn-primary px-4 py-2" onclick="sendEnableOtp()">
                                <i class="icon-shield-check mr-2"></i>Enable Company 2FA
                            </button>
                        </div>

                        <div id="setupSection" style="display: none;" class="mt-4 border rounded p-4 bg-light">
                            <div class="text-center mb-4">
                                <h6 class="fw-bold">Confirm Company Email Verification</h6>
                                <p class="text-muted small">We sent a 6-digit code to <strong>{{ $user->email }}</strong>. Enter it below to enable 2FA:</p>
                            </div>

                            <form id="enable2FAForm" action="{{ route('admin.2fa.enable') }}" method="POST" style="max-width: 350px; margin: 0 auto;">
                                @csrf
                                <div class="form-group mb-3 text-center">
                                    <label for="code" class="form-label fw-bold">6-Digit Verification Code</label>
                                    <input type="text" name="code" id="code" class="form-control text-center fs-4 font-monospace"
                                           placeholder="••••••" maxlength="6" required>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-secondary" onclick="cancelSetup()">Cancel</button>
                                    <button type="submit" class="btn btn-success">Confirm &amp; Enable</button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function sendEnableOtp() {
    $.ajax({
        url: '{{ route("admin.2fa.generate") }}',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            $('#btnStartSection').hide();
            $('#setupSection').show();
            $('#code').focus();
        },
        error: function(xhr) {
            var msg = 'Error sending verification code. Please try again.';
            if (xhr.responseJSON && (xhr.responseJSON.error || xhr.responseJSON.message)) {
                msg = xhr.responseJSON.error || xhr.responseJSON.message;
            }
            alert(msg);
        }
    });
}

function cancelSetup() {
    $('#setupSection').hide();
    $('#btnStartSection').show();
    $('#code').val('');
}
</script>
@endsection
