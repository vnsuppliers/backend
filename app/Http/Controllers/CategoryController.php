<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;


class CategoryController extends Controller
{

    public function category_list(Request $request)
    {
        if ($request->ajax()) {
            $data = Category::latest();

            return DataTables::of($data)
                ->addIndexColumn()
               ->addColumn('thumbnail', function($row){
                    $default = asset('assets/images/no-cate-img.png');
                    $url = $row->category_thumbnail
                        ? asset('assets/images/category_thumbnail/' . $row->category_thumbnail)
                        : $default;

                    return '<img src="'.$url.'" style="width:50px; height:50px; border-radius:5px; border:1px solid rgba(0,0,0,0.6)">';
                })
                ->addColumn('status', function($row){
                    return $row->category_status == 1
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function($row){
                    $toggleText = $row->category_status == 1 ? 'Make Inactive' : 'Make Active';
                    return '
                    <div class="d-flex gap-2">
                        <!-- View Button -->
                        <button
                                class="btn btn-sm btn-info btn-sm open-view" data-id="'.$row->id.'">
                            <i class="fas fa-eye"></i>
                        </button>

                        <!-- Edit Button -->
                        <button
                                class="open-edit btn btn-sm btn-warning" data-id="'.$row->id.'">
                                <i class="fas fa-edit"></i>
                        </button>

                        <!-- Delete Button -->
                        <button
                                class="open-delete btn btn-danger" data-category-name="'.$row->name.'" data-id="'.$row->id.'">
                            <i class="fas fa-trash-alt"></i>
                        </button>

                        <!-- Status Toggle -->
                        <button type="submit" class="btn btn-light btn-sm fw-bold"
                                id="categories_toggleStatus" data-id="'.$row->id.'">
                            '.$toggleText.'
                        </button>
                    </div>

                    ';
                })
                ->rawColumns(['thumbnail','status','action'])
                ->make(true);
        }

        return view('categories.index');
    }


    /**
     * Store or update a category.
     *
     * This method handles both creation of new categories and updating existing ones.
     * It validates the input, manages the thumbnail upload, and stores the data in the database.
     *
     * @param  Request  $request
     * @param  int|null  $id
     * @return \Illuminate\Http\RedirectResponse
     */

    public function saveCategory(Request $request, $id = null)
    {
        // Retrieve existing category for update, or create new instance
        $category = Category::where('id', $request->id)->first();
        // dd($request->all());


        // Validate request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . ($category->id ?? ''),
            'category_status' => 'required|integer',
            'category_thumbnail' => $category ? 'nullable|image|mimes:jpg,jpeg,png|max:2048' : 'required|image|mimes:jpg,jpeg,png|max:2048',
            'meta_description' => 'required|string',
            'description' => 'required|string',
            'height' => 'required|string',
            'breadth' => 'required|string',
            'weight' => 'required|string',
        ]);

        if($validator->fails()){
            return back()->with('error', 'Please fill required fields');
        }

        // Assign values directly
        if ($category) {
            $category->seller_id = Auth::user()->id;
            $category->name = $request->input('name');
            $category->slug = $request->input('slug');
            $category->category_status = $request->input('category_status');
            $category->meta_description = $request->input('meta_description');
            $category->description = $request->input('description');
            $category->height = $request->input('height');
            $category->breadth = $request->input('breadth');
            $category->weight = $request->input('weight');
        } else {
            $category = new Category([
                'seller_id' => Auth::user()->id,
                'name' => $request->input('name'),
                'slug' => $request->input('slug'),
                'category_status' => $request->input('category_status'),
                'meta_description' => $request->input('meta_description'),
                'description' => $request->input('description'),
                'height' => $request->input('height'),
                'breadth' => $request->input('breadth'),
                'weight' => $request->input('weight'),
            ]);
        }

        // Handle thumbnail upload if provided
        if ($request->hasFile('category_thumbnail')) {
            $file = $request->file('category_thumbnail');
            $destinationPath = public_path('assets/images/category_thumbnail');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $fileName = time() . '-' . rand(1000000000, 9999999999) . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $fileName);

            $category->category_thumbnail = $fileName;
        }

        // Save the category
        $category->save();

        return redirect()->back()->with('success', $category->id ? "Category updated successfully." : "Category created successfully.");
    }


    public function show_edit_category_modal(Request $request){

        $category = Category::where('id', $request->id)->first();
        // dd($category);

        return response()->json([
            'success' => true,
            'name' => $category->name,
            'slug' => $category->slug,
            'category_status' => $category->category_status,
            'description' => strip_tags($category->description),
            'meta_description' => $category->meta_description,
            'category_thumbnail' => $category->category_thumbnail,
            'weight' => $category->weight,
            'height' => $category->height,
            'breadth' => $category->breadth,
        ]);

    }


    // view the category.
    public function view_category(Request $request){

        $category = Category::where('id', $request->id)->first();
        if($category){
           return response()->json([
            'success' => true,
            'name' => $category->name,
            'slug' => $category->slug,
            'category_status' => $category->category_status,
            'description' => strip_tags($category->description),
            'meta_description' => $category->meta_description,
            'category_thumbnail' => $category->category_thumbnail,
            'weight' => $category->weight,
            'height' => $category->height,
            'breadth' => $category->breadth,
           ], 200);
        }else{
            return response()->json([
                'success' => false
            ], 404);
        }
    }


    // remove category image.
    public function remove_catgory_image(Request $request)
    {
        $category = Category::where('id', $request->id)->first();

        if ($category && $category->category_thumbnail) {
            $imagePath = public_path('assets/images/category_thumbnail/' . $category->category_thumbnail);

            // Check if file exists before unlinking
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }

            // Remove image name from DB
            $category->category_thumbnail = null;
            $category->save();

            return response()->json(['success' => true, 'message' => 'Image removed successfully.']);
        }

        return response()->json(['success' => false, 'message' => 'Image not found.'], 404);
    }


    // Delete category.
    public function delete_category(Request $request){
        $category = Category::where('id', $request->id)->first();
        // dd($category);
        if($category){
            $category->delete();
            return back()->with('success', 'category deleted successfully');
        }else{
            return back()->with('error', 'Category not exists');
        }
    }

    public function change_category_status(Request $request)
    {
        $category = Category::where('id' ,$request->id)->first();

        if($category){
            // Toggle status correctly
            $category->category_status = $category->category_status == 1 ? 0 : 1;
            $category->save();

            return response()->json([
                'success' => true,
                'new_status' => $category->category_status
            ], 200);
        }

        return response()->json(['success' => false], 500);
    }



}
