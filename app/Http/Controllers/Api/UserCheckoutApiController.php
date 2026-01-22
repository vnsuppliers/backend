<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Mail\VendorOrderNotification;

class UserCheckoutApiController extends Controller
{

    public function place_order(Request $request)
    {
        $user = auth()->user();

        DB::beginTransaction();

        // dd($request->email);
        try {
            /* ================= PREPARE CART ITEMS ================= */

            $cartItems = collect($request->items)->map(function ($item) {
                $product = DB::table('products')->where('id', $item['id'])->first();
                if (!$product) return null;

                return [
                    'seller_id' => (int) $product->seller_id,
                    'product'   => $product,
                    'item'      => $item,
                ];
            })->filter();

            if ($cartItems->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid products found',
                ], 422);
            }

            // Only update email if the request is from the same user and email is empty
            $emailFromRequest = $request->shipping_address['email'] ?? null;
            $emailFromRequest = is_string($emailFromRequest) ? trim($emailFromRequest) : null;

            if ($emailFromRequest !== null && $emailFromRequest !== '' && empty($user->email)) {

                if (!filter_var($emailFromRequest, FILTER_VALIDATE_EMAIL)) {
                    throw new \Exception('Invalid email format');
                }

                $emailExists = DB::table('users')
                    ->where('email', $emailFromRequest)
                    ->where('id', '!=', $user->id)
                    ->exists();

                if ($emailExists) {
                    throw new \Exception('Email already exists');
                }

                $user->email = $emailFromRequest;
                $user->save();
            }


            // Only update mobile number if the request is from the same user and mobile number is empty
            $mobileFromRequest = $request->shipping_address['mobile_number'] ?? null;
            $mobileFromRequest = is_string($mobileFromRequest) ? trim($mobileFromRequest) : null;

            if ($mobileFromRequest !== null && $mobileFromRequest !== '' && empty($user->mobile_number)) {

                $mobileExists = DB::table('users')
                    ->where('mobile_number', $mobileFromRequest)
                    ->where('id', '!=', $user->id)
                    ->exists();

                if ($mobileExists) {
                    throw new \Exception('Mobile number already exists');
                }

                $user->mobile_number = $mobileFromRequest;
                $user->save();
            }


            $finalOrderEmail = $user->email;

            if (empty($finalOrderEmail)) {
                throw new \Exception('Customer email is required');
            }



            /* ================= GROUP BY SELLER (SAFE) ================= */

            $itemsBySeller = $cartItems->groupBy('seller_id');

            $createdOrderIds = [];

            /* ================= CREATE ONE ORDER PER SELLER ================= */

            foreach ($itemsBySeller as $sellerId => $items) {

                // Existing code to create order
                $orderUid = 'ORD-' . strtoupper(Str::random(10));
                $subtotal = $items->sum(fn($row) => $row['item']['price'] * $row['item']['quantity']);

                $orderDbId = DB::table('orders')->insertGetId([
                    'order_id' => $orderUid,
                    'customer_id' => $user->id,
                    'seller_id' => $sellerId,
                    'customer_name' => $request->shipping_address['full_name'],
                    'customer_email' => $finalOrderEmail,
                    'customer_phone' => $request->shipping_address['phone'],
                    'payment_method' => $request->payment_method,
                    'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'paid',
                    'order_status' => 'confirmed',
                    'subtotal' => $subtotal,
                    'shipping_amount' => 0,
                    'tax_amount' => 0,
                    'total_amount' => $subtotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                /* ================= ORDER ITEMS ================= */
                foreach ($items as $row) {
                    DB::table('order_items')->insert([
                        'order_id' => $orderDbId,
                        'product_id' => $row['product']->id,
                        'seller_id' => $sellerId,
                        'product_title' => $row['product']->name,
                        'product_image' => $row['product']->thumbnail ?? null,
                        'price' => $row['item']['price'],
                        'quantity' => $row['item']['quantity'],
                        'total' => $row['item']['price'] * $row['item']['quantity'],
                        'created_at' => now(),
                    ]);

                    /* ================= UPDATE SALES PERFORMANCE ================= */
                    DB::table('product_sales_performance')->updateOrInsert(
                        [
                            'product_id' => $row['product']->id,
                            'seller_id' => $sellerId,
                        ],
                        [
                            'total_orders' => DB::raw('total_orders + 1'),
                            'total_quantity' => DB::raw('total_quantity + ' . $row['item']['quantity']),
                            'total_revenue' => DB::raw('total_revenue + ' . ($row['item']['price'] * $row['item']['quantity'])),
                            'last_sold_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                }

                DB::table('order_addresses')->insert([
                    'user_id'     => $user->id,
                    'order_id'    => $orderDbId,
                    'full_name'   => $request->shipping_address['full_name'],
                    'phone'       => $request->shipping_address['phone'],
                    'address1'    => $request->shipping_address['address1'],
                    'address2'    => $request->shipping_address['address2'] ?? null,
                    'village'     => $request->shipping_address['village'] ?? null,
                    'mandal'      => $request->shipping_address['mandal'] ?? null,
                    'city'        => $request->shipping_address['city'],
                    'state'       => $request->shipping_address['state'],
                    'postal_code' => $request->shipping_address['postal_code'],
                    'country'     => $request->shipping_address['country'],
                    'created_at'  => now(),
                ]);

                $createdOrderIds[] = $orderUid;


                // push order to order notiifcation table as notification to vendor dashboard.
                DB::table('order_notifications')->insert([
                    'seller_id'    => $sellerId,
                    'order_id'  => $orderDbId,     // orders.id
                    'order_uid'    => $orderUid,      // ORD-XXXX
                    'is_read'      => 0,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);

            }


            /* ================= Send mail ================= */
            $smtpSetting = DB::table('smtp_settings')->where('status', 1)->first();
            set_smtp_config($smtpSetting);

            $data = [
                'customer_name' => $request->shipping_address['full_name'],
                'order_id' => $createdOrderIds[0],
                'payment_method' => $request->payment_method,
                'total' => collect($request->items)->sum(fn ($i) => $i['price'] * $i['quantity']),
                'shipping_address' => $request->shipping_address,
                'items' => collect($request->items)->map(function ($item) {
                    return [
                        'title' => $item['name'] ?? 'Product',
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                    ];
                })->toArray(),
            ];


            /* ================= Send mail ================= */
            $smtpSetting = DB::table('smtp_settings')->where('status', 1)->first();
            set_smtp_config($smtpSetting);

            if ($smtpSetting) {
                // Send mail to user
                try {
                    $userData = [
                        'customer_name' => $request->shipping_address['full_name'],
                        'orders' => [],
                        'payment_method' => $request->payment_method,
                        'total' => collect($request->items)->sum(fn($i) => $i['price'] * $i['quantity']),
                        'shipping_address' => $request->shipping_address,
                        'items' => collect($request->items)->map(function ($item) {
                            return [
                                'title' => $item['name'] ?? 'Product',
                                'quantity' => $item['quantity'],
                                'price' => $item['price'],
                            ];
                        })->toArray(),
                    ];

                    // Include all order IDs in user's email
                    $userData['orders'] = $createdOrderIds;

                    //Mail::to($user->email)->send(new UserOrderPlacedNotification($userData));
                } catch (\Exception $e) {
                    \Log::error("User mail failed: " . $e->getMessage());
                }

                // Send mail to each vendor
                $orderIdsBySeller = array_combine(array_keys($itemsBySeller->toArray()), $createdOrderIds);

                foreach ($itemsBySeller as $sellerId => $items) {
                    $seller = DB::table('users')->where('id', $sellerId)->first();
                    if (!$seller || !$seller->email) continue;

                    $sellerOrderId = $orderIdsBySeller[$sellerId];

                    $sellerData = [
                        'seller_name' => trim(($seller->first_name ?? '') . ' ' . ($seller->last_name ?? '')),
                        'customer_name' => $request->shipping_address['full_name'],
                        'order_id' => $sellerOrderId,
                        'payment_method' => $request->payment_method,
                        'total' => $items->sum(fn($row) => $row['item']['price'] * $row['item']['quantity']),
                        'shipping_address' => $request->shipping_address,
                        'items' => $items->map(function ($row) {
                            return [
                                'title' => $row['product']->name,
                                'quantity' => $row['item']['quantity'],
                                'price' => $row['item']['price'],
                            ];
                        })->toArray(),
                    ];

                    try {
                        Mail::to($seller->email)->send(new VendorOrderNotification($sellerData));
                        sleep(1);
                    } catch (\Exception $e) {
                        Log::error("Seller mail failed ({$seller->email}): " . $e->getMessage());
                    }
                }
            }


            /* ================= CLEAR CART ================= */

            DB::table('carts')
                ->where('user_id', $user->id)
                ->whereIn('item_id', collect($request->items)->pluck('id'))
                ->delete();


            DB::commit();

            return response()->json([
                'success' => true,
                'orders'  => $createdOrderIds,
                'user'    => [
                    'email' => $user->email,
                    'mobile_number' => $user->mobile_number,
                ]
            ], 201);


        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Place order failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Order failed',
            ], 500);
        }
    }



    public function get_my_orders(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'message' => 'Please login first'
            ], 401);
        }

        $ordersRaw = DB::table('orders as o')
            ->where('o.customer_id', $user->id)
            ->leftJoin('order_items as oi', 'o.id', '=', 'oi.order_id')
            ->select([
                'o.order_id',
                'o.total_amount',
                'o.created_at',
                'oi.id as item_id',
                'oi.product_title',
                'oi.product_image',
                'o.order_status as order_status',
                'oi.price',
                'oi.quantity',
            ])
            ->orderBy('o.created_at', 'desc')
            ->get();

            $orders = [];

            foreach ($ordersRaw as $row) {
                $orderKey = $row->order_id;

                if (!isset($orders[$orderKey])) {
                    $orders[$orderKey] = [
                        'order_id'     => $row->order_id,
                        'total_amount' => $row->total_amount,
                        'created_at'   => $row->created_at,
                        'order_status' => $row->order_status,
                        'items'        => [],
                    ];
                }

                if ($row->item_id) {
                    $orders[$orderKey]['items'][] = [
                        'item_id'  => $row->item_id,
                        'title'    => $row->product_title,
                        'price'    => $row->price,
                        'quantity' => $row->quantity,
                        'image'    => $row->product_image,
                    ];
                }
            }


        return response()->json([
            'success' => true,
            'data' => array_values($orders)
        ], 200);
    }



    public function get_order($order_id)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'message' => 'Please login first'
            ], 401);
        }

        $rows = DB::table('orders as o')
            ->where('o.customer_id', $user->id)
            ->where('o.order_id', $order_id)
            ->leftJoin('order_addresses as oa', 'o.id', '=', 'oa.order_id')
            ->leftJoin('order_items as oi', 'o.id', '=', 'oi.order_id')
            ->leftJoin('order_cancellations as oc', 'o.id', '=', 'oc.order_id')
            ->select([
                'o.id as order_pk_id',
                'o.order_id as order_code',
                'o.payment_method',
                'o.total_amount',
                'o.order_status',
                'o.tracking_number',

                'oa.full_name',
                'oa.phone',
                'oa.address1',
                'oa.address2',
                'oa.village',
                'oa.mandal',
                'oa.city',
                'oa.state',
                'oa.postal_code',
                'oa.country',

                'oi.id as item_id',
                'oi.product_title',
                'oi.product_image',
                'oi.price',
                'oi.quantity',
                'oc.reason',
                'oc.description'
            ])
            ->get();

        if ($rows->isEmpty()) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        $order = [
            'id' => $rows[0]->order_code,
            'order_status' => $rows[0]->order_status,
            'paymentMethod' => $rows[0]->payment_method,
            'total' => (float) $rows[0]->total_amount,
            'reason' => $rows[0]->reason,
            'description' => $rows[0]->description,
            'tracking_number' => $rows[0]->tracking_number,
            'shippingAddress' => [
                'full_name' => $rows[0]->full_name,
                'phone' => $rows[0]->phone,
                'address1' => $rows[0]->address1,
                'address2' => $rows[0]->address2,
                'village' => $rows[0]->village,
                'mandal' => $rows[0]->mandal,
                'city' => $rows[0]->city,
                'state' => $rows[0]->state,
                'postal_code' => $rows[0]->postal_code,
                'country' => $rows[0]->country,
            ],
            'items' => [],
        ];

        foreach ($rows as $row) {
            if ($row->item_id !== null) {
                $order['items'][] = [
                    'id' => (int) $row->item_id,
                    'title' => $row->product_title,
                    'price' => (float) $row->price,
                    'quantity' => (int) $row->quantity,
                    'image' => $row->product_image,
                    
                ];
            }
        }

        return response()->json([
            'success' => true,
            'data' => $order
        ], 200);
    }





}
