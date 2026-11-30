@extends('admin.adminmaster')

@section('admincontent')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Add New Admin</h4>
                    <div class="page-title-right">
                        <a href="{{ route('admin.admins.index') }}" class="btn btn-primary">View All</a>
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

                        <form action="{{ route('admin.admins.store') }}" method="POST" id="admin-form">
                            @csrf
                            <div class="row mb-3">
                                <label for="name" class="col-sm-2 col-form-label">Name</label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="text" name="name" id="name" value="{{ old('name') }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="email" class="col-sm-2 col-form-label">Email</label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="email" name="email" id="email" value="{{ old('email') }}">
                                    <small class="text-muted"><i class="icon-shield-check me-1"></i>New admin will be required to verify email OTP and reset their password on first sign-in.</small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="password" class="col-sm-2 col-form-label">Password</label>
                                <div class="col-sm-10">
                                    <div class="input-group">
                                        <input class="form-control" type="password" name="password" id="password">
                                        <button class="btn btn-outline-secondary toggle-password" type="button">
                                            <i class="icon-eye-slash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="password_confirmation" class="col-sm-2 col-form-label">Confirm Password</label>
                                <div class="col-sm-10">
                                    <div class="input-group">
                                <input class="form-control" type="password" name="password_confirmation" id="password_confirmation">
                                <button class="btn btn-outline-secondary toggle-password" type="button">
                                    <i class="icon-eye-slash"></i>
                                </button>
                            </div>
                                </div>
                            </div>

                            @if($isSuperAdmin)
                            <div class="row mb-3">
                                <label for="salesperson_code" class="col-sm-2 col-form-label">Salesperson Code</label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="text" name="salesperson_code" id="salesperson_code" maxlength="50" value="{{ old('salesperson_code') }}">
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
                                        @if(strtolower($role->name) === 'superadmin')
                                            @continue
                                        @endif
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                name="roles[]"
                                                value="{{ $role->id }}"
                                                id="role{{ $role->id }}"
                                                {{ !$isSuperAdmin ? 'disabled' : '' }}>
                                            <label class="form-check-label" for="role{{ $role->id }}">
                                                {{ $role->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                    @if(!$isSuperAdmin)
                                        <small class="text-muted">Only superadmins can assign roles</small>
                                    @endif
                                </div>
                            </div>
                            @endif

                            <div class="row mb-3">
                                <label for="status" class="col-sm-2 col-form-label">Status</label>
                                <div class="col-sm-10">
                                    <select class="form-select" name="status">
                                        <option value="Active">Active</option>
                                        <option value="Inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-10 offset-sm-2">
                                    <button type="submit" class="btn btn-primary">Save Admin</button>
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
            } else {
                input.attr('type', 'password');
            }
        });
    </script>
    <script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
    {!! JsValidator::formRequest('App\Http\Requests\Backend\AdminRequest', '#admin-form')->ignore(':hidden.custom-hide') !!}
@endpush

