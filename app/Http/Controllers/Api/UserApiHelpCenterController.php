<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class UserApiHelpCenterController extends Controller
{

    public function help_center_contact(Request $request)
    {
        $request->validate([
            'issue' => 'required|string',
            'description' => 'required|string',
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'error' => true,
                'message' => 'Unauthorized'
            ], 401);
        }

        $data = [
            'user_id' => $user->id,
            'issue' => $request->issue,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        try {
            DB::table('user_help_center')->insert($data);

            return response()->json([
                'success' => true,
                'message' => 'Form submitted successfully'
            ], 201);

        } catch (\Exception $e) {
            \Log::error('Failed to contact for help: ' . $e->getMessage());

            return response()->json([
                'error' => true,
                'message' => 'Something went wrong'
            ], 500);
        }
    }


}
