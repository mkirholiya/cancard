@extends('admin.adminmaster')

@push('styles')
    <link rel="stylesheet" href="{{ mix('css/admin-rbac-pages.css') }}">
@endpush

@section('admincontent')
<div class="container-fluid admin-rbac-page">

    <div class="row mb-4">
        <div class="col-12">
            <p class="rbac-page-kicker mb-0">Access control</p>
            <h1 class="rbac-page-title">Permissions</h1>
            <p class="rbac-page-lead">Permissions are the building blocks of roles. Each key maps to a specific action in the admin panel (e.g. <code>admin.orders.edit</code>).</p>
        </div>
    </div>

    @if(session('message'))
        <div class="alert alert-{{ session('alert-type', 'info') }} alert-dismissible fade show shadow-sm" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8 order-2 order-lg-1">
            <div class="card rbac-card">
                <div class="card-header py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <span><i class="fas fa-key me-2 text-primary"></i>Directory</span>
                    <span class="text-muted small fw-normal">{{ $permissions->count() }} permission keys</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="datatable" class="table rbac-table table-hover align-middle mb-0 w-100">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:3rem">#</th>
                                    <th>Permission</th>
                                    <th style="width:6rem">Guard</th>
                                    <th style="width:8rem">Roles</th>
                                    <th style="width:7rem" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($permissions as $key => $permission)
                                <tr>
                                    <td class="text-muted">{{ $key + 1 }}</td>
                                    <td>
                                        <code class="d-inline-block">{{ $permission->name }}</code>
                                    </td>
                                    <td><code>{{ $permission->guard_name }}</code></td>
                                    <td>
                                        @if((int) $permission->roles_count === 0)
                                            <span class="badge bg-light text-muted border">0</span>
                                        @else
                                            <span class="badge bg-secondary rounded-pill">{{ $permission->roles_count }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            @can('admin.permissions.edit')
                                            <button type="button"
                                                    data-id="{{ $permission->id }}"
                                                    data-name="{{ $permission->name }}"
                                                    class="btn btn-outline-primary permission-edit"
                                                    title="Rename">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @endcan
                                            @can('admin.permissions.delete')
                                            <button type="button"
                                                    class="btn btn-outline-danger delete-permission"
                                                    data-id="{{ $permission->id }}"
                                                    title="Delete">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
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
        </div>

        @can('admin.permissions.create')
        <div class="col-lg-4 order-1 order-lg-2">
            <div class="card rbac-card border-primary border-opacity-25">
                <div class="card-header py-3 bg-white">
                    <i class="fas fa-plus-circle me-2 text-primary"></i>Add permission
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small mb-3">Use dot notation: <strong>admin.area.action</strong>. Hyphens are allowed in the middle segments (e.g. <code>admin.order-statuses.edit</code>).</p>
                    <form action="{{ route('admin.permissions.store') }}" method="POST" id="add-permission-form">
                        @csrf
                        <div class="mb-3">
                            <label for="add_permission_name" class="form-label">Permission key</label>
                            <input type="text" name="name" id="add_permission_name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="admin.example.create" autocomplete="off">
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="add_permission_guard_name" class="form-label">Guard</label>
                            <input type="text" name="guard_name" id="add_permission_guard_name" class="form-control bg-light" value="admin" readonly>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-check me-2"></i>Create permission
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endcan
    </div>
</div>

<div class="modal fade" id="editPermissionModal" tabindex="-1" aria-labelledby="editPermissionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rbac-card border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <div>
                    <p class="rbac-page-kicker mb-0 small">Permissions</p>
                    <h2 class="modal-title h5 fw-semibold" id="editPermissionModalLabel">Rename permission</h2>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST" id="edit-permission-form">
                @csrf
                @method('PUT')
                <div class="modal-body pt-2">
                    <div class="mb-3">
                        <label for="edit_permission_name" class="form-label">Permission key</label>
                        <input type="text" name="name" id="edit_permission_name" class="form-control" placeholder="admin.example.edit" autocomplete="off">
                    </div>
                    <div class="mb-0">
                        <label for="edit_permission_guard_name" class="form-label">Guard</label>
                        <input type="text" name="guard_name" id="edit_permission_guard_name" class="form-control bg-light" value="admin" readonly>
                    </div>
                    <p class="form-text mt-3 mb-0">Renaming updates this key everywhere it is stored. Roles keep the same IDs.</p>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Save changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('.delete-permission').on('click', function (e) {
            e.preventDefault();
            var permissionId = $(this).data('id');
            Swal.fire({
                title: 'Delete permission?',
                text: 'Remove this key only if no role should use it.',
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
                    url: '{{ url('admin/permissions') }}/' + permissionId,
                    type: 'POST',
                    data: {
                        _method: 'DELETE',
                        _token: '{{ csrf_token() }}'
                    },
                    success: function () {
                        Toastr.success('Permission deleted.');
                        location.reload();
                    },
                    error: function (xhr) {
                        var msg = 'Could not delete permission.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        } else if (xhr.responseText) {
                            msg = xhr.responseText;
                        }
                        Toastr.error(msg);
                    }
                });
            });
        });

        $(document).on('click', '.permission-edit', function () {
            var permissionId = $(this).data('id');
            var permissionName = $(this).data('name');
            $('#edit-permission-form').attr('action', '{{ url('admin/permissions') }}/' + permissionId);
            $('#edit_permission_name').val(permissionName);
            var modal = new bootstrap.Modal(document.getElementById('editPermissionModal'));
            modal.show();
        });
    });
</script>

<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\PermissionRequest', '#edit-permission-form')->ignore(':hidden') !!}
{!! JsValidator::formRequest('App\Http\Requests\Backend\PermissionRequest', '#add-permission-form')->ignore(':hidden') !!}
@endpush
