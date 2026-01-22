<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Shipped</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f8;
            padding: 20px;
        }
        .card {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .header {
            text-align: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 16px;
        }
        .header h2 {
            color: #2563eb;
            margin: 0;
        }
        .section {
            margin-top: 20px;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
        .value {
            margin-bottom: 8px;
        }
        .tracking {
            background: #eff6ff;
            padding: 12px;
            border-radius: 6px;
            text-align: center;
            font-size: 16px;
            margin-top: 16px;
            color: #1d4ed8;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 13px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="header">
        <h2>Your Order Has Been Shipped 🚚</h2>
        <p>Order ID: <strong>{{ $order->order_id }}</strong></p>
    </div>

    <div class="section">
        <p class="label">Customer</p>
        <p class="value">{{ $order->customer_name }}</p>

        <p class="label">Shipping Address</p>
        <p class="value">
            {{ $order->address1 }},
            {{ $order->address2 }},
            {{ $order->city }},
            {{ $order->state }},
            {{ $order->postal_code }}
        </p>

        <p class="label">Order Total</p>
        <p class="value">₹{{ number_format($order->total, 2) }}</p>
    </div>

    <div class="tracking">
        Tracking Number: {{ $order->tracking_number }}
    </div>

    <div class="section">
        <p>You can expect your order to arrive soon.
        Thank you for shopping with us ❤️</p>
    </div>

    <div class="footer">
        © {{ date('Y') }} VNSuppliers. All rights reserved.
    </div>
</div>

</body>
</html>
