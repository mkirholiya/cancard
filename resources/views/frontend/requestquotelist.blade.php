@extends('layouts.frontend')

@section('content')

<div class="ps-shopping quote-request-page">

    <section class="hero-banner py-5 text-center"
        style="background:linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),url({{ asset('frontend/img/quote-banner.webp') }});background-size:cover;background-position:center;">
        <div class="container">
            <h1 class="text-white font-weight-bold mb-1">Request a quote</h1>
            <p class="text-light mb-0">Review your items and send us the details - We&rsquo;ll get back to you shortly.</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="row">

            @if(session('alertsuccess'))
                <div class="col-12 mb-3">
                    <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
                        {{ session('alertsuccess') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            @endif

            @if(session('alerterror'))
                <div class="col-12 mb-3">
                    <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
                        {{ session('alerterror') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            @endif

            @if(!$quoteitems->isEmpty())

                <div class="col-12 col-lg-7 mb-4 mb-lg-0">
                    <form method="POST" action="{{ route('updatequote') }}" id="updateQuoteForm">
                        @csrf

                        <div class="quote-request-panel card border-0 shadow-sm">
                            <div class="quote-request-panel__head d-flex flex-wrap justify-content-between align-items-center">
                                <span class="quote-request-panel__label">Quote items</span>
                                <span class="badge badge-light border text-muted font-weight-normal">
                                    {{ $quoteitems->count() }} {{ $quoteitems->count() === 1 ? 'item' : 'items' }}
                                </span>
                            </div>

                            <div class="table-responsive quote-request-panel__table-wrap">
                                <table class="table table-hover mb-0 align-middle quote-request-table">
                                    <thead>
                                        <tr>
                                            <th class="quote-request-table__th-img" scope="col"></th>
                                            <th scope="col">Product</th>
                                            <th class="quote-request-table__th-qty text-center" scope="col">Quantity</th>
                                            <th class="quote-request-table__th-action text-center" scope="col"><span class="sr-only">Remove</span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($quoteitems as $quoteitem)
                                        <tr>
                                            <td>
                                                <a href="{{ route('productdetail', $quoteitem->slug) }}" class="quote-request-thumb d-inline-block">
                                                    @if(!empty($quoteitem->productimage))
                                                        @php
                                                            $exists = Storage::disk()->exists('/uploads/product-thumbnail/'.$quoteitem->productimage);
                                                            $imgtitle = $quoteitem->productimagealttext ?: $quoteitem->productname;
                                                            $src = $exists
                                                                ? Storage::disk()->url('uploads/product-thumbnail/'.$quoteitem->productimage)
                                                                : Storage::disk()->url('uploads/product/'.$quoteitem->productimage);
                                                        @endphp
                                                        <img src="{{ $src }}" class="quote-request-thumb__img" alt="{{ $imgtitle }}">
                                                    @else
                                                        <img src="{{ asset('assets/images/product-default.jpg') }}" class="quote-request-thumb__img" alt="{{ $quoteitem->productname }}">
                                                    @endif
                                                </a>
                                            </td>
                                            <td>
                                                <a href="{{ route('productdetail', $quoteitem->slug) }}" class="quote-request-table__title">
                                                    {{ $quoteitem->productname }}
                                                </a>
                                                @if($quoteitem->optionname)
                                                    <div class="text-muted small mt-1">Option: {{ $quoteitem->optionname }}</div>
                                                @endif
                                                @if(!empty($quoteitem->accessories_label))
                                                    <div class="text-muted small mt-1">Accessories: {{ $quoteitem->accessories_label }}</div>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="quote-qty input-group input-group-sm mx-auto">
                                                    <div class="input-group-prepend">
                                                        <button type="button" class="btn btn-outline-secondary qty-btn" data-action="decrease" aria-label="Decrease quantity">
                                                            <i class="icon-minus" aria-hidden="true"></i>
                                                        </button>
                                                    </div>
                                                    <input type="number" min="1" class="form-control text-center qty-input" name="quantity[{{ $quoteitem->id }}]" value="{{ $quoteitem->qty }}" aria-label="Quantity for {{ $quoteitem->productname }}">
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-outline-secondary qty-btn" data-action="increase" aria-label="Increase quantity">
                                                            <i class="icon-plus" aria-hidden="true"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <input type="hidden" name="quoteid[{{ $quoteitem->id }}]" value="{{ $quoteitem->id }}">
                                                <button type="button" class="btn btn-sm btn-outline-danger quote-remove-btn" data-quote-item-id="{{ $quoteitem->id }}" title="Remove item">
                                                    <i class="icon-trash-alt" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <p class="text-muted small mt-3 mb-0">
                            <i class="icon-info-circle mr-1"></i>Use the form to submit your quote when you're ready.
                        </p>
                    </form>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="card border-0 shadow-sm quote-submit-card sticky-lg">
                        <div class="card-header bg-white border-bottom py-3">
                            <h2 class="h5 mb-0 pt-0 font-weight-bold text-dark">Submit quote request</h2>
                            <p class="small text-muted mb-0 mt-0">Tell us how we can help. Required fields are marked below.</p>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('requestquote') }}" id="request-quote-form">
                                @csrf
                                @if(Auth::check())
                                    @php
                                        $user = Auth::user();
                                        $userNameParts = explode(' ', $user->name, 2);
                                        $firstName = $userNameParts[0] ?? '';
                                        $lastName = $userNameParts[1] ?? '';
                                    @endphp
                                @endif
                                <div class="form-group">
                                    <label class="small quote-form-label text-secondary" for="rq-firstname">First name <span class="text-danger">*</span></label>
                                    <input id="rq-firstname" class="form-control" name="firstname" placeholder="First name" value="{{ Auth::check() ? $firstName : old('firstname') }}" {{ Auth::check() ? 'readonly' : '' }} required>
                                </div>
                                <div class="form-group">
                                    <label class="small quote-form-label text-secondary" for="rq-lastname">Last name <span class="text-danger">*</span></label>
                                    <input id="rq-lastname" class="form-control" name="lastname" placeholder="Last name" value="{{ Auth::check() ? $lastName : old('lastname') }}" {{ Auth::check() ? 'readonly' : '' }} required>
                                </div>
                                <div class="form-group">
                                    <label class="small quote-form-label text-secondary" for="rq-email">Email <span class="text-danger">*</span></label>
                                    <input id="rq-email" type="email" class="form-control" name="email" placeholder="Email" value="{{ Auth::check() ? Auth::user()->email : old('email') }}" {{ Auth::check() ? 'readonly' : '' }} required>
                                </div>
                                <div class="form-group">
                                    <label class="small quote-form-label text-secondary" for="rq-phone">Phone <span class="text-danger">*</span></label>
                                    <input id="rq-phone" type="tel" class="form-control" name="phone" placeholder="Phone number" value="{{ Auth::check() ? Auth::user()->phoneno : old('phone') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="small quote-form-label text-secondary" for="rq-company-name">Company Name <span class="text-danger">*</span></label>
                                    <input id="rq-company-name" class="form-control" name="company_name" placeholder="Company name" value="{{ Auth::check() ? Auth::user()->company : old('company_name') }}" required>
                                </div>
                                <div class="form-group mb-4">
                                    <label class="small quote-form-label text-secondary" for="rq-message">Message</label>
                                    <textarea id="rq-message" class="form-control" name="message" rows="4" placeholder="Describe your request, timeline, or questions…" >{{ old('message') }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block btn-lg rounded-pill shadow-sm quote-submit-btn">
                                    <i class="icon-paper-plane mr-2"></i>Submit quote
                                </button>
                                <a href="{{ route('store') }}" class="btn btn-link btn-block text-secondary mt-2">Continue shopping</a>
                            </form>
                        </div>
                    </div>
                </div>

            @else

                <div class="col-12">
                    @if(session('alertsuccess'))
                        {{-- Quote successfully submitted but items cleared from session --}}
                        <div class="quote-empty-state mx-auto">
                            <div class="quote-empty-state__visual">
                                <span class="quote-empty-state__ring" style="background: #d4edda;"></span>
                                <i class="icon-file-invoice quote-empty-state__icon text-success" aria-hidden="true" style="color: #28a745 !important;"></i>
                            </div>
                            <h2 class="quote-empty-state__title text-success">Your quote has been submitted!</h2>
                            <p class="text-muted">Thank you for your quote request. Our team will review it and get back to you soon with a detailed quote.</p>
                            <div class="quote-empty-state__actions">
                                <a class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm" href="{{ route('store') }}">
                                    <i class="icon-store mr-2"></i>Continue shopping
                                </a>
                                <a class="btn btn-link text-secondary mt-2 d-block" href="{{ url('/') }}">Back to home</a>
                            </div>
                        </div>
                    @else
                        {{-- No quote items and no success message --}}
                        <div class="quote-empty-state mx-auto">
                            <div class="quote-empty-state__visual">
                                <span class="quote-empty-state__ring"></span>
                                <i class="icon-file-invoice quote-empty-state__icon" aria-hidden="true"></i>
                            </div>
                            <h2 class="quote-empty-state__title">No products in your quote list</h2>
                            <p class="quote-empty-state__lead text-muted">Add items from the store for a quote. When you're ready, you can send us the details from this page.</p>
                            <div class="quote-empty-state__actions">
                                <a class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm" href="{{ route('store') }}">
                                    <i class="icon-store mr-2"></i>Browse the store
                                </a>
                                <a class="btn btn-link text-secondary mt-2 d-block" href="{{ url('/') }}">Back to home</a>
                            </div>
                        </div>
                    @endif
                </div>

            @endif
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.quote-request-page .quote-request-panel {
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #e9ecf3;
}
.quote-request-page .quote-request-panel__head {
    padding: 0.85rem 1.1rem;
    background: linear-gradient(135deg, #f8fafc 0%, #fff 100%);
    border-bottom: 1px solid #e9ecf3;
}
.quote-request-page .quote-request-panel__label {
    font-size: 1.05rem;
    font-weight: 700;
    color: #1b2540;
    letter-spacing: -0.02em;
}
.quote-request-page .quote-request-panel__table-wrap {
    max-height: none;
}
.quote-request-page .quote-request-table thead th {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    font-weight: 600;
    border-top: none;
    border-bottom-width: 1px;
    background: #fafbfc;
    vertical-align: middle;
}
.quote-request-page .quote-request-table tbody td {
    border-color: #eef1f6;
    vertical-align: middle;
    padding-top: 0.85rem;
    padding-bottom: 0.85rem;
}
.quote-request-page .quote-request-table__th-img { width: 88px; }
.quote-request-page .quote-request-table__th-qty { width: 150px; }
.quote-request-page .quote-request-table__th-action { width: 56px; }
.quote-request-page .quote-request-thumb {
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #e9ecf3;
    background: #fff;
}
.quote-request-page .quote-request-thumb__img {
    width: 72px;
    height: 72px;
    object-fit: contain;
    display: block;
}
.quote-request-page .quote-request-table__title {
    font-weight: 600;
    color: #1b2540;
    text-decoration: none;
}
.quote-request-page .quote-request-table__title:hover {
    color: #0958a3;
    text-decoration: none;
}
.quote-request-page .quote-qty {
    max-width: 148px;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
}
.quote-request-page .quote-qty .form-control {
    border-color: #e2e8f0;
    font-weight: 600;
    min-width: 0;
}
.quote-request-page .quote-qty .btn-outline-secondary {
    border-color: #e2e8f0;
    background: #f8fafc;
}
.quote-request-page .quote-qty .btn-outline-secondary:hover {
    background: #0958a3;
    border-color: #0958a3;
    color: #fff;
}
.quote-request-page .quote-submit-card {
    border-radius: 16px;
    border: 1px solid #e9ecf3;
}
@media (min-width: 992px) {
    .quote-request-page .quote-submit-card.sticky-lg {
        position: sticky;
        top: 1rem;
    }
}
.quote-request-page .quote-submit-card .form-control {
    border-radius: 10px;
    border: 1px solid #e2e8f0;
}
.quote-request-page .quote-submit-card .form-control:focus {
    border-color: #0958a3;
    box-shadow: 0 0 0 0.2rem rgba(9, 88, 163, 0.15);
}
.quote-request-page .quote-submit-btn {
    font-weight: 600;
    padding-top: 0.65rem;
    padding-bottom: 0.65rem;
}
/* Empty state (aligned with cart empty treatment) */
.quote-empty-state {
    max-width: 520px;
    text-align: center;
    padding: 2rem 1rem 3rem;
}
.quote-empty-state__visual {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 112px;
    height: 112px;
    margin-left: auto;
    margin-right: auto;
}
.quote-empty-state__ring {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: linear-gradient(145deg, #e8f2fc 0%, #f0f4ff 50%, #fff 100%);
    border: 1px solid #e4eaf4;
}
.quote-empty-state__icon {
    position: relative;
    z-index: 1;
    font-size: 2.5rem;
    color: #0958a3;
    opacity: 0.85;
}
.quote-empty-state__title {
    font-size: 1.35rem;
    font-weight: 700;
    color: #1b2540;
    margin-bottom: 0.5rem;
}
.quote-empty-state__lead {
    font-size: 0.95rem;
    line-height: 1.55;
    margin-bottom: 1.75rem;
}
@media (max-width: 575.98px) {
    .quote-request-page .quote-request-table__th-qty,
    .quote-request-page .quote-request-table__th-action {
        white-space: nowrap;
    }
}
</style>
@endpush

@push('scripts')
{!! JsValidator::formRequest('App\Http\Requests\Frontend\QuoteRequest', '#request-quote-form') !!}
<script>
$(document).ready(function() {
    $('#request-quote-form').on('submit', function(e) {
        e.preventDefault();
        const $form = $(this);

        if (!$form.valid()) {
            return false;
        }

        const formData = $form.serialize();

        $.ajax({
            url: $form.attr('action'),
            method: $form.attr('method'),
            data: formData,
            beforeSend: function() {
                $form.find('button[type="submit"]').prop('disabled', true).html('<i class="icon-spinner fa-spin mr-2"></i>Submitting…');
            },
            success: function(response) {
                $form[0].reset();

                Swal.fire({
                    title: 'Submitted!',
                    text: response.success,
                    icon: 'success',
                    confirmButtonColor: '#3085d6',
                }).then(function() {
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                });
            },
            error: function(xhr) {
                let errorMessage = 'An error occurred while submitting your quote request.';

                if (xhr.responseJSON) {
                    if (xhr.responseJSON.error) {
                        errorMessage = xhr.responseJSON.error;
                    } else if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        const firstError = Object.values(errors)[0][0];
                        errorMessage = firstError || errorMessage;
                    } else if (xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                }

                toastr.error(errorMessage);
            },
            complete: function() {
                $form.find('button[type="submit"]').prop('disabled', false).html('<i class="icon-paper-plane mr-2"></i>Submit quote');
            }
        });
    });

    $(document).on('click', '.qty-btn', function() {
        const $button = $(this);
        const $input = $button.closest('.input-group').find('.qty-input');
        const itemId = $input.attr('name').match(/\d+/)[0];
        const currentQty = parseInt($input.val(), 10) || 1;

        let newQty;
        if ($button.data('action') === 'increase') {
            newQty = currentQty + 1;
        } else {
            newQty = Math.max(1, currentQty - 1);
        }

        const payload = {
            _token: '{{ csrf_token() }}',
            quantity: {}
        };
        payload.quantity[itemId] = newQty;

        $.ajax({
            url: '{{ route("updatequote") }}',
            method: 'POST',
            data: payload,
            success: function() {
                $input.val(newQty);
                toastr.success('Quantity updated successfully');
            },
            error: function(xhr) {
                const error = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error updating quantity';
                toastr.error(error);
                $input.val(currentQty);
            }
        });
    });
});

function confirmDelete(itemId) {
    Swal.fire({
        title: 'Remove from quote?',
        text: 'Do you want to remove this item from your quote request?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, remove it'
    }).then(function(result) {
        if (!result.isConfirmed) {
            return;
        }

        $.ajax({
            url: '{{ url('/quote/removequoteitem') }}/' + itemId,
            type: 'GET',
            success: function() {
                const $row = $('.quote-remove-btn[data-quote-item-id="' + itemId + '"]').closest('tr');
                const totalItems = $('#updateQuoteForm tbody tr').length;
                const isLastItem = totalItems === 1;

                $row.fadeOut(300, function() {
                    $(this).remove();
                    if (isLastItem) {
                        location.reload();
                    }
                });

                if (typeof myquotecount === 'function') {
                    myquotecount();
                }

                toastr.success('Item removed successfully');
            },
            error: function() {
                toastr.error('Error occurred while removing item');
            }
        });
    });
}

$(document).on('click', '.quote-remove-btn', function() {
    confirmDelete($(this).data('quote-item-id'));
});
</script>
@endpush
