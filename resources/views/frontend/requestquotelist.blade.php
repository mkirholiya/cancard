@extends('layouts.frontend')
@section('content')
<section class="hero-banner py-5 text-center" style="background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url({{ asset('frontend/img/slide1.jpg') }}); background-size: cover; background-position: center;">
        <div class="py-4">
            <h1 class="ps-banner__title text-white mb-0"><b>Request a Quote</b></h1>
            <p class="text-white">
                Submit your quote requests and get status updates
            </p>
        </div>
    </section>
<div class="container my-5">
    {{-- Alerts --}}
    @if(session('alertsuccess'))
        <div class="alert alert-success">{{ session('alertsuccess') }}</div>
    @endif

    @if(session('alerterror'))
        <div class="alert alert-danger">{{ session('alerterror') }}</div>
    @endif

    @if(!$quoteitems->isEmpty())
    <div class="row">

        {{-- Quote Items --}}
        <div class="col-md-7">
            <form method="POST" action="{{ route('updatequote') }}" id="updateQuoteForm">
                @csrf

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="thead-light">
                            <tr>
                                <th style="width:90px;"></th>
                                <th>Product</th>
                                <th style="width:160px;">Quantity</th>
                                <th style="width:50px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($quoteitems as $quoteitem)
                            <tr>
                                {{-- Image --}}
                                <td>
                                    <a href="{{ route('productdetail',$quoteitem->slug) }}">
                                        @if(!empty($quoteitem->productimage))
                                            @php
                                                $exists = Storage::disk('public')->exists('/uploads/product-thumbnail/'.$quoteitem->productimage);
                                                $imgtitle = $quoteitem->productimagealttext ?: $quoteitem->productname;
                                            @endphp

                                            <img src="{{ $exists ? asset('storage/uploads/product-thumbnail/'.$quoteitem->productimage) : asset('storage/uploads/product/'.$quoteitem->productimage) }}" class="img-fluid" alt="{{ $imgtitle }}">
                                        @else
                                            <img src="{{ asset('assets/images/product-default.jpg') }}" class="img-fluid" alt="{{ $quoteitem->productname }}">
                                        @endif
                                    </a>
                                </td>

                                {{-- Product Name --}}
                                <td>
                                    <strong>
                                        <a href="{{ route('productdetail',$quoteitem->slug) }}">
                                            {{ $quoteitem->productname }}
                                        </a>
                                    </strong>

                                    @if($quoteitem->optionname)
                                        <div class="text-muted small">
                                            Option: {{ $quoteitem->optionname }}
                                        </div>
                                    @endif
                                </td>

                                {{-- Quantity --}}
                                <td>
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <button type="button" class="btn btn-outline-secondary qty-btn" data-action="decrease" >
                                                <i class="fas fa-minus"></i>
                                            </button>
                                        </div>

                                        <input type="number" min="1" class="form-control text-center qty-input" name="quantity[{{$quoteitem->id}}]" value="{{$quoteitem->qty}}" >

                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary qty-btn" data-action="increase" >
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </td>

                                {{-- Action/Delete --}}
                                <td class="text-center">
                                    <input type="hidden" name="quoteid[{{$quoteitem->id}}]" value="{{$quoteitem->id}}">
                                    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{$quoteitem->id}})" title="Remove item">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </form>
        </div>

        {{-- Quote Request Form --}}
        <div class="col-md-5">
            <div class="card">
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
                            <input class="form-control" name="firstname" placeholder="First Name" value="{{ Auth::check() ? $firstName : old('firstname') }}" {{ Auth::check() ? 'readonly' : '' }} required>
                        </div>
                        <div class="form-group">
                            <input class="form-control" name="lastname" placeholder="Last Name" value="{{ Auth::check() ? $lastName : old('lastname') }}" {{ Auth::check() ? 'readonly' : '' }} required>
                        </div>
                        <div class="form-group">
                            <input type="email" class="form-control" name="email" placeholder="Email" value="{{ Auth::check() ? Auth::user()->email : old('email') }}" {{ Auth::check() ? 'readonly' : '' }} required>
                        </div>
                        <div class="form-group">
                            <input type="tel" class="form-control" name="phone" placeholder="Phone Number" value="{{ Auth::check() ? Auth::user()->phoneno : old('phone') }}">
                        </div>
                        <div class="form-group">
                            <textarea class="form-control" name="message" rows="4" placeholder="Please describe your request in detail..." required>{{ old('message') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">
                            Submit Quote
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @else
    {{-- Empty State --}}
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart fa-3x mb-3 text-muted"></i>
        <p>You have not made any quote requests</p>
        <a href="{{ route('store') }}" class="btn btn-primary">
            Continue Shopping
        </a>
    </div>
    @endif
</div>

{{-- Auto Submit Script --}}
<script>
document.querySelectorAll('.qty-btn').forEach(button => {
    button.addEventListener('click', function () {
        const input = this.closest('.input-group').querySelector('.qty-input');

        if (this.dataset.action === 'increase') {
            input.stepUp();
        } else {
            input.stepDown();
        }

        document.getElementById('updateQuoteForm').submit();
    });
});

function confirmDelete(itemId) {
    Swal.fire({
        title: 'Remove from Quote?',
        text: "Do you want to remove this item from your quote request?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, remove it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route('removequoteitem', '') }}/' + itemId,
                type: 'GET',
                success: function(response) {
                    toastr.success('Item removed successfully');
                    location.reload();
                },
                error: function() {
                    toastr.error('Error occurred while removing item');
                }
            });
        }
    });
}
</script>

{!! JsValidator::formRequest('App\Http\Requests\Frontend\QuoteRequest', '#request-quote-form') !!}
@endsection
