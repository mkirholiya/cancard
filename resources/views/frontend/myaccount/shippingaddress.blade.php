@extends('frontend.mainmaster')
@section('content')

<main class="main-container">
<div class="myaccount-wrap">
    <div class="container">
        <div class="myaccount-content-block">
            @include('frontend.myaccount.leftsidebar')
            
            <div class="right-con address-profile-con">
                <h2 class="mt-5">Shipping Address</h2>
                 @if(session()->has('message'))
                    <div class="alert alert-success">
                        {{ session()->get('message') }}
                    </div>
                @endif
                 @if(session()->has('error'))
                    <div class="alert alert-danger">
                        {{ session()->get('error') }}
                    </div>
                @endif
                <form method="post" action="{{route('shippingaddress.update')}}">
                @csrf
                    <input type="hidden" name="address_type" value="shipping">
                    <div class="first-last-name-con">
                        <div class="address-one-con">
                            <span class="input-name">First Name</span>
                            <input type="text" name="firstname" value="{{ $shippingAddress ? $shippingAddress->firstname : '' }}">
                            @if ($errors->has('firstname'))
                                <span class="text-danger">{{ $errors->first('firstname') }}</span>
                            @endif
                        </div>
                        <div class="address-one-con">
                            <span class="input-name">Last Name</span>
                            <input type="text" name="lastname" value="{{ $shippingAddress ? $shippingAddress->lastname : '' }}">
                            @if ($errors->has('lastname'))
                                <span class="text-danger">{{ $errors->first('lastname') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="first-last-name-con">
                        <div class="address-one-con">
                            <span class="input-name">Street address</span>
                            <input type="text" name="address1" value="{{ $shippingAddress ? $shippingAddress->address1 : '' }}" >
                            @if ($errors->has('address1'))
                                <span class="text-danger">{{ $errors->first('address1') }}</span>
                            @endif
                        </div>
                        <div class="address-one-con">
                            <span class="input-name">Apartment, suite, unit,etc (Optional)</span>
                            <input type="text" name="address2" value="{{ $shippingAddress ? $shippingAddress->address2 : '' }}" >
                            @if ($errors->has('address2'))
                                <span class="text-danger">{{ $errors->first('address2') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="first-last-name-con">
                        <div class="address-one-con">
                            <span class="input-name">Town / City</span>
                            <input type="text" name="city" value="{{ $shippingAddress ? $shippingAddress->city : '' }}">
                            @if ($errors->has('city'))
                                <span class="text-danger">{{ $errors->first('city') }}</span>
                            @endif
                        </div>
                        <div class="address-one-con">
                            <span class="input-name">Postal code</span>
                            <input type="text" name="zipcode" value="{{ $shippingAddress ? $shippingAddress->zipcode : '' }}">
                            @if ($errors->has('zipcode'))
                                <span class="text-danger">{{ $errors->first('zipcode') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="first-last-name-con">
                        <div class="address-one-con">
                            <span class="input-name">Country</span>
                             <input type="text" name="country_id" value="{{ $shippingAddress ? $shippingAddress->country_id : '' }}" >
                            @if ($errors->has('country_id'))
                                <span class="text-danger">{{ $errors->first('country_id') }}</span>
                            @endif
                        </div>
                        <div class="address-one-con">
                        </div>
                    </div>
                    
                    <div class="submit-savechanges">
                        <input class="submit-savechanges" type="submit" value="Save">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</main>
@endsection