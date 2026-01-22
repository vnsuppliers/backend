<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\UserHelpCenter;
use Yajra\DataTables\DataTables;
use function Laravel\Prompts\select;
use Illuminate\Support\Facades\Auth;

class UserHelpCenterController extends Controller
{
    public function manage_user_help_center(Request $request)
    {
        if ($request->ajax()) {

            $data = UserHelpCenter::with(['user', 'resolver'])
                ->whereIn('id', function ($query) {
                    $query->selectRaw('MAX(id)')
                        ->from('user_help_center')
                        ->groupBy('user_id');
                })
                ->orderBy('id', 'DESC');

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('user_name', function ($row) {
                    return $row->user
                        ? $row->user->first_name . ' ' . $row->user->last_name
                        : '-';
                })

                ->addColumn('resolver_name', function ($row) {
                    return $row->resolver
                        ? $row->resolver->first_name . ' ' . $row->resolver->last_name
                        : '-';
                })

                ->addColumn('action', function ($row) use ($request) {
                    return '
                        <a href="' . url($request->segment(1) . '/user_help_center/user_help/' . encrypt($row->user_id)) . '"
                        class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>
                    ';
                })

                ->rawColumns(['action'])
                ->make(true);
        }

        return view('manage_help_center.manage_user_help_center.manage_user_help_center_index');
    }


    public function user_help_center(Request $request)
    {

        $user = decrypt($request->id);
        // dd($user);

        if ($request->ajax()) {

            $data = UserHelpCenter::with(['user', 'resolver'])
                ->where('user_id', $user)
                ->orderBy('id', 'DESC');

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('user_name', function ($row) {
                    return $row->user
                        ? $row->user->first_name.' '.$row->user->last_name
                        : '-';
                })

                ->addColumn('resolver_name', function ($row) {
                    return $row->resolver
                        ? $row->resolver->first_name.' '.$row->resolver->last_name
                        : '-';
                })

                ->addColumn('description', function ($row) {
                    $text = strip_tags($row->description);
                    return Str::words($text, 20, '...');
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

        return view('manage_help_center.manage_user_help_center.user_help_center_info', compact('user'));
    }


    public function show_user_help_center_modal(Request $request){

        $user = UserHelpCenter::where('id', $request->id)->first();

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


    public function view_user_help_center_modal(Request $request){

        $user = UserHelpCenter::where('id', $request->id)->first();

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


    public function user_resolution_note(Request $request){

        $request->validate([
            'resolution_note' => 'required|string'
        ]);

        $user = UserHelpCenter::where('id', $request->id)->first();

        if(!$user){
            return back()->with('error', 'No record exists');
        }

        $data = [
            'resolved_by' => Auth::user()->id,
            'resolution_note' => $request->input('resolution_note'),
            'status' => 'closed',
            'updated_at' => now(),
        ];

        $user->update($data);

        return back()->with('success', 'Record updated succesfully');

    }


}
