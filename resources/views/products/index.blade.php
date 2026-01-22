@extends('layouts.app')
@section('content')
<div class="row">
            <div class="col-12 col-sm-12 col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h3>Products list</h3>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#addProductModal">
                            Add new product
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered products-table">
                                <thead>
                                    <tr>
                                        <th>S.no</th>
                                        <th>Image</th>
                                        <th>Product Name</th>
                                        <th>Product Slug</th>
                                        <th>Product SKU</th>
                                        <th>Selling Price</th>
                                        <th>Original Price</th>
                                        <th>Height</th>
                                        <th>Width</th>
                                        <th>Length</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection

@section('modal')
    @include('products.modals.view')
    @include('products.modals.add')
    @include('products.modals.edit')
    @include('products.modals.delete')
@endsection
@section('script')
    <script>
        // yajra datatale.
        $(document).ready(function() {

            let table = $('.products-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ url(Request::segment(1) . '/products_list') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'thumbnail', name: 'thumbnail', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'slug', name: 'slug' },
                    { data: 'sku', name: 'sku' },
                    { data: 'selling_price', name: 'selling_price' },
                    { data: 'original_price', name: 'original_price' },
                    { data: 'height', name: 'height' },
                    { data: 'breadth', name: 'breadth' },
                    { data: 'length', name: 'length' },
                    { data: 'product_status', name: 'product_status' },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
                order: [[0, 'desc']],
                initComplete: function() {
                    // Fix search bar alignment and styling
                    setTimeout(() => {
                        let filterDiv = $('.dataTables_filter');
                        filterDiv.addClass('w-100 mb-3');
                        
                        filterDiv.find('label')
                            .addClass('d-flex align-items-center justify-content-start justify-content-md-end w-100');

                        filterDiv.find('input')
                            .addClass('form-control ms-2')
                            .attr('placeholder', 'Search products...')
                            .css({
                                'width': '200px',
                                'max-width': '100%'
                            });
                    }, 100);
                }
            });



            // view modal.
            $(document).on('click', '.open-view', function() {
                let productId = $(this).data('id');

                $.ajax({
                    method: "GET",
                    url: "{{ url(Request::segment(1) . '/view_product_modal') }}/" + productId,
                    success: function(response) {
                        let data = response.data;

                        // Set input/select/textarea values
                        $('.view_category_id').val(data.category_id);
                        $('.view_productName').val(data.name);
                        $('.view_brand').val(data.brand);
                        $('.view_slug').val(data.slug);
                        $('.view_sku').val(data.sku);
                        $('.view_weight').val(data.weight);
                        $('.view_height').val(data.height);
                        $('.view_breadth').val(data.breadth);
                        $('.view_length').val(data.length);
                        $('.view_original_price').val(data.original_price);
                        $('.view_selling_price').val(data.selling_price);
                        $('.view_stock_quantity').val(data.stock_quantity);
                        $('.view_stock_status').val(data.stock_status);
                        $('.view_product_status').val(data.product_status);
                        $('.view_small_description').val(data.small_description);
                        $('.view_description').val(data.description);
                        $('.view_specifications').val(data.specifications);

                        // Thumbnail preview
                        let baseThumbUrl = "{{ asset('assets/images/product_thumbnails') }}";
                        let thumbHtml = data.thumbnail ?
                            `<img src="${baseThumbUrl}/${data.thumbnail}" style="width:80px;height:80px;border:1px solid #ccc;padding:5px;border-radius:5px;">` :
                            `<img src="{{ asset('assets/images/no-image.png') }}" style="width:80px;height:80px;border:1px solid #ccc;padding:5px;border-radius:5px;">`;
                        $('.view_thumbnail_preview').html(thumbHtml);

                        // Product images preview
                        let baseImagesUrl = "{{ asset('assets/images/product_images') }}";
                        let imagesHtml = '';
                        if (data.product_images && data.product_images.length > 0) {
                            data.product_images.forEach(function(img) {
                                let imgUrl = img ? baseImagesUrl + '/' + img :
                                    "{{ asset('assets/images/no-image.png') }}";
                                imagesHtml += `<div class="me-2 mb-2">
                                <img src="${imgUrl}" style="width:80px;height:80px;border:1px solid #ccc;padding:5px;border-radius:5px;">
                            </div>`;
                            });
                        } else {
                            imagesHtml =
                                `<img src="{{ asset('assets/images/no-image.png') }}" style="width:80px;height:80px;border:1px solid #ccc;padding:5px;border-radius:5px;">`;
                        }
                        $('.view_product_images_preview').html(imagesHtml);

                        // Show the modal
                        $('#viewProductModal').modal('show');
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        alert('Failed to load product details.');
                    }
                });
            });



            // Global CKEditor instance
            let editEditorInstance;

            $(document).on('click', '.open-edit', function(e) {
                e.preventDefault();
                const ediProductId = $(this).data('id');

                $.ajax({
                    method: "GET",
                    url: "{{ url(Request::segment(1) . '/show_product_edit_modal') }}/" +
                        ediProductId,
                    success: function(res) {
                        if (res.success) {
                            let data = res.data;

                            // === Thumbnail ===
                            let baseThumbUrl =
                                "{{ asset('assets/images/product_thumbnails') }}";
                            let dummyThumb = "{{ asset('assets/images/no-cate-img.png') }}";
                            let thumbUrl = data.thumbnail ? baseThumbUrl + '/' + data
                                .thumbnail : dummyThumb;

                            // === Product Video ===
                            let baseVideoUrl = "{{ asset('assets/videos/product_videos') }}";
                            let thumbHtml = '';

                            if (data.thumbnail) {
                                thumbHtml = `<div class="image-wrapper" style="position: relative; display: inline-block;">
                    <img src="${thumbUrl}" alt="Thumbnail"
                        style="width:80px;height:80px;border:1px solid #ccc;padding:5px;border-radius:5px;">
                    <span class="remove-product-thumbnail"
                        data-id="${data.id}"
                        data-image="${thumbUrl}"
                        style="position:absolute;top:-5px;right:-5px;
                            background-color:white;color:black;
                            border-radius:50%;cursor:pointer;
                            padding:2px 6px;font-weight:900;font-size:18px;
                            box-shadow:0 0 5px rgba(0,0,0,0.2);">&times;</span>
                </div>`;
                            } else {
                                thumbHtml = `<img src="${dummyThumb}" alt="Thumbnail"
                    style="width:80px;height:80px;border:1px solid #ccc;padding:5px;border-radius:5px;">`;
                            }
                            $('.edit_thumbnail_preview').html(thumbHtml);


                            // === Product Images ===
                            let baseImagesUrl = "{{ asset('assets/images/product_images') }}";
                            let dummyImage = "{{ asset('assets/images/no-cate-img.png') }}";
                            let imagesHtml = '';

                            if (data.product_images && data.product_images.length > 0) {
                                data.product_images.forEach(function(img) {
                                    let imgUrl = img ? baseImagesUrl + '/' + img :
                                        dummyImage;
                                    imagesHtml += `<div class="image-wrapper" style="position: relative; display: inline-block; margin-right:5px;">
                                                <img src="${imgUrl}" alt="Product Image"
                                                    style="width:80px;height:80px;border:1px solid #ccc;padding:5px;border-radius:5px;">
                                                <span class="remove-product-image"
                                                    data-id="${data.id}"
                                                    data-image="${img}"
                                                    style="position:absolute;top:-5px;right:-5px;
                                                        background-color:white;color:black;
                                                        border-radius:50%;cursor:pointer;
                                                        padding:2px 6px;font-weight:900;font-size:18px;
                                                        box-shadow:0 0 5px rgba(0,0,0,0.2);">&times;</span>
                                            </div>`;
                                });
                            } else {
                                imagesHtml =
                                    `<img src="${dummyImage}" alt="No Image"
                                            style="width:80px;height:80px;border:1px solid #ccc;padding:5px;border-radius:5px;">`;
                            }

                            if (data.video) {
                                let videoUrl = baseVideoUrl + '/' + data.video;
                                videoHtml = `
                                <div class="video-wrapper" style="position: relative; display: inline-block; margin-top:10px;">
                                    <video width="250" height="150" controls preload="metadata"
                                        style="border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.25); object-fit:cover;">
                                        <source src="${videoUrl}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                    <span class="remove-video"
                                        data-id="${data.id}"
                                        data-video="${data.video}"
                                        style="position:absolute;top:-10px;right:-10px;
                                            background-color:white;color:black;
                                            border-radius:50%;cursor:pointer;
                                            padding:2px 8px;font-weight:900;font-size:18px;
                                            box-shadow:0 0 5px rgba(0,0,0,0.2);">&times;</span>
                                </div>`;
                            } else {
                                videoHtml =
                                    `<p class="text-muted mt-2">No video uploaded for this product.</p>`;
                            }

                            $('.edit_product_images_preview').html(imagesHtml);

                            // === Other form fields ===
                            $('.edit_product_id').val(data.id);
                            $('.edit_category_id').val(data.category_id);
                            $('.edit_productName').val(data.name);
                            $('.edit_slug').val(data.slug);
                            $('.edit_brand').val(data.brand);
                            $('.edit_sku').val(data.sku);
                            $('.edit_weight').val(data.weight);
                            $('.edit_height').val(data.height);
                            $('.edit_breadth').val(data.breadth);
                            $('.edit_length').val(data.length);
                            $('.edit_original_price').val(data.original_price);
                            $('.edit_selling_price').val(data.selling_price);
                            $('.edit_stock_quantity').val(data.stock_quantity);
                            $('.edit_stock_status').val(data.stock_status);
                            $('.edit_product_status').val(data.product_status);
                            $('.edit_small_description').val(data.small_description);
                            $('.edit_specifications').val(data.specifications);
                            $('.edit_video_preview').html(videoHtml);

                            // === CKEditor for Description ===
                            if (typeof editEditorInstance !== 'undefined' &&
                                editEditorInstance) {
                                editEditorInstance.setData(data.description);
                            } else {
                                ClassicEditor.create(document.querySelector(
                                        '#edit_productDescription'))
                                    .then(editor => {
                                        editEditorInstance = editor;
                                        editor.setData(data.description);
                                        editor.ui.view.editable.element.style.minHeight =
                                            '150px';
                                    })
                                    .catch(error => console.error(error));
                            }

                            // Show modal
                            $('#editProductModal').modal('show');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });

            });


            // delete products.
            $(document).on('click', '.open-delete', function() {
                // Get product id and name from button
                let productId = $(this).data('id');
                let productName = $(this).data('product-name');
                // alert(productName);

                // Set values in modal
                $('#delete_id').val(productId);
                $('#deletProductName').text(productName);

                // Show modal
                $('#deleteProductModal').modal('show');
            });


            // Helper to create CKEditor
            function createEditor(content) {
                ClassicEditor.create(document.getElementById('edit_productDescription'))
                    .then(editor => {
                        editor.setData(content);
                        editEditorInstance = editor;
                        editor.ui.view.editable.element.style.minHeight = '150px';
                    })
                    .catch(error => console.error(error));
            }



            // Remove Thumbnail
            $(document).on('click', '.remove-product-thumbnail', function() {
                let productId = $(this).data('id');
                let wrapper = $(this).closest('.image-wrapper');

                if (!confirm("Are you sure you want to delete this thumbnail?")) return;

                $.ajax({
                    url: "{{ url(Request::segment(1) . '/remove_product_thumbnail') }}/" + productId,
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function() {
                        // Instantly update UI
                        wrapper.find('img').attr('src',
                            "{{ asset('assets/images/no-cate-img.png') }}");
                        wrapper.find('.remove-product-thumbnail').remove();
                    }
                });
            });



            $(document).on('click', '.remove-product-image', function() {
                let productId = $(this).data('id');
                let imagePath = $(this).data('image');
                let imageName = imagePath.replace("{{ asset('assets/images/product_images') }}/", "");
                let wrapper = $(this).closest('.image-wrapper');

                if (!confirm("Are you sure you want to delete this product image?")) return;

                $.ajax({
                    url: "{{ url(Request::segment(1) . '/remove_product_image') }}/" + productId,
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        image: imageName
                    },
                    success: function() {
                        wrapper.remove();

                        if ($('.edit_product_images_preview .image-wrapper').length == 0) {
                            $('.edit_product_images_preview').html(`
                            <img src="{{ asset('assets/images/no-image.png') }}"
                                alt="No Image"
                                style="width:80px;height:80px;border:1px solid #ccc;padding:5px;border-radius:5px;">
                        `);
                        }
                    }
                });
            });



            // Delete Product Video
            $(document).on('click', '.remove-video', function(e) {
                e.preventDefault();
                let productId = $(this).data('id');
                let wrapper = $(this).closest('.video-wrapper');

                if (!confirm("Are you sure you want to delete this video?")) return;

                $.ajax({
                    url: "{{ url(Request::segment(1) . '/remove_product_video') }}/" + productId,
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function() {
                        wrapper.remove();
                        $('.edit_video_preview').html(
                            '<p class="text-muted mt-2">No video uploaded for this product.</p>'
                            );
                    }
                });
            });






            // Status toggle
            $(document).on('click', '.products_toggleStatus', function(e) {
                e.preventDefault();
                let button = $(this);
                let productId = button.data('id');


                $.ajax({
                    method: "POST",
                    url: "{{ url(Request::segment(1) . '/change_product_status') }}" + "/" +
                        productId,
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.success) {
                            let row = button.closest('tr');
                            let statusCell = row.find('td').eq(
                            10); // correct index for Product Status

                            if (response.new_status == 1) {
                                statusCell.html('<span class="badge bg-success">Active</span>');
                                button.text('Make Inactive');
                            } else {
                                statusCell.html(
                                '<span class="badge bg-danger">Inactive</span>');
                                button.text('Make Active');
                            }
                        } else {
                            alert('Failed to change status.');
                        }
                    },
                    error: function(err) {
                        console.error("Status change failed:", err);
                        alert('Failed to change status.');
                    }
                });

            });



        });
    </script>
@endsection
