@extends('admin.adminmaster')

@section('admincontent')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Roles Management</h4>
                    <div class="page-title-right">
                        @can('role-create')
                            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
                                Add
                            </a>
                        @endcan
                        @can('role-create')
                            <a href="{{ route('admin.roles.index') }}" class="btn btn-primary">
                                View All
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @if (session('message'))
                            <div class="alert alert-{{ session('alert-type') }} alert-dismissible fade show" role="alert">
                                <i class="mdi mdi-check-all me-2"></i>
                                {{ session('message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="">
                            <form action="{{ route('admin.roles.update', $role->id) }}" method="POST" id="role-form">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Role Name</label>
                                            <input type="text" name="name" id="name" class="form-control" value="{{ $role->name }}" >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="guard_name" class="form-label">Guard Name</label>
                                            <input type="text" name="guard_name" id="guard_name" class="form-control"
                                                value="admin" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Permissions</label>
                                        <table class="table table-bordered table-striped table-responsive">
                                            <thead>
                                                <tr>
                                                    <th>Permission Name</th>
                                                    <th>Index</th>
                                                    <th>Show</th>
                                                    <th>Create</th>
                                                    <th>Edit</th>
                                                    <th>Delete</th>
                                                    <th>Import</th>
                                                    <th>Export</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($permissions->groupBy(function ($permission) {
                                                    $parts = explode('.', $permission->name);
                                                    return Str::ucfirst($parts[1]);
                                                }) as $page => $group)
                                                    @php
                                                        $order = ['index','show','create','edit','delete','import','export'];

                                                        // Map permissions by action
                                                        $map = [];
                                                        foreach ($group as $p) {
                                                            $parts = explode('.', $p->name);
                                                            $map[$parts[2]] = $p;
                                                        }
                                                    @endphp

                                                    <tr>
                                                        <td class="fw-bold">
                                                            <label class="form-check-label" for="parent-{{ $page }}">
                                                                <input class="form-check-input parent-permission" type="checkbox" id="parent-{{ $page }}">
                                                                <b>{{ ucfirst($page) }}</b>
                                                            </label>
                                                        </td>

                                                        @foreach ($order as $action)
                                                            <td>
                                                                @if(isset($map[$action]))
                                                                    @php $permission = $map[$action]; @endphp
                                                                    <div class="form-check d-inline-block me-3">
                                                                        <input class="form-check-input child-permission"
                                                                            type="checkbox"
                                                                            name="permissions[]"
                                                                            value="{{ $permission->id }}"
                                                                            {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}
                                                                            data-parent="parent-{{ $page }}"
                                                                            id="permission-{{ $permission->id }}">
                                                                        <label class="form-check-label"
                                                                            for="permission-{{ $permission->id }}">
                                                                            {{ ucfirst($action) }}
                                                                        </label>
                                                                    </div>
                                                                @endif
                                                            </td>
                                                        @endforeach

                                                    </tr>
                                                @endforeach
                                                </tbody>

                                        </table>

                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Update Role</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('scripts')
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\RoleRequest', '#role-form')->ignore(':hidden.custom-hide') !!}

<script>
document.addEventListener('DOMContentLoaded', function () {
    const parents = document.querySelectorAll('.parent-permission');
    parents.forEach(parent => {
        parent.addEventListener('change', function() {
            const children = document.querySelectorAll(`.child-permission[data-parent="${parent.id}"]`);
            children.forEach(child => child.checked = parent.checked);
        });
    });
});
</script>
@endpush
