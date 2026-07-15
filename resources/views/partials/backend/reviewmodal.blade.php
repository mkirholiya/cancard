<!-- Modal -->
<div class="modal fade" id="editreviewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit Product Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="edit-review-form">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit-id">
                <input type="hidden" name="star_rating" id="edit-rating">

                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Product</label>
                                <input type="text" id="edit-product" class="form-control" readonly>
                            </div>

                            <div class="mb-3">
                                <label>User</label>
                                <input type="text" id="edit-user" class="form-control" readonly>
                            </div>

                            <div class="mb-3">
                                <label>Star Rating</label><br>
                                <div class="star-rating">
                                    @for($i=1;$i<=5;$i++)
                                        <i class="icon-mdi-star-outline star" data-rating="{{ $i }}"></i>
                                    @endfor
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Comments</label>
                                <textarea id="edit-comments" class="form-control" rows="5" name="comments"></textarea>
                            </div>

                            <div class="mb-3">
                                <label>Status</label>
                                <select id="edit-status" class="form-select" name="status">
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Created At</label>
                                <input type="text" id="edit-created" class="form-control" readonly>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- End of Modal -->

@push('styles')
<style>
    .star-rating {
        color: #ffc107;
        font-size: 24px;
    }
    .star-rating .icon-mdi-star {
        color: #ffc107;
    }
</style>
@endpush

@push('scripts')
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\ReviewRequest', '#edit-review-form', [], '#editreviewModal') !!}
@endpush
