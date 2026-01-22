<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\SellerSupportCenter;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class SellerSupportCenterController extends Controller
{
    public function manage_seller_support_center(Request $request){

        if($request->ajax()){
            $data = SellerSupportCenter::with(['seller', 'resolver'])
            ->whereIn('id', function ($query) {
                $query->selectRaw('MAX(id)')
                ->from('seller_support_center')
                ->groupBy('seller_id');
            })
            ->orderBy('id', 'DESC');


            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('seller_name', function($row){
                    return $row->seller ? $row->seller->first_name . $row->seller->last_name : '-';
                })
                ->addColumn('resolver_name', function($row){
                    return $row->resolver ? $row->resolver->first_name . $row->resolver->last_name : "-";
                })

                ->addColumn('action', function($row) use($request) {
                    return '<a href=" '.url($request->segment(1). '/manage_seller_support_center/seller_support/'. encrypt($row->seller_id)).'" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>';

                })
                ->rawColumns(['action'])
            ->make(true);
        }

        return view('manage_support_center.seller_support_center');

    }


    public function seller_support(Request $request)
    {

        $sellerId = decrypt($request->id);
        // dd($sellerId);

        if ($request->ajax()) {

            $data = SellerSupportCenter::with(['seller', 'resolver'])
                ->where('seller_id', $sellerId)
                ->orderBy('id', 'DESC');

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('user_name', function ($row) {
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

                ->addColumn('attachment', function ($row) {

                    if (!$row->attachment) {
                        return '-';
                    }

                    return '
                        <button class="btn btn-info btn-sm view-support-attachement-modal"
                            data-id="'.$row->id.'">
                            View
                        </button>
                    ';
                })

                ->addColumn('action', function ($row) {
                    $editBtn = $row->status === 'closed'
                        ? '<button class="btn btn-warning btn-sm" disabled>
                            <i class="fas fa-edit"></i>
                        </button>'
                        : '<button class="btn btn-warning btn-sm edit-support-modal" data-id="'.$row->id.'">
                            <i class="fas fa-edit"></i>
                        </button>';

                    return '
                        <div class="d-flex gap-2 justify-content-center">
                            <button class="btn btn-info btn-sm view-support-modal" data-id="'.$row->id.'">
                                <i class="fas fa-eye"></i>
                            </button>
                            '.$editBtn.'
                        </div>
                    ';
                })

                ->rawColumns(['status', 'action', 'attachment'])
                ->make(true);
        }

        return view('manage_support_center.show_seller_support_info', compact('sellerId'));

    }


    public function view_seller_support_modal(Request $request){

        $seller = SellerSupportCenter::where('id', $request->id)->first();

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


    public function edit_seller_support_modal(Request $request){
        $seller = SellerSupportCenter::where('id', $request->id)->first();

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


    public function support_resolution_note(Request $request){

        // dd($request->all());

        $request->validate([
            'id' => 'required|exists:seller_support_center,id',
            'resolution_note' => 'required|string',
        ]);

        try{

            $support = SellerSupportCenter::where('id', $request->id)->first();

            if (!$support) {
                return back()->with('error', 'No record exists');
            }

            $support->update([
                'resolved_by' => Auth::user()->id,
                'resolution_note' => $request->input('resolution_note'),
                'status' => 'closed',
                'updated_at' => now(),
            ]);

            return back()->with('success', 'Record updated successfully');

        }catch(\Exception $e){
            \Log::error("Support resolve note error: " .$e->getMessage());
        }

    }


    public function view_seller_support_attachement(Request $request)
    {
        $data = SellerSupportCenter::where('id',$request->id)->first();

        if (!$data || !$data->attachment) {
            return response()->json([
                'success' => false
            ]);
        }

        $filePath = asset('assets/seller_support_uploads/' . $data->attachment);


        $extension = pathinfo($data->attachment, PATHINFO_EXTENSION);

        return response()->json([
            'success' => true,
            'file_url' => $filePath,
            'extension' => strtolower($extension)
        ]);

    }


}
