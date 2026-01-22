<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ManageLoggingActivityController extends Controller
{
    public function manage_staff_activity(Request $request)
    {
        if ($request->ajax()) {
            $staff = DB::table('users as u')
                ->leftJoin('roles as r', 'r.id', '=', 'u.role_id')
                ->select('u.id', 'u.name', 'u.email', 'r.name as role_name', 'u.last_login_at', 'u.last_login_ip')
                ->where('r.name', '=', 'staff')
                ->get();

            return DataTables::of($staff)
                ->addIndexColumn()
                ->make(true);
        }

        return view('manage_logging_activity.staff_logging_activity');
    }

}
