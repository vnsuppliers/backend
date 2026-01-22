<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class SellerHelpCenterServiceController extends Controller
{
    public function helpService(Request $request)
    {
        $request->validate([
            'issue' => 'required|string',
            'description' => 'required|string',
        ]);

        $seller = Auth::user();

        if (!$seller) {
            return response()->json([
                'error' => true,
                'message' => 'Unauthorized',
            ], 401);
        }

        $data = [
            'seller_id' => $seller->id,
            'issue' => $request->issue,
            'description' => $request->description,
            'status' => 'open',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        try {
            DB::table('seller_help_center')->insert($data);

            return response()->json([
                'success' => true,
                'message' => 'Issue submitted successfully',
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Help service error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
            ], 500);
        }
    }


}
