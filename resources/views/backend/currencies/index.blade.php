@extends('admin.adminmaster')

@section('title', 'Manage Currencies')

@section('admincontent')
<div class="container-fluid">

    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-0 font-size-18">Currencies</h4>
        @can('admin.currencies.create')
        <a href="javascript:void(0)"
           class="btn btn-primary"
           data-bs-toggle="modal"
           data-bs-target="#currencyModal">
            Add New
        </a>
    @endcan
    </div>

    <div class="card">
        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Filters --}}
            <form id="filters-form" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input class="form-control" name="currency_name" id="filter-currency_name" placeholder="Currency Name">
                    </div>

                    <div class="col-md-2">
                        <input class="form-control" name="code" id="filter-code" placeholder="Code">
                    </div>

                    <div class="col-md-2">
                        <input class="form-control" name="exchange_rate" id="filter-exchange_rate" placeholder="Exchange Rate">
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <button type="button" class="btn btn-secondary" id="clear-filters">Clear</button>
                    </div>
                </div>
            </form>

            <table class="table table-bordered dt-responsive nowrap w-100" id="currencies-datatable">
                <thead>
                    <tr>
                        <th>Currency Name</th>
                        <th>Code</th>
                        <th>Symbol</th>
                        <th>Exchange Rate</th>
                        <th>Decimal Places</th>
                        <th>Status</th>
                        <th>Default</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>

        </div>
    </div>

</div>

{{-- Currency Modal --}}
<div class="modal fade" id="currencyModal" tabindex="-1" aria-labelledby="currencyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="currencyModalLabel">Add Currency</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="currency-form" method="POST" action="{{ route('admin.currencies.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="currency_name" class="form-label">Currency Name</label>
                                <input type="text" class="form-control" id="currency_name" name="currency_name" >
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="code" class="form-label">Currency Code</label>
                                <input type="text" class="form-control" id="code" name="code" >
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="currency_symbol" class="form-label">Currency Symbol</label>
                                <input type="text" class="form-control" id="currency_symbol" name="currency_symbol" >
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="exchange_rate" class="form-label">Exchange Rate</label>
                                <input type="number" step="0.0001" class="form-control" id="exchange_rate" name="exchange_rate" >
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="decimal_numbers" class="form-label">Decimal Numbers</label>
                                <select class="form-select" id="decimal_numbers" name="decimal_numbers" >
                                    <option value="0">0</option>
                                    <option value="1">1</option>
                                    <option value="2" selected>2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="state" name="status" >
                                    <option value="active" selected>Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_default" name="is_default" value="1" disabled>
                                <label class="form-check-label" for="is_default">
                                    Set as Default Currency
                                </label>
                            </div>
                            <small class="form-text text-muted">
                                <strong>Note:</strong> USD must remain the default currency and cannot be changed.
                            </small>
                        </div>
                    </div>
                    <input type="hidden" name="id" id="currency-id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Currency</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\CurrencyRequest', '#currency-form') !!}
<script>
$(document).ready(function() {
    var dataTable = $('#currencies-datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("admin.currencies.index") }}',
            type: 'GET',
            data: function(d) {
                d.currency_name = $('#filter-currency_name').val();
                d.code = $('#filter-code').val();
                d.exchange_rate = $('#filter-exchange_rate').val();
            }
        },
        columns: [
            { data: 'currency_name', name: 'currency_name' },
            { data: 'code', name: 'code' },
            { data: 'currency_symbol', name: 'currency_symbol' },
            { data: 'exchange_rate', name: 'exchange_rate' },
            { data: 'decimal_numbers', name: 'decimal_numbers' },
            { data: 'status', name: 'status', orderable: false },
            { data: 'default', name: 'default', orderable: false },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ],
        order: [[0, 'desc']], // Order by first column (id) descending for latest records first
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

    // Filter form submission
    $('#filters-form').on('submit', function(e) {
        e.preventDefault();
        dataTable.ajax.reload();
    });

    // Clear filters
    $('#clear-filters').on('click', function() {
        $('#filters-form')[0].reset();
        dataTable.ajax.reload();
    });

    // Modal handling for edit
    $('#currencyModal').on('show.bs.modal', function(e) {
        var button = $(e.relatedTarget);
        var id = button.data('id');

        // Prevent opening modal if button is disabled (USD)
        if (button.hasClass('disabled')) {
            e.preventDefault();
            return false;
        }

        if (id) {
            $('#currencyModalLabel').text('Edit Currency');
            $('#currency-form').attr('action', '{{ route("admin.currencies.update", "") }}/' + id);
            $('#currency-form').attr('method', 'POST');
            $('<input>').attr({
                type: 'hidden',
                name: '_method',
                value: 'PUT'
            }).appendTo('#currency-form');

            $('#currency-id').val(id);
            $('#currency_name').val(button.data('currency_name'));
            $('#code').val(button.data('code'));
            $('#currency_symbol').val(button.data('currency_symbol'));
            $('#exchange_rate').val(button.data('exchange_rate'));
            $('#decimal_numbers').val(button.data('decimal_numbers'));
            $('#is_default').prop('checked', button.data('default') == 1);
            $('#state').val(button.data('status'));
        } else {
            $('#currencyModalLabel').text('Add Currency');
            $('#currency-form').attr('action', '{{ route("admin.currencies.store") }}');
            $('#currency-form').attr('method', 'POST');
            $('#currency-form').find('input[name="_method"]').remove();
            $('#currency-form')[0].reset();
            $('#currency-id').val('');
        }
    });

    // Form submission
    $('#currency-form').on('submit', function(e) {
        e.preventDefault();

        // Check if form is valid before submitting
        if (!$(this).valid()) {
            return false;
        }

        var formData = new FormData(this);
        var url = $(this).attr('action');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#currencyModal').modal('hide');
                    dataTable.ajax.reload();
                    toastr.success(response.message);
                    dataTable.ajax.reload(null, false);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(xhr) {
                var errors = xhr.responseJSON.errors;
                $.each(errors, function(key, value) {
                     toastr.error(value);
                });
            }
        });
    });

    // Delete currency
    $(document).on('click', '.delete-btn', function() {
        var id = $(this).data('id');

        // Prevent delete if button is disabled (USD)
        if ($(this).hasClass('disabled')) {
            toastr.error('Cannot delete base currency (USD).');
            return false;
        }

        Swal.fire({
            title: 'Are you sure?',
            text: "You want to delete this currency?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/admin/currencies/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            dataTable.ajax.reload();
                            toastr.success(response.message);
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        toastr.error('Error deleting currency.');
                    }
                });
            }
        });
    });
});
</script>
@endpush
