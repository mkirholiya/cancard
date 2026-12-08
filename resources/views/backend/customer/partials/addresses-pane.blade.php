{{--
    Billing & Shipping Addresses pane (shared by View & Edit customer pages).

    @param \Illuminate\Support\Collection  $billingAddresses
    @param \Illuminate\Support\Collection  $shippingAddresses
    @param array                           $countryNames
    @param array                           $provinceNames
    @param \App\Models\User                $customerdetails
    @param bool                            $editable          Show add / edit / delete / default / sync actions
--}}
@php
    $editable          = $editable ?? false;
    $billingAddresses  = $billingAddresses ?? collect();
    $shippingAddresses = $shippingAddresses ?? collect();
@endphp

{{-- Toolbar --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-3 border-bottom">
    <div>
        <h6 class="mb-0 fw-bold" style="color:#0f172a;">Billing &amp; Shipping Addresses</h6>
        <small class="text-muted">
            @if($editable)
                Manage billing and shipping addresses or sync from Spire.
            @else
                Billing and shipping addresses on file.
            @endif
        </small>
    </div>
    @if($editable)
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 btn-open-address-modal"
                    data-type="billing">
                <i class="icon-mdi-plus font-size-14"></i>
                <span>Add Billing Address</span>
            </button>
            <button type="button" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1 btn-open-address-modal"
                    data-type="shipping">
                <i class="icon-mdi-plus font-size-14"></i>
                <span>Add Shipping Address</span>
            </button>
            @if(!empty($customerdetails->customerno))
                <button type="button"
                        class="btn btn-sm btn-info d-inline-flex align-items-center gap-1 btn-sync-customer-spire-contacts"
                        data-url="{{ route('admin.customer.sync.spire.contacts', $customerdetails->id) }}"
                        data-hash="#pane-address">
                    <i class="icon-mdi-refresh font-size-14"></i>
                    <span>Sync from Spire</span>
                </button>
            @endif
        </div>
    @endif
</div>

{{-- Billing & Shipping Columns --}}
<div class="row g-4">
    {{-- Billing Addresses --}}
    <div class="col-lg-6 border-end-md">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <span class="badge badge-soft-primary rounded-pill py-1 px-2.5 d-inline-flex align-items-center gap-1" style="font-size:.78rem;">
                <i class="icon-mdi-credit-card-outline"></i>
                <span>Billing Addresses ({{ $billingAddresses->count() }})</span>
            </span>
        </div>

        @if($billingAddresses->isEmpty())
            <div class="border rounded-3 p-3 text-muted small bg-light">
                No billing address added yet.@if($editable) Click <strong>Add Billing Address</strong> above to create one.@endif
            </div>
        @else
            <div class="d-flex flex-column gap-2">
                @foreach($billingAddresses as $addr)
                    @php
                        $provLabel = $provinceNames[$addr->province_id] ?? $addr->province_id;
                        $countryLabel = $countryNames[$addr->country_id] ?? $addr->country_id;
                        $fullName = trim(($addr->firstname ?? '') . ' ' . ($addr->lastname ?? ''));
                    @endphp
                    <div class="border rounded-3 p-3 position-relative" style="background:#ffffff;">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="d-flex flex-wrap align-items-center gap-1">
                                @if((int) $addr->is_default === 1)
                                    <span class="badge badge-soft-success">Default</span>
                                @endif
                                @if($addr->spire_address_id)
                                    <span class="badge badge-soft-info">Spire</span>
                                @endif
                                @if($addr->company_name)
                                    <strong class="text-dark">{{ $addr->company_name }}</strong>
                                @elseif($fullName !== '')
                                    <strong class="text-dark">{{ $fullName }}</strong>
                                @endif
                            </div>
                            @if($editable)
                                <div class="d-inline-flex gap-1 flex-shrink-0">
                                    @if((int) $addr->is_default !== 1)
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 btn-default-address"
                                                style="font-size:.72rem;"
                                                data-url="{{ route('admin.customer.addresses.default', [$customerdetails->id, $addr->id]) }}"
                                                title="Set as Default">
                                            Default
                                        </button>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 btn-edit-address"
                                            data-address='@json($addr)'
                                            data-update-url="{{ route('admin.customer.addresses.update', [$customerdetails->id, $addr->id]) }}"
                                            title="Edit Address">
                                        <i class="icon-pencil-alt"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-delete-address"
                                            data-url="{{ route('admin.customer.addresses.destroy', [$customerdetails->id, $addr->id]) }}"
                                            title="Delete Address">
                                        <i class="icon-mdi-delete-outline"></i>
                                    </button>
                                </div>
                            @endif
                        </div>
                        @if($addr->company_name && $fullName !== '')
                            <div class="small fw-semibold text-secondary">{{ $fullName }}</div>
                        @endif
                        <div class="small text-body mt-1">
                            @if($addr->address1)<div>{{ $addr->address1 }}</div>@endif
                            @if($addr->address2)<div>{{ $addr->address2 }}</div>@endif
                            <div>
                                {{ implode(', ', array_filter([$addr->city, $provLabel, $addr->zipcode])) }}
                                @if($countryLabel) &middot; {{ $countryLabel }} @endif
                            </div>
                        </div>
                        @if($addr->phone || $addr->fax || $addr->email)
                            <div class="small text-muted mt-1 pt-1 border-top d-flex flex-wrap gap-3">
                                @if($addr->phone)<span><i class="icon-mdi-phone-outline me-1"></i>{{ $addr->phone }}</span>@endif
                                @if($addr->fax)<span><strong>Fax:</strong> {{ $addr->fax }}</span>@endif
                                @if($addr->email)<span><i class="icon-mdi-email-outline me-1"></i>{{ $addr->email }}</span>@endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Shipping Addresses --}}
    <div class="col-lg-6">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <span class="badge badge-soft-success rounded-pill py-1 px-2.5 d-inline-flex align-items-center gap-1" style="font-size:.78rem;">
                <i class="icon-mdi-truck-outline"></i>
                <span>Shipping Addresses ({{ $shippingAddresses->count() }})</span>
            </span>
        </div>

        @if($shippingAddresses->isEmpty())
            <div class="border rounded-3 p-3 text-muted small bg-light">
                No shipping address added yet.@if($editable) Click <strong>Add Shipping Address</strong> above to create one.@endif
            </div>
        @else
            <div class="d-flex flex-column gap-2">
                @foreach($shippingAddresses as $addr)
                    @php
                        $provLabel = $provinceNames[$addr->province_id] ?? $addr->province_id;
                        $countryLabel = $countryNames[$addr->country_id] ?? $addr->country_id;
                        $fullName = trim(($addr->firstname ?? '') . ' ' . ($addr->lastname ?? ''));
                    @endphp
                    <div class="border rounded-3 p-3 position-relative" style="background:#ffffff;">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="d-flex flex-wrap align-items-center gap-1">
                                @if((int) $addr->is_default === 1)
                                    <span class="badge badge-soft-success">Default</span>
                                @endif
                                @if($addr->spire_address_id)
                                    <span class="badge badge-soft-info">Spire</span>
                                @endif
                                @if($addr->ship_id)
                                    <span class="badge bg-light text-dark border">{{ $addr->ship_id }}</span>
                                @endif
                                @if($addr->company_name)
                                    <strong class="text-dark">{{ $addr->company_name }}</strong>
                                @elseif($fullName !== '')
                                    <strong class="text-dark">{{ $fullName }}</strong>
                                @endif
                            </div>
                            @if($editable)
                                <div class="d-inline-flex gap-1 flex-shrink-0">
                                    @if((int) $addr->is_default !== 1)
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 btn-default-address"
                                                style="font-size:.72rem;"
                                                data-url="{{ route('admin.customer.addresses.default', [$customerdetails->id, $addr->id]) }}"
                                                title="Set as Default">
                                            Default
                                        </button>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 btn-edit-address"
                                            data-address='@json($addr)'
                                            data-update-url="{{ route('admin.customer.addresses.update', [$customerdetails->id, $addr->id]) }}"
                                            title="Edit Address">
                                        <i class="icon-pencil-alt"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-delete-address"
                                            data-url="{{ route('admin.customer.addresses.destroy', [$customerdetails->id, $addr->id]) }}"
                                            title="Delete Address">
                                        <i class="icon-mdi-delete-outline"></i>
                                    </button>
                                </div>
                            @endif
                        </div>
                        @if($addr->company_name && $fullName !== '')
                            <div class="small fw-semibold text-secondary">{{ $fullName }}</div>
                        @endif
                        <div class="small text-body mt-1">
                            @if($addr->address1)<div>{{ $addr->address1 }}</div>@endif
                            @if($addr->address2)<div>{{ $addr->address2 }}</div>@endif
                            <div>
                                {{ implode(', ', array_filter([$addr->city, $provLabel, $addr->zipcode])) }}
                                @if($countryLabel) &middot; {{ $countryLabel }} @endif
                            </div>
                        </div>
                        @if($addr->phone || $addr->fax || $addr->email)
                            <div class="small text-muted mt-1 pt-1 border-top d-flex flex-wrap gap-3">
                                @if($addr->phone)<span><i class="icon-mdi-phone-outline me-1"></i>{{ $addr->phone }}</span>@endif
                                @if($addr->fax)<span><strong>Fax:</strong> {{ $addr->fax }}</span>@endif
                                @if($addr->email)<span><i class="icon-mdi-email-outline me-1"></i>{{ $addr->email }}</span>@endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
