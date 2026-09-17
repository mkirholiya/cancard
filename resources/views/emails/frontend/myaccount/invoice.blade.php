@auth
@php
    $isPO = ($order['payment_type'] ?? '') === 'Purchase Order' || !empty($order['purchaseno']) || !empty($order['purchasedoc']);
    $isStripePaid = (!empty($order['stripe_status']) && strtolower($order['stripe_status']) === 'succeeded') || !empty($order['payment_id']);
    $isPendingPO = $isPO && !$isStripePaid;
@endphp

<!DOCTYPE html>
<html>
<head>
    <title>Order Invoice </title>
    <link rel="stylesheet" href="{{ asset('assets/icomoon/style.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('frontend/plugins/bootstrap4/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/custom.css') }}">
    <style>
        @media print {
          .noprint {
            visibility: hidden;
          }
        }

        @media print {
          .body {
            border-radius: 0px !important;
            box-shadow: none !important;
            margin:0px !important;
          }
        }

        @media print {
            @page {
                margin-bottom: 0;
            }
            body {
                padding-bottom: 72px ;
            }
        }

    </style>
</head>
<body class="container shadow-lg my-5 py-3 body" style="border-radius: 8px;">
    <div class="clearfix">
        <div class="float-left">
            <a href="{{route('orderdetail',$order['id'])}}" class="btn btn-outline-danger shadow-lg noprint">Go Back</a>
        </div>
        <div class="float-right">
            <button onclick="window.print()" class="btn btn-primary noprint shadow-lg">Print Invoice <i class="icon-print" aria-hidden="true"></i></button>
        </div>
    </div>

    <div class="main-content" id="main_content">
        <div class="row mt-5">
            <div class="col-9">
                <img src="https://cancard.com/frontend\img\cancard-logo.png">
                <p>
                    90 Nolan Court, Unit 14, <br>
                    Markham ON L3R 4L9 <br>
                    Tel: 647-910-1110 Fax: 1-877-966-1110 <br>
                    www.cancard.com <br>
                </p>
            </div>
            <div class="col-3">
                <h1 class="text-center mt-2">Invoice</h1>
                <div class="row bg-light mt-2 font-weight-bold">
                    <div class="col-6">{{ !$isPO ? 'Number' : '' }}</div>
                    <div class="col-6">Date</div>
                </div>

                <div class="row mt-2">
                    <div class="col-6">{{ !$isPO ? $order['invoice_no'] : '' }}</div>
                    <div class="col-6">{{date('d-m-Y',strtotime($order['order_date']))}}</div>
                </div>
                @if($isPendingPO)
                <div class="text-center mt-2">
                    <span class="badge badge-warning text-dark px-2 py-1" style="font-size: 11px;">Payment Pending</span>
                </div>
                @endif
                <p class="text-center mt-2 text-muted font-italic font-weight-bold" style="font-size: 11.5px; line-height: 1.3;">
                    This is a provisional copy. The final invoice will be mailed separately.
                </p>
            </div>
        </div>

        <!-- Address -->
        <div class="row">
            <div class="col-6 pl-5">
                <div class="row">
                    <div class="col-3"><h5>BILL TO :</h5></div>
                    <div class="col-8">
                        <p class="m-0">{{ $order['bfirstname'] }} {{ $order['blastname'] }}</p>
                        <p class="m-0">{{ $order['bstreetaddress1'] }}</p>
                        <p class="m-0">{{ $order['bstreetaddress2'] }}</p>
                        <p class="m-0">{{ $order['bcity'] }} {{ $order['bpostcode'] }}</p>
                        <p class="m-0">{{ $order['bcountry'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-6 pl-5">
                <div class="row">
                    <div class="col-3"><h5>SHIP TO :</h5></div>
                    <div class="col-8">
                        <p class="m-0">{{ $order['sfirstname'] }} {{ $order['blastname'] }}</p>
                        <p class="m-0">{{ $order['sstreetaddress1'] }}</p>
                        <p class="m-0">{{ $order['sstreetaddress2'] }}</p>
                        <p class="m-0">{{ $order['scity'] }} {{ $order['bpostcode'] }}</p>
                        <p class="m-0">{{ $order['scountry'] }}</p>
                    </div>
                </div>
            </div>
        </div>


        <div class="container m-5 px-5">
            <div class="row">
                <div class="col-6">
                    <p class="mb-0"><strong>Customer #: {{ $order['name'] }}</strong></p>
                    <p><strong>{{ $order['email'] }}</strong></p>
                </div>
                <div class="col-6 pl-5">
                    <h5 class="pl-5"> </h5>
                </div>
            </div>
        </div>

        <div>
            <table class="table table-bordered">
                    <tr>
                        <th width="150">DUE DATE</th>
                        <th colspan="3">SHIP VIA</th>
                        <th>F.O.B</th>
                        <th>TERMS</th>
                        <th>P.O.NUMBER</th>
                        <th>ORD DATE</th>
                        <th>SLS REP</th>
                        <th>CURRENCY</th>
                        <th>ORD NO.</th>
                    </tr>

                    <tr>
                        <td><span style="font-size :16px;" class="font-weight-bold">{{date('d-m-Y',strtotime($order['order_date']))}}</span></td>
                        <td  colspan="3">{{$order['ship_via']}}</td>
                        <td>{{$order['fob']}}</td>
                        <td>{{$order['terms']}}</td>
                        <td>{{ $order['purchaseno'] }}</td>
                        <td>{{ $order['order_date'] }}</td>
                        <td>{{$order['sls_rep']}}</td>
                        <td>{{ $order['currency'] }}</td>
                        <td>{{ $order['orderno'] }}</td>
                    </tr>

                    <tr>
                        <th>PART NUMBER</th>
                        <th colspan="4">DESCRIPTION</th>
                        <th>U/M</th>
                        <th>ORD</th>
                        <th>SHIP</th>
                        <th>B.O</th>
                        <th>UNIT PRICE</th>
                        <th>EXT PRICE</th>
                    </tr>

                    @foreach($order['order_items'] ?? [] as $item)
                        <tr>
                            <td>{{$item['id']}}</td>
                            <td colspan="4">{{strip_tags($item['productname'])}}
                                @if(!empty($item['optionname']))<br><small style="color:#666;">{{ $item['optionname'] }}</small>@endif
                                @if(!empty($item['accessories_json']))
                                    @php $accInvM = json_decode($item['accessories_json'], true); @endphp
                                    @if(is_array($accInvM))
                                        @foreach($accInvM as $aim)
                                            @if(is_array($aim))
                                                @php $accP = isset($aim['price']) ? (float) $aim['price'] : 0; @endphp
                                                <br><small style="color:#666;">{{ ($aim['group_name'] ?? '') !== '' ? ($aim['group_name'] ?? '').' — ' : '' }}{{ $aim['item_name'] ?? '' }}@if($accP > 0) (+{{ formatAmount($accP) }})@endif</small>
                                            @endif
                                        @endforeach
                                    @endif
                                @endif
                            </td>
                            <td></td>
                            <td>{{$item['qty']}}</td>
                            <td></td>
                            <td></td>
                            <td><strong>{{ formatAmount($item['price']) }}</strong></td>
                            <td><strong>{{ formatAmount($item['price']*$item['qty']) }}</strong></td>
                        </tr>
                    @endforeach

            </table>

            <p class="text-center">2% SERVICE CHARGE WILL BE ADDED PER MONTH ON OVERDUE ACCOUNTS. GST # R1219-09642</p>

            <div class="sub-total" id="sub_total">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>SUBTOTAL</th>
                            <th>N/A</th>
                            <th>FREIGHT</th>
                            <th>GST</th>
                            <th></th>
                            <th>TOTAL DUE</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td><strong>{{ formatAmount($order['subtotal']) }}</strong></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>0.0</td>
                            <td><strong>{{ formatAmount($order['totalamount']) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if($isPendingPO)
            <div class="alert alert-warning text-center mt-3 font-weight-bold" style="border-left: 4px solid #f59e0b; background: #fffbeb; color: #92400e;">
                <i class="icon-clock mr-1"></i> Payment Status: Payment Pending
            </div>
            @endif
        </div>

    </div>

</body>
</html>

@endauth
