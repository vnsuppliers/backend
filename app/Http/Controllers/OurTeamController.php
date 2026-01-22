<?php

namespace App\Http\Controllers;

use App\Models\OurTeam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class OurTeamController extends Controller
{
    public function index (Request $request){

    if ($request->ajax()) {

            $data = OurTeam::orderBy('id', 'DESC');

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

                ->rawColumns(['profile' ,'status', 'action'])
                ->make(true);
        }

        return view('manage_our_team.index');
    }


    public function store_our_team(Request $request)
    {

        $aboutUs = OurTeam::where('id', $request->id)->first();

        $rules =  [
            'name'        => 'required|max:255',
            'designation' => 'required|max:255',
            'status'      => 'required|in:0,1',
        ];

        if (!$aboutUs) {
            $rules['profile'] = 'required|image|mimes:jpg,jpeg,png|max:2048';
        }

        $validate = Validator::make($request->all(), $rules);

        if ($validate->fails()) {
            \Log::error('Our team validation failed', [
                'errors' => $validate->errors()->all(),
                 'input' => $request->except('profile'),
            ]);
            return back()->with('error', 'Invalid input or please fill required fields');
        }

        // folders
        $imageDir = public_path('assets/images/aboutus_team');
        $archiveDir = public_path('assets/images/aboutus_team_archive');

        File::ensureDirectoryExists($imageDir, 0755, true);
        File::ensureDirectoryExists($archiveDir, 0755, true);

        // keep old image if exists.
        $fileName = $aboutUs?->profile;

        // if new image uploaded.
        if($request->hasFile('profile')){

            // move old image to archive.
            if($aboutUs && $aboutUs->profile){

                $oldPath = $imageDir . '/' . $aboutUs->profile;
                $archivePath = $archiveDir . '/' . $aboutUs->profile;


                if(File::exists($oldPath)){
                    File::move($oldPath, $archivePath);
                }

            }

            // Store new profile.

            $file = $request->file('profile');

            $fileName = time() . '_' . rand(100000000, 999999999) . '.' . $file->getClientOriginalExtension();
            $file->move($imageDir, $fileName);

        }


        $data = [
            'user_id'     => Auth::user()->id,
            'profile'     => $fileName,
            'name'        => $request->input('name'),
            'designation' => $request->input('designation'),
            'description' => $request->input('description'),
            'status'      => $request->input('status')
        ];

        try{
            if($aboutUs){
                $aboutUs->update($data);
                return back()->with('success', 'Record updated successfully');
            }

            OurTeam::create($data);
            return back()->with('success', 'New record created successfully');

        }catch(\Exception $e){
            \Log::error("Our team error: " . $e->getMessage());
            return back()-with('error', 'Something went wrong');
        }
    }

    public function show_our_team_edit_modal(Request $request){

        $ourTeam = OurTeam::where('id', $request->id)->first();

        if(!$ourTeam){
            return response()->json([
                'success' => false,
                'message' => 'No record exists'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $ourTeam
        ], 200);

    }


    public function remove_team_profile(Request $request)
    {
        $ourTeam = OurTeam::where('id',$request->id)->first();

        if (!$ourTeam || !$ourTeam->profile) {
            return response()->json([
                'success' => false,
                'message' => 'No image exists'
            ], 404);
        }

        $imagePath = public_path('assets/images/aboutus_team/' . $ourTeam->profile);
        $archiveDir = public_path('assets/images/aboutus_team_archive');

        // ensure archive directory exists
        if (!File::exists($archiveDir)) {
            File::makeDirectory($archiveDir, 0755, true);
        }

        // move image to archive
        if (File::exists($imagePath)) {
            File::move($imagePath, $archiveDir . '/' . $ourTeam->profile);
        }

        // remove image from DB
        $ourTeam->update([
            'profile' => null
        ]);

        return response()->json([
            'success' => true
        ]);
    }


    public function show_our_team_delete_modal(Request $request)
    {
        $ourTeam = OurTeam::where('id', $request->id)->first();

        if(!$ourTeam){
            return response()->json([
                'success' => false,
                'message' => 'No record exists'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $ourTeam->id,
                'name' => $ourTeam->name
            ]
        ], 200);
    }



    public function delete_about_us(Request $request){

        $ourTeam = OurTeam::where('id', $request->id)->first();

        if(!$ourTeam){
           return back()->with('error', 'No record found');
        }

        if($ourTeam->delete()){
            return back()->with('success', 'Record deleted successfully');
        }

    }



    public function toggle_our_team_status(Request $request){

        $ourTeam = OurTeam::where('id', $request->id)->first();

        if(!$ourTeam){
            return response()->json([
                'success' => false,
                'message' => 'No record exists'
            ], 404);
        }


        $ourTeam->update(['status' => $request->status]);

        return response()->json(['success' => true]);


    }


}

