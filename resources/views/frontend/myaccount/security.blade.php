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
                        <div class="page-header mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="h4 mb-1 text-dark font-weight-bold">
                                        <i class="fas fa-shield-alt mr-2 text-primary"></i>Security
                                    </h2>
                                    <small class="text-muted">Manage your account security settings</small>
                                </div>
                                <button type="button" class="btn btn-primary change-password-btn" data-toggle="modal" data-target="#myModal">
                                    <i class="fas fa-key mr-1"></i> Change Password
                                </button>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                            <div class="card-body">
                                <!-- Security Info Section -->
                                <div class="security-info">
                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <div class="security-item p-3 bg-light rounded">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-lock fa-2x text-success mr-3"></i>
                                                    <div>
                                                        <h6 class="font-weight-bold mb-1">Password Protection</h6>
                                                        <p class="text-muted mb-0 small">Your account is protected with a secure password</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-4">
                                            <div class="security-item p-3 bg-light rounded">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-user-shield fa-2x text-info mr-3"></i>
                                                    <div>
                                                        <h6 class="font-weight-bold mb-1">Account Security</h6>
                                                        <p class="text-muted mb-0 small">Last password change: {{ formatDate($customerdata->updated_at) }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="security-tips mt-4">
                                        <h6 class="font-weight-bold">
                                            <i class="fas fa-info-circle mr-2 text-primary"></i>Security Tips
                                        </h6>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="tip-item">
                                                    <i class="fas fa-check-circle text-success mr-2"></i>
                                                    <small class="text-muted">Use a strong password with letters, numbers, and symbols</small>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="tip-item">
                                                    <i class="fas fa-check-circle text-success mr-2"></i>
                                                    <small class="text-muted">Never share your password with anyone</small>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="tip-item">
                                                    <i class="fas fa-check-circle text-success mr-2"></i>
                                                    <small class="text-muted">Change your password regularly</small>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="tip-item">
                                                    <i class="fas fa-check-circle text-success mr-2"></i>
                                                    <small class="text-muted">Avoid using public WiFi for sensitive transactions</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @if($errors->has('new_password') || $errors->has('confirm_password'))
    <script>
        $(document).ready(function(){
            $("#myModal").modal("show");
        });
    </script>
    @endif

    <script>
        $(document).ready(function(){
            // Single function to toggle password visibility
            function togglePasswordVisibility(passwordFieldId) {
                var passwordField = $('#' + passwordFieldId);
                var passwordFieldType = passwordField.attr('type');
                var eyeIcon = passwordField.parent().find('.input-group-text i');

                if(passwordFieldType == 'password')
                {
                    passwordField.attr('type', 'text');
                    eyeIcon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    passwordField.attr('type', 'password');
                    eyeIcon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            }

            // Apply toggle functionality to all password fields
            $('#current_password').parent().find('.input-group-text').on('click', function(){
                togglePasswordVisibility('current_password');
            });

            $('#new_password').parent().find('.input-group-text').on('click', function(){
                togglePasswordVisibility('new_password');
            });

            $('#confirm_password').parent().find('.input-group-text').on('click', function(){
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
                        <i class="fas fa-key mr-2"></i>Change Password
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <div class="auth-wrap">
                        <form method="POST" action="{{ route('update.user.password') }}" class="block w-100">
                            <input type="hidden" name="user_id" value="{{$customerdata['id']}}">
                            @csrf

                            <div class="form-row">
                                <div class="col-12 form-group required mb-3">
                                    <label class="control-label font-weight-bold" for="current_password">Current Password</label>
                                    <div class="input-group">
                                        <input autocomplete="off" class="form-control security-input" value="{{old('current_password')}}" placeholder="Enter current password" name="current_password" id="current_password" type="password" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text password-toggle" style="cursor: pointer;">
                                                <i class="fas fa-eye"></i>
                                            </span>
                                        </div>
                                    </div>
                                    @if($errors->has('current_password'))
                                    <div class="invalid-feedback d-block">{{$errors->first('current_password')}}</div>
                                    @endif
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-12 form-group mb-3">
                                    <label class="control-label font-weight-bold" for="new_password">New Password</label>
                                    <div class="input-group">
                                        <input autocomplete="off" class="form-control security-input" value="{{old('new_password')}}" placeholder="Enter new password" name="new_password" id="new_password" type="password" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text password-toggle" style="cursor: pointer;">
                                                <i class="fas fa-eye"></i>
                                            </span>
                                        </div>
                                    </div>
                                    @if($errors->has('new_password'))
                                    <div class="invalid-feedback d-block">{{$errors->first('new_password')}}</div>
                                    @endif
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-12 form-group mb-3">
                                    <label class="control-label font-weight-bold" for="confirm_password">Confirm New Password</label>
                                    <div class="input-group">
                                        <input autocomplete="off" class="form-control security-input" value="{{old('confirm_password')}}" placeholder="Confirm new password" name="confirm_password" id="confirm_password" type="password" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text password-toggle" style="cursor: pointer;">
                                                <i class="fas fa-eye"></i>
                                            </span>
                                        </div>
                                    </div>
                                    @if($errors->has('confirm_password'))
                                    <div class="invalid-feedback d-block">{{$errors->first('confirm_password')}}</div>
                                    @endif
                                </div>
                            </div>

                            <!-- Modal footer -->
                            <div class="modal-footer border-0">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save mr-2"></i>Update Password
                                </button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    <i class="fas fa-times mr-2"></i>Cancel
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
    box-shadow: 0 1px 6px rgba(0,0,0,0.04);
    margin-bottom: 1.5rem;
}

.change-password-btn {
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.change-password-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
}

.security-item {
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.security-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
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
    box-shadow: 0 0 0 0.2rem rgba(255,193,7,0.25);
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
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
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
