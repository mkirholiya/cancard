{{-- Add / Edit Communication or Note Modal + AJAX handlers (shared by View & Edit customer pages) --}}
<div class="modal fade" id="customerCommunicationModal" tabindex="-1" aria-labelledby="customerCommunicationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="customer-communication-modal-form" method="POST" action="{{ route('admin.customer.communications.store', $customerdetails->id) }}">
                @csrf
                <input type="hidden" name="_method" id="comm_form_method" value="POST">
                <input type="hidden" name="type" id="comm_type" value="communication">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="customerCommunicationModalLabel">Add Communication</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold small" for="comm_subject">Subject <span class="text-danger">*</span></label>
                            <input id="comm_subject" name="subject" type="text" class="form-control form-control-sm" maxlength="255" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small" for="comm_communicated_at">Date &amp; Time</label>
                            <input id="comm_communicated_at" name="communicated_at" type="datetime-local" class="form-control form-control-sm">
                        </div>
                        <div class="col-12 comm-field-communication">
                            <label class="form-label fw-semibold small" for="comm_recipient_to">To</label>
                            <input id="comm_recipient_to" name="recipient_to" type="text" class="form-control form-control-sm" placeholder="Recipient emails, comma separated">
                        </div>
                        <div class="col-md-4 comm-field-note d-none">
                            <label class="form-label fw-semibold small" for="comm_due_date">Due Date</label>
                            <input id="comm_due_date" name="due_date" type="date" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small" for="comm_body">Message <span class="text-danger">*</span></label>
                            <textarea id="comm_body" name="body" rows="7" class="form-control form-control-sm" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary px-3" id="comm_save_btn" style="background:#0958a3;border-color:#0958a3;">
                        Save Communication
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const storeCommunicationUrl = "{{ route('admin.customer.communications.store', $customerdetails->id) }}";

        function reloadOnCommHash(hash) {
            window.location.hash = hash;
            window.location.reload();
        }

        function toggleCommunicationFields(type) {
            const isNote = type === 'note';
            $('.comm-field-communication').toggleClass('d-none', isNote);
            $('.comm-field-note').toggleClass('d-none', !isNote);
            $('#comm_save_btn').text(isNote ? 'Save Note' : 'Save Communication');
        }

        function nowForDatetimeLocal() {
            const d = new Date();
            d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
            return d.toISOString().slice(0, 16);
        }

        $(() => {
            if (['#pane-communications', '#pane-notes'].includes(window.location.hash)) {
                const tabId = window.location.hash === '#pane-notes' ? 'tab-notes' : 'tab-communications';
                const targetTab = document.getElementById(tabId);
                if (targetTab && window.bootstrap && bootstrap.Tab) {
                    new bootstrap.Tab(targetTab).show();
                } else if (targetTab) {
                    $('#' + tabId).trigger('click');
                }
            }
        });

        $(document).on('click', '.btn-open-communication-modal', function () {
            const type = $(this).data('type') || 'communication';
            const $form = $('#customer-communication-modal-form');
            $form[0].reset();
            $form.attr('action', storeCommunicationUrl);
            $('#comm_form_method').val('POST');
            $('#comm_type').val(type);
            $('#comm_communicated_at').val(nowForDatetimeLocal());
            $('#customerCommunicationModalLabel').text(type === 'note' ? 'Add Note' : 'Add Communication');
            toggleCommunicationFields(type);
            $('#customerCommunicationModal').modal('show');
        });

        $(document).on('click', '.btn-edit-communication', function () {
            const rec = $(this).data('record') || {};
            const $form = $('#customer-communication-modal-form');
            $form[0].reset();
            $form.attr('action', $(this).data('update-url'));
            $('#comm_form_method').val('PUT');
            $('#comm_type').val(rec.type || 'communication');
            $('#comm_subject').val(rec.subject || '');
            $('#comm_body').val(rec.body || '');
            $('#comm_recipient_to').val(rec.recipient_to || '');
            $('#comm_communicated_at').val(rec.communicated_at || '');
            $('#comm_due_date').val(rec.due_date || '');
            $('#customerCommunicationModalLabel').text(rec.type === 'note' ? 'Edit Note' : 'Edit Communication');
            toggleCommunicationFields(rec.type);
            $('#customerCommunicationModal').modal('show');
        });

        $('#customer-communication-modal-form').on('submit', function (e) {
            e.preventDefault();
            const $form = $(this);
            const $btn = $form.find('button[type="submit"]');
            const origHtml = $btn.html();
            const hash = $('#comm_type').val() === 'note' ? '#pane-notes' : '#pane-communications';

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
                        $('#customerCommunicationModal').modal('hide');
                        setTimeout(() => reloadOnCommHash(hash), 350);
                    } else {
                        toastr.error(res.message || 'Could not save record.');
                    }
                },
                error: function (xhr) {
                    $btn.prop('disabled', false).html(origHtml);
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function (key, value) {
                            toastr.error(Array.isArray(value) ? value[0] : value);
                        });
                    } else {
                        toastr.error(xhr.responseJSON?.message || 'An error occurred while saving.');
                    }
                }
            });
        });

        $(document).on('click', '.btn-delete-communication', function () {
            const url = $(this).data('url');
            const label = $(this).data('label') || 'Record';
            const hash = $(this).data('hash') || '#pane-communications';
            Swal.fire({
                title: `Delete ${label}?`,
                text: `Are you sure you want to remove this ${label.toLowerCase()}?`,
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
                            setTimeout(() => reloadOnCommHash(hash), 300);
                        } else {
                            toastr.error(res.message || `Could not delete ${label.toLowerCase()}.`);
                        }
                    },
                    error: xhr => toastr.error(xhr.responseJSON?.message || `Could not delete ${label.toLowerCase()}.`)
                });
            });
        });

        $(document).on('click', '.btn-sync-customer-spire-communications', function () {
            const $btn = $(this);
            const targetHash = $btn.data('hash') || '#pane-communications';
            const origHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i> Syncing...');
            $.ajax({
                url: $btn.data('url'),
                type: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: res => {
                    if (res.success) {
                        toastr.success(res.message);
                        setTimeout(() => reloadOnCommHash(targetHash), 400);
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
