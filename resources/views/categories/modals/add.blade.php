<!-- Add Category Modal -->
<div class="modal fade" id="addCategory" tabindex="-1" aria-labelledby="addCategoryLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl px-4">
    <div class="modal-content">
      <div class="modal-header justify-content-between sticky-top top-0">
        <h1 class="modal-title fs-5" id="addCategoryLabel">Add Category</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="{{ url(Request::segment(1).'/store_category') }}" method="post" enctype="multipart/form-data" id="categoryForm">
        @csrf
        <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
          <div class="row">

            <!-- Category Name -->
            <div class="col-6 col-sm-6 mb-3">
              <label>Category Name <span class="text-danger"><small>Category name must be unique</small>*</span></label>
              <input type="text" name="name" class="form-control categoryName" required>
            </div>

            <!-- Category Slug -->
            <div class="col-6 col-sm-6 mb-3">
              <label>Category Slug <span class="text-danger">*</span></label>
              <input type="text" name="slug" class="form-control categorySlug" required>
            </div>

            <!-- Category Status -->
            <div class="col-6 col-sm-12 mb-3">
              <label>Category Status <span class="text-danger">*</span></label>
              <select name="category_status" class="form-select" required>
                <option value="">Select status</option>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
              </select>
            </div>

            <div class="col-md-4 mb-3">
                <label for="">Weight <span class="text-danger">*</span></label>
                <input type="text"  name="weight" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label for="">Height <span class="text-danger">*</span></label>
                <input type="text" name="height" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label for="">Breadth <span class="text-danger">*</span></label>
                <input type="text"  name="breadth" class="form-control" required>
            </div>
            <!-- Category Thumbnail -->
            <div class="col-12 col-sm-12 mb-3">
              <label>Category Thumbnail <span class="text-danger">*</span></label>
              <div class="dropzone" id="myAwesomeDropzone"></div>
              <small id="fileError" class="text-danger"></small>
              <!-- Hidden input to hold actual file for Laravel -->
              <input type="file" name="category_thumbnail" id="hiddenCategoryThumbnail" hidden>
              <div class="mt-3">
                <img id="previewImage" style="display:none; width:80px; height:80px; object-fit:cover; border:1px solid #ddd; border-radius:6px;">
              </div>
            </div>

            <!-- Meta Description -->
            <div class="col-12 mb-3">
              <label>Meta Description <span class="text-danger">*</span></label>
              <textarea name="meta_description" class="form-control" style="height:150px;" required></textarea>
            </div>

            <!-- Description -->
            <div class="col-12 mb-3">
              <label>Description</label>
              <textarea name="description" id="categoryDescription" class="form-control editor__editable_inline"></textarea>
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

<!-- Dropzone CSS & JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>

<script>
Dropzone.autoDiscover = false;

var myDropzone = new Dropzone("#myAwesomeDropzone", {
    url: "#",
    autoProcessQueue: false,
    maxFiles: 10,
    maxFilesize: 10, // 10 MB per file
    acceptedFiles: ".jpg,.jpeg,.png",
    addRemoveLinks: true,
    dictDefaultMessage: `
        <i class="bx bx-cloud-upload fs-48 text-primary"></i>
        <h5 class="mt-3 mb-1">Drop your image here, or <span class="text-primary">click to browse</span></h5>
        <span class="text-muted fs-13 d-block">Recommended 250x250px, formats: PNG, JPG, JPEG, max 10 MB</span>
    `,
    dictFileTooBig: "File is too big. Max allowed size is 10 MB.",
    init: function () {
        this.on("addedfile", function(file) {
            if(this.files.length > 1) this.removeFile(this.files[0]);

            // Live preview
            var reader = new FileReader();
            reader.onload = function(e){
                var img = document.getElementById("previewImage");
                img.src = e.target.result;
                img.style.display = "block";
            }
            reader.readAsDataURL(file);

            // Attach to hidden input for Laravel
            var hiddenInput = document.getElementById("hiddenCategoryThumbnail");
            var container = new DataTransfer();
            container.items.add(file);
            hiddenInput.files = container.files;

            document.getElementById("fileError").innerText = "";
        });

        this.on("removedfile", function(){
            document.getElementById("previewImage").style.display = "none";
            document.getElementById("fileError").innerText = "";

            // Clear hidden input
            var hiddenInput = document.getElementById("hiddenCategoryThumbnail");
            hiddenInput.value = "";
        });
    }
});

// Form submit validation
document.getElementById("categoryForm").addEventListener("submit", function(e){
    if(myDropzone.files.length === 0){
        e.preventDefault();
        document.getElementById("fileError").innerText = "Please upload a category thumbnail image.";
        return false;
    }
});
</script>

