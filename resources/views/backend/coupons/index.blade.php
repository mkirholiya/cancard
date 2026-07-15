@extends('admin.adminmaster')

@section('title', 'Manage Promo Codes')

@section('admincontent')
    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Promo Codes</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#promoCodeModal">
                <i class="icon-mdi-plus"></i> Add New
            </button>
        </div>

        {{-- Filters --}}
        <form id="filters-form" class="card card-body mb-4">
            <div class="row g-3 align-items-end">


                <div class="col-md-2">
                    <label class="form-label">Coupon Code</label>
                    <input class="form-control" id="filter-coupon-name" placeholder="COUPON123">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Discount Type</label>
                    <select class="form-select" id="filter-discount-type">
                        <option value="">All</option>
                        <option value="percentage">Percentage</option>
                        <option value="fixed">Fixed</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="filter-status">
                        <option value="">All</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-primary">
                        <i class="icon-mdi-filter"></i> Apply
                    </button>
                    <button type="button" class="btn btn-secondary" id="cancel-filters">
                        <i class="icon-mdi-refresh"></i> Reset
                    </button>
                </div>
            </div>
        </form>

        {{-- Table --}}
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="promo-code-datatable">
                        <thead>
                            <tr>
                                <th class="text-center">Code</th>
                                <th class="text-center">Type</th>
                                <th class="text-center">Amount</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">&nbsp;&nbsp;Start&nbsp;Date&nbsp;&nbsp;</th>
                                <th class="text-center">&nbsp;&nbsp;End&nbsp;Date&nbsp;&nbsp;</th>
                                <th class="text-center">Usage Limit</th>
                                <th class="text-center">Coupon Count</th>
                                <th class="text-center">Used Count</th>
                                <th class="text-center">&nbsp;&nbsp;&nbsp;Actions&nbsp;&nbsp;&nbsp;</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal --}}
    <div class="modal fade" id="promoCodeModal" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form id="promo-code-form" method="POST">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="promoCodeModalLabel">Add Promo Code</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="form-label">Coupon Code</label>
                                <input class="form-control text-uppercase" id="form-coupon-name" name="coupon_name">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Discount Type</label>
                                <select class="form-select" id="form-discount-type" name="discount_type">
                                    <option value="">Select</option>
                                    <option value="percentage">Percentage</option>
                                    <option value="fixed">Fixed</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Coupon Discount</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" class="form-control" id="form-coupon-discount"
                                        name="coupon_discount">
                                    <span class="input-group-text">$</span>
                                </div>
                            </div>

                            <div class="col-md-4" id="maximum-discount-field" style="display:none;">
                                <label class="form-label">Max Discount</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" class="form-control"
                                        id="form-maximum-discount-amount" name="maximum_discount_amount">
                                    <span class="input-group-text">$</span>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Minimum Spend</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" class="form-control" id="form-minimum-spend"
                                        name="minimum_spend">
                                    <span class="input-group-text">$</span>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Usage Limit <span class="text-muted">(empty = unlimited)</span></label>
                                <input type="number" class="form-control" id="form-usage-limit" name="usage_limit">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Coupon Count</label>
                                <input type="number" class="form-control" id="form-coupon-count" name="coupon_count"
                                    min="1" placeholder="Number of coupons">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Start Date</label>
                                <input type="text" class="form-control datepicker-input" id="form-start-date"
                                    name="start_date" autocomplete="off" readonly>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Coupon Validity</label>
                                <input type="text" class="form-control datepicker-input" id="form-coupon-validity"
                                    name="coupon_validity" autocomplete="off" readonly>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Products</label>
                                <select class="form-control select2-multiple" id="form-products" name="products[]"
                                    multiple="multiple" data-placeholder="Select products...">
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Categories</label>
                                <select class="form-control select2-multiple" id="form-categories" name="categories[]"
                                    multiple="multiple" data-placeholder="Select categories...">
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Users</label>
                                <select class="form-control select2-multiple" id="form-users" name="users[]"
                                    multiple="multiple" data-placeholder="Select users...">
                                </select>
                            </div>

                            <div class="col-md-12">
                                {{-- <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="allow-free-shipping" name="allow_free_shipping" value="1">
                                    <label class="form-check-label" for="allow-free-shipping">Free Shipping</label>
                                </div> --}}

                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="form-status" name="status"
                                        value="1" checked>
                                    <label class="form-check-label" for="form-status">Active</label>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme/dist/select2-bootstrap4.min.css" rel="stylesheet" />
    <style>
        .datepicker-dropdown {
            z-index: 2147483647 !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
    {!! JsValidator::formRequest('App\Http\Requests\Backend\CouponRequest', '#promo-code-form') !!}

    <script>
        const CouponsDatatable = {
            table: null,

            init() {
                this.initTable();
                this.initDatepickers();
                this.initSelect2();
                this.bindEvents();
            },

            initTable() {
                this.table = $('#promo-code-datatable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ route('admin.coupons.index') }}',
                        data: d => {
                            d.coupon_name = $('#filter-coupon-name').val();
                            d.discount_type = $('#filter-discount-type').val();
                            d.status = $('#filter-status').val();
                        }
                    },
                    columns: [{
                            data: 'coupon_name'
                        },
                        {
                            data: 'discount_type',
                            className: 'text-center',
                            render: d => d === 'percentage' ?
                                '<span class="badge bg-info">Percentage</span>' :
                                '<span class="badge bg-warning">Fixed</span>'
                        },
                        {
                            data: 'coupon_discount',
                            className: 'text-end'
                        },
                        {
                            data: 'status',
                            className: 'text-center',
                            render: d => d ? '<span class="badge bg-success">Active</span>' :
                                '<span class="badge bg-secondary">Inactive</span>'
                        },

                        {
                            data: 'start_date_formatted',
                            className: 'text-center'
                        },
                        {
                            data: 'coupon_validity_formatted',
                            className: 'text-center'
                        },

                        {
                            data: 'usage_limit',
                            className: 'text-center'
                        },
                        {
                            data: 'coupon_count',
                            className: 'text-center'
                        },
                        {
                            data: 'used_count',
                            className: 'text-center'
                        },
                        {
                            data: 'actions',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        }
                    ],

                    order: [],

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

            initSelect2() {
                const $modal = $('#promoCodeModal');
                const commonSelect2Config = {
                    theme: 'bootstrap4',
                    allowClear: true,
                    multiple: true,
                    dropdownParent: $modal,
                };

                $('#form-products').select2({
                    ...commonSelect2Config,
                    ajax: {
                        url: '{{ route('products.search') }}',
                        dataType: 'json',
                        delay: 250,
                        data: params => ({
                            q: params.term,
                            page: params.page || 1
                        }),
                        processResults: data => ({
                            results: data.data.map(i => ({
                                id: i.id,
                                text: i.name
                            }))
                        })
                    }
                });

                $('#form-categories').select2({
                    ...commonSelect2Config,
                    ajax: {
                        url: '{{ route('categories.search') }}',
                        dataType: 'json',
                        delay: 250,
                        data: params => ({
                            q: params.term,
                            page: params.page || 1
                        }),
                        processResults: data => ({
                            results: data.data.map(i => ({
                                id: i.id,
                                text: i.name
                            }))
                        })
                    }
                });

                $('#form-users').select2({
                    ...commonSelect2Config,
                    ajax: {
                        url: '{{ route('customers.search') }}',
                        dataType: 'json',
                        delay: 250,
                        data: params => ({
                            q: params.term,
                            page: params.page || 1
                        }),
                        processResults: data => ({
                            results: data.data.map(i => ({
                                id: i.id,
                                text: i.name
                            }))
                        })
                    }
                });
            },

            // Helper to fetch and populate Select2 labels
            fetchSelect2Labels($el, url, ids) {
                $el.empty(); // Clear existing
                if (!ids || ids.length === 0) return;

                $.ajax({
                    url: url,
                    data: {
                        ids: ids
                    },
                    dataType: 'json',
                    success: (response) => {
                        response.data.forEach(item => {
                            const option = new Option(item.name, item.id, true, true);
                            $el.append(option);
                        });
                        $el.trigger('change');
                    }
                });
            },

            safeParse(data) {
                if (!data) return [];
                if (Array.isArray(data)) return data;
                try {
                    return JSON.parse(data.replace(/&quot;/g, '"'));
                } catch (e) {
                    return [];
                }
            },

            resetForm() {
                const $form = $('#promo-code-form');
                $form[0].reset();
                $('.datepicker-input').datepicker('update', '');
                $('#form-status').prop('checked', true);
                $('#allow-free-shipping').prop('checked', false);
                $('#maximum-discount-field').hide();
                $('#form-products, #form-categories, #form-users').val(null).empty().trigger('change');
                if ($.fn.validate) $form.validate().resetForm();
            },

            initDatepickers() {
                $('.datepicker-input').datepicker({
                    format: 'yyyy-mm-dd',
                    autoclose: true,
                    todayHighlight: true,
                    orientation: "bottom auto",
                    clearBtn: true
                });
            },

            bindEvents() {
                $('#filters-form').on('submit', e => {
                    e.preventDefault();
                    this.table.ajax.reload();
                });

                $('#cancel-filters').on('click', () => {
                    $('#filters-form')[0].reset();
                    CouponsDatatable.table.order([]).draw();
                });

                $('#promoCodeModal').on('show.bs.modal', (e) => {
                    const btn = $(e.relatedTarget);
                    if (!btn.length) return;

                    if (!btn.hasClass('btn-edit')) {
                        this.resetForm();
                        $('#promoCodeModalLabel').text('Add Promo Code');
                        $('#form-method').val('POST');
                        $('#promo-code-form').attr('action', '{{ route('admin.coupons.store') }}');
                    } else {
                        $('#promoCodeModalLabel').text('Edit Promo Code');
                        $('#form-method').val('PUT');
                        $('#promo-code-form').attr('action', '{{ route('admin.coupons.update', ':id') }}'
                            .replace(':id', btn.data('id')));

                        // Map standard fields
                        $('#form-coupon-name').val(btn.data('coupon_name'));
                        $('#form-discount-type').val(btn.data('discount_type')).trigger('change');
                        $('#form-coupon-discount').val(btn.data('coupon_discount'));
                        $('#form-maximum-discount-amount').val(btn.data('maximum_discount_amount'));
                        $('#form-minimum-spend').val(btn.data('minimum_spend'));
                        $('#form-usage-limit').val(btn.data('usage_limit'));
                        $('#form-coupon-count').val(btn.data('coupon_count'));
                        $('#form-start-date').datepicker('update', btn.data('start_date'));
                        $('#form-coupon-validity').datepicker('update', btn.data('coupon_validity'));
                        $('#allow-free-shipping').prop('checked', btn.data('allow_free_shipping') == 1);
                        $('#form-status').prop('checked', btn.data('status') == 1);

                        // Map Select2 Ajax fields
                        const productIds = this.safeParse(btn.data('products'));
                        const categoryIds = this.safeParse(btn.data('categories'));
                        const userIds = this.safeParse(btn.data('users'));

                        this.fetchSelect2Labels($('#form-products'), '{{ route('products.search') }}',
                            productIds);
                        this.fetchSelect2Labels($('#form-categories'), '{{ route('categories.search') }}',
                            categoryIds);
                        this.fetchSelect2Labels($('#form-users'), '{{ route('customers.search') }}', userIds);
                    }
                });

                $('#form-discount-type').on('change', function() {
                    $('#maximum-discount-field').toggle($(this).val() === 'percentage');
                });

                $('#promo-code-form').on('submit', function(e) {
                    e.preventDefault();
                    const form = this;
                    $.ajax({
                        method: 'POST',
                        url: form.action,
                        data: new FormData(form),
                        processData: false,
                        contentType: false,
                        success: (response) => {
                            if (response.success) {
                                toastr.success('Success!');
                                bootstrap.Modal.getInstance(document.getElementById(
                                    'promoCodeModal')).hide();
                                CouponsDatatable.table.ajax.reload(null, false);
                            }
                        },
                        error: (xhr) => {
                            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                                // Show validation errors
                                const errors = xhr.responseJSON.errors;
                                let errorMessage = 'Validation Error:\n';
                                for (const field in errors) {
                                    errorMessage += errors[field].join('\n') + '\n';
                                }
                                toastr.error(errorMessage.trim());
                            } else {
                                toastr.error('Something went wrong!');
                            }
                        }
                    });
                });

                $(document).on('click', '.btn-delete', function(e) {
                    e.preventDefault();
                    const id = $(this).data('id');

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
                                url: '/admin/coupons/' + id,
                                type: 'POST',
                                data: {
                                    _method: 'DELETE',
                                    _token: '{{ csrf_token() }}'
                                },
                                success(res) {
                                    if (res.success) {
                                        toastr.success(res.message);
                                        CouponsDatatable.table.ajax.reload();
                                    } else {
                                        toastr.error(res.message);
                                    }
                                },
                                error() {
                                    toastr.error('Something went wrong!');
                                }
                            });
                        }
                    });
                });
            }
        };

        $(document).ready(() => CouponsDatatable.init());
    </script>
@endpush
