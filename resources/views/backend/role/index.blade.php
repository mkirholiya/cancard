@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Roles Management</h4>
                <div>
                    @can('admin.roles.create')
                    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
                        Add
                    </a>
                    @endcan
                </div>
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

    <div class="card">
        <div class="card-body table-responsive">
            <table id="roles-datatable" class="table table-bordered dt-responsive nowrap w-100">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Role Name</th>
                        <th>Guard</th>
                        <th>Permissions</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($roles as $key => $role)
                    @php
                        $count = $role->permissions->count();
                    @endphp
                    @if( $role->name != 'superadmin')
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $role->name }}</td>
                        <td>{{ $role->guard_name }}</td>

                        <!-- Optimized Permission Display -->
                        <td>
                            @if($count === 0)
                                <span class="text-muted">No permissions</span>
                            @else
                                @foreach($role->permissions->take(3) as $permission)
                                    <span class="badge bg-primary mb-1">{{ str_replace('admin.', '', $permission->name)  }}</span>
                                @endforeach

                                @if($count > 3)
                                    <span class="badge bg-info">+{{ $count - 3 }} more</span>
                                @endif
                            @endif
                        </td>

                        <!-- Actions -->
                        <td>
                            <div class="d-flex gap-1">

                                @can('admin.roles.edit')
                                <a href="{{ route('admin.roles.edit', $role->id) }}"
                                   class="btn btn-sm btn-primary"
                                   title="Edit Role">
                                   <i class="fas fa-edit"></i>
                                </a>
                                @endcan

                                @can('admin.roles.delete')
                                <button type="button"
                                        class="btn btn-sm btn-danger delete-role"
                                        data-id="{{ $role->id }}"
                                        title="Delete Role">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                                @endcan

                            </div>
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('.delete-role').click(function (e) {
            e.preventDefault();
            var roleId = $(this).data('id');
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
                        url: '/admin/roles/' + roleId,
                        type: 'POST',
                        data: {
                            _method: 'DELETE',
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            Swal.fire(
                                'Deleted!',
                                'Role has been deleted.',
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
    });
</script>

@endpush
