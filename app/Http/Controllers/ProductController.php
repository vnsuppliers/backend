<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{


    public function products_list(Request $request)
    {
        $categories = Category::latest()->get();

        if ($request->ajax()) {
            $products = Product::with('category')->latest()->get();

            return datatables()->of($products)
                ->addIndexColumn()
                ->addColumn('thumbnail', function($row) {
                    $url = $row->thumbnail
                        ? asset('assets/images/product_thumbnails/' . $row->thumbnail)
                        : asset('assets/images/no-cate-img.png');
                    return '<img src="'.$url.'" style="width:50px;height:50px;object-fit:cover;border-radius:5px;">';
                })
                ->addColumn('product_status', function($row){
                    return $row->product_status == 1
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function($row){
                    $toggleText = $row->product_status == 1 ? 'Make Inactive' : 'Make Active';
                    return '
                    <div class="d-flex gap-2">
                        <button
                                class="btn btn-info btn-sm open-view" data-id="'.$row->id.'">
                             <i class="fas fa-eye"></i>
                        </button>
                        <button
                                class="open-edit btn btn-warning" data-id="'.$row->id.'">
                              <i class="fas fa-edit"></i>
                        </button>
                        <button
                                class="open-delete btn btn-danger" data-product-name="'.$row->name.'" data-id="'.$row->id.'">
                             <i class="fas fa-trash-alt"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-sm fw-bold products_toggleStatus" data-id="'.$row->id.'">
                            '.$toggleText.'
                        </button>
                    </div>';
                })
                ->rawColumns(['thumbnail','action','product_status']) // <-- only change here
                ->make(true);
        }

        return view('products.index', compact('categories'));
    }



    // store and upadte products.
    public function store_product(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id'    => 'required',
            'name'           => 'required|string|max:255|unique:products,name,' . $request->id,
            'brand'          => 'nullable|string|max:255',
            'weight'         => 'required|string|max:255',
            'height'         => 'required|string|max:255',
            'breadth'        => 'required|string|max:255',
            'length'         => 'required|string|max:255',
            'original_price' => 'required|string|max:255',
            'selling_price'  => 'required|string|max:255',
            'stock_quantity' => 'nullable|string|max:255',
            'stock_status'   => 'nullable|string|in:in_stock,out_of_stock,unavailable',
            'product_status' => 'nullable|in:0,1',
            'thumbnail'      => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'images.*'       => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'description'    => 'required|string',
            'specifications' => 'required|string',
            'small_description' => 'nullable|string',
            'video'          => 'nullable|mimes:mp4,mov,avi,webm,mkv,gif|max:102400'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $userId = Auth::id();

            $product = $request->id
                ? Product::with('product_images')->where('seller_id', $userId)->find($request->id)
                : new Product();

            if (!$product) {
                return back()->with('error', 'Product not found.');
            }

            // ==============================
            // General Product Fields
            // ==============================
            $product->category_id       = $request->category_id;
            $product->seller_id         = $userId;
            $product->name              = $request->name;
            $product->brand             = $request->brand;
            $product->weight            = $request->weight;
            $product->height            = $request->height;
            $product->breadth           = $request->breadth;
            $product->length            = $request->length;
            $product->original_price    = $request->original_price;
            $product->selling_price     = $request->selling_price;
            $product->stock_quantity    = $request->stock_quantity;
            $product->stock_status      = $request->stock_status ?? 'in_stock';
            $product->product_status    = $request->product_status ?? 0;
            $product->small_description = $request->small_description;
            $product->description       = $request->description;
            $product->specifications    = $request->specifications;
            $product->slug              = Str::slug($request->name);

            if (!$product->exists) {
                $product->sku = 'SKU-' . rand(11111111, 99999999);
            }

            $product->save();

            /* ==============================
                THUMBNAIL HANDLING
            =============================== */
            if ($request->hasFile('thumbnail')) {
                $thumbnailPath = public_path('assets/images/product_thumbnails');
                $archivePath = public_path('assets/images/archived_product_thumbnails');

                if (!file_exists($thumbnailPath)) mkdir($thumbnailPath, 0777, true);
                if (!file_exists($archivePath)) mkdir($archivePath, 0777, true);

                if ($product->thumbnail && file_exists($thumbnailPath . '/' . $product->thumbnail)) {
                    rename(
                        $thumbnailPath . '/' . $product->thumbnail,
                        $archivePath . '/' . $product->thumbnail
                    );
                }

                $file = $request->file('thumbnail');
                $filename = time() . '-' . rand(111111111, 999999999) . '.' . $file->getClientOriginalExtension();
                $file->move($thumbnailPath, $filename);

                $product->thumbnail = $filename;
                $product->save();
            }

            /* ==============================
                MULTIPLE IMAGES HANDLING
            =============================== */
            if ($request->hasFile('images')) {
                $imagesPath = public_path('assets/images/product_images');
                if (!file_exists($imagesPath)) mkdir($imagesPath, 0777, true);

                foreach ($request->file('images') as $img) {
                    $filename = time() . '-' . rand(111111111, 999999999) . '.' . $img->getClientOriginalExtension();
                    $img->move($imagesPath, $filename);

                    $product->product_images()->create([
                        'images' => $filename,
                        'seller_id' => $userId,
                    ]);
                }
            }

            /* ==============================
                VIDEO HANDLING
            =============================== */
            if ($request->hasFile('video')) {
                $videoPath = public_path('assets/videos/product_videos');
                if (!file_exists($videoPath)) mkdir($videoPath, 0777, true);

                if ($product->video && file_exists($videoPath . '/' . $product->video)) {
                    unlink($videoPath . '/' . $product->video);
                }

                $file = $request->file('video');
                $filename = time() . '-' . rand(111111111, 999999999) . '.' . $file->getClientOriginalExtension();
                $file->move($videoPath, $filename);

                $product->video = $filename;
                $product->save();
            }

            return back()->with('success', $request->id
                ? 'Product updated successfully!'
                : 'Product created successfully!'
            );

        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }





    public function view_product_modal(Request $request){
        $product = Product::with('product_images')->where('id', $request->id)->first();

        if(!$product){
            return response()->json([
                'success' => false,
                'message' => 'No Product found',
            ], 404);
        }

        // Ensure only filenames are sent, not full URLs
        $thumbnail = $product->thumbnail ? basename($product->thumbnail) : null;

        $images = $product->product_images->pluck('images')
                    ->filter()
                    ->map(fn($img) => basename($img))
                    ->values();


        return response()->json([
                'data' => [
                'id' => $product->id,
                'category_id' => $product->category_id,
                'seller_id' => $product->seller_id,
                'name' => $product->name,
                'slug' => $product->slug,
                'brand' => $product->brand,
                'sku' => $product->sku,
                'weight' => $product->weight,
                'height' => $product->height,
                'breadth' => $product->breadth,
                'length' => $product->length,
                'original_price' => $product->original_price,
                'selling_price' => $product->selling_price,
                'stock_quantity' => $product->stock_quantity,
                'stock_status' => $product->stock_status,
                'product_status' => $product->product_status,
                'small_description' => strip_tags($product->small_description),
                'description'       => strip_tags($product->description),
                'specifications'    => strip_tags($product->specifications),
                'thumbnail' => $thumbnail,
                'product_images' => $images,
            ]
        ]);


    }


    public function show_product_edit_modal(Request $request)
    {
        $product = Product::with('product_images')->where('id',$request->id)->first();

        if (!$product) {
            return response()->json(['success' => false]);
        }

        // Ensure only filenames are sent, not full URLs
        $thumbnail = $product->thumbnail ? basename($product->thumbnail) : null;

        $images = $product->product_images->pluck('images')
                    ->filter()
                    ->map(fn($img) => basename($img))
                    ->values();

        $video = $product->video ? basename($product->video) : null;

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $product->id,
                'category_id' => $product->category_id,
                'seller_id' => $product->seller_id,
                'name' => $product->name,
                'slug' => $product->slug,
                'brand' => $product->brand,
                'sku' => $product->sku,
                'weight' => $product->weight,
                'height' => $product->height,
                'breadth' => $product->breadth,
                'length' => $product->length,
                'original_price' => $product->original_price,
                'selling_price' => $product->selling_price,
                'stock_quantity' => $product->stock_quantity,
                'stock_status' => $product->stock_status,
                'product_status' => $product->product_status,
                'small_description' => strip_tags($product->small_description),
                'description'       => strip_tags($product->description),
                'specifications'    => strip_tags($product->specifications),
                'thumbnail' => $thumbnail,
                'product_images' => $images,
                'video' => $video,
            ]
        ]);
    }


    public function remove_product_thumbnail(Request $request)
    {
        $product = Product::where('id', $request->id)->first();
        if (!$product) return;

        $thumbPath = public_path('assets/images/product_thumbnails/');
        $thumbArchive = public_path('assets/images/archived_product_thumbnails/');

        if (!file_exists($thumbArchive)) mkdir($thumbArchive, 0777, true);

        if ($product->thumbnail && file_exists($thumbPath . $product->thumbnail)) {
            rename(
                $thumbPath . $product->thumbnail,
                $thumbArchive . $product->thumbnail
            );
        }

        $product->thumbnail = null;
        $product->save();
    }



    public function remove_product_image(Request $request)
    {
        $imageName = $request->image;

        $productImage = ProductImage::where('product_id', $request->id)
            ->where('images', $imageName)
            ->first();

        if (!$productImage) return;

        $imagePath = public_path('assets/images/product_images/');
        $imageArchive = public_path('assets/images/archived_product_images/');

        if (!file_exists($imageArchive)) mkdir($imageArchive, 0777, true);

        if ($productImage->images && file_exists($imagePath . $productImage->images)) {
            rename(
                $imagePath . $productImage->images,
                $imageArchive . $productImage->images
            );
        }

        $productImage->delete();
    }



    public function remove_product_video(Request $request)
    {
        $product = Product::find($request->id);
        if (!$product || !$product->video) return;

        $videoPath = public_path('assets/videos/product_videos/');
        $videoArchive = public_path('assets/videos/archived_product_videos/');

        if (!file_exists($videoArchive)) mkdir($videoArchive, 0777, true);

        if ($product->video && file_exists($videoPath . $product->video)) {
            rename(
                $videoPath . $product->video,
                $videoArchive . $product->video
            );
        }

        $product->video = null;
        $product->save();
    }





    // delete complete product record.
    public function delete_product(Request $request){
        $id = $request->id;

        $product = Product::with('product_images')->find($id);

        if(!$product){
            return back()->with('error', 'No record found');
        }

        // Delete associated product images first
        if($product->product_images){
            foreach($product->product_images as $img){
                $imagePath = public_path('assets/images/product_images/' . $img->images);
                if(file_exists($imagePath)){
                    unlink($imagePath);
                }
                $img->delete();
            }
        }

        // Delete thumbnail
        if($product->thumbnail){
            $thumbPath = public_path('assets/images/product_thumbnails/' . $product->thumbnail);
            if(file_exists($thumbPath)){
                unlink($thumbPath);
            }
        }

        $product->delete();

        return back()->with('success', 'Product deleted successfully');
    }




    public function change_product_status(Request $request){
        $product = Product::findOrFail($request->id);
        // dd($product);

        if($product){
            // Toggle status correctly
            $product->product_status = $product->product_status == 1 ? 0 : 1;
            $product->save();

            return response()->json([
                'success' => true,
                'new_status' => $product->product_status
            ], 200);
        }

        return response()->json(['success' => false], 500);
    }






}
