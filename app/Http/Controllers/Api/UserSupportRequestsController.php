<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class UserSupportRequestsController extends Controller
{
    public function support_requests_list(Request $request){

        $user = Auth::user();

        if(!$user){
            return response()->json([
                'error' => true,
                'Message' => 'Unauthorized'
            ], 401);
        }

        $data = DB::table('user_support_center')->where('user_id', $user->id)->get();

        if(!$data){
            return response()->json([
                'error' => true,
                'Message' => 'No requests found'
            ], 404);
        }

            return response()->json([
                'success' => true,
                'data' => $data
            ], 201);

    }
}
