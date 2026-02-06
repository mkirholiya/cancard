@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Permission Management</h4>
            </div>
        </div>
    </div>

    @if(session('message'))
        <div class="alert alert-{{ session('alert-type') }} alert-dismissible fade show" role="alert">
            <i class="mdi mdi-check-all me-2"></i>
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body table-responsive">
                    <table id="datatable" class="table table-bordered dt-responsive nowrap w-100">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Permission Name</th>
                                <th>Guard</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($permissions as $key => $permission)
                            @php
                                $count = $permission->permissions->count();
                            @endphp

                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ ucfirst($permission->name) }}</td>
                                <td>{{ $permission->guard_name }}</td>

                                <!-- Actions -->
                                <td>
                                    <div class="d-flex gap-1">

                                        @can('admin.permissions.edit')
                                        <button type="button" data-id="{{ $permission->id }}" data-name="{{ $permission->name }}" class="btn btn-sm btn-primary permission-edit" title="Edit Role"><i class="fas fa-edit"></i></button>
                                        @endcan

                                        @can('admin.permissions.delete')
                                        <button type="button" class="btn btn-sm btn-danger delete-role" data-id="{{ $permission->id }}" title="Delete Role"><i class="fas fa-trash-alt"></i></button>
                                        @endcan

                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @can('admin.permissions.create')
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.permissions.store') }}" method="POST" id="add-permission-form">
                        @csrf
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="name" class="form-label">Permission Name</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="e.g. admin.user.create">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="guard_name" class="form-label">Guard Name</label>
                                <input type="text" name="guard_name" id="guard_name" class="form-control" value="admin" readonly>
                            </div>
                        </div>
                        <button class="btn btn-primary">Create Permission</button>
                    </form>
                </div>
            </div>
        </div>
        @endcan
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Permission</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST" id="edit-permission-form">
                <div class="modal-body">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="name" class="form-label">Permission Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="e.g. admin.user.create">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="guard_name" class="form-label">Guard Name</label>
                            <input type="text" name="guard_name" id="guard_name" class="form-control" value="admin" readonly>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Update Permission</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('.delete-role').click(function (e) {
            e.preventDefault();
            var permissionId = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {

                    $.ajax({
                        url: '/admin/permissions/' + permissionId,
                        type: 'POST',
                        data: {
                            _method: 'DELETE',
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            Swal.fire(
                                'Deleted!',
                                'Permission has been deleted.',
                                'success'
                            );
                            location.reload();
                        },
                        error: function (xhr, status, error) {
                            Swal.fire(
                                'Error!',
                                xhr.responseJSON.message,
                                'error'
                            );
                        }
                    });
                }
            });
        });

        $(document).on('click', '.permission-edit', function () {
            var permissionId = $(this).data('id');
            var permissionName = $(this).data('name');

            $('#editModal').modal('show');
            $('#edit-permission-form').attr('action', '/admin/permissions/' + permissionId);
            $('#edit-permission-form input[name="name"]').val(permissionName);
        })
    });


</script>

<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\PermissionRequest', '#edit-permission-form')->ignore(':hidden.custom-hide') !!}
{!! JsValidator::formRequest('App\Http\Requests\Backend\PermissionRequest', '#add-permission-form')->ignore(':hidden.custom-hide') !!}
@endpush
