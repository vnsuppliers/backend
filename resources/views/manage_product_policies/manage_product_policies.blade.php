@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                         <h3>Manage product policies</h3>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#addProductPoliciesModal">
                            Add new product
                        </button>
                    </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="staffTable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>S.no</th>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Visible to Vendor</th>
                                    <th>Mandatory</th>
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

@section('modal')
    @include('manage_product_policies.modals.add')
    @include('manage_product_policies.modals.edit')
    @include('manage_product_policies.modals.delete')
@endsection

@section('script')

<script>
$(document).ready(function () {

    //-----------------------------------------------
    // DATATABLE
    //-----------------------------------------------
    $('#staffTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ url(Request::segment(1). '/product_policies') }}",
        order: [[0, 'desc']],
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'policy_title', name: 'policy_title' },
            { data: 'policy_type', name: 'policy_type' },
            {
                data: 'description',
                name: 'description',
                render: d => d ? d.substring(0, 60) + "..." : ""
            },
            { data: 'visible_to_vendor', name: 'visible_to_vendor', orderable: false },
            { data: 'is_mandatory', name: 'is_mandatory', orderable: false },
            { data: 'actions', name: 'actions', orderable: false }
        ]
    });


    //-----------------------------------------------
    // RESET ADD MODAL
    //-----------------------------------------------
    $('[data-bs-target="#addProductPoliciesModal"]').on('click', function () {

        $('#addPolicyForm')[0].reset();
        $('#applicableCategoriesJson').val('');

        $('#categoryContainer').html(`
            <div class="input-group mb-2 category-item">
                <input type="text" class="form-control category-input" placeholder="Enter category">
            </div>
        `);
    });


    //-----------------------------------------------
    // ADD CATEGORY INPUT (WORKS FOR BOTH MODALS)
    //-----------------------------------------------
    $(document).on('click', '#addCategoryBtn', function () {
        $('#categoryContainer').append(`
            <div class="input-group mb-2 category-item">
                <input type="text" class="form-control category-input" placeholder="Enter category">
                <button type="button" class="btn btn-danger remove-category">X</button>
            </div>
        `);
    });

    //-----------------------------------------------
    // REMOVE CATEGORY INPUT
    //-----------------------------------------------
    $(document).on('click', '.remove-category', function () {
        $(this).closest('.category-item').remove();
    });


    //-----------------------------------------------
    // ADD + EDIT FORM SUBMIT — ALWAYS SEND JSON ARRAY
    //-----------------------------------------------
    $(document).on('submit', '#addPolicyForm, #editPolicyForm', function () {

        let categories = [];

        $(this).find('.category-input').each(function () {
            let v = $(this).val().trim();
            if (v !== "") categories.push(v);
        });

        // Set inside correct hidden field
        if ($(this).attr('id') === 'addPolicyForm') {
            $('#applicableCategoriesJson').val(JSON.stringify(categories));
        }
        if ($(this).attr('id') === 'editPolicyForm') {
            $('#editApplicableCategoriesJson').val(JSON.stringify(categories));
        }

    });



    //-----------------------------------------------
    // EDIT — LOAD DATA INTO MODAL
    //-----------------------------------------------
    $(document).on('click', '.edit-policy-btn', function () {

        let productPolicyId = $(this).data('id');

        $.ajax({
            method: "GET",
            url: "{{ url(Request::segment(1) . '/show_edit_product_policy_modal') }}/" + productPolicyId,

            success: function (response) {
                if (!response.success) return;

                let policy = response.data;

                // Basic Fields
                $('.editPolicyId').val(policy.id);
                $('.editPolicyTitle').val(policy.policy_title);
                $('.editPolicyType').val(policy.policy_type);
                $('.editPolicyDescription').val(policy.description);
                $('.editPolicyMandatory').val(policy.is_mandatory);
                $('.editPolicyTovendor').val(policy.visible_to_vendor);

                //---------------------------------------
                // RENDER CATEGORIES INPUTS
                //---------------------------------------
                let categories = policy.applicable_categories || [];
                let html = "";

                if (categories.length > 0) {
                    categories.forEach((cat, index) => {
                        html += `
                            <div class="input-group mb-2 category-item">
                                <input type="text" class="form-control category-input" value="${cat}">
                                ${index === 0 ? "" : `<button type="button" class="btn btn-danger remove-category">X</button>`}
                            </div>
                        `;
                    });
                } else {
                    html = `
                        <div class="input-group mb-2 category-item">
                            <input type="text" class="form-control category-input" placeholder="Enter category">
                        </div>
                    `;
                }

                $("#editCategoryContainer").html(html);

                $('#editProductPoliciesModal').modal('show');
            }
        });

    });

    
    $(document).on('click', '.toggle-visibility-btn', function () {

        let policyId = $(this).data('id');

        $.ajax({
            url: "{{ url(Request::segment(1).'/toggle-policy-visibility') }}",
            method: "POST",
            data: {
                id: policyId,
                _token: "{{ csrf_token() }}"
            },
            success: function (res) {
                if (res.success) {
                    $('#staffTable').DataTable().ajax.reload(null, false);
                }
            }
        });

    });



    $(document).on('click', '.delete-policy-btn', function(){

        let policy = $(this).data('id');

        $.ajax({
            method: "GET",
            url: "{{ url(Request::segment(1) . '/show_policy_delete_modal') }}/" + policy,
            success: function (response) {
                if(response.success){

                    let list = response.data;

                    let policyId = list.id || "";
                    let policyName = list.policy_title || "";

                    $('.policyId').val(policyId);
                    $('.policyTitle').text(policyName);

                    $('#deleteProductPoliciesModal').modal('show');
                }
            }
        });

    });


});
</script>

@endsection


