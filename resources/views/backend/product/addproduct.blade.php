@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid pb-4">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <div>
                    <h4 class="mb-1 font-size-18">Add product</h4>
                    <p class="text-muted mb-0 small">Name, pricing, media, variants, and SEO — expand each section as needed.</p>
                </div>
                <div class="page-title-right">
                    <a href="{{ route('allproduct') }}" class="btn btn-soft-secondary waves-effect waves-light">
                        <i class="mdi mdi-format-list-bulleted me-1"></i> All products
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Please review the errors below.</strong>
            <ul class="mb-0 mt-2 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('storeproduct') }}" method="post" enctype="multipart/form-data" id="product-form">
                @csrf

                <div class="accordion product-form-accordion" id="productFormAccordion">

                    {{-- General --}}
                    <div class="accordion-item mb-2 overflow-hidden">
                        <h2 class="accordion-header" id="heading-product-general">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-product-general" aria-expanded="true" aria-controls="collapse-product-general">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="mdi mdi-package-variant text-primary"></i>
                                    <span>General information</span>
                                </span>
                            </button>
                        </h2>
                        <div id="collapse-product-general" class="accordion-collapse border-1 collapse show" aria-labelledby="heading-product-general">
                            <div class="accordion-body p-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="productname" class="form-label">Name</label>
                                        <input name="productname" type="text" class="form-control" id="productname" value="{{ old('productname') }}">
                                        @error('productname')
                                            <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="slug" class="form-label">Slug</label>
                                        <input name="slug" type="text" class="form-control" id="slug" value="{{ old('slug') }}">
                                        @error('slug')
                                            <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row g-3 mt-1">
                                    <div class="col-6 col-lg-2">
                                        <label for="price" class="form-label">Price <span class="text-muted">(USD)</span></label>
                                        <input name="price" type="text" class="form-control" id="price" value="{{ old('price') }}">
                                        @error('price')
                                            <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-6 col-lg-2">
                                        <label for="discountprice" class="form-label">Discount</label>
                                        <input name="discountprice" type="text" class="form-control" id="discountprice" value="{{ old('discountprice') }}">
                                        @error('discountprice')
                                            <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-6 col-lg-2">
                                        <label for="hideprice" class="form-label">Hide price</label>
                                        <select id="hideprice" class="form-select" name="hideprice">
                                            <option value="0" {{ old('hideprice', '0') == '0' ? 'selected' : '' }}>No</option>
                                            <option value="1" {{ old('hideprice') == '1' ? 'selected' : '' }}>Yes</option>
                                        </select>
                                        @error('hideprice')
                                            <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-6 col-lg-3">
                                        <label for="productsku" class="form-label">SKU</label>
                                        <input name="productsku" type="text" class="form-control" id="productsku" value="{{ old('productsku') }}">
                                        @error('productsku')
                                            <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        <label for="stock_quantity" class="form-label">
                                            Stock <span class="text-muted small fw-normal">(blank = unlimited)</span>
                                        </label>

                                        <div class="input-group">

                                            <input name="stock_quantity"
                                                   type="number"
                                                   min="0"
                                                   class="form-control"
                                                   id="stock_quantity"
                                                   value="{{ old('stock_quantity') }}"
                                                   placeholder="e.g. 100">

                                            @if(!is_null(old('stock_quantity')))
                                                @if(old('stock_quantity') === 0)
                                                    <span class="input-group-text bg-danger text-white">Out</span>
                                                @elseif(old('stock_quantity') <= 5)
                                                    <span class="input-group-text bg-warning text-dark">Low</span>
                                                @else
                                                    <span class="input-group-text bg-success text-white">In</span>
                                                @endif
                                            @else
                                                <span class="input-group-text bg-secondary text-white">Off</span>
                                            @endif
                                        </div>
                                        <input type="hidden" name="allow_backorders" value="0">
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" name="allow_backorders" id="allow_backorders" value="1" {{ (string) old('allow_backorders', '1') === '1' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="allow_backorders">Allow backorders when stock is insufficient</label>
                                        </div>
                                    </div>
                                    {{-- <div class="col-md-6 col-lg-3">
                                        <label for="vendorid" class="form-label">Vendor</label>
                                        <select id="vendorid" class="form-select" name="vendorid">
                                            <option value="">None</option>
                                            @foreach($vendors as $vendor)
                                                <option value="{{ $vendor->id }}" {{ old('vendorid') == $vendor->id ? 'selected' : '' }}>{{ $vendor->vendorname }}</option>
                                            @endforeach
                                        </select>
                                        @error('vendorid')
                                            <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div> --}}
                                </div>

                                <div class="row g-3 mt-1">
                                    <div class="col-md-2">
                                        <label for="weight" class="form-label">Weight</label>
                                        <div class="input-group">
                                            <input name="weight" type="number" step="0.01" class="form-control" id="weight" value="{{ old('weight') }}">
                                            <select name="weight_unit" id="weight-unit" class="form-select" style="max-width: 7.5rem;">
                                                <option value="gram" {{ old('weight_unit', 'gram') == 'gram' ? 'selected' : '' }}>g</option>
                                                <option value="kilogram" {{ old('weight_unit', 'gram') == 'kilogram' ? 'selected' : '' }}>kg</option>
                                                <option value="pounds" {{ old('weight_unit', 'gram') == 'pounds' ? 'selected' : '' }}>lb</option>
                                            </select>
                                        </div>
                                        @error('weight')
                                            <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Dimensions (L × W × H)</label>
                                        <div class="input-group flex-nowrap">
                                            <input name="length" type="number" step="0.01" class="form-control" placeholder="L" value="{{ old('length') }}">
                                            <span class="input-group-text">×</span>
                                            <input name="width" type="number" step="0.01" class="form-control" placeholder="W" value="{{ old('width') }}">
                                            <span class="input-group-text">×</span>
                                            <input name="height" type="number" step="0.01" class="form-control" placeholder="H" value="{{ old('height') }}">
                                            <select name="size_unit" class="form-select" style="max-width: 5rem;">
                                                <option value="cm" {{ old('size_unit', 'cm') == 'cm' ? 'selected' : '' }}>cm</option>
                                                <option value="inch" {{ old('size_unit', 'cm') == 'inch' ? 'selected' : '' }}>in</option>
                                            </select>
                                        </div>
                                        @error('length')<span class="text-danger small d-block mt-1">{{ $message }}</span>@enderror
                                        @error('width')<span class="text-danger small d-block mt-1">{{ $message }}</span>@enderror
                                        @error('height')<span class="text-danger small d-block mt-1">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="col-4 col-lg-4">
                                        <label for="unit_multiplier" class="form-label">Pack size (X pcs / unit)</label>
                                        <input type="number" step="0.0001" min="0.0001" class="form-control" name="unit_multiplier" id="unit_multiplier" value="{{ old('unit_multiplier', 1) }}">
                                        @error('unit_multiplier')
                                            <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row g-3 mt-1">
                                    <div class="col-md-4">
                                        <label for="catids" class="form-label">Category</label>
                                        <select id="catids" class="form-select" name="catids">
                                            <option value="">None</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('catids') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="catstatus" class="form-label">Status</label>
                                        <select id="catstatus" class="form-select" name="status">
                                            <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('status')
                                            <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label d-block">Top products</label>
                                        <div class="form-check form-switch form-switch-lg">
                                            <input class="form-check-input" type="checkbox" id="SwitchCheckSizelg" {{ old('istopproduct') == 'on' ? 'checked' : '' }} name="istopproduct">
                                            <label class="form-check-label" for="SwitchCheckSizelg">Show in featured list</label>
                                        </div>
                                        @error('istopproduct')
                                            <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-2">
                                        <label for="order" class="form-label">Order</label>
                                        <input name="order" type="text" class="form-control" id="order" value="{{ old('order') }}">
                                        @error('order')
                                            <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <label for="shortdescription" class="form-label">Short description</label>
                                    <textarea name="shortdescription" id="shortdescription" class="form-control" rows="4" placeholder="Summary for listings">{{ old('shortdescription') }}</textarea>
                                </div>

                                <div class="row g-3 mt-3 align-items-start">
                                    <div class="col-md-6">
                                        <label for="productimage" class="form-label">Main image</label>
                                        <input class="form-control" type="file" id="productimage" name="productimage" accept="image/*">
                                        <small class="text-muted">Thumbnail is generated automatically on save.</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="productimagealttext" class="form-label">Image alt text</label>
                                        <input name="productimagealttext" type="text" class="form-control" id="productimagealttext" value="{{ old('productimagealttext') }}">
                                        @error('productimagealttext')
                                            <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @php
                        $tierRowsAdd = old('qty_discount_tiers');
                        if (!is_array($tierRowsAdd) || count($tierRowsAdd) === 0) {
                            $tierRowsAdd = [[]];
                        }
                        $openQtyTiersAccordion = false;
                        foreach ($errors->keys() as $ek) {
                            if (strpos((string) $ek, 'qty_discount_tiers') === 0) {
                                $openQtyTiersAccordion = true;
                                break;
                            }
                        }
                    @endphp
                    {{-- Quantity discount tiers --}}
                    <div class="accordion-item mb-2 overflow-hidden">
                        <h2 class="accordion-header" id="heading-product-qty-tiers">
                            <button class="accordion-button border-1 {{ $openQtyTiersAccordion ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-product-qty-tiers" aria-expanded="{{ $openQtyTiersAccordion ? 'true' : 'false' }}" aria-controls="collapse-product-qty-tiers">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="mdi mdi-chart-timeline-variant text-primary"></i>
                                    <span>Product level discounts</span>
                                </span>
                            </button>
                        </h2>
                        <div id="collapse-product-qty-tiers" class="accordion-collapse border-1 collapse {{ $openQtyTiersAccordion ? 'show' : '' }}" aria-labelledby="heading-product-qty-tiers">
                            <div class="accordion-body p-4">
                                <p class="text-muted small mb-3">Per cart line, USD unit price. Largest matching tier applies (e.g. min 2 → 5%, min 5 → 10%). Leave rows empty if you do not use volume pricing.</p>
                                <div class="row g-2 mb-1 small text-muted fw-semibold d-none d-md-flex">
                                    <div class="col-md-3">Minimum quantity</div>
                                    <div class="col-md-3">Discount %</div>
                                    <div class="col-md-1"></div>
                                </div>
                                <div id="qty-tier-rows" class="mb-2">
                                    @foreach($tierRowsAdd as $idx => $tier)
                                        <div class="row g-2 mb-2 qty-tier-row align-items-center">
                                            <div class="col-12 col-md-3">
                                                <label class="form-label d-md-none small text-muted mb-0">Min qty</label>
                                                <input type="number" min="1" class="form-control" name="qty_discount_tiers[{{ $idx }}][min_qty]" placeholder="Min qty" value="{{ $tier['min_qty'] ?? '' }}">
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <label class="form-label d-md-none small text-muted mb-0">Discount %</label>
                                                <input type="number" step="0.01" min="0" max="100" class="form-control" name="qty_discount_tiers[{{ $idx }}][percent]" placeholder="%" value="{{ isset($tier['percent']) ? $tier['percent'] : '' }}">
                                            </div>
                                            <div class="col-auto col-md-1 d-flex align-items-end align-items-md-center">
                                                <button type="button" class="btn btn-sm btn-outline-danger qty-tier-remove" title="Remove">&times;</button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="qty-tier-add">Add tier</button>
                                @error('qty_discount_tiers')
                                    <span class="text-danger small d-block mt-2">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Options --}}
                    <div class="accordion-item mb-2 overflow-hidden">
                        <h2 class="accordion-header" id="heading-product-options">
                            <button class="accordion-button border-1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-product-options" aria-expanded="false" aria-controls="collapse-product-options">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="mdi mdi-tune-variant text-primary"></i>
                                    <span>Options / variations</span>
                                </span>
                            </button>
                        </h2>
                        <div id="collapse-product-options" class="accordion-collapse border-1 collapse" aria-labelledby="heading-product-options">
                            <div class="accordion-body p-4">
                                <p class="text-muted small mb-3">Optional add-ons or variants with their own price and description.</p>
                                <div id="appendnewoptions"></div>
                                <button type="button" class="btn btn-outline-primary btn-sm" id="addoptionrow">
                                    <i class="mdi mdi-plus me-1"></i> Add option row
                                </button>
                            </div>
                        </div>
                    </div>

                    @include('backend.product.partials.accessory-groups', ['accessoryGroups' => $accessoryGroups])

                    {{-- Gallery --}}
                    <div class="accordion-item mb-2 overflow-hidden">
                        <h2 class="accordion-header" id="heading-product-gallery">
                            <button class="accordion-button border-1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-product-gallery" aria-expanded="false" aria-controls="collapse-product-gallery">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="mdi mdi-image-multiple-outline text-primary"></i>
                                    <span>Gallery</span>
                                </span>
                            </button>
                        </h2>
                        <div id="collapse-product-gallery" class="accordion-collapse border-1 collapse" aria-labelledby="heading-product-gallery">
                            <div class="accordion-body p-4">
                                <label for="productgallery" class="form-label">Additional images</label>
                                <input class="form-control" type="file" name="productgallery[]" id="productgallery" multiple accept="image/*">
                                <small class="text-muted d-block mt-1">Hold Ctrl/Cmd to select multiple files.</small>
                            </div>
                        </div>
                    </div>

                    {{-- Long description --}}
                    <div class="accordion-item mb-2 overflow-hidden">
                        <h2 class="accordion-header" id="heading-product-longdesc">
                            <button class="accordion-button border-1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-product-longdesc" aria-expanded="false" aria-controls="collapse-product-longdesc">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="mdi mdi-text-box-outline text-primary"></i>
                                    <span>Long description</span>
                                </span>
                            </button>
                        </h2>
                        <div id="collapse-product-longdesc" class="accordion-collapse border-1 collapse" aria-labelledby="heading-product-longdesc">
                            <div class="accordion-body p-4">
                                <label for="specification" class="form-label">Full product copy</label>
                                <textarea name="longdescription" id="specification" class="form-control" rows="8" placeholder="Detailed description">{{ old('longdescription') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Related --}}
                    <div class="accordion-item mb-2 overflow-hidden">
                        <h2 class="accordion-header" id="heading-product-related">
                            <button class="accordion-button border-1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-product-related" aria-expanded="false" aria-controls="collapse-product-related">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="mdi mdi-link-variant text-primary"></i>
                                    <span>Related products</span>
                                </span>
                            </button>
                        </h2>
                        <div id="collapse-product-related" class="accordion-collapse border-1 collapse" aria-labelledby="heading-product-related">
                            <div class="accordion-body p-4">
                                <label for="rplist" class="form-label">Cross-sells</label>
                                <select class="select2 form-control select2-multiple w-100" multiple="multiple" id="rplist" name="rplist[]" data-placeholder="Search products…">
                                    @foreach($allproducts as $relatedproduct)
                                        <option value="{{ $relatedproduct->id }}">{{ $relatedproduct->productname }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Applications --}}
                    <div class="accordion-item mb-2 overflow-hidden">
                        <h2 class="accordion-header" id="heading-product-apps">
                            <button class="accordion-button border-1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-product-apps" aria-expanded="false" aria-controls="collapse-product-apps">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="mdi mdi-factory text-primary"></i>
                                    <span>Industry / applications</span>
                                </span>
                            </button>
                        </h2>
                        <div id="collapse-product-apps" class="accordion-collapse border-1 collapse" aria-labelledby="heading-product-apps">
                            <div class="accordion-body p-4">
                                <label for="applications" class="form-label">Applications</label>
                                <select class="select2 form-control select2-multiple w-100" multiple="multiple" id="applications" name="applications[]" data-placeholder="Choose…">
                                    @foreach($applications as $application)
                                        <option value="{{ $application->id }}">{{ $application->applicationname }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- SEO JSON-LD --}}
                    <div class="accordion-item mb-2 overflow-hidden">
                        <h2 class="accordion-header" id="heading-product-seo">
                            <button class="accordion-button border-1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-product-seo" aria-expanded="false" aria-controls="collapse-product-seo">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="mdi mdi-code-json text-primary"></i>
                                    <span>SEO / JSON-LD</span>
                                </span>
                            </button>
                        </h2>
                        <div id="collapse-product-seo" class="accordion-collapse border-1 collapse" aria-labelledby="heading-product-seo">
                            <div class="accordion-body p-4">
                                <label for="manual_json_ld" class="form-label">Manual JSON-LD <span class="text-muted fw-normal small">(optional)</span></label>
                                <textarea name="manual_json_ld" id="manual_json_ld" class="form-control font-monospace small" rows="10" placeholder='{"@context":"https://schema.org","@type":"Product","name":"Product Name"}'>{{ old('manual_json_ld') }}</textarea>
                                <small class="text-muted d-block mt-1">Leave empty to auto-generate from product data.</small>
                                @error('manual_json_ld')
                                    <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Meta tags --}}
                    <div class="accordion-item mb-2 overflow-hidden">
                        <h2 class="accordion-header" id="heading-product-meta">
                            <button class="accordion-button border-1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-product-meta" aria-expanded="false" aria-controls="collapse-product-meta">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="mdi mdi-tag-text-outline text-primary"></i>
                                    <span>Meta tags</span>
                                </span>
                            </button>
                        </h2>
                        <div id="collapse-product-meta" class="accordion-collapse border-1 collapse" aria-labelledby="heading-product-meta">
                            <div class="accordion-body p-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="metatitle" class="form-label">Meta title</label>
                                        <input name="metatitle" type="text" class="form-control" id="metatitle" value="{{ old('metatitle') }}">
                                        @error('metatitle')<span class="text-danger small d-block mt-1">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="metakeywords" class="form-label">Meta keywords / tags</label>
                                        <input name="metakeywords" type="text" class="form-control" id="metakeywords" value="{{ old('metakeywords') }}">
                                        @error('metakeywords')<span class="text-danger small d-block mt-1">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="sourcelink" class="form-label">Source link</label>
                                        <input name="sourcelink" type="text" class="form-control" id="sourcelink" value="{{ old('sourcelink') }}">
                                        @error('sourcelink')<span class="text-danger small d-block mt-1">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="metadescription" class="form-label">Meta description</label>
                                        <textarea name="metadescription" id="metadescription" class="form-control" rows="3" placeholder="Search snippet text">{{ old('metadescription') }}</textarea>
                                        @error('metadescription')<span class="text-danger small d-block mt-1">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Brochures --}}
                    <div class="accordion-item mb-2 overflow-hidden">
                        <h2 class="accordion-header" id="heading-product-brochure">
                            <button class="accordion-button border-1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-product-brochure" aria-expanded="false" aria-controls="collapse-product-brochure">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="mdi mdi-file-pdf-box text-primary"></i>
                                    <span>Brochures</span>
                                </span>
                            </button>
                        </h2>
                        <div id="collapse-product-brochure" class="accordion-collapse border-1 collapse" aria-labelledby="heading-product-brochure">
                            <div class="accordion-body p-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="englishbrochure" class="form-label">English PDF</label>
                                        <input class="form-control" type="file" id="englishbrochure" name="englishbrochure" accept=".pdf,application/pdf">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="frenchbrochure" class="form-label">French PDF</label>
                                        <input class="form-control" type="file" id="frenchbrochure" name="frenchbrochure" accept=".pdf,application/pdf">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-4 pt-4 border-top">
                    <p class="text-muted small mb-0">All prices are stored in <strong>USD</strong>.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('allproduct') }}" class="btn btn-light border">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="mdi mdi-content-save-outline me-1"></i> Save product
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    .product-form-accordion .accordion-button {
        font-weight: 600;
        font-size: 0.95rem;
        box-shadow: none;
        padding: 0.85rem 1.25rem;
    }
    .product-form-accordion .accordion-button:not(.collapsed) {
        background: rgba(85, 110, 230, 0.08);
        color: inherit;
    }
    .product-form-accordion .accordion-body {
        border-top: 1px solid rgba(0, 0, 0, 0.06);
    }
    .btn-soft-secondary {
        background: rgba(108, 117, 125, 0.12);
        border: 1px solid rgba(108, 117, 125, 0.2);
        color: #495057;
    }
    .btn-soft-secondary:hover {
        background: rgba(108, 117, 125, 0.2);
        color: #212529;
    }
</style>
@endpush

@push('scripts')
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\ProductRequest', '#product-form') !!}
<script>
const AdminProductForm = {
    init() {
        $('#product-form').on('submit', function (e) {
            e.preventDefault();
            const $form = $(this);
            if (!$form.valid()) {
                return;
            }
            if (typeof tinymce !== 'undefined') {
                tinymce.triggerSave();
            }
            const formData = new FormData(this);
            const $btn = $form.find('button[type="submit"]');
            $btn.prop('disabled', true);
            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success(res) {
                    if (res.success) {
                        toastr.success(res.message || 'Saved.');
                        if (res.redirect) {
                            window.location.href = res.redirect;
                        }
                    } else {
                        toastr.error(res.message || 'Something went wrong.');
                    }
                },
                error(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach((k) => toastr.error(errs[k][0]));
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        toastr.error(xhr.responseJSON.message);
                    } else {
                        toastr.error('Request failed.');
                    }
                },
                complete() {
                    $btn.prop('disabled', false);
                }
            });
        });
    }
};

const QtyTierRows = {
    init() {
        $('#qty-tier-add').on('click', function () {
            const i = Date.now();
            const html = '<div class="row g-2 mb-2 qty-tier-row align-items-center">' +
                '<div class="col-12 col-md-3"><label class="form-label d-md-none small text-muted mb-0">Min qty</label><input type="number" min="1" class="form-control" name="qty_discount_tiers[' + i + '][min_qty]" placeholder="Min qty"></div>' +
                '<div class="col-12 col-md-3"><label class="form-label d-md-none small text-muted mb-0">Discount %</label><input type="number" step="0.01" min="0" max="100" class="form-control" name="qty_discount_tiers[' + i + '][percent]" placeholder="%"></div>' +
                '<div class="col-auto col-md-1 d-flex align-items-end align-items-md-center"><button type="button" class="btn btn-sm btn-outline-danger qty-tier-remove" title="Remove">&times;</button></div>' +
                '</div>';
            $('#qty-tier-rows').append(html);
        });
        $(document).on('click', '.qty-tier-remove', function () {
            const $rows = $('.qty-tier-row');
            if ($rows.length <= 1) {
                $(this).closest('.qty-tier-row').find('input').val('');
                return;
            }
            $(this).closest('.qty-tier-row').remove();
        });
    }
};

$(() => {
    QtyTierRows.init();
    AdminProductForm.init();
});
</script>
@endpush
@endsection
