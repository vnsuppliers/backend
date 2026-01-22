<!-- Modal -->
<div class="modal fade" id="editOurTeamModal" tabindex="-1" aria-labelledby="editOurTeamModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content px-2">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="editOurTeamModalLabel">Edit team</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url(Request::segment(1) . '/store_our_team') }}" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" class="editOurTeamId" name="id">
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">

                    <div class="mb-3">
                        <label for="">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control editServivcename" required title="Name">
                    </div>

                    <div class="mb-3">
                        <label for="">Designation <span class="text-danger">*</span></label>
                        <input type="text" name="designation" class="form-control editOurTeamDesignation" required title="Designation">
                    </div>
                    <div class="mb-3">
                        <label for="">Description</label>
                       <textarea name="description" class="form-control editOurTeamDescription" style="height: 120px;"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Current Slider Image</label>

                        <div id="ourTeamProfilePreview" class="position-relative d-inline-block">
                            <!-- image injected via JS -->
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="">Team member Profile
                            <span class="text-danger">
                                <small>
                                    (JPG / JPEG / PNG only. Max size 2 MB)
                                </small>
                            </span>
                        </label>
                        <input type="file" name="profile" class="form-control" id="ourTeamProfileInput" title="Profile">
                    </div>
                    <div class="mb-3">
                        <label for="">Service status <span class="text-danger">*</span></label>
                        <select name="status" id="" class="form-select editOurTeamStatus" required>
                            <option value="">Select status</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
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
