<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\Facades\DataTables;

class BlogsController extends Controller
{
    public function index(Request $request){
         if ($request->ajax()) {

            $data = Blog::orderBy('id', 'DESC');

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

                    $url = asset('assets/images/blogs/' . $row->image);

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

                ->rawColumns([ 'image' ,'status', 'action'])
                ->make(true);
        }

        return view('manage_blogs.index');
    }


    public function store_blogs(Request $request){

        $blog = Blog::where('id', $request->id)->first();

        $rules =  [
            'title'        => 'required|max:255',
            'description' => 'required|max:255',
            'status'      => 'required|in:0,1',
        ];

        if (!$blog) {
            $rules['image'] = 'required|image|mimes:jpg,jpeg,png|max:2048';
        }

        $validate = Validator::make($request->all(), $rules);

        if($validate->fails()){
            \Log::error('Blog validation error: ', [
                'error' => $validate->errors()->all(),
                'input' => $request->except('image'),
            ]);
            return back()->with('error', 'Invalid input or please fill required fields');
        }

         // folders
        $imageDir = public_path('assets/images/blogs');
        $archiveDir = public_path('assets/images/blogs_archive');

        File::ensureDirectoryExists($imageDir, 0755, true);
        File::ensureDirectoryExists($archiveDir, 0755, true);

        // keep old image if exists.
        $fileName = $blog?->image;

        // if new image uploaded.
        if($request->hasFile('image')){

            // move old image to archive.
            if($blog && $blog->image){

                $oldPath = $imageDir . '/' . $blog->image;
                $archivePath = $archiveDir . '/' . $blog->image;


                if(File::exists($oldPath)){
                    File::move($oldPath, $archivePath);
                }

            }

            // Store new image.

            $file = $request->file('image');

            $fileName = time() . '_' . rand(100000000, 999999999) . '.' . $file->getClientOriginalExtension();
            $file->move($imageDir, $fileName);

        }

        $data = [
            'user_id'     => Auth::user()->id,
            'image'     => $fileName,
            'title'        => $request->input('title'),
            'description' => $request->input('description'),
            'status'      => $request->input('status')
        ];

        try{
            if($blog){
                $blog->update($data);
                return back()->with('success', 'Record updated successfully');
            }

            Blog::create($data);
            return back()->with('success', 'New record created successfully');

        }catch(\Exception $e){
            \Log::error("Blog error: " . $e->getMessage());
            return back()-with('error', 'Something went wrong');
        }

    }


    public function show_edit_blog_modal(Request $request){

        $ourTeam = Blog::where('id', $request->id)->first();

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

    public function remove_blog_image(Request $request)
    {
        $ourTeam = Blog::where('id',$request->id)->first();

        if (!$ourTeam || !$ourTeam->image) {
            return response()->json([
                'success' => false,
                'message' => 'No image exists'
            ], 404);
        }

        $imagePath = public_path('assets/images/blogs/' . $ourTeam->image);
        $archiveDir = public_path('assets/images/blogs_archive');

        // ensure archive directory exists
        if (!File::exists($archiveDir)) {
            File::makeDirectory($archiveDir, 0755, true);
        }

        // move image to archive
        if (File::exists($imagePath)) {
            File::move($imagePath, $archiveDir . '/' . $ourTeam->image);
        }

        // remove image from DB
        $ourTeam->update([
            'image' => null
        ]);

        return response()->json([
            'success' => true
        ]);
    }


    public function show_delete_blog_modal(Request $request)
    {
        $ourTeam = Blog::where('id', $request->id)->first();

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
                'title' => $ourTeam->title
            ]
        ], 200);
    }



    public function delete_blog(Request $request){

        $blog = Blog::where('id', $request->id)->first();

        if(!$blog){
           return back()->with('error', 'No record found');
        }

        if($blog->delete()){
            return back()->with('success', 'Record deleted successfully');
        }

    }



    public function toggle_blog_status(Request $request){

        $blog = Blog::where('id', $request->id)->first();

        if(!$blog){
            return response()->json([
                'success' => false,
                'message' => 'No record exists'
            ], 404);
        }


        $blog->update(['status' => $request->status]);

        return response()->json(['success' => true]);


    }

}
