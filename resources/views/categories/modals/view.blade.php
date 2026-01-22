<div class="modal fade" id="viewCategoryModal" tabindex="-1" aria-labelledby="viewCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl px-4">
    <div class="modal-content">
      <div class="modal-header justify-content-between sticky-top top-0">
        <h1 class="modal-title fs-5" id="viewCategoryModalLabel">View category</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
        <div class="row">
          <div class="col-6 col-sm-6">
            <div class="mb-3">
              <label>Category name</label>
              <input type="text" id="view_categoryName" class="form-control" readonly>
            </div>
          </div>
          <div class="col-6 col-sm-6">
            <div class="mb-3">
              <label>Category slug</label>
              <input type="text" id="view_categorySlug" class="form-control" readonly>
            </div>
          </div>
          <div class="col-6 col-sm-12">
            <div class="mb-3">
              <label>Category Status</label>
              <div id="view_categoryStatus"></div>
            </div>
          </div>
          <div class="col-12 col-sm-12">
            <div class="mb-3">
              <label>Category thumbnail</label>
              <div id="viewCategoryImagePreview"></div>
            </div>
          </div>
          <div class="col-12 col-sm-12">
            <div class="mb-3">
              <label>Weight</label>
              <div id="view_weight"></div>
            </div>
          </div>
          <div class="col-12 col-sm-12">
            <div class="mb-3">
              <label>Beadth</label>
              <div id="view_breadth"></div>
            </div>
          </div>
          <div class="col-12 col-sm-12">
            <div class="mb-3">
              <label>Height</label>
              <div id="view_height"></div>
            </div>
          </div>
          <div class="col-12 col-sm-12">
            <div class="mb-3">
              <label>Meta description</label>
              <textarea id="view_meta_description" class="form-control" style="height:150px;" readonly></textarea>
            </div>
          </div>
          <div class="col-12 col-sm-12">
            <div class="mb-3">
              <label>Description</label>
               <textarea id="view_categoryDescription" class="form-control" style="height:150px;" readonly></textarea>
            </div>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
