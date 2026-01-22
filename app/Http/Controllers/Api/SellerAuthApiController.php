<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class SellerAuthApiController extends Controller
{
    /**
     * Vendor Registration
     */
    public function registration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|max:255|unique:users,email',
            'password'   => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $user = User::create([
            'role_id'       => 12,
            'first_name'    => $request->first_name,
            'last_name'     => $request->last_name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'last_login_ip' => $request->ip(),
            'last_login_at' => now(),
            'status'        => 1
        ]);

        $token = $user->createToken("vendor-api-token")->plainTextToken;
        $expiry = now()->addHours(5);

        // custom expiry store in DB
        \Cache::put("token_expiry_{$user->id}", $expiry, $expiry);

        return response()->json([
            'status' => true,
            // 'message' => 'Registration successful',
            'data' => [
                // 'user_id' => $user->id,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'token' => $token,
                'token_expires_at' => $expiry
            ]
        ], 201);
    }



    /**
     * Vendor Login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid email or password',
            ], 401);
        }

        if ((int) $user->status !== 1) {
            return response()->json([
                'status' => false,
                'message' => 'Your account is inactive',
            ], 403);
        }

        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        // create token
        $token = $user->createToken('vendor-api-token')->plainTextToken;

        // token expiry
        $expiry = now()->addHours(5);
        \Cache::put("token_expiry_{$user->id}", $expiry, $expiry);

        return response()->json([
            'status' => true,
            // 'message' => 'Login successful',
            'data' => [
                'user_id' => $user->id,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'token' => $token,
                'token_expires_at' => $expiry
            ],
        ]);
    }




    /**
     * Vendor Logout
     */
    public function sign_out(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // Remove all tokens
        $user->tokens()->delete();

        return response()->json([
            'status' => true,
            // 'message' => 'Successfully signed out'
        ]);
    }

}
