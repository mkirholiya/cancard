@extends('admin.adminmaster')

@push('styles')
    <style>
        .rp-footer { position: sticky; bottom: 0; z-index: 5; margin: 1rem -1.25rem -1.25rem; padding: .6rem 1.25rem; background: rgba(255,255,255,.96); border-top: 1px solid #e3e9f1; border-radius: 0 0 .375rem .375rem; box-shadow: 0 -4px 10px rgba(16,42,67,.05); }
            .rp-input { height:34px; border:1px solid #d3dce8; border-radius:10px; padding:0 .75rem; transition:border-color .15s, box-shadow .15s; }
        .rp-input:focus { border-color:#005dab; box-shadow:0 0 0 .2rem rgba(0,93,171,.14); }
        .rp-input::placeholder { color:#9aa8b8; }
        .rp-submit { height:34px; padding:0 1.1rem; border-radius:10px; background:#005dab; color:#fff; font-weight:600; border:0; box-shadow:0 2px 6px rgba(0,93,171,.3); display:inline-flex; align-items:center; }
        .rp-submit:hover { background:#004a8a; color:#fff; }
        .rp-cancel { height:34px; padding:0 1rem; border-radius:10px; background:#fff; color:#4a5d70; font-weight:600; border:1px solid #d3dce8; display:inline-flex; align-items:center; }
        .rp-cancel:hover { background:#f1f5fa; color:#1e3347; }
    </style>
@endpush

@section('admincontent')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Role</h4>
                    <div class="page-title-right">
                        @can('admin.roles.index')
                            <a href="{{ route('admin.roles.index') }}" class="btn rp-cancel">
                                <i class="icon-arrow-left me-1"></i>Back to Roles
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>

        @if (strtolower($role->name) === 'superadmin')
            <div class="card">
                <div class="card-body p-4">
                    <div class="d-flex gap-3 align-items-start">
                        <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width:3rem;height:3rem;">
                            <i class="icon-shield-alt"></i>
                        </div>
                        <div>
                            <h5 class="fw-semibold mb-2">Superadmin is protected</h5>
                            <p class="text-muted mb-0">This role always has every permission and cannot be edited here. To
                                change other roles, return to the list.</p>
                            @can('admin.roles.index')
                                <a href="{{ route('admin.roles.index') }}" class="btn rp-submit mt-3">Go to Roles</a>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        @else
            @if (session('message'))
                <div class="alert alert-{{ session('alert-type', 'info') }} alert-dismissible fade show" role="alert">
                    {{ session('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('admin.roles.update', $role) }}" method="POST" id="role-form">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="guard_name" id="guard_name" value="admin">

                                <div class="row mb-1 align-items-center">
                                    <label for="name" class="col-sm-2 col-form-label fw-semibold">
                                        Role Name <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-sm-6 col-md-5">
                                        <input type="text"
                                               name="name"
                                               id="name"
                                               class="form-control rp-input @error('name') is-invalid @enderror"
                                               value="{{ old('name', $role->name) }}"
                                               required
                                               autocomplete="off">
                                        @error('name')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <hr class="my-2">

                                @include('backend.role.partials.permission-picker', [
                                    'permissionGroups' => $permissionGroups,
                                    'totalPermissions' => $totalPermissions,
                                    'selectedPermissionIds' => $selectedPermissionIds,
                                ])

                                <div class="rp-footer d-flex align-items-center gap-2">
                                    <button type="submit" class="btn rp-submit">
                                        <i class="icon-save me-1"></i>Update Role
                                    </button>
                                    @can('admin.roles.index')
                                        <a href="{{ route('admin.roles.index') }}" class="btn rp-cancel">Cancel</a>
                                    @endcan
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
    {!! JsValidator::formRequest('App\Http\Requests\Backend\RoleRequest', '#role-form')->ignore(':hidden') !!}
@endpush