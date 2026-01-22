<style>
.badge-delivered {
    background-color: #6f42c1;
    color: #fff;
}
</style>


@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h3>Customer Orders</h3>
            <a href="{{ url(Request::segment(1).'/manage_users_orders') }}" class="btn btn-secondary">Back</a>
        </div>
        <div class="card-body">
            <div class="mb-4">
                <strong>Customer email: </strong> <span>{{ $email }}</span>
            </div>
            <div class="table-responsive">
                <table id="viewUsersordersTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Seller email</th>
                            <th>Order ID</th>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Total</th>
                            @if(request('status') === 'cancelled')
                                <th>Reason to cancel</th>
                                <th>Description</th>
                            @endif
                            <th>Status</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(function () {

    const status = new URLSearchParams(window.location.search).get('status');

    $('#viewUsersordersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ url(Request::segment(1).'/orders/user/'.$encryptedEmail.'/'.$encryptedSeller) }}",
            data: function (d) {
                d.status = status;
            }
        },
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'seller_email' },
            { data: 'orderId' },
            { data: 'product_name' },
            { data: 'quantity' },
            { data: 'price' },
            { data: 'total_amount' },
            @if(request('status') === 'cancelled')
                {
                    data: 'reason'
                },
                {
                    data: 'description'
                },
            @endif
            { data: 'status', orderable: false, searchable: false }
        ]
    });

});
</script>
@endsection
