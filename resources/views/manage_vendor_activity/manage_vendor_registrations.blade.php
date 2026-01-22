@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Monitor vendor registrations</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="staffTable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>S.no</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Last Login At</th>
                                    <th>Last Login IP</th>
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
        let table = $('#staffTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ url(Request::segment(1) . '/manage_vendor_registrations') }}",
            order: [[0, 'desc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'role_name', name: 'role_name' },
                { data: 'last_login_at', name: 'last_login_at' },
                { data: 'last_login_ip', name: 'last_login_ip' },
            ]
        });
    });
</script>
@endsection
