<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\UserSupportCenter;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class UserSupportCenterController extends Controller
{
    public function manage_user_support_center(Request $request){

        if ($request->ajax()) {

            $data = UserSupportCenter::with(['userSupportCenter'])
                ->select('user_support_center.*')
                ->addSelect([
                    'any_resolved_by' => UserSupportCenter::select('resolved_by')
                        ->whereColumn('user_support_center.user_id', 'user_support_center.user_id')
                        ->whereNotNull('resolved_by')
                        ->limit(1)
                ])
                ->whereIn('id', function ($query) {
                    $query->selectRaw('MAX(id)')
                        ->from('user_support_center')
                        ->groupBy('user_id');
                })
            ->orderBy('id', 'DESC');

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('user_name', function ($row) {
                    return $row->userSupportCenter
                        ? $row->userSupportCenter->first_name . ' ' . $row->userSupportCenter->last_name
                        : '';
                })

                ->addColumn('resolver_name', function ($row) {
                    if (!$row->any_resolved_by) {
                        return '';
                    }

                    $resolver = User::where('id', $row->any_resolved_by)->first();

                    return $resolver?->first_name . ' ' . $resolver?->last_name;
                })

                ->addColumn('action', function ($row) use ($request) {
                    return '<a href="' . url(
                        $request->segment(1) .
                        '/manage_user_support_center/user_support/' .
                        encrypt($row->user_id)
                    ) . '" class="btn btn-info btn-sm">
                        <i class="fas fa-eye"></i>
                    </a>';
                })

                ->rawColumns(['action'])
            ->make(true);
        }

        return view('manage_support_center.user_support_center');

    }


    public function user_support(Request $request){
        $userId = decrypt($request->id);
        // dd($userId);

        if($request->ajax()){
            $data = UserSupportCenter::with(['userSupportCenter', 'resolverSupportCenter'])
                ->where('user_id', $userId)
            ->orderBy('id', 'DESC');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('user_name', function($row){
                    return $row->userSupportCenter ? $row->userSupportCenter->first_name . $row->userSupportCenter->last_name : '';
                })
                ->addColumn('resolver_name', function($row){
                    return $row->resolverSupportCenter ? $row->resolverSupportCenter->first_name . $row->resolverSupportCenter->last_name : '';
                })
                ->addColumn('issue', function ($row) {
                    return Str::words($row->issue, 20, '...');
                })
                ->addColumn('description', function ($row) {
                    return Str::words(strip_tags($row->description), 20, '...');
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

        return view('manage_support_center.show_user_support_info', compact('userId'));

    }


    public function show_user_support_modal(Request $request){

        $user = UserSupportCenter::where('id', $request->id)->first();

        if(!$user){
            return response()->json([
                'error' => true,
                'Message' => "No record exists"
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user
        ], 200);

    }
    

    public function view_user_support_modal(Request $request){

        $user = UserSupportCenter::where('id', $request->id)->first();

        if(!$user){
            return response()->json([
                'error' => true,
                'Message' => "No record exists"
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user
        ], 200);

    }


    public function view_user_support_attachement(Request $request)
    {
        $data = UserSupportCenter::where('id',$request->id)->first();

        if (!$data || !$data->attachment) {
            return response()->json([
                'success' => false
            ]);
        }

        $filePath = asset('assets/user_support_uploads/' . $data->attachment);


        $extension = pathinfo($data->attachment, PATHINFO_EXTENSION);

        return response()->json([
            'success' => true,
            'file_url' => $filePath,
            'extension' => strtolower($extension)
        ]);

    }


    public function user_support_resolution_note(Request $request){

        $request->validate([
            'id' => 'required|exists:user_support_center,id',
            'resolution_note' => 'required|string',
        ]);

        try{

            $support = UserSupportCenter::where('id', $request->id)->first();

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


}
