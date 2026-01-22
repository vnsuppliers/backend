<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Models\SellerStoreName;
use Illuminate\Support\Facades\Validator;


class SellerStoreNameController extends Controller
{
    public function get_store_data(Request $request){

        $seller = Auth::user()->id;

        $data = SellerStoreName::where('seller_id', $seller)->first();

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

    public function store_name(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'store_name'       => 'required|string|max:255',
            'description'      => 'required|string',
            'address_lane_1'   => 'required|string',
            'address_lane_2'   => 'nullable|string',
            'country'          => 'required|string|max:255',
            'state'            => 'required|string|max:255',
            'city'             => 'required|string|max:255',
            'zip_code'         => 'required|string|max:255',
            'alternate_mob_1'  => 'required|string|max:255',
            'alternate_mob_2'  => 'nullable|string|max:255',
            'store_logo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validate->fails()) {
            return response()->json([
                'error' => true,
                'message' => $validate->errors()->first()
            ], 422);
        }

        // Fetch existing store if updating
        $existingStore = null;
        if ($request->id) {
            $existingStore = SellerStoreName::find($request->id);
        }

        $data = [
            'seller_id'        => Auth::user()->id,
            'store_name'       => $request->store_name,
            'description'      => $request->description,
            'address_lane_1'   => $request->address_lane_1,
            'address_lane_2'   => $request->address_lane_2,
            'country'          => $request->country,
            'state'            => $request->state,
            'city'             => $request->city,
            'zip_code'         => $request->zip_code,
            'alternate_mob_1'  => $request->alternate_mob_1,
            'alternate_mob_2'  => $request->alternate_mob_2,
        ];

        $dir = public_path('assets/images/store_logos');
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0777, true, true);
        }

        // Handle new uploaded logo
        if ($request->hasFile('store_logo')) {
            $file = $request->file('store_logo');
            $fileName = time() . '_' . rand(111111111, 999999999) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $fileName);

            // Delete old image if exists
            if ($existingStore && $existingStore->store_logo && File::exists($dir . '/' . $existingStore->store_logo)) {
                File::delete($dir . '/' . $existingStore->store_logo);
            }

            $data['store_logo'] = $fileName;
        } else {
            // Keep old image if updating and no new image uploaded
            if ($existingStore && $existingStore->store_logo) {
                $data['store_logo'] = $existingStore->store_logo;
            }
        }

        try {
            $store = SellerStoreName::updateOrCreate(
                ['id' => $request->id],
                $data
            );

            return response()->json([
                'success' => true,
                'message' => $request->id ? "Store updated successfully" : "Store created successfully",
                'data' => $store
            ], 200);
        } catch (\Exception $e) {
            \Log::error("Error in store name: " . $e->getMessage());

            return response()->json([
                'error' => true,
                'message' => "Something went wrong"
            ], 500);
        }
    }

    public function remove_store_logo(Request $request)
    {
        $store = SellerStoreName::where('seller_id', Auth::user()->id)
                                ->where('id', $request->id)
                                ->first();

        if (!$store) {
            return response()->json([
                'error' => true,
                'message' => 'No store found with this ID'
            ], 404);
        }

        if ($store->store_logo && file_exists(public_path('assets/images/store_logos/' . $store->store_logo))) {
            // Delete the file from the folder
            unlink(public_path('assets/images/store_logos/' . $store->store_logo));
        }

        // Remove logo reference from database
        $store->store_logo = null;
        $store->save();

        return response()->json([
            'success' => true,
            'message' => 'Logo deleted successfully',
            'data' => $store
        ], 200);
    }

}
