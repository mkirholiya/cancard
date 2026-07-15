@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Homepage Sliders</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h4 class="card-title mb-0">Slider List</h4>
                        <small class="text-muted">Drag cards to reorder</small>
                    </div>
                    <div id="homepage-slider-sortable-list" class="slider-sortable-list">
                        @forelse($sliders as $slider)
                            <div class="slider-item border p-3 mb-3 bg-white" data-id="{{ $slider->id }}">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <span class="slider-drag-handle text-muted mr-3" title="Drag to reorder">
                                            <i class="icon-mdi-drag-vertical font-size-22"></i>
                                        </span>
                                        <div>
                                            <h6 class="mt-2 ms-2 d-flex align-items-center gap-4">
                                                {{ $slider->title }}
                                                <span class="badge bg-{{ $slider->status ? 'success' : 'danger' }}">
                                                    {{ $slider->status ? 'Active' : 'Inactive' }}
                                                </span>
                                            </h6>

                                        </div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('edithomepageslider', $slider->id) }}" class="btn btn-success btn-sm waves-effect waves-light">
                                            <i class="icon-mdi-pencil"></i>
                                        </a>
                                        <a href="{{ route('deletehomepageslider', $slider->id) }}" class="btn btn-danger btn-sm waves-effect waves-light deleteaction">
                                            <i class="icon-mdi-delete"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted">No sliders found.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Add Homepage Slider</h4>

                    <form action="{{ route('addhomepageslider') }}" method="post" enctype="multipart/form-data" id="homepage-slider-form">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="title">Title</label>
                            <input name="title" type="text" class="form-control" id="title" value="{{ old('title') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="subtitle">Subtitle</label>
                            <textarea name="subtitle" class="form-control" id="subtitle" rows="3">{{ old('subtitle') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="button_text">Primary Button Text</label>
                            <input name="button_text" type="text" class="form-control" id="button_text" value="{{ old('button_text') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="button_link">Primary Button Link</label>
                            <input name="button_link" type="text" class="form-control" id="button_link" value="{{ old('button_link') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="secondary_button_text">Secondary Button Text</label>
                            <input name="secondary_button_text" type="text" class="form-control" id="secondary_button_text" value="{{ old('secondary_button_text') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="secondary_button_link">Secondary Button Link</label>
                            <input name="secondary_button_link" type="text" class="form-control" id="secondary_button_link" value="{{ old('secondary_button_link') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="desktop_image">Desktop Image</label>
                            <input class="form-control" type="file" id="desktop_image" name="desktop_image">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="mobile_image">Mobile Image (Optional)</label>
                            <input class="form-control" type="file" id="mobile_image" name="mobile_image">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="image_alt_text">Image Alt Text</label>
                            <input name="image_alt_text" type="text" class="form-control" id="image_alt_text" value="{{ old('image_alt_text') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="sort_order">Sort Order</label>
                            <input name="sort_order" type="number" min="0" class="form-control" id="sort_order" value="{{ old('sort_order', 0) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="status">Status</label>
                            <select class="form-select" name="status" id="status">
                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary w-md">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.slider-sortable-list .slider-item {
    transition: box-shadow 0.2s ease, transform 0.2s ease;
}

.slider-sortable-list .slider-item:hover {
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
}

.slider-drag-handle {
    cursor: grab;
}

.sortable-chosen .slider-drag-handle,
.sortable-ghost .slider-drag-handle {
    cursor: grabbing;
}
</style>
@endpush

@push('scripts')
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\HomepageSliderRequest', '#homepage-slider-form') !!}
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
const HomepageSliderList = {
    sortableInstance: null,
    previousOrder: [],

    init() {
        this.initSortable();
        this.bindDeleteConfirm();
    },

    initSortable() {
        const list = document.getElementById('homepage-slider-sortable-list');
        if (!list) {
            return;
        }

        this.sortableInstance = Sortable.create(list, {
            handle: '.slider-drag-handle',
            animation: 150,
            onStart: () => {
                this.previousOrder = this.getCurrentOrder(list);
            },
            onEnd: (event) => {
                if (event.oldIndex === event.newIndex) {
                    return;
                }

                const order = this.getCurrentOrder(list);

                Swal.fire({
                    title: 'Save new slider order?',
                    text: 'This will update slider sequence on homepage.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, save order',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (!result.isConfirmed) {
                        this.revertOrder();
                        return;
                    }

                    $.ajax({
                        url: @json(route('reorderhomepageslider')),
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            order
                        },
                        success: (response) => {
                            if (response.success) {
                                toastr.success(response.message || 'Order updated successfully.');
                                return;
                            }

                            toastr.error(response.message || 'Could not update order.');
                            this.revertOrder();
                        },
                        error: () => {
                            toastr.error('Could not update order.');
                            this.revertOrder();
                        }
                    });
                });
            }
        });
    },

    getCurrentOrder(list) {
        return [...list.querySelectorAll('.slider-item')]
            .map((item) => item.getAttribute('data-id'))
            .filter(Boolean);
    },

    revertOrder() {
        if (this.sortableInstance && this.previousOrder.length) {
            this.sortableInstance.sort(this.previousOrder, true);
        }
    },

    bindDeleteConfirm() {
        $(document).on('click', '.deleteaction', function (event) {
            event.preventDefault();
            const deleteUrl = $(this).attr('href');

            Swal.fire({
                title: 'Delete this slider?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = deleteUrl;
                }
            });
        });
    }
};

$(() => HomepageSliderList.init());
</script>
@endpush
