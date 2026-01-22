<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl px-3">
        <div class="modal-content">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="editProductModalLabel">Edit Product</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ url(Request::segment(1) . '/store_product') }}" method="post" enctype="multipart/form-data"
                id="editProductForm">
                @csrf
                <input type="hidden" name="id" class="edit_product_id">

                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="row">

                        <!-- Category -->
                        <div class="mb-3 col-12">
                            <label>Category <span class="text-danger">*</span></label>
                            <select name="category_id" required class="form-select edit_category_id">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id ?? '' }}">{{ $category->name ?? '' }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Product Name -->
                        <div class="col-md-6 mb-3">
                            <label>Product Name <span class="text-danger"><small>(must be unique)</small>
                                    *</span></label>
                            <input type="text" name="name" class="form-control edit_productName" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Slug</label>
                            <input type="text" class="form-control edit_slug" disabled>
                        </div>

                        <!-- Brand -->
                        <div class="col-md-6 mb-3">
                            <label>Brand <span class="text-danger">(Optional)</span></label>
                            <input type="text" class="form-control edit_brand">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>SKU</label>
                            <input type="text" name="sku" class="form-control edit_sku" disabled>
                        </div>

                        <!-- Dimensions -->
                        <div class="col-md-6 mb-3">
                            <label>Weight <span class="text-danger">*</span></label>
                            <input type="text" name="weight" class="form-control edit_weight" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Height <span class="text-danger">*</span></label>
                            <input type="text" name="height" class="form-control edit_height" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Breadth <span class="text-danger">*</span></label>
                            <input type="text" name="breadth" class="form-control edit_breadth" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Length <span class="text-danger">*</span></label>
                            <input type="text" name="length" class="form-control edit_length" required>
                        </div>

                        <!-- Pricing -->
                        <div class="col-md-6 mb-3">
                            <label>Original Price <span class="text-danger">*</span></label>
                            <input type="text" name="original_price" class="form-control edit_original_price"
                                required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Selling Price <span class="text-danger">*</span></label>
                            <input type="text" name="selling_price" class="form-control edit_selling_price" required>
                        </div>

                        <!-- Stock & Status -->
                        <div class="col-md-6 mb-3">
                            <label>Stock Quantity <span class="text-danger">(Optional)</span></label>
                            <input type="text" name="stock_quantity" class="form-control edit_stock_quantity">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Stock Status</label>
                            <select name="stock_status" class="form-select edit_stock_status">
                                <option value="">Select</option>
                                <option value="in_stock">In Stock</option>
                                <option value="out_of_stock">Out of Stock</option>
                                <option value="unavailable">Unavailable</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Product Status <span class="text-danger">*</span></label>
                            <select name="product_status" class="form-select edit_product_status" required>
                                <option value="">Select status</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <!-- Product Thumbnail -->
                        <div class="col-12 mb-3">
                            <label>Product Thumbnail</label>
                            <div class="edit_thumbnail_preview mb-2"></div>
                            <div class="dropzone editThumbnailDropzone"></div>
                            <input type="file" name="thumbnail" class="hiddenProductThumbnail" hidden>
                        </div>

                        <!-- Product Images -->
                        <div class="col-12 mb-3">
                            <label>Product Images</label>
                            <div class="edit_product_images_preview mb-2"></div>
                            <div class="dropzone editProductDropzone"></div>
                            <input type="file" name="images[]" class="hiddenImages" multiple hidden>
                        </div>

                        <!-- Product Video -->
                        <div class="col-12 mb-3">
                            <label>Product Video <span class="text-muted">(Optional, max 50 MB,
                                    mp4/webm/ogg)</span></label>
                            <div class="edit_video_preview mb-2"></div>
                            <div class="dropzone editVideoDropzone"></div>
                            <input type="file" name="video" class="hiddenProductVideo" hidden>
                        </div>


                        <!-- Small Description -->
                        <div class="col-12 mb-3">
                            <label>Small Description</label>
                            <textarea name="small_description" class="form-control edit_small_description" style="height:120px;"></textarea>
                        </div>

                        <!-- Description -->
                        <div class="col-12 mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control edit_description" id="edit_productDescription"
                                style="height:150px;"></textarea>
                        </div>

                        <!-- Specifications -->
                        <div class="col-12 mb-3">
                            <label>Specifications</label>
                            <textarea name="specifications" class="form-control edit_specifications" style="height:150px;"></textarea>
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

<!-- Dropzone CSS & JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>

<script>
    Dropzone.autoDiscover = false;

    // === Thumbnail Dropzone ===
    var editThumbnailDropzone = new Dropzone(".editThumbnailDropzone", {
        url: "#",
        autoProcessQueue: false,
        maxFiles: 1,
        acceptedFiles: ".jpg,.jpeg,.png",
        addRemoveLinks: true,
        dictDefaultMessage: `<i class="bx bx-cloud-upload fs-48 text-primary"></i>
        <h5 class="mt-3 mb-1">Drop your thumbnail here, or <span class="text-primary">click to browse</span></h5>
        <span class="text-muted fs-13 d-block">Recommended 250x250px, max 10 MB</span>`,
        init: function() {
            this.on("addedfile", function(file) {
                if (this.files.length > 1) this.removeFile(this.files[0]);
                var hiddenInput = document.querySelector(".hiddenProductThumbnail");
                var container = new DataTransfer();
                container.items.add(file);
                hiddenInput.files = container.files;
            });
            this.on("removedfile", function() {
                document.querySelector(".hiddenProductThumbnail").value = "";
            });
        }
    });

    // === Product Images Dropzone ===
    var editProductDropzone = new Dropzone(".editProductDropzone", {
        url: "#",
        autoProcessQueue: false,
        maxFilesize: 10,
        acceptedFiles: ".jpg,.jpeg,.png",
        addRemoveLinks: true,
        init: function() {
            this.on("addedfile", function(file) {
                var hiddenInput = document.querySelector(".hiddenImages");
                var container = new DataTransfer();
                Array.from(hiddenInput.files).forEach(f => container.items.add(f));
                container.items.add(file);
                hiddenInput.files = container.files;
            });
            this.on("removedfile", function(file) {
                var hiddenInput = document.querySelector(".hiddenImages");
                var container = new DataTransfer();
                Array.from(hiddenInput.files).forEach(f => {
                    if (f.name !== file.name) container.items.add(f);
                });
                hiddenInput.files = container.files;
            });
        }
    });

    // === Product Video Dropzone ===
    var editVideoDropzone = new Dropzone(".editVideoDropzone", {
        url: "#",
        autoProcessQueue: false,
        maxFiles: 1,
        maxFilesize: 50,
        acceptedFiles: "video/mp4,video/webm,video/ogg",
        addRemoveLinks: true,
        dictDefaultMessage: `<i class="bx bx-cloud-upload fs-48 text-primary"></i>
        <h5 class="mt-3 mb-1">Drop your video here, or <span class="text-primary">click to browse</span></h5>
        <span class="text-muted fs-13 d-block">Formats: MP4, WEBM, OGG, Max 50 MB</span>`,
        init: function() {
            this.on("addedfile", function(file) {
                if (this.files.length > 1) this.removeFile(this.files[0]);
                var hiddenInput = document.querySelector(".hiddenProductVideo");
                var container = new DataTransfer();
                container.items.add(file);
                hiddenInput.files = container.files;

                // Preview video
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.querySelector(".edit_video_preview").innerHTML =
                        `<video controls width="200" class="rounded border"><source src="${e.target.result}" type="${file.type}"></video>`;
                };
                reader.readAsDataURL(file);
            });
            this.on("removedfile", function() {
                document.querySelector(".edit_video_preview").innerHTML = "";
                document.querySelector(".hiddenProductVideo").value = "";
            });
        }
    });

    // === Form Submit Validation ===
    document.querySelector("#editProductForm").addEventListener("submit", function(e) {
        let existingThumb = document.querySelector(".edit_thumbnail_preview img");
        if (editThumbnailDropzone.files.length === 0 && (!existingThumb || !existingThumb.src)) {
            e.preventDefault();
            alert("Please upload a product thumbnail!");
            return false;
        }

        let existingImages = document.querySelectorAll(".edit_product_images_preview .image-wrapper");
        if (editProductDropzone.files.length === 0 && existingImages.length === 0) {
            e.preventDefault();
            alert("Please upload at least one product image!");
            return false;
        }
    });


    // === Product Video Dropzone ===
    var editVideoDropzone = new Dropzone(".editVideoDropzone", {
        url: "#",
        autoProcessQueue: false,
        maxFiles: 1,
        maxFilesize: 50,
        acceptedFiles: "video/mp4,video/webm,video/ogg",
        addRemoveLinks: true,
        dictDefaultMessage: `<i class="bx bx-cloud-upload fs-48 text-primary"></i>
        <h5 class="mt-3 mb-1">Drop your video here, or <span class="text-primary">click to browse</span></h5>
        <span class="text-muted fs-13 d-block">Formats: MP4, WEBM, OGG — Max 50 MB</span>`,
        init: function() {
            this.on("addedfile", function(file) {
                if (this.files.length > 1) this.removeFile(this.files[0]);
                const hiddenInput = document.querySelector(".hiddenProductVideo");
                const container = new DataTransfer();
                container.items.add(file);
                hiddenInput.files = container.files;

                const reader = new FileReader();
                reader.onload = function(e) {
                    document.querySelector(".edit_video_preview").innerHTML = `
                    <div class="position-relative d-inline-block video-wrapper">
                        <video width="250" height="150" controls preload="metadata"
                            style="border-radius:10px;box-shadow:0 2px 6px rgba(0,0,0,0.25);object-fit:cover;">
                            <source src="${e.target.result}" type="${file.type}">
                            Your browser does not support the video tag.
                        </video>
                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-video-btn"
                            style="transform:translate(30%,-30%);border-radius:50%;width:25px;height:25px;line-height:10px;">&times;</button>
                    </div>`;
                };
                reader.readAsDataURL(file);
            });

            this.on("removedfile", function() {
                document.querySelector(".edit_video_preview").innerHTML = "";
                document.querySelector(".hiddenProductVideo").value = "";
            });
        }
    });

    // === Handle delete X click ===
    document.addEventListener("click", function(e) {
        if (e.target.classList.contains("remove-video-btn")) {
            document.querySelector(".edit_video_preview").innerHTML = "";
            document.querySelector(".hiddenProductVideo").value = "";
        }
    });
</script>
