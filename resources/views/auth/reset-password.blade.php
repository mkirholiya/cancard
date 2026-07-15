@extends('layouts.frontend')
@section('title', 'Reset Password, Cancard Inc')
@section('description', 'Reset your password - Cancard Inc')
@section('content')
    <div class="ps-page--product ps-page--product1 loginpage">
        <div class="container mt-5">
            <div class="ps-page__content">
                <div class="auth-wrap col-md-5 offset-md-4 my-5 card p-4">
                    <div class="row">
                        <div class='col-md-12'>
                            <h1 style="font-size: 26px;">{{ __('Reset Password') }}</h1>
                            <p class="text-muted mb-4">{{ __('Enter your new password below') }}</p>
                        </div>
                        <div class='col-md-12'>
                            @if (session('status'))
                                <div class="alert alert-success">
                                    <p>{{ session('status') }}</p>
                                </div>
                            @endif

                            <x-jet-validation-errors class="mb-4 validation-error-block" />

                            <form method="POST" action="{{ route('password.update') }}" id="reset-password-form">
                                @csrf
                                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                                <div>
                                    <x-jet-label for="email" value="{{ __('Email Address') }}" />
                                    <x-jet-input id="email" class="block form-control mt-1 w-full" type="email" name="email"
                                        :value="old('email', $request->email)" required autofocus readonly />
                                    <small class="form-text text-muted">{{ __('This email is associated with your password reset request') }}</small>
                                </div>

                                <div class="mt-4">
                                    <x-jet-label for="password" value="{{ __('New Password') }}" />
                                    <div class="input-group">
                                        <x-jet-input id="password" class="form-control" type="password"
                                            name="password" required autocomplete="new-password" />
                                        <div class="input-group-append">
                                            <span class="input-group-text password-eye" id="toggle-password" style="cursor: pointer;">
                                                <i class="icon-eye-slash"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <small class="form-text text-muted">{{ __('Password must be at least 8 characters long') }}</small>
                                </div>

                                <div class="mt-4">
                                    <x-jet-label for="password_confirmation" value="{{ __('Confirm New Password') }}" />
                                    <div class="input-group">
                                        <x-jet-input id="password_confirmation" class="form-control" type="password"
                                            name="password_confirmation" required autocomplete="new-password" />
                                        <div class="input-group-append">
                                            <span class="input-group-text password-eye" id="toggle-confirm-password" style="cursor: pointer;">
                                                <i class="icon-eye-slash"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Password Strength Indicator -->
                                <div class="mt-3 mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <small class="text-muted">{{ __('Password Strength') }}</small>
                                        <small id="strength-text" class="text-muted">{{ __('Weak') }}</small>
                                    </div>
                                    <div class="progress" style="height: 5px;">
                                        <div id="password-strength" class="progress-bar" role="progressbar" style="width: 0%"></div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center mt-4">
                                    <div class="login-btn-block">
                                        <button class="btn btn-primary" id="reset-btn">{{ __('Reset Password') }}</button>
                                    </div>
                                    <div class="register-btn-block ml-3">
                                        <a href="{{ route('login') }}" class="registerlink btn btn-secondary w-100">{{ __('Back to Login') }}</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .progress-bar {
            transition: width 0.3s ease;
        }

        .password-eye {
            cursor: pointer;
            z-index: 10;
        }

        .password-eye:hover {
            color: #007bff;
        }
    </style>

    <script>
        $(document).ready(function() {
            // Password eye toggle
            $('.password-eye').click(function() {
                var input = $(this).closest('.input-group').find('input');
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    $(this).find('i').removeClass('icon-eye-slash').addClass('icon-eye');
                } else {
                    input.attr('type', 'password');
                    $(this).find('i').removeClass('icon-eye').addClass('icon-eye-slash');
                }
            });

            // Password strength checker
            $('#password').on('input', function() {
                const password = $(this).val();
                let strength = 0;
                let strengthText = '{{ __("Weak") }}';
                let strengthClass = 'bg-danger';

                if (password.length >= 8) strength += 25;
                if (password.match(/[a-z]+/)) strength += 25;
                if (password.match(/[A-Z]+/)) strength += 25;
                if (password.match(/[0-9]+/)) strength += 25;

                if (strength <= 25) {
                    strengthText = '{{ __("Weak") }}';
                    strengthClass = 'bg-danger';
                } else if (strength <= 50) {
                    strengthText = '{{ __("Fair") }}';
                    strengthClass = 'bg-warning';
                } else if (strength <= 75) {
                    strengthText = '{{ __("Good") }}';
                    strengthClass = 'bg-info';
                } else {
                    strengthText = '{{ __("Strong") }}';
                    strengthClass = 'bg-success';
                }

                $('#password-strength')
                    .css('width', strength + '%')
                    .removeClass('bg-danger bg-warning bg-info bg-success')
                    .addClass(strengthClass);

                $('#strength-text').text(strengthText);
            });

            // Form submission loading state
            $('#reset-password-form').on('submit', function() {
                $('#reset-btn').html('<i class="icon-spinner fa-spin"></i> {{ __("Resetting...") }}')
                    .prop('disabled', true);
            });
        });
    </script>
@endsection
