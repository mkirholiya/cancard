@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Homepage Sliders</h4>
                <div class="page-title-right">
                    <a href="{{ route('allhomepagesliders') }}" class="btn btn-primary waves-effect waves-light">View All Sliders</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Edit Homepage Slider</h4>

                    <form action="{{ route('updatehomepageslider', $slider->id) }}" method="post" enctype="multipart/form-data" id="homepage-slider-form">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="title">Title</label>
                                    <input name="title" type="text" class="form-control" id="title" value="{{ old('title', $slider->title) }}">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="subtitle">Subtitle</label>
                            <textarea name="subtitle" class="form-control" id="subtitle" rows="3">{{ old('subtitle', $slider->subtitle) }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="button_text">Primary Button Text</label>
                                    <input name="button_text" type="text" class="form-control" id="button_text" value="{{ old('button_text', $slider->button_text) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="button_link">Primary Button Link</label>
                                    <input name="button_link" type="text" class="form-control" id="button_link" value="{{ old('button_link', $slider->button_link) }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="secondary_button_text">Secondary Button Text</label>
                                    <input name="secondary_button_text" type="text" class="form-control" id="secondary_button_text" value="{{ old('secondary_button_text', $slider->secondary_button_text) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="secondary_button_link">Secondary Button Link</label>
                                    <input name="secondary_button_link" type="text" class="form-control" id="secondary_button_link" value="{{ old('secondary_button_link', $slider->secondary_button_link) }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="desktop_image">Desktop Image</label>
                                    <input class="form-control" type="file" id="desktop_image" name="desktop_image">
                                    @if(!empty($slider->desktop_image))
                                        <div class="mt-2">
                                            <img src="{{ Storage::disk()->url($slider->desktop_image) }}" alt="{{ $slider->image_alt_text ?: $slider->title }}" height="100">
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="mobile_image">Mobile Image</label>
                                    <input class="form-control" type="file" id="mobile_image" name="mobile_image">
                                    @if(!empty($slider->mobile_image))
                                        <div class="mt-2">
                                            <img src="{{ Storage::disk()->url($slider->mobile_image) }}" alt="{{ $slider->image_alt_text ?: $slider->title }}" height="100">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="image_alt_text">Image Alt Text</label>
                                    <input name="image_alt_text" type="text" class="form-control" id="image_alt_text" value="{{ old('image_alt_text', $slider->image_alt_text) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label d-block" for="status_switch">Status</label>
                                    <input type="hidden" name="status" id="status_value" value="{{ old('status', (string) $slider->status) == '1' ? '1' : '0' }}">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="status_switch" {{ old('status', (string) $slider->status) == '1' ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="status_switch">Active</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <button type="submit" class="btn btn-primary w-md">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- jquery validate --}}
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\HomepageSliderRequest', '#homepage-slider-form') !!}

<script>
const HomepageSliderEdit = {
  init() {
    this.bindStatusSwitch();
  },

  bindStatusSwitch() {
    const $statusSwitch = $('#status_switch');
    const $statusValue = $('#status_value');

    if ($statusSwitch.length && $statusValue.length) {
      $statusValue.val($statusSwitch.is(':checked') ? '1' : '0');

      $statusSwitch.on('change', function () {
        $statusValue.val($(this).is(':checked') ? '1' : '0');
      });
    }
  }
};

$(() => HomepageSliderEdit.init());
</script>
@endpush
