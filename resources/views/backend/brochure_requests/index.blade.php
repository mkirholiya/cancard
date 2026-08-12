@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Brochure Requests</h4>

                @can('admin.brochure-requests.export')
                <div class="page-title-right">
                    <a href="{{ route('admin.brochure.requests.export') }}" class="btn btn-primary waves-effect waves-light">
                        <i class="icon-mdi-download me-1"></i> Export All
                    </a>
                </div>
                @endcan
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <table id="brochure-requests-table" class="table table-bordered dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Company</th>
                                <th>Phone</th>
                                <th>Lang</th>
                                <th>Requested At</th>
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
$(function() {
    var table = $('#brochure-requests-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.brochure.requests') }}",
        columns: [
            { data: 'id', name: 'id' },
            { data: 'product', name: 'product' },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'company_name', name: 'company_name' },
            { data: 'contact_no', name: 'contact_no' },
            { data: 'lang', name: 'lang' },
            { data: 'created_at', name: 'created_at' },
            {
                data: 'actions',
                name: 'actions',
                orderable: false,
                searchable: false
            }
        ],
        order: [[0, 'desc']],
        pageLength: 25,
        responsive: true,
        language: {
            paginate: {
                previous: "<i class='icon-mdi-chevron-left'>",
                next: "<i class='icon-mdi-chevron-right'>"
            }
        },
        drawCallback: function() {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
        }
    });

    $(document).on('click', '.delete-lead', function(e) {
        var id = $(this).data('id');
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
                    url: "{{ url('admin/brochure-requests') }}/" + id,
                    type: "DELETE",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            table.draw();
                        }
                    }
                });
            }
        });
    });
});
</script>
@endpush
