@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Vendor Products — {{ ucfirst($status) }}</h3>
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-secondary">← Back</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="manage_vendor_product" class="table table-striped table-bordered w-100">
                            <thead>
                                <tr>
                                    <th>S.no</th>
                                    <th>Category Name</th>
                                    <th>Product Name</th>
                                    <th>Images</th>
                                    <th>Video</th>
                                    <th>Slug</th>
                                    <th>SKU</th>
                                    <th>Weight</th>
                                    <th>Height</th>
                                    <th>Breadth</th>
                                    <th>Length</th>
                                    <th>Original Price</th>
                                    <th>Selling Price</th>
                                    <th>Stock Quantity</th>
                                    <th>Stock Status</th>
                                    <th>Small Description</th>
                                    <th>Description</th>
                                    <th>Specifications</th>
                                    <th>Product Status</th>
                                    <th>Approve Status</th>
                                    <th>Actions</th>
                                   <th>Comment</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('style')

@endsection
@section('modal')
    @include('manage_vendor_activity.modals.reject_product_modal')
    @include('manage_vendor_activity.modals.product_images_modal')
@endsection

@section('script')
<script>
$(function() {
    let table = $('#manage_vendor_product').DataTable({
        processing: true,
        serverSide: true,
        columnDefs: [
            { width: "300px", targets: 21 },
        ],
        ajax: "{{ url(Request::segment(1) . '/view_category_products/' . encrypt($sellerId) . '/' . encrypt($categoryId) . '/' . Request::segment(5)) }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'category_name', name: 'category_name' },
            { data: 'name', name: 'name' },
            {
                data: 'id',
                name: 'id',
                orderable: false,
                searchable: false,
                render: function(id) {
                    return `
                        <button class="btn btn-sm btn-primary view-images-btn" data-id="${id}">
                            View Images
                        </button>
                    `;
                }
            },
            { data: 'video', name: 'video', orderable: false, searchable: false },
            { data: 'slug', name: 'slug' },
            { data: 'sku', name: 'sku' },
            { data: 'weight', name: 'weight' },
            { data: 'height', name: 'height' },
            { data: 'breadth', name: 'breadth' },
            { data: 'length', name: 'length' },
            { data: 'original_price', name: 'original_price' },
            { data: 'selling_price', name: 'selling_price' },
            { data: 'stock_quantity', name: 'stock_quantity' },
            { data: 'stock_status', name: 'stock_status' },
            { data: 'small_description', name: 'small_description' },
            { data: 'description', name: 'description' },
            { data: 'specifications', name: 'specifications' },
            { data: 'product_status', name: 'product_status' },
            { data: 'product_approve_status', name: 'product_approve_status', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
            { data: 'reject_comment', name: 'reject_comment', orderable: false, searchable: false },
        ],
        order: [[0, 'desc']],
        initComplete: function() {
            setTimeout(() => {
                let filterDiv = $('.dataTables_filter');
                filterDiv.addClass('w-100 mb-3');
                filterDiv.find('label')
                    .addClass('d-flex align-items-center justify-content-start justify-content-md-end w-100');
                filterDiv.find('input')
                    .addClass('form-control ms-2')
                    .attr('placeholder', 'Search products...')
                    .css({
                        'width': '220px',
                        'max-width': '100%'
                    });
            }, 100);
        }
    });


    // Handle image actions.
    $(document).on('click', '.view-images-btn', function () {
        let productId = $(this).data('id');

        $.ajax({
            url: "{{ url(Request::segment(1) . '/get_product_images') }}/" + productId,
            method: "GET",
            success: function(res) {
                if (res.success) {

                    // THUMBNAIL
                    $('#thumbnailPreview').attr('src', res.thumbnail);

                    // MULTIPLE IMAGES
                    let html = "";
                    res.images.forEach(img => {
                        html += `<img src="${img}" class="img-fluid border rounded" style="width:120px; height:auto;">`;
                    });
                    $("#imagesContainer").html(html);

                    // SHOW MODAL
                    $('#viewImagesModal').modal('show');
                }
            }
        });
    });




    // Handle reject product action.
    $(document).on('click', '.reject-prod-btn', function(){

        let productId = $(this).data('id');
        // alert(productId);

        $.ajax({
            method: "GET",
            url: "{{ url(Request::segment(1) . '/show_product_modal_to_reject') }}/" + productId,
            success: function (response) {
                if (response.success) {
                    let product = response.data;

                    $('.productId').val(product.id);
                    $('#rejectProductModal').modal('show');
                } else {
                    alert("Product not found");
                }
            },
            error: function (xhr) {
                if (xhr.status === 404) {
                    alert("Product not found");
                } else {
                    alert("Something went wrong");
                }
            }
        });


    });



    // Handle dropdown actions
    $(document).on('click', '.change-status', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const status = $(this).data('status');

        if (confirm(`Are you sure you want to mark this product as "${status}"?`)) {
            $.ajax({
                url: "{{ url(Request::segment(1) . '/update_product_status') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id,
                    status
                },
                success: function(response) {
                    alert(response.message);
                    table.ajax.reload(null, false);
                },
                error: function() {
                    alert('Something went wrong!');
                }
            });
        }
    });
});
</script>
@endsection
