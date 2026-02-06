@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Product</h4>

                <div class="page-title-right">
                    @can('admin.products.create')
                        <a href="{{ route('addproduct') }}" class="btn btn-primary waves-effect waves-light">
                            Add New
                        </a>
                    @endcan
                    @can('admin.products.export')
                        <a href="{{ route('exportproducts') }}" class="btn btn-primary waves-effect waves-light">
                            Export All
                        </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-2">
                            <label class="form-label mb-1">Status</label>
                            <select class="form-select" id="status-filter">
                                <option value="all">All Status</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label mb-1">Date Range</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="start-date" placeholder="Start Date" readonly>
                                <span class="input-group-text bg-white">to</span>
                                <input type="text" class="form-control" id="end-date" placeholder="End Date" readonly>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label mb-1">Category</label>
                            <select class="form-select select2-single"  id="category-filter" placeholder="All Categories">
                                <option value="all">All Categories</option>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3" id="subcategory-wrapper" style="display: none;">
                            <label class="form-label mb-1">Subcategory</label>
                            <select class="form-select" id="subcategory-filter">
                                <option value="all">All Subcategories</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">


                        <div class="col-md-3 d-flex align-items-end">
                            <button type="button" class="btn btn-primary px-4 me-2" id="filter-btn">Filter</button>
                            <button type="button" class="btn btn-secondary px-4" id="reset-filters">Reset</button>
                        </div>
                    </div>
                    <table id="bootstrap-datatable" class="table table-bordered dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Slug</th>
                                <th>Price</th>
                                <th>Category</th>
                                <th>Created At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const RequestTable = {
        table: null,

        init() {
            this.initTable();
            this.bindEvents();
            this.setDatePicker();
        },

        initTable() {
            this.table = $('#bootstrap-datatable').DataTable({
                processing: true,
                serverSide: true,

                ajax: {
                    url: "{{ route('allproduct') }}",
                    data: d => {
                        d.status = $('#status-filter').val();
                        d.start_date = $('#start-date').val();
                        d.end_date = $('#end-date').val();
                        d.category = $('#category-filter').val();
                        d.subcategory = $('#subcategory-filter').val();
                    }
                },

                columns: [
                    { data: 'productname', name: 'productname' },
                    { data: 'slug', name: 'slug' },
                    { data: 'price', name: 'price' },
                    { data: 'category', name: 'category' },
                    { data: 'created_at', render: d => d || '' },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ],

                order: [[0, 'asc']],

                pageLength: {{ config('app.pagination_size') }},
                responsive: true,

                language: {
                    paginate: {
                        previous: "<i class='mdi mdi-chevron-left'>",
                        next: "<i class='mdi mdi-chevron-right'>"
                    }
                },

                drawCallback() {
                    $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
                }
            });
        },

        bindEvents() {
            $('#filter-btn').on('click', () => this.table.draw());

            $('#reset-filters').on('click', () => {
                $('#status-filter').val('all');
                $('#start-date').val('');
                $('#end-date').val('');
                $('#category-filter').val('all').trigger('change');
                $('#subcategory-filter').val('all');
                $('#subcategory-wrapper').hide();
                this.table.search('').draw();
            });

            $(document).on('click', '.deleteaction', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You can't undo this.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it'
                }).then(result => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: 'POST',
                            url: '/admin/product/delete/' + $(this).data('id'),
                            data: {
                                _method: 'DELETE',
                                _token: '{{ csrf_token() }}'
                            },
                            success: data => {
                                if (data.success) {
                                    toastr.success(data.message);
                                    RequestTable.table.draw();
                                } else {
                                    toastr.error(data.message);
                                }
                            }
                        });
                    }
                });
            });

            $('#category-filter').on('change', function () {
                const category = this.value;
                const $wrapper = $('#subcategory-wrapper');
                const $subcategory = $('#subcategory-filter');

                const hideWrapper = () => $wrapper.hide();
                const showWrapper = () => $wrapper.show();

                $subcategory.empty();
                if (!category || category === 'all') return hideWrapper();

                $.get(`/admin/category/subcategories/${category}`, subcategories => {
                    if (!subcategories.length) return hideWrapper();

                    showWrapper();
                    $subcategory.html(
                        '<option value="">Select Subcategory</option>' +
                        subcategories
                            .map(sc => `<option value="${sc.id}">${sc.name}</option>`)
                            .join('')
                    );
                });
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

    $(function() {
        RequestTable.init();
    });
</script>
@endpush
