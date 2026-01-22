<style>
    .dt-description {
        max-width: 280px;
        white-space: normal !important;
        word-wrap: break-word;
        word-break: break-word;
        line-height: 1.4;
    }
</style>

@extends('layouts.app')
<style>
    .status-badge-confirmed { background:#28a745 !important; color:#fff !important; }
    .status-badge-pending { background:#ffc107 !important; color:#000 !important; }
    .status-badge-cancelled { background:#dc3545 !important; color:#fff !important; }
    .status-badge-shipped { background:#17a2b8 !important; color:#fff !important; }
    .status-badge-delivered { background:#6f42c1 !important; color:#fff !important; }
    .status-badge-processing { background:#0d6efd !important; color:#fff !important; }
</style>
@section('content')
<div class="container-fluid px-0">
    <div class="row ">
        <div class="col-12 col-md-12 px-0">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Manage seller orders</h3>
                    <a href="{{ url(Request::segment(1) . '/manage_vendor_orders') }}" class="btn btn-secondary">Back</a>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <strong >Customer email: </strong> <span>{{ $email??'' }}</span>
                    </div>
                    <div class="table-responsive">
                        <table id="viewUsersordersTable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Order ID</th>
                                    <th>Customer email</th>
                                    <th>Product</th>
                                    <th>Quantity</th>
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
    </div>
</div>
@endsection

@section('script')
<script>
    $(function() {

        $('#viewUsersordersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ url(Request::segment(1).'/orders/vendor/'.$email) }}",
                data: function (d) {
                    d.status = "{{ request('status') }}";
                }
            },
            order: [[0, 'desc']],
            columns: [
                { data: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'order_id' },
                { data: 'customer_email' },
                { data: 'product_name' },
                { data: 'quantity' },
                { data: 'price' },
                { data: 'total_amount' },

                @if(request('status') === 'cancelled')
                    { data: 'reason' },
                    {
                        data: 'description',
                        className: 'dt-description'
                    },
                @endif

                { data: 'status', orderable: false, searchable: false }
            ]

        });


    });
</script>
@endsection
