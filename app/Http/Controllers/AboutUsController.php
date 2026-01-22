<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\AboutUs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\Facades\DataTables;

class AboutUsController extends Controller
{
    public function index(Request $request){

        if ($request->ajax()) {

            $data = AboutUs::orderBy('id', 'DESC');

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('status', function ($row) {
                    return $row->status == 1
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('profile', function ($row) {
                    if (!$row->profile) {
                        return '-';
                    }

                    $url = asset('assets/images/aboutus_team/' . $row->profile);

                    return '<img src="'.$url.'" width="80" height="50" style="object-fit:cover;border-radius:6px;">';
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

        return view('manage_about_us.index');
    }


    public function store_about_us(Request $request){

        $aboutUs = AboutUs::where('id', $request->id)->first();

        $rules =  [
            'icon'        => 'required|max:255',
            'title'       => 'required|max:255',
            'status'      => 'required|in:0,1',
        ];


        $validate = Validator::make($request->all(), $rules);

        if ($validate->fails()) {
            \Log::error('About us validation failed', [
                'errors' => $validate->errors()->all(),
            ]);
            return back()->with('error', 'Invalid input or please fill required fields');
        }


        $data = [
            'user_id'     => Auth::user()->id,
            'icon'        => $request->input('icon'),
            'title'       => $request->input('title'),
            'value'       => $request->input('value'),
            'status'      => $request->input('status')
        ];

        try{
            if($aboutUs){
                $aboutUs->update($data);
                return back()->with('success', 'Record updated successfully');
            }

            AboutUs::create($data);
            return back()->with('success', 'New record created successfully');

        }catch(\Exception $e){
            \Log::error("About us error: " . $e->getMessage());
            return back()-with('error', 'Something went wrong');
        }

    }


    public function show_about_us_edit_modal(Request $request){

        $aboutUs = AboutUs::where('id', $request->id)->first();

        if(!$aboutUs){
            return response()->json([
                'success' => false,
                'message' => 'No record exists'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $aboutUs
        ], 200);

    }


    public function show_about_us_delete_modal(Request $request){

       $aboutUs = AboutUs::where('id', $request->id)->first();

        if(!$aboutUs){
            return response()->json([
                'success' => false,
                'message' => 'No record exists'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $aboutUs->id,
                'title' => $aboutUs->title
            ]
        ], 200);

    }


    public function delete_about_us(Request $request){

        $aboutUs = AboutUs::where('id', $request->id)->first();

        if(!$aboutUs){
            return back()->with('error', 'No record exists');
        }

        if($aboutUs->delete()){
            return back()->with('success', 'Record deleted successfully');
        }

    }


    public function toggle_about_us_status(Request $request){

        $aboutUs = AboutUs::where('id', $request->id)->first();

        if(!$aboutUs){
            return response()->json([
                'success' => false,
                'message' => 'No record exists'
            ], 404);
        }


        $aboutUs->update(['status' => $request->status]);

        return response()->json(['success' => true]);

    }

}
