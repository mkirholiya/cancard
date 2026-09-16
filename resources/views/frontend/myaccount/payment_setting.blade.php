@extends('layouts.frontend')
@section('content')

    <main class="main-container profilearea bg-light">
        <div class="myaccount-wrap py-4">
            <div class="container">
                <div class="myaccount-content-block row">
                    <div class="col-md-3">
                        @include('frontend.myaccount.leftsidebar')
                    </div>
                    <div class="col-md-9">
                        <div class="right-con address-profile-con">
                            <!-- Page Header -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h2 class="h4 mb-0 pt-0 text-dark font-weight-bold">
                                            <i class="icon-money-bill-1 mr-2 text-primary"></i>Payment Settings
                                        </h2>
                                        <small class="text-muted">Manage your saved payment methods</small>
                                    </div>
                                    <button class="btn btn-primary btn-sm text-white header-service-tickets-btn" data-toggle="modal" data-target="#myModal">
                                        <i class="icon-plus mr-1"></i>
                                        Add Payment Method
                                    </button>
                                </div>
                            </div>

                            <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                                <div class="card-body">
                                    @if (session()->has('message'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            {{ session()->get('message') }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif
                                    @if (session()->has('error'))
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            {{ session()->get('error') }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif

                                    @if (count($paymentsetting) > 0)
                                        <div class="table-responsive">
                                            <table class="table table-hover payment-table">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Cardholder Name</th>
                                                        <th>Card Number</th>
                                                        <th>Expires</th>
                                                        <th class="text-center">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($paymentsetting as $payment)
                                                        <tr class="payment-row">
                                                            <td class="align-middle">
                                                                <div class="d-flex align-items-center">
                                                                    <i class="icon-credit-card text-muted mr-3"></i>
                                                                    <span class="font-weight-bold">{{ $payment->name }}</span>
                                                                </div>
                                                            </td>
                                                            <td class="align-middle">
                                                                <span class="font-mono">{{ str_pad(substr($payment->card_number, -4), strlen($payment->card_number), '•', STR_PAD_LEFT) }}</span>
                                                                @if ($payment->set_default == 1)
                                                                    <span class="badge badge-success ml-2">Default</span>
                                                                @endif
                                                            </td>
                                                            <td class="align-middle">
                                                                <span class="text-muted">{{ $payment->expiration_month }}/{{ $payment->expiration_year }}</span>
                                                            </td>
                                                            <td class="align-middle text-center">
                                                                <a href="{{ route('editpayment', $payment->id) }}" class="btn btn-sm btn-outline-primary action-btn mr-2">
                                                                    <i class="icon-edit"></i>
                                                                </a>
                                                                <a href="{{ route('deletepayment', $payment->id) }}" class="btn btn-sm btn-outline-danger action-btn">
                                                                    <i class="icon-trash"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center py-4 bg-white rounded">
                                            <i class="icon-credit-card text-muted mb-3 display-3"></i>
                                            <h6 class="text-muted mt-2 mb-0"><i class="icon-info-circle  text-primary"></i> No payment methods Found</h6>
                                            <small class="text-muted mb-3 d-block">Add a credit or debit card for faster checkout</small>
                                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#myModal">
                                                <i class="icon-plus mr-1"></i>Add Payment Method
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- The Modal -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius: 8px;">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">
                        <i class="icon-credit-card mr-2"></i>Add Credit/Debit Card
                    </h4>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form action="{{ route('addpaymentsetting') }}" method="POST">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $customerdata->id }}">

                        <div class="form-row">
                            <div class="col-12 form-group required mb-3">
                                <label class="control-label font-weight-bold" for="name">Cardholder Name</label>
                                <input class="form-control payment-input" name="name" id="name" placeholder="Enter name on card" type="text" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col-12 form-group required mb-3">
                                <label class="control-label font-weight-bold" for="card_number">Card Number</label>
                                <input autocomplete="off" class="form-control payment-input card-num" placeholder="XXXX XXXX XXXX XXXX" name="card_number" id="card_number" type="text" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col-md-4 form-group cvc required mb-3">
                                <label class="control-label font-weight-bold" for="cvv">CVV</label>
                                <input autocomplete="off" class="form-control payment-input card-cvc" placeholder="123" name="cvv" id="cvv" type="text" required>
                            </div>

                            <div class="col-md-4 form-group expiration required mb-3">
                                <label class="control-label font-weight-bold" for="expiration_month">Expiration Month</label>
                                <select class="form-control payment-input" name="expiration_month" id="expiration_month" required>
                                    <option value="">MM</option>
                                    @for($month = 1; $month <= 12; $month++)
                                        <option value="{{ sprintf('%02d', $month) }}">{{ sprintf('%02d', $month) }}</option>
                                    @endfor
                                </select>
                            </div>

                            <div class="col-md-4 form-group expiration required mb-3">
                                <label class="control-label font-weight-bold" for="expiration_year">Expiration Year</label>
                                <select class="form-control payment-input" name="expiration_year" id="expiration_year" required>
                                    <option value="">YYYY</option>
                                    @for($year = date('Y'); $year <= date('Y') + 10; $year++)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col-12 form-group mb-3">
                                <div class="form-check">
                                    <label class="form-check-label d-flex align-items-center" for="defaultCheck1">
                                        <input class="form-check-input mr-2" type="checkbox" name="set_default" value="1" id="defaultCheck1">
                                        <span class="text-muted">Set as default payment method</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Modal footer -->
                        <div class="modal-footer border-0">
                            <button type="submit" class="btn btn-success">
                                <i class="icon-save mr-2"></i>Save Card
                            </button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                <i class="icon-times mr-2"></i>Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

<style>
.bg-light {
    background-color: #f8f9fa !important;
}

.page-header {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    box-shadow: 0 1px 6px rgba(0,0,0,0.04);
    margin-bottom: 1.5rem;
}

.add-payment-btn {
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.add-payment-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
}

.payment-table {
    border-radius: 8px;
    overflow: hidden;
}

.payment-table thead th {
    border-bottom: 2px solid #e9ecef;
    font-weight: 600;
    color: #495057;
    background-color: #f8f9fa;
}

.payment-row {
    transition: all 0.2s ease;
}

.payment-row:hover {
    background-color: #f8f9fa;
    transform: translateX(2px);
}

.font-mono {
    font-family: 'Courier New', monospace;
    letter-spacing: 1px;
}

.action-btn {
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.action-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
}

.payment-input {
    border-radius: 6px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.payment-input:focus {
    border-color: var(--success);
    box-shadow: 0 0 0 0.2rem rgba(40,167,69,0.25);
}

.btn {
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
}

.modal-content {
    border: none;
}

.modal-header {
    border-radius: 8px 8px 0 0;
}

.modal-footer {
    border-radius: 0 0 8px 8px;
}

@media (max-width: 768px) {
    .page-header {
        padding: 1rem;
    }

    .page-header .d-flex {
        flex-direction: column;
        align-items: flex-start !important;
    }

    .add-payment-btn {
        margin-top: 1rem;
        width: 100%;
    }
}
</style>
