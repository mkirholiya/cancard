@extends('layouts.frontend')
@section('title', 'Sign in — Cancard Inc')
@section('description', 'New Customer registration Cancard Inc')
@section('content')
        <div class="ps-page--product ps-page--product1 loginpage">
            <div class="container mt-5">
                <div class="ps-page__content">
                    <div class="auth-wrap col-md-5 offset-md-4 my-5 card p-4">
                        <div class="row">
                            <div class='col-md-12'>
                                <h1 class="mb-0" style="font-size: 26px;">Sign in</h1>
                                @if (Route::has('register'))
                                    <p class="text-muted small mb-3">
                                        Don't have an account? <a href="{{ route('register') }}" class="font-weight-semibold">Please register</a>.
                                    </p>
                                @endif
                            </div>
                            <div class='col-md-12'>
                                @if (session()->has('notification'))
                                    <div class="notification">
                                        {!! session('notification') !!}
                                    </div>
                                @endif
                                @if (Session::has('success'))
                                    <div class="alert alert-success">
                                        <p>{{ Session::get('success') }}</p>
                                    </div>
                                @endif
                                @if (session('status'))
                                    <div class="mb-4 font-medium text-sm text-green-600">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                <form id="customer-login-form" method="POST" action="{{ route('customlogin') }}" novalidate>
                                    @csrf
                                    <div>
                                        <x-jet-label for="email" value="{{ __('Email / Customer ID') }}" />
                                        <x-jet-input id="email" class="block form-control mt-1 w-full" type="text" name="email" :value="old('email')" required autofocus />
                                    </div>

                                    <div class="mt-4 position-relative">
                                        <x-jet-label for="password" value="{{ __('Password') }}" />
                                        <x-jet-input id="password" class="block form-control mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
                                        <span class="position-absolute bottom-0 right-0 p-2 translate-middle-y mr-2 password-eye mb-0" style="right:0">
                                            <i class="icon-eye-slash"></i>
                                        </span>
                                    </div>

                                    <div class="d-flex align-item-center justify-content-between mt-4">
                                        <div class="remember-block">
                                            <label for="remember_me" class="d-flex align-items-center w-100">
                                                <x-jet-checkbox id="remember_me" name="remember" class="input-checkbox" />
                                                <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                                            </label>
                                        </div>
                                        <div class="forgot-psw-block">
                                            @if (Route::has('password.request'))
                                                <a class="link-text" href="{{ route('password.request') }}">
                                                    {{ __('Forgot your password?') }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <button type="submit" class="btn btn-primary btn-block rounded-pill w-100">{{ __('Sign in') }}</button>
                                    </div>
                                    @if (Route::has('register'))
                                        <p class="text-center small text-muted border-top pt-3 mt-4 mb-0">
                                            Not registered yet?
                                            <a href="{{ route('register') }}" class="font-weight-semibold">Go to registration</a>
                                        </p>
                                    @endif
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection

@push('scripts')
<script>
const CustomerLogin = {
    init() {
        this.bindPasswordEye();
        this.bindForm();
    },

    bindPasswordEye() {
        $(document).on('click', '.password-eye', function () {
            const input = $(this).siblings('input');
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                $(this).find('i').removeClass('icon-eye-slash').addClass('icon-eye');
            } else {
                input.attr('type', 'password');
                $(this).find('i').removeClass('icon-eye').addClass('icon-eye-slash');
            }
        });
    },

    bindForm() {
        $('#customer-login-form').on('submit', function (e) {
            e.preventDefault();
            const $form = $(this);
            const $btn = $form.find('button[type="submit"]');
            $btn.prop('disabled', true);

            const ordersUrl = @json(route('orders'));

            $.ajax({
                url: $form.attr('action'),
                method: 'POST',
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    Accept: 'application/json',
                },
                data: $form.serialize(),
            })
                .done(function (response) {
                    if (response.success) {
                        toastr.success(response.message || 'You have signed in successfully.');
                        setTimeout(() => {
                            window.location.href = response.redirect_url || ordersUrl;
                        }, 1000);
                    } else {
                        toastr.error(response.message || 'Sign in failed.');
                        $btn.prop('disabled', false);
                    }
                })
                .fail(function (xhr) {
                    let msg = 'Something went wrong. Please try again.';
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        } else if (xhr.responseJSON.errors) {
                            const errs = xhr.responseJSON.errors;
                            const key = Object.keys(errs)[0];
                            if (key && errs[key] && errs[key][0]) {
                                msg = errs[key][0];
                            }
                        }
                    }
                    toastr.error(msg);
                    $btn.prop('disabled', false);
                });
        });
    },
};

$(() => CustomerLogin.init());
</script>
@endpush
