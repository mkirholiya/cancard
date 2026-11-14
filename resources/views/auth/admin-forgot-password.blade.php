@extends('auth.admin-auth-layout')

@section('title', 'Forgot password')
@section('subtitle', 'Enter your staff email to receive a reset link')

@section('content')
    <form method="POST" action="{{ route('admin.password.email') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}"
                   required autofocus placeholder="you@company.com">
        </div>
        <div class="d-grid">
            <button type="submit" class="btn btn-primary">Send reset link</button>
        </div>
    </form>
@endsection
