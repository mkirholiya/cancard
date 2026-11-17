@extends('admin.adminmaster')

@section('admincontent')

    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Quotes</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">
                        <div class="row mb-3">
                            {{-- <div class="col-md-3">
                                <label class="form-label">Search</label>
                                <input type="text" class="form-control" id="search-input" placeholder="Search...">
                            </div> --}}
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select class="form-select" id="status-filter">
                                    <option value="all">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="quoted">Quoted</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Date Range</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="start-date" placeholder="Start Date" readonly>
                                    <span class="input-group-text bg-white">to</span>
                                    <input type="text" class="form-control" id="end-date" placeholder="End Date" readonly>
                                </div>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="button" class="btn btn-primary px-3 me-2" id="filter-btn">Filter</button>
                                <button type="button" class="btn btn-secondary px-3 me-2" id="reset-filters">Reset</button>
                                <button type="button"
                                    class="btn d-flex align-items-center justify-content-center gap-1 px-3"
                                    id="export-quotes-btn"
                                    title="Export quotes to Excel (.xlsx)"
                                    style="background: #107c41; border-color: #107c41; color: #ffffff;">
                                    <i class="icon-mdi-download font-size-14"></i>
                                    <span>Export</span>
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="quote-datatable" class="table table-bordered dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Items</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>

                    {{-- Modal --}}
                    @include('partials.backend.quotemodal')
                </div>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\QuoteRequest', '#uploadQuoteForm') !!}

<script>
const quoteTable = {
    table: null,

    init() {
        this.initTable();
        this.bindEvents();
        this.setDatePicker();
    },

    initTable() {
        this.table = $('#quote-datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('adminmyquotes') }}",
                data: d => {
                    d.status = $('#status-filter').val();
                    d.start_date = $('#start-date').val();
                    d.end_date = $('#end-date').val();
                }
            },
            columns: [
                { data: 'quoteno', name: 'quoteno' },
                { data: 'fullname', name: 'fullname' },
                { data: 'products', name: 'products' },
                { data: 'created_at', render: d => d || '' },
                { data: 'status', name: 'status' },
                { data: 'actions', name: 'actions', orderable: false, searchable: false }
            ],
            order: [[2, 'desc']],
            pageLength: {{ config('app.pagination_size') }},
            responsive: true,
            language: {
                paginate: {
                    previous: "<i class='icon-mdi-chevron-left'>",
                    next: "<i class='icon-mdi-chevron-right'>"
                }
            },
            drawCallback() {
                $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
            }
        });
    },

    bindEvents() {
        $('#filter-btn').on('click', () => this.table.draw());

        $('#export-quotes-btn').on('click', () => {
            const params = new URLSearchParams();
            const status = $('#status-filter').val();
            const startDate = $('#start-date').val();
            const endDate = $('#end-date').val();
            const searchVal = this.table ? this.table.search() : '';

            if (status && status !== 'all') params.append('status', status);
            if (startDate) params.append('start_date', startDate);
            if (endDate) params.append('end_date', endDate);
            if (searchVal) params.append('search', searchVal);

            const qs = params.toString();
            window.location.href = "{{ route('admin.quotes.export') }}" + (qs ? '?' + qs : '');
        });

        $('#reset-filters').on('click', () => {
            $('#status-filter').val('all');
            $('#start-date, #end-date, #search-input').val('');
            this.table.search('').draw();
        });

        $('#search-input').on('keyup', e => {
            this.table.search(e.target.value).draw();
        });

        $('#start-date').on('change', e => {
            $('#end-date').attr('min', e.target.value);
        });

        $('#end-date').on('change', e => {
            $('#start-date').attr('max', e.target.value);
        });
    },

    setDatePicker() {
        $('#start-date').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true
        });
        $('#end-date').datepicker({
            format: 'yyyy-mm-dd',
            endDate: '0d',
            autoclose: true
        });
    }
};

$(function () {
    quoteTable.init();

    // set quote info in modal
    $(document).on('click', '.upload-quote-btn', function () {
        $('#quote_id').val($(this).data('quote-id'));
        $('#uploadQuoteModalLabel').text(
            'Upload Quote File - ' + $(this).data('quote-number')
        );
    });

    // reset validation on open
    $('#uploadQuoteModal').on('shown.bs.modal', function () {
        $('#uploadQuoteForm').validate().resetForm();
    });

    // upload quote
    $('#uploadQuoteForm').on('submit', function (e) {
        e.preventDefault();
        if (!$(this).valid()) return;

        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');
        const data = new FormData(this);

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data,
            processData: false,
            contentType: false,
            beforeSend() {
                submitBtn.prop('disabled', true)
                    .html('<i class="icon-spinner fa-spin me-1"></i> Sending...');
            },
            success(res) {
                if (res.success) {
                    $('#uploadQuoteModal').modal('hide');
                    toastr.success('Quote file uploaded and sent successfully!');
                    form[0].reset();
                    quoteTable.table.ajax.reload();
                } else {
                    toastr.error(res.message || 'An error occurred.');
                }
            },
            error(xhr) {
                toastr.error(xhr.responseJSON?.message || 'An error occurred.');
            },
            complete() {
                submitBtn.prop('disabled', false).html('Upload');
            }
        });
    });

    $('#uploadQuoteModal').on('hidden.bs.modal', function () {
        $('#uploadQuoteForm')[0].reset();
    });

    // delete quote
    $(document).on('click', '.deleteaction', function (e) {
        e.preventDefault();
        const id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!'
        }).then(result => {
            if (!result.isConfirmed) return;

            $.ajax({
                url: '/admin/deletequote/' + id,
                type: 'POST',
                data: {
                    _method: 'DELETE',
                    _token: '{{ csrf_token() }}'
                },
                success(res) {
                    if (res.success) {
                        toastr.success(res.message);
                        quoteTable.table.ajax.reload();
                    } else {
                        toastr.error(res.message);
                    }
                },
                error() {
                    toastr.error('Something went wrong!');
                }
            });
        });
    });
});
</script>
@endpush

