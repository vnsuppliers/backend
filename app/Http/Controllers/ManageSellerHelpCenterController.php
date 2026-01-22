<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\SellerHelpCenter;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class ManageSellerHelpCenterController extends Controller
{

    public function seller_help_center(Request $request)
    {

        if ($request->ajax()) {

            $data = SellerHelpCenter::with(['seller', 'resolver'])
                ->whereIn('id', function ($query) {
                    $query->selectRaw('MAX(id)')
                        ->from('seller_help_center')
                        ->groupBy('seller_id');
                })
                ->orderBy('id', 'DESC');

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('seller_name', function ($row) {
                    return $row->seller
                        ? $row->seller->first_name . ' ' . $row->seller->last_name
                        : '-';
                })

                ->addColumn('resolver_name', function ($row) {
                    return $row->resolver
                        ? $row->resolver->first_name . ' ' . $row->resolver->last_name
                        : '-';
                })
                
                ->addColumn('action', function ($row) use ($request) {
                    return '
                        <a href="'.url(
                            $request->segment(1).
                            '/manage_seller_help_center/seller_help/'.
                            encrypt($row->seller_id)
                        ).'" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>
                    ';
                })

                ->rawColumns(['action'])
            ->make(true);
        }

        return view('manage_help_center.seller_help_center');
    }



    public function seller_help(Request $request)
    {


            $sellerId = decrypt($request->id);
            // dd($sellerId);

            if ($request->ajax()) {

                $data = SellerHelpCenter::with(['seller', 'resolver'])
                    ->where('seller_id', $sellerId)
                    ->orderBy('id', 'DESC');

                return DataTables::of($data)
                    ->addIndexColumn()

                    ->addColumn('seller_name', function ($row) {
                        return $row->seller
                            ? $row->seller->first_name.' '.$row->seller->last_name
                            : '-';
                    })

                    ->addColumn('resolver_name', function ($row) {
                        return $row->resolver
                            ? $row->resolver->first_name.' '.$row->resolver->last_name
                            : '-';
                    })

                    ->addColumn('description', function ($row) {
                        return Str::words($row->description, 20, '...');
                    })

                    ->addColumn('resolution_note', function ($row) {
                        return $row->resolution_note
                            ? Str::words($row->resolution_note, 20, '...')
                            : '-';
                    })

                    ->addColumn('status', function ($row) {
                        return $row->status === 'open'
                            ? '<span class="badge bg-danger">Open</span>'
                            : '<span class="badge bg-success">Closed</span>';
                    })

                    ->addColumn('action', function ($row) {
                        $editBtn = $row->status === 'closed'
                            ? '<button class="btn btn-warning btn-sm" disabled>
                                <i class="fas fa-edit"></i>
                            </button>'
                            : '<button class="btn btn-warning btn-sm open-help-modal" data-id="'.$row->id.'">
                                <i class="fas fa-edit"></i>
                            </button>';

                        return '
                            <div class="d-flex gap-2 justify-content-center">
                                <button class="btn btn-info btn-sm view-help-modal" data-id="'.$row->id.'">
                                    <i class="fas fa-eye"></i>
                                </button>
                                '.$editBtn.'
                            </div>
                        ';
                    })

                    ->rawColumns(['status', 'action'])
                    ->make(true);
            }

        return view('manage_help_center.show_seller_info', compact('sellerId'));
    }



    public function view_help_modal(Request $request){
        $seller = SellerHelpCenter::where('id', $request->id)->first();

        if(!$seller){
            return response()->json([
                'error' => true,
                'Message' => "No record found"
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $seller
        ], 200);
    }


    public function show_seller_help_modal(Request $request){

        $seller = SellerHelpCenter::where('id', $request->id)->first();

        if(!$seller){
            return response()->json([
                'error' => true,
                'Message' => "No record found"
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $seller
        ], 200);
    }


    public function resolution_note(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:seller_help_center,id',
            'resolution_note' => 'required|string',
        ]);

        $help = SellerHelpCenter::where('id', $request->id)->first();

        if (!$help) {
            return back()->with('error', 'No record exists');
        }

        $help->update([
            'resolved_by' => Auth::user()->id,
            'resolution_note' => $request->input('resolution_note'),
            'status' => 'closed',
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Record updated successfully');
    }


}
