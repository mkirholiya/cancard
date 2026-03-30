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
                    <h1 class="rbac-page-title">Edit role</h1>
                    <p class="rbac-page-lead">Update the display name and fine-tune which areas this role can access.</p>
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

        @if (strtolower($role->name) === 'superadmin')
            <div class="card rbac-card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex gap-3 align-items-start">
                        <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width:3rem;height:3rem;">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <h2 class="h5 fw-semibold mb-2">Superadmin is protected</h2>
                            <p class="text-muted mb-0">This role always has every permission and cannot be edited here. To change other roles, return to the list.</p>
                            @can('admin.roles.index')
                                <a href="{{ route('admin.roles.index') }}" class="btn btn-primary mt-3">Go to roles</a>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        @else
            <form action="{{ route('admin.roles.update', $role) }}" method="POST" id="role-form">
                @csrf
                @method('PUT')

                <div class="card rbac-card mb-4">
                    <div class="card-header py-3">
                        <i class="fas fa-id-badge me-2 text-primary"></i>Role details
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Role name</label>
                                <input type="text" name="name" id="name" class="form-control form-control-lg @error('name') is-invalid @enderror"
                                       value="{{ old('name', $role->name) }}" required autocomplete="off">
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="guard_name" class="form-label">Authentication guard</label>
                                <input type="text" name="guard_name" id="guard_name" class="form-control form-control-lg bg-light" value="admin" readonly>
                                <p class="form-text mb-0">Fixed to <code>admin</code> for the control panel.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-2">
                    <p class="rbac-page-kicker mb-1">Permissions</p>
                    <h2 class="h5 fw-semibold mb-1">Assigned capabilities</h2>
                    <p class="text-muted small mb-0">Changes apply immediately after you save.</p>
                </div>

                @include('backend.role.partials.permission-picker', [
                    'permissionGroups' => $permissionGroups,
                    'totalPermissions' => $totalPermissions,
                    'selectedPermissionIds' => $selectedPermissionIds,
                ])

                <div class="rbac-sticky-actions d-flex flex-wrap gap-2 justify-content-between align-items-center">
                    <span class="text-muted small">Saving replaces the previous permission set for this role.</span>
                    <button type="submit" class="btn btn-primary btn-lg px-4">
                        <i class="fas fa-save me-2"></i>Update role
                    </button>
                </div>
            </form>
        @endif
    </div>
@endsection

@push('scripts')
    @if (strtolower($role->name) !== 'superadmin')
        <script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
        {!! JsValidator::formRequest('App\Http\Requests\Backend\RoleRequest', '#role-form')->ignore(':hidden') !!}
    @endif
@endpush
