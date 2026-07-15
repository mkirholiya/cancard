@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0">Blog</h4>
                                    <div class="page-title-right">
                                        @can('admin.blog.create')
                                            <a href="{{ route('addnews') }}" class="btn btn-primary waves-effect waves-light">Add</a>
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
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>

                                            @foreach($news as $newsdetail)
                                            <tr>
                                                <td>{{ $newsdetail->title }}</td>
                                                <td>{{ $newsdetail->slug }}</td>
                                                <td>
                                                    @if($newsdetail->status)
                                                       <span class="badge bg-success">Active</span>
                                                     @else
                                                         <span class="badge bg-danger">Inactive</span>
                                                     @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        @can('admin.blog.edit')
                                                        <a href="{{ route('editnews',$newsdetail->id) }}" class="btn btn-success waves-effect waves-light btn-sm"><i class="icon-mdi-pencil"></i></a>
                                                        @endcan
                                                        @can('admin.blog.delete')
                                                        <a href="{{ route('deletenews',$newsdetail->id) }}" class="btn btn-danger waves-effect waves-light deleteaction btn-sm"><i class="icon-mdi-delete"></i></a>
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
