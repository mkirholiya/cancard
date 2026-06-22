@extends('layouts.service')

@section('title', 'Profile Settings')
@section('page_title', 'My Profile Settings')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="portal-card">
            <div class="portal-card-header">
                <h3 class="portal-card-title"><i class="fas fa-user-cog mr-2 text-primary"></i> Basic Contact Information</h3>
                <a href="{{ route('service.dashboard') }}" class="btn-portal-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Dashboard
                </a>
            </div>
            
            <div class="portal-card-body">
                <form action="{{ route('service.profile.update') }}" method="POST">
                    @csrf
                    
                    <div class="form-group mb-3">
                        <label for="name">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" class="form-control" value="{{ $user->email }}" readonly disabled style="background-color: #f1f5f9; cursor: not-allowed;">
                        <small class="form-text text-muted">To change your email address, please contact service support directly.</small>
                    </div>

                    <div class="form-group mb-3">
                        <label for="phone">Phone Number <span class="text-danger">*</span></label>
                        <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="company_name">Company Name <span class="text-danger">*</span></label>
                        <input type="text" name="company_name" id="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $user->company_name) }}" required>
                        @error('company_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="service_address">Default Service Location Address <span class="text-danger">*</span></label>
                        <textarea name="service_address" id="service_address" class="form-control @error('service_address') is-invalid @enderror" rows="3" required>{{ old('service_address', $user->service_address) }}</textarea>
                        @error('service_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">This address will be pre-filled automatically when you submit new service requests.</small>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="phone_updates" id="phone_updates" value="1" {{ old('phone_updates', $user->phone_updates) ? 'checked' : '' }}>
                        <label class="form-check-label font-weight-medium text-dark" for="phone_updates">
                            Send alerts and status updates to my phone (SMS/WhatsApp)
                        </label>
                    </div>

                    <div class="text-center pt-2">
                        <button type="submit" class="btn btn-primary px-5" style="width: auto;">
                            <i class="fas fa-save mr-2"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
