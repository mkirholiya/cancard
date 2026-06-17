@extends('layouts.frontend')
@section('content')
    <main class="main-container myaccountquote">
        <div class="myaccount-wrap">
            <div class="container">
                <div class="myaccount-content-block row my-5">
                    <div class="col-md-3">
                        @include('frontend.myaccount.leftsidebar')
                    </div>
                    <div class="col-md-9">
                        <div class="right-con orders-con">
                            <h3 class="h4 mb-4 text-primary">Quote Details</h3>
                            <div class="orders-details row mb-4">
                                <div class="order-content col-md-6 col-sm-12">
                                    <div class="order-content-details card shadow-sm">
                                        <div class="card-body">
                                            <h4 class="h5 card-title mb-0">Quote ID : <small>{{ $quote->quoteno }}</small></h4>
                                            <h4 class="h5 card-title mb-0">Name : <small>{{ $quote->firstname }} {{ $quote->lastname }}</small></h4>
                                            <h4 class="h5 card-title mb-0">Company Name : <small>{{ $quote->company_name }}</small></h4>
                                            <h4 class="h5 card-title mb-0">Email : <small>{{ $quote->email }}</small></h4>
                                            <h4 class="h5 card-title mb-0">Phone : <small>{{ $quote->phone }}</small></h4>
                                            <h4 class="h5 card-title mb-0">Date : <small>{{ formatDate($quote->created_at) }}</small></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="orders-deatils-1 row">

                                <div class="order-content col-md-12 col-sm-12">
                                    <div class="order-content-details card shadow-sm">
                                        <div class="card-header">
                                            <h4 class="h5 mb-0">Products</h4>
                                        </div>
                                        <div class="card-body p-0">


                                            <table class="table ps-table ps-table--product mb-0">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th class="th-ps-product__thumbnail">Image</th>
                                                        <th class="ps-product__name">Product name</th>
                                                        <th class="ps-product__quantity text-center">Quantity</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    @foreach ($quoteitems as $quoteitem)
                                                        <tr>
                                                            <td class="align-middle">
                                                                <div class="">
                                                                    <a class="ps-product__image"
                                                                        href="{{ route('productdetail', $quoteitem->slug) }}">
                                                                        <figure><img
                                                                                src="{{ Storage::disk()->url('uploads/product/' . $quoteitem->productimage) }}"
                                                                                alt class="img-fluid rounded"
                                                                                style="max-width: 80px; height: auto;">
                                                                        </figure>
                                                                    </a>
                                                                </div>
                                                            </td>
                                                            <td class="ps-product__name align-middle"> <a
                                                                    href="{{ route('productdetail', $quoteitem->slug) }}"
                                                                    class="text-primary font-weight-bold">{{ $quoteitem->productname }}</a>
                                                                @if ($quoteitem->optionname != '')
                                                                    <br><span class="text-muted small">Option :
                                                                        {{ $quoteitem->optionname }}</span>
                                                                @endif
                                                                @if (!empty($quoteitem->accessories_label))
                                                                    <br><span class="text-muted small">Accessories:
                                                                        {{ $quoteitem->accessories_label }}</span>
                                                                @endif
                                                            </td>

                                                            <td class="ps-product__quantity align-middle text-center">
                                                                <span
                                                                    class="badge badge-secondary">{{ $quoteitem->qty }}</span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </main>
@endsection
