<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\ProductPolicy;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\Facades\DataTables;

class ManageVendorActivity extends Controller
{

    public function manage_vendor_registrations(Request $request)
    {
        if ($request->ajax()) {

            $vendorRegistrations = DB::table('users as u')
                ->leftJoin('roles as r', 'r.id', '=', 'u.role_id')
                ->select([
                    'u.id',
                    DB::raw("CONCAT(u.first_name, ' ', u.last_name) as name"),
                    'u.email',
                    'r.name as role_name',
                    'u.last_login_at',
                    'u.last_login_ip'
                ])
                ->where('u.role_id', 12)
                ->where('r.name', 'vendor');

            return DataTables::of($vendorRegistrations)
                ->addIndexColumn()
                ->make(true);
        }

        return view('manage_vendor_activity.manage_vendor_registrations');
    }



    public function manage_vendor_product_activity(Request $request)
    {
        if ($request->ajax()) {

            $vendorActivity = DB::table('product_audit_logs as pal')
                ->leftJoin('products as p', 'p.id', '=', 'pal.product_id')
                ->leftJoin('users as u', 'u.id', '=', 'pal.seller_id')
                ->select([
                    'pal.product_id',
                    'pal.seller_id',
                    DB::raw("CONCAT(u.first_name, ' ', u.last_name) as seller_name"),
                    'pal.action',
                    'pal.old_data',
                    'pal.new_data',
                    'pal.action_time',
                    'pal.deleted_at'
                ])
                ->orderBy('pal.action_time', 'desc');

            return DataTables::of($vendorActivity)
                ->addIndexColumn()
                ->editColumn('old_data', function ($row) {
                    if (!$row->old_data) return '';
                    $data = json_decode($row->old_data, true);
                    return $data ? implode('<br>', array_map(
                        fn($k, $v) => "$k: $v",
                        array_keys($data),
                        array_values($data)
                    )) : $row->old_data;
                })
                ->editColumn('new_data', function ($row) {
                    if (!$row->new_data) return '';
                    $data = json_decode($row->new_data, true);
                    return $data ? implode('<br>', array_map(
                        fn($k, $v) => "$k: $v",
                        array_keys($data),
                        array_values($data)
                    )) : $row->new_data;
                })
                ->editColumn('deleted_at', function ($row) {
                    return $row->deleted_at ?? '';
                })
                ->rawColumns(['old_data','new_data'])
                ->make(true);
        }

        return view('manage_vendor_activity.manage_vendor_product_activity_log');
    }

    public function vendor_sales_performance(Request $request)
    {
        if ($request->ajax()) {

            $query = DB::table('product_sales_performance as psp')
                ->join('users as u', 'u.id', '=', 'psp.seller_id')
                ->where('u.role_id', 12)
                ->select(
                    'psp.seller_id',
                    DB::raw("CONCAT(u.first_name,' ',u.last_name) as vendor_name"),
                    'u.email',
                    DB::raw('COUNT(DISTINCT psp.product_id) as total_products'),
                    DB::raw('SUM(psp.total_orders) as total_orders'),
                    DB::raw('SUM(psp.total_quantity) as total_quantity_sold'),
                    DB::raw('SUM(psp.total_revenue) as total_revenue')
                )
                ->groupBy(
                    'psp.seller_id',
                    'u.first_name',
                    'u.last_name',
                    'u.email'
                );

            return DataTables::of($query)
                ->addIndexColumn()

                ->addColumn('action', function ($row) {
                  $encryptedId = urlencode(encrypt($row->seller_id));

                    return '<a href="' . url(request()->segment(1) . '/vendor-sales/' . $encryptedId) . '" class="btn btn-sm btn-primary">View</a>';



                })

                ->rawColumns(['action'])
                ->make(true);
        }

        return view('manage_vendor_activity.manage_vendor_sales_performance');
    }


    public function vendor_sales_view(Request $request, $id)
    {
        $sellerId = decrypt($request->id);
        try {

            if ($request->ajax()) {
                $query = DB::table('product_sales_performance as psp')
                    ->join('products as p', 'p.id', '=', 'psp.product_id')
                    ->join('users as u', 'u.id', '=', 'psp.seller_id')
                    ->where('psp.seller_id', $sellerId)
                    ->select(
                        'p.id',
                        'p.name as product_name',
                        'p.thumbnail',
                        'u.first_name',
                        'u.last_name',
                        'psp.total_quantity',
                        'psp.total_revenue'
                    );

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('seller_name', fn($row) => $row->first_name.' '.$row->last_name)
                    ->addColumn('price', fn($row) =>
                        $row->total_quantity > 0
                            ? number_format($row->total_revenue / $row->total_quantity, 2)
                            : '0.00'
                    )
                    ->addColumn('thumbnail', function($row) {
                        $img = $row->thumbnail
                            ? asset('assets/images/product_thumbnails/'.$row->thumbnail)
                            : asset('assets/images/no-cate-img.png');
                        return '<img src="'.$img.'" width="60" class="img-thumbnail">';
                    })
                    ->rawColumns(['thumbnail'])
                    ->make(true);
            }

        } catch (\Exception $e) {
            \Log::error('Invalid id :' . $e->getMessage() . ' id=' . $sellerId);
            abort(403, 'Invalid vendor ID');
        }

        return view('manage_vendor_activity.view_sales_performance_products', [
            'encryptedSellerId' => $request->id
        ]);
    }


    public function vendor_violation_logs()
    {
        return view('manage_vendor_activity.vendor_violations');
    }




    public function vendor_product_approval(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('products as p')
                ->leftJoin('users as u', 'u.id', '=', 'p.seller_id')
                ->select([
                    'u.id as seller_id',
                    DB::raw("CONCAT(u.first_name, ' ', IFNULL(u.last_name, '')) as seller_name"),
                    DB::raw('u.email as seller_email'),
                    DB::raw("SUM(CASE WHEN p.product_approve_status = 1 THEN 1 ELSE 0 END) as approved_count"),
                    DB::raw("SUM(CASE WHEN p.product_approve_status = 0 THEN 1 ELSE 0 END) as pending_count"),
                    DB::raw("SUM(CASE WHEN p.product_approve_status = 2 THEN 1 ELSE 0 END) as rejected_count"),
                    DB::raw("MAX(p.created_at) as latest_uploaded")
                ])
                ->whereNotNull('p.seller_id')
                ->groupBy('u.id', 'u.email', 'u.first_name', 'u.last_name')
                ->orderByDesc(DB::raw('MAX(p.created_at)'));

            return DataTables::of($data)
                ->addIndexColumn()

                //  Combined status counts per seller
                ->addColumn('product_approve_status', function ($row) {
                    $statusHtml = '';

                    if ($row->approved_count > 0) {
                        $statusHtml .= '<span class="badge bg-success me-1">Approved: ' . $row->approved_count . '</span>';
                    }
                    if ($row->pending_count > 0) {
                        $statusHtml .= '<span class="badge bg-warning text-dark me-1">Pending: ' . $row->pending_count . '</span>';
                    }
                    if ($row->rejected_count > 0) {
                        $statusHtml .= '<span class="badge bg-danger me-1">Rejected: ' . $row->rejected_count . '</span>';
                    }

                    return $statusHtml ?: '<span class="badge bg-secondary">No Products</span>';
                })

                //  Date formatting
                ->editColumn('latest_uploaded', function ($row) {
                    return $row->latest_uploaded
                        ? date('d M Y, h:i A', strtotime($row->latest_uploaded))
                        : 'N/A';
                })

                //  Action column
                ->addColumn('actions', function ($row) {
                    $url = url(request()->segment(1) . '/view_category_based_products/' . Crypt::encrypt($row->seller_id));
                    return '<a href="' . $url . '" class="btn btn-sm btn-info">View Products</a>';
                })

                ->rawColumns(['product_approve_status', 'actions'])
                ->make(true);
        }

        return view('manage_vendor_activity.manage_vendor_product_approval');
    }





    public function view_category_based_products(Request $request)
    {
        try {
            $sellerId = decrypt($request->seller_id);

            if ($request->ajax()) {
                $data = DB::table('products as p')
                    ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
                    ->select(
                        'p.category_id',
                        'c.name as category_name',
                        DB::raw('COUNT(p.id) as total_products'),
                        DB::raw('SUM(p.selling_price) as total_price'),

                        //  Counts by product_approve_status
                        DB::raw('SUM(CASE WHEN p.product_approve_status = 1 THEN 1 ELSE 0 END) as approved_count'),
                        DB::raw('SUM(CASE WHEN p.product_approve_status = 0 THEN 1 ELSE 0 END) as pending_count'),
                        DB::raw('SUM(CASE WHEN p.product_approve_status = 2 THEN 1 ELSE 0 END) as rejected_count')
                    )
                    ->where('p.seller_id', $sellerId)
                    ->groupBy('p.category_id', 'c.id', 'c.name')
                    ->orderByDesc('p.category_id');

                return DataTables::of($data)
                    ->addIndexColumn()

                    // Action buttons for Approved, Pending, and Rejected (no Edited)
                    ->addColumn('product_status', function ($row) use ($sellerId) {
                        $encryptedSeller = encrypt($sellerId);
                        $encryptedCategory = encrypt($row->category_id);

                        // Approved
                        $approvedBtn = $row->approved_count > 0
                            ? '<a href="' . url('admin/view_category_products/' . $encryptedSeller . '/' . $encryptedCategory . '/approved') . '" class="btn btn-sm btn-success me-1">Approved (' . $row->approved_count . ')</a>'
                            : '<button class="btn btn-sm btn-success me-1" disabled title="No Approved Products">Approved (0)</button>';

                        // Pending
                        $pendingBtn = $row->pending_count > 0
                            ? '<a href="' . url('admin/view_category_products/' . $encryptedSeller . '/' . $encryptedCategory . '/pending') . '" class="btn btn-sm btn-warning me-1">Pending (' . $row->pending_count . ')</a>'
                            : '<button class="btn btn-sm btn-warning me-1" disabled title="No Pending Products">Pending (0)</button>';

                        // Rejected
                        $rejectedBtn = $row->rejected_count > 0
                            ? '<a href="' . url('admin/view_category_products/' . $encryptedSeller . '/' . $encryptedCategory . '/rejected') . '" class="btn btn-sm btn-danger">Rejected (' . $row->rejected_count . ')</a>'
                            : '<button class="btn btn-sm btn-danger" disabled title="No Rejected Products">Rejected (0)</button>';

                        return $approvedBtn . $pendingBtn . $rejectedBtn;
                    })

                    ->editColumn('total_price', function ($row) {
                        return number_format($row->total_price, 2);
                    })

                    ->rawColumns(['product_status'])
                    ->make(true);
            }

            return view('manage_vendor_activity.view_category_products_count', compact('sellerId'));
        } catch (\Exception $e) {
            \Log::error('Error in view_category_based_products: ' . $e->getMessage());
            abort(404, 'Invalid or tampered ID');
        }
    }





    public function view_category_products(Request $request)
    {
        try {
            $sellerId = decrypt($request->seller_id);
            $categoryId = decrypt($request->category_id);
            $status = $request->status;

            $statusCode = match ($status) {
                'approved' => 1,
                'pending' => 0,
                'rejected' => 2,
                default => null,
            };

            if ($request->ajax()) {
                $data = DB::table('products as p')
                    ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
                    ->leftJoin('product_images as pi', 'pi.product_id', '=', 'p.id')
                    ->select(
                        'p.id','p.name','p.slug','p.sku','p.weight','p.height','p.breadth','p.length',
                        'p.original_price','p.selling_price','p.stock_quantity','p.stock_status',
                        'p.small_description','p.description','p.specifications','p.video','p.thumbnail',
                        'p.product_status','p.product_approve_status','p.comment_to_reject',
                        'c.name as category_name',
                        DB::raw('GROUP_CONCAT(pi.images) as product_images')
                    )
                    ->where('p.seller_id', $sellerId)
                    ->where('p.category_id', $categoryId)
                    ->when($statusCode !== null, fn($q) => $q->where('p.product_approve_status', $statusCode))
                    ->groupBy(
                        'p.id','p.name','p.slug','p.sku','p.weight','p.height','p.breadth','p.length',
                        'p.original_price','p.selling_price','p.stock_quantity','p.stock_status',
                        'p.small_description','p.description','p.specifications','p.video','p.thumbnail',
                        'p.product_status','p.product_approve_status','p.comment_to_reject','c.name'
                    )
                    ->orderByDesc('p.id');

               return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('thumbnail', fn($row) =>
                        $row->thumbnail
                            ? '<img src="'.asset('assets/images/product_thumbnails/'.$row->thumbnail).'" width="50">'
                            : '<span class="text-muted">No Image</span>'
                    )
                    ->editColumn('product_images', function ($row) {
                        if (!$row->product_images) return '<span class="text-muted">No Images</span>';

                        return collect(explode(',', $row->product_images))
                            ->map(fn($img) => '<img src="'.asset('assets/images/product_images/'.trim($img)).'" width="40" class="me-1 rounded">')
                            ->implode('');
                    })
                    ->editColumn('small_description', function($row) {
                        return '<div style="width:400px; word-wrap:break-word;">'.$row->small_description.'</div>';
                    })
                    ->editColumn('description', function($row) {
                        return '<div style="width:400px; word-wrap:break-word;">'.$row->description.'</div>';
                    })
                    ->editColumn('product_approve_status', fn($row) => match ($row->product_approve_status) {
                        0 => '<span class="badge bg-warning">Pending</span>',
                        1 => '<span class="badge bg-success">Approved</span>',
                        2 => '<span class="badge bg-danger">Rejected</span>',
                    })
                    ->addColumn('reject_comment', function($row) use ($status) {
                        return $status === 'rejected'
                            ? '<span class="text-danger" style="width:400px; word-wrap:break-word;">'.$row->comment_to_reject.'</span>'
                            : '';
                    })
                    ->addColumn('action', function ($row) {
                        $s = $row->product_approve_status;
                        $btn = '<div class="dropdown"><button class="btn btn-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">⋮</button><ul class="dropdown-menu">';
                        if ($s != 1) $btn .= '<li><a class="dropdown-item change-status" style="cursor:pointer;" data-id="'.$row->id.'" data-status="approved">Mark as Approved</a></li>';
                        if ($s != 0) $btn .= '<li><a class="dropdown-item change-status" style="cursor:pointer;" data-id="'.$row->id.'" data-status="pending">Mark as Pending</a></li>';
                        if ($s != 2) $btn .= '<li><button class="dropdown-item reject-prod-btn" data-id="'.$row->id.'">Mark as Rejected</button></li>';
                        $btn .= '</ul></div>';
                        return $btn;
                    })
                    ->rawColumns(['thumbnail','product_images','small_description','description','product_approve_status','reject_comment','action'])
                ->make(true);

            }

            return view('manage_vendor_activity.view_category_products_approved', compact('sellerId', 'categoryId', 'status'));

        } catch (\Exception $e) {
            \Log::error('Error: ' . $e->getMessage());
            abort(404, 'Invalid or tampered ID');
        }
    }



    public function getImages($id)
    {
        $product = Product::with('product_images')->find($id);

        if (!$product) {
            return response()->json(['success' => false]);
        }

        return response()->json([
            'success' => true,
            'thumbnail' => asset('assets/images/product_thumbnails/'.$product->thumbnail),
            'images' => $product->product_images->pluck('images')->map(function($img){
                return asset('assets/images/product_images/'.$img);
            })
        ]);
    }




    public function update_product_status(Request $request)
    {
        $statusCode = match ($request->status) {
            'approved' => 1,
            'pending'  => 0,
            'rejected' => 2,
            default    => null,
        };

        if (is_null($statusCode)) {
            return response()->json(['message' => 'Invalid status'], 400);
        }

        // Prepare update data
        $updateData = [
            'product_approve_status' => $statusCode,
            'updated_at' => now(),
        ];

        // If approved → clear the reject comment
        if ($statusCode == 1 || $statusCode == 0) {
            $updateData['comment_to_reject'] = null;
        }

        DB::table('products')
            ->where('id', $request->id)
            ->update($updateData);

        return response()->json(['message' => 'Product status updated successfully!']);
    }










    public function show_product_modal_to_reject(Request $request){

        $product = Product::where('id', $request->id)->first();
        // dd($product);
        if($product){
            return response()->json([
                'success'=> true,
                'data' => $product
            ], 200);
        }else{
            return response()->json([
                'success'=> false,
                'message' => 'No product exist'
            ], 404);
        }
    }


    public function reject_product(Request $request)
    {
        // Validate Inputs
        $request->validate([
            'id' => 'required|integer',
            'comment_to_reject' => 'required'
        ]);

        try {
            $product = Product::find($request->id);

            if (!$product) {
                return back()->with('error', 'Product not found');
            }

            // Update
            $product->update([
                'comment_to_reject' => $request->comment_to_reject,
                'product_approve_status' => 2,
            ]);

            return back()->with('success', 'Product rejected successfully');
        } catch (\Exception $e) {
            \Log::error('Product rejection error: ' . $e->getMessage());
            return back()->with('error', 'Something went wrong while rejecting the product');
        }
    }










}
