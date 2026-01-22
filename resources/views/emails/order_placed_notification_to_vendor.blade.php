<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 700px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .email-header {
            background: #1d4ed8; /* Blue */
            color: white;
            padding: 20px;
            text-align: center;
        }
        .email-body {
            padding: 20px;
            color: #333333;
        }
        .order-details {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .order-details th, .order-details td {
            border: 1px solid #e5e7eb;
            padding: 10px;
            text-align: left;
        }
        .order-details th {
            background-color: #f3f4f6;
        }
        .footer {
            padding: 15px;
            text-align: center;
            font-size: 12px;
            color: #777777;
            background-color: #f9fafb;
        }
        .btn {
            display: inline-block;
            margin-top: 15px;
            background-color: #1d4ed8;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
        }
        @media screen and (max-width: 600px) {
            .email-container {
                width: 100% !important;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <h1>New Order Received</h1>
            <p>Order ID: <strong>{{ $data['order_id'] }}</strong></p>
        </div>

        <!-- Body -->
        <div class="email-body">
            <p>Hi <strong>{{ $data['seller_name'] ?? 'Seller' }}</strong>,</p>
            <p>You have received a new order from <strong>{{ $data['customer_name'] }}</strong>.</p>

            <h3>Order Summary:</h3>
            <table class="order-details">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['items'] as $item)
                        <tr>
                            <td>{{ $item['title'] }}</td>
                            <td>{{ $item['quantity'] }}</td>
                            <td>₹{{ number_format($item['price'], 2) }}</td>
                            <td>₹{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p><strong>Order Total:</strong> ₹{{ number_format($data['total'], 2) }}</p>
            <p><strong>Payment Method:</strong> {{ strtoupper($data['payment_method']) }}</p>

            <p>Shipping Address:</p>
            <p>
                {{ $data['shipping_address']['full_name'] }}<br>
                {{ $data['shipping_address']['address1'] }} {{ $data['shipping_address']['address2'] ?? '' }}<br>
                {{ $data['shipping_address']['city'] }}, {{ $data['shipping_address']['state'] }}<br>
                {{ $data['shipping_address']['postal_code'] }}, {{ $data['shipping_address']['country'] }}<br>
                Phone: {{ $data['shipping_address']['phone'] }}
            </p>

            <a href="http://localhost:5173/orders" class="btn">View Order in Dashboard</a>
        </div>

        <!-- Footer -->
        <div class="footer">
            &copy; {{ date('Y') }} {{ env('APP_NAME') }}. All rights reserved.
        </div>
    </div>
</body>
</html>
