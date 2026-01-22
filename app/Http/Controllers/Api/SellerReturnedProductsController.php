<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class SellerReturnedProductsController extends Controller
{
    public function returned_prducts_list(Request $request){
        
        $seller = Auth::user();

        if(!$seller){
            return response()->json([
                'error' => true,
                "message" => 'Unauthorized'
            ], 401);
        }

        // $data = DB::table();

    }
}
