<div class="modal fade" id="uploadQuoteModal" tabindex="-1" aria-labelledby="uploadQuoteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadQuoteModalLabel">Upload Quote File <span id="quote-number"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="uploadQuoteForm" action="{{ route('admin.quotes.upload') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="quote_id" id="quote_id">
                    <div class="mb-3">
                        <label class="form-label">Quote Files (PDF only, max 2MB each, max 4 files)</label>
                        <div id="fileInputsContainer" class="file-inputs">
                            <div class="file-input-row mb-2 d-flex align-items-center">
                                <input class="form-control" type="file" name="quote_files[]" accept=".pdf">
                                <button type="button" class="btn btn-sm btn-success ms-2 add-file-btn">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <small class="text-muted">You can upload up to 4 PDF files.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message (Optional)</label>
                        <textarea class="form-control" name="message" rows="3" placeholder="Add a message for the customer"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- End Modal --}}

<script>
$(document).ready(function() {
    $(document).on('click', '.add-file-btn', function() {
        var container = $('#fileInputsContainer');
        if (container.find('.file-input-row').length >= 4) {
            alert('Maximum 4 files allowed');
            return;
        }

        var newRow = $('<div class="file-input-row mb-2 d-flex align-items-center">' +
            '<input class="form-control" type="file" name="quote_files[]" accept=".pdf">' +
            '<button type="button" class="btn btn-sm btn-success ms-2 add-file-btn">' +
            '<i class="fas fa-plus"></i>' +
            '</button>' +
            '<button type="button" class="btn btn-sm btn-danger ms-1 remove-file-btn">' +
            '<i class="fas fa-minus"></i>' +
            '</button>' +
            '</div>');

        container.append(newRow);
        updatePlusButtons();
    });

    $(document).on('click', '.remove-file-btn', function() {
        var container = $('#fileInputsContainer');
        if (container.find('.file-input-row').length <= 1) return;

        $(this).closest('.file-input-row').remove();
        updatePlusButtons();
    });

    function updatePlusButtons() {
        var rows = $('#fileInputsContainer .file-input-row');
        rows.find('.add-file-btn').hide();
        rows.last().find('.add-file-btn').show();
    }

    $(document).on('hidden.bs.modal', '#uploadQuoteModal', function () {
        $('#fileInputsContainer').html(
            '<div class="file-input-row mb-2 d-flex align-items-center">' +
            '<input class="form-control" type="file" name="quote_files[]" accept=".pdf">' +
            '<button type="button" class="btn btn-sm btn-success ms-2 add-file-btn">' +
            '<i class="fas fa-plus"></i>' +
            '</button>' +
            '</div>'
        );
    });
});
</script>
