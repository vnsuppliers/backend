<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\SellerStoreName;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class SellerprofileInfoController extends Controller
{

    public function profile(Request $request){

        $seller = Auth::user()->id;

        $data = DB::table('users')->where('id', $seller)->first();

       if($data){
            try{
                return response()->json([
                    'success' => true,
                    'data' => $data,
                ], 200);
            }catch(\Exception $e){
                return response()->json([
                    \Log::error('No store exists error: ' .$e->getMessage()),
                    'error' => true,
                    'message' => "No store exists",
                ], 401);
            }

        }

    }


    public function update_profile_info(Request $request)
    {
        $sellerId = Auth::id();

        if (!$sellerId) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $user = DB::table('users')->where('id', $sellerId)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        $fileName = $user->profile_pic;

        if ($request->hasFile('profile_pic')) {

            $file = $request->file('profile_pic');

            $dir = public_path('assets/images/profile_pictures');

            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }

            $fileName = time() . '_' . rand(111111111, 999999999) . '.' . $file->getClientOriginalExtension();

            $file->move($dir, $fileName);
        }

        $data = [
            'first_name'  => $request->input('first_name'),
            'last_name'   => $request->input('last_name'),
            'email'       => $request->input('email'),
            'mobile_number'       => $request->input('mobile_number'),
            'profile_pic' => $fileName,
            'updated_at'  => now(),
        ];

        //  update password ONLY if provided
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->input('password'));
        }

        DB::table('users')->where('id', $sellerId)->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data' => [
                'profile_pic' => $fileName
            ]
        ]);


    }


}
