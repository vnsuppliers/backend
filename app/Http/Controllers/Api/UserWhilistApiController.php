<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class UserWhilistApiController extends Controller
{

    public function get_whilist_items(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'error' => true,
                'message' => "Unauthorized, please login first"
            ], 401);
        }

        // Check if table exists
        if (!Schema::hasTable('whilists')) {
            return response()->json([
                'error' => true,
                'message' => "Wishlist table does not exist"
            ], 500);
        }

        $whilistItems = DB::table('whilists')
            ->leftJoin('products', 'whilists.item_id', '=', 'products.id')
            ->leftJoin('categories', 'whilists.category_id', '=', 'categories.id')
            ->select([
                'whilists.id',
                'products.thumbnail',
                'whilists.item_id',
                'whilists.price',
                'whilists.category_id',
                'whilists.quantity',
                'products.name as product_name',
                'categories.name as category_name',
            ])
            ->where('user_id', $user->id)
            ->get();

        if ($whilistItems->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => "No items exists",
                'items' => []
            ], 200);
        }

        return response()->json([
            'success' => true,
            'message' => 'Items fetched successfully',
            'items' => $whilistItems
        ], 200);
    }


    public function get_active_whilist_items(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'error' => true,
                'message' => "Unauthorized, please login first"
            ], 401);
        }

        $whilistItems = DB::table('whilists')
            ->leftJoin('products', 'whilists.item_id', '=', 'products.id')
            ->leftJoin('categories', 'whilists.category_id', '=', 'categories.id')
            ->select([
                'whilists.id',
                'products.thumbnail',
                'whilists.item_id',
                'whilists.price',
                'whilists.category_id',
                'whilists.quantity',
                'products.name as product_name',
                'categories.name as category_name',
            ])
            ->where('user_id', $user->id)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Items fetched successfully',
            'items' => $whilistItems
        ], 200);
    }





        public function addToWishlist(Request $request){

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'error' => true,
                'message' => "Un-Authorized, please login first",
            ], 401);
        }

        $product = DB::table('products as p')
            ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
            ->where('p.id', $request->item_id)
            ->first();

        if (!$product) {
            return response()->json([
                'error' => true,
                'message' => "Product does not exist",
            ], 404);
        }

        $cartProduct = DB::table('whilists')
            ->where('item_id', $product->id)
            ->where('category_id', $product->category_id)
            ->where('user_id', $user->id)
            ->first();


        if ($cartProduct) {
            // Product already exists, do NOT increment quantity
            return response()->json([
                'error' => true,
                'message' => "Product already added to whilist",
            ], 409);
        }

        $data = [
            'user_id' => $user->id,
            'item_id' => $request->input('item_id'),
            'quantity' => $request->input('quantity', 1),
            'category_id' => $request->input('category_id'),
            'price' => $request->input('price'),
        ];

        DB::table('whilists')->insert($data);

        return response()->json([
            'success' => true,
            'message' => "Product added to whilist successfully",
        ], 200);
    }

    public function addFromSingleProductToWishlist(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'error' => true,
                'message' => 'Unauthorized, please login first'
            ], 401);
        }

        $productId = $request->input('item_id');

        // Fetch the product
        $product = DB::table('products')->where('id', $productId)->first();

        if (!$product) {
            return response()->json([
                'error' => true,
                'message' => "Product not found"
            ], 404);
        }

        // Check if product is already in wishlist
        $wishlistItem = DB::table('whilists')
                            ->where('user_id', $user->id)
                            ->where('item_id', $productId)
                            ->first();

        if ($wishlistItem) {
            return response()->json([
                'error' => true,
                'message' => 'Product already added to wishlist'
            ], 409);
        }

        // Insert into wishlist
        DB::table('whilists')->insert([
            'user_id' => $user->id,
            'item_id' => $productId,
            'quantity' => $request->input('quantity', 1),
            'category_id' => $request->input('category_id'),
            'price' => $request->input('price'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product added to wishlist successfully'
        ], 200);
    }



    public function add_item_from_whilist_to_cart(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'error' => true,
                'message' => "Unauthorized, please login first",
            ], 401);
        }

        $itemId = $request->item_id;

        // Get wishlist item by item_id for the user
        $wishlistItem = DB::table('whilists')
            ->where('item_id', $itemId)
            ->where('user_id', $user->id)
            ->first();

        if (!$wishlistItem) {
            return response()->json([
                'error' => true,
                'message' => "Product does not exist in wishlist",
            ], 404);
        }

        // Check if already in cart
        $cartItem = DB::table('carts')
            ->where('item_id', $wishlistItem->item_id)
            ->where('category_id', $wishlistItem->category_id)
            ->where('user_id', $user->id)
            ->first();

        if ($cartItem) {
            return response()->json([
                'error' => true,
                'message' => "Product already added to cart",
            ], 409);
        }

        // Insert into cart
        DB::table('carts')->insert([
            'user_id' => $user->id,
            'item_id' => $wishlistItem->item_id,
            'quantity' => $wishlistItem->quantity,
            'category_id' => $wishlistItem->category_id,
            'status' => "pending",
            'price' => $wishlistItem->price,
        ]);

        // Remove from wishlist by id
        DB::table('whilists')
            ->where('id', $wishlistItem->id)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => "Product added to cart successfully",
        ], 200);
    }





    public function addRemoveItemWishlist(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'error' => true,
                'message' => "Unauthorized, please login first",
            ], 401);
        }

        $itemId = $request->input('item_id');
        $categoryId = $request->input('category_id');
        $price = $request->input('price');

        // Check if item exisits
        $wishlistItem = DB::table('whilists')
            ->where('item_id', $itemId)
            ->where('user_id', $user->id)
            ->first();

        // REMOVE (if already in wishlist)
        if ($wishlistItem) {
            DB::table('whilists')
                ->where('item_id', $itemId)
                ->where('user_id', $user->id)
                ->delete();

            return response()->json([
                'error' => false,
                'action' => 'removed',
                'message' => "Item removed from wishlist"
            ], 200);
        }

        // ADD (if not in wishlist)
        DB::table('whilists')->insert([
            'user_id' => $user->id,
            'item_id' => $itemId,
            'category_id' => $categoryId,
            'price' => $price,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'error' => false,
            'action' => 'added',
            'message' => "Item added to wishlist"
        ], 200);

    }



    public function remove_whislist_item(Request $request){

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'error' => true,
                'message' => "Unauthorized, please login first"
            ], 401);
        }

        // Receive item_id from frontend
        $itemId = $request->input('item_id');

        if (!$itemId) {
            return response()->json([
                'error' => true,
                'message' => "item_id is required"
            ], 400);
        }

        // Check if item exists in user's cart
        $cartItem = DB::table('whilists')
            ->where('item_id', $itemId)
            ->where('user_id', $user->id)
            ->first();

        if (!$cartItem) {
            return response()->json([
                'error' => true,
                'message' => 'Whilist item not found'
            ], 404);
        }

        // Delete exactly that row
        DB::table('whilists')
            ->where('item_id', $itemId)
            ->where('user_id', $user->id)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from whilist successfully'
        ]);
    }




}
