<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl px-3">
        <div class="modal-content">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="editCategoryModalLabel">Edit Category</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url(Request::segment(1). '/store_category') }}" method="POST" enctype="multipart/form-data" id="editCategoryForm">
                @csrf
                <input type="hidden" name="id" id="edit_category_id">
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="row">

                        <!-- Category Name -->
                        <div class="col-6 col-sm-6 mb-3">
                            <label>Category name <span class="text-danger">*</span></label>
                            <input type="text" id="edit_categoryName" name="name" class="form-control categoryName" required>
                        </div>

                        <!-- Category Slug -->
                        <div class="col-6 col-sm-6 mb-3">
                            <label>Category slug <span class="text-danger">*</span></label>
                            <input type="text" id="edit_categorySlug" name="slug" class="form-control categorySlug" required>
                        </div>

                        <!-- Category Status -->
                        <div class="col-6 col-sm-12 mb-3">
                            <label>Category Status <span class="text-danger">*</span></label>
                            <select id="edit_categoryStatus" name="category_status" class="form-select" required>
                                <option value="">Select status</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="">Weight <span class="text-danger">*</span></label>
                            <input type="text" id="edit_weight" name="weight" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="">Height <span class="text-danger">*</span></label>
                            <input type="text" id="edit_height" name="height" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="">Breadth <span class="text-danger">*</span></label>
                            <input type="text" id="edit_breadth" name="breadth" class="form-control" required>
                        </div>

                        <!-- Category Thumbnail -->
                        <div class="col-12 col-sm-12 mb-3">
                            <label>Category thumbnail</label>
                            <div class="dropzone" id="editDropzone"></div>
                            <small id="editFileError" class="text-danger"></small>
                            <input type="file" name="category_thumbnail" id="edit_hiddenCategoryThumbnail" hidden>
                            <div id="editcategoryImagePreview" class="mt-3" style="display:inline-block; position:relative;">
                                <img id="editPreviewImage" src="" style="width:80px; height:80px; object-fit:cover; border:1px solid #ddd; border-radius:6px; display:none;">
                            </div>
                        </div>

                        <!-- Meta Description -->
                        <div class="col-12 mb-3">
                            <label>Meta description <span class="text-danger">*</span></label>
                            <textarea id="edit_meta_description" name="meta_description" class="form-control" style="height:150px;" required></textarea>
                        </div>

                        <!-- Description -->
                        <div class="col-12 mb-3">
                            <label>Description</label>
                            <textarea id="edit_categoryDescription" name="description" class="form-control editor__editable_inline"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Dropzone JS -->
<script>
Dropzone.autoDiscover = false;

var editDropzone = new Dropzone("#editDropzone", {
    url: "#",
    autoProcessQueue: false,
    maxFiles: 10,
    acceptedFiles: ".jpg,.jpeg,.png",
    addRemoveLinks: true,
    dictDefaultMessage: `
        <i class="bx bx-cloud-upload fs-48 text-primary"></i>
        <h5 class="mt-3 mb-1">Drop your image here, or <span class="text-primary">click to browse</span></h5>
        <span class="text-muted fs-13 d-block">Recommended 250x250px, formats: PNG, JPG, JPEG, max 2 MB</span>
    `,
    dictFileTooBig: "File is too big. Max allowed size is 10 MB.",
    init: function () {
        this.on("addedfile", function(file) {
            if(this.files.length > 1) this.removeFile(this.files[0]);

            var reader = new FileReader();
            reader.onload = function(e){
                var img = document.getElementById("editPreviewImage");
                img.src = e.target.result;
                img.style.display = "block";
            }
            reader.readAsDataURL(file);

            var hiddenInput = document.getElementById("edit_hiddenCategoryThumbnail");
            var container = new DataTransfer();
            container.items.add(file);
            hiddenInput.files = container.files;

            document.getElementById("editFileError").innerText = "";
        });

        this.on("removedfile", function(){
            document.getElementById("editPreviewImage").style.display = "none";
            document.getElementById("editFileError").innerText = "";

            var hiddenInput = document.getElementById("edit_hiddenCategoryThumbnail");
            hiddenInput.value = "";
        });
    }
});

document.getElementById("editCategoryForm").addEventListener("submit", function(e){
    // Only validate if no file uploaded AND no existing image
    var currentSrc = document.getElementById("editPreviewImage").src;
    if(editDropzone.files.length === 0 && !currentSrc){
        e.preventDefault();
        document.getElementById("editFileError").innerText = "Please upload a category thumbnail image.";
        return false;
    }
});
</script>
