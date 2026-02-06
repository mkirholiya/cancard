@extends('frontend.mainmaster')
@section('content')

<style>
    .default{
        background-color: white;color: black;border: 1px solid black;padding: 3px 5px;border-radius: 3px;
    }
</style>

<main class="main-container addressarea">
    <div class="myaccount-wrap">
        <div class="container">
            <div class="myaccount-content-block">
                @include('frontend.myaccount.leftsidebar')

                <div class="right-con addresses-con">
                    <div class="addresses">
                        <div class="clearfix">
                            <div class="float-left"><h2>My Addresses</h2></div>
                            <div class="float-right"> <h6><a onclick="shippingAddress('add')" class="btn btn-primary">Add Address</a></h6></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="my-4 border ml-4 p-3" style="width:47.5% !important;">
                                <div class="row">
                                    <div class="col-md-10">
                                        <h3 class="shipping-address">Billing address</h3>
                                    </div>
                                    <div class="col-md-2 text-right">
                                        <span class="default">Default</span>
                                    </div>
                            </div>
                            <div class="shipping-right-down">
                                @if($billingAddress)
                                <div class="billing-info">
                                    {{ $billingAddress->address1 }}
                                </div>
                                <div class="billing-info">
                                    {{ $billingAddress->address2 }}
                                </div>
                                <div class="billing-info">
                                    {{ $billingAddress->city }}
                                </div>
                                <div class="billing-info">
                                    {{ $billingAddress->country->title ?? '' }}
                                </div>
                                <div class="billing-info">
                                    {{ $billingAddress->zipcode }}
                                </div>
                                <div class="text-right">
                                    <a style="color : #024d8d !important;padding-right:5px;" href="{{route('billingaddress')}}">Edit</a>
                                </div>
                                @else
                                <p>No billing address set</p>
                                <div class="text-right">
                                    <a style="color : #024d8d !important;padding-right:5px;" href="{{route('billingaddress')}}">Add</a>
                                </div>
                                @endif
                            </div>
                        </div>

                        @foreach($shippingAddresses as $address)
                                <div class="my-4 border ml-4 p-3" style="width:47.5% !important;">
                                        <div class="row">
                                            <div class="col-10">
                                                <h3 class="shipping-address">Shipping Address</h3>
                                            </div>
                                            <div class="col-md-2">
                                                @if($address->is_default==1)
                                                    <span class="default">Default</span>
                                                @endif
                                            </div>
                                    </div>
                                    <div class="shipping-right-down">
                                        <div class="billing-info">
                                            {{ $address->address1 }}
                                        </div>
                                        <div class="billing-info">
                                            {{ $address->address2 }}
                                        </div>
                                        <div class="billing-info">
                                            {{ $address->city }}
                                        </div>
                                        <div class="billing-info">
                                            {{ $address->country->title ?? '' }}
                                        </div>
                                        <div class="billing-info">
                                            {{ $address->province->title ?? '' }}
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="billing-info">
                                                    {{ $address->zipcode }}
                                                </div>
                                            </div>
                                            <div class="col-6 text-right">
                                                <a onclick="shippingAddress('edit','{{ $address['id'] }}')" style="color : #024d8d !important;padding-right:5px;cursor: pointer;">Edit</a>|
                                                <a style="color : #024d8d !important;padding-right:5px;" href="{{route('delete.more.addresses',$address['id'])}}">Remove</a>
                                                @if($address->is_default==0)
                                                <a style="color : #024d8d !important;padding-right:5px;" href="{{route('set.default.addresses',$address['id'])}}">| Set as Default</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- The Modal -->
    <div class="modal fade mt-5 pt-5" id="myModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

            </div>
        </div>
    </div>

    <script>

        function shippingAddress(action,id = ''){
            if(action == 'add'){
                var path = "{{route('add.shipping.more.addresses')}}";
            }
            else{
                var path = "{{route('edit.more.addresses')}}";
            }

            $.ajax({
                type : 'GET',
                data : {
                    'id' : id,
                },
                url : path,
                success : function(response){
                    $(".modal-content").html(" ");
                    $(".modal-content").html(response);
                    $("#myModal").modal('show');
                },
                error : function(){
                }
            });
        }

       function removeError(){
        $('label[for=billing_address]').removeClass('text-danger');
        $('label[for=shipping_address]').removeClass('text-danger');
        $("#error_address").text("");
       }

       function fetchProvince(value){
            if(value=='USA'){
                $("#province").html($("#usa_province").html());
            }
            if(value=='Canada'){
                $("#province").html($("#canada_province").html());
            }
       }

       function ValidateForm(){
           var country = $("#country").val();
           var zipcode = $("#zipcode").val();

           if(country == 'Canada'){
               if(/^[A-Za-z][0-9][A-Za-z] [0-9][A-Za-z][0-9]$/.test(zipcode) == false){
                   $("#error_zipcode").show();
                   return false;
               }
               else{
                   $("#error_zipcode").hide();
               }
           }

           if(country == 'USA'){
               if(/(^\d{5}$)|(^\d{5}-\d{4}$)/.test(zipcode) == false){
                   $("#error_zipcode").show();
                   return false;
               }
               else{
                   $("#error_zipcode").hide();
               }
           }

       }
   </script>
</main>
@endsection
