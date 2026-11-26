@extends('admin.adminmaster')

@section('title', 'Order status')

@section('admincontent')
<div class="container-fluid">

    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-0 font-size-18">Order status</h4>
        @can('admin.order-statuses.create')
            <a href="javascript:void(0)"
               class="btn btn-primary"
               data-bs-toggle="modal"
               data-bs-target="#orderStatusModal"
               id="order-status-add-btn">
                Add New
            </a>
        @endcan
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered dt-responsive nowrap w-100" id="order-statuses-datatable">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 44px;" title="Reorder">
                            @can('admin.order-statuses.edit')
                                <i class="icon-mdi-drag-vertical text-muted font-size-18"></i>
                            @endcan
                        </th>
                        <th>Label</th>
                        <th>Icon</th>
                        <th>Badge color</th>
                        <th>Active</th>
                        <th data-priority="1">Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

</div>

<div class="modal fade" id="orderStatusModal" tabindex="-1" aria-labelledby="orderStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="orderStatusModalLabel">Add order status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="order-status-form" method="POST" action="{{ route('admin.order-statuses.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="order-status-label" class="form-label">Label</label>
                        <input type="text" class="form-control" id="order-status-label" name="label" required>
                        <small class="text-muted d-block mt-1" id="order-status-code-hint">The storage code is generated automatically from this label.</small>
                    </div>
                    <div class="mb-3">
                        <label for="order-status-badge-color" class="form-label">Order list badge color</label>
                        <select class="form-select" id="order-status-badge-color" name="badge_color" required>
                            @foreach ([
                                'warning' => 'Warning',
                                'info' => 'Info',
                                'success' => 'Success',
                                'danger' => 'Danger',
                                'secondary' => 'Secondary',
                                'primary' => 'Primary',
                                'dark' => 'Dark',
                            ] as $value => $text)
                                <option value="{{ $value }}" @if ($value === 'secondary') selected @endif>{{ $text }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted d-block mt-1">Used on customer orders list and elsewhere.</small>
                    </div>
                    <div class="mb-3">
                        <label for="order-status-icon" class="form-label">Icon</label>
                        <input type="text" class="form-control" id="order-status-icon" name="icon" value="bx-circle"
                               placeholder="icon-bx-time-five or icon-clock" autocomplete="off" required>
                        <small class="text-muted d-block mt-1">CSS class string (max 255). Shown on order detail header.</small>
                    </div>
                    <div class="mb-3">
                        <label for="order-status-sort" class="form-label">Sort order</label>
                        <input type="number" class="form-control" id="order-status-sort" name="sort_order" min="0"
                               placeholder="Leave empty to assign automatically">
                    </div>
                    <div class="mb-0">
                        <input type="hidden" name="is_active" value="0">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="order-status-active" checked>
                            <label class="form-check-label" for="order-status-active">Active</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .order-status-drag-handle { cursor: grab; user-select: none; }
    .order-status-drag-handle:active { cursor: grabbing; }
    #order-statuses-datatable tbody tr { background: #fff; }
</style>
@endpush

@push('scripts')
@php
    $orderStatusDatatableUrl = route('admin.order-statuses.index');
    $orderStatusStoreUrl = route('admin.order-statuses.store');
    $orderStatusBaseUrl = url('/admin/order-statuses');
    $orderStatusReorderUrl = route('admin.order-statuses.reorder');
    $canReorderOrderStatuses = auth()->guard('admin')->user()->can('admin.order-statuses.edit');
@endphp
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\OrderStatusRequest', '#order-status-form') !!}
<script>
const OrderStatusAdmin = {
    table: null,
    editId: null,
    sortableInstance: null,
    canReorder: @json($canReorderOrderStatuses),

    init() {
        this.initTable();
        this.bindModal();
        this.bindForm();
        this.bindDelete();
        this.bindAddBtn();
    },

    initTable() {
        const columns = [
            {
                data: null,
                name: 'drag',
                orderable: false,
                searchable: false,
                className: 'align-middle text-center',
                visible: this.canReorder,
                render: () => '<span class="order-status-drag-handle text-muted" title="Drag to reorder"><i class="icon-mdi-drag-vertical font-size-18"></i></span>'
            },
            { data: 'label', name: 'label' },
            { data: 'icon', name: 'icon', orderable: false, searchable: false },
            { data: 'badge_color', name: 'badge_color', orderable: false, searchable: false },
            { data: 'is_active', name: 'is_active', orderable: false, searchable: false },
            {
                data: 'actions',
                name: 'actions',
                orderable: false,
                searchable: false,
                className: 'text-nowrap',
                responsivePriority: 1
            }
        ];

        this.table = $('#order-statuses-datatable').DataTable({
            processing: true,
            serverSide: false,
            ordering: false,
            paging: false,
            info: false,
            searching: true,
            ajax: {
                url: @json($orderStatusDatatableUrl),
                type: 'GET',
                dataSrc: 'data'
            },
            columns,
            createdRow(row, data) {
                $(row).attr('data-id', data.id);
            },
            responsive: true,
            language: {
                emptyTable: 'No order statuses found.'
            },
            drawCallback: () => {
                if (this.canReorder) {
                    this.initSortable();
                }
            }
        });
    },

    initSortable() {
        const tbody = document.querySelector('#order-statuses-datatable tbody');
        if (!tbody) {
            return;
        }
        if (this.sortableInstance) {
            this.sortableInstance.destroy();
            this.sortableInstance = null;
        }
        this.sortableInstance = new Sortable(tbody, {
            handle: '.order-status-drag-handle',
            animation: 150,
            onEnd: (evt) => {
                if (evt.oldIndex === evt.newIndex) {
                    return;
                }
                const ids = [...tbody.querySelectorAll('tr')].map((tr) => tr.getAttribute('data-id')).filter(Boolean);
                const table = OrderStatusAdmin.table;
                Swal.fire({
                    title: 'Save display order?',
                    text: 'This updates the order of statuses in admin lists and dropdowns.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, save order',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (!result.isConfirmed) {
                        table.ajax.reload(null, false);
                        return;
                    }
                    $.ajax({
                        url: @json($orderStatusReorderUrl),
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            order: ids
                        },
                        success(res) {
                            if (res.success) {
                                toastr.success(res.message);
                            } else {
                                toastr.error(res.message || 'Could not save order.');
                                table.ajax.reload(null, false);
                            }
                        },
                        error() {
                            toastr.error('Could not save order.');
                            table.ajax.reload(null, false);
                        }
                    });
                });
            }
        });
    },

    bindAddBtn() {
        $('#order-status-add-btn').on('click', () => {
            this.editId = null;
        });
    },

    bindModal() {
        $('#orderStatusModal').on('show.bs.modal', (e) => {
            const btn = $(e.relatedTarget);
            const $form = $('#order-status-form');
            $form.find('input[name="_method"]').remove();

            const editRaw = btn.attr('data-edit');
            if (editRaw) {
                let payload;
                try {
                    payload = JSON.parse(editRaw);
                } catch (err) {
                    return;
                }
                this.editId = String(payload.id);
                $('#orderStatusModalLabel').text('Edit order status');
                $form.attr('action', @json($orderStatusBaseUrl) + '/' + payload.id);
                $('<input>', { type: 'hidden', name: '_method', value: 'PUT' }).appendTo($form);
                $('#order-status-label').val(payload.label || '');
                $('#order-status-badge-color').val(payload.badge_color || 'secondary');
                $('#order-status-icon').val(payload.icon || '');
                $('#order-status-sort').val(payload.sort_order !== undefined && payload.sort_order !== null ? payload.sort_order : '');
                $('#order-status-active').prop('checked', Number(payload.is_active) === 1);
                $('#order-status-code-hint').addClass('d-none');
            } else {
                this.editId = null;
                $('#orderStatusModalLabel').text('Add order status');
                $form.attr('action', @json($orderStatusStoreUrl));
                $form[0].reset();
                $('#order-status-badge-color').val('secondary');
                $('#order-status-icon').val('');
                $('#order-status-sort').val('');
                $('#order-status-active').prop('checked', true);
                $('#order-status-code-hint').removeClass('d-none');
            }
        });
    },

    bindForm() {
        $('#order-status-form').on('submit', (e) => {
            e.preventDefault();
            const $form = $('#order-status-form');
            if (!$form.valid()) {
                return;
            }
            const formData = new FormData($form[0]);
            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success(res) {
                    if (res.success) {
                        $('#orderStatusModal').modal('hide');
                        toastr.success(res.message);
                        OrderStatusAdmin.table.ajax.reload(null, false);
                    } else {
                        toastr.error(res.message);
                    }
                },
                error(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach((k) => toastr.error(errs[k][0]));
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        toastr.error(xhr.responseJSON.message);
                    } else {
                        toastr.error('Request failed.');
                    }
                }
            });
        });
    },

    bindDelete() {
        $(document).on('click', '.order-status-delete-btn', function () {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: 'This order status will be removed.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it'
            }).then((result) => {
                if (!result.isConfirmed) {
                    return;
                }
                $.ajax({
                    url: @json($orderStatusBaseUrl) + '/' + id,
                    type: 'POST',
                    data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
                    success(res) {
                        if (res.success) {
                            toastr.success(res.message);
                            OrderStatusAdmin.table.ajax.reload(null, false);
                        } else {
                            toastr.error(res.message);
                        }
                    },
                    error() {
                        toastr.error('Could not delete.');
                    }
                });
            });
        });
    }
};

$(() => OrderStatusAdmin.init());
</script>
@endpush
