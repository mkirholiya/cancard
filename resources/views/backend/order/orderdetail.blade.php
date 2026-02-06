@extends('admin.adminmaster')
@section('admincontent')

<div class="container-fluid">

    <div class="align-items-center mb-6">
        <a href="{{ route('adminorders') }}" class="text-blue-600 hover:text-blue-800">
            <i class='bx bx-arrow-back mr-1'></i> Back to Orders
        </a>
        <h1 class="text-2xl font-bold mt-2 mb-4"><strong>ORDER DETAILS</strong></h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">

            <div class="card">
                <div class="card-body p-4 mt-2">

                    <div class="row">
                        <div class="col-md-8">
                            <p class="mb-2 h2">Order {{ $order->orderno }}</p>
                            Placed on {{ formatDate($order->created_at) }}
                        </div>

                        <div class="col-md-4 text-end">
                            <span class="alert alert-success text-center h5 px-2 py-1">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>

                    <hr>

                    <form method="post" action="{{ route('adminorderupdate', $order->id) }}">
                        @csrf
                        <input type="hidden" name="purchasedoc" value="{{ $order->purchasedoc }}">
                        <input type="hidden" name="email" value="{{ $order->email }}">

                        <div class="row">
                            <div class="col-md-3">
                                <label>Status</label>

                                @php
                                    $all_status = App\Models\Order::ORDER_STATUSES;
                                @endphp

                                <select class="form-select" name="status">
                                    @foreach ($all_status as $key => $value)
                                        <option value="{{ $key }}" {{ $order->status == $key ? 'selected' : '' }}>
                                            {{ $value }}
                                        </option>
                                    @endforeach
                                </select>

                                <button class="btn btn-primary mt-3">Update</button>
                            </div>

                            <div class="col-md-3">
                                <label>PO Number</label>
                                <input type="number" name="po_no" class="form-control" value="{{ $order->purchaseno }}">
                            </div>

                            <div class="col-md-3">
                                <label>Spier Order Number</label>
                                <input type="number" name="spier_order_number" class="form-control"
                                       value="{{ $order->spier_order_number ?? '' }}">
                            </div>

                            <div class="col-md-3">
                                <label>Order Value</label>
                                <p class="h4">{{ formatAmount($order->totalamount) }}</p>
                                <input type="hidden" name="price" value="{{ $order->totalamount }}">
                            </div>
                        </div>
                    </form>
                </div>

                {{-- ORDER ITEMS --}}
                <div class="col-md-12">
                    <div class="card-body p-4 mt-2">

                        <h5 class="mb-3">Order Items</h5>

                        <table class="table table-bordered table-striped table-condensed">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Product</th>
                                    <th>Option</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orderitems as $item)
                                    <tr>
                                        <td>
                                            @if($item->product && $item->product->productimage)
                                                <img src="{{ asset('storage/uploads/product/' . $item->product->productimage) }}"
                                                     class="img-fluid img-thumbnail" style="max-width:60px">
                                            @else
                                                <img src="{{ asset('images/no-product-image.png') }}"
                                                     class="img-fluid img-thumbnail" style="max-width:60px">
                                            @endif
                                        </td>

                                        <td>
                                            @if($item->product && $item->product->slug)
                                                <a href="{{ route('productdetail', $item->product->slug) }}">
                                                    {{ $item->product ? $item->product->productname : 'Product not available' }}
                                                </a>
                                            @else
                                                {{ $item->product ? $item->product->productname : 'Product not available' }}
                                            @endif
                                        </td>

                                        <td>{{ $item->optionname ? 'Option: ' . $item->optionname : '' }}</td>
                                        <td>{{ $item->qty }}</td>
                                        <td>{{ formatAmount($item->price) }}</td>
                                        <td>{{ formatAmount($item->price * $item->qty) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- ADDRESSES + SUMMARY --}}
                        <div class="row">

                            {{-- SHIPPING ADDRESS --}}
                            <div class="col-md-6">
                                <div class="card-header"><strong>Shipping Address</strong></div>
                                <div class="card-body">
                                    <p class="mb-0">{{ $order->sfirstname }} {{ $order->slastname }}</p>
                                    <p class="mb-0">{{ $order->sstreetaddress1 }}</p>
                                    <p class="mb-0">{{ $order->sstreetaddress2 }}</p>
                                    <p class="mb-0">{{ $order->scity }} {{ $order->spostcode }}</p>
                                    <p class="mb-0">{{ $order->scountry }}</p>
                                </div>
                            </div>

                            {{-- ORDER SUMMARY --}}
                            <div class="col-md-6">
                                <div class="card-header"><strong>Order Summary</strong></div>
                                <div class="card-body">

                                    <div class="d-flex justify-content-between">
                                        <span class="mb-1">Subtotal:</span> <strong>{{ formatAmount($order->subtotal) }}</strong>
                                    </div>

                                    @if ($order->discountamount)
                                        <div class="d-flex justify-content-between">
                                            <span class="mb-1">
                                                Discount
                                                @if ($order->couponcode)
                                                    ({{ $order->couponcode }})
                                                @endif
                                            </span>
                                            <strong>{{ formatAmount($order->discountamount) }}</strong>
                                        </div>
                                    @endif

                                    @if (isset($order->tax))
                                        <div class="d-flex justify-content-between">
                                            <span class="mb-1">Tax:</span> <strong>{{ formatAmount($order->tax) }}</strong>
                                        </div>
                                    @endif

                                    @if ($order->shipping)
                                        <div class="d-flex justify-content-between">
                                            <span class="mb-1">Shipping:</span> <strong>{{ formatAmount($order->shipping) }}</strong>
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-between">
                                        <span class="mb-1">Total:</span> <strong>{{ formatAmount($order->totalamount) }}</strong>
                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <span class="mb-1">Payment Mode:</span>
                                        <strong>{{ $order->payment_type }}</strong>
                                    </div>

                                    {{-- PO INFO --}}
                                    @if ($order->payment_type == 'Purchase Order')

                                        @if ($order->purchaseno)
                                            <div class="d-flex justify-content-between">
                                                <span>PO Number:</span>
                                                <strong>{{ $order->purchaseno }}</strong>
                                            </div>
                                        @endif

                                        @if ($order->purchasedoc)
                                            @php
                                                $exists = Storage::disk('public')->exists('/uploads/orders/'.$order->purchasedoc);
                                            @endphp
                                            @if ($exists)
                                                <div class="d-flex justify-content-between">
                                                    <span>PO Document:</span>
                                                    <strong>
                                                        <a href="{{ asset('storage/uploads/orders/'.$order->purchasedoc) }}" target="_blank">View</a>
                                                    </strong>
                                                </div>
                                            @endif
                                        @endif

                                    @endif

                                    <a href="{{ route('admin.invoice', $order->id) }}"
                                       class="btn btn-primary  mt-2">
                                        View | Print Invoice
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- BILLING --}}
                        <div class="row mt-4">

                            <div class="col-md-6">
                                <div class="card-header"><strong>Billing Address</strong></div>
                                <div class="card-body">
                                    <p class="mb-0">{{ $order->bfirstname }} {{ $order->blastname }}</p>
                                    <p class="mb-0">{{ $order->bstreetaddress1 }}</p>
                                    <p class="mb-0">{{ $order->bstreetaddress2 }}</p>
                                    <p class="mb-0">{{ $order->bcity }} {{ $order->bpostcode }}</p>
                                    <p class="mb-0">{{ $order->bcountry }}</p>
                                    <p class="mb-0">{{ $order->email }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card-header"><strong>Invoice Type</strong></div>

                                <div class="card-body">
                                    <form method="post" action="{{ route('adminOrderInvoiceTypeUpdate', $order->id) }}"
                                          enctype="multipart/form-data">
                                        @csrf

                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="radio"
                                                       value="1"
                                                       name="invoice_type"
                                                       id="invoice_upload"
                                                       {{ $order->invoice_type == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="invoice_upload">
                                                    Upload BV Invoice
                                                    @if ($order->invoice_type == '1')
                                                        (<span class="text-danger">Uploaded</span>)
                                                    @endif
                                                </label>
                                            </div>

                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="radio"
                                                       value="2"
                                                       name="invoice_type"
                                                       id="invoice_generate"
                                                       {{ $order->invoice_type == '2' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="invoice_generate">
                                                    Generate Invoice Automatically
                                                    @if ($order->invoice_type == '2')
                                                        (<span class="text-danger">Generated</span>)
                                                    @endif
                                                </label>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <input id="invoice_file"
                                                   accept="application/pdf"
                                                   name="invoice_file"
                                                   type="file"
                                                   class="form-control"
                                                   {{ $order->invoice_type == '1' ? '' : 'disabled' }}>
                                            @error('invoice_file')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <button class="btn btn-primary ">Submit</button>
                                    </form>
                                </div>
                            </div>

                            {{-- TRACKING DETAILS --}}
                            <div class="col-md-12">
                                <div class="card-header"><strong>Tracking Details</strong></div>
                                <div class="card-body">

                                    <form method="post" action="{{ route('updatetrackingdetails', $order->id) }}"
                                          onsubmit="return ValidatForm()">
                                        @csrf

                                        <div class="row">
                                            <div class="col-md-3 mb-3">
                                                <label>Tracking No</label>
                                                <input type="text" name="trackingno" class="form-control"
                                                       value="{{ $order->trackingno }}">
                                            </div>

                                            <div class="col-md-3 mb-3">
                                                <label>Tracking Link</label>
                                                <input type="text" name="trackingurl" class="form-control"
                                                       id="trackingurl" value="{{ $order->trackingurl }}">
                                                <small id="url_error" class="text-danger"></small>
                                            </div>

                                            <div class="col-md-3 mb-3">
                                                <label>Tracking Notes</label>
                                                <input type="text" name="trackingdetails" class="form-control"
                                                       value="{{ $order->trackingdetails }}">
                                            </div>

                                            <div class="col-md-3 mb-3">
                                                <label>Ship Via</label>
                                                <input type="text" name="ship_via" class="form-control"
                                                       value="{{ $order->ship_via }}">
                                            </div>

                                            <div class="col-md-3 mb-3">
                                                <label>F.O.B</label>
                                                <input type="text" name="fob" class="form-control"
                                                       value="{{ $order->fob }}">
                                            </div>

                                            <div class="col-md-3 mb-3">
                                                <label>Terms</label>
                                                <input type="text" name="terms" class="form-control"
                                                       value="{{ $order->terms }}">
                                            </div>

                                            <div class="col-md-3 mb-3">
                                                <label>SLS REP</label>
                                                <input type="text" name="sls_rep" class="form-control"
                                                       value="{{ $order->sls_rep }}">
                                            </div>

                                            <div class="col-md-3 mb-3">
                                                <label>U/M</label>
                                                <input type="text" name="um" class="form-control"
                                                       value="{{ $order->um }}">
                                            </div>
                                        </div>

                                        <button class="btn btn-primary  mt-3">Update Tracking</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        {{-- INVOICE TYPE SECTION (RESTORED FROM OLD PAGE) --}}
                        <div class="row mt-4">

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- URL VALIDATION + INVOICE SWITCH LOGIC --}}
<script>
    function ValidatForm() {
        let url = $("#trackingurl").val();

        if (url) {
            if (!isUrlValid(url)) {
                $("#url_error").html(
                    "Please enter a valid URL<br>Example: https://www.example.com/"
                );
                return false;
            } else {
                $("#url_error").text("");
                return true;
            }
        }
    }

    function isUrlValid(url) {
        return /^(https?|s?ftp):\/\/.+$/i.test(url);
    }

    $(document).ready(function () {
        $("input[name='invoice_type']").on('change', function () {
            if ($(this).val() === '1') {
                $("#invoice_file").prop('disabled', false);
            } else {
                $("#invoice_file").prop('disabled', true);
            }
        });
    });
</script>

@endsection
