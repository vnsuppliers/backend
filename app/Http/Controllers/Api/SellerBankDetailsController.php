<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SellerBankDetail;

class SellerBankDetailsController extends Controller
{

    public function addUpdateBankDetails(Request $request)
    {
        $request->validate([
            'account_holder_name' => 'required|string|max:255',
            'account_number'      => 'required|string|max:20',
            'ifsc_code'           => 'required|string|max:11',
            'bank_name'           => 'required|string|max:255',
            'branch_name'         => 'nullable|string|max:255',
            'upi_id'              => 'nullable|string|max:100',
            'bank_document'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $vendorId = Auth::id();

        if (!$vendorId) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $data = $request->only([
            'account_holder_name',
            'account_number',
            'ifsc_code',
            'bank_name',
            'branch_name',
            'upi_id'
        ]);

        if ($request->hasFile('bank_document')) {

            $file = $request->file('bank_document');
            $dir = public_path('assets/images/bank_docs');

            if (!\File::exists($dir)) {
                \File::makeDirectory($dir, 0755, true);
            }

            $filename = time().'_'.rand(111111111,999999999).'.'.$file->getClientOriginalExtension();

            $file->move($dir, $filename);

            // Only update if new file uploaded
            $data['bank_document'] = $filename;
        }

        $bankDetails = SellerBankDetail::updateOrCreate(
            ['seller_id' => $vendorId],
            $data
        );

        return response()->json([
            'success' => true,
            'message' => $bankDetails->wasRecentlyCreated
                ? 'Bank details created successfully'
                : 'Bank details updated successfully',
            'data' => $bankDetails
        ]);
    }


    //
    public function getBankDetails() {
        $vendorId = Auth::id();
        $bankDetails = SellerBankDetail::where('seller_id', $vendorId)->first();

        return response()->json([
            'success' => true,
            'data' => $bankDetails
        ]);
    }


    public function removeBankDocument(Request $request)
    {
        $store = SellerBankDetail::where('seller_id', Auth::id())
                                ->where('id', $request->id)
                                ->first();

        if (!$store) {
            return response()->json([
                'error' => true,
                'message' => 'No bank record found'
            ], 404);
        }

        if ($store->bank_document && file_exists(public_path('assets/images/bank_docs/' . $store->bank_document))) {
            unlink(public_path('assets/images/bank_docs/' . $store->bank_document));
        }

        $store->bank_document = null;
        $store->save();

        return response()->json([
            'success' => true,
            'message' => 'Bank document deleted successfully',
            'data' => $store
        ], 200);
    }
}
