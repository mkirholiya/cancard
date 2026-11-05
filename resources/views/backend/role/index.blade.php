@extends('admin.adminmaster')

@push('styles')
    <link rel="stylesheet" href="{{ mix('css/admin-rbac-pages.css') }}">
@endpush

@section('admincontent')
    <div class="container-fluid admin-rbac-page">

        <div class="row mb-4">
            <div class="col-12 d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                <div>
                    <h1 class="rbac-page-title">Roles</h1>
                    <p class="rbac-page-lead">Roles bundle permissions. Assign a role to each admin user so they only see
                        what they need.</p>
                </div>
                <div>
                    @can('admin.roles.create')
                        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
                            + Add
                        </a>
                    @endcan
                </div>
            </div>
        </div>

        @if (session('message'))
            <div class="alert alert-{{ session('alert-type', 'info') }} alert-dismissible fade show shadow-sm"
                role="alert">
                {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card rbac-card">
            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <span><i class="icon-users-cog me-2 text-primary"></i>All roles</span>
                <span class="text-muted small fw-normal">{{ $roles->count() }} total</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="roles-datatable" class="table rbac-table table-hover align-middle mb-0 w-100">
                        <thead class="table-light">
                            <tr>
                                <th style="width:3rem">#</th>
                                <th>Role</th>
                                <th style="width:7rem">Guard</th>
                                <th>Permission scope</th>
                                <th style="width:8rem" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $key => $role)
                                @php
                                    $count = (int) $role->permissions_count;
                                @endphp
                                <tr class="{{ $role->name === 'superadmin' ? 'table-light' : '' }}">
                                    <td class="text-muted">{{ $key + 1 }}</td>
                                    <td>
                                        <span class="fw-semibold text-dark">{{ $role->name }}</span>
                                        @if ($role->name === 'superadmin')
                                            <span class="badge rounded-pill bg-dark ms-2">Full access</span>
                                        @endif
                                    </td>
                                    <td><code>{{ $role->guard_name }}</code></td>
                                    <td>
                                        @if ($role->name === 'superadmin')
                                            <span class="text-muted">All permissions</span>
                                        @elseif($count === 0)
                                            <span class="text-warning"><i class="icon-exclamation-circle me-1"></i>No
                                                permissions</span>
                                        @else
                                            <span class="badge bg-primary rounded-pill">{{ $count }}</span>
                                            <span
                                                class="text-muted small ms-1">permission{{ $count !== 1 ? 's' : '' }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($role->name !== 'superadmin')
                                            <div class="btn-group btn-group-sm">
                                                @can('admin.roles.edit')
                                                    <a href="{{ route('admin.roles.edit', $role) }}"
                                                        class="btn btn-outline-primary" title="Edit">
                                                        <i class="icon-edit"></i>
                                                    </a>
                                                @endcan
                                                @can('admin.roles.delete')
                                                    <button type="button" class="btn btn-outline-danger delete-role"
                                                        data-id="{{ $role->id }}" title="Delete">
                                                        <i class="icon-trash-alt"></i>
                                                    </button>
                                                @endcan
                                            </div>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            $('.delete-role').on('click', function(e) {
                e.preventDefault();
                var roleId = $(this).data('id');
                Swal.fire({
                    title: 'Delete this role?',
                    text: 'Admins using this role will need to be reassigned.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (!result.isConfirmed) {
                        return;
                    }
                    $.ajax({
                        url: '{{ url('admin/roles') }}/' + roleId,
                        type: 'POST',
                        data: {
                            _method: 'DELETE',
                            _token: '{{ csrf_token() }}'
                        },
                        success: function() {
                            Toastr.success('Role deleted.');
                            location.reload();
                        },
                        error: function(xhr) {
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) ?
                                xhr.responseJSON.message :
                                (xhr.responseText || 'Could not delete role.');
                            Toastr.error(msg);
                        }
                    });
                });
            });
        });
    </script>
@endpush
