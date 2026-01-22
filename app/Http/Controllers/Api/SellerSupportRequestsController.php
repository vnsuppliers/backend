<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SellerSupportRequestExport;

class SellerSupportRequestsController extends Controller
{
    public function support_request_list(Request $request)
    {
        $seller = Auth::user();

        if (!$seller) {
            return response()->json([
                'error' => true,
                'message' => 'Unauthorized'
            ], 401);
        }

        $data = DB::table('seller_support_center as s')
            ->leftJoin('users as resolver', 'resolver.id', '=', 's.resolved_by')
            ->leftJoin('users as u', 'u.id', '=', 's.seller_id')
            ->select(
                's.id',
                DB::raw("CONCAT(resolver.first_name, ' ', resolver.last_name) as resolver_full_name"),
                DB::raw("CONCAT(u.first_name, ' ', u.last_name) as seller_full_name"),
                's.issue',
                's.description',
                's.attachment',
                's.resolution_note',
                's.status',
                's.created_at'
            )
            ->where('s.seller_id', $seller->id)
            ->orderBy('s.id', 'DESC')
        ->get();

        if ($data->isEmpty()) {
            return response()->json([
                'error' => true,
                'message' => 'No requests found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ], 200);
    }



    public function support_request_export(Request $request){

        $seller = $request->user();

        if(!$seller){
            return response()->json([
                'error' => true,
                'Message' => "Unauthorized"
            ], 401);
        }


        $serviceStatus = $request->status;

        $fileName = 'support_request';

        if ($serviceStatus) {
            $fileName .= '_' . $serviceStatus;
        }

        $fileName .= '.xlsx';

        return Excel::download(
            new SellerSupportRequestExport($seller->id, $serviceStatus),
            $fileName
        );

    }

}
