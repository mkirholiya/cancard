@component('mail::message')
@php
$order=$data['order'];
$orderno=$order->orderno;
$orderpaymentdetail=$data['orderpaymentdetail'];
$fullname=$order->bfirstname.' '.$order->blastname;
$orderitems=$data['orderitems'];
$orderdate=$order->order_date;

$subtotal = $order->subtotal;
$couponcode = $order->couponcode;
$discountamount = $order->discountamount;
$totalamount = $order->totalamount;
$payment_type = $order->payment_type;
$purchasedoc = $order->purchasedoc;
$purchaseno=$order->purchaseno;

$orderpaymentdetailcheck=0;
$payment_method='';
$txn_id='';
if(!empty($orderpaymentdetail)){
$orderpaymentdetailcheck=1;
 $payment_method=$orderpaymentdetail->payment_method;
   $txn_id=$orderpaymentdetail->txn_id;
}

@endphp
# New Customer Order {{$orderno}},
You have received an order from {{$order->email}}.
@if($order->companyname != '')
**Company:** {{$order->companyname}}
@endif
**Email:** {{$order->email}}
**Phone:** {{$order->phone}}
[Order {{$orderno}}] ({{ $orderdate }})

@if(!empty($order->ordernotes))
@component('mail::panel')
**Customer Order Notes / Instructions:**  
{{ $order->ordernotes }}
@endcomponent
@endif

#Items
@component('mail::table')

| Product | Qty | Configuration | Unit price |
| :------------- | :---: | :------------- | :------------- |
@foreach ($orderitems as $orderitem)
@php
$configCell = \App\Services\ProductAccessoryService::orderItemConfigurationSummary($orderitem->optionname ?? null, $orderitem->accessories_json ?? null);
@endphp
| {{ Str::limit($orderitem->productname, 60) }} | {{ $orderitem->qty }} | {{ Str::limit($configCell, 220) }} | {{ formatAmount($orderitem->price) }}
@endforeach

@endcomponent

@component('mail::table')
|     |     |
|-----|-----|
|Subtotal  |{{ formatAmount($subtotal) }}   |
@if(!empty($discountamount) && $discountamount > 0)
@php $subtotalAfterDiscount = max(0, (float)$subtotal - (float)$discountamount); @endphp
|Discounted {{ $couponcode ? $couponcode : '' }} (-{{ formatAmount($discountamount) }})  |{{ formatAmount($subtotalAfterDiscount) }}   |
@endif
@if(isset($order->tax) && $order->tax > 0)
|Tax  |{{ formatAmount($order->tax) }}   |
@endif
@if(isset($order->shipping) && $order->shipping > 0)
|Shipping  |{{ formatAmount($order->shipping) }}   |
@endif
|Total  |{{ formatAmount($totalamount) }}   |
|Payment Type  | {{$payment_type}}   |
@if($payment_type=='Purchase Order' && $order->purchaseno!='')
| Purchase Order No  | {{$purchaseno}}   |
@endif
@if($purchasedoc!=''&& $payment_type=='Purchase Order' )
|Purchase Order | <a href="{{ asset('storage/uploads/orders/'.$purchasedoc) }}">Click Here</a>   |
@endif
@if(!empty($orderpaymentdetailcheck) && $payment_type=='Online Paid')
| Payment Method  | {{ $payment_method }}   |
| Transaction NO  | {{ $txn_id }}   |
@endif
@endcomponent

@component('mail::table')

| Billing Address | Shipping Address |
| :------------- | :------------- |
@if($order->sfirstname=='' && $order->slastname=='')
| {{$order->bfirstname}} {{$order->blastname}} | {{$order->sfirstname}} {{$order->slastname}} |
| {{$order->bstreetaddress1}} | {{$order->sstreetaddress1}} |
| {{$order->bstreetaddress2}} | {{$order->sstreetaddress2}} |
| {{$order->bcity}} | {{$order->scity}} |
| {{$order->bpostcode}} | {{$order->spostcode}} |
| {{$order->bcountry}} | {{$order->scountry}} |
| {{$order->email}} | |
@else
| {{$order->bfirstname}} {{$order->blastname}} | {{$order->sfirstname}} {{$order->sfirstname}} |
| {{$order->bstreetaddress1}} | {{$order->sstreetaddress1}} |
| {{$order->bstreetaddress2}} | {{$order->sstreetaddress2}} |
| {{$order->bcity}} | {{$order->scity}} |
| {{$order->bpostcode}} | {{$order->spostcode}} |
| {{$order->bcountry}} | {{$order->scountry}} |
| {{$order->email}} | |
@endif

@endcomponent


Thanks,

{{ config('app.name') }}
@endcomponent
