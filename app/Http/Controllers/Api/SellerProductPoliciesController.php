<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class SellerProductPoliciesController extends Controller
{

    public function products_policies()
    {
        $seller = Auth::user();

        if (!$seller) {
            return response()->json([
                'error' => true,
                'message' => "Unauthorized"
            ], 401);
        }

        $data = DB::table('product_policies')
            ->where('visible_to_vendor', 1)
            ->orderBy('id', 'DESC')
            ->get();

        if ($data->isEmpty()) {
            return response()->json([
                'error' => true,
                'message' => 'No policies found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ], 200);
    }



}
