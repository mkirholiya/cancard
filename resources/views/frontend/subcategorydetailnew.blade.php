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
        min-height: 148px;">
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

        /* =========================================================
           TOP TOOLBAR (Results count, Show & Sort by)
           ========================================================= */
        .metal-tags-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px 20px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 20px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .metal-tags-toolbar__count {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            color: #475569;
        }

        .metal-tags-toolbar__count-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eef5fc;
            color: #0958a3;
            font-weight: 700;
            font-size: 0.88rem;
            padding: 4px 12px;
            border-radius: 9999px;
            border: 1px solid #d4e4f7;
            letter-spacing: 0.2px;
        }

        .metal-tags-toolbar__count-badge svg {
            color: #0958a3;
        }

        .metal-tags-toolbar__count-text {
            font-size: 0.88rem;
            font-weight: 500;
            color: #64748b;
        }

        .metal-tags-toolbar__controls {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .metal-tags-toolbar__control-group {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .metal-tags-toolbar__label {
            font-size: 0.84rem;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 0;
            white-space: nowrap;
        }

        .metal-tags-toolbar__select-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
        }

        .metal-tags-toolbar__select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 6px 32px 6px 12px;
            font-size: 0.84rem;
            font-weight: 600;
            color: #1e293b;
            cursor: pointer;
            transition: all 0.2s ease;
            outline: none;
            line-height: 1.4;
        }

        .metal-tags-toolbar__select:hover {
            border-color: #0958a3;
            background: #ffffff;
        }

        .metal-tags-toolbar__select:focus {
            border-color: #0958a3;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(9, 88, 163, 0.12);
        }

        .metal-tags-toolbar__select--sort {
            min-width: 175px;
        }

        .metal-tags-toolbar__select-arrow {
            position: absolute;
            right: 10px;
            pointer-events: none;
            color: #64748b;
            transition: transform 0.2s ease;
        }

        /* =========================================================
           SIDEBAR FILTERS
           ========================================================= */
        .metal-tags-sidebar {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04) !important;
            position: sticky;
            top: 90px;
            z-index: 10;
        }

        .metal-tags-sidebar__header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 16px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .metal-tags-sidebar__icon-wrap {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            background: #e0edfb;
            color: #0958a3;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .metal-tags-sidebar__title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.01em;
            margin: 0;
        }

        .metal-tags-sidebar__clear-btn {
            font-size: 0.74rem;
            font-weight: 600;
            color: #64748b;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 4px 10px;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.18s ease;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .metal-tags-sidebar__clear-btn:hover {
            color: #dc2626;
            border-color: #fca5a5;
            background: #fef2f2;
            text-decoration: none;
            box-shadow: 0 2px 4px rgba(220, 38, 38, 0.1);
        }

        .metal-tags-sidebar__clear-btn svg {
            transition: transform 0.25s ease;
        }

        .metal-tags-sidebar__clear-btn:hover svg {
            transform: rotate(-45deg);
        }

        .metal-tags-sidebar__body {
            padding: 14px 14px !important;
            max-height: calc(100vh - 150px);
            overflow-y: auto;
        }

        .metal-tags-sidebar__body::-webkit-scrollbar {
            width: 4px;
        }
        .metal-tags-sidebar__body::-webkit-scrollbar-track {
            background: #f8fafc;
        }
        .metal-tags-sidebar__body::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .metal-tags-sidebar__body::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .metal-tags-filter-group {
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 14px;
            margin-bottom: 14px;
        }

        .metal-tags-filter-group:last-child {
            border-bottom: none;
            padding-bottom: 0;
            margin-bottom: 0;
        }

        .metal-tags-filter-group__header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
            padding: 0 2px;
        }

        .metal-tags-filter-group__title {
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .metal-tags-filter-group__title::before {
            content: "";
            display: inline-block;
            width: 3px;
            height: 11px;
            background: #0958a3;
            border-radius: 2px;
        }

        .metal-tags-filter-list {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        /* Modern Filter Item Row */
        .metal-tags-filter-item {
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            gap: 9px;
            padding: 6px 8px;
            border-radius: 7px;
            border: 1px solid transparent;
            cursor: pointer;
            user-select: none;
            margin-bottom: 1px;
            background: transparent;
            transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            width: 100%;
        }

        .metal-tags-filter-item:hover {
            background: #f1f5f9;
            border-color: #e2e8f0;
        }

        .metal-tags-filter-item:has(input:checked) {
            background: #f0f7ff;
            border-color: #dbeafe;
        }

        .metal-tags-filter-item:has(input:checked):hover {
            background: #e5f0fe;
            border-color: #bfdbfe;
        }

        .metal-tags-filter-item.is-disabled {
            opacity: 0.4;
            cursor: not-allowed;
            pointer-events: none;
        }

        /* Custom Modern Checkbox */
        input[type="checkbox"].metal-tags-filter-checkbox {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            width: 17px;
            height: 17px;
            min-width: 17px;
            border: 1.5px solid #cbd5e1;
            border-radius: 5px;
            background-color: #ffffff;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 0;
            outline: none;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
            transition: all 0.16s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            flex-shrink: 0;
            vertical-align: middle;
        }

        input[type="checkbox"].metal-tags-filter-checkbox:hover {
            border-color: #0958a3;
            background-color: #f8fafc;
            box-shadow: 0 0 0 3px rgba(9, 88, 163, 0.10);
        }

        input[type="checkbox"].metal-tags-filter-checkbox:focus-visible {
            border-color: #0958a3;
            box-shadow: 0 0 0 3px rgba(9, 88, 163, 0.2);
        }

        input[type="checkbox"].metal-tags-filter-checkbox:checked {
            background-color: #0958a3;
            border-color: #0958a3;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 16 16' fill='none' stroke='%23ffffff' stroke-width='2.6' stroke-linecap='round' stroke-linejoin='round' xmlns='http://www.w3.org/2000/svg'%3E%3Cpolyline points='3.5 8.5 6.5 11.5 12.5 4.5'/%3E%3C/svg%3E");
            background-size: 11px 11px;
            background-position: center;
            background-repeat: no-repeat;
            box-shadow: 0 2px 4px rgba(9, 88, 163, 0.28);
        }

        input[type="checkbox"].metal-tags-filter-checkbox:disabled {
            background-color: #f1f5f9;
            border-color: #e2e8f0;
            cursor: not-allowed;
            box-shadow: none;
        }

        .metal-tags-filter-item__label {
            font-size: 0.82rem;
            color: #334155;
            font-weight: 500;
            line-height: 1.35;
            flex: 1 1 auto;
            white-space: normal;
            word-break: break-word;
            letter-spacing: -0.01em;
            transition: color 0.15s ease, font-weight 0.15s ease;
        }

        .metal-tags-filter-item:hover .metal-tags-filter-item__label {
            color: #0f172a;
        }

        .metal-tags-filter-checkbox:checked ~ .metal-tags-filter-item__label,
        .metal-tags-filter-item:has(input:checked) .metal-tags-filter-item__label {
            color: #0958a3;
            font-weight: 600;
        }

        /* Modern Count Badge */
        .metal-tags-filter-item__count {
            font-size: 0.71rem;
            font-weight: 600;
            color: #64748b;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 1px 6px;
            line-height: 1.3;
            min-width: 24px;
            text-align: center;
            flex-shrink: 0;
            letter-spacing: 0.01em;
            transition: all 0.15s ease;
        }

        .metal-tags-filter-item:hover .metal-tags-filter-item__count {
            background: #ffffff;
            color: #1e293b;
            border-color: #cbd5e1;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        }

        .metal-tags-filter-checkbox:checked ~ .metal-tags-filter-item__count,
        .metal-tags-filter-item:has(input:checked) .metal-tags-filter-item__count {
            background: #0958a3;
            color: #ffffff;
            border-color: #0958a3;
            font-weight: 700;
            box-shadow: 0 1px 3px rgba(9, 88, 163, 0.28);
        }

        @media (max-width: 767px) {
            .metal-tags-toolbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
                padding: 12px 14px;
            }
            .metal-tags-toolbar__controls {
                width: 100%;
                justify-content: space-between;
                gap: 10px;
            }
            .metal-tags-toolbar__select--sort {
                min-width: 140px;
            }
            .metal-tags-sidebar {
                position: static;
                margin-bottom: 20px;
            }
            .metal-tags-sidebar__body {
                max-height: none;
            }
        }

        /* =========================================================
           METAL TAGS MODERN PRODUCT CARDS - COMPACT
           ========================================================= */
        .pc.metal-tag-pc {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            height: 100%;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .pc.metal-tag-pc:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(9, 88, 163, 0.10), 0 2px 6px rgba(0, 0, 0, 0.04);
            border-color: #9ac1f0;
        }

        /* Wishlist Floating Pill */
        .pc.metal-tag-pc .pc__wish {
            position: absolute;
            top: 8px;
            right: 8px;
            z-index: 4;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.82rem;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
            padding: 0;
            outline: none;
        }

        .pc.metal-tag-pc .pc__wish:hover {
            transform: scale(1.12);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.14);
        }

        /* Media / Image Area - Compact Height */
        .pc.metal-tag-pc .pc__media {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            height: 125px;
            border-bottom: 1px solid #eef2f6;
            padding: 8px 12px;
            overflow: hidden;
            text-decoration: none;
            background: #fafbfc;
        }

        .pc.metal-tag-pc .pc__img {
            max-width: 100%;
            max-height: 105px;
            width: auto;
            height: auto;
            object-fit: contain;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.06));
        }

        .pc.metal-tag-pc:hover .pc__img {
            transform: scale(1.05);
        }

        /* Stock Badges */
        .pc.metal-tag-pc .pc__oos-badge {
            position: absolute;
            top: 6px;
            left: 6px;
            z-index: 3;
            font-size: 0.58rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #b91c1c;
            background: #fef2f2;
            border: 1px solid #fecaca;
            padding: 1px 6px;
            border-radius: 4px;
            line-height: 1.25;
            pointer-events: none;
        }

        .pc.metal-tag-pc .pc__low-chip {
            position: absolute;
            bottom: 4px;
            right: 6px;
            z-index: 2;
            font-size: 0.58rem;
            font-weight: 600;
            color: #b45309;
            background: rgba(254, 243, 199, 0.95);
            border: 1px solid #fde68a;
            padding: 1px 5px;
            border-radius: 4px;
            line-height: 1.2;
        }

        /* Card Body */
        .pc.metal-tag-pc .pc__body {
            padding: 8px 12px 6px;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
        }

        .pc.metal-tag-pc .pc__sku {
            font-size: 0.72rem;
            color: #64748b;
            letter-spacing: 0.01em;
            line-height: 1.2;
        }

        .pc.metal-tag-pc .pc__meta-chip-shape {
            font-size: 0.65rem;
            font-weight: 600;
            color: #334155;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 1px 6px;
            border-radius: 4px;
            text-transform: capitalize;
            line-height: 1.2;
        }

        .pc.metal-tag-pc .pc__name {
            font-size: 0.88rem;
            font-weight: 600;
            color: #0f172a;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 4px;
            text-decoration: none;
            min-height: 2.38em;
            transition: color 0.18s ease;
        }

        .pc.metal-tag-pc .pc__name:hover {
            color: #0958a3;
            text-decoration: none;
        }

        /* Spec Pills (Holes, Anodizing) */
        .pc.metal-tag-pc .pc__specs-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
            margin-bottom: 2px;
        }

        .pc.metal-tag-pc .pc__spec-pill {
            font-size: 0.68rem;
            color: #475569;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 1px 6px;
            line-height: 1.25;
            display: inline-flex;
            align-items: center;
        }

        /* Price Section */
        .pc.metal-tag-pc .pc__price {
            margin-top: auto;
            padding-top: 4px;
            line-height: 1.2;
        }

        .pc.metal-tag-pc .pc__price-row {
            display: flex;
            align-items: baseline;
            gap: 0.35rem;
            flex-wrap: wrap;
            line-height: 1.2;
        }

        .pc.metal-tag-pc .pc__price-val {
            font-size: 0.98rem;
            font-weight: 800;
            color: #0f172a;
            display: block;
            line-height: 1.2;
        }

        .pc.metal-tag-pc .pc__price-sale {
            font-size: 0.98rem;
            font-weight: 800;
            color: #0958a3;
            line-height: 1.2;
        }

        .pc.metal-tag-pc .pc__price-was {
            font-size: 0.78rem;
            color: #94a3b8;
            text-decoration: line-through;
            font-weight: 500;
            line-height: 1.2;
        }

        /* In-Cart Indicator */
        .pc.metal-tag-pc .pc__incart {
            font-size: 0.72rem;
            font-weight: 600;
            color: #059669;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            margin-top: 3px;
        }

        .pc.metal-tag-pc .pc__incart:hover {
            color: #047857;
            text-decoration: underline;
        }

        /* CTA Footer Strip */
        .pc.metal-tag-pc .pc__cta {
            padding: 8px 12px 10px;
            border-top: 1px solid #f1f5f9;
            margin-top: auto;
            background: #ffffff;
        }

        .pc.metal-tag-pc .pc__btn-cart {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            border: 1.5px solid #0958a3;
            border-radius: 8px;
            background: #ffffff;
            color: #0958a3;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 6px 0;
            cursor: pointer;
            transition: all 0.18s ease;
            letter-spacing: 0.2px;
            text-decoration: none;
            outline: none;
        }

        .pc.metal-tag-pc .pc__btn-cart:hover {
            background: #0958a3;
            color: #ffffff;
            text-decoration: none;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(9, 88, 163, 0.22);
        }

        .pc.metal-tag-pc .pc__btn-cart--full {
            background: #0958a3;
            color: #ffffff;
        }

        .pc.metal-tag-pc .pc__btn-cart--full:hover {
            background: #07408a;
        }

        .pc.metal-tag-pc .pc__btn-oos {
            display: block;
            width: 100%;
            text-align: center;
            font-size: 0.76rem;
            font-weight: 600;
            color: #94a3b8;
            border: 1.5px dashed #cbd5e1;
            border-radius: 8px;
            padding: 6px 0;
            background: #f8fafc;
            cursor: default;
            letter-spacing: 0.2px;
        }

        @media (max-width: 575px) {
            .pc.metal-tag-pc .pc__media {
                height: 130px;
                padding: 10px;
            }
            .pc.metal-tag-pc .pc__img {
                max-height: 110px;
            }
            .pc.metal-tag-pc .pc__body {
                padding: 10px 10px 8px;
            }
            .pc.metal-tag-pc .pc__cta {
                padding: 8px 10px 10px;
            }
        }
    </style>
@endpush
