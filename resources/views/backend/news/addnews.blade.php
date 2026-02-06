@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Blog</h4>
                <div class="page-title-right">
                    <a href="{{ route('allnews') }}" class="btn btn-primary waves-effect waves-light">View All</a>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Add Blog</h4>

                    <form action="{{ route('storenews') }}" method="post" enctype="multipart/form-data" id="blog-form">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                    <input name="title" type="text" class="form-control" id="newstitle" value="{{ old('title') }}">
                                    @error('title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                                    <input name="slug" type="text" class="form-control" id="slug" value="{{ old('slug') }}">
                                    @error('slug')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                                    <select id="category_id" class="form-select" name="category_id">
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="bannerimage" class="form-label">Featured Image</label>
                                    <input class="form-control" type="file" id="bannerimage" name="bannerimage">
                                    @error('bannerimage')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="bannerimagealttext" class="form-label">Image Alt Text</label>
                                    <input name="bannerimagealttext" type="text" class="form-control" id="bannerimagealttext" value="{{ old('bannerimagealttext') }}">
                                    @error('bannerimagealttext')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="description" class="form-label">Content <span class="text-danger">*</span></label>
                                    <textarea name="description" id="description" class="form-control tinymce-editor" rows="10">{{ old('description') }}</textarea>
                                    @error('description')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="metatitle" class="form-label">Meta Title</label>
                                    <input name="metatitle" type="text" class="form-control" id="metatitle" value="{{ old('metatitle') }}" placeholder="Meta title for SEO">
                                    @error('metatitle')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="metakeywords" class="form-label">Meta Keywords</label>
                                    <input name="metakeywords" type="text" class="form-control" id="metakeywords" value="{{ old('metakeywords') }}" placeholder="Keyword1, Keyword2, Keyword3">
                                    @error('metakeywords')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="metadescription" class="form-label">Meta Description</label>
                                    <textarea name="metadescription" id="metadescription" class="form-control" rows="3" placeholder="Meta description for SEO">{{ old('metadescription') }}</textarea>
                                    @error('metadescription')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="markup" class="form-label">Schema Markup</label>
                                    <textarea name="markup" id="markup" class="form-control" rows="4" placeholder="JSON-LD Schema Markup">{{ old('markup') }}</textarea>
                                    @error('markup')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status1" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select id="status1" class="form-select" name="status">
                                        <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary w-md">Save News</button>
                            <a href="{{ route('allnews') }}" class="btn btn-secondary ms-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- Laravel JS Validation -->
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\BlogRequest', '#blog-form') !!}


<!-- TinyMCE JS -->
<script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
<!-- init js -->
<script>
    $(document).ready(function() {
        // Generate slug from title
        $('#newstitle').on('keyup', function() {
            var title = $(this).val();
            if (title) {
                $.ajax({
                    url: '{{ route("checknewsslug") }}',
                    type: 'GET',
                    data: { title: title },
                    success: function(response) {
                        $('#slug').val(response.slug);
                    }
                });
            }
        });

        // Initialize TinyMCE
        tinymce.init({
            selector: '#description',
            height: 500,
            plugins: [
                'advlist autolink lists link image charmap',
                'searchreplace wordcount visualblocks visualchars fullscreen',
                'insertdatetime media nonbreaking save table contextmenu directionality',
                'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc'
            ],
            toolbar1: 'undo redo | insert | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media | forecolor backcolor | code',
            toolbar2: '',
            image_advtab: true,
            relative_urls: false,
            remove_script_host: false,
            convert_urls: true,
            file_picker_callback: function (callback, value, meta) {
                let x = window.innerWidth || document.documentElement.clientWidth;
                let y = window.innerHeight || document.documentElement.clientHeight;

                let type = meta.filetype === 'image' ? 'Images' : 'Files';
                let url  = '/laravel-filemanager-new?editor=tinymce5&type=' + type;

                tinymce.activeEditor.windowManager.openUrl({
                    url: url,
                    title: 'File Manager',
                    width: x * 0.8,
                    height: y * 0.8,
                    onMessage: function (api, message) {
                        callback(message.content);
                        api.close();
                    }
                });
            },
            setup: function (editor) {
                editor.on('change', function () {
                    editor.save();
                });
            }
        });
    });
</script>
@endpush

@push('styles')
<style>
    .tox-tinymce {
        border-radius: 0.25rem !important;
    }
    .tox .tox-statusbar {
        border-top: 1px solid #e9ecef !important;
    }
</style>
@endpush

@endsection
