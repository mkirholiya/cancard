@extends('auth.admin-auth-layout')

@section('title', 'Reset password')
@section('subtitle', 'Choose a new password')

@section('content')
    <form method="POST" action="{{ route('admin.password.update.reset') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email', $email) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">New password</label>
            <input id="password" class="form-control" type="password" name="password" required autocomplete="new-password">
            <small class="text-muted">Min 8 characters with uppercase, lowercase, number and special character (@$!%*#?&).</small>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password">
        </div>
        <div class="d-grid">
            <button type="submit" class="btn btn-primary">Reset password</button>
        </div>
    </form>
@endsection

