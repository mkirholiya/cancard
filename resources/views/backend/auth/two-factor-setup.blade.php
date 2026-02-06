@extends('admin.adminmaster')

@section('title', 'Two-Factor Authentication Setup')

@section('admincontent')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-mobile-alt mr-2"></i>Two-Factor Authentication Setup
                    </h4>
                </div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($enabled)
                        <div class="text-center mb-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h5 class="text-success">2FA is Enabled</h5>
                            <p class="text-muted">Your admin account is protected with two-factor authentication</p>
                        </div>

                        <div class="d-flex justify-content-center">
                            <form action="{{ route('admin.2fa.disable') }}" method="POST" class="d-inline">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="password" class="form-label">Enter your password to disable 2FA:</label>
                                    <input type="password" name="password" id="password" class="form-control" required>
                                    @error('password')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-times mr-2"></i>Disable 2FA
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="text-center mb-4">
                            <i class="fas fa-shield-alt fa-3x text-warning mb-3"></i>
                            <h5 class="text-warning">2FA is Disabled</h5>
                            <p class="text-muted">Enable two-factor authentication for extra security</p>
                        </div>

                        <div class="text-center">
                            <button type="button" class="btn btn-primary" onclick="setup2FA()">
                                <i class="fas fa-plus mr-2"></i>Enable 2FA
                            </button>
                        </div>

                        <div id="setupSection" style="display: none;" class="mt-4">
                            <div class="text-center mb-4">
                                <h6>Setup Two-Factor Authentication</h6>
                                <p class="text-muted">Scan the QR code with your authenticator app</p>
                            </div>

                            <div class="text-center mb-3">
                                <div id="qrCode" class="mb-3"></div>
                                <div id="secretKey" class="alert alert-info small" style="display: none;"></div>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="showSecretKey()">
                                    <i class="fas fa-eye mr-1"></i>Show Secret Key
                                </button>
                            </div>

                            <form id="enable2FAForm" action="{{ route('admin.2fa.enable') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="code" class="form-label">Verification Code</label>
                                    <input type="text" name="code" id="code" class="form-control text-center"
                                           placeholder="Enter 6-digit code" maxlength="6" required>
                                    @error('code')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-secondary" onclick="cancelSetup()">Cancel</button>
                                    <button type="submit" class="btn btn-success">Enable 2FA</button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<script>
function setup2FA() {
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

            $('#setupSection').show();
        },
        error: function() {
            alert('Error generating 2FA setup. Please try again.');
        }
    });
}

function showSecretKey() {
    $('#secretKey').toggle();
}

function cancelSetup() {
    $('#setupSection').hide();
    $('#qrCode').html('');
    $('#secretKey').hide();
}
</script>
@endsection
