<!-- Add Product Modal -->
<div class="modal fade" id="addProductPoliciesModal" tabindex="-1" aria-labelledby="addProductPoliciesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl px-3">
        <div class="modal-content">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="addProductPoliciesModalLabel">Add product policies</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url(Request::segment(1) . '/store_product_policy') }}" method="post" id="addPolicyForm">
                @csrf
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="row">

                        <!-- Policy Title -->
                        <div class="col-md-12 mb-3">
                            <label>Policy Title <span class="text-danger">*</span></label>
                            <input type="text" name="policy_title" class="form-control" placeholder="Enter policy title" required>
                        </div>

                        <!-- Policy Type -->
                        <div class="col-md-12 mb-3">
                            <label>Policy Type <span class="text-danger">*</span></label>
                            <select name="policy_type" class="form-select" required>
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
                            <textarea name="description" class="form-control" rows="5" placeholder="Enter policy description" required></textarea>
                        </div>

                        <!-- Applicable Categories -->
                        <label for="" > Applicable Categories <span class="text-danger">*</span> </label>
                        <div class="col-md-12 mb-3">
                            <div id="categoryContainer">
                                <div class="input-group mb-2 category-item">
                                    <input type="text" class="form-control category-input" placeholder="Enter category">
                                    <!-- NO remove button for the first one -->
                                </div>
                            </div>

                            <button type="button" class="btn btn-sm btn-success" id="addCategoryBtn">+ Add Category</button>

                            <textarea name="applicable_categories[]" multiple id="applicableCategoriesJson" class="form-control mt-2" hidden></textarea>
                        </div>
                        <!-- Is Mandatory -->
                        <div class="col-md-6 mb-3">
                            <label>Is Mandatory? <span class="text-danger">*</span></label>
                            <select name="is_mandatory" class="form-select" required>
                                <option value="1">Yes (Mandatory)</option>
                                <option value="0">No (Optional)</option>
                            </select>
                        </div>

                        <!-- Visible to Vendor -->
                        <div class="col-md-6 mb-3">
                            <label>Visible to Vendor? <span class="text-danger">*</span></label>
                            <select name="visible_to_vendor" class="form-select" required>
                                <option value="1">Yes (Visible)</option>
                                <option value="0">No (Hidden)</option>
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

