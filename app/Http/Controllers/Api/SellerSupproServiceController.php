<?php

namespace App\Http\Controllers\Api;

use App\Mail\SellerSupportRequestMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

class SellerSupproServiceController extends Controller
{

    public function sellerSupportCenter(Request $request)
    {
        $request->validate([
            'issue' => 'required|string',
            'description' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
        ]);

        $seller = Auth::user();

        if (!$seller) {
            return response()->json([
                'error' => true,
                'message' => 'Unauthorized',
            ], 401);
        }

        $fileName = null;

        // File upload
        if ($request->hasFile('attachment')) {

            $file = $request->file('attachment');

            $fileName = time() . '_' . rand(111111111, 999999999) . '.' . $file->getClientOriginalExtension();

            $destinationPath = public_path('assets/seller_support_uploads');

            // create directory if not exists
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            // move file
            $file->move($destinationPath, $fileName);
        }


        $data = [
            'seller_id' => $seller->id,
            'email' => $request->input('email') ?? null,
            'mobile_number' => $request->input('mobile_number') ?? null,
            'issue' => $request->input('issue'),
            'description' => $request->input('description'),
            'attachment' => $fileName,
            'status' => 'open',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        try{

            DB::table('seller_support_center')->insert($data);

            // send mail to support team.
            $smpt_settings = DB::table('smtp_settings')->where('status', 0)->first();
            set_smtp_config($smpt_settings);

            if ($smpt_settings) {
                try {
                    Mail::to('sellersupport@vnsuppliers.com')
                        ->send(new SellerSupportRequestMail($data));
                } catch (\Exception $e) {
                    \Log::error('Send support mail error: ' . $e->getMessage());
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Support request submitted successfully',
            ], 200);

        }catch(\Exception $e){

            \Log::error('Error in support service: ' .$e->getMessage());

            return response()->json([
                'error' => true,
                'Message' => 'Something went wrong',
            ], 500);
        }
    }

}
