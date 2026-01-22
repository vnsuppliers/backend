<?php

namespace App\Http\Controllers\Api;

use App\Models\SmtpSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Mail\UserSupportRequestMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class UserApiSupportCenterController extends Controller
{
    public function support_center_contact(Request $request){

        $request->validate([
            'issue' => 'required|string',
            'description' => 'required|string'
        ]);

        $user = Auth::user();

        if(!$user){
            return response()->json([
                'error' => true,
                'Message' => 'Unauthorized'
            ], 401);
        }

        $data = [
            'user_id' => $user->id,
            'issue' => $request->input('issue'),
            'description' => $request->input('description'),
            'status' => 'open',
            'updated_at' => now()
        ];

        DB::table('user_support_center')->insert($data);

        $smtpSettings = DB::table('smtp_settings')->where('status', 1)->first();
        set_smtp_config($smtpSettings);
        if($smtpSettings){
            // send mail.
            try{
                Mail::to('usersupport@vnsuppliers.com')->send(new UserSupportRequestMail($data));
            } catch (\Exception $e) {
                \Log::error('Send user support mail error: ' . $e->getMessage());
            }

        }

        return response()->json([
            'success' => true,
            'Message' => 'Report Submitted'
        ], 201);

    }

}
