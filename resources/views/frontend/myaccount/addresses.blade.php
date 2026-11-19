@extends('layouts.frontend')
@section('content')

    <main class="main-container addressarea bg-light">
        <div class="myaccount-wrap py-4">
            <div class="container">
                <div class="myaccount-content-block row">
                    <div class="col-md-3">
                        @include('frontend.myaccount.leftsidebar')
                    </div>
                    <div class="col-md-9">
                        <div class="right-con addresses-con">
                            <!-- Compact Header Section -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h2 class="h4 mb-1 text-dark font-weight-bold pt-0">
                                            <i class="icon-map-marked-alt mr-2 text-primary"></i>My Addresses
                                        </h2>
                                        <small class="text-muted">Manage your billing and shipping addresses</small>
                                    </div>
                                    
                                    <button class="btn btn-primary btn-sm text-white header-service-tickets-btn add-shipping-address" data-action="add">
                                        <i class="icon-plus mr-1"></i>
                                        Add Address
                                    </button>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Billing Addresses Section -->
                                <div class="col-12 mb-3">
                                    <div class="section-header mb-2">
                                        <h4 class="h6 mb-0">
                                            <i class="icon-file-invoice-dollar mr-2 text-primary"></i>
                                            Billing Addresses
                                            <span class="badge badge-primary ml-2">{{ count($billingAddresses) }}</span>
                                        </h4>
                                        <hr class="mt-1">
                                    </div>

                                    @if (empty($billingAddresses))
                                        <div class="empty-state text-center py-3 bg-white rounded shadow-sm border">
                                            <i class="icon-home fa-2x text-muted mb-2"></i>
                                            <h6 class="text-muted mb-2">No Billing Address</h6>
                                            <small class="text-muted mb-3 d-block">Add your billing address to complete
                                                checkout faster</small>
                                            <a href="{{ route('billingaddress') }}" class="btn btn-primary btn-sm">
                                                <i class="icon-plus mr-1"></i>Add Billing Address
                                            </a>
                                        </div>
                                    @else
                                        <div class="row">
                                            @foreach ($billingAddresses as $address)
                                                <div class="col-lg-4 mb-3">
                                                    <div class="card address-card h-100 border-0 shadow-sm hover-lift">
                                                        <div class="card-body p-3">
                                                            <div
                                                                class="d-flex justify-content-between align-items-start mb-2">
                                                                <div class="address-type">
                                                                    <h6 class="card-title mb-1">
                                                                        <i class="icon-home mr-2 text-primary"></i>Billing
                                                                    </h6>
                                                                    @if ($address->is_default == 1)
                                                                        <span class="badge badge-success badge-sm">
                                                                            <i class="icon-check-circle mr-1"></i>Default
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                                <div class="address-actions">
                                                                    <div class="dropdown">
                                                                        <button
                                                                            class="btn btn-sm btn-link dropdown-toggle text-primary"
                                                                            type="button" data-toggle="dropdown">
                                                                            <i class="icon-ellipsis-v"></i>
                                                                        </button>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <button
                                                                                class="dropdown-item edit-shipping-address"
                                                                                data-action="edit"
                                                                                data-id="{{ $address->id }}">
                                                                                <i
                                                                                    class="icon-edit mr-2 text-primary"></i>Edit
                                                                            </button>
                                                                            @if ($address->is_default == 0)
                                                                                <a href="{{ route('set.default.addresses', $address->id) }}"
                                                                                    class="dropdown-item">
                                                                                    <i
                                                                                        class="icon-star mr-2 text-warning"></i>Set
                                                                                    as Default
                                                                                </a>
                                                                            @endif
                                                                            <div class="dropdown-divider"></div>
                                                                            <button
                                                                                class="dropdown-item text-danger remove-shipping-address"
                                                                                data-id="{{ $address->id }}"
                                                                                data-default="{{ $address->is_default }}">
                                                                                <i class="icon-trash mr-2"></i>Remove
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="address-details">
                                                                <address class="mb-0 small">
                                                                    <div class="font-weight-bold text-dark mb-1">
                                                                        {{ $address->firstname }} {{ $address->lastname }}
                                                                    </div>
                                                                    <div class="text-muted">
                                                                        <div>{{ $address->address1 }}</div>
                                                                        @if ($address->address2)
                                                                            <div>{{ $address->address2 }}</div>
                                                                        @endif
                                                                        <div>{{ $address->city }}, @if ($address->province && isset($address->province->title))
                                                                                {{ $address->province->title }},
                                                                            @endif
                                                                            {{ $address->country && isset($address->country->title) ? $address->country->title : $address->country }}
                                                                            {{ $address->zipcode }}</div>
                                                                    </div>
                                                                </address>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <!-- Shipping Addresses Section -->
                                <div class="col-12">
                                    <div class="section-header mb-2">
                                        <h4 class="h6 mb-0">
                                            <i class="icon-shipping-fast mr-2 text-info"></i>
                                            Shipping Addresses
                                            <span class="badge badge-info ml-2">{{ count($shippingAddresses) }}</span>
                                        </h4>
                                        <hr class="mt-1">
                                    </div>

                                    @if (empty($shippingAddresses))
                                        <div class="empty-state text-center py-3 bg-white rounded shadow-sm border">
                                            <i class="icon-truck fa-2x text-muted mb-2"></i>
                                            <h6 class="text-muted mb-2">No Shipping Addresses</h6>
                                            <small class="text-muted mb-3 d-block">Add shipping addresses for faster
                                                checkout</small>
                                            <a href="{{ route('add.shipping.more.addresses') }}"
                                                class="btn btn-info btn-sm">
                                                <i class="icon-plus mr-1"></i>Add Shipping Address
                                            </a>
                                        </div>
                                    @else
                                        <div class="row">
                                            @foreach ($shippingAddresses as $address)
                                                <div class="col-lg-4 mb-3">
                                                    <div class="card address-card h-100 border-0 shadow-sm hover-lift">
                                                        <div class="card-body p-3">
                                                            <div
                                                                class="d-flex justify-content-between align-items-start mb-2">
                                                                <div class="address-type">
                                                                    <h6 class="card-title mb-1">
                                                                        <i
                                                                            class="icon-shipping-fast mr-2 text-info"></i>Shipping
                                                                    </h6>
                                                                    @if ($address->is_default == 1)
                                                                        <span class="badge badge-success badge-sm">
                                                                            <i class="icon-check-circle mr-1"></i>Default
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                                <div class="address-actions">
                                                                    <div class="dropdown">
                                                                        <button
                                                                            class="btn btn-sm btn-link dropdown-toggle text-primary"
                                                                            type="button" data-toggle="dropdown">
                                                                            <i class="icon-ellipsis-v"></i>
                                                                        </button>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <button
                                                                                class="dropdown-item edit-shipping-address"
                                                                                data-action="edit"
                                                                                data-id="{{ $address->id }}">
                                                                                <i
                                                                                    class="icon-edit mr-2 text-primary"></i>Edit
                                                                            </button>
                                                                            @if ($address->is_default == 0)
                                                                                <a href="{{ route('set.default.addresses', $address->id) }}"
                                                                                    class="dropdown-item">
                                                                                    <i
                                                                                        class="icon-star mr-2 text-warning"></i>Set
                                                                                    as Default
                                                                                </a>
                                                                            @endif
                                                                            <div class="dropdown-divider"></div>
                                                                            <button
                                                                                class="dropdown-item text-danger remove-shipping-address"
                                                                                data-id="{{ $address->id }}"
                                                                                data-default="{{ $address->is_default }}">
                                                                                <i class="icon-trash mr-2"></i>Remove
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="address-details">
                                                                <address class="mb-0 small">
                                                                    <div class="font-weight-bold text-dark mb-1">
                                                                        {{ $address->firstname }} {{ $address->lastname }}
                                                                    </div>
                                                                    <div class="text-muted">
                                                                        <div>{{ $address->address1 }}</div>
                                                                        @if ($address->address2)
                                                                            <div>{{ $address->address2 }}</div>
                                                                        @endif
                                                                        <div>{{ $address->city }}, @if ($address->province && isset($address->province->title))
                                                                                {{ $address->province->title }},
                                                                            @endif
                                                                            {{ $address->country && isset($address->country->title) ? $address->country->title : $address->country }}
                                                                            {{ $address->zipcode }}</div>
                                                                    </div>
                                                                </address>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- The Modal -->
        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-md modal-dialog-centered" role="document">
                <div class="modal-content" id="address_edit_add">
                </div>
            </div>
        </div>

        <!-- Custom CSS -->
        <style>
            .modal-dialog .card-body {
                padding: 0px;
            }
            .badge-primary {
                background: var(--blue-600) !important;
            }

            .bg-light {
                background-color: #f8f9fa !important;
            }

            .address-card {
                transition: all 0.3s ease;
                border-radius: 8px;
            }

            .address-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08) !important;
            }

            .hover-lift {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .empty-state {
                border-radius: 8px;
                transition: all 0.3s ease;
            }

            .empty-state:hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            }

            .section-header h4 {
                font-weight: 600;
                color: #2c3e50;
            }

            .badge {
                font-size: 0.7rem;
                padding: 0.25rem 0.5rem;
                border-radius: 50px;
            }

            .badge-sm {
                font-size: 0.65rem;
                padding: 0.2rem 0.4rem;
            }

            .btn {
                border-radius: 6px;
                font-weight: 500;
                transition: all 0.3s ease;
            }

            .btn:hover {
                transform: translateY(-1px);
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
            }

            .dropdown-menu {
                border-radius: 6px;
                border: none;
                box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            }

            .dropdown-item {
                font-size: 0.875rem;
            }

            .addresses-con .dropdown-toggle::after {
                display: none;
            }

            .dropdown-item:hover {
                background-color: #f8f9fa;
            }

            .address-details address {
                font-style: normal;
                line-height: 1.4;
            }

            .page-header {
                background: white;
                padding: .5rem 1.5rem;
                border-radius: 8px;
                box-shadow: 0 1px 6px rgba(0, 0, 0, 0.04);
                margin-bottom: 1.5rem;
            }

            .modal-content {
                border-radius: 8px;
                border: none;
            }

            .modal-header {
                border-bottom: 1px solid #e9ecef;
                padding: 1rem;
            }

            @media (max-width: 768px) {
                .page-header {
                    padding: 1rem;
                }

                .address-card {
                    margin-bottom: 0.75rem;
                }
            }
        </style>

        {!! JsValidator::formRequest('App\Http\Requests\Frontend\AddressRequest', '#address-form') !!}

        <script>
            // Function to open edit modal for a given address ID
            function openEditAddressModal(addressId) {
                var path = "{{ route('edit.more.addresses') }}";
                
                $.ajax({
                    type: 'GET',
                    data: {
                        'id': addressId,
                    },
                    url: path,
                    beforeSend: function() {
                        $('#address_edit_add').html(
                            '<div class="text-center p-4"><i class="icon-spinner fa-spin fa-2x text-primary"></i><p class="mt-3">Loading form...</p></div>'
                            );
                    },
                    success: function(response) {
                        $("#address_edit_add").html(response);
                        $("#myModal").modal('show');
                        // Trigger address type change to show/hide firstname/lastname fields
                        setTimeout(function() {
                            $('input[name="address_type"]:checked').trigger('change');
                        }, 100);
                    },
                    error: function() {
                        $('#address_edit_add').html(
                            '<div class="alert alert-danger m-3"><i class="icon-exclamation-triangle mr-2"></i>Error loading address form. Please try again.</div>'
                        );
                    }
                });
            }

            // Auto-open edit modal if coming from route parameter (address/{id})
            $(document).ready(function() {
                // Get the address ID from the route parameter if present
                const addressId = "{{ $editAddressId ?? null }}";
                
                if (addressId) {
                    openEditAddressModal(addressId);
                }
            });

            $(document).on('click', '.add-shipping-address, .edit-shipping-address', function() {
                var action = $(this).data('action');
                var id = $(this).data('id') || '';

                if (action == 'add') {
                    var path = "{{ route('add.shipping.more.addresses') }}";
                } else {
                    var path = "{{ route('edit.more.addresses') }}";
                }

                $.ajax({
                    type: 'GET',
                    data: {
                        'id': id,
                    },
                    url: path,
                    beforeSend: function() {
                        $('#address_edit_add').html(
                            '<div class="text-center p-4"><i class="icon-spinner fa-spin fa-2x text-primary"></i><p class="mt-3">Loading form...</p></div>'
                            );
                    },
                    success: function(response) {
                        $("#address_edit_add").html(response);
                        $("#myModal").modal('show');
                        // Trigger address type change to show/hide firstname/lastname fields
                        setTimeout(function() {
                            $('input[name="address_type"]:checked').trigger('change');
                        }, 100);
                    },
                    error: function() {
                        $('#address_edit_add').html(
                            '<div class="alert alert-danger m-3"><i class="icon-exclamation-triangle mr-2"></i>Error loading address form. Please try again.</div>'
                        );
                    }
                });
            });

            $(document).on('click', '.remove-shipping-address', function() {
                var address_id = $(this).data('id');
                var default_address = $(this).data('default');

                var msg = "Confirm remove this Shipping Address?";
                if (default_address == 1) {
                    msg = "Confirm remove your Default Shipping Address?";
                }

                Swal.fire({
                    title: "Confirm Removal",
                    text: msg,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, Remove",
                    cancelButtonText: "Cancel",
                    confirmButtonColor: "#dc3545",
                    cancelButtonColor: "#6c757d",
                    reverseButtons: true

                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: 'GET',
                            url: "delete-more-address/" + address_id,
                            beforeSend: function() {
                                Swal.fire({
                                    title: 'Removing...',
                                    text: 'Please wait while we remove the address.',
                                    allowOutsideClick: false,
                                    didOpen: () => {
                                        Swal.showLoading();

                                    }
                                });
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: 'Success!',
                                    text: response.message,
                                    icon: 'success',
                                    timer: 2000,
                                    showConfirmButton: false

                                }).then(() => {
                                    window.location.reload();

                                });
                            },
                            error: function(response) {
                                let errorMessage = 'Failed to remove address. Please try again.';
                                if (response.responseJSON && response.responseJSON.message) {
                                    errorMessage = response.responseJSON.message;

                                }
                                Swal.fire({
                                    title: 'Error!',
                                    text: errorMessage,
                                    icon: 'error'

                                });
                                console.log(response);
                            }
                        });
                    }
                });
            });

            function removeError() {
                $('label[for=billing_address]').removeClass('text-danger');
                $('label[for=shipping_address]').removeClass('text-danger');
                $("#error_address").text("");
            }

            $(document).on('change', '#country', function() {
                let country_id = $(this).val();

                $.ajax({
                    type: 'GET',
                    url: "/api/provinces?country_id=" + country_id,
                    beforeSend: function() {
                        $("#province").html('<option value="">Loading provinces...</option>');
                    },
                    success: function(response) {
                        var options = '<option value="">Select Province</option>';
                        $.each(response, function(index, province) {
                            options += '<option value="' + province.id + '">' + province.title +
                                '</option>';
                        });
                        $("#province").html(options);
                    },
                    error: function() {
                        $("#province").html('<option value="">Error loading provinces</option>');
                    }
                });
            });

            // Handle address type change for dynamically loaded modal content
            $(document).on('change', 'input[name="address_type"]', function() {
                if ($(this).val() === 'shipping') {
                    $('#firstname').closest('.form-group').hide();
                    $('#lastname').closest('.form-group').hide();
                    $('#firstname').removeAttr('required').val('');
                    $('#lastname').removeAttr('required').val('');
                } else {
                    $('#firstname').closest('.form-group').show();
                    $('#lastname').closest('.form-group').show();
                    $('#firstname').attr('required', 'required');
                    $('#lastname').attr('required', 'required');
                }
            });

            // Add smooth scroll behavior
            $(document).ready(function() {
                $('html, body').animate({
                    scrollTop: 0
                }, 100);
            });
        </script>
    </main>
@endsection
