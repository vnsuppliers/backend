<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;

class UserHomePageApiController extends Controller
{

    public function index()
    {
        $data = Cache::remember('home_page', 600, function () {
            return [
                'categories' => DB::table('categories')
                    ->where('category_status', 1)
                    ->select('name', 'slug', 'category_thumbnail')
                    ->orderBy('created_at', 'desc')
                    ->get(),

                'sliders' => DB::table('sliders')
                    ->where('status', 1)
                    ->select('title','subtitle', 'image', 'description')
                    ->orderBy('created_at', 'desc')
                    ->limit(3)
                    ->get(),

                'products' => DB::table('products as p')
                    ->join('categories as c', 'p.category_id', '=', 'c.id')
                    ->where('p.product_status', 1)
                    ->where('p.product_approve_status', 1)
                    ->select(
                        'p.id',
                        'p.name',
                        'p.thumbnail',
                        'p.selling_price',
                        'c.name as category_name',
                        'c.id as category_id',
                        'c.slug as category_slug'
                    )
                    ->orderBy('p.created_at', 'desc')
                    ->limit(8)
                    ->get(),

                'services' => DB::table('our_services')
                    ->where('status', 1)
                    ->orderBy('created_at', 'desc')
                    ->select('name', 'icon', 'description')
                    ->get(),
            ];
        });

        return response()->json($data);
    }


    public function get_categories(Request $request)
    {
        $categories = DB::table('categories as c')
            ->join('products as p', 'c.id', '=', 'p.category_id')
            ->select(
                'c.id',
                'c.name',
                'c.slug',
                'c.category_thumbnail',
            )
            ->where('c.category_status', 1)
            ->where('p.product_approve_status', 1)
            ->where('p.product_status', 1)
            ->groupBy('c.id', 'c.name', 'c.slug', 'c.category_thumbnail')
            ->orderBy('c.id', 'DESC')
            ->get();

        if ($categories->isEmpty()) {
            return response()->json([
                'error' => true,
                'message' => "No category available"
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => "Fetched categories successfully",
            'data' => $categories
        ], 200);
    }



    // get categort slug based products.
    public function getProductsByCategory($slug)
    {
        $category = DB::table('categories')->where('slug', $slug)->first();

        if (!$category) {
            return response()->json([
                'status' => false,
                'message' => 'Category not found'
            ], 404);
        }

        $products = DB::table('products as p')
            ->join('categories as c', 'p.category_id', '=', 'c.id')
            ->select(
                'p.id',
                'p.name',
                'p.thumbnail',
                'p.original_price',
                'p.selling_price',
                'c.name as category_name',
                'c.id as category_id',
            )
            ->where('p.category_id', $category->id)
            ->where('p.product_status', 1)
            ->where('p.product_approve_status', 1)
            ->orderBy('p.id', 'DESC')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $products
        ]);
    }





    public function get_products() {
        $products = DB::table('products as p')
            ->join('categories as c', 'p.category_id', '=', 'c.id')
            ->where('p.product_status', 1)
            ->where('p.product_approve_status', 1)
            ->select(
                'p.id',
                'p.name',
                'p.thumbnail',
                'p.selling_price',
                DB::raw('c.name as category_name'),
                DB::raw('c.id as category_id'),
                DB::raw('c.slug as category_slug')
            )
            ->orderBy('p.id', 'DESC')
            ->get();

        if ($products->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No products found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $products
        ], 200);
    }



    public function getSingleProduct($id)
    {
        $product = DB::table('products')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->where('products.id', $id)
            ->select(
                'products.id',
                'products.name',
                'products.thumbnail',
                'products.description',
                'products.small_description',
                'products.breadth',
                'products.height',
                'products.length',
                'products.original_price',
                'products.selling_price',
                'products.stock_quantity',
                'products.specifications',
                'products.video',
                'categories.id as category_id',
                'categories.name as category_name',
                'categories.id as category_id'
            )
            ->first();

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        // product images
        $product->images = DB::table('product_images')
            ->where('product_id', $id)
            ->where('status', 1)
            ->pluck('images');

        return response()->json([
            'data' => $product
        ]);
    }



    public function get_services(){

        $services = DB::table('our_services')
                    ->where('status',  1)
                    ->orderBy('id', 'DESC')
                    ->get();

        if(!$services){
            return response()->json([
                'error' => true,
                'message' => "no services found"
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'name' => $services->name,
                'icon' => $services->icon,
                'description' => $services->description,
                'status' => $services->status
            ]
        ], 200);

    }


}
