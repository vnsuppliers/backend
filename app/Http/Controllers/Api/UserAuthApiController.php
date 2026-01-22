<?php

namespace App\Http\Controllers\Api;

use Validator;
use App\Models\User;
use Twilio\Rest\Client;
use App\Mail\SendOtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

class UserAuthApiController extends Controller
{
    /**
     * Send OTP via Email or SMS
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'nullable|email',
            'mobile_number' => 'nullable|string|max:20'
        ]);

        if (!$request->email && !$request->mobile_number) {
            return response()->json([
                'status' => false,
                'message' => 'Email or Mobile Number is required'
            ], 422);
        }

        $otp = rand(100000, 999999);

        // Check if an OTP record already exists
        $existing = DB::table('otp_verifications')
            ->when($request->email, fn($q) => $q->where('email', $request->email))
            ->when($request->mobile_number, fn($q) => $q->where('mobile_number', $request->mobile_number))
            ->first();

        if ($existing) {
            DB::table('otp_verifications')
                ->where('id', $existing->id)
                ->update([
                    'otp' => $otp,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
        } else {
            DB::table('otp_verifications')->insert([
                'email' => $request->email,
                'mobile_number' => $request->mobile_number,
                'otp' => $otp,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        // Send OTP via Email
        if ($request->email) {
            $smtpSetting = DB::table('smtp_settings')->where('status', 1)->first();
            if ($smtpSetting) {
                set_smtp_config($smtpSetting);
                Mail::to($request->email)->send(new SendOtpMail($otp, $request->email));
            }
        }

        // Send OTP via Twilio SMS
        if ($request->mobile_number) {
            $twilioSetting = DB::table('twilio_settings')->first();
            if ($twilioSetting) {
                $twilio = new \Twilio\Rest\Client(
                    $twilioSetting->TWILIO_SID,
                    $twilioSetting->TWILIO_AUTH_TOKEN
                );
                $twilio->messages->create(
                    $request->mobile_number,
                    ['from' => $twilioSetting->TWILIO_FROM, 'body' => "Your OTP is: $otp"]
                );
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'OTP sent successfully',
            'otp_debug' => $otp
        ]);
    }



    /**
     * Verify OTP & Auto Create/Login User
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email'         => 'nullable|email',
            'mobile_number' => 'nullable|string|max:20',
            'otp'           => 'required|string|max:6'
        ]);

        $record = DB::table('otp_verifications')
            ->where('otp', $request->otp)
            ->where(function ($q) use ($request) {
                if ($request->email) {
                    $q->where('email', $request->email);
                }
                if ($request->mobile_number) {
                    $q->orWhere('mobile_number', $request->mobile_number);
                }
            })
            ->where('created_at', '>=', now()->subMinutes(10))
            ->first();

        if (!$record) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired OTP'
            ], 400);
        }

        // Find user by email OR mobile
        $user = User::where(function ($q) use ($request) {
            if ($request->email) {
                $q->where('email', $request->email);
            }
            if ($request->mobile_number) {
                $q->orWhere('mobile_number', $request->mobile_number);
            }
        })->first();

        // CREATE USER IF NOT FOUND (MANDATORY)
        if (!$user) {
            if (!$request->email && !$request->mobile_number) {
                return response()->json([
                    'status' => false,
                    'message' => 'Email or mobile number is required'
                ], 422);
            }

            $user = User::create([
                'email' => $request->email,
                'mobile_number' => $request->mobile_number,
                'role_id' => 0,
                'status' => 1
            ]);
        }

        // Update login info (NOW SAFE)
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip()
        ]);

        // Delete OTP
        DB::table('otp_verifications')->where('otp', $request->otp)->delete();

        // Create token
        $token = $user->createToken("user-api-token")->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Logged in successfully',
            'data' => [
                'user_id' => $user->id,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email'   => $user->email,
                'mobile_number' => $user->mobile_number,
                'created_at' => $user->created_at,
                'token'   => $token
            ]
        ]);
    }





    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully'
        ]);
    }
}
