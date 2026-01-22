<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Validator;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use App\Models\ProductImage;

class SellerManageProductController extends Controller
{
        public function get_categories()
    {
        $categories = Category::where('category_status', 1)->latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Fetching all categories',
            'data' => $categories
        ]);
    }

    public function get_approved_products()
    {
        $userId = Auth::id();

        $products = Product::with(['category', 'product_images'])
            ->where('seller_id', $userId)
            ->where('product_approve_status', 1)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Fetching all products for seller',
            'data' => $products,
        ]);
    }

    public function get_un_approved_products(){

        $userId = Auth::id();

        $products = Product::with(['category', 'product_images'])
            ->where('seller_id', $userId)
            ->where('product_approve_status', 0)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Fetching all products for seller',
            'data' => $products,
        ]);
    }



    public function update_create_products(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required',
            'name' => 'required|string|max:255|unique:products,name,' . $request->id,
            'brand' => 'nullable|string|max:255',
            'weight' => 'required|string|max:255',
            'height' => 'required|string|max:255',
            'breadth' => 'required|string|max:255',
            'length' => 'required|string|max:255',
            'original_price' => 'required|string|max:255',
            'selling_price' => 'required|string|max:255',
            'stock_quantity' => 'nullable|string|max:255',
            'stock_status' => 'nullable|string|in:in_stock,out_of_stock,unavailable',
            'product_status' => 'nullable|in:0,1',
            'thumbnail' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'images.*' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'description' => 'required|string',
            'specifications' => 'required|string',
            'small_description' => 'nullable',
            'video' => 'nullable|mimes:mp4,mov,avi,webm,mkv,gif|max:102400'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $userId = Auth::id();

            $product = $request->id
                ? Product::where('seller_id', $userId)->with('product_images')->find($request->id)
                : new Product();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            $product->category_id = $request->category_id;
            $product->seller_id = $userId;
            $product->name = $request->name;
            $product->brand = $request->brand;
            $product->weight = $request->weight;
            $product->height = $request->height;
            $product->breadth = $request->breadth;
            $product->length = $request->length;
            $product->original_price = $request->original_price;
            $product->selling_price = $request->selling_price;
            $product->stock_quantity = $request->stock_quantity;
            $product->stock_status = $request->stock_status ?? 'in_stock';
            $product->product_status = $request->product_status ?? 0;
            $product->small_description = $request->small_description;
            $product->description = $request->description;
            $product->specifications = $request->specifications;
            $product->slug = Str::slug($request->name);

            if (!$product->exists) {
                $product->sku = 'SKU-' . rand(11111111, 99999999);
            }

            $product->save();

            if ($request->hasFile('thumbnail')) {
                $thumbPath = public_path('assets/images/product_thumbnails/');
                if (!file_exists($thumbPath)) mkdir($thumbPath, 0777, true);

                if ($product->thumbnail && file_exists($thumbPath . $product->thumbnail)) {
                    unlink($thumbPath . $product->thumbnail);
                }

                $file = $request->file('thumbnail');
                $filename = time() . rand(111111, 999999) . '.' . $file->getClientOriginalExtension();
                $file->move($thumbPath, $filename);
                $product->thumbnail = $filename;
                $product->save();
            }

            if ($request->hasFile('images')) {
                $path = public_path('assets/images/product_images/');
                if (!file_exists($path)) mkdir($path, 0777, true);

                foreach ($request->file('images') as $img) {
                    $fileName = time() . rand(111111, 999999) . '.' . $img->getClientOriginalExtension();
                    $img->move($path, $fileName);

                    ProductImage::create([
                        'product_id' => $product->id,
                        'seller_id' => $userId,
                        'images' => $fileName
                    ]);
                }
            }

            if ($request->hasFile('video')) {
                $videoPath = public_path('assets/videos/product_videos/');
                if (!file_exists($videoPath)) mkdir($videoPath, 0777, true);

                if ($product->video && file_exists($videoPath . $product->video)) {
                    unlink($videoPath . $product->video);
                }

                $file = $request->file('video');
                $filename = time() . '-' . rand(111111111, 999999999) . '.' . $file->getClientOriginalExtension();
                $file->move($videoPath, $filename);

                $product->video = $filename;
                $product->save();
            }

            return response()->json([
                'success' => true,
                'message' => $request->id ? 'Product updated successfully!' : 'Product created successfully!',
                'data' => Product::with('category', 'product_images')->find($product->id)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function edit_product(Request $request)
    {
        $product = Product::with('product_images')
            ->where('seller_id', Auth::id())
            ->where('id', $request->id)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }

    public function delete_product(Request $request)
    {
        $product = Product::with('product_images')
            ->where('seller_id', Auth::id())
            ->find($request->id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        if ($product->thumbnail) {
            $thumbPath = public_path('assets/images/product_thumbnails/' . $product->thumbnail);
            if (File::exists($thumbPath)) File::delete($thumbPath);
        }

        foreach ($product->product_images as $img) {
            $imgPath = public_path('assets/images/product_images/' . $img->images);
            if (File::exists($imgPath)) File::delete($imgPath);
            $img->delete();
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully'
        ]);
    }

    public function remove_product_media(Request $request)
    {
        $request->validate([
            // 'id' => 'required|integer',
            'type' => 'required|in:thumbnail,image,video',
        ]);

        $userId = Auth::id();

        $product = Product::with('product_images')
            ->where('seller_id', $userId)
            ->where('id', $request->id)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $thumbPath = public_path('assets/images/product_thumbnails/');
        $imagePath = public_path('assets/images/product_images/');
        $videoPath = public_path('assets/videos/product_videos/');

        if ($request->type == 'thumbnail') {
            if ($product->thumbnail && file_exists($thumbPath . $product->thumbnail)) {
                unlink($thumbPath . $product->thumbnail);
            }
            $product->thumbnail = null;
            $product->save();
        }

        if ($request->type == 'image') {
            $image = ProductImage::where('product_id', $product->id)
                ->where('id', $request->image_id)
                ->first();

            if ($image && file_exists($imagePath . $image->images)) {
                unlink($imagePath . $image->images);
            }

            if ($image) $image->delete();
        }

        if ($request->type == 'video') {
            if ($product->video && file_exists($videoPath . $product->video)) {
                unlink($videoPath . $product->video);
            }
            $product->video = null;
            $product->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Media removed successfully'
        ]);
    }

    public function toggle_product_status(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $product = DB::table('products')
            ->where('seller_id', $user->id)
            ->where('id', $request->id)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'No product found'
            ], 404);
        }

        // toggle
        $newStatus = $product->product_status == 1 ? 0 : 1;

        DB::table('products')
            ->where('id', $product->id)
            ->update(['product_status' => $newStatus]);

        return response()->json([
            'success' => true,
            'new_status' => $newStatus
        ], 200);
    }
}
