<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductPolicy;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProductPolicyController extends Controller
{
        public function product_policies(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('product_policies')->orderByDesc('id');

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('is_mandatory', function ($row) {
                    return $row->is_mandatory
                        ? '<span class="badge bg-success">Yes</span>'
                        : '<span class="badge bg-secondary">No</span>';
                })
                ->editColumn('visible_to_vendor', function ($row) {
                    return $row->visible_to_vendor == 1
                        ? '<span class="badge bg-primary">Visible</span>'
                        : '<span class="badge bg-secondary">Hidden</span>';
                })
                ->editColumn('policy_type', function ($row) {
                    return ucfirst($row->policy_type);
                })
               ->addColumn('actions', function ($row) {

                $toggleText  = $row->visible_to_vendor ? 'Hide from Vendor' : 'Show to Vendor';
                $toggleClass = $row->visible_to_vendor ? 'text-black' : 'text-success';

                return '
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-ellipsis-vertical"></i>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <li>
                                <button class="dropdown-item edit-policy-btn" data-id="'.$row->id.'">
                                    <i class="fa-solid fa-pen me-2 text-primary"></i> Edit
                                </button>
                            </li>

                            <li>
                                <button class="dropdown-item toggle-visibility-btn '.$toggleClass.'"
                                    data-id="'.$row->id.'"
                                    data-status="'.$row->visible_to_vendor.'">
                                    <i class="fa-solid fa-eye-slash me-2"></i> '.$toggleText.'
                                </button>
                            </li>

                            <li>
                                <button class="dropdown-item delete-policy-btn text-danger" data-id="'.$row->id.'">
                                    <i class="fa-solid fa-trash me-2"></i> Delete
                                </button>
                            </li>

                        </ul>
                    </div>
                ';

            })

            ->rawColumns(['is_mandatory', 'visible_to_vendor', 'actions'])
            ->make(true);
        }

        return view('manage_product_policies.manage_product_policies');
    }



    public function store_product_policy(Request $request)
    {
        try {

            $categories = $request->input('applicable_categories');

            // Convert JSON string to array
            if (!empty($categories)) {
                $categories = json_decode($categories, true);
            } else {
                $categories = [];
            }

            $data = [
                'policy_title'          => $request->policy_title,
                'policy_type'           => $request->policy_type,
                'description'           => $request->description,
                'applicable_categories' => $categories,
                'is_mandatory'          => $request->is_mandatory,
                'visible_to_vendor'     => $request->visible_to_vendor,
                'created_by'            => Auth::user()->id,
                'updated_by'            => Auth::user()->id,
            ];

            $policy = ProductPolicy::find($request->id);

            if ($policy) {
                $policy->update($data);
                return back()->with('success', 'Policy updated successfully');
            }

            ProductPolicy::create($data);
            return back()->with('success', 'Policy created successfully');

        } catch (\Exception $e) {

            // Log full details of the error
            \Log::error('Product policy save error: ', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'trace'   => $e->getTraceAsString()
            ]);

            // Return back with error message
            return back()->with('error', 'Something went wrong while saving the policy. Please try again.');
        }
    }




    public function show_edit_product_policy_modal($id){

        $policyId = ProductPolicy::find($id);
        // dd($policyId);

        if($policyId){
            return response()->json([
                'success' => true,
                'data' => $policyId
            ]);
        }else{
            return response()->json([
                'success' => false,
                'message' => 'No policy found'
            ], 404);
        }

    }



    public function toggleVisibility(Request $request)
    {
        $policy = DB::table('product_policies')->where('id', $request->id)->first();

        if (!$policy) {
            return response()->json(['success' => false]);
        }

        DB::table('product_policies')
            ->where('id', $request->id)
            ->update([
                'visible_to_vendor' => $policy->visible_to_vendor == 1 ? 0 : 1
            ]);

        return response()->json(['success' => true]);
    }




    public function show_policy_delete_modal(Request $request){

        $policy = ProductPolicy::where('id', $request->id)->first();

        if($policy){
            return response()->json([
                'success' => true,
                'data' => $policy
            ]);
        }else{
            return response()->json([
                'success' => false,
                'message' => 'No plicy found'
            ], 404);
        }
    }


    public function delete_policy(Request $request)
    {
        try {

            $policy = ProductPolicy::find($request->id);

            if (!$policy) {
                return back()->with('error', 'Policy not found');
            }

            $policy->delete();

            return back()->with('success', 'Policy deleted successfully');

        } catch (\Exception $e) {

            \Log::error('Error deleting policy: ', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine()
            ]);

            return back()->with('error', 'Something went wrong while deleting the policy');
        }
    }




}
