<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Validator;


class PermissionController extends Controller
{
    public function manage_permissions(Request $request)
    {
        $roles = DB::table('roles')->get();
        $users = User::get();

         if ($request->ajax()) {
            $permissions = DB::table('permissions')->orderBy('id', 'desc')->get();

            return datatables()->of($permissions)
                ->addIndexColumn()
                ->addColumn('status', function($row){
                    return $row->status == 1
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function($row){
                    $toggleText = $row->status == 1 ? 'Make Inactive' : 'Make Active';
                    return '
                    <div class="d-flex gap-2 justify-content-center">
                        <button class="btn btn-warning btn-sm open-edit" data-id="'.$row->id.'">
                          <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-danger btn-sm open-delete" data-id="'.$row->id.'">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-sm fw-bold permission_toggleStatus" data-id="'.$row->id.'">
                            '.$toggleText.'
                        </button>
                    </div>';
                })
                ->rawColumns(['status','action'])
                ->make(true);
        }

        return view('admin.manage_permissions.index', compact('roles', 'users'));
    }


    public function permission_store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name'   => 'required|string|max:255',
            'status' => 'required|int:0,1',
        ]);

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first())->withInput();
        }

        try {
            // Prepare data
            $data = [
                'name'       => $request->input('name'),
                'guard_name' => 'web',
                'status'     => $request->input('status', 0),
            ];

            // Check if permission exists (update) or create new
            $permission = Permission::where('id' ,$request->id)->first();

            if ($permission) {
                $permission->update($data);
                $message = 'Permission updated successfully';
            } else {
                Permission::create($data);
                $message = 'Permission created successfully';
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            Log::error('Manage permission error: '.$e->getMessage());
            return back()->with('error', 'Something went wrong while processing the permission.');
        }
    }



    public function show_permission_edit_modal(Request $request)
    {
        try {
            $permission = DB::table('permissions')->where('id', $request->id)->first();

            return response()->json([
                'success' => true,
                'permission' => $permission,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong'
            ]);
        }
    }




    public function show_delete_modal($id){
        try{
            $showDeleteId = DB::table('permissions')->find($id);
            return response()->json([
                'success' => true,
                'delete_permission' => $showDeleteId,
            ]);
        }catch(\Exception $e){
            \Log::error('Error while fetching the records in permission delete modal: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }

    }



    public function delete_permission(Request $request){
        try{
            DB::table('permissions')->where('id', $request->id)->delete();
            return back()->with('success', 'Permission deleted successfully');
        }catch(\Exception $e){
          \Log::error('Error while permission delete: ' . $e->getMessage());
          return back()->with('error', 'Something went wrong');
        }
    }


    public function permission_status_change($id)
    {
        try {
            $permission = DB::table('permissions')->where('id', $id)->first();

            if($permission){
                // Toggle status using update
                $new_status = $permission->status == 1 ? 0 : 1;

                DB::table('permissions')->where('id', $id)->update(['status' => $new_status]);

                return response()->json([
                    'success' => true,
                    'new_status' => $new_status
                ], 200);
            }

            return response()->json(['success' => false], 404);
        } catch (\Exception $e) {
            \Log::error('Error changing permission status: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }

}
