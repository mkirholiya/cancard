@extends('admin.adminmaster')

@section('admincontent')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Category</h4>
                    <div class="page-title-right">
                        @can('admin.productcategories.create')
                            <a href="{{ route('addcategory') }}" class="btn btn-primary waves-effect waves-light">Add Category</a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Details</th>
                                    <th>Parent Category</th>
                                    <th>Applications</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $parentcategories = $categories;
                                @endphp
                                @foreach ($categories as $category)
                                    <tr>
                                        <td>{{ $category->name }}</td>
                                        <td>{{ $category->slug }}</td>
                                        <td>
                                            @if ($category->parentid == null)
                                                -
                                            @else
                                                @foreach ($parentcategories as $parentcategory)
                                                    @if ($category->parentid == $parentcategory->id)
                                                        {{ $parentcategory->name }}
                                                    @endif
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            @if (!empty($category->applications))
                                                @php
                                                    $applicationIds = explode(',', $category->applications);
                                                @endphp
                                                @foreach ($applicationIds as $appId)
                                                    @if (isset($applications[$appId]))
                                                        <span class="badge bg-soft-primary text-primary">{{ $applications[$appId] }}</span>
                                                    @endif
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            @if ($category->status)
                                                <span class="badge bg-soft-success text-success">Active</span>
                                            @else
                                                <span class="badge bg-soft-danger text-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                @canany(['admin.productcategories.edit', 'admin.productcategories.show'])
                                                    <a href="{{ route('editcategory', $category->id) }}" class="btn btn-sm btn-success">
                                                        <i class="icon-mdi-pencil"></i>
                                                    </a>
                                                @endcanany
                                                @can('admin.productcategories.delete')
                                                    <a href="{{ route('deletecategory', $category->id) }}"
                                                        class="btn btn-sm btn-danger deleteaction">
                                                        <i class="icon-mdi-delete"></i>
                                                    </a>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div>
@endsection
