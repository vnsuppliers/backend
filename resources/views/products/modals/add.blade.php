<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl px-3">
        <div class="modal-content">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="addProductModalLabel">Add Product</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ url(Request::segment(1) . '/store_product') }}" method="post" enctype="multipart/form-data"
                id="addProductForm">
                @csrf
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="row">

                        <!-- Category -->
                        <div class="mb-3 col-12">
                            <label>Category <span class="text-danger">*</span></label>
                            <select name="category_id" required class="form-select">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id ?? '' }}">{{ $category->name ?? '' }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Product Name -->
                        <div class="col-md-6 mb-3">
                            <label>Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="productName" class="form-control" required>
                        </div>

                        <!-- Brand -->
                        <div class="col-md-6 mb-3">
                            <label>Brand <span class="text-danger">(Optional)</span></label>
                            <input type="text" name="brand" class="form-control">
                        </div>

                        <!-- Dimensions -->
                        <div class="col-md-6 mb-3">
                            <label>Weight <span class="text-danger">*</span></label>
                            <input type="text" name="weight" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Height <span class="text-danger">*</span></label>
                            <input type="text" name="height" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Breadth <span class="text-danger">*</span></label>
                            <input type="text" name="breadth" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Length <span class="text-danger">*</span></label>
                            <input type="text" name="length" class="form-control" required>
                        </div>

                        <!-- Pricing -->
                        <div class="col-md-6 mb-3">
                            <label>Original Price <span class="text-danger">*</span></label>
                            <input type="text" name="original_price" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Selling Price <span class="text-danger">*</span></label>
                            <input type="text" name="selling_price" class="form-control" required>
                        </div>

                        <!-- Stock -->
                        <div class="col-md-6 mb-3">
                            <label>Stock Quantity <span class="text-danger">(Optional)</span></label>
                            <input type="text" name="stock_quantity" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Stock Status <span class="text-danger">(Optional)</span> </label>
                            <select name="stock_status" class="form-select">
                                <option value="">Select</option>
                                <option value="in_stock">In Stock</option>
                                <option value="out_of_stock">Out of Stock</option>
                                <option value="unavailable">Unavailable</option>
                            </select>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label>Product Status <span class="text-danger">*</span></label>
                            <select name="product_status" class="form-select" required>
                                <option value="">Select status</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <!-- Product Thumbnail -->
                        <div class="col-12 mb-3">
                            <label>Product Thumbnail <span class="text-danger">*</span></label>
                            <div class="dropzone" id="myAwesomeDropzone"></div>
                            <small id="fileError" class="text-danger"></small>
                            <input type="file" name="thumbnail" id="hiddenProductThumbnail" hidden>
                        </div>

                        <!-- Product Images -->
                        <div class="col-12 mb-3">
                            <label>Product Images <span class="text-danger">*</span> </label>
                            <div class="dropzone" id="productDropzone"></div>
                            <small id="productFileError" class="text-danger"></small>
                            <input type="file" name="images[]" id="hiddenImages" multiple hidden>
                        </div>

                        <!-- Product Video -->
                        <div class="col-12 mb-3">
                            <label>Product Video <span class="text-danger">(Optional)</span></label>
                            <div class="dropzone" id="videoDropzone"></div>
                            <small id="videoFileError" class="text-danger"></small>
                            <input type="file" name="video" id="hiddenVideo"
                                accept="video/mp4,video/webm,video/ogg" hidden>
                        </div>

                        <!-- Descriptions -->
                        <div class="col-12 mb-3">
                            <label>Small Description <span class="text-danger">*</span> </label>
                            <textarea name="small_description" class="form-control" style="height:120px;"></textarea>
                        </div>

                        <div class="col-12 mb-3">
                            <label>Description <span class="text-danger">*</span></label>
                            <textarea name="description" id="view_productDescription" class="form-control" style="height:150px;"></textarea>
                        </div>

                        <div class="col-12 mb-3">
                            <label>Specifications <span class="text-danger">*</span> </label>
                            <textarea name="specifications" class="form-control" style="height:150px;"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Dropzone Assets -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>

<script>
    Dropzone.autoDiscover = false;

    // Thumbnail
    new Dropzone("#myAwesomeDropzone", {
        url: "#",
        autoProcessQueue: false,
        maxFiles: 1,
        maxFilesize: 10, // MB
        acceptedFiles: ".jpg,.jpeg,.png",
        addRemoveLinks: true,
        dictDefaultMessage: `<i class="bx bx-cloud-upload fs-48 text-primary"></i>
      <h5 class="mt-3 mb-1">Drop your image here, or <span class="text-primary">click to browse</span></h5>
      <span class="text-muted fs-13 d-block">Recommended 250x250px, formats: PNG, JPG, JPEG, max 10 MB</span>`,
        init: function() {
            this.on("addedfile", file => {
                const hiddenInput = document.getElementById("hiddenProductThumbnail");
                const dt = new DataTransfer();
                dt.items.add(file);
                hiddenInput.files = dt.files;
                document.getElementById("fileError").innerText = "";
            });
        }
    });

    // Images
    new Dropzone("#productDropzone", {
        url: "#",
        autoProcessQueue: false,
        maxFilesize: 10,
        acceptedFiles: ".jpg,.jpeg,.png",
        addRemoveLinks: true,
        init: function() {
            this.on("addedfile", file => {
                const hiddenInput = document.getElementById("hiddenImages");
                const dt = new DataTransfer();
                Array.from(hiddenInput.files).forEach(f => dt.items.add(f));
                dt.items.add(file);
                hiddenInput.files = dt.files;
            });
        }
    });

    // Video
    new Dropzone("#videoDropzone", {
        url: "#",
        autoProcessQueue: false,
        maxFiles: 1,
        maxFilesize: 50,
        acceptedFiles: "video/mp4,video/webm,video/ogg",
        addRemoveLinks: true,
        dictDefaultMessage: `<i class="bx bx-video fs-48 text-primary"></i>
      <h5 class="mt-3 mb-1">Drop product video or <span class="text-primary">click to upload</span></h5>
      <span class="text-muted fs-13 d-block">Formats: MP4, WEBM, OGG — max 50 MB</span>`,
        init: function() {
            this.on("addedfile", file => {
                const hiddenInput = document.getElementById("hiddenVideo");
                const dt = new DataTransfer();
                dt.items.add(file);
                hiddenInput.files = dt.files;
                document.getElementById("videoFileError").innerText = "";
            });
        }
    });

    // Validation before submit
    document.getElementById("addProductForm").addEventListener("submit", e => {
        if (document.getElementById("hiddenProductThumbnail").files.length === 0) {
            e.preventDefault();
            alert("Please upload a product thumbnail!");
            return false;
        }
        if (document.getElementById("hiddenImages").files.length === 0) {
            e.preventDefault();
            alert("Please upload at least one product image!");
            return false;
        }
    });
</script>
