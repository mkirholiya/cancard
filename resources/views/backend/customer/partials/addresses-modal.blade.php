{{-- Add / Edit Billing or Shipping Address Modal + AJAX handlers (shared by View & Edit customer pages) --}}
<div class="modal fade" id="customerAddressModal" tabindex="-1" aria-labelledby="customerAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="customer-address-modal-form" method="POST" action="{{ route('admin.customer.addresses.store', $customerdetails->id) }}">
                @csrf
                <input type="hidden" name="_method" id="addr_form_method" value="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="customerAddressModalLabel">Add Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="addr_type">Address Type <span class="text-danger">*</span></label>
                            <select id="addr_type" name="address_type" class="form-select form-select-sm" required>
                                <option value="billing">Billing Address</option>
                                <option value="shipping">Shipping Address</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="addr_ship_id">Ship ID / Location Code</label>
                            <input id="addr_ship_id" name="ship_id" type="text" class="form-control form-control-sm" placeholder="Optional (e.g. MAIN, WHSE)">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="addr_firstname">First Name</label>
                            <input id="addr_firstname" name="firstname" type="text" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="addr_lastname">Last Name</label>
                            <input id="addr_lastname" name="lastname" type="text" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small" for="addr_company_name">Company Name</label>
                            <input id="addr_company_name" name="company_name" type="text" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small" for="addr_address1">Address Line 1 <span class="text-danger">*</span></label>
                            <input id="addr_address1" name="address1" type="text" class="form-control form-control-sm" placeholder="Street address, P.O. box" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small" for="addr_address2">Address Line 2</label>
                            <input id="addr_address2" name="address2" type="text" class="form-control form-control-sm" placeholder="Apartment, suite, unit, building">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="addr_city">City <span class="text-danger">*</span></label>
                            <input id="addr_city" name="city" type="text" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="addr_zipcode">Zip / Postal Code <span class="text-danger">*</span></label>
                            <input id="addr_zipcode" name="zipcode" type="text" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="addr_country_id">Country <span class="text-danger">*</span></label>
                            <select id="addr_country_id" name="country_id" class="form-select form-select-sm" required>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}">{{ $country->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="addr_province_id">State / Province</label>
                            <select id="addr_province_id" name="province_id" class="form-select form-select-sm">
                                <option value="">Select State / Province</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small" for="addr_phone">Phone</label>
                            <input id="addr_phone" name="phone" type="text" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small" for="addr_fax">Fax</label>
                            <input id="addr_fax" name="fax" type="text" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small" for="addr_email">Email</label>
                            <input id="addr_email" name="email" type="email" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="addr_is_default" name="is_default">
                                <label class="form-check-label small fw-semibold" for="addr_is_default">
                                    Set as default address
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary px-3" id="addr_modal_save_btn" style="background:#0958a3;border-color:#0958a3;">
                        Save Address
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const allProvinces = @json($provinces->map(fn($p) => ['id' => (string) $p->id, 'country_id' => (string) $p->country_id, 'title' => $p->title])->values());
        const storeAddressUrl = "{{ route('admin.customer.addresses.store', $customerdetails->id) }}";

        function populateProvinceOptions(countryVal, selectedProvince) {
            const $prov = $('#addr_province_id');
            $prov.empty().append('<option value="">Select State / Province</option>');

            const matching = allProvinces.filter(p => p.country_id === String(countryVal || ''));
            matching.forEach(p => {
                $prov.append($('<option>', { value: p.id, text: p.title }));
            });

            if (selectedProvince !== null && selectedProvince !== undefined && String(selectedProvince) !== '') {
                const selStr = String(selectedProvince);
                if ($prov.find(`option[value="${selStr.replace(/"/g, '\\"')}"]`).length === 0) {
                    $prov.append($('<option>', { value: selStr, text: selStr }));
                }
                $prov.val(selStr);
            }
        }

        function ensureCountryOption(countryVal) {
            const $country = $('#addr_country_id');
            if (countryVal !== null && countryVal !== undefined && String(countryVal) !== '') {
                const cStr = String(countryVal);
                if ($country.find(`option[value="${cStr.replace(/"/g, '\\"')}"]`).length === 0) {
                    $country.append($('<option>', { value: cStr, text: cStr }));
                }
                $country.val(cStr);
            } else {
                $country.val($country.find('option:first').val());
            }
        }

        function reloadOnAddressesTab() {
            window.location.hash = '#pane-address';
            window.location.reload();
        }

        $(() => {
            if (window.location.hash === '#pane-address') {
                const targetTab = document.getElementById('tab-address');
                if (targetTab && window.bootstrap && bootstrap.Tab) {
                    new bootstrap.Tab(targetTab).show();
                } else if (targetTab) {
                    $('#tab-address').trigger('click');
                }
            }
        });

        $('#addr_country_id').on('change', function () {
            populateProvinceOptions($(this).val(), '');
        });

        $(document).on('click', '.btn-open-address-modal', function () {
            const type = $(this).data('type') || 'billing';
            const $form = $('#customer-address-modal-form');
            $form[0].reset();
            $form.attr('action', storeAddressUrl);
            $('#addr_form_method').val('POST');
            $('#addr_type').val(type);
            $('#customerAddressModalLabel').text(type === 'shipping' ? 'Add Shipping Address' : 'Add Billing Address');
            ensureCountryOption('1');
            populateProvinceOptions($('#addr_country_id').val(), '');
            $('#customerAddressModal').modal('show');
        });

        $(document).on('click', '.btn-edit-address', function () {
            const addr = $(this).data('address') || {};
            const updateUrl = $(this).data('update-url');
            const $form = $('#customer-address-modal-form');
            $form[0].reset();
            $form.attr('action', updateUrl);
            $('#addr_form_method').val('PUT');
            $('#customerAddressModalLabel').text(addr.address_type === 'shipping' ? 'Edit Shipping Address' : 'Edit Billing Address');

            $('#addr_type').val(addr.address_type || 'billing');
            $('#addr_ship_id').val(addr.ship_id || '');
            $('#addr_firstname').val(addr.firstname || '');
            $('#addr_lastname').val(addr.lastname || '');
            $('#addr_company_name').val(addr.company_name || '');
            $('#addr_address1').val(addr.address1 || '');
            $('#addr_address2').val(addr.address2 || '');
            $('#addr_city').val(addr.city || '');
            $('#addr_zipcode').val(addr.zipcode || '');
            $('#addr_phone').val(addr.phone || '');
            $('#addr_fax').val(addr.fax || '');
            $('#addr_email').val(addr.email || '');
            $('#addr_is_default').prop('checked', parseInt(addr.is_default, 10) === 1);

            ensureCountryOption(addr.country_id || '1');
            populateProvinceOptions($('#addr_country_id').val(), addr.province_id || '');
            $('#customerAddressModal').modal('show');
        });

        $('#customer-address-modal-form').on('submit', function (e) {
            e.preventDefault();
            const $form = $(this);
            const $btn = $form.find('button[type="submit"]');
            const origHtml = $btn.html();

            $btn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i> Saving...');

            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: new FormData($form[0]),
                processData: false,
                contentType: false,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                success: function (res) {
                    $btn.prop('disabled', false).html(origHtml);
                    if (res.success) {
                        toastr.success(res.message);
                        $('#customerAddressModal').modal('hide');
                        setTimeout(reloadOnAddressesTab, 350);
                    } else {
                        toastr.error(res.message || 'Could not save address.');
                    }
                },
                error: function (xhr) {
                    $btn.prop('disabled', false).html(origHtml);
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function (key, value) {
                            toastr.error(Array.isArray(value) ? value[0] : value);
                        });
                    } else {
                        toastr.error(xhr.responseJSON?.message || 'An error occurred while saving address.');
                    }
                }
            });
        });

        $(document).on('click', '.btn-default-address', function () {
            const url = $(this).data('url');
            $.ajax({
                url: url,
                type: 'POST',
                data: { _method: 'PATCH', _token: '{{ csrf_token() }}' },
                success: res => {
                    if (res.success) {
                        toastr.success(res.message);
                        setTimeout(reloadOnAddressesTab, 300);
                    } else {
                        toastr.error(res.message || 'Could not update default address.');
                    }
                },
                error: xhr => toastr.error(xhr.responseJSON?.message || 'Could not update default address.')
            });
        });

        $(document).on('click', '.btn-delete-address', function () {
            const url = $(this).data('url');
            Swal.fire({
                title: 'Delete Address?',
                text: 'Are you sure you want to remove this address?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Yes, delete'
            }).then(result => {
                if (!result.isConfirmed) return;
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
                    success: res => {
                        if (res.success) {
                            toastr.success(res.message);
                            setTimeout(reloadOnAddressesTab, 300);
                        } else {
                            toastr.error(res.message || 'Could not delete address.');
                        }
                    },
                    error: xhr => toastr.error(xhr.responseJSON?.message || 'Could not delete address.')
                });
            });
        });
    })();
</script>
@endpush
