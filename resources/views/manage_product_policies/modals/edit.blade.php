<!-- Edit Product Modal -->
<div class="modal fade" id="editProductPoliciesModal" tabindex="-1" aria-labelledby="editProductPoliciesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl px-3">
        <div class="modal-content">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="editProductPoliciesModalLabel">Edit Product Policy</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ url(Request::segment(1) . '/store_product_policy') }}"
                  method="post"
                  enctype="multipart/form-data"
                  id="editPolicyForm">

                @csrf

                <input type="hidden" name="id" class="editPolicyId">

                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="row">

                        <!-- Policy Title -->
                        <div class="col-md-12 mb-3">
                            <label>Policy Title <span class="text-danger">*</span></label>
                            <input type="text" name="policy_title" class="form-control editPolicyTitle" required>
                        </div>

                        <!-- Policy Type -->
                        <div class="col-md-12 mb-3">
                            <label>Policy Type <span class="text-danger">*</span></label>
                            <select name="policy_type" class="form-select editPolicyType" required>
                                <option value="">Select Type</option>
                                <option value="return">Return</option>
                                <option value="warranty">Warranty</option>
                                <option value="listing">Listing</option>
                                <option value="shipping">Shipping</option>
                                <option value="general">General</option>
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="col-md-12 mb-3">
                            <label>Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control editPolicyDescription" rows="5" required></textarea>
                        </div>

                        <!-- Applicable Categories -->
                        <label>Applicable Categories <span class="text-danger">*</span></label>
                        <div class="col-md-12 mb-3">

                            <!-- FIXED: Unique ID for EDIT modal -->
                            <div id="editCategoryContainer"></div>

                            <button type="button" class="btn btn-sm btn-success add-edit-category-btn">
                                + Add Category
                            </button>

                            <!-- FIXED: correct name (no []) -->
                            <textarea name="applicable_categories" id="editApplicableCategoriesJson" hidden></textarea>
                        </div>

                        <!-- Is Mandatory -->
                        <div class="col-md-6 mb-3">
                            <label>Is Mandatory?</label>
                            <select name="is_mandatory" class="form-select editPolicyMandatory" required>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>

                        <!-- Visible to Vendor -->
                        <div class="col-md-6 mb-3">
                            <label>Visible to Vendor?</label>
                            <select name="visible_to_vendor" class="form-select editPolicyTovendor" required>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Policy</button>
                </div>

            </form>
        </div>
    </div>
</div>
