@extends('layouts.frontend')

@section('title', 'Custom Engraved & Durable ID Tags | Cancard')

@section('metakeywords', '')

@section('description', 'Shop durable metal tags at Cancard. Custom engraved stainless steel, aluminum & brass tags for industrial, asset tracking, pet ID & labeling solutions.')

@section('sharingmetatag', '')

@section('banner_image', isset($categorydetail) && $categorydetail->banner ? asset('storage/uploads/categorybanner/' . $categorydetail->banner) : asset('storage/uploads/categorybanner/ci1720303190517515.jpg'))

@section('content')
    <!-- Loading Spinner with Backdrop -->
    <div id="loadingSpinner" class="d-none position-fixed" style="top: 0; left: 0; width: 100%; height: 100%; z-index: 9999;">
        <div class="modal-backdrop show" style="background-color: rgba(255, 255, 255, 0.5);"></div>
        <div class="d-flex justify-content-center align-items-center" style="height: 100%;">
            <div class="spinner-border text-primary" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
    </div>
    @php
        $bannerImage = isset($categorydetail) && $categorydetail->banner ? asset('storage/uploads/categorybanner/' . $categorydetail->banner) : asset('storage/uploads/categorybanner/ci1720303190517515.jpg');
        $categoryName = isset($categorydetail) ? $categorydetail->name : 'Metal Tags';
    @endphp
    <section class="hero-banner text-white" style="background: linear-gradient(rgba(0,0,0,.5), rgba(0,0,0,.5)),
        url('{{ $bannerImage }}');
        background-size: cover;
        background-position: center;
        min-height: 228px;">
        <div class="container h-100 d-flex flex-column justify-content-center">
            @include('frontend.body.breadcrumbs', ['categorydetail' => $categorydetail ?? (object) ['name' => 'Metal Tags']])
            <h1 class="font-weight-bold mb-0">{{ $categoryName }}</h1>
        </div>
    </section>
    <div class="container py-4" id="product-listing">
        @include('partials.frontend.metaltags')
    </div>
@endsection
@push('scripts')
<script>
let MetalTagsFilter = {

    init() {
        this.handleClearFilters();
        this.handleSortChange();
        this.handlePerPageChange();
        this.handleFilterChange();
        this.handlePagination();
        this.handleFavoriteToggle();
        this.handleSelectAll();
    },

    showLoader(show = true) {
        if (show) {
            $('#loadingSpinner').removeClass('d-none');
        } else {
            $('#loadingSpinner').addClass('d-none');
        }
    },

    submitFilters(url = null) {
        this.showLoader();

        $.ajax({
            url: url ?? $('#metalTagsFilterForm').attr('action'),
            type: 'GET',
            data: $('#metalTagsFilterForm').serialize()
        })
        .done(function(response) {
            if(response.html) {
                $('#product-listing').html(response.html);
            }
        })
        .fail(function(xhr){
            console.log(xhr.responseText);
        })
        .always(() => this.showLoader(false));
    },

    handleClearFilters() {
        $(document).on('click','#clearAllFilters',() => {
            $('#metalTagsFilterForm')[0].reset();
            $('#metalTagsFilterForm input[type="checkbox"]').prop('checked', false);
            this.submitFilters();
        });
    },

    handleSortChange() {
        $(document).on('change','#sortorder',() => {
            this.submitFilters();
        });
    },

    handlePerPageChange() {
        $(document).on('change','#per_page',() => {
            this.submitFilters();
        });
    },

    handleFilterChange() {
        $(document).on('change', '.item-checkbox', (e) => {
            const $item = $(e.currentTarget);
            const filterType = $item.data('filter-type');

            // uncheck 'All' when any individual checkbox changes
            const $allCheckbox = $(`.select-all-checkbox[data-filter-type="${filterType}"]`);
            const totalItems = $(`input[name="${filterType}[]"]:not(.select-all-checkbox)`).length;
            const checkedItems = $(`input[name="${filterType}[]"]:not(.select-all-checkbox):checked`).length;

            // if all items are checked, check 'All' box
            $allCheckbox.prop('checked', totalItems === checkedItems);

            this.submitFilters();
        });
    },

    handlePagination() {
        $(document).on('click','.pagination a', (e) => {
            e.preventDefault();
            const url = $(e.currentTarget).attr('href');
            this.submitFilters(url);
        });
    },

    handleFavoriteToggle() {
        $(document).on('click','.toggle-favorite', (e) => {
            e.preventDefault();

            @if (!auth()->check())
                return toastr.error('Please login to add items to favorites');
            @endif

            const $button = $(e.currentTarget);
            const $icon = $button.find('.favorite-icon');
            const productId = $button.data('product');
            const isAdding = !$icon.hasClass('fas');
            const url = (isAdding ? '/favorite/add/' : '/favorite/remove/') + productId;

            $.post(url, { _token:'{{ csrf_token() }}' })
            .done(function(res){
                if(!res.success) return;
                $icon.toggleClass('fas far text-danger');
                toastr.success(isAdding ? 'Product added to favorites' : 'Product removed from favorites');
            })
            .fail(function(){
                toastr.error('Favorite action failed');
            });

        });
    },

    handleSelectAll() {
        $(document).on('change', '.select-all-checkbox', (e) => {
            const $allCheckbox = $(e.currentTarget);
            const filterType = $allCheckbox.data('filter-type');
            const checked = $allCheckbox.is(':checked');

            // check/uncheck all individual items
            $(`input[name="${filterType}[]"]:not(.select-all-checkbox)`).prop('checked', checked);

            if (checked) {
                // Get comma-separated values from data-value attribute
                const allValues = $allCheckbox.data('value');
                if (allValues && allValues.includes(',')) {
                    // Create form data with individual parameters
                    let formData = $('#metalTagsFilterForm').serialize();

                    // Remove existing filter parameters for this type
                    formData = formData.replace(new RegExp(`${filterType}\\[\\]=[^&]*&?`, 'g'), '');
                    formData = formData.replace(/&$/, '');

                    // Split comma-separated values and add as individual parameters
                    allValues.split(',').forEach(function(value) {
                        if (value && value.trim() !== '') {
                            formData += (formData ? '&' : '') + `${filterType}[]=` + encodeURIComponent(value.trim());
                        }
                    });

                    // Submit with custom form data
                    this.submitFiltersWithCustomData(formData);
                } else {
                    this.submitFilters();
                }
            } else {
                this.submitFilters();
            }
        });
    },

    submitFiltersWithCustomData(formData) {
        this.showLoader();

        $.ajax({
            url: $('#metalTagsFilterForm').attr('action'),
            type: 'GET',
            data: formData
        })
        .done(function(response) {
            if(response.html) {
                $('#product-listing').html(response.html);
            }
        })
        .fail(function(xhr){
            console.log(xhr.responseText);
        })
        .always(() => this.showLoader(false));
    },
};

$(function(){
    MetalTagsFilter.init();
});
</script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ mix('css/subcategorydetailnew.css') }}">
    <style>
        nav[aria-label="breadcrumb"] a,
        .breadcrumb-item.active,
        .breadcrumb-item + .breadcrumb-item::before {
            color: #fff !important;
        }
        .hero-banner {
            display: flex;
            align-items: center;
        }
        nav .breadcrumb {
            margin-bottom: 0;
        }

        .metal-tags-listing .metal-tags-toolbar {
            border: 1px solid #e9ecf3;
        }
        .metal-tags-listing .metal-tag-product-card {
            border-radius: 14px;
            border: 1px solid #e9ecf3;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }
        .metal-tags-listing .metal-tag-product-card:hover {
            box-shadow: 0 8px 24px rgba(9, 88, 163, 0.08) !important;
            transform: translateY(-2px);
        }
        .metal-tags-listing .metal-tag-product-card__media {
            border: 1px solid #eef1f6;
        }
        .metal-tags-listing .metal-tag-stock-ribbon {
            position: absolute;
            top: 8px;
            right: 8px;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.95);
        }
    </style>
@endpush
