@extends('admin.adminmaster')

@section('admincontent')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Admin User</h4>
                    <div class="page-title-right">
                        @can('admin.admins.create')
                            <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">Add</a>
                        @endcan
                        @can('admin.admins.index')
                            <a href="{{ route('admin.admins.index') }}" class="btn btn-primary">List All</a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.admins.update', $admin->id) }}" method="POST" id="admin-form">
                            @csrf
                            @method('PUT')

                            <div class="row mb-3">
                                <label for="name" class="col-sm-2 col-form-label">Name</label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="text" name="name" id="name" value="{{ old('name', $admin->name) }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="email" class="col-sm-2 col-form-label">Email</label>
                                <div class="col-sm-10">
                                    @if($isSuperAdmin)
                                        <input class="form-control" type="email" name="email" id="email" value="{{ old('email', $admin->email) }}">
                                        <small class="text-muted"><i class="icon-info-circle me-1"></i>Changing email will invalidate active sessions and require email OTP verification on next sign-in.</small>
                                    @else
                                        <input class="form-control" type="email" name="email" id="email" value="{{ old('email', $admin->email) }}" readonly>
                                        <small class="text-muted"><i class="icon-lock me-1"></i>Only Super Admin can change email address.</small>
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="password" class="col-sm-2 col-form-label">Password</label>
                                <div class="col-sm-10">
                                    <div class="input-group">
                                        <input class="form-control" type="password" name="password" id="password">
                                        <span class="input-group-text toggle-password" style="cursor: pointer;">
                                            <i class="icon-eye-slash"></i>
                                        </span>
                                    </div>
                                    <small class="text-muted">Leave blank to keep current password</small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="password_confirmation" class="col-sm-2 col-form-label">Confirm Password</label>
                                <div class="col-sm-10">
                                    <div class="input-group">
                                        <input class="form-control" type="password" name="password_confirmation" id="password_confirmation">
                                        <span class="input-group-text toggle-password" style="cursor: pointer;">
                                            <i class="icon-eye-slash"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @if($isSuperAdmin)
                            <div class="row mb-3">
                                <label for="salesperson_code" class="col-sm-2 col-form-label">Salesperson Code</label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="text" name="salesperson_code" id="salesperson_code" maxlength="50" value="{{ old('salesperson_code', $admin->salesperson_code) }}">
                                    <small class="text-muted">Optional Spire salesperson code. If set, this admin only sees customers with this code (in addition to their permissions).</small>
                                    @error('salesperson_code')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            @endif

                            @if($isSuperAdmin)
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Roles</label>
                                <div class="col-sm-10">
                                    @foreach($roles as $role)
                                        @if(strtolower($role->name) === 'superadmin' && !$admin->hasRole('superadmin'))
                                            @continue
                                        @endif
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                name="roles[]"
                                                value="{{ $role->id }}"
                                                id="role{{ $role->id }}"
                                                {{ in_array($role->id, $admin->roles->pluck('id')->toArray()) ? 'checked' : '' }}
                                                {{ (!$isSuperAdmin || strtolower($role->name) === 'superadmin') ? 'disabled' : '' }}>
                                            <label class="form-check-label" for="role{{ $role->id }}">
                                                {{ $role->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                    @if(!$isSuperAdmin)
                                        <small class="text-muted">Only superadmins can modify roles</small>
                                    @endif
                                </div>
                            </div>
                            @endif
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Status</label>
                                <div class="col-sm-10">
                                    <select class="form-select" name="status">
                                        <option value="Active" {{ $admin->status == 'Active' ? 'selected' : '' }}>Active</option>
                                        <option value="Inactive" {{ $admin->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-10 offset-sm-2">
                                    <button type="submit" class="btn btn-primary">Update Admin</button>
                                    <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary">Cancel</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).on('click', '.toggle-password', function() {
            var input = $(this).closest('.input-group').find('input');
            if (input.attr('type') == 'password') {
                input.attr('type', 'text');
                $(this).find('i').removeClass('icon-eye-slash');
                $(this).find('i').addClass('icon-eye');
            } else {
                input.attr('type', 'password');
                $(this).find('i').removeClass('icon-eye');
                $(this).find('i').addClass('icon-eye-slash');
            }
        });
    </script>
    <script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
    {!! JsValidator::formRequest('App\Http\Requests\Backend\AdminUpdateRequest', '#admin-form')->ignore(':hidden.custom-hide') !!}
@endpush
