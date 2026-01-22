@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Manage seller help center</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="viewUsersordersTable" class="table table-striped table-bordered w-100">
                           <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Seller name</th>
                                <th>resolver name</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                        </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    $(function () {

        $('#viewUsersordersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ url(Request::segment(1) . '/manage_seller_help_center') }}",
            columns: [
                { data: 'DT_RowIndex', orderable: false },
                { data: 'seller_name' },
                { data: 'resolver_name' },
                { data: 'action', orderable: false },
            ]
        });

    });

</script>

@endsection

