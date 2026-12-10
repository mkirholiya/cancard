@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Edit Blog Post</h4>
                <div class="page-title-right">
                    @can('admin.blog.create')
                        <a href="{{ route('addnews') }}" class="btn btn-primary waves-effect waves-light">Add New</a>
                    @endcan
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
                    <h4 class="card-title mb-4">Edit Blog Post</h4>
                    <form action="{{ route('updatenews', $news->id) }}" method="post" enctype="multipart/form-data" id="blog-form">
                        @csrf
                        <input type="hidden" name="id" value="{{ $news->id }}" />
                        <input type="hidden" name="oldimage" value="{{ $news->bannerimage }}" />

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                    <input name="title" type="text" class="form-control" id="newstitle" value="{{ old('title', $news->title) }}">
                                    @error('title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                                    <input name="slug" type="text" class="form-control" id="slug" value="{{ old('slug', $news->slug) }}">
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
                                            <option value="{{ $category->id }}" {{ (old('category_id', $news->category_id) == $category->id) ? 'selected' : '' }}>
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
                                    @if($news->bannerimage)
                                        <?php $exists = Storage::disk()->exists('/uploads/news/' . $news->bannerimage); ?>
                                        @if($exists)
                                            <div class="mt-2">
                                                <img src="{{ Storage::disk()->url('uploads/news/' . $news->bannerimage) }}"
                                                     alt="{{ $news->bannerimagealttext }}"
                                                     class="img-thumbnail"
                                                     style="max-height: 150px;">
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="bannerimagealttext" class="form-label">Image Alt Text</label>
                                    <input name="bannerimagealttext" type="text" class="form-control"
                                           id="bannerimagealttext" value="{{ old('bannerimagealttext', $news->bannerimagealttext) }}">
                                    @error('bannerimagealttext')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="description" class="form-label">Content <span class="text-danger">*</span></label>
                                    <textarea name="description" id="description" class="form-control tinymce-editor" rows="10">{{ old('description', $news->description) }}</textarea>
                                    @error('description')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="metatitle" class="form-label">Meta Title</label>
                                    <input name="metatitle" type="text" class="form-control" id="metatitle"
                                           value="{{ old('metatitle', $news->metatitle) }}" placeholder="Meta title for SEO">
                                    @error('metatitle')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="metakeywords" class="form-label">Meta Keywords</label>
                                    <input name="metakeywords" type="text" class="form-control" id="metakeywords"
                                           value="{{ old('metakeywords', $news->metakeywords) }}" placeholder="Keyword1, Keyword2, Keyword3">
                                    @error('metakeywords')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="metadescription" class="form-label">Meta Description</label>
                                    <textarea name="metadescription" id="metadescription" class="form-control"
                                              rows="3" placeholder="Meta description for SEO">{{ old('metadescription', $news->metadescription) }}</textarea>
                                    @error('metadescription')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="markup" class="form-label">Schema Markup</label>
                                    <textarea name="markup" id="markup" class="form-control"
                                              rows="4" placeholder="JSON-LD Schema Markup">{{ old('markup', $news->markup) }}</textarea>
                                    @error('markup')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status1" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select id="status1" class="form-select" name="status">
                                        <option value="1" {{ old('status', $news->status) == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $news->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary w-md">Update Post</button>
                            <a href="{{ route('allnews') }}" class="btn btn-secondary ms-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div> <!-- end col -->
    </div> <!-- end row -->
</div>

@push('scripts')
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\BlogRequest', '#blog-form') !!}

<!-- TinyMCE 5.7.1 -->
<script src="https://cdn.tiny.cloud/1/ltdiub16dbde6qwwdlx5dmk6sf4nef0j8q3nri8ns9pepvqa/tinymce/5.7.1/tinymce.min.js" referrerpolicy="origin"></script>
<!-- Laravel File Manager -->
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

        tinymce.init({
            selector: '#description',
            height: 500,
            plugins: [
                'advlist autolink lists link image charmap',
                'searchreplace wordcount visualblocks visualchars fullscreen',
                'insertdatetime media nonbreaking save table contextmenu directionality',
                'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc code'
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
    .img-thumbnail {
        padding: 0.25rem;
        background-color: #fff;
        border: 1px solid #dee2e6;
        border-radius: 0.25rem;
        max-width: 100%;
        height: auto;
    }
</style>
@endpush

@endsection
