@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Manage our team</h3>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBlogModal">
                        Add new
                    </button>
                </div>
                <div class="card-body">
                    <table id="blogs" class="table table-bordered table-striped table-hover w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modal')
@include('manage_blogs.modals.add')
@include('manage_blogs.modals.edit')
@include('manage_blogs.modals.delete')

@endsection

@section('script')

<script>
    $(document).ready(function () {


        $(function() {
            var table = $('#blogs').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ url(Request::segment(1) . '/manage_blogs') }}",
                    dataSrc: function(json) {
                        return json.data || [];
                    }
                },
                order: [[0,'desc']],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'image', name: 'image' },
                    { data: 'title', title: 'name' },
                    { data: 'description', name: 'description' },
                    {data: 'status', name:"status"},
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ]
            });
        });


        // show edit modal.
        $(document).on('click', '.open-edit', function(){
            let ourTeam = $(this).data('id');

            $.ajax({
                method: "GET",
                url: "{{ url(Request::segment(1) . '/show_edit_blog_modal') }}/" + ourTeam,
                success: function (response) {
                    if(response.success){
                        let list = response.data;

                        $('#editBlogModal .editBlogId').val(list.id || '');
                        $('#editBlogModal .editBlogTitle').val(list.title || '');
                        $('#editBlogModal .editBlogDescription').val(list.description || '');
                        $('#editBlogModal .editBlogStatus').val(list.status || '');

                        // IMAGE PREVIEW
                        if (list.image) {
                            let imageHtml = `
                                <div class="position-relative">
                                    <img src="{{ asset('assets/images/blogs') }}/${list.image}"
                                        class=""
                                        style="width:160px;height:90px;object-fit:cover;border-radius:6px;">
                                   <button type="button"
                                    class="remove-image d-flex align-items-center justify-content-center position-absolute top-0 end-0" data-id="${list.id}"
                                    style="
                                        width: 28px;
                                        height: 28px;
                                        background: linear-gradient(135deg, #ff4d4f, #d9363e);
                                        color: #fff;
                                        border: none;
                                        border-radius: 50%;
                                        font-size: 16px;
                                        font-weight: bold;
                                        cursor: pointer;
                                        box-shadow: 0 4px 10px rgba(255, 77, 79, 0.45);
                                        transform: translate(35%, -35%);
                                        transition: all 0.2s ease;
                                    "
                                    title="Remove image"
                                >
                                    ✕
                                </button>
                                </div>
                            `;
                            $('#blogImagePreview').html(imageHtml);
                        } else {
                            $('#blogImagePreview').html('');
                        }

                        $('#editBlogModal').modal('show');
                    }
                }
            });
        });


        $(document).on('click', '.remove-profile', function(){
            $('#blogImagePreview').html('');
            $('#blogImagePreviewInput').prop('required', true);
        });



        // remove slider image.
        $(document).on('click', '.remove-image', function () {

            let ourTeamId = $(this).data('id');

            if (!ourTeamId) {
                alert('No slider image exists');
                return;
            }

            if (!confirm('Are you sure you want to remove this image?')) {
                return;
            }

            $.ajax({
                url: "{{ url(Request::segment(1).'/remove_blog_image') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: ourTeamId
                },
                success: function (response) {
                    if (response.success) {
                        // Remove image from UI
                        $('#blogImagePreview').html('');

                        // Make file input required again
                        $('#editBlogModal input[name="image"]').prop('required', true);

                        alert('Profile image removed successfully');
                    }
                },
                error: function () {
                    alert('Something went wrong');
                }
            });
        });



        // Show delete modal.
        $(document).on('click', '.open-delete', function(){

            let deleteId = $(this).data('id');

            $.ajax({
                method: "GET",
                url: "{{ url(Request::segment(1). '/show_delete_blog_modal') }}" + "/" + deleteId,
                success: function (response) {
                    if(response.success){

                        let list = response.data;
                        let blogId = list.id || '';
                        let blogTitle = list.title || '';

                        $('#deleteBlogModal .deleteBlogId').val(blogId);
                        $('#deleteBlogModal .deleteBlogTitle').text(blogTitle);

                        $('#deleteBlogModal').modal('show');
                    }
                }
            });

        });



        //  toggle status.
        $(document).on('click', '.toggle-status', function () {
            let id = $(this).data('id');
            let status = $(this).data('status');

            $.ajax({
                url: "{{ url(Request::segment(1).'/toggle_blog_status') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                    status: status
                },
                success: function (res) {
                    if (res.success) {
                        $('#blogs').DataTable().ajax.reload(null, false);
                    }
                }
            });
        });


    });
</script>
@endsection
