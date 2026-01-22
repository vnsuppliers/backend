<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use function Psy\debug;

class UserCartApiController extends Controller
{


    public function add_to_cart(Request $request)
    {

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

        $cartProduct = DB::table('carts')
            ->where('item_id', $product->id)
            ->where('category_id', $product->category_id)
            ->where('user_id', $user->id)
            ->first();


        if ($cartProduct) {
            // Product already exists, do NOT increment quantity
            return response()->json([
                'error' => true,
                'message' => "Product already added to cart",
            ], 409);
        }

        $data = [
            'user_id' => $user->id,
            'item_id' => $request->input('item_id'),
            'quantity' => $request->input('quantity', 1),
            'category_id' => $request->input('category_id'),
            'status' => "pending",
            'price' => $request->input('price'),
        ];

        DB::table('carts')->insert($data);

        return response()->json([
            'success' => true,
            'message' => "Product added to cart successfully",
        ], 200);



    }


    public function get_cart_items(Request $request){

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'error' => true,
                'message' => "Un-Authorized, please login first",
            ], 401);
        }

        $cartItems = DB::table('carts')
                        ->leftJoin('users as u', 'u.id', '=', 'carts.user_id')
                        ->leftJoin('products', 'carts.item_id', '=', 'products.id')
                        ->leftJoin('categories', 'carts.category_id', '=', 'categories.id')
                        ->select([
                            'carts.id',
                            'products.thumbnail',
                            'u.email',
                            'carts.item_id',
                            'carts.price',
                            'carts.category_id',
                            'u.mobile_number',
                            'carts.quantity',
                            'products.name as product_name',
                            'categories.name as category_name',
                        ])
                        ->where('user_id', $user->id)
                        ->get();
        if(!$cartItems){
            return response()->json([
                'error' => true,
                'message' => "No items exists",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Items fecthed successfully',
            'items' => $cartItems
        ], 200);

    }



    public function addFromSingleProductToCart(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'error' => true,
                'message' => 'Unauthorized, please login first'
            ], 401);
        }

        $productId = $request->input('item_id');

        $product = DB::table('products')->where('id', $productId)->first();

        if (!$product) {
            return response()->json([
                'error' => true,
                'message' => 'Product not found'
            ], 404);
        }

        // Check if the product is already in this user's cart
        $cartItem = DB::table('carts')
            ->where('user_id', $user->id)
            ->where('item_id', $productId)
            ->first();

        if ($cartItem) {
            return response()->json([
                'error' => true,
                'message' => 'Product already added to cart'
            ], 409);
        }

        $data = [
            'user_id' => $user->id,
            'item_id' => $productId,
            'quantity' => $request->input('quantity', 1),
            'category_id' => $request->input('category_id'),
            'status' => 'pending',
            'price' => $request->input('price'),
        ];

        DB::table('carts')->insert($data);

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully',
        ], 200);
    }




    public function add_to_whilist_from_cart(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'error' => true,
                'message' => "Unauthorized, please login first"
            ], 401);
        }

        $itemId = $request->item_id;

        // Find the cart item by item_id for this user
        $cartItem = DB::table('carts')
            ->where('item_id', $itemId)
            ->where('user_id', $user->id)
            ->first();

        if (!$cartItem) {
            return response()->json([
                'error' => true,
                'message' => "Cart item does not exist",
            ], 404);
        }

        // Check if item already exists in wishlist
        $wishlistItem = DB::table('whilists')
            ->where('item_id', $cartItem->item_id)
            ->where('category_id', $cartItem->category_id)
            ->where('user_id', $user->id)
            ->first();

        if ($wishlistItem) {
            return response()->json([
                'error' => true,
                'message' => "Product already added to wishlist",
            ], 409);
        }

        // Insert into wishlist
        DB::table('whilists')->insert([
            'user_id' => $user->id,
            'item_id' => $cartItem->item_id,
            'category_id' => $cartItem->category_id,
            'price' => $cartItem->price,
            'quantity' => $cartItem->quantity,
        ]);

        // Remove from cart
        DB::table('carts')
            ->where('item_id', $cartItem->item_id)
            ->where('user_id', $user->id)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => "Product moved to wishlist successfully",
        ], 200);
    }





    public function remove_cart_items(Request $request)
    {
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
        $cartItem = DB::table('carts')
            ->where('item_id', $itemId)
            ->where('user_id', $user->id)
            ->first();

        if (!$cartItem) {
            return response()->json([
                'error' => true,
                'message' => 'Cart item not found'
            ], 404);
        }

        // Delete exactly that row
        DB::table('carts')
            ->where('item_id', $itemId)
            ->where('user_id', $user->id)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart successfully'
        ]);
    }





}
