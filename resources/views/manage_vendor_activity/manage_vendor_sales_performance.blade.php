@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Vendor sales performance</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="vendorSalesPerformance" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>S.no</th>
                                    <th>Vendor Name</th>
                                    <th>Email</th>
                                    <th>Total Products</th>
                                    <th>Total Orders</th>
                                    <th>Total Quantity Sold</th>
                                    <th>Total Revenue</th>
                                    <th>Action</th>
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
        $('#vendorSalesPerformance').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ url(Request::segment(1) . '/vendor_sales_performance') }}",
            order: [[0, 'desc']],
            columns: [
                { data: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'vendor_name', name: 'vendor_name' },
                { data: 'email', name: 'email' },
                { data: 'total_products', name: 'total_products' },
                { data: 'total_orders', name: 'total_orders' },
                { data: 'total_quantity_sold', name: 'total_quantity_sold' },
                { data: 'total_revenue', name: 'total_revenue' },
                { data: 'action', orderable: false, searchable: false }
            ]
        });
    });

</script>
@endsection
