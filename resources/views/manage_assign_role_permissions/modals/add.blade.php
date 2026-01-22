<!-- Add/Assign Permission Modal -->
<div class="modal fade" id="addAssignPermissionModal" tabindex="-1" aria-labelledby="addAssignPermissionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="addAssignPermissionModalLabel">Assign Menu Permissions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ url(Request::segment(1) . '/asign_permission_store') }}" method="POST">
                @csrf

                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">

                    <!-- PERMISSIONS LIST -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            Menus / Permissions <span class="text-danger">*</span>
                        </label>

                        <div class="row g-2" style="max-height:250px; overflow-y:auto;">
                            @foreach ($permissionMenuName as $menu)
                                <div class="col-6 col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="permission_id[]"
                                               value="{{ $menu->id }}"
                                               id="menu{{ $menu->id }}">
                                        <label class="form-check-label" for="menu{{ $menu->id }}">
                                            {{ $menu->name }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- USERS LIST BY ROLE -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            Assign Users <span class="text-danger">*</span>
                        </label>

                        <div class="row" style="overflow-x:auto; white-space: nowrap;">
                             @foreach($rolesToShow as $role)
                                <div class="col-auto me-3" style="min-width: 200px;">
                                    <div class="border p-2 rounded" style="max-height: 300px; overflow-y:auto;">
                                        <strong class="d-block mb-2">{{ ucwords(str_replace('_', ' ', $role->name)) }}</strong>
                                        <input type="hidden" name="role_id[]" value="{{ $role->id }}">
                                        @if(isset($users[$role->id]) && count($users[$role->id]) > 0)
                                            @foreach($users[$role->id] as $user)
                                                <div class="form-check mb-1">
                                                    <!-- Column: model_id -->
                                                    <input class="form-check-input" type="checkbox"
                                                           name="model_id[]" value="{{ $user->id }}" id="user{{ $user->id }}">
                                                    <label class="form-check-label" for="user{{ $user->id }}">
                                                        {{ $user->first_name }} {{ $user->last_name ?? '' }}
                                                    </label>
                                                    <!-- model_type will be fixed in backend as App\Models\User -->
                                                </div>
                                            @endforeach
                                        @else
                                            <small class="text-muted">No users</small>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>

                <div class="modal-footer position-sticky bottom-0 bg-white border-top" style="z-index:10;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Permissions</button>
                </div>

            </form>

        </div>
    </div>
</div>
