<?php

namespace App\Http\Controllers;

use App\Models\OurService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class OurServicesController extends Controller
{
    public function our_services(Request $request)
    {
        if ($request->ajax()) {

            $data = OurService::orderBy('id', 'DESC');

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('status', function ($row) {
                    return $row->status == 1
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })

                ->addColumn('action', function ($row) {

                    // Toggle button
                    if ($row->status == 1) {
                        // Active → Make Inactive
                        $toggleBtn = '
                            <button class="toggle-status btn btn-secondary"
                                data-id="'.$row->id.'"
                                data-status="0"
                                title="Make Inactive">
                                <i class="fa-solid fa-toggle-off"></i>
                            </button>';
                    } else {
                        // Inactive → Make Active
                        $toggleBtn = '
                            <button class="toggle-status btn btn-success"
                                data-id="'.$row->id.'"
                                data-status="1"
                                title="Make Active">
                                <i class="fa-solid fa-toggle-on"></i>
                            </button>';
                    }

                    return '
                    <div class="d-flex gap-2">
                        <button class="open-edit btn btn-warning" data-id="'.$row->id.'">
                            <i class="fas fa-edit"></i>
                        </button>

                        <button class="open-delete btn btn-danger" data-id="'.$row->id.'">
                            <i class="fas fa-trash-alt"></i>
                        </button>

                        '.$toggleBtn.'
                    </div>
                    ';
                })

                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return view('our_services.index');
    }




    public function store_service(Request $request){

        $data = [
            'user_id' => Auth::user()->id,
            'name' => $request->input('name'),
            'icon' => $request->input('icon'),
            'description' => $request->input('description'),
            'status' => $request->input('status')
        ];

        $service = OurService::where('id', $request->id)->first();

        try{

            if($service){
                $service->update($data);
                return back()->with('success', 'Service updated successfully');
            }

            OurService::create($data);
            return back()->with('success', 'Service created successfully');
          
        }catch(\Exception $e){
            \Log::error('Service error: ' . $e->getMessage());
            return back()->with('error', 'Something went wrong');
        }

    }


    public function show_edit_service_data_modal(Request $request){

        $service = OurService::where('id', $request->id)->first();

        if(!$service){
            return response()->json([
                'error' => true,
                'No service found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'data fetched successfully',
            'data' => [
                'id' => $service->id,
                'name' => $service->name,
                'description' => $service->description,
                'status' => $service->status,
                'icon' => $service->icon,
            ]
        ], 200);

    }


    public function show_delete_service_data_modal(Request $request){

        $service = OurService::where('id', $request->id)->first();

        if(!$service){
            return response()->json([
                'error' => true,
                'No service found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'data fetched successfully',
            'data' => [
                'id' => $service->id,
                'name' => $service->name
            ]
        ], 200);
    }
    

    public function delete_service(Request $request){

        $service = OurService::where('id', $request->id)->first();

        if(!$service){
            return back()->with('error', 'No service found');
        }

        try{
            $service->delete();
            return back()->with('success', 'Service deleted successfully');
        }catch(\Exception $e){
            \Log::error("Delete service error: " .$e->getMessage());
            return back()->with('error', 'Something went wrong');
        }

    }


    public function toggle_service_status(Request $request){

        OurService::where('id', $request->id)
                    ->update(['status' => $request->status]);

        return response()->json(['success' => true]);

    }

}
