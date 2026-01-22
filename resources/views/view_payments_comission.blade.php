@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>View payments & comission</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="viewPaymentsComission" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>S.no</th>
                                    <th>Order ID</th>
                                    <th>Customer Name</th>
                                    <th>Vendor Name</th>
                                    <th>Amount Paid</th>
                                    <th>Commission</th>
                                    <th>Payment Status</th>
                                    <th>Actions</th>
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
        let table = $('#viewPaymentsComission').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ url(Request::segment(1) . '/payments') }}",
            order: [[0, 'desc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'order_id', name: 'order_id' },
                { data: 'customer_name', name: 'customer_name' },
                { data: 'vendor_name', name: 'vendor_name' },
                { data: 'amount_paid', name: 'amount_paid' },
                { data: 'commission', name: 'commission' },
                { data: 'payment_status', name: 'payment_status' },
                { data: 'actions', name: 'actions', orderable: false, searchable: false }
            ]
        });
    });
</script>
@endsection
