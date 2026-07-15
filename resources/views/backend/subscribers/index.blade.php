@extends('admin.adminmaster')

@section('title', 'Manage Subscribers')

@section('admincontent')
<div class="container-fluid">

    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-0 font-size-18">Newsletter Subscribers</h4>
        <a href="javascript:void(0)"
           class="btn btn-primary"
           data-bs-toggle="modal"
           data-bs-target="#subscriberModal">

            <i class="icon-mdi-plus"></i> Add New
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Filters --}}
            <form id="filters-form" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input class="form-control" name="email" id="filter-email" placeholder="Email"
                               value="{{ request('email') }}">
                    </div>

                    <div class="col-md-3">
                        <select class="form-select" id="filter-status">
                            <option value="">Status</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-5 d-flex gap-2">
                        <button class="btn btn-primary"><i class="icon-mdi-filter"></i> Filter</button>
                        <button type="button" class="btn btn-secondary" id="cancel-filters"><i class="icon-mdi-refresh"></i> Clear</button>
                    </div>
                </div>
            </form>

            {{-- Table --}}
            <table class="table table-bordered table-striped" id="subscriber-datatable">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
                </thead>
            </table>

        </div>
    </div>
</div>

{{-- Modal --}}
<div class="modal fade" id="subscriberModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="subscriber-form" method="POST">
            @csrf
            <input type="hidden" id="form-method" name="_method" value="POST">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="subscriberModalLabel">Add New Subscriber</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Email *</label>
                        <input type="email" class="form-control" name="email" id="form-email" required>
                    </div>

                    <div class="">
                        <input class="" type="checkbox" id="statusvalue" name="status" value="1" checked>
                        <label class="form-check-label" for="statusvalue">Active</label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
    {!! JsValidator::formRequest('App\Http\Requests\Backend\SubscriberRequest', '#subscriber-form') !!}
<script>
const SubscriberTable = {
    table: null,

    init() {
        this.initTable();
        this.bindEvents();
    },

    initTable() {
        this.table = $('#subscriber-datatable').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 10,
            order: [[0, 'desc']],
            ajax: {
                url: '/admin/subscribers',
                data: d => {
                    d.email = $('#filter-email').val();
                    d.status = $('#filter-status').val();
                }
            },
            columns: [
                { data: 'id' },
                { data: 'email' },
                { data: 'status' },
                { data: 'created_at', render: d => d || '' },
                { data: 'actions', orderable: false, searchable: false }
            ],
            pageLength: {{ config('app.pagination_size') }},
            responsive: true,
            language: {
                paginate: {
                    previous: "<i class='icon-mdi-chevron-left'>",
                    next: "<i class='icon-mdi-chevron-right'>"
                }
            },
            drawCallback() {
                $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
            }
        });
    },

    resetForm() {
        const form = $('#subscriber-form')[0];
        form.reset();
        $(form).find('.is-invalid,.is-valid').removeClass('is-invalid is-valid');
        $('.invalid-feedback').remove();
        $('#statusvalue').prop('checked', true);
    },

    bindEvents() {
        $('#filters-form').on('submit', e => {
            e.preventDefault();
            this.table.ajax.reload();
        });

        $('#cancel-filters').on('click', () => {
            $('#filters-form')[0].reset();
            this.table.ajax.reload();
        });

        $('#subscriberModal').on('show.bs.modal', e => {
            this.resetForm();
            const btn = $(e.relatedTarget);
            const isEdit = !!btn.data('id');

            if (!isEdit) {
                $('#subscriberModalLabel').text('Add New Subscriber');
                $('#form-method').val('POST');
                $('#subscriber-form').attr('action', '{{ route('admin.subscribers.store') }}');
                return;
            }

            $('#subscriberModalLabel').text('Edit Subscriber');
            $('#form-method').val('PUT');
            $('#subscriber-form').attr(
                'action',
                '{{ route('admin.subscribers.update', ':id') }}'.replace(':id', btn.data('id'))
            );

            $('#form-email').val(btn.data('email'));
            $('#statusvalue').prop('checked', btn.data('status'));
        });

        $('#subscriber-form').on('submit', function(e) {
            e.preventDefault();

            const form = this;
            let data = new FormData(form);
            // append checkbox value
            if (!data.get('status')) {
                data.append('status', $('#statusvalue').is(':checked') ? '1' : '0');
            }

            $.ajax({
                method: 'POST',
                url: form.action,
                data: data,
                processData: false,
                contentType: false,
                success: res => {
                    $('#subscriberModal').modal('hide');
                    res.success ? toastr.success(res.message) : toastr.error(res.message);
                    SubscriberTable.table.ajax.reload();
                },
                error: err => {
                    // err.responseJSON.errors
                    $.each(err.responseJSON.errors, function(index, error) {
                        toastr.error(error);
                    });
                }
            });
        });

        $(document).on('click', '.delete-btn', e => {
            e.preventDefault();
            const id = $(e.currentTarget).data('id');

            Swal.fire({
                title: 'Are you sure?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it'
            }).then(r => {
                if (!r.isConfirmed) return;

                $.post(`/admin/subscribers/${id}`, {
                    _method: 'DELETE',
                    _token: '{{ csrf_token() }}'
                }, res => {
                    res.success ? toastr.success(res.message) : toastr.error(res.message);
                    SubscriberTable.table.ajax.reload();
                });
            });
        });
    }
};

$(document).ready(() => SubscriberTable.init());
</script>
@endpush
