{{-- Preview Modal --}}
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <div class="d-flex align-items-center gap-2">
                    <i class="icon-mdi-eye-outline text-primary font-size-18"></i>
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="previewModalLabel">Email Preview</h6>
                        <span class="font-size-12 text-muted" id="previewSubjectText"></span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div id="previewLoading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading preview...</span>
                    </div>
                    <p class="font-size-13 text-muted mt-2">Rendering email template with sample variables...</p>
                </div>
                <iframe id="previewIframe" class="w-100 border-0 d-none" style="min-height: 520px; background: #ffffff;"
                    frameborder="0"></iframe>
            </div>
            <div class="modal-footer bg-light py-2">
                <span class="font-size-12 text-muted me-auto">
                    <i class="icon-mdi-information-outline me-1"></i> Preview demonstrates sample dynamic variable data.
                </span>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- Send Test Modal --}}
<div class="modal fade" id="testEmailModal" tabindex="-1" aria-labelledby="testEmailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <div class="d-flex align-items-center gap-2">
                    <i class="icon-mdi-send text-primary font-size-18"></i>
                    <h6 class="modal-title fw-bold mb-0" id="testEmailModalLabel">Send Test Email</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="testEmailForm">
                @csrf
                <input type="hidden" id="testTemplateId" name="template_id">
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold font-size-13 text-dark">Template</label>
                        <input type="text" id="testTemplateName" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="testRecipientEmail" class="form-label fw-bold font-size-13 text-dark">
                            Recipient Email Address <span class="text-danger">*</span>
                        </label>
                        <input type="email" id="testRecipientEmail" name="test_email" class="form-control"
                            value="{{ auth()->guard('admin')->user()->email ?? '' }}" required
                            placeholder="admin@cancard.com">
                        <div class="form-text font-size-12">The test email will be sent with sample placeholder data.
                        </div>
                    </div>
                    <div id="testEmailAlert" class="alert d-none font-size-13 mb-0"></div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="btnSubmitTest" class="btn btn-primary btn-sm px-3">
                        <i class="icon-mdi-send me-1"></i> Send Now
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
