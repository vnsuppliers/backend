@extends('layouts.app')
@section('content')
<div class="container-fluid px-0">
    <div class="row ">
        <div class="col-12 col-md-12 px-0">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Manage return orders</h3>
                    <a href="{{ url(Request::segment(1) . '/manage_vendor_orders') }}" class="btn btn-secondary">Back</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="purchasereturOrdersTable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Order ID</th>
                                    <th>Customer Name</th>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                    <th>Status</th>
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

    // $(function() {

    //     $('#purchasereturOrdersTable').DataTable({
    //         processing: true,
    //         serverSide: true,
    //         ajax: "{{ url(Request::segment(1) . '/purchase-returns) }}",
    //         order: [[0, 'desc']],
    //             columns: [
    //             { data: 'DT_RowIndex', orderable: false, searchable: false },
    //             { data: 'order_id' },
    //             { data: 'vendor_name' },
    //             { data: 'product_name' },
    //             { data: 'quantity' },
    //             { data: 'price' },
    //             { data: 'total_amount' },
    //             { data: 'status', orderable: false, searchable: false }
    //         ]

    //     });

    // });

</script>
@endsection
