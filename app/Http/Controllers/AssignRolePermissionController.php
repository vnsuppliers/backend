<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\Log;

class AssignRolePermissionController extends Controller
{


    public function asign_permission_store(Request $request)
    {
        try {

            Log::info('Assign Permission Request', $request->all());

            app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

            $request->validate([
                'permission_id' => 'required|array|min:1',
                'model_id'      => 'required|array|min:1',
            ]);

            // Convert permission IDs to names
            $requestedPermissionNames = Permission::whereIn('id', $request->permission_id)
                ->pluck('name')
                ->map(fn($p) => trim($p))
                ->toArray();

            foreach ($request->model_id as $user_id) {

                $user = User::find($user_id);
                if (!$user) continue;

                // -----------------------------
                // GET CURRENT USER PERMISSIONS
                // -----------------------------
                $userExistingPerms = $user->getPermissionNames()->toArray();

                // -----------------------------
                // ADD NEW PERMISSIONS (checked)
                // -----------------------------
                foreach ($requestedPermissionNames as $permName) {

                    if (!$user->hasPermissionTo($permName)) {
                        $user->givePermissionTo($permName);
                        Log::info("Permission added", [
                            "user_id" => $user_id,
                            "permission" => $permName
                        ]);
                    }
                }

                // -----------------------------
                // REMOVE PERMISSIONS (unchecked)
                // -----------------------------
                $permissionsToRemove = array_diff($userExistingPerms, $requestedPermissionNames);

                foreach ($permissionsToRemove as $permToRemove) {
                    if ($user->hasPermissionTo($permToRemove)) {
                        $user->revokePermissionTo($permToRemove);
                        Log::warning("Permission removed", [
                            "user_id" => $user_id,
                            "permission" => $permToRemove
                        ]);
                    }
                }
            }

            app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

            Log::info("Permissions updated successfully.");

            return back()->with('success', 'Permissions updated successfully.');

        } catch (\Exception $e) {

            Log::error("Permission update failed", [
                "error" => $e->getMessage(),
                "line"  => $e->getLine(),
                "file"  => $e->getFile()
            ]);

            return back()->with("error", "Error assigning permissions: " . $e->getMessage());
        }
    }


    
    public function assign_permissions(Request $request)
    {
        // Fetch roles dynamically from DB excluding 'user' and 'vendor'
        $rolesToShow = Role::whereNotIn('name', ['user', 'vendor'])
            ->orderBy('id')
            ->get();

        // Only active permissions for modal dropdown
        $permissionMenuName = DB::table('permissions')
            ->where('status', 1)
            ->orderBy('id', 'DESC')
            ->get();

        // Get users grouped by role
        $users = DB::table('users')
            ->whereIn('role_id', $rolesToShow->pluck('id'))
            ->where('status', 1)
            ->orderBy('role_id')
            ->get()
            ->groupBy('role_id');

        // ---------------- AJAX for Yajra ----------------
        if ($request->ajax()) {
            try {

                // -------------------------
                // SHOW ONLY USERS WHO HAVE PERMISSIONS
                // -------------------------
                $data = DB::table('model_has_permissions as mhp')
                    ->join('users as u', function ($join) {
                        $join->on('u.id', '=', 'mhp.model_id')
                            ->where('mhp.model_type', '=', 'App\\Models\\User');
                    })
                    ->leftJoin('model_has_roles as mhr', function ($join) {
                        $join->on('mhr.model_id', '=', 'u.id')
                            ->where('mhr.model_type', '=', 'App\\Models\\User');
                    })
                    ->leftJoin('roles as r', 'r.id', '=', 'mhr.role_id')
                    ->leftJoin('permissions as p', 'p.id', '=', 'mhp.permission_id')
                    ->where('p.status', 1)
                    ->select(
                        'u.id as user_id',
                        'u.first_name as user_name',
                        DB::raw('GROUP_CONCAT(DISTINCT r.name ORDER BY r.name SEPARATOR ", ") as role_name'),
                        DB::raw('GROUP_CONCAT(DISTINCT p.name ORDER BY p.name SEPARATOR ", ") as permission_name'),
                        DB::raw('MAX(p.status) as status')
                    )
                    ->groupBy('u.id', 'u.first_name')
                    ->orderBy('u.id', 'ASC')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('assigned_to', function ($row) {
                        return '<span class="badge bg-gradient-info">' . e($row->user_name) . '</span>';
                    })
                    ->addColumn('permission_name', function ($row) {
                        return $row->permission_name
                            ? '<span>' . e($row->permission_name) . '</span>'
                            : '<span>-</span>';
                    })
                    ->addColumn('status', function ($row) {
                        return ($row->status == 1)
                            ? '<span class="badge bg-success">Active</span>'
                            : '<span class="badge bg-danger">Inactive</span>';
                    })
                    ->addColumn('actions', function ($row) {
                        return '
                            <div class="d-flex">
                                <button class="btn btn-sm btn-warning editPermissionBtn mx-1" data-id="' . e($row->user_id) . '">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger deletePermissionBtn mx-1" data-id="' . e($row->user_id) . '">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        ';
                    })
                    ->rawColumns(['assigned_to', 'permission_name', 'status', 'actions'])
                    ->make(true);

            } catch (\Throwable $e) {

                return response()->json([
                    'error' => true,
                    'message' => $e->getMessage(),
                    'line' => $e->getLine(),
                    'file' => $e->getFile(),
                ], 500);
            }
        }

        // Normal view render
        return view('manage_assign_role_permissions.index', compact('rolesToShow', 'permissionMenuName', 'users'));
    }



    public function show_asign_permission_modal(Request $request)
    {

        try {

            $user = DB::table('users')->where('id', $request->id)->first();
            if (!$user) {
                return response()->json(['error' => true, 'message' => 'User not found']);
            }

            // Get the user’s assigned permission IDs
            $permissionIds = DB::table('model_has_permissions as mhp')
                ->join('permissions as p', 'p.id', '=', 'mhp.permission_id')
                ->where('mhp.model_id', $request->id)
                ->where('p.status', 1)
                ->pluck('p.id')
                ->toArray();

            return response()->json([
                'success' => [
                    'user_id' => $user->id,
                    'user_name' => $user->first_name . ' ' . ($user->last_name ?? ''),
                    'permission_ids' => $permissionIds
                ]
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ], 500);
        }
    }





}
