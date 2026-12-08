{{-- Add / Edit Customer Contact Modal + AJAX handlers (shared by View & Edit customer pages) --}}
<div class="modal fade" id="customerContactModal" tabindex="-1" aria-labelledby="customerContactModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="customer-contact-modal-form" method="POST" action="{{ route('admin.customer.contacts.store', $customerdetails->id) }}">
                @csrf
                <input type="hidden" name="_method" id="contact_form_method" value="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="customerContactModalLabel">Add Contact</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="contact_name">Name <span class="text-danger">*</span></label>
                            <input id="contact_name" name="name" type="text" class="form-control form-control-sm" maxlength="255" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="contact_type">Contact Type</label>
                            <input id="contact_type" name="contact_type" type="text" class="form-control form-control-sm" maxlength="100" placeholder="e.g. Main, Purchasing, Accounts Payable">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="contact_address_type">Address Type</label>
                            <select id="contact_address_type" name="address_type" class="form-select form-select-sm">
                                <option value="billing">Billing</option>
                                <option value="shipping">Shipping</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small" for="contact_ship_id">Ship ID / Location Code</label>
                            <input id="contact_ship_id" name="ship_id" type="text" class="form-control form-control-sm" maxlength="100" placeholder="Optional (for shipping contacts)">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small" for="contact_phone">Phone</label>
                            <input id="contact_phone" name="phone" type="text" class="form-control form-control-sm" maxlength="50">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small" for="contact_cell">Cellphone</label>
                            <input id="contact_cell" name="cell" type="text" class="form-control form-control-sm" maxlength="50">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small" for="contact_fax">Fax</label>
                            <input id="contact_fax" name="fax" type="text" class="form-control form-control-sm" maxlength="50">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small" for="contact_email">Email</label>
                            <input id="contact_email" name="email" type="email" class="form-control form-control-sm" maxlength="255">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary px-3" id="contact_save_btn" style="background:#0958a3;border-color:#0958a3;">
                        Save Contact
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const storeContactUrl = "{{ route('admin.customer.contacts.store', $customerdetails->id) }}";

        function reloadOnContactsHash(hash) {
            window.location.hash = hash || '#pane-contacts';
            window.location.reload();
        }

        $(() => {
            if (window.location.hash === '#pane-contacts') {
                const targetTab = document.getElementById('tab-contacts');
                if (targetTab && window.bootstrap && bootstrap.Tab) {
                    new bootstrap.Tab(targetTab).show();
                } else if (targetTab) {
                    $('#tab-contacts').trigger('click');
                }
            }
        });

        $(document).on('click', '.btn-open-contact-modal', function () {
            const $form = $('#customer-contact-modal-form');
            $form[0].reset();
            $form.attr('action', storeContactUrl);
            $('#contact_form_method').val('POST');
            $('#contact_address_type').val('billing');
            $('#customerContactModalLabel').text('Add Contact');
            $('#contact_save_btn').text('Save Contact');
            $('#customerContactModal').modal('show');
        });

        $(document).on('click', '.btn-edit-contact', function () {
            const rec = $(this).data('contact') || {};
            const $form = $('#customer-contact-modal-form');
            $form[0].reset();
            $form.attr('action', $(this).data('update-url'));
            $('#contact_form_method').val('PUT');
            $('#contact_name').val(rec.name || '');
            $('#contact_type').val(rec.contact_type || '');
            $('#contact_address_type').val(rec.address_type || 'billing');
            $('#contact_ship_id').val(rec.ship_id || '');
            $('#contact_phone').val(rec.phone || '');
            $('#contact_cell').val(rec.cell || '');
            $('#contact_fax').val(rec.fax || '');
            $('#contact_email').val(rec.email || '');
            $('#customerContactModalLabel').text('Edit Contact');
            $('#contact_save_btn').text('Update Contact');
            $('#customerContactModal').modal('show');
        });

        $('#customer-contact-modal-form').on('submit', function (e) {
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
                        $('#customerContactModal').modal('hide');
                        setTimeout(() => reloadOnContactsHash('#pane-contacts'), 350);
                    } else {
                        toastr.error(res.message || 'Could not save contact.');
                    }
                },
                error: function (xhr) {
                    $btn.prop('disabled', false).html(origHtml);
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function (key, value) {
                            toastr.error(Array.isArray(value) ? value[0] : value);
                        });
                    } else {
                        toastr.error(xhr.responseJSON?.message || 'An error occurred while saving contact.');
                    }
                }
            });
        });

        $(document).on('click', '.btn-delete-contact', function () {
            const url = $(this).data('url');
            Swal.fire({
                title: 'Delete Contact?',
                text: 'Are you sure you want to remove this contact?',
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
                            setTimeout(() => reloadOnContactsHash('#pane-contacts'), 300);
                        } else {
                            toastr.error(res.message || 'Could not delete contact.');
                        }
                    },
                    error: xhr => toastr.error(xhr.responseJSON?.message || 'Could not delete contact.')
                });
            });
        });

        $(document).on('click', '.btn-sync-customer-spire-contacts', function () {
            const $btn = $(this);
            const targetHash = $btn.data('hash') || '#pane-contacts';
            const origHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i> Syncing...');
            $.ajax({
                url: $btn.data('url'),
                type: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: res => {
                    if (res.success) {
                        toastr.success(res.message);
                        setTimeout(() => reloadOnContactsHash(targetHash), 400);
                    } else {
                        $btn.prop('disabled', false).html(origHtml);
                        toastr.error(res.message || 'Sync failed.');
                    }
                },
                error: xhr => {
                    $btn.prop('disabled', false).html(origHtml);
                    toastr.error(xhr.responseJSON?.message || 'Spire sync failed.');
                }
            });
        });
    })();
</script>
@endpush
