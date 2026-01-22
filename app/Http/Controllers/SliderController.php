<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\File;

class SliderController extends Controller
{
    public function index(Request $request){
          if ($request->ajax()) {

            $data = Slider::orderBy('id', 'DESC');

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('status', function ($row) {
                    return $row->status == 1
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })

                ->addColumn('image', function ($row) {
                    if (!$row->image) {
                        return '-';
                    }

                    $url = asset('assets/images/slider_images/' . $row->image);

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

                ->rawColumns(['image', 'status', 'action'])
                ->make(true);
        }

        return view('manage_sliders.index');
    }


    public function store_slider(Request $request)
    {
        // find slider if editing
        $slider = Slider::where('id', $request->id)->first();

        // validation rules
        $rules = [
            'title' => 'required|max:255',
            'subtitle' => 'required|max:255',
            'description' => 'required|string',
            'status' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        // image required only when creating
        if (!$slider) {
            $rules['image'] = 'required|image|mimes:jpg,jpeg,png|max:2048';
        }

        $validate = Validator::make($request->all(), $rules);

        if ($validate->fails()) {
            \Log::error('Slider validation failed', [
                'errors' => $validate->errors()->all(),
                'input' => $request->except('image'),
            ]);

            return back()->with('error', 'Invalid input or please fill required fields');
        }

        // folders
        $imageDir = public_path('assets/images/slider_images');
        $archiveDir = public_path('assets/images/slider_archieve');

        File::ensureDirectoryExists($imageDir, 0755, true);
        File::ensureDirectoryExists($archiveDir, 0755, true);

        // default: keep old image
        $fileName = $slider?->image;

        // if new image uploaded
        if ($request->hasFile('image')) {

            // move old image to archive
            if ($slider && $slider->image) {
                $oldPath = $imageDir . '/' . $slider->image;
                $archivePath = $archiveDir . '/' . $slider->image;

                if (File::exists($oldPath)) {
                    File::move($oldPath, $archivePath);
                }
            }

            // store new image
            $file = $request->file('image');
            $fileName = time() . '_' . rand(100000, 999999) . '.' . $file->getClientOriginalExtension();
            $file->move($imageDir, $fileName);
        }

        // data
        $data = [
            'user_id' => Auth::id(),
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'description' => $request->description,
            'status' => $request->status,
            'image' => $fileName,
        ];

        try {
            if ($slider) {
                $slider->update($data);
                return back()->with('success', 'Slider updated successfully');
            }

            Slider::create($data);
            return back()->with('success', 'Slider created successfully');

        } catch (\Exception $e) {
            \Log::error('Slider error', ['message' => $e->getMessage()]);
            return back()->with('error', 'Something went wrong');
        }
    }


    public function show_edit_slider_data_modal(Request $request){

        $slider = Slider::where('id',$request->id)->first();

        if(!$slider){
            return response()->json([
                'success' => true,
                'Message' => "No slider exists"
            ], 404);
        }

        return response()->json([
            'success' => true,
            // 'Message' => "fet"
            'data' => $slider
        ], 200);

    }


    public function remove_slider_image(Request $request)
    {
        $slider = Slider::where('id',$request->id)->first();

        if (!$slider || !$slider->image) {
            return response()->json([
                'success' => false,
                'message' => 'No image exists'
            ], 404);
        }

        $imagePath = public_path('assets/images/slider_images/' . $slider->image);
        $archiveDir = public_path('assets/images/slider_archieve');

        // ensure archive directory exists
        if (!File::exists($archiveDir)) {
            File::makeDirectory($archiveDir, 0755, true);
        }

        // move image to archive
        if (File::exists($imagePath)) {
            File::move($imagePath, $archiveDir . '/' . $slider->image);
        }

        // remove image from DB
        $slider->update([
            'image' => null
        ]);

        return response()->json([
            'success' => true
        ]);
    }


    public function show_delete_slider_data_modal(Request $request){

        $slider = Slider::where('id',$request->id)->first();

        if (!$slider || !$slider->image) {
            return response()->json([
                'success' => false,
                'message' => 'No image exists'
            ], 404);
        }

        try{
            $slider->delete();

            return response()->json([
                'success' => true,
                'data' =>  [
                    'id' => $slider->id,
                    'title' => $slider->title
                ]
            ], 200);

        }catch(\Exception $e){
            \Log::error('Slider delete show modal error: ' .$e->getMessage());
            return response()->json([
                'success' => true,
                'Message' => 'Something went wrong'
            ], 500);
        }
    }

    public function delete_slider(Request $request){

        $slider = Slider::where('id', $request->id)->first();

        if(!$slider){
            return back()->with('error', 'No slider exists');
        }

        $slider->delete();

        return back()->with('success', 'Slider deleted successfully');
    }


    public function toggle_slider_status(Request $request){

        $slider = Slider::where('id', $request->id)->first();

        if(!$slider){
            return response()->json([
                'success' => false,
                'message' => 'No slider exists'
            ], 404);
        }


        $slider->update(['status' => $request->status]);

        return response()->json(['success' => true]);

    }



}
