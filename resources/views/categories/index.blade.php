@extends('layouts.app')
@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-sm-12 col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Category list</h3>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategory">
                        Add new category
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped category-table">
                            <thead>
                                <th>S.no</th>
                                <th>Thumbnail</th>
                                <th>Category name</th>
                                <th>Category slug</th>
                                <th>Category status</th>
                                <th>Actions</th>
                            </thead>
                    </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modal')
@include('categories.modals.view')
@include('categories.modals.add')
@include('categories.modals.edit')
@include('categories.modals.delete')
@endsection

@section('script')
    <script>
        $(document).ready(function(e) {

            // category slug.
            $('.categoryName').on('keyup', function () {
                let slug = $(this).val()
                    .toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .trim()
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
                $('.categorySlug').val(slug);
            });


            // yajra data table.
            $(function() {
                let table = $('.category-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ url(Request::segment(1) . '/category_list') }}",
                    columns: [
                        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                        { data: 'thumbnail', name: 'category_thumbnail', orderable: false },
                        { data: 'name', name: 'name' },
                        { data: 'slug', name: 'slug' },
                        { data: 'status', name: 'category_status', orderable: false, searchable: false },
                        { data: 'action', name: 'action', orderable: false, searchable: false },
                    ],
                    initComplete: function() {
                        // Delay styling slightly to ensure DOM is ready
                        setTimeout(() => {
                            let filterDiv = $('.dataTables_filter'); // global DataTables search div
                            filterDiv.addClass('w-100 mb-3');

                            filterDiv.find('label')
                                .addClass('d-flex align-items-center justify-content-start justify-content-md-end w-100');
                                // Left on small screens, right on md+

                            filterDiv.find('input')
                                .addClass('form-control ms-2')
                                .attr('placeholder', 'Search...')
                                .css({ 'width': '200px', 'max-width': '100%' });
                        }, 100);
                    }
                });
            });



            // Edit Modal
            let editEditorInstance;


            // View the category
            $(document).on('click', '.open-view', function() {

                var id = $(this).data('id');

                $.ajax({
                    method: "GET",
                    url: "{{ url(Request::segment(1). '/view_category') }}/" + id,
                    success: function (response) {
                        if(response.success){
                            // Basic fields
                            $('#view_categoryName').val(response.name ? response.name : '');
                            $('#view_categorySlug').val(response.slug ? response.slug : '');

                            // Weight, Breadth, Height (use .text() for divs)
                            $('#view_weight').text(response.weight ? response.weight : '');
                            $('#view_breadth').text(response.breadth ? response.breadth : '');
                            $('#view_height').text(response.height ? response.height : '');

                            // Status
                            let statusText = response.category_status == 1
                                ? '<span class="badge bg-success">Active</span>'
                                : '<span class="badge bg-danger">Inactive</span>';
                            $('#view_categoryStatus').html(statusText);

                            // Meta description
                            $('#view_meta_description').val(response.meta_description ? response.meta_description : '');

                            // Description
                            $('#view_categoryDescription').text(response.description ? response.description : '');

                            // Image
                            let image = response.category_thumbnail;
                            let baseUrl = "{{ asset('assets/images/category_thumbnail') }}";
                            let dummyImage = "{{ asset('assets/images/no-cate-img.png') }}";

                            $('#viewCategoryImagePreview').html(`
                                <div class="image-wrapper" style="display:inline-block;">
                                    <img src="${image ? baseUrl + '/' + image : dummyImage}"
                                        alt="Category Image"
                                        style="width:80px; height:80px; border:1px solid #ccc; padding:5px; border-radius:5px;">
                                </div>
                            `);

                            // Show modal
                            $('#viewCategoryModal').modal('show');
                        }
                    }
                });
            });




            //  Open Edit Modal
            $(document).on('click', '.open-edit', function(e){
                e.preventDefault();
                let id = $(this).data('id');

                $.ajax({
                    method: "GET",
                    url: "{{ url(Request::segment(1). '/show_edit_category_modal') }}/" + id,
                    success: function(response){
                        if(response.success){
                            $('#edit_category_id').val(id);
                            $('#edit_categoryName').val(response.name);
                            $('#edit_categorySlug').val(response.slug);
                            $('#edit_categoryStatus').val(response.category_status);
                            $('#edit_meta_description').val(response.meta_description);
                            $('#edit_weight').val(response.weight ? response.weight : '');
                            $('#edit_breadth').val(response.breadth ? response.breadth : '');
                            $('#edit_height').val(response.height ? response.height : '');


                            // When opening edit modal
                            let image = response.category_thumbnail;
                            let baseUrl = "{{ asset('assets/images/category_thumbnail') }}";
                            let dummyImage = "{{ asset('assets/images/no-cate-img.png') }}";


                            let imagesHtml = `
                            <div class="image-wrapper" style="position: relative; display: inline-block;">
                                <img src="${image ? baseUrl + '/' + image : dummyImage}"
                                    alt="Category Image"
                                    style="width: 80px; height: 80px; border: 1px solid #ccc; padding: 5px; border-radius:5px;">

                                ${image ? `<span class="remove-category-image"
                                            data-id="${id}"
                                            style="position: absolute; top: -5px; right: -5px;
                                                    background-color: white;
                                                    color: black;
                                                    border-radius: 50%;
                                                    cursor: pointer;
                                                    padding: 2px 6px;
                                                    font-weight: 900;
                                                    font-size: 18px;
                                                    box-shadow: 0 0 5px rgba(0,0,0,0.2);">
                                            &times;
                                        </span>` : ''
                                }
                            </div>
                            `;


                            $('#editcategoryImagePreview').html(imagesHtml);

                            //  Destroy old CKEditor & re-init
                            if(editEditorInstance){
                                editEditorInstance.destroy()
                                    .then(() => createEditor(response.description));
                            } else {
                                createEditor(response.description);
                            }

                            $('#editCategoryModal').modal('show');
                        }
                    },
                    error: function(xhr, status, error){
                        console.error("AJAX error:", error);
                    }
                });
            });




            // Remove image on X click
            $(document).on('click', '.remove-category-image', function(){
                let imageId = $(this).data('id');
                // alert(imageId);
                let wrapper = $(this).closest('.image-wrapper');

                // Optional: confirm delete
                if(!confirm("Are you sure you want to remove this image?")) return;

                // AJAX request to remove image from DB
                $.ajax({
                    url: "{{ url(Request::segment(1).'/remove_catgory_image') }}/" + imageId,
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(res){
                        if(res.success){
                            // Replace the removed image with default placeholder
                            wrapper.find('img').attr('src', "{{ asset('assets/images/no-cate-img.png') }}");

                            // Remove the X icon
                            wrapper.find('.remove-category-image').remove();

                            // Reset the file input so user can upload a new image
                            $('#edit_category_thumbnail').val('');
                        } else {
                            alert(res.message || "Failed to remove image.");
                        }
                    },

                    error: function(err){
                        console.error("Image removal failed:", err);
                        alert("Failed to remove image. Please try again.");
                    }
                });
            });

            //  Helper to create CKEditor
            function createEditor(content){
                ClassicEditor.create(document.getElementById('edit_categoryDescription'))
                .then(editor => {
                    editor.setData(content);
                    editEditorInstance = editor;
                    editor.ui.view.editable.element.style.minHeight = '150px';
                })
                .catch(error => console.error(error));
            }


            // Delete Modal
            $(document).on('click', '.open-delete', function(){
                let id = $(this).data('id');
                // alert(id);
                let cateoryName = $(this).data('category-name');
                // alert(cateoryName);
                $('#delete_category_id').val(id);
                $('#deletCategoryName').text(cateoryName);
                $('#category').text();
                $('#deleteCategoryModal').modal('show');
            });


            // Toggle category status
            $(document).on('click', '#categories_toggleStatus', function(e){
                e.preventDefault();

                let button = $(this);
                let categoryId = button.data('id');

                $.ajax({
                    method: "POST",
                    url: "{{ url(Request::segment(1). '/change_category_status') }}/" + categoryId,
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response){
                        if(response.success){

                            let row = button.closest('tr');
                            let statusCell = row.find('td').eq(4);

                            if(response.new_status == 1){
                                statusCell.html('<span class="badge bg-success">Active</span>');
                                button.text('Make Inactive');
                            } else {
                                statusCell.html('<span class="badge bg-danger">Inactive</span>');
                                button.text('Make Active');
                            }
                        } else {
                            alert('Failed to change status.');
                        }
                    },
                    error: function(err){
                        console.error("Status change failed:", err);
                        alert('Failed to change status.');
                    }
                });
            });



        });

    </script>
@endsection
