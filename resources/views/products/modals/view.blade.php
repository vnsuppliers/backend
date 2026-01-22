    <!-- View Product Modal -->
    <div class="modal fade" id="viewProductModal" tabindex="-1" aria-labelledby="viewProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl px-3">
        <div class="modal-content">
        <div class="modal-header justify-content-between sticky-top top-0">
            <h1 class="modal-title fs-5" id="viewProductModalLabel">View Product</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
            <div class="row">

            <!-- Category -->
            <div class="mb-3 col-12">
                <label>Category</label>
                <select class="form-select view view_category_id" disabled>
                <option value="">Select Category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id ?? '' }}">{{ $category->name ?? '' }}</option>
                @endforeach
                </select>
            </div>

            <!-- Product Name & Brand -->
            <div class="col-md-6 mb-3">
                <label>Product Name</label>
                <input type="text" class="form-control view view_productName" disabled>
            </div>

            <div class="col-md-6 mb-3">
                <label>Slug</label>
                <input type="text" class="form-control view view_slug" disabled>
            </div>

            <div class="col-md-6 mb-3">
                <label>Brand</label>
                <input type="text" class="form-control view view_brand" disabled>
            </div>

            <div class="col-md-6 mb-3">
                <label>SKu</label>
                <input type="text" class="form-control view view_sku" disabled>
            </div>

            <!-- Dimensions -->
            <div class="col-md-6 mb-3">
                <label>Weight</label>
                <input type="text" class="form-control view view_weight" disabled>
            </div>
            <div class="col-md-6 mb-3">
                <label>Height</label>
                <input type="text" class="form-control view view_height" disabled>
            </div>
            <div class="col-md-6 mb-3">
                <label>Breadth</label>
                <input type="text" class="form-control view view_breadth" disabled>
            </div>
            <div class="col-md-6 mb-3">
                <label>Length</label>
                <input type="text" class="form-control view view_length" disabled>
            </div>

            <!-- Pricing -->
            <div class="col-md-6 mb-3">
                <label>Original Price</label>
                <input type="text" class="form-control view view_original_price" disabled>
            </div>
            <div class="col-md-6 mb-3">
                <label>Selling Price</label>
                <input type="text" class="form-control view view_selling_price" disabled>
            </div>

            <!-- Stock & Status -->
            <div class="col-md-6 mb-3">
                <label>Stock Quantity</label>
                <input type="text" class="form-control view view_stock_quantity" disabled>
            </div>
            <div class="col-md-6 mb-3">
                <label>Stock Status</label>
                <select class="form-select view view_stock_status" disabled>
                <option value="">Select</option>
                <option value="in_stock">In Stock</option>
                <option value="out_of_stock">Out of Stock</option>
                <option value="unavailable">Unavailable</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Product Status</label>
                <select class="form-select view view_product_status" disabled>
                <option value="">Select status</option>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
                </select>
            </div>

            <!-- Thumbnail Preview -->
            <div class="col-12 mb-3">
                <label>Product Thumbnail</label>
                <div class="view_thumbnail_preview"></div>
            </div>

            <!-- Product Images Preview -->
            <div class="col-12 mb-3">
                <label>Product Images</label>
                <div class="view_product_images_preview d-flex flex-wrap"></div>
            </div>

            <!-- Small Description -->
            <div class="col-12 mb-3">
                <label>Small Description</label>
                <textarea class="form-control view view_small_description" style="height:120px;" disabled></textarea>
            </div>

            <!-- Description -->
            <div class="col-12 mb-3">
                <label>Description</label>
                <textarea class="form-control view view_description" style="height:150px;" disabled></textarea>
            </div>

            <!-- Specifications -->
            <div class="col-12 mb-3">
                <label>Specifications</label>
                <textarea class="form-control view view_specifications" style="height:150px;" disabled></textarea>
            </div>

            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
        </div>
    </div>
    </div>
