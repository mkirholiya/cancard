@extends('admin.adminmaster')

@section('admincontent')

@php
    $status = $quote->status ?? 'pending';
    $statusColor = $status === 'quoted' ? 'success' : 'warning';
    if ($status === 'pending') {
        $statusColor = 'danger';
    }
@endphp

@push('styles')
<style>
.qd-page .qd-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 14px 20px;
    background: #fff;
    border-bottom: 1px solid rgba(0,0,0,.07);
}
.qd-page .qd-card-header-title {
    display: flex;
    align-items: center;
    font-size: 13px;
    font-weight: 600;
    color: #343a40;
    letter-spacing: .3px;
    margin: 0;
}
.qd-page .qd-card-header-title i {
    font-size: 17px;
    margin-right: 8px;
    color: #556ee6;
}
.qd-page .qd-meta-row {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 24px;
    padding: 10px 0;
    border-bottom: 1px solid rgba(0,0,0,.06);
    font-size: 13px;
}
.qd-page .qd-meta-row:last-of-type { border-bottom: 0; }
.qd-page .qd-meta-label { color: #74788d; font-weight: 500; margin-right: 6px; }
.qd-page .qd-meta-value { color: #343a40; font-weight: 600; }
.qd-page .qd-message {
    background: #f8f9fc;
    border: 1px solid #e9ecef;
    border-radius: 0.375rem;
    padding: 14px 16px;
    font-size: 13px;
    line-height: 1.6;
    color: #495057;
    white-space: pre-wrap;
}
.qd-page .qd-items-table th {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .5px;
    text-transform: uppercase;
    color: #74788d;
    background: #f8f9fa;
    padding: 10px 12px;
    border-bottom: 2px solid #eff2f7;
    white-space: nowrap;
}
.qd-page .qd-items-table td {
    font-size: 13px;
    vertical-align: middle;
    padding: 12px;
    border-color: #eff2f7;
    color: #495057;
}
.qd-page .qd-items-table tbody tr:hover { background: #f8f9fe; }
.qd-page .qd-product-thumb {
    width: 52px;
    height: 52px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #eff2f7;
    background: #f8f9fa;
}
.qd-page .qd-product-link { font-weight: 600; color: #343a40; }
.qd-page .qd-product-link:hover { color: #556ee6; }
.qd-page .qd-option { font-size: 12px; color: #74788d; margin-top: 4px; }
.qd-page .qd-file-list .list-group-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 14px;
}
</style>
@endpush

<div class="container-fluid qd-page">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <div>
                    <h4 class="mb-1 font-size-18">
                        Quote <span class="text-primary">{{ $quote->quoteno }}</span>
                    </h4>
                    <p class="text-muted mb-0 small">
                        <i class="mdi mdi-calendar-outline me-1"></i>{{ formatDate($quote->created_at) }}
                        <span class="mx-2">&bull;</span>
                        <i class="mdi mdi-account-outline me-1"></i>{{ $quote->firstname }} {{ $quote->lastname }}
                    </p>
                </div>
                <div class="page-title-right d-flex flex-wrap align-items-center gap-2 mt-2 mt-sm-0">
                    <span class="badge font-size-12 badge-soft-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                    @can('admin.quotes.upload')
                        <button type="button" class="btn btn-primary btn-sm waves-effect upload-quote-btn"
                            data-bs-toggle="modal" data-bs-target="#uploadQuoteModal"
                            data-quote-id="{{ $quote->id }}" data-quote-number="{{ $quote->quoteno }}">
                            <i class="mdi mdi-upload me-1"></i> Upload quote PDF
                        </button>
                    @endcan
                    <a href="{{ route('adminmyquotes') }}" class="btn btn-light btn-sm waves-effect">
                        <i class="mdi mdi-arrow-left me-1"></i> All quotes
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="qd-card-header">
                    <h6 class="qd-card-header-title mb-0">
                        <i class="mdi mdi-format-list-bulleted"></i> Requested products
                    </h6>
                    <span class="badge badge-soft-primary font-size-11">
                        {{ count($quoteitems) }} {{ count($quoteitems) === 1 ? 'item' : 'items' }}
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table qd-items-table mb-0">
                            <thead>
                                <tr>
                                    <th style="width:72px;"></th>
                                    <th>Product</th>
                                    <th class="text-center" style="width:88px;">Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($quoteitems as $quoteitem)
                                    @php
                                        $disk = \Illuminate\Support\Facades\Storage::disk('public');
                                        $img = $quoteitem->productimage ?? '';
                                        $thumbUrl = '';
                                        if ($img !== '') {
                                            if ($disk->exists('uploads/product-thumbnail/'.$img)) {
                                                $thumbUrl = asset('storage/uploads/product-thumbnail/'.$img);
                                            } elseif ($disk->exists('uploads/product/'.$img)) {
                                                $thumbUrl = asset('storage/uploads/product/'.$img);
                                            }
                                        }
                                    @endphp
                                    <tr>
                                        <td>
                                            @if ($thumbUrl !== '')
                                                <a href="{{ route('productdetail', $quoteitem->slug) }}" target="_blank" rel="noopener">
                                                    <img src="{{ $thumbUrl }}" alt="" class="qd-product-thumb">
                                                </a>
                                            @else
                                                <div class="qd-product-thumb d-flex align-items-center justify-content-center text-muted small">—</div>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('productdetail', $quoteitem->slug) }}" target="_blank" rel="noopener" class="qd-product-link text-decoration-none">
                                                {{ $quoteitem->productname }}
                                            </a>
                                            @if (!empty($quoteitem->optionname))
                                                <div class="qd-option">Option: {{ $quoteitem->optionname }}</div>
                                            @endif
                                            @if (!empty($quoteitem->accessories_label))
                                                <div class="qd-option">Accessories: {{ $quoteitem->accessories_label }}</div>
                                            @endif
                                        </td>
                                        <td class="text-center font-weight-bold">{{ $quoteitem->qty }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-5">No line items for this quote.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-5 mb-4">
            <div class="card h-100">
                <div class="qd-card-header">
                    <h6 class="qd-card-header-title mb-0">
                        <i class="mdi mdi-card-account-details-outline"></i> Contact
                    </h6>
                </div>
                <div class="card-body">
                    <div class="qd-meta-row">
                        <div><span class="qd-meta-label">Quote ID</span><span class="qd-meta-value">{{ $quote->quoteno }}</span></div>
                    </div>
                    <div class="qd-meta-row">
                        <div class="w-100">
                            <span class="qd-meta-label">Name</span>
                            <span class="qd-meta-value">{{ $quote->firstname }} {{ $quote->lastname }}</span>
                        </div>
                    </div>
                    <div class="qd-meta-row">
                        <div class="w-100">
                            <span class="qd-meta-label">Email</span>
                            <a class="qd-meta-value" href="mailto:{{ $quote->email }}">{{ $quote->email }}</a>
                        </div>
                    </div>
                    @if (!empty($quote->phone))
                        <div class="qd-meta-row">
                            <div class="w-100">
                                <span class="qd-meta-label">Phone</span>
                                <a class="qd-meta-value" href="tel:{{ preg_replace('/\s+/', '', $quote->phone) }}">{{ $quote->phone }}</a>
                            </div>
                        </div>
                    @endif
                    <div class="qd-meta-row pt-2">
                        <div class="w-100">
                            <span class="qd-meta-label d-block mb-2">Customer message</span>
                            @if (!empty($quote->message))
                                <div class="qd-message mb-0">{{ $quote->message }}</div>
                            @else
                                <span class="text-muted small fst-italic">No message provided.</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7 mb-4">
            <div class="card h-100">
                <div class="qd-card-header">
                    <h6 class="qd-card-header-title mb-0">
                        <i class="mdi mdi-file-pdf-box-outline"></i> Quote response files
                    </h6>
                </div>
                <div class="card-body">
                    @if (count($quoteFileLinks) > 0)
                        <ul class="list-group list-group-flush qd-file-list">
                            @foreach ($quoteFileLinks as $file)
                                <li class="list-group-item px-0">
                                    <span class="text-truncate me-2" title="{{ $file['name'] }}">{{ $file['name'] }}</span>
                                    <a href="{{ $file['url'] }}" class="btn btn-sm btn-soft-primary text-nowrap" download target="_blank" rel="noopener">
                                        <i class="mdi mdi-download me-1"></i> Download
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted small mb-0">
                            <i class="mdi mdi-information-outline me-1"></i>
                            No PDF has been uploaded for this quote yet.
                            @can('admin.quotes.upload')
                                Use <strong>Upload quote PDF</strong> to send files to the customer.
                            @endcan
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>



</div>

@can('admin.quotes.upload')
    @include('partials.backend.quotemodal')
@endcan

@endsection

@can('admin.quotes.upload')
@push('scripts')
<script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\QuoteRequest', '#uploadQuoteForm') !!}
<script>
$(function () {
    $(document).on('click', '.upload-quote-btn', function () {
        $('#quote_id').val($(this).data('quote-id'));
        $('#uploadQuoteModalLabel').text('Upload Quote File — ' + $(this).data('quote-number'));
    });

    $('#uploadQuoteModal').on('shown.bs.modal', function () {
        if ($('#uploadQuoteForm').validate) {
            $('#uploadQuoteForm').validate().resetForm();
        }
    });

    $('#uploadQuoteForm').on('submit', function (e) {
        e.preventDefault();
        if (!$(this).valid()) {
            return;
        }
        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');
        const data = new FormData(this);

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: data,
            processData: false,
            contentType: false,
            beforeSend: function () {
                submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Sending...');
            },
            success: function (res) {
                if (res.success) {
                    $('#uploadQuoteModal').modal('hide');
                    toastr.success(res.message || 'Quote file uploaded and sent successfully!');
                    window.location.reload();
                } else {
                    toastr.error(res.message || 'An error occurred.');
                }
            },
            error: function (xhr) {
                var json = xhr.responseJSON;
                var msg = (json && json.message) ? json.message : 'An error occurred.';
                toastr.error(msg);
            },
            complete: function () {
                submitBtn.prop('disabled', false).html('Submit');
            }
        });
    });
});
</script>
@endpush
@endcan
