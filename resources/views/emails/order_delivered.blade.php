<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Delivered</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7f7; color: #333; }
        .container { max-width: 600px; margin: 20px auto; background: #fff; padding: 20px; border-radius: 8px; }
        h1 { color: #28a745; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #ddd; }
        .total { font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Order Delivered 🎉</h1>
        <p>Hi {{ $order->customer_name }},</p>
        <p>Your order <strong>#{{ $order->order_id }}</strong> has been <strong>delivered</strong> successfully!</p>

        <h2>Order Details</h2>
        <table>
            <tr>
                <th>Item</th>
                <th>Quantity</th>
                <th>Price</th>
            </tr>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->qty }}</td>
                <td>₹{{ $item->price }}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="2" class="total">Total</td>
                <td class="total">₹{{ $order->total_amount }}</td>
            </tr>
        </table>

        <h2>Shipping Address</h2>
        <p>
            {{ $order->address1 }}, {{ $order->address2 }},<br>
            {{ $order->city }}, {{ $order->state }} - {{ $order->postal_code }}
        </p>

        <p>Thank you for shopping with us. We hope to see you again soon! ❤️</p>

        <p>Best regards,<br/>{{ env('APP_NAME') }}</p>
    </div>
</body>
</html>
