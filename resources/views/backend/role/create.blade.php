@extends('admin.adminmaster')

@push('styles')
    <link rel="stylesheet" href="{{ mix('css/admin-rbac-pages.css') }}">
@endpush

@section('admincontent')
    <div class="container-fluid admin-rbac-page">
        <div class="row mb-4">
            <div class="col-12 d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                <div>
                    <p class="rbac-page-kicker mb-0">Access control</p>
                    <h1 class="rbac-page-title">Create role</h1>
                    <p class="rbac-page-lead">Define a role name, then grant permissions by module. Use the filter to find areas quickly; expand a module to see individual actions.</p>
                </div>
                @can('admin.roles.index')
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary align-self-start">
                        <i class="fas fa-arrow-left me-2"></i>Back to roles
                    </a>
                @endcan
            </div>
        </div>

        @if (session('message'))
            <div class="alert alert-{{ session('alert-type', 'info') }} alert-dismissible fade show shadow-sm" role="alert">
                {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('admin.roles.store') }}" method="POST" id="role-form">
            @csrf

            <div class="card rbac-card mb-4">
                <div class="card-header py-3">
                    <i class="fas fa-id-badge me-2 text-primary"></i>Role details
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Role name</label>
                            <input type="text" name="name" id="name" class="form-control form-control-lg @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" required autocomplete="off" placeholder="e.g. sales, support">
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <p class="form-text mb-0">Letters and spaces only. Shown to admins when assigning users.</p>
                        </div>
                        <div class="col-md-6">
                            <label for="guard_name" class="form-label">Authentication guard</label>
                            <input type="text" name="guard_name" id="guard_name" class="form-control form-control-lg bg-light" value="admin" readonly>
                            <p class="form-text mb-0">Admin panel uses the <code>admin</code> guard; this should not be changed.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-2">
                <p class="rbac-page-kicker mb-1">Permissions</p>
                <h2 class="h5 fw-semibold mb-1">Assign capabilities</h2>
                <p class="text-muted small mb-0">Each module groups related actions. At least one permission is required.</p>
            </div>

            @include('backend.role.partials.permission-picker', [
                'permissionGroups' => $permissionGroups,
                'totalPermissions' => $totalPermissions,
            ])

            <div class="rbac-sticky-actions d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <span class="text-muted small">Review your selection above before saving.</span>
                <button type="submit" class="btn btn-primary btn-lg px-4">
                    <i class="fas fa-save me-2"></i>Create role
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
    {!! JsValidator::formRequest('App\Http\Requests\Backend\RoleRequest', '#role-form')->ignore(':hidden') !!}
@endpush
