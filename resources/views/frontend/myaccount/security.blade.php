@extends('layouts.frontend')
@section('content')

    <main class="main-container profilearea bg-light">
        <div class="myaccount-wrap py-4">
            <div class="container">
                <div class="myaccount-content-block row">
                    <div class="col-md-3">
                        @include('frontend.myaccount.leftsidebar')
                    </div>
                    <div class="col-md-9">
                        <div class="right-con address-profile-con">
                            <!-- Page Header -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h2 class="h4 mb-1 text-dark font-weight-bold pt-0">
                                            <i class="icon-shield-alt mr-2 text-primary"></i>Security
                                        </h2>
                                        <small class="text-muted">Manage your account security settings</small>
                                    </div>
                                    <button class="btn btn-primary btn-sm text-white header-service-tickets-btn"
                                        data-toggle="modal" data-target="#myModal">
                                        <i class="icon-key mr-1"></i>
                                        Change Password
                                    </button>
                                </div>
                            </div>



                            <div class="card border-0 shadow-sm mb-4" style="border-radius: 8px;">
                                <div class="card-body">
                                    <!-- Security Info Section -->
                                    <div class="security-info">
                                        <div class="row">
                                            <div class="col-md-6 mb-0">
                                                <div class="security-item p-3 bg-light rounded">
                                                    <h6 class="font-weight-bold mb-1"><i
                                                            class="icon-lock fa-2x text-success mr-2"></i> Password
                                                        Protection</h6>
                                                    <p class="text-muted mb-0 small">Your account is protected with a secure
                                                        password</p>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-0">
                                                <div class="security-item p-3 bg-light rounded">
                                                    <h6 class="font-weight-bold mb-1"><i
                                                            class="icon-user-shield fa-2x text-info mr-2"></i> Account
                                                        Security</h6>
                                                    <p class="text-muted mb-0 small">Last password change:
                                                        {{ formatDate($customerdata->updated_at) }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="security-item p-3 bg-light rounded pt-2 mt-3">
                                            <h6 class="font-weight-bold">
                                                Security Tips
                                            </h6>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="tip-item">
                                                        <i class="icon-check-circle text-success mr-2"></i>
                                                        <small class="text-muted">Use a strong password with letters,
                                                            numbers, and symbols</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="tip-item">
                                                        <i class="icon-check-circle text-success mr-2"></i>
                                                        <small class="text-muted">Never share your password with
                                                            anyone</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="tip-item">
                                                        <i class="icon-check-circle text-success mr-2"></i>
                                                        <small class="text-muted">Change your password regularly</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="tip-item">
                                                        <i class="icon-check-circle text-success mr-2"></i>
                                                        <small class="text-muted">Avoid using public WiFi for sensitive
                                                            transactions</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Connected Devices & Active Sessions Card -->
                            <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                                <div
                                    class="card-header bg-white border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center flex-wrap">
                                    <div>
                                        <h5 class="font-weight-bold text-dark mb-1 d-flex align-items-center flex-wrap">
                                            <span><i class="icon-laptop text-primary mr-2"></i>Connected Devices & Active
                                                Sessions</span>
                                            @if (isset($isDeviceVerificationEnabled) && $isDeviceVerificationEnabled)
                                                <span class="badge badge-success text-white ml-2"
                                                    style="font-size: 11px; font-weight: 500; padding: 4px 8px;">
                                                    <i class="icon-bx-check-shield mr-1"></i>Verification Available
                                                </span>
                                            @elseif(isset($isDeviceVerificationEnabled) && !$isDeviceVerificationEnabled)
                                                <span class="badge badge-secondary text-white ml-2"
                                                    style="font-size: 11px; font-weight: 500; padding: 4px 8px;">
                                                    <i class="icon-shield-alt mr-1"></i>Verification Unavailable
                                                </span>
                                            @endif
                                        </h5>
                                        <small class="text-muted">Devices authorized to access your account. You can log out
                                            other devices at any time.</small>
                                    </div>

                                    @php
                                        $otherDevicesCount = isset($devices)
                                            ? $devices->where('id', '!=', optional($currentDevice)->id)->count()
                                            : 0;
                                    @endphp

                                    @if ($otherDevicesCount > 0)
                                        <form method="POST" action="{{ route('user.devices.remove-others') }}"
                                            class="mt-2 mt-sm-0"
                                            onsubmit="return confirm('Are you sure you want to log out all other devices? All other sessions will be terminated immediately.');">
                                            @csrf
                                            <button type="submit"
                                                class="btn btn-outline-danger btn-sm font-weight-semibold"
                                                style="border-radius: 6px;">
                                                <i class="icon-power-off mr-1"></i>Remove Other Devices (Logout All)
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                @if (isset($isDeviceVerificationEnabled) && !$isDeviceVerificationEnabled)
                                    <div class="alert alert-light border text-muted py-2 px-3 mx-4 mb-2 d-flex align-items-center"
                                        style="font-size: 12px; border-radius: 6px; background-color: #f8f9fa;">
                                        <i class="icon-info-circle mr-2 text-secondary" style="font-size: 16px;"></i>
                                        <span>Device verification is currently unavailable. New sign-ins are authorized
                                            automatically.</span>
                                    </div>
                                @endif

                                <div class="card-body px-4 pt-2 pb-4">
                                    @if (isset($devices) && $devices->count() > 0)
                                        <div class="list-group list-group-flush">
                                            @foreach ($devices as $device)
                                                @php
                                                    $isCurrent = $currentDevice && $device->id === $currentDevice->id;
                                                    $deviceIcon = 'icon-laptop';
                                                    if ($device->device_type === 'mobile') {
                                                        $deviceIcon = 'icon-phone';
                                                    } elseif ($device->device_type === 'tablet') {
                                                        $deviceIcon = 'icon-tablet';
                                                    }
                                                @endphp
                                                <div class="list-group-item px-3 py-3 mb-2 rounded border {{ $isCurrent ? 'border-success' : 'border-light' }}"
                                                    style="background: {{ $isCurrent ? '#f6fdf8' : '#fcfcfc' }};">
                                                    <div
                                                        class="d-flex justify-content-between align-items-center flex-wrap">
                                                        <div class="d-flex align-items-center mb-2 mb-sm-0">
                                                            <div class="mr-3 text-center"
                                                                style="width: 44px; height: 44px; border-radius: 8px; background: {{ $isCurrent ? '#e6f7ec' : '#f0f4f8' }}; display: flex; align-items: center; justify-content: center; font-size: 22px; color: {{ $isCurrent ? '#198754' : '#005dab' }};">
                                                                <i class="{{ $deviceIcon }}"></i>
                                                            </div>
                                                            <div>
                                                                <div class="d-flex align-items-center flex-wrap">
                                                                    <h6 class="mb-0 font-weight-bold text-dark mr-2">
                                                                        {{ $device->name ?: $device->browser . ' on ' . $device->platform }}
                                                                    </h6>
                                                                    @if ($isCurrent)
                                                                        <span
                                                                            class="badge badge-success text-white px-2 py-1 mr-1"
                                                                            style="font-size: 11px;">
                                                                            <i class="icon-check-circle mr-1"></i>This
                                                                            Device (Current)
                                                                        </span>
                                                                    @endif
                                                                    @if ($device->is_verified)
                                                                        <span
                                                                            class="badge badge-primary text-white px-2 py-1"
                                                                            style="font-size: 11px;">
                                                                            <i
                                                                                class="icon-bx-check-shield mr-1"></i>Verified
                                                                            via Email OTP
                                                                        </span>
                                                                    @else
                                                                        @if (isset($isDeviceVerificationEnabled) && !$isDeviceVerificationEnabled)
                                                                            <span
                                                                                class="badge badge-secondary text-white px-2 py-1"
                                                                                style="font-size: 11px;">
                                                                                Standard Device
                                                                            </span>
                                                                        @else
                                                                            <span
                                                                                class="badge badge-warning text-dark px-2 py-1"
                                                                                style="font-size: 11px;">
                                                                                Pending Verification
                                                                            </span>
                                                                        @endif
                                                                    @endif
                                                                </div>
                                                                <div class="text-muted small mt-1">
                                                                    <span><strong>IP:</strong>
                                                                        {{ $device->last_ip ?: 'Unknown' }}</span>
                                                                    <span class="mx-2">•</span>
                                                                    <span><strong>Last Active:</strong>
                                                                        {{ $device->last_used_at ? $device->last_used_at->diffForHumans() : 'Recently' }}</span>
                                                                    @if ($device->trusted_at)
                                                                        <span class="mx-2">•</span>
                                                                        <span><strong>Verified:</strong>
                                                                            {{ formatDate($device->trusted_at) }}</span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div>
                                                            @if (!$isCurrent)
                                                                <form method="POST"
                                                                    action="{{ route('user.devices.remove-single', $device->id) }}"
                                                                    class="d-inline"
                                                                    onsubmit="return confirm('Remove and log out this device?');">
                                                                    @csrf
                                                                    <button type="submit"
                                                                        class="btn btn-sm btn-outline-danger"
                                                                        title="Remove & Log Out">
                                                                        <i class="icon-trash mr-1"></i>Log Out
                                                                    </button>
                                                                </form>
                                                            @else
                                                                <span class="text-success small font-weight-semibold">
                                                                    <i class="icon-circle mr-1"
                                                                        style="font-size: 8px;"></i>Active Now
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center py-4 text-muted">
                                            <i class="icon-laptop text-muted mb-2"
                                                style="font-size: 36px; display: block;"></i>
                                            No registered devices found.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </main>

    @if ($errors->has('new_password') || $errors->has('confirm_password'))
        <script>
            $(document).ready(function() {
                $("#myModal").modal("show");
            });
        </script>
    @endif

    <script>
        $(document).ready(function() {
            @if (session('success'))
                if (typeof toastr !== 'undefined') {
                    toastr.success("{{ session('success') }}");
                }
            @endif
            @if (session('error'))
                if (typeof toastr !== 'undefined') {
                    toastr.error("{{ session('error') }}");
                }
            @endif
            @if (session('status'))
                if (typeof toastr !== 'undefined') {
                    toastr.success("{{ session('status') }}");
                }
            @endif
            @if (session('warning'))
                if (typeof toastr !== 'undefined') {
                    toastr.warning("{{ session('warning') }}");
                }
            @endif
            @if (session('info'))
                if (typeof toastr !== 'undefined') {
                    toastr.info("{{ session('info') }}");
                }
            @endif

            // Single function to toggle password visibility
            function togglePasswordVisibility(passwordFieldId) {
                var passwordField = $('#' + passwordFieldId);
                var passwordFieldType = passwordField.attr('type');
                var eyeIcon = passwordField.parent().find('.input-group-text i');

                if (passwordFieldType == 'password') {
                    passwordField.attr('type', 'text');
                    eyeIcon.removeClass('icon-eye').addClass('icon-eye-slash');
                } else {
                    passwordField.attr('type', 'password');
                    eyeIcon.removeClass('icon-eye-slash').addClass('icon-eye');
                }
            }

            // Apply toggle functionality to all password fields
            $('#current_password').parent().find('.input-group-text').on('click', function() {
                togglePasswordVisibility('current_password');
            });

            $('#new_password').parent().find('.input-group-text').on('click', function() {
                togglePasswordVisibility('new_password');
            });

            $('#confirm_password').parent().find('.input-group-text').on('click', function() {
                togglePasswordVisibility('confirm_password');
            });
        });
    </script>

    <!-- The Modal -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius: 8px;">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="icon-key mr-2"></i>Change Password
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <div class="auth-wrap">
                        <form method="POST" action="{{ route('update.user.password') }}" class="block w-100">
                            <input type="hidden" name="user_id" value="{{ $customerdata['id'] }}">
                            @csrf

                            <div class="form-row">
                                <div class="col-12 form-group required mb-3">
                                    <label class="control-label font-weight-bold" for="current_password">Current
                                        Password</label>
                                    <div class="input-group">
                                        <input autocomplete="off" class="form-control security-input"
                                            value="{{ old('current_password') }}" placeholder="Enter current password"
                                            name="current_password" id="current_password" type="password" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text password-toggle" style="cursor: pointer;">
                                                <i class="icon-eye"></i>
                                            </span>
                                        </div>
                                    </div>
                                    @if ($errors->has('current_password'))
                                        <div class="invalid-feedback d-block">{{ $errors->first('current_password') }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-12 form-group mb-3">
                                    <label class="control-label font-weight-bold" for="new_password">New Password</label>
                                    <div class="input-group">
                                        <input autocomplete="off" class="form-control security-input"
                                            value="{{ old('new_password') }}" placeholder="Enter new password"
                                            name="new_password" id="new_password" type="password" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text password-toggle" style="cursor: pointer;">
                                                <i class="icon-eye"></i>
                                            </span>
                                        </div>
                                    </div>
                                    @if ($errors->has('new_password'))
                                        <div class="invalid-feedback d-block">{{ $errors->first('new_password') }}</div>
                                    @endif
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-12 form-group mb-3">
                                    <label class="control-label font-weight-bold" for="confirm_password">Confirm New
                                        Password</label>
                                    <div class="input-group">
                                        <input autocomplete="off" class="form-control security-input"
                                            value="{{ old('confirm_password') }}" placeholder="Confirm new password"
                                            name="confirm_password" id="confirm_password" type="password" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text password-toggle" style="cursor: pointer;">
                                                <i class="icon-eye"></i>
                                            </span>
                                        </div>
                                    </div>
                                    @if ($errors->has('confirm_password'))
                                        <div class="invalid-feedback d-block">{{ $errors->first('confirm_password') }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Modal footer -->
                            <div class="modal-footer border-0">
                                <button type="submit" class="btn btn-success">
                                    <i class="icon-save mr-2"></i>Update Password
                                </button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    <i class="icon-times mr-2"></i>Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<style>
    .bg-light {
        background-color: #f8f9fa !important;
    }

    .page-header {
        background: white;
        padding: 1.5rem;
        border-radius: 8px;
        box-shadow: 0 1px 6px rgba(0, 0, 0, 0.04);
        margin-bottom: 1.5rem;
    }

    .change-password-btn {
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .change-password-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
    }

    .security-item {
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }

    .security-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border-color: #e9ecef;
    }

    .tip-item {
        padding: 0.12rem 0;
        transition: all 0.2s ease;
    }

    .tip-item:hover {
        transform: translateX(4px);
    }

    .security-input {
        border-radius: 6px;
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .security-input:focus {
        border-color: var(--warning);
        box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
    }

    .password-toggle {
        border-radius: 0 6px 6px 0;
        transition: all 0.2s ease;
    }

    .password-toggle:hover {
        background-color: #f8f9fa;
    }

    .btn {
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
    }

    .modal-content {
        border: none;
    }

    .modal-header {
        border-radius: 8px 8px 0 0;
    }

    .modal-footer {
        border-radius: 0 0 8px 8px;
    }

    .invalid-feedback {
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 1rem;
        }

        .page-header .d-flex {
            flex-direction: column;
            align-items: flex-start !important;
        }

        .change-password-btn {
            margin-top: 1rem;
            width: 100%;
        }
    }
</style>
