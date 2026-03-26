@extends('admin.adminmaster')

@section('title', 'Application settings')

@section('admincontent')
<div class="container-fluid">

    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-0 font-size-18">Application settings</h4>
        @can('admin.settings.create')
            <a href="javascript:void(0)"
               class="btn btn-primary"
               data-bs-toggle="modal"
               data-bs-target="#settingModal"
               id="setting-add-btn">
                Add setting
            </a>
        @endcan
    </div>

    <div class="card">
        <div class="card-body">
            <p class="text-muted small mb-3">
                Amounts are in <strong>USD</strong>. Use a decimal fraction for <code>tax_fallback_rate</code> (e.g. <code>0.13</code> for 13%).
                Rows marked <strong>Default</strong> are seeded system settings; their key cannot be changed and they cannot be deleted.
            </p>
            <table class="table table-bordered dt-responsive nowrap w-100" id="settings-datatable">
                <thead>
                    <tr>
                        <th>Key</th>
                        <th>Value</th>
                        <th>Default</th>
                        <th>Updated</th>
                        <th data-priority="1">Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

</div>

<div class="modal fade" id="settingModal" tabindex="-1" aria-labelledby="settingModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="settingModalLabel">Add setting</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="setting-form" method="POST" action="{{ route('admin.settings.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3" id="setting-key-wrap">
                        <label for="setting-key" class="form-label">Key</label>
                        <input type="text" class="form-control" id="setting-key" name="key" required
                               placeholder="e.g. shipping_fallback_rate" autocomplete="off">
                        <small class="text-muted d-block mt-1">Lowercase, use underscores. Cannot be changed for built-in keys.</small>
                    </div>
                    <div class="mb-0">
                        <label for="setting-value" class="form-label">Value</label>
                        <textarea class="form-control" id="setting-value" name="value" rows="4" placeholder="Leave empty for null"></textarea>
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

@push('scripts')
@php
    $settingsDatatableUrl = route('admin.settings.index');
    $settingsStoreUrl = route('admin.settings.store');
    $settingsBaseUrl = url('/admin/settings');
@endphp
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\SettingRequest', '#setting-form') !!}
<script>
const SettingsAdmin = {
    table: null,
    editId: null,

    init() {
        this.initTable();
        this.bindModal();
        this.bindForm();
        this.bindDelete();
        this.bindAddBtn();
    },

    initTable() {
        this.table = $('#settings-datatable').DataTable({
            processing: true,
            serverSide: false,
            ordering: true,
            order: [[0, 'asc']],
            paging: true,
            pageLength: 25,
            searching: true,
            ajax: {
                url: @json($settingsDatatableUrl),
                type: 'GET',
                dataSrc: 'data'
            },
            columns: [
                { data: 'key', name: 'key' },
                { data: 'value', name: 'value', orderable: false, searchable: true },
                { data: 'is_default', name: 'is_default', orderable: false, searchable: false, width: '90px' },
                { data: 'updated_at', name: 'updated_at', width: '140px' },
                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false,
                    className: 'text-nowrap',
                    responsivePriority: 1
                }
            ],
            responsive: true,
            language: {
                emptyTable: 'No settings found.'
            }
        });
    },

    bindAddBtn() {
        $('#setting-add-btn').on('click', () => {
            this.editId = null;
        });
    },

    bindModal() {
        $('#settingModal').on('show.bs.modal', (e) => {
            const btn = $(e.relatedTarget);
            const $form = $('#setting-form');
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
                $('#settingModalLabel').text('Edit setting');
                $form.attr('action', @json($settingsBaseUrl) + '/' + payload.id);
                $('<input>', { type: 'hidden', name: '_method', value: 'PUT' }).appendTo($form);
                const $key = $('#setting-key');
                const $wrap = $('#setting-key-wrap');
                if (payload.is_default) {
                    $key.val(payload.key || '').prop('readonly', true);
                    $wrap.find('small').text('Built-in key; only the value can be changed.');
                } else {
                    $key.val(payload.key || '').prop('readonly', false);
                    $wrap.find('small').text('You can change the key; ensure it stays unique.');
                }
                $('#setting-value').val(payload.value ?? '');
            } else {
                this.editId = null;
                $('#settingModalLabel').text('Add setting');
                $form.attr('action', @json($settingsStoreUrl));
                $form[0].reset();
                $('#setting-key').prop('readonly', false);
                $('#setting-key-wrap').find('small').text('Lowercase, use underscores. Cannot be changed for built-in keys.');
            }
        });
    },

    bindForm() {
        $('#setting-form').on('submit', (e) => {
            e.preventDefault();
            const $form = $('#setting-form');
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
                        $('#settingModal').modal('hide');
                        toastr.success(res.message);
                        SettingsAdmin.table.ajax.reload(null, false);
                    } else {
                        toastr.error(res.message || 'Something went wrong.');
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
        $(document).on('click', '.setting-delete-btn', function () {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: 'This setting will be removed.',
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
                    url: @json($settingsBaseUrl) + '/' + id,
                    type: 'POST',
                    data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
                    success(res) {
                        if (res.success) {
                            toastr.success(res.message);
                            SettingsAdmin.table.ajax.reload(null, false);
                        } else {
                            toastr.error(res.message || 'Could not delete.');
                        }
                    },
                    error(xhr) {
                        const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Could not delete.';
                        toastr.error(msg);
                    }
                });
            });
        });
    }
};

$(() => SettingsAdmin.init());
</script>
@endpush
