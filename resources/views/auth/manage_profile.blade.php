@extends('layouts.app')
@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Manage Profile</h3>
                </div>
                <form action="{{ url(Request::segment(1). '/update_profile') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="position-relative d-inline-block mb-3">
                            @php $profile = Auth::user()->profile_pic; @endphp
                            <img id="profileImage" src="{{ $profile ? asset('assets/images/product_images/'.$profile) : asset('assets/images/avatar.png') }}"
                                class="rounded-circle border" style="width: 120px; height: 120px; object-fit: cover;">

                            @if($profile)
                            <span id="deleteProfile" style="position: absolute; top: -10px; right: -10px; cursor: pointer; background: red; color: #fff; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">
                                &times;
                            </span>
                            @endif
                        </div>
                        <div class="mb-3">
                            <input type="file" name="profile_pic" id="profileInput" class="form-control">
                        </div>

                        <div class="mb-3 text-start">
                            <label>Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ Auth::user()->name ?? '' }}" class="form-control" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label>Email</label>
                            <input type="email" value="{{ Auth::user()->email ?? '' }}" class="form-control" readonly>
                        </div>
                        <div class="mb-3 text-start">
                            <label>Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control">
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-success">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
$(document).ready(function(){

    // Delete profile picture
    $(document).on('click', '#deleteProfile', function(){

        if(confirm('Are you sure you want to delete your profile picture?')) {

            $.ajax({
                url: "{{ url(Request::segment(1). '/profile/delete-pic') }}",
                method: "POST",
                data: {_token: "{{ csrf_token() }}"},
                success: function(response){
                    if(response.success){
                        // Replace with default avatar
                        $('#profileImage').attr('src', "{{ asset('assets/images/avatar.png') }}");
                        $('#deleteProfile').remove(); // remove X icon
                        $('#profileInput').val(''); // clear file input
                    } else {
                        alert('Error deleting profile picture!');
                    }
                }
            });

        }

    });

});
</script>
@endsection

