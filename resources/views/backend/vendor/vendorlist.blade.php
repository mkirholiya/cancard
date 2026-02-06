@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Vendors</h4>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-lg-8 col-12">
                                <div class="card">
                                    <div class="card-body">

                                        <div class="table-responsive">
                                            <table id="datatable" class="table table-bordered dt-responsive nowrap w-100">
                                                <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Details</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($vendors as $vendor)
                                                <tr>
                                                    <td>{{ $vendor->vendorname }}</td>
                                                    <td>{{ $vendor->vendorinfo }}</td>
                                                    <td>
                                                        <div class="d-flex flex-column flex-sm-row gap-2">
                                                            @can('admin.vendors.edit')
                                                                <a href="{{ route('editvendor',$vendor->id) }}" class="btn btn-success btn-sm waves-effect waves-light"><i class="mdi mdi-pencil font-size-16"></i></a>
                                                            @endcan
                                                            @can('admin.vendors.delete')
                                                                <a href="{{ route('deletevendor',$vendor->id) }}" class="btn btn-danger btn-sm waves-effect waves-light deleteaction"><i class="mdi mdi-delete font-size-16"></i></a>
                                                            @endcan
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>
                            </div> <!-- end col -->
                            @can('admin.vendors.create')
                            <div class="col-lg-4 col-12 mt-3 mt-lg-0">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Add Vendor</h4>

                                        <form action="{{ route('addvendor') }}" method="post">
                                            @csrf
                                            <div class="mb-3">
                                                <label for="vendorname" class="form-label">Name</label>
                                                <input name="vendorname" type="text" class="form-control" id="vendorname">
                                                @error('vendorname')
                                                    <span class="input-invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label for="vendorinfo" class="form-label">Details</label>
                                                <input name="vendorinfo" type="text" class="form-control" id="vendorinfo">
                                                @error('vendorinfo')
                                                    <span class="input-invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>

                                            <div>
                                                <button type="submit" class="btn btn-primary w-md">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div> <!-- end col -->
                            @endcan
                        </div> <!-- end row -->

</div>

@endsection
