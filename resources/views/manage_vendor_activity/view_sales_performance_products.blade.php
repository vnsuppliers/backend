@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Vendor sales performance</h3>
                    <a class="btn btn-secondary" href="{{ url(Request::segment(1) . '/vendor_sales_performance') }}">Back</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="viewVendorSalesPerformance" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Thumbnail</th>
                                    <th>Product Name</th>
                                    <th>Seller Name</th>
                                    <th>Price</th>
                                    <th>Quantity Sold</th>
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
        $('#viewVendorSalesPerformance').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ url(request()->segment(1).'/vendor-sales/'.$encryptedSellerId) }}",
            order: [[0, 'desc']],
            columns: [
                { data: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'thumbnail', orderable: false, searchable: false },
                { data: 'product_name' },
                { data: 'seller_name' },
                { data: 'total_revenue' },
                { data: 'total_quantity' }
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
    });
</script>

@endsection
