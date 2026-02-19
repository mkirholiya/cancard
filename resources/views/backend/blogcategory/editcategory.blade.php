@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Category</h4>
                                    <div class="page-title-right">
                                        <a href="{{ route('addcategory') }}" class="btn btn-primary waves-effect waves-light">Add Category</a>
                                        <a href="{{ route('allcategory') }}" class="btn btn-primary waves-effect waves-light">View All Category</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Edit Category</h4>

                                        <form action="{{ route('updateblogcategory',$category->id) }}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="id" value="{{$category->id}}"/>
                                            <input type="hidden" name="oldimage" value="{{$category->categoryimage}}"/>
                                            <input type="hidden" name="oldbanner" value="{{$category->banner}}"/>
                                            <div class="row">

                                                <div class="col-md-5">
                                                    <div class="mb-3">
                                                        <label for="categoryname" class="form-label">Name</label>
                                                        <input name="title" type="text" class="form-control" id="categoryname" value="{{ $category->title}}">
                                                        @error('title')
                                                            <span class="input-invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-5">
                                                    <div class="mb-3">
                                                        <label for="slug" class="form-label">Slug</label>
                                                        <input name="slug" type="text" class="form-control" id="slug" value="{{ $category->slug}}">
                                                        @error('slug')
                                                            <span class="input-invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="status" class="form-label">Status</label>
                                                        <select id="catstatus" class="form-select" name="status">
                                                            <option value="Active" {{ $category->status == 'Active' ? 'selected' : '' }}>Active</option>
                                                            <option value="Inactive" {{ $category->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>

                                                        </select>
                                                        @error('status')
                                                            <span class="input-invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12 ">
                                                    <div class="mb-3">
                                                        <label>Short Description</label>
                                                        <input name="shortdescription" type="text" class="form-control" value="{{ $category->shortdescription}}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12 ">
                                                    <div class="mb-3">
                                                        <label>Description</label>
                                                        <textarea type="text" name="description" id="description" class="form-control" placeholder="Description">{{ $category->description}}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="categoryimage" class="form-label">Image</label>
                                                            <input class="form-control" type="file" id="categoryimage" name="categoryimage">
                                                        </div>
                                                        <div class="mb-3">
                                                            <?php  $exists = Storage::disk('public')->exists('/uploads/category/'.$category->categoryimage);?>
                                                            @if($exists && $category->categoryimage!=NULL)
                                                                <img src="{{ asset('storage/uploads/category/'.$category->categoryimage) }}" width="" height="150"/>
                                                                <div class="mt-2">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="checkbox" name="remove_categoryimage" id="remove_categoryimage" value="1">
                                                                        <label class="form-check-label" for="remove_categoryimage">
                                                                            Remove Image
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            @else

                                                            @endif
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="categoryimagealttext" class="form-label">Image Alt Text</label>
                                                            <input name="categoryimagealttext" type="text" class="form-control" id="categoryimagealttext" value="{{$category->categoryimagealttext}}">
                                                            @error('categoryimagealttext')
                                                                <span class="input-invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                </div>
                                                <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="banner" class="form-label">Banner Image</label>
                                                            <input class="form-control" type="file" id="banner" name="banner">
                                                        </div>
                                                        <div class="mb-3">
                                                            <?php  $exists = Storage::disk('public')->exists('/uploads/categorybanner/'.$category->banner);?>
                                                            @if($exists && $category->banner!=NULL)
                                                                <img src="{{ asset('storage/uploads/categorybanner/'.$category->banner) }}" width="" height="150"/>
                                                            @else

                                                            @endif
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="banneralttext" class="form-label">Banner Alt Text</label>
                                                            <input name="banneralttext" type="text" class="form-control" id="banneralttext" value="{{$category->banneralttext}}">
                                                            @error('banneralttext')
                                                                <span class="input-invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="metatitle" class="form-label">Meta Title</label>
                                                                <input name="metatitle" type="text" class="form-control" id="metatitle" value="{{$category->metatitle}}">
                                                                @error('metatitle')
                                                                    <span class="input-invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="metakeywords" class="form-label">Meta Keywords</label>
                                                                <input name="metakeywords" type="text" class="form-control" id="metakeywords" value="{{$category->metakeywords}}">
                                                                @error('metakeywords')
                                                                    <span class="input-invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="mb-3">
                                                                <label for="metadescription" class="form-label">Meta Description</label>
                                                                <textarea name="metadescription" id="metadescription" class="form-control" placeholder="Description">{{$category->metadescription}}</textarea>
                                                                @error('metadescription')
                                                                    <span class="input-invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                            <div>
                                                <button type="submit" class="btn btn-primary w-md">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->

</div>
@endsection
