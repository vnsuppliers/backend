<?php

namespace App\Http\Controllers\Api;

use App\Exports\SellerHelpCenterExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class SellerHelpRequestsController extends Controller
{

    public function help_request_list(Request $request)
    {
        $seller = Auth::user();

        if (!$seller) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $data = DB::table('seller_help_center')
            ->where('seller_id', $seller->id)
            ->select(
                'issue',
                'description',
                'resolution_note',
                'status',
                'created_at'
            )
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ], 200);
    }



    public function help_service_export(Request $request){

        $seller = $request->user();

        if(!$seller){
            return response()->json([
                'error' => true,
                'Message' => "Unauthorized"
            ], 401);
        }


        $serviceStatus = $request->status;

        $fileName = 'help_center';
        if($serviceStatus){
            $fileName .= '_' . $serviceStatus;
        }
        $fileName .= '.xlsx';

        return Excel::download(
            new SellerHelpCenterExport($seller->id, $serviceStatus),
            $fileName
        );

    }

}
