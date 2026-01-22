<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\VendorSupportTickets;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
use Yajra\DataTables\Facades\DataTables;

class CustomerSupportManagerController extends Controller
{

    /**
     * List tickets for seller OR support agent.
     */
    public function vendor_support_tickets_list(Request $request)
    {
        if ($request->ajax()) {

            try {

                $agentId = auth()->id();

                // Only show seller groups assigned to this agent
                $query = VendorSupportTickets::query()
                    ->where('assigned_to', $agentId)
                    ->selectRaw('
                        seller_id,
                        COUNT(*) AS total_tickets,
                        SUM(CASE WHEN status = "open" THEN 1 ELSE 0 END) AS open_count,
                        SUM(CASE WHEN status = "closed" THEN 1 ELSE 0 END) AS closed_count,
                        MAX(created_at) AS latest_ticket
                    ')
                    ->groupBy('seller_id');

                return DataTables::of($query)
                    ->addIndexColumn()

                    ->addColumn('seller_name', function ($row) {
                        $seller = User::select('first_name', 'last_name')
                            ->where('id', $row->seller_id)
                            ->first();

                        return $seller ? trim($seller->first_name . ' ' . $seller->last_name) : '—';
                    })

                    ->editColumn('latest_ticket', function ($row) {
                        return $row->latest_ticket
                            ? date('d M Y', strtotime($row->latest_ticket))
                            : '—';
                    })

                    ->addColumn('action', function ($row) use ($request) {

                        $segment = $request->segment(1);

                        $openUrl   = url($segment . '/vendor-support-open-tickets/open/' . encrypt($row->seller_id));
                        $closedUrl = url($segment . '/vendor-support-closed-tickets/closed/' . encrypt($row->seller_id));

                        return '
                            <div class="d-flex">
                                <a href="'.$openUrl.'" class="btn btn-sm btn-warning mx-2">
                                    Open Tickets ('.$row->open_count.')
                                </a>

                                <a href="'.$closedUrl.'" class="btn btn-sm btn-info">
                                    Closed Tickets ('.$row->closed_count.')
                                </a>
                            </div>
                        ';
                    })

                    ->rawColumns(['action'])
                    ->make(true);

            } catch (\Exception $e) {

                \Log::error('Vendor support tickets list error: '.$e->getMessage(), [
                    'trace' => $e->getTraceAsString()
                ]);

                return response()->json([
                    'error' => true,
                    'message' => 'Server error while fetching tickets.',
                ], 500);
            }
        }

        return view('vendor_support_tickets.vendor_index');
    }




    /**
     * Create a new support ticket (Seller only)
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'priority' => 'nullable|in:low,medium,high',
            'attachments.*' => 'nullable|file|max:5120', // 5 MB each
        ]);

        $uploadedFiles = [];

        $dir = 'assets/vendor/vendor_support_ticket_attachments';

        if(!File::exists(public_path($dir))){
            File::makeDirectory(public_path($dir), 0777, true);
        }

        if($request->file('attachments')){
            foreach($request->file('attachments') as $file){
                $fileName = time() .'_'. rand(111111111, 999999999) . $file->getClientOriginalExtension();
                $file->move(public_path($dir), $fileName);

                $uploadedFiles[] = $fileName;
            }
        }


        $ticket = VendorSupportTickets::create([
            'seller_id'   => auth()->id(),
            'subject'     => $request->subject,
            'message'     => $request->message,
            'priority'    => $request->priority ?? 'low',
            'attachments' => $uploadedFiles,
        ]);

        // Auto assign support agent
        $this->assignTicketAutomatically($ticket);

        return response()->json([
            'message' => 'Ticket created successfully.',
            'ticket' => $ticket
        ]);
    }

    /**
     * Support Agent reply to ticket
     */
    public function reply(Request $request, $id)
    {
        $request->validate([
            'response' => 'required|string',
            'status' => 'nullable|in:open,in_progress,resolved,closed'
        ]);

        $ticket = VendorSupportTickets::findOrFail($id);

        // Only assigned agent OR admin can reply
        if (auth()->user()->role_id === 7 &&
            auth()->id() != $ticket->assigned_to) {
            return response()->json([
                'message' => 'Not authorized to reply to this ticket.'
            ], 403);
        }

        $ticket->response = $request->response;
        if ($request->status) {
            $ticket->status = $request->status;
        } else {
            $ticket->status = 'in_progress';
        }
        $ticket->save();

        return response()->json([
            'message' => 'Reply sent successfully.',
            'ticket'  => $ticket
        ]);
    }

    /**
     * Auto assign ticket using Round-Robin
     */
    private function assignTicketAutomatically(VendorSupportTickets $ticket)
    {
        $agents = User::where('role_id', 7)->pluck('id')->toArray();
        $totalAgents = count($agents);

        if ($totalAgents === 0) {
            return; // No agents available
        }

        $index = Cache::get('last_seller_support_agent', 0);

        $agentId = $agents[$index];

        $ticket->assigned_to = $agentId;
        $ticket->save();

        // Move pointer
        $nextIndex = ($index + 1) % $totalAgents;
        Cache::put('last_seller_support_agent', $nextIndex);
    }

    /**
     * Admin or Agent can update ticket status directly
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:open,in_progress,resolved,closed'
        ]);

        $ticket = VendorSupportTickets::findOrFail($id);

        $ticket->status = $request->status;
        $ticket->save();

        return response()->json([
            'message' => 'Status updated successfully.',
            'ticket' => $ticket
        ]);
    }


    public function vendor_support_tickets_list_by_seller(Request $request)
    {

        // get logged agent ID from auth
        $loggedAgentId = auth()->id();

        $sellerId = decrypt($request->seller_id);

        $seller = DB::table('vendor_support_tickets')->where('seller_id', $sellerId)->first();
        // dd($seller);

        if ($request->ajax()) {

            try {
                $query = DB::table('vendor_support_tickets as vst')
                    ->leftJoin('users as seller', 'seller.id', '=', 'vst.seller_id')
                    ->where('vst.seller_id', $sellerId)
                    ->where('vst.assigned_to', $loggedAgentId)   // agent filter
                    ->where('vst.status', 'open')
                    ->orderBy('vst.id', 'DESC')
                    ->select(
                        'vst.*',
                        DB::raw("CONCAT(seller.first_name, ' ', seller.last_name) as seller_name")
                    );

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('ticket_id', fn($row) => $row->ticket_id)
                    ->addColumn('seller_name', fn($row) => $row->seller_name)
                    ->addColumn('ticket_date', fn($row) => date('d M Y', strtotime($row->created_at)))
                    ->addColumn('priority', fn($row) => $row->priority)
                    ->addColumn('status', fn($row) => ucfirst($row->status))
                    ->addColumn('message', fn($row) => $row->message)

                    ->addColumn('attachments', function ($row) {
                        $file = trim($row->attachments ?? '');
                        if ($file === '' || strtolower($file) === 'null') return '';

                        $path = public_path('assets/vendor/vendor_support_ticket_attachments/' . $file);
                        if (!file_exists($path)) return '';

                        $url = asset('assets/vendor/vendor_support_ticket_attachments/' . $file);
                        return '<a target="_blank" href="'.$url.'" class="btn btn-sm btn-primary">View</a>';
                    })

                    ->addColumn('action', function ($row) {
                        $encTicketId = encrypt($row->id);
                        $seller_id = encrypt($row->seller_id);
                        $assignedTo = encrypt($row->assigned_to);

                        return '
                            <form action="'.url(request()->segment(1).'/vendor-support-reply').'"
                                method="POST">
                                '.csrf_field().'
                                <input type="hidden" name="id" value="'.$encTicketId.'">
                                <input type="hidden" name="seller_id" value="'.$seller_id.'">
                                <input type="hidden" name="assigned_to" value="'.$assignedTo.'">

                                <textarea class="form-control" name="response"
                                    style="height:120px;" placeholder="Enter response" required></textarea>

                                <button type="submit" class="btn btn-success mt-2">Submit</button>
                            </form>';
                    })
                    ->rawColumns(['attachments','action'])
                    ->make(true);

            } catch (\Exception $e) {
                \Log::error('Vendor support tickets error: '.$e->getMessage());
                return response()->json(['error'=>true, 'message'=>'Server Error'], 500);
            }
        }

        // page load
        $agent = User::find($loggedAgentId);
        $agentName = $agent ? $agent->first_name.' '.$agent->last_name : '';

        $seller = User::find($sellerId);
        $sellerName = $seller ? $seller->first_name.' '.$seller->last_name : '';

        return view('vendor_support_tickets.show_vendor_support_open_ticket',
            compact('sellerId','agentName', 'sellerName')
        );
    }





    public function vendor_support_reply(Request $request)
    {
        // dd($request->all());

        $decryptId = decrypt($request->id);
        $decryptAssignedToId = decrypt($request->assigned_to);
        $decryptSellerId = decrypt($request->seller_id);

        // Fetch row
        $agentResponse = DB::table('vendor_support_tickets')->where('id', $decryptId)
                            ->where('seller_id', $decryptSellerId)
                            ->where('assigned_to', $decryptAssignedToId)
                            ->first();
        // dd($agentResponse);

        try {

            if ($agentResponse) {

                // Correct update using DB::table →
                DB::table('vendor_support_tickets')
                    ->where('id', $decryptId)
                    ->update([
                        'response' => $request->response,
                        'status' => 'closed',
                        'updated_at' => now(),
                    ]);

                return back()->with('success', 'Ticket closed successfully');
            }

        } catch (\Exception $e) {

            \Log::error("Vendor Ticket error: " . $e->getMessage());
            return back()->with('error', 'Something went wrong');
        }
    }



    public function vendor_support_closed_tickets(Request $request)
    {
        $loggedAgentId = auth()->id();

        // FIXED: correct param name
        $sellerId = decrypt($request->seller_id);

        if ($request->ajax()) {

            try {
                $query = DB::table('vendor_support_tickets as vst')
                    ->leftJoin('users as seller', 'seller.id', '=', 'vst.seller_id')
                    ->where('vst.seller_id', $sellerId)
                    ->where('vst.assigned_to', $loggedAgentId)
                    ->where('vst.status', 'closed')
                    ->orderBy('vst.id', 'DESC')
                    ->select(
                        'vst.*',
                        DB::raw("CONCAT(seller.first_name, ' ', seller.last_name) as seller_name")
                    );

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('ticket_id', fn($row) => $row->ticket_id)
                    ->addColumn('seller_name', fn($row) => $row->seller_name)
                    ->addColumn('ticket_date', fn($row) => date('d M Y', strtotime($row->created_at)))
                    ->addColumn('priority', fn($row) => $row->priority)
                    ->addColumn('status', fn($row) => ucfirst($row->status))
                    ->addColumn('message', fn($row) => $row->message)

                    ->addColumn('attachments', function ($row) {
                        $file = trim($row->attachments ?? '');
                        if ($file === '' || strtolower($file) === 'null') return '';

                        $path = public_path('assets/vendor/vendor_support_ticket_attachments/' . $file);
                        if (!file_exists($path)) return '';

                        $url = asset('assets/vendor/vendor_support_ticket_attachments/' . $file);
                        return '<a target="_blank" href="'.$url.'" class="btn btn-sm btn-primary">View</a>';
                    })

                    ->addColumn('action', function ($row) {
                        return '<textarea class="form-control" readonly style="height:120px;">'
                            .($row->response ?? '').
                            '</textarea>';
                    })
                    ->rawColumns(['attachments','action'])
                    ->make(true);

            } catch (\Exception $e) {
                \Log::error('Vendor support tickets error: '.$e->getMessage());
                return response()->json(['error'=>true, 'message'=>'Server Error'], 500);
            }
        }

        // Page load
        $agent = User::find($loggedAgentId);
        $agentName = $agent ? $agent->first_name.' '.$agent->last_name : '';

        $seller = User::find($sellerId);
        $sellerName = $seller ? $seller->first_name.' '.$seller->last_name : '';

        return view(
            "vendor_support_tickets.show_vendor_support_closed_ticket",
            compact('sellerId','agentName','sellerName')
        );
    }





}
