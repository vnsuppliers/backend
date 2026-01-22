<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class RolesController extends Controller
{

    public function index(Request $request)
    {
     
        if ($request->ajax()) {
            $roles = DB::table('roles')->latest()->get();

            return datatables()->of($roles)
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
                        <button type="button" class="btn btn-light btn-sm fw-bold roles_toggleStatus" data-id="'.$row->id.'">
                            '.$toggleText.'
                        </button>
                    </div>';
                })
                ->rawColumns(['status','action'])
                ->make(true);
        }

        return view('manage_roles.index');
    }



    public function add_role(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'name'   => 'required|max:20',
            'status' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first())->withInput();
        }

        $data = [
            'name'   => $request->name,
            'status' => $request->status,
            'guard_name' =>'web',
        ];

        if ($request->id) {
            DB::table('roles')->where('id', $request->id)->update($data);
            return back()->with('success', 'Role updated successfully');
        } else {
            DB::table('roles')->insert($data);
            return back()->with('success', 'Role created successfully');
        }
    }


    public function show_role_edit_modal(Request $request){
       $role = DB::table('roles')->where('id', $request->id)->first();
    //    dd($role);

        if(!$role){
            return response()->json([
                'success' => false,
                'Message' => 'No role exists',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $role,
        ], 200);
    }

    
    public function show_delete_role_modal($id){
        $role = DB::table('roles')->where('id', $id)->first();

        if(!$role){
            return response()->json([
                'success' => false,
                'message' => 'No role exists',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $role,
        ], 200);
    }


    public function delete_role(Request $request)
    {
        $role = DB::table('roles')->where('id', $request->id)->first();

        if (!$role) {
            return back()->with('error', 'No role exists');
        }

        // Delete using Query Builder
        DB::table('roles')->where('id', $request->id)->delete();

        return back()->with('success', 'Role deleted successfully');
    }


    public function role_status_change($id)
    {
        $role = DB::table('roles')->where('id', $id)->first();

        if(!$role){
            return response()->json(['success'=>false]);
        }

        // Toggle status
        $newStatus = $role->status == 1 ? 0 : 1;

        DB::table('roles')->where('id', $id)->update(['status' => $newStatus]);

        return response()->json([
            'success' => true,
            'new_status' => $newStatus
        ], 200);
    }





}
