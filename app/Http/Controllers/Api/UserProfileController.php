<?php

namespace App\Http\Controllers\Api;

use App\Mail\SendOtpMail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\VerifyProfileEmail;
use App\Mail\updateProfileContact;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

class UserProfileController extends Controller
{

    public function update_name(Request $request)
    {
        $request->validate([
            'first_name'  => 'required|string|max:255',
            'last_name'   => 'nullable|string|max:255',
            'profile_pic' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized, please login first',
            ], 401);
        }

        /* ---------- DIRECTORIES ---------- */
        $activeDir  = public_path('assets/images/profile_pictures');
        $archiveDir = public_path('assets/images/archived_profile_pictures');

        if (!File::exists($activeDir)) {
            File::makeDirectory($activeDir, 0755, true);
        }

        if (!File::exists($archiveDir)) {
            File::makeDirectory($archiveDir, 0755, true);
        }

        /* ---------- PROFILE PIC UPDATE ---------- */
        if ($request->hasFile('profile_pic')) {

            $file = $request->file('profile_pic');

            // move OLD pic to archive ONLY if replacing
            if (!empty($user->profile_pic)) {

                $oldPath = $activeDir . '/' . $user->profile_pic;

                if (File::exists($oldPath)) {

                    $archivedName =
                        pathinfo($user->profile_pic, PATHINFO_FILENAME)
                        . '_' . time() . '.'
                        . pathinfo($user->profile_pic, PATHINFO_EXTENSION);

                    File::move(
                        $oldPath,
                        $archiveDir . '/' . $archivedName
                    );
                }
            }

            // save NEW pic
            $newFileName =
                time() . '-' .rand(111111111, 99999999) . $file->getClientOriginalExtension();

            $file->move($activeDir, $newFileName);

            $user->profile_pic = $newFileName;
        }

        /* ---------- NAME UPDATE ---------- */
        $user->first_name = $request->first_name;
        $user->last_name  = $request->last_name;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data' => [
                'first_name'  => $user->first_name,
                'last_name'   => $user->last_name,
                'profile_pic' => $user->profile_pic,
            ],
        ], 200);
    }





    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'nullable|email|max:255',
            'mobile_number' => 'nullable|digits:10',
        ]);

        if (!$request->email && !$request->mobile_number) {
            return response()->json(['message' => 'Email or mobile required'], 422);
        }

        // check uniqueness (except logged in user)
        if ($request->email) {
            $exists = DB::table('users')
                ->where('email', $request->email)
                ->where('id', '!=', auth()->id())
                ->exists();

            if ($exists) {
                return response()->json(['message' => 'Email already exists'], 422);
            }
        }

        if ($request->mobile_number) {
            $exists = DB::table('users')
                ->where('mobile_number', $request->mobile_number)
                ->where('id', '!=', auth()->id())
                ->exists();

            if ($exists) {
                return response()->json(['message' => 'Mobile already exists'], 422);
            }
        }

        $otp = rand(100000, 999999);

        DB::table('profile_verifications')->updateOrInsert(
            [
                'user_id' => auth()->id(),
            ],
            // UPDATE / INSERT values
            [
                'email' => $request->email,
                'mobile_number' => $request->mobile_number,
                'otp' => $otp,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );


        // EMAIL
        if ($request->email) {
            $smtpSetting = DB::table('smtp_settings')->where('status', 1)->first();
            if ($smtpSetting) {
                set_smtp_config($smtpSetting);
                Mail::to($request->email)->send(
                    new updateProfileContact($otp, $request->email)
                );
            }
        }

        // SMS
        if ($request->mobile_number) {
            $twilioSetting = DB::table('twilio_settings')->first();
            if ($twilioSetting) {
                $twilio = new \Twilio\Rest\Client(
                    $twilioSetting->TWILIO_SID,
                    $twilioSetting->TWILIO_AUTH_TOKEN
                );

                $twilio->messages->create(
                    $request->mobile_number,
                    [
                        'from' => $twilioSetting->TWILIO_FROM,
                        'body' => "Your OTP is: $otp",
                    ]
                );
            }
        }

        return response()->json(['message' => 'OTP sent successfully']);
    }



    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
            'email' => 'nullable|email',
            'mobile_number' => 'nullable|digits:10',
        ]);

        $otpRow = DB::table('profile_verifications')
            ->where('user_id', auth()->id())
            ->where('otp', $request->otp)
            ->where('created_at', '>=', now()->subMinutes(10))
            ->first();

        if (!$otpRow) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired OTP',
            ], 422);
        }

        // UPDATE LOGGED IN USER ONLY
        $updateData = [];

        if ($otpRow->email) {
            $updateData['email'] = $otpRow->email;
        }

        if ($otpRow->mobile_number) {
            $updateData['mobile_number'] = $otpRow->mobile_number;
        }

        DB::table('users')
            ->where('id', auth()->id())
            ->update($updateData);

        // DELETE OTP
        DB::table('profile_verifications')
            ->where('id', $otpRow->id)
            ->delete();

        return response()->json([
            'status' => true,
            'message' => 'Profile contact updated successfully',
            'data' => $updateData,
        ]);
    }




}
