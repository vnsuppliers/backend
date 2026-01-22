@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Vendor Products Summary</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="manage_vendor_product" class="table table-striped table-bordered w-100 products-table">
                            <thead>
                                <tr>
                                    <th>S.no</th>
                                    <th>Category</th>
                                    <th>Total Products</th>
                                    <th>Status Summary</th>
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

@section('script')
<script>
$(function() {
    let table = $('#manage_vendor_product').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ url(Request::segment(1) . '/view_category_based_products/' . encrypt($sellerId)) }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'category_name', name: 'category_name' },
            { data: 'total_products', name: 'total_products' },
            { data: 'product_status', name: 'product_status', orderable: false, searchable: false },
        ],
        order: [[0, 'desc']],
        initComplete: function() {
            // Responsive search bar styling and alignment
            setTimeout(() => {
                let filterDiv = $('.dataTables_filter');
                filterDiv.addClass('w-100 mb-3');

                filterDiv.find('label')
                    .addClass('d-flex align-items-center justify-content-start justify-content-md-end w-100');

                filterDiv.find('input')
                    .addClass('form-control ms-2')
                    .attr('placeholder', 'Search categories...')
                    .css({
                        'width': '220px',
                        'max-width': '100%'
                    });
            }, 100);
        }
    });
});
</script>
@endsection
