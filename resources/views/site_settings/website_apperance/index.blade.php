@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Manage Website Appearance</h3>
                </div>

                <form action="{{ url(Request::segment(1).'/store_website_appreance') }}"
                    method="POST" enctype="multipart/form-data" id="websiteAppearanceForm">
                    @csrf
                    <input type="hidden" name="id" value="{{ $data->id??'' }}">
                    <div class="card-body">

                        {{-- Website Name --}}
                        <div class="mb-3">
                            <label>Website Name <span class="text-danger">*</span></label>
                            <input type="text" name="website_name" class="form-control" placeholder="Enter website name"
                                value="{{ $data->website_name ?? '' }}" required>
                        </div>

                        {{-- Website Logo --}}
                        <div class="mb-3">
                            <label>Website Logo <span class="text-danger">*</span></label>
                            <div id="myWebsiteLogoDropzone" class="dropzone dz-clickable">
                                <div class="dz-message needsclick">
                                    <div class="upload-icon mb-2">
                                        <i class="bx bx-cloud-upload fs-48 text-primary"></i>
                                    </div>
                                    <h5 class="mb-1">Drag & drop logo here or <span class="text-primary">click to upload</span></h5>
                                    <p class="text-muted mb-0">Allowed formats: JPG, PNG, JPEG (Max: 2MB)</p>
                                </div>
                            </div>
                            <input type="file" name="website_logo" id="hiddenWebsiteLogo" hidden>
                            <small id="websiteLogoError" class="text-danger"></small>

                            {{-- Current logo preview --}}
                            @if(!empty($data->website_logo))
                            <div class="mt-2 position-relative d-inline-block" id="logoPreviewContainer">
                                <img src="{{ asset('assets/images/website_appearance/'.$data->website_logo) }}"
                                     style="width: 120px; border:1px solid #ccc; border-radius:5px; padding:2px;">
                                <button data-id="{{ $data->id??'' }}" type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0"
                                        id="removeLogoBtn" style="padding:0 5px; font-size:12px;">X</button>
                            </div>
                            @endif
                        </div>

                        {{-- Favicon --}}
                        <div class="mb-3">
                            <label>Favicon Icon <span class="text-danger">*</span></label>
                            <div id="myFaviconDropzone" class="dropzone dz-clickable">
                                <div class="dz-message needsclick">
                                    <div class="upload-icon mb-2">
                                        <i class="bx bx-cloud-upload fs-48 text-primary"></i>
                                    </div>
                                    <h5 class="mb-1">Drag & drop favicon here or <span class="text-primary">click to upload</span></h5>
                                    <p class="text-muted mb-0">Allowed formats: JPG, PNG, JPEG (Max: 2MB)</p>
                                </div>
                            </div>
                            <input type="file" name="favicon_icon" id="hiddenFaviconIcon" hidden>
                            <small id="faviconError" class="text-danger"></small>

                            {{-- Current favicon preview --}}
                            @if(!empty($data->favicon_icon))
                            <div class="mt-2 position-relative d-inline-block" id="faviconPreviewContainer">
                                <img src="{{ asset('assets/images/website_appearance/'.$data->favicon_icon) }}"
                                     style="width: 120px; border:1px solid #ccc; border-radius:5px; padding:2px;">
                                <button data-id="{{ $data->id??'' }}" type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0"
                                        id="removeFaviconBtn" style="padding:0 5px; font-size:12px;">X</button>
                            </div>
                            @endif
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary float-end mb-3">Submit</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css">

<style>
.dropzone {
    border: 2px dashed #ccc;
    border-radius: 10px;
    background: #fafafa;
    padding: 35px;
    text-align: center;
    cursor: pointer;
    transition: 0.3s;
}
.dropzone:hover {
    border-color: #007bff;
    background: #f5faff;
}
.dz-message {
    font-size: 15px;
    color: #555;
}
.upload-icon i {
    font-size: 48px;
    color: #007bff;
}
.position-relative { position: relative; }
.position-absolute { position: absolute; }
.top-0 { top: 0; }
.end-0 { right: 0; }
</style>


@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>

<script>
Dropzone.autoDiscover = false;

// ================= Dropzone Logo =================
const websiteLogoDropzone = new Dropzone("#myWebsiteLogoDropzone", {
    url: "#",
    autoProcessQueue: false,
    maxFiles: 1,
    maxFilesize: 2, // MB
    acceptedFiles: ".jpg,.jpeg,.png",
    addRemoveLinks: true,
    dictRemoveFile: "Remove",
    dictFileTooBig: "File is too big. Max 2MB allowed.",
    dictInvalidFileType: "Invalid file type. Only JPG, JPEG, PNG allowed.",
    init: function () {
        this.on("addedfile", function(file) {
            if(this.files.length > 1) this.removeFile(this.files[0]);
            const hiddenInput = document.getElementById("hiddenWebsiteLogo");
            const container = new DataTransfer();
            container.items.add(file);
            hiddenInput.files = container.files;
            document.getElementById("websiteLogoError").innerText = "";
        });
        this.on("error", function(file, message) {
            this.removeFile(file);
            document.getElementById("websiteLogoError").innerText = message;
        });
        this.on("removedfile", function() {
            document.getElementById("hiddenWebsiteLogo").value = "";
        });
    }
});

// ================= Dropzone Favicon =================
const faviconDropzone = new Dropzone("#myFaviconDropzone", {
    url: "#",
    autoProcessQueue: false,
    maxFiles: 1,
    maxFilesize: 2,
    acceptedFiles: ".jpg,.jpeg,.png",
    addRemoveLinks: true,
    dictRemoveFile: "Remove",
    dictFileTooBig: "File is too big. Max 2MB allowed.",
    dictInvalidFileType: "Invalid file type. Only JPG, JPEG, PNG allowed.",
    init: function () {
        this.on("addedfile", function(file) {
            if(this.files.length > 1) this.removeFile(this.files[0]);
            const hiddenInput = document.getElementById("hiddenFaviconIcon");
            const container = new DataTransfer();
            container.items.add(file);
            hiddenInput.files = container.files;
            document.getElementById("faviconError").innerText = "";
        });
        this.on("error", function(file, message) {
            this.removeFile(file);
            document.getElementById("faviconError").innerText = message;
        });
        this.on("removedfile", function() {
            document.getElementById("hiddenFaviconIcon").value = "";
        });
    }
});

// ================= Form Validation =================
document.getElementById("websiteAppearanceForm").addEventListener("submit", function(e){
    const logoFiles = websiteLogoDropzone.files.length;
    const faviconFiles = faviconDropzone.files.length;

    const oldLogoExists = {{ isset($data->website_logo) ? 'true' : 'false' }};
    const oldFaviconExists = {{ isset($data->favicon_icon) ? 'true' : 'false' }};

    if(logoFiles === 0 && !oldLogoExists){
        e.preventDefault();
        alert("Please upload the website logo.");
        return false;
    }
    if(faviconFiles === 0 && !oldFaviconExists){
        e.preventDefault();
        alert("Please upload the favicon icon.");
        return false;
    }
});

</script>
<script>
    $(document).ready(function () {

    // ================= Remove Logo =================
    $(document).on('click', '#removeLogoBtn', function(){
        let logoId = $(this).data('id');
        let container = $(this).closest('#logoPreviewContainer');
        if(logoId){

            if (!confirm("Are you sure you want to delete this logo?")) {
                return false;
            }

            $.ajax({
                method: "POST",
                url: "{{ url(Request::segment(1). '/delete_website_logo') }}/" + logoId,
                data: {
                    _token: "{{ csrf_token() }}",
                },
                success: function (response) {
                    if(response.success){
                        container.remove(); // Remove logo preview from UI
                    } else {
                        alert("Failed to remove logo. Try again!");
                    }
                },
                error: function(){
                    alert("Error occurred while removing logo.");
                }
            });
        }else{
            alert('No logo exists');
        }
    });

    // ================= Remove Favicon =================
    $(document).on('click', '#removeFaviconBtn', function(){
        let faviconId = $(this).data('id');
        let container = $(this).closest('#faviconPreviewContainer');

        if(faviconId){

            if (!confirm("Are you sure you want to delete this favicon?")) {
                return false;
            }

            $.ajax({
                method: "POST",
                url: "{{ url(Request::segment(1). '/delete_favicon_icon') }}/" + faviconId,
                data: {
                    _token: "{{ csrf_token() }}",
                },
                success: function (response) {
                    if(response.success){
                        container.remove(); // Remove favicon preview from UI
                    } else {
                        alert("Failed to remove favicon. Try again!");
                    }
                },
                error: function(){
                    alert("Error occurred while removing favicon.");
                }
            });
        }else{
            alert('No icon exists');
        }
    });

});

</script>
@endsection
